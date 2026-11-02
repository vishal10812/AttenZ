<?php

namespace App\Services;

use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class FcmCommand
{
    /**
     * Get Google OAuth access token with Firebase Messaging scope.
     */
    public function getAccessToken(): ?string
    {
        $cachedToken = Cache::get('fcm_google_access_token');
        if (!empty($cachedToken)) {
            return $cachedToken;
        }

        $credentialsRelative = env('FIREBASE_CREDENTIALS', 'storage/app/firebase/service-account.json');
        $credentialsPath = base_path($credentialsRelative);

        if (!file_exists($credentialsPath)) {
            $fallbackPath = storage_path('app/firebase/service-account.json');
            if (file_exists($fallbackPath)) {
                $credentialsPath = $fallbackPath;
            } else {
                Log::error("FCM Service Error: Credentials file not found at {$credentialsPath} or {$fallbackPath}");
                return null;
            }
        }

        try {
            $credentials = new ServiceAccountCredentials(
                ['https://www.googleapis.com/auth/firebase.messaging'],
                $credentialsPath
            );

            $authToken = $credentials->fetchAuthToken();
            $accessToken = $authToken['access_token'] ?? null;

            if (!empty($accessToken)) {
                $expiresIn = isset($authToken['expires_in']) ? ((int) $authToken['expires_in'] - 300) : 3300;
                Cache::put('fcm_google_access_token', $accessToken, max(60, $expiresIn));
            }

            return $accessToken;
        } catch (\Throwable $e) {
            Log::error("FCM OAuth Token Generation Error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Send notification to a single FCM device token.
     */
    public function sendNotification(
        string $fcmToken,
        string $title,
        string $body,
        array $data = []
    ): array {
        if (empty($fcmToken)) {
            return [
                'success'  => false,
                'status'   => 400,
                'response' => null,
                'error'    => 'Empty FCM token provided.',
            ];
        }

        $token = $this->getAccessToken();
        if (!$token) {
            return [
                'success'  => false,
                'status'   => 500,
                'response' => null,
                'error'    => 'Could not generate Google OAuth access token for FCM.',
            ];
        }

        $projectId = env('FIREBASE_PROJECT_ID', 'unibs-apps');

        try {
            $response = Http::withToken($token)
                ->post(
                    "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send",
                    [
                        'message' => [
                            'token' => $fcmToken,

                            'notification' => [
                                'title' => $title,
                                'body'  => $body,
                            ],

                            'data' => array_map(
                                fn($value) => is_scalar($value) ? (string) $value : json_encode($value),
                                $data
                            ),
                        ],
                    ]
                );

            $isSuccess = $response->successful();

            if (!$isSuccess) {
                Log::warning("FCM Send Failed for token [{$fcmToken}]: " . $response->body());
            }

            return [
                'success'  => $isSuccess,
                'status'   => $response->status(),
                'response' => $response->json(),
                'error'    => $isSuccess ? null : $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("FCM HTTP Request Error: " . $e->getMessage());
            return [
                'success'  => false,
                'status'   => 500,
                'response' => null,
                'error'    => $e->getMessage(),
            ];
        }
    }

    /**
     * Send MDM Device Command directly via FCM.
     */
    public function sendCommand(
        string $fcmToken,
        string $command,
        $payload = null,
        ?string $title = null,
        ?string $body = null,
        ?int $commandId = null
    ): array {
        $data = [
            'type'            => 'mdm_command',
            'command'         => strtoupper(trim($command)),
            'command_id'      => (string) ($commandId ?? time()),
            'timestamp'       => (string) now()->timestamp,
        ];

        if (!empty($payload)) {
            $data['payload'] = is_scalar($payload) ? (string) $payload : json_encode($payload);
        }

        $notifTitle = $title ?? 'MDM System Command';
        $notifBody = $body ?? "Device command '{$command}' received.";

        return $this->sendNotification($fcmToken, $notifTitle, $notifBody, $data);
    }

    /**
     * Send command to an AssetMaster device model directly.
     */
    public function sendToDevice(
        \App\Models\AssetMaster $device,
        string $command,
        $payload = null,
        ?int $commandId = null
    ): array {
        if (empty($device->fcm_token)) {
            return [
                'success'  => false,
                'status'   => 400,
                'response' => null,
                'error'    => "Device #{$device->id} has no registered FCM token.",
            ];
        }

        return $this->sendCommand(
            $device->fcm_token,
            $command,
            $payload,
            'MDM Device Command',
            "Command '{$command}' dispatched to your device.",
            $commandId
        );
    }

    /**
     * Send notification to multiple FCM device tokens.
     */
    public function sendToMany(
        array $tokens,
        string $title,
        string $body,
        array $data = []
    ): array {
        $cleanTokens = array_values(array_unique(array_filter($tokens)));

        if (empty($cleanTokens)) {
            return [
                'success_count' => 0,
                'failure_count' => 0,
                'total'         => 0,
                'results'       => [],
            ];
        }

        $successCount = 0;
        $failureCount = 0;
        $results = [];

        foreach ($cleanTokens as $token) {
            $result = $this->sendNotification($token, $title, $body, $data);
            $results[] = [
                'token'   => $token,
                'success' => $result['success'],
                'status'  => $result['status'],
                'error'   => $result['error'] ?? null,
            ];

            if ($result['success']) {
                $successCount++;
            } else {
                $failureCount++;
            }
        }

        return [
            'success_count' => $successCount,
            'failure_count' => $failureCount,
            'total'         => count($cleanTokens),
            'results'       => $results,
        ];
    }
}