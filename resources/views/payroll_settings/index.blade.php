@extends('layouts.app')

@section('title', 'Payroll Settings')

@push('styles')
    <style>
        .ps-wrap {
            max-width: 1480px;
            margin: 0 auto;
        }

        .ps-hero {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 54%, #2563eb 100%);
            border: 1px solid rgba(147, 197, 253, 0.22);
            padding: 24px 28px;
            color: #ffffff;
            box-shadow: 0 14px 32px rgba(30, 58, 138, 0.2);
            margin-bottom: 18px;
        }

        .ps-hero::before {
            content: "";
            position: absolute;
            top: -55px;
            right: 120px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(96, 165, 250, 0.28) 0%, transparent 70%);
            pointer-events: none;
        }

        .ps-card {
            border-radius: 18px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04) !important;
            overflow: hidden;
        }

        .ps-card .card-header {
            background: #f8fafc !important;
            border-bottom: 1px solid #eef2f6 !important;
            padding: 14px 20px;
            font-size: 14px;
        }

        .ps-card .form-label {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
        }

        .ps-card .form-control,
        .ps-card .form-select {
            height: 40px;
            border-radius: 10px;
            font-size: 13.5px;
        }

        body.dashboard-dark .ps-card .card-header {
            background: #0d1629 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .ps-card .form-label {
            color: #94a3b8 !important;
        }
    </style>
@endpush

