<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerRemark extends Model
{
    protected $table = 'customer_remarks';

    // IMPORTANT
    public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'remarks_type',
        'remarks',
        'created_by',
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
