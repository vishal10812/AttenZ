@extends('layouts.app')

@section('title', 'View Offboarding Task')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- ============================================================
        HEADER
        ============================================================ --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>

                <h4 class="mb-1">
                    View Offboarding Task
                </h4>

                <small class="text-muted">
                    View offboarding task details
                </small>

            </div>

            <div class="d-flex gap-2">

                <a href="{{ route('user-offboarding-tasks.index') }}" class="btn btn-secondary">

                    <i class="fa fa-arrow-left me-1"></i>
                    Back

                </a>

                @if (auth()->user()->hasRole(['admin', 'hr']))
                    <a href="{{ route('user-offboarding-tasks.edit', $userOffboardingTask->id) }}" class="btn btn-primary">

                        <i class="fa fa-edit me-1"></i>
                        Edit

                    </a>
                @endif

            </div>

        </div>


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
        TASK INFORMATION
        ============================================================ --}}
        <div class="card shadow-sm mb-3">

            <div class="card-header">

                <h5 class="mb-0">
                    Offboarding Task Information
                </h5>

            </div>


            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover mb-0">

                        <tbody>

                            {{-- ====================================================
                            TASK ID
                            ===================================================== --}}
                            <tr>

                                <th style="width: 25%;">
                                    Task ID
                                </th>

                                <td>
                                    #{{ $userOffboardingTask->id }}
                                </td>

                            </tr>


                            {{-- ====================================================
                            RESIGNATION
                            ===================================================== --}}
                            <tr>

                                <th>
                                    Resignation
                                </th>

                                <td>

                                    #{{ $userOffboardingTask->resignation_id }}

                                    -

                                    {{ $userOffboardingTask->resignation->employee->name ?? 'Unknown Employee' }}

                                    -

                                    @if ($userOffboardingTask->resignation?->proposed_last_working_date)
                                        {{ $userOffboardingTask->resignation->proposed_last_working_date->format('d M Y') }}
                                    @else
                                        <span class="text-muted">
                                            No LWD
                                        </span>
                                    @endif

                                </td>

                            </tr>


                            {{-- ====================================================
                            EMPLOYEE
                            ===================================================== --}}
                            <tr>

                                <th>
                                    Employee
                                </th>

                                <td>

                                    {{ $userOffboardingTask->employee->name ?? 'Unknown Employee' }}

                                </td>

                            </tr>


                            {{-- ====================================================
                            TASK TEMPLATE
                            ===================================================== --}}
                            <tr>

                                <th>
                                    Task Template
                                </th>

                                <td>

                                    {{ $userOffboardingTask->template->task_name ?? 'N/A' }}

                                </td>

                            </tr>


                            {{-- ====================================================
                            TASK CATEGORY
                            ===================================================== --}}
                            <tr>

                                <th>
                                    Task Category
                                </th>

                                <td>

                                    @if ($userOffboardingTask->template?->task_category)
                                        <span class="badge bg-secondary">

                                            {{ $userOffboardingTask->template->task_category }}

                                        </span>
                                    @else
                                        <span class="text-muted">
                                            N/A
                                        </span>
                                    @endif

                                </td>

                            </tr>


                            {{-- ====================================================
                            TASK DESCRIPTION
                            ===================================================== --}}
                            <tr>

                                <th>
                                    Description
                                </th>

                                <td>

                                    @if ($userOffboardingTask->template?->description)
                                        {{ $userOffboardingTask->template->description }}
                                    @else
                                        <span class="text-muted">
                                            No description
                                        </span>
                                    @endif

                                </td>

                            </tr>


                            {{-- ====================================================
                            MANDATORY
                            ===================================================== --}}
                            <tr>

                                <th>
                                    Mandatory
                                </th>

                                <td>

                                    @if ($userOffboardingTask->template?->mandatory_flag)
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


                            {{-- ====================================================
                            ASSIGNED TO
                            ===================================================== --}}
                            <tr>

                                <th>
                                    Assigned To
                                </th>

                                <td>

                                    @if ($userOffboardingTask->assignedTo)
                                        {{ $userOffboardingTask->assignedTo->name }}
                                    @else
                                        <span class="badge bg-secondary">
                                            Not Assigned
                                        </span>
                                    @endif

                                </td>

                            </tr>


                            {{-- ====================================================
                            DUE DATE
                            ===================================================== --}}
                            <tr>

                                <th>
                                    Due Date
                                </th>

                                <td>

                                    @if ($userOffboardingTask->due_date)
                                        {{ $userOffboardingTask->due_date->format('d M Y') }}
                                    @else
                                        <span class="text-muted">
                                            Not Set
                                        </span>
                                    @endif

                                </td>

                            </tr>


                            {{-- ====================================================
                            STATUS
                            ===================================================== --}}
                            <tr>

                                <th>
                                    Status
                                </th>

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


                            {{-- ====================================================
                            REMARKS
                            ===================================================== --}}
                            <tr>

                                <th>
                                    Remarks
                                </th>

                                <td>

                                    @if ($userOffboardingTask->remarks)
                                        <div style="white-space: pre-line;">
                                            {{ $userOffboardingTask->remarks }}
                                        </div>
                                    @else
                                        <span class="text-muted">
                                            No remarks
                                        </span>
                                    @endif

                                </td>

                            </tr>


                            {{-- ====================================================
                            CREATED BY
                            ===================================================== --}}
                            <tr>

                                <th>
                                    Created By
                                </th>

                                <td>

                                    {{ $userOffboardingTask->createdBy->name ?? 'System' }}

                                </td>

                            </tr>


                            {{-- ====================================================
                            CREATED AT
                            ===================================================== --}}
                            <tr>

                                <th>
                                    Created At
                                </th>

                                <td>

                                    {{ $userOffboardingTask->created_at ? $userOffboardingTask->created_at->format('d M Y h:i A') : 'N/A' }}

                                </td>

                            </tr>


                            {{-- ====================================================
                            UPDATED BY
                            ===================================================== --}}
                            <tr>

                                <th>
                                    Updated By
                                </th>

                                <td>

                                    {{ $userOffboardingTask->updatedBy->name ?? 'N/A' }}

                                </td>

                            </tr>


                            {{-- ====================================================
                            UPDATED AT
                            ===================================================== --}}
                            <tr>

                                <th>
                                    Updated At
                                </th>

                                <td>

                                    {{ $userOffboardingTask->updated_at ? $userOffboardingTask->updated_at->format('d M Y h:i A') : 'N/A' }}

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        {{-- ============================================================
        BOTTOM ACTIONS
        ============================================================ --}}
        <div class="d-flex justify-content-between">

            <a href="{{ route('user-offboarding-tasks.index') }}" class="btn btn-secondary">

                <i class="fa fa-arrow-left me-1"></i>
                Back

            </a>


            @if (auth()->user()->hasRole(['admin', 'hr']))
                <a href="{{ route('user-offboarding-tasks.edit', $userOffboardingTask->id) }}" class="btn btn-primary">

                    <i class="fa fa-edit me-1"></i>
                    Edit Task

                </a>
            @endif

        </div>

    </div>

@endsection
