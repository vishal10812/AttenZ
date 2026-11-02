@extends('layouts.app')

@section('title', 'HR Appraisal')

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
                        <li>
                            {{ $error }}
                        </li>
                    @endforeach

                </ul>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>

        @endif


        {{-- =========================================================
             PAGE HEADER
        ========================================================== --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">

            <div>

                <h4 class="mb-1">

                    <i class="fa fa-user-check me-2"></i>

                    HR Appraisal

                </h4>

                <p class="text-muted mb-0">

                    Review manager approved appraisals

                </p>

            </div>

        </div>


        {{-- =========================================================
             FILTERS
        ========================================================== --}}
        <div class="card shadow-sm mb-3">

            <div class="card-body">

                <form method="GET" action="{{ route('hr-appraisals.index') }}">

                    <div class="row g-2">


                        {{-- =================================================
                             SEARCH
                        ================================================== --}}
                        <div class="col-md-5">

                            <label class="form-label">

                                Search

                            </label>

                            <input type="text" name="search" class="form-control"
                                placeholder="Employee name, manager name..." value="{{ request('search') }}">

                        </div>


                        {{-- =================================================
                             STATUS
                        ================================================== --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Status

                            </label>

                            <select name="status" class="form-select">

                                <option value="">
                                    All Status
                                </option>

                                <option value="Manager Approved"
                                    {{ request('status') === 'Manager Approved' ? 'selected' : '' }}>

                                    Manager Approved

                                </option>

                                <option value="HR Approved" {{ request('status') === 'HR Approved' ? 'selected' : '' }}>

                                    HR Approved

                                </option>

                                <option value="HR Rejected" {{ request('status') === 'HR Rejected' ? 'selected' : '' }}>

                                    HR Rejected

                                </option>

                            </select>

                        </div>


                        {{-- =================================================
                             BUTTONS
                        ================================================== --}}
                        <div class="col-md-3 d-flex align-items-end gap-2">

                            <button type="submit" class="btn btn-primary">

                                <i class="fa fa-search me-1"></i>

                                Search

                            </button>


                            <a href="{{ route('hr-appraisals.index') }}" class="btn btn-outline-secondary">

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

                                <th width="50">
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
                                    Manager Remarks
                                </th>

                                <th>
                                    HR Remarks
                                </th>

                                <th width="150">
                                    Status
                                </th>

                                <th width="180" class="text-center">

                                    Action

                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse ($userAppraisals as $userAppraisal)

                                @php

                                    /*
                                    |--------------------------------------------------------------------------
                                    | HR REMARKS FORM IDS
                                    |--------------------------------------------------------------------------
                                    */

                                    $approveRemarksId = 'approveRemarks' . $userAppraisal->id;

                                    $rejectRemarksId = 'rejectRemarks' . $userAppraisal->id;

                                @endphp


                                <tr>


                                    {{-- =====================================================
                                         NUMBER
                                    ====================================================== --}}
                                    <td>

                                        {{ $userAppraisals->firstItem() + $loop->index }}

                                    </td>


                                    {{-- =====================================================
                                         EMPLOYEE
                                    ====================================================== --}}
                                    <td>

                                        <strong>

                                            {{ $userAppraisal->user->name ?? '-' }}

                                        </strong>

                                    </td>


                                    {{-- =====================================================
                                         MANAGER
                                    ====================================================== --}}
                                    <td>

                                        {{ $userAppraisal->manager->name ?? '-' }}

                                    </td>


                                    {{-- =====================================================
                                         APPRAISAL CYCLE
                                    ====================================================== --}}
                                    <td>

                                        {{ $userAppraisal->appraisalCycle->name ?? '-' }}

                                    </td>


                                    {{-- =====================================================
                                         MANAGER REMARKS
                                    ====================================================== --}}
                                    <td>

                                        @if (!empty($userAppraisal->manager_remarks))
                                            <div class="small">

                                                {{ $userAppraisal->manager_remarks }}

                                            </div>
                                        @else
                                            <span class="text-muted">

                                                -

                                            </span>
                                        @endif

                                    </td>


                                    {{-- =====================================================
                                         HR REMARKS
                                    ====================================================== --}}
                                    <td>

                                        @if ($userAppraisal->status === 'Manager Approved' || $userAppraisal->status === 'HR Approved')
                                            {{-- =============================================
                                                 EDITABLE HR REMARKS
                                            ============================================== --}}
                                            <textarea id="hrRemarks{{ $userAppraisal->id }}" class="form-control form-control-sm" rows="3"
                                                placeholder="Enter HR remarks...">{{ old('hr_remarks', $userAppraisal->hr_remarks) }}</textarea>

                                            @if ($userAppraisal->status === 'Manager Approved')
                                                <small class="text-muted">

                                                    Enter remarks before approving or rejecting.

                                                </small>
                                            @else
                                                <small class="text-muted">

                                                    Enter remarks before rejecting.

                                                </small>
                                            @endif
                                        @elseif (!empty($userAppraisal->hr_remarks))
                                            {{-- =============================================
                                                 READ ONLY HR REMARKS
                                            ============================================== --}}
                                            <div class="small">

                                                {{ $userAppraisal->hr_remarks }}

                                            </div>
                                        @else
                                            <span class="text-muted">

                                                -

                                            </span>
                                        @endif

                                    </td>


                                    {{-- =====================================================
                                         STATUS
                                    ====================================================== --}}
                                    <td>

                                        @if ($userAppraisal->status === 'Manager Approved')
                                            <span class="badge bg-primary">

                                                <i class="fa fa-check me-1"></i>

                                                Manager Approved

                                            </span>
                                        @elseif ($userAppraisal->status === 'HR Approved')
                                            <span class="badge bg-success">

                                                <i class="fa fa-check-circle me-1"></i>

                                                HR Approved

                                            </span>
                                        @elseif ($userAppraisal->status === 'HR Rejected')
                                            <span class="badge bg-danger">

                                                <i class="fa fa-times-circle me-1"></i>

                                                HR Rejected

                                            </span>
                                        @else
                                            <span class="badge bg-secondary">

                                                {{ $userAppraisal->status }}

                                            </span>
                                        @endif

                                    </td>


                                    {{-- =====================================================
                                         ACTION
                                    ====================================================== --}}
                                    <td class="text-center">


                                        {{-- =================================================
                                             VIEW KPI
                                        ================================================== --}}
                                        @if ($userAppraisal->kpis->count())
                                            <a href="{{ route('user-appraisal-kpis.edit', $userAppraisal->kpis->first()->id) }}"
                                                class="btn btn-sm btn-outline-primary mb-1" title="View KPI"
                                                data-bs-toggle="tooltip">

                                                <i class="fa fa-eye"></i>

                                            </a>
                                        @endif


                                        {{-- =================================================
                                             MANAGER APPROVED
                                             HR CAN APPROVE OR REJECT
                                        ================================================== --}}
                                        @if ($userAppraisal->status === 'Manager Approved')
                                            {{-- =============================================
                                                 APPROVE
                                            ============================================== --}}
                                            <form method="POST"
                                                action="{{ route('hr-appraisals.approve', $userAppraisal->id) }}"
                                                class="d-inline">

                                                @csrf


                                                {{-- =========================================
                                                     HIDDEN HR REMARKS
                                                ========================================== --}}
                                                <input type="hidden" name="hr_remarks" id="{{ $approveRemarksId }}"
                                                    value="{{ $userAppraisal->hr_remarks ?? '' }}">


                                                <button type="submit" class="btn btn-success btn-sm mb-1" title="Approve"
                                                    data-bs-toggle="tooltip"
                                                    onclick="

                                                            var textarea = document.getElementById(
                                                                'hrRemarks{{ $userAppraisal->id }}'
                                                            );

                                                            var remarks = textarea
                                                                ? textarea.value
                                                                : '';

                                                            document.getElementById(
                                                                '{{ $approveRemarksId }}'
                                                            ).value = remarks;

                                                            if (!remarks.trim()) {

                                                                alert(
                                                                    'Please enter HR remarks before approving.'
                                                                );

                                                                if (textarea) {
                                                                    textarea.focus();
                                                                }

                                                                return false;

                                                            }

                                                            return confirm(
                                                                'Approve this appraisal?'
                                                            );

                                                        ">

                                                    <i class="fa fa-check"></i>

                                                </button>

                                            </form>


                                            {{-- =============================================
                                                 REJECT
                                            ============================================== --}}
                                            <form method="POST"
                                                action="{{ route('hr-appraisals.reject', $userAppraisal->id) }}"
                                                class="d-inline">

                                                @csrf


                                                {{-- =========================================
                                                     HIDDEN HR REMARKS
                                                ========================================== --}}
                                                <input type="hidden" name="hr_remarks" id="{{ $rejectRemarksId }}"
                                                    value="{{ $userAppraisal->hr_remarks ?? '' }}">


                                                <button type="submit" class="btn btn-danger btn-sm mb-1" title="Reject"
                                                    data-bs-toggle="tooltip"
                                                    onclick="

                                                            var textarea = document.getElementById(
                                                                'hrRemarks{{ $userAppraisal->id }}'
                                                            );

                                                            var remarks = textarea
                                                                ? textarea.value
                                                                : '';

                                                            document.getElementById(
                                                                '{{ $rejectRemarksId }}'
                                                            ).value = remarks;

                                                            if (!remarks.trim()) {

                                                                alert(
                                                                    'Please enter HR remarks.'
                                                                );

                                                                if (textarea) {
                                                                    textarea.focus();
                                                                }

                                                                return false;

                                                            }

                                                            return confirm(
                                                                'Reject this appraisal and send it back to the manager?'
                                                            );

                                                        ">

                                                    <i class="fa fa-times"></i>

                                                </button>

                                            </form>


                                            {{-- =================================================
                                             HR APPROVED
                                             HR CAN ONLY REJECT
                                        ================================================== --}}
                                        @elseif ($userAppraisal->status === 'HR Approved')
                                            {{-- =============================================
                                                 REJECT
                                            ============================================== --}}
                                            <form method="POST"
                                                action="{{ route('hr-appraisals.reject', $userAppraisal->id) }}"
                                                class="d-inline">

                                                @csrf


                                                {{-- =========================================
                                                     HIDDEN HR REMARKS
                                                ========================================== --}}
                                                <input type="hidden" name="hr_remarks" id="{{ $rejectRemarksId }}"
                                                    value="{{ $userAppraisal->hr_remarks ?? '' }}">


                                                <button type="submit" class="btn btn-danger btn-sm mb-1" title="Reject"
                                                    data-bs-toggle="tooltip"
                                                    onclick="

                                                            var textarea = document.getElementById(
                                                                'hrRemarks{{ $userAppraisal->id }}'
                                                            );

                                                            var remarks = textarea
                                                                ? textarea.value
                                                                : '';

                                                            document.getElementById(
                                                                '{{ $rejectRemarksId }}'
                                                            ).value = remarks;

                                                            if (!remarks.trim()) {

                                                                alert(
                                                                    'Please enter HR remarks.'
                                                                );

                                                                if (textarea) {
                                                                    textarea.focus();
                                                                }

                                                                return false;

                                                            }

                                                            return confirm(
                                                                'Reject this already approved appraisal?'
                                                            );

                                                        ">

                                                    <i class="fa fa-times"></i>

                                                </button>

                                            </form>


                                            {{-- =============================================
                                                 HR APPROVED INDICATOR
                                            ============================================== --}}
                                            <span class="badge bg-success ms-1" title="HR Approved"
                                                data-bs-toggle="tooltip">

                                                <i class="fa fa-check-circle"></i>

                                            </span>


                                            {{-- =================================================
                                             HR REJECTED
                                             NO ACTION
                                        ================================================== --}}
                                        @elseif ($userAppraisal->status === 'HR Rejected')
                                            <span class="text-muted small">

                                                No action

                                            </span>


                                            {{-- =================================================
                                             OTHER STATUS
                                        ================================================== --}}
                                        @else
                                            <span class="text-muted small">

                                                No action

                                            </span>
                                        @endif

                                    </td>

                                </tr>


                            @empty

                                <tr>

                                    <td colspan="8" class="text-center py-4">

                                        <div class="text-muted">

                                            <i class="fa fa-inbox fa-2x mb-2"></i>

                                            <br>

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
            @if ($userAppraisals->hasPages())
                <div class="card-footer">

                    {{ $userAppraisals->withQueryString()->links() }}

                </div>
            @endif

        </div>

    </div>


    {{-- =========================================================
         TOOLTIP INITIALIZATION
    ========================================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const tooltipTriggerList =
                document.querySelectorAll(
                    '[data-bs-toggle="tooltip"]'
                );

            [...tooltipTriggerList].map(function(tooltipTriggerEl) {

                return new bootstrap.Tooltip(tooltipTriggerEl);

            });

        });
    </script>

@endsection
