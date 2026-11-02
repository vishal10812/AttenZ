<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AssetMaster;
use App\Models\PulseBrowserActivity;
use App\Models\PulseUserMapping;
use App\Models\User;
use App\Services\PulseLivestreamTenantService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PulseBrowserActivityApiController extends Controller
{
    /**
     * Store incoming browser and search telemetry.
     */
    public function store(Request $request): JsonResponse
    {
        PulseLivestreamTenantService::ensureTenantConnection($request);
        $validator = Validator::make($request->all(), [
            'browser_name'   => ['required', 'string', 'max:100'],
            'asset_id'       => ['nullable'],
            'user_id'        => ['nullable'],
            'asset_user_id'  => ['nullable', 'string', 'max:255'],
            'logged_in_user' => ['nullable', 'string', 'max:255'],
            'process_name'   => ['nullable', 'string', 'max:100'],
            'tab_title'      => ['nullable', 'string', 'max:500'],
            'url'            => ['nullable', 'string'],
            'search_query'   => ['nullable', 'string', 'max:500'],
            'search_engine'  => ['nullable', 'string', 'max:100'],
            'captured_at'    => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            // 1. Resolve User ID
            $userId = $request->input('user_id') ?? auth('sanctum')->id();
            if (!$userId && $request->filled('logged_in_user')) {
                $matchedUser = User::where('email', $request->logged_in_user)
                    ->orWhere('name', $request->logged_in_user)
                    ->first();
                if ($matchedUser) {
                    $userId = $matchedUser->id;
                }
            }
            if (!$userId) {
                $userId = User::value('id') ?? 1;
            }

            // 2. Resolve Asset ID
            $assetId = $request->input('asset_id');
            if (!$assetId && $request->filled('device_name')) {
                $matchedAsset = AssetMaster::where('asset_code', $request->device_name)
                    ->orWhere('asset_name', $request->device_name)
                    ->first();
                if ($matchedAsset) {
                    $assetId = $matchedAsset->id;
                }
            }
            if (!$assetId) {
                $assetId = AssetMaster::value('id') ?? 1;
            }

            // 3. Resolve Asset User Name (e.g. shikhar_shikh)
            $assetUserId = 'user_' . $userId;
            $userInput = $request->input('asset_user_id') ?? $request->input('logged_in_user');
            if (!empty($userInput)) {
                $cleaned = Str::slug($userInput, '_');
                if (!empty($cleaned)) {
                    $assetUserId = $cleaned;
                }
            }

            // Map asset_user_id to registered User in pulse_user_mappings
            $mappedUserId = PulseUserMapping::resolveOrRegister($assetUserId, $request->input('hostname') ?? $request->input('machine_name'));
            if ($mappedUserId) {
                $userId = $mappedUserId;
            }

            // 4. Capture Time
            $capturedAt = $request->filled('captured_at')
                ? Carbon::parse($request->captured_at)->setTimezone(config('app.timezone', 'Asia/Kolkata'))
                : now();

            // 5. Store Event
            $activity = PulseBrowserActivity::create([
                'asset_id'      => $assetId,
                'user_id'       => $userId,
                'asset_user_id' => $assetUserId,
                'browser_name'  => $request->input('browser_name'),
                'process_name'  => $request->input('process_name'),
                'tab_title'     => $request->input('tab_title'),
                'url'           => $request->input('url'),
                'search_query'  => $request->input('search_query'),
                'search_engine' => $request->input('search_engine'),
                'captured_at'   => $capturedAt,
                'created_on'    => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Browser activity logged successfully.',
                'data'    => $activity,
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save browser activity log.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Retrieve browser activity logs with pagination and filters.
     */
    public function index(Request $request): JsonResponse
    {
        PulseLivestreamTenantService::ensureTenantConnection($request);
        try {
            $results = PulseBrowserActivity::with('user:id,name,email')
                ->when($request->filled('user_id'), fn($q) => $q->where('user_id', $request->user_id))
                ->when($request->filled('asset_user_id'), fn($q) => $q->where('asset_user_id', $request->asset_user_id))
                ->when($request->filled('browser_name'), fn($q) => $q->where('browser_name', $request->browser_name))
                ->when($request->filled('search_query_only') && $request->boolean('search_query_only'), function ($q) {
                    $q->whereNotNull('search_query')->where('search_query', '!=', '');
                })
                ->orderByDesc('captured_at')
                ->paginate((int)$request->input('per_page', 25));

            return response()->json([
                'success' => true,
                'message' => 'Browser activity records retrieved successfully.',
                'data'    => $results,
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve browser activity logs.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
