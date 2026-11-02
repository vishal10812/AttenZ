@extends('layouts.app')

@section('title', 'Payroll Period')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">
                    Payroll Period
                </h4>

                <small class="text-muted">
                    Manage payroll months and processing periods
                </small>
            </div>

            <a href="{{ route('payroll-periods.create') }}" class="btn btn-primary">

                <i class="fa fa-plus me-1"></i>
                Add Payroll Period

            </a>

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
        <div class="card mb-3">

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
                                            <a href="{{ route('payroll-periods.run-payroll.create', $period) }}"
                                                class="btn btn-sm btn-success">
                                                <i class="fas fa-play me-1"></i>
                                                Payroll Run
                                            </a>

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
