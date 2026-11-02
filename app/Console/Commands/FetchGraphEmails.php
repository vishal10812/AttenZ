<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\ToolsMaster;
use App\Jobs\ProcessGraphEmailJob;
use GuzzleHttp\Client;

class FetchGraphEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'graph:fetch-emails {--client= : The client code to fetch emails for}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Poll Microsoft Graph Inbox for unread support emails and create tickets automatically';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $clientCode = $this->option('client');
        if ($clientCode) {
            $this->processClient($clientCode);
            return Command::SUCCESS;
        }

        $clients = [];

        try {
            if (DB::connection('mysql')->getSchemaBuilder()->hasTable('ats_clients_sys_config')) {
                $ats = DB::connection('mysql')->table('ats_clients_sys_config')->where('status', 1)->get();
                foreach ($ats as $c) {
                    $clients[] = $c->client_code;
                }
            }
            if (DB::connection('mysql')->getSchemaBuilder()->hasTable('lms_clients_sys_config')) {
                $lms = DB::connection('mysql')->table('lms_clients_sys_config')->where('status', 1)->get();
                foreach ($lms as $c) {
                    $clients[] = $c->client_code;
                }
            }
        } catch (\Throwable $e) {
            // Ignored - will fallback to default connection
        }

        if (empty($clients)) {
            $this->processClient(null);
        } else {
            foreach ($clients as $client) {
                $this->processClient($client);
            }
        }

        return Command::SUCCESS;
    }

    protected function processClient($clientCode)
    {
        // 1. Configure Connection Dynamically
        if ($clientCode) {
            try {
                $tenantService = app(\App\Services\TenantService::class);
                $masterToken = $tenantService->getAccessToken($clientCode);
                $tenant = $tenantService->getTenantConfig($clientCode, $masterToken);
                $tenantService->configureTenant($tenant);
            } catch (\Throwable $e) {
                $this->error("Failed to configure tenant connection for [{$clientCode}]: " . $e->getMessage());
                return;
            }
        } else {
            try {
                $currentDb = DB::connection()->getDatabaseName();
                if (strpos($currentDb, '_tools') !== false) {
                    $tenantDb = str_replace('_tools', '_unione', $currentDb);
                    $masterConfig = config('database.connections.mysql');
                    $masterConfig['database'] = $tenantDb;

                    config(['database.connections.mysql' => $masterConfig]);
                    config(['database.connections.tenant' => $masterConfig]);
                    DB::purge('mysql');
                    DB::reconnect('mysql');
                    DB::purge('tenant');
                    DB::reconnect('tenant');
                    DB::setDefaultConnection('mysql');
                }
            } catch (\Throwable $e) {
                // Ignore connection check errors
            }
        }

        // 2. Fetch Tools Master credentials
        $config = ToolsMaster::first();
        $targetMail = !empty($config?->service_desk_email) ? trim($config->service_desk_email) : null;
        if (!$config || !$config->graph_client_id || !$config->graph_client_secret_value || !$targetMail) {
            $this->warn("Skipping: Microsoft Graph app credentials or service_desk_email are not configured.");
            return;
        }

        try {
            $client = new Client();
            $tokenRes = $client->post(
                "https://login.microsoftonline.com/{$config->graph_tenant_id}/oauth2/v2.0/token",
                [
                    'form_params' => [
                        'client_id' => $config->graph_client_id,
                        'client_secret' => $config->graph_client_secret_value,
                        'scope' => 'https://graph.microsoft.com/.default',
                        'grant_type' => 'client_credentials',
                    ],
                ]
            );

            $tokenData = json_decode($tokenRes->getBody(), true);
            $accessToken = $tokenData['access_token'];

            $supportEmail = urlencode($targetMail);
            $msgRes = $client->get(
                "https://graph.microsoft.com/v1.0/users/{$supportEmail}/mailFolders('Inbox')/messages?\$filter=isRead%20eq%20false&\$top=20",
                [
                    'headers' => [
                        'Authorization' => "Bearer {$accessToken}",
                        'Accept' => 'application/json',
                    ],
                ]
            );

            $msgData = json_decode($msgRes->getBody(), true);
            $messages = $msgData['value'] ?? [];

            if (!empty($messages)) {
                $this->info("Found " . count($messages) . " unread message(s) for {$targetMail}.");
                foreach ($messages as $m) {
                    $messageId = $m['id'];
                    $subject = $m['subject'] ?? 'No Subject';
                    $this->info("Processing email: {$subject} ({$messageId})");

                    // Process immediately/synchronously
                    try {
                        ProcessGraphEmailJob::dispatchSync($messageId, $clientCode ?: 'fallback');
                    } catch (\Throwable $e) {
                        $this->error("Error processing email {$messageId}: " . $e->getMessage());
                    }
                }
            }
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $statusCode = $e->getResponse() ? $e->getResponse()->getStatusCode() : 0;
            $body = $e->getResponse() ? (string) $e->getResponse()->getBody() : '';
            if ($statusCode === 404 || strpos($body, 'ErrorInvalidUser') !== false) {
                $this->warn("Mailbox '{$targetMail}' does not exist as an Exchange Online user in Microsoft 365 tenant (ErrorInvalidUser).");
                Log::warning("FetchGraphEmails: Mailbox '{$targetMail}' is not an Exchange Online user in Azure tenant.");
                return;
            }
            Log::error("FetchGraphEmails ClientException for {$targetMail}: " . $e->getMessage());
        } catch (\Throwable $e) {
            Log::error("FetchGraphEmails Error for {$targetMail}: " . $e->getMessage());
        }
    }
}
