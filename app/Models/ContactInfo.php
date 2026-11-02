<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInfo extends Model
{

    protected $table = 'contact_infos';
    protected $fillable = [
        'user_id',
        'current_address',
        'permanent_address',
        'emergency_address',
        'emergency_name',
        'emergency_mobile',
        'email',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
