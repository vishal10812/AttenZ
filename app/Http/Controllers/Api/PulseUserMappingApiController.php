<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PulseUserMapping;
use App\Services\PulseLivestreamTenantService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PulseUserMappingApiController extends Controller
{
    /**
     * Fetch users from pulse_user_mappings with both Windows username and AttenZ employee name.
     *
     * GET /api/pulse-user-mappings
     * Optional Query Filters:
     * - status: 'mapped', 'unmapped', or 'all' (default: all)
     * - search: searches across asset_user_id, attenz name, email, official_mobile
     * - per_page: pagination limit (default 50, pass 0 or 'all' for unpaginated)
     */
    public function index(Request $request): JsonResponse
    {
        try {
            PulseLivestreamTenantService::ensureTenantConnection($request);

            // Sync any newly discovered endpoints from activity tables
            PulseUserMapping::syncFromTelemetryLogs();

            $status = $request->query('status');
            $search = $request->query('search');
            $perPage = $request->query('per_page', 50);

            $query = PulseUserMapping::with([
                'user:id,name,email,offical_mobile,status,team_id',
                'user.team:id,team_name'
            ])
            ->when($status && in_array($status, ['mapped', 'unmapped']), function ($q) use ($status) {
                if ($status === 'mapped') {
                    $q->where('status', 'mapped')->whereNotNull('user_id');
                } else {
                    $q->where(function ($sub) {
                        $sub->where('status', 'unmapped')->orWhereNull('user_id');
                    });
                }
            })
            ->when($search, function ($q) use ($search) {
                $term = '%' . $search . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('asset_user_id', 'like', $term)
                        ->orWhere('hostname', 'like', $term)
                        ->orWhereHas('user', function ($uq) use ($term) {
                            $uq->where('name', 'like', $term)
                               ->orWhere('email', 'like', $term)
                               ->orWhere('offical_mobile', 'like', $term);
                        });
                });
            })
            ->orderBy('status', 'asc')
            ->orderBy('asset_user_id', 'asc');

            // Format mapping item
            $transform = function ($map) {
                $user = $map->user;
                return [
                    'id'               => $map->id,
                    'username'         => $map->asset_user_id,             // Windows username (e.g. vishal, shikhar_shikh)
                    'attenz_user_id'   => $user?->id,
                    'attenz_name'      => $user?->name,                    // AttenZ registered employee name
                    'attenz_email'     => $user?->email,
                    'attenz_mobile'    => $user?->offical_mobile,
                    'attenz_team'      => $user?->team?->team_name ?? $user?->team?->name,
                    'is_mapped'        => (bool)($user && $map->status === 'mapped'),
                    'status'           => $map->status,
                    'hostname'         => $map->hostname,
                    'notes'            => $map->notes,
                    'last_updated'     => $map->updated_at?->format('Y-m-d H:i:s'),
                ];
            };

            if ($perPage === 'all' || $perPage == '0') {
                $mappings = $query->get()->map($transform);
                return response()->json([
                    'success' => true,
                    'total'   => $mappings->count(),
                    'data'    => $mappings,
                ], 200);
            }

            $paginated = $query->paginate((int)$perPage);
            $items = collect($paginated->items())->map($transform);

            return response()->json([
                'success'      => true,
                'total'        => $paginated->total(),
                'current_page' => $paginated->currentPage(),
                'last_page'    => $paginated->lastPage(),
                'per_page'     => $paginated->perPage(),
                'data'         => $items,
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve user mappings.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
