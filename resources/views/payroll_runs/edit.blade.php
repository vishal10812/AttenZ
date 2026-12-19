@extends('layouts.app')

@section('title', 'Edit Payroll Run')

@push('styles')
    <style>
        .pr-form-hero {
            position: relative; overflow: hidden; border-radius: 20px;
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 54%, #2563eb 100%);
            border: 1px solid rgba(147, 197, 253, 0.22);
            padding: 22px 26px; color: #ffffff;
            box-shadow: 0 14px 32px rgba(30, 58, 138, 0.2); margin-bottom: 18px;
        }
    </style>
@endpush

@section('content')

    <div class="container-fluid py-2" style="max-width: 1460px;">

        {{-- Hero Header --}}
        <div class="pr-form-hero">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2"
                        style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22); font-size: 12px; font-weight: 600;">
                        <i class="fa-solid fa-pen-to-square"></i> Edit Payroll Run
                    </span>
                    <h4 class="mb-1 fw-bold text-white">Edit Payroll Run</h4>
                    <p class="mb-0" style="color: rgba(226, 232, 240, 0.85); font-size: 13px;">
                        Update payroll run calculations, adjustments, and approval status
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    @if ($payrollRun->status === 'approved')
                        <form method="POST" action="{{ route('payroll-runs.reverse', $payrollRun->id) }}"
                            onsubmit="return confirm('Reverse this approved Payroll Run back to Draft for editing?');">
                            @csrf
                            <button type="submit" class="btn btn-warning fw-semibold px-3 py-2 rounded-3">
                                <i class="fa-solid fa-rotate-left me-1"></i>
                                Reverse to Draft
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('payroll-runs.index') }}"
                        class="btn btn-light fw-semibold px-3 py-2 rounded-3 text-primary shadow-sm">
                        <i class="fa-solid fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>
        </div>

        @if ($payrollRun->status === 'approved')
            <div class="alert alert-warning">
                This Payroll Run is <strong>Approved</strong>. Salary amounts and components are locked—reverse it to Draft to recalculate, or set status to Paid with payment details.
            </div>
        @elseif ($payrollRun->status === 'paid')
            <div class="alert alert-info">
                This Payroll Run is <strong>Paid</strong> and locked from modifications.
            </div>
        @endif


        {{-- Alerts --}}

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- Validation Errors --}}

        @if ($errors->any())

            <div class="alert alert-danger">

                <strong>
                    Please fix the following errors:
                </strong>

                <ul class="mb-0 mt-2">

                    @foreach ($errors->all() as $error)
                        <li>
                            {{ $error }}
                        </li>
                    @endforeach

                </ul>

            </div>

        @endif


        {{-- Form --}}

        <div class="card shadow-sm">

            <div class="card-body">

                <form action="{{ route('payroll-runs.update', $payrollRun->id) }}" method="POST">

                    @csrf

                    @method('PUT')


                    {{-- ========================================================= --}}
                    {{-- Payroll Basic Details --}}
                    {{-- ========================================================= --}}

                    <div class="row">

                        {{-- Payroll Period --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Payroll Period
                                <span class="text-danger">*</span>

                            </label>

                            <select name="payroll_period_id"
                                class="form-select @error('payroll_period_id') is-invalid @enderror" required>

                                <option value="">
                                    Select Payroll Period
                                </option>

                                @foreach ($payrollPeriods as $period)
                                    <option value="{{ $period->id }}"
                                        {{ old('payroll_period_id', $payrollRun->payroll_period_id) == $period->id ? 'selected' : '' }}>

                                        {{ $period->payroll_month }}/{{ $period->payroll_year }}

                                        —

                                        {{ \Carbon\Carbon::parse($period->period_start)->format('d M Y') }}

                                        to

                                        {{ \Carbon\Carbon::parse($period->period_end)->format('d M Y') }}

                                    </option>
                                @endforeach

                            </select>

                            @error('payroll_period_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Employee --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Employee
                                <span class="text-danger">*</span>

                            </label>

                            <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror"
                                required>

                                <option value="">
                                    Select Employee
                                </option>

                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}"
                                        {{ old('employee_id', $payrollRun->employee_id) == $employee->id ? 'selected' : '' }}>

                                        {{ $employee->name }}

                                    </option>
                                @endforeach

                            </select>

                            @error('employee_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Working Days --}}

                        <div class="col-md-3 mb-3">

                            <label class="form-label">

                                Working Days
                                <span class="text-danger">*</span>

                            </label>

                            <input type="number" name="working_days" step="0.01" min="0"
                                value="{{ old('working_days', $payrollRun->working_days) }}"
                                class="form-control @error('working_days') is-invalid @enderror" required>

                            @error('working_days')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Present Days --}}

                        <div class="col-md-3 mb-3">

                            <label class="form-label">

                                Present Days
                                <span class="text-danger">*</span>

                            </label>

                            <input type="number" name="present_days" step="0.01" min="0"
                                value="{{ old('present_days', $payrollRun->present_days) }}"
                                class="form-control @error('present_days') is-invalid @enderror" required>

                            @error('present_days')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Paid Days --}}

                        <div class="col-md-3 mb-3">

                            <label class="form-label">

                                Paid Days
                                <span class="text-danger">*</span>

                            </label>

                            <input type="number" name="paid_days" step="0.01" min="0"
                                value="{{ old('paid_days', $payrollRun->paid_days) }}"
                                class="form-control @error('paid_days') is-invalid @enderror" required>

                            @error('paid_days')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- LOP Days --}}

                        <div class="col-md-3 mb-3">

                            <label class="form-label">
                                LOP Days
                            </label>

                            <input type="number" name="lop_days" step="0.01" min="0"
                                value="{{ old('lop_days', $payrollRun->lop_days) }}"
                                class="form-control @error('lop_days') is-invalid @enderror">

                            @error('lop_days')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Gross Earnings --}}

                        <div class="col-md-3 mb-3">

                            <label class="form-label">

                                Gross Earnings
                                <span class="text-danger">*</span>

                            </label>

                            <input type="number" name="gross_earnings" step="0.01" min="0"
                                value="{{ old('gross_earnings', $payrollRun->gross_earnings) }}"
                                class="form-control @error('gross_earnings') is-invalid @enderror" required>

                            @error('gross_earnings')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Total Deductions --}}

                        <div class="col-md-3 mb-3">

                            <label class="form-label">

                                Total Deductions
                                <span class="text-danger">*</span>

                            </label>

                            <input type="number" name="total_deductions" step="0.01" min="0"
                                value="{{ old('total_deductions', $payrollRun->total_deductions) }}"
                                class="form-control @error('total_deductions') is-invalid @enderror" required>

                            @error('total_deductions')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Net Salary --}}

                        <div class="col-md-3 mb-3">

                            <label class="form-label">

                                Net Salary
                                <span class="text-danger">*</span>

                            </label>

                            <input type="number" name="net_salary" step="0.01" min="0"
                                value="{{ old('net_salary', $payrollRun->net_salary) }}"
                                class="form-control @error('net_salary') is-invalid @enderror" required>

                            @error('net_salary')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Payable Salary --}}

                        <div class="col-md-3 mb-3">

                            <label class="form-label">

                                Payable Salary
                                <span class="text-danger">*</span>

                            </label>

                            <input type="number" name="payable_salary" step="0.01" min="0"
                                value="{{ old('payable_salary', $payrollRun->payable_salary) }}"
                                class="form-control @error('payable_salary') is-invalid @enderror" required>

                            @error('payable_salary')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Status --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Status
                                <span class="text-danger">*</span>

                            </label>

                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>

                                <option value="draft"
                                    {{ old('status', $payrollRun->status) == 'draft' ? 'selected' : '' }}>
                                    Draft
                                </option>

                                <option value="approved"
                                    {{ old('status', $payrollRun->status) == 'approved' ? 'selected' : '' }}>
                                    Approved
                                </option>

                                <option value="paid"
                                    {{ old('status', $payrollRun->status) == 'paid' ? 'selected' : '' }}>
                                    Paid
                                </option>

                            </select>

                            @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Remarks --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Remarks
                            </label>

                            <textarea name="remarks" rows="3" class="form-control @error('remarks') is-invalid @enderror"
                                placeholder="Enter remarks">{{ old('remarks', $payrollRun->remarks) }}</textarea>

                            @error('remarks')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- ========================================================= --}}
                    {{-- Payroll Components --}}
                    {{-- ========================================================= --}}

                    <div class="card mt-4">

                        <div class="card-header d-flex justify-content-between align-items-center">

                            <div>

                                <h5 class="mb-0">
                                    Payroll Components
                                </h5>

                                <small class="text-muted">
                                    Add salary earnings and deductions
                                </small>

                            </div>

                            <button type="button" class="btn btn-sm btn-primary" id="addComponentBtn">

                                <i class="fa fa-plus me-1"></i>
                                Add Component

                            </button>

                        </div>


                        <div class="card-body">

                            <div id="componentsContainer">

                                @if (old('components'))

                                    @foreach (old('components') as $index => $oldComponent)
                                        <div class="component-row border rounded p-3 mb-3">

                                            <div class="row g-3 align-items-end">

                                                {{-- Component --}}

                                                <div class="col-md-5">

                                                    <label class="form-label">
                                                        Component
                                                    </label>

                                                    <select name="components[{{ $index }}][component_id]"
                                                        class="form-select" required>

                                                        <option value="">
                                                            Select Component
                                                        </option>

                                                        @foreach ($components as $item)
                                                            <option value="{{ $item->id }}"
                                                                {{ ($oldComponent['component_id'] ?? '') == $item->id ? 'selected' : '' }}>

                                                                {{ $item->component_name }}
                                                                -
                                                                {{ ucfirst($item->type) }}

                                                            </option>
                                                        @endforeach

                                                    </select>

                                                </div>


                                                {{-- Amount --}}

                                                <div class="col-md-3">

                                                    <label class="form-label">
                                                        Amount
                                                    </label>

                                                    <input type="number" name="components[{{ $index }}][amount]"
                                                        class="form-control" step="0.01" min="0"
                                                        value="{{ $oldComponent['amount'] ?? 0 }}">

                                                </div>


                                                {{-- Formula Remark --}}

                                                <div class="col-md-3">

                                                    <label class="form-label">
                                                        Formula Remark
                                                    </label>

                                                    <input type="text"
                                                        name="components[{{ $index }}][formula_remark]"
                                                        class="form-control" maxlength="255"
                                                        value="{{ $oldComponent['formula_remark'] ?? '' }}"
                                                        placeholder="Optional">

                                                </div>


                                                {{-- Remove --}}

                                                <div class="col-md-1">

                                                    <button type="button" class="btn btn-danger remove-component w-100"
                                                        title="Remove">

                                                        <i class="fa fa-trash"></i>

                                                    </button>

                                                </div>

                                            </div>

                                        </div>
                                    @endforeach
                                @elseif ($payrollRunComponents->count())
                                    @foreach ($payrollRunComponents as $index => $payrollComponent)
                                        <div class="component-row border rounded p-3 mb-3">

                                            <div class="row g-3 align-items-end">

                                                {{-- Component --}}

                                                <div class="col-md-5">

                                                    <label class="form-label">
                                                        Component
                                                    </label>

                                                    <select name="components[{{ $index }}][component_id]"
                                                        class="form-select" required>

                                                        <option value="">
                                                            Select Component
                                                        </option>

                                                        @foreach ($components as $item)
                                                            <option value="{{ $item->id }}"
                                                                {{ $payrollComponent->component_id == $item->id ? 'selected' : '' }}>

                                                                {{ $item->component_name }}
                                                                -
                                                                {{ ucfirst($item->type) }}

                                                            </option>
                                                        @endforeach

                                                    </select>

                                                </div>


                                                {{-- Amount --}}

                                                <div class="col-md-3">

                                                    <label class="form-label">
                                                        Amount
                                                    </label>

                                                    <input type="number" name="components[{{ $index }}][amount]"
                                                        class="form-control" step="0.01" min="0"
                                                        value="{{ $payrollComponent->amount ?? 0 }}">

                                                </div>


                                                {{-- Formula Remark --}}

                                                <div class="col-md-3">

                                                    <label class="form-label">
                                                        Formula Remark
                                                    </label>

                                                    <input type="text"
                                                        name="components[{{ $index }}][formula_remark]"
                                                        class="form-control" maxlength="255"
                                                        value="{{ $payrollComponent->formula_remark ?? '' }}"
                                                        placeholder="Optional">

                                                </div>


                                                {{-- Remove --}}

                                                <div class="col-md-1">

                                                    <button type="button" class="btn btn-danger remove-component w-100"
                                                        title="Remove">

                                                        <i class="fa fa-trash"></i>

                                                    </button>

                                                </div>

                                            </div>

                                        </div>
                                    @endforeach
                                @else
                                    <div class="component-row border rounded p-3 mb-3">

                                        <div class="row g-3 align-items-end">

                                            <div class="col-md-5">

                                                <label class="form-label">
                                                    Component
                                                </label>

                                                <select name="components[0][component_id]" class="form-select">

                                                    <option value="">
                                                        Select Component
                                                    </option>

                                                    @foreach ($components as $item)
                                                        <option value="{{ $item->id }}">

                                                            {{ $item->component_name }}
                                                            -
                                                            {{ ucfirst($item->type) }}

                                                        </option>
                                                    @endforeach

                                                </select>

                                            </div>


                                            <div class="col-md-3">

                                                <label class="form-label">
                                                    Amount
                                                </label>

                                                <input type="number" name="components[0][amount]" class="form-control"
                                                    step="0.01" min="0" value="0">

                                            </div>


                                            <div class="col-md-3">

                                                <label class="form-label">
                                                    Formula Remark
                                                </label>

                                                <input type="text" name="components[0][formula_remark]"
                                                    class="form-control" maxlength="255" placeholder="Optional">

                                            </div>


                                            <div class="col-md-1">

                                                <button type="button" class="btn btn-danger remove-component w-100"
                                                    title="Remove">

                                                    <i class="fa fa-trash"></i>

                                                </button>

                                            </div>

                                        </div>

                                    </div>

                                @endif

                            </div>

                        </div>

                    </div>


                    {{-- ========================================================= --}}
                    {{-- Payroll Payments --}}
                    {{-- ========================================================= --}}

                    <div class="card mt-4">

                        <div class="card-header d-flex justify-content-between align-items-center">

                            <div>

                                <h5 class="mb-0">
                                    Payroll Payments
                                </h5>

                                <small class="text-muted">
                                    Add payment details
                                </small>

                            </div>

                            <button type="button" class="btn btn-sm btn-primary" id="addPaymentBtn">

                                <i class="fa fa-plus me-1"></i>
                                Add Payment

                            </button>

                        </div>


                        <div class="card-body">

                            <div id="paymentsContainer">

                                @if (old('payments'))

                                    @foreach (old('payments') as $index => $oldPayment)
                                        <div class="payment-row border rounded p-3 mb-3">

                                            <div class="row g-3 align-items-end">

                                                {{-- Payment Date --}}

                                                <div class="col-md-2">

                                                    <label class="form-label">
                                                        Payment Date
                                                    </label>

                                                    <input type="date"
                                                        name="payments[{{ $index }}][payment_date]"
                                                        class="form-control"
                                                        value="{{ $oldPayment['payment_date'] ?? '' }}">

                                                </div>


                                                {{-- Payment Mode --}}

                                                <div class="col-md-2">

                                                    <label class="form-label">
                                                        Payment Mode
                                                    </label>

                                                    <select name="payments[{{ $index }}][payment_mode]"
                                                        class="form-select">

                                                        <option value="">
                                                            Select Mode
                                                        </option>

                                                        <option value="bank_transfer"
                                                            {{ ($oldPayment['payment_mode'] ?? '') == 'bank_transfer' ? 'selected' : '' }}>
                                                            Bank Transfer
                                                        </option>

                                                        <option value="upi"
                                                            {{ ($oldPayment['payment_mode'] ?? '') == 'upi' ? 'selected' : '' }}>
                                                            UPI
                                                        </option>

                                                        <option value="cash"
                                                            {{ ($oldPayment['payment_mode'] ?? '') == 'cash' ? 'selected' : '' }}>
                                                            Cash
                                                        </option>

                                                        <option value="cheque"
                                                            {{ ($oldPayment['payment_mode'] ?? '') == 'cheque' ? 'selected' : '' }}>
                                                            Cheque
                                                        </option>

                                                    </select>

                                                </div>


                                                {{-- UTR Number --}}

                                                <div class="col-md-2">

                                                    <label class="form-label">
                                                        UTR Number
                                                    </label>

                                                    <input type="text"
                                                        name="payments[{{ $index }}][utr_number]"
                                                        class="form-control" maxlength="100"
                                                        value="{{ $oldPayment['utr_number'] ?? '' }}"
                                                        placeholder="Optional">

                                                </div>


                                                {{-- Amount Paid --}}

                                                <div class="col-md-2">

                                                    <label class="form-label">
                                                        Amount Paid
                                                    </label>

                                                    <input type="number"
                                                        name="payments[{{ $index }}][amount_paid]"
                                                        class="form-control" step="0.01" min="0"
                                                        value="{{ $oldPayment['amount_paid'] ?? '' }}">

                                                </div>


                                                {{-- Payment Status --}}

                                                <div class="col-md-2">

                                                    <label class="form-label">
                                                        Payment Status
                                                    </label>

                                                    <select name="payments[{{ $index }}][payment_status]"
                                                        class="form-select">

                                                        <option value="pending"
                                                            {{ ($oldPayment['payment_status'] ?? 'pending') == 'pending' ? 'selected' : '' }}>
                                                            Pending
                                                        </option>

                                                        <option value="processed"
                                                            {{ ($oldPayment['payment_status'] ?? '') == 'processed' ? 'selected' : '' }}>
                                                            Processed
                                                        </option>

                                                        <option value="failed"
                                                            {{ ($oldPayment['payment_status'] ?? '') == 'failed' ? 'selected' : '' }}>
                                                            Failed
                                                        </option>

                                                    </select>

                                                </div>


                                                {{-- Remove --}}

                                                <div class="col-md-2">

                                                    <button type="button" class="btn btn-danger remove-payment w-100">

                                                        <i class="fa fa-trash me-1"></i>
                                                        Remove

                                                    </button>

                                                </div>

                                            </div>

                                        </div>
                                    @endforeach
                                @elseif ($payrollPayments->count())
                                    @foreach ($payrollPayments as $index => $payment)
                                        <div class="payment-row border rounded p-3 mb-3">

                                            <div class="row g-3 align-items-end">

                                                {{-- Payment Date --}}

                                                <div class="col-md-2">

                                                    <label class="form-label">
                                                        Payment Date
                                                    </label>

                                                    <input type="date"
                                                        name="payments[{{ $index }}][payment_date]"
                                                        class="form-control"
                                                        value="{{ $payment->payment_date ? $payment->payment_date->format('Y-m-d') : '' }}">

                                                </div>


                                                {{-- Payment Mode --}}

                                                <div class="col-md-2">

                                                    <label class="form-label">
                                                        Payment Mode
                                                    </label>

                                                    <select name="payments[{{ $index }}][payment_mode]"
                                                        class="form-select">

                                                        <option value="">
                                                            Select Mode
                                                        </option>

                                                        <option value="bank_transfer"
                                                            {{ $payment->payment_mode == 'bank_transfer' ? 'selected' : '' }}>
                                                            Bank Transfer
                                                        </option>

                                                        <option value="upi"
                                                            {{ $payment->payment_mode == 'upi' ? 'selected' : '' }}>
                                                            UPI
                                                        </option>

                                                        <option value="cash"
                                                            {{ $payment->payment_mode == 'cash' ? 'selected' : '' }}>
                                                            Cash
                                                        </option>

                                                        <option value="cheque"
                                                            {{ $payment->payment_mode == 'cheque' ? 'selected' : '' }}>
                                                            Cheque
                                                        </option>

                                                    </select>

                                                </div>


                                                {{-- UTR Number --}}

                                                <div class="col-md-2">

                                                    <label class="form-label">
                                                        UTR Number
                                                    </label>

                                                    <input type="text"
                                                        name="payments[{{ $index }}][utr_number]"
                                                        class="form-control" maxlength="100"
                                                        value="{{ $payment->utr_number ?? '' }}" placeholder="Optional">

                                                </div>


                                                {{-- Amount Paid --}}

                                                <div class="col-md-2">

                                                    <label class="form-label">
                                                        Amount Paid
                                                    </label>

                                                    <input type="number"
                                                        name="payments[{{ $index }}][amount_paid]"
                                                        class="form-control" step="0.01" min="0"
                                                        value="{{ $payment->amount_paid ?? '' }}">

                                                </div>


                                                {{-- Payment Status --}}

                                                <div class="col-md-2">

                                                    <label class="form-label">
                                                        Payment Status
                                                    </label>

                                                    <select name="payments[{{ $index }}][payment_status]"
                                                        class="form-select">

                                                        <option value="pending"
                                                            {{ $payment->payment_status == 'pending' ? 'selected' : '' }}>
                                                            Pending
                                                        </option>

                                                        <option value="processed"
                                                            {{ $payment->payment_status == 'processed' ? 'selected' : '' }}>
                                                            Processed
                                                        </option>

                                                        <option value="failed"
                                                            {{ $payment->payment_status == 'failed' ? 'selected' : '' }}>
                                                            Failed
                                                        </option>

                                                    </select>

                                                </div>


                                                {{-- Remove --}}

                                                <div class="col-md-2">

                                                    <button type="button" class="btn btn-danger remove-payment w-100">

                                                        <i class="fa fa-trash me-1"></i>
                                                        Remove

                                                    </button>

                                                </div>

                                            </div>

                                        </div>
                                    @endforeach
                                @else
                                    <div class="payment-row border rounded p-3 mb-3">

                                        <div class="row g-3 align-items-end">

                                            <div class="col-md-2">

                                                <label class="form-label">
                                                    Payment Date
                                                </label>

                                                <input type="date" name="payments[0][payment_date]"
                                                    class="form-control">

                                            </div>


                                            <div class="col-md-2">

                                                <label class="form-label">
                                                    Payment Mode
                                                </label>

                                                <select name="payments[0][payment_mode]" class="form-select">

                                                    <option value="">
                                                        Select Mode
                                                    </option>

                                                    <option value="bank_transfer">
                                                        Bank Transfer
                                                    </option>

                                                    <option value="upi">
                                                        UPI
                                                    </option>

                                                    <option value="cash">
                                                        Cash
                                                    </option>

                                                    <option value="cheque">
                                                        Cheque
                                                    </option>

                                                </select>

                                            </div>


                                            <div class="col-md-2">

                                                <label class="form-label">
                                                    UTR Number
                                                </label>

                                                <input type="text" name="payments[0][utr_number]" class="form-control"
                                                    maxlength="100" placeholder="Optional">

                                            </div>


                                            <div class="col-md-2">

                                                <label class="form-label">
                                                    Amount Paid
                                                </label>

                                                <input type="number" name="payments[0][amount_paid]"
                                                    class="form-control" step="0.01" min="0">

                                            </div>


                                            <div class="col-md-2">

                                                <label class="form-label">
                                                    Payment Status
                                                </label>

                                                <select name="payments[0][payment_status]" class="form-select">

                                                    <option value="pending" selected>
                                                        Pending
                                                    </option>

                                                    <option value="processed">
                                                        Processed
                                                    </option>

                                                    <option value="failed">
                                                        Failed
                                                    </option>

                                                </select>

                                            </div>


                                            <div class="col-md-2">

                                                <button type="button" class="btn btn-danger remove-payment w-100">

                                                    <i class="fa fa-trash me-1"></i>
                                                    Remove

                                                </button>

                                            </div>

                                        </div>

                                    </div>

                                @endif

                            </div>

                        </div>

                    </div>


                    {{-- ========================================================= --}}
                    {{-- Buttons --}}
                    {{-- ========================================================= --}}

                    <div class="mt-4">

                        <button type="submit" class="btn btn-primary">

                            <i class="fa fa-save me-1"></i>
                            Update Payroll Run

                        </button>


                        <a href="{{ route('payroll-runs.index') }}" class="btn btn-secondary ms-2">

                            Cancel

                        </a>

                    </div>


                </form>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- JavaScript --}}
    {{-- ========================================================= --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            let componentIndex =
                document.querySelectorAll('.component-row').length;

            let paymentIndex =
                document.querySelectorAll('.payment-row').length;


            /*
            |--------------------------------------------------------------------------
            | Add Component
            |--------------------------------------------------------------------------
            */

            document
                .getElementById('addComponentBtn')
                .addEventListener('click', function() {

                    const container =
                        document.getElementById('componentsContainer');

                    const row =
                        document.createElement('div');

                    row.className =
                        'component-row border rounded p-3 mb-3';

                    row.innerHTML = `

                        <div class="row g-3 align-items-end">

                            <div class="col-md-5">

                                <label class="form-label">
                                    Component
                                </label>

                                <select
                                    name="components[${componentIndex}][component_id]"
                                    class="form-select"
                                    required>

                                    <option value="">
                                        Select Component
                                    </option>

                                    @foreach ($components as $item)

                                        <option value="{{ $item->id }}">

                                            {{ $item->component_name }}
                                            -
                                            {{ ucfirst($item->type) }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>


                            <div class="col-md-3">

                                <label class="form-label">
                                    Amount
                                </label>

                                <input
                                    type="number"
                                    name="components[${componentIndex}][amount]"
                                    class="form-control"
                                    step="0.01"
                                    min="0"
                                    value="0">

                            </div>


                            <div class="col-md-3">

                                <label class="form-label">
                                    Formula Remark
                                </label>

                                <input
                                    type="text"
                                    name="components[${componentIndex}][formula_remark]"
                                    class="form-control"
                                    maxlength="255"
                                    placeholder="Optional">

                            </div>


                            <div class="col-md-1">

                                <button
                                    type="button"
                                    class="btn btn-danger remove-component w-100"
                                    title="Remove">

                                    <i class="fa fa-trash"></i>

                                </button>

                            </div>

                        </div>

                    `;

                    container.appendChild(row);

                    componentIndex++;

                });


            /*
            |--------------------------------------------------------------------------
            | Remove Component
            |--------------------------------------------------------------------------
            */

            document.addEventListener('click', function(event) {

                const button =
                    event.target.closest('.remove-component');

                if (!button) {
                    return;
                }

                const rows =
                    document.querySelectorAll('.component-row');

                if (rows.length <= 1) {

                    alert(
                        'At least one component row is required.'
                    );

                    return;

                }

                button
                    .closest('.component-row')
                    .remove();

            });


            /*
            |--------------------------------------------------------------------------
            | Add Payment
            |--------------------------------------------------------------------------
            */

            document
                .getElementById('addPaymentBtn')
                .addEventListener('click', function() {

                    const container =
                        document.getElementById('paymentsContainer');

                    const row =
                        document.createElement('div');

                    row.className =
                        'payment-row border rounded p-3 mb-3';

                    row.innerHTML = `

                        <div class="row g-3 align-items-end">

                            <div class="col-md-2">

                                <label class="form-label">
                                    Payment Date
                                </label>

                                <input
                                    type="date"
                                    name="payments[${paymentIndex}][payment_date]"
                                    class="form-control">

                            </div>


                            <div class="col-md-2">

                                <label class="form-label">
                                    Payment Mode
                                </label>

                                <select
                                    name="payments[${paymentIndex}][payment_mode]"
                                    class="form-select">

                                    <option value="">
                                        Select Mode
                                    </option>

                                    <option value="bank_transfer">
                                        Bank Transfer
                                    </option>

                                    <option value="upi">
                                        UPI
                                    </option>

                                    <option value="cash">
                                        Cash
                                    </option>

                                    <option value="cheque">
                                        Cheque
                                    </option>

                                </select>

                            </div>


                            <div class="col-md-2">

                                <label class="form-label">
                                    UTR Number
                                </label>

                                <input
                                    type="text"
                                    name="payments[${paymentIndex}][utr_number]"
                                    class="form-control"
                                    maxlength="100"
                                    placeholder="Optional">

                            </div>


                            <div class="col-md-2">

                                <label class="form-label">
                                    Amount Paid
                                </label>

                                <input
                                    type="number"
                                    name="payments[${paymentIndex}][amount_paid]"
                                    class="form-control"
                                    step="0.01"
                                    min="0">

                            </div>


                            <div class="col-md-2">

                                <label class="form-label">
                                    Payment Status
                                </label>

                                <select
                                    name="payments[${paymentIndex}][payment_status]"
                                    class="form-select">

                                    <option
                                        value="pending"
                                        selected>
                                        Pending
                                    </option>

                                    <option value="processed">
                                        Processed
                                    </option>

                                    <option value="failed">
                                        Failed
                                    </option>

                                </select>

                            </div>


                            <div class="col-md-2">

                                <button
                                    type="button"
                                    class="btn btn-danger remove-payment w-100">

                                    <i class="fa fa-trash me-1"></i>
                                    Remove

                                </button>

                            </div>

                        </div>

                    `;

                    container.appendChild(row);

                    paymentIndex++;

                });


            /*
            |--------------------------------------------------------------------------
            | Remove Payment
            |--------------------------------------------------------------------------
            */

            document.addEventListener('click', function(event) {

                const button =
                    event.target.closest('.remove-payment');

                if (!button) {
                    return;
                }

                const rows =
                    document.querySelectorAll('.payment-row');

                if (rows.length <= 1) {

                    alert(
                        'At least one payment row is required.'
                    );

                    return;

                }

                button
                    .closest('.payment-row')
                    .remove();

            });

        });
    </script>

@endsection
