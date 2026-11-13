@extends('layouts.app')

@section('title', 'Invoices')

@section('content')

    <div class="container-fluid">

        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h4 class="mb-0">Invoice List</h4>

                <div class="d-flex gap-2">

                    <a href="{{ route('invoices.export', request()->query()) }}" class="btn btn-success">

                        <i class="fa fa-file-excel"></i>
                        Export Excel

                    </a>
                    {{-- <a href="{{ route('invoices.exportMail', request()->query()) }}" class="btn btn-success">

                        <i class="fa fa-envelope"></i>
                        Send Excel Mail

                    </a> --}}

                    <a href="{{ route('invoices.create') }}" class="btn btn-primary">

                        <i class="fa fa-plus"></i>
                        Add Invoice

                    </a>

                </div>

            </div>

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Filter -->
                <form method="GET" action="{{ route('invoices.index') }}" class="mb-4">

                    <div class="row">

                        <div class="col-md-2 mb-3">
                            <label class="form-label">Invoice No</label>
                            <input type="text" name="invoice_no" class="form-control" value="{{ request('invoice_no') }}"
                                placeholder="Invoice No">
                        </div>

                        <!-- Month -->
                        <div class="col-md-2 mb-3">

                            <label>Month</label>

                            <input type="month" name="month" class="form-control"
                                value="{{ request('month', now()->format('Y-m')) }}">

                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">Customer</label>

                            <div class="dropdown w-100">

                                <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start" type="button"
                                    data-bs-toggle="dropdown" data-bs-auto-close="outside">
                                    Select Customer
                                </button>

                                <div class="dropdown-menu p-3 w-100" style="max-height:300px; overflow:auto;">

                                    <!-- Select All -->
                                    <div class="form-check border-bottom pb-2 mb-2">
                                        <input class="form-check-input" type="checkbox" id="select_all_customer">

                                        <label class="form-check-label fw-bold" for="select_all_customer">
                                            Select All
                                        </label>
                                    </div>

                                    @foreach ($customers as $customer)
                                        <div class="form-check">
                                            <input class="form-check-input customer-checkbox" type="checkbox"
                                                name="customer_id[]" value="{{ $customer->id }}"
                                                id="customer{{ $customer->id }}"
                                                {{ in_array($customer->id, request('customer_id', $customers->pluck('id')->toArray())) ? 'checked' : '' }}
                                                <label class="form-check-label" for="customer{{ $customer->id }}">
                                            {{ $customer->customer }}
                                            </label>
                                        </div>
                                    @endforeach

                                </div>

                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">Payment Status</label>

                            <div class="dropdown w-100">

                                <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start" type="button"
                                    data-bs-toggle="dropdown" data-bs-auto-close="outside">

                                    Select Status

                                </button>

                                <div class="dropdown-menu p-3 w-100" style="max-height:300px; overflow:auto;">

                                    <!-- Select All -->
                                    <div class="form-check border-bottom pb-2 mb-2">

                                        <input class="form-check-input" type="checkbox" id="select_all_status">

                                        <label class="form-check-label fw-bold" for="select_all_status">

                                            Select All

                                        </label>

                                    </div>

                                    @foreach (['Payment pending', 'Payment Submitted', 'Partial Paid', 'Paid', 'Overdue'] as $status)
                                        <div class="form-check mb-2">

                                            <input class="form-check-input status-checkbox" type="checkbox"
                                                name="payment_status[]" value="{{ $status }}"
                                                id="status{{ $loop->index }}"
                                                {{ in_array(
                                                    $status,
                                                    request('payment_status', ['Payment pending', 'Payment Submitted', 'Partial Paid', 'Paid', 'Overdue']),
                                                )
                                                    ? 'checked'
                                                    : '' }}
                                                <label class="form-check-label" for="status{{ $loop->index }}">

                                            {{ $status }}

                                            </label>

                                        </div>
                                    @endforeach

                                </div>

                            </div>

                        </div>

                        <div class="col-md-1 mb-2">

                            <button class="btn btn-primary me-2">
                                <i class="fa fa-search"></i> Search
                            </button>

                        </div>

                        <div class="col-md-1 mb-2">


                            <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                                <i class="fa fa-refresh"></i> Reset
                            </a>

                        </div>



                    </div>


                </form>

                <div class="table-responsive">


                    <table class="table table-bordered table-hover">

                        <thead class="table-dark">

                            <tr>

                                <th>Invoice No</th>
                                <th>GST No</th>

                                <th>Invoice Date</th>

                                <th>Month</th>

                                <th>Customer</th>

                                <th>Candidate</th>
                                <th>Base Amount</th>
                                <th>Gst Amount</th>
                                <th>Invoice Amount</th>


                                <th>TDS Amount</th>
                                <th>Payment After TDS</th>
                                <th>TDS Status</th>

                                <th>Received</th>

                                <th>Status</th>

                                <th width="130">Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($invoices as $invoice)
                                <tr>

                                    <td>{{ $invoice->invoice_no }}</td>
                                    <td>{{ $invoice->gst_no }}</td>

                                    <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') }}</td>

                                    <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('M-Y') }}</td>

                                    <td>{{ $invoice->customer->customer ?? '' }}</td>

                                    <td>{{ $invoice->candidate_name }}</td>
                                    <td>{{ number_format($invoice->base_amount, 2) }}</td>

                                    <td>{{ number_format($invoice->invoice_amount, 2) }}</td>
                                    <td>{{ number_format($invoice->gst_amount, 2) }}</td>
                                    <td>{{ number_format($invoice->tds_amount, 2) }}</td>
                                    <td>{{ number_format($invoice->payment_after_tds, 2) }}</td>
                                    <td>
                                        @switch($invoice->tds_paid_by_customer)
                                            @case('Yes')
                                                <span class="badge bg-success">Paid</span>
                                            @break

                                            @case('Partial')
                                                <span class="badge bg-warning text-dark">Partial</span>
                                            @break

                                            @case('No')

                                                @default
                                                    <span class="badge bg-danger">Pending</span>
                                            @endswitch
                                        </td>


                                        <td>{{ number_format($invoice->payment_received, 2) }}</td>

                                        <td>

                                            @switch($invoice->payment_status)
                                                @case('Paid')
                                                    <span class="badge bg-success px-3 py-2">
                                                        <i class="fa fa-circle-check me-1"></i> Paid
                                                    </span>
                                                @break

                                                @case('Partial Paid')
                                                    <span class="badge bg-warning text-dark px-3 py-2">
                                                        <i class="fa fa-hourglass-half me-1"></i> Partial Paid
                                                    </span>
                                                @break

                                                @case('Payment Submitted')
                                                    <span class="badge bg-info text-dark px-3 py-2">
                                                        <i class="fa fa-paper-plane me-1"></i> Payment Submitted
                                                    </span>
                                                @break

                                                @case('Payment pending')
                                                    <span class="badge bg-danger px-3 py-2">
                                                        <i class="fa fa-clock me-1"></i>Payment pending
                                                    </span>
                                                @break

                                                @case('Overdue')
                                                    <span class="badge bg-dark px-3 py-2">
                                                        <i class="fa fa-triangle-exclamation me-1"></i> Overdue
                                                    </span>
                                                @break

                                                @default
                                                    <span class="badge bg-secondary px-3 py-2">
                                                        {{ $invoice->payment_status }}
                                                    </span>
                                            @endswitch

                                        </td>

                                        <td class="text-center">

                                            <div class="d-flex justify-content-center gap-1">

                                                <a href="{{ route('invoices.show', $invoice->id) }}"
                                                    class="btn btn-sm btn-info text-white" title="View">
                                                    <i class="fa fa-eye"></i>
                                                </a>

                                                <a href="{{ route('invoices.edit', $invoice->id) }}"
                                                    class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </a>


                                                <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST"
                                                    class="m-0">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                        onclick="return confirm('Delete this invoice?')">

                                                        <i class="fa fa-trash"></i>

                                                    </button>

                                                </form>

                                            </div>

                                        </td>
                                    </tr>

                                    @empty

                                        <tr>
                                            <td colspan="9" class="text-center">
                                                No Records Found
                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                        {{ $invoices->appends(request()->query())->links() }}

                    </div>

                </div>

            </div>

        @endsection

        @push('scripts')
            <script>
                $(function() {


                    // =====================================
                    // Customer Select All / Deselect All
                    // =====================================

                    function updateCustomerSelectAll() {

                        let total = $('.customer-checkbox').length;
                        let checked = $('.customer-checkbox:checked').length;

                        $('#select_all_customer').prop(
                            'checked',
                            total > 0 && total === checked
                        );
                    }


                    // On page load
                    updateCustomerSelectAll();


                    // Select / Deselect All Customer
                    $('#select_all_customer').on('change', function() {

                        $('.customer-checkbox').prop(
                            'checked',
                            $(this).is(':checked')
                        );

                    });


                    // Individual Customer checkbox
                    $('.customer-checkbox').on('change', function() {

                        updateCustomerSelectAll();

                    });



                    // =====================================
                    // Payment Status Select All / Deselect All
                    // =====================================

                    function updateStatusSelectAll() {

                        let total = $('.status-checkbox').length;
                        let checked = $('.status-checkbox:checked').length;

                        $('#select_all_status').prop(
                            'checked',
                            total > 0 && total === checked
                        );

                    }


                    // On page load
                    updateStatusSelectAll();


                    // Select / Deselect All Status
                    $('#select_all_status').on('change', function() {

                        $('.status-checkbox').prop(
                            'checked',
                            $(this).is(':checked')
                        );

                    });


                    // Individual Status checkbox
                    $('.status-checkbox').on('change', function() {

                        updateStatusSelectAll();

                    });


                });
            </script>
        @endpush
