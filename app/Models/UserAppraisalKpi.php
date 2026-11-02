<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAppraisalKpi extends Model
{
    protected $table = 'user_appraisal_kpi';

    protected $fillable = [
        'user_appraisal_id',
        'kpi_template_id',
        'target',
        'actual',
        'achievement_percentage',
        'self_rating_id',
        'manager_rating_id',
        'status',
        'created_by',
        'updated_by',
    ];

    public function userAppraisal()
    {
        return $this->belongsTo(
            UserAppraisal::class,
            'user_appraisal_id'
        );
    }

    public function kpiTemplate()
    {
        return $this->belongsTo(
            KpiTemplate::class,
            'kpi_template_id'
        );
    }

    public function managerRating()
    {
        return $this->belongsTo(RatingMaster::class, 'manager_rating_id');
    }

    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Self Rating
     */
    public function selfRating()
    {
        return $this->belongsTo(
            RatingMaster::class,
            'self_rating_id'
        );
    }

    /**
     * Manager Rating
     */
    // public function managerRating()
    // {
    //     return $this->belongsTo(
    //         RatingMaster::class,
    //         'manager_rating_id'
    //     );
    // }
}
