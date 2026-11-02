<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketConversation extends Model
{

    public $timestamps = false;

    protected $fillable = [
        'ticket_id',
        'message',
        'is_public',
        'posted_by',
        'posted_by_name',
        'communication_type',
        'created_at',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class, 'conversation_id');
    }
}
