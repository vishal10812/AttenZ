<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryStructureComponent extends Model
{
    use HasFactory;

    protected $table = 'salary_structure_components';

    protected $fillable = [
        'salary_structure_id',
        'component_id',
        'calculation_type',
        'percentage_of',
        'percentage_value',
        'amount',
        'display_order',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'percentage_value' => 'decimal:4',
        'amount' => 'decimal:2',
        'display_order' => 'integer',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Salary Structure
    |--------------------------------------------------------------------------
    */

    public function salaryStructure()
    {
        return $this->belongsTo(
            SalaryStructure::class,
            'salary_structure_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Salary Component
    |--------------------------------------------------------------------------
    */

    public function component()
    {
        return $this->belongsTo(
            SalaryComponentsList::class,
            'component_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Created By
    |--------------------------------------------------------------------------
    */

    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Updated By
    |--------------------------------------------------------------------------
    */

    public function updater()
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }
}
