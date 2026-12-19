<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeTaxDeclaration extends Model
{
    use HasFactory;

    protected $table = 'employee_tax_declarations';

    protected $fillable = [
        'employee_id',
        'financial_year',
        'tax_regime',
        'previous_employer_income',
        'previous_tds_deducted',
        'declared_investments',
        'approved_investments',
        'remarks',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'previous_employer_income' => 'decimal:2',
        'previous_tds_deducted' => 'decimal:2',
        'declared_investments' => 'decimal:2',
        'approved_investments' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }
}
