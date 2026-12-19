<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollRunComponent extends Model
{
    use HasFactory;

    protected $table = 'payroll_run_components';

    protected $fillable = [
        'payroll_run_id',
        'component_id',
        'component_type',
        'monthly_amount',
        'amount',
        'formula_remark',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'monthly_amount' => 'decimal:2',
        'amount' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Payroll Run
    |--------------------------------------------------------------------------
    */

    public function payrollRun()
    {
        return $this->belongsTo(
            PayrollRun::class,
            'payroll_run_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Salary Component
    |--------------------------------------------------------------------------
    */

    public function component()
    {
        return $this->belongsTo(
            SalaryComponentsList::class,
            'component_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Creator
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
    | Updater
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
