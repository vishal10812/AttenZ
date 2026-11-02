<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CallReviewTranscript extends Model
{
    protected $table = 'call_review_transcript';

    protected $fillable = [
        'review_id',
         'transcription',
        'created_by',
        'updated_by',
    ];
}