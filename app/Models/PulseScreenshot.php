<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PulseScreenshot extends Model
{
    protected $table = 'pulse_screenshot';

    public $timestamps = false;

    protected $fillable = [
        'asset_id',
        'user_id',
        'asset_user_id',
        'capture_time',
        'file_name',
        'file_path',
        'created_on',
    ];

    protected $casts = [
        'capture_time' => 'datetime',
        'created_on'   => 'datetime',
    ];

    protected $appends = [
        'server_path',
        'full_url',
    ];

    /**
     * Server filesystem path where the file is stored.
     * e.g. /storage/app/public/uniview/uni/desktop_3pgqvfj_vishal/1793344161_aHWwOiKT.jpg
     */
    public function getServerPathAttribute(): string
    {
        if (empty($this->file_path)) {
            return '';
        }
        return '/storage/app/public/' . ltrim(str_replace('\\', '/', $this->file_path), '/');
    }

    /**
     * Publicly accessible HTTP / HTTPS URL to view/download the screenshot.
     */
    public function getFullUrlAttribute(): string
    {
        if (empty($this->file_path)) {
            return '';
        }
        $baseUrl = rtrim(config('app.url') ?? request()->root(), '/');
        return "{$baseUrl}/storage/" . ltrim($this->file_path, '/');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function userMapping()
    {
        return $this->belongsTo(PulseUserMapping::class, 'asset_user_id', 'asset_user_id');
    }

    /**
     * Helper to resolve the associated employee user (either direct user_id or mapped user).
     */
    public function getResolvedUserAttribute()
    {
        return $this->user ?? $this->userMapping?->user;
    }
}
