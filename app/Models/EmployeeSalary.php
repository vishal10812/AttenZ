<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeSalary extends Model
{
    use HasFactory;

    protected $table = 'employee_salary';

    protected $fillable = [
        'employee_id',
        'salary_structure_id',
        'effective_from',
        'ctc_monthly',
        'ctc_annual',
        'gross_salary',
        'employer_epf',
        'employer_esi',
        'employer_contributions_total',
        'total_deductions',
        'net_take_home',
        'component_name',
        'amount',
        'pf_applicable',
        'esi_applicable',
        'pt_applicable',
        'pt_state',
        'tds_applicable',
        'tax_regime',
        'status',
        'ctc_reconciled',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'effective_from' => 'date',

        'ctc_monthly' => 'decimal:2',
        'ctc_annual' => 'decimal:2',
        'gross_salary' => 'decimal:2',
        'employer_epf' => 'decimal:2',
        'employer_esi' => 'decimal:2',
        'employer_contributions_total' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'net_take_home' => 'decimal:2',
        'amount' => 'decimal:2',

        'pf_applicable' => 'boolean',
        'esi_applicable' => 'boolean',
        'pt_applicable' => 'boolean',
        'tds_applicable' => 'boolean',
        'ctc_reconciled' => 'boolean',
    ];

    public function components()
    {
        return $this->hasMany(
            EmployeeSalaryComponent::class,
            'employee_salary_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Employee
    |--------------------------------------------------------------------------
    */

    public function employee()
    {
        return $this->belongsTo(
            User::class,
            'employee_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Salary Structure
    |--------------------------------------------------------------------------
    */

    public function salaryStructure()
    {
        return $this->belongsTo(
            SalaryStructure::class,
            'salary_structure_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Created By
    |--------------------------------------------------------------------------
    */

    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Updated By
    |--------------------------------------------------------------------------
    */

    public function updater()
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }
}
