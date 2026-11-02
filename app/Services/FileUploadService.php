<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class FileUploadService
{
    /**
     * Upload a file for the current tenant/client.
     *
     * Storage structure:
     * clients/{client_id}/{folder}/{year}/{month}/filename.ext
     */
    public function upload(
        UploadedFile $file,
        string $folder,
        ?string $disk = 'public'
    ): string {
        $tenant = session('tenant_config');
        // dd($tenant);
        if (!$tenant) {
            throw new RuntimeException(
                'Tenant configuration not found in session.'
            );
        }

        $clientId = $tenant['system_config']['client_id'] ?? null;
       // dd($clientId);
        if (!$clientId) {
            throw new RuntimeException(
                'Client ID not found in tenant configuration.'
            );
        }

        $year = now()->format('Y');
        $month = now()->format('m');

        /*
        |--------------------------------------------------------------------------
        | Generate safe unique file name
        |--------------------------------------------------------------------------
        */
        $extension = strtolower(
            $file->getClientOriginalExtension()
        );

        $fileName = Str::uuid() . '.' . $extension;

        /*
        |--------------------------------------------------------------------------
        | Final tenant-specific path
        |--------------------------------------------------------------------------
        */
        $directory = "clients/{$clientId}/{$folder}/{$year}/{$month}";

        /*
        |--------------------------------------------------------------------------
        | Store file
        |--------------------------------------------------------------------------
        */
        return $file->storeAs(
            $directory,
            $fileName,
            $disk
        );
    }

    /**
     * Delete uploaded file.
     */
    public function delete(
        ?string $path,
        string $disk = 'public'
    ): bool {
        if (!$path) {
            return false;
        }

        if (!Storage::disk($disk)->exists($path)) {
            return false;
        }

        return Storage::disk($disk)->delete($path);
    }

    /**
     * Get public URL for file.
     */
    public function url(
        ?string $path,
        string $disk = 'public'
    ): ?string {
        if (!$path) {
            return null;
        }

        return Storage::disk($disk)->url($path);
    }
}
