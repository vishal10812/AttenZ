<?php

namespace App\Console\Commands;

use App\Services\TicketEmailService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FetchTicketEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tickets:fetch-emails {--client= : The client code to run checks for} {--limit=20 : Maximum emails to fetch}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Poll configured mailbox (Microsoft Graph or IMAP) and automatically generate or update tickets from incoming emails';

    /**
     * Execute the console command.
     */
    public function handle(TicketEmailService $emailService): int
    {
        $clientCode = $this->option('client');
        $limit      = (int) ($this->option('limit') ?: 20);

        if ($clientCode) {
            return $this->processSingleClient($emailService, $clientCode, $limit);
        }

        // Check if master_db or default connection contains active tenants with configured support mail
        $clients = [];
        $masterConn = config()->has('database.connections.master_db') ? 'master_db' : 'mysql';

        try {
            $masterDb = DB::connection($masterConn);
            if ($masterDb->getSchemaBuilder()->hasTable('unione_clients_master')) {
                $clients = $masterDb->table('unione_clients_master as m')
                    ->join('unione_clients_sys_config as s', 'm.id', '=', 's.client_id')
                    ->where('m.status', 'active')
                    ->whereNotNull('s.support_user')
                    ->where('s.support_user', '!=', '')
                    ->pluck('m.client_code')
                    ->all();
            }
            if (empty($clients) && $masterDb->getSchemaBuilder()->hasTable('ats_clients_master')) {
                $clients = $masterDb->table('ats_clients_master as m')
                    ->join('ats_clients_sys_config as s', 'm.id', '=', 's.client_id')
                    ->where('m.status', 'active')
                    ->whereNotNull('s.support_user')
                    ->where('s.support_user', '!=', '')
                    ->pluck('m.client_code')
                    ->all();
            }
        } catch (\Throwable $e) {
            // Master DB unavailable
        }

        if (empty($clients)) {
            $currentDb = DB::connection()->getDatabaseName();
            if (str_contains($currentDb, '_tools')) {
                $this->warn("Notice: The active database [{$currentDb}] is the master/tools database.");
                $this->line("Tickets must be stored in a tenant database (e.g. ats_user_attenz).");
                $this->line("Please specify your tenant client code, e.g.:");
                $this->info("    php artisan tickets:fetch-emails --client=UNI");
                return Command::SUCCESS;
            }
            return $this->processSingleClient($emailService, null, $limit);
        }

        $this->info("Found " . count($clients) . " active tenant(s): " . implode(', ', $clients));
        $totalProcessed = 0;
        $totalCreated   = 0;
        $totalReplies   = 0;

        foreach ($clients as $client) {
            $this->line("\n------------------------------------------------------------");
            $this->info("--> Processing Tenant [{$client}]...");
            try {
                $stats = $emailService->fetchAndProcessEmails($client, $limit);

                if (($stats['status'] ?? '') === 'skipped') {
                    $this->warn("    Skipped: " . ($stats['message'] ?? 'No configuration found'));
                    continue;
                }

                $supportMail = $stats['support_user'] ?? 'N/A';
                $dbName      = $stats['db_name'] ?? 'N/A';
                $this->info("    Support Mail : {$supportMail} (DB: {$dbName})");
                $this->line("    Processed    : {$stats['processed']}");
                $this->line("    Created      : {$stats['created']}");
                $this->line("    Replies      : {$stats['replies']}");

                $totalProcessed += $stats['processed'];
                $totalCreated   += $stats['created'];
                $totalReplies   += $stats['replies'];

                if (!empty($stats['errors'])) {
                    $this->warn("    Errors encountered (" . count($stats['errors']) . "):");
                    foreach ($stats['errors'] as $err) {
                        $this->error("      * " . $err);
                    }
                }
            } catch (\Throwable $e) {
                $this->error("    Failed to process tenant [{$client}]: " . $e->getMessage());
            }
        }

        $this->line("\n============================================================");
        $this->info("Total Processed: {$totalProcessed} | Total Created: {$totalCreated} | Total Replies: {$totalReplies}");
        return Command::SUCCESS;
    }

    /**
     * Process a single client or current connection.
     */
    protected function processSingleClient(TicketEmailService $emailService, ?string $clientCode, int $limit): int
    {
        $this->info("Checking for incoming support emails" . ($clientCode ? " for client [{$clientCode}]" : "") . "...");

        try {
            $stats = $emailService->fetchAndProcessEmails($clientCode, $limit);

            if (($stats['status'] ?? '') === 'skipped') {
                $this->warn("Skipped: " . ($stats['message'] ?? 'No configuration found'));
                return Command::SUCCESS;
            }

            $supportMail = $stats['support_user'] ?? 'N/A';
            $dbName      = $stats['db_name'] ?? 'N/A';

            $this->info("Completed email processing:");
            $this->line("- Support Mail     : {$supportMail}");
            $this->line("- Database Target  : {$dbName}");
            $this->line("- Emails Processed : {$stats['processed']}");
            $this->line("- New Tickets Made : {$stats['created']}");
            $this->line("- Replies Appended : {$stats['replies']}");

            if (!empty($stats['errors'])) {
                $this->warn("Errors encountered (" . count($stats['errors']) . "):");
                foreach ($stats['errors'] as $err) {
                    $this->error("  * " . $err);
                }
            }

            return Command::SUCCESS;
        } catch (\Throwable $e) {
            $this->error("Failed to fetch tickets from emails: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
