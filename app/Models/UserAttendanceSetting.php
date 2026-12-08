<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAttendanceSetting extends Model
{
    protected $table = 'user_attendance_settings';

    protected $fillable = [
        'user_id',
        'param_id',
        'param_value',
        'remarks',
        'created_by',
        'updated_by',
    ];

    public function attendanceSetting(): BelongsTo
    {
        return $this->belongsTo(
            AttendanceSetting::class,
            'param_id',
            'id'
        );
    }
}