<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\PulseLivestreamTenantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class DesktopSettingApiController extends Controller
{
    /**
     * Retrieve settings list.
     */
    public function index(Request $request): JsonResponse
    {
        PulseLivestreamTenantService::ensureTenantConnection($request);
        try {
            $query = Setting::query();

            // Optional param_name filter
            if ($request->filled('param_name')) {
                $query->where('param_name', $request->param_name);
            }

            $settings = $query->orderBy('param_name', 'asc')->get();

            return response()->json([
                'success' => true,
                'message' => 'Settings retrieved successfully.',
                'data'    => $settings,
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve settings.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
