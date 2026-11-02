<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

use Illuminate\Support\Str;

use RuntimeException;

class ApiFileUploadService

{

    /**

     * Upload file for API tenant.

     *

     * Storage structure:

     *

     * clients/{client_id}/{folder}/{year}/{month}/{filename}

     */

    public function upload(

        UploadedFile $file,

        string $folder,

        string $disk = 'public'

    ): string {

        /*

        |--------------------------------------------------------------------------

        | Get Client ID from API Request

        |--------------------------------------------------------------------------

        */

        $clientId = request()->attributes->get('client_id');

        // dd($clientId);

        if (!$clientId) {

            throw new RuntimeException(

                'Client ID not found in API request.'

            );
        }

        /*

        |--------------------------------------------------------------------------

        | Current Year and Month

        |--------------------------------------------------------------------------

        */

        $year = now()->format('Y');

        $month = now()->format('m');

        /*

        |--------------------------------------------------------------------------

        | Get File Extension

        |--------------------------------------------------------------------------

        */

        $extension = strtolower(

            $file->getClientOriginalExtension()

        );

        /*

        |--------------------------------------------------------------------------

        | Generate Unique File Name

        |--------------------------------------------------------------------------

        */

        $fileName = Str::uuid() . '.' . $extension;

        /*

        |--------------------------------------------------------------------------

        | Tenant Specific Directory

        |--------------------------------------------------------------------------

        */

        $directory = "clients/{$clientId}/{$folder}/{$year}/{$month}";

        /*

        |--------------------------------------------------------------------------

        | Store File

        |--------------------------------------------------------------------------

        */

        return $file->storeAs(

            $directory,

            $fileName,

            $disk

        );
    }
}
