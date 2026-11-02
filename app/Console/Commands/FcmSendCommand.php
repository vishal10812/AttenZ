<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\FcmService;
use Illuminate\Console\Command;

class FcmSendCommand extends Command
{
    protected $signature = 'fcm:send 
                            {token? : The FCM Device registration token}
                            {--user= : Target user ID to send notification to}
                            {--device= : Target Asset/Device ID to send command to}
                            {--command= : MDM Command to dispatch (e.g. LOCK_DEVICE, SYNC_POLICY)}
                            {--title=UNIBS UNIOne Notification : The notification title}
                            {--body=This is a notification test from UNIBS UNIOne : The notification body}
                            {--type=general : The payload type}';

    protected $description = 'Send a Firebase Cloud Messaging (FCM) push notification or MDM command directly from CLI';

    public function handle(FcmService $fcmService): int
    {
        $token = $this->argument('token');
        $userId = $this->option('user');
        $deviceId = $this->option('device');
        $commandName = $this->option('command');
        $title = $this->option('title');
        $body = $this->option('body');
        $type = $this->option('type');

        if (!$token && $deviceId) {
            $device = \App\Models\AssetMaster::where('id', $deviceId)
                ->orWhere('device_imei', $deviceId)
                ->orWhere('device_uuid', $deviceId)
                ->first();

            if (!$device) {
                $this->error("Device with ID/IMEI {$deviceId} not found.");
                return self::FAILURE;
            }

            if (empty($device->fcm_token)) {
                $this->error("Device #{$device->id} has no registered FCM token.");
                return self::FAILURE;
            }

            $token = $device->fcm_token;
            $this->info("Found FCM token for device: #{$device->id} ({$device->asset_name})");

            if ($commandName) {
                $this->info("Dispatching MDM command '{$commandName}' via FCM...");
                $result = $fcmService->sendCommand($token, $commandName, null, $title, $body);
                if ($result['success']) {
                    $this->info("MDM Command sent successfully via FCM!");
                    return self::SUCCESS;
                } else {
                    $this->error("Failed to send MDM command: " . ($result['error'] ?? 'Unknown error'));
                    return self::FAILURE;
                }
            }
        }

        if (!$token && $userId) {
            $user = User::find($userId);
            if (!$user) {
                $this->error("User with ID {$userId} not found.");
                return self::FAILURE;
            }

            if (empty($user->fcm_token)) {
                $this->error("User {$user->name} (ID: {$userId}) has no registered FCM token.");
                return self::FAILURE;
            }

            $token = $user->fcm_token;
            $this->info("Found FCM token for user: {$user->name}");
        }

        if (!$token) {
            $this->error("Please provide an FCM token or use --device={id} or --user={id}.");
            return self::FAILURE;
        }

        $this->info("Sending FCM Notification...");
        $this->line("Title: {$title}");
        $this->line("Body:  {$body}");
        $this->line("Token: " . substr($token, 0, 25) . "...");

        $result = $fcmService->sendNotification($token, $title, $body, [
            'type' => $type,
            'time' => now()->toIso8601String(),
        ]);

        if ($result['success']) {
            $this->info("Notification sent successfully! (HTTP {$result['status']})");
            return self::SUCCESS;
        } else {
            $this->error("Failed to send notification. Status: {$result['status']}");
            if (!empty($result['error'])) {
                $this->line("Error: " . (is_string($result['error']) ? $result['error'] : json_encode($result['error'])));
            }
            return self::FAILURE;
        }
    }
}

