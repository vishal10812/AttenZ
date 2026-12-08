<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Throwable;

class DeleteExpiredScreenshotsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        try {
            // Fetch retention days dynamically from settings table
            $retentionDays = DB::table('settings')
                ->where('param_name', 'screenshot_retention_days')
                ->value('param_value');

            // Validate retention setting
            if (!is_numeric($retentionDays) || (int) $retentionDays < 1) {
                Log::warning(
                    'Screenshot cleanup skipped: Invalid retention setting.',
                    ['retention_days' => $retentionDays]
                );

                return;
            }

            $retentionDays = (int) $retentionDays;

            // Calculate expiry date
            $cutoffDate = now()->subDays($retentionDays);

            $deletedFiles = 0;
            $deletedRecords = 0;
            $failedFiles = 0;

            Log::info('Screenshot cleanup started', [
                'retention_days' => $retentionDays,
                'cutoff_date' => $cutoffDate->toDateTimeString(),
            ]);

            // Process expired screenshots in batches
            DB::table('pulse_screenshot')
                ->where('capture_time', '<', $cutoffDate)
                ->orderBy('id')
                ->chunkById(200, function ($screenshots) use (
                    &$deletedFiles,
                    &$deletedRecords,
                    &$failedFiles
                ) {
                    foreach ($screenshots as $screenshot) {
                        try {
                            // Normalize file path
                            $filePath = trim(
                                str_replace(
                                    '\\',
                                    '/',
                                    (string) $screenshot->file_path
                                ),
                                '/'
                            );

                            // Allow only files inside Uniview directory
                            if (
                                $filePath === '' ||
                                str_contains($filePath, '..') ||
                                !str_starts_with($filePath, 'uniview/uni/')
                            ) {
                                Log::warning('Invalid screenshot path skipped', [
                                    'id' => $screenshot->id,
                                    'path' => $filePath,
                                ]);

                                $failedFiles++;
                                continue;
                            }

                            $disk = Storage::disk('public');

                            // Delete physical screenshot first
                            if ($disk->exists($filePath)) {
                                $deleted = $disk->delete($filePath);

                                if (!$deleted) {
                                    $failedFiles++;

                                    Log::error('Screenshot file deletion failed', [
                                        'id' => $screenshot->id,
                                        'path' => $filePath,
                                    ]);

                                    continue;
                                }

                                $deletedFiles++;
                            }

                            // Delete database record after successful
                            // file deletion or if file is already missing
                            DB::table('pulse_screenshot')
                                ->where('id', $screenshot->id)
                                ->delete();

                            $deletedRecords++;

                        } catch (Throwable $e) {
                            $failedFiles++;

                            Log::error('Screenshot deletion failed', [
                                'id' => $screenshot->id,
                                'path' => $screenshot->file_path,
                                'error' => $e->getMessage(),
                            ]);
                        }
                    }
                }, 'id');

            // Log cleanup summary
            Log::info('Screenshot cleanup completed', [
                'retention_days' => $retentionDays,
                'deleted_files' => $deletedFiles,
                'deleted_records' => $deletedRecords,
                'failed_files' => $failedFiles,
            ]);

        } catch (Throwable $e) {
            Log::error('Screenshot cleanup job failed', [
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}