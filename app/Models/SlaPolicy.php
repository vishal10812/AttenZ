<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlaPolicy extends Model
{

    protected $fillable = [
        'sla_name',
        'response_minutes',
        'resolution_minutes',
        'description',
        'active',
        'priority_level'
    ];
}