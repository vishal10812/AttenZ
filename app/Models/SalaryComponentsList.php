<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryComponentsList extends Model
{
    use HasFactory;

    protected $table = 'salary_components_list';

    protected $fillable = [
        'component_name',
        'type',
        'calculation_type',
        'percentage_of',
        'display_order',
        'is_taxable',
        'is_pf_applicable',
        'is_esi_applicable',
        'active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'display_order' => 'integer',
        'is_taxable' => 'boolean',
        'is_pf_applicable' => 'boolean',
        'is_esi_applicable' => 'boolean',
        'active' => 'boolean',
    ];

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

    public function salaryStructureComponents()
    {
        return $this->hasMany(
            SalaryStructureComponent::class,
            'component_id'
        );
    }
}
