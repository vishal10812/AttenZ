<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResignationReason extends Model
{
    protected $table = 'resignation_reasons';

    protected $fillable = [
        'reason_name',
        'description',
        'status',
    ];
}

