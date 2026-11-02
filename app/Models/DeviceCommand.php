<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceCommand extends Model
{
    protected $table = 'device_commands';

    protected $fillable = [
        'asset_id',
        'device_id',
        'command',
        'command_payload',
        'status',
        'acknowledged_at',
        'completed_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'command_payload' => 'array',
        'acknowledged_at' => 'datetime',
        'completed_at'    => 'datetime',
    ];

    public function getDeviceIdAttribute()
    {
        return $this->attributes['asset_id'] ?? null;
    }

    public function setDeviceIdAttribute($value)
    {
        $this->attributes['asset_id'] = $value;
    }

    public function asset()
    {
        return $this->belongsTo(AssetMaster::class, 'asset_id');
    }

    public function device()
    {
        return $this->belongsTo(AssetMaster::class, 'asset_id');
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