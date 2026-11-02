<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RatingMaster extends Model
{
    protected $table = 'rating_master';

    protected $fillable = [
        'rating_value',
        'rating_name',
        'description',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'rating_value' => 'decimal:2',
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
}
