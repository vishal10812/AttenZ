<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeSalaryComponent extends Model
{
    use HasFactory;

    protected $table = 'employee_salary_components';

    protected $fillable = [
        'employee_salary_id',
        'employee_id',
        'component_id',
        'component_name',
        'component_type',
        'component_amount',
        'formula_remark',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'component_amount' => 'decimal:2',
    ];

    public function employeeSalary()
    {
        return $this->belongsTo(
            EmployeeSalary::class,
            'employee_salary_id'
        );
    }

    public function component()
    {
        return $this->belongsTo(
            SalaryComponentsList::class,
            'component_id'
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
}
