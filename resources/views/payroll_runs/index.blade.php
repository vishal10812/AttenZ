@extends('layouts.app')

@section('title', 'Payroll Run')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">Payroll Run</h4>
                <small class="text-muted">
                    Manage employee payroll runs
                </small>
            </div>

            <a href="{{ route('payroll-runs.create') }}" class="btn btn-primary">

                <i class="fa fa-plus me-1"></i>
                Create Payroll Run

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


        {{-- Filters --}}
        <div class="card mb-3">

            <div class="card-body">

                <form method="GET" action="{{ route('payroll-runs.index') }}">

                    <div class="row g-3">

                        {{-- Payroll Period --}}
                        <div class="col-md-3">

                            <label class="form-label">
                                Payroll Period
                            </label>

                            <select name="payroll_period_id" class="form-select">

                                <option value="">
                                    All Payroll Periods
                                </option>

                                @foreach ($payrollPeriods as $period)
                                    <option value="{{ $period->id }}"
                                        {{ request('payroll_period_id') == $period->id ? 'selected' : '' }}>

                                        {{ \Carbon\Carbon::create($period->payroll_year, $period->payroll_month, 1)->format('F Y') }}

                                    </option>
                                @endforeach

                            </select>

                        </div>


                        {{-- Employee --}}
                        <div class="col-md-3">

                            <label class="form-label">
                                Employee
                            </label>

                            <select name="employee_id" class="form-select">

                                <option value="">
                                    All Employees
                                </option>

                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}"
                                        {{ request('employee_id') == $employee->id ? 'selected' : '' }}>

                                        {{ $employee->name }}

                                    </option>
                                @endforeach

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

                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                                    Approved
                                </option>

                                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>
                                    Paid
                                </option>

                            </select>

                        </div>


                        {{-- Buttons --}}
                        <div class="col-md-3 d-flex align-items-end gap-2">

                            <button type="submit" class="btn btn-primary">

                                <i class="fa fa-search me-1"></i>
                                Filter

                            </button>

                            <a href="{{ route('payroll-runs.index') }}" class="btn btn-secondary">
                                Reset
                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- Payroll Run Table --}}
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
                                    Payroll Period
                                </th>

                                <th>
                                    Employee
                                </th>

                                <th>
                                    Gross Earnings
                                </th>

                                <th>
                                    Deductions
                                </th>

                                <th>
                                    Net Salary
                                </th>

                                <th>
                                    Payable Salary
                                </th>

                                <th>
                                    Status
                                </th>

                                <th width="130">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($payrollRuns as $payrollRun)
                                <tr>

                                    {{-- ID --}}
                                    <td>
                                        {{ $payrollRun->id }}
                                    </td>


                                    {{-- Payroll Period --}}
                                    <td>

                                        @if ($payrollRun->payrollPeriod)
                                            {{ \Carbon\Carbon::create(
                                                $payrollRun->payrollPeriod->payroll_year,
                                                $payrollRun->payrollPeriod->payroll_month,
                                                1,
                                            )->format('F Y') }}
                                        @else
                                            -
                                        @endif

                                    </td>


                                    {{-- Employee --}}
                                    <td>

                                        {{ $payrollRun->employee?->name ?? '-' }}

                                    </td>


                                    {{-- Gross Earnings --}}
                                    <td>
                                        ₹ {{ number_format((float) $payrollRun->gross_earnings, 2) }}
                                    </td>


                                    {{-- Deductions --}}
                                    <td>
                                        ₹ {{ number_format((float) $payrollRun->total_deductions, 2) }}
                                    </td>


                                    {{-- Net Salary --}}
                                    <td>
                                        ₹ {{ number_format((float) $payrollRun->net_salary, 2) }}
                                    </td>


                                    {{-- Payable Salary --}}
                                    <td>

                                        <strong>
                                            ₹ {{ number_format((float) $payrollRun->payable_salary, 2) }}
                                        </strong>

                                    </td>


                                    {{-- Status --}}
                                    <td>

                                        @if ($payrollRun->status === 'draft')
                                            <span class="badge bg-secondary">
                                                Draft
                                            </span>
                                        @elseif($payrollRun->status === 'approved')
                                            <span class="badge bg-success">
                                                Approved
                                            </span>
                                        @elseif($payrollRun->status === 'paid')
                                            <span class="badge bg-primary">
                                                Paid
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Action --}}
                                    <td>

                                        <div class="d-flex gap-1">

                                            {{-- Edit --}}
                                            @if ($payrollRun->status !== 'paid')
                                                <a href="{{ route('payroll-runs.edit', $payrollRun) }}"
                                                    class="btn btn-sm btn-primary" title="Edit">

                                                    <i class="fa fa-edit"></i>

                                                </a>
                                            @endif


                                            {{-- Delete --}}
                                            @if ($payrollRun->status !== 'paid')
                                                <form method="POST"
                                                    action="{{ route('payroll-runs.destroy', $payrollRun) }}"
                                                    onsubmit="return confirm('Are you sure you want to delete this Payroll Run?');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">

                                                        <i class="fa fa-trash"></i>

                                                    </button>

                                                </form>
                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="9" class="text-center text-muted py-4">

                                        No Payroll Run found.

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                <div class="mt-3">

                    {{ $payrollRuns->links() }}

                </div>

            </div>

        </div>

    </div>

@endsection
