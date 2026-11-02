<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AssetMaster;
use App\Models\PulseScreenshot;
use App\Models\PulseUserMapping;
use App\Models\User;
use App\Services\PulseLivestreamTenantService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PulseScreenshotApiController extends Controller
{
    /**
     * Store a pulse screenshot log with file upload.
     * Saved to: storage/app/public/uniview/{client_code}/{asset_user_id}/
     */
    public function store(Request $request): JsonResponse
    {
        PulseLivestreamTenantService::ensureTenantConnection($request);
        $validator = Validator::make($request->all(), [
            'screenshot'     => ['required', 'file', 'mimes:jpeg,jpg,png,webp', 'max:20480'],
            'asset_id'       => ['nullable'],
            'user_id'        => ['nullable'],
            'client_code'    => ['nullable', 'string', 'max:100'],
            'asset_user_id'  => ['nullable', 'string', 'max:255'],
            'logged_in_user' => ['nullable', 'string', 'max:255'],
            'device_name'    => ['nullable', 'string', 'max:255'],
            'capture_time'   => ['nullable', 'string'],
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
                // Fallback to first user in database if running as background service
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

            // 3. Resolve Client Code directly from middleware (or request/session)
            $clientCode = $request->attributes->get('client_code')
                ?? $request->header('X-Client-Code')
                ?? $request->input('client_code')
                ?? session('client_code')
                ?? session('tenant_config.client.client_code');

            if (!$clientCode) {
                $bearer = $request->bearerToken();
                if ($bearer && str_contains($bearer, '::')) {
                    [$tokenClientCode] = explode('::', $bearer, 2);
                    if (!empty($tokenClientCode)) {
                        $clientCode = $tokenClientCode;
                    }
                }
            }

            if (!$clientCode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client code is required.',
                ], 400);
            }

            $cleanClientCode = Str::slug($clientCode, '_');
            if (empty($cleanClientCode)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid client code.',
                ], 400);
            }

            // 4. Resolve Asset User ID / Folder Name
            $userFolder = 'user_' . $userId;
            $userInput = $request->input('asset_user_id') ?? $request->input('logged_in_user');
            if (!empty($userInput)) {
                $cleaned = Str::slug($userInput, '_');
                if (!empty($cleaned)) {
                    $userFolder = $cleaned;
                }
            }

            // Map userFolder (asset_user_id) to registered User in pulse_user_mappings
            $mappedUserId = PulseUserMapping::resolveOrRegister($userFolder, $request->input('hostname') ?? $request->input('machine_name'));
            if ($mappedUserId) {
                $userId = $mappedUserId;
            }

            // 5. Handle File Upload using Laravel Public Storage Disk
            $filePath = '';
            $originalName = '';

            if ($request->hasFile('screenshot')) {
                $file = $request->file('screenshot');
                $originalName = $file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension() ?: 'jpg';
                $fileName = now()->timestamp . '_' . Str::random(8) . '.' . $extension;

                $filePath = $file->storeAs("uniview/{$cleanClientCode}/{$userFolder}", $fileName, 'public');
            }

            // 6. Resolve Capture Time
            $captureTime = $request->input('capture_time') ?? $request->input('captured_at');
            $parsedCaptureTime = $captureTime ? Carbon::parse($captureTime)->setTimezone(config('app.timezone', 'Asia/Kolkata')) : now();

            // 7. Store Record via Eloquent
            $screenshot = PulseScreenshot::create([
                'asset_id'      => $assetId,
                'user_id'       => $userId,
                'asset_user_id' => $userFolder,
                'capture_time'  => $parsedCaptureTime,
                'file_name'     => $originalName ?: basename($filePath),
                'file_path'     => $filePath,
                'created_on'    => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pulse screenshot file uploaded and logged successfully.',
                'data'    => $screenshot,
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save pulse screenshot log.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Retrieve list of pulse screenshots with optional filters.
     */
    public function index(Request $request): JsonResponse
    {
        PulseLivestreamTenantService::ensureTenantConnection($request);
        try {
            $startDate = $request->input('from_date') ?? $request->input('start_date');
            $endDate = $request->input('to_date') ?? $request->input('end_date');

            $results = PulseScreenshot::with('user:id,name,email')
                ->when($request->filled('user_id'), fn($q) => $q->where('user_id', $request->user_id))
                ->when($request->filled('asset_user_id'), fn($q) => $q->where('asset_user_id', $request->asset_user_id))
                ->when($request->filled('asset_id'), fn($q) => $q->where('asset_id', $request->asset_id))
                ->when($startDate, fn($q) => $q->where('capture_time', '>=', Carbon::parse($startDate)->startOfDay()))
                ->when($endDate, fn($q) => $q->where('capture_time', '<=', Carbon::parse($endDate)->endOfDay()))
                ->orderByDesc('capture_time')
                ->paginate((int)$request->input('per_page', 20));

            return response()->json([
                'success' => true,
                'message' => 'Pulse screenshots retrieved successfully.',
                'data'    => $results,
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve pulse screenshots.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}