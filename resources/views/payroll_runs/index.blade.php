@extends('layouts.app')

@section('title', 'Payroll Run')

@push('styles')
    <style>
        .pr-wrap { max-width: 1540px; margin: 0 auto; }
        .pr-hero {
            position: relative; overflow: hidden; border-radius: 20px;
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 54%, #2563eb 100%);
            border: 1px solid rgba(147, 197, 253, 0.22);
            padding: 24px 28px; color: #ffffff;
            box-shadow: 0 14px 32px rgba(30, 58, 138, 0.2); margin-bottom: 18px;
        }
        .pr-kpi-card {
            border-radius: 16px !important; border: 1px solid #e2e8f0 !important;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04) !important;
        }
        .pr-card {
            border-radius: 18px !important; border: 1px solid #e2e8f0 !important;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04) !important; overflow: hidden;
        }
        .pr-card thead th {
            background: #f8fafc !important; color: #475569; font-size: 11px;
            font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;
            padding: 13px 14px; border-bottom: 1px solid #e2e8f0; white-space: nowrap;
        }
        body.dashboard-dark .pr-card thead th { background: #0b1324 !important; color: #94a3b8 !important; }
    </style>
@endpush

@section('content')
    <div class="container-fluid pr-wrap py-2">

        {{-- Executive Hero Banner --}}
        <div class="pr-hero">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2"
                        style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22); font-size: 12px; font-weight: 600;">
                        <i class="fa-solid fa-money-check-dollar"></i> Disbursements &amp; Register
                    </span>
                    <h3 class="mb-1 fw-bold text-white">Payroll Runs &amp; Disbursements</h3>
                    <p class="mb-0" style="color: rgba(226, 232, 240, 0.85); font-size: 13.5px;">
                        Review calculated salaries, approve drafts, record payments, and export payroll registers
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('payroll-runs.export', request()->query()) }}"
                        class="btn btn-outline-light fw-semibold px-3 py-2 rounded-3">
                        <i class="fa-solid fa-file-excel me-1"></i> Export Register
                    </a>
                    <a href="{{ route('payroll-runs.create') }}"
                        class="btn btn-light fw-bold px-4 py-2 rounded-3 shadow-sm text-primary">
                        <i class="fa-solid fa-plus me-1"></i> Create Payroll Run
                    </a>
                </div>
            </div>
        </div>

        {{-- Alerts --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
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

        {{-- KPI Summary Cards --}}
        <div class="row g-3 mb-3">
            <div class="col-md-2 col-sm-6">
                <div class="card pr-kpi-card h-100">
                    <div class="card-body py-2 px-3">
                        <small class="text-muted d-block">Runs (D / A / P)</small>
                        <h5 class="mb-0 fw-bold">{{ $summary['total_runs'] }}</h5>
                        <small class="text-muted">{{ $summary['draft_count'] }} / {{ $summary['approved_count'] }} / {{ $summary['paid_count'] }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-sm-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body py-2 px-3">
                        <small class="text-muted d-block">Monthly CTC</small>
                        <h5 class="mb-0 fw-bold">₹{{ number_format($summary['total_ctc'], 2) }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-sm-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body py-2 px-3">
                        <small class="text-muted d-block">Gross Earnings</small>
                        <h5 class="mb-0 fw-bold text-primary">₹{{ number_format($summary['total_gross'], 2) }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-sm-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body py-2 px-3">
                        <small class="text-muted d-block">Employer Cost</small>
                        <h5 class="mb-0 fw-bold text-info">₹{{ number_format($summary['total_employer_cost'], 2) }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-sm-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body py-2 px-3">
                        <small class="text-muted d-block">Deductions</small>
                        <h5 class="mb-0 fw-bold text-danger">₹{{ number_format($summary['total_deductions'], 2) }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-sm-6">
                <div class="card border-0 shadow-sm h-100 bg-success bg-opacity-10">
                    <div class="card-body py-2 px-3">
                        <small class="text-muted d-block">Net Take-Home</small>
                        <h5 class="mb-0 fw-bold text-success">₹{{ number_format($summary['total_net_payable'], 2) }}</h5>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filters --}}
        <div class="card pr-card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('payroll-runs.index') }}">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label">Payroll Period</label>
                            <select name="payroll_period_id" class="form-select">
                                <option value="">All Payroll Periods</option>
                                @foreach ($payrollPeriods as $period)
                                    <option value="{{ $period->id }}" {{ request('payroll_period_id') == $period->id ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create($period->payroll_year, $period->payroll_month, 1)->format('F Y') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Employee</label>
                            <select name="employee_id" class="form-select">
                                <option value="">All Employees</option>
                                @foreach ($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-search me-1"></i> Filter</button>
                            <a href="{{ route('payroll-runs.index') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Bulk Actions Bar --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
            <div class="d-flex gap-2 align-items-center">
                <form id="bulkApproveForm" method="POST" action="{{ route('payroll-runs.bulk-approve') }}" class="d-inline">
                    @csrf
                    <div id="bulkApproveInputs"></div>
                    <button type="button" id="bulkApproveBtn" class="btn btn-sm btn-success" disabled>
                        <i class="fa fa-check-double me-1"></i> Approve Selected (<span class="selected-count">0</span>)
                    </button>
                </form>

                <button type="button" id="bulkPayOpenBtn" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#bulkPayModal" disabled>
                    <i class="fa fa-money-check-alt me-1"></i> Mark Selected Paid (<span class="selected-count">0</span>)
                </button>
            </div>
            <small class="text-muted">Total LOP Days (filtered): <strong>{{ number_format($summary['total_lop_days'], 2) }}</strong></small>
        </div>

        {{-- Payroll Run Table --}}
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="36" class="text-center">
                                    <input type="checkbox" class="form-check-input" id="selectAllRuns">
                                </th>
                                <th>Period</th>
                                <th>Employee</th>
                                <th class="text-end">Paid / LOP</th>
                                <th class="text-end">Monthly CTC</th>
                                <th class="text-end">Gross</th>
                                <th class="text-end">Employer Cost</th>
                                <th class="text-end">Deductions</th>
                                <th class="text-end">Net Payable</th>
                                <th>Status</th>
                                <th width="210">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payrollRuns as $payrollRun)
                                @php
                                    $earnings = $payrollRun->components->filter(fn($c) => ($c->component_type ?: $c->component?->type) === 'earning');
                                    $deductions = $payrollRun->components->filter(fn($c) => in_array($c->component_type ?: $c->component?->type, ['deduction', 'employee_deduction'], true));
                                    $employerContribs = $payrollRun->components->filter(fn($c) => ($c->component_type ?: $c->component?->type) === 'employer_contribution');
                                    $runAudits = $auditLogsByRun->get($payrollRun->id, collect());
                                @endphp
                                <tr>
                                    <td class="text-center">
                                        @if ($payrollRun->status !== 'paid')
                                            <input type="checkbox" class="form-check-input run-checkbox" value="{{ $payrollRun->id }}">
                                        @endif
                                    </td>
                                    <td>
                                        @if ($payrollRun->payrollPeriod)
                                            {{ \Carbon\Carbon::create($payrollRun->payrollPeriod->payroll_year, $payrollRun->payrollPeriod->payroll_month, 1)->format('M Y') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $payrollRun->employee?->name ?? '-' }}</strong>
                                        @if (!$payrollRun->ctc_reconciled)
                                            <span class="badge bg-danger ms-1">Mismatch</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        {{ number_format((float) $payrollRun->paid_days, 1) }} /
                                        <span class="{{ (float) $payrollRun->lop_days > 0 ? 'text-danger fw-bold' : '' }}">
                                            {{ number_format((float) $payrollRun->lop_days, 1) }}
                                        </span>
                                    </td>
                                    <td class="text-end">₹{{ number_format((float) ($payrollRun->ctc_monthly ?? 0), 2) }}</td>
                                    <td class="text-end">₹{{ number_format((float) $payrollRun->gross_earnings, 2) }}</td>
                                    <td class="text-end text-info">₹{{ number_format((float) ($payrollRun->employer_contributions_total ?? 0), 2) }}</td>
                                    <td class="text-end text-danger">₹{{ number_format((float) $payrollRun->total_deductions, 2) }}</td>
                                    <td class="text-end fw-bold text-success">₹{{ number_format((float) $payrollRun->payable_salary, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $payrollRun->status === 'paid' ? 'primary' : ($payrollRun->status === 'approved' ? 'success' : 'secondary') }}">
                                            {{ ucfirst($payrollRun->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#breakdownModal{{ $payrollRun->id }}" title="View Breakdown & Audit">
                                                <i class="fa fa-list-alt"></i>
                                            </button>

                                            @if ($payrollRun->status === 'draft')
                                                <form method="POST" action="{{ route('payroll-runs.approve', $payrollRun) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success" title="Approve">
                                                        <i class="fa fa-check"></i>
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('payroll-runs.recalculate', $payrollRun) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-info text-white" title="Recalculate">
                                                        <i class="fa fa-sync"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            @if ($payrollRun->status !== 'paid')
                                                <a href="{{ route('payroll-runs.edit', $payrollRun) }}" class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                            @endif

                                            @if ($payrollRun->status === 'approved')
                                                <form method="POST" action="{{ route('payroll-runs.reverse', $payrollRun) }}" onsubmit="return confirm('Reverse this approved Payroll Run back to Draft?');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-warning" title="Reverse to Draft">
                                                        <i class="fa fa-undo"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            @if (in_array($payrollRun->status, ['approved', 'paid'], true))
                                                <a href="{{ route('salary-slips.pdf', $payrollRun) }}" class="btn btn-sm btn-outline-danger" title="Download Salary Slip PDF">
                                                    <i class="fa fa-file-pdf"></i>
                                                </a>
                                            @endif

                                            @if ($payrollRun->status === 'draft')
                                                <form method="POST" action="{{ route('payroll-runs.destroy', $payrollRun) }}" onsubmit="return confirm('Are you sure you want to delete this Payroll Run?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>

                                        {{-- Breakdown & Audit Modal --}}
                                        <div class="modal fade" id="breakdownModal{{ $payrollRun->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Payroll Breakdown — {{ $payrollRun->employee?->name }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row g-2 mb-3 small">
                                                            <div class="col-md-3"><strong>Working:</strong> {{ $payrollRun->working_days }}</div>
                                                            <div class="col-md-3"><strong>Present:</strong> {{ $payrollRun->present_days }}</div>
                                                            <div class="col-md-3"><strong>Paid Leave / Holiday:</strong> {{ $payrollRun->paid_leave_days ?? 0 }} / {{ $payrollRun->holiday_days ?? 0 }}</div>
                                                            <div class="col-md-3"><strong>Paid / LOP:</strong> {{ $payrollRun->paid_days }} / {{ $payrollRun->lop_days }}</div>
                                                        </div>

                                                        <div class="row g-3">
                                                            <div class="col-md-4">
                                                                <h6 class="fw-bold text-success">Earnings</h6>
                                                                <table class="table table-sm table-bordered">
                                                                    @foreach ($earnings as $item)
                                                                        <tr>
                                                                            <td>{{ $item->component?->component_name ?? '-' }}</td>
                                                                            <td class="text-end">₹{{ number_format((float) $item->amount, 2) }}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                    <tr class="table-light fw-bold">
                                                                        <td>Gross</td>
                                                                        <td class="text-end">₹{{ number_format((float) $payrollRun->gross_earnings, 2) }}</td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <h6 class="fw-bold text-danger">Deductions</h6>
                                                                <table class="table table-sm table-bordered">
                                                                    @forelse ($deductions as $item)
                                                                        <tr>
                                                                            <td>{{ $item->component?->component_name ?? '-' }}</td>
                                                                            <td class="text-end">₹{{ number_format((float) $item->amount, 2) }}</td>
                                                                        </tr>
                                                                    @empty
                                                                        <tr><td colspan="2" class="text-muted text-center">None</td></tr>
                                                                    @endforelse
                                                                    <tr class="table-light fw-bold">
                                                                        <td>Total</td>
                                                                        <td class="text-end">₹{{ number_format((float) $payrollRun->total_deductions, 2) }}</td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <h6 class="fw-bold text-info">Employer Contributions</h6>
                                                                <table class="table table-sm table-bordered">
                                                                    @forelse ($employerContribs as $item)
                                                                        <tr>
                                                                            <td>{{ $item->component?->component_name ?? '-' }}</td>
                                                                            <td class="text-end">₹{{ number_format((float) $item->amount, 2) }}</td>
                                                                        </tr>
                                                                    @empty
                                                                        <tr><td colspan="2" class="text-muted text-center">None</td></tr>
                                                                    @endforelse
                                                                    <tr class="table-light fw-bold">
                                                                        <td>Employer Total</td>
                                                                        <td class="text-end">₹{{ number_format((float) ($payrollRun->employer_contributions_total ?? 0), 2) }}</td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>

                                                        @if ($runAudits->isNotEmpty())
                                                            <h6 class="fw-bold mt-3">Audit Trail</h6>
                                                            <ul class="list-group list-group-flush small">
                                                                @foreach ($runAudits->take(5) as $log)
                                                                    <li class="list-group-item px-0">
                                                                        <span class="badge bg-secondary">{{ $log->action }}</span>
                                                                        by <strong>{{ $log->performer?->name ?? 'System' }}</strong>
                                                                        at {{ $log->created_at?->format('d M Y H:i') }}
                                                                        @if ($log->remarks) — <em>{{ $log->remarks }}</em> @endif
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center text-muted py-4">No Payroll Run found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($payrollRuns->hasPages())
                <div class="card-footer">{{ $payrollRuns->links() }}</div>
            @endif
        </div>
    </div>

    {{-- Bulk Mark Paid Modal --}}
    <div class="modal fade" id="bulkPayModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('payroll-runs.bulk-mark-paid') }}" id="bulkPayForm">
                    @csrf
                    <div id="bulkPayInputs"></div>
                    <div class="modal-header">
                        <h5 class="modal-title">Mark Selected Approved Runs as Paid</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Payment Date <span class="text-danger">*</span></label>
                            <input type="date" name="payment_date" class="form-control" value="{{ now()->toDateString() }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Payment Mode <span class="text-danger">*</span></label>
                            <select name="payment_mode" class="form-select" required>
                                <option value="bank_transfer">Bank Transfer (NEFT/IMPS/RTGS)</option>
                                <option value="upi">UPI</option>
                                <option value="cheque">Cheque</option>
                                <option value="cash">Cash</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Batch UTR / Reference Number</label>
                            <input type="text" name="utr_number" class="form-control" placeholder="e.g. HDFC202612160001">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Confirm Disbursement</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectAll = document.getElementById('selectAllRuns');
        const checkboxes = Array.from(document.querySelectorAll('.run-checkbox'));
        const approveBtn = document.getElementById('bulkApproveBtn');
        const payBtn = document.getElementById('bulkPayOpenBtn');

        function updateSelectionState() {
            const selected = checkboxes.filter(cb => cb.checked).map(cb => cb.value);
            document.querySelectorAll('.selected-count').forEach(el => el.textContent = selected.length);
            approveBtn.disabled = selected.length === 0;
            payBtn.disabled = selected.length === 0;
        }

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                checkboxes.forEach(cb => cb.checked = selectAll.checked);
                updateSelectionState();
            });
        }

        checkboxes.forEach(cb => cb.addEventListener('change', updateSelectionState));

        if (approveBtn) {
            approveBtn.addEventListener('click', function () {
                const container = document.getElementById('bulkApproveInputs');
                container.innerHTML = '';
                checkboxes.filter(cb => cb.checked).forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'run_ids[]';
                    input.value = cb.value;
                    container.appendChild(input);
                });
                document.getElementById('bulkApproveForm').submit();
            });
        }

        if (payBtn) {
            payBtn.addEventListener('click', function () {
                const container = document.getElementById('bulkPayInputs');
                container.innerHTML = '';
                checkboxes.filter(cb => cb.checked).forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'run_ids[]';
                    input.value = cb.value;
                    container.appendChild(input);
                });
            });
        }
    });
    </script>
@endsection
