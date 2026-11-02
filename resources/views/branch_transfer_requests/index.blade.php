@extends('layouts.app')

@section('title', 'Branch Transfer Requests')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Branch Transfer Requests</h3>
            <p class="text-muted mb-0">Manage employee branch transfer requests</p>
        </div>

        <a href="{{ route('branch-transfer-requests.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> New Transfer Request
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-1"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Please check the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['label' => 'Total Requests', 'value' => $counts['total'] ?? 0, 'icon' => 'bi-list-check'],
            ['label' => 'Pending', 'value' => $counts['pending'] ?? 0, 'icon' => 'bi-hourglass-split'],
            ['label' => 'Approved', 'value' => $counts['approved'] ?? 0, 'icon' => 'bi-check-circle'],
            ['label' => 'Rejected', 'value' => $counts['rejected'] ?? 0, 'icon' => 'bi-x-circle'],
        ] as $card)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">{{ $card['label'] }}</div>
                            <h3 class="fw-bold mb-0 mt-2">{{ $card['value'] }}</h3>
                        </div>
                        <div class="rounded-circle bg-light p-3">
                            <i class="bi {{ $card['icon'] }} fs-4 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Search & Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-funnel me-1"></i> Search & Filters
            </h6>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('branch-transfer-requests.index') }}">
                <div class="row g-3">

                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label">Employee</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Search name or email">
                    </div>

                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            @foreach(['Pending', 'Approved', 'Rejected', 'Cancelled'] as $status)
                                <option value="{{ $status }}"
                                    @selected(request('status') === $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-xl-2">
                        <label class="form-label">Current Branch</label>
                        <select name="current_branch_id" class="form-select">
                            <option value="">All Branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    @selected((string)request('current_branch_id') === (string)$branch->id)>
                                    {{ $branch->branch_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-xl-2">
                        <label class="form-label">Requested Branch</label>
                        <select name="requested_branch_id" class="form-select">
                            <option value="">All Branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    @selected((string)request('requested_branch_id') === (string)$branch->id)>
                                    {{ $branch->branch_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-xl-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-1"></i> Search
                        </button>

                        <a href="{{ route('branch-transfer-requests.index') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Transfer Requests Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-semibold">Transfer Requests</h6>
            <span class="text-muted small">{{ $requests->total() }} record(s)</span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Employee</th>
                            <th>Current Branch</th>
                            <th>Requested Branch</th>
                            <th>Effective Date</th>
                            <th>Status</th>
                            <th>Requested By</th>
                            <th class="text-end pe-3" style="min-width: 330px;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($requests as $item)

                        @php
                            $badgeClass = match($item->status) {
                                'Pending' => 'bg-warning text-dark',
                                'Approved' => 'bg-success',
                                'Rejected' => 'bg-danger',
                                'Cancelled' => 'bg-secondary',
                                default => 'bg-light text-dark',
                            };

                            $canManage = auth()->user()
                                && auth()->user()->hasAnyRole([
                                    'admin', 'Admin',
                                    'manager', 'Manager',
                                    'hr', 'HR'
                                ]);
                        @endphp

                        <tr>
                            <td class="ps-3">{{ $item->id }}</td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $item->employee->name ?? 'N/A' }}
                                </div>
                                <small class="text-muted">
                                    {{ $item->employee->email ?? '' }}
                                </small>
                            </td>

                            <td>{{ $item->currentBranch->branch_name ?? 'N/A' }}</td>
                            <td>{{ $item->requestedBranch->branch_name ?? 'N/A' }}</td>

                            <td>
                                {{ $item->effective_date
                                    ? \Illuminate\Support\Carbon::parse($item->effective_date)->format('d M Y')
                                    : 'N/A' }}
                            </td>

                            <td>
                                <span class="badge {{ $badgeClass }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td>{{ $item->requester->name ?? 'N/A' }}</td>

                            {{-- Action Buttons --}}
                            <td class="text-end pe-3">
                                <div class="d-flex flex-wrap gap-1 justify-content-end">

                                    {{-- View --}}
                                    <a href="{{ route('branch-transfer-requests.show', $item->id) }}"
                                       class="btn btn-sm btn-outline-info"
                                       title="View transfer request">
                                        <i class="bi bi-eye me-1"></i> View
                                    </a>

                                    @if($item->status === 'Pending')

                                        {{-- Edit --}}
                                        <a href="{{ route('branch-transfer-requests.edit', $item->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit transfer request">
                                            <i class="bi bi-pencil me-1"></i> Edit
                                        </a>

                                        {{-- Cancel --}}
                                        <form method="POST"
                                              action="{{ route('branch-transfer-requests.cancel', $item->id) }}"
                                              onsubmit="return confirm('Cancel this transfer request?')">
                                            @csrf

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-secondary"
                                                    title="Cancel transfer request">
                                                <i class="bi bi-slash-circle me-1"></i> Cancel
                                            </button>
                                        </form>

                                        @if($canManage)

                                            {{-- Approve --}}
                                            <form method="POST"
                                                  action="{{ route('branch-transfer-requests.approve', $item->id) }}"
                                                  onsubmit="return confirm('Approve this transfer and update the employee branch?')">
                                                @csrf

                                                <button type="submit"
                                                        class="btn btn-sm btn-success"
                                                        title="Approve transfer request">
                                                    <i class="bi bi-check-lg me-1"></i> Approve
                                                </button>
                                            </form>

                                            {{-- Reject --}}
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Reject transfer request"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#rejectModal{{ $item->id }}">
                                                <i class="bi bi-x-lg me-1"></i> Reject
                                            </button>

                                            {{-- Delete --}}
                                            <form method="POST"
                                                  action="{{ route('branch-transfer-requests.destroy', $item->id) }}"
                                                  onsubmit="return confirm('Delete this pending request permanently?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Delete transfer request">
                                                    <i class="bi bi-trash me-1"></i> Delete
                                                </button>
                                            </form>

                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="mb-1 mt-2 fw-semibold">No transfer requests found</p>
                                <p class="text-muted small mb-0">
                                    Try changing the filters or create a new request.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if($requests->hasPages())
            <div class="card-footer bg-white">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Reject Modals: Keep outside the table rows --}}
@foreach($requests as $item)
    @if($item->status === 'Pending'
        && auth()->user()
        && auth()->user()->hasAnyRole([
            'admin', 'Admin',
            'manager', 'Manager',
            'hr', 'HR'
        ]))

        <div class="modal fade"
             id="rejectModal{{ $item->id }}"
             tabindex="-1"
             aria-labelledby="rejectModalLabel{{ $item->id }}"
             aria-hidden="true">

            <div class="modal-dialog">
                <div class="modal-content">

                    <form method="POST"
                          action="{{ route('branch-transfer-requests.reject', $item->id) }}">
                        @csrf

                        <div class="modal-header">
                            <h5 class="modal-title" id="rejectModalLabel{{ $item->id }}">
                                Reject Transfer Request #{{ $item->id }}
                            </h5>
                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <label class="form-label">
                                Rejection Remarks <span class="text-danger">*</span>
                            </label>

                            <textarea name="remarks"
                                      class="form-control"
                                      rows="4"
                                      maxlength="5000"
                                      required
                                      placeholder="Enter the reason for rejection"></textarea>
                        </div>

                        <div class="modal-footer">
                            <button type="button"
                                    class="btn btn-light"
                                    data-bs-dismiss="modal">
                                <i class="bi bi-x-circle me-1"></i> Close
                            </button>

                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-x-lg me-1"></i> Reject Request
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    @endif
@endforeach

@endsection