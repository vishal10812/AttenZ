<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserKpiAppraisalRemark extends Model
{
    protected $table = 'user_kpi_appraisal_remarks';

    public $timestamps = false;

    protected $fillable = [
        'user_appraisal_kpi_id',
        'remarks_by',
        'remarks',
        'created_by',
        'remark_type',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * User who created the remark.
     */
    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
