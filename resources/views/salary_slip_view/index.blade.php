@extends('layouts.app')

@section('title', 'Salary Slip')

@section('content')

    <div class="container-fluid">

        {{-- =========================================================
            Header
        ========================================================== --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">
                    Salary Slip
                </h4>

                <small class="text-muted">
                    View Salary Slip
                </small>
            </div>

        </div>


        {{-- =========================================================
            Filter
        ========================================================== --}}
        <div class="card mb-4">

            <div class="card-body">

                <form method="GET" action="{{ route('salary-slips.index') }}">

                    <div class="row align-items-end">

                        {{-- =================================================
                            Employee
                        ================================================== --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Employee
                            </label>

                            <select name="employee_id" id="employee_id" class="form-select">

                                @if (auth()->user()->hasAnyRole(['admin', 'accounts']))

                                    <option value="">
                                        Select Employee
                                    </option>

                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}"
                                            {{ (string) $employeeId === (string) $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                @else
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}" selected>
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach

                                @endif

                            </select>

                        </div>


                        {{-- =================================================
                            Month
                        ================================================== --}}
                        <div class="col-md-3 mb-3">

                            <label class="form-label">
                                Month
                            </label>

                            <select name="month" class="form-select">

                                @for ($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ (int) $month === $m ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                                    </option>
                                @endfor

                            </select>

                        </div>


                        {{-- =================================================
                            Year
                        ================================================== --}}
                        <div class="col-md-3 mb-3">

                            <label class="form-label">
                                Year
                            </label>

                            <select name="year" class="form-select">

                                @foreach ($years as $y)
                                    <option value="{{ $y }}" {{ (int) $year === (int) $y ? 'selected' : '' }}>
                                        {{ $y }}
                                    </option>
                                @endforeach

                            </select>

                        </div>


                        {{-- =================================================
                            View Button
                        ================================================== --}}
                        <div class="col-md-2 mb-3">

                            <button type="submit" class="btn btn-primary w-100">

                                <i class="fa fa-eye me-1"></i>

                                View

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- =========================================================
            Salary Slip
        ========================================================== --}}
        @if ($payrollRun)

            @php

                /*
                |--------------------------------------------------------------------------
                | Active Default Template
                |--------------------------------------------------------------------------
                */

                $selectedTemplate = $template;

                /*
                |--------------------------------------------------------------------------
                | Employee
                |--------------------------------------------------------------------------
                */

                $employee = $payrollRun->employee;

                /*
                |--------------------------------------------------------------------------
                | Department
                |--------------------------------------------------------------------------
                */

                $department = data_get($employee, 'department.name') ?? '-';

                /*
                |--------------------------------------------------------------------------
                | Designation
                |--------------------------------------------------------------------------
                */

                $designation = data_get($employee, 'designation.name') ?? '-';

                /*
                |--------------------------------------------------------------------------
                | Pay Period
                |--------------------------------------------------------------------------
                */

                $payPeriod = '-';

                if (
                    $payrollRun->payrollPeriod &&
                    $payrollRun->payrollPeriod->period_start &&
                    $payrollRun->payrollPeriod->period_end
                ) {
                    $payPeriod =
                        \Carbon\Carbon::parse($payrollRun->payrollPeriod->period_start)->format('d M Y') .
                        ' - ' .
                        \Carbon\Carbon::parse($payrollRun->payrollPeriod->period_end)->format('d M Y');
                } else {
                    $periodStart = \Carbon\Carbon::create()->month((int) $month)->year((int) $year)->startOfMonth();

                    $periodEnd = \Carbon\Carbon::create()->month((int) $month)->year((int) $year)->endOfMonth();

                    $payPeriod = $periodStart->format('d M Y') . ' - ' . $periodEnd->format('d M Y');
                }

                /*
                |--------------------------------------------------------------------------
                | Payment Date
                |--------------------------------------------------------------------------
                */

                $paymentDate = '-';

                $payment = $payrollRun->payments->first();

                if ($payment?->payment_date) {
                    $paymentDate = \Carbon\Carbon::parse($payment->payment_date)->format('d M Y');
                } elseif ($payrollRun->payrollPeriod && $payrollRun->payrollPeriod->period_end) {
                    $paymentDate = \Carbon\Carbon::parse($payrollRun->payrollPeriod->period_end)->format('d M Y');
                }

                /*
                |--------------------------------------------------------------------------
                | Earnings
                |--------------------------------------------------------------------------
                */

                $basicSalaryComponent = $earnings->firstWhere('component_name', 'Basic Salary');

                $basicSalary = $basicSalaryComponent?->amount ?? 0;

                $hraComponent = $earnings->firstWhere('component_name', 'HRA');

                $hra = $hraComponent?->amount ?? 0;

                /*
                |--------------------------------------------------------------------------
                | Other Allowances
                |--------------------------------------------------------------------------
                */

                $otherAllowances = $earnings
                    ->filter(function ($component) {
                        return !in_array(strtolower(trim($component->component_name)), ['basic salary', 'hra'], true);
                    })
                    ->sum('amount');

                /*
                |--------------------------------------------------------------------------
                | Deductions
                |--------------------------------------------------------------------------
                */

                $pfComponent = $deductions->firstWhere('component_name', 'PF');

                $pf = $pfComponent?->amount ?? 0;

                $esiComponent = $deductions->firstWhere('component_name', 'ESI');

                $esi = $esiComponent?->amount ?? 0;

                $professionalTaxComponent = $deductions->firstWhere('component_name', 'Professional Tax');

                $professionalTax = $professionalTaxComponent?->amount ?? 0;

                /*
                |--------------------------------------------------------------------------
                | Template HTML
                |--------------------------------------------------------------------------
                */

                $templateHtml = $selectedTemplate?->html_content ?? '';

                /*
                |--------------------------------------------------------------------------
                | Placeholder Values
                |--------------------------------------------------------------------------
                |
                | Main salary totals PayrollRun se aa rahe hain.
                |
                */

                $replacements = [
                    'employee_name' => $employee?->name ?? '-',

                    'employee_id' => $payrollRun->employee_id ?? '-',

                    'department' => $department,

                    'designation' => $designation,

                    'pay_period' => $payPeriod,

                    'payment_date' => $paymentDate,

                    'working_days' => number_format((float) $payrollRun->working_days, 2),

                    'present_days' => number_format((float) $payrollRun->present_days, 2),

                    'paid_days' => number_format((float) $payrollRun->paid_days, 2),

                    'lop_days' => number_format((float) $payrollRun->lop_days, 2),

                    'basic_salary' => number_format((float) $basicSalary, 2),

                    'hra' => number_format((float) $hra, 2),

                    'other_allowances' => number_format((float) $otherAllowances, 2),

                    'gross_salary' => number_format((float) $payrollRun->gross_earnings, 2),

                    'pf' => number_format((float) $pf, 2),

                    'esi' => number_format((float) $esi, 2),

                    'professional_tax' => number_format((float) $professionalTax, 2),

                    'total_deductions' => number_format((float) $payrollRun->total_deductions, 2),

                    'net_salary' => number_format((float) $payrollRun->net_salary, 2),
                ];

                /*
                |--------------------------------------------------------------------------
                | Replace {{ placeholders }}
                |--------------------------------------------------------------------------
                */

                foreach ($replacements as $key => $value) {
                    $templateHtml = preg_replace(
                        '/\{\{\s*' . preg_quote($key, '/') . '\s*\}\}/',
                        e($value),
                        $templateHtml,
                    );
                }
            @endphp


            {{-- =========================================================
                Salary Slip Card
            ========================================================== --}}
            <div class="card">

                <div class="card-body">


                    {{-- =================================================
                        Payroll Information
                    ================================================== --}}
                    <div class="row mb-3">

                        <div class="col-md-4">

                            <small class="text-muted d-block">
                                Employee
                            </small>

                            <strong>
                                {{ $employee?->name ?? '-' }}
                            </strong>

                        </div>


                        <div class="col-md-4">

                            <small class="text-muted d-block">
                                Payroll Period
                            </small>

                            <strong>
                                {{ $payPeriod }}
                            </strong>

                        </div>


                        <div class="col-md-4">

                            <small class="text-muted d-block">
                                Payroll Status
                            </small>

                            <span class="badge bg-success">
                                {{ ucfirst($payrollRun->status) }}
                            </span>

                        </div>

                    </div>


                    {{-- =================================================
                        PDF Button
                    ================================================== --}}
                    <div class="d-flex justify-content-end mb-3">

                        <a href="{{ route('salary-slips.pdf', [
                            'payrollRun' => $payrollRun->id,
                        ]) }}"
                            class="btn btn-danger">

                            <i class="fa fa-download me-1"></i>

                            Download PDF

                        </a>

                    </div>


                    {{-- =================================================
                        Salary Template
                    ================================================== --}}
                    @if ($selectedTemplate)
                        <div class="salary-template-wrapper">

                            {!! $templateHtml !!}

                        </div>
                    @else
                        <div class="alert alert-warning">

                            No active default salary slip template found.

                        </div>
                    @endif

                </div>

            </div>


            {{-- =========================================================
            No Payroll Run
        ========================================================== --}}
        @elseif(request()->filled('employee_id'))
            @if (!$payrollPeriod)
                <div class="alert alert-warning">

                    <i class="fa fa-info-circle me-1"></i>

                    Payroll period not found for the selected
                    month and year.

                </div>
            @else
                <div class="alert alert-warning">

                    <i class="fa fa-info-circle me-1"></i>

                    Salary slip not found for the selected
                    employee, month and year.

                </div>
            @endif

        @endif

    </div>


    {{-- =============================================================
        Salary Template CSS
    ============================================================== --}}
    {{-- Select2 CSS for searchable employee dropdown --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
          rel="stylesheet">

    <style>
        .salary-template-wrapper {
            width: 100%;
            overflow-x: auto;
            background: #ffffff;
            padding: 10px;
        }

        .salary-template-wrapper table {
            max-width: 100%;
        }

        .salary-template-wrapper img {
            max-width: 100%;
            height: auto;
        }

        /* Match Select2 dropdown with Bootstrap form-select */
        .select2-container {
            width: 100% !important;
        }

        .select2-container--default .select2-selection--single {
            height: 38px;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            display: flex;
            align-items: center;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px;
            padding-left: 12px;
            padding-right: 28px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
            right: 5px;
        }

        .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #86b7fe;
            outline: 0;
            box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .15);
        }
    </style>

    {{-- Load jQuery only if the main layout has not already loaded it, then load Select2. --}}
    <script>
        (function () {
            function loadScript(src, callback) {
                var script = document.createElement('script');
                script.src = src;
                script.onload = callback;
                script.onerror = function () {
                    console.error('Could not load script:', src);
                };
                document.head.appendChild(script);
            }

            function initialiseEmployeeSearch() {
                if (!window.jQuery) {
                    console.error('jQuery is required for the searchable employee dropdown.');
                    return;
                }

                var $ = window.jQuery;

                function initialiseSelect2() {
                    if (!$.fn.select2) {
                        console.error('Select2 could not be loaded.');
                        return;
                    }

                    $('#employee_id').select2({
                        placeholder: 'Search employee name...',
                        allowClear: true,
                        width: '100%',
                        minimumResultsForSearch: 0
                    });
                }

                if ($.fn.select2) {
                    initialiseSelect2();
                } else {
                    loadScript('https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', initialiseSelect2);
                }
            }

            if (window.jQuery) {
                initialiseEmployeeSearch();
            } else {
                loadScript('https://code.jquery.com/jquery-3.7.1.min.js', initialiseEmployeeSearch);
            }
        })();
    </script>

@endsection