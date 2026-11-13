@extends('layouts.app')

@section('title', 'Edit Invoice')

@section('content')

    <div class="container-fluid">

        <div class="card shadow-sm border-0">

            {{-- Header --}}
            <div class="card-header bg-white border-bottom py-3">
                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h4 class="mb-0 fw-semibold">
                            Edit Invoice
                        </h4>

                        <small class="text-muted">
                            Update invoice and payment information
                        </small>
                    </div>

                    <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">
                        <i class="fa fa-arrow-left me-1"></i>
                        Back
                    </a>

                </div>
            </div>


            <div class="card-body p-4">

                <form action="{{ route('invoices.update', $invoice->id) }}" method="POST" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')


                    {{-- =========================================================
                        BASIC INFORMATION
                    ========================================================= --}}

                    <div class="section-card mb-4">

                        <div class="section-header">
                            <div>
                                <i class="fa fa-file-invoice me-2"></i>
                                Invoice Information
                            </div>
                        </div>

                        <div class="row p-3">

                            {{-- Invoice No --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Invoice No
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="invoice_no" maxlength="16"
                                    value="{{ old('invoice_no', $invoice->invoice_no) }}"
                                    class="form-control @error('invoice_no') is-invalid @enderror"
                                    placeholder="Enter Invoice Number" required>

                                @error('invoice_no')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- GST Number --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    GST Number
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="gst_no" value="{{ old('gst_no', $invoice->gst_no) }}"
                                    class="form-control @error('gst_no') is-invalid @enderror" required>

                                @error('gst_no')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Customer --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Customer
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror"
                                    required>

                                    <option value="">
                                        Select Customer
                                    </option>

                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}"
                                            {{ old('customer_id', $invoice->customer_id) == $customer->id ? 'selected' : '' }}>

                                            {{ $customer->customer }}

                                        </option>
                                    @endforeach

                                </select>

                                @error('customer_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Candidate Name --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Candidate Name
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="candidate_name"
                                    value="{{ old('candidate_name', $invoice->candidate_name) }}" class="form-control"
                                    required>

                            </div>


                            {{-- Joining Date --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Joining Date
                                </label>

                                <input type="date" name="joining_date"
                                    value="{{ old(
                                        'joining_date',
                                        $invoice->joining_date ? \Carbon\Carbon::parse($invoice->joining_date)->format('Y-m-d') : '',
                                    ) }}"
                                    class="form-control">

                            </div>


                            {{-- Candidate Type --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Candidate Type
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="candidate_type" class="form-select" required>

                                    @php
                                        $candidateType = old('candidate_type', $invoice->candidate_type ?? 'Full Time');
                                    @endphp

                                    <option value="Full Time" {{ $candidateType == 'Full Time' ? 'selected' : '' }}>
                                        Full Time
                                    </option>

                                    <option value="Part Time" {{ $candidateType == 'Part Time' ? 'selected' : '' }}>
                                        Part Time
                                    </option>

                                    <option value="Contract" {{ $candidateType == 'Contract' ? 'selected' : '' }}>
                                        Contract
                                    </option>

                                    <option value="Internship" {{ $candidateType == 'Internship' ? 'selected' : '' }}>
                                        Internship
                                    </option>

                                    <option value="Freelance" {{ $candidateType == 'Freelance' ? 'selected' : '' }}>
                                        Freelance
                                    </option>

                                    <option value="Trainer" {{ $candidateType == 'Trainer' ? 'selected' : '' }}>
                                        Trainer
                                    </option>

                                </select>

                            </div>


                            {{-- Invoice Date --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Invoice Date
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="date" name="invoice_date"
                                    value="{{ old(
                                        'invoice_date',
                                        $invoice->invoice_date ? \Carbon\Carbon::parse($invoice->invoice_date)->format('Y-m-d') : '',
                                    ) }}"
                                    class="form-control" required>

                            </div>

                        </div>

                    </div>


                    {{-- =========================================================
                        AMOUNT CALCULATION
                    ========================================================= --}}

                    <div class="section-card mb-4">

                        <div class="section-header">
                            <div>
                                <i class="fa fa-calculator me-2"></i>
                                Invoice Amount & Tax Calculation
                            </div>
                        </div>

                        <div class="row p-3">


                            {{-- Base Amount --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Base Amount
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="number" step="0.01" min="0" id="base_amount" name="base_amount"
                                    value="{{ old('base_amount', $invoice->base_amount) }}" class="form-control" required>

                            </div>


                            {{-- GST Percentage --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    GST Percentage (%)
                                </label>

                                <input type="number" step="0.01" min="0" max="100" id="gst_percentage"
                                    name="gst_percentage"
                                    value="{{ old('gst_percentage', $invoice->gst_percentage ?? 0) }}"
                                    class="form-control">

                            </div>


                            {{-- GST Amount --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    GST Amount
                                </label>

                                <input type="number" step="0.01" id="gst_amount" name="gst_amount"
                                    value="{{ old('gst_amount', $invoice->gst_amount ?? 0) }}"
                                    class="form-control calculated-field" readonly>

                            </div>


                            {{-- Invoice Amount --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Invoice Amount
                                </label>

                                <input type="number" step="0.01" id="invoice_amount" name="invoice_amount"
                                    value="{{ old('invoice_amount', $invoice->invoice_amount ?? 0) }}"
                                    class="form-control calculated-field" readonly>

                            </div>


                            {{-- TDS Percentage --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    TDS Percentage (%)
                                </label>

                                <input type="number" step="0.01" min="0" max="100" id="tds_percentage"
                                    name="tds_percentage"
                                    value="{{ old('tds_percentage', $invoice->tds_percentage ?? 0) }}"
                                    class="form-control">

                            </div>


                            {{-- TDS Amount --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    TDS Amount
                                </label>

                                <input type="number" step="0.01" id="tds_amount" name="tds_amount"
                                    value="{{ old('tds_amount', $invoice->tds_amount ?? 0) }}"
                                    class="form-control calculated-field" readonly>

                            </div>


                            {{-- Payment After TDS --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Payment After TDS
                                </label>

                                <input type="number" step="0.01" id="payment_after_tds" name="payment_after_tds"
                                    value="{{ old('payment_after_tds', $invoice->payment_after_tds ?? 0) }}"
                                    class="form-control calculated-field" readonly>

                            </div>

                        </div>

                    </div>


                    {{-- =========================================================
                        TDS PAYMENT
                    ========================================================= --}}

                    <div class="section-card mb-4">

                        <div class="section-header">
                            <div>
                                <i class="fa fa-money-bill me-2"></i>
                                TDS Payment Information
                            </div>
                        </div>

                        <div class="row p-3">


                            {{-- TDS Payment Status --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    TDS Payment Status
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="tds_paid_by_customer" id="tds_paid_by_customer" class="form-select"
                                    required>

                                    @php
                                        $tdsStatus = old(
                                            'tds_paid_by_customer',
                                            $invoice->tds_paid_by_customer ?? 'No',
                                        );
                                    @endphp

                                    <option value="No" {{ $tdsStatus == 'No' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="Partial" {{ $tdsStatus == 'Partial' ? 'selected' : '' }}>
                                        Partial
                                    </option>

                                    <option value="Yes" {{ $tdsStatus == 'Yes' ? 'selected' : '' }}>
                                        Paid
                                    </option>

                                </select>

                            </div>


                            {{-- TDS Paid Amount --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    TDS Paid Amount
                                </label>

                                <input type="number" step="0.01" min="0" id="tds_paid_amount"
                                    name="tds_paid_amount"
                                    value="{{ old('tds_paid_amount', $invoice->tds_paid_amount ?? 0) }}"
                                    class="form-control">

                            </div>


                            {{-- TDS Balance --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    TDS Balance Amount
                                </label>

                                <input type="number" step="0.01" id="tds_balance_amount" name="tds_balance_amount"
                                    value="{{ old('tds_balance_amount', $invoice->tds_balance_amount ?? 0) }}"
                                    class="form-control calculated-field" readonly>

                            </div>

                        </div>

                    </div>


                    {{-- =========================================================
                        PAYMENT DETAILS
                    ========================================================= --}}

                    <div class="section-card mb-4">

                        <div class="section-header">
                            <div>
                                <i class="fa fa-credit-card me-2"></i>
                                Payment Details
                            </div>
                        </div>

                        <div class="row p-3">


                            {{-- Payment Received --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Payment Received
                                </label>

                                <input type="number" step="0.01" min="0" id="payment_received"
                                    name="payment_received"
                                    value="{{ old('payment_received', $invoice->payment_received ?? 0) }}"
                                    class="form-control">

                            </div>


                            {{-- Payment Pending --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Payment Pending
                                </label>

                                <input type="number" step="0.01" id="payment_pending" name="payment_pending"
                                    value="{{ old('payment_pending', $invoice->payment_pending ?? 0) }}"
                                    class="form-control calculated-field" readonly>

                            </div>


                            {{-- Payment Status --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Payment Status
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="payment_status" class="form-select" required>

                                    <option value="Payment Submitted"
                                        {{ old('payment_status', $invoice->payment_status) == 'Payment Submitted' ? 'selected' : '' }}>
                                        Payment Submitted
                                    </option>

                                    <option value="Payment pending"
                                        {{ old('payment_status', $invoice->payment_status) == 'Payment pending' ? 'selected' : '' }}>
                                        Payment Pending
                                    </option>

                                    <option value="Partial Paid"
                                        {{ old('payment_status', $invoice->payment_status) == 'Partial Paid' ? 'selected' : '' }}>
                                        Partial Paid
                                    </option>

                                    <option value="Paid"
                                        {{ old('payment_status', $invoice->payment_status) == 'Paid' ? 'selected' : '' }}>
                                        Paid
                                    </option>

                                </select>

                            </div>


                            {{-- Payment Date --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Payment Date
                                </label>

                                <input type="date" name="payment_date"
                                    value="{{ old(
                                        'payment_date',
                                        $invoice->payment_date ? \Carbon\Carbon::parse($invoice->payment_date)->format('Y-m-d') : '',
                                    ) }}"
                                    class="form-control">

                            </div>


                            {{-- Payment Method --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Payment Method
                                </label>

                                @php
                                    $paymentMethod = old('payment_method', $invoice->payment_method);
                                @endphp

                                <select name="payment_method" class="form-select">

                                    <option value="">Select</option>

                                    @foreach (['Cash', 'Cheque', 'Credit Card', 'Debit Card', 'Net Banking', 'UPI', 'NEFT', 'RTGS', 'IMPS'] as $method)
                                        <option value="{{ $method }}"
                                            {{ $paymentMethod == $method ? 'selected' : '' }}>

                                            {{ $method }}

                                        </option>
                                    @endforeach

                                </select>

                            </div>


                            {{-- Payment Ref No --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Payment Ref No
                                </label>

                                <input type="text" name="payment_ref_no"
                                    value="{{ old('payment_ref_no', $invoice->payment_ref_no) }}" class="form-control">

                            </div>

                        </div>

                    </div>


                    {{-- =========================================================
                        OTHER INFORMATION
                    ========================================================= --}}

                    <div class="section-card mb-4">

                        <div class="section-header">
                            <div>
                                <i class="fa fa-info-circle me-2"></i>
                                Other Information
                            </div>
                        </div>

                        <div class="row p-3">


                            {{-- Invoice Type --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Invoice Type
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="invoice_type" class="form-select" required>

                                    <option value="">Select Invoice Type</option>

                                    <option value="Proforma Invoice"
                                        {{ old('invoice_type', $invoice->invoice_type) == 'Proforma Invoice' ? 'selected' : '' }}>
                                        Proforma Invoice
                                    </option>

                                    <option value="Tax Invoice"
                                        {{ old('invoice_type', $invoice->invoice_type) == 'Tax Invoice' ? 'selected' : '' }}>
                                        Tax Invoice
                                    </option>

                                    <option value="Cash Invoice"
                                        {{ old('invoice_type', $invoice->invoice_type) == 'Cash Invoice' ? 'selected' : '' }}>
                                        Cash Invoice
                                    </option>

                                </select>

                            </div>


                            {{-- Follow Up Date --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Follow Up Date
                                </label>

                                <input type="date" name="follow_up_date"
                                    value="{{ old(
                                        'follow_up_date',
                                        $invoice->follow_up_date ? \Carbon\Carbon::parse($invoice->follow_up_date)->format('Y-m-d') : '',
                                    ) }}"
                                    class="form-control">

                            </div>


                            {{-- Invoice File --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Invoice File
                                </label>

                                <input type="file" name="invoice_file" class="form-control"
                                    accept=".pdf,.jpg,.jpeg,.png">

                                @if ($invoice->invoice_file)
                                    <div class="mt-2">

                                        <a href="{{ Storage::url($invoice->invoice_file) }}" target="_blank"
                                            class="btn btn-sm btn-outline-primary">

                                            <i class="fa fa-eye me-1"></i>
                                            View Existing File

                                        </a>

                                    </div>
                                @endif

                            </div>

                        </div>

                    </div>


                    {{-- =========================================================
                        ADD NEW REMARK
                    ========================================================= --}}

                    <div class="section-card mb-4">

                        <div class="section-header">
                            <div>
                                <i class="fa fa-comment me-2"></i>
                                Add New Remark
                            </div>
                        </div>

                        <div class="row p-3">


                            {{-- Remark Type --}}
                            <div class="col-lg-4 col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Remark Type
                                </label>

                                <select name="remark_type" class="form-select">

                                    <option value="Update">
                                        Update
                                    </option>

                                    <option value="Follow Up">
                                        Follow Up
                                    </option>

                                    <option value="Delay">
                                        Delay
                                    </option>

                                    <option value="Others">
                                        Others
                                    </option>

                                    <option value="Escalation">
                                        Escalation
                                    </option>

                                </select>

                            </div>


                            {{-- Remarks --}}
                            <div class="col-lg-8 mb-3">

                                <label class="form-label fw-semibold">
                                    Remarks
                                </label>

                                <textarea name="remarks" rows="3" class="form-control" placeholder="Enter new remarks">{{ old('remarks') }}</textarea>

                            </div>

                        </div>

                    </div>


                    {{-- =========================================================
                        REMARK HISTORY
                    ========================================================= --}}

                    @if (isset($remarks) && $remarks->count())

                        <div class="section-card mb-4">

                            <div class="section-header">
                                <div>
                                    <i class="fa fa-history me-2"></i>
                                    Remarks History
                                </div>
                            </div>

                            <div class="table-responsive">

                                <table class="table table-hover mb-0">

                                    <thead class="table-light">

                                        <tr>
                                            <th>#</th>
                                            <th>Remark Type</th>
                                            <th>Remarks</th>
                                            <th>Created By</th>
                                            <th>Date</th>
                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach ($remarks as $key => $remark)
                                            <tr class="{{ $key == 0 ? 'table-warning' : '' }}">

                                                <td>
                                                    {{ $key + 1 }}
                                                </td>

                                                <td>

                                                    <span class="badge bg-primary">

                                                        {{ $remark->remark_type }}

                                                    </span>

                                                </td>

                                                <td>

                                                    {{ $remark->remarks }}

                                                </td>

                                                <td>

                                                    {{ $remark->createdBy->name ?? '-' }}

                                                </td>

                                                <td>

                                                    {{ $remark->created_at?->format('d M Y h:i A') }}

                                                </td>

                                            </tr>
                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    @endif


                    {{-- =========================================================
                        BUTTONS
                    ========================================================= --}}

                    <div class="d-flex justify-content-end gap-2 pt-2">

                        <a href="{{ route('invoices.index') }}" class="btn btn-light border px-4">

                            Cancel

                        </a>

                        <button type="submit" class="btn btn-primary px-4">

                            <i class="fa fa-save me-1"></i>
                            Update Invoice

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection


@push('styles')
    <style>
        .section-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .section-header {
            padding: 12px 18px;
            font-size: 15px;
            font-weight: 600;
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
            color: #344767;
        }

        .form-label {
            margin-bottom: 6px;
            font-size: 14px;
        }

        .form-control,
        .form-select {
            min-height: 42px;
        }

        .calculated-field {
            background-color: #f1f5f9 !important;
            font-weight: 500;
        }

        .table th {
            font-size: 13px;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
            font-size: 14px;
        }
    </style>
@endpush


@push('scripts')
    <script>
        $(document).ready(function() {


            /*
            |--------------------------------------------------------------------------
            | Calculate Invoice
            |--------------------------------------------------------------------------
            */

            function calculateInvoice() {

                let base =
                    parseFloat($('#base_amount').val()) || 0;

                let gstPercentage =
                    parseFloat($('#gst_percentage').val()) || 0;

                let tdsPercentage =
                    parseFloat($('#tds_percentage').val()) || 0;

                let tdsPaidAmount =
                    parseFloat($('#tds_paid_amount').val()) || 0;

                let paymentReceived =
                    parseFloat($('#payment_received').val()) || 0;


                /*
                |--------------------------------------------------------------------------
                | GST Calculation
                |--------------------------------------------------------------------------
                */

                let gstAmount =
                    (base * gstPercentage) / 100;


                /*
                |--------------------------------------------------------------------------
                | Invoice Amount
                |--------------------------------------------------------------------------
                */

                let invoiceAmount =
                    base + gstAmount;


                /*
                |--------------------------------------------------------------------------
                | TDS Calculation
                |--------------------------------------------------------------------------
                */

                let tdsAmount =
                    (base * tdsPercentage) / 100;


                /*
                |--------------------------------------------------------------------------
                | TDS Balance
                |--------------------------------------------------------------------------
                */

                if (tdsPaidAmount > tdsAmount) {

                    tdsPaidAmount = tdsAmount;

                    $('#tds_paid_amount')
                        .val(tdsPaidAmount.toFixed(2));

                }


                let tdsBalanceAmount =
                    tdsAmount - tdsPaidAmount;


                /*
                |--------------------------------------------------------------------------
                | Payment After TDS
                |--------------------------------------------------------------------------
                */

                let paymentAfterTds =
                    invoiceAmount - tdsAmount;


                /*
                |--------------------------------------------------------------------------
                | Payment Pending
                |--------------------------------------------------------------------------
                */

                let paymentPending =
                    paymentAfterTds - paymentReceived;


                if (paymentPending < 0) {

                    paymentPending = 0;

                }


                /*
                |--------------------------------------------------------------------------
                | Set Values
                |--------------------------------------------------------------------------
                */

                $('#gst_amount')
                    .val(gstAmount.toFixed(2));

                $('#invoice_amount')
                    .val(invoiceAmount.toFixed(2));

                $('#tds_amount')
                    .val(tdsAmount.toFixed(2));

                $('#tds_balance_amount')
                    .val(tdsBalanceAmount.toFixed(2));

                $('#payment_after_tds')
                    .val(paymentAfterTds.toFixed(2));

                $('#payment_pending')
                    .val(paymentPending.toFixed(2));

            }


            /*
            |--------------------------------------------------------------------------
            | TDS Status Change
            |--------------------------------------------------------------------------
            */

            $('#tds_paid_by_customer').on('change', function() {

                let status = $(this).val();

                let totalTds =
                    parseFloat($('#tds_amount').val()) || 0;


                if (status === 'No') {

                    $('#tds_paid_amount')
                        .val('0.00');

                    $('#tds_paid_amount')
                        .prop('readonly', true);

                }


                if (status === 'Partial') {

                    $('#tds_paid_amount')
                        .prop('readonly', false);

                }


                if (status === 'Yes') {

                    $('#tds_paid_amount')
                        .val(totalTds.toFixed(2));

                    $('#tds_paid_amount')
                        .prop('readonly', true);

                }


                calculateInvoice();

            });


            /*
            |--------------------------------------------------------------------------
            | Input Changes
            |--------------------------------------------------------------------------
            */

            $('#base_amount, #gst_percentage, #tds_percentage, #tds_paid_amount, #payment_received')
                .on('input change keyup', function() {

                    calculateInvoice();

                });


            /*
            |--------------------------------------------------------------------------
            | Initial Load
            |--------------------------------------------------------------------------
            */

            $('#tds_paid_by_customer')
                .trigger('change');


            calculateInvoice();

        });
    </script>
@endpush
