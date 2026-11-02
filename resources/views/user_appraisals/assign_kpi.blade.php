@extends('layouts.app')

@section('title', 'Assign KPI')

@section('content')

    @php
        $isAppraisalApproved = $userAppraisal->status === 'Manager Approved';
    @endphp


    <div class="container-fluid px-2 px-md-3 py-3">

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="mb-1">Assign KPI</h5>
                <small class="text-muted">
                    Assign KPI to employee appraisal
                </small>
            </div>

            <a href="{{ route('user-appraisals.index') }}" class="btn btn-sm btn-secondary">
                <i class="fa fa-arrow-left"></i>
                Back
            </a>
        </div>

        {{-- APPRAISAL DETAILS --}}
        <div class="card mb-3">
            <div class="card-body">

                <div class="row">

                    <div class="col-md-3 mb-2">
                        <strong>Employee</strong>
                        <div>
                            {{ $userAppraisal->user->name ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-3 mb-2">
                        <strong>Email</strong>
                        <div>
                            {{ $userAppraisal->user->email ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-3 mb-2">
                        <strong>Manager</strong>
                        <div>
                            {{ $userAppraisal->manager->name ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-3 mb-2">
                        <strong>Appraisal Cycle</strong>
                        <div>
                            {{ $userAppraisal->appraisalCycle->name ?? '-' }}
                        </div>
                    </div>

                </div>

            </div>
        </div>

        {{-- KPI LIST --}}
        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>KPI Templates</strong>

                <div class="d-flex gap-2">

                    @if (!$isAppraisalApproved)
                        {{-- CREATE NEW KPI --}}
                        <a href="{{ route('kpi-templates.create') }}" class="btn btn-sm btn-success">
                            <i class="fa fa-plus me-1"></i>
                            Create KPI
                        </a>

                        {{-- SELECT ALL --}}
                        <button type="button" class="btn btn-sm btn-outline-primary" id="selectAllBtn">
                            Select All
                        </button>

                        {{-- DESELECT ALL --}}
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAllBtn">
                            Deselect All
                        </button>
                    @else
                        <span class="badge bg-success p-2">
                            <i class="fa fa-lock me-1"></i>
                            Manager Approved
                        </span>
                    @endif

                </div>
            </div>
            {{-- KPI FILTER --}}
            @if ($kpiTemplates->count())

                @php
                    /*
                |------------------------------------------------------------------
                | Employee Team
                |------------------------------------------------------------------
                */
                    $employeeTeamId = $userAppraisal->user->team_id ?? null;

                    /*
                |------------------------------------------------------------------
                | Get All Teams From KPI Templates
                |------------------------------------------------------------------
                */
                    $teams = $kpiTemplates->pluck('team')->filter()->unique('id')->sortBy('team_name');
                @endphp

                <div class="card-body border-bottom">

                    <div class="row align-items-end">

                        {{-- TEAM FILTER --}}
                        <div class="col-md-4 mb-2">

                            <label for="teamFilter" class="form-label">
                                Filter by Team
                            </label>

                            <select id="teamFilter" class="form-select">

                                <option value="">
                                    All Teams
                                </option>

                                @foreach ($teams as $team)
                                    <option value="{{ $team->id }}"
                                        {{ $employeeTeamId == $team->id ? 'selected' : '' }}>
                                        {{ $team->team_name }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                        {{-- KPI SEARCH --}}
                        <div class="col-md-4 mb-2">

                            <label for="kpiSearch" class="form-label">
                                Search KPI
                            </label>

                            <input type="text" id="kpiSearch" class="form-control" placeholder="Search KPI name...">

                        </div>

                        {{-- KPI COUNT --}}
                        <div class="col-md-4 mb-2">

                            <div class="mt-2">

                                <span class="text-muted">
                                    Showing
                                </span>

                                <strong id="kpiCount">
                                    @if ($employeeTeamId)
                                        {{ $kpiTemplates->filter(function ($kpi) use ($employeeTeamId) {
                                                return $kpi->team_id == $employeeTeamId;
                                            })->count() }}
                                    @else
                                        {{ $kpiTemplates->count() }}
                                    @endif
                                </strong>

                                <span class="text-muted">
                                    KPI(s)
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            @endif

            <div class="card-body p-0">

                @if ($kpiTemplates->count())

                    <form method="POST" action="{{ route('user-appraisals.assign-kpi.store', $userAppraisal->id) }}">

                        @csrf

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover mb-0">

                                <thead class="table-light">
                                    <tr>
                                        <th width="50">#</th>
                                        <th width="60">Select</th>
                                        <th>KPI Name</th>
                                        <th>Team</th>
                                        <th>Target</th>
                                        <th>Weightage</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach ($kpiTemplates as $index => $kpi)
                                        @php
                                            $isAssigned = in_array($kpi->id, $assignedKpiIds);
                                        @endphp

                                        <tr class="kpi-row" data-team="{{ $kpi->team_id }}"
                                            data-name="{{ strtolower($kpi->name) }}">

                                            <td>
                                                {{ $index + 1 }}
                                            </td>

                                            <td class="text-center">

                                                <input type="checkbox" name="kpi_template_ids[]"
                                                    value="{{ $kpi->id }}" class="kpi-checkbox"
                                                    {{ $isAssigned ? 'checked' : '' }}
                                                    {{ $isAppraisalApproved ? 'disabled' : '' }}>

                                            </td>

                                            <td>
                                                <strong>
                                                    {{ $kpi->name }}
                                                </strong>
                                            </td>

                                            <td>
                                                {{ $kpi->team->team_name ?? 'No Team' }}
                                            </td>

                                            <td>
                                                {{ $kpi->target ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $kpi->weightage ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $kpi->description ?? '-' }}
                                            </td>

                                            <td>

                                                @if ($isAssigned)
                                                    <span class="badge bg-success">
                                                        Assigned
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        Not Assigned
                                                    </span>
                                                @endif

                                            </td>

                                        </tr>
                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                        <div class="p-3 border-top">

                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-tasks"></i>
                                Assign Selected KPI
                            </button>

                        </div>

                    </form>

                    {{-- ASSIGNED KPI LIST --}}
                    <div class="border-top">

                        <div class="p-3 bg-light">
                            <strong>
                                Assigned KPIs
                            </strong>

                            <span class="badge bg-success ms-2">
                                {{ $userAppraisal->kpis->count() }}
                            </span>
                        </div>

                        @if ($userAppraisal->kpis->count())

                            <div class="table-responsive">

                                <table class="table table-bordered table-hover mb-0">

                                    <thead class="table-light">
                                        <tr>
                                            <th width="50">#</th>
                                            <th>KPI Name</th>
                                            <th>Team</th>
                                            <th>Target</th>
                                            <th>Weightage</th>
                                            <th>Description</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @foreach ($userAppraisal->kpis as $index => $assignedKpi)
                                            <tr>

                                                <td>
                                                    {{ $index + 1 }}
                                                </td>

                                                <td>
                                                    <strong>
                                                        {{ $assignedKpi->kpiTemplate->name ?? '-' }}
                                                    </strong>
                                                </td>

                                                <td>
                                                    {{ $assignedKpi->kpiTemplate->team->team_name ?? 'No Team' }}
                                                </td>

                                                <td>
                                                    {{ $assignedKpi->target ?? '-' }}
                                                </td>

                                                <td>
                                                    {{ $assignedKpi->kpiTemplate->weightage ?? '-' }}
                                                </td>

                                                <td>
                                                    {{ $assignedKpi->kpiTemplate->description ?? '-' }}
                                                </td>

                                                <td>
                                                    @if ($assignedKpi->status === 'Approved')
                                                        <span class="badge bg-success">
                                                            Approved
                                                        </span>
                                                    @elseif ($assignedKpi->status === 'Reviewed')
                                                        <span class="badge bg-info">
                                                            Reviewed
                                                        </span>
                                                    @elseif ($assignedKpi->status === 'Submitted')
                                                        <span class="badge bg-primary">
                                                            Submitted
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">
                                                            Pending
                                                        </span>
                                                    @endif
                                                </td>

                                            </tr>
                                        @endforeach

                                    </tbody>

                                </table>

                            </div>
                        @else
                            <div class="text-center p-4 text-muted">
                                No KPI assigned yet.
                            </div>

                        @endif

                    </div>
                @else
                    <div class="text-center p-4 text-muted">
                        No active KPI templates found.
                    </div>

                @endif

            </div>

        </div>

    </div>


@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const teamFilter = document.getElementById('teamFilter');
            const kpiSearch = document.getElementById('kpiSearch');
            const kpiCount = document.getElementById('kpiCount');

            /*
            |--------------------------------------------------------------------------
            | FILTER KPI
            |--------------------------------------------------------------------------
            */

            function filterKpis() {

                const selectedTeam =
                    teamFilter ? teamFilter.value : '';

                const searchText =
                    kpiSearch ?
                    kpiSearch.value.toLowerCase().trim() :
                    '';

                let visibleCount = 0;

                document.querySelectorAll('.kpi-row').forEach(function(row) {

                    const teamId =
                        row.getAttribute('data-team') || '';

                    const kpiName =
                        row.getAttribute('data-name') || '';

                    const teamMatch =
                        selectedTeam === '' ||
                        teamId === selectedTeam;

                    const searchMatch =
                        searchText === '' ||
                        kpiName.includes(searchText);

                    if (teamMatch && searchMatch) {

                        row.style.display = '';

                        visibleCount++;

                    } else {

                        row.style.display = 'none';

                    }

                });

                if (kpiCount) {
                    kpiCount.textContent = visibleCount;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | TEAM FILTER
            |--------------------------------------------------------------------------
            */

            teamFilter?.addEventListener(
                'change',
                filterKpis
            );

            /*
            |--------------------------------------------------------------------------
            | KPI SEARCH
            |--------------------------------------------------------------------------
            */

            kpiSearch?.addEventListener(
                'input',
                filterKpis
            );

            /*
            |--------------------------------------------------------------------------
            | SELECT ALL VISIBLE KPI
            |--------------------------------------------------------------------------
            */

            document.getElementById('selectAllBtn')
                ?.addEventListener('click', function() {

                    document.querySelectorAll('.kpi-row').forEach(function(row) {

                        if (row.style.display !== 'none') {

                            const checkbox =
                                row.querySelector('.kpi-checkbox');

                            if (checkbox) {
                                checkbox.checked = true;
                            }

                        }

                    });

                });

            /*
            |--------------------------------------------------------------------------
            | DESELECT ALL VISIBLE KPI
            |--------------------------------------------------------------------------
            */

            document.getElementById('deselectAllBtn')
                ?.addEventListener('click', function() {

                    document.querySelectorAll('.kpi-row').forEach(function(row) {

                        if (row.style.display !== 'none') {

                            const checkbox =
                                row.querySelector('.kpi-checkbox');

                            if (checkbox) {
                                checkbox.checked = false;
                            }

                        }

                    });

                });

            /*
            |--------------------------------------------------------------------------
            | APPLY EMPLOYEE TEAM FILTER ON PAGE LOAD
            |--------------------------------------------------------------------------
            */

            filterKpis();

        });
    </script>
@endpush
