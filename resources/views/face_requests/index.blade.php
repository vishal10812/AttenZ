@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Face Recognition Requests</h3>
            <p class="text-muted mb-0">
                Review and manage employee face verification requests.
            </p>
        </div>
        <span class="badge bg-light text-dark border px-3 py-2">
            <i class="fa-solid fa-shield-halved me-1"></i> Admin Panel
        </span>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <i class="fa-solid fa-circle-exclamation me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                        <i class="fa-solid fa-users fa-xl"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Filtered Requests</div>
                        <h4 class="fw-bold mb-0">{{ $faceRequests->total() }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-3">
                        <i class="fa-solid fa-clock fa-xl"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Current Page</div>
                        <h4 class="fw-bold mb-0">
                            {{ $faceRequests->currentPage() }}
                            <span class="text-muted fs-6">/ {{ $faceRequests->lastPage() }}</span>
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                        <i class="fa-solid fa-list-check fa-xl"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Per Page</div>
                        <h4 class="fw-bold mb-0">{{ $faceRequests->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Search and Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-1">
                <i class="fa-solid fa-filter me-2 text-primary"></i>
                Search & Filters
            </h5>
            <p class="text-muted small mb-0">
                Find requests by employee name or request status.
            </p>
        </div>

        <div class="card-body px-4 pb-4">
            <form method="GET" action="{{ route('face-request.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="face-search" class="form-label fw-semibold">
                            Employee Name
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                            <input
                                id="face-search"
                                type="search"
                                name="search"
                                class="form-control"
                                placeholder="Search employee..."
                                value="{{ request('search') }}"
                            >
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="face-status" class="form-label fw-semibold">
                            Request Status
                        </label>
                        <select id="face-status" name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="submitted" @selected(request('status') === 'submitted')>
                                Pending
                            </option>
                            <option value="approved" @selected(request('status') === 'approved')>
                                Approved
                            </option>
                            <option value="rejected" @selected(request('status') === 'rejected')>
                                Rejected
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fa-solid fa-filter me-1"></i> Apply
                        </button>
                        <a href="{{ route('face-request.index') }}"
                           class="btn btn-outline-secondary"
                           title="Reset filters">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Requests Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 px-4 py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="fw-bold mb-1">Employee Requests</h5>
                    <p class="text-muted small mb-0">
                        Showing {{ $faceRequests->firstItem() ?? 0 }}
                        to {{ $faceRequests->lastItem() ?? 0 }}
                        of {{ $faceRequests->total() }} requests
                    </p>
                </div>

                <span class="badge bg-light text-dark border px-3 py-2">
                    {{ ucfirst(request('status', 'all')) }} Requests
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">#</th>
                            <th class="py-3">Employee</th>
                            <th class="py-3">Face Image</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Submitted On</th>
                            <th class="text-end pe-4 py-3">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($faceRequests as $faceRequest)
                            <tr>
                                <td class="ps-4">
                                    <span class="text-muted">
                                        {{ $faceRequests->firstItem() + $loop->index }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary
                                                    d-flex align-items-center justify-content-center"
                                             style="width:42px;height:42px;flex-shrink:0;">
                                            <i class="fa-solid fa-user"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">
                                                {{ $faceRequest->user->name ?? 'Unknown User' }}
                                            </div>
                                            <small class="text-muted">
                                                Employee ID: {{ $faceRequest->user_id }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    @if ($faceRequest->img_path)
                                        @php
                                            $imageUrl = \Illuminate\Support\Facades\Storage::disk('public')
                                                ->url($faceRequest->img_path);
                                        @endphp

                                        <a href="{{ $imageUrl }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           title="Open full image">
                                            <img
                                                src="{{ $imageUrl }}"
                                                alt="Face image"
                                                width="52"
                                                height="52"
                                                class="rounded-3 border"
                                                style="object-fit:cover;"
                                                loading="lazy"
                                            >
                                        </a>
                                    @else
                                        <span class="text-muted small">
                                            <i class="fa-regular fa-image me-1"></i>
                                            No image
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if ($faceRequest->status === 'submitted')
                                        <span class="badge rounded-pill bg-warning bg-opacity-25 text-dark px-3 py-2">
                                            <i class="fa-solid fa-clock me-1"></i> Pending
                                        </span>
                                    @elseif ($faceRequest->status === 'approved')
                                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2">
                                            <i class="fa-solid fa-circle-check me-1"></i> Approved
                                        </span>
                                    @elseif ($faceRequest->status === 'rejected')
                                        <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3 py-2">
                                            <i class="fa-solid fa-circle-xmark me-1"></i> Rejected
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($faceRequest->status ?? 'Unknown') }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="fw-medium">
                                        {{ $faceRequest->created_at
                                            ? $faceRequest->created_at->format('d M Y')
                                            : '—' }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $faceRequest->created_at
                                            ? $faceRequest->created_at->format('h:i A')
                                            : '' }}
                                    </small>
                                </td>

                                <td class="text-end pe-4">
                                    <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                        <a href="{{ route('face-request.show', $faceRequest->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="View request details">
                                            <i class="fa-solid fa-eye"></i>
                                            <span class="d-none d-xl-inline">View</span>
                                        </a>

                                        @if ($faceRequest->status === 'submitted')
                                            {{-- Approve: no reason required --}}
                                            <form
                                                action="{{ route('face-request.approve', $faceRequest->id) }}"
                                                method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to approve this face request?')"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="btn btn-sm btn-success"
                                                        title="Approve request">
                                                    <i class="fa-solid fa-check"></i>
                                                    <span class="d-none d-xl-inline">Approve</span>
                                                </button>
                                            </form>

                                            {{-- Reject: open reason modal --}}
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#rejectFaceRequestModal"
                                                data-reject-url="{{ route('face-request.reject', $faceRequest->id) }}"
                                                data-employee-name="{{ $faceRequest->user->name ?? 'Unknown User' }}"
                                                title="Reject request"
                                            >
                                                <i class="fa-solid fa-xmark"></i>
                                                <span class="d-none d-xl-inline">Reject</span>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="mb-3">
                                        <i class="fa-solid fa-folder-open fa-3x text-muted"></i>
                                    </div>
                                    <h6 class="fw-bold">No Face Requests Found</h6>
                                    <p class="text-muted mb-3">
                                        No requests match your current search or filter.
                                    </p>

                                    @if (request()->hasAny(['search', 'status']))
                                        <a href="{{ route('face-request.index') }}"
                                           class="btn btn-sm btn-outline-primary">
                                            Clear Filters
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if ($faceRequests->hasPages())
            <div class="card-footer bg-white border-0 px-4 py-3">
                {{ $faceRequests->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Reject Reason Modal --}}
<div class="modal fade" id="rejectFaceRequestModal" tabindex="-1"
     aria-labelledby="rejectFaceRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <form id="rejectFaceRequestForm" method="POST">
                @csrf
                @method('PATCH')

                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="rejectFaceRequestModalLabel">
                        <i class="fa-solid fa-circle-exclamation text-danger me-2"></i>
                        Reject Face Request
                    </h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p class="text-muted">
                        Enter the reason for rejecting this employee's face recognition request.
                    </p>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Employee</label>
                        <input type="text" id="rejectEmployeeName"
                               class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label fw-semibold">
                            Rejection Reason <span class="text-danger">*</span>
                        </label>
                        <textarea
                            name="rejection_reason"
                            id="rejection_reason"
                            class="form-control"
                            rows="4"
                            maxlength="2000"
                            minlength="3"
                            placeholder="Explain why this request is being rejected..."
                            required
                        ></textarea>
                        <small class="text-muted">
                            Required. Maximum 2000 characters.
                        </small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light border"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fa-solid fa-xmark me-1"></i>
                        Confirm Rejection
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const rejectModal = document.getElementById('rejectFaceRequestModal');

    if (!rejectModal) {
        return;
    }

    rejectModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        if (!button) {
            return;
        }

        document.getElementById('rejectFaceRequestForm').action =
            button.getAttribute('data-reject-url');

        document.getElementById('rejectEmployeeName').value =
            button.getAttribute('data-employee-name') || '';

        document.getElementById('rejection_reason').value = '';
    });
});
</script>
@endsection