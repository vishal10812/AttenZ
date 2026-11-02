<?php

namespace App\Helpers;

class RequirementTypeHelper
{
    public static function getRequirementTypes()
    {
        $tenant = session('tenant_config');

        if (!$tenant) {
            return [];
        }

        $clientId = $tenant['system_config']['client_id'] ?? null;

        if (!$clientId) {
            return [];
        }

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => config('api.base_url') . 'api/requirementTypes',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => json_encode([
                'app_id'    => 3,
                'client_id' => $clientId,
            ]),
        ]);

        $response = curl_exec($curl);

        $error = curl_error($curl);

        curl_close($curl);


        if ($error) {
            return [];
        }


        $data = json_decode($response, true);


        return $data['data'] ?? [];
    }
}
