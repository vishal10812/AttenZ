@extends('layouts.app')

@section('title', 'KPI Appraisal')

@section('content')


    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- ========================================================= --}}
        {{-- SUCCESS --}}
        {{-- ========================================================= --}}

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- ========================================================= --}}
        {{-- ERROR --}}
        {{-- ========================================================= --}}

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- ========================================================= --}}
        {{-- VALIDATION --}}
        {{-- ========================================================= --}}

        @if ($errors->any())

            <div class="alert alert-danger alert-dismissible fade show">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)
                        <li>
                            {{ $error }}
                        </li>
                    @endforeach

                </ul>

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>

        @endif


        {{-- ========================================================= --}}
        {{-- HEADER --}}
        {{-- ========================================================= --}}

        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>

                <h4 class="mb-1">
                    KPI Appraisal
                </h4>

                <div class="text-muted small">

                    Employee:

                    <strong>
                        {{ $userAppraisal->user->name ?? '-' }}
                    </strong>

                </div>

            </div>


            <div>

                {{-- <a href="{{ route('hr-appraisals.index') }}" class="btn btn-outline-secondary">

                    <i class="fa fa-arrow-left me-1"></i>

                    Back

                </a> --}}

                <a href="{{ url('user-appraisals') }}" class="btn btn-outline-secondary">
                    <i class="fa fa-arrow-left me-1"></i>
                    Back
                </a>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- EMPLOYEE DETAILS --}}
        {{-- ========================================================= --}}

        <div class="card shadow-sm mb-3">

            <div class="card-header">

                <strong>
                    Employee Details
                </strong>

            </div>

            <div class="card-body">

                <div class="row">

                    {{-- EMPLOYEE --}}
                    <div class="col-md-4">

                        <label class="form-label">
                            Employee
                        </label>

                        <input type="text" class="form-control" value="{{ $userAppraisal->user->name ?? '-' }}" readonly>

                    </div>


                    {{-- MANAGER --}}
                    <div class="col-md-4">

                        <label class="form-label">
                            Manager
                        </label>

                        <input type="text" class="form-control" value="{{ $userAppraisal->manager->name ?? '-' }}"
                            readonly>

                    </div>


                    {{-- CYCLE --}}
                    <div class="col-md-4">

                        <label class="form-label">
                            Appraisal Cycle
                        </label>

                        <input type="text" class="form-control" value="{{ $userAppraisal->appraisalCycle->name ?? '-' }}"
                            readonly>

                    </div>

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- FINAL SUBMISSION MESSAGE / REMARKS --}}
        {{-- ========================================================= --}}

        @if ($userAppraisal->status === 'Submitted')

            <div class="card shadow-sm mb-3">

                <div class="card-header">

                    <strong>
                        Final Submission
                    </strong>

                </div>

                <div class="card-body">

                    {{-- SUBMISSION MESSAGE --}}
                    <div class="alert alert-success mb-3">

                        <i class="fa fa-check-circle me-1"></i>

                        <strong>
                            Appraisal Submitted Successfully.
                        </strong>

                        The appraisal has been submitted for manager approval.

                    </div>


                    {{-- EMPLOYEE REMARKS --}}
                    @if (!empty($userAppraisal->user_remarks))
                        <div>

                            <label class="form-label fw-bold">
                                Employee Remarks
                            </label>

                            <div class="border rounded p-3 bg-light">

                                {{ $userAppraisal->user_remarks }}

                            </div>

                        </div>
                    @else
                        <div class="text-muted">

                            No employee remarks provided.

                        </div>
                    @endif

                </div>

            </div>

        @endif


        {{-- ========================================================= --}}
        {{-- MANAGER REJECTION REMARKS --}}
        {{-- ========================================================= --}}

        @if ($userAppraisal->status === 'Manager Rejected')

            <div class="card shadow-sm mb-3">

                <div class="card-header">

                    <strong class="text-danger">

                        <i class="fa fa-times-circle me-1"></i>

                        Manager Remarks

                    </strong>

                </div>

                <div class="card-body">

                    <div class="alert alert-danger mb-3">

                        <i class="fa fa-exclamation-circle me-1"></i>

                        <strong>
                            Appraisal Rejected
                        </strong>

                        Please review the manager remarks below and update the required KPIs.

                    </div>


                    @if (!empty($userAppraisal->manager_remarks))
                        <div class="border rounded p-3 bg-light">

                            {{ $userAppraisal->manager_remarks }}

                        </div>
                    @else
                        <div class="text-muted">

                            No manager remarks provided.

                        </div>
                    @endif

                </div>

            </div>

        @endif


        {{-- ========================================================= --}}
        {{-- DRAFT / RE-SUBMISSION MESSAGE --}}
        {{-- ========================================================= --}}

        @if (in_array($userAppraisal->status, ['Draft', 'Manager Rejected']) &&
                auth()->user()->hasRole('employee') &&
                $userAppraisal->user_id == auth()->id())

            @if ($allKpisSubmitted)
                <div class="card shadow-sm mb-3">

                    <div class="card-header">

                        <strong>
                            Final Submission
                        </strong>

                    </div>

                    <div class="card-body">

                        <div class="alert alert-info mb-3">

                            <i class="fa fa-info-circle me-1"></i>

                            <strong>
                                All KPIs have been submitted.
                            </strong>

                            Please enter your final remarks and submit the appraisal for approval.

                        </div>


                        {{-- FINAL REMARKS FORM --}}
                        <form method="POST"
                            action="{{ route('user-appraisal-kpis.submit-for-approval', $userAppraisal->id) }}">

                            @csrf

                            <div class="mb-3">

                                <label class="form-label">

                                    Employee Remarks

                                    <span class="text-danger">
                                        *
                                    </span>

                                </label>

                                <textarea name="user_remarks" class="form-control" rows="4" maxlength="5000"
                                    placeholder="Enter your final remarks..." required>{{ old('user_remarks', $userAppraisal->user_remarks) }}</textarea>

                                <div class="form-text">

                                    Please enter your final remarks before submitting the appraisal.

                                </div>

                            </div>


                            <button type="submit" class="btn btn-success">

                                <i class="fa fa-paper-plane me-1"></i>

                                Submit All KPIs

                            </button>

                        </form>

                    </div>

                </div>
            @else
                <div class="alert alert-warning mb-3">

                    <i class="fa fa-exclamation-circle me-1"></i>

                    <strong>
                        Action Required:
                    </strong>

                    Please submit all KPIs before final submission.

                </div>
            @endif

        @endif


        {{-- ========================================================= --}}
        {{-- MANAGER REVIEW MESSAGE --}}
        {{-- ========================================================= --}}

        @if (auth()->user()->hasRole(['manager', 'admin']) && in_array($userAppraisal->status, ['Submitted', 'Manager Review']))

            <div class="card shadow-sm mb-3">

                <div class="card-header">

                    <strong>
                        Manager Review
                    </strong>

                </div>

                <div class="card-body">

                    @if ($allKpisReviewed)
                        <div class="alert alert-success mb-3">

                            <i class="fa fa-check-circle me-1"></i>

                            <strong>
                                All KPIs have been reviewed.
                            </strong>

                            The appraisal is ready for manager approval.

                        </div>
                    @else
                        <div class="alert alert-warning mb-3">

                            <i class="fa fa-info-circle me-1"></i>

                            <strong>
                                Review Required:
                            </strong>

                            All KPIs must be reviewed before manager approval.

                        </div>
                    @endif


                    {{-- EMPLOYEE FINAL REMARKS FOR MANAGER --}}
                    @if (!empty($userAppraisal->user_remarks))
                        <div class="mt-3">

                            <label class="form-label fw-bold">

                                Employee Remarks

                            </label>

                            <div class="border rounded p-3 bg-light">

                                {{ $userAppraisal->user_remarks }}

                            </div>

                        </div>
                    @endif

                </div>

            </div>

        @endif


        {{-- ========================================================= --}}
        {{-- KPI TABLE --}}
        {{-- ========================================================= --}}

        <div class="card shadow-sm">

            <div class="card-header d-flex justify-content-between align-items-center">

                <strong>
                    All KPIs
                </strong>

                <span class="badge bg-primary">

                    {{ $kpis->count() }} KPI

                </span>

            </div>


            <div class="card-body p-0">

                @if ($kpis->count())

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle mb-0">

                            <thead class="table-light">

                                <tr>

                                    <th width="50">
                                        #
                                    </th>

                                    <th>
                                        KPI
                                    </th>

                                    <th>
                                        Team
                                    </th>

                                    <th>
                                        Target
                                    </th>

                                    <th>
                                        Actual
                                    </th>

                                    <th>
                                        Achievement %
                                    </th>

                                    <th>
                                        Self Rating
                                    </th>

                                    <th>
                                        Manager Rating
                                    </th>

                                    <th>
                                        User Remarks
                                    </th>

                                    <th>
                                        Manager Remarks
                                    </th>

                                    <th>
                                        Status
                                    </th>

                                    <th width="80">
                                        Action
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @foreach ($kpis as $index => $kpi)
                                    <tr>

                                        {{-- NUMBER --}}
                                        <td>
                                            {{ $index + 1 }}
                                        </td>


                                        {{-- KPI --}}
                                        <td>

                                            <strong>
                                                {{ $kpi->kpiTemplate->name ?? '-' }}
                                            </strong>

                                            @if ($kpi->kpiTemplate->description)
                                                <div class="text-muted small">

                                                    {{ $kpi->kpiTemplate->description }}

                                                </div>
                                            @endif

                                        </td>


                                        {{-- TEAM --}}
                                        <td>

                                            {{ $kpi->kpiTemplate->team->team_name ?? '-' }}

                                        </td>


                                        {{-- TARGET --}}
                                        <td>

                                            {{ $kpi->target ?? '-' }}

                                        </td>


                                        {{-- ACTUAL --}}
                                        <td>

                                            {{ $kpi->actual ?? '-' }}

                                        </td>


                                        {{-- ACHIEVEMENT --}}
                                        <td>

                                            @if ($kpi->achievement_percentage !== null)
                                                {{ $kpi->achievement_percentage }}%
                                            @else
                                                -
                                            @endif

                                        </td>


                                        {{-- SELF RATING --}}
                                        <td>

                                            @if ($kpi->selfRating)
                                                <span class="badge bg-info text-dark">

                                                    {{ $kpi->selfRating->rating_value }}

                                                    -

                                                    {{ $kpi->selfRating->rating_name }}

                                                </span>
                                            @else
                                                -
                                            @endif

                                        </td>


                                        {{-- MANAGER RATING --}}
                                        <td>

                                            @if ($kpi->managerRating)
                                                <span class="badge bg-success">

                                                    {{ $kpi->managerRating->rating_value }}

                                                    -

                                                    {{ $kpi->managerRating->rating_name }}

                                                </span>
                                            @else
                                                -
                                            @endif

                                        </td>


                                        {{-- ================================================= --}}
                                        {{-- USER REMARKS --}}
                                        {{-- ================================================= --}}
                                        <td>

                                            @if (!empty($userAppraisal->user_remarks))
                                                <div class="small">

                                                    {{ $userAppraisal->user_remarks }}

                                                </div>
                                            @else
                                                <span class="text-muted">
                                                    -
                                                </span>
                                            @endif

                                        </td>


                                        {{-- ================================================= --}}
                                        {{-- MANAGER REMARKS --}}
                                        {{-- ================================================= --}}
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


                                        {{-- STATUS --}}
                                        <td>

                                            @if ($kpi->status === 'Pending')
                                                <span class="badge bg-secondary">
                                                    Pending
                                                </span>
                                            @elseif ($kpi->status === 'Submitted')
                                                <span class="badge bg-primary">
                                                    Submitted
                                                </span>
                                            @elseif ($kpi->status === 'Reviewed')
                                                <span class="badge bg-warning text-dark">
                                                    Reviewed
                                                </span>
                                            @elseif ($kpi->status === 'Approved')
                                                <span class="badge bg-success">
                                                    Approved
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    {{ $kpi->status ?? '-' }}
                                                </span>
                                            @endif

                                        </td>


                                        {{-- ACTION --}}
                                        <td>

                                            <a href="{{ route('user-appraisal-kpis.edit', $kpi->id) }}"
                                                class="btn btn-sm btn-outline-primary" title="Review KPI">

                                                <i class="fa fa-eye"></i>

                                            </a>

                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>
                @else
                    <div class="p-4 text-center text-muted">

                        <i class="fa fa-info-circle me-1"></i>

                        No KPI assigned.

                    </div>

                @endif

            </div>


            {{-- ========================================================= --}}
            {{-- APPRAISAL FOOTER --}}
            {{-- ========================================================= --}}

            @if ($kpis->count())

                <div class="card-footer">

                    <div class="mb-2">

                        <strong>
                            Appraisal Status:
                        </strong>


                        @if ($userAppraisal->status === 'Draft')
                            <span class="badge bg-secondary">
                                Draft
                            </span>
                        @elseif ($userAppraisal->status === 'Submitted')
                            <span class="badge bg-primary">
                                Submitted
                            </span>
                        @elseif ($userAppraisal->status === 'Manager Review')
                            <span class="badge bg-warning text-dark">
                                Manager Review
                            </span>
                        @elseif ($userAppraisal->status === 'Manager Approved')
                            <span class="badge bg-success">
                                Manager Approved
                            </span>
                        @elseif ($userAppraisal->status === 'Manager Rejected')
                            <span class="badge bg-danger">
                                Manager Rejected
                            </span>
                        @elseif ($userAppraisal->status === 'Completed')
                            <span class="badge bg-success">
                                Completed
                            </span>
                        @else
                            <span class="badge bg-secondary">
                                {{ $userAppraisal->status }}
                            </span>
                        @endif

                    </div>


                    {{-- ===================================================== --}}
                    {{-- MANAGER APPROVE BUTTON --}}
                    {{-- ===================================================== --}}

                    @if (auth()->user()->hasRole(['manager', 'admin']) &&
                            in_array($userAppraisal->status, ['Submitted', 'Manager Review']) &&
                            $allKpisReviewed)
                        <form method="POST" action="{{ route('manager-appraisals.approve', $userAppraisal->id) }}"
                            class="d-inline">

                            @csrf

                            <div class="mb-3">

                                <label class="form-label fw-bold">

                                    Manager Remarks

                                    <span class="text-danger">
                                        *
                                    </span>

                                </label>

                                <textarea name="manager_remarks" class="form-control" rows="3" maxlength="5000"
                                    placeholder="Enter remarks for approving this appraisal..." required></textarea>

                            </div>


                            <button type="submit" class="btn btn-success"
                                onclick="return confirm('Approve this complete appraisal?')">

                                <i class="fa fa-check me-1"></i>

                                Approve All KPIs

                            </button>

                        </form>


                        {{-- ================================================= --}}
                        {{-- MANAGER REJECT --}}
                        {{-- ================================================= --}}

                        <form method="POST" action="{{ route('manager-appraisals.reject', $userAppraisal->id) }}"
                            class="d-inline ms-2">

                            @csrf

                            <div class="mb-3">

                                <label class="form-label fw-bold">

                                    Rejection Remarks

                                    <span class="text-danger">
                                        *
                                    </span>

                                </label>

                                <textarea name="manager_remarks" class="form-control" rows="3" maxlength="5000"
                                    placeholder="Enter reason for rejecting this appraisal..." required></textarea>

                            </div>


                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Reject this appraisal?')">

                                <i class="fa fa-times me-1"></i>

                                Reject Appraisal

                            </button>

                        </form>
                    @endif


                    {{-- ===================================================== --}}
                    {{-- MANAGER REVIEW PENDING --}}
                    {{-- ===================================================== --}}

                    @if (auth()->user()->hasRole(['manager', 'admin']) &&
                            in_array($userAppraisal->status, ['Submitted', 'Manager Review']) &&
                            !$allKpisReviewed)
                        <div class="text-danger mt-2">

                            <i class="fa fa-exclamation-circle me-1"></i>

                            All KPIs must be reviewed before manager approval.

                        </div>
                    @endif


                    {{-- ===================================================== --}}
                    {{-- ALREADY APPROVED --}}
                    {{-- ===================================================== --}}

                    @if ($userAppraisal->status === 'Manager Approved')

                        <div class="mt-2">

                            <span class="badge bg-success">

                                <i class="fa fa-check-circle me-1"></i>

                                Manager Approved

                            </span>


                            @if (!empty($userAppraisal->manager_remarks))
                                <div class="mt-3">

                                    <label class="form-label fw-bold">

                                        Manager Remarks

                                    </label>

                                    <div class="border rounded p-3 bg-light">

                                        {{ $userAppraisal->manager_remarks }}

                                    </div>

                                </div>
                            @endif

                        </div>

                    @endif


                    {{-- ===================================================== --}}
                    {{-- REJECTED --}}
                    {{-- ===================================================== --}}

                    @if ($userAppraisal->status === 'Manager Rejected')

                        <div class="mt-2">

                            <span class="badge bg-danger">

                                <i class="fa fa-times-circle me-1"></i>

                                Manager Rejected

                            </span>


                            @if (!empty($userAppraisal->manager_remarks))
                                <div class="mt-3">

                                    <label class="form-label fw-bold">

                                        Manager Remarks

                                    </label>

                                    <div class="border rounded p-3 bg-light">

                                        {{ $userAppraisal->manager_remarks }}

                                    </div>

                                </div>
                            @endif

                        </div>

                    @endif

                </div>

            @endif

        </div>

    </div>


@endsection
