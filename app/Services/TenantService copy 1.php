<?php

namespace App\Services;

use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class TenantService
{
    /**
     * Exception code used when the remote API is slow / down / unreachable.
     * Only this kind of failure is allowed to fall back to the stale cached config.
     */
    private const ERR_UNAVAILABLE = 503;

    private const TOKEN_KEY = 'master_token';
    private const TOKEN_STALE_KEY = 'master_token_stale';

    private const FRESH_TTL_MINUTES = 60;   // normal cache life
    private const STALE_TTL_DAYS = 7;       // backup copy used only if API is down
    private const RETRY_AFTER_FAIL_MINUTES = 2;

    private const TOKEN_TIMEOUT_MS = 5000;
    private const CONFIG_TIMEOUT_WITH_BACKUP_MS = 3000;   // backup exists: fail fast
    private const CONFIG_TIMEOUT_NO_BACKUP_MS = 10000;    // very first load: give API more time

    /**
     * Get the Tools API access token (same token for every client).
     */
    public function getAccessToken(string $clientCode = ''): string
    {
        $token = Cache::get(self::TOKEN_KEY);

        if ($token) {
            return $token;
        }

        try {
            $token = $this->generateAccessToken();
        } catch (\Exception $e) {
            $staleToken = Cache::get(self::TOKEN_STALE_KEY);

            if ($staleToken && $e->getCode() === self::ERR_UNAVAILABLE) {
                Cache::put(self::TOKEN_KEY, $staleToken, now()->addMinutes(self::RETRY_AFTER_FAIL_MINUTES));

                return $staleToken;
            }

            throw $e;
        }

        Cache::put(self::TOKEN_KEY, $token, now()->addMinutes(55));
        Cache::put(self::TOKEN_STALE_KEY, $token, now()->addDays(self::STALE_TTL_DAYS));

        return $token;
    }

    private function generateAccessToken(): string
    {
        $curl = curl_init();

        curl_setopt_array($curl, $this->baseCurlOptions(self::TOKEN_TIMEOUT_MS) + [
            CURLOPT_URL => config('api.base_url') . 'api/getToolsAccessTokenApi',
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => json_encode([
                'email'    => 'support@unibs.in',
                'password' => 'Unibs@2026',
            ]),
        ]);

        $response = curl_exec($curl);

        if ($response === false) {
            $this->throwCurlError($curl);
        }

        curl_close($curl);

        $response = json_decode($response, true);

        if (empty($response) || !isset($response['token'])) {
            throw new \Exception('Unable to generate access token.');
        }

        return $response['token'];
    }

    /**
     * Get tenant configuration.
     *
     * - Fresh copy is cached for 1 hour (instant for almost every request).
     * - Only ONE request refreshes it when it expires (lock), the rest wait for it.
     * - If the API is slow/down, a backup copy (7 days) is served instead of an error.
     */
    public function getTenantConfig(string $clientCode, string $token): array
    {
        $freshKey = 'tenant_config_v2_' . $clientCode;
        $staleKey = 'tenant_config_stale_' . $clientCode;

        $config = Cache::get($freshKey);

        if (is_array($config) && !empty($config)) {
            return $config;
        }

        try {
            return Cache::lock('tenant_lock_' . $clientCode, 15)->block(5, function () use ($clientCode, $token, $freshKey, $staleKey) {
                // Another request may have refreshed the cache while we waited for the lock
                $config = Cache::get($freshKey);

                if (is_array($config) && !empty($config)) {
                    return $config;
                }

                return $this->refreshTenantConfig($clientCode, $token, $freshKey, $staleKey);
            });
        } catch (LockTimeoutException $e) {
            // Could not get the lock in time: use whatever copy we have
            $config = Cache::get($freshKey) ?: Cache::get($staleKey);

            if (is_array($config) && !empty($config)) {
                return $config;
            }

            throw new \Exception('Server is busy. Please try again.', self::ERR_UNAVAILABLE);
        }
    }

    private function refreshTenantConfig(string $clientCode, string $token, string $freshKey, string $staleKey): array
    {
        $stale = Cache::get($staleKey);
        $hasBackup = is_array($stale) && !empty($stale);

        try {
            $config = $this->fetchTenantConfig(
                $clientCode,
                $token,
                $hasBackup ? self::CONFIG_TIMEOUT_WITH_BACKUP_MS : self::CONFIG_TIMEOUT_NO_BACKUP_MS
            );
        } catch (\Exception $e) {
            // API slow/down: serve backup copy instead of failing the request
            if ($hasBackup && $e->getCode() === self::ERR_UNAVAILABLE) {
                logger()->warning('Tenant API unavailable, serving backup config', [
                    'client_code' => $clientCode,
                    'reason' => $e->getMessage(),
                ]);

                // Don't hit the slow API again for a couple of minutes
                Cache::put($freshKey, $stale, now()->addMinutes(self::RETRY_AFTER_FAIL_MINUTES));

                return $stale;
            }

            throw $e;
        }

        Cache::put($freshKey, $config, now()->addMinutes(self::FRESH_TTL_MINUTES));
        Cache::put($staleKey, $config, now()->addDays(self::STALE_TTL_DAYS));

        return $config;
    }

    private function fetchTenantConfig(string $clientCode, string $token, int $timeoutMs): array
    {
        $url = config('api.base_url')
            . 'api/unioneClientsSysConfigApi/' . rawurlencode($clientCode);

        $curl = curl_init();

        curl_setopt_array($curl, $this->baseCurlOptions($timeoutMs) + [
            CURLOPT_URL => $url,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer {$token}",
                'Accept: application/json',
            ],
        ]);

        $response = curl_exec($curl);

        // Capture error and HTTP status BEFORE closing cURL
        $httpStatus = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if ($response === false) {
            $this->throwCurlError($curl, $clientCode);
        }

        curl_close($curl);

        // Cached token may have expired: drop it so the next try gets a fresh one
        if (in_array($httpStatus, [401, 403], true)) {
            Cache::forget(self::TOKEN_KEY);

            throw new \Exception('Session expired. Please try again.', self::ERR_UNAVAILABLE);
        }

        // Remote server error: treat like "unavailable"
        if ($httpStatus >= 500) {
            logger()->warning('Tenant API server error', [
                'client_code' => $clientCode,
                'http_status' => $httpStatus,
            ]);

            throw new \Exception('Tenant API is not responding properly.', self::ERR_UNAVAILABLE);
        }

        if ($httpStatus !== 200) {
            logger()->warning('Invalid Client Code', [
                'client_code' => $clientCode,
                'http_status' => $httpStatus,
            ]);

            throw new \Exception('Invalid Client Code.');
        }

        $decode = json_decode($response, true);

        // Validate the response structure before it gets cached
        if (
            !is_array($decode) ||
            !isset($decode['data']) ||
            !is_array($decode['data']) ||
            !isset($decode['data']['system_config']) ||
            !is_array($decode['data']['system_config'])
        ) {
            logger()->error('Invalid tenant configuration received', [
                'client_code' => $clientCode,
                'http_status' => $httpStatus,
                'data_keys' => isset($decode['data']) && is_array($decode['data'])
                    ? array_keys($decode['data'])
                    : [],
            ]);

            throw new \Exception('Invalid tenant configuration received.');
        }

        return $decode['data'];
    }

    /**
     * Configure tenant database connection.
     */
    public function configureTenant(array $tenant): void
    {
        if (!isset($tenant['system_config']) || !is_array($tenant['system_config'])) {
            logger()->error('Tenant config structure mismatch', [
                'keys' => array_keys($tenant),
            ]);

            throw new \Exception('system_config missing in tenant response.');
        }

        $config = $tenant['system_config'];

        Config::set('database.connections.tenant.host', $config['db_host']);
        Config::set('database.connections.tenant.port', $config['db_port'] ?? 3306);
        Config::set('database.connections.tenant.database', $config['db_name']);
        Config::set('database.connections.tenant.username', $config['db_username']);
        Config::set('database.connections.tenant.password', $config['db_password']);

        DB::purge('tenant');
        DB::reconnect('tenant');
        DB::setDefaultConnection('tenant');
    }

    /**
     * Configure tenant from session.
     */
    public function configureFromSession(): void
    {
        $tenant = session('tenant_config');

        if (!$tenant) {
            return;
        }

        $this->configureTenant($tenant);
    }

    /**
     * Configure tenant using client code.
     */
    public function setTenant(string $clientCode): void
    {
        $token = $this->getAccessToken($clientCode);

        $tenant = $this->getTenantConfig($clientCode, $token);

        $this->configureTenant($tenant);
    }

    /**
     * Shared cURL options tuned for speed.
     */
    private function baseCurlOptions(int $timeoutMs): array
    {
        return [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_NOSIGNAL => true,                  // needed for *_MS timeouts
            CURLOPT_CONNECTTIMEOUT_MS => $timeoutMs,   // total timeout below also bounds this
            CURLOPT_TIMEOUT_MS => $timeoutMs,
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,    // skip slow IPv6 lookups
            CURLOPT_ENCODING => '',                    // accept gzip/deflate
        ];
    }

    private function throwCurlError($curl, string $clientCode = ''): void
    {
        $errNo = curl_errno($curl);
        $errMsg = curl_error($curl);

        curl_close($curl);

        logger()->error('Tenant API cURL error', [
            'client_code' => $clientCode,
            'errno' => $errNo,
            'error' => $errMsg,
        ]);

        throw new \Exception(
            $errNo === CURLE_OPERATION_TIMEDOUT
                ? 'Server is taking too long to respond. Please try again.'
                : 'Unable to connect to tenant API.',
            self::ERR_UNAVAILABLE
        );
    }
}