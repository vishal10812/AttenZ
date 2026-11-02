<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PolicyParamList extends Model
{
    protected $table = 'policy_param_list';

    protected $fillable = [
        'policy_id',
        'param_name',
        'default_param_value',
        'created_by',
        'updated_by',
    ];

    public function policy()
    {
        return $this->belongsTo(
            Policy::class,
            'policy_id'
        );
    }

    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function updater()
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }
}
