<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AssetMaster;
use App\Models\EnrollmentToken;
use App\Models\Policy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Exception;

class DeviceApiController extends Controller
{
    /**
     * Register a device using an enrollment token.
     */
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'enrollment_token' => ['required', 'string'],
            'device_imei'      => ['required', 'string'],
            'manufacturer'     => ['required', 'string'],
            'model'            => ['required', 'string'],
            'android_version'  => ['required', 'string'],
            'fcm_token'        => ['nullable', 'string'],
            'device_type'      => ['nullable', 'in:official,personal'],
            'device_uuid'      => ['nullable', 'string'],
            'allowed_apps'     => ['nullable'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            // 1. Validate Enrollment Token
            $cleanToken = trim($request->enrollment_token);
            $tokenRecord = EnrollmentToken::where('token', $cleanToken)->first();

            if (!$tokenRecord) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid enrollment token.',
                ], 400);
            }

            if (!empty($tokenRecord->used_at)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Enrollment token has already been used.',
                ], 400);
            }

            if ($tokenRecord->expires_at && $tokenRecord->expires_at->isPast()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Enrollment token has expired.',
                ], 400);
            }

            // 2. Resolve Asset and Policy from Enrollment Token
            $asset = null;
            if (!empty($tokenRecord->asset_id)) {
                $asset = AssetMaster::find($tokenRecord->asset_id);
            }

            if (!$asset) {
                $asset = AssetMaster::where('device_imei', $request->device_imei)
                    ->orWhere('serial_number', $request->device_imei)
                    ->first();
            }

            if (!$asset) {
                return response()->json([
                    'success' => false,
                    'message' => 'Asset not found for this enrollment token. Please ensure an asset is selected during QR generation.',
                ], 404);
            }

            // Resolve Policy
            $policyId = $tokenRecord->policy_id ?: $asset->policy_id;
            if (!$policyId) {
                $defaultPolicy = Policy::where('status', 'active')->latest()->first();
                $policyId = $defaultPolicy ? $defaultPolicy->id : null;
            }

            // Safe user ID resolution
            $userId = null;
            try {
                $userId = auth()->id();
            } catch (\Throwable $th) {
                $userId = null;
            }

            // 3. Update Existing Asset in asset_masters
            $asset->update([
                'policy_id'       => $policyId,
                'device_type'     => $request->input('device_type', $asset->device_type ?? 'official'),
                'device_uuid'     => $request->input('device_uuid', $asset->device_uuid ?? (string) Str::uuid()),
                'device_imei'     => $request->device_imei,
                'android_version' => $request->android_version,
                'fcm_token'       => $request->fcm_token,
                'allowed_apps'    => $request->input('allowed_apps', $asset->allowed_apps),
                'asset_category'  => $asset->asset_category ?: 'Mobile',
                'brand_name'      => $request->manufacturer ?: $asset->brand_name,
                'model_number'    => $request->model ?: $asset->model_number,
                'asset_name'      => ($request->manufacturer . ' ' . $request->model) ?: $asset->asset_name,
                'status'          => 'allocated',
                'updated_by'      => $userId,
            ]);

            // 4. Mark Enrollment Token as consumed
            $tokenRecord->update([
                'used_at' => now(),
            ]);

            // 5. Return Response
            return response()->json([
                'success'   => true,
                'asset_id'  => (int) $asset->id,
                'device_id' => (int) $asset->id,
                'status'    => 'registered',
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to register device.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Helper to resolve Asset / Device record by asset_id, device_id, imei, uuid, serial_number, or asset_code.
     */
    public static function resolveAsset($identifier): ?AssetMaster
    {
        if (empty($identifier)) {
            return null;
        }

        return AssetMaster::where('id', $identifier)
            ->orWhere('device_imei', $identifier)
            ->orWhere('device_uuid', $identifier)
            ->orWhere('serial_number', $identifier)
            ->orWhere('asset_code', $identifier)
            ->first();
    }

    /**
     * API 8: Device Heartbeat.
     * Supports asset_id, device_id, device_imei, device_uuid, battery_percent, is_online,
     * android_version, manufacturer, model, and fcm_token.
     */
    public function heartbeat(Request $request, $deviceId = null): JsonResponse
    {
        $targetIdentifier = $deviceId 
            ?? $request->input('asset_id') 
            ?? $request->input('device_id') 
            ?? $request->input('device_imei') 
            ?? $request->input('device_uuid')
            ?? $request->input('serial_number');

        $validator = Validator::make($request->all(), [
            'battery_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'is_online'       => ['nullable', 'boolean'],
            'asset_id'        => ['nullable'],
            'device_id'       => ['nullable'],
            'device_imei'     => ['nullable', 'string'],
            'device_uuid'     => ['nullable', 'string'],
            'android_version' => ['nullable', 'string'],
            'manufacturer'    => ['nullable', 'string'],
            'model'           => ['nullable', 'string'],
            'fcm_token'       => ['nullable', 'string'],
        ]);

        if ($validator->fails() || empty($targetIdentifier)) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed. Please provide a valid asset_id, device_id, or device_imei.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $device = self::resolveAsset($targetIdentifier);

            if (!$device) {
                return response()->json([
                    'success' => false,
                    'message' => 'Device or Asset not found for identifier: ' . $targetIdentifier,
                ], 404);
            }

            // Prepare update data
            $updateData = [
                'last_seen' => now(),
            ];

            if ($request->has('battery_percent')) {
                $updateData['battery_percent'] = (int) $request->battery_percent;
            }

            if ($request->has('is_online')) {
                $updateData['is_online'] = $request->boolean('is_online');
            } else {
                $updateData['is_online'] = true;
            }

            if ($request->filled('fcm_token')) {
                $updateData['fcm_token'] = $request->fcm_token;
            }

            if ($request->filled('android_version')) {
                $updateData['android_version'] = $request->android_version;
            }

            if ($request->filled('device_uuid')) {
                $updateData['device_uuid'] = $request->device_uuid;
            }

            if ($request->filled('device_imei') && empty($device->device_imei)) {
                $updateData['device_imei'] = $request->device_imei;
            }

            if ($request->filled('manufacturer') && empty($device->brand_name)) {
                $updateData['brand_name'] = $request->manufacturer;
            }

            if ($request->filled('model') && empty($device->model_number)) {
                $updateData['model_number'] = $request->model;
            }

            $device->update($updateData);

            $formattedLastSeen = $device->last_seen ? $device->last_seen->setTimezone('UTC')->format('Y-m-d\TH:i:s\Z') : null;

            return response()->json([
                'success'         => true,
                'message'         => 'Heartbeat recorded successfully.',
                'asset_id'        => (int) $device->id,
                'device_id'       => (int) $device->id,
                'asset_code'      => $device->asset_code,
                'device_imei'     => $device->device_imei,
                'device_uuid'     => $device->device_uuid,
                'model'           => $device->model_number ?: $device->asset_name,
                'battery_percent' => $device->battery_percent !== null ? (int) $device->battery_percent : null,
                'is_online'       => (bool) $device->is_online,
                'last_seen'       => $formattedLastSeen,
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process heartbeat.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * API 9: Devices List (For the Admin Panel).
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $devices = AssetMaster::whereNotNull('device_imei')
                ->orWhere('asset_category', 'Mobile')
                ->orWhereNotNull('policy_id')
                ->orderBy('id', 'desc')
                ->get()
                ->map(function ($device) {
                    $formattedLastSeen = null;
                    if ($device->last_seen) {
                        $formattedLastSeen = $device->last_seen->setTimezone('UTC')->format('Y-m-d\TH:i:s\Z');
                    } elseif ($device->updated_at) {
                        $formattedLastSeen = $device->updated_at->setTimezone('UTC')->format('Y-m-d\TH:i:s\Z');
                    }

                    return [
                        'asset_id'        => (int) $device->id,
                        'device_id'       => (int) $device->id,
                        'asset_code'      => $device->asset_code,
                        'device_imei'     => $device->device_imei,
                        'model'           => $device->model_number ?: $device->asset_name,
                        'status'          => $device->status ? ucwords(str_replace('-', ' ', $device->status)) : 'Active',
                        'battery_percent' => $device->battery_percent !== null ? (int) $device->battery_percent : null,
                        'last_seen'       => $formattedLastSeen,
                    ];
                });

            return response()->json([
                'devices' => $devices,
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch devices.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}