@extends('layouts.app')

@section('title', 'Punch Report | Unibs Tools')

@push('styles')
    <style>
        .table tbody tr td,
        .table thead tr th {
            padding: .3rem .5rem;
            font-size: 13px;
            vertical-align: middle;
        }
    </style>
@endpush

@section('content')
    <div class="container mt-4">

        @include('partials.message')

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap">
                <h5 class="mb-0 fw-semibold text-primary">
                    Employee Punch Report
                </h5>

                <a href="{{ route('attendance-reports.punch-report.export', request()->query()) }}"
                    class="btn btn-success btn-sm">
                    <i class="fa fa-file-excel me-1"></i>
                    Export
                </a>
            </div>

            {{-- FILTERS --}}
            <div class="card filter-card border-0 mb-3">

                <div class="card-body py-2">

                    <form method="GET" action="{{ route('attendance-reports.punch-report.index') }}" id="filterForm">

                        @csrf

                        <div class="row align-items-end">

                            {{-- EMPLOYEE --}}
                            <div class="col-lg-4 col-md-6">

                                <label class="filter-label">
                                    Employee
                                </label>

                                <div class="dropdown">

                                    <button type="button" class="form-select compact-input text-start"
                                        id="employeeDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        Select Employees
                                    </button>

                                    <div class="dropdown-menu p-2 shadow"
                                        style="width: 100%; max-height: 350px; overflow-y: auto;"
                                        onclick="event.stopPropagation();">

                                        {{-- SELECT ALL --}}
                                        <div class="form-check border-bottom pb-2 mb-2">

                                            <input type="checkbox" class="form-check-input" id="selectAllEmployees">

                                            <label class="form-check-label fw-semibold" for="selectAllEmployees">

                                                Select All

                                            </label>

                                        </div>

                                        {{-- SEARCH --}}
                                        <div class="mb-2">

                                            <input type="text" id="employeeSearch" class="form-control form-control-sm"
                                                placeholder="Search employee...">

                                        </div>

                                        {{-- EMPLOYEE LIST --}}
                                        <div id="employeeList">

                                            @foreach ($employees as $employee)
                                                <div class="form-check employee-item">

                                                    <input type="checkbox" class="form-check-input employee-checkbox"
                                                        name="employee[]" value="{{ $employee->id }}"
                                                        id="employee_{{ $employee->id }}"
                                                        {{ empty(request('employee')) || in_array($employee->id, (array) request('employee')) ? 'checked' : '' }}>

                                                    <label class="form-check-label" for="employee_{{ $employee->id }}">

                                                        {{ $employee->name }}

                                                    </label>

                                                </div>
                                            @endforeach

                                        </div>

                                    </div>

                                </div>

                            </div>

                            {{-- FROM DATE --}}

                            <div class="col-lg-2 col-md-6"> <label class="filter-label"> From Date
                                </label> <input type="date" name="from_date"
                                    class="form-control compact-input filter-input" value="{{ request('from_date') }}">
                            </div> {{-- TO DATE --}} <div class="col-lg-2 col-md-6"> <label class="filter-label"> To
                                    Date </label> <input type="date" name="to_date"
                                    class="form-control compact-input filter-input" value="{{ request('to_date') }}"> </div>
                            {{-- DATE RANGE --}} <div class="col-lg-2 col-md-6"> <label class="filter-label"> Date Range
                                </label> <select name="date_range" id="dateRange" class="form-select compact-btn">
                                    <option value="custom" {{ request('date_range') == 'custom' ? 'selected' : '' }}> Custom
                                    </option>
                                    <option value="today" {{ request('date_range') == 'today' ? 'selected' : '' }}> Today
                                    </option>
                                    <option value="this_week" {{ request('date_range') == 'this_week' ? 'selected' : '' }}>
                                        This Week </option>
                                    <option value="last_two_weeks"
                                        {{ request('date_range', 'last_two_weeks') == 'last_two_weeks' ? 'selected' : '' }}>
                                        Last Two Weeks </option>
                                    <option value="this_month"
                                        {{ request('date_range') == 'this_month' ? 'selected' : '' }}> This Month </option>
                                    <option value="last_month"
                                        {{ request('date_range') == 'last_month' ? 'selected' : '' }}> Last Month </option>
                                    <option value="last_two_months"
                                        {{ request('date_range') == 'last_two_months' ? 'selected' : '' }}> Last Two Months
                                    </option>
                                </select>
                            </div>

                            {{-- SEARCH --}}
                            <div class="col-lg-1 col-md-2 col-2 mb-1 text-center">

                                <button type="submit" id="searchBtn" class="btn btn-primary compact-search btn-sm">

                                    <i class="fa fa-search"></i>
                                    Search

                                </button>

                            </div>

                            {{-- RESET --}}
                            <div class="col-lg-1 col-md-2 col-2 mb-1 text-center">

                                <a href="{{ route('attendance-reports.punch-report.index') }}"
                                    class="btn btn-secondary compact-reset btn-sm">

                                    <i class="fa fa-rotate"></i>
                                    Reset

                                </a>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

            <hr class="my-0">

            @if (request()->filled('from_date') || request()->filled('to_date') || request()->filled('employee'))


                <div class="row g-2">

                    @forelse($reports as $report)
                        <div class="col-12">

                            <div class="card sales-card border-0">

                                <div class="card-body">
                                    <div class="row align-items-center g-2">

                                        <!-- Employee -->
                                        <div class="col-lg-3">
                                            <h6 class="sales-name mb-1">
                                                {{ $report['user']->name }}
                                            </h6>

                                        </div>

                                        <!-- Attendance -->
                                        <div class="col-lg-6">
                                            <div class="d-flex flex-wrap gap-2">

                                                <span class="mini-badge">
                                                    <i class="fa fa-calendar text-primary"></i>
                                                    {{ $report['attendance_date']->format('d-M-Y') }}
                                                </span>

                                                <span class="mini-badge">
                                                    <i class="fa fa-sign-in-alt text-success"></i>
                                                    First In :
                                                    {{ optional($report['first_in'])->format('h:i A') ?? '-' }}
                                                </span>

                                                <span class="mini-badge">
                                                    <i class="fa fa-sign-out-alt text-danger"></i>
                                                    Last Out :
                                                    {{ optional($report['last_out'])->format('h:i A') ?? '-' }}
                                                </span>

                                                <span class="mini-badge">
                                                    <i class="fa fa-clock text-warning"></i>
                                                    {{ $report['working_hours'] }}
                                                </span>

                                            </div>
                                        </div>

                                        <!-- Button -->
                                        <div class="col-lg-3 text-lg-end">
                                            @if (count($report['sessions']))
                                                <button class="btn btn-sm btn-outline-primary" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#sessions{{ $loop->index }}"
                                                    aria-expanded="false" aria-controls="sessions{{ $loop->index }}">
                                                    <i class="fa fa-eye"></i>
                                                    Details ({{ count($report['sessions']) }})
                                                </button>
                                            @endif
                                        </div>

                                    </div>

                                    @if (count($report['sessions']))
                                        <div class="collapse mt-3" id="sessions{{ $loop->index }}">
                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered table-hover align-middle mb-0">

                                                    <thead class="table-light">
                                                        <tr>
                                                            <th width="35%">Punch In</th>
                                                            <th width="35%">Punch Out</th>
                                                            <th width="30%">Duration</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                        @foreach ($report['sessions'] as $session)
                                                            <tr>
                                                                <td>{{ $session['in']->format('h:i:s A') }}</td>

                                                                <td>
                                                                    {{ optional($session['out'])->format('h:i:s A') ?? '-' }}
                                                                </td>

                                                                <td>
                                                                    @php
                                                                        $totalMinutes = $session['minutes'];

                                                                        $hours = floor($totalMinutes / 60);
                                                                        $minutes = floor($totalMinutes % 60);
                                                                        $seconds = round(
                                                                            ($totalMinutes - floor($totalMinutes)) * 60,
                                                                        );
                                                                    @endphp

                                                                    {{ $hours }}h {{ $minutes }}m
                                                                    {{ $seconds }}s
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>

                                                </table>
                                            </div>
                                        </div>
                                    @endif

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="alert alert-warning text-center">

                                No punch report found.

                            </div>

                        </div>
                    @endforelse

                </div>

            @endif

        </div>

    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            // SEARCH
            $('.search-box').on('keyup', function() {

                let value = $(this).val().toLowerCase();
                let target = $(this).data('target');

                $(target).each(function() {

                    $(this).toggle(
                        $(this).text().toLowerCase().includes(value)
                    );

                });

            });

            $('.select-all-checkbox').on('change', function() {

                let target = $(this).data('target');
                let checked = $(this).is(':checked');

                $(target).prop('checked', checked);

            });

            // UPDATE SELECT ALL STATUS
            function updateSelectAll(target, selectAll) {

                let total = $(target).length;
                let checked = $(target + ':checked').length;

                $(selectAll).prop(
                    'checked',
                    total > 0 && total === checked
                );
            }

            updateSelectAll(
                '.createdby-checkbox',
                '#selectAllCreatedBy'
            );

            $(document).on(
                'change',
                '.createdby-checkbox',
                function() {
                    updateSelectAll(
                        '.createdby-checkbox',
                        '#selectAllCreatedBy'
                    );
                }
            );
        });
    </script>

    // date

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const dateRange = document.getElementById('dateRange');
            const fromDate = document.querySelector('input[name="from_date"]');
            const toDate = document.querySelector('input[name="to_date"]');
            const searchBtn = document.getElementById('searchBtn');


            // =====================================================
            // FORMAT DATE
            // =====================================================
            function formatDate(date) {

                const year = date.getUTCFullYear();

                const month = String(
                    date.getUTCMonth() + 1
                ).padStart(2, '0');

                const day = String(
                    date.getUTCDate()
                ).padStart(2, '0');

                return `${year}-${month}-${day}`;
            }


            // =====================================================
            // GET TODAY - UTC DATE
            // =====================================================
            function getToday() {

                return new Date();
            }


            // =====================================================
            // GET MONDAY
            // =====================================================
            function getMonday(date) {

                const result = new Date(date);

                const day = result.getUTCDay();

                const difference =
                    day === 0 ?
                    -6 :
                    1 - day;

                result.setUTCDate(
                    result.getUTCDate() + difference
                );

                return result;
            }


            // =====================================================
            // APPLY DATE RANGE
            // =====================================================
            function applyDateRange() {

                const today = getToday();

                let from = '';
                let to = '';


                switch (dateRange.value) {


                    // =================================================
                    // TODAY
                    // =================================================
                    case 'today':

                        from = formatDate(today);
                        to = formatDate(today);

                        break;


                        // =================================================
                        // THIS WEEK
                        // Monday -> Sunday
                        // =================================================
                    case 'this_week':

                        const thisWeekMonday =
                            getMonday(today);

                        const thisWeekSunday =
                            new Date(thisWeekMonday);

                        thisWeekSunday.setUTCDate(
                            thisWeekSunday.getUTCDate() + 6
                        );

                        from = formatDate(thisWeekMonday);
                        to = formatDate(thisWeekSunday);

                        break;


                        // =================================================
                        // LAST TWO WEEKS
                        // Previous 2 complete weeks
                        // =================================================
                    case 'last_two_weeks':

                        const currentWeekMonday =
                            getMonday(today);

                        const twoWeeksStart =
                            new Date(currentWeekMonday);

                        twoWeeksStart.setUTCDate(
                            twoWeeksStart.getUTCDate() - 14
                        );

                        const lastWeekSunday =
                            new Date(currentWeekMonday);

                        lastWeekSunday.setUTCDate(
                            lastWeekSunday.getUTCDate() - 1
                        );

                        from = formatDate(twoWeeksStart);
                        to = formatDate(lastWeekSunday);

                        break;


                        // =================================================
                        // THIS MONTH
                        // =================================================
                    case 'this_month':

                        const firstDayOfThisMonth =
                            new Date(
                                Date.UTC(
                                    today.getUTCFullYear(),
                                    today.getUTCMonth(),
                                    1
                                )
                            );

                        const lastDayOfThisMonth =
                            new Date(
                                Date.UTC(
                                    today.getUTCFullYear(),
                                    today.getUTCMonth() + 1,
                                    0
                                )
                            );

                        from = formatDate(firstDayOfThisMonth);
                        to = formatDate(lastDayOfThisMonth);

                        break;


                        // =================================================
                        // LAST MONTH
                        // =================================================
                    case 'last_month':

                        const firstDayOfLastMonth =
                            new Date(
                                Date.UTC(
                                    today.getUTCFullYear(),
                                    today.getUTCMonth() - 1,
                                    1
                                )
                            );

                        const lastDayOfLastMonth =
                            new Date(
                                Date.UTC(
                                    today.getUTCFullYear(),
                                    today.getUTCMonth(),
                                    0
                                )
                            );

                        from = formatDate(firstDayOfLastMonth);
                        to = formatDate(lastDayOfLastMonth);

                        break;


                        // =================================================
                        // LAST TWO MONTHS
                        // =================================================
                    case 'last_two_months':

                        const firstDayOfTwoMonthsAgo =
                            new Date(
                                Date.UTC(
                                    today.getUTCFullYear(),
                                    today.getUTCMonth() - 2,
                                    1
                                )
                            );

                        const lastDayOfLastMonthForTwoMonths =
                            new Date(
                                Date.UTC(
                                    today.getUTCFullYear(),
                                    today.getUTCMonth(),
                                    0
                                )
                            );

                        from = formatDate(firstDayOfTwoMonthsAgo);
                        to = formatDate(
                            lastDayOfLastMonthForTwoMonths
                        );

                        break;


                        // =================================================
                        // CUSTOM
                        // =================================================
                    case 'custom':

                        toggleSearchButton();

                        return;


                        // =================================================
                        // DEFAULT
                        // =================================================
                    default:

                        fromDate.value = '';
                        toDate.value = '';

                        toggleSearchButton();

                        return;
                }


                // =====================================================
                // SET FROM / TO DATE
                // =====================================================

                fromDate.value = from;
                toDate.value = to;

                toggleSearchButton();
            }


            // =====================================================
            // SEARCH BUTTON
            // =====================================================
            function toggleSearchButton() {

                const from =
                    fromDate.value.trim();

                const to =
                    toDate.value.trim();

                searchBtn.disabled = !(
                    from !== '' &&
                    to !== ''
                );
            }


            // =====================================================
            // DATE RANGE CHANGE
            // =====================================================
            dateRange.addEventListener(
                'change',
                function() {

                    applyDateRange();

                }
            );


            // =====================================================
            // MANUAL FROM DATE CHANGE
            // =====================================================
            fromDate.addEventListener(
                'change',
                function() {

                    dateRange.value = 'custom';

                    toggleSearchButton();

                }
            );


            // =====================================================
            // MANUAL TO DATE CHANGE
            // =====================================================
            toDate.addEventListener(
                'change',
                function() {

                    dateRange.value = 'custom';

                    toggleSearchButton();

                }
            );


            // =====================================================
            // DEFAULT = LAST TWO WEEKS
            // =====================================================

            const urlParams =
                new URLSearchParams(
                    window.location.search
                );

            if (!urlParams.has('date_range')) {

                dateRange.value =
                    'last_two_weeks';

            }


            // =====================================================
            // INITIAL LOAD
            // =====================================================

            if (dateRange.value !== 'custom') {

                applyDateRange();

            } else {

                toggleSearchButton();

            }

        });
    </script>






    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const searchBtn = document.getElementById('searchBtn');

            document.querySelectorAll(
                '[name="from_date"],[name="to_date"]'
            ).forEach(function(element) {

                element.addEventListener('input', toggleSearchButton);
                element.addEventListener('change', toggleSearchButton);

            });

            toggleSearchButton();
        });
    </script>

    <script>
        function toggleSearchButton() {

            let fromDate = document.querySelector('[name="from_date"]').value.trim();
            let toDate = document.querySelector('[name="to_date"]').value.trim();

            let enable =
                (fromDate !== '' && toDate !== '');

            searchBtn.disabled = !enable;
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const selectAll = document.getElementById('selectAllEmployees');
            const employeeCheckboxes = document.querySelectorAll('.employee-checkbox');
            const employeeSearch = document.getElementById('employeeSearch');
            const employeeDropdown = document.getElementById('employeeDropdown');

            /*
            |--------------------------------------------------------------------------
            | SELECT ALL - DEFAULT CHECKED
            |--------------------------------------------------------------------------
            */

            function updateSelectAll() {

                const total = employeeCheckboxes.length;

                const checked = document.querySelectorAll(
                    '.employee-checkbox:checked'
                ).length;

                selectAll.checked = total > 0 && total === checked;

                updateEmployeeButton();
            }


            /*
            |--------------------------------------------------------------------------
            | SELECT ALL CLICK
            |--------------------------------------------------------------------------
            */

            selectAll.addEventListener('change', function() {

                employeeCheckboxes.forEach(function(checkbox) {

                    checkbox.checked = selectAll.checked;

                });

                updateEmployeeButton();

            });


            /*
            |--------------------------------------------------------------------------
            | INDIVIDUAL EMPLOYEE CHECKBOX
            |--------------------------------------------------------------------------
            */

            employeeCheckboxes.forEach(function(checkbox) {

                checkbox.addEventListener('change', function() {

                    updateSelectAll();

                });

            });


            /*
            |--------------------------------------------------------------------------
            | EMPLOYEE SEARCH
            |--------------------------------------------------------------------------
            */

            employeeSearch.addEventListener('input', function() {

                const searchValue = this.value
                    .toLowerCase()
                    .trim();

                document.querySelectorAll('.employee-item').forEach(function(item) {

                    const employeeName = item
                        .querySelector('label')
                        .textContent
                        .toLowerCase();

                    if (employeeName.includes(searchValue)) {

                        item.style.display = '';

                    } else {

                        item.style.display = 'none';

                    }

                });

            });


            /*
            |--------------------------------------------------------------------------
            | BUTTON TEXT
            |--------------------------------------------------------------------------
            */

            function updateEmployeeButton() {

                const selected = document.querySelectorAll(
                    '.employee-checkbox:checked'
                ).length;

                const total = employeeCheckboxes.length;

                if (selected === total && total > 0) {

                    employeeDropdown.innerText = 'All Employees';

                } else if (selected === 0) {

                    employeeDropdown.innerText = 'Select Employees';

                } else {

                    employeeDropdown.innerText =
                        selected + ' Employee' + (selected > 1 ? 's' : '') + ' Selected';

                }

            }


            /*
            |--------------------------------------------------------------------------
            | INITIAL STATE
            |--------------------------------------------------------------------------
            */

            updateSelectAll();

        });
    </script>
@endpush
