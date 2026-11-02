<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserViolationRemark extends Model
{
    use HasFactory;

    protected $table = 'user_violation_remarks';

    protected $fillable = [
        'violation_id',
        'remark_type',
        'remarks',
        'attachment_path',
        'created_by',
        'updated_by',
    ];

    /**
     * Violation case.
     */
    public function violation(): BelongsTo
    {
        return $this->belongsTo(
            UserViolation::class,
            'violation_id'
        );
    }

    /**
     * User who created the remark.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * User who last updated the remark.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
