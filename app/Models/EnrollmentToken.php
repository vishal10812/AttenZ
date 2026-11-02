<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnrollmentToken extends Model
{
    protected $table = 'enrollment_tokens';

    protected $fillable = [
        'asset_id',
        'policy_id',
        'token',
        'expires_at',
        'used_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at'    => 'datetime',
    ];

    public function asset()
    {
        return $this->belongsTo(AssetMaster::class, 'asset_id');
    }

    public function policy()
    {
        return $this->belongsTo(Policy::class, 'policy_id');
    }
}