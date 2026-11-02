<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserResignation extends Model
{
    protected $table = 'user_resignations';

    protected $fillable = [
        'employee_id',
        'resignation_reason_id',
        'resignation_date',
        'proposed_last_working_date',
        'approved_last_working_date',
        'notice_period_days',
        'resignation_details',
        'buyout_requested',
        'buyout_amount',
        'withdrawal_requested',
        'withdrawal_reason',
        'manager_remarks',
        'hr_remarks',
        'status',
        'submitted_at',
        'approved_at',
        'completed_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'resignation_date' => 'date',
        'proposed_last_working_date' => 'date',
        'approved_last_working_date' => 'date',
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
        'completed_at' => 'datetime',
        'buyout_requested' => 'boolean',
        'withdrawal_requested' => 'boolean',
        'buyout_amount' => 'decimal:2',
    ];

    // ============================================================
    // EMPLOYEE
    // ============================================================
    public function employee()
    {
        return $this->belongsTo(
            User::class,
            'employee_id'
        );
    }

    // ============================================================
    // RESIGNATION REASON
    // ============================================================
    public function reason()
    {
        return $this->belongsTo(
            ResignationReason::class,
            'resignation_reason_id'
        );
    }

    // ============================================================
    // APPROVED BY
    // ============================================================
    public function approvedBy()
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }

    // ============================================================
    // CREATED BY
    // ============================================================
    public function createdBy()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    // ============================================================
    // UPDATED BY
    // ============================================================
    public function updatedBy()
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }

    // ============================================================
    // OFFBOARDING TASKS
    // ============================================================
    public function offboardingTasks()
    {
        return $this->hasMany(
            UserOffboardingTask::class,
            'resignation_id'
        );
    }
}

