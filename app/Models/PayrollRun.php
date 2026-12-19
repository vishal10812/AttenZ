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
        'employee_salary_id',
        'working_days',
        'present_days',
        'paid_leave_days',
        'unpaid_leave_days',
        'weekly_off_days',
        'holiday_days',
        'paid_days',
        'lop_days',
        'ctc_monthly',
        'gross_earnings',
        'employer_epf',
        'employer_esi',
        'employer_contributions_total',
        'total_deductions',
        'net_salary',
        'payable_salary',
        'ctc_reconciled',
        'status',
        'remarks',
        'calculation_snapshot',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'working_days' => 'decimal:2',
        'present_days' => 'decimal:2',
        'paid_leave_days' => 'decimal:2',
        'unpaid_leave_days' => 'decimal:2',
        'weekly_off_days' => 'decimal:2',
        'holiday_days' => 'decimal:2',
        'paid_days' => 'decimal:2',
        'lop_days' => 'decimal:2',
        'ctc_monthly' => 'decimal:2',
        'gross_earnings' => 'decimal:2',
        'employer_epf' => 'decimal:2',
        'employer_esi' => 'decimal:2',
        'employer_contributions_total' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'payable_salary' => 'decimal:2',
        'ctc_reconciled' => 'boolean',
        'calculation_snapshot' => 'array',
    ];

    public function employeeSalary()
    {
        return $this->belongsTo(
            EmployeeSalary::class,
            'employee_salary_id'
        );
    }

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
