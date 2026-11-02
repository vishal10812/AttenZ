<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\TicketConversation;
use App\Models\TicketAttachment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->to(session('client_code') ? '/' . session('client_code') . '/login' : '/login');
        }
        
        $userSupportGroups = [];
        if ($user->hasRole('admin')) {
            $userSupportGroups = \App\Models\SupportGroup::where('status', 1)->orderBy('group_name')->get();
        } elseif ($user->hasRole('employee')) {
            $userSupportGroups = \App\Models\SupportGroup::where('status', 1)
                ->whereIn('id', function ($q) use ($user) {
                    $q->select('group_id')
                      ->from('group_members')
                      ->where('user_id', $user->id);
                })
                ->orderBy('group_name')
                ->get();
        }

        // Admins and employees can see all tickets, customers only see their own
        if ($user->hasRole('admin')) {
            $query = Ticket::query();
        } elseif ($user->hasRole('employee')) {
            // Employees only see tickets matching their support groups
            $query = Ticket::whereIn('assigned_group_id', $user->supportGroups()->pluck('group_id'));
        } else {
            $query = Ticket::where('requester_id', $user->id);
        }

        // Support Group filter
        if ($request->filled('support_group_id')) {
            $sgId = intval($request->support_group_id);
            if ($user->hasRole('employee')) {
                // Ensure they belong to the selected support group
                $hasSg = $user->supportGroups()->where('group_id', $sgId)->exists();
                if ($hasSg) {
                    $query->where('assigned_group_id', $sgId);
                } else {
                    $query->whereRaw('1 = 0');
                }
            } elseif ($user->hasRole('admin')) {
                $query->where('assigned_group_id', $sgId);
            }
        }

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_no', 'like', '%' . $search . '%')
                  ->orWhere('subject', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Priority filter
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $tickets = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('tickets.index', compact('tickets', 'userSupportGroups'));
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->to(session('client_code') ? '/' . session('client_code') . '/login' : '/login');
        }
        return view('tickets.create', compact('user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject'     => 'required|string|max:255',
            'description' => 'nullable|string',
            'ticket_type' => 'required|in:Incident,Service Request,Problem,Change Request,Task',
            'priority'    => 'nullable|in:Low,Medium,High,Critical',
            'impact'      => 'required|in:Low,Medium,High',
            'urgency'     => 'required|in:Low,Medium,High',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240', // 10MB limit per file
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->to(session('client_code') ? '/' . session('client_code') . '/login' : '/login');
        }
        $ticketNo = 'TKT-' . strtoupper(uniqid());

        // Determine Priority automatically if not provided or set based on Impact/Urgency
        $priority = $request->priority;
        if (!$priority) {
            $impact = $request->impact;
            $urgency = $request->urgency;

            if ($impact === 'High' && $urgency === 'High') {
                $priority = 'Critical';
            } elseif ($impact === 'High' || $urgency === 'High') {
                $priority = 'High';
            } elseif ($impact === 'Medium' || $urgency === 'Medium') {
                $priority = 'Medium';
            } else {
                $priority = 'Low';
            }
        }

        // Find matching SLA Policy
        $slaPolicy = \App\Models\SlaPolicy::where('priority_level', $priority)
            ->where('active', 1)
            ->first();

        if (!$slaPolicy) {
            // Create default fallback policy
            $slaPolicy = \App\Models\SlaPolicy::create(
                [
                    'sla_name'           => "Default {$priority} SLA Policy",
                    'priority_level'     => $priority,
                    'response_minutes'   => 120, // 2 hours
                    'resolution_minutes' => 480, // 8 hours
                    'active'             => 1,
                    'description'        => "Default fallback SLA policy for {$priority} priority",
                ]
            );
        }

        $responseDueAt = now()->addMinutes($slaPolicy->response_minutes);
        $resolutionDueAt = now()->addMinutes($slaPolicy->resolution_minutes);

        // Find or create L1 support group
        $l1Group = \App\Models\SupportGroup::firstOrCreate(
            ['group_name' => 'L1'],
            [
                'description' => 'Level 1 Support Triage Group',
                'email'       => 'l1@unibs.com',
                'status'      => 1
            ]
        );

        $ticket = Ticket::create([
            'ticket_no'              => $ticketNo,
            'subject'                => $request->subject,
            'description'            => $request->description,
            
            'requester_id'           => $user->id,
            'requester_name'         => $user->name,
            'requester_email'        => $user->email,
            
            'ticket_type'            => $request->ticket_type,
            'source'                 => 'Portal',
            'priority'               => $priority,
            'impact'                 => $request->impact,
            'urgency'                => $request->urgency,
            'status'                 => 'Open',
            'assigned_group_id'      => $l1Group->id,
            'assigned_group_type_id' => $l1Group->group_type_id,
            
            'sla_id'                 => $slaPolicy->id,
            'response_due_at'        => $responseDueAt,
            'resolution_due_at'      => $resolutionDueAt,

            'created_by'             => $user->id,
            'updated_by'             => $user->id,
        ]);

        // Handle attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('ticket_attachments');
                TicketAttachment::create([
                    'ticket_id'          => $ticket->id,
                    'file_name'          => $file->hashName(),
                    'original_file_name' => $file->getClientOriginalName(),
                    'file_path'          => $path,
                    'file_size'          => $file->getSize(),
                    'uploaded_by'        => $user->id,
                ]);
            }
        }

        // Email dispatch wrapper logic
        try {
            $groupEmail = $l1Group->email;
            if ($groupEmail) {
                $mailable = new \App\Mail\TicketNotificationMail($ticket, 'raised');
                app(\App\Services\ServiceDeskMailService::class)->send($groupEmail, $mailable);
            }
        } catch (\Throwable $e) {
            \Log::error('Failed to send ticket raised notification: ' . $e->getMessage());
        }

        return redirect()->route('tickets.index')->with('success', "Ticket raised successfully! Ticket Number: {$ticketNo}");
    }

    public function show($id)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->to(session('client_code') ? '/' . session('client_code') . '/login' : '/login');
        }
        
        if ($user->hasRole('admin')) {
            $query = Ticket::query();
        } elseif ($user->hasRole('employee')) {
            $query = Ticket::where(function ($q) use ($user) {
                $q->where('requester_id', $user->id)
                  ->orWhere('assigned_to', $user->id)
                  ->orWhereIn('assigned_group_id', function ($sub) use ($user) {
                      $sub->select('group_id')
                          ->from('group_members')
                          ->where('user_id', $user->id);
                  });
            });
        } else {
            $query = Ticket::where('requester_id', $user->id);
        }

        $ticket = $query->with(['conversations.attachments', 'activities', 'attachments', 'category', 'subcategory', 'assignedGroup', 'assignee'])->findOrFail($id);

        // Check if user is admin or member of a support group with L1 Group Type
        $isL1Member = false;
        $l1GroupType = \App\Models\GroupType::where('name', 'L1')->first();
        if ($l1GroupType) {
            $isL1Member = \App\Models\GroupMember::where('user_id', $user->id)
                ->whereIn('group_id', function ($q) use ($l1GroupType) {
                    $q->select('id')
                      ->from('support_groups')
                      ->where('group_type_id', $l1GroupType->id);
                })
                ->exists();
        }
        $canAssign = $isL1Member || $user->hasRole(['admin']);

        // Data for dropdowns
        $supportGroups = \App\Models\SupportGroup::where('status', 1)->get();
        $categories = \App\Models\Category::where('status', 1)->with('subCategories')->get();

        // Map support groups to their members for dynamic dropdown
        $groupMembersMap = [];
        foreach (\App\Models\SupportGroup::with('members.user')->get() as $group) {
            $groupMembersMap[$group->id] = $group->members->map(function ($m) {
                return [
                    'id'            => $m->user_id,
                    'name'          => $m->user?->name ?? 'Unknown User',
                ];
            })->toArray();
        }

        // Fetch watchers of this ticket
        $watchers = \App\Models\Watcher::with('user')->where('ticket_id', $ticket->id)->get();
        // Fetch all users to allow adding a watcher
        $allUsers = \App\Models\User::orderBy('name')->get();

        // Map categories to their subcategories for dynamic dropdown
        $categorySubcategoriesMap = [];
        foreach (\App\Models\Category::with('subCategories')->get() as $cat) {
            $categorySubcategoriesMap[$cat->id] = $cat->subCategories->map(function ($sub) {
                return [
                    'id'   => $sub->id,
                    'name' => $sub->sub_category_name
                ];
            })->toArray();
        }

        return view('tickets.show', compact(
            'ticket',
            'canAssign',
            'supportGroups',
            'categories',
            'groupMembersMap',
            'categorySubcategoriesMap',
            'watchers',
            'allUsers'
        ));
    }

    public function storeConversation(Request $request, $id)
    {
        $request->validate([
            'message'       => 'required|string',
            'attachments.*' => 'nullable|file|max:10240',
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->to(session('client_code') ? '/' . session('client_code') . '/login' : '/login');
        }
        
        if ($user->hasRole(['admin', 'employee'])) {
            $ticket = Ticket::findOrFail($id);
        } else {
            $ticket = Ticket::where('requester_id', $user->id)->findOrFail($id);
        }

        $conv = TicketConversation::create([
            'ticket_id'          => $ticket->id,
            'message'            => $request->message,
            'is_public'          => 1,
            'posted_by'          => $user->id,
            'posted_by_name'     => $user->name,
            'communication_type' => 'Comment',
        ]);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('ticket_attachments');
                TicketAttachment::create([
                    'ticket_id'          => $ticket->id,
                    'conversation_id'    => $conv->id,
                    'file_name'          => $file->hashName(),
                    'original_file_name' => $file->getClientOriginalName(),
                    'file_path'          => $path,
                    'file_size'          => $file->getSize(),
                    'uploaded_by'        => $user->id,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Message posted successfully.');
    }

    public function updateAttributes(Request $request, $id)
    {
        $request->validate([
            'status'           => 'required|in:Open,Assigned,In Progress,On Hold,Pending User Input,Pending Vendor Input,Resolved,Closed,Cancelled',
            'ticket_type'      => 'required|in:Incident,Service Request,Problem,Change Request,Task',
            'priority'         => 'required|in:Low,Medium,High,Critical',
            'impact'           => 'required|in:Low,Medium,High',
            'urgency'          => 'required|in:Low,Medium,High',
            'resolution_code'  => 'nullable|string|max:100',
            'resolution_notes' => 'nullable|string',
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->to(session('client_code') ? '/' . session('client_code') . '/login' : '/login');
        }
        
        if ($user->hasRole(['admin', 'employee'])) {
            $ticket = Ticket::findOrFail($id);
        } else {
            $ticket = Ticket::where('requester_id', $user->id)->findOrFail($id);
        }

        $updateData = [
            'status'      => $request->status,
            'ticket_type' => $request->ticket_type,
            'priority'    => $request->priority,
            'impact'      => $request->impact,
            'urgency'     => $request->urgency,
            'updated_by'  => $user->id,
        ];

        if ($request->filled('resolution_code')) {
            $updateData['resolution_code'] = $request->resolution_code;
        }

        if ($request->filled('resolution_notes')) {
            $updateData['resolution_notes'] = $request->resolution_notes;
        }

        if ($request->status === 'Resolved' && !$ticket->resolved_at) {
            $updateData['resolved_at'] = now();
        }

        if ($request->status === 'Closed' && !$ticket->closed_at) {
            $updateData['closed_at'] = now();
        }

        $ticket->update($updateData);

        return redirect()->back()->with('success', 'Ticket attributes updated successfully.');
    }

    public function downloadAttachment($id)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->to(session('client_code') ? '/' . session('client_code') . '/login' : '/login');
        }
        $attachment = TicketAttachment::findOrFail($id);
        
        // Find corresponding ticket
        $ticket = Ticket::findOrFail($attachment->ticket_id);
        
        // Authorization check: Admins, employees, or requester
        if (!$user->hasRole(['admin', 'employee']) && $ticket->requester_id !== $user->id) {
            abort(403, 'Unauthorized access to this attachment.');
        }

        if (Storage::disk('local')->exists($attachment->file_path)) {
            return Storage::disk('local')->download($attachment->file_path, $attachment->original_file_name);
        }

        if (Storage::disk('public')->exists($attachment->file_path)) {
            return Storage::disk('public')->download($attachment->file_path, $attachment->original_file_name);
        }

        abort(404, 'Attachment file not found on disk.');
    }

    public function assign(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->to(session('client_code') ? '/' . session('client_code') . '/login' : '/login');
        }
        
        // Check if user is admin or member of a support group with L1 Group Type
        $isL1Member = false;
        $l1GroupType = \App\Models\GroupType::where('name', 'L1')->first();
        if ($l1GroupType) {
            $isL1Member = \App\Models\GroupMember::where('user_id', $user->id)
                ->whereIn('group_id', function ($q) use ($l1GroupType) {
                    $q->select('id')
                      ->from('support_groups')
                      ->where('group_type_id', $l1GroupType->id);
                })
                ->exists();
        }
        
        if (!$isL1Member && !$user->hasRole(['admin'])) {
            abort(403, 'Unauthorized. Only L1 Group Type members and Administrators can triage tickets.');
        }

        $request->validate([
            'assigned_group_id'      => 'required|exists:support_groups,id',
            'assigned_to'            => 'nullable|exists:users,id',
            'category_id'            => 'nullable|exists:categories,id',
            'subcategory_id'         => 'nullable|exists:sub_categories,id',
        ]);

        $ticket = Ticket::findOrFail($id);

        $assignedGroup = \App\Models\SupportGroup::find($request->assigned_group_id);
        $groupTypeId = $assignedGroup?->group_type_id;

        $ticket->update([
            'assigned_group_id'      => $request->assigned_group_id,
            'assigned_group_type_id' => $groupTypeId,
            'assigned_to'            => $request->assigned_to,
            'category_id'            => $request->category_id,
            'subcategory_id'         => $request->subcategory_id,
            'status'                 => 'Assigned', // Automatically change status to Assigned
            'updated_by'             => $user->id,
        ]);

        return redirect()->back()->with('success', 'Ticket assigned and categorized successfully.');
    }

    public function assignToMe($id)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->to(session('client_code') ? '/' . session('client_code') . '/login' : '/login');
        }
        if (!$user->hasAnyRole(['admin', 'employee'])) {
            abort(403, 'Unauthorized.');
        }

        $ticket = Ticket::findOrFail($id);

        if ($ticket->assigned_to !== null) {
            return redirect()->back()->with('error', 'This ticket is already assigned.');
        }

        // Employee authorization check
        if ($user->hasRole('employee') && !$user->hasRole('admin')) {
            $canView = ($ticket->requester_id == $user->id) ||
                ($ticket->assigned_group_id && $user->supportGroups()
                    ->where('group_id', $ticket->assigned_group_id)
                    ->exists());

            if (!$canView) {
                abort(403, 'Unauthorized.');
            }
        }

        $groupId = $ticket->assigned_group_id;
        if (!$groupId) {
            $groupId = \App\Models\GroupMember::where('user_id', $user->id)->value('group_id');
        }

        $assignedGroup = \App\Models\SupportGroup::find($groupId);
        $groupTypeId = $assignedGroup?->group_type_id;

        $ticket->update([
            'assigned_group_id'      => $groupId,
            'assigned_group_type_id' => $groupTypeId,
            'assigned_to'            => $user->id,
            'status'                 => 'Assigned',
            'updated_by'             => $user->id,
        ]);

        \App\Models\TicketActivityLog::create([
            'ticket_id'    => $ticket->id,
            'action_type'  => 'Assignment',
            'field_name'   => 'assigned_to',
            'old_value'    => null,
            'new_value'    => $user->name,
            'performed_by' => $user->id,
            'remarks'      => 'Ticket assigned to self.',
            'created_at'   => now(),
        ]);

        return redirect()->back()->with('success', 'Ticket successfully assigned to you.');
    }
}
