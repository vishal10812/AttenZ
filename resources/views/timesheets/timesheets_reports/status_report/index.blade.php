@extends('layouts.app')

@section('title', 'Weekly Status Report')

@push('styles')
    <style>
        .tsst-wrap {
            max-width: 1560px;
            margin: 0 auto;
        }

        .tsst-hero {
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 55%, #2563eb 100%);
            color: #ffffff;
            border-radius: 18px;
            padding: 20px 26px;
            margin-bottom: 18px;
            box-shadow: 0 12px 30px rgba(30, 58, 138, 0.22);
            position: relative;
            overflow: hidden;
        }

        .tsst-hero::before {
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

        .tsst-header-bar {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .tsst-title-group {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .tsst-title-icon {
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

        .tsst-hero-badge {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #bfdbfe;
            margin-bottom: 2px;
        }

        .tsst-card {
            background: #ffffff;
            border: 1px solid #dbe3ef;
            border-top: 3px solid #2563eb;
            border-radius: 16px;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.05);
            overflow: visible;
        }

        .tsst-card-header {
            padding: 14px 20px;
            border-bottom: 1px solid #eef2f6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .tsst-card-body {
            padding: 18px 20px;
        }

        .tsst-label {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
            margin-bottom: 6px;
            display: block;
        }

        .tsst-input,
        .tsst-dropdown-btn {
            height: 40px;
            font-size: 13.5px;
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            background-color: #ffffff;
            color: #0f172a;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .tsst-input:focus,
        .tsst-dropdown-btn:focus {
            border-color: #2563eb !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important;
        }

        .tsst-dropdown-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 12px;
            font-weight: 500;
        }

        .tsst-dropdown-btn:hover {
            background-color: #f8fafc;
            border-color: #94a3b8 !important;
            color: #0f172a;
        }

        .tsst-dropdown-menu {
            width: 100%;
            max-height: 270px;
            overflow-y: auto;
            border-radius: 12px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.12) !important;
            z-index: 9999 !important;
        }

        .tsst-dropdown-menu .form-check {
            margin-bottom: 6px;
        }

        .tsst-dropdown-menu label {
            cursor: pointer;
            font-size: 13px;
        }

        .tsst-kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            margin-top: 18px;
        }

        .tsst-kpi-card {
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

        .tsst-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.08);
        }

        .tsst-kpi-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .tsst-table-card {
            background: #ffffff;
            border: 1px solid #dbe3ef;
            border-top: 3px solid #2563eb;
            border-radius: 16px;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            margin-top: 18px;
        }

        .tsst-table-scroll {
            max-height: 62vh;
            overflow: auto;
        }

        .tsst-table thead th {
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

        .tsst-table thead th:first-child,
        .tsst-table tbody td:first-child {
            position: sticky;
            left: 0;
            z-index: 3;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
        }

        .tsst-table thead th:first-child {
            z-index: 4;
            background: #f8fafc !important;
        }

        .tsst-table tbody td {
            padding: 11px 14px;
            font-size: 13px;
            vertical-align: middle;
            white-space: nowrap;
            border-color: #f1f5f9;
            color: #1e293b;
        }

        .tsst-table tbody tr:hover {
            background-color: #f8fbff;
        }

        .tsst-avatar {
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

        .tsst-empty-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: #eff6ff;
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        /* Dark Theme Support */
        body.dashboard-dark .tsst-card,
        body.dashboard-dark .tsst-table-card,
        body.dashboard-dark .tsst-kpi-card {
            background: #111c33 !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .tsst-card .text-dark,
        body.dashboard-dark .tsst-kpi-card .text-dark,
        body.dashboard-dark .tsst-table-card .text-dark {
            color: #f1f5f9 !important;
        }

        body.dashboard-dark .tsst-card .text-muted,
        body.dashboard-dark .tsst-kpi-card .text-muted,
        body.dashboard-dark .tsst-table-card .text-muted {
            color: #94a3b8 !important;
        }

        body.dashboard-dark .tsst-card-header {
            background: #0d1629 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .tsst-label {
            color: #94a3b8 !important;
        }

        body.dashboard-dark .tsst-dropdown-btn,
        body.dashboard-dark .tsst-input {
            background-color: #0b1324 !important;
            border-color: rgba(148, 163, 184, 0.25) !important;
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .tsst-table thead th,
        body.dashboard-dark .tsst-table thead th:first-child {
            background: #0b1324 !important;
            color: #94a3b8 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .tsst-table tbody td {
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.12) !important;
        }

        body.dashboard-dark .tsst-table tbody td:first-child {
            background: #111c33 !important;
            border-right-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .tsst-table tbody tr:hover {
            background-color: rgba(37, 99, 235, 0.08) !important;
        }

        body.dashboard-dark .tsst-empty-icon {
            background: rgba(37, 99, 235, 0.18);
            color: #60a5fa;
        }
    </style>
@endpush

@section('content')

    <div class="container-fluid tsst-wrap py-2">

        {{-- Header Banner --}}
        <div class="tsst-hero">
            <div class="tsst-header-bar">
                <div class="tsst-title-group">
                    <span class="tsst-title-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </span>
                    <div>
                        <div class="tsst-hero-badge">
                            <i class="fa-solid fa-list-check me-1"></i> Weekly Compliance
                        </div>
                        <h4 class="mb-0 fw-bold text-white">Weekly Status Report</h4>
                        <p class="mb-0" style="font-size: 12.5px; color: rgba(255,255,255,0.82);">
                            Track weekly timesheet submission and approval status across employees
                        </p>
                    </div>
                </div>

                <div>
                    <a href="{{ route('attendance-reports.punch-report.export', request()->query()) }}"
                        class="btn btn-light text-success btn-sm fw-bold px-3 py-2 rounded-3 shadow-sm">
                        <i class="fa-solid fa-file-excel me-1"></i>
                        Export Excel
                    </a>
                </div>
            </div>
        </div>

        <div class="tsst-card">
            <div class="tsst-card-header">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-sliders text-primary"></i>
                    <span class="fw-semibold text-dark" style="font-size: 14px;">Report Filters</span>
                </div>
                <span class="text-muted" style="font-size: 12px;">
                    Filter by employee, date range &amp; submission status
                </span>
            </div>

            <div class="tsst-card-body">


            {{-- Filters --}}

            <form method="GET"
                  action="{{ route('timesheet.status-report') }}">


<div class="row g-3 align-items-end">

                    {{-- Employee --}}
                    <div class="col-lg-3 col-md-6">
                        <label class="tsst-label">Employee</label>
                        <div class="dropdown">
                            <button class="btn dropdown-toggle w-100 text-start tsst-dropdown-btn"
                                type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                                Select Employee
                            </button>

                            <div class="dropdown-menu p-3 tsst-dropdown-menu">
                                {{-- Search Employee --}}
                                <div class="mb-2">
                                    <input type="text" class="form-control form-control-sm" id="search_employee"
                                        placeholder="Search employee..." autocomplete="off">
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="select_all_employee" checked>
                                    <label class="form-check-label fw-bold" for="select_all_employee">Select All</label>
                                </div>

                                <hr class="my-2">

                                @foreach ($employees as $employee)
                                    <div class="form-check employee-item">
                                        <input class="form-check-input employee_checkbox" type="checkbox"
                                            id="status_emp_{{ $employee->id }}"
                                            name="employee[]" value="{{ $employee->id }}" checked>
                                        <label class="form-check-label" for="status_emp_{{ $employee->id }}">
                                            {{ $employee->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Start Date --}}
                    <div class="col-lg-2 col-md-6">
                        <label class="tsst-label">Start Date</label>
                        <input type="date" id="fromDate" name="start_date"
                            class="form-control tsst-input" value="{{ request('start_date') }}">
                    </div>

                    {{-- End Date --}}
                    <div class="col-lg-2 col-md-6">
                        <label class="tsst-label">End Date</label>
                        <input type="date" id="toDate" name="end_date"
                            class="form-control tsst-input" value="{{ request('end_date') }}">
                    </div>

                    {{-- Date Range --}}
                    <div class="col-lg-2 col-md-6">
                        <label class="tsst-label">Date Range</label>


                        <select name="date_range" id="dateRange" class="form-select tsst-input compact-btn">

    <option value="custom">
        Custom
    </option>

    <option value="today">
        Today
    </option>

    <option value="this_week">
        This Week
    </option>

    <option value="last_two_weeks" selected>
        Last Two Weeks
    </option>

    <option value="this_month">
        This Month
    </option>

    <option value="last_month">
        Last Month
    </option>

    <option value="last_two_months">
        Last Two Months
    </option>

</select>


                    </div>



                    {{-- Status --}}
                    <div class="col-lg-3 col-md-6">
                        <label class="tsst-label">Status</label>
                        <div class="dropdown">
                            <button class="btn dropdown-toggle w-100 text-start tsst-dropdown-btn"
                                type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                                Select Status
                            </button>

                            <div class="dropdown-menu p-3 tsst-dropdown-menu">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="select_all_status" checked>
                                    <label class="form-check-label fw-bold" for="select_all_status">Select All</label>
                                </div>

                                <hr class="my-2">

                                @php
                                    $statusList = ['Draft', 'Submitted', 'Approved', 'Rejected', 'Not Submitted'];
                                @endphp

                                @foreach ($statusList as $status)
                                    <div class="form-check">
                                        <input class="form-check-input status_checkbox" type="checkbox"
                                            id="ts_status_{{ \Illuminate\Support\Str::slug($status) }}"
                                            name="status[]" value="{{ $status }}" checked>
                                        <label class="form-check-label"
                                            for="ts_status_{{ \Illuminate\Support\Str::slug($status) }}">
                                            {{ $status }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Buttons --}}
                    <div class="col-12 d-flex align-items-center gap-2 pt-1">
                        <button type="submit" name="search" value="1"
                            class="btn btn-primary fw-semibold px-4 rounded-3 d-inline-flex align-items-center justify-content-center"
                            style="height: 40px;">
                            <i class="fa-solid fa-magnifying-glass me-2"></i>
                            Search
                        </button>

                        <a href="{{ route('timesheet.status-report') }}"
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



        {{-- Report Table --}}
        @if (count($report))

            @php
                $approvedCells = 0;
                $notSubmittedCells = 0;
                foreach ($report as $empRow) {
                    foreach ($weeks as $wk) {
                        $st = strtolower($empRow['status'][$wk['label']] ?? 'not submitted');
                        if ($st === 'approved') {
                            $approvedCells++;
                        } elseif ($st === 'not submitted') {
                            $notSubmittedCells++;
                        }
                    }
                }
            @endphp

            {{-- Summary KPI Grid --}}
            <div class="tsst-kpi-grid">
                <div class="tsst-kpi-card">
                    <span class="tsst-kpi-icon bg-primary-subtle text-primary">
                        <i class="fa-solid fa-users"></i>
                    </span>
                    <div>
                        <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Employees Shown</div>
                        <div class="fw-bold text-dark" style="font-size: 18px;">{{ count($report) }}</div>
                    </div>
                </div>

                <div class="tsst-kpi-card">
                    <span class="tsst-kpi-icon bg-info-subtle text-info">
                        <i class="fa-solid fa-calendar-week"></i>
                    </span>
                    <div>
                        <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Weeks Covered</div>
                        <div class="fw-bold text-dark" style="font-size: 18px;">{{ count($weeks) }}</div>
                    </div>
                </div>

                <div class="tsst-kpi-card">
                    <span class="tsst-kpi-icon bg-success-subtle text-success">
                        <i class="fa-solid fa-circle-check"></i>
                    </span>
                    <div>
                        <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Approved Weeks</div>
                        <div class="fw-bold text-dark" style="font-size: 18px;">{{ number_format($approvedCells) }}</div>
                    </div>
                </div>

                <div class="tsst-kpi-card">
                    <span class="tsst-kpi-icon bg-danger-subtle text-danger">
                        <i class="fa-solid fa-circle-exclamation"></i>
                    </span>
                    <div>
                        <div class="text-muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Not Submitted</div>
                        <div class="fw-bold text-dark" style="font-size: 18px;">{{ number_format($notSubmittedCells) }}</div>
                    </div>
                </div>
            </div>

            <div class="tsst-table-card">
                <div class="table-responsive tsst-table-scroll">
                    <table class="table table-hover mb-0 tsst-table">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                @foreach ($weeks as $week)
                                    <th class="text-center">{{ $week['label'] }}</th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($report as $employee)
                                @php
                                    $empName = $employee['name'] ?? '-';
                                    $empInitial = strtoupper(mb_substr(trim($empName), 0, 1)) ?: 'U';
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="tsst-avatar">{{ $empInitial }}</span>
                                            <span class="fw-semibold text-dark">{{ $empName }}</span>
                                        </div>
                                    </td>



                          @foreach($weeks as $week)

<td class="text-center">

@php
$status = strtolower(
    $employee['status'][$week['label']] ?? 'not submitted'
);
@endphp


                                            @if ($status == 'approved')
                                                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1 fw-semibold">
                                                    Approved
                                                </span>
                                            @elseif ($status == 'submitted')
                                                <span class="badge rounded-pill bg-info-subtle text-info px-3 py-1 fw-semibold">
                                                    Submitted
                                                </span>
                                            @elseif ($status == 'not submitted')
                                                <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-1 fw-semibold">
                                                    Not Submitted
                                                </span>
                                            @elseif ($status == 'draft')
                                                <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1 fw-semibold">
                                                    Draft
                                                </span>
                                            @elseif ($status == 'rejected')
                                                <span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-1 fw-semibold">
                                                    Rejected
                                                </span>
                                            @else
                                                <span class="badge rounded-pill bg-secondary-subtle text-secondary px-3 py-1 fw-semibold">
                                                    {{ ucfirst($status) }}
                                                </span>
                                            @endif


                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        @else

            <div class="tsst-card mt-3">
                <div class="tsst-card-body text-center py-5">
                    <div class="tsst-empty-icon mb-3">
                        <i class="fa-regular fa-calendar-xmark"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">No Data Found</h5>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">
                        Try adjusting the employee, date range, or status filters and click <strong>Search</strong>.
                    </p>
                </div>
            </div>

        @endif

    </div>


<script>


document.getElementById('select_all_employee')
.addEventListener('change',function(){


document.querySelectorAll('.employee_checkbox')
.forEach(function(item){

item.checked=this.checked;

},this);


});


// Search Employee
const searchEmployee = document.getElementById('search_employee');

if (searchEmployee) {
    searchEmployee.addEventListener('input', function () {
        const searchValue = this.value.toLowerCase().trim();

        document.querySelectorAll('.employee-item').forEach(function (item) {
            const employeeName = item
                .querySelector('.form-check-label')
                .textContent.toLowerCase()
                .trim();

            item.style.display = employeeName.includes(searchValue) ? '' : 'none';
        });
    });
}





document.getElementById('select_all_status')
.addEventListener('change',function(){


document.querySelectorAll('.status_checkbox')
.forEach(function(item){

item.checked=this.checked;

},this);


});

// date range


document.addEventListener('DOMContentLoaded', function () {

    let dateRange = document.getElementById('dateRange');
    let fromDate = document.getElementById('fromDate');
    let toDate = document.getElementById('toDate');


    if(!dateRange || !fromDate || !toDate){
        return;
    }



    function formatDate(date){

        let year = date.getFullYear();
        let month = String(date.getMonth()+1).padStart(2,'0');
        let day = String(date.getDate()).padStart(2,'0');

        return `${year}-${month}-${day}`;
    }



    function setDate(start,end){

        fromDate.value = formatDate(start);
        toDate.value = formatDate(end);

    }



    dateRange.addEventListener('change', function(){


        let range = this.value;

        let today = new Date();



        // Today
        if(range === "today"){

            setDate(today,today);

        }



        // This Week
        else if(range === "this_week"){


            let day = today.getDay();

            let diff = day === 0 ? 6 : day-1;


            let start = new Date(today);

            start.setDate(today.getDate()-diff);



            let end = new Date(start);

            end.setDate(start.getDate()+6);



            setDate(start,end);

        }



        // Last Two Weeks
        else if(range === "last_two_weeks"){


            let day = today.getDay();

            let diff = day === 0 ? 6 : day-1;



            // Current week Monday

            let currentWeekStart = new Date(today);

            currentWeekStart.setDate(
                today.getDate()-diff
            );



            // 2 week back Monday

            let start = new Date(currentWeekStart);

            start.setDate(
                currentWeekStart.getDate()-14
            );



            // Current week Sunday

            let end = new Date(currentWeekStart);

            end.setDate(
                currentWeekStart.getDate()+6
            );


            setDate(start,end);

        }




        // This Month
        else if(range === "this_month"){


            let start = new Date(
                today.getFullYear(),
                today.getMonth(),
                1
            );


            let end = new Date(
                today.getFullYear(),
                today.getMonth()+1,
                0
            );


            setDate(start,end);

        }





        // Last Month
        else if(range === "last_month"){


            let start = new Date(
                today.getFullYear(),
                today.getMonth()-1,
                1
            );


            let end = new Date(
                today.getFullYear(),
                today.getMonth(),
                0
            );


            setDate(start,end);

        }





        // Last Two Months
        else if(range === "last_two_months"){


            let start = new Date(
                today.getFullYear(),
                today.getMonth()-2,
                1
            );


            let end = new Date(
                today.getFullYear(),
                today.getMonth()+1,
                0
            );


            setDate(start,end);

        }





        // Custom
        else{


            fromDate.value = "";
            toDate.value = "";

        }


    });



    // Default Last Two Weeks

    dateRange.value = "last_two_weeks";

    dateRange.dispatchEvent(
        new Event('change')
    );


});





</script>

@endsection
