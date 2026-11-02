@extends('layouts.app')

@section('title', 'KPI Appraisal')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>
            </div>
        @endif


        {{-- ERROR MESSAGE --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">

                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- PAGE HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-1">
                    KPI Appraisal
                </h4>

                <div class="text-muted small">
                    KPI {{ $currentIndex + 1 }} of {{ $kpis->count() }}
                </div>
            </div>

            @if (auth()->user()->hasRole('manager'))
                {{-- MANAGER --}}
                <a href="{{ route('manager-appraisals.index') }}" class="btn btn-outline-secondary">

                    <i class="fa fa-arrow-left me-1"></i>

                    Back

                </a>
            @elseif (auth()->user()->hasRole(['admin', 'hr']))
                {{-- ADMIN / HR --}}
                <a href="{{ url('hr-appraisals') }}" class="btn btn-outline-secondary">

                    <i class="fa fa-arrow-left me-1"></i>

                    Back

                </a>
            @else
                {{-- EMPLOYEE / OTHER ROLES --}}
                <a href="{{ route('user-appraisals.index') }}" class="btn btn-outline-secondary">

                    <i class="fa fa-arrow-left me-1"></i>

                    Back

                </a>
            @endif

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
                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Employee
                        </label>

                        <input type="text" class="form-control"
                            value="{{ $userAppraisalKpi->userAppraisal->user->name ?? '-' }}" readonly>

                    </div>


                    {{-- MANAGER --}}
                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Manager
                        </label>

                        <input type="text" class="form-control"
                            value="{{ $userAppraisalKpi->userAppraisal->manager->name ?? '-' }}" readonly>

                    </div>


                    {{-- APPRAISAL CYCLE --}}
                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Appraisal Cycle
                        </label>

                        <input type="text" class="form-control"
                            value="{{ $userAppraisalKpi->userAppraisal->appraisalCycle->name ?? '-' }}" readonly>

                    </div>

                </div>

            </div>

        </div>


        {{-- KPI DETAILS --}}
        <div class="card shadow-sm mb-3">

            <div class="card-header d-flex justify-content-between align-items-center">

                <strong>
                    KPI Details
                </strong>

                <span class="badge bg-primary">

                    KPI {{ $currentIndex + 1 }} / {{ $kpis->count() }}

                </span>

            </div>


            <div class="card-body">

                <form method="POST" action="{{ route('user-appraisal-kpis.update', $userAppraisalKpi->id) }}">

                    @csrf

                    @method('PUT')


                    @php

                        /*
                        |--------------------------------------------------------------------------
                        | ROLE CHECK
                        |--------------------------------------------------------------------------
                        */

                        $canManageKpi = auth()
                            ->user()
                            ->hasRole(['admin', 'hr', 'manager']);

                        $isEmployee = auth()->user()->hasRole('employee');

                        /*
                        |--------------------------------------------------------------------------
                        | EMPLOYEE KPI LOCK
                        |--------------------------------------------------------------------------
                        |
                        | Employee can edit KPI while appraisal is in progress.
                        |
                        | KPI becomes locked only after:
                        |
                        | Manager Approved
                        | HR Approved
                        |
                        | Remarks + Previous + Next remain available.
                        |
                        */

                        $employeeKpiLocked =
                            $isEmployee &&
                            in_array($userAppraisalKpi->userAppraisal->status, ['Manager Approved', 'HR Approved']);

                    @endphp


                    <div class="row">

                        {{-- KPI NAME --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                KPI
                            </label>

                            <input type="text" class="form-control"
                                value="{{ $userAppraisalKpi->kpiTemplate->name ?? '-' }}" readonly>

                        </div>


                        {{-- TEAM --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Team
                            </label>

                            <input type="text" class="form-control"
                                value="{{ $userAppraisalKpi->kpiTemplate->team->team_name ?? '-' }}" readonly>

                        </div>


                        {{-- TARGET --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Target
                            </label>

                            @if ($canManageKpi)
                                {{-- ADMIN / HR / MANAGER --}}
                                <input type="number" step="any" name="target"
                                    class="form-control @error('target') is-invalid @enderror"
                                    value="{{ old('target', $userAppraisalKpi->target) }}">
                            @else
                                {{-- EMPLOYEE --}}
                                <input type="number" step="any" class="form-control"
                                    value="{{ $userAppraisalKpi->target }}" readonly>
                            @endif

                            @error('target')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- ACTUAL --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Actual
                            </label>

                            <input type="number" step="any" name="actual"
                                class="form-control @error('actual') is-invalid @enderror"
                                value="{{ old('actual', $userAppraisalKpi->actual) }}"
                                @if ($employeeKpiLocked) readonly @endif>

                            @error('actual')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- ACHIEVEMENT --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Achievement %
                            </label>

                            <input type="number" step="any" name="achievement_percentage"
                                class="form-control @error('achievement_percentage') is-invalid @enderror"
                                value="{{ old('achievement_percentage', $userAppraisalKpi->achievement_percentage) }}"
                                @if ($employeeKpiLocked) readonly @endif>

                            @error('achievement_percentage')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- SELF RATING --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Self Rating
                            </label>

                            @if ($employeeKpiLocked)

                                {{-- LOCKED EMPLOYEE KPI --}}
                                <input type="text" class="form-control"
                                    value="{{ $userAppraisalKpi->selfRating
                                        ? $userAppraisalKpi->selfRating->rating_value . ' - ' . $userAppraisalKpi->selfRating->rating_name
                                        : '-' }}"
                                    readonly>
                            @else
                                <select name="self_rating_id"
                                    class="form-select @error('self_rating_id') is-invalid @enderror">

                                    <option value="">
                                        Select Self Rating
                                    </option>

                                    @foreach ($ratings as $rating)
                                        <option value="{{ $rating->id }}"
                                            {{ old('self_rating_id', $userAppraisalKpi->self_rating_id) == $rating->id ? 'selected' : '' }}>

                                            {{ $rating->rating_value }}
                                            -
                                            {{ $rating->rating_name }}

                                        </option>
                                    @endforeach

                                </select>

                            @endif

                            @error('self_rating_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- MANAGER RATING --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Manager Rating
                            </label>

                            @if ($canManageKpi)

                                {{-- ADMIN / HR / MANAGER --}}
                                <select name="manager_rating_id"
                                    class="form-select @error('manager_rating_id') is-invalid @enderror">

                                    <option value="">
                                        Select Manager Rating
                                    </option>

                                    @foreach ($ratings as $rating)
                                        <option value="{{ $rating->id }}"
                                            {{ old('manager_rating_id', $userAppraisalKpi->manager_rating_id) == $rating->id ? 'selected' : '' }}>

                                            {{ $rating->rating_value }}
                                            -
                                            {{ $rating->rating_name }}

                                        </option>
                                    @endforeach

                                </select>
                            @else
                                {{-- EMPLOYEE --}}
                                <input type="text" class="form-control"
                                    value="{{ $userAppraisalKpi->managerRating
                                        ? $userAppraisalKpi->managerRating->rating_value . ' - ' . $userAppraisalKpi->managerRating->rating_name
                                        : '-' }}"
                                    readonly>

                            @endif

                            @error('manager_rating_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- STATUS --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Status
                            </label>


                            @if ($canManageKpi)
                                {{-- ADMIN / HR / MANAGER --}}
                                <select name="status" class="form-select @error('status') is-invalid @enderror">

                                    <option value="Pending"
                                        {{ old('status', $userAppraisalKpi->status) == 'Pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="Submitted"
                                        {{ old('status', $userAppraisalKpi->status) == 'Submitted' ? 'selected' : '' }}>
                                        Submitted
                                    </option>

                                    <option value="Reviewed"
                                        {{ old('status', $userAppraisalKpi->status) == 'Reviewed' ? 'selected' : '' }}>
                                        Reviewed
                                    </option>

                                    <option value="Approved"
                                        {{ old('status', $userAppraisalKpi->status) == 'Approved' ? 'selected' : '' }}>
                                        Approved
                                    </option>

                                </select>
                            @elseif ($isEmployee && !$employeeKpiLocked)
                                {{-- EMPLOYEE CAN EDIT UNTIL MANAGER / HR APPROVAL --}}
                                <select name="status" class="form-select @error('status') is-invalid @enderror">

                                    <option value="Pending"
                                        {{ old('status', $userAppraisalKpi->status) == 'Pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="Submitted"
                                        {{ old('status', $userAppraisalKpi->status) == 'Submitted' ? 'selected' : '' }}>
                                        Submitted
                                    </option>

                                    <option value="Reviewed"
                                        {{ old('status', $userAppraisalKpi->status) == 'Reviewed' ? 'selected' : '' }}>
                                        Reviewed
                                    </option>

                                </select>
                            @else
                                {{-- MANAGER / HR APPROVED --}}
                                <input type="text" class="form-control"
                                    value="{{ $userAppraisalKpi->status ?: 'Pending' }}" readonly>
                            @endif


                            @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- REMARK TYPE --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Remark Type
                            </label>

                            <select name="remark_type" class="form-select @error('remark_type') is-invalid @enderror">

                                <option value="General"
                                    {{ old('remark_type', 'General') == 'General' ? 'selected' : '' }}>
                                    General
                                </option>

                                <option value="Achievement" {{ old('remark_type') == 'Achievement' ? 'selected' : '' }}>
                                    Achievement
                                </option>

                                <option value="Improvement" {{ old('remark_type') == 'Improvement' ? 'selected' : '' }}>
                                    Improvement
                                </option>

                                <option value="Feedback" {{ old('remark_type') == 'Feedback' ? 'selected' : '' }}>
                                    Feedback
                                </option>

                            </select>

                            @error('remark_type')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- REMARKS --}}
                        <div class="col-12 mb-3">

                            <label class="form-label">
                                Remarks
                            </label>

                            <textarea name="remarks" rows="4" class="form-control @error('remarks') is-invalid @enderror"
                                placeholder="Enter remarks...">{{ old('remarks') }}</textarea>

                            @error('remarks')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- EMPLOYEE LOCK MESSAGE --}}
                    @if ($employeeKpiLocked)
                        <div class="alert alert-warning mt-2 mb-3">

                            <i class="fa fa-lock me-1"></i>

                            <strong>KPI Locked:</strong>

                            This KPI has been
                            {{ strtolower($userAppraisalKpi->userAppraisal->status) }}.

                            You cannot change KPI details.
                            You can only add remarks or navigate to another KPI.

                        </div>
                    @endif


                    {{-- REMARKS HISTORY --}}
                    @if ($remarks->count())

                        <div class="mt-4">

                            <h6 class="mb-3">

                                <strong>
                                    Remarks History
                                </strong>

                            </h6>

                            <div class="table-responsive">

                                <table class="table table-bordered table-hover align-middle">

                                    <thead class="table-light">

                                        <tr>

                                            <th>
                                                Remark By
                                            </th>

                                            <th>
                                                Remark Type
                                            </th>

                                            <th>
                                                Remarks
                                            </th>

                                            <th>
                                                Date / Time & Created By
                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach ($remarks as $history)
                                            <tr>

                                                {{-- REMARK BY --}}
                                                <td>
                                                    {{ $history->remarks_by ?? '-' }}
                                                </td>


                                                {{-- REMARK TYPE --}}
                                                <td>

                                                    @if ($history->remark_type == 'Achievement')
                                                        <span class="badge bg-success">
                                                            Achievement
                                                        </span>
                                                    @elseif ($history->remark_type == 'Improvement')
                                                        <span class="badge bg-warning text-dark">
                                                            Improvement
                                                        </span>
                                                    @elseif ($history->remark_type == 'Feedback')
                                                        <span class="badge bg-info text-dark">
                                                            Feedback
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">
                                                            General
                                                        </span>
                                                    @endif

                                                </td>


                                                {{-- REMARKS --}}
                                                <td>
                                                    {{ $history->remarks ?? '-' }}
                                                </td>


                                                {{-- DATE / TIME & CREATED BY --}}
                                                <td>

                                                    <div>
                                                        {{ $history->created_at ? $history->created_at->format('d M Y, h:i A') : '-' }}
                                                    </div>

                                                    <div class="text-muted small">

                                                        By:

                                                        {{ $history->createdByUser->name ?? '-' }}

                                                    </div>

                                                </td>

                                            </tr>
                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                        </div>
                    @else
                        <div class="alert alert-light border mt-3 mb-0">

                            No remarks history available.

                        </div>

                    @endif


                    {{-- BUTTONS --}}
                    <div class="d-flex justify-content-between align-items-center mt-4">


                        {{-- PREVIOUS KPI --}}
                        <div>

                            @if ($previousKpi)

                                {{-- PREVIOUS IS ALWAYS ENABLED --}}
                                <button type="submit" name="navigation" value="previous" class="btn btn-secondary">

                                    <i class="fa fa-arrow-left me-1"></i>

                                    Previous KPI

                                </button>
                            @else
                                @if ($canManageKpi)
                                    {{-- ADMIN / HR / MANAGER --}}
                                    <a href="{{ url('hr-appraisals') }}" class="btn btn-secondary">

                                        <i class="fa fa-arrow-left me-1"></i>

                                        Back

                                    </a>
                                @else
                                    {{-- EMPLOYEE / OTHER ROLES --}}
                                    <a href="{{ route('user-appraisals.index') }}" class="btn btn-secondary">

                                        <i class="fa fa-arrow-left me-1"></i>

                                        Back

                                    </a>
                                @endif

                            @endif

                        </div>


                        {{-- NEXT / FINISH --}}
                        <div>

                            @if ($nextKpi)
                                {{-- NEXT IS ALWAYS ENABLED --}}
                                <button type="submit" name="navigation" value="next" class="btn btn-primary">

                                    Save & Next KPI

                                    <i class="fa fa-arrow-right ms-1"></i>

                                </button>
                            @else
                                <button type="submit" name="navigation" value="finish" class="btn btn-success">

                                    <i class="fa fa-save me-1"></i>

                                    Save & Finish

                                </button>
                            @endif

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
