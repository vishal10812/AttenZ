<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class NaukriMitrService
{
    protected $baseUrl = 'https://naukrimitr.com/api/v1';

    /**
     * Generate NaukriMitr Access Token
     */
    public function getAccessToken(): string
    {
        $response = Http::acceptJson()
            ->timeout(30)
            ->post($this->baseUrl . '/ats-get-token', [
                'client_code' => config('services.naukri_mitr.client_code', 'uni'),
                'email'       => config('services.naukri_mitr.email'),
                'password'    => config('services.naukri_mitr.password'),
            ]);

        if ($response->failed()) {
            throw new Exception(
                'Token API HTTP ' . $response->status()
            );
        }

        $result = $response->json();

        // Extract token from supported response structures
        $token = data_get($result, 'token')
            ?? data_get($result, 'data.token');

        if (
            !is_string($token) ||
            trim($token) === '' ||
            data_get($result, 'success') === false
        ) {
            throw new Exception(
                'Valid access token not found in NaukriMitr response.'
            );
        }

        return trim($token);
    }

    /**
     * Fetch Tasks By Logged-in User Email
     */
    // public function getTasksByEmail(
    //     string $token,
    //     string $email
    // ) {
    //     $response = Http::acceptJson()
    //         ->withToken(trim($token))
    //         ->timeout(30)
    //         ->post($this->baseUrl . '/tasks/by-email', [
    //             'email' => $email,
    //         ]);

    //     if ($response->failed()) {
    //         throw new Exception(
    //             'Task API HTTP ' . $response->status() .
    //             ' Response: ' . $response->body()
    //         );
    //     }

    //     return $response->json();
    // }
    
 
public function getTasksByEmail(string $token, string $email)
{
    $response = Http::acceptJson()
        ->withToken(trim($token))
        ->timeout(30)
        ->post($this->baseUrl . '/tasks/by-email', [
            'email' => $email,
        ]);

    \Illuminate\Support\Facades\Log::channel('single')->info(
        'NaukriMitr Task API Debug',
        [
            'http_status' => $response->status(),
            'email' => $email,
            'token_present' => !empty($token),
            'token_length' => strlen(trim($token)),
            'response_body' => $response->body(),
        ]
    );

    if ($response->failed()) {
        throw new Exception(
            'Task API HTTP ' . $response->status() .
            ': ' . $response->body()
        );
    }

    return $response->json();
}


}