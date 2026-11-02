@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Ticket Watchers</h3>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="card-title h6 mb-0 fw-bold text-dark"><i class="fa-solid fa-filter text-primary me-2"></i>Filter by Ticket</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('watchers.index') }}">
                            <div class="mb-3">
                                <label for="ticket_id_filter" class="form-label small fw-semibold text-muted">Select Ticket</label>
                                <select name="ticket_id" id="ticket_id_filter" class="form-select" onchange="this.form.submit()">
                                    <option value="">-- All Tickets --</option>
                                    @foreach($tickets as $t)
                                        <option value="{{ $t->id }}" {{ request('ticket_id') == $t->id ? 'selected' : '' }}>
                                            {{ $t->ticket_no }} - {{ $t->subject }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            @if(request('ticket_id'))
                <div class="col-md-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="card-title h6 mb-0 fw-bold text-dark"><i class="fa-solid fa-user-plus text-success me-2"></i>Add Watcher to Ticket</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('watchers.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="ticket_id" value="{{ request('ticket_id') }}">

                                <div class="mb-3">
                                    <label for="user_id" class="form-label small fw-semibold text-muted">Select User</label>
                                    <select name="user_id" id="user_id" class="form-select" required>
                                        <option value="">-- Select User --</option>
                                        @foreach($users as $u)
                                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-success btn-sm fw-semibold w-100">
                                    <i class="fa-solid fa-plus me-1"></i>Add Watcher
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="card-title h6 mb-0 fw-bold text-dark"><i class="fa-solid fa-eye text-primary me-2"></i>Watchers List</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Ticket</th>
                            <th>User (Watcher)</th>
                            <th>Added By</th>
                            <th>Added At</th>
                            <th class="text-center" width="100">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($watchers as $watcher)
                            <tr>
                                <td>
                                    @if($watcher->ticket)
                                        <a href="{{ route('tickets.show', $watcher->ticket_id) }}" class="fw-bold text-primary font-monospace">
                                            {{ $watcher->ticket->ticket_no }}
                                        </a>
                                        <div class="small text-muted">{{ $watcher->ticket->subject }}</div>
                                    @else
                                        <span class="text-muted">Ticket #{{ $watcher->ticket_id }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $watcher->user?->name ?? 'Unknown' }}</div>
                                    <div class="small text-muted">{{ $watcher->user?->email }}</div>
                                </td>
                                <td>{{ $watcher->creator?->name ?? 'System' }}</td>
                                <td>{{ $watcher->created_at->format('d M Y H:i') }}</td>
                                <td class="text-center">
                                    <form action="{{ route('watchers.destroy', $watcher->id) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Remove this watcher?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No watchers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-end mt-3">
            {{ $watchers->links() }}
        </div>
    </div>
@endsection
