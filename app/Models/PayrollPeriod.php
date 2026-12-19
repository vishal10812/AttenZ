<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollPeriod extends Model
{
    use HasFactory;

    protected $table = 'payroll_periods';

    protected $fillable = [
        'payroll_month',
        'payroll_year',
        'period_start',
        'period_end',
        'status',
        'processed_by',
        'processed_at',
        'payroll_days_policy',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'payroll_month' => 'integer',
        'payroll_year' => 'integer',

        'period_start' => 'date',
        'period_end' => 'date',

        'processed_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function processedBy()
    {
        return $this->belongsTo(
            User::class,
            'processed_by'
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
