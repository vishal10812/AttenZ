<?php

namespace App\Console\Commands;

use App\Http\Controllers\AttendanceReportController;
use App\Services\TenantService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class AttendanceMetrics extends Command
{
    protected $signature = 'attendance:metrics {clientCode}';

    protected $description = 'Generate attendance metrics for the previous day';

    public function handle(
        TenantService $tenantService
    ): int {
        $clientCode = $this->argument('clientCode');

        try {

            // Configure tenant
            $tenantService->setTenant($clientCode);

            // Previous day
            $date = Carbon::yesterday()->toDateString();

            $this->info(
                'Generating attendance metrics for: ' . $date
            );

            /*
            |--------------------------------------------------------------------------
            | Generate Metrics
            |--------------------------------------------------------------------------
            */

            $controller = app(
                AttendanceReportController::class
            );

            $controller->generateMetricsForDate($date);

            $this->info(
                'Attendance metrics generated successfully for: ' . $date
            );

            return self::SUCCESS;
        } catch (\Throwable $e) {

            Log::error(
                'Attendance Metrics Command Failed',
                [
                    'client_code' => $clientCode,
                    'date' => Carbon::yesterday()->toDateString(),
                    'error' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]
            );

            $this->error(
                'Attendance metrics generation failed: ' .
                    $e->getMessage()
            );

            return self::FAILURE;
        }
    }
}
