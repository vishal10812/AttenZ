<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAppraisal extends Model
{
    protected $table = 'user_appraisal';

    protected $fillable = [
        'user_id',
        'appraisal_cycle_id',
        'manager_id',
        'skip_manager_id',
        'self_rating_id',
        'manager_rating_id',
        'final_score',
        'status',
        'user_remarks',
        'manager_remarks',
        'hr_remarks',
        'submitted_on',
        'manager_reviewed_on',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'final_score' => 'decimal:2',
        'submitted_on' => 'datetime',
        'manager_reviewed_on' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function skipManager()
    {
        return $this->belongsTo(User::class, 'skip_manager_id');
    }

    public function appraisalCycle()
    {
        return $this->belongsTo(
            AppraisalCycle::class,
            'appraisal_cycle_id'
        );
    }

    public function selfRating()
    {
        return $this->belongsTo(
            RatingMaster::class,
            'self_rating_id'
        );
    }

    public function managerRating()
    {
        return $this->belongsTo(
            RatingMaster::class,
            'manager_rating_id'
        );
    }

    public function kpis()
    {
        return $this->hasMany(
            UserAppraisalKpi::class,
            'user_appraisal_id'
        );
    }

    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function updater()
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }
    
}
