@extends('layouts.app')

@push('styles')
    <style>
        .tsr-wrap {
            max-width: 1560px;
            margin: 0 auto;
        }

        .tsr-hero {
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 55%, #2563eb 100%);
            color: #ffffff;
            border-radius: 18px;
            padding: 20px 26px;
            margin-bottom: 18px;
            box-shadow: 0 12px 30px rgba(30, 58, 138, 0.22);
            position: relative;
            overflow: hidden;
        }

        .tsr-hero::before {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.14) 0%, rgba(255, 255, 255, 0) 70%);
            top: -110px;
            right: -60px;
            pointer-events: none;
        }

        .tsr-header-bar {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .tsr-title-group {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .tsr-title-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.26);
            backdrop-filter: blur(8px);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .tsr-hero-badge {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #bfdbfe;
            margin-bottom: 2px;
        }

        .tsr-card {
            background: #ffffff;
            border: 1px solid #dbe3ef;
            border-top: 3px solid #2563eb;
            border-radius: 16px;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.05);
            overflow: visible;
        }

        .tsr-card-header {
            padding: 14px 20px;
            border-bottom: 1px solid #eef2f6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .tsr-card-body {
            padding: 18px 20px;
        }

        .filter-label {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
            margin-bottom: 6px;
            display: block;
        }

        .compact-input,
        .compact-btn,
        .tsr-dropdown-btn {
            height: 40px;
            font-size: 13.5px;
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            background-color: #ffffff;
            color: #0f172a;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .compact-input:focus,
        .compact-btn:focus,
        .tsr-dropdown-btn:focus {
            border-color: #2563eb !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important;
        }

        .tsr-dropdown-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 12px;
            font-weight: 500;
        }

        .tsr-dropdown-btn:hover {
            background-color: #f8fafc;
            border-color: #94a3b8 !important;
            color: #0f172a;
        }

        .select2-container {
            width: 100% !important;
            z-index: 9999 !important;
        }

        .select2-container .select2-selection--single {
            height: 40px !important;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 40px !important;
            padding-left: 12px !important;
            font-size: 13.5px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px !important;
        }

        .select2-dropdown,
        .dropdown-menu {
            z-index: 9999 !important;
        }

        .filter-list {
            max-height: 270px;
            overflow-y: auto;
            border-radius: 12px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.12) !important;
        }

        .filter-list .form-check {
            margin-bottom: 6px;
        }

        .filter-list label {
            cursor: pointer;
            font-size: 13px;
        }

        .tsr-kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            margin-top: 18px;
        }

        .tsr-kpi-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 18px;
            border-radius: 14px;
            background: #ffffff;
            border: 1px solid #dbe3ef;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .tsr-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.08);
        }

        .tsr-kpi-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .tsr-table-card {
            background: #ffffff;
            border: 1px solid #dbe3ef;
            border-top: 3px solid #2563eb;
            border-radius: 16px;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            margin-top: 18px;
        }

        .tsr-table-scroll {
            max-height: 62vh;
            overflow: auto;
        }

        .report-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #f8fafc !important;
            color: #475569;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 13px 14px;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .report-table tbody td {
            padding: 11px 14px;
            font-size: 13px;
            vertical-align: middle;
            white-space: nowrap;
            border-color: #f1f5f9;
            color: #1e293b;
        }

        .report-table tbody tr:hover {
            background-color: #f8fbff;
        }

        .tsr-avatar {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .tsr-remarks-cell {
            max-width: 220px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            font-size: 13px;
            padding: 6px 11px;
            border-radius: 8px;
            margin: 0 2px;
        }

        .report-pagination {
            padding: 12px 18px;
            background: #ffffff;
            border-top: 1px solid #eef2f6;
        }

        .tsr-empty-icon {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: #eff6ff;
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
        }

        /* Dark Theme Support */
        body.dashboard-dark .tsr-card,
        body.dashboard-dark .tsr-table-card,
        body.dashboard-dark .tsr-kpi-card {
            background: #111c33 !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .tsr-card .text-dark,
        body.dashboard-dark .tsr-kpi-card .text-dark,
        body.dashboard-dark .tsr-table-card .text-dark {
            color: #f1f5f9 !important;
        }

        body.dashboard-dark .tsr-card .text-muted,
        body.dashboard-dark .tsr-kpi-card .text-muted,
        body.dashboard-dark .tsr-table-card .text-muted {
            color: #94a3b8 !important;
        }

        body.dashboard-dark .tsr-card-header,
        body.dashboard-dark .report-pagination {
            background: #0d1629 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .tsr-dropdown-btn,
        body.dashboard-dark .compact-input,
        body.dashboard-dark .compact-btn {
            background-color: #0b1324 !important;
            border-color: rgba(148, 163, 184, 0.25) !important;
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .report-table thead th {
            background: #0b1324 !important;
            color: #94a3b8 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .report-table tbody td {
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.12) !important;
        }

        body.dashboard-dark .report-table tbody tr:hover {
            background-color: rgba(37, 99, 235, 0.08) !important;
        }

        body.dashboard-dark .tsr-empty-icon {
            background: rgba(37, 99, 235, 0.18);
            color: #60a5fa;
        }
    </style>
@endpush


@section('title', 'Timesheet Summary Report')


@section('content')

    <div class="container-fluid tsr-wrap py-2">

        {{-- ========================================================= --}}
        {{-- HEADER --}}
        {{-- ========================================================= --}}

        <div class="tsr-hero">
            <div class="tsr-header-bar">
                <div class="tsr-title-group">
                    <span class="tsr-title-icon">
                        <i class="fa-solid fa-chart-column"></i>
                    </span>
                    <div>
                        <div class="tsr-hero-badge">
                            <i class="fa-solid fa-clock me-1"></i> Analytics &amp; Reporting
                        </div>
                        <h4 class="mb-0 fw-bold text-white">Timesheet Summary Report</h4>
                        <p class="mb-0" style="font-size: 12.5px; color: rgba(255,255,255,0.82);">
                            Filter, review, and export employee timesheet entries across projects &amp; customers
                        </p>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    @if (request()->has('search'))
                        <a href="{{ route('timesheet.summary-export', request()->query()) }}"
                            class="btn btn-light text-success btn-sm fw-bold px-3 py-2 rounded-3 shadow-sm">
                            <i class="fa-solid fa-file-excel me-1"></i>
                            Export Excel
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="tsr-card">

            <div class="tsr-card-header">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-sliders text-primary"></i>
                    <span class="fw-semibold text-dark" style="font-size: 14px;">Report Filters</span>
                </div>
                <span class="text-muted" style="font-size: 12px;">
                    Select employees, date range, customer or project
                </span>
            </div>


            {{-- ===================================================== --}}
            {{-- FILTERS --}}
            {{-- ===================================================== --}}

            <div class="tsr-card-body">

                <form method="GET" action="{{ route('timesheet.summary-report') }}" id="summaryFilterForm">

                    <div class="row align-items-end">


                        {{-- ================================================= --}}
                        {{-- EMPLOYEE --}}
                        {{-- ================================================= --}}

                        @php
                            /*
                             * IMPORTANT:
                             *
                             * Empty employee array = ALL employees.
                             *
                             * Initial page:
                             * [] means Select All.
                             *
                             * Search page:
                             * only selected employee IDs are present.
                             */

                            $selectedEmployees = request()->has('search')
                                ? array_filter((array) request('employee', []))
                                : [];

                            $employeeAllSelected = empty($selectedEmployees);
                        @endphp


                        <div class="col-lg-3 col-md-6 mb-3">

                            <label class="filter-label">
                                Employee
                            </label>

                            <div class="dropdown">

                                <button class="btn dropdown-toggle w-100 text-start tsr-dropdown-btn" type="button"
                                    data-bs-toggle="dropdown" data-bs-auto-close="outside">

                                    Select Employee

                                </button>


                                <div class="dropdown-menu p-3 w-100 filter-list">

                                                                        {{-- Employee Search --}}
                                    <input type="text"
                                        id="employeeSearch"
                                        class="form-control form-control-sm mb-2"
                                        placeholder="Search employee..."
                                        autocomplete="off">

{{-- Select All --}}
                                    <div class="form-check mb-2">

                                        <input class="form-check-input" type="checkbox" id="selectAllEmployee"
                                            {{ $employeeAllSelected ? 'checked' : '' }}>

                                        <label class="form-check-label fw-bold" for="selectAllEmployee">

                                            Select All

                                        </label>

                                    </div>

                                    <hr class="my-2">


                                    {{-- Employee List --}}
                                    @foreach ($employees as $employee)
                                        <div class="form-check employee-item">

                                            <input id="employee{{ $employee->id }}"
                                                class="form-check-input employee-checkbox" type="checkbox" name="employee[]"
                                                value="{{ $employee->id }}"
                                                {{ ($employeeAllSelected || in_array($employee->id, $selectedEmployees)) ? 'checked' : '' }}>

                                            <label class="form-check-label" for="employee{{ $employee->id }}">

                                                {{ $employee->name }}

                                            </label>

                                        </div>
                                    @endforeach

                                </div>

                            </div>

                        </div>


                        {{-- ================================================= --}}
                        {{-- FROM DATE --}}
                        {{-- ================================================= --}}

                        <div class="col-lg-2 col-md-6 mb-3">

                            <label class="filter-label">
                                From Date
                            </label>

                            <input type="date" name="from_date" id="fromDate" class="form-control compact-input"
                                value="{{ request('from_date') }}">

                        </div>


                        {{-- ================================================= --}}
                        {{-- TO DATE --}}
                        {{-- ================================================= --}}

                        <div class="col-lg-2 col-md-6 mb-3">

                            <label class="filter-label">
                                To Date
                            </label>

                            <input type="date" name="to_date" id="toDate" class="form-control compact-input"
                                value="{{ request('to_date') }}">

                        </div>


                        {{-- ================================================= --}}
                        {{-- DATE RANGE --}}
                        {{-- ================================================= --}}

                        <div class="col-lg-2 col-md-6 mb-3">

                            <label class="filter-label">
                                Date Range
                            </label>

                            <select name="date_range" id="dateRange" class="form-select compact-btn">

                                <option value="custom" {{ request('date_range') == 'custom' ? 'selected' : '' }}>
                                    Custom
                                </option>

                                <option value="today" {{ request('date_range') == 'today' ? 'selected' : '' }}>
                                    Today
                                </option>

                                <option value="this_week" {{ request('date_range') == 'this_week' ? 'selected' : '' }}>
                                    This Week
                                </option>

                                <option value="last_two_weeks"
                                    {{ request('date_range', 'last_two_weeks') == 'last_two_weeks' ? 'selected' : '' }}>
                                    Last Two Weeks
                                </option>

                                <option value="this_month" {{ request('date_range') == 'this_month' ? 'selected' : '' }}>
                                    This Month
                                </option>

                                <option value="last_month" {{ request('date_range') == 'last_month' ? 'selected' : '' }}>
                                    Last Month
                                </option>

                                <option value="last_two_months"
                                    {{ request('date_range') == 'last_two_months' ? 'selected' : '' }}>
                                    Last Two Months
                                </option>

                            </select>

                        </div>


                        {{-- ================================================= --}}
                        {{-- CUSTOMER --}}
                        {{-- ================================================= --}}

                        @php

                            $selectedCustomers = request()->has('search')
                                ? array_filter((array) request('customer', []))
                                : [];

                            $customerAllSelected = empty($selectedCustomers);

                        @endphp


                        <div class="col-lg-3 col-md-6 mb-3">

                            <label class="filter-label">
                                Customer
                            </label>


                            <div class="dropdown">

                                <button class="btn dropdown-toggle w-100 text-start tsr-dropdown-btn" type="button"
                                    data-bs-toggle="dropdown" data-bs-auto-close="outside">

                                    Select Customer

                                </button>


                                <div class="dropdown-menu p-3 w-100 filter-list">


                                    {{-- Select All --}}
                                    <div class="form-check mb-2">

                                        <input class="form-check-input" type="checkbox" id="selectAllCustomer"
                                            {{ $customerAllSelected ? 'checked' : '' }}>


                                        <label class="form-check-label fw-bold" for="selectAllCustomer">

                                            Select All

                                        </label>

                                    </div>


                                    <hr class="my-2">


                                    {{-- Customer Search --}}
                                    <input type="text" id="customerSearch" class="form-control form-control-sm mb-2"
                                        placeholder="Search Customer">


                                    {{-- Customer List --}}
                                    @foreach ($customers as $customer)
                                        <div class="form-check customer-item">

                                            <input id="customer{{ $customer->id }}"
                                                class="form-check-input customer-checkbox" type="checkbox" name="customer[]"
                                                value="{{ $customer->id }}"
                                                {{ in_array($customer->id, $selectedCustomers) ? 'checked' : '' }}>

                                            <label class="form-check-label" for="customer{{ $customer->id }}">

                                                {{ $customer->customer }}

                                            </label>

                                        </div>
                                    @endforeach

                                </div>

                            </div>

                        </div>


                        {{-- ================================================= --}}
                        {{-- PROJECT --}}
                        {{-- ================================================= --}}

                        @php

                            $selectedProjects = request()->has('search')
                                ? array_filter((array) request('project', []))
                                : [];

                            $projectAllSelected = empty($selectedProjects);

                        @endphp


                        <div class="col-lg-2 col-md-6 mb-3">

                            <label class="filter-label">
                                Project
                            </label>


                            <div class="dropdown">

                                <button class="btn dropdown-toggle w-100 text-start tsr-dropdown-btn" type="button"
                                    data-bs-toggle="dropdown" data-bs-auto-close="outside">

                                    Select Project

                                </button>


                                <div class="dropdown-menu p-3 w-100 filter-list">


                                    {{-- Select All --}}
                                    <div class="form-check mb-2">

                                        <input class="form-check-input" type="checkbox" id="selectAllProject"
                                            {{ $projectAllSelected ? 'checked' : '' }}>

                                        <label class="form-check-label fw-bold" for="selectAllProject">

                                            Select All

                                        </label>

                                    </div>


                                    <hr class="my-2">


                                    {{-- Project List --}}
                                    @foreach ($projects as $project)
                                        <div class="form-check">

                                            <input id="project{{ $project->id }}"
                                                class="form-check-input project-checkbox" type="checkbox"
                                                name="project[]" value="{{ $project->id }}"
                                                {{ in_array($project->id, $selectedProjects) ? 'checked' : '' }}>

                                            <label class="form-check-label" for="project{{ $project->id }}">

                                                {{ $project->name }}

                                            </label>

                                        </div>
                                    @endforeach

                                </div>

                            </div>

                        </div>


                        {{-- ================================================= --}}
                        {{-- BUTTONS --}}
                        {{-- ================================================= --}}

                        <div class="col-lg-3 col-md-6 mb-3 d-flex align-items-end gap-2">

                            <button type="submit" name="search" value="1"
                                class="btn btn-primary fw-semibold px-4 rounded-3 d-inline-flex align-items-center justify-content-center"
                                style="height: 40px;">

                                <i class="fa-solid fa-magnifying-glass me-2"></i>
                                Search

                            </button>


                            <a href="{{ route('timesheet.summary-report') }}"
                                class="btn btn-light border fw-semibold px-3 rounded-3 d-inline-flex align-items-center justify-content-center text-secondary"
                                style="height: 40px;">

                                <i class="fa-solid fa-rotate-left me-1"></i>
                                Reset

                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- ============================================================= --}}
        {{-- REPORT --}}
        {{-- ============================================================= --}}

        @if (request()->has('search'))

            @php
                $pageItems = collect($reports instanceof \Illuminate\Pagination\LengthAwarePaginator ? $reports->items() : $reports);
                $totalRecords = $reports instanceof \Illuminate\Pagination\LengthAwarePaginator
                    ? $reports->total()
                    : $reports->count();
                $pageHoursSum = $pageItems->sum(fn ($r) => (float) ($r->total_time ?? 0));
                $uniqueEmployeesCount = $pageItems->pluck('timesheet.user_id')->filter()->unique()->count();
            @endphp

            {{-- Summary KPI Grid --}}
            <div class="tsr-kpi-grid">
                <div class="tsr-kpi-card">
                    <span class="tsr-kpi-icon bg-primary-subtle text-primary">
                        <i class="fa-solid fa-list-check"></i>
                    </span>
                    <div>
                        <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Total Entries</div>
                        <div class="fw-bold text-dark" style="font-size: 18px;">{{ number_format($totalRecords) }}</div>
                    </div>
                </div>

                <div class="tsr-kpi-card">
                    <span class="tsr-kpi-icon bg-success-subtle text-success">
                        <i class="fa-solid fa-clock"></i>
                    </span>
                    <div>
                        <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Page Total Hours</div>
                        <div class="fw-bold text-dark" style="font-size: 18px;">{{ number_format($pageHoursSum, 2) }} hrs</div>
                    </div>
                </div>

                <div class="tsr-kpi-card">
                    <span class="tsr-kpi-icon bg-warning-subtle text-warning">
                        <i class="fa-solid fa-users"></i>
                    </span>
                    <div>
                        <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Employees (Page)</div>
                        <div class="fw-bold text-dark" style="font-size: 18px;">{{ number_format($uniqueEmployeesCount) }}</div>
                    </div>
                </div>

                <div class="tsr-kpi-card">
                    <span class="tsr-kpi-icon bg-info-subtle text-info">
                        <i class="fa-regular fa-calendar"></i>
                    </span>
                    <div>
                        <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Date Period</div>
                        <div class="fw-bold text-dark" style="font-size: 13.5px;">
                            @if (request('from_date') || request('to_date'))
                                {{ request('from_date') ?: '...' }} &rarr; {{ request('to_date') ?: '...' }}
                            @else
                                All Dates
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="tsr-table-card">


                {{-- ===================================================== --}}
                {{-- TABLE --}}
                {{-- ===================================================== --}}

                <div class="table-responsive tsr-table-scroll">

                    <table class="table table-hover mb-0 report-table">

                        <thead>

                            <tr>

                                <th>Employee</th>
                                <th>Month</th>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Project</th>
                                <th>Activity</th>
                                <th>Sub Activity</th>
                                <th>Customer</th>
                                <th>Reference ID</th>
                                <th class="text-center">Hours</th>
                                <th class="text-center">Minutes</th>
                                <th class="text-end">Total Time</th>
                                <th>Remarks</th>
                                <th class="text-center">Status</th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse ($reports as $entry)
                                @php
                                    $empName = $entry->timesheet->user->name ?? '-';
                                    $empInitial = strtoupper(mb_substr(trim($empName), 0, 1)) ?: 'U';
                                    $entryStatus = strtolower($entry->timesheet->status ?? '');
                                @endphp
                                <tr>

                                    {{-- Employee --}}
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="tsr-avatar">{{ $empInitial }}</span>
                                            <span class="fw-semibold text-dark">{{ $empName }}</span>
                                        </div>
                                    </td>


                                    {{-- Month --}}
                                    <td class="text-muted">

                                        @if ($entry->work_date)
                                            {{ \Carbon\Carbon::parse($entry->work_date)->format('F - Y') }}
                                        @else
                                            -
                                        @endif

                                    </td>


                                    {{-- Date --}}
                                    <td class="fw-medium">

                                        @if ($entry->work_date)
                                            {{ \Carbon\Carbon::parse($entry->work_date)->format('d-M-Y') }}
                                        @else
                                            -
                                        @endif

                                    </td>


                                    {{-- Day --}}
                                    <td>
                                        @if ($entry->work_date)
                                            <span class="badge bg-light text-secondary border rounded-pill px-2 py-1 fw-medium">
                                                {{ \Carbon\Carbon::parse($entry->work_date)->format('l') }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>


                                    {{-- Project --}}
                                    <td class="fw-medium">
                                        {{ $entry->subActivity->project->name ?? '-' }}
                                    </td>


                                    {{-- Activity --}}
                                    <td>
                                        {{ $entry->subActivity->activity->name ?? '-' }}
                                    </td>


                                    {{-- Sub Activity --}}
                                    <td>
                                        {{ $entry->subActivity->name ?? '-' }}
                                    </td>


                                    {{-- Customer --}}
                                    <td>
                                        {{ $entry->customer->customer ?? '-' }}
                                    </td>


                                    {{-- Reference ID --}}
                                    <td>
                                        @if (!empty($entry->request_id))
                                            <span class="badge bg-primary-subtle text-primary rounded-2 px-2 py-1">
                                                {{ $entry->request_id }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>


                                    {{-- Hours --}}
                                    <td class="text-center fw-semibold">
                                        {{ (int) ($entry->hours ?? 0) }}
                                    </td>


                                    {{-- Minutes --}}
                                    <td class="text-center text-muted">
                                        {{ (int) ($entry->minutes ?? 0) }}
                                    </td>


                                    {{-- Total Time --}}
                                    <td class="text-end fw-bold text-primary">
                                        {{ number_format((float) ($entry->total_time ?? 0), 2) }} hrs
                                    </td>


                                    {{-- Remarks --}}
                                    <td>
                                        <div class="tsr-remarks-cell text-muted" title="{{ $entry->remarks ?? '' }}">
                                            {{ $entry->remarks ?? '-' }}
                                        </div>
                                    </td>


                                    {{-- Status --}}
                                    <td class="text-center">

                                        @if ($entryStatus === 'approved')
                                            <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1 fw-semibold">
                                                Approved
                                            </span>
                                        @elseif ($entryStatus === 'submitted')
                                            <span class="badge rounded-pill bg-info-subtle text-info px-3 py-1 fw-semibold">
                                                Submitted
                                            </span>
                                        @elseif ($entryStatus === 'pending')
                                            <span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-1 fw-semibold">
                                                Pending
                                            </span>
                                        @elseif ($entryStatus === 'rejected')
                                            <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-1 fw-semibold">
                                                Rejected
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-secondary-subtle text-secondary px-3 py-1 fw-semibold">
                                                {{ ucfirst($entry->timesheet->status ?? '-') }}
                                            </span>
                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="14" class="text-center py-5 text-muted">

                                        <i class="fa-regular fa-folder-open fs-2 mb-2 d-block opacity-50"></i>
                                        No Approved Timesheet Found

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- ===================================================== --}}
                {{-- PAGINATION ONLY BELOW TABLE --}}
                {{-- ===================================================== --}}

                @if ($reports instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="report-pagination d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="text-muted" style="font-size: 12.5px;">
                            Showing <strong>{{ $reports->firstItem() ?? 0 }}</strong> to
                            <strong>{{ $reports->lastItem() ?? 0 }}</strong> of
                            <strong>{{ $reports->total() }}</strong> entries
                        </div>

                        <div>
                            {{ $reports->withQueryString()->links() }}
                        </div>
                    </div>
                @endif


            </div>
        @else
            {{-- ========================================================= --}}
            {{-- INITIAL MESSAGE --}}
            {{-- ========================================================= --}}

            <div class="tsr-card mt-3">

                <div class="tsr-card-body text-center py-5">

                    <div class="tsr-empty-icon mb-3">
                        <i class="fa-solid fa-magnifying-glass-chart"></i>
                    </div>

                    <h5 class="fw-bold text-dark mb-1">
                        Select Filters to Generate Report
                    </h5>

                    <p class="text-muted mb-0" style="font-size: 13.5px;">
                        Choose employees, date range, customer, or project above and click <strong>Search</strong> to view the Timesheet Summary Report.
                    </p>

                </div>

            </div>

        @endif

    </div>

@endsection


@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ================================================================ 
            // DATE RANGE 
            // ================================================================ 

            const dateRange = document.getElementById('dateRange');
            const fromDate = document.getElementById('fromDate');
            const toDate = document.getElementById('toDate');

            if (dateRange && fromDate && toDate) {

                function formatDate(date) {

                    const year = date.getFullYear();

                    const month = String(
                        date.getMonth() + 1
                    ).padStart(2, '0');

                    const day = String(
                        date.getDate()
                    ).padStart(2, '0');

                    return `${year}-${month}-${day}`;
                }


                function setDate(start, end) {

                    fromDate.value = formatDate(start);
                    toDate.value = formatDate(end);

                }


                function getMonday(date) {

                    const result = new Date(date);

                    const day = result.getDay();

                    const diff =
                        day === 0 ?
                        6 :
                        day - 1;

                    result.setDate(
                        result.getDate() - diff
                    );

                    return result;
                }


                function applyDateRange(range) {

                    const today = new Date();


                    // ======================================================== 
                    // TODAY 
                    // ======================================================== 

                    if (range === 'today') {

                        setDate(
                            today,
                            today
                        );

                    }


                    // ======================================================== 
                    // THIS WEEK 
                    // ======================================================== 
                    else if (range === 'this_week') {

                        const start =
                            getMonday(today);

                        const end =
                            new Date(start);

                        end.setDate(
                            start.getDate() + 6
                        );

                        setDate(
                            start,
                            end
                        );

                    }


                    // ======================================================== 
                    // LAST TWO COMPLETE WEEKS 
                    // ======================================================== 
                    else if (range === 'last_two_weeks') {

                        const currentWeekStart =
                            getMonday(today);

                        const start =
                            new Date(currentWeekStart);

                        start.setDate(
                            currentWeekStart.getDate() - 14
                        );

                        const end =
                            new Date(currentWeekStart);

                        end.setDate(
                            currentWeekStart.getDate() - 1
                        );

                        setDate(
                            start,
                            end
                        );

                    }


                    // ======================================================== 
                    // THIS MONTH 
                    // ======================================================== 
                    else if (range === 'this_month') {

                        const start =
                            new Date(
                                today.getFullYear(),
                                today.getMonth(),
                                1
                            );

                        const end =
                            new Date(
                                today.getFullYear(),
                                today.getMonth() + 1,
                                0
                            );

                        setDate(
                            start,
                            end
                        );

                    }


                    // ======================================================== 
                    // LAST MONTH 
                    // ======================================================== 
                    else if (range === 'last_month') {

                        const start =
                            new Date(
                                today.getFullYear(),
                                today.getMonth() - 1,
                                1
                            );

                        const end =
                            new Date(
                                today.getFullYear(),
                                today.getMonth(),
                                0
                            );

                        setDate(
                            start,
                            end
                        );

                    }


                    // ======================================================== 
                    // LAST TWO MONTHS 
                    // ======================================================== 
                    else if (range === 'last_two_months') {

                        const start =
                            new Date(
                                today.getFullYear(),
                                today.getMonth() - 2,
                                1
                            );

                        const end =
                            new Date(
                                today.getFullYear(),
                                today.getMonth() + 1,
                                0
                            );

                        setDate(
                            start,
                            end
                        );

                    }


                    // ======================================================== 
                    // CUSTOM 
                    // ======================================================== 
                    else if (range === 'custom') {

                        fromDate.value = '';
                        toDate.value = '';

                    }

                }


                dateRange.addEventListener(
                    'change',
                    function() {

                        applyDateRange(
                            this.value
                        );

                    }
                );


                // ============================================================ 
                // DEFAULT LAST TWO WEEKS 
                // ============================================================ 

                @if (!request('from_date') && !request('to_date'))

                    dateRange.value =
                        'last_two_weeks';

                    applyDateRange(
                        'last_two_weeks'
                    );
                @endif

            }


            // ================================================================ 
            // SELECT ALL LOGIC 
            // ================================================================ 


            // ================================================================ 
            // EMPLOYEE 
            // ================================================================ 

            const selectAllEmployee =
                $('#selectAllEmployee');


            selectAllEmployee.on(
                'change',
                function() {

                    const checked =
                        $(this).is(':checked');

                    $('.employee-checkbox').prop(
                        'checked',
                        checked
                    );

                }
            );


            $('.employee-checkbox').on(
                'change',
                function() {

                    const total =
                        $('.employee-checkbox').length;

                    const checked =
                        $('.employee-checkbox:checked').length;


                    selectAllEmployee.prop(
                        'checked',
                        total > 0 && total === checked
                    );

                }
            );



            // EMPLOYEE SEARCH
            $('#employeeSearch').on('input', function() {
                const search = $(this).val().toLowerCase().trim();

                $('.employee-item').each(function() {
                    const employeeName = $(this).find('.form-check-label').text().toLowerCase().trim();
                    $(this).toggle(employeeName.includes(search));
                });
            });

            // ================================================================ 
            // CUSTOMER 
            // ================================================================ 

            const selectAllCustomer =
                $('#selectAllCustomer');


            selectAllCustomer.on(
                'change',
                function() {

                    const checked =
                        $(this).is(':checked');

                    $('.customer-checkbox').prop(
                        'checked',
                        checked
                    );

                }
            );


            $('.customer-checkbox').on(
                'change',
                function() {

                    const total =
                        $('.customer-checkbox').length;

                    const checked =
                        $('.customer-checkbox:checked').length;


                    selectAllCustomer.prop(
                        'checked',
                        total > 0 && total === checked
                    );

                }
            );


            // ================================================================ 
            // PROJECT 
            // ================================================================ 

            const selectAllProject =
                $('#selectAllProject');


            selectAllProject.on(
                'change',
                function() {

                    const checked =
                        $(this).is(':checked');

                    $('.project-checkbox').prop(
                        'checked',
                        checked
                    );

                }
            );


            $('.project-checkbox').on(
                'change',
                function() {

                    const total =
                        $('.project-checkbox').length;

                    const checked =
                        $('.project-checkbox:checked').length;


                    selectAllProject.prop(
                        'checked',
                        total > 0 && total === checked
                    );

                }
            );


            // ================================================================ 
            // CUSTOMER SEARCH 
            // ================================================================ 

            $('#customerSearch').on(
                'keyup',
                function() {

                    const search =
                        $(this)
                        .val()
                        .toLowerCase()
                        .trim();


                    $('.customer-item').each(
                        function() {

                            const customerName =
                                $(this)
                                .text()
                                .toLowerCase();


                            if (
                                customerName.includes(search)
                            ) {

                                $(this).show();

                            } else {

                                $(this).hide();

                            }

                        }
                    );

                }
            );


            // ================================================================ 
            // VERY IMPORTANT 
            // 
            // SELECT ALL means NO FILTER. 
            // 
            // Agar Select All checked hai: 
            // employee/customer/project ke IDs submit nahi honge. 
            // Backend ko empty array milega. 
            // ================================================================ 

            $('#summaryFilterForm').on(
                'submit',
                function() {


                    // -------------------------------------------------------- 
                    // EMPLOYEE ALL 
                    // -------------------------------------------------------- 

                    if (
                        $('#selectAllEmployee').is(':checked')
                    ) {

                        $('.employee-checkbox')
                            .prop('disabled', true);

                    }


                    // -------------------------------------------------------- 
                    // CUSTOMER ALL 
                    // -------------------------------------------------------- 

                    if (
                        $('#selectAllCustomer').is(':checked')
                    ) {

                        $('.customer-checkbox')
                            .prop('disabled', true);

                    }


                    // -------------------------------------------------------- 
                    // PROJECT ALL 
                    // -------------------------------------------------------- 

                    if (
                        $('#selectAllProject').is(':checked')
                    ) {

                        $('.project-checkbox')
                            .prop('disabled', true);

                    }

                }
            );

        });
    </script>
@endpush