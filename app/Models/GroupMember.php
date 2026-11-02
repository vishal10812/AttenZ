<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupMember extends Model
{

    protected $fillable = [
        'group_id',
        'user_id',
    ];

    public function supportGroup()
    {
        return $this->belongsTo(SupportGroup::class, 'group_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
