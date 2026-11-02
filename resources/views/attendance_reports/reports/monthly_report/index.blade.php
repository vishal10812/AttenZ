@extends('layouts.app')

@section('content')

<div class="container-fluid">


{{-- ============================================================
    PAGE TITLE
============================================================= --}}

<div class="d-flex justify-content-between align-items-center mb-4">

    <h4 class="mb-0">
        Monthly Attendance Report
    </h4>

</div>


{{-- ============================================================
    FILTER CARD
============================================================= --}}

<div class="card mb-4">

    <div class="card-body">

        <form
            method="GET"
            action="{{ route('attendance-reports.reports.monthly') }}"
        >

            <div class="row g-3 align-items-end">

                {{-- ====================================================
                    MONTH
                ===================================================== --}}

                <div class="col-md-4">

                    <label class="form-label">
                        Month
                    </label>

                    <input
                        type="month"
                        name="month"
                        class="form-control"
                        value="{{ request('month', now()->format('Y-m')) }}"
                    >

                </div>


                {{-- ====================================================
                    EMPLOYEE
                ===================================================== --}}

                <div class="col-md-4">

                    <label class="form-label">
                        Employee
                    </label>

                    <div class="dropdown">

                        <button
                            type="button"
                            class="form-select text-start"
                            data-bs-toggle="dropdown"
                            data-bs-auto-close="outside"
                        >
                            Select Employees
                        </button>

                        <div
                            class="dropdown-menu p-3 w-100"
                            style="max-height: 350px; overflow-y: auto;"
                        >

                            {{-- Search --}}

                            <div class="mb-2">

                                <input
                                    type="text"
                                    id="employeeSearch"
                                    class="form-control"
                                    placeholder="Search employee..."
                                >

                            </div>


                            {{-- Select All --}}

                            <div class="form-check mb-2">

                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    id="selectAllEmployees"
                                >

                                <label
                                    class="form-check-label"
                                    for="selectAllEmployees"
                                >
                                    Select All
                                </label>

                            </div>


                            <hr>


                            {{-- Employees --}}

                            <div id="employeeList">

                                @foreach($employees as $employee)

                                    <div
                                        class="form-check employee-item"
                                        data-name="{{ strtolower($employee->name) }}"
                                    >

                                        <input
                                            type="checkbox"
                                            class="form-check-input employee-checkbox"
                                            name="employee_id[]"
                                            value="{{ $employee->id }}"
                                            id="employee_{{ $employee->id }}"
                                            @checked(
                                                in_array(
                                                    $employee->id,
                                                    (array) request('employee_id', [])
                                                )
                                            )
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
                    BUTTONS
                ===================================================== --}}

                <div class="col-md-4">

                    <div class="d-flex gap-2">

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
                            href="{{ route('attendance-reports.reports.monthly') }}"
                            class="btn btn-secondary"
                        >
                            Reset
                        </a>

                        @if(request()->has('search') && $report->count() > 0)

                            <a
                                href="{{ route('attendance-reports.reports.monthly.export', request()->query()) }}"
                                class="btn btn-success"
                            >
                                <i class="fas fa-file-excel me-1"></i>
                                Excel
                            </a>

                        @endif

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>


{{-- ============================================================
    REPORT TABLE
============================================================= --}}

@if(request()->has('search'))

    <div class="card">

        <div class="card-body">

            <div class="table-responsive">

                <table
                    class="table table-bordered table-hover align-middle"
                >

                    <thead>

                        <tr>

                            <th>
                                Emp Name
                            </th>

                            <th>
                                Month
                            </th>

                            <th>
                                Avg Worked Hours
                            </th>

                            <th>
                                Paid Leaves
                            </th>

                            <th>
                                Unpaid Leaves
                            </th>

                            <th>
                                WFH
                            </th>

                            <th>
                                Total Avg Hours
                            </th>

                            <th>
                                Shortage Hours
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($report as $row)

                            <tr>

                                <td>
                                    {{ $row['employee_name'] }}
                                </td>

                                <td>
                                    {{ $row['month'] }}
                                </td>

                                <td>
                                    {{ $row['avg_worked_hours'] }}
                                </td>

                                <td>
                                    {{ $row['paid_leaves'] }}
                                </td>

                                <td>
                                    {{ $row['unpaid_leaves'] }}
                                </td>

                                <td>
                                    {{ $row['wfh'] }}
                                </td>

                                <td>
                                    {{ $row['total_avg_hours'] }}
                                </td>

                                <td>
                                    {{ $row['shortage_hours'] }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="8"
                                    class="text-center text-muted"
                                >
                                    No attendance data found.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endif


</div>

{{-- ================================================================
EMPLOYEE SEARCH / SELECT ALL
================================================================ --}}

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const searchInput =
            document.getElementById(
                'employeeSearch'
            );

        const selectAll =
            document.getElementById(
                'selectAllEmployees'
            );

        const checkboxes =
            document.querySelectorAll(
                '.employee-checkbox'
            );

        const employeeItems =
            document.querySelectorAll(
                '.employee-item'
            );


        /*
        |--------------------------------------------------------------------------
        | Employee Search
        |--------------------------------------------------------------------------
        */

        if (searchInput) {

            searchInput.addEventListener(
                'keyup',
                function () {

                    const search =
                        this.value
                            .toLowerCase()
                            .trim();

                    employeeItems.forEach(
                        function (item) {

                            const name =
                                item.dataset.name;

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
        | Select All
        |--------------------------------------------------------------------------
        */

        if (selectAll) {

            selectAll.addEventListener(
                'change',
                function () {

                    checkboxes.forEach(
                        function (checkbox) {

                            checkbox.checked =
                                selectAll.checked;

                        }
                    );

                }
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Update Select All
        |--------------------------------------------------------------------------
        */

        checkboxes.forEach(
            function (checkbox) {

                checkbox.addEventListener(
                    'change',
                    function () {

                        const total =
                            checkboxes.length;

                        const checked =
                            document.querySelectorAll(
                                '.employee-checkbox:checked'
                            ).length;

                        selectAll.checked =
                            total > 0 &&
                            total === checked;

                    }
                );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Default Select All
        |--------------------------------------------------------------------------
        |
        | If employee filter is not selected,
        | select all employees by default.
        |
        */

        const hasSelectedEmployees =
            document.querySelectorAll(
                '.employee-checkbox:checked'
            ).length > 0;

        if (!hasSelectedEmployees) {

            checkboxes.forEach(
                function (checkbox) {

                    checkbox.checked = true;

                }
            );

            if (selectAll) {
                selectAll.checked = true;
            }
        }

    }
);

</script>

@endsection