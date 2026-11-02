<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
           'mobile' => ['required','regex:/^\+?[0-9]{10,15}$/','max:16',],
            'company' => ['nullable', 'string', 'max:255'],
            'inquiry_type' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string'],
        ]);

        try {
            $response = Http::timeout(15)
                ->withToken(config('services.contact_api.token'))
                ->acceptJson()
                ->post(config('services.contact_api.url'), [
                    'app_id' => (int) config('services.contact_api.app_id'),

                    'name' => $validated['name'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'mobile' => $validated['mobile'] ?? null,
                    'company' => $validated['company'] ?? null,
                    'inquiry_type' => $validated['inquiry_type'] ?? null,
                    'message' => $validated['message'] ?? null,
                ]);
                
               

            if ($response->successful()) {
                return redirect()
                    ->route('landing.contact')
                    ->with(
                        'success',
                        'Thank you for contacting us. Our team will get back to you shortly.'
                    );
            }

            Log::error('Contact API request failed.', [
                'status' => $response->status(),
                'response' => $response->body(),
            ]);

            return redirect()
                ->route('landing.contact')
                ->withInput()
                ->with(
                    'error',
                    'We could not submit your inquiry at the moment. Please try again later.'
                );

        } catch (\Throwable $e) {
            Log::error('Contact API exception.', [
                'message' => $e->getMessage(),
            ]);

            return redirect()
                ->route('landing.contact')
                ->withInput()
                ->with(
                    'error',
                    'We could not submit your inquiry at the moment. Please try again later.'
                );
        }
    }




}