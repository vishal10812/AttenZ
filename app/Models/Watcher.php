<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Watcher extends Model
{

    protected $table = 'watcher';

    protected $fillable = [
        'ticket_id',
        'user_id',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
