<?php

namespace App\Traits;

use App\Models\SupportGroup;
use App\Models\Ticket;
use App\Models\GroupMember;

trait HasServiceDesk
{
    /**
     * Get all support groups assigned to the user.
     */
    public function supportGroups()
    {
        return $this->belongsToMany(
            SupportGroup::class,
            'group_members',
            'user_id',
            'group_id'
        );
    }

    /**
     * Get tickets where this user is the requester.
     */
    public function requestedTickets()
    {
        return $this->hasMany(Ticket::class, 'requester_id');
    }

    /**
     * Get tickets assigned to this user.
     */
    public function assignedTickets()
    {
        return $this->hasMany(Ticket::class, 'assignee_id');
    }
}
