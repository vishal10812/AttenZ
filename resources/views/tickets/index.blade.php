@extends('layouts.app')

@section('title', 'Tickets | Unibs Tools')

@section('content')
    <div class="container mt-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center py-3 gap-3">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="fa-solid fa-ticket text-primary me-2"></i>Tickets History
                </h5>

                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <!-- Filters -->
                    <form method="GET" action="{{ route('tickets.index') }}" class="d-flex gap-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-control form-control-sm" placeholder="Search tickets..." style="max-width: 180px;">

                        <select name="status" onchange="this.form.submit()" class="form-select form-select-sm"
                            style="min-width: 160px; max-width: 190px;">
                            <option value="" {{ request('status') == '' ? 'selected' : '' }}>All Status</option>
                            <option value="Open" {{ request('status') == 'Open' ? 'selected' : '' }}>Open</option>
                            <option value="Assigned" {{ request('status') == 'Assigned' ? 'selected' : '' }}>Assigned</option>
                            <option value="In Progress" {{ request('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="On Hold" {{ request('status') == 'On Hold' ? 'selected' : '' }}>On Hold</option>
                            <option value="Pending User Input" {{ request('status') == 'Pending User Input' ? 'selected' : '' }}>Pending User Input</option>
                            <option value="Pending Vendor Input" {{ request('status') == 'Pending Vendor Input' ? 'selected' : '' }}>Pending Vendor Input</option>
                            <option value="Resolved" {{ request('status') == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="Closed" {{ request('status') == 'Closed' ? 'selected' : '' }}>Closed</option>
                            <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>

                        @if (isset($userSupportGroups) && count($userSupportGroups) > 0)
                            <select name="support_group_id" onchange="this.form.submit()" class="form-select form-select-sm"
                                style="max-width: 160px;">
                                <option value="" {{ request('support_group_id') == '' ? 'selected' : '' }}>All
                                    Support Groups</option>
                                @foreach ($userSupportGroups as $sg)
                                    <option value="{{ $sg->id }}"
                                        {{ request('support_group_id') == $sg->id ? 'selected' : '' }}>
                                        {{ $sg->group_name }}
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </form>

                    <a href="{{ route('tickets.create') }}" class="btn btn-primary btn-sm fw-semibold">
                        <i class="fa-solid fa-plus me-1"></i>Raise Ticket
                    </a>
                </div>
            </div>

            <div class="card-body table-responsive p-0 bg-white">
                @if (session('success'))
                    <div class="alert alert-success m-3 alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <table class="table table-hover table-striped align-middle mb-0 text-nowrap">
                    <thead class="table-light text-secondary text-xs uppercase border-bottom">
                        <tr>
                            <th class="px-3 py-3">Ticket No</th>
                            @if (auth()->user()->hasRole(['admin', 'employee']))
                                <th>Requester</th>
                            @endif
                            <th>Subject</th>
                            <th>Type</th>
                            <th>Priority</th>
                            <th>Created At</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $ticket)
                            <tr>
                                <td class="px-3 font-monospace fw-bold text-dark">{{ $ticket->ticket_no }}</td>
                                @if (auth()->user()->hasRole(['admin', 'employee']))
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $ticket->requester_name }}</div>
                                        <div class="text-muted text-xs">{{ $ticket->requester_email }}</div>
                                    </td>
                                @endif
                                <td class="text-truncate" style="max-width: 250px;" title="{{ $ticket->subject }}">
                                    {{ $ticket->subject }}</td>
                                <td>{{ $ticket->ticket_type }}</td>
                                <td>
                                    <span
                                        class="badge 
                                            @if ($ticket->priority == 'Low') bg-secondary-subtle text-secondary
                                            @elseif($ticket->priority == 'Medium') bg-primary-subtle text-primary
                                            @elseif($ticket->priority == 'High') bg-warning-subtle text-warning
                                            @elseif($ticket->priority == 'Critical') bg-danger-subtle text-danger @endif border">
                                        {{ $ticket->priority }}
                                    </span>
                                </td>
                                <td>{{ $ticket->created_at->format('d-M-Y H:i') }}</td>
                                <td>
                                    <span
                                        class="badge 
                                            @if ($ticket->status == 'Open') bg-info text-dark
                                            @elseif(in_array($ticket->status, ['Assigned', 'In Progress'])) bg-warning text-dark
                                            @elseif($ticket->status == 'On Hold') bg-secondary text-white
                                            @elseif(in_array($ticket->status, ['Pending User Input', 'Pending Vendor Input'])) bg-secondary text-white
                                            @elseif($ticket->status == 'Resolved') bg-success
                                            @elseif($ticket->status == 'Closed') bg-dark
                                            @elseif($ticket->status == 'Cancelled') bg-danger @endif">
                                        {{ $ticket->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('tickets.show', $ticket->id) }}"
                                        class="btn btn-outline-primary btn-sm py-1 px-2.5">
                                        <i class="fa-solid fa-eye me-1"></i>Details
                                    </a>
                                    @if (auth()->user()->hasRole(['admin', 'employee']) &&
                                            is_null($ticket->assigned_to) &&
                                            !in_array($ticket->status, ['Resolved', 'Closed', 'Cancelled']))
                                        <form action="{{ route('tickets.assign-to-me', $ticket->id) }}" method="POST"
                                            class="d-inline ms-1">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-success btn-sm py-1 px-2.5">
                                                <i class="fa-solid fa-user-check me-1"></i>Assign to Me
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-folder-open fa-3x mb-3 text-secondary opacity-50"></i>
                                    <h5 class="fw-semibold text-dark">No tickets found</h5>
                                    <p class="small mb-0">You have not raised any tickets yet.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($tickets->hasPages())
                <div class="card-footer bg-white border-top py-3 d-flex justify-content-end">
                    {{ $tickets->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection
