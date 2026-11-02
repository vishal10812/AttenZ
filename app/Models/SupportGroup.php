<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportGroup extends Model
{

    protected $fillable = [
        'group_name',
        'description',
        'email',
        'status',
        'group_type_id',
    ];

    public function members()
    {
        return $this->hasMany(GroupMember::class, 'group_id');
    }

    public function groupType()
    {
        return $this->belongsTo(GroupType::class, 'group_type_id');
    }
}
