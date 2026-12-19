@extends('layouts.app')

@section('title', 'Edit Payroll Period')

@push('styles')
    <style>
        .pp-form-hero {
            position: relative; overflow: hidden; border-radius: 20px;
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 54%, #2563eb 100%);
            border: 1px solid rgba(147, 197, 253, 0.22);
            padding: 22px 26px; color: #ffffff;
            box-shadow: 0 14px 32px rgba(30, 58, 138, 0.2); margin-bottom: 18px;
        }
    </style>
@endpush

@section('content')

    <div class="container-fluid py-2" style="max-width: 1180px;">

        {{-- Hero Header --}}
        <div class="pp-form-hero">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2"
                        style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22); font-size: 12px; font-weight: 600;">
                        <i class="fa-solid fa-pen-to-square"></i> Edit Period
                    </span>
                    <h4 class="mb-1 fw-bold text-white">Edit Payroll Period</h4>
                    <p class="mb-0" style="color: rgba(226, 232, 240, 0.85); font-size: 13px;">
                        Update payroll period dates and status
                    </p>
                </div>

                <a href="{{ route('payroll-periods.index') }}"
                    class="btn btn-light fw-semibold px-3 py-2 rounded-3 text-primary shadow-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>


        {{-- Validation Errors --}}
        @if ($errors->any())

            <div class="alert alert-danger">

                <strong>Please fix the following errors:</strong>

                <ul class="mb-0 mt-2">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif


        {{-- Form --}}
        <div class="card">

            <div class="card-body">

                <form method="POST" action="{{ route('payroll-periods.update', $payrollPeriod) }}">

                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        {{-- Payroll Month --}}
                        <div class="col-md-6">

                            <label for="payroll_month" class="form-label">

                                Payroll Month
                                <span class="text-danger">*</span>

                            </label>

                            <select name="payroll_month" id="payroll_month"
                                class="form-select @error('payroll_month') is-invalid @enderror" required>

                                <option value="">
                                    Select Month
                                </option>

                                @foreach ([
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ] as $monthNumber => $monthName)
                                    <option value="{{ $monthNumber }}"
                                        {{ old('payroll_month', $payrollPeriod->payroll_month) == $monthNumber ? 'selected' : '' }}>

                                        {{ $monthName }}

                                    </option>
                                @endforeach

                            </select>

                            @error('payroll_month')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Payroll Year --}}
                        <div class="col-md-6">

                            <label for="payroll_year" class="form-label">

                                Payroll Year
                                <span class="text-danger">*</span>

                            </label>

                            <select name="payroll_year" id="payroll_year"
                                class="form-select @error('payroll_year') is-invalid @enderror" required>

                                <option value="">
                                    Select Year
                                </option>

                                @for ($year = now()->year + 1; $year >= 2020; $year--)
                                    <option value="{{ $year }}"
                                        {{ old('payroll_year', $payrollPeriod->payroll_year) == $year ? 'selected' : '' }}>

                                        {{ $year }}

                                    </option>
                                @endfor

                            </select>

                            @error('payroll_year')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Period Start --}}
                        <div class="col-md-6">

                            <label for="period_start" class="form-label">

                                Period Start
                                <span class="text-danger">*</span>

                            </label>

                            <input type="date" name="period_start" id="period_start"
                                value="{{ old('period_start', optional($payrollPeriod->period_start)->format('Y-m-d')) }}"
                                class="form-control @error('period_start') is-invalid @enderror" required>

                            @error('period_start')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Period End --}}
                        <div class="col-md-6">

                            <label for="period_end" class="form-label">

                                Period End
                                <span class="text-danger">*</span>

                            </label>

                            <input type="date" name="period_end" id="period_end"
                                value="{{ old('period_end', optional($payrollPeriod->period_end)->format('Y-m-d')) }}"
                                class="form-control @error('period_end') is-invalid @enderror" required>

                            @error('period_end')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Status --}}
                        <div class="col-md-6">

                            <label for="status" class="form-label">

                                Status
                                <span class="text-danger">*</span>

                            </label>

                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror"
                                required>

                                <option value="draft"
                                    {{ old('status', $payrollPeriod->status) == 'draft' ? 'selected' : '' }}>
                                    Draft
                                </option>

                                <option value="processing"
                                    {{ old('status', $payrollPeriod->status) == 'processing' ? 'selected' : '' }}>
                                    Processing
                                </option>

                                <option value="processed"
                                    {{ old('status', $payrollPeriod->status) == 'processed' ? 'selected' : '' }}>
                                    Processed
                                </option>

                                <option value="locked"
                                    {{ old('status', $payrollPeriod->status) == 'locked' ? 'selected' : '' }}>
                                    Locked
                                </option>

                            </select>

                            @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- Buttons --}}
                    <div class="mt-4">

                        @if (!in_array($payrollPeriod->status, ['processed', 'locked']))
                            <button type="submit" class="btn btn-primary">

                                <i class="fa fa-save me-1"></i>
                                Update Payroll Period

                            </button>
                        @else
                            <div class="alert alert-warning mb-0">
                                This Payroll Period is
                                <strong>{{ ucfirst($payrollPeriod->status) }}</strong>
                                and cannot be edited.
                            </div>
                        @endif

                        <a href="{{ route('payroll-periods.index') }}" class="btn btn-secondary ms-2">

                            Cancel

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
