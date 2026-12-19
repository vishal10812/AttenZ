<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalllogReviewHistory extends Model
{
    protected $table = 'calllog_review_history';

    protected $fillable = [
        'review_id',
        'reviwed_by',
        'reviwed_at',
    ];

    protected $casts = [
        'reviwed_at' => 'datetime',
    ];

    public function review()
    {
        return $this->belongsTo(Review::class, 'review_id');
    }

    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviwed_by');
    }
}
