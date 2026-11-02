<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [

        'customer_id',
        'candidate_name',
        'joining_date',
        'candidate_type',
        'invoice_date',
        'invoice_no',
        'gst_no',
        'gst_percentage',
        'base_amount',
        'gst_amount',

        'tds_paid_by_customer',
        'tds_paid_amount',
        'tds_balance_amount',
        
        'invoice_amount',
        'tds_percentage',
        'tds_amount',
        'payment_after_tds',

        'payment_received',
        'payment_pending',

        'payment_date',

        'payment_method',

        'payment_ref_no',

        'payment_status',
        'invoice_type',
        'invoice_file',

        'follow_up_date',

        'created_by',
        'updated_by'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function remarks()
    {
        return $this->hasMany(InvoiceRemark::class);
    }
}