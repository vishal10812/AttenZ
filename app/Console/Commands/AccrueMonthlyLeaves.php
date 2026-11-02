<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use App\Models\LeaveTransaction;

class AccrueMonthlyLeaves extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'leaves:accrue {--client= : Client code for tenant configuration}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Accrue monthly leaves for all active employees based on leave types configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $clientCode = $this->option('client') 
            ?: config('tenant.client_code') 
            ?: env('TENANT_CLIENT_CODE') 
            ?: env('CLIENT_CODE');

        if ($clientCode) {
            $this->processClient($clientCode);
            return Command::SUCCESS;
        }

        if (session()->has('tenant_config')) {
            try {
                $tenantService = app(\App\Services\TenantService::class);
                $tenantService->configureFromSession();
                $this->info("Processing tenant configured from active session.");
            } catch (\Throwable $e) {
                $this->error("Session tenant configuration failed: " . $e->getMessage());
            }
            $this->runAccrual();
            return Command::SUCCESS;
        }

        $this->processClient(null);
        return Command::SUCCESS;
    }

    protected function processClient(?string $clientCode)
    {
        if ($clientCode && $clientCode !== 'fallback') {
            try {
                $tenantService = app(\App\Services\TenantService::class);
                $tenantService->setTenant($clientCode);
                $this->info("Processing client: [{$clientCode}]");
            } catch (\Throwable $e) {
                $this->error("Tenant configuration failed for [{$clientCode}]: " . $e->getMessage());
                return;
            }
        } else {
            try {
                $currentDb = DB::connection()->getDatabaseName();
                if (strpos($currentDb, '_tools') !== false) {
                    $tenantDb = str_replace('_tools', '_unione', $currentDb);
                    $masterConfig = config('database.connections.mysql');
                    $tenantUser = str_replace('_tools', '_unione', $masterConfig['username'] ?? '');

                    $masterConfig['database'] = $tenantDb;
                    if (!empty($tenantUser)) {
                        $masterConfig['username'] = $tenantUser;
                    }

                    config(['database.connections.mysql' => $masterConfig]);
                    config(['database.connections.tenant' => $masterConfig]);
                    DB::purge('mysql');
                    DB::reconnect('mysql');
                    DB::purge('tenant');
                    DB::reconnect('tenant');
                    DB::setDefaultConnection('mysql');
                    $this->info("Processing default connection mapped to: [{$tenantDb}]");
                }
            } catch (\Throwable $e) {
                $this->error("Fallback database connection failed: " . $e->getMessage());
                return;
            }
        }

        $this->runAccrual();
    }

    protected function runAccrual()
    {

        $users = User::all();
        $currentMonth = now()->month;

        // Determine which accrual types are active this month
        $activeAccrualTypes = ['Monthly'];

        // Quarterly runs in Jan (1), Apr (4), Jul (7), Oct (10)
        if (in_array($currentMonth, [1, 4, 7, 10])) {
            $activeAccrualTypes[] = 'Quarterly';
        }

        // Yearly runs in Jan (1)
        if ($currentMonth === 1) {
            $activeAccrualTypes[] = 'Yearly';
        }

        $leaveTypes = LeaveType::where('status', 'Active')
            ->where('require_balance', 1)
            ->whereIn('accrual_type', $activeAccrualTypes)
            ->get();

        if ($leaveTypes->isEmpty()) {
            $this->info('No active leave types found for accrual this month.');
            return;
        }

        $count = 0;
        foreach ($users as $user) {
            foreach ($leaveTypes as $type) {
                // Find or create user's leave balance record
                $balanceRecord = LeaveBalance::firstOrCreate(
                    [
                        'leave_type_id' => $type->id,
                        'user_id'       => $user->id,
                    ],
                    [
                        'balance'       => 0.00,
                        'created_by'    => $user->id,
                        'updated_by'    => $user->id,
                    ]
                );

                $previousBalance = (float) $balanceRecord->balance;
                $accrualAmount = (float) $type->accrual;
                $newBalance = $previousBalance + $accrualAmount;

                // Enforce max balance limit if set
                if ($type->max_balance > 0 && $newBalance > $type->max_balance) {
                    $newBalance = $type->max_balance;
                    $accrualAmount = $newBalance - $previousBalance;
                }

                if ($accrualAmount > 0) {
                    $balanceRecord->balance = $newBalance;
                    $balanceRecord->updated_by = $user->id;
                    $balanceRecord->save();

                    // Log to leave_transactions
                    LeaveTransaction::create([
                        'user_id'          => $user->id,
                        'leave_type_id'    => $type->id,
                        'transaction_type' => 'credit',
                        'amount'           => $accrualAmount,
                        'previous_balance' => $previousBalance,
                        'current_balance'  => $newBalance,
                        'remarks'          => $type->accrual_type . ' Accrual',
                        'created_by'       => 1, // System admin
                    ]);
                    $count++;
                }
            }
        }

        $this->info("Accrued leaves successfully for {$count} records (Intervals processed: " . implode(', ', $activeAccrualTypes) . ")!");
    }
}