<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PulseLivestreamTenantService
{
    /**
     * Ensure the tenant connection is configured safely for Pulse / Livestream operations.
     * Operates standalone without modifying existing middlewares or config files.
     */
    public static function ensureTenantConnection(Request $request): void
    {
        // 1. Check web session for tenant config (admin web dashboard requests)
        if (session()->has('tenant_config')) {
            $tenant = session('tenant_config');
            if (!empty($tenant['system_config'])) {
                self::configureTenantDatabase($tenant['system_config']);
                return;
            }
        }

        // 2. Check for client code from middleware attributes, headers, request body, query string, cookies, or session
        $clientCode = $request->attributes->get('client_code')
            ?? $request->header('X-Client-Code') 
            ?? $request->header('client-code')
            ?? $request->header('client_code')
            ?? $request->input('client_code') 
            ?? $request->query('client_code')
            ?? $request->cookie('client_code')
            ?? session('client_code')
            ?? session('tenant_config.client_code')
            ?? session('tenant_config.client.client_code')
            ?? session('tenant_config.system_config.client_code')
            ?? session('tenant.client_code');

        if (!$clientCode) {
            $bearer = $request->bearerToken();
            if ($bearer && str_contains($bearer, '::')) {
                [$tokenClientCode] = explode('::', $bearer, 2);
                if (!empty($tokenClientCode)) {
                    $clientCode = $tokenClientCode;
                }
            }
        }

        if (!$clientCode) {
            return;
        }

        // Normalize known client code variations and typos (e.g. UNIBS_UNIONE -> UNI)
        $normalizedCode = strtoupper(trim($clientCode));
        if (in_array($normalizedCode, ['UNIBS_UNIONE', 'UNIONE', 'UNIBS', 'UNI_ONE', 'UNI-ONE'])) {
            $clientCode = 'UNI';
        }

        // 3. Look up tenant config in cache first (fast in-memory/file lookup)
        $cachedConfig = Cache::get('tenant_config_' . $clientCode);
        if ($cachedConfig && !empty($cachedConfig['system_config'])) {
            self::configureTenantDatabase($cachedConfig['system_config']);
            return;
        }

        // 4. Query TenantService to fetch and cache tenant database configuration
        try {
            $tenantService = app(\App\Services\TenantService::class);
            $masterToken = $tenantService->getAccessToken($clientCode);
            $tenant = $tenantService->getTenantConfig($clientCode, $masterToken);

            if (!empty($tenant['system_config'])) {
                self::configureTenantDatabase($tenant['system_config']);
            }
        } catch (\Throwable $e) {
            Log::warning("PulseLivestreamTenantService: Failed to resolve tenant for [{$clientCode}]: " . $e->getMessage());
        }
    }

    /**
     * Apply tenant database settings to BOTH 'tenant' and 'mysql' connections dynamically.
     */
    private static function configureTenantDatabase(array $config): void
    {
        if (empty($config['db_name'])) {
            return;
        }

        // Configure 'tenant' connection
        Config::set('database.connections.tenant.host', $config['db_host'] ?? '127.0.0.1');
        Config::set('database.connections.tenant.port', $config['db_port'] ?? 3306);
        Config::set('database.connections.tenant.database', $config['db_name']);
        Config::set('database.connections.tenant.username', $config['db_username'] ?? 'root');
        Config::set('database.connections.tenant.password', $config['db_password'] ?? '');

        // Also configure default 'mysql' connection so all Eloquent models query the tenant DB seamlessly
        Config::set('database.connections.mysql.host', $config['db_host'] ?? '127.0.0.1');
        Config::set('database.connections.mysql.port', $config['db_port'] ?? 3306);
        Config::set('database.connections.mysql.database', $config['db_name']);
        Config::set('database.connections.mysql.username', $config['db_username'] ?? 'root');
        Config::set('database.connections.mysql.password', $config['db_password'] ?? '');

        DB::purge('tenant');
        DB::reconnect('tenant');
        DB::setDefaultConnection('tenant');

        DB::purge('mysql');
        DB::reconnect('mysql');
    }

    /**
     * Store active livestream frame in memory/cache to eliminate DB locking during high FPS streaming.
     */
    public static function storeFrame(string $userId, string $base64Data): void
    {
        Cache::put('pulse_live_frame_' . $userId, $base64Data, now()->addSeconds(15));
    }

    /**
     * Retrieve active livestream frame from fast cache.
     */
    public static function getFrame(string $userId): ?string
    {
        return Cache::get('pulse_live_frame_' . $userId);
    }

    /**
     * Remove active livestream frame cache when session ends.
     */
    public static function clearFrame(string $userId): void
    {
        Cache::forget('pulse_live_frame_' . $userId);
    }
}
