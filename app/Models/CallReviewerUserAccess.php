<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class CallReviewerUserAccess extends Model
{
    use HasFactory;

    protected $table = 'call_reviewer_user_access';

    protected $fillable = [
        'user_id',
        'user_access_for',
        'listener_access',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'user_access_for' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | Reviewer User
    |--------------------------------------------------------------------------
    */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Created By
    |--------------------------------------------------------------------------
    */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Updated By
    |--------------------------------------------------------------------------
    */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
