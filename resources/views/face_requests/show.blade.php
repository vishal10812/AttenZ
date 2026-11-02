@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Face Request Details</h3>
            <p class="text-muted mb-0">
                Review employee information and face recognition request.
            </p>
        </div>

        <a href="{{ route('face-request.index') }}"
           class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-2"></i>
            Back to Requests
        </a>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Request Status Header --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                        <i class="fa-solid fa-user-check fa-2x"></i>
                    </div>

                    <div>
                        <h5 class="fw-bold mb-1">
                            Face Request #{{ $faceRequest->id }}
                        </h5>
                        <p class="text-muted mb-0">
                            Employee ID: {{ $faceRequest->user_id }}
                        </p>
                    </div>
                </div>

                <div>
                    @if ($faceRequest->status === 'submitted')
                        <span class="badge rounded-pill bg-warning text-dark px-3 py-2">
                            <i class="fa-solid fa-clock me-1"></i>
                            Pending Review
                        </span>
                    @elseif ($faceRequest->status === 'approved')
                        <span class="badge rounded-pill bg-success px-3 py-2">
                            <i class="fa-solid fa-circle-check me-1"></i>
                            Approved
                        </span>
                    @elseif ($faceRequest->status === 'rejected')
                        <span class="badge rounded-pill bg-danger px-3 py-2">
                            <i class="fa-solid fa-circle-xmark me-1"></i>
                            Rejected
                        </span>
                    @else
                        <span class="badge bg-secondary px-3 py-2">
                            {{ ucfirst($faceRequest->status ?? 'Unknown') }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- Face Image --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0 px-4 py-3">
                    <h5 class="fw-bold mb-1">
                        <i class="fa-solid fa-camera text-primary me-2"></i>
                        Submitted Face Image
                    </h5>
                    <small class="text-muted">
                        Image submitted for face recognition review.
                    </small>
                </div>

                <div class="card-body px-4 pb-4">
                    @if ($faceRequest->img_path)
                        @php
                            $imageUrl = \Illuminate\Support\Facades\Storage::disk('public')
                                ->url($faceRequest->img_path);
                        @endphp

                        <div class="rounded-3 border bg-light p-3 text-center">
                            <a href="{{ $imageUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               title="Open full image">
                                <img
                                    src="{{ $imageUrl }}"
                                    alt="Submitted employee face"
                                    class="img-fluid rounded-3"
                                    style="max-height:420px;width:100%;object-fit:contain;"
                                >
                            </a>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <small class="text-muted">
                                <i class="fa-regular fa-image me-1"></i>
                                Submitted image
                            </small>

                            <a href="{{ $imageUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fa-solid fa-up-right-from-square me-1"></i>
                                View Full Image
                            </a>
                        </div>
                    @else
                        <div class="text-center rounded-3 border bg-light py-5">
                            <i class="fa-regular fa-image fa-3x text-muted mb-3"></i>
                            <h6 class="fw-semibold">No Image Available</h6>
                            <p class="text-muted small mb-0">
                                No face image is attached to this request.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Request Information --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0 px-4 py-3">
                    <h5 class="fw-bold mb-1">
                        <i class="fa-solid fa-address-card text-primary me-2"></i>
                        Request Information
                    </h5>
                    <small class="text-muted">
                        Employee and request details.
                    </small>
                </div>

                <div class="card-body px-4">

                    {{-- Employee Information --}}
                    <h6 class="text-muted text-uppercase small fw-bold mb-3">
                        Employee Information
                    </h6>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="border rounded-3 p-3 h-100">
                                <small class="text-muted d-block mb-1">
                                    Employee Name
                                </small>
                                <div class="fw-semibold">
                                    {{ $faceRequest->user->name ?? 'Unknown User' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="border rounded-3 p-3 h-100">
                                <small class="text-muted d-block mb-1">
                                    Employee User ID
                                </small>
                                <div class="fw-semibold">
                                    {{ $faceRequest->user_id }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    {{-- Request Details --}}
                    <h6 class="text-muted text-uppercase small fw-bold mb-3">
                        Request Details
                    </h6>

                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                            <tbody>
                                <tr>
                                    <th class="text-muted fw-medium ps-0" style="width:40%;">
                                        Request ID
                                    </th>
                                    <td class="fw-semibold">
                                        #{{ $faceRequest->id }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted fw-medium ps-0">
                                        Status
                                    </th>
                                    <td>
                                        @if ($faceRequest->status === 'submitted')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif ($faceRequest->status === 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif ($faceRequest->status === 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($faceRequest->status ?? 'Unknown') }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted fw-medium ps-0">
                                        Submitted On
                                    </th>
                                    <td>
                                        {{ $faceRequest->created_at
                                            ? $faceRequest->created_at->format('d M Y, h:i A')
                                            : '—' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted fw-medium ps-0">
                                        Last Updated
                                    </th>
                                    <td>
                                        {{ $faceRequest->updated_at
                                            ? $faceRequest->updated_at->format('d M Y, h:i A')
                                            : '—' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Rejection Reason: Only for rejected requests --}}
                    @if ($faceRequest->status === 'rejected')
                        <hr class="my-4">

                        <div class="alert alert-danger mb-0">
                            <h6 class="fw-bold mb-2">
                                <i class="fa-solid fa-circle-exclamation me-2"></i>
                                Rejection Reason
                            </h6>

                            <p class="mb-0" style="white-space:pre-wrap;">{{ $faceRequest->rejection_reason ?: 'No rejection reason was recorded.' }}</p>
                        </div>
                    @endif

                    {{-- Review Actions: Only for pending requests --}}
                    @if ($faceRequest->status === 'submitted')
                        <hr class="my-4">

                        <div class="rounded-3 bg-light p-3">
                            <h6 class="fw-bold mb-1">Review Request</h6>
                            <p class="text-muted small mb-3">
                                Approve this request or reject it with a reason.
                            </p>

                            <div class="d-flex flex-wrap gap-2">

                                {{-- Approve: reason not required --}}
                                <form
                                    action="{{ route('face-request.approve', $faceRequest->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to approve this face recognition request?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-success">
                                        <i class="fa-solid fa-check me-2"></i>
                                        Approve Request
                                    </button>
                                </form>

                                {{-- Reject: open reason modal --}}
                                <button
                                    type="button"
                                    class="btn btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#rejectFaceRequestModal"
                                    data-reject-url="{{ route('face-request.reject', $faceRequest->id) }}"
                                    data-employee-name="{{ $faceRequest->user->name ?? 'Unknown User' }}"
                                >
                                    <i class="fa-solid fa-xmark me-2"></i>
                                    Reject Request
                                </button>

                            </div>
                        </div>
                    @else
                        <hr class="my-4">

                        <div class="alert alert-light border mb-0">
                            <i class="fa-solid fa-lock me-2 text-muted"></i>
                            This request has already been reviewed.
                        </div>
                    @endif

                </div>
            </div>
        </div>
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
                        Please provide the reason for rejecting this request.
                    </p>

                    <div class="mb-3">
                        <label for="rejectEmployeeName" class="form-label fw-semibold">
                            Employee
                        </label>
                        <input type="text"
                               id="rejectEmployeeName"
                               class="form-control"
                               readonly>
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
                            placeholder="Example: Face image is unclear. Please upload a clear image."
                            required
                        ></textarea>

                        <small class="text-muted">
                            Required. Maximum 2000 characters.
                        </small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-light border"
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