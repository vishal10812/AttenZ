@extends('layouts.app')

@section('title', 'Edit Offboarding Task')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- ============================================================
        HEADER
        ============================================================ --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>

                <h4 class="mb-1">
                    Edit Offboarding Task
                </h4>

                <small class="text-muted">
                    Update assigned user and due date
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
        EDIT FORM
        ============================================================ --}}
        <form action="{{ route('user-offboarding-tasks.update', $userOffboardingTask->id) }}" method="POST">

            @csrf
            @method('PUT')


            {{-- ========================================================
            TASK INFORMATION
            ========================================================= --}}
            <div class="card shadow-sm mb-3">

                <div class="card-header">

                    <h5 class="mb-0">
                        Offboarding Task Information
                    </h5>

                </div>


                <div class="card-body">

                    <div class="row g-3">



                        {{-- ====================================================
RESIGNATION - READONLY
===================================================== --}}
                        <div class="col-md-6">

                            <label class="form-label">
                                Resignation
                            </label>

                            <input type="text" class="form-control"
                                value="#{{ $userOffboardingTask->resignation_id }} - {{ $userOffboardingTask->resignation->employee->name ?? 'Unknown Employee' }} - {{ optional($userOffboardingTask->resignation->proposed_last_working_date)->format('d M Y') ?? 'No LWD' }}"
                                readonly>

                        </div>




                        {{-- ====================================================
                        EMPLOYEE - READONLY
                        ===================================================== --}}
                        <div class="col-md-6">

                            <label class="form-label">
                                Employee
                            </label>

                            <input type="text" class="form-control"
                                value="{{ $userOffboardingTask->employee->name ?? 'Unknown Employee' }}" readonly>

                        </div>


                        {{-- ====================================================
                        TASK TEMPLATE - READONLY
                        ===================================================== --}}
                        <div class="col-md-6">

                            <label class="form-label">
                                Task Template
                            </label>

                            <input type="text" class="form-control"
                                value="{{ $userOffboardingTask->template->task_name ?? 'N/A' }}" readonly>

                        </div>


                        {{-- ====================================================
                        TASK CATEGORY - READONLY
                        ===================================================== --}}
                        <div class="col-md-6">

                            <label class="form-label">
                                Task Category
                            </label>

                            <input type="text" class="form-control"
                                value="{{ $userOffboardingTask->template->task_category ?? 'N/A' }}" readonly>

                        </div>


                        {{-- ====================================================
                        ASSIGNED TO - EDITABLE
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
                                        {{ old('assigned_to', $userOffboardingTask->assigned_to) == $user->id ? 'selected' : '' }}>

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
                        DUE DATE - EDITABLE
                        ===================================================== --}}
                        <div class="col-md-6">

                            <label for="due_date" class="form-label">

                                Due Date

                            </label>

                            <input type="date" name="due_date" id="due_date"
                                value="{{ old('due_date', $userOffboardingTask->due_date ? $userOffboardingTask->due_date->format('Y-m-d') : '') }}"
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
                            </label>

                            @if (auth()->user()->hasRole(['admin', 'hr']))

                                {{-- HR / ADMIN CAN EDIT STATUS --}}
                                <select name="status" id="status"
                                    class="form-select @error('status') is-invalid @enderror">

                                    <option value="PENDING"
                                        {{ old('status', $userOffboardingTask->status) === 'PENDING' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="IN_PROGRESS"
                                        {{ old('status', $userOffboardingTask->status) === 'IN_PROGRESS' ? 'selected' : '' }}>
                                        In Progress
                                    </option>

                                    <option value="COMPLETED"
                                        {{ old('status', $userOffboardingTask->status) === 'COMPLETED' ? 'selected' : '' }}>
                                        Completed
                                    </option>

                                    <option value="WAIVED"
                                        {{ old('status', $userOffboardingTask->status) === 'WAIVED' ? 'selected' : '' }}>
                                        Waived
                                    </option>

                                </select>

                                @error('status')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            @else
                                {{-- OTHER USERS CAN ONLY VIEW STATUS --}}
                                <table class="table table-bordered mb-0">

                                    <tr>

                                        <td>

                                            @if ($userOffboardingTask->status === 'PENDING')
                                                <span class="badge bg-warning text-dark">
                                                    Pending
                                                </span>
                                            @elseif ($userOffboardingTask->status === 'IN_PROGRESS')
                                                <span class="badge bg-info text-dark">
                                                    In Progress
                                                </span>
                                            @elseif ($userOffboardingTask->status === 'COMPLETED')
                                                <span class="badge bg-success">
                                                    Completed
                                                </span>
                                            @elseif ($userOffboardingTask->status === 'WAIVED')
                                                <span class="badge bg-secondary">
                                                    Waived
                                                </span>
                                            @else
                                                <span class="badge bg-dark">
                                                    {{ str_replace('_', ' ', $userOffboardingTask->status) }}
                                                </span>
                                            @endif

                                        </td>

                                    </tr>

                                </table>

                            @endif

                        </div>





                        {{-- ====================================================
REMARKS - EDITABLE
===================================================== --}}
                        <div class="col-12">

                            <label for="remarks" class="form-label">
                                Remarks
                            </label>

                            <textarea name="remarks" id="remarks" rows="4" class="form-control @error('remarks') is-invalid @enderror"
                                placeholder="Enter task remarks...">{{ old('remarks', $userOffboardingTask->remarks) }}</textarea>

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


                <button type="submit" class="btn btn-primary">

                    <i class="fa fa-save me-1"></i>
                    Update Task

                </button>

            </div>

        </form>

    </div>

@endsection
