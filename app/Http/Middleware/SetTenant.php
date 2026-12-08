<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetTenant
{
    // public function handle(Request $request, Closure $next)
    // {
    //     /**
    //      * Web Login
    //      */
         
    //     //  dd("dcuhbx");
    //     if (session()->has('tenant_config')) {
            
    //         // dd("hbxj");

    //         app(\App\Services\TenantService::class)
    //             ->configureFromSession();

    //         return $next($request);
    //     }

    //     /**
    //      * API Authentication
    //      */
    //     $bearer = $request->bearerToken();

    //     if ($bearer && str_contains($bearer, '::')) {

    //         [$clientCode, $sanctumToken] = explode('::', $bearer, 2);

    //         $tenantService = app(\App\Services\TenantService::class);

    //         // Step 1: Get Master API Access Token (from cache or API)
    //         $masterToken = $tenantService->getAccessToken($clientCode);

    //         // Step 2: Get Tenant Configuration (from cache or API)
    //         $tenant = $tenantService->getTenantConfig(
    //             $clientCode,
    //             $masterToken
    //         );

    //         // Step 3: Configure Tenant Database
    //         $tenantService->configureTenant($tenant);
    //          session(['tenant_config' => $tenant]);
    //         /*
    //         |--------------------------------------------------------------------------
    //         | Get Client ID
    //         |--------------------------------------------------------------------------
    //         */
 
    //         $clientId = $tenant['system_config']['client_id'] ?? null;
 
    //         // dd($clientId);
 
    //         if (!$clientId) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Client ID not found in tenant configuration.',
    //             ], 401);
    //         }
 
    //         /*
    //         |--------------------------------------------------------------------------
    //         | Store Client ID in current request
    //         |--------------------------------------------------------------------------
    //         */
 
    //         $request->attributes->set(
    //             'client_id',
    //             $clientId
    //         );

    //         // Step 4: Restore Sanctum Token`
    //         $request->headers->set(
    //             'Authorization',
    //             'Bearer ' . $sanctumToken
    //         );
    //     }

    //     return $next($request);
    // }
    
   
public function handle(Request $request, Closure $next)
{
    $tenantService = app(\App\Services\TenantService::class);

    /*
    |--------------------------------------------------------------------------
    | Web Login - Check Existing Tenant Session
    |--------------------------------------------------------------------------
    */
    if (session()->has('tenant_config')) {
        $tenant = session('tenant_config');

        logger()->info('Tenant session config check', [
            'type' => gettype($tenant),
            'keys' => is_array($tenant) ? array_keys($tenant) : [],
        ]);

        if (
            is_array($tenant) &&
            !empty($tenant) &&
            isset($tenant['system_config']) &&
            is_array($tenant['system_config'])
        ) {
            $tenantService->configureFromSession();

            return $next($request);
        }

        // Invalid session config: remove it and continue
        session()->forget('tenant_config');

        logger()->warning('Invalid tenant session removed');
    }
    
    
    /*
|--------------------------------------------------------------------------
| Public Device Registration API - Without Sanctum Token
|--------------------------------------------------------------------------
*/
if ($request->is('api/v1/mobile-app/device-register')) {

    $clientCode = $request->header('X-Client-Code')
        ?? $request->input('client_code');

    if (!$clientCode) {
        return response()->json([
            'success' => false,
            'message' => 'Client code is required.',
        ], 422);
    }

    try {
        $tenant = $tenantService->getTenantConfig(
            $clientCode,
            $tenantService->getAccessToken()
        );

        if (
            !isset($tenant['system_config']) ||
            !is_array($tenant['system_config'])
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid tenant configuration.',
            ], 401);
        }

        // Configure tenant database
        $tenantService->configureTenant($tenant);

        // Get client ID
        $clientId = $tenant['system_config']['client_id'] ?? null;

        if (!$clientId) {
            return response()->json([
                'success' => false,
                'message' => 'Client ID not found.',
            ], 401);
        }

        $request->attributes->set('client_id', $clientId);

    } catch (\Exception $e) {
        logger()->error('Device registration tenant error', [
            'error' => $e->getMessage(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Unable to configure tenant.',
        ], 401);
    }
}

    /*
    |--------------------------------------------------------------------------
    | API Authentication
    |--------------------------------------------------------------------------
    */
    $bearer = $request->bearerToken();

    if ($bearer && str_contains($bearer, '::')) {
        [$clientCode, $sanctumToken] = explode('::', $bearer, 2);

        // Step 1: Get master API token
        $masterToken = $tenantService->getAccessToken($clientCode);

        // Step 2: Fetch tenant configuration
        $tenant = $tenantService->getTenantConfig(
            $clientCode,
            $masterToken
        );

        logger()->info('Tenant config received in middleware', [
            'type' => gettype($tenant),
            'keys' => is_array($tenant) ? array_keys($tenant) : [],
        ]);

        // Step 3: Validate configuration before use
        if (
            !is_array($tenant) ||
            !isset($tenant['system_config']) ||
            !is_array($tenant['system_config'])
        ) {
            logger()->error('Invalid tenant config received in middleware');

            return response()->json([
                'success' => false,
                'message' => 'Invalid tenant configuration.',
            ], 401);
        }

        // Step 4: Configure database
        $tenantService->configureTenant($tenant);

        // Store valid configuration in session
        session(['tenant_config' => $tenant]);

        // Step 5: Get client ID
        $clientId = $tenant['system_config']['client_id'] ?? null;

        if (!$clientId) {
            return response()->json([
                'success' => false,
                'message' => 'Client ID not found in tenant configuration.',
            ], 401);
        }

        $request->attributes->set('client_id', $clientId);

        // Restore Sanctum token for downstream middleware
        $request->headers->set(
            'Authorization',
            'Bearer ' . $sanctumToken
        );
    }

    return $next($request);
}

    
    
    
}