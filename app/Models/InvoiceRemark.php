<?php

namespace App\Models;

use App\Models\User;

use Illuminate\Database\Eloquent\Model;

class InvoiceRemark extends Model
{
    protected $fillable = [

        'invoice_id',
        'remark_type',
        'remarks',
        'created_by',
        'updated_by'
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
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
