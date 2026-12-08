<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MobileAppUserDeviceId extends Model
{
    protected $connection = 'tenant';

    protected $table = 'mobile_app_user_device_id';

    protected $fillable = [
        'user_id',
        'app_id',
        'device_id',
        'mobile_number',
        'mobile_name',
        'mobile_model',
        'mobile_brand_name',
        'app_current_version',
        'active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'app_id' => 'integer',
        'created_by' => 'integer',
        'updated_by' => 'integer',
    ];
}