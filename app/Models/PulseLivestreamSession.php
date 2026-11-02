<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PulseLivestreamSession extends Model
{
    use HasFactory;

    protected $table = 'pulse_livestream_sessions';

    protected $fillable = [
        'asset_user_id',
        'admin_user_id',
        'status',
        'session_token',
        'last_frame_data',
        'last_frame_at',
        'last_admin_ping_at',
        'last_client_ping_at',
        'fps',
        'quality',
    ];

    protected $casts = [
        'last_frame_at' => 'datetime',
        'last_admin_ping_at' => 'datetime',
        'last_client_ping_at' => 'datetime',
    ];
}
