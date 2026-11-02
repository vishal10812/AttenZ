<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class FirebaseService
{
    protected $messaging;

    public function __construct()
    {
        $factory = (new Factory)
            ->withServiceAccount(
                config('firebase.credentials.file')
            );

        $this->messaging = $factory->createMessaging();
    }

    public function sendToMany(
        array $tokens,
        string $title,
        string $body,
        array $data = []
    ): array {

        // Empty token check
        if (empty($tokens)) {
            Log::warning('FIREBASE EMPTY TOKENS', [
                'title' => $title,
                'body' => $body,
                'data' => $data,
            ]);

            return [
                'success_count' => 0,
                'failure_count' => 0,
                'failures' => [],
            ];
        }

        // Remove empty/null tokens
        $tokens = array_values(array_filter($tokens, function ($token) {
            return !empty(trim((string) $token));
        }));

        if (empty($tokens)) {
            Log::warning('FIREBASE TOKENS EMPTY AFTER FILTER', [
                'title' => $title,
                'body' => $body,
                'data' => $data,
            ]);

            return [
                'success_count' => 0,
                'failure_count' => 0,
                'failures' => [],
            ];
        }

        $notification = Notification::create(
            $title,
            $body
        );

        $message = CloudMessage::new()
            ->withNotification($notification)
            ->withData($data);

        $successCount = 0;
        $failureCount = 0;
        $failures = [];

        foreach (array_chunk($tokens, 500) as $chunk) {

            /*
             * IMPORTANT:
             * Full FCM token log nahi karna.
             * Sirf count, length aur start/end check karenge.
             */
            Log::info('FIREBASE TOKEN ACTUAL CHECK', [
                'token_count' => count($chunk),
                'token_length' => strlen((string) ($chunk[0] ?? '')),
                'token_start' => substr((string) ($chunk[0] ?? ''), 0, 10),
                'token_end' => substr((string) ($chunk[0] ?? ''), -10),
            ]);

            try {

                $report = $this->messaging->sendMulticast(
                    $message,
                    $chunk
                );

                $chunkSuccess = $report->successes()->count();
                $chunkFailure = $report->failures()->count();

                $successCount += $chunkSuccess;
                $failureCount += $chunkFailure;

                Log::info('FIREBASE SEND RESULT', [
                    'token_count' => count($chunk),
                    'success_count' => $chunkSuccess,
                    'failure_count' => $chunkFailure,
                ]);

                foreach ($report->failures()->getItems() as $failure) {

                    $failures[] = [
                        'message' => $failure->error()->getMessage(),
                    ];

                    Log::error('FIREBASE SEND FAILURE', [
                        'message' => $failure->error()->getMessage(),
                    ]);
                }

            } catch (\Throwable $e) {

                Log::error('FIREBASE SEND EXCEPTION', [
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]);

                $failureCount += count($chunk);

                foreach ($chunk as $token) {
                    $failures[] = [
                        'message' => $e->getMessage(),
                    ];
                }
            }
        }

        Log::info('FIREBASE FINAL RESULT', [
            'success_count' => $successCount,
            'failure_count' => $failureCount,
            'failure_details' => $failures,
        ]);

        return [
            'success_count' => $successCount,
            'failure_count' => $failureCount,
            'failures' => $failures,
        ];
    }
}