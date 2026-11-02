<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserLocationHistory extends Model
{
    protected $table = 'user_location_histories';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'session_id',
        'client_uuid',
        'latitude',
        'longitude',
        'accuracy',
        'speed',
        'heading',
        'altitude',
        'battery_level',
        'captured_at',
        'recorded_at',
        'created_by',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'user_id'       => 'integer',
        'latitude'      => 'decimal:7',
        'longitude'     => 'decimal:7',
        'accuracy'      => 'float',
        'speed'         => 'float',
        'heading'       => 'float',
        'altitude'      => 'float',
        'battery_level' => 'integer',
        'captured_at'   => 'datetime',
        'recorded_at'   => 'datetime',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

