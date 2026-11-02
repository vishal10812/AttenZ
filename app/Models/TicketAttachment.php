<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketAttachment extends Model
{

    protected $table = 'ticket_attachments';

    public $timestamps = false;

    protected $fillable = [
        'ticket_id',
        'conversation_id',
        'file_name',
        'original_file_name',
        'file_path',
        'file_size',
        'uploaded_by',
        'created_at',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function conversation()
    {
        return $this->belongsTo(TicketConversation::class, 'conversation_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
