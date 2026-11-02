<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPolicyAcceptance extends Model
{
    use HasFactory;

    protected $table = 'user_policy_acceptance';

    protected $fillable = [
        'user_id',
        'policy_id',
        'accepted_flag',
        'accepted_at',
        'remarks',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'accepted_flag' => 'boolean',
        'accepted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    public function policy()
    {
        return $this->belongsTo(
            PolicyMaster::class,
            'policy_id'
        );
    }

    public function createdBy()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function updatedBy()
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }
}
