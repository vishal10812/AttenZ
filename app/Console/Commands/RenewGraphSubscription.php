<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\ToolsMaster;
use GuzzleHttp\Client;
use Carbon\Carbon;

class RenewGraphSubscription extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'graph:renew-subscriptions {--client= : The client code to renew subscription for}';

    protected $aliases = ['graph:renew-subscription'];

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check and renew Microsoft Graph email webhook subscriptions for all tenant databases';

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
            // Process on current default connection (e.g. UAT standalone database)
            $this->processClient(null);
        } else {
            $this->info("Found " . count($clients) . " client(s) to process Graph subscriptions.");
            foreach ($clients as $client) {
                $this->processClient($client);
            }
        }

        return Command::SUCCESS;
    }

    protected function processClient($clientCode)
    {
        $this->info("Processing client: " . ($clientCode ?: '[Default Connection]'));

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
            // Fallback: Only override connection if running on 'unibs_tools' (admin database) locally
            try {
                $currentDb = DB::connection()->getDatabaseName();
                if ($currentDb === 'unibs_tools') {
                    $masterConfig = config('database.connections.master_db');
                    if (!$masterConfig || ($masterConfig['database'] ?? '') === 'unibs_tools') {
                        $masterConfig = [
                            'driver'    => 'mysql',
                            'host'      => env('MASTER_DB_HOST', env('DB_HOST', '127.0.0.1')),
                            'port'      => env('MASTER_DB_PORT', env('DB_PORT', '3306')),
                            'database'  => env('MASTER_DB_DATABASE', env('DB_DATABASE', '')),
                            'username'  => env('MASTER_DB_USERNAME', env('DB_USERNAME', 'root')),
                            'password'  => env('MASTER_DB_PASSWORD', env('DB_PASSWORD', '')),
                            'charset'   => 'utf8mb4',
                            'collation' => 'utf8mb4_unicode_ci',
                            'strict'    => true,
                        ];
                    }
                    config(['database.connections.mysql' => array_merge(
                        config('database.connections.mysql') ?? [],
                        $masterConfig
                    )]);
                    config(['database.connections.tenant' => array_merge(
                        config('database.connections.tenant') ?? [],
                        $masterConfig
                    )]);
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
        if (!$config || !$config->graph_client_id || !$config->graph_client_secret_value || !$config->support_user) {
            $this->warn("Skipping: Microsoft Graph app credentials or support email address are not configured.");
            return;
        }

        $subscriptionId = $config->graph_subscription_id;
        $expiry = $config->graph_subscription_expiry;

        $needsRenewal = false;
        if (!$subscriptionId || !$expiry) {
            $needsRenewal = true;
        } else {
            try {
                $expiryTime = Carbon::parse($expiry);
                // Renew if expiring in less than 24 hours
                if (now()->addHours(24)->greaterThanOrEqualTo($expiryTime)) {
                    $needsRenewal = true;
                }
            } catch (\Throwable $e) {
                $needsRenewal = true;
            }
        }

        if (!$needsRenewal) {
            $this->info("Subscription {$subscriptionId} is active. Expiry: {$expiry}");
            return;
        }

        // 3. Renew or Create Microsoft Graph Subscription
        try {
            $accessToken = $this->getGraphAccessToken($config);
            $newExpiry = now()->addMinutes(4200)->setTimezone('UTC')->format('Y-m-d\TH:i:s\Z');

            if ($subscriptionId) {
                $this->info("Attempting to renew subscription: {$subscriptionId}");
                $success = $this->renewSubscription($subscriptionId, $newExpiry, $accessToken);
                if ($success) {
                    $config->update(['graph_subscription_expiry' => $newExpiry]);
                    $this->info("Subscription {$subscriptionId} successfully renewed until {$newExpiry}");
                    return;
                }
                $this->warn("Patch renewal failed. Will attempt to recreate subscription.");
            }

            // Create new subscription
            $this->info("Creating new subscription...");
            $subData = $this->createSubscription($config, $clientCode, $newExpiry, $accessToken);
            if ($subData && isset($subData['id'])) {
                $config->update([
                    'graph_subscription_id'     => $subData['id'],
                    'graph_subscription_expiry' => $newExpiry
                ]);
                $this->info("Created subscription: {$subData['id']} expiring at {$newExpiry}");
            }
        } catch (\Throwable $e) {
            $this->error("Error creating/renewing Graph subscription: " . $e->getMessage());
            Log::error("RenewGraphSubscription Error", ['error' => $e->getMessage()]);
        }
    }

    protected function getGraphAccessToken($config)
    {
        $client = new Client();
        $response = $client->post(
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

        $body = json_decode($response->getBody(), true);
        return $body['access_token'];
    }

    protected function renewSubscription($id, $newExpiry, $accessToken)
    {
        try {
            $client = new Client();
            $client->patch(
                "https://graph.microsoft.com/v1.0/subscriptions/{$id}",
                [
                    'headers' => [
                        'Authorization' => "Bearer {$accessToken}",
                        'Content-Type' => 'application/json',
                    ],
                    'json' => [
                        'expirationDateTime' => $newExpiry
                    ]
                ]
            );
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    protected function createSubscription($config, $clientCode, $newExpiry, $accessToken)
    {
        $client = new Client();
        
        $appUrl = config('app.url') ?: 'https://uat.unione.unibs.in';
        $appUrl = rtrim($appUrl, '/');
        
        // Append clientCode parameter to webhook
        $notificationUrl = "{$appUrl}/api/m365/webhook?client=" . ($clientCode ?: 'fallback');

        $response = $client->post(
            "https://graph.microsoft.com/v1.0/subscriptions",
            [
                'headers' => [
                    'Authorization' => "Bearer {$accessToken}",
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'changeType'         => 'created',
                    'notificationUrl'    => $notificationUrl,
                    'resource'           => "/users/{$config->support_user}/mailFolders('Inbox')/messages",
                    'expirationDateTime' => $newExpiry,
                    'clientState'        => 'ServiceDeskSecret'
                ]
            ]
        );

        return json_decode($response->getBody(), true);
    }
}
