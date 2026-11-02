<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    
    protected $fillable = [
        'team_name',
        'status',
        'status_message',
        'created_by',
        'updated_by',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
    
        public function getNameAttribute()
    {
        return $this->attributes['team_name'] ?? null;
    }
}