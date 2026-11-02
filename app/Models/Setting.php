<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';

    public $timestamps = false;

    protected $fillable = [
        'param_name',
        'param_value',
        'description',
        'updated_on',
        'updated_by',
    ];

    protected $casts = [
        'updated_on' => 'datetime',
    ];
}
