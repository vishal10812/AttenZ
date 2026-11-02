@extends('layouts.app')

@section('title', 'Edit User Resignation')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- ============================================================
        HEADER
    ============================================================ --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>

                <h4 class="mb-1">
                    Edit User Resignation
                </h4>

                <small class="text-muted">
                    Resignation #{{ $userResignation->id }}
                </small>

            </div>

            <a href="{{ route('user-resignations.index') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left me-1"></i>
                Back
            </a>

        </div>


        {{-- ============================================================
        VALIDATION ERRORS
    ============================================================ --}}
        @if ($errors->any())

            <div class="alert alert-danger">

                <strong>
                    Please correct the following errors:
                </strong>

                <ul class="mb-0 mt-2">

                    @foreach ($errors->all() as $error)
                        <li>
                            {{ $error }}
                        </li>
                    @endforeach

                </ul>

            </div>

        @endif


        {{-- ============================================================
        FORM
    ============================================================ --}}
        <div class="card shadow-sm">

            <div class="card-header">

                <h5 class="mb-0">
                    Resignation Information
                </h5>

            </div>


            <div class="card-body">

                <form action="{{ route('user-resignations.update', $userResignation->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="row">


                        {{-- ====================================================
EMPLOYEE
===================================================== --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Employee
                                <span class="text-danger">*</span>
                            </label>

                            @if (auth()->user()->hasRole(['admin', 'hr']))

                                {{-- ADMIN / HR CAN SELECT EMPLOYEE --}}
                                <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror"
                                    required>

                                    <option value="">
                                        Select Employee
                                    </option>

                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ old('employee_id', $userResignation->employee_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach

                                </select>
                            @else
                                {{-- EMPLOYEE CAN ONLY SEE OWN NAME --}}
                                <input type="hidden" name="employee_id" value="{{ auth()->id() }}">

                                <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>

                            @endif

                            @error('employee_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>



                        {{-- ====================================================
                        RESIGNATION REASON
                    ===================================================== --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Resignation Reason
                                <span class="text-danger">*</span>
                            </label>

                            <select name="resignation_reason_id"
                                class="form-select @error('resignation_reason_id') is-invalid @enderror" required>

                                <option value="">
                                    Select Resignation Reason
                                </option>

                                @foreach ($reasons as $reason)
                                    <option value="{{ $reason->id }}"
                                        {{ old('resignation_reason_id', $userResignation->resignation_reason_id) == $reason->id ? 'selected' : '' }}>
                                        {{ $reason->reason_name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('resignation_reason_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- ====================================================
                        RESIGNATION DATE
                    ===================================================== --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Resignation Date
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date" name="resignation_date"
                                value="{{ old(
                                    'resignation_date',
                                    $userResignation->resignation_date ? $userResignation->resignation_date->format('Y-m-d') : '',
                                ) }}"
                                class="form-control @error('resignation_date') is-invalid @enderror" required>

                            @error('resignation_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- ====================================================
                        PROPOSED LAST WORKING DATE
                    ===================================================== --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Proposed Last Working Date
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date" name="proposed_last_working_date"
                                value="{{ old(
                                    'proposed_last_working_date',
                                    $userResignation->proposed_last_working_date ? $userResignation->proposed_last_working_date->format('Y-m-d') : '',
                                ) }}"
                                class="form-control @error('proposed_last_working_date') is-invalid @enderror" required>

                            @error('proposed_last_working_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- ====================================================
                        RESIGNATION DETAILS
                    ===================================================== --}}
                        <div class="col-12 mb-3">

                            <label class="form-label">
                                Resignation Details
                            </label>

                            <textarea name="resignation_details" rows="5"
                                class="form-control @error('resignation_details') is-invalid @enderror">{{ old('resignation_details', $userResignation->resignation_details) }}</textarea>

                            @error('resignation_details')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- ====================================================
                        CURRENT STATUS
                    ===================================================== --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Current Status
                            </label>

                            @php
                                $statusClass = match ($userResignation->status) {
                                    'DRAFT' => 'secondary',
                                    'SUBMITTED' => 'warning',
                                    'MANAGER_APPROVED' => 'info',
                                    'HR_APPROVED' => 'success',
                                    'REJECTED' => 'danger',
                                    'WITHDRAWN' => 'dark',
                                    'COMPLETED' => 'primary',
                                    default => 'secondary',
                                };
                            @endphp

                            <div>

                                <span class="badge bg-{{ $statusClass }}">
                                    {{ str_replace('_', ' ', $userResignation->status) }}
                                </span>

                            </div>

                            <small class="text-muted">
                                Status is managed by the resignation workflow.
                            </small>

                        </div>

                    </div>


                    {{-- ====================================================
                    BUTTONS
                ===================================================== --}}
                    <div class="d-flex gap-2">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-1"></i>
                            Update Resignation
                        </button>

                        <a href="{{ route('user-resignations.show', $userResignation->id) }}"
                            class="btn btn-info text-white">
                            <i class="fa fa-eye me-1"></i>
                            View
                        </a>

                        <a href="{{ route('user-resignations.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
