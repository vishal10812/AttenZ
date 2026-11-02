<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\CustomerJob;
use App\Models\CustomerRemark;
use App\Models\User;

class Customer extends Model
{
    protected $fillable = [
        'customer',
        'contact',
        'email',
        'mobile',
        'status',
        'domain',
        'spoc',
        'backup_spoc',
        'gst',
        'pan',
        'created_by',
        'updated_by',
    ];

    public function jobs()
    {
        return $this->hasMany(CustomerJob::class);
    }

    public function spocUser()
    {
        return $this->belongsTo(User::class, 'spoc');
    }

    public function backupSpoc()
    {
        return $this->belongsTo(User::class, 'backup_spoc');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function remarks()
    {
        return $this->hasMany(CustomerRemark::class, 'customer_id', 'id')->latest();
    }
}
