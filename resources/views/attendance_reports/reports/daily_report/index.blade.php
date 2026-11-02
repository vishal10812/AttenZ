@extends('layouts.app')

@section('title', 'Daily Attendance Report')

@section('content')

    <div class="container-fluid">

        {{-- ============================================================
    PAGE HEADER
============================================================= --}}

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h4 class="mb-1">
                    Daily Attendance Report
                </h4>

                <p class="text-muted mb-0">
                    Attendance Matrix
                </p>

            </div>

        </div>


        {{-- ============================================================
    FILTER CARD
============================================================= --}}

        <div class="card shadow-sm mb-4">

            <div class="card-header">

                <h5 class="mb-0">
                    Attendance Filters
                </h5>

            </div>

            <div class="card-body">

                <form method="GET" action="{{ url()->current() }}" id="attendanceReportForm">

                    <div class="row g-3 align-items-end">

                        {{-- ====================================================
                    DATE RANGE
                ===================================================== --}}

                        <div class="col-md-3">

                            <label class="form-label fw-semibold">
                                Date Range
                            </label>

                            <select name="date_range" id="dateRange" class="form-select">

                                {{-- YESTERDAY --}}

                                <option value="yesterday"
                                    {{ request('date_range', 'yesterday') === 'yesterday' ? 'selected' : '' }}>
                                    Yesterday
                                </option>


                                {{-- THIS WEEK --}}

                                <option value="this_week" {{ request('date_range') === 'this_week' ? 'selected' : '' }}>
                                    This Week
                                </option>


                                {{-- LAST WEEK --}}

                                <option value="last_week" {{ request('date_range') === 'last_week' ? 'selected' : '' }}>
                                    Last Week
                                </option>


                                {{-- THIS MONTH --}}

                                <option value="this_month" {{ request('date_range') === 'this_month' ? 'selected' : '' }}>
                                    This Month
                                </option>


                                {{-- LAST MONTH --}}

                                <option value="last_month" {{ request('date_range') === 'last_month' ? 'selected' : '' }}>
                                    Last Month
                                </option>


                                {{-- CUSTOM --}}

                                <option value="custom" {{ request('date_range') === 'custom' ? 'selected' : '' }}>
                                    Custom
                                </option>

                            </select>

                        </div>


                        {{-- ====================================================
                    FROM DATE
                ===================================================== --}}

                        <div class="col-md-3">

                            <label class="form-label fw-semibold">
                                From Date
                            </label>

                            <input type="date" name="from_date" id="fromDate" class="form-control" readonly
                                value="{{ request('from_date', now()->subDay()->format('Y-m-d')) }}">

                        </div>


                        {{-- ====================================================
                    TO DATE
                ===================================================== --}}

                        <div class="col-md-3">

                            <label class="form-label fw-semibold">
                                To Date
                            </label>

                            <input type="date" name="to_date" id="toDate" class="form-control" readonly
                                value="{{ request('to_date', now()->subDay()->format('Y-m-d')) }}">

                        </div>


                        {{-- ====================================================
                    EMPLOYEE DROPDOWN
                ===================================================== --}}

                        <div class="col-md-4">

                            <label class="form-label fw-semibold">
                                Employee
                            </label>

                            <div class="employee-dropdown" id="employeeDropdown">

                                <button type="button" class="form-select text-start" id="employeeDropdownButton">

                                    <span id="employeeDropdownText">
                                        Select All
                                    </span>

                                </button>


                                <div class="employee-dropdown-menu border rounded bg-white shadow-sm"
                                    id="employeeDropdownMenu">

                                    {{-- SEARCH --}}

                                    <div class="p-2 border-bottom">

                                        <input type="text" id="employeeSearch" class="form-control"
                                            placeholder="Search employee..." autocomplete="off">

                                    </div>


                                    {{-- SELECT ALL --}}

                                    <div class="p-2 border-bottom">

                                        <div class="form-check">

                                            <input type="checkbox" class="form-check-input" id="selectAllEmployees">

                                            <label class="form-check-label fw-semibold" for="selectAllEmployees">

                                                Select All

                                            </label>

                                        </div>

                                    </div>


                                    {{-- EMPLOYEE LIST --}}

                                    <div id="employeeList" class="employee-list">

                                        @foreach ($employees as $employee)
                                            @php

                                                $selectedEmployees = (array) request('employee', []);

                                                $isChecked = in_array(
                                                    (string) $employee->id,
                                                    array_map('strval', $selectedEmployees),
                                                );
                                            @endphp

                                            <div class="employee-item px-3 py-2"
                                                data-name="{{ strtolower($employee->name) }}">

                                                <div class="form-check">

                                                    <input type="checkbox" class="form-check-input employee-checkbox"
                                                        name="employee[]" value="{{ $employee->id }}"
                                                        id="employee_{{ $employee->id }}"
                                                        {{ $isChecked ? 'checked' : '' }}>

                                                    <label class="form-check-label w-100"
                                                        for="employee_{{ $employee->id }}">

                                                        {{ $employee->name }}

                                                    </label>

                                                </div>

                                            </div>
                                        @endforeach

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- ====================================================
                    GO BUTTON
                ===================================================== --}}

                        <div class="col-md-2">

                            <button type="submit" name="search" value="1" class="btn btn-primary w-100">

                                <i class="fas fa-search me-1"></i>

                                Go

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- ============================================================
    REPORT TABLE
============================================================= --}}

        @if (request()->has('search'))

            <div class="card shadow-sm">

                <div class="card-header d-flex justify-content-between align-items-center">

                    <h5 class="mb-0">
                        Attendance Matrix
                    </h5>


                    {{-- ====================================================
                TOTAL RECORDS + EXCEL BUTTON
            ===================================================== --}}

                    <div class="d-flex align-items-center gap-3">

                        <span class="text-muted">

                            Total Records:

                            <strong>
                                {{ $reports->count() }}
                            </strong>

                        </span>


                        {{-- EXCEL BUTTON --}}
                       @if ($reports->count() > 0)
    <a href="{{ route('attendance-reports.reports.daily.export', request()->query()) }}"
       class="btn btn-success">

        <i class="fas fa-file-excel me-1"></i>
        Excel

    </a>
@endif

                    </div>

                </div>


                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle mb-0" style="white-space: nowrap;">

                            <thead class="table-light">

                                <tr>

                                    <th>#</th>

                                    <th>Employee</th>

                                    <th>Month</th>

                                    <th>Date</th>

                                    <th>Day</th>

                                    <th>Avg Worked Hours</th>

                                    <th>Punch Hours</th>

                                    <th>On Duty Hours</th>

                                    <th>Shortage Hours</th>

                                    <th>Paid Leave</th>

                                    <th>Unpaid Leave</th>

                                    <th>Leave Type</th>

                                    <th>Leave Days</th>

                                    <th>Leave Duration</th>

                                    <th>Holiday</th>

                                    <th>Non Working Day</th>

                                    <th>WFH</th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($reports as $report)
                                    <tr>

                                        {{-- # --}}

                                        <td>
                                            {{ $loop->iteration }}
                                        </td>


                                        {{-- EMPLOYEE --}}

                                        <td>

                                            <strong>
                                                {{ $report['employee_name'] ?? '-' }}
                                            </strong>

                                            @if (isset($report['employee_id']))
                                                <br>
                                            @endif

                                        </td>


                                        {{-- MONTH --}}

                                        <td>
                                            {{ $report['month'] ?? '-' }}
                                        </td>


                                        {{-- DATE --}}

                                        <td>
                                            {{ $report['date'] ?? '-' }}
                                        </td>


                                        {{-- DAY --}}

                                        <td>

                                            {{ \Carbon\Carbon::createFromFormat('d-m-Y', $report['date'])->format('l') }}

                                        </td>


                                        {{-- AVG WORKED HOURS --}}

                                        <td>

                                            <span class="badge bg-primary">

                                                {{ $report['avg_worked_hours'] ?? '0h 0m' }}

                                            </span>

                                        </td>


                                        {{-- PUNCH HOURS --}}

                                        <td>

                                            {{ $report['punch_hours'] ?? '0h 0m' }}

                                        </td>


                                        {{-- ON DUTY HOURS --}}

                                        <td>

                                            {{ $report['on_duty_hours'] ?? '0h 0m' }}

                                        </td>


                                        {{-- SHORTAGE HOURS --}}

                                        <td>

                                            @if (isset($report['shortage_hours']) && $report['shortage_hours'] !== '0h 0m')
                                                <span class="badge bg-danger">

                                                    {{ $report['shortage_hours'] }}

                                                </span>
                                            @else
                                                <span class="badge bg-success">

                                                    0h 0m

                                                </span>
                                            @endif

                                        </td>


                                        {{-- PAID LEAVE --}}

                                        <td>

                                            @if (($report['paid_leave'] ?? 'No') === 'Yes')
                                                <span class="badge bg-success">

                                                    Yes

                                                </span>
                                            @else
                                                <span class="badge bg-secondary">

                                                    No

                                                </span>
                                            @endif

                                        </td>


                                        {{-- UNPAID LEAVE --}}

                                        <td>

                                            @if (($report['unpaid_leave'] ?? 'No') === 'Yes')
                                                <span class="badge bg-warning text-dark">

                                                    Yes

                                                </span>
                                            @else
                                                <span class="badge bg-secondary">

                                                    No

                                                </span>
                                            @endif

                                        </td>


                                        {{-- LEAVE TYPE --}}

                                        <td>

                                            @if (isset($report['leave_type']) && $report['leave_type'] !== '-' && $report['leave_type'] !== null)
                                                <span class="badge bg-info text-dark">

                                                    {{ $report['leave_type'] }}

                                                </span>
                                            @else
                                                <span class="text-muted">

                                                    -

                                                </span>
                                            @endif

                                        </td>


                                        {{-- LEAVE DAYS --}}

                                        <td>

                                            @if (isset($report['leave_days']) && $report['leave_days'] !== '-' && $report['leave_days'] !== null)
                                                <span class="badge bg-secondary">

                                                    {{ $report['leave_days'] }}

                                                </span>
                                            @else
                                                <span class="text-muted">

                                                    -

                                                </span>
                                            @endif

                                        </td>


                                        {{-- LEAVE DURATION --}}

                                        <td>

                                            @if (isset($report['leave_duration']) && $report['leave_duration'] !== '-' && $report['leave_duration'] !== null)
                                                <span class="badge bg-primary">

                                                    {{ $report['leave_duration'] }}

                                                </span>
                                            @else
                                                <span class="text-muted">

                                                    -

                                                </span>
                                            @endif

                                        </td>


                                        {{-- HOLIDAY --}}

                                        <td>

                                            @if (($report['holiday'] ?? 'No') === 'Yes')
                                                <span class="badge bg-info text-dark">

                                                    Yes

                                                </span>
                                            @else
                                                <span class="badge bg-secondary">

                                                    No

                                                </span>
                                            @endif

                                        </td>


                                        {{-- NON WORKING DAY --}}

                                        <td>

                                            @if (($report['non_working_day'] ?? 'No') === 'Yes')
                                                <span class="badge bg-dark">

                                                    Yes

                                                </span>
                                            @else
                                                <span class="badge bg-secondary">

                                                    No

                                                </span>
                                            @endif

                                        </td>


                                        {{-- WFH --}}

                                        <td>

                                            @if (isset($report['wfh']) && $report['wfh'] !== 'No')
                                                <span class="badge bg-primary">

                                                    {{ $report['wfh'] }}

                                                </span>
                                            @else
                                                <span class="badge bg-secondary">

                                                    No

                                                </span>
                                            @endif

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="17" class="text-center py-5">

                                            <div class="text-muted">

                                                <i class="fas fa-calendar-times fa-2x mb-2"></i>

                                                <div>

                                                    No attendance records found.

                                                </div>

                                            </div>

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>
        @else
            {{-- ============================================================
        INITIAL MESSAGE
    ============================================================= --}}

            <div class="card shadow-sm">

                <div class="card-body text-center py-5">

                    <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>

                    <h5>
                        Attendance Report
                    </h5>

                    <p class="text-muted mb-0">

                        Select date range and employee,
                        then click

                        <strong>
                            Go
                        </strong>

                        to generate the attendance matrix.

                    </p>

                </div>

            </div>

        @endif

    </div>


    {{-- ================================================================
CSS


================================================================= --}}

    
    <style>
        .employee-dropdown {
            position: relative;
        }

        .employee-dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            width: 100%;
            z-index: 1050;
            background: #fff;
        }

        .employee-dropdown-menu.show {
            display: block;
        }

        .employee-list {
            max-height: 250px;
            overflow-y: auto;
        }

        .employee-item {
            cursor: pointer;
        }

        .employee-item:hover {
            background-color: #f8f9fa;
        }

        .employee-item .form-check {
            margin-bottom: 0;
        }

        .employee-item .form-check-label {
            cursor: pointer;
        }

        #employeeDropdownButton {
            background-color: #fff;
        }

        #employeeDropdownText {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>


    {{-- ================================================================
JAVASCRIPT


================================================================= --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {


            /*
            |--------------------------------------------------------------------------
            | DATE RANGE
            |--------------------------------------------------------------------------
            */

            const dateRange =
                document.getElementById('dateRange');

            const fromDate =
                document.getElementById('fromDate');

            const toDate =
                document.getElementById('toDate');


            /*
            |--------------------------------------------------------------------------
            | FORMAT DATE
            |--------------------------------------------------------------------------
            */

            function formatDate(date) {

                const year =
                    date.getFullYear();

                const month =
                    String(
                        date.getMonth() + 1
                    ).padStart(2, '0');

                const day =
                    String(
                        date.getDate()
                    ).padStart(2, '0');

                return `${year}-${month}-${day}`;

            }


            /*
            |--------------------------------------------------------------------------
            | SET DATE RANGE
            |--------------------------------------------------------------------------
            */

            function setDateRange(range) {

                const today =
                    new Date();

                today.setHours(
                    0,
                    0,
                    0,
                    0
                );


                let from;
                let to;


                /*
                |--------------------------------------------------------------------------
                | YESTERDAY
                |--------------------------------------------------------------------------
                */

                if (range === 'yesterday') {

                    from =
                        new Date(today);

                    from.setDate(
                        today.getDate() - 1
                    );

                    to =
                        new Date(from);

                }


                /*
                |--------------------------------------------------------------------------
                | THIS WEEK
                |--------------------------------------------------------------------------
                */
                else if (range === 'this_week') {

                    from =
                        new Date(today);

                    const day =
                        today.getDay();

                    const diff =
                        day === 0 ?
                        6 :
                        day - 1;

                    from.setDate(
                        today.getDate() - diff
                    );

                    to =
                        new Date(today);

                }


                /*
                |--------------------------------------------------------------------------
                | LAST WEEK
                |--------------------------------------------------------------------------
                */
                else if (range === 'last_week') {

                    const day =
                        today.getDay();

                    const diff =
                        day === 0 ?
                        6 :
                        day - 1;


                    from =
                        new Date(today);

                    from.setDate(
                        today.getDate() - diff - 7
                    );


                    to =
                        new Date(from);

                    to.setDate(
                        from.getDate() + 6
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | THIS MONTH
                |--------------------------------------------------------------------------
                */
                else if (range === 'this_month') {

                    from =
                        new Date(
                            today.getFullYear(),
                            today.getMonth(),
                            1
                        );

                    to =
                        new Date(
                            today.getFullYear(),
                            today.getMonth() + 1,
                            0
                        );

                }


                /*
                |--------------------------------------------------------------------------
                | LAST MONTH
                |--------------------------------------------------------------------------
                */
                else if (range === 'last_month') {

                    from =
                        new Date(
                            today.getFullYear(),
                            today.getMonth() - 1,
                            1
                        );

                    to =
                        new Date(
                            today.getFullYear(),
                            today.getMonth(),
                            0
                        );

                }


                /*
                |--------------------------------------------------------------------------
                | CUSTOM
                |--------------------------------------------------------------------------
                */
                else {

                    return;

                }


                fromDate.value =
                    formatDate(from);

                toDate.value =
                    formatDate(to);

            }


            /*
            |--------------------------------------------------------------------------
            | DATE RANGE CHANGE
            |--------------------------------------------------------------------------
            */

            function toggleDateFields() {

                const isCustom = dateRange && dateRange.value === 'custom';

                if (fromDate) {
                    fromDate.readOnly = !isCustom;
                }

                if (toDate) {
                    toDate.readOnly = !isCustom;
                }

            }


            if (dateRange) {

                dateRange.addEventListener(
                    'change',
                    function() {

                        if (this.value !== 'custom') {
                            setDateRange(this.value);
                        }

                        toggleDateFields();

                    }
                );

            }


            /*
            |--------------------------------------------------------------------------
            | EMPLOYEE ELEMENTS
            |--------------------------------------------------------------------------
            */

            const dropdownButton =
                document.getElementById(
                    'employeeDropdownButton'
                );

            const dropdownMenu =
                document.getElementById(
                    'employeeDropdownMenu'
                );

            const searchInput =
                document.getElementById(
                    'employeeSearch'
                );

            const selectAll =
                document.getElementById(
                    'selectAllEmployees'
                );

            const employeeCheckboxes =
                document.querySelectorAll(
                    '.employee-checkbox'
                );

            const employeeItems =
                document.querySelectorAll(
                    '.employee-item'
                );

            const dropdownText =
                document.getElementById(
                    'employeeDropdownText'
                );


            /*
            |--------------------------------------------------------------------------
            | OPEN / CLOSE DROPDOWN
            |--------------------------------------------------------------------------
            */

            if (dropdownButton) {

                dropdownButton.addEventListener(
                    'click',
                    function(event) {

                        event.stopPropagation();

                        dropdownMenu.classList.toggle(
                            'show'
                        );


                        if (
                            dropdownMenu.classList.contains(
                                'show'
                            )
                        ) {

                            setTimeout(
                                function() {

                                    if (searchInput) {

                                        searchInput.focus();

                                    }

                                },
                                50
                            );

                        }

                    }
                );

            }


            /*
            |--------------------------------------------------------------------------
            | CLOSE DROPDOWN OUTSIDE CLICK
            |--------------------------------------------------------------------------
            */

            document.addEventListener(
                'click',
                function(event) {

                    const dropdown =
                        document.getElementById(
                            'employeeDropdown'
                        );

                    if (
                        dropdown &&
                        !dropdown.contains(
                            event.target
                        )
                    ) {

                        dropdownMenu.classList.remove(
                            'show'
                        );

                    }

                }
            );


            /*
            |--------------------------------------------------------------------------
            | SEARCH EMPLOYEE
            |--------------------------------------------------------------------------
            */

            if (searchInput) {

                searchInput.addEventListener(
                    'keyup',
                    function() {

                        const search =
                            this.value
                            .toLowerCase()
                            .trim();


                        employeeItems.forEach(
                            function(item) {

                                const name =
                                    item.getAttribute(
                                        'data-name'
                                    ) || '';


                                if (
                                    name.includes(
                                        search
                                    )
                                ) {

                                    item.style.display =
                                        '';

                                } else {

                                    item.style.display =
                                        'none';

                                }

                            }
                        );

                    }
                );

            }


            /*
            |--------------------------------------------------------------------------
            | SELECT ALL
            |--------------------------------------------------------------------------
            */

            if (selectAll) {

                selectAll.addEventListener(
                    'change',
                    function() {

                        employeeCheckboxes.forEach(
                            function(checkbox) {

                                checkbox.checked =
                                    selectAll.checked;

                            }
                        );

                        updateEmployeeText();

                    }
                );

            }


            /*
            |--------------------------------------------------------------------------
            | INDIVIDUAL EMPLOYEE CHECKBOX
            |--------------------------------------------------------------------------
            */

            employeeCheckboxes.forEach(
                function(checkbox) {

                    checkbox.addEventListener(
                        'change',
                        function() {

                            updateSelectAllState();

                            updateEmployeeText();

                        }
                    );

                }
            );


            /*
            |--------------------------------------------------------------------------
            | UPDATE SELECT ALL STATE
            |--------------------------------------------------------------------------
            */

            function updateSelectAllState() {

                if (!selectAll) {
                    return;
                }


                const total =
                    employeeCheckboxes.length;

                const checked =
                    document.querySelectorAll(
                        '.employee-checkbox:checked'
                    ).length;


                if (checked === 0) {

                    selectAll.checked =
                        false;

                    selectAll.indeterminate =
                        false;

                } else if (checked === total) {

                    selectAll.checked =
                        true;

                    selectAll.indeterminate =
                        false;

                } else {

                    selectAll.checked =
                        false;

                    selectAll.indeterminate =
                        true;

                }

            }


            /*
            |--------------------------------------------------------------------------
            | UPDATE DROPDOWN TEXT
            |--------------------------------------------------------------------------
            */

            function updateEmployeeText() {

                if (!dropdownText) {
                    return;
                }


                const total =
                    employeeCheckboxes.length;

                const checked =
                    document.querySelectorAll(
                        '.employee-checkbox:checked'
                    ).length;


                if (checked === 0) {

                    dropdownText.textContent =
                        'Select Employee';

                    return;

                }


                if (checked === total) {

                    dropdownText.textContent =
                        'Select All';

                    return;

                }


                const names = [];


                employeeCheckboxes.forEach(
                    function(checkbox) {

                        if (checkbox.checked) {

                            const label =
                                document.querySelector(
                                    'label[for="' +
                                    checkbox.id +
                                    '"]'
                                );


                            if (label) {

                                names.push(
                                    label.textContent.trim()
                                );

                            }

                        }

                    }
                );


                if (names.length <= 2) {

                    dropdownText.textContent =
                        names.join(', ');

                } else {

                    dropdownText.textContent =
                        names.length +
                        ' Employees Selected';

                }

            }


            /*
            |--------------------------------------------------------------------------
            | INITIAL SELECT ALL
            |--------------------------------------------------------------------------
            */

            const hasEmployeeParameter =
                @json(request()->has('employee'));


            if (!hasEmployeeParameter) {

                employeeCheckboxes.forEach(
                    function(checkbox) {

                        checkbox.checked =
                            true;

                    }
                );

            }


            /*
            |--------------------------------------------------------------------------
            | INITIAL DATE RANGE
            |--------------------------------------------------------------------------
            */

            if (dateRange) {

                const currentRange =
                    dateRange.value;

                if (
                    currentRange === 'yesterday' ||
                    currentRange === 'this_week' ||
                    currentRange === 'last_week' ||
                    currentRange === 'this_month' ||
                    currentRange === 'last_month'
                ) {

                    setDateRange(
                        currentRange
                    );

                }

                toggleDateFields();

            }


            /*
            |--------------------------------------------------------------------------
            | INITIAL EMPLOYEE STATE
            |--------------------------------------------------------------------------
            */

            updateSelectAllState();

            updateEmployeeText();

        });
    </script>


@endsection