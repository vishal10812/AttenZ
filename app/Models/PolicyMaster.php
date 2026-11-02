<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PolicyMaster extends Model
{
    use HasFactory;

    protected $table = 'policy_master';

    protected $fillable = [
        'policy_code',
        'policy_name',
        'version_no',
        'policy_description',
        'attachment_path',
        'is_mandatory',
        'is_active',
        'effective_from',
        'effective_to',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_mandatory' => 'boolean',
        'is_active' => 'boolean',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function acceptances()
    {
        return $this->hasMany(
            UserPolicyAcceptance::class,
            'policy_id'
        );
    }
}
