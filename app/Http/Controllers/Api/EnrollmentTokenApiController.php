<?php
 
namespace App\Http\Controllers\Api;
 
use App\Http\Controllers\Controller;
use App\Models\AssetMaster;
use App\Models\EnrollmentToken;
use App\Models\Policy;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Exception;
 
class EnrollmentTokenApiController extends Controller
{
    /**
     * Generate an enrollment token and QR payload for an existing Asset.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'asset_id'         => ['required', 'integer', 'exists:asset_masters,id'],
            'policy_id'        => ['nullable', 'integer', 'exists:policies,id'],
            'application_name' => ['nullable', 'string'],
        ]);
 
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }
 
        try {
            $asset = AssetMaster::findOrFail($request->asset_id);
 
            // Resolve Policy: from input, or asset's policy, or active default policy
            $policyId = $request->input('policy_id') ?: $asset->policy_id;
            if (!$policyId) {
                $defaultPolicy = Policy::where('status', 'active')->latest()->first();
                $policyId = $defaultPolicy ? $defaultPolicy->id : null;
            }
 
            // Generate unique token (e.g. "a8f3e9c1-enrollment-token")
            $randomHex = strtolower(substr(md5(uniqid(microtime(), true)), 0, 8));
            $tokenString = $randomHex . '-enrollment-token';
 
            // Set expiration to 30 days from now
            $expiryTime = now()->addDays(30);
            $formattedExpiry = $expiryTime->setTimezone('UTC')->format('Y-m-d\TH:i:s\Z');
 
            // Save to database
            EnrollmentToken::create([
                'asset_id'   => $asset->id,
                'policy_id'  => $policyId,
                'token'      => $tokenString,
                'expires_at' => $expiryTime,
            ]);
 
            // Resolve Application Name
            $appName = $request->input('application_name', 'Mobile Provisioning');
            $settingApp = Setting::where('param_name', 'default_mobile_app')->value('param_value');
            if ($settingApp && !$request->filled('application_name')) {
                $appName = $settingApp;
            }
 
            // Determine APK package download location with robust base URL
            $baseUrl = $request->getSchemeAndHttpHost();
            $configuredAppUrl = config('app.url');
            if (!empty($configuredAppUrl) && !str_contains($configuredAppUrl, 'localhost') && !str_contains($configuredAppUrl, '127.0.0.1')) {
                $baseUrl = rtrim($configuredAppUrl, '/');
            }
 
            $appRouteParam = str_replace(' ', '_', $appName);
            $apkDownloadLocation = rtrim($baseUrl, '/') . "/api/v1/mobile-apps/{$appRouteParam}/download-latest";
            $apkSetting = Setting::where('param_name', 'apk_download_location')->first();
            if ($apkSetting && !empty($apkSetting->param_value)) {
                $apkDownloadLocation = $apkSetting->param_value;
            }
 
            // Construct Android Enterprise provisioning QR payload with actual APK checksum
            $qrPayload = [
                'android.app.extra.PROVISIONING_DEVICE_ADMIN_COMPONENT_NAME' => 
                    'com.unibs.mdm/.DeviceAdminReceiver',
                
                'android.app.extra.PROVISIONING_DEVICE_ADMIN_SIGNATURE_CHECKSUM' => 
                    'bDqKUOqObxB1HXnDB9GifXSE57GdTXPM44qglTP7zpU',
                
                'android.app.extra.PROVISIONING_DEVICE_ADMIN_PACKAGE_DOWNLOAD_LOCATION' => 
                    $apkDownloadLocation,
                
                'android.app.extra.PROVISIONING_ADMIN_EXTRAS_BUNDLE' => [
                    'enrollment_token' => $tokenString,
                    'asset_id'         => (int) $asset->id,
                    'policy_id'        => (int) $policyId,
                ]
            ];
 
            $cleanJsonPayload = json_encode($qrPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
 
            // Android Enterprise Provisioning QR Code (encodes entire qr_payload JSON)
            $provisioningQrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=500x500&data=' . urlencode($cleanJsonPayload);
 
            return response()->json([
                'success'             => true,
                'token'               => $tokenString,
                'expires_at'          => $formattedExpiry,
                'asset_id'            => (int) $asset->id,
                'asset_name'          => $asset->asset_name ?: ($asset->brand_name . ' ' . $asset->model_number),
                'policy_id'           => (int) $policyId,
                'download_url'        => $apkDownloadLocation,
                'qr_payload'          => $qrPayload,
                'provisioning_qr_url' => $provisioningQrUrl,
            ], 201);
 
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate enrollment token.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Download the APK file for the given mobile application folder.
     * Path on disk: storage/app/public/mobile-apps/{application}/
     */
    public function downloadLatestApk(Request $request, string $application)
    {
        $folderName = 'Mobile Provisioning';
        $possibleDirs = [
            storage_path("app/public/mobile-apps/{$folderName}"),
            public_path("storage/mobile-apps/{$folderName}"),
            storage_path("app/public/mobile-apps/" . str_replace(' ', '_', $folderName)),
            public_path("storage/mobile-apps/" . str_replace(' ', '_', $folderName)),
            storage_path("app/public/mobile-apps/{$application}"),
            public_path("storage/mobile-apps/{$application}"),
        ];

        foreach ($possibleDirs as $dir) {
            if (File::exists($dir) && File::isDirectory($dir)) {
                $apkFiles = File::glob($dir . '/*.apk');
                if (!empty($apkFiles)) {
                    $apkFile = $apkFiles[0];
                    $fileName = basename($apkFile);

                    return response()->download($apkFile, $fileName, [
                        'Content-Type'        => 'application/vnd.android.package-archive',
                        'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
                    ]);
                }
            }
        }

        // Fallback: Directly stream binary APK from Tools Master
        $masterBaseUrl = rtrim(config('api.base_url', 'http://127.0.0.1:8000'), '/');
        $masterDownloadUrl = "{$masterBaseUrl}/api/MobileApp/" . rawurlencode($application) . "/download-latest";

        $ch = curl_init($masterDownloadUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        $apkBinary = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        curl_close($ch);

        if ($httpCode === 200 && !empty($apkBinary) && !str_contains($contentType, 'json') && !str_contains($contentType, 'html')) {
            return response($apkBinary, 200, [
                'Content-Type'        => 'application/vnd.android.package-archive',
                'Content-Disposition' => 'attachment; filename="mobile-provisioning.apk"',
                'Content-Length'      => strlen($apkBinary),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => "No APK found in 'storage/app/public/mobile-apps/Mobile Provisioning/'.",
        ], 404);
    }
}