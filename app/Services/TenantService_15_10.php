<?php

namespace App\Services;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class TenantService
{
    /**
     * Call API and return tenant configuration.
     */
    public function getAccessToken(string $clientCode): string
    {
        return Cache::remember(
            'master_token_' . $clientCode,
            now()->addMinutes(55),
            function () use ($clientCode) {
                return $this->generateAccessToken($clientCode);
            }
        );
    }

    private function generateAccessToken(string $clientCode): string
    {
        $curl = curl_init();

        // dd(config('api.base_url') . 'api/getToolsAccessTokenApi');

        curl_setopt_array($curl, [
            CURLOPT_URL => config('api.base_url') . 'api/getToolsAccessTokenApi',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => json_encode([
                'email'       => 'support@unibs.in',
                'password'    => 'Unibs@2026',
            ]),
        ]);

        $response = curl_exec($curl);
          
        //   dd($response);

        if (curl_errno($curl)) {
            throw new \Exception(curl_error($curl));
        }

        curl_close($curl);

        $response = json_decode($response, true);

        // dd($response);

        if (empty($response) || !isset($response['token'])) {
            throw new \Exception('Unable to generate access token.');
        }

        return $response['token'];
    }


    public function getTenantConfig(string $clientCode, string $token): array
    {
        return Cache::remember(
           'tenant_config_v2_' . $clientCode,
            now()->addHours(1),
            function () use ($clientCode, $token) {
                return $this->fetchTenantConfig($clientCode, $token);
            }
        );
    }

//     private function fetchTenantConfig(string $clientCode, string $token): array
//     {
//         $curl = curl_init();

//         curl_setopt_array($curl, [
//             CURLOPT_URL => config('api.base_url') . "api/unioneClientsSysConfigApi/{$clientCode}",
//             CURLOPT_RETURNTRANSFER => true,
//             CURLOPT_TIMEOUT => 30,
//             CURLOPT_HTTPHEADER => [
//                 "Authorization: Bearer {$token}",
//                 "Accept: application/json",
//             ],
//         ]);

//         $response = curl_exec($curl);

//         // dd($response);
//         if (curl_errno($curl)) {
//             throw new \Exception(curl_error($curl));
//         }

//         curl_close($curl);

//         $decode = json_decode($response, true);
        
        
// logger()->info('Tenant API response structure', [
//     'http_status' => curl_getinfo($curl, CURLINFO_HTTP_CODE),
//     'response_keys' => is_array($decode) ? array_keys($decode) : [],
//     'data_keys' => isset($decode['data']) && is_array($decode['data'])
//         ? array_keys($decode['data'])
//         : [],
// ]);

        
//         if (
//             empty($decode) ||
//             !isset($decode['data'])
//         ) {
//             throw new \Exception('Invalid Client Code.');
//         }

//         return $decode['data'];
//     }


     
private function fetchTenantConfig(string $clientCode, string $token): array
{
    $url = config('api.base_url')
        . "api/unioneClientsSysConfigApi/{$clientCode}";

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer {$token}",
            "Accept: application/json",
        ],
    ]);

    $response = curl_exec($curl);

    // Capture errors and HTTP status BEFORE closing cURL
    $curlError = curl_error($curl);
    $httpStatus = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if ($response === false) {
        logger()->error('Tenant API cURL error', [
            'client_code' => $clientCode,
            'error' => $curlError,
        ]);

        throw new \Exception('Unable to connect to tenant API.');
    }
    // Do not accept HTTP 404 or any other non-200 response
    
    
    if ($httpStatus === 404) {
    throw new \Exception('Invalid Client Code.');
}


if ($httpStatus !== 200) {

    logger()->warning('Invalid Client Code', [
        'client_code' => $clientCode,
        'http_status' => $httpStatus,
        'message' => 'Invalid Client Code',
    ]);

    throw new \Exception('Invalid Client Code.');
}
    
    
    
    // if ($httpStatus !== 200) {
    //     throw new \Exception(
    //         "Tenant API returned HTTP {$httpStatus} for client code."
    //     );
    // }

    $decode = json_decode($response, true);

    // Log diagnostic details without logging tokens or passwords
    // logger()->info('Tenant API response structure', [
    //     'client_code' => $clientCode,
    //     'http_status' => $httpStatus,
    //     'endpoint_path' => parse_url($url, PHP_URL_PATH),
    //     'response_keys' => is_array($decode)
    //         ? array_keys($decode)
    //         : [],
    //     'data_keys' => isset($decode['data'])
    //         && is_array($decode['data'])
    //             ? array_keys($decode['data'])
    //             : [],
    //     'api_status' => is_array($decode)
    //         ? ($decode['status'] ?? null)
    //         : null,
    // ]);

    

    // Validate the response structure before caching it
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
            'data_keys' => isset($decode['data'])
                && is_array($decode['data'])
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
    // public function configureTenant(array $tenant): void
    // {
    //     Config::set('database.connections.tenant.host', $tenant['system_config']['db_host']);
    //     Config::set('database.connections.tenant.port', $tenant['system_config']['db_port'] ?? 3306);
    //     Config::set('database.connections.tenant.database', $tenant['system_config']['db_name']);
    //     Config::set('database.connections.tenant.username', $tenant['system_config']['db_username']);
    //     Config::set('database.connections.tenant.password', $tenant['system_config']['db_password']);

    //     DB::purge('tenant');
    //     DB::reconnect('tenant');
    //     DB::setDefaultConnection('tenant');
    // }
    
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
        // Get Tools API access token
        $token = $this->getAccessToken($clientCode);

        // Fetch tenant configuration
        $tenant = $this->getTenantConfig($clientCode, $token);

        // Configure tenant connection
        $this->configureTenant($tenant);
    }
}