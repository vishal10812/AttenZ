<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\TenantService;
use App\Jobs\ProcessGraphEmailJob;

class GraphWebhookController extends Controller
{
    public function handle(Request $request)
    {
        // 1. Handshake Validation
        if ($request->has('validationToken')) {
            Log::info('Microsoft Graph Webhook handshake validated.');
            return response($request->validationToken, 200, ['Content-Type' => 'text/plain']);
        }

        // 2. Extract Client Code (from query parameter or headers)
        $clientCode = $request->query('client') ?? $request->query('client_code') ?? $request->header('client-code');
        
        if (!$clientCode) {
            Log::warning('Graph Webhook rejected: Missing client code.');
            return response()->json(['error' => 'Client code is required.'], 400);
        }

        // 3. Configure Tenant Database using Official TenantService
        try {
            if ($clientCode !== 'fallback') {
                $tenantService = app(TenantService::class);
                $masterToken = $tenantService->getAccessToken($clientCode);
                $tenantConfig = $tenantService->getTenantConfig($clientCode, $masterToken);
                $tenantService->configureTenant($tenantConfig);
            }
        } catch (\Throwable $e) {
            Log::error("GraphWebhookController: Tenant configuration failed for [{$clientCode}]: " . $e->getMessage());
            return response()->json(['error' => 'Tenant database configuration failed.'], 500);
        }

        // 4. Process Incoming Change Notifications
        $payload = $request->all();
        if (isset($payload['value']) && is_array($payload['value'])) {
            $processedIds = [];
            foreach ($payload['value'] as $notification) {
                if (isset($notification['resourceData']['id'])) {
                    $messageId = $notification['resourceData']['id'];
                    
                    if (in_array($messageId, $processedIds)) {
                        continue;
                    }
                    $processedIds[] = $messageId;
                    
                    try {
                        ProcessGraphEmailJob::dispatchSync($messageId, $clientCode);
                    } catch (\Throwable $e) {
                        ProcessGraphEmailJob::dispatch($messageId, $clientCode);
                    }
                }
            }
        }

        return response()->json(['success' => true]);
    }
}