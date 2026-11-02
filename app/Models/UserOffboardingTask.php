<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserOffboardingTask extends Model
{
    protected $table = 'user_offboarding_tasks';

    protected $fillable = [
        'resignation_id',
        'employee_id',
        'template_id',
        'assigned_to',
        'due_date',
        'status',
        'remarks',
        'completed_by',
        'completed_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'due_date' => 'date',
        'completed_at' => 'datetime',
    ];


    // ============================================================
    // RESIGNATION
    // ============================================================
    public function resignation()
    {
        return $this->belongsTo(
            UserResignation::class,
            'resignation_id'
        );
    }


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
    // TASK TEMPLATE
    // ============================================================
    public function template()
    {
        return $this->belongsTo(
            OffboardingTaskTemplate::class,
            'template_id'
        );
    }


    // ============================================================
    // ASSIGNED USER
    // ============================================================
    public function assignedTo()
    {
        return $this->belongsTo(
            User::class,
            'assigned_to'
        );
    }


    // ============================================================
    // COMPLETED BY
    // ============================================================
    public function completedBy()
    {
        return $this->belongsTo(
            User::class,
            'completed_by'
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
}

