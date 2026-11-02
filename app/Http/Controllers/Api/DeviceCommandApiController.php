<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AssetMaster;
use App\Models\DeviceCommand;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;

class DeviceCommandApiController extends Controller
{
    /**
     * Helper to resolve device asset record by asset_id, device_id, imei, uuid, serial_number, or asset_code.
     */
    private function resolveDevice($deviceId): ?AssetMaster
    {
        if (empty($deviceId)) {
            return null;
        }

        return AssetMaster::where('id', $deviceId)
            ->orWhere('device_imei', $deviceId)
            ->orWhere('device_uuid', $deviceId)
            ->orWhere('serial_number', $deviceId)
            ->orWhere('asset_code', $deviceId)
            ->first();
    }

    /**
     * API 5: Create / Push a Command to an Asset / Device.
     */
    public function store(Request $request, $deviceId = null): JsonResponse
    {
        $targetDeviceId = $deviceId 
            ?? $request->input('asset_id') 
            ?? $request->input('device_id') 
            ?? $request->input('device_imei');

        $validator = Validator::make($request->all(), [
            'command'   => ['required', 'string'],
            'asset_id'  => ['nullable'],
            'device_id' => ['nullable'],
        ]);

        if ($validator->fails() || empty($targetDeviceId)) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed. Please provide a valid asset_id or command parameter.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $device = $this->resolveDevice($targetDeviceId);

            if (!$device) {
                return response()->json([
                    'success' => false,
                    'message' => 'Asset or Device not found for identifier: ' . $targetDeviceId,
                ], 404);
            }

            $userId = null;
            try {
                $userId = auth()->id();
            } catch (\Throwable $th) {
                $userId = null;
            }

            $command = DeviceCommand::create([
                'asset_id'        => $device->id,
                'command'         => $request->command,
                'command_payload' => $request->input('payload'),
                'status'          => 'pending',
                'created_by'      => $userId,
                'updated_by'      => $userId,
            ]);

            // Attempt realtime FCM Push delivery if FCM token is present
            $fcmSent = false;
            $fcmResponse = null;
            $fcmToken = $request->input('fcm_token') ?: $device->fcm_token;

            if (!empty($fcmToken)) {
                try {
                    $fcmService = app(\App\Services\FcmCommand::class);
                    $fcmResult = $fcmService->sendCommand(
                        $fcmToken,
                        $request->command,
                        $request->input('payload'),
                        'MDM Device Command',
                        "Command '{$request->command}' dispatched to your device.",
                        $command->id
                    );
                    $fcmSent = (bool) ($fcmResult['success'] ?? false);
                    $fcmResponse = $fcmResult;

                    if ($fcmSent) {
                        $command->update(['status' => 'sent']);
                    }
                } catch (\Throwable $fcmErr) {
                    $fcmResponse = ['error' => $fcmErr->getMessage()];
                }
            }

            return response()->json([
                'success'     => true,
                'command_id'  => (int) $command->id,
                'asset_id'    => (int) $device->id,
                'device_id'   => (int) $device->id,
                'command'     => $command->command,
                'status'      => $command->status,
                'fcm_sent'    => $fcmSent,
                'fcm_details' => $fcmResponse,
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create device command.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Dedicated FCM Command API: Push Command directly via Firebase Cloud Messaging.
     */
    public function fcmCommand(Request $request, $deviceId = null): JsonResponse
    {
        $targetDeviceId = $deviceId 
            ?? $request->input('asset_id') 
            ?? $request->input('device_id') 
            ?? $request->input('device_imei');

        $validator = Validator::make($request->all(), [
            'command'   => ['required', 'string'],
            'fcm_token' => ['nullable', 'string'],
            'payload'   => ['nullable'],
            'title'     => ['nullable', 'string'],
            'body'      => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $device = $targetDeviceId ? $this->resolveDevice($targetDeviceId) : null;
            $fcmToken = $request->input('fcm_token') ?: ($device ? $device->fcm_token : null);

            if (empty($fcmToken)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No FCM token provided or registered for the target device.',
                ], 400);
            }

            $userId = null;
            try {
                $userId = auth()->id();
            } catch (\Throwable $th) {
                $userId = null;
            }

            $command = null;
            if ($device) {
                $command = DeviceCommand::create([
                    'asset_id'        => $device->id,
                    'command'         => $request->command,
                    'command_payload' => $request->input('payload'),
                    'status'          => 'pending',
                    'created_by'      => $userId,
                    'updated_by'      => $userId,
                ]);
            }

            $fcmService = app(\App\Services\FcmCommand::class);
            $fcmResult = $fcmService->sendCommand(
                $fcmToken,
                $request->command,
                $request->input('payload'),
                $request->input('title', 'MDM Device Command'),
                $request->input('body', "Command '{$request->command}' dispatched to your device."),
                $command ? $command->id : null
            );

            if ($command && !empty($fcmResult['success'])) {
                $command->update(['status' => 'sent']);
            }

            return response()->json([
                'success'     => (bool) ($fcmResult['success'] ?? false),
                'command_id'  => $command ? (int) $command->id : null,
                'asset_id'    => $device ? (int) $device->id : null,
                'command'     => $request->command,
                'fcm_status'  => $fcmResult['status'] ?? null,
                'fcm_result'  => $fcmResult,
            ], $fcmResult['success'] ? 200 : 500);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to dispatch FCM command.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * API 6: List / Poll Device Commands (Defaults to pending commands).
     */
    public function index(Request $request, $deviceId = null): JsonResponse
    {
        try {
            $targetDeviceId = $deviceId 
                ?? $request->query('asset_id') 
                ?? $request->input('asset_id') 
                ?? $request->query('device_id') 
                ?? $request->input('device_id')
                ?? $request->query('device_imei')
                ?? $request->input('device_imei');

            $status = $request->query('status', $request->input('status', 'pending'));

            $query = DeviceCommand::query();

            if (!empty($targetDeviceId)) {
                $device = $this->resolveDevice($targetDeviceId);
                if (!$device) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Asset not found for identifier: ' . $targetDeviceId,
                    ], 404);
                }
                $query->where('asset_id', $device->id);
            }

            if ($status !== 'all') {
                $query->where('status', $status);
            }

            $commands = $query->orderBy('id', 'asc')->get()->map(function ($cmd) {
                $item = [
                    'command_id' => (int) $cmd->id,
                    'asset_id'   => (int) $cmd->asset_id,
                    'device_id'  => (int) $cmd->asset_id,
                    'command'    => $cmd->command,
                ];

                if (!empty($cmd->command_payload)) {
                    $item['payload'] = is_string($cmd->command_payload) ? json_decode($cmd->command_payload, true) ?: $cmd->command_payload : $cmd->command_payload;
                }

                return $item;
            });

            return response()->json([
                'commands' => $commands,
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch device commands.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * API 7: Acknowledge Command Execution.
     */
    public function acknowledge(Request $request, $deviceId = null, $commandId = null): JsonResponse
    {
        $targetDeviceId = $deviceId 
            ?? $request->input('asset_id') 
            ?? $request->input('device_id');
        $targetCommandId = $commandId 
            ?? $request->input('command_id');

        $validator = Validator::make($request->all(), [
            'status'     => ['required', 'string', 'in:done,acknowledged,failed,sent'],
            'command_id' => [$commandId ? 'nullable' : 'required'],
            'asset_id'   => ['nullable'],
            'device_id'  => ['nullable'],
        ]);

        if ($validator->fails() || empty($targetCommandId)) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $query = DeviceCommand::where('id', $targetCommandId);

            if (!empty($targetDeviceId)) {
                $device = $this->resolveDevice($targetDeviceId);
                if (!$device) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Asset not found for identifier: ' . $targetDeviceId,
                    ], 404);
                }
                $query->where('asset_id', $device->id);
            }

            $command = $query->first();

            if (!$command) {
                return response()->json([
                    'success' => false,
                    'message' => 'Command not found.',
                ], 404);
            }

            $userId = null;
            try {
                $userId = auth()->id();
            } catch (\Throwable $th) {
                $userId = null;
            }

            $newStatus = $request->input('status', 'done');

            $command->update([
                'status'          => $newStatus,
                'acknowledged_at' => $command->acknowledged_at ?? now(),
                'completed_at'    => ($newStatus === 'done' || $newStatus === 'failed') ? now() : null,
                'updated_by'      => $userId,
            ]);

            return response()->json([
                'success'    => true,
                'command_id' => (int) $command->id,
                'asset_id'   => (int) $command->asset_id,
                'status'     => $command->status,
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to acknowledge command.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}