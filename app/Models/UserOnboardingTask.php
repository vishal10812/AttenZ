<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserOnboardingTask extends Model
{
    use HasFactory;

    protected $table = 'user_onboarding_tasks';

    protected $fillable = [
        'onboarding_id',
        'task_template_id',
        'assigned_to',
        'due_date',
        'status',
        'completed_at',
        'remarks',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'due_date' => 'date',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function onboarding()
    {
        return $this->belongsTo(
            UserOnboarding::class,
            'onboarding_id'
        );
    }

    public function taskTemplate()
    {
        return $this->belongsTo(
            OnboardingTaskTemplate::class,
            'task_template_id'
        );
    }

    public function assignedTo()
    {
        return $this->belongsTo(
            User::class,
            'assigned_to'
        );
    }

    public function createdBy()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function updatedBy()
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }
}
