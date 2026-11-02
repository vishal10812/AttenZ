@extends('layouts.app')

@section('title', 'Ticket Details | Unibs Tools')

@section('content')
        <div class="container py-4">
            <!-- Back Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold">
                    <i class="fa-solid fa-arrow-left me-1"></i>Back to List
                </a>
                <span class="text-muted small">Raised on {{ $ticket->created_at->format('d-M-Y H:i') }}</span>
            </div>

            <div class="row g-4">
                <!-- Main Details Column -->
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <span class="badge bg-secondary font-monospace text-xs mb-2">{{ $ticket->ticket_no }}</span>
                            <h3 class="card-title h4 mb-0 fw-bold text-dark">{{ $ticket->subject }}</h3>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="h6 fw-bold text-secondary mb-3 uppercase tracking-wider">Description</h5>
                            <div class="p-3 bg-light rounded-3 mb-4 text-dark font-monospace text-sm"
                                style="white-space: pre-wrap;">
                                {{ $ticket->description ?: 'No description provided.' }}
                            </div>

                            @if($ticket->attachments && $ticket->attachments->count() > 0)
                                <div class="mb-4">
                                    <h5 class="h6 fw-bold text-secondary mb-2 uppercase tracking-wider"><i class="fa-solid fa-paperclip me-1 text-primary"></i>Attachments</h5>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($ticket->attachments as $att)
                                            <a href="{{ route('tickets.attachments.download', $att->id) }}" class="btn btn-sm btn-light border d-inline-flex align-items-center gap-2" title="Download {{ $att->original_file_name }}">
                                                <i class="fa-solid fa-file-arrow-down text-primary"></i>
                                                <span>{{ $att->original_file_name }}</span>
                                                <span class="text-muted" style="font-size: 10px;">({{ number_format($att->file_size / 1024, 1) }} KB)</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($ticket->resolution_notes)
                                <hr class="my-4">
                                <h5 class="h6 fw-bold text-success mb-3 uppercase tracking-wider">Resolution Details</h5>
                                <div class="p-3 bg-success-subtle border border-success-subtle text-success rounded-3 font-monospace text-sm"
                                    style="white-space: pre-wrap;">
                                    <strong>Resolution Code:</strong> {{ $ticket->resolution_code ?: 'N/A' }}<br><br>
                                    {{ $ticket->resolution_notes }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Conversations Thread -->
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                            <h4 class="card-title h6 mb-0 fw-bold text-dark"><i
                                    class="fa-solid fa-comments text-primary me-2"></i>Conversation Thread</h4>
                            <span
                                class="badge bg-light text-secondary border rounded-pill">{{ $ticket->conversations->count() }}
                                messages</span>
                        </div>
                        <div class="card-body p-4">
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                                    <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <!-- Message Feed -->
                            <div class="message-feed mb-4" style="max-height: 50vh; overflow-y: auto; padding-right: 5px;">
                                @forelse($ticket->conversations as $msg)
                                    @php
                                        $isMe = $msg->posted_by === auth()->id();
                                    @endphp
                                    <div class="d-flex mb-3 {{ $isMe ? 'justify-content-end' : 'justify-content-start' }}">
                                        <div class="card {{ $isMe ? 'bg-primary-subtle text-dark border-0' : 'bg-light border-0' }} rounded-3"
                                            style="max-width: 80%;">
                                            <div class="card-body py-2 px-3">
                                                <div class="d-flex align-items-center justify-content-between gap-3 mb-1">
                                                    <span class="fw-bold small text-secondary">{{ $msg->posted_by_name }}</span>
                                                    <span class="text-muted"
                                                        style="font-size: 10px;">{{ \Carbon\Carbon::parse($msg->created_at)->format('d M H:i') }}</span>
                                                </div>
                                                <p class="mb-0 text-sm" style="white-space: pre-wrap;">{{ $msg->message }}</p>

                                                @if($msg->attachments && $msg->attachments->count() > 0)
                                                    <div class="mt-2 pt-2 border-top border-secondary-subtle">
                                                        <div class="d-flex flex-column gap-1">
                                                            @foreach($msg->attachments as $att)
                                                                <a href="{{ route('tickets.attachments.download', $att->id) }}" class="text-xs text-decoration-none d-inline-flex align-items-center gap-1 fw-semibold {{ $isMe ? 'text-primary-emphasis' : 'text-secondary-emphasis' }}" style="font-size: 11px;" title="Download {{ $att->original_file_name }}">
                                                                    <i class="fa-solid fa-paperclip me-1"></i>
                                                                    <span>{{ $att->original_file_name }}</span>
                                                                    <span class="text-muted fw-normal">({{ number_format($att->file_size / 1024, 1) }} KB)</span>
                                                                </a>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-4 text-muted">
                                        <i class="fa-regular fa-comment-dots fa-2x mb-2 text-secondary opacity-50"></i>
                                        <p class="small mb-0">No messages in this thread. Start the conversation below!</p>
                                    </div>
                                @endforelse
                            </div>

                            <!-- New Message Form -->
                            <form action="{{ route('tickets.conversations.store', $ticket->id) }}" method="POST" enctype="multipart/form-data" class="border-top pt-3">
                                @csrf
                                <div class="mb-3">
                                    <label for="msg_message" class="form-label fw-semibold small text-secondary">New
                                        Message</label>
                                    <textarea id="msg_message" name="message" class="form-control" rows="3"
                                        placeholder="Type your comment or update here..." required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="conv_attachments" class="form-label fw-semibold small text-secondary">Attachments</label>
                                    <input type="file" id="conv_attachments" name="attachments[]" multiple class="form-control form-control-sm">
                                    <div class="form-text text-muted" style="font-size: 11px;">You can select multiple files to upload.</div>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary btn-sm fw-semibold">
                                        <i class="fa-solid fa-paper-plane me-1"></i>Send Message
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    @if(auth()->user()->hasRole(['admin', 'employee']))
                        <!-- Ticket Activity Log / Audit Trail -->
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                                <h4 class="card-title h6 mb-0 fw-bold text-dark"><i
                                        class="fa-solid fa-list-check text-primary me-2"></i>Audit Trail / Activity Log</h4>
                                <span class="badge bg-light text-secondary border rounded-pill">{{ $ticket->activities->count() }}
                                    logs</span>
                            </div>
                            <div class="card-body p-4">
                                <div class="timeline" style="max-height: 40vh; overflow-y: auto; padding-right: 5px;">
                                    @forelse($ticket->activities as $activity)
                                        <div class="d-flex mb-3 border-start border-2 border-light ps-3 position-relative">
                                            <div class="position-absolute bg-primary rounded-circle"
                                                style="width: 8px; height: 8px; left: -5px; top: 6px;"></div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <strong class="text-xs text-dark">
                                                        @if($activity->action_type == 'Create')
                                                            Ticket Created
                                                        @else
                                                            Field Updated: <code
                                                                class="text-primary font-monospace">{{ $activity->field_name }}</code>
                                                        @endif
                                                    </strong>
                                                    <span class="text-muted small"
                                                        style="font-size: 10px;">{{ \Carbon\Carbon::parse($activity->created_at)->format('d M H:i') }}</span>
                                                </div>
                                                <p class="mb-0 text-muted text-xs font-monospace">{{ $activity->remarks }}</p>
                                                @if($activity->action_type == 'Update')
                                                    <div class="mt-1 bg-light p-2 rounded text-xs font-monospace">
                                                        <span class="text-danger">- {{ $activity->old_value ?: 'NULL' }}</span><br>
                                                        <span class="text-success">+ {{ $activity->new_value ?: 'NULL' }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center py-3 text-muted">
                                            <i class="fa-solid fa-clock-rotate-left fa-2x mb-2 text-secondary opacity-50"></i>
                                            <p class="small mb-0">No activity logs recorded.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    @endif
                </div>


                <!-- Sidebar/Metadata Column -->
                <div class="col-lg-4">
                    <!-- Status and Assignment Card (Editable) -->
                    @if(auth()->user()->hasRole(['admin', 'employee']))

                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-white border-bottom py-3">
                                <h4 class="card-title h6 mb-0 fw-bold text-dark"><i
                                        class="fa-solid fa-circle-info text-primary me-2"></i>Update Ticket Attributes</h4>
                            </div>
                            <div class="card-body p-3">
                                <form action="{{ route('tickets.update-attributes', $ticket->id) }}" method="POST">
                                    @csrf

                                    <div class="mb-2">
                                        <label for="status" class="form-label text-muted small mb-1 fw-semibold">Status</label>
                                        <select id="status" name="status" class="form-select form-select-sm" onchange="toggleResolutionFields(this.value)">
                                            @foreach(['Open', 'Assigned', 'In Progress', 'On Hold', 'Pending User Input', 'Pending Vendor Input', 'Resolved', 'Closed', 'Cancelled'] as $st)
                                                <option value="{{ $st }}" {{ $ticket->status == $st ? 'selected' : '' }}>{{ $st }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-2">
                                        <label for="ticket_type" class="form-label text-muted small mb-1 fw-semibold">Ticket
                                            Type</label>
                                        <select id="ticket_type" name="ticket_type" class="form-select form-select-sm">
                                            @foreach(['Incident', 'Service Request', 'Problem', 'Change Request', 'Task'] as $tt)
                                                <option value="{{ $tt }}" {{ $ticket->ticket_type == $tt ? 'selected' : '' }}>{{ $tt }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-2">
                                        <label for="priority" class="form-label text-muted small mb-1 fw-semibold">Priority</label>
                                        <select id="priority" name="priority" class="form-select form-select-sm">
                                            @foreach(['Low', 'Medium', 'High', 'Critical'] as $pr)
                                                <option value="{{ $pr }}" {{ $ticket->priority == $pr ? 'selected' : '' }}>{{ $pr }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-2">
                                        <label for="impact" class="form-label text-muted small mb-1 fw-semibold">Impact</label>
                                        <select id="impact" name="impact" class="form-select form-select-sm">
                                            @foreach(['Low', 'Medium', 'High'] as $imp)
                                                <option value="{{ $imp }}" {{ $ticket->impact == $imp ? 'selected' : '' }}>{{ $imp }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="urgency" class="form-label text-muted small mb-1 fw-semibold">Urgency</label>
                                        <select id="urgency" name="urgency" class="form-select form-select-sm">
                                            @foreach(['Low', 'Medium', 'High'] as $urg)
                                                <option value="{{ $urg }}" {{ $ticket->urgency == $urg ? 'selected' : '' }}>{{ $urg }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Resolution Details (Shown if Resolved or Closed) -->
                                    <div id="resolutionFields" class="p-2 mb-3 bg-light rounded border {{ in_array($ticket->status, ['Resolved', 'Closed']) ? '' : 'd-none' }}">
                                        <div class="mb-2">
                                            <label for="resolution_code" class="form-label text-muted small mb-1 fw-semibold">Resolution Code</label>
                                            <input type="text" id="resolution_code" name="resolution_code" value="{{ old('resolution_code', $ticket->resolution_code) }}" class="form-control form-control-sm" placeholder="e.g. Solved, Workaround, False Alarm">
                                        </div>
                                        <div class="mb-1">
                                            <label for="resolution_notes" class="form-label text-muted small mb-1 fw-semibold">Resolution Notes</label>
                                            <textarea id="resolution_notes" name="resolution_notes" class="form-control form-control-sm" rows="3" placeholder="Explain how the issue was resolved">{{ old('resolution_notes', $ticket->resolution_notes) }}</textarea>
                                        </div>
                                    </div>

                                    <div class="mb-2 text-muted small">
                                        <span class="fw-semibold">Source:</span> <span
                                            class="fw-bold text-dark">{{ $ticket->source }}</span>
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold mt-2">
                                        <i class="fa-solid fa-floppy-disk me-1"></i>Save Attributes
                                    </button>
                                </form>
                            </div>
                        </div>

                    @else
                        <!-- Ticket Metadata Card (Read-Only) -->
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-white border-bottom py-3">
                                <h4 class="card-title h6 mb-0 fw-bold text-dark"><i
                                        class="fa-solid fa-circle-info text-primary me-2"></i>Ticket Metadata</h4>
                            </div>
                            <div class="card-body p-3">
                                <ul class="list-group list-group-flush small">
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2.5">
                                        <span class="text-muted">Status</span>
                                        <span class="fw-semibold text-dark">{{ $ticket->status }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2.5">
                                        <span class="text-muted">Type</span>
                                        <span class="fw-semibold text-dark">{{ $ticket->ticket_type }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2.5">
                                        <span class="text-muted">Priority</span>
                                        <span class="fw-semibold text-dark">{{ $ticket->priority }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2.5">
                                        <span class="text-muted">Impact</span>
                                        <span class="fw-semibold text-dark">{{ $ticket->impact }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2.5">
                                        <span class="text-muted">Urgency</span>
                                        <span class="fw-semibold text-dark">{{ $ticket->urgency }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2.5">
                                        <span class="text-muted">Source</span>
                                        <span class="fw-semibold text-dark">{{ $ticket->source }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    @endif

                    <!-- Triage & Assignment Card -->
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <h4 class="card-title h6 mb-0 fw-bold text-dark"><i class="fa-solid fa-tags text-primary me-2"></i>Assignment & Categorization</h4>
                        </div>
                        <div class="card-body p-3">
                            @if(auth()->user()->hasRole(['admin', 'employee']) && is_null($ticket->assigned_to) && !in_array($ticket->status, ['Resolved', 'Closed', 'Cancelled']))
                                <div class="mb-3 border-bottom pb-3">
                                    <form action="{{ route('tickets.assign-to-me', $ticket->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm w-100 fw-semibold">
                                            <i class="fa-solid fa-user-check me-1"></i>Assign to Me
                                        </button>
                                    </form>
                                </div>
                            @endif

                            @if($canAssign)
                                <form action="{{ route('tickets.assign', $ticket->id) }}" method="POST">
                                    @csrf

                                    <div class="mb-2">
                                        <label for="assigned_group_id" class="form-label text-muted small mb-1 fw-semibold">Support Group</label>
                                        <select id="assigned_group_id" name="assigned_group_id" class="form-select form-select-sm" required>
                                            <option value="">-- Select Support Group --</option>
                                            @foreach($supportGroups as $group)
                                                <option value="{{ $group->id }}" {{ $ticket->assigned_group_id == $group->id ? 'selected' : '' }}>
                                                    {{ $group->group_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-2">
                                        <label for="assigned_to" class="form-label text-muted small mb-1 fw-semibold">Assignee (Agent)</label>
                                        <select id="assigned_to" name="assigned_to" class="form-select form-select-sm">
                                            <option value="">-- Select Agent --</option>
                                        </select>
                                    </div>

                                    <div class="mb-2">
                                        <label for="category_id" class="form-label text-muted small mb-1 fw-semibold">Category</label>
                                        <select id="category_id" name="category_id" class="form-select form-select-sm">
                                            <option value="">-- Select Category --</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ $ticket->category_id == $category->id ? 'selected' : '' }}>
                                                    {{ $category->category_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="subcategory_id" class="form-label text-muted small mb-1 fw-semibold">Subcategory</label>
                                        <select id="subcategory_id" name="subcategory_id" class="form-select form-select-sm">
                                            <option value="">-- Select Subcategory --</option>
                                        </select>
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                                        <i class="fa-solid fa-check-double me-1"></i>Triage & Assign
                                    </button>
                                </form>
                            @else
                                <ul class="list-group list-group-flush small">
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                        <span class="text-muted">Support Group</span>
                                        <span class="fw-semibold text-dark">{{ $ticket->assignedGroup?->group_name ?: 'None' }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                        <span class="text-muted">Group Type</span>
                                        <span class="fw-semibold text-dark">{{ $ticket->assignedGroupType?->name ?: 'None' }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                        <span class="text-muted">Assignee</span>
                                        <span class="fw-semibold text-dark">{{ $ticket->assignee?->name ?: 'Unassigned' }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                        <span class="text-muted">Category</span>
                                        <span class="fw-semibold text-dark">{{ $ticket->category?->category_name ?: 'None' }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                        <span class="text-muted">Subcategory</span>
                                        <span class="fw-semibold text-dark">{{ $ticket->subcategory?->sub_category_name ?: 'None' }}</span>
                                    </li>
                                </ul>
                            @endif
                        </div>
                    </div>

                    <!-- Requester Card -->
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom py-3">
                            <h4 class="card-title h6 mb-0 fw-bold text-dark"><i
                                    class="fa-solid fa-user text-primary me-2"></i>Requester Information</h4>
                        </div>
                        <div class="card-body p-3">
                            <ul class="list-group list-group-flush small">
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2.5">
                                    <span class="text-muted">Name</span>
                                    <span class="fw-semibold text-dark">{{ $ticket->requester_name ?: 'N/A' }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2.5">
                                    <span class="text-muted">Email</span>
                                    <span class="fw-semibold text-dark text-truncate" style="max-width: 180px;"
                                        title="{{ $ticket->requester_email }}">{{ $ticket->requester_email ?: 'N/A' }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2.5">
                                    <span class="text-muted">Mobile</span>
                                    <span class="fw-semibold text-dark">{{ $ticket->requester_mobile ?: 'N/A' }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Watchers Card -->
                    <div class="card shadow-sm border-0 mt-4 mb-4">
                        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                            <h4 class="card-title h6 mb-0 fw-bold text-dark"><i class="fa-solid fa-eye text-primary me-2"></i>Watchers</h4>
                            <span class="badge bg-secondary rounded-pill small">{{ count($watchers) }}</span>
                        </div>
                        <div class="card-body p-3">
                            @if(count($watchers) > 0)
                                <ul class="list-group list-group-flush mb-3">
                                    @foreach($watchers as $w)
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 small">
                                            <div>
                                                <div class="fw-semibold text-dark">{{ $w->user->name ?? 'Unknown' }}</div>
                                                <small class="text-muted">{{ $w->user->email ?? '' }}</small>
                                            </div>
                                            <form action="{{ route('watchers.destroy', $w->id) }}" method="POST" class="m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link text-danger p-0" title="Remove Watcher" onclick="return confirm('Remove watcher?')">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-muted small text-center mb-3">No one is watching this ticket.</p>
                            @endif

                            <form action="{{ route('watchers.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
                                <div class="mb-2">
                                    <select name="user_id" class="form-select form-select-sm" required>
                                        <option value="">-- Add Watcher --</option>
                                        @foreach($allUsers as $u)
                                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-outline-primary btn-sm w-100 fw-semibold">
                                    <i class="fa-solid fa-plus me-1"></i>Add Watcher
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($canAssign)
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const groupMembersMap = @json($groupMembersMap);
        const categorySubcategoriesMap = @json($categorySubcategoriesMap);
        const supportGroups = @json($supportGroups);
        const currentAssigneeId = "{{ $ticket->assigned_to }}";
        const currentSubcategoryId = "{{ $ticket->subcategory_id }}";
        const currentGroupId = "{{ $ticket->assigned_group_id }}";

        const groupSelect = document.getElementById('assigned_group_id');
        const assigneeSelect = document.getElementById('assigned_to');
        const categorySelect = document.getElementById('category_id');
        const subcategorySelect = document.getElementById('subcategory_id');

        function updateAssignees() {
            const groupId = groupSelect.value;
            assigneeSelect.innerHTML = '<option value="">-- Select Agent --</option>';

            if (groupId && groupMembersMap[groupId]) {
                groupMembersMap[groupId].forEach(member => {
                    const opt = document.createElement('option');
                    opt.value = member.id;
                    opt.textContent = member.name;
                    if (member.id == currentAssigneeId) {
                        opt.selected = true;
                    }
                    assigneeSelect.appendChild(opt);
                });
            }
        }

        groupSelect.addEventListener('change', updateAssignees);

        categorySelect.addEventListener('change', function() {
            const catId = this.value;
            subcategorySelect.innerHTML = '<option value="">-- Select Subcategory --</option>';

            if (catId && categorySubcategoriesMap[catId]) {
                categorySubcategoriesMap[catId].forEach(sub => {
                    const opt = document.createElement('option');
                    opt.value = sub.id;
                    opt.textContent = sub.name;
                    if (sub.id == currentSubcategoryId) {
                        opt.selected = true;
                    }
                    subcategorySelect.appendChild(opt);
                });
            }
        });

        // Populate initially
        updateAssignees();
        if (categorySelect.value) {
            categorySelect.dispatchEvent(new Event('change'));
        }
    });
    </script>
    @endif
    <script>
    function toggleResolutionFields(status) {
        const resBox = document.getElementById('resolutionFields');
        if (resBox) {
            if (status === 'Resolved' || status === 'Closed') {
                resBox.classList.remove('d-none');
            } else {
                resBox.classList.add('d-none');
            }
        }
    }
    </script>
@endsection