@section('content')
<div class="container-fluid ps-wrap py-2">
    <div class="ps-hero">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2"
                    style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22); font-size: 12px; font-weight: 600;">
                    <i class="fa-solid fa-sliders"></i> Statutory &amp; Compliance Configuration
                </span>
                <h3 class="mb-1 fw-bold text-white">Payroll Statutory &amp; CTC Settings</h3>
                <p class="mb-0" style="color: rgba(226, 232, 240, 0.85); font-size: 13.5px;">
                    Configure default CTC formulas, EPF/ESI rates, attendance proration policy, and tax defaults
                </p>
            </div>
        </div>
    </div>

    @include('payroll_settings._nav')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('payroll-settings.update') }}">
        @csrf

        <div class="row g-3">
            {{-- CTC Breakdown Defaults --}}
            <div class="col-md-6">
                <div class="card ps-card h-100">
                    <div class="card-header bg-light fw-semibold">
                        <i class="fa fa-calculator me-1 text-primary"></i> Default CTC Structure Percentages
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Basic Salary (% of Monthly CTC)</label>
                            <input type="number" step="0.01" min="1" max="100" name="PAYROLL_BASIC_PERCENT_OF_CTC"
                                class="form-control" value="{{ old('PAYROLL_BASIC_PERCENT_OF_CTC', $settings['PAYROLL_BASIC_PERCENT_OF_CTC']) }}" required>
                            <small class="text-muted">Used when no custom Salary Structure overrides Basic.</small>
                        </div>
                        <div class="mb-0">
                            <label class="form-label">HRA (% of Basic Salary)</label>
                            <input type="number" step="0.01" min="0" max="100" name="PAYROLL_HRA_PERCENT_OF_BASIC"
                                class="form-control" value="{{ old('PAYROLL_HRA_PERCENT_OF_BASIC', $settings['PAYROLL_HRA_PERCENT_OF_BASIC']) }}" required>
                            <small class="text-muted">Remaining Gross after Basic &amp; HRA automatically maps to Special Allowance.</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Attendance & Tax Defaults --}}
            <div class="col-md-6">
                <div class="card ps-card h-100">
                    <div class="card-header bg-light fw-semibold">
                        <i class="fa fa-calendar-check me-1 text-primary"></i> Attendance Proration &amp; Statutory Defaults
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Payroll Days Basis</label>
                                <select name="PAYROLL_DAYS_BASIS" class="form-select" required>
                                    <option value="calendar_days" {{ old('PAYROLL_DAYS_BASIS', $settings['PAYROLL_DAYS_BASIS']) === 'calendar_days' ? 'selected' : '' }}>
                                        Calendar Days (28/29/30/31)
                                    </option>
                                    <option value="working_days" {{ old('PAYROLL_DAYS_BASIS', $settings['PAYROLL_DAYS_BASIS']) === 'working_days' ? 'selected' : '' }}>
                                        Scheduled Working Days Only
                                    </option>
                                    <option value="fixed_30" {{ old('PAYROLL_DAYS_BASIS', $settings['PAYROLL_DAYS_BASIS']) === 'fixed_30' ? 'selected' : '' }}>
                                        Fixed 30 Days
                                    </option>
                                </select>
                            </div>
                            <input type="hidden" name="PAYROLL_DEFAULT_TAX_REGIME" value="new">
                            <div class="col-md-6">
                                <label class="form-label">Fallback PT State</label>
                                <select name="PAYROLL_DEFAULT_PT_STATE" class="form-select" required>
                                    @foreach ($ptStates as $state)
                                        <option value="{{ $state }}" {{ old('PAYROLL_DEFAULT_PT_STATE', $settings['PAYROLL_DEFAULT_PT_STATE']) === $state ? 'selected' : '' }}>
                                            {{ $state }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <div class="form-check form-switch mb-2">
                                    <input type="checkbox" class="form-check-input" id="strictPunch" name="PAYROLL_STRICT_PUNCH_REQUIRED" value="1"
                                        {{ old('PAYROLL_STRICT_PUNCH_REQUIRED', $settings['PAYROLL_STRICT_PUNCH_REQUIRED']) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="strictPunch">Strict Punch Required (0 punches = LOP)</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- EPF Settings --}}
            <div class="col-md-6">
                <div class="card ps-card h-100">
                    <div class="card-header bg-light fw-semibold">
                        <i class="fa fa-shield-alt me-1 text-success"></i> EPF Configuration
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Employee EPF (%)</label>
                                <input type="number" step="0.01" min="0" max="50" name="PAYROLL_EPF_EMPLOYEE_PERCENT"
                                    class="form-control" value="{{ old('PAYROLL_EPF_EMPLOYEE_PERCENT', $settings['PAYROLL_EPF_EMPLOYEE_PERCENT']) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Employer EPF (%)</label>
                                <input type="number" step="0.01" min="0" max="50" name="PAYROLL_EPF_EMPLOYER_PERCENT"
                                    class="form-control" value="{{ old('PAYROLL_EPF_EMPLOYER_PERCENT', $settings['PAYROLL_EPF_EMPLOYER_PERCENT']) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">EPF Wage Ceiling (₹)</label>
                                <input type="number" step="0.01" min="0" name="PAYROLL_EPF_WAGE_CEILING"
                                    class="form-control" value="{{ old('PAYROLL_EPF_WAGE_CEILING', $settings['PAYROLL_EPF_WAGE_CEILING']) }}" required>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <div class="form-check form-switch mb-2">
                                    <input type="checkbox" class="form-check-input" id="applyPfCeiling" name="PAYROLL_EPF_APPLY_WAGE_CEILING" value="1"
                                        {{ old('PAYROLL_EPF_APPLY_WAGE_CEILING', $settings['PAYROLL_EPF_APPLY_WAGE_CEILING']) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="applyPfCeiling">Cap PF Wage at Ceiling</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ESI Settings --}}
            <div class="col-md-6">
                <div class="card ps-card h-100">
                    <div class="card-header bg-light fw-semibold">
                        <i class="fa fa-heartbeat me-1 text-danger"></i> ESI Configuration
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Employee ESI (%)</label>
                                <input type="number" step="0.01" min="0" max="20" name="PAYROLL_ESI_EMPLOYEE_PERCENT"
                                    class="form-control" value="{{ old('PAYROLL_ESI_EMPLOYEE_PERCENT', $settings['PAYROLL_ESI_EMPLOYEE_PERCENT']) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Employer ESI (%)</label>
                                <input type="number" step="0.01" min="0" max="20" name="PAYROLL_ESI_EMPLOYER_PERCENT"
                                    class="form-control" value="{{ old('PAYROLL_ESI_EMPLOYER_PERCENT', $settings['PAYROLL_ESI_EMPLOYER_PERCENT']) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">ESI Wage Limit (₹)</label>
                                <input type="number" step="0.01" min="0" name="PAYROLL_ESI_WAGE_LIMIT"
                                    class="form-control" value="{{ old('PAYROLL_ESI_WAGE_LIMIT', $settings['PAYROLL_ESI_WAGE_LIMIT']) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">TDS Cess (%)</label>
                                <input type="number" step="0.01" min="0" max="100" name="PAYROLL_TDS_CESS_PERCENT"
                                    class="form-control" value="{{ old('PAYROLL_TDS_CESS_PERCENT', $settings['PAYROLL_TDS_CESS_PERCENT']) }}" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Salary Slip Branding --}}
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-light fw-semibold">
                        <i class="fa fa-file-invoice-dollar me-1 text-primary"></i> Salary Slip Branding &amp; Footer
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Company Name on Payslip</label>
                                <input type="text" name="PAYROLL_COMPANY_NAME" class="form-control"
                                    value="{{ old('PAYROLL_COMPANY_NAME', $settings['PAYROLL_COMPANY_NAME']) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Payslip Subtitle</label>
                                <input type="text" name="PAYROLL_COMPANY_SUBTITLE" class="form-control"
                                    value="{{ old('PAYROLL_COMPANY_SUBTITLE', $settings['PAYROLL_COMPANY_SUBTITLE']) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Footer Note</label>
                                <input type="text" name="PAYROLL_SLIP_FOOTER_NOTE" class="form-control"
                                    value="{{ old('PAYROLL_SLIP_FOOTER_NOTE', $settings['PAYROLL_SLIP_FOOTER_NOTE']) }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary px-4">
                <i class="fa fa-save me-1"></i> Save Statutory Settings
            </button>
        </div>
    </form>
</div>
@endsection
