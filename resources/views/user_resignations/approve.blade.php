
@extends('layouts.app')

@section('title', 'HR Approve Resignation')

@section('content')

<div class="container-fluid px-2 px-md-3 py-3">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1">HR Approve Resignation</h4>
            <small class="text-muted">
                Review resignation and automatically create all active offboarding tasks
            </small>
        </div>

        <a href="{{ route('user-resignations.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-1"></i> Back
        </a>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RESIGNATION INFORMATION --}}
    <div class="card shadow-sm mb-3">
        <div class="card-header py-2">
            <h6 class="mb-0">Resignation Information</h6>
        </div>

        <div class="card-body py-2">
            <div class="row g-3">

                <div class="col-md-6">
                    <div class="d-flex">
                        <div class="text-muted" style="width:190px;">Employee</div>
                        <div class="fw-semibold">
                            {{ $userResignation->employee->name ?? '-' }}
                            <small class="text-muted ms-1">
                                (ID: {{ $userResignation->employee_id }})
                            </small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="d-flex">
                        <div class="text-muted" style="width:190px;">Resignation Reason</div>
                        <div class="fw-semibold">
                            {{ $userResignation->reason->reason_name ?? '-' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="d-flex">
                        <div class="text-muted" style="width:190px;">Resignation Date</div>
                        <div>
                            {{ $userResignation->resignation_date
                                ? $userResignation->resignation_date->format('d M Y')
                                : '-' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="d-flex">
                        <div class="text-muted" style="width:190px;">Proposed LWD</div>
                        <div>
                            {{ $userResignation->proposed_last_working_date
                                ? $userResignation->proposed_last_working_date->format('d M Y')
                                : '-' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="d-flex">
                        <div class="text-muted" style="width:190px;">Status</div>
                        <div>
                            @php
                                $statusClass = match ($userResignation->status) {
                                    'DRAFT' => 'secondary',
                                    'SUBMITTED' => 'warning',
                                    'MANAGER_APPROVED' => 'info',
                                    'HR_APPROVED' => 'success',
                                    'REJECTED' => 'danger',
                                    'COMPLETED' => 'primary',
                                    default => 'secondary',
                                };
                            @endphp

                            <span class="badge bg-{{ $statusClass }}">
                                {{ str_replace('_', ' ', $userResignation->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="d-flex">
                        <div class="text-muted" style="width:190px;">Resignation Details</div>
                        <div>
                            {!! nl2br(e($userResignation->resignation_details ?? '-')) !!}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- APPROVAL FORM --}}
    <form
        action="{{ route('user-resignations.approve', $userResignation->id) }}"
        method="POST"
        id="approveResignationForm"
    >
        @csrf

        {{-- AUTOMATIC OFFBOARDING TASKS --}}
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <h5 class="mb-1">Offboarding Tasks</h5>
                <small class="text-muted">
                    All active offboarding tasks will be created automatically after HR approval.
                </small>
            </div>

            <div class="card-body p-0">
                @if ($templates->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="60">#</th>
                                    <th>Task Name</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th width="120">Mandatory</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($templates as $index => $template)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td class="fw-semibold">
                                            {{ $template->task_name }}
                                        </td>

                                        <td>
                                            <span class="badge bg-info text-dark">
                                                {{ $template->task_category }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $template->description ?? '-' }}
                                        </td>

                                        <td>
                                            @if ($template->mandatory_flag)
                                                <span class="badge bg-danger">
                                                    Mandatory
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    Optional
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fa fa-list-check fa-2x text-muted mb-2"></i>
                        <p class="mb-0 text-muted">
                            No active offboarding task templates found.
                        </p>
                    </div>
                @endif
            </div>
        </div>

        {{-- HR REMARKS --}}
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <h5 class="mb-0">HR Remarks</h5>
            </div>

            <div class="card-body">
                <label class="form-label">
                    HR Remarks <span class="text-danger">*</span>
                </label>

                <textarea
                    name="hr_remarks"
                    rows="4"
                    class="form-control @error('hr_remarks') is-invalid @enderror"
                    placeholder="Enter HR approval remarks..."
                    required
                >{{ old('hr_remarks') }}</textarea>

                @error('hr_remarks')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('user-resignations.index') }}"
               class="btn btn-secondary">
                <i class="fa fa-arrow-left me-1"></i> Cancel
            </a>

            <div class="d-flex gap-2">
                <button
                    type="button"
                    class="btn btn-danger"
                    id="rejectResignationButton"
                >
                    <i class="fa fa-times me-1"></i>
                    Reject Resignation
                </button>

                <button
                    type="submit"
                    class="btn btn-success"
                    @if ($templates->isEmpty()) disabled @endif
                    onclick="return confirm(
                        'Are you sure you want to approve this resignation and automatically create all active offboarding tasks?'
                    );"
                >
                    <i class="fa fa-check me-1"></i>
                    Approve & Create All Tasks
                </button>
            </div>
        </div>
    </form>

    {{-- REJECT FORM --}}
    <form
        action="{{ route('user-resignations.reject', $userResignation->id) }}"
        method="POST"
        id="rejectResignationForm"
    >
        @csrf
        <input type="hidden" name="hr_remarks" id="rejectHrRemarks">
    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const rejectButton = document.getElementById('rejectResignationButton');
    const rejectForm = document.getElementById('rejectResignationForm');
    const rejectHrRemarks = document.getElementById('rejectHrRemarks');
    const remarksField = document.querySelector('textarea[name="hr_remarks"]');

    if (rejectButton) {
        rejectButton.addEventListener('click', function () {

            const remarks = remarksField.value.trim();

            if (!remarks) {
                alert('HR remarks are required before rejecting the resignation.');
                remarksField.focus();
                return;
            }

            if (!confirm('Are you sure you want to reject this resignation?')) {
                return;
            }

            rejectHrRemarks.value = remarks;
            rejectForm.submit();
        });
    }

});
</script>

@endsection
