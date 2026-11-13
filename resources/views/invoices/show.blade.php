@extends('layouts.app')

@section('title', 'Invoice Details')

@section('content')
    @php
        $money = fn($value) => number_format((float) ($value ?? 0), 2);
    @endphp

    <div class="container-fluid py-3">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1 fw-bold"><i class="fa fa-file-invoice me-2"></i>Invoice Details</h4>
                <small class="text-muted">Invoice {{ $invoice->invoice_no }}</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary"><i
                        class="fa fa-arrow-left me-1"></i>Back</a>
                @if (\Illuminate\Support\Facades\Route::has('invoices.edit'))
                    <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-primary"><i
                            class="fa fa-pen me-1"></i>Edit</a>
                @endif
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header section-header"><i class="fa fa-file-invoice me-2"></i><strong>Invoice
                    Information</strong></div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ([
            'Invoice No' => $invoice->invoice_no,
            'Invoice Date' => $invoice->invoice_date,
            'Invoice Type' => $invoice->invoice_type,
            'GST Number' => $invoice->gst_no,
            'Follow Up Date' => $invoice->follow_up_date,
        ] as $label => $value)
                        <div class="col-md-4">
                            <div class="detail-label">{{ $label }}</div>
                            <div>{{ $value ?: '—' }}</div>
                        </div>
                    @endforeach
                    <div class="col-md-4">
                        <div class="detail-label">Invoice File</div>
                        @if ($invoice->invoice_file)
                            <a href="{{ \Illuminate\Support\Facades\Storage::url($invoice->invoice_file) }}" target="_blank"
                                rel="noopener">View attachment</a>
                        @else
                            <div>—</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header section-header"><i class="fa fa-user me-2"></i><strong>Customer &amp; Candidate
                    Details</strong></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="detail-label">Customer</div>
                        <div>{{ data_get($invoice, 'customer.customer', '—') }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">Candidate Name</div>
                        <div>{{ $invoice->candidate_name ?: '—' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">Joining Date</div>
                        <div>{{ $invoice->joining_date ?: '—' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">Candidate Type</div>
                        <div>{{ $invoice->candidate_type ?: '—' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header section-header"><i class="fa fa-calculator me-2"></i><strong>Amounts &amp; Tax</strong>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="detail-label">Base Amount</div>
                        <div>{{ $money($invoice->base_amount) }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">GST Rate</div>
                        <div>{{ $money($invoice->gst_percentage) }}%</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">GST Amount</div>
                        <div>{{ $money($invoice->gst_amount) }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">Invoice Amount</div>
                        <div class="fw-bold">{{ $money($invoice->invoice_amount) }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">TDS Rate</div>
                        <div>{{ $money($invoice->tds_percentage) }}%</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">TDS Amount</div>
                        <div>{{ $money($invoice->tds_amount) }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">Payment After TDS</div>
                        <div>{{ $money($invoice->payment_after_tds) }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">TDS Paid by Customer</div>
                        <div>{{ $invoice->tds_paid_by_customer ?: '—' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">TDS Paid Amount</div>
                        <div>{{ $money($invoice->tds_paid_amount) }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">TDS Balance</div>
                        <div>{{ $money($invoice->tds_balance_amount) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header section-header"><i class="fa fa-credit-card me-2"></i><strong>Payment &amp;
                    Remarks</strong></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="detail-label">Payment Received</div>
                        <div>{{ $money($invoice->payment_received) }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">Payment Pending</div>
                        <div>{{ $money($invoice->payment_pending) }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">Payment Status</div>
                        <div>{{ $invoice->payment_status ?: '—' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">Payment Date</div>
                        <div>{{ $invoice->payment_date ?: '—' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">Payment Method</div>
                        <div>{{ $invoice->payment_method ?: '—' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">Payment Reference No</div>
                        <div>{{ $invoice->payment_ref_no ?: '—' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-label">Remark Type</div>
                        <div>{{ $invoice->remark_type ?: '—' }}</div>
                    </div>
                    <div class="col-12">
                        <div class="detail-label">Remarks</div>
                        <div>{{ $invoice->remarks ?: '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .section-header {
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            padding: 14px 20px;
            color: #344767;
        }

        .detail-label {
            color: #6c757d;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .card {
            border-radius: 10px;
        }

        .card-body {
            padding: 22px;
        }
    </style>
@endpush
