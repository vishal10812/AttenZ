
@extends('layouts.app')

@section('content')

    <div class="container-fluid">

        {{-- ============================================================
        PAGE TITLE
        ============================================================= --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <h4 class="mb-0">
                Call Activity Report
            </h4>

        </div>


        {{-- ============================================================
        FILTER CARD
        ============================================================= --}}
        <div class="card mb-4">

            <div class="card-body">

                <form method="GET" action="{{ url()->current() }}" id="reportFilter">

                    <div class="row g-3">

                        {{-- ====================================================
                        EMPLOYEE
                        ===================================================== --}}
                        <div class="col-md-3">

                            <label class="form-label fw-semibold">
                                Employee
                            </label>

                            <div class="dropdown w-100">

                                <button
                                    class="btn btn-outline-secondary dropdown-toggle w-100 text-start"
                                    type="button"
                                    id="employeeDropdown"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                >
                                    Select Employee
                                </button>

                                <div
                                    class="dropdown-menu p-3 w-100"
                                    style="max-height: 350px; overflow-y: auto;"
                                    aria-labelledby="employeeDropdown"
                                >

                                    {{-- Search Employee --}}
                                    <div class="mb-2">

                                        <input
                                            type="text"
                                            class="form-control"
                                            id="employeeSearch"
                                            placeholder="Search employee..."
                                            autocomplete="off"
                                        >

                                    </div>


                                    {{-- Select All --}}
                                    <div class="form-check border-bottom pb-2 mb-2">

                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            id="selectAllEmployees"
                                        >

                                        <label
                                            class="form-check-label fw-semibold"
                                            for="selectAllEmployees"
                                        >
                                            Select All
                                        </label>

                                    </div>


                                    {{-- Employees --}}
                                    <div id="employeeList">

                                        @foreach ($employees as $employee)

                                            <div
                                                class="form-check employee-item"
                                                data-name="{{ strtolower($employee->name) }}"
                                            >

                                                <input
                                                    class="form-check-input employee-checkbox"
                                                    type="checkbox"
                                                    name="user_id[]"
                                                    value="{{ $employee->id }}"
                                                    id="employee_{{ $employee->id }}"
                                                    {{ in_array(
                                                        $employee->id,
                                                        (array) request(
                                                            'user_id',
                                                            $employees->pluck('id')->toArray()
                                                        )
                                                    ) ? 'checked' : '' }}
                                                >

                                                <label
                                                    class="form-check-label"
                                                    for="employee_{{ $employee->id }}"
                                                >
                                                    {{ $employee->name }}
                                                </label>

                                            </div>

                                        @endforeach

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- ====================================================
                        FROM DATE
                        ===================================================== --}}
                        <div class="col-md-2">

                            <label
                                for="from_date"
                                class="form-label fw-semibold"
                            >
                                From Date
                            </label>

                            <input
                                type="date"
                                id="from_date"
                                name="from_date"
                                class="form-control"
                                value="{{ request('from_date', now()->format('Y-m-d')) }}"
                            >

                        </div>


                        {{-- ====================================================
                        TO DATE
                        ===================================================== --}}
                        <div class="col-md-2">

                            <label
                                for="to_date"
                                class="form-label fw-semibold"
                            >
                                To Date
                            </label>

                            <input
                                type="date"
                                id="to_date"
                                name="to_date"
                                class="form-control"
                                value="{{ request('to_date', now()->format('Y-m-d')) }}"
                            >

                        </div>


                        {{-- ====================================================
                        DATE RANGE
                        ===================================================== --}}
                        <div class="col-md-2">

                            <label
                                for="date_range"
                                class="form-label fw-semibold"
                            >
                                Date Range
                            </label>

                            <select
                                id="date_range"
                                name="date_range"
                                class="form-select"
                            >

                                <option
                                    value=""
                                    {{ request()->has('date_range') && request('date_range') == '' ? 'selected' : '' }}
                                >
                                    Custom
                                </option>

                                <option
                                    value="today"
                                    {{ request('date_range', 'today') == 'today' ? 'selected' : '' }}
                                >
                                    Today
                                </option>

                                <option
                                    value="yesterday"
                                    {{ request('date_range') == 'yesterday' ? 'selected' : '' }}
                                >
                                    Yesterday
                                </option>

                                <option
                                    value="week"
                                    {{ request('date_range') == 'week' ? 'selected' : '' }}
                                >
                                    This Week
                                </option>

                                <option
                                    value="last_week"
                                    {{ request('date_range') == 'last_week' ? 'selected' : '' }}
                                >
                                    Last Week
                                </option>

                                <option
                                    value="month"
                                    {{ request('date_range') == 'month' ? 'selected' : '' }}
                                >
                                    This Month
                                </option>

                                <option
                                    value="last_month"
                                    {{ request('date_range') == 'last_month' ? 'selected' : '' }}
                                >
                                    Last Month
                                </option>

                            </select>

                        </div>


                        {{-- ====================================================
                        CALL TYPE
                        ===================================================== --}}
                        <div class="col-md-3">

                            <label class="form-label fw-semibold">
                                Call Type
                            </label>

                            <div class="dropdown w-100">

                                <button
                                    class="btn btn-outline-secondary dropdown-toggle w-100 text-start"
                                    type="button"
                                    id="callTypeDropdown"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                >
                                    Select Call Type
                                </button>

                                <div
                                    class="dropdown-menu p-3 w-100"
                                    aria-labelledby="callTypeDropdown"
                                >

                                    {{-- Select All --}}
                                    <div class="form-check border-bottom pb-2 mb-2">

                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            id="selectAllCallTypes"
                                        >

                                        <label
                                            class="form-check-label fw-semibold"
                                            for="selectAllCallTypes"
                                        >
                                            Select All
                                        </label>

                                    </div>


                                    {{-- Incoming --}}
                                    <div class="form-check">

                                        <input
                                            class="form-check-input call-type-checkbox"
                                            type="checkbox"
                                            name="types[]"
                                            value="incoming"
                                            id="type_incoming"
                                            {{ in_array(
                                                'incoming',
                                                (array) request('types', [])
                                            ) ? 'checked' : '' }}
                                        >

                                        <label
                                            class="form-check-label"
                                            for="type_incoming"
                                        >
                                            Incoming
                                        </label>

                                    </div>


                                    {{-- Outgoing --}}
                                    <div class="form-check">

                                        <input
                                            class="form-check-input call-type-checkbox"
                                            type="checkbox"
                                            name="types[]"
                                            value="outgoing"
                                            id="type_outgoing"
                                            {{ in_array(
                                                'outgoing',
                                                (array) request('types', [])
                                            ) ? 'checked' : '' }}
                                        >

                                        <label
                                            class="form-check-label"
                                            for="type_outgoing"
                                        >
                                            Outgoing
                                        </label>

                                    </div>


                                    {{-- Missed --}}
                                    <div class="form-check">

                                        <input
                                            class="form-check-input call-type-checkbox"
                                            type="checkbox"
                                            name="types[]"
                                            value="missed"
                                            id="type_missed"
                                            {{ in_array(
                                                'missed',
                                                (array) request('types', [])
                                            ) ? 'checked' : '' }}
                                        >

                                        <label
                                            class="form-check-label"
                                            for="type_missed"
                                        >
                                            Missed
                                        </label>

                                    </div>


                                    {{-- Rejected --}}
                                    <div class="form-check">

                                        <input
                                            class="form-check-input call-type-checkbox"
                                            type="checkbox"
                                            name="types[]"
                                            value="Rejected"
                                            id="type_rejected"
                                            {{ in_array(
                                                'Rejected',
                                                (array) request('types', [])
                                            ) ? 'checked' : '' }}
                                        >

                                        <label
                                            class="form-check-label"
                                            for="type_rejected"
                                        >
                                            Rejected
                                        </label>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ========================================================
                    BUTTONS
                    ========================================================= --}}
                    <div class="row mt-3">

                        <div class="col-md-12 d-flex gap-2">

                            <button
                                type="submit"
                                name="search"
                                value="1"
                                class="btn btn-primary"
                            >
                                <i class="bi bi-search"></i>
                                Search
                            </button>

                            <a
                                href="{{ url()->current() }}"
                                class="btn btn-secondary"
                            >
                                Reset
                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- ================================================================
        REPORT CARD
        ================================================================= --}}
        <div class="card">

            <div class="card-header">

                <h5 class="mb-0">
                    Call Activity
                </h5>

            </div>

            <div class="card-body">

                @if (request()->filled('search'))

                    @if ($chartData->count() > 0)

                        <div style="height: 450px;">

                            <canvas id="callActivityChart"></canvas>

                        </div>

                    @else

                        <div class="text-center py-5">

                            <h5 class="text-muted">
                                No call records found
                            </h5>

                            <p class="text-muted mb-0">
                                No records are available for the selected filters.
                            </p>

                        </div>

                    @endif

                @else

                    <div class="text-center py-5">

                        <h5 class="text-muted">
                            Select filters and click Search
                        </h5>

                    </div>

                @endif

            </div>

        </div>

    </div>


    {{-- ====================================================================
    CHART JS
    ===================================================================== --}}
    @if (request()->filled('search') && $chartData->count() > 0)

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

        <script>

            document.addEventListener('DOMContentLoaded', function () {

                const chartData = @json($chartData);

                const labels = chartData.map(function (item) {

                    return item.employee_name ?? 'Unknown';

                });

                const values = chartData.map(function (item) {

                    return Number(item.total_calls);

                });


                Chart.register(ChartDataLabels);


                const canvas =
                    document.getElementById('callActivityChart');


                if (!canvas) {
                    return;
                }


                const ctx =
                    canvas.getContext('2d');


                new Chart(ctx, {

                    type: 'bar',

                    data: {

                        labels: labels,

                        datasets: [

                            {
                                label: 'Total Calls',

                                data: values,

                                borderWidth: 1
                            }

                        ]

                    },

                    options: {

                        responsive: true,

                        maintainAspectRatio: false,

                        scales: {

                            y: {

                                beginAtZero: true,

                                ticks: {

                                    precision: 0

                                }

                            }

                        },

                        plugins: {

                            legend: {

                                display: false

                            },

                            datalabels: {

                                anchor: 'end',

                                align: 'top',

                                formatter: function (value) {

                                    return value;

                                },

                                font: {

                                    weight: 'bold'

                                }

                            }

                        }

                    }

                });

            });

        </script>

    @endif


    {{-- ====================================================================
    EMPLOYEE + DATE + CALL TYPE JAVASCRIPT
    ===================================================================== --}}
    <script>

        document.addEventListener('DOMContentLoaded', function () {

            /*
            |--------------------------------------------------------------------------
            | EMPLOYEE ELEMENTS
            |--------------------------------------------------------------------------
            */

            const employeeCheckboxes =
                document.querySelectorAll(
                    '.employee-checkbox'
                );

            const selectAllEmployees =
                document.getElementById(
                    'selectAllEmployees'
                );

            const employeeSearch =
                document.getElementById(
                    'employeeSearch'
                );

            const employeeDropdown =
                document.getElementById(
                    'employeeDropdown'
                );


            /*
            |--------------------------------------------------------------------------
            | UPDATE EMPLOYEE BUTTON TEXT
            |--------------------------------------------------------------------------
            */

            function updateEmployeeButton() {

                const selectedEmployees =
                    Array.from(
                        employeeCheckboxes
                    ).filter(function (checkbox) {

                        return checkbox.checked;

                    });


                if (selectedEmployees.length === 0) {

                    employeeDropdown.textContent =
                        'Select Employee';

                    return;
                }


                if (
                    selectedEmployees.length ===
                    employeeCheckboxes.length
                ) {

                    employeeDropdown.textContent =
                        'All Employees';

                    return;
                }


                if (selectedEmployees.length === 1) {

                    const label =
                        document.querySelector(
                            'label[for="' +
                            selectedEmployees[0].id +
                            '"]'
                        );


                    employeeDropdown.textContent =
                        label
                            ? label.textContent.trim()
                            : '1 Employee';

                    return;
                }


                employeeDropdown.textContent =
                    selectedEmployees.length +
                    ' Employees';

            }


            /*
            |--------------------------------------------------------------------------
            | UPDATE SELECT ALL EMPLOYEE CHECKBOX
            |--------------------------------------------------------------------------
            */

            function updateEmployeeSelectAll() {

                const total =
                    employeeCheckboxes.length;


                const checked =
                    Array.from(
                        employeeCheckboxes
                    ).filter(function (checkbox) {

                        return checkbox.checked;

                    }).length;


                selectAllEmployees.checked =
                    total > 0 &&
                    checked === total;

            }


            /*
            |--------------------------------------------------------------------------
            | SELECT ALL EMPLOYEES
            |--------------------------------------------------------------------------
            */

            selectAllEmployees.addEventListener(
                'change',
                function () {

                    employeeCheckboxes.forEach(
                        function (checkbox) {

                            checkbox.checked =
                                selectAllEmployees.checked;

                        }
                    );


                    updateEmployeeButton();

                }
            );


            /*
            |--------------------------------------------------------------------------
            | INDIVIDUAL EMPLOYEE CHANGE
            |--------------------------------------------------------------------------
            */

            employeeCheckboxes.forEach(
                function (checkbox) {

                    checkbox.addEventListener(
                        'change',
                        function () {

                            updateEmployeeSelectAll();

                            updateEmployeeButton();

                        }
                    );

                }
            );


            /*
            |--------------------------------------------------------------------------
            | EMPLOYEE SEARCH
            |--------------------------------------------------------------------------
            */

            employeeSearch.addEventListener(
                'keyup',
                function () {

                    const searchValue =
                        employeeSearch.value
                            .toLowerCase()
                            .trim();


                    document
                        .querySelectorAll('.employee-item')
                        .forEach(function (item) {

                            const employeeName =
                                item.dataset.name || '';


                            if (
                                employeeName.includes(
                                    searchValue
                                )
                            ) {

                                item.style.display = '';

                            } else {

                                item.style.display = 'none';

                            }

                        });

                }
            );


            /*
            |--------------------------------------------------------------------------
            | INITIAL EMPLOYEE STATE
            |--------------------------------------------------------------------------
            */

            updateEmployeeSelectAll();

            updateEmployeeButton();


            /*
            |--------------------------------------------------------------------------
            | CALL TYPE ELEMENTS
            |--------------------------------------------------------------------------
            */

            const callTypeCheckboxes =
                document.querySelectorAll(
                    '.call-type-checkbox'
                );

            const selectAllCallTypes =
                document.getElementById(
                    'selectAllCallTypes'
                );

            const callTypeDropdown =
                document.getElementById(
                    'callTypeDropdown'
                );


            /*
            |--------------------------------------------------------------------------
            | UPDATE CALL TYPE BUTTON
            |--------------------------------------------------------------------------
            */

            function updateCallTypeButton() {

                const selectedTypes =
                    Array.from(
                        callTypeCheckboxes
                    ).filter(function (checkbox) {

                        return checkbox.checked;

                    });


                /*
                |--------------------------------------------------------------
                | NO CALL TYPE SELECTED
                |--------------------------------------------------------------
                */

                if (selectedTypes.length === 0) {

                    callTypeDropdown.textContent =
                        'Select Call Type';

                    return;
                }


                /*
                |--------------------------------------------------------------
                | ALL CALL TYPES SELECTED
                |--------------------------------------------------------------
                */

                if (
                    selectedTypes.length ===
                    callTypeCheckboxes.length
                ) {

                    callTypeDropdown.textContent =
                        'All Call Types';

                    return;
                }


                /*
                |--------------------------------------------------------------
                | ONE CALL TYPE
                |--------------------------------------------------------------
                */

                if (selectedTypes.length === 1) {

                    const label =
                        document.querySelector(
                            'label[for="' +
                            selectedTypes[0].id +
                            '"]'
                        );


                    callTypeDropdown.textContent =
                        label
                            ? label.textContent.trim()
                            : '1 Type';

                    return;
                }


                /*
                |--------------------------------------------------------------
                | MULTIPLE CALL TYPES
                |--------------------------------------------------------------
                */

                callTypeDropdown.textContent =
                    selectedTypes.length +
                    ' Call Types';

            }


            /*
            |--------------------------------------------------------------------------
            | UPDATE SELECT ALL CALL TYPES
            |--------------------------------------------------------------------------
            */

            function updateCallTypeSelectAll() {

                const total =
                    callTypeCheckboxes.length;


                const checked =
                    Array.from(
                        callTypeCheckboxes
                    ).filter(function (checkbox) {

                        return checkbox.checked;

                    }).length;


                /*
                |--------------------------------------------------------------
                | Select All only checked when ALL types are selected
                |--------------------------------------------------------------
                */

                selectAllCallTypes.checked =
                    total > 0 &&
                    checked === total;

            }


            /*
            |--------------------------------------------------------------------------
            | SELECT ALL CALL TYPES
            |--------------------------------------------------------------------------
            */

            selectAllCallTypes.addEventListener(
                'change',
                function () {

                    callTypeCheckboxes.forEach(
                        function (checkbox) {

                            checkbox.checked =
                                selectAllCallTypes.checked;

                        }
                    );


                    updateCallTypeButton();

                }
            );


            /*
            |--------------------------------------------------------------------------
            | INDIVIDUAL CALL TYPE CHANGE
            |--------------------------------------------------------------------------
            */

            callTypeCheckboxes.forEach(
                function (checkbox) {

                    checkbox.addEventListener(
                        'change',
                        function () {

                            updateCallTypeSelectAll();

                            updateCallTypeButton();

                        }
                    );

                }
            );


            /*
            |--------------------------------------------------------------------------
            | INITIAL CALL TYPE STATE
            |--------------------------------------------------------------------------
            |
            | Fresh page par koi call type selected nahi hoga.
            |
            */

            updateCallTypeSelectAll();

            updateCallTypeButton();


            /*
            |--------------------------------------------------------------------------
            | DATE ELEMENTS
            |--------------------------------------------------------------------------
            */

            const dateRange =
                document.getElementById(
                    'date_range'
                );

            const fromDate =
                document.getElementById(
                    'from_date'
                );

            const toDate =
                document.getElementById(
                    'to_date'
                );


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


                return (
                    year +
                    '-' +
                    month +
                    '-' +
                    day
                );

            }


            /*
            |--------------------------------------------------------------------------
            | SET DATE
            |--------------------------------------------------------------------------
            */

            function setDates(start, end) {

                fromDate.value =
                    formatDate(start);

                toDate.value =
                    formatDate(end);

            }


            /*
            |--------------------------------------------------------------------------
            | DATE RANGE CHANGE
            |--------------------------------------------------------------------------
            */

            dateRange.addEventListener(
                'change',
                function () {

                    const selected =
                        dateRange.value;


                    const today =
                        new Date();


                    /*
                    --------------------------------------------------------------
                    | CUSTOM
                    --------------------------------------------------------------
                    */

                    if (selected === '') {

                        fromDate.disabled = false;

                        toDate.disabled = false;

                        return;

                    }


                    /*
                    --------------------------------------------------------------
                    | TODAY
                    --------------------------------------------------------------
                    */

                    if (selected === 'today') {

                        setDates(
                            today,
                            today
                        );

                    }


                    /*
                    --------------------------------------------------------------
                    | YESTERDAY
                    --------------------------------------------------------------
                    */

                    else if (
                        selected === 'yesterday'
                    ) {

                        const yesterday =
                            new Date(today);


                        yesterday.setDate(
                            yesterday.getDate() - 1
                        );


                        setDates(
                            yesterday,
                            yesterday
                        );

                    }


                    /*
                    --------------------------------------------------------------
                    | THIS WEEK
                    --------------------------------------------------------------
                    */

                    else if (
                        selected === 'week'
                    ) {

                        const current =
                            new Date(today);


                        const day =
                            current.getDay();


                        const diff =
                            day === 0
                                ? -6
                                : 1 - day;


                        const start =
                            new Date(current);


                        start.setDate(
                            current.getDate() + diff
                        );


                        const end =
                            new Date(start);


                        end.setDate(
                            start.getDate() + 6
                        );


                        setDates(
                            start,
                            end
                        );

                    }


                    /*
                    --------------------------------------------------------------
                    | LAST WEEK
                    --------------------------------------------------------------
                    */

                    else if (
                        selected === 'last_week'
                    ) {

                        const current =
                            new Date(today);


                        const day =
                            current.getDay();


                        const diff =
                            day === 0
                                ? -6
                                : 1 - day;


                        const thisWeekStart =
                            new Date(current);


                        thisWeekStart.setDate(
                            current.getDate() + diff
                        );


                        const lastWeekStart =
                            new Date(
                                thisWeekStart
                            );


                        lastWeekStart.setDate(
                            thisWeekStart.getDate() - 7
                        );


                        const lastWeekEnd =
                            new Date(
                                lastWeekStart
                            );


                        lastWeekEnd.setDate(
                            lastWeekStart.getDate() + 6
                        );


                        setDates(
                            lastWeekStart,
                            lastWeekEnd
                        );

                    }


                    /*
                    --------------------------------------------------------------
                    | THIS MONTH
                    --------------------------------------------------------------
                    */

                    else if (
                        selected === 'month'
                    ) {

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


                        setDates(
                            start,
                            end
                        );

                    }


                    /*
                    --------------------------------------------------------------
                    | LAST MONTH
                    --------------------------------------------------------------
                    */

                    else if (
                        selected === 'last_month'
                    ) {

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


                        setDates(
                            start,
                            end
                        );

                    }


                    /*
                    --------------------------------------------------------------
                    | DISABLE CUSTOM DATE INPUT
                    --------------------------------------------------------------
                    */

                    if (selected !== '') {

                        fromDate.disabled = true;

                        toDate.disabled = true;

                    } else {

                        fromDate.disabled = false;

                        toDate.disabled = false;

                    }

                }
            );


            /*
            |--------------------------------------------------------------------------
            | DEFAULT TODAY
            |--------------------------------------------------------------------------
            */

            @if (!request()->has('date_range'))

                dateRange.value = 'today';


                const defaultToday =
                    new Date();


                setDates(
                    defaultToday,
                    defaultToday
                );


                fromDate.disabled = true;

                toDate.disabled = true;

            @else

                if (dateRange.value !== '') {

                    fromDate.disabled = true;

                    toDate.disabled = true;

                } else {

                    fromDate.disabled = false;

                    toDate.disabled = false;

                }

            @endif

        });

    </script>

@endsection