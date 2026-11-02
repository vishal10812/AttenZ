<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskRemark extends Model
{
    protected $table = 'task_remarks';

    protected $fillable = [
        'task_id',
        'remark_type',
        'remarks',
        'task_update',
        'created_by',
        'updated_by',
    ];

    public function task()
    {
        return $this->belongsTo(TaskMaster::class, 'task_id', 'TaskID');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
