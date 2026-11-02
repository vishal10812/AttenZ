<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerContractorMapping extends Model
{
    use HasFactory;

    protected $table = 'customer_contractor_mapping';

    protected $fillable = [
        'customer_id',
        'contractor_id',
        'relationship_type',
        'contract_start_date',
        'skills',
        'contract_end_date',
        'billing_type',
        'billing_rate',
        'revenue_share_percentage',
        'customer_reference_no',
        'agreement_document',
        'status',
        'remarks',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'contract_start_date' => 'date',
        'contract_end_date' => 'date',
        'billing_rate' => 'decimal:2',
        'revenue_share_percentage' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function contractor()
    {
        return $this->belongsTo(User::class, 'contractor_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}