@extends('layouts.app')

@section('content')

    <div class="container-fluid">

        {{-- ================================================================
         PAGE HEADER
    ================================================================= --}}

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h4 class="mb-1">
                    Run Payroll
                </h4>

                <div class="text-muted">

                    Payroll Period:

                    <strong>
                        {{ \Carbon\Carbon::createFromDate($payrollPeriod->payroll_year, $payrollPeriod->payroll_month, 1)->format(
                            'F Y',
                        ) }}
                    </strong>

                </div>

            </div>


            <a href="{{ route('payroll-periods.index') }}" class="btn btn-secondary">

                <i class="fas fa-arrow-left me-1"></i>

                Back

            </a>

        </div>


        {{-- ================================================================
         SUCCESS MESSAGE
    ================================================================= --}}

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>
        @endif


        {{-- ================================================================
         ERROR MESSAGE
    ================================================================= --}}

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>
        @endif


        {{-- ================================================================
         VALIDATION ERRORS
    ================================================================= --}}

        @if ($errors->any())
            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)
                        <li>
                            {{ $error }}
                        </li>
                    @endforeach

                </ul>

            </div>
        @endif


        {{-- ================================================================
         EMPLOYEE SELECTION
    ================================================================= --}}

        <div class="card mb-4">

            <div class="card-header">

                <h5 class="mb-0">
                    Select Employee
                </h5>

            </div>


            <div class="card-body">

                <form method="POST"
                    action="{{ route('payroll-periods.run-payroll.run', $payrollPeriod) }}"
                    id="runPayrollForm">

                    @csrf


                    {{-- ====================================================
                     EMPLOYEE DROPDOWN
                ===================================================== --}}

                    <div class="mb-4">

                        <label class="form-label mb-2" for="employeeDropdown">
                            Employee
                        </label>


                        <div class="employee-dropdown" id="employeeDropdownWrapper">


                            {{-- ====================================================
                             DROPDOWN BUTTON
                        ===================================================== --}}

                            <button type="button" class="employee-dropdown-button" id="employeeDropdown">

                                <span id="employeeDropdownText">
                                    Select All
                                </span>

                                <span class="dropdown-arrow">

                                    <i class="fas fa-chevron-down"></i>

                                </span>

                            </button>


                            {{-- ====================================================
                             DROPDOWN MENU
                        ===================================================== --}}

                            <div class="employee-dropdown-menu" id="employeeDropdownMenu">


                                {{-- ====================================================
                                 SEARCH
                            ===================================================== --}}

                                <div class="employee-search-wrapper">

                                    <input type="text" id="employeeSearch" class="form-control"
                                        placeholder="Search employee..." autocomplete="off">

                                </div>


                                {{-- ====================================================
                                 SELECT ALL
                            ===================================================== --}}

                                <div class="select-all-row">

                                    <input type="checkbox" class="form-check-input" id="selectAllEmployees" checked>

                                    <label for="selectAllEmployees" class="select-all-label">
                                        Select All
                                    </label>

                                </div>


                                {{-- ====================================================
                                 EMPLOYEE LIST
                            ===================================================== --}}

                                <div class="employee-list" id="employeeList">

                                    @forelse($employees as $employee)
                                        <div class="employee-item"
                                            data-name="{{ strtolower($employee->name ?? '') }}">

                                            <input type="checkbox" class="form-check-input employee-checkbox"
                                                name="employee_ids[]" value="{{ $employee->id }}"
                                                id="employee_{{ $employee->id }}" checked>

                                            <label for="employee_{{ $employee->id }}" class="employee-label">
                                                {{ $employee->name }}
                                            </label>

                                        </div>

                                    @empty

                                        <div class="no-employee">
                                            No employees found.
                                        </div>
                                    @endforelse

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ====================================================
                     RUN PAYROLL BUTTON
                ===================================================== --}}

                    <div class="d-flex justify-content-end">

                        <button type="submit" class="btn btn-primary" id="runPayrollButton">

                            <i class="fas fa-play me-1"></i>

                            Run Payroll

                        </button>

                    </div>


                </form>

            </div>

        </div>


        {{-- ================================================================
         EMPLOYEE SALARY / PAYROLL RECORDS
    ================================================================= --}}

        @if ($employeeSalaries->isNotEmpty())
            <div class="card">

                <div class="card-header">

                    <h5 class="mb-0">
                        Employee Salary Details
                    </h5>

                </div>


                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle mb-0">

                            <thead>

                                <tr>

                                    <th>
                                        Employee
                                    </th>

                                    <th>
                                        Salary Structure
                                    </th>

                                    <th class="text-end">
                                        Monthly CTC
                                    </th>

                                    <th class="text-end">
                                        Annual CTC
                                    </th>

                                    <th class="text-end">
                                        Gross Salary
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @foreach ($employeeSalaries as $salary)
                                    <tr>

                                        <td>
                                            {{ $salary->employee?->name ?? 'N/A' }}
                                        </td>


                                        <td>
                                            {{ $salary->salaryStructure?->structure_name ?? 'N/A' }}
                                        </td>


                                        <td class="text-end">

                                            ₹{{ number_format((float) $salary->ctc_monthly, 2) }}

                                        </td>


                                        <td class="text-end">

                                            ₹{{ number_format((float) $salary->ctc_annual, 2) }}

                                        </td>


                                        <td class="text-end">

                                            ₹{{ number_format((float) $salary->gross_salary, 2) }}

                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>
        @endif

    </div>


    {{-- ================================================================
     CSS
================================================================= --}}

    <style>
        /* ---------------------------------------------------------------
           Employee Dropdown
        ---------------------------------------------------------------- */

        .employee-dropdown {

            position: relative;

            width: 300px;

        }


        /* ---------------------------------------------------------------
           Dropdown Button
        ---------------------------------------------------------------- */

        .employee-dropdown-button {

            width: 300px;

            height: 38px;

            background: #ffffff;

            border: 1px solid #adb5bd;

            border-radius: 6px;

            padding: 7px 12px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            color: #495057;

            font-size: 14px;

            cursor: pointer;

            text-align: left;

        }


        .employee-dropdown-button:hover {

            border-color: #6c757d;

        }


        .employee-dropdown-button:focus {

            outline: none;

            border-color: #86b7fe;

            box-shadow: 0 0 0 0.15rem rgba(13,
                    110,
                    253,
                    0.15);

        }


        .dropdown-arrow {

            font-size: 11px;

            color: #6c757d;

        }


        /* ---------------------------------------------------------------
           Dropdown Menu
        ---------------------------------------------------------------- */

        .employee-dropdown-menu {

            display: none;

            position: absolute;

            top: calc(100% + 4px);

            left: 0;

            width: 300px;

            background: #ffffff;

            border: 1px solid #dee2e6;

            border-radius: 6px;

            box-shadow: 0 4px 12px rgba(0,
                    0,
                    0,
                    0.15);

            padding: 10px;

            z-index: 1050;

        }


        .employee-dropdown-menu.show {

            display: block;

        }


        /* ---------------------------------------------------------------
           Search
        ---------------------------------------------------------------- */

        .employee-search-wrapper {

            margin-bottom: 8px;

        }


        .employee-search-wrapper input {

            width: 100%;

            height: 36px;

            font-size: 14px;

        }


        /* ---------------------------------------------------------------
           Select All
        ---------------------------------------------------------------- */

        .select-all-row {

            display: flex;

            align-items: center;

            padding: 8px 4px;

            margin-bottom: 5px;

            border-bottom: 1px solid #dee2e6;

        }


        .select-all-row input {

            margin-right: 8px;

        }


        .select-all-label {

            margin: 0;

            font-size: 14px;

            font-weight: 600;

            cursor: pointer;

        }


        /* ---------------------------------------------------------------
           Employee List
        ---------------------------------------------------------------- */

        .employee-list {

            max-height: 250px;

            overflow-y: auto;

        }


        /* ---------------------------------------------------------------
           Employee Item
        ---------------------------------------------------------------- */

        .employee-item {

            display: flex;

            align-items: center;

            padding: 7px 4px;

            border-radius: 4px;

        }


        .employee-item:hover {

            background: #f5f5f5;

        }


        .employee-item input {

            margin-right: 8px;

            flex-shrink: 0;

        }


        .employee-label {

            margin: 0;

            width: 100%;

            font-size: 14px;

            cursor: pointer;

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;

        }


        /* ---------------------------------------------------------------
           No Employee
        ---------------------------------------------------------------- */

        .no-employee {

            text-align: center;

            padding: 10px;

            color: #6c757d;

            font-size: 14px;

        }


        /* ---------------------------------------------------------------
           Scrollbar
        ---------------------------------------------------------------- */

        .employee-list::-webkit-scrollbar {

            width: 6px;

        }


        .employee-list::-webkit-scrollbar-thumb {

            background: #adb5bd;

            border-radius: 10px;

        }
    </style>


    {{-- ================================================================
     JAVASCRIPT
================================================================= --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {


            /* ---------------------------------------------------------------
               Elements
            ---------------------------------------------------------------- */

            const dropdownButton =
                document.getElementById(
                    'employeeDropdown'
                );


            const dropdownMenu =
                document.getElementById(
                    'employeeDropdownMenu'
                );


            const dropdownText =
                document.getElementById(
                    'employeeDropdownText'
                );


            const selectAllCheckbox =
                document.getElementById(
                    'selectAllEmployees'
                );


            const employeeCheckboxes =
                document.querySelectorAll(
                    '.employee-checkbox'
                );


            const employeeSearch =
                document.getElementById(
                    'employeeSearch'
                );


            const employeeItems =
                document.querySelectorAll(
                    '.employee-item'
                );


            const runPayrollForm =
                document.getElementById(
                    'runPayrollForm'
                );


            const runPayrollButton =
                document.getElementById(
                    'runPayrollButton'
                );


            /* ---------------------------------------------------------------
               Open / Close Dropdown
            ---------------------------------------------------------------- */

            dropdownButton.addEventListener(
                'click',
                function(event) {

                    event.stopPropagation();

                    dropdownMenu.classList.toggle(
                        'show'
                    );

                }
            );


            /* ---------------------------------------------------------------
               Prevent Menu From Closing
            ---------------------------------------------------------------- */

            dropdownMenu.addEventListener(
                'click',
                function(event) {

                    event.stopPropagation();

                }
            );


            /* ---------------------------------------------------------------
               Close Dropdown On Outside Click
            ---------------------------------------------------------------- */

            document.addEventListener(
                'click',
                function() {

                    dropdownMenu.classList.remove(
                        'show'
                    );

                }
            );


            /* ---------------------------------------------------------------
               Update Dropdown Text
            ---------------------------------------------------------------- */

            function updateDropdownText() {

                const total =
                    employeeCheckboxes.length;


                const selected =
                    document.querySelectorAll(
                        '.employee-checkbox:checked'
                    ).length;


                if (total === 0) {

                    dropdownText.textContent =
                        'No Employee';

                    return;

                }


                if (selected === total) {

                    dropdownText.textContent =
                        'Select All';

                } else if (selected === 0) {

                    dropdownText.textContent =
                        'Select Employee';

                } else if (selected === 1) {

                    dropdownText.textContent =
                        '1 Employee Selected';

                } else {

                    dropdownText.textContent =
                        selected +
                        ' Employees Selected';

                }

            }


            /* ---------------------------------------------------------------
               Select All Employees
            ---------------------------------------------------------------- */

            selectAllCheckbox.addEventListener(
                'change',
                function() {

                    employeeCheckboxes.forEach(
                        function(checkbox) {

                            checkbox.checked =
                                selectAllCheckbox.checked;

                        }
                    );


                    updateDropdownText();

                }
            );


            /* ---------------------------------------------------------------
               Individual Employee Selection
            ---------------------------------------------------------------- */

            employeeCheckboxes.forEach(
                function(checkbox) {

                    checkbox.addEventListener(
                        'change',
                        function() {

                            const selected =
                                document.querySelectorAll(
                                    '.employee-checkbox:checked'
                                ).length;


                            if (
                                selected ===
                                employeeCheckboxes.length
                            ) {

                                selectAllCheckbox.checked =
                                    true;

                            } else {

                                selectAllCheckbox.checked =
                                    false;

                            }


                            updateDropdownText();

                        }
                    );

                }
            );


            /* ---------------------------------------------------------------
               Employee Search
            ---------------------------------------------------------------- */

            employeeSearch.addEventListener(
                'input',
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
                                name.includes(search)
                            ) {

                                item.style.display =
                                    'flex';

                            } else {

                                item.style.display =
                                    'none';

                            }

                        }
                    );

                }
            );


            /* ---------------------------------------------------------------
               Form Submit
            ---------------------------------------------------------------- */

            runPayrollForm.addEventListener(
                'submit',
                function(event) {

                    const selected =
                        document.querySelectorAll(
                            '.employee-checkbox:checked'
                        ).length;


                    if (selected === 0) {

                        event.preventDefault();

                        alert(
                            'Please select at least one employee.'
                        );

                        return;

                    }


                    /* -------------------------------------------------------
                       Loading State
                    -------------------------------------------------------- */

                    runPayrollButton.disabled =
                        true;


                    runPayrollButton.innerHTML =
                        '<i class="fas fa-spinner fa-spin me-1"></i> ' +
                        'Running Payroll...';

                }
            );


            /* ---------------------------------------------------------------
               Initial State
            ---------------------------------------------------------------- */

            selectAllCheckbox.checked = true;


            employeeCheckboxes.forEach(
                function(checkbox) {

                    checkbox.checked = true;

                }
            );


            updateDropdownText();

        });
    </script>

@endsection
