<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OffboardingTaskTemplate extends Model
{
    protected $table = 'offboarding_task_templates';

    protected $fillable = [
        'task_name',
        'task_category',
        'description',
        'display_order',
        'due_days',
        'mandatory_flag',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'mandatory_flag' => 'boolean',
        'display_order' => 'integer',
        'due_days' => 'integer',
    ];

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }
}
