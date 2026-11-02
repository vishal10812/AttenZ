@extends('layouts.app')

@section('title', 'Create Offboarding Task')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- ============================================================
        HEADER
        ============================================================ --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>

                <h4 class="mb-1">
                    Create Offboarding Task
                </h4>

                <small class="text-muted">
                    Create a task for an employee's offboarding process
                </small>

            </div>

            <a href="{{ route('user-offboarding-tasks.index') }}" class="btn btn-secondary">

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
        SUCCESS MESSAGE
        ============================================================ --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">

                <i class="fa fa-check-circle me-1"></i>

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- ============================================================
        ERROR MESSAGE
        ============================================================ --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">

                <i class="fa fa-exclamation-circle me-1"></i>

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- ============================================================
        CREATE FORM
        ============================================================ --}}
        <form action="{{ route('user-offboarding-tasks.store') }}" method="POST">

            @csrf


            {{-- ========================================================
            TASK INFORMATION
            ========================================================= --}}
            <div class="card shadow-sm mb-3">

                <div class="card-header">

                    <h5 class="mb-0">
                        Task Information
                    </h5>

                </div>


                <div class="card-body">

                    <div class="row g-3">


                        {{-- ====================================================
                        RESIGNATION
                        ===================================================== --}}
                        <div class="col-md-6">

                            <label for="resignation_id" class="form-label">

                                Resignation
                                <span class="text-danger">*</span>

                            </label>


                            <select name="resignation_id" id="resignation_id"
                                class="form-select @error('resignation_id') is-invalid @enderror" required>

                                <option value="">
                                    Select Resignation
                                </option>


                                @foreach ($resignations as $resignation)
                                    <option value="{{ $resignation->id }}"
                                        data-employee-id="{{ $resignation->employee_id }}"
                                        data-employee-name="{{ $resignation->employee->name ?? '' }}"
                                        {{ old('resignation_id') == $resignation->id ? 'selected' : '' }}>

                                        #{{ $resignation->id }}
                                        -
                                        {{ $resignation->employee->name ?? 'Unknown Employee' }}

                                        -
                                        {{ $resignation->proposed_last_working_date
                                            ? $resignation->proposed_last_working_date->format('d M Y')
                                            : 'No LWD' }}

                                    </option>
                                @endforeach

                            </select>


                            @error('resignation_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- ====================================================
                        EMPLOYEE - READONLY
                        ===================================================== --}}
                        <div class="col-md-6">

                            <label for="employee_name" class="form-label">

                                Employee
                                <span class="text-danger">*</span>

                            </label>


                            {{-- Readonly employee name --}}
                            <input type="text" id="employee_name" class="form-control" value=""
                                placeholder="Select resignation first" readonly>


                            {{-- Actual employee ID submitted --}}
                            <input type="hidden" name="employee_id" id="employee_id" value="{{ old('employee_id') }}">


                            @error('employee_id')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- ====================================================
                        TASK TEMPLATE
                        ===================================================== --}}
                        <div class="col-md-6">

                            <label for="template_id" class="form-label">

                                Task Template
                                <span class="text-danger">*</span>

                            </label>


                            <select name="template_id" id="template_id"
                                class="form-select @error('template_id') is-invalid @enderror" required>

                                <option value="">
                                    Select Task Template
                                </option>


                                @foreach ($templates as $template)
                                    <option value="{{ $template->id }}"
                                        {{ old('template_id') == $template->id ? 'selected' : '' }}>

                                        {{ $template->task_name }}

                                        -
                                        {{ $template->task_category }}

                                        @if ($template->mandatory_flag)
                                            (Mandatory)
                                        @endif

                                    </option>
                                @endforeach

                            </select>


                            @error('template_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- ====================================================
                        ASSIGNED TO
                        ===================================================== --}}
                        <div class="col-md-6">

                            <label for="assigned_to" class="form-label">

                                Assigned To

                            </label>


                            <select name="assigned_to" id="assigned_to"
                                class="form-select @error('assigned_to') is-invalid @enderror">

                                <option value="">
                                    Not Assigned
                                </option>


                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ old('assigned_to') == $user->id ? 'selected' : '' }}>

                                        {{ $user->name }}

                                    </option>
                                @endforeach

                            </select>


                            @error('assigned_to')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- ====================================================
                        DUE DATE
                        ===================================================== --}}
                        <div class="col-md-6">

                            <label for="due_date" class="form-label">

                                Due Date

                            </label>


                            <input type="date" name="due_date" id="due_date" value="{{ old('due_date') }}"
                                class="form-control @error('due_date') is-invalid @enderror">


                            @error('due_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- ====================================================
                        STATUS
                        ===================================================== --}}
                        <div class="col-md-6">

                            <label for="status" class="form-label">

                                Status
                                <span class="text-danger">*</span>

                            </label>


                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror"
                                required>

                                <option value="PENDING" {{ old('status', 'PENDING') === 'PENDING' ? 'selected' : '' }}>

                                    Pending

                                </option>

                                <option value="IN_PROGRESS" {{ old('status') === 'IN_PROGRESS' ? 'selected' : '' }}>

                                    In Progress

                                </option>

                                <option value="COMPLETED" {{ old('status') === 'COMPLETED' ? 'selected' : '' }}>

                                    Completed

                                </option>

                                <option value="WAIVED" {{ old('status') === 'WAIVED' ? 'selected' : '' }}>

                                    Waived

                                </option>

                            </select>


                            @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- ====================================================
                        REMARKS
                        ===================================================== --}}
                        <div class="col-12">

                            <label for="remarks" class="form-label">

                                Remarks

                            </label>


                            <textarea name="remarks" id="remarks" rows="4" class="form-control @error('remarks') is-invalid @enderror"
                                placeholder="Enter task remarks...">{{ old('remarks') }}</textarea>


                            @error('remarks')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                </div>

            </div>


            {{-- ============================================================
            ACTION BUTTONS
            ============================================================ --}}
            <div class="d-flex justify-content-between">

                <a href="{{ route('user-offboarding-tasks.index') }}" class="btn btn-secondary">

                    <i class="fa fa-arrow-left me-1"></i>
                    Cancel

                </a>


                <button type="submit" class="btn btn-success">

                    <i class="fa fa-save me-1"></i>
                    Create Task

                </button>

            </div>

        </form>

    </div>


    {{-- ================================================================
    JAVASCRIPT
    ================================================================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const resignationSelect =
                document.getElementById('resignation_id');

            const employeeName =
                document.getElementById('employee_name');

            const employeeId =
                document.getElementById('employee_id');


            // ============================================================
            // AUTO FILL EMPLOYEE FROM SELECTED RESIGNATION
            // ============================================================
            function setEmployee() {

                const selectedOption =
                    resignationSelect.options[
                        resignationSelect.selectedIndex
                    ];


                // No resignation selected
                if (!selectedOption || !selectedOption.value) {

                    employeeName.value = '';
                    employeeId.value = '';

                    return;
                }


                // Get employee information from selected resignation
                const selectedEmployeeId =
                    selectedOption.getAttribute('data-employee-id');

                const selectedEmployeeName =
                    selectedOption.getAttribute('data-employee-name');


                // Set readonly employee field
                employeeName.value =
                    selectedEmployeeName || '';


                // Set hidden employee ID
                employeeId.value =
                    selectedEmployeeId || '';
            }


            // ============================================================
            // WHEN RESIGNATION CHANGES
            // ============================================================
            resignationSelect.addEventListener(
                'change',
                setEmployee
            );


            // ============================================================
            // RESTORE EMPLOYEE AFTER VALIDATION ERROR
            // ============================================================
            setEmployee();

        });
    </script>

@endsection
