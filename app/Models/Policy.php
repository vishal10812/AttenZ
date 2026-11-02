<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    use HasFactory;

    protected $table = 'policies';

    protected $fillable = [
        'policy_name',
        'version',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'version' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function policyParams()
    {
        return $this->hasMany(
            PolicyParam::class,
            'policy_id'
        );
    }
}
