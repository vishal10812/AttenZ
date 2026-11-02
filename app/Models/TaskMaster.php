<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskMaster extends Model
{
    use HasFactory;

    protected $table = 'taskmaster';

    protected $primaryKey = 'TaskID';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'TaskTitle',
        'TaskDescription',
        'Owner_id',
        'EstimatedEffort',
        'PlannedStartDate',
        'PlannedEndDate',
        'Status',
        'priority',
        'ActualStartDate',
        'ActualEndDate',
        'ActualEffort',
        'PercentComplete',
        'product',
        'follow_up_needed',
        'follow_up_date',
        'follow_up_time',
        'environment',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'PlannedStartDate' => 'date',
        'PlannedEndDate' => 'date',
        'ActualStartDate' => 'date',
        'ActualEndDate' => 'date',
        'follow_up_date' => 'date',
        'follow_up_needed' => 'boolean',
        'EstimatedEffort' => 'decimal:2',
        'ActualEffort' => 'decimal:2',
        'PercentComplete' => 'decimal:2',
    ];

    /**
     * Task Owner
     */
    public function owner()
    {
        return $this->belongsTo(
            User::class,
            'Owner_id',
            'id'
        );
    }

    /**
     * Task Creator
     */
    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'created_by',
            'id'
        );
    }

    /**
     * Task Updater
     */
    public function updater()
    {
        return $this->belongsTo(
            User::class,
            'updated_by',
            'id'
        );
    }

    /**
     * Task Remarks
     */
    public function remarks()
    {
        return $this->hasMany(
            TaskRemark::class,
            'task_id',
            'TaskID'
        )->latest();
    }
}