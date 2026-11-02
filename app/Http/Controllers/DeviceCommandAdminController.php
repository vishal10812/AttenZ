<?php

namespace App\Http\Controllers;

use App\Models\AssetMaster;
use App\Models\DeviceCommand;
use App\Models\Policy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;

class DeviceCommandAdminController extends Controller
{
    /**
     * Display the MDM Command Line & Device Command Console Admin Panel.
     */
    public function index(Request $request)
    {
        $devicesQuery = AssetMaster::with(['policy', 'currentAllocation.employee'])->where(function ($q) {
            $q->whereNotNull('device_imei')
              ->orWhere('asset_category', 'Mobile')
              ->orWhereNotNull('policy_id')
              ->orWhereNotNull('device_uuid');
        });

        $devices = (clone $devicesQuery)->orderBy('asset_name')->get();
        $totalDevices = $devices->count();
        
        $onlineDevices = $devices->filter(function ($dev) {
            return $dev->last_seen && $dev->last_seen->diffInMinutes(now()) <= 10;
        })->count();

        // Query Stats
        $stats = [
            'total_devices'   => $totalDevices,
            'online_devices'  => $onlineDevices,
            'offline_devices' => $totalDevices - $onlineDevices,
            'total_commands'  => DeviceCommand::count(),
            'pending'         => DeviceCommand::where('status', 'pending')->count(),
            'acknowledged'    => DeviceCommand::where('status', 'acknowledged')->count(),
            'done'            => DeviceCommand::where('status', 'done')->count(),
            'failed'          => DeviceCommand::where('status', 'failed')->count(),
        ];

        // Filterable Command Logs
        $logsQuery = DeviceCommand::with('device')->orderBy('id', 'desc');

        if ($request->filled('asset_id') || $request->filled('device_id')) {
            $logsQuery->where('asset_id', $request->input('asset_id') ?: $request->input('device_id'));
        }

        if ($request->filled('status')) {
            $logsQuery->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $term = $request->search;
            $logsQuery->where(function ($q) use ($term) {
                $q->where('command', 'like', "%{$term}%")
                  ->orWhere('id', 'like', "%{$term}%")
                  ->orWhereHas('device', function ($dq) use ($term) {
                      $dq->where('asset_name', 'like', "%{$term}%")
                         ->orWhere('device_imei', 'like', "%{$term}%")
                         ->orWhere('model_number', 'like', "%{$term}%");
                  });
            });
        }

        $commands = $logsQuery->paginate(15)->withQueryString();

        return view('mdm.commands', compact('devices', 'stats', 'commands'));
    }

