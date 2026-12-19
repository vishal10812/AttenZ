<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TdsTaxSlab extends Model
{
    use HasFactory;

    protected $table = 'tds_tax_slabs';

    protected $fillable = [
        'financial_year',
        'tax_regime',
        'standard_deduction',
        'min_income',
        'max_income',
        'tax_rate',
        'cess_percent',
        'display_order',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'standard_deduction' => 'decimal:2',
        'min_income' => 'decimal:2',
        'max_income' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'cess_percent' => 'decimal:2',
        'display_order' => 'integer',
        'is_active' => 'boolean',
    ];
}
