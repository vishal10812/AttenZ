<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserOnboarding extends Model
{
    use HasFactory;

    protected $table = 'user_onboarding';

    protected $fillable = [
        'user_id',
        'offer_date',
        'offer_accepted_date',
        'joining_date',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'offer_date' => 'date',
        'offer_accepted_date' => 'date',
        'joining_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
