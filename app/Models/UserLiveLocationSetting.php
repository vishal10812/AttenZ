<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserLiveLocationSetting extends Model
{
    protected $table = 'user_live_location_settings';

    protected $fillable = [
        'user_id',
        'tracking_enabled',
        'tracking_interval_seconds',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'tracking_enabled' => 'boolean',
        'tracking_interval_seconds' => 'integer',
        'created_by' => 'integer',
        'updated_by' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}