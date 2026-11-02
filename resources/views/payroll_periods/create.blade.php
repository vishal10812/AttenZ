@extends('layouts.app')

@section('title', 'Add Payroll Period')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">Add Payroll Period</h4>
                <small class="text-muted">
                    Create a new payroll period
                </small>
            </div>

            <a href="{{ route('payroll-periods.index') }}" class="btn btn-secondary">

                <i class="fa fa-arrow-left me-1"></i>
                Back

            </a>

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


        {{-- Form Card --}}
        <div class="card">

            <div class="card-body">

                <form method="POST" action="{{ route('payroll-periods.store') }}">

                    @csrf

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
                                        {{ old('payroll_month') == $monthNumber ? 'selected' : '' }}>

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
                                        {{ old('payroll_year', now()->year) == $year ? 'selected' : '' }}>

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

                            <input type="date" name="period_start" id="period_start" value="{{ old('period_start') }}"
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

                            <input type="date" name="period_end" id="period_end" value="{{ old('period_end') }}"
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

                                <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>
                                    Draft
                                </option>

                                <option value="processing" {{ old('status') == 'processing' ? 'selected' : '' }}>
                                    Processing
                                </option>

                                <option value="processed" {{ old('status') == 'processed' ? 'selected' : '' }}>
                                    Processed
                                </option>

                                <option value="locked" {{ old('status') == 'locked' ? 'selected' : '' }}>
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

                        <button type="submit" class="btn btn-primary">

                            <i class="fa fa-save me-1"></i>
                            Save Payroll Period

                        </button>

                        <a href="{{ route('payroll-periods.index') }}" class="btn btn-secondary ms-2">

                            Cancel

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
