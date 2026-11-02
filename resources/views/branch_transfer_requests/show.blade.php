@extends('layouts.app')

@section('title', 'Branch Transfer Request Details')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Transfer Request Details</h3>
            <p class="text-muted mb-0">
                Request #{{ $branchTransferRequest->id }}
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('branch-transfer-requests.index') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to List
            </a>

            @if($branchTransferRequest->status === 'Pending')
                <a href="{{ route('branch-transfer-requests.edit', $branchTransferRequest->id) }}"
                   class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i> Edit Request
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @php
        $statusClass = match($branchTransferRequest->status) {
            'Pending' => 'bg-warning text-dark',
            'Approved' => 'bg-success',
            'Rejected' => 'bg-danger',
            'Cancelled' => 'bg-secondary',
            default => 'bg-light text-dark',
        };
    @endphp

    <div class="row g-4">
        <div class="col-12 col-xl-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold">Request Information</h5>
                    <span class="badge {{ $statusClass }} fs-6">
                        {{ $branchTransferRequest->status }}
                    </span>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-12 col-md-6">
                            <div class="text-muted small mb-1">Request ID</div>
                            <div class="fw-semibold">#{{ $branchTransferRequest->id }}</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="text-muted small mb-1">Effective Date</div>
                            <div class="fw-semibold">
                                {{ $branchTransferRequest->effective_date
                                    ? \Illuminate\Support\Carbon::parse($branchTransferRequest->effective_date)->format('d M Y')
                                    : 'N/A' }}
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="text-muted small mb-1">Employee Name</div>
                            <div class="fw-semibold">
                                {{ $branchTransferRequest->employee->name ?? 'N/A' }}
                            </div>
                            <small class="text-muted">
                                {{ $branchTransferRequest->employee->email ?? '' }}
                            </small>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="text-muted small mb-1">Requested By</div>
                            <div class="fw-semibold">
                                {{ $branchTransferRequest->requester->name ?? 'N/A' }}
                            </div>
                        </div>

                        <div class="col-12">
                            <hr>
                            <div class="row align-items-center g-3">
                                <div class="col-12 col-md-5">
                                    <div class="text-muted small mb-1">Current Branch</div>
                                    <div class="border rounded p-3 bg-light">
                                        <i class="bi bi-building me-2 text-secondary"></i>
                                        <strong>
                                            {{ $branchTransferRequest->currentBranch->branch_name ?? 'N/A' }}
                                        </strong>
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 text-center">
                                    <i class="bi bi-arrow-right fs-3 text-primary"></i>
                                </div>

                                <div class="col-12 col-md-5">
                                    <div class="text-muted small mb-1">Requested Branch</div>
                                    <div class="border border-primary rounded p-3 bg-light">
                                        <i class="bi bi-building-check me-2 text-primary"></i>
                                        <strong>
                                            {{ $branchTransferRequest->requestedBranch->branch_name ?? 'N/A' }}
                                        </strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="text-muted small mb-2">Reason for Transfer</div>
                            <div class="border rounded p-3" style="white-space: pre-line;">{{ $branchTransferRequest->reason ?: 'No reason provided.' }}</div>
                        </div>

                        @if($branchTransferRequest->remarks)
                            <div class="col-12">
                                <div class="text-muted small mb-2">Remarks</div>
                                <div class="border border-danger-subtle rounded p-3 bg-light" style="white-space: pre-line;">{{ $branchTransferRequest->remarks }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @if($branchTransferRequest->status === 'Pending' &&
                auth()->user() &&
                auth()->user()->hasAnyRole(['admin', 'Admin', 'manager', 'Manager', 'hr', 'HR']))
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-semibold">Review Request</h5>
                    </div>

                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap gap-2">
                            <form method="POST"
                                  action="{{ route('branch-transfer-requests.approve', $branchTransferRequest->id) }}"
                                  onsubmit="return confirm('Approve this request and update the employee branch?')">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle me-1"></i> Approve Request
                                </button>
                            </form>

                            <button type="button"
                                    class="btn btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#rejectRequestModal">
                                <i class="bi bi-x-circle me-1"></i> Reject Request
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="rejectRequestModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST"
                                  action="{{ route('branch-transfer-requests.reject', $branchTransferRequest->id) }}">
                                @csrf

                                <div class="modal-header">
                                    <h5 class="modal-title">Reject Transfer Request</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <label for="remarks" class="form-label">
                                        Rejection Remarks <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="remarks"
                                              id="remarks"
                                              rows="4"
                                              maxlength="5000"
                                              class="form-control"
                                              required
                                              placeholder="Enter reason for rejection"></textarea>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                        Cancel
                                    </button>
                                    <button type="submit" class="btn btn-danger">
                                        Reject Request
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-12 col-xl-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">Approval Information</h5>
                </div>

                <div class="card-body p-4">
                    <div class="mb-3">
                        <div class="text-muted small mb-1">Status</div>
                        <span class="badge {{ $statusClass }}">
                            {{ $branchTransferRequest->status }}
                        </span>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small mb-1">Reviewed By</div>
                        <div class="fw-semibold">
                            {{ $branchTransferRequest->approver->name ?? 'Not reviewed yet' }}
                        </div>
                    </div>

                    <div>
                        <div class="text-muted small mb-1">Reviewed At</div>
                        <div class="fw-semibold">
                            {{ $branchTransferRequest->approved_at
                                ? \Illuminate\Support\Carbon::parse($branchTransferRequest->approved_at)->format('d M Y, h:i A')
                                : 'N/A' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">Audit Information</h5>
                </div>

                <div class="card-body p-4">
                    <div class="mb-3">
                        <div class="text-muted small mb-1">Created By</div>
                        <div class="fw-semibold">
                            {{ $branchTransferRequest->creator->name ?? 'N/A' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small mb-1">Created At</div>
                        <div class="fw-semibold">
                            {{ $branchTransferRequest->created_at
                                ? $branchTransferRequest->created_at->format('d M Y, h:i A')
                                : 'N/A' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small mb-1">Last Updated By</div>
                        <div class="fw-semibold">
                            {{ $branchTransferRequest->updater->name ?? 'N/A' }}
                        </div>
                    </div>

                    <div>
                        <div class="text-muted small mb-1">Last Updated At</div>
                        <div class="fw-semibold">
                            {{ $branchTransferRequest->updated_at
                                ? $branchTransferRequest->updated_at->format('d M Y, h:i A')
                                : 'N/A' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection