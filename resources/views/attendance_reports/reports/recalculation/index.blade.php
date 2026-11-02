@extends('layouts.app')

@section('content')

    <div class="container-fluid">

        {{-- ============================================================
        PAGE TITLE
    ============================================================= --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">
                Attendance Recalculation
            </h4>
        </div>


        {{-- ============================================================
        SUCCESS MESSAGE
    ============================================================= --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif


        {{-- ============================================================
        ERROR MESSAGE
    ============================================================= --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif


        {{-- ============================================================
        VALIDATION ERRORS
    ============================================================= --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- ============================================================
        RECALCULATION FORM
    ============================================================= --}}
        <div class="card">

            <div class="card-header">
                <h5 class="mb-0">
                    Recalculate Attendance Metrics
                </h5>
            </div>

            <div class="card-body">

                <form
                    action="{{ route('attendance-reports.reports.recalculate.submit') }}"
                    method="POST"
                    id="recalculationForm"
                >
                    @csrf


                    {{-- ====================================================
                    MONTH
                ===================================================== --}}
                    <div class="row mb-4">

                        <div class="col-md-4">

                            <label for="month" class="form-label">
                                Select Month
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="month"
                                name="month"
                                id="month"
                                class="form-control"
                                value="{{ old('month', now()->format('Y-m')) }}"
                                required
                            >

                        </div>

                    </div>


                    {{-- ====================================================
                    EMPLOYEE DROPDOWN
                ===================================================== --}}
                    <div class="row">

                        <div class="col-md-8">

                            <label class="form-label">
                                Employees
                            </label>

                            <div class="dropdown">

                                <button
                                    type="button"
                                    class="form-control text-start d-flex justify-content-between align-items-center"
                                    id="employeeDropdownButton"
                                    data-bs-toggle="dropdown"
                                    data-bs-auto-close="outside"
                                    aria-expanded="false"
                                >
                                    <span id="employeeDropdownText">
                                        Select Employees
                                    </span>

                                    <i class="fa fa-chevron-down small"></i>
                                </button>


                                <div
                                    class="dropdown-menu w-100 p-3"
                                    style="max-height: 400px; overflow-y: auto;"
                                >

                                    {{-- SEARCH --}}
                                    <div class="mb-3">

                                        <input
                                            type="text"
                                            id="employeeSearch"
                                            class="form-control"
                                            placeholder="Search employee..."
                                            autocomplete="off"
                                        >

                                    </div>


                                    {{-- SELECT ALL --}}
                                    <div class="form-check mb-3 border-bottom pb-2">

                                        <input
                                            type="checkbox"
                                            class="form-check-input employee-checkbox"
                                            id="selectAllEmployees"
                                            checked
                                        >

                                        <label
                                            class="form-check-label fw-semibold"
                                            for="selectAllEmployees"
                                        >
                                            Select All
                                        </label>

                                    </div>


                                    {{-- EMPLOYEE LIST --}}
                                    <div id="employeeList">

                                        @forelse($employees as $employee)

                                            <div
                                                class="form-check employee-item mb-2"
                                                data-name="{{ strtolower($employee->name) }}"
                                            >

                                                <input
                                                    type="checkbox"
                                                    class="form-check-input employee-checkbox employee-user-checkbox"
                                                    name="employee_id[]"
                                                    value="{{ $employee->id }}"
                                                    id="employee_{{ $employee->id }}"
                                                    checked
                                                >

                                                <label
                                                    class="form-check-label"
                                                    for="employee_{{ $employee->id }}"
                                                >

                                                    {{ $employee->name }}

                                                    @if (!empty($employee->email))
                                                        <small class="text-muted">
                                                            ({{ $employee->email }})
                                                        </small>
                                                    @endif

                                                </label>

                                            </div>

                                        @empty

                                            <div class="text-muted">
                                                No active employees found.
                                            </div>

                                        @endforelse

                                    </div>

                                </div>

                            </div>

                            {{-- <small class="text-muted d-block mt-2">
                                By default
                                <strong>all active employees</strong>
                                selected hain.
                                Search karke specific employees ko unselect/select kar sakte hain.
                            </small> --}}

                        </div>

                    </div>

{{-- 
                    ====================================================
                    INFO
                ===================================================== 
                    <div class="alert alert-info mt-4 mb-4">

                        <strong>Note:</strong>

                        Selected month ke har date ke liye attendance metrics
                        calculate/update kiye jayenge.

                        Existing metric duplicate nahi hogi;
                        existing
                        <strong>User + Date</strong>
                        metric update hogi.

                    </div> --}}


                    {{-- ====================================================
                    SUBMIT
                ===================================================== --}}
                    <div class="mt-3">

                        <button
                            type="submit"
                            class="btn btn-primary"
                            id="recalculateBtn"
                        >

                            <i class="bi bi-arrow-repeat"></i>
                            Recalculate Attendance

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    {{-- ================================================================
    JAVASCRIPT
================================================================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const searchInput =
                document.getElementById('employeeSearch');

            const selectAllCheckbox =
                document.getElementById('selectAllEmployees');

            const employeeCheckboxes =
                document.querySelectorAll('.employee-user-checkbox');

            const employeeItems =
                document.querySelectorAll('.employee-item');

            const dropdownText =
                document.getElementById('employeeDropdownText');

            const form =
                document.getElementById('recalculationForm');

            const recalculateBtn =
                document.getElementById('recalculateBtn');


            /* ============================================================
               UPDATE DROPDOWN TEXT
            ============================================================ */

            function updateDropdownText() {

                const total =
                    employeeCheckboxes.length;

                const checked =
                    document.querySelectorAll(
                        '.employee-user-checkbox:checked'
                    ).length;

                if (total === 0) {

                    dropdownText.textContent =
                        'No Employees';

                    return;
                }


                if (checked === total) {

                    dropdownText.textContent =
                        'All Employees Selected';

                    return;
                }


                if (checked === 0) {

                    dropdownText.textContent =
                        'Select Employees';

                    return;
                }


                dropdownText.textContent =
                    checked + ' Employee(s) Selected';
            }


            /* ============================================================
               EMPLOYEE SEARCH
            ============================================================ */

            searchInput.addEventListener('keyup', function() {

                const searchValue =
                    this.value.toLowerCase().trim();

                employeeItems.forEach(function(item) {

                    const employeeName =
                        item.getAttribute('data-name');

                    if (employeeName.includes(searchValue)) {

                        item.style.display = '';

                    } else {

                        item.style.display = 'none';

                    }

                });

            });


            /* ============================================================
               SELECT ALL
            ============================================================ */

            selectAllCheckbox.addEventListener('change', function() {

                employeeCheckboxes.forEach(function(checkbox) {

                    checkbox.checked =
                        selectAllCheckbox.checked;

                });

                updateDropdownText();

            });


            /* ============================================================
               INDIVIDUAL EMPLOYEE CHECKBOX
            ============================================================ */

            employeeCheckboxes.forEach(function(checkbox) {

                checkbox.addEventListener('change', function() {

                    const total =
                        employeeCheckboxes.length;

                    const checked =
                        document.querySelectorAll(
                            '.employee-user-checkbox:checked'
                        ).length;


                    selectAllCheckbox.checked =
                        total > 0 && checked === total;


                    updateDropdownText();

                });

            });


            /* ============================================================
               FORM SUBMIT
            ============================================================ */

            form.addEventListener('submit', function() {

                recalculateBtn.disabled = true;

                recalculateBtn.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-1"></span>' +
                    ' Recalculating...';

            });


            /* ============================================================
               INITIAL STATE
            ============================================================ */

            updateDropdownText();

        });
    </script>

@endsection