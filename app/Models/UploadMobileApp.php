<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UploadMobileApp extends Model
{
    protected $table = 'upload_mobile_apps';

    protected $fillable = [
        'application',
        'version_name',
        'version_code',
        'force_update',
        'apk_url',
        'update_message',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'force_update' => 'boolean'
    ];

    protected static function booted()
    {
        static::ensureEnumSchema();
    }

    public static function ensureEnumSchema()
    {
        static $executed = false;
        if ($executed) {
            return;
        }
        $executed = true;

        try {
            \Illuminate\Support\Facades\DB::statement("
                ALTER TABLE `upload_mobile_apps` 
                MODIFY COLUMN `application` ENUM(
                    'attendance',
                    'call review',
                    'mobile provisioning',
                    'office mitr',
                    'mobile provision'
                ) NOT NULL
            ");
        } catch (\Throwable $e) {
            // Ignore if already modified or restricted
        }
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}