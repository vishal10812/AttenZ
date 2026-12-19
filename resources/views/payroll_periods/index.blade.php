@extends('layouts.app')

@section('title', 'Payroll Period')

@push('styles')
    <style>
        .pp-wrap { max-width: 1480px; margin: 0 auto; }
        .pp-hero {
            position: relative; overflow: hidden; border-radius: 20px;
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 54%, #2563eb 100%);
            border: 1px solid rgba(147, 197, 253, 0.22);
            padding: 24px 28px; color: #ffffff;
            box-shadow: 0 14px 32px rgba(30, 58, 138, 0.2); margin-bottom: 18px;
        }
        .pp-card {
            border-radius: 18px !important; border: 1px solid #e2e8f0 !important;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04) !important; overflow: hidden;
        }
        .pp-card thead th {
            background: #f8fafc !important; color: #475569; font-size: 11px;
            font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;
            padding: 13px 16px; border-bottom: 1px solid #e2e8f0;
        }
        .pp-card tbody td { padding: 12px 16px; font-size: 13.5px; vertical-align: middle; }
        body.dashboard-dark .pp-card thead th { background: #0b1324 !important; color: #94a3b8 !important; }
    </style>
@endpush

@section('content')

    <div class="container-fluid pp-wrap py-2">

        {{-- Executive Hero Banner --}}
        <div class="pp-hero">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2"
                        style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22); font-size: 12px; font-weight: 600;">
                        <i class="fa-solid fa-calendar-range"></i> Payroll Cycles
                    </span>
                    <h3 class="mb-1 fw-bold text-white">Payroll Periods</h3>
                    <p class="mb-0" style="color: rgba(226, 232, 240, 0.85); font-size: 13.5px;">
                        Manage payroll months, cut-off dates, and processing periods
                    </p>
                </div>

                <a href="{{ route('payroll-periods.create') }}"
                    class="btn btn-light fw-bold px-4 py-2 rounded-3 shadow-sm text-primary">
                    <i class="fa-solid fa-plus me-1"></i> Add Payroll Period
                </a>
            </div>
        </div>


        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- Error Message --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- Filters --}}
        <div class="card pp-card mb-3">

            <div class="card-body">

                <form method="GET" action="{{ route('payroll-periods.index') }}">

                    <div class="row g-3">

                        {{-- Month --}}
                        <div class="col-md-3">

                            <label class="form-label">
                                Month
                            </label>

                            <select name="payroll_month" class="form-select">

                                <option value="">
                                    All Months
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
                                        {{ request('payroll_month') == $monthNumber ? 'selected' : '' }}>

                                        {{ $monthName }}

                                    </option>
                                @endforeach

                            </select>

                        </div>


                        {{-- Year --}}
                        <div class="col-md-3">

                            <label class="form-label">
                                Year
                            </label>

                            <select name="payroll_year" class="form-select">

                                <option value="">
                                    All Years
                                </option>

                                @for ($year = now()->year + 1; $year >= 2020; $year--)
                                    <option value="{{ $year }}"
                                        {{ request('payroll_year') == $year ? 'selected' : '' }}>

                                        {{ $year }}

                                    </option>
                                @endfor

                            </select>

                        </div>


                        {{-- Status --}}
                        <div class="col-md-3">

                            <label class="form-label">
                                Status
                            </label>

                            <select name="status" class="form-select">

                                <option value="">
                                    All Status
                                </option>

                                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
                                    Draft
                                </option>

                                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>
                                    Processing
                                </option>

                                <option value="processed" {{ request('status') == 'processed' ? 'selected' : '' }}>
                                    Processed
                                </option>

                                <option value="locked" {{ request('status') == 'locked' ? 'selected' : '' }}>
                                    Locked
                                </option>

                            </select>

                        </div>


                        {{-- Buttons --}}
                        <div class="col-md-3 d-flex align-items-end gap-2">

                            <button type="submit" class="btn btn-primary">

                                <i class="fa fa-search me-1"></i>
                                Filter

                            </button>

                            <a href="{{ route('payroll-periods.index') }}" class="btn btn-secondary">

                                Reset

                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- Payroll Period Table --}}
        <div class="card">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">

                            <tr>

                                <th width="60">
                                    #
                                </th>

                                <th>
                                    Payroll Month
                                </th>

                                <th>
                                    Period Start
                                </th>

                                <th>
                                    Period End
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Processed By
                                </th>

                                <th>
                                    Processed At
                                </th>

                                <th width="180">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($payrollPeriods as $period)
                                <tr>

                                    {{-- ID --}}
                                    <td>
                                        {{ $period->id }}
                                    </td>


                                    {{-- Payroll Month --}}
                                    <td>

                                        <strong>

                                            {{ \Carbon\Carbon::create($period->payroll_year, $period->payroll_month, 1)->format('F Y') }}

                                        </strong>

                                    </td>


                                    {{-- Period Start --}}
                                    <td>

                                        {{ $period->period_start?->format('d-m-Y') }}

                                    </td>


                                    {{-- Period End --}}
                                    <td>

                                        {{ $period->period_end?->format('d-m-Y') }}

                                    </td>


                                    {{-- Status --}}
                                    <td>

                                        @if ($period->status === 'draft')
                                            <span class="badge bg-secondary">
                                                Draft
                                            </span>
                                        @elseif($period->status === 'processing')
                                            <span class="badge bg-warning text-dark">
                                                Processing
                                            </span>
                                        @elseif($period->status === 'processed')
                                            <span class="badge bg-success">
                                                Processed
                                            </span>
                                        @elseif($period->status === 'locked')
                                            <span class="badge bg-danger">
                                                Locked
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Processed By --}}
                                    <td>

                                        {{ $period->processedBy?->name ?? '-' }}

                                    </td>


                                    {{-- Processed At --}}
                                    <td>

                                        {{ $period->processed_at ? $period->processed_at->format('d-m-Y H:i') : '-' }}

                                    </td>


                                    {{-- Actions --}}
                                    <td>

                                        <div class="d-flex gap-1">

                                            {{-- Payroll Run --}}
                                            @if (!in_array($period->status, ['processed', 'locked'], true))
                                                <a href="{{ route('payroll-periods.run-payroll.create', $period) }}"
                                                    class="btn btn-sm btn-success">
                                                    <i class="fas fa-play me-1"></i>
                                                    Payroll Run
                                                </a>
                                            @endif

                                            @if (in_array($period->status, ['draft', 'processing'], true))
                                                <form method="POST" action="{{ route('payroll-periods.mark-processed', $period) }}"
                                                    onsubmit="return confirm('Mark this Payroll Period as Processed?');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Mark Processed">
                                                        <i class="fa fa-check-circle"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            @if ($period->status === 'processed')
                                                <form method="POST" action="{{ route('payroll-periods.lock', $period) }}"
                                                    onsubmit="return confirm('Lock this Payroll Period? Locked periods cannot be edited.');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-dark" title="Lock Period">
                                                        <i class="fa fa-lock"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- Edit --}}
                                            <a href="{{ route('payroll-periods.edit', $period) }}"
                                                class="btn btn-sm btn-primary" title="Edit">

                                                <i class="fa fa-edit"></i>

                                            </a>


                                            {{-- Delete --}}
                                            <form method="POST" action="{{ route('payroll-periods.destroy', $period) }}"
                                                onsubmit="return confirm('Are you sure you want to delete this Payroll Period?');">

                                                @csrf

                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete">

                                                    <i class="fa fa-trash"></i>

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="8" class="text-center text-muted py-4">

                                        No Payroll Period found.

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                <div class="mt-3">

                    {{ $payrollPeriods->links() }}

                </div>

            </div>

        </div>

    </div>

@endsection
