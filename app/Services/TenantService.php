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

    private const FRESH_TTL_MINUTES = 60;   // normal cache life
    private const STALE_TTL_DAYS = 7;       // backup copy used only if API is down
    private const RETRY_AFTER_FAIL_MINUTES = 2;
    private const FAIL_FAST_SECONDS = 5;    // no backup + API down: don't let every waiter retry

    private const CONFIG_TIMEOUT_WITH_BACKUP_MS = 3000;   // backup exists: fail fast
    private const CONFIG_TIMEOUT_NO_BACKUP_MS = 10000;    // very first load: give API more time

    // Lock must live longer than the slowest API call, and waiters must wait
    // longer than the slowest API call (old value: wait 5s < API timeout 10s => "Server is busy")
    private const LOCK_TTL_SECONDS = 20;
    private const LOCK_WAIT_SECONDS = 15;

    /**
     * Get the Tools API access token.
     * It is a fixed token issued once for the API user and kept in .env (API_TOKEN).
     */
    public function getAccessToken(): string
    {
        $token = config('api.token');



        if (empty($token)) {
            logger()->error('Tools API token is not configured (API_TOKEN missing in .env).');

            throw new \Exception('Tools API access is not configured.');
        }

        return $token;
    }

    /**
     * Get tenant configuration.
     *
     * - Fresh copy is cached for 1 hour (instant for almost every request).
     * - When it expires only ONE request refreshes it (lock).
     *   - If a backup copy exists, all other requests get the backup INSTANTLY (nobody waits).
     *   - If there is no backup (first load), others wait for the one refreshing request.
     * - If the API is slow/down, the backup copy (7 days) is served instead of an error.
     */
    public function getTenantConfig(string $clientCode, string $token): array
    {
        $freshKey = 'tenant_config_v2_' . $clientCode;
        $staleKey = 'tenant_config_stale_' . $clientCode;

        $config = Cache::get($freshKey);

        if ($this->isValid($config)) {
            return $config;
        }

        $stale = Cache::get($staleKey);
        $lock = Cache::lock('tenant_lock_' . $clientCode, self::LOCK_TTL_SECONDS);

        // ---- Backup exists: never make users wait ----
        if ($this->isValid($stale)) {
            if ($lock->get()) {
                try {
                    // Someone may have refreshed just before we got the lock
                    $config = Cache::get($freshKey);

                    if ($this->isValid($config)) {
                        return $config;
                    }

                    return $this->refreshTenantConfig($clientCode, $token, $freshKey, $staleKey);
                } finally {
                    $lock->release();
                }
            }

            // Another request is already refreshing: serve backup right now
            return $stale;
        }

        // ---- No backup (very first load / cache cleared): wait for the single refresher ----
        try {
            return $lock->block(self::LOCK_WAIT_SECONDS, function () use ($clientCode, $token, $freshKey, $staleKey) {
                $config = Cache::get($freshKey);

                if ($this->isValid($config)) {
                    return $config;
                }

                return $this->refreshTenantConfig($clientCode, $token, $freshKey, $staleKey);
            });
        } catch (LockTimeoutException $e) {
            $config = Cache::get($freshKey) ?: Cache::get($staleKey);

            if ($this->isValid($config)) {
                return $config;
            }

            throw new \Exception('Server is busy. Please try again.', self::ERR_UNAVAILABLE);
        }
    }

    private function isValid($config): bool
    {
        return is_array($config) && !empty($config);
    }

    private function refreshTenantConfig(string $clientCode, string $token, string $freshKey, string $staleKey): array
    {
        $failKey = 'tenant_config_fail_' . $clientCode;

        // API just failed a moment ago and we have no backup: fail fast,
        // otherwise every waiting request would retry the dead API one by one (10s each).
        if ($failMsg = Cache::get($failKey)) {
            throw new \Exception($failMsg, self::ERR_UNAVAILABLE);
        }

        $stale = Cache::get($staleKey);
        $hasBackup = $this->isValid($stale);

        try {
            $config = $this->fetchTenantConfig(
                $clientCode,
                $token,
                $hasBackup ? self::CONFIG_TIMEOUT_WITH_BACKUP_MS : self::CONFIG_TIMEOUT_NO_BACKUP_MS
            );
        } catch (\Exception $e) {
            if ($e->getCode() === self::ERR_UNAVAILABLE) {
                // API slow/down: serve backup copy instead of failing the request
                if ($hasBackup) {
                    logger()->warning('Tenant API unavailable, serving backup config', [
                        'client_code' => $clientCode,
                        'reason' => $e->getMessage(),
                    ]);

                    // Don't hit the slow API again for a couple of minutes
                    Cache::put($freshKey, $stale, now()->addMinutes(self::RETRY_AFTER_FAIL_MINUTES));

                    return $stale;
                }

                // No backup: remember the failure for a few seconds
                Cache::put($failKey, $e->getMessage(), now()->addSeconds(self::FAIL_FAST_SECONDS));
            }

            throw $e;
        }

        Cache::forget($failKey);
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

        // Token rejected (revoked / expired): needs a new API_TOKEN in .env
        if (in_array($httpStatus, [401, 403], true)) {
            logger()->error('Tools API token rejected. Generate a new token and update API_TOKEN in .env', [
                'client_code' => $clientCode,
                'http_status' => $httpStatus,
            ]);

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

            logger()->error('Invalid Client Code - Hit Details', [
                'user_id' => auth()->id(),
                'client_code' => $clientCode,
                'http_status' => $httpStatus,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'device_platform' => request()->header('sec-ch-ua-platform'),
                'device_mobile' => request()->header('sec-ch-ua-mobile'),
                'request_url' => request()->fullUrl(),
                'request_method' => request()->method(),
                'timestamp' => now()->toDateTimeString(),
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
        $token = $this->getAccessToken();

        $tenant = $this->getTenantConfig($clientCode, $token);

        $this->configureTenant($tenant);
    }

    /**
     * Users from the Tools project who have the role "api user".
     * The Tools API already returns only active users with that role.
     */
    public function getApiUsers(): array
    {
        return Cache::remember('tools_api_users', now()->addMinutes(30), function () {
            $curl = curl_init();

            curl_setopt_array($curl, $this->baseCurlOptions(self::CONFIG_TIMEOUT_WITH_BACKUP_MS) + [
                CURLOPT_URL => config('api.base_url') . 'api/getApiUsersApi',
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $this->getAccessToken(),
                    'Accept: application/json',
                ],
            ]);

            $response = curl_exec($curl);

            if ($response === false) {
                $this->throwCurlError($curl);
            }

            $httpStatus = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            if ($httpStatus !== 200) {
                logger()->warning('Unable to fetch API users', [
                    'http_status' => $httpStatus,
                ]);

                throw new \Exception('Unable to fetch API users.');
            }

            $decode = json_decode($response, true);

            return $decode['data'] ?? [];
        });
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