    /**
     * Dispatch command(s) to single, multiple, or all active devices.
     */
    public function dispatchCommand(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'device_target' => ['required'], // 'all', single ID, or array of IDs
            'command'       => ['required', 'string', 'max:100'],
            'payload'       => ['nullable'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide valid command parameters.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $target = $request->input('device_target');
            $deviceIds = [];

            if ($target === 'all') {
                $deviceIds = AssetMaster::whereNotNull('device_imei')
                    ->orWhere('asset_category', 'Mobile')
                    ->orWhereNotNull('policy_id')
                    ->pluck('id')
                    ->toArray();
            } elseif (is_array($target)) {
                $deviceIds = array_map('intval', $target);
            } else {
                $deviceIds = [(int) $target];
            }

            if (empty($deviceIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No target devices selected.',
                ], 400);
            }

            // Parse payload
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

            $dispatchedCount = 0;
            $commandName = strtoupper(trim($request->command));

            $fcmPushedCount = 0;
            foreach ($deviceIds as $devId) {
                $dev = AssetMaster::find($devId);
                if (!$dev) continue;

                $cmd = DeviceCommand::create([
                    'asset_id'        => $dev->id,
                    'command'         => $commandName,
                    'command_payload' => $payload,
                    'status'          => 'pending',
                    'created_by'      => $userId,
                    'updated_by'      => $userId,
                ]);
                $dispatchedCount++;

                // Realtime FCM push
                if (!empty($dev->fcm_token)) {
                    try {
                        $fcmService = app(\App\Services\FcmCommand::class);
                        $res = $fcmService->sendCommand(
                            $dev->fcm_token,
                            $commandName,
                            $payload,
                            'MDM Device Command',
                            "Command '{$commandName}' dispatched to your device.",
                            $cmd->id
                        );
                        if (!empty($res['success'])) {
                            $cmd->update(['status' => 'sent']);
                            $fcmPushedCount++;
                        }
                    } catch (\Throwable $th) {
                        // Keep pending for polling
                    }
                }
            }

            return response()->json([
                'success'          => true,
                'message'          => "Command '{$commandName}' successfully queued for {$dispatchedCount} device(s) ({$fcmPushedCount} sent via FCM).",
                'dispatched_count' => $dispatchedCount,
                'fcm_pushed_count' => $fcmPushedCount,
                'command'          => $commandName,
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to dispatch command: ' . $e->getMessage(),
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get live command logs via AJAX JSON.
     */
    public function getLogs(Request $request): JsonResponse
    {
        $query = DeviceCommand::with('device')->orderBy('id', 'desc');

        if ($request->filled('asset_id') || $request->filled('device_id')) {
            $query->where('asset_id', $request->input('asset_id') ?: $request->input('device_id'));
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $logs = $query->limit(50)->get()->map(function ($cmd) {
            $dev = $cmd->device;
            return [
                'id'               => (int) $cmd->id,
                'device_id'        => (int) $cmd->asset_id,
                'asset_id'         => (int) $cmd->asset_id,
                'device_name'      => $dev ? ($dev->asset_name ?: $dev->brand_name . ' ' . $dev->model_number) : 'Asset #' . $cmd->asset_id,
                'device_imei'      => $dev ? ($dev->device_imei ?: $dev->serial_number ?: 'N/A') : 'N/A',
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
            'success' => true,
            'logs'    => $logs,
        ]);
    }

    /**
     * Retry or re-dispatch an existing command.
     */
    public function retryCommand(DeviceCommand $command): JsonResponse
    {
        try {
            $command->update([
                'status'          => 'pending',
                'acknowledged_at' => null,
                'completed_at'    => null,
                'updated_at'      => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => "Command #{$command->id} ({$command->command}) re-queued for execution.",
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retry command.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cancel a pending command.
     */
    public function cancelCommand(DeviceCommand $command): JsonResponse
    {
        try {
            if ($command->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot cancel a command that is already '{$command->status}'.",
                ], 400);
            }

            $command->update([
                'status'       => 'failed',
                'completed_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => "Command #{$command->id} has been cancelled.",
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel command.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Manually Acknowledge / Update command execution status (API 7 test).
     */
    public function ackCommand(Request $request, DeviceCommand $command): JsonResponse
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
            $status = $request->status;
            $now = now();

            $command->update([
                'status'          => $status,
                'acknowledged_at' => $command->acknowledged_at ?? $now,
                'completed_at'    => in_array($status, ['done', 'failed']) ? $now : $command->completed_at,
            ]);

            return response()->json([
                'success'    => true,
                'message'    => "Command #{$command->id} marked as '{$status}'.",
                'command_id' => (int) $command->id,
                'status'     => $command->status,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update command status.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get live heartbeat telemetry for a device (API 8).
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

        $device->loadMissing(['policy', 'currentAllocation.employee']);
        $allocatedUser = ($device->currentAllocation && $device->currentAllocation->employee) ? $device->currentAllocation->employee->name : 'Unallocated';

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
            'allocated_user'   => $allocatedUser,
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
     * Interactive Web CLI Terminal Command Executor.
     */
    public function cliExecute(Request $request): JsonResponse
    {
        $rawInput = trim($request->input('command_string', ''));

        if (empty($rawInput)) {
            return response()->json([
                'output' => "Please enter a valid command. Type 'help' for available commands.\n",
            ]);
        }

        $tokens = preg_split('/\s+/', $rawInput);
        $action = strtolower($tokens[0]);

        switch ($action) {
            case 'help':
                $output = "===============================================================\n"
                        . "  UNIOne MDM Remote Command Line Interface (CLI v1.0)\n"
                        . "===============================================================\n\n"
                        . "STANDARD MDM DEVICE COMMANDS:\n"
                        . "  ring <dev_id> [sec]         RING_DEVICE    - Siren on 100% vol (Payload: {\"duration\": 60})\n"
                        . "  stop-ring <dev_id>          STOP_RING      - Silence active siren alarm (Payload: {})\n"
                        . "  lockdown <dev_id> [msg]     BLOCK_DEVICE   - Lockdown screen notice (Payload: {\"message\": ...})\n"
                        . "  unlock <dev_id>             UNBLOCK_DEVICE - Release lockdown / normal mode (Payload: {})\n"
                        . "  lock <dev_id>               LOCK_DEVICE    - Lock screen immediately (Payload: {})\n"
                        . "  wipe <dev_id>               WIPE_DEVICE    - Factory Reset entire device (Payload: {})\n"
                        . "  sync <dev_id>               SYNC_POLICY    - Fetch & apply latest policy (Payload: {})\n\n"
                        . "SYSTEM & TELEMETRY COMMANDS:\n"
                        . "  devices                     List all enrolled devices, assigned users & status\n"
                        . "  ping <dev_id>               Check live heartbeat telemetry for a device\n"
                        . "  heartbeat <dev_id> [bat%]   Trigger/Sync live heartbeat (API 8)\n"
                        . "  push <dev_id> <CMD> [JSON]  Dispatch custom command with payload\n"
                        . "  logs [dev_id]               Show recent command execution history\n"
                        . "  ack <cmd_id> <done|fail>    Acknowledge command execution status\n"
                        . "  clear                       Clear the terminal screen\n"
                        . "===============================================================\n";
                break;

            case 'devices':
            case 'ls':
                $devices = AssetMaster::with(['policy', 'currentAllocation.employee'])
                    ->where(function ($q) {
                        $q->whereNotNull('device_imei')
                          ->orWhere('asset_category', 'Mobile')
                          ->orWhereNotNull('policy_id');
                    })
                    ->orderBy('id')
                    ->get();

                if ($devices->isEmpty()) {
                    $output = "No enrolled devices found in database.\n";
                } else {
                    $output = sprintf("%-5s | %-18s | %-16s | %-16s | %-16s | %-7s | %-7s\n", "ID", "MODEL / ASSET", "IMEI", "ALLOCATED USER", "POLICY", "BATTERY", "STATUS");
                    $output .= str_repeat("-", 100) . "\n";
                    foreach ($devices as $d) {
                        $isOnline = ($d->last_seen && $d->last_seen->diffInMinutes(now()) <= 10) ? 'ONLINE' : 'OFFLINE';
                        $battery = $d->battery_percent !== null ? $d->battery_percent . '%' : 'N/A';
                        $title = substr($d->asset_name ?: $d->brand_name . ' ' . $d->model_number, 0, 18);
                        $imei = substr($d->device_imei ?: $d->serial_number ?: 'N/A', 0, 16);
                        $policyName = substr($d->policy ? $d->policy->policy_name : 'No Policy', 0, 16);
                        $allocUser = substr(($d->currentAllocation && $d->currentAllocation->employee) ? $d->currentAllocation->employee->name : 'Unallocated', 0, 16);
                        $output .= sprintf("%-5d | %-18s | %-16s | %-16s | %-16s | %-7s | %-7s\n", $d->id, $title, $imei, $allocUser, $policyName, $battery, $isOnline);
                    }
                    $output .= "\nTotal: " . $devices->count() . " device(s) enrolled.\n";
                }
                break;

            case 'ping':
                $devId = $tokens[1] ?? null;
                if (!$devId) {
                    $output = "Error: Missing device / asset ID. Usage: ping <asset_id|device_id|imei>\n";
                    break;
                }
                $dev = AssetMaster::where('id', $devId)
                    ->orWhere('device_imei', $devId)
                    ->orWhere('device_uuid', $devId)
                    ->orWhere('serial_number', $devId)
                    ->orWhere('asset_code', $devId)
                    ->first();
                if (!$dev) {
                    $output = "Error: Device / Asset '{$devId}' not found.\n";
                    break;
                }
                $isOnline = ($dev->last_seen && $dev->last_seen->diffInMinutes(now()) <= 10) ? 'ONLINE (Live)' : 'OFFLINE';
                $output = "DEVICE / ASSET #{$dev->id} STATUS:\n"
                        . "  Asset Code:  " . ($dev->asset_code ?: 'N/A') . "\n"
                        . "  Model:       " . ($dev->asset_name ?: $dev->brand_name . ' ' . $dev->model_number) . "\n"
                        . "  IMEI:        " . ($dev->device_imei ?: 'N/A') . "\n"
                        . "  Battery:     " . ($dev->battery_percent !== null ? $dev->battery_percent . '%' : 'N/A') . "\n"
                        . "  Status:      " . $isOnline . "\n"
                        . "  Last Seen:   " . ($dev->last_seen ? $dev->last_seen->diffForHumans() . ' (' . $dev->last_seen . ')' : 'Never') . "\n";
                break;

            case 'heartbeat':
            case 'pulse':
                $devId = $tokens[1] ?? null;
                $batteryInput = isset($tokens[2]) && is_numeric($tokens[2]) ? (int) $tokens[2] : null;

                if (!$devId) {
                    $output = "Error: Missing device ID. Usage: heartbeat <dev_id> [battery_percent]\n";
                    break;
                }
                $dev = AssetMaster::where('id', $devId)
                    ->orWhere('device_imei', $devId)
                    ->orWhere('device_uuid', $devId)
                    ->orWhere('serial_number', $devId)
                    ->orWhere('asset_code', $devId)
                    ->first();
                if (!$dev) {
                    $output = "Error: Device #{$devId} not found.\n";
                    break;
                }

                $battery = $batteryInput !== null ? min(100, max(1, $batteryInput)) : ($dev->battery_percent ?? rand(75, 95));
                $dev->update([
                    'battery_percent' => $battery,
                    'is_online'       => true,
                    'last_seen'       => now(),
                ]);

                $output = "HEARTBEAT TELEMETRY UPDATED (API 8):\n"
                        . "  Device:      #{$dev->id} (" . ($dev->asset_name ?: $dev->brand_name . ' ' . $dev->model_number) . ")\n"
                        . "  IMEI:        " . ($dev->device_imei ?: 'N/A') . "\n"
                        . "  Status:      ONLINE (Active)\n"
                        . "  Battery:     {$battery}%\n"
                        . "  Timestamp:   " . now()->toDateTimeString() . "\n"
                        . "[OK] Device Heartbeat synchronized successfully.\n";
                break;

            case 'ring':
            case 'stop-ring':
            case 'stop_ring':
            case 'stopring':
            case 'lockdown':
            case 'block':
            case 'release':
            case 'release-lockdown':
            case 'unlock':
            case 'unblock':
            case 'lock':
            case 'wipe':
            case 'sync':
                $devId = $tokens[1] ?? null;
                if (!$devId) {
                    $output = "Error: Missing device ID. Usage: {$action} <device_id>\n";
                    break;
                }
                $dev = AssetMaster::where('id', $devId)
                    ->orWhere('device_imei', $devId)
                    ->orWhere('device_uuid', $devId)
                    ->orWhere('serial_number', $devId)
                    ->orWhere('asset_code', $devId)
                    ->first();
                if (!$dev) {
                    $output = "Error: Device #{$devId} not found.\n";
                    break;
                }

                $cmdName = 'SYNC_POLICY';
                $payload = null;

                if ($action === 'ring') {
                    $cmdName = 'RING_DEVICE';
                    $duration = isset($tokens[2]) && is_numeric($tokens[2]) ? (int) $tokens[2] : 60;
                    $payload = ['duration' => $duration];
                } elseif ($action === 'stop-ring' || $action === 'stop_ring' || $action === 'stopring') {
                    $cmdName = 'STOP_RING';
                    $payload = (object)[];
                } elseif ($action === 'lockdown' || $action === 'block') {
                    $cmdName = 'BLOCK_DEVICE';
                    $msg = isset($tokens[2]) ? implode(' ', array_slice($tokens, 2)) : 'Device Locked by Admin';
                    $payload = ['message' => $msg];
                } elseif ($action === 'release' || $action === 'release-lockdown' || $action === 'unlock' || $action === 'unblock') {
                    $cmdName = 'UNBLOCK_DEVICE';
                    $payload = (object)[];
                } elseif ($action === 'lock') {
                    $cmdName = 'LOCK_DEVICE';
                    $payload = (object)[];
                } elseif ($action === 'wipe') {
                    $cmdName = 'WIPE_DEVICE';
                    $payload = (object)[];
                } elseif ($action === 'sync') {
                    $cmdName = 'SYNC_POLICY';
                    $payload = (object)[];
                }

                $cmd = DeviceCommand::create([
                    'device_id'       => $dev->id,
                    'command'         => $cmdName,
                    'command_payload' => $payload,
                    'status'          => 'pending',
                    'created_by'      => auth()->id(),
                    'updated_by'      => auth()->id(),
                ]);

                // Realtime FCM Push
                $fcmSent = false;
                if (!empty($dev->fcm_token)) {
                    try {
                        $fcmService = app(\App\Services\FcmCommand::class);
                        $res = $fcmService->sendCommand(
                            $dev->fcm_token,
                            $cmdName,
                            $payload,
                            'MDM Device Command',
                            "Command '{$cmdName}' dispatched to your device.",
                            $cmd->id
                        );
                        if (!empty($res['success'])) {
                            $cmd->update(['status' => 'sent']);
                            $fcmSent = true;
                        }
                    } catch (\Throwable $th) {
                        // Keep pending for polling
                    }
                }

                $fcmInfo = $fcmSent ? ' [FCM Push Dispatched ⚡]' : ' [Queued for Device Polling 🕒]';
                $output = "[OK] Command '{$cmdName}' (ID #{$cmd->id}) queued for Device #{$dev->id} ({$dev->model_number}){$fcmInfo}.\n";
                break;

            case 'push':
                $devId = $tokens[1] ?? null;
                $cmdName = strtoupper($tokens[2] ?? '');
                $jsonPart = isset($tokens[3]) ? implode(' ', array_slice($tokens, 3)) : null;

                if (!$devId || !$cmdName) {
                    $output = "Error: Usage: push <device_id> <COMMAND_NAME> [optional_json_payload]\n";
                    break;
                }
                $dev = AssetMaster::find($devId);
                if (!$dev) {
                    $output = "Error: Device #{$devId} not found.\n";
                    break;
                }

                $payload = null;
                if ($jsonPart) {
                    $payload = json_decode($jsonPart, true);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $payload = ['raw' => $jsonPart];
                    }
                }

                $cmd = DeviceCommand::create([
                    'device_id'       => $dev->id,
                    'command'         => $cmdName,
                    'command_payload' => $payload,
                    'status'          => 'pending',
                    'created_by'      => auth()->id(),
                    'updated_by'      => auth()->id(),
                ]);
                $output = "[OK] Custom Command '{$cmdName}' (ID #{$cmd->id}) queued for Device #{$dev->id}.\n";
                break;

            case 'logs':
                $devId = $tokens[1] ?? null;
                $query = DeviceCommand::with('device')->orderBy('id', 'desc')->limit(15);
                if ($devId && is_numeric($devId)) {
                    $query->where('device_id', $devId);
                }
                $cmds = $query->get();

                if ($cmds->isEmpty()) {
                    $output = "No command logs found.\n";
                } else {
                    $output = sprintf("%-6s | %-9s | %-18s | %-12s | %-15s\n", "CMD ID", "DEV ID", "COMMAND", "STATUS", "DISPATCHED");
                    $output .= str_repeat("-", 70) . "\n";
                    foreach ($cmds as $c) {
                        $output .= sprintf("%-6d | #%-8d | %-18s | %-12s | %-15s\n", $c->id, $c->device_id, substr($c->command, 0, 18), strtoupper($c->status), $c->created_at ? $c->created_at->diffForHumans() : 'N/A');
                    }
                }
                break;

            case 'ack':
                $cmdId = $tokens[1] ?? null;
                $statusInput = strtolower($tokens[2] ?? 'done');
                $status = in_array($statusInput, ['done', 'ok', 'success', 'executed']) ? 'done' : 'failed';

                if (!$cmdId) {
                    $output = "Error: Usage: ack <command_id> [done|failed]\n";
                    break;
                }
                $cmd = DeviceCommand::find($cmdId);
                if (!$cmd) {
                    $output = "Error: Command #{$cmdId} not found.\n";
                    break;
                }
                $cmd->update([
                    'status'          => $status,
                    'acknowledged_at' => $cmd->acknowledged_at ?? now(),
                    'completed_at'    => now(),
                ]);
                $output = "[OK] Command #{$cmd->id} marked as '{$status}'.\n";
                break;

            case 'clear':
                $output = "CLEAR";
                break;

            default:
                $output = "Unknown command: '{$tokens[0]}'. Type 'help' for a list of available commands.\n";
                break;
        }

        return response()->json([
            'output' => $output,
        ]);
    }
}