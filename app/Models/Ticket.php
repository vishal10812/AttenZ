<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\TicketActivityLog;

class Ticket extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'ticket_no',
        'subject',
        'description',
        'requester_id',
        'requester_name',
        'requester_email',
        'requester_mobile',
        'company_id',
        'department_id',
        'location_id',
        'category_id',
        'subcategory_id',
        'service_id',
        'ticket_type',
        'source',
        'priority',
        'impact',
        'urgency',
        'status',
        'sub_status',
        'assigned_group_id',
        'assigned_to',
        'sla_id',
        'response_due_at',
        'resolution_due_at',
        'first_response_at',
        'resolved_at',
        'closed_at',
        'estimated_hours',
        'actual_hours',
        'email_message_id',
        'email_thread_id',
        'resolution_code',
        'resolution_notes',
        'created_by',
        'updated_by',
        'assigned_group_type_id',
        'sla_warning_sent',
    ];

    protected $attributes = [
        'status' => 'Open',
    ];

    public static function calculatePriority($impact, $urgency)
    {
        if ($impact === 'High') {
            if ($urgency === 'High') return 'Critical';
            if ($urgency === 'Medium') return 'High';
            return 'Medium';
        }

        if ($impact === 'Medium') {
            if ($urgency === 'High') return 'High';
            if ($urgency === 'Medium') return 'Medium';
            return 'Low';
        }

        // Impact === 'Low'
        if ($urgency === 'High') return 'Medium';
        return 'Low';
    }

    public function conversations()
    {
        return $this->hasMany(TicketConversation::class)->orderBy('created_at', 'asc');
    }

    public function activities()
    {
        return $this->hasMany(TicketActivityLog::class)->orderBy('created_at', 'desc');
    }

    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class)->whereNull('conversation_id');
    }

    public function allAttachments()
    {
        return $this->hasMany(TicketAttachment::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subcategory()
    {
        return $this->belongsTo(SubCategory::class, 'subcategory_id');
    }

    public function assignedGroup()
    {
        return $this->belongsTo(SupportGroup::class, 'assigned_group_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function assignedGroupType()
    {
        return $this->belongsTo(GroupType::class, 'assigned_group_type_id');
    }

    protected static function booted()
    {
        static::created(function ($ticket) {
            TicketActivityLog::create([
                'ticket_id'    => $ticket->id,
                'action_type'  => 'Create',
                'performed_by' => auth()->id() ?? $ticket->requester_id,
                'remarks'      => 'Ticket created: ' . $ticket->ticket_no,
            ]);
        });

        static::updating(function ($ticket) {
            $dirty = $ticket->getDirty();
            $userId = auth()->id() ?? $ticket->requester_id;
            
            foreach ($dirty as $field => $newValue) {
                if (in_array($field, ['updated_at', 'created_at'])) {
                    continue;
                }
                
                $oldValue = $ticket->getOriginal($field);
                
                TicketActivityLog::create([
                    'ticket_id'    => $ticket->id,
                    'action_type'  => 'Update',
                    'field_name'   => $field,
                    'old_value'    => is_scalar($oldValue) ? (string)$oldValue : json_encode($oldValue),
                    'new_value'    => is_scalar($newValue) ? (string)$newValue : json_encode($newValue),
                    'performed_by' => $userId,
                    'remarks'      => "Updated field '{$field}' from '{$oldValue}' to '{$newValue}'",
                ]);
            }
        });
    }
}
