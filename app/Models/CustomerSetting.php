<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSetting extends Model
{
    protected $table = 'customer_setting';

    protected $primaryKey = 'id';

    protected $fillable = [
        'param_name',
        'param_value',
        'created_by',
        'updated_by',
    ];
}