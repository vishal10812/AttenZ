<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Team;
use App\Models\Branch;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',

        'personal_mobile',
        'personal_imei_1',
        'personal_imei_2',

        'offical_mobile',
        'offical_imei_1',
        'offical_imei_2',

        'personal_mobile_app',
        'offical_mobile_app',

        'personal_device_id',
        'offical_device_id',

        'roles',
        'team_id',
        'branch_id',
        'base_location_id',
        'current_location_id',

        // 'customers',
        'status',
        'manager_id',
        'fcm_tocken',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',

        'roles' => 'array',
        'customers' => 'array',

        'personal_mobile_app' => 'array',
        'offical_mobile_app' => 'array',
    ];

    /* ---------------- Relationships ---------------- */

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function subordinates()
    {
        return $this->hasMany(User::class, 'manager_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    // Employee's permanent/base branch
    public function baseLocation()
    {
        return $this->belongsTo(Branch::class, 'base_location_id');
    }

    // Employee's current working branch
    public function currentLocation()
    {
        return $this->belongsTo(Branch::class, 'current_location_id');
    }

    /* ---------------- Role Helpers ---------------- */

    public function hasRole($roles)
    {
        return !empty(array_intersect((array) $roles, $this->roles ?? []));
    }

    public function hasAnyRole($roles)
    {
        $userRoles = $this->roles ?? [];

        if (is_string($userRoles)) {
            $userRoles = json_decode($userRoles, true);
        }

        return count(array_intersect($roles, $userRoles ?? [])) > 0;
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // Attendance Location Relationships
    public function attendanceLocations()
    {
        return $this->belongsToMany(
            AttendanceLocation::class,
            'user_attendance_locations'
        )->withPivot([
            'status',
            'created_by',
            'updated_by'
        ])->withTimestamps();
    }

    public function userAttendanceLocations()
    {
        return $this->hasMany(UserAttendanceLocation::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function personalInfo()
    {
        return $this->hasOne(PersonalInfo::class);
    }

    public function designation()
    {
        return $this->belongsTo(DesignationMaster::class, 'designation_id');
    }

    public function supportGroups()
    {
        return $this->belongsToMany(
            SupportGroup::class,
            'group_members',
            'user_id',
            'group_id'
        );
    }
}
