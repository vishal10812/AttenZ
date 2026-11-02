<?php

namespace App\Http\Controllers;

use App\Models\AssetMaster;
use App\Models\Customer;
use App\Models\DeviceCommand;
use App\Models\EnrollmentToken;
use App\Models\Policy;
use App\Models\Setting;
use App\Models\UploadMobileApp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Exception;

class MdmEnrollmentController extends Controller
{
    /**
     * Display the MDM QR Enrollment page with Enrolled Devices.
     */
    public function index(Request $request)
    {
        $assets = AssetMaster::with('policy')->orderBy('asset_name')->get();
        $policies = Policy::where('status', 'active')->orderBy('policy_name')->get();

        $devices = AssetMaster::with('policy')->where(function ($q) {
            $q->whereNotNull('device_imei')
              ->orWhere('asset_category', 'Mobile')
              ->orWhereNotNull('policy_id')
              ->orWhereNotNull('device_uuid');
        })
        ->orderBy('id', 'desc')
        ->paginate(10);

        return view('mdm.enrollment', compact('assets', 'policies', 'devices'));
    }

    /**
     * Generate an Enrollment Token & QR Payload for an Asset.
     */
    public function generate(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'asset_id'         => ['required', 'integer', 'exists:asset_masters,id'],
            'policy_id'        => ['nullable', 'integer', 'exists:policies,id'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please select a valid asset.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $asset = AssetMaster::findOrFail($request->asset_id);
            $policyId = $request->input('policy_id') ?: $asset->policy_id;
            $policy = $policyId ? Policy::find($policyId) : null;
            if (!$policy) {
                $policy = Policy::where('status', 'active')->latest()->first();
                $policyId = $policy ? $policy->id : null;
            }

            // Generate unique token (e.g. "a8f3e9c1-enrollment-token")
            $randomHex = strtolower(substr(md5(uniqid(microtime(), true)), 0, 8));
            $tokenString = $randomHex . '-enrollment-token';

            // Set expiration to 30 days from now
            $expiryTime = now()->addDays(30);
            $formattedExpiry = $expiryTime->setTimezone('UTC')->format('Y-m-d\TH:i:s\Z');

            // Save to database
            $tokenRecord = EnrollmentToken::create([
                'asset_id'   => $asset->id,
                'policy_id'  => $policyId,
                'token'      => $tokenString,
                'expires_at' => $expiryTime,
            ]);

            // Base URL configuration
            $baseUrl = $request->getSchemeAndHttpHost();
            $configuredAppUrl = config('app.url');
            if (!empty($configuredAppUrl) && !str_contains($configuredAppUrl, 'localhost') && !str_contains($configuredAppUrl, '127.0.0.1')) {
                $baseUrl = rtrim($configuredAppUrl, '/');
            }

            // 1. Strictly query latest version of Mobile Provisioning APK from upload_mobile_apps table
            $latestApp = UploadMobileApp::where(function ($q) {
                $q->where('application', 'mobile provisioning')
                  ->orWhere('application', 'Mobile Provisioning')
                  ->orWhere('application', 'mobile_provisioning')
                  ->orWhere('application', 'mdm');
            })
            ->orderBy('id', 'desc')
            ->first();

            // Default fallback checksum
            $apkChecksum = 'bDqKUOqObxB1HXnDB9GifXSE57GdTXPM44qglTP7zpU';
            $apkDownloadLocation = rtrim($baseUrl, '/') . "/api/v1/mobile-apps/mobile_provisioning/download-latest";

            // If an uploaded APK exists, calculate SHA-256 checksum and resolve download URL
            if ($latestApp && !empty($latestApp->apk_url)) {
                $relativeApkPath = $latestApp->apk_url;
                $fullPath = Storage::disk('public')->path($relativeApkPath);

                if (File::exists($fullPath)) {
                    $rawHash = hash_file('sha256', $fullPath, true);
                    $apkChecksum = rtrim(strtr(base64_encode($rawHash), '+/', '-_'), '=');
                } elseif (File::exists(public_path('storage/' . $relativeApkPath))) {
                    $rawHash = hash_file('sha256', public_path('storage/' . $relativeApkPath), true);
                    $apkChecksum = rtrim(strtr(base64_encode($rawHash), '+/', '-_'), '=');
                }

                $apkDownloadLocation = rtrim($baseUrl, '/') . '/storage/' . ltrim($relativeApkPath, '/');
            } else {
                // Check physical storage folders for any Mobile Provisioning APKs
                $provisioningDirs = [
                    storage_path('app/public/mobile-apps/mobile_provisioning'),
                    storage_path('app/public/mobile-apps/Mobile Provisioning'),
                    public_path('storage/mobile-apps/mobile_provisioning'),
                    public_path('storage/mobile-apps/Mobile Provisioning'),
                ];

                foreach ($provisioningDirs as $dir) {
                    if (File::exists($dir) && File::isDirectory($dir)) {
                        $files = File::glob($dir . '/*.apk');
                        if (!empty($files)) {
                            $firstApk = $files[0];
                            $rawHash = hash_file('sha256', $firstApk, true);
                            $apkChecksum = rtrim(strtr(base64_encode($rawHash), '+/', '-_'), '=');
                            break;
                        }
                    }
                }
            }

            // Setting override if present
            $apkSetting = Setting::where('param_name', 'apk_download_location')->first();
            if ($apkSetting && !empty($apkSetting->param_value)) {
                $apkDownloadLocation = $apkSetting->param_value;
            }

            // Android Enterprise Device Admin Component Name
            $componentName = Setting::where('param_name', 'mdm_admin_component_name')->value('param_value') ?: 'com.unibs.mdm/.DeviceAdminReceiver';

            // Construct Android Enterprise provisioning QR payload strictly for Mobile Provisioning
            $qrPayload = [
                'android.app.extra.PROVISIONING_DEVICE_ADMIN_COMPONENT_NAME' => 
                    $componentName,
                
                'android.app.extra.PROVISIONING_DEVICE_ADMIN_SIGNATURE_CHECKSUM' => 
                    $apkChecksum,
                
                'android.app.extra.PROVISIONING_DEVICE_ADMIN_PACKAGE_DOWNLOAD_LOCATION' => 
                    $apkDownloadLocation,
                
                'android.app.extra.PROVISIONING_ADMIN_EXTRAS_BUNDLE' => [
                    'enrollment_token' => $tokenString,
                    'asset_id'         => (int) $asset->id,
                    'policy_id'        => (int) $policyId,
                ]
            ];

            $cleanJsonPayload = json_encode($qrPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

            $assetTitle = $asset->asset_name ?: ($asset->brand_name . ' ' . $asset->model_number) ?: ('Asset #' . $asset->id);
            $policyTitle = $policy ? $policy->policy_name : 'Default Policy';

            return response()->json([
                'success'             => true,
                'token'               => $tokenString,
                'asset_id'            => (int) $asset->id,
                'asset_name'          => $assetTitle,
                'policy_id'           => (int) $policyId,
                'policy_name'         => $policyTitle,
                'application'         => 'Mobile Provisioning',
                'version_name'        => $latestApp ? $latestApp->version_name : 'Latest',
                'version_code'        => $latestApp ? $latestApp->version_code : null,
                'expires_at'          => $formattedExpiry,
                'download_url'        => $apkDownloadLocation,
                'checksum'            => $apkChecksum,
                'qr_payload'          => $qrPayload,
                'json_payload_string' => $cleanJsonPayload,
                'created_at_human'    => $tokenRecord->created_at->diffForHumans(),
            ], 201);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate enrollment token: ' . $e->getMessage(),
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get live heartbeat details for a device.
     */
    public function getHeartbeat(AssetMaster $device): JsonResponse
    {
        $formattedLastSeen = null;
        if ($device->last_seen) {
            $formattedLastSeen = $device->last_seen->setTimezone('UTC')->format('Y-m-d H:i:s T');
        } elseif ($device->updated_at) {
            $formattedLastSeen = $device->updated_at->setTimezone('UTC')->format('Y-m-d H:i:s T');
        }

        $isOnline = false;
        if ($device->last_seen) {
            $isOnline = $device->last_seen->diffInMinutes(now()) <= 10;
        }

        return response()->json([
            'success'          => true,
            'device_id'        => (int) $device->id,
            'asset_name'       => $device->asset_name ?: ($device->brand_name . ' ' . $device->model_number),
            'brand_name'       => $device->brand_name ?: 'Android',
            'model_number'     => $device->model_number ?: 'Device',
            'device_imei'      => $device->device_imei ?: $device->serial_number ?: 'N/A',
            'device_uuid'      => $device->device_uuid ?: 'N/A',
            'android_version'  => $device->android_version ?: 'Android',
            'battery_percent'  => $device->battery_percent !== null ? (int) $device->battery_percent : null,
            'is_online'        => $device->is_online ?? $isOnline,
            'last_seen'        => $formattedLastSeen,
            'last_seen_human'  => $device->last_seen ? $device->last_seen->diffForHumans() : ($device->updated_at ? $device->updated_at->diffForHumans() : 'Never'),
            'status'           => $device->status ? ucwords(str_replace('-', ' ', $device->status)) : 'Active',
            'policy'           => $device->policy ? $device->policy->policy_name : 'Default Policy',
        ]);
    }

    /**
     * Trigger / Update heartbeat (API 8) for a device.
     */
    public function triggerHeartbeat(Request $request, AssetMaster $device): JsonResponse
    {
        $battery = $request->input('battery_percent', $device->battery_percent ?? rand(60, 95));
        $isOnline = $request->has('is_online') ? $request->boolean('is_online') : true;

        $device->update([
            'battery_percent' => (int) $battery,
            'is_online'       => $isOnline,
            'last_seen'       => now(),
        ]);

        return response()->json([
            'success'         => true,
            'message'         => 'Heartbeat updated successfully.',
            'battery_percent' => (int) $device->battery_percent,
            'is_online'       => (bool) $device->is_online,
            'last_seen_human' => $device->last_seen->diffForHumans(),
            'last_seen'       => $device->last_seen->setTimezone('UTC')->format('Y-m-d H:i:s T'),
        ]);
    }

    /**
     * Get command history / logs for a device.
     */
    public function getCommands(AssetMaster $device): JsonResponse
    {
        $commands = DeviceCommand::where('asset_id', $device->id)
            ->orderBy('id', 'desc')
            ->limit(50)
            ->get()
            ->map(function ($cmd) {
                return [
                    'id'               => (int) $cmd->id,
                    'command'          => $cmd->command,
                    'payload'          => $cmd->command_payload,
                    'status'           => $cmd->status,
                    'created_at_human' => $cmd->created_at ? $cmd->created_at->diffForHumans() : 'N/A',
                    'created_at'       => $cmd->created_at ? $cmd->created_at->format('M d, Y H:i:s') : 'N/A',
                    'acknowledged_at'  => $cmd->acknowledged_at ? $cmd->acknowledged_at->format('M d, Y H:i:s') : null,
                    'completed_at'     => $cmd->completed_at ? $cmd->completed_at->format('M d, Y H:i:s') : null,
                ];
            });

        return response()->json([
            'success'     => true,
            'asset_id'    => (int) $device->id,
            'device_id'   => (int) $device->id,
            'device_name' => $device->asset_name ?: ($device->brand_name . ' ' . $device->model_number),
            'commands'    => $commands,
        ]);
    }

    /**
     * Push / Dispatch a command to a device.
     */
    public function sendCommand(Request $request, AssetMaster $device): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'command' => ['required', 'string', 'max:100'],
            'payload' => ['nullable'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid command data.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $payload = $request->input('payload');
            if (is_string($payload) && !empty(trim($payload))) {
                $decoded = json_decode($payload, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $payload = $decoded;
                }
            }

            $userId = null;
            try {
                $userId = auth()->id();
            } catch (\Throwable $th) {
                $userId = null;
            }

            $cmd = DeviceCommand::create([
                'asset_id'        => $device->id,
                'command'         => trim($request->command),
                'command_payload' => $payload,
                'status'          => 'pending',
                'created_by'      => $userId,
                'updated_by'      => $userId,
            ]);

            $fcmSent = false;
            if (!empty($device->fcm_token)) {
                try {
                    $fcmService = app(\App\Services\FcmCommand::class);
                    $res = $fcmService->sendCommand(
                        $device->fcm_token,
                        $cmd->command,
                        $payload,
                        'MDM Device Command',
                        "Command '{$cmd->command}' dispatched to your device.",
                        $cmd->id
                    );
                    if (!empty($res['success'])) {
                        $cmd->update(['status' => 'sent']);
                        $fcmSent = true;
                    }
                } catch (\Throwable $th) {
                    // Ignore FCM error
                }
            }

            return response()->json([
                'success'    => true,
                'message'    => "Command '{$cmd->command}' pushed successfully to device" . ($fcmSent ? ' (sent via FCM push).' : '.'),
                'command_id' => (int) $cmd->id,
                'command'    => $cmd->command,
                'status'     => $cmd->status,
                'fcm_sent'   => $fcmSent,
                'created_at' => $cmd->created_at->format('M d, Y H:i:s'),
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to push command to device.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Acknowledge / Update command execution status.
     */
    public function ackCommand(Request $request, AssetMaster $device, DeviceCommand $command): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => ['required', 'string', 'in:done,acknowledged,failed,pending'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid status.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            if ($command->device_id != $device->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Command does not belong to this device.',
                ], 400);
            }

            $status = $request->status;
            $now = now();

            $command->update([
                'status'          => $status,
                'acknowledged_at' => $command->acknowledged_at ?? $now,
                'completed_at'    => in_array($status, ['done', 'failed']) ? $now : $command->completed_at,
            ]);

            return response()->json([
                'success'    => true,
                'message'    => "Command #{$command->id} status updated to '{$status}'.",
                'command_id' => (int) $command->id,
                'status'     => $command->status,
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to acknowledge command.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}