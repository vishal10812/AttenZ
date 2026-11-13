@extends('layouts.app')

@section('title', 'Create Invoice')

@section('content')

    <div class="container-fluid py-3">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h4 class="mb-1 fw-bold">
                    <i class="fa fa-file-invoice me-2"></i>
                    Create Invoice
                </h4>

                <small class="text-muted">
                    Add invoice, payment and TDS details.
                </small>
            </div>

            <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">

                <i class="fa fa-arrow-left me-1"></i>
                Back

            </a>

        </div>


        <form action="{{ route('invoices.store') }}" method="POST" enctype="multipart/form-data">

            @csrf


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


            {{-- ========================================================= --}}
            {{-- INVOICE INFORMATION --}}
            {{-- ========================================================= --}}

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header section-header">

                    <div>

                        <i class="fa fa-file-invoice me-2"></i>

                        <strong>Invoice Information</strong>

                    </div>

                </div>


                <div class="card-body">

                    <div class="row g-3">


                        {{-- Invoice No --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Invoice No
                                <span class="text-danger">*</span>

                            </label>

                            <input type="text" name="invoice_no" value="{{ old('invoice_no') }}" maxlength="16" required
                                placeholder="Enter Invoice Number"
                                class="form-control @error('invoice_no') is-invalid @enderror">

                            @error('invoice_no')
                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>
                            @enderror

                        </div>


                        {{-- Invoice Date --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Invoice Date
                                <span class="text-danger">*</span>

                            </label>

                            <input type="date" name="invoice_date" class="form-control"
                                value="{{ old('invoice_date', date('Y-m-d')) }}" required>

                        </div>


                        {{-- Invoice Type --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Invoice Type
                                <span class="text-danger">*</span>

                            </label>

                            <select name="invoice_type" class="form-select" required>

                                <option value="">
                                    Select Invoice Type
                                </option>

                                <option value="Proforma Invoice"
                                    {{ old('invoice_type') == 'Proforma Invoice' ? 'selected' : '' }}>

                                    Proforma Invoice

                                </option>

                                <option value="Tax Invoice" {{ old('invoice_type') == 'Tax Invoice' ? 'selected' : '' }}>

                                    Tax Invoice

                                </option>

                                <option value="Cash Invoice" {{ old('invoice_type') == 'Cash Invoice' ? 'selected' : '' }}>

                                    Cash Invoice

                                </option>

                            </select>

                        </div>


                        {{-- GST Number --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                GST Number
                                <span class="text-danger">*</span>

                            </label>

                            <input type="text" name="gst_no" value="{{ old('gst_no') }}" class="form-control" required
                                placeholder="Enter GST Number">

                        </div>


                        {{-- Invoice File --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Invoice File

                            </label>

                            <input type="file" name="invoice_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">

                            <small class="text-muted">

                                PDF, JPG, JPEG or PNG. Max 5MB.

                            </small>

                        </div>


                        {{-- Follow Up Date --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Follow Up Date

                            </label>

                            <input type="date" name="follow_up_date" value="{{ old('follow_up_date') }}"
                                class="form-control">

                        </div>

                    </div>

                </div>

            </div>



            {{-- ========================================================= --}}
            {{-- CUSTOMER & CANDIDATE DETAILS --}}
            {{-- ========================================================= --}}

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header section-header">

                    <i class="fa fa-user me-2"></i>

                    <strong>Customer & Candidate Details</strong>

                </div>


                <div class="card-body">

                    <div class="row g-3">


                        {{-- Customer --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Customer
                                <span class="text-danger">*</span>

                            </label>

                            <select name="customer_id" class="form-select" required>

                                <option value="">
                                    Select Customer
                                </option>

                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        {{ old('customer_id') == $customer->id ? 'selected' : '' }}>

                                        {{ $customer->customer }}

                                    </option>
                                @endforeach

                            </select>

                        </div>


                        {{-- Candidate Name --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Candidate Name
                                <span class="text-danger">*</span>

                            </label>

                            <input type="text" name="candidate_name" value="{{ old('candidate_name') }}"
                                class="form-control" placeholder="Enter Candidate Name" required>

                        </div>


                        {{-- Joining Date --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Joining Date

                            </label>

                            <input type="date" name="joining_date" value="{{ old('joining_date') }}"
                                class="form-control">

                        </div>


                        {{-- Candidate Type --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Candidate Type
                                <span class="text-danger">*</span>

                            </label>

                            <select name="candidate_type" class="form-select" required>

                                <option value="Full Time"
                                    {{ old('candidate_type', 'Full Time') == 'Full Time' ? 'selected' : '' }}>

                                    Full Time

                                </option>

                                <option value="Part Time" {{ old('candidate_type') == 'Part Time' ? 'selected' : '' }}>

                                    Part Time

                                </option>

                                <option value="Contract" {{ old('candidate_type') == 'Contract' ? 'selected' : '' }}>

                                    Contract

                                </option>

                                <option value="Internship" {{ old('candidate_type') == 'Internship' ? 'selected' : '' }}>

                                    Internship

                                </option>

                                <option value="Freelance" {{ old('candidate_type') == 'Freelance' ? 'selected' : '' }}>

                                    Freelance

                                </option>

                                <option value="Trainer" {{ old('candidate_type') == 'Trainer' ? 'selected' : '' }}>

                                    Trainer

                                </option>

                            </select>

                        </div>

                    </div>

                </div>

            </div>



            {{-- ========================================================= --}}
            {{-- INVOICE CALCULATION --}}
            {{-- ========================================================= --}}

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header section-header">

                    <i class="fa fa-calculator me-2"></i>

                    <strong>Invoice & Tax Calculation</strong>

                </div>


                <div class="card-body">

                    <div class="row g-3">


                        {{-- Base Amount --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Base Amount
                                <span class="text-danger">*</span>

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    ₹

                                </span>

                                <input type="number" step="0.01" min="0" id="base_amount" name="base_amount"
                                    value="{{ old('base_amount', 0) }}" class="form-control" required>

                            </div>

                        </div>


                        {{-- GST Percentage --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                GST Percentage

                            </label>

                            <div class="input-group">

                                <input type="number" step="0.01" min="0" max="100" id="gst_percentage"
                                    name="gst_percentage"
                                    value="{{ old('gst_percentage', $setting->gst_percentage ?? 0) }}"
                                    class="form-control">

                                <span class="input-group-text">

                                    %

                                </span>

                            </div>

                        </div>


                        {{-- GST Amount --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                GST Amount

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    ₹

                                </span>

                                <input type="number" step="0.01" id="gst_amount" name="gst_amount" value="0.00"
                                    class="form-control calculated-field" readonly>

                            </div>

                        </div>


                        {{-- Invoice Amount --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Invoice Amount

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    ₹

                                </span>

                                <input type="number" step="0.01" id="invoice_amount" name="invoice_amount"
                                    value="0.00" class="form-control calculated-field" readonly>

                            </div>

                        </div>


                        {{-- TDS Percentage --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                TDS Percentage

                            </label>

                            <div class="input-group">

                                <input type="number" step="0.01" min="0" max="100" id="tds_percentage"
                                    name="tds_percentage"
                                    value="{{ old('tds_percentage', $setting->tds_percentage ?? 0) }}"
                                    class="form-control">

                                <span class="input-group-text">

                                    %

                                </span>

                            </div>

                        </div>


                        {{-- TDS Amount --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Total TDS Amount

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    ₹

                                </span>

                                <input type="number" step="0.01" id="tds_amount" name="tds_amount" value="0.00"
                                    class="form-control calculated-field" readonly>

                            </div>

                        </div>


                        {{-- Payment After TDS --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Payment After TDS

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    ₹

                                </span>

                                <input type="number" step="0.01" id="payment_after_tds" name="payment_after_tds"
                                    value="0.00" class="form-control calculated-field" readonly>

                            </div>

                        </div>

                    </div>

                </div>

            </div>



            {{-- ========================================================= --}}
            {{-- TDS PAYMENT --}}
            {{-- ========================================================= --}}

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header section-header">

                    <i class="fa fa-money-bill me-2"></i>

                    <strong>TDS Payment Details</strong>

                </div>


                <div class="card-body">

                    <div class="row g-3">


                        {{-- TDS Payment Status --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                TDS Payment Status
                                <span class="text-danger">*</span>

                            </label>

                            <select name="tds_paid_by_customer" id="tds_paid_by_customer" class="form-select" required>

                                <option value="No" {{ old('tds_paid_by_customer', 'No') == 'No' ? 'selected' : '' }}>

                                    Pending

                                </option>

                                <option value="Partial" {{ old('tds_paid_by_customer') == 'Partial' ? 'selected' : '' }}>

                                    Partial

                                </option>

                                <option value="Yes" {{ old('tds_paid_by_customer') == 'Yes' ? 'selected' : '' }}>

                                    Paid

                                </option>

                            </select>

                        </div>


                        {{-- TDS Paid Amount --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                TDS Paid Amount

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    ₹

                                </span>

                                <input type="number" step="0.01" min="0" id="tds_paid_amount"
                                    name="tds_paid_amount" value="{{ old('tds_paid_amount', 0) }}" class="form-control">

                            </div>

                        </div>


                        {{-- TDS Balance Amount --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                TDS Balance Amount

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    ₹

                                </span>

                                <input type="number" step="0.01" min="0" id="tds_balance_amount"
                                    name="tds_balance_amount" value="0.00" class="form-control calculated-field"
                                    readonly>

                            </div>

                        </div>

                    </div>

                </div>

            </div>



            {{-- ========================================================= --}}
            {{-- PAYMENT DETAILS --}}
            {{-- ========================================================= --}}

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header section-header">

                    <i class="fa fa-credit-card me-2"></i>

                    <strong>Payment Details</strong>

                </div>


                <div class="card-body">

                    <div class="row g-3">


                        {{-- Payment Received --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Payment Received

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    ₹

                                </span>

                                <input type="number" step="0.01" min="0" id="payment_received"
                                    name="payment_received" value="{{ old('payment_received', 0) }}"
                                    class="form-control">

                            </div>

                        </div>


                        {{-- Payment Pending --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Payment Pending

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    ₹

                                </span>

                                <input type="number" step="0.01" id="payment_pending" name="payment_pending"
                                    value="0.00" class="form-control calculated-field" readonly>

                            </div>

                        </div>


                        {{-- Payment Status --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Payment Status
                                <span class="text-danger">*</span>

                            </label>

                            <select name="payment_status" class="form-select" required>

                                <option value="Payment pending"
                                    {{ old('payment_status', 'Payment pending') == 'Payment pending' ? 'selected' : '' }}>

                                    Payment Pending

                                </option>

                                <option value="Partial Paid"
                                    {{ old('payment_status') == 'Partial Paid' ? 'selected' : '' }}>

                                    Partial Paid

                                </option>

                                <option value="Payment Submitted"
                                    {{ old('payment_status') == 'Payment Submitted' ? 'selected' : '' }}>

                                    Payment Submitted

                                </option>


                                <option value="Paid" {{ old('payment_status') == 'Paid' ? 'selected' : '' }}>

                                    Paid

                                </option>

                            </select>

                        </div>


                        {{-- Payment Date --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Payment Date

                            </label>

                            <input type="date" name="payment_date" value="{{ old('payment_date') }}"
                                class="form-control">

                        </div>


                        {{-- Payment Method --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Payment Method

                            </label>

                            <select name="payment_method" class="form-select">

                                <option value="">
                                    Select Payment Method
                                </option>

                                <option value="Cash">Cash</option>
                                <option value="Cheque">Cheque</option>
                                <option value="Credit Card">Credit Card</option>
                                <option value="Debit Card">Debit Card</option>
                                <option value="Net Banking">Net Banking</option>
                                <option value="UPI">UPI</option>
                                <option value="NEFT">NEFT</option>
                                <option value="RTGS">RTGS</option>
                                <option value="IMPS">IMPS</option>

                            </select>

                        </div>


                        {{-- Payment Reference --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Payment Reference No

                            </label>

                            <input type="text" name="payment_ref_no" value="{{ old('payment_ref_no') }}"
                                class="form-control" placeholder="Enter Reference Number">

                        </div>

                    </div>

                </div>

            </div>



            {{-- ========================================================= --}}
            {{-- INITIAL REMARK --}}
            {{-- ========================================================= --}}

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header section-header">

                    <i class="fa fa-comment me-2"></i>

                    <strong>Initial Remark</strong>

                </div>


                <div class="card-body">

                    <div class="row g-3">


                        {{-- Remark Type --}}
                        <div class="col-md-4">

                            <label class="form-label">

                                Remark Type

                            </label>

                            <select name="remark_type" class="form-select">

                                <option value="Update" {{ old('remark_type', 'Update') == 'Update' ? 'selected' : '' }}>

                                    Update

                                </option>

                                <option value="Follow Up" {{ old('remark_type') == 'Follow Up' ? 'selected' : '' }}>

                                    Follow Up

                                </option>

                                <option value="Delay" {{ old('remark_type') == 'Delay' ? 'selected' : '' }}>

                                    Delay

                                </option>

                                <option value="Others" {{ old('remark_type') == 'Others' ? 'selected' : '' }}>

                                    Others

                                </option>

                                <option value="Escalation" {{ old('remark_type') == 'Escalation' ? 'selected' : '' }}>

                                    Escalation

                                </option>

                            </select>

                        </div>


                        {{-- Remarks --}}
                        <div class="col-md-8">

                            <label class="form-label">

                                Remarks

                            </label>

                            <textarea name="remarks" rows="3" class="form-control" placeholder="Enter remarks here...">{{ old('remarks') }}</textarea>

                        </div>

                    </div>

                </div>

            </div>



            {{-- ========================================================= --}}
            {{-- ACTION BUTTONS --}}
            {{-- ========================================================= --}}

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-body">

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('invoices.index') }}" class="btn btn-light border px-4">

                            Cancel

                        </a>

                        <button type="submit" class="btn btn-success px-4">

                            <i class="fa fa-save me-1"></i>

                            Save Invoice

                        </button>

                    </div>

                </div>

            </div>


        </form>

    </div>

@endsection



@push('styles')
    <style>
        .section-header {

            background: #f8f9fa;

            border-bottom: 1px solid #e9ecef;

            padding: 14px 20px;

            font-size: 15px;

            color: #344767;

        }


        .form-label {

            font-weight: 600;

            font-size: 14px;

            margin-bottom: 6px;

            color: #344767;

        }


        .form-control,
        .form-select {

            min-height: 42px;

        }


        .calculated-field {

            background-color: #f3f6f9 !important;

            font-weight: 600;

        }


        .card {

            border-radius: 10px;

        }


        .card-body {

            padding: 22px;

        }


        .input-group-text {

            background: #f8f9fa;

            font-weight: 600;

        }
    </style>
@endpush



@push('scripts')
    <script>
        function calculateInvoice() {

            /*
            |--------------------------------------------------------------------------
            | Get Values
            |--------------------------------------------------------------------------
            */

            let base = parseFloat($('#base_amount').val()) || 0;

            let gstPercentage =
                parseFloat($('#gst_percentage').val()) || 0;

            let tdsPercentage =
                parseFloat($('#tds_percentage').val()) || 0;

            let paymentReceived =
                parseFloat($('#payment_received').val()) || 0;

            let tdsPaidAmount =
                parseFloat($('#tds_paid_amount').val()) || 0;


            /*
            |--------------------------------------------------------------------------
            | GST Amount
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
            | Total TDS Amount
            |--------------------------------------------------------------------------
            */

            let tdsAmount =
                (base * tdsPercentage) / 100;


            /*
            |--------------------------------------------------------------------------
            | Prevent TDS Paid Amount > Total TDS
            |--------------------------------------------------------------------------
            */

            if (tdsPaidAmount > tdsAmount) {

                tdsPaidAmount = tdsAmount;

                $('#tds_paid_amount')
                    .val(tdsPaidAmount.toFixed(2));

            }


            /*
            |--------------------------------------------------------------------------
            | TDS Balance
            |--------------------------------------------------------------------------
            */

            let tdsBalanceAmount =
                tdsAmount - tdsPaidAmount;

            if (tdsBalanceAmount < 0) {

                tdsBalanceAmount = 0;

            }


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
        | TDS Status Auto Handling
        |--------------------------------------------------------------------------
        */

        $('#tds_paid_by_customer').on('change', function() {

            let status = $(this).val();

            let totalTds =
                parseFloat($('#tds_amount').val()) || 0;


            if (status === 'No') {

                $('#tds_paid_amount').val('0.00');

            }


            if (status === 'Yes') {

                $('#tds_paid_amount')
                    .val(totalTds.toFixed(2));

            }


            calculateInvoice();

        });



        /*
        |--------------------------------------------------------------------------
        | Recalculate
        |--------------------------------------------------------------------------
        */

        $(document).on(
            'input change',
            '#base_amount, #gst_percentage, #tds_percentage, #payment_received, #tds_paid_amount',
            function() {

                calculateInvoice();

            }
        );



        /*
        |--------------------------------------------------------------------------
        | Initial Calculation
        |--------------------------------------------------------------------------
        */

        $(document).ready(function() {

            calculateInvoice();

        });
    </script>
@endpush
