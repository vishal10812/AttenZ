<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceLocation extends Model
{
    protected $fillable = [
        'location_name',
        'type',
        'latitude',
        'longitude',
        'radius',
        'is_active',
        'created_by',
        'updated_by',
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function userLocations()
    {
        return $this->hasMany(UserAttendanceLocation::class);
    }

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'user_attendance_locations'
        )->withPivot([
            'status',
            'created_by',
            'updated_by',
        ])->withTimestamps();
    }
}
