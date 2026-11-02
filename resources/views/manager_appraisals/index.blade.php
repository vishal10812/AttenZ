@extends('layouts.app')

@section('title', 'Manager Appraisal')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- =========================================================
             SUCCESS MESSAGE
        ========================================================== --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif


        {{-- =========================================================
             ERROR MESSAGE
        ========================================================== --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif


        {{-- =========================================================
             VALIDATION ERRORS
        ========================================================== --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">

                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>
        @endif


        {{-- =========================================================
             PAGE HEADER
        ========================================================== --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

            <div>

                <h4 class="mb-1">
                    <i class="fa fa-user-check me-1"></i>
                    Manager Appraisal
                </h4>

                <p class="text-muted mb-0">
                    Review and manage employee appraisals
                </p>

            </div>

        </div>


        {{-- =========================================================
             SEARCH / FILTER
        ========================================================== --}}
        <div class="card shadow-sm mb-3">

            <div class="card-body">

                <form method="GET" action="{{ route('manager-appraisals.index') }}">

                    <div class="row g-2 align-items-end">

                        <div class="col-md-6">

                            <label class="form-label">
                                Search Employee
                            </label>

                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="Search employee name or email">

                        </div>


                        <div class="col-md-auto">

                            <button type="submit" class="btn btn-primary">

                                <i class="fa fa-search me-1"></i>
                                Search

                            </button>

                        </div>


                        <div class="col-md-auto">

                            <a href="{{ route('manager-appraisals.index') }}" class="btn btn-outline-secondary">

                                <i class="fa fa-refresh me-1"></i>
                                Reset

                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- =========================================================
             APPRAISAL TABLE
        ========================================================== --}}
        <div class="card shadow-sm">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th style="width: 50px;">
                                    #
                                </th>

                                <th>
                                    Employee
                                </th>

                                <th>
                                    Manager
                                </th>

                                <th>
                                    Appraisal Cycle
                                </th>

                                <th>
                                    Status
                                </th>

                                <th style="min-width: 220px;">
                                    Employee Remarks
                                </th>

                                <th style="min-width: 280px;">
                                    Manager Remarks
                                </th>

                                <th style="min-width: 220px;">
                                    HR Remarks
                                </th>

                                <th style="width: 150px;" class="text-center">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse ($appraisals as $index => $appraisal)

                                @php

                                    /*
                                    |--------------------------------------------------------------------------
                                    | FORM IDS
                                    |--------------------------------------------------------------------------
                                    */

                                    $approveFormId = 'approveForm' . $appraisal->id;

                                    $rejectFormId = 'rejectForm' . $appraisal->id;

                                    $resubmitFormId = 'resubmitForm' . $appraisal->id;

                                    /*
                                    |--------------------------------------------------------------------------
                                    | MANAGER ACTIONS
                                    |--------------------------------------------------------------------------
                                    */

                                    $canApproveOrReject = in_array($appraisal->status, ['Submitted', 'Manager Review']);

                                    $canResubmit = $appraisal->status === 'HR Rejected';

                                    /*
                                    |--------------------------------------------------------------------------
                                    | REMARKS EDITABLE ONLY WHEN ACTION IS AVAILABLE
                                    |--------------------------------------------------------------------------
                                    */

                                    $canEditManagerRemarks = $canApproveOrReject || $canResubmit;

                                @endphp


                                <tr>

                                    {{-- =====================================================
                                         #
                                    ====================================================== --}}
                                    <td>
                                        {{ $appraisals->firstItem() + $index }}
                                    </td>


                                    {{-- =====================================================
                                         EMPLOYEE
                                    ====================================================== --}}
                                    <td>

                                        <div class="fw-semibold">
                                            {{ $appraisal->user->name ?? 'N/A' }}
                                        </div>

                                        @if (!empty($appraisal->user->email))
                                            <div class="small text-muted">
                                                {{ $appraisal->user->email }}
                                            </div>
                                        @endif

                                    </td>


                                    {{-- =====================================================
                                         MANAGER
                                    ====================================================== --}}
                                    <td>
                                        {{ $appraisal->manager->name ?? 'N/A' }}
                                    </td>


                                    {{-- =====================================================
                                         APPRAISAL CYCLE
                                    ====================================================== --}}
                                    <td>
                                        {{ $appraisal->appraisalCycle->name ?? 'N/A' }}
                                    </td>


                                    {{-- =====================================================
                                         STATUS
                                    ====================================================== --}}
                                    <td>

                                        @switch($appraisal->status)
                                            @case('Submitted')
                                                <span class="badge bg-primary">
                                                    Submitted
                                                </span>
                                            @break

                                            @case('Manager Review')
                                                <span class="badge bg-warning text-dark">
                                                    Manager Review
                                                </span>
                                            @break

                                            @case('Manager Approved')
                                                <span class="badge bg-success">
                                                    Manager Approved
                                                </span>
                                            @break

                                            @case('Manager Rejected')
                                                <span class="badge bg-danger">
                                                    Manager Rejected
                                                </span>
                                            @break

                                            @case('HR Approved')
                                                <span class="badge bg-success">
                                                    HR Approved
                                                </span>
                                            @break

                                            @case('HR Rejected')
                                                <span class="badge bg-danger">
                                                    HR Rejected
                                                </span>
                                            @break

                                            @case('Completed')
                                                <span class="badge bg-dark">
                                                    Completed
                                                </span>
                                            @break

                                            @default
                                                <span class="badge bg-secondary">
                                                    {{ $appraisal->status }}
                                                </span>
                                        @endswitch

                                    </td>


                                    {{-- =====================================================
                                         EMPLOYEE REMARKS
                                    ====================================================== --}}
                                    <td>

                                        @if (!empty($appraisal->user_remarks))
                                            <div class="small">
                                                {{ $appraisal->user_remarks }}
                                            </div>
                                        @else
                                            <span class="text-muted small">
                                                No remarks
                                            </span>
                                        @endif

                                    </td>


                                    {{-- =====================================================
                                         MANAGER REMARKS
                                    ====================================================== --}}
                                    <td>

                                        @if ($canEditManagerRemarks)
                                            {{-- Editable --}}
                                            <textarea id="managerRemarks{{ $appraisal->id }}" class="form-control form-control-sm manager-remarks-input"
                                                data-appraisal-id="{{ $appraisal->id }}" rows="4" placeholder="Enter manager remarks...">{{ old('manager_remarks', $appraisal->manager_remarks) }}</textarea>

                                            @if ($canResubmit)
                                                <small class="text-muted">
                                                    Enter remarks before resubmitting to HR.
                                                </small>
                                            @else
                                                <small class="text-muted">
                                                    Enter remarks before approving or rejecting.
                                                </small>
                                            @endif
                                        @else
                                            {{-- Read Only --}}
                                            @if (!empty($appraisal->manager_remarks))
                                                <div class="small">
                                                    {{ $appraisal->manager_remarks }}
                                                </div>
                                            @else
                                                <span class="text-muted small">
                                                    No remarks
                                                </span>
                                            @endif
                                        @endif

                                    </td>


                                    {{-- =====================================================
                                         HR REMARKS
                                    ====================================================== --}}
                                    <td>

                                        @if (!empty($appraisal->hr_remarks))
                                            <div class="small">
                                                {{ $appraisal->hr_remarks }}
                                            </div>
                                        @else
                                            <span class="text-muted small">
                                                No remarks
                                            </span>
                                        @endif

                                    </td>


                                    {{-- =====================================================
                                         ACTION
                                    ====================================================== --}}
                                    <td class="text-center">

                                        {{-- =================================================
                                             SUBMITTED / MANAGER REVIEW
                                        ================================================== --}}
                                        @if ($canApproveOrReject)
                                            <div class="d-flex justify-content-center gap-1">

                                                {{-- VIEW / EDIT KPI --}}
                                                <a href="{{ route('user-appraisals.edit-kpis', $appraisal->id) }}"
                                                    class="btn btn-sm btn-outline-primary" title="View / Edit KPI"
                                                    data-bs-toggle="tooltip">

                                                    <i class="fa fa-eye"></i>

                                                </a>


                                                {{-- APPROVE --}}
                                                <form id="{{ $approveFormId }}" method="POST"
                                                    action="{{ route('manager-appraisals.approve', $appraisal->id) }}"
                                                    class="d-inline">

                                                    @csrf

                                                    <input type="hidden" name="manager_remarks"
                                                        value="{{ $appraisal->manager_remarks ?? '' }}">

                                                    <button type="submit" class="btn btn-sm btn-success"
                                                        title="Approve All KPIs" data-bs-toggle="tooltip">

                                                        <i class="fa fa-check"></i>

                                                    </button>

                                                </form>


                                                {{-- REJECT --}}
                                                <form id="{{ $rejectFormId }}" method="POST"
                                                    action="{{ route('manager-appraisals.reject', $appraisal->id) }}"
                                                    class="d-inline">

                                                    @csrf

                                                    <input type="hidden" name="manager_remarks"
                                                        value="{{ $appraisal->manager_remarks ?? '' }}">

                                                    <button type="submit" class="btn btn-sm btn-danger" title="Reject"
                                                        data-bs-toggle="tooltip">

                                                        <i class="fa fa-times"></i>

                                                    </button>

                                                </form>

                                            </div>


                                            {{-- =================================================
                                             MANAGER APPROVED
                                        ================================================== --}}
                                        @elseif ($appraisal->status === 'Manager Approved')
                                            <div class="d-flex justify-content-center">

                                                <a href="{{ route('user-appraisals.edit-kpis', $appraisal->id) }}"
                                                    class="btn btn-sm btn-outline-primary" title="View / Edit KPI"
                                                    data-bs-toggle="tooltip">

                                                    <i class="fa fa-eye"></i>

                                                </a>

                                            </div>


                                            {{-- =================================================
                                             HR APPROVED
                                        ================================================== --}}
                                        @elseif ($appraisal->status === 'HR Approved')
                                            <span class="badge bg-success" title="HR Approved" data-bs-toggle="tooltip">

                                                <i class="fa fa-check"></i>

                                            </span>


                                            {{-- =================================================
                                             HR REJECTED
                                        ================================================== --}}
                                        @elseif ($appraisal->status === 'HR Rejected')
                                            <div class="d-flex justify-content-center gap-1">

                                                {{-- VIEW / EDIT KPI --}}
                                                <a href="{{ route('user-appraisals.edit-kpis', $appraisal->id) }}"
                                                    class="btn btn-sm btn-outline-primary" title="View / Edit KPI"
                                                    data-bs-toggle="tooltip">

                                                    <i class="fa fa-eye"></i>

                                                </a>


                                                {{-- RESUBMIT TO HR --}}
                                                <form id="{{ $resubmitFormId }}" method="POST"
                                                    action="{{ route('manager-appraisals.resubmit-to-hr', $appraisal->id) }}"
                                                    class="d-inline">

                                                    @csrf

                                                    <input type="hidden" name="manager_remarks"
                                                        value="{{ $appraisal->manager_remarks ?? '' }}">

                                                    <button type="submit" class="btn btn-sm btn-warning"
                                                        title="Resubmit to HR" data-bs-toggle="tooltip">

                                                        <i class="fa fa-paper-plane"></i>

                                                    </button>

                                                </form>

                                            </div>


                                            {{-- =================================================
                                             MANAGER REJECTED
                                        ================================================== --}}
                                        @elseif ($appraisal->status === 'Manager Rejected')
                                            <span class="badge bg-danger" title="Manager Rejected"
                                                data-bs-toggle="tooltip">

                                                <i class="fa fa-times"></i>

                                            </span>


                                            {{-- =================================================
                                             REJECTED
                                        ================================================== --}}
                                        @elseif ($appraisal->status === 'Rejected')
                                            <span class="badge bg-danger" title="Rejected" data-bs-toggle="tooltip">

                                                <i class="fa fa-times"></i>

                                            </span>


                                            {{-- =================================================
                                             COMPLETED
                                        ================================================== --}}
                                        @elseif ($appraisal->status === 'Completed')
                                            <span class="badge bg-dark" title="Completed" data-bs-toggle="tooltip">

                                                <i class="fa fa-check-double"></i>

                                            </span>


                                            {{-- =================================================
                                             NO ACTION
                                        ================================================== --}}
                                        @else
                                            <span class="text-muted" title="No action available"
                                                data-bs-toggle="tooltip">

                                                <i class="fa fa-minus"></i>

                                            </span>
                                        @endif

                                    </td>

                                </tr>

                                @empty

                                    <tr>

                                        <td colspan="9" class="text-center py-4">

                                            <div class="text-muted">

                                                <i class="fa fa-info-circle me-1"></i>

                                                No appraisal records found.

                                            </div>

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>


                {{-- =========================================================
                 PAGINATION
            ========================================================== --}}
                @if ($appraisals->hasPages())
                    <div class="card-footer">

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                            <div class="small text-muted">

                                Showing
                                {{ $appraisals->firstItem() ?? 0 }}
                                to
                                {{ $appraisals->lastItem() ?? 0 }}
                                of
                                {{ $appraisals->total() }}
                                records

                            </div>

                            <div>

                                {{ $appraisals->links() }}

                            </div>

                        </div>

                    </div>
                @endif

            </div>

        </div>


        {{-- =========================================================
         MANAGER REMARKS SCRIPT
    ========================================================== --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                document
                    .querySelectorAll('.manager-remarks-input')
                    .forEach(function(textarea) {

                        const appraisalId =
                            textarea.dataset.appraisalId;


                        const formIds = [

                            'approveForm' + appraisalId,

                            'rejectForm' + appraisalId,

                            'resubmitForm' + appraisalId

                        ];


                        formIds.forEach(function(formId) {

                            const form =
                                document.getElementById(formId);


                            if (!form) {
                                return;
                            }


                            form.addEventListener(
                                'submit',
                                function(event) {

                                    const remarks =
                                        textarea.value.trim();


                                    /*
                                    |--------------------------------------------------------------------------
                                    | REMARKS REQUIRED
                                    |--------------------------------------------------------------------------
                                    */

                                    if (!remarks) {

                                        event.preventDefault();

                                        alert(
                                            'Manager remarks are required.'
                                        );

                                        textarea.focus();

                                        return;

                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | COPY CURRENT TEXTAREA VALUE
                                    |--------------------------------------------------------------------------
                                    */

                                    const hiddenInput =
                                        form.querySelector(
                                            'input[name="manager_remarks"]'
                                        );


                                    if (hiddenInput) {

                                        hiddenInput.value =
                                            remarks;

                                    }

                                }
                            );

                        });

                    });

            });
        </script>

    @endsection
