<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserViolation extends Model
{
    use HasFactory;

    protected $table = 'user_violations';

    protected $fillable = [
        'violation_no',
        'user_id',
        'violation_date',
        'violation_type',
        'severity',
        'title',
        'description',
        'reported_by',
        'action_taken',
        'status',
        'attachment_path',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'violation_date' => 'date',
    ];

    /**
     * Employee against whom violation is created.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * User who reported the violation.
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    /**
     * User who created the record.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * User who last updated the record.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Violation case history / remarks.
     */
    public function remarks(): HasMany
    {
        return $this->hasMany(
            UserViolationRemark::class,
            'violation_id'
        );
    }
}
