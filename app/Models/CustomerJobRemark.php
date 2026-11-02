<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class CustomerJobRemark extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_job_id',
        'remarks_type',
        'remarks',
        'created_by',
        'updated_by',
    ];

    public function customerJob()
    {
        return $this->belongsTo(CustomerJob::class, 'customer_job_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
