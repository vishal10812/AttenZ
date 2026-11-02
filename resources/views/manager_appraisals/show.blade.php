@extends('layouts.app')

@section('title', 'Manager KPI Approval')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- SUCCESS --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- ERROR --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>

                <h4 class="mb-1">
                    Manager KPI Approval
                </h4>

                <div class="text-muted small">
                    Review employee KPIs
                </div>

            </div>


            <a href="{{ route('hr-appraisals.index') }}" class="btn btn-outline-secondary">

                <i class="fa fa-arrow-left me-1"></i>

                Back

            </a>

        </div>


        {{-- EMPLOYEE DETAILS --}}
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


        {{-- =========================================================
             HR REJECTION MESSAGE
        ========================================================== --}}
        @if ($userAppraisal->status === 'HR Rejected')
            <div class="alert alert-danger shadow-sm mb-3">

                <div class="d-flex align-items-start">

                    <i class="fa fa-times-circle me-2 mt-1"></i>

                    <div>

                        <strong>
                            HR Rejected
                        </strong>

                        <div class="mt-2">

                            <strong>
                                HR Remarks:
                            </strong>

                            {{ $userAppraisal->hr_remarks ?? 'No HR remarks provided.' }}

                        </div>

                    </div>

                </div>

            </div>
        @endif


        {{-- KPI TABLE --}}
        <div class="card shadow-sm">

            <div class="card-header d-flex justify-content-between align-items-center">

                <strong>
                    All KPIs
                </strong>

                <span class="badge bg-primary">
                    {{ $kpis->count() }}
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
                                        Status
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @foreach ($kpis as $index => $kpi)
                                    <tr>

                                        <td>
                                            {{ $index + 1 }}
                                        </td>


                                        <td>

                                            <strong>
                                                {{ $kpi->kpiTemplate->name ?? '-' }}
                                            </strong>

                                            @if ($kpi->kpiTemplate && $kpi->kpiTemplate->description)
                                                <div class="small text-muted">

                                                    {{ $kpi->kpiTemplate->description }}

                                                </div>
                                            @endif

                                        </td>


                                        <td>

                                            {{ $kpi->kpiTemplate->team->team_name ?? '-' }}

                                        </td>


                                        <td>
                                            {{ $kpi->target ?? '-' }}
                                        </td>


                                        <td>
                                            {{ $kpi->actual ?? '-' }}
                                        </td>


                                        <td>

                                            @if ($kpi->achievement_percentage !== null)
                                                {{ $kpi->achievement_percentage }}%
                                            @else
                                                -
                                            @endif

                                        </td>


                                        <td>

                                            @if ($kpi->selfRating)
                                                {{ $kpi->selfRating->rating_value }}

                                                -

                                                {{ $kpi->selfRating->rating_name }}
                                            @else
                                                -
                                            @endif

                                        </td>


                                        <td>

                                            @if ($kpi->managerRating)
                                                {{ $kpi->managerRating->rating_value }}

                                                -

                                                {{ $kpi->managerRating->rating_name }}
                                            @else
                                                -
                                            @endif

                                        </td>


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
                                            @elseif ($kpi->status === 'Rejected')
                                                <span class="badge bg-danger">
                                                    Rejected
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    {{ $kpi->status ?? '-' }}
                                                </span>
                                            @endif

                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>


                    {{-- APPROVAL ACTIONS --}}
                    <div class="p-3 border-top">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>

                                <strong>
                                    Appraisal Status:
                                </strong>

                                @if ($userAppraisal->status === 'Submitted')
                                    <span class="badge bg-primary">
                                        Submitted
                                    </span>
                                @elseif ($userAppraisal->status === 'Manager Review')
                                    <span class="badge bg-warning text-dark">
                                        Manager Review
                                    </span>
                                @elseif ($userAppraisal->status === 'Manager Approved')
                                    <span class="badge bg-success">
                                        Approved
                                    </span>
                                @elseif ($userAppraisal->status === 'Rejected')
                                    <span class="badge bg-danger">
                                        Rejected
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ $userAppraisal->status ?? '-' }}
                                    </span>
                                @endif

                            </div>


                            {{-- APPROVE / REJECT --}}
                            @if ($userAppraisal->status === 'Submitted' || $userAppraisal->status === 'Manager Review')
                                <div class="d-flex gap-2">


                                    {{-- APPROVE ALL --}}
                                    <form method="POST"
                                        action="{{ route('user-appraisal-kpis.approve', $userAppraisal->id) }}"
                                        onsubmit="return confirm('Are you sure you want to approve all KPIs?');">

                                        @csrf

                                        <button type="submit" class="btn btn-success">

                                            <i class="fa fa-check-circle me-1"></i>

                                            Approve All KPIs

                                        </button>

                                    </form>


                                    {{-- REJECT ALL --}}
                                    <form method="POST"
                                        action="{{ route('user-appraisal-kpis.reject', $userAppraisal->id) }}"
                                        onsubmit="return confirm('Are you sure you want to reject this appraisal?');">

                                        @csrf

                                        <button type="submit" class="btn btn-danger">

                                            <i class="fa fa-times-circle me-1"></i>

                                            Reject All

                                        </button>

                                    </form>

                                </div>
                            @elseif ($userAppraisal->status === 'Approved')
                                <span class="badge bg-success fs-6 px-3 py-2">

                                    <i class="fa fa-check-circle me-1"></i>

                                    All KPIs Approved

                                </span>
                            @elseif ($userAppraisal->status === 'Rejected')
                                <span class="badge bg-danger fs-6 px-3 py-2">

                                    <i class="fa fa-times-circle me-1"></i>

                                    Appraisal Rejected

                                </span>
                            @endif


                            {{-- =========================================================
                                 RESUBMIT TO HR
                            ========================================================== --}}
                            @if (
                                $userAppraisal->status === 'HR Rejected' &&
                                    auth()->user()->hasRole(['manager', 'admin']))
                                <div class="mt-3 p-3 border rounded bg-light">

                                    <h6 class="mb-3">

                                        <i class="fa fa-paper-plane me-1"></i>

                                        Resubmit to HR

                                    </h6>


                                    <form method="POST"
                                        action="{{ route('manager-appraisals.resubmit-to-hr', $userAppraisal->id) }}">

                                        @csrf

                                        <div class="mb-3">

                                            <label class="form-label">

                                                Manager Remarks

                                                <span class="text-danger">
                                                    *
                                                </span>

                                            </label>

                                            <textarea name="manager_remarks" class="form-control" rows="4" maxlength="5000" required
                                                placeholder="Enter manager remarks before resubmitting to HR...">{{ $userAppraisal->manager_remarks }}</textarea>

                                        </div>


                                        <button type="submit" class="btn btn-primary"
                                            onclick="return confirm('Are you sure you want to resubmit this appraisal to HR?');">

                                            <i class="fa fa-paper-plane me-1"></i>

                                            Resubmit to HR

                                        </button>

                                    </form>

                                </div>
                            @endif

                        </div>

                    </div>
                @else
                    <div class="p-4 text-center text-muted">

                        <i class="fa fa-info-circle me-1"></i>

                        No KPI found for this appraisal.

                    </div>

                @endif

            </div>

        </div>

    </div>

@endsection
