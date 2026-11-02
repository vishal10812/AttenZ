@extends('layouts.app')

@section('title', 'Edit Invoice')

@section('content')

    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h4>Edit Invoice</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('invoices.update', $invoice->id) }}" method="POST" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <input type="hidden" id="gst_percentage" value="{{ $setting->gst_percentage ?? 0 }}">
                    <input type="hidden" id="tds_percentage" value="{{ $setting->tds_percentage ?? 0 }}">

                    <div class="row">

                        <div class="col-md-4 mb-3">

                            <label>Invoice No</label>

                            <input type="text" value="{{ $invoice->invoice_no }}" class="form-control bg-light" readonly>

                        </div>

                        <!-- Customer -->
                        <div class="col-md-4 mb-3">
                            <label>Customer</label>

                            <select name="customer_id" class="form-select" required>

                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        {{ $invoice->customer_id == $customer->id ? 'selected' : '' }}>

                                        {{ $customer->customer }}

                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- Candidate -->

                        <div class="col-md-4 mb-3">

                            <label>Candidate Name</label>

                            <input type="text" name="candidate_name"
                                value="{{ old('candidate_name', $invoice->candidate_name) }}" class="form-control">

                        </div>


                        <div class="col-md-4 mb-3">

                            <label>Joining Date</label>

                            <input type="date" name="joining_date"
                                value="{{ old('joining_date', $invoice->joining_date ? \Carbon\Carbon::parse($invoice->joining_date)->format('Y-m-d') : '') }}"
                                class="form-control">

                        </div>



                        <!-- Candidate Type -->
                        <div class="col-md-4 mb-3">

                            <label>Candidate Type</label>

                            <select name="candidate_type" class="form-select">

                                <option value="">Select</option>

                                @foreach (['Full Time', 'Part Time', 'Contract', 'Internship', 'Freelance', 'Trainer'] as $type)
                                    <option value="{{ $type }}"
                                        {{ old('candidate_type', $invoice->candidate_type) == $type ? 'selected' : '' }}>

                                        {{ $type }}

                                    </option>
                                @endforeach

                            </select>

                        </div>



                        <!-- Invoice Date -->

                        <div class="col-md-4 mb-3">

                            <label>Invoice Date</label>

                            <input type="date" name="invoice_date" value="{{ $invoice->invoice_date }}"
                                class="form-control">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label>GST Number</label>

                            <input type="text" name="gst_no" value="{{ old('gst_no', $invoice->gst_no) }}"
                                class="form-control">

                        </div>

                        <!-- Invoice No -->

                        {{-- <div class="col-md-4 mb-3">

                            <label>Invoice No</label>

                            <input type="text" value="{{ $invoice->invoice_no }}" class="form-control bg-light"
                                readonly>

                        </div> --}}

                        <!-- Base Amount -->
                        <div class="col-md-4 mb-3">
                            <label>Base Amount</label>
                            <input type="number" step="0.01" id="base_amount" name="base_amount"
                                value="{{ old('base_amount', $invoice->base_amount) }}" class="form-control">
                        </div>

                        <!-- GST Amount -->
                        <div class="col-md-4 mb-3">
                            <label>GST Amount</label>
                            <input type="number" step="0.01" id="gst_amount" name="gst_amount"
                                value="{{ old('gst_amount', $invoice->gst_amount) }}" class="form-control bg-light"
                                readonly>
                        </div>

                        <!-- Invoice Amount -->
                        <div class="col-md-4 mb-3">
                            <label>Invoice Amount</label>
                            <input type="number" step="0.01" id="invoice_amount" name="invoice_amount"
                                value="{{ old('invoice_amount', $invoice->invoice_amount) }}" class="form-control bg-light"
                                readonly>
                        </div>

                        <!-- TDS Amount -->
                        <div class="col-md-4 mb-3">
                            <label>TDS Amount</label>
                            <input type="number" step="0.01" id="tds_amount" name="tds_amount"
                                value="{{ old('tds_amount', $invoice->tds_amount) }}" class="form-control bg-light"
                                readonly>
                        </div>

                        <!-- Payment After TDS -->
                        <div class="col-md-4 mb-3">
                            <label>Payment After TDS</label>
                            <input type="number" step="0.01" id="payment_after_tds" name="payment_after_tds"
                                value="{{ old('payment_after_tds', $invoice->payment_after_tds) }}"
                                class="form-control bg-light" readonly>
                        </div>

                        <!-- Payment Received -->
                        <div class="col-md-4 mb-3">
                            <label>Payment Received</label>
                            <input type="number" step="0.01" id="payment_received" name="payment_received"
                                value="{{ old('payment_received', $invoice->payment_received) }}" class="form-control">
                        </div>

                        <!-- Payment Pending -->
                        <div class="col-md-4 mb-3">
                            <label>Payment Pending</label>
                            <input type="number" step="0.01" id="payment_pending" name="payment_pending"
                                value="{{ old('payment_pending', $invoice->payment_pending) }}"
                                class="form-control bg-light" readonly>
                        </div>
                        <!-- Payment Date -->

                        <div class="col-md-4 mb-3">

                            <label>Payment Date</label>

                            <input type="date" name="payment_date" value="{{ $invoice->payment_date }}"
                                class="form-control">

                        </div>

                        <!-- Payment Method -->

                        <div class="col-md-4 mb-3">

                            <label>Payment Method</label>

                            <select name="payment_method" class="form-select">

                                @foreach (['Cash', 'Cheque', 'Credit Card', 'Debit Card', 'Net Banking', 'UPI', 'NEFT', 'RTGS', 'IMPS'] as $method)
                                    <option value="{{ $method }}"
                                        {{ $invoice->payment_method == $method ? 'selected' : '' }}>

                                        {{ $method }}

                                    </option>
                                @endforeach

                            </select>

                        </div>

                        <!-- Reference -->

                        <div class="col-md-4 mb-3">

                            <label>Payment Ref No</label>

                            <input type="text" name="payment_ref_no" value="{{ $invoice->payment_ref_no }}"
                                class="form-control">

                        </div>

                        <!-- Status -->

                        <div class="col-md-4 mb-3">

                            <label>Payment Status</label>

                            <select name="payment_status" class="form-select">

                                @foreach (['Payment Submitted', 'Partial Paid', 'Paid'] as $status)
                                    <option value="{{ $status }}"
                                        {{ $invoice->payment_status == $status ? 'selected' : '' }}>

                                        {{ $status }}

                                    </option>
                                @endforeach

                            </select>

                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Invoice Type</label>

                            <select name="invoice_type" class="form-select" required>

                                <option value="">Select</option>

                                <option value="Proforma Invoice"
                                    {{ old('invoice_type', $invoice->invoice_type ?? '') == 'Proforma Invoice' ? 'selected' : '' }}>
                                    Proforma Invoice
                                </option>

                                <option value="Tax Invoice"
                                    {{ old('invoice_type', $invoice->invoice_type ?? '') == 'Tax Invoice' ? 'selected' : '' }}>
                                    Tax Invoice
                                </option>

                                <option value="Cash Invoice"
                                    {{ old('invoice_type', $invoice->invoice_type ?? '') == 'Cash Invoice' ? 'selected' : '' }}>
                                    Cash Invoice
                                </option>

                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Invoice File</label>

                            <input type="file" name="invoice_file" class="form-control">

                            @if (!empty($invoice->invoice_file))
                                <a href="{{ asset('storage/' . $invoice->invoice_file) }}" target="_blank"
                                    class="btn btn-sm btn-primary mt-2">
                                    View Current File
                                </a>
                            @endif
                        </div>

                        <!-- Follow Up -->

                        {{-- <div class="col-md-4 mb-3">

                            <label>Follow Up Date</label>

                            <input type="date" name="follow_up_date" value="{{ $invoice->follow_up_date }}"
                                class="form-control">

                        </div> --}}

                    </div>

                    <hr>

                    <h5 class="mb-3">Add Follow Up Remark</h5>

                    <div class="row">

                        {{-- <div class="col-md-3 mb-3">
                            <label>Remark Date</label>
                            <input type="date" name="remark_date" value="{{ date('Y-m-d') }}" class="form-control">
                        </div> --}}

                        <div class="col-md-3 mb-3">

                            <label>Remark Type</label>

                            <select name="remark_type" class="form-select">

                                <option value="Update" {{ old('remark_type') == 'Update' ? 'selected' : '' }}>
                                    Update
                                </option>

                                <option value="Follow Up" {{ old('remark_type') == 'Follow Up' ? 'selected' : '' }}>
                                    Follow Up
                                </option>

                                <option value="Payment" {{ old('remark_type') == 'Payment' ? 'selected' : '' }}>
                                    Payment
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

                        {{-- <div class="col-md-3 mb-3">
                            <label>Next Follow Up Date</label>
                            <input type="date" name="next_follow_up_date" class="form-control">
                        </div> --}}

                        <div class="col-md-12 mb-3">
                            <label>Remarks</label>
                            <textarea name="remarks" rows="3" class="form-control" placeholder="Enter follow up remarks..."></textarea>
                        </div>

                    </div>

                    <div class="text-end">

                        <a href="{{ route('invoices.index') }}" class="btn btn-secondary">

                            Back

                        </a>

                        <button class="btn btn-success">

                            Update Invoice

                        </button>

                    </div>

                </form>

                <hr>

                <h5 class="mb-3">Remarks History</h5>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">

                        <thead class="table-light">
                            <tr>
                                <th width="150">Remark Type</th>
                                <th>Remarks</th>
                                <th width="180">Updated By</th>
                                <th width="180">Updated At</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($remarks as $remark)
                                <tr>

                                    <td>{{ $remark->remark_type }}</td>

                                    <td>{{ $remark->remarks }}</td>

                                    <td>
                                        {{ $remark->updatedBy->name ?? ($remark->createdBy->name ?? '-') }}
                                    </td>

                                    <td>
                                        {{ $remark->updated_at
                                            ? $remark->updated_at->format('d-m-Y h:i A')
                                            : $remark->created_at->format('d-m-Y h:i A') }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="text-center">
                                        No Remarks Found
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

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

            let paymentReceived = parseFloat($('#payment_received').val()) || 0;

            // GST Calculation
            let gstAmount = (base * gstPercentage) / 100;

            // Invoice Amount
            let invoiceAmount = base + gstAmount;

            // TDS Calculation (on Base Amount)
            let tdsAmount = (base * tdsPercentage) / 100;

            // Payment After TDS
            let paymentAfterTds = invoiceAmount - tdsAmount;

            // Payment Pending
            let paymentPending = paymentAfterTds - paymentReceived;

            if (paymentPending < 0) {
                paymentPending = 0;
            }

            $('#gst_amount').val(gstAmount.toFixed(2));
            $('#invoice_amount').val(invoiceAmount.toFixed(2));
            $('#tds_amount').val(tdsAmount.toFixed(2));
            $('#payment_after_tds').val(paymentAfterTds.toFixed(2));
            $('#payment_pending').val(paymentPending.toFixed(2));
        }

        // Recalculate whenever Base Amount or Payment Received changes
        $('#base_amount, #payment_received').on('keyup change input', function() {
            calculateInvoice();
        });

        // Calculate on page load (important for Edit page)
        $(document).ready(function() {
            calculateInvoice();
        });
    </script>
@endpush
