<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Ticket;
use App\Models\SupportGroup;
use App\Services\ServiceDeskMailService;
use App\Services\TenantService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CheckSlaResponse extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tickets:check-sla {--client= : The client code to run checks for}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check unassigned tickets and send warning alerts to L1 group if SLA response deadline is approaching or passed';

    /**
     * Execute the console command.
     *
     * @param ServiceDeskMailService $mailService
     * @return int
     */
    public function handle(ServiceDeskMailService $mailService)
    {
        if (app()->runningInConsole()) {
            $clientCode = $this->option('client');
            if ($clientCode) {
                $configured = false;
                try {
                    $tenantService = app(\App\Services\TenantService::class);
                    $masterToken = $tenantService->getAccessToken($clientCode);
                    $tenant = $tenantService->getTenantConfig($clientCode, $masterToken);
                    $tenantService->configureTenant($tenant);
                    $configured = true;
                } catch (\Throwable $e) {
                    // Try direct master_db fallback
                    try {
                        $masterConn = config()->has('database.connections.master_db') ? 'master_db' : 'mysql';
                        $masterDb = DB::connection($masterConn);
                        $tenantRecord = null;
                        if ($masterDb->getSchemaBuilder()->hasTable('unione_clients_sys_config')) {
                            $tenantRecord = $masterDb->table('unione_clients_sys_config as s')
                                ->join('unione_clients_master as m', 's.client_id', '=', 'm.id')
                                ->where('m.client_code', $clientCode)
                                ->select('s.*', 'm.client_code')
                                ->first();
                        }
                        if (!$tenantRecord && $masterDb->getSchemaBuilder()->hasTable('ats_clients_sys_config')) {
                            $tenantRecord = $masterDb->table('ats_clients_sys_config as s')
                                ->join('ats_clients_master as m', 's.client_id', '=', 'm.id')
                                ->where('m.client_code', $clientCode)
                                ->select('s.*', 'm.client_code')
                                ->first();
                        }

                        if ($tenantRecord && !empty($tenantRecord->db_name)) {
                            $tenantConfig = [
                                'driver'    => 'mysql',
                                'host'      => $tenantRecord->db_host ?: '127.0.0.1',
                                'port'      => $tenantRecord->db_mysql_port ?: 3306,
                                'database'  => $tenantRecord->db_name,
                                'username'  => $tenantRecord->db_username ?: 'root',
                                'password'  => $tenantRecord->db_password ?: '',
                                'charset'   => 'utf8mb4',
                                'collation' => 'utf8mb4_unicode_ci',
                            ];
                            config(['database.connections.tenant' => $tenantConfig]);
                            config(['database.connections.mysql' => $tenantConfig]);
                            DB::purge('tenant');
                            DB::reconnect('tenant');
                            DB::purge('mysql');
                            DB::reconnect('mysql');
                            DB::setDefaultConnection('mysql');
                            $configured = true;
                        }
                    } catch (\Throwable $e2) {
                        // Ignore
                    }
                }

                if (!$configured) {
                    $this->warn("Tenant configuration note: Could not dynamically connect to [{$clientCode}], running on default DB connection.");
                }
            } else {
                $masterConfig = config('database.connections.master_db');
                if ($masterConfig) {
                    config(['database.connections.mysql' => array_merge(
                        config('database.connections.mysql'),
                        $masterConfig
                    )]);
                    DB::purge('mysql');
                    DB::reconnect('mysql');
                }
            }
        }

        $hasColumn = Schema::hasColumn('tickets', 'sla_warning_sent');

        $query = Ticket::whereNull('assigned_to')
            ->whereNotIn('status', ['Resolved', 'Closed', 'Cancelled'])
            ->whereNotNull('response_due_at');

        // Only enforce database single-send flag if not in local development environment
        if ($hasColumn && config('app.env') !== 'local') {
            $query->where('sla_warning_sent', 0);
        }

        $tickets = $query->get();
        $this->info("Checking SLA response times for " . $tickets->count() . " unassigned tickets in database.");

        foreach ($tickets as $ticket) {
            $cacheKey = 'sla_warn_sent_' . $ticket->id;
            
            // Only check cache single-send flag if not in local development environment
            if (config('app.env') !== 'local' && Cache::has($cacheKey)) {
                continue;
            }

            // Fetch the assigned support group of the ticket dynamically
            $assignedGroup = SupportGroup::find($ticket->assigned_group_id);
            if (!$assignedGroup || !$assignedGroup->email) {
                continue; // Skip if no assigned support group or if it has no email configured
            }

            $toEmail = $assignedGroup->email;

            $responseDue = Carbon::parse($ticket->response_due_at);
            $minutesLeft = (int) now()->diffInMinutes($responseDue, false);

            // Trigger alert if 15 minutes or less are left, or already overdue
            if ($minutesLeft <= 15) {
                if ($minutesLeft < 0) {
                    $timeLeft = "Overdue by " . abs($minutesLeft) . " minutes";
                } else {
                    $timeLeft = $minutesLeft . " minutes remaining";
                }

                $this->info("Ticket {$ticket->ticket_no} SLA response warning triggered: {$timeLeft}. Sending email to {$toEmail}.");

                try {
                    $mailable = new \App\Mail\TicketNotificationMail($ticket, 'sla_warning', $timeLeft);
                    $mailService->send($toEmail, $mailable);

                    // Mark as sent in both database and cache
                    Cache::put($cacheKey, true, 86400 * 30);
                    if ($hasColumn) {
                        $ticket->update(['sla_warning_sent' => 1]);
                    }
                } catch (\Throwable $e) {
                    $this->error("Failed to send SLA warning email for ticket {$ticket->ticket_no}: " . $e->getMessage());
                }
            }
        }

        return Command::SUCCESS;
    }
}
