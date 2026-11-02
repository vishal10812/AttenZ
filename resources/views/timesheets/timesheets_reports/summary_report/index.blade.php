@extends('layouts.app')

@push('styles')
    <style>
        .select2-container {
            width: 100% !important;
        }

        .select2-container .select2-selection--single {
            height: 38px !important;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px !important;
            padding-left: 12px !important;
            font-size: 14px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px !important;
        }

        .select2-container {
            z-index: 9999 !important;
        }

        .select2-dropdown {
            z-index: 9999 !important;
        }

        .dropdown-menu {
            z-index: 9999 !important;
        }

        .filter-label {
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 5px;
        }

        .compact-input,
        .compact-btn {
            height: 38px;
            font-size: 14px;
        }

        .report-table th,
        .report-table td {
            white-space: nowrap;
            vertical-align: middle;
            font-size: 13px;
        }

        .report-table th {
            font-weight: 600;
        }

        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            font-size: 13px;
            padding: 6px 11px;
        }

        .report-pagination {
            padding: 12px 15px;
        }

        .filter-list {
            max-height: 250px;
            overflow-y: auto;
        }

        .filter-list .form-check {
            margin-bottom: 5px;
        }

        .filter-list label {
            cursor: pointer;
        }
    </style>
@endpush


@section('title', 'Timesheet Summary Report')


@section('content')

    <div class="container-fluid">

        {{-- ========================================================= --}}
        {{-- HEADER --}}
        {{-- ========================================================= --}}

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap">

                <h5 class="mb-0 fw-semibold text-primary">
                    Timesheet Summary Report
                </h5>

                @if (request()->has('search'))
                    <a href="{{ route('timesheet.summary-export', request()->query()) }}" class="btn btn-success btn-sm">

                        <i class="fa fa-file-excel me-1"></i>
                        Export

                    </a>
                @endif

            </div>


            {{-- ===================================================== --}}
            {{-- FILTERS --}}
            {{-- ===================================================== --}}

            <div class="card-body">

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

                                <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start" type="button"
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

                                <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start" type="button"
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

                                <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start" type="button"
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

                        <div class="col-lg-3 col-md-6 mb-3 d-flex align-items-end">

                            <button type="submit" name="search" value="1" class="btn btn-primary btn-sm me-2">

                                <i class="fa fa-search me-1"></i>
                                Search

                            </button>


                            <a href="{{ route('timesheet.summary-report') }}" class="btn btn-secondary btn-sm">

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

            <div class="card mt-3">


                {{-- ===================================================== --}}
                {{-- TABLE --}}
                {{-- ===================================================== --}}

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped mb-0 report-table">

                            <thead class="table-light">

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
                                    <th>Hours</th>
                                    <th>Minutes</th>
                                    <th>Total Time</th>
                                    <th>Remarks</th>
                                    <th>Status</th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse ($reports as $entry)
                                    <tr>

                                        {{-- Employee --}}
                                        <td>
                                            {{ $entry->timesheet->user->name ?? '-' }}
                                        </td>


                                        {{-- Month --}}
                                        <td>

                                            @if ($entry->work_date)
                                                {{ \Carbon\Carbon::parse($entry->work_date)->format('F - Y') }}
                                            @else
                                                -
                                            @endif

                                        </td>


                                        {{-- Date --}}
                                        <td>

                                            @if ($entry->work_date)
                                                {{ \Carbon\Carbon::parse($entry->work_date)->format('d-M-Y') }}
                                            @else
                                                -
                                            @endif

                                        </td>
                                        
                                        
                                       {{-- Day --}}
<td>
    @if ($entry->work_date)
        {{ \Carbon\Carbon::parse($entry->work_date)->format('l') }}
    @else
        -
    @endif
</td>


                                        {{-- Project --}}
                                        <td>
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
                                            {{ $entry->request_id ?? '-' }}
                                        </td>


                                        {{-- Hours --}}
                                        <td>
                                            {{ (int) ($entry->hours ?? 0) }}
                                        </td>


                                        {{-- Minutes --}}
                                        <td>
                                            {{ (int) ($entry->minutes ?? 0) }}
                                        </td>


                                        {{-- Total Time --}}
                                        <td>
                                            {{ number_format((float) ($entry->total_time ?? 0), 2) }}
                                        </td>


                                        {{-- Remarks --}}
                                        <td>
                                            {{ $entry->remarks ?? '-' }}
                                        </td>


                                        {{-- Status --}}
                                        <td>

                                            @if (($entry->timesheet->status ?? '') === 'approved')
                                                <span class="badge bg-success">
                                                    Approved
                                                </span>
                                            @elseif (($entry->timesheet->status ?? '') === 'submitted')
                                                <span class="badge bg-info">
                                                    Submitted
                                                </span>
                                            @elseif (($entry->timesheet->status ?? '') === 'pending')
                                                <span class="badge bg-warning text-dark">
                                                    Pending
                                                </span>
                                            @elseif (($entry->timesheet->status ?? '') === 'rejected')
                                                <span class="badge bg-danger">
                                                    Rejected
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    {{ ucfirst($entry->timesheet->status ?? '-') }}
                                                </span>
                                            @endif

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="13" class="text-center py-5">

                                            <i class="fa fa-info-circle me-1"></i>

                                            No Approved Timesheet Found

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>


                {{-- ===================================================== --}}
                {{-- PAGINATION ONLY BELOW TABLE --}}
                {{-- ===================================================== --}}

                @if ($reports instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="card-footer bg-white border-top report-pagination">

                        <div class="d-flex justify-content-center">

                            {{ $reports->withQueryString()->links() }}

                        </div>

                    </div>
                @endif


            </div>
        @else
            {{-- ========================================================= --}}
            {{-- INITIAL MESSAGE --}}
            {{-- ========================================================= --}}

            <div class="card mt-3">

                <div class="card-body text-center py-5">

                    <i class="fa fa-search fa-3x text-primary"></i>

                    <h5 class="mt-3">
                        Please select filters and click Search
                    </h5>

                    <p class="text-muted mb-0">
                        To view Timesheet Summary Report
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