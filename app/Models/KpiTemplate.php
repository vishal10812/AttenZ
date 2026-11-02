<?php

namespace App\Models;

use App\Models\Team;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiTemplate extends Model
{
    protected $table = 'kpi_template';

    protected $fillable = [
        'name',
        'team_id',
        'target',
        'weightage',
        'description',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'target' => 'decimal:2',
        'weightage' => 'decimal:2',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function appraisalKpis()
    {
        return $this->hasMany(
            UserAppraisalKpi::class,
            'kpi_template_id'
        );
    }

    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }
}
