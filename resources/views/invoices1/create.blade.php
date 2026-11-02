@extends('layouts.app')

@section('title', 'Create Invoice')

@section('content')

    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h4>Create Invoice</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('invoices.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf




                    <input type="hidden" id="gst_percentage" value="{{ $setting->gst_percentage }}">

                    <input type="hidden" id="tds_percentage" value="{{ $setting->tds_percentage }}">

                    <div class="row">

                        <!-- Invoice No -->
                        <div class="col-md-4 mb-3">
                            <label>Invoice No</label>

                            <input type="text" class="form-control bg-light" name="invoice_no"
                                value="{{ $invoiceNo }}" readonly>
                        </div>

                        <!-- Gst Number -->
                        <div class="col-md-4 mb-3">
                            <label>GST Number</label>
                            <input type="text" name="gst_no" class="form-control" required>
                        </div>

                        <!-- Customer -->
                        <div class="col-md-4 mb-3">
                            <label>Customer <span class="text-danger">*</span></label>
                            <select name="customer_id" class="form-select" required>
                                <option value="">Select Customer</option>

                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}">
                                        {{ $customer->customer }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Candidate -->
                        <div class="col-md-4 mb-3">
                            <label>Candidate Name</label>
                            <input type="text" name="candidate_name" class="form-control" required>
                        </div>

                        <div class="col-md-4 mb-3">

                            <label>Joining Date</label>

                            <input type="date" name="joining_date" class="form-control">

                        </div>

                        <!-- Candidate Type -->
                        <div class="col-md-4 mb-3">

                            <label>Candidate Type</label>

                            <select name="candidate_type" class="form-select" required>

                                <option value="">Select</option>

                                <option>Full Time</option>
                                <option>Part Time</option>
                                <option>Contract</option>
                                <option>Internship</option>
                                <option>Freelance</option>
                                <option>Trainer</option>

                            </select>

                        </div>

                        <!-- Invoice Date -->
                        <div class="col-md-4 mb-3">
                            <label>Invoice Date</label>

                            {{-- <input type="date" name="invoice_date" class="form-control" required> --}}

                            <input type="date" name="invoice_date" class="form-control"
                                value="{{ old('invoice_date', date('Y-m-d')) }}" required>
                        </div>




                        <!-- Base Amount -->
                        <div class="col-md-4 mb-3">
                            <label>Base Amount</label>
                            <input type="number" step="0.01" id="base_amount" name="base_amount" value="0"
                                class="form-control">
                        </div>

                        <!-- GST Amount -->
                        <div class="col-md-4 mb-3">
                            <label>GST Amount</label>
                            <input type="number" step="0.01" id="gst_amount" name="gst_amount" value="0.00"
                                class="form-control bg-light" readonly>
                        </div>

                        <!-- Invoice Amount -->
                        <div class="col-md-4 mb-3">
                            <label>Invoice Amount</label>
                            <input type="number" step="0.01" id="invoice_amount" name="invoice_amount" value="0.00"
                                class="form-control bg-light" readonly>
                        </div>

                        <!-- TDS Amount -->
                        <div class="col-md-4 mb-3">
                            <label>TDS Amount</label>
                            <input type="number" step="0.01" id="tds_amount" name="tds_amount" value="0.00"
                                class="form-control bg-light" readonly>
                        </div>

                        <!-- Payment After TDS -->
                        <div class="col-md-4 mb-3">
                            <label>Payment After TDS</label>
                            <input type="number" step="0.01" id="payment_after_tds" name="payment_after_tds"
                                value="0.00" class="form-control bg-light" readonly>
                        </div>

                        <!-- Payment Received -->
                        <div class="col-md-4 mb-3">
                            <label>Payment Received</label>
                            <input type="number" step="0.01" id="payment_received" name="payment_received"
                                value="0" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Payment Pending</label>

                            <input type="number" step="0.01" id="payment_pending" name="payment_pending"
                                class="form-control bg-light" value="0.00" readonly>
                        </div>
                        <!-- Payment Date -->
                        <div class="col-md-4 mb-3">
                            <label>Payment Date</label>

                            <input type="date" name="payment_date" class="form-control">
                        </div>

                        <!-- Payment Method -->
                        <div class="col-md-4 mb-3">

                            <label>Payment Method</label>

                            <select name="payment_method" class="form-select">

                                <option value="">Select</option>

                                <option>Cash</option>
                                <option>Cheque</option>
                                <option>Credit Card</option>
                                <option>Debit Card</option>
                                <option>Net Banking</option>
                                <option>UPI</option>
                                <option>NEFT</option>
                                <option>RTGS</option>
                                <option>IMPS</option>

                            </select>

                        </div>

                        <!-- Payment Ref -->
                        <div class="col-md-4 mb-3">
                            <label>Payment Ref No</label>

                            <input type="text" name="payment_ref_no" class="form-control">
                        </div>

                        <!-- Payment Status -->
                        <div class="col-md-4 mb-3">

                            <label>Payment Status</label>

                            <select name="payment_status" class="form-select">

                                <option>Payment Submitted</option>
                                <option>Partial Paid</option>
                                <option>Paid</option>

                            </select>

                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Invoice Type <span class="text-danger">*</span></label>

                            <select name="invoice_type" class="form-select" required>
                                <option value="">Select Invoice Type</option>
                                <option value="Proforma Invoice">Proforma Invoice</option>
                                <option value="Tax Invoice">Tax Invoice</option>
                                <option value="Cash Invoice">Cash Invoice</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Invoice File</label>

                            <input type="file" name="invoice_file" class="form-control"
                                accept=".pdf,.jpg,.jpeg,.png">
                        </div>

                        <!-- Follow Up -->
                        <div class="col-md-4 mb-3">

                            <label>Follow Up Date</label>

                            <input type="date" name="follow_up_date" class="form-control">

                        </div>

                    </div>

                    <hr>

                    <h5 class="mb-3">Initial Remark</h5>

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label>Remark Type</label>

                            <select name="remark_type" class="form-select">

                                <option value="update" {{ old('remark_type', 'update ') == 'update' ? 'selected' : '' }}>
                                    Update
                                </option>

                                <option value="Follow Up" {{ old('remark_type') == 'Follow Up' ? 'selected' : '' }}>
                                    Follow Up
                                </option>

                                {{-- <option value="Payment Reminder"
                                    {{ old('remark_type') == 'Payment Reminder' ? 'selected' : '' }}>
                                    Payment
                                </option> --}}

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

                        <div class="col-md-8 mb-3">
                            <label>Remarks</label>

                            <textarea name="remarks" rows="3" class="form-control" placeholder="Enter Remarks"></textarea>
                        </div>

                    </div>
                    <div class="text-end">

                        <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                            Back
                        </a>

                        <button class="btn btn-success">
                            Save Invoice
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function calculateInvoice() {

            let base = parseFloat($('#base_amount').val()) || 0;

            let gstPercentage = parseFloat($('#gst_percentage').val()) || 0;

            let tdsPercentage = parseFloat($('#tds_percentage').val()) || 0;

            let received = parseFloat($('#payment_received').val()) || 0;

            // GST Amount
            let gstAmount = (base * gstPercentage) / 100;

            // TDS Amount
            let tdsAmount = (base * tdsPercentage) / 100;

            // Invoice Amount
            let invoiceAmount = base + gstAmount;

            // Payment After TDS
            let paymentAfterTds = invoiceAmount - tdsAmount;

            // Payment Pending
            let paymentPending = paymentAfterTds - received;

            // Prevent negative pending amount
            if (paymentPending < 0) {
                paymentPending = 0;
            }

            $('#gst_amount').val(gstAmount.toFixed(2));
            $('#tds_amount').val(tdsAmount.toFixed(2));
            $('#invoice_amount').val(invoiceAmount.toFixed(2));
            $('#payment_after_tds').val(paymentAfterTds.toFixed(2));
            $('#payment_pending').val(paymentPending.toFixed(2));
        }

        // Recalculate whenever Base Amount or Payment Received changes
        $('#base_amount, #payment_received').on('keyup change', function() {
            calculateInvoice();
        });

        // Initial calculation
        $(document).ready(function() {
            calculateInvoice();
        });
    </script>
@endpush
