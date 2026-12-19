@extends('layouts.app')

@section('title', 'Salary Slip')

@push('styles')
    <style>
        .ssv-wrap { max-width: 1460px; margin: 0 auto; }
        .ssv-hero {
            position: relative; overflow: hidden; border-radius: 20px;
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 54%, #2563eb 100%);
            border: 1px solid rgba(147, 197, 253, 0.22);
            padding: 24px 28px; color: #ffffff;
            box-shadow: 0 14px 32px rgba(30, 58, 138, 0.2); margin-bottom: 18px;
        }
        .ssv-card {
            border-radius: 18px !important; border: 1px solid #e2e8f0 !important;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04) !important; overflow: hidden;
        }
    </style>
@endpush

@section('content')

    <div class="container-fluid ssv-wrap py-2">

        {{-- Executive Hero Banner --}}
        <div class="ssv-hero">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2"
                        style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22); font-size: 12px; font-weight: 600;">
                        <i class="fa-solid fa-file-invoice-dollar"></i> Monthly Payslip
                    </span>
                    <h3 class="mb-1 fw-bold text-white">Salary Slip</h3>
                    <p class="mb-0" style="color: rgba(226, 232, 240, 0.85); font-size: 13.5px;">
                        View and download itemized monthly salary slips with earnings, deductions &amp; net pay
                    </p>
                </div>
            </div>
        </div>


        {{-- =========================================================
            Filter
        ========================================================== --}}
        <div class="card ssv-card mb-4">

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
                    $payrollRun->payrollPeriod->payroll_month &&
                    $payrollRun->payrollPeriod->payroll_year
                ) {
                    $periodStart = \Carbon\Carbon::create(
                        (int) $payrollRun->payrollPeriod->payroll_year,
                        (int) $payrollRun->payrollPeriod->payroll_month,
                        1,
                    )->startOfDay();

                    $periodEnd = $periodStart->copy()->endOfMonth();

                    $payPeriod = $periodStart->format('d M Y') . ' - ' . $periodEnd->format('d M Y');
                } else {
                    $periodStart = \Carbon\Carbon::create()->month((int) $month)->year((int) $year)->startOfMonth();

                    $periodEnd = $periodStart->copy()->endOfMonth();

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

                $basicSalaryComponent = $earnings->first(function ($row) {
                    $name = strtolower(trim($row->component->component_name ?? ''));
                    return in_array($name, ['basic', 'basic salary'], true);
                });

                $basicSalary = $basicSalaryComponent?->amount ?? 0;

                $hraComponent = $earnings->first(function ($row) {
                    return strtolower(trim($row->component->component_name ?? '')) === 'hra';
                });

                $hra = $hraComponent?->amount ?? 0;

                $otherAllowances = $earnings
                    ->filter(function ($row) {
                        $name = strtolower(trim($row->component->component_name ?? ''));
                        return !in_array($name, ['basic', 'basic salary', 'hra'], true);
                    })
                    ->sum('amount');

                /*
                |--------------------------------------------------------------------------
                | Deductions
                |--------------------------------------------------------------------------
                */

                $pfComponent = $deductions->first(function ($row) {
                    $name = strtolower(trim($row->component->component_name ?? ''));
                    return in_array($name, ['pf', 'epf'], true);
                });

                $pf = $pfComponent?->amount ?? 0;

                $esiComponent = $deductions->first(function ($row) {
                    return strtolower(trim($row->component->component_name ?? '')) === 'esi';
                });

                $esi = $esiComponent?->amount ?? 0;

                $professionalTaxComponent = $deductions->first(function ($row) {
                    return strtolower(trim($row->component->component_name ?? '')) === 'professional tax';
                });

                $professionalTax = $professionalTaxComponent?->amount ?? 0;

                $tdsComponent = $deductions->first(function ($row) {
                    return strtolower(trim($row->component->component_name ?? '')) === 'tds';
                });

                $tds = $tdsComponent?->amount ?? 0;

                /*
                |--------------------------------------------------------------------------
                | Template HTML
                |--------------------------------------------------------------------------
                */

                $templateHtml = $selectedTemplate
                    ? app(\App\Http\Controllers\SalarySlipController::class)->renderTemplateHtml(
                        $selectedTemplate->html_content,
                        $payrollRun,
                        $earnings,
                        $deductions,
                        $employerContributions
                    )
                    : '';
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

                    {{-- Informational CTC & Employer Contributions Breakdown --}}
                    <div class="card border mt-4">
                        <div class="card-header bg-light">
                            <strong>Employer Contributions & CTC Summary (Informational — Not Deducted from Take-Home)</strong>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <small class="text-muted d-block">Monthly CTC</small>
                                    <strong>₹{{ number_format((float) ($payrollRun->ctc_monthly ?? 0), 2) }}</strong>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block">Employer EPF</small>
                                    <strong>₹{{ number_format((float) ($payrollRun->employer_epf ?? 0), 2) }}</strong>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block">Employer ESI</small>
                                    <strong>₹{{ number_format((float) ($payrollRun->employer_esi ?? 0), 2) }}</strong>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block">Total Employer Cost</small>
                                    <strong>₹{{ number_format((float) ($payrollRun->employer_contributions_total ?? 0), 2) }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>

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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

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
        (function() {
            function loadScript(src, callback) {
                var script = document.createElement('script');
                script.src = src;
                script.onload = callback;
                script.onerror = function() {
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
                    loadScript('https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js',
                        initialiseSelect2);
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
