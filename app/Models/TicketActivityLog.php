<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketActivityLog extends Model
{

    public $timestamps = false;
    protected $table = 'ticket_activity_log';

    protected $fillable = [
        'ticket_id',
        'action_type',
        'field_name',
        'old_value',
        'new_value',
        'performed_by',
        'remarks',
        'created_at',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
