@extends('layouts.app')

@section('title', 'Edit Branch Transfer Request')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Edit Transfer Request #{{ $branchTransferRequest->id }}</h3>
            <p class="text-muted mb-0">Update the details of this pending transfer request.</p>
        </div>

        <a href="{{ route('branch-transfer-requests.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to List
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold">Transfer Details</h5>
            <span class="badge bg-warning text-dark">{{ $branchTransferRequest->status }}</span>
        </div>

        <div class="card-body p-4">
            <form method="POST"
                  action="{{ route('branch-transfer-requests.update', $branchTransferRequest->id) }}">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <label for="employee_id" class="form-label">
                            Employee <span class="text-danger">*</span>
                        </label>

                        <select name="employee_id"
                                id="employee_id"
                                class="form-select @error('employee_id') is-invalid @enderror"
                                required>
                            <option value="">Select Employee</option>

                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}"
                                        data-branch="{{ $employee->branch_id ?? '' }}"
                                        @selected((string)old('employee_id', $branchTransferRequest->employee_id) === (string)$employee->id)>
                                    {{ $employee->name }}
                                    @if($employee->email)
                                        ({{ $employee->email }})
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        @error('employee_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="current_branch_id" class="form-label">
                            Current Branch <span class="text-danger">*</span>
                        </label>

                        <select name="current_branch_id"
                                id="current_branch_id"
                                class="form-select @error('current_branch_id') is-invalid @enderror"
                                required>
                            <option value="">Select Current Branch</option>

                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                        @selected((string)old('current_branch_id', $branchTransferRequest->current_branch_id) === (string)$branch->id)>
                                    {{ $branch->branch_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('current_branch_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="requested_branch_id" class="form-label">
                            Requested Branch <span class="text-danger">*</span>
                        </label>

                        <select name="requested_branch_id"
                                id="requested_branch_id"
                                class="form-select @error('requested_branch_id') is-invalid @enderror"
                                required>
                            <option value="">Select Requested Branch</option>

                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                        @selected((string)old('requested_branch_id', $branchTransferRequest->requested_branch_id) === (string)$branch->id)>
                                    {{ $branch->branch_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('requested_branch_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="effective_date" class="form-label">
                            Effective Date <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="effective_date"
                               id="effective_date"
                               class="form-control @error('effective_date') is-invalid @enderror"
                               value="{{ old('effective_date', $branchTransferRequest->effective_date?->format('Y-m-d')) }}"
                               required>

                        @error('effective_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="reason" class="form-label">
                            Reason for Transfer <span class="text-danger">*</span>
                        </label>

                        <textarea name="reason"
                                  id="reason"
                                  rows="5"
                                  maxlength="5000"
                                  class="form-control @error('reason') is-invalid @enderror"
                                  required
                                  placeholder="Enter the reason for transfer">{{ old('reason', $branchTransferRequest->reason) }}</textarea>

                        @error('reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('branch-transfer-requests.index') }}"
                       class="btn btn-light border">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Update Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const employeeSelect = document.getElementById('employee_id');
    const currentBranchSelect = document.getElementById('current_branch_id');
    const requestedBranchSelect = document.getElementById('requested_branch_id');

    employeeSelect.addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const branchId = selectedOption ? selectedOption.dataset.branch : '';

        currentBranchSelect.value = branchId || '';
        updateRequestedBranches();
    });

    currentBranchSelect.addEventListener('change', updateRequestedBranches);

    function updateRequestedBranches() {
        const currentBranchId = currentBranchSelect.value;

        Array.from(requestedBranchSelect.options).forEach(function (option) {
            if (!option.value) {
                option.disabled = false;
                return;
            }

            option.disabled = option.value === currentBranchId;
        });

        if (requestedBranchSelect.value === currentBranchId) {
            requestedBranchSelect.value = '';
        }
    }

    updateRequestedBranches();
});
</script>
@endsection