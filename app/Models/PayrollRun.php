<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PayrollPayment;
use App\Models\PayrollRunComponent;

class PayrollRun extends Model
{
    use HasFactory;

    protected $table = 'payroll_runs';

    protected $fillable = [
        'payroll_period_id',
        'employee_id',
        'working_days',
        'present_days',
        'paid_days',
        'lop_days',
        'gross_earnings',
        'total_deductions',
        'net_salary',
        'payable_salary',
        'status',
        'remarks',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'working_days' => 'decimal:2',
        'present_days' => 'decimal:2',
        'paid_days' => 'decimal:2',
        'lop_days' => 'decimal:2',
        'gross_earnings' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'payable_salary' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function payrollPeriod()
    {
        return $this->belongsTo(
            PayrollPeriod::class,
            'payroll_period_id'
        );
    }

    public function employee()
    {
        return $this->belongsTo(
            User::class,
            'employee_id'
        );
    }

    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function updater()
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }

    public function components()
    {
        return $this->hasMany(
            PayrollRunComponent::class,
            'payroll_run_id'
        );
    }

    public function payments()
    {
        return $this->hasMany(
            PayrollPayment::class,
            'payroll_run_id'
        );
    }
}
