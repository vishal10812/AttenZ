<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceMetric extends Model
{
    protected $table = 'attendance_metrics';

    protected $fillable = [
        'user_id',
        'date',
        'avg_hours',
        'shortage_hours',
        'punch_hours',
        'on_duty_hours',
        'created_by',
        'updated_by',
    ];
}