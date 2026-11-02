<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CallReviewSetting extends Model
{
    protected $fillable = [
        'param_name',
        'param_value',
        'remarks',
        'created_by',
        'updated_by',
    ];

    /**
     * User who created the record.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * User who last updated the record.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
