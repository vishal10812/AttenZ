@extends('layouts.app')

@section('title', 'Employee Salaries')

@push('styles')
    <style>
        .es-wrap {
            max-width: 1520px;
            margin: 0 auto;
        }

        .es-hero {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 54%, #2563eb 100%);
            border: 1px solid rgba(147, 197, 253, 0.22);
            padding: 24px 28px;
            color: #ffffff;
            box-shadow: 0 14px 32px rgba(30, 58, 138, 0.2);
            margin-bottom: 18px;
        }

        .es-hero::before {
            content: "";
            position: absolute;
            top: -55px;
            right: 120px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(96, 165, 250, 0.28) 0%, transparent 70%);
            pointer-events: none;
        }

        .es-hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #e0f2fe;
            font-size: 12px;
            font-weight: 600;
            backdrop-filter: blur(8px);
        }

        .es-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        @media (max-width: 991.98px) {
            .es-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            .es-kpi-grid {
                grid-template-columns: 1fr;
            }
        }

        .es-kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        }

        .es-kpi-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .es-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .es-toolbar {
            padding: 16px 20px;
            border-bottom: 1px solid #eef2f6;
        }

        .es-table thead th {
            background: #f8fafc !important;
            color: #475569;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 13px 14px;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .es-table tbody td {
            padding: 12px 14px;
            font-size: 13px;
            vertical-align: middle;
            border-color: #f1f5f9;
            color: #1e293b;
            white-space: nowrap;
        }

        .es-table tbody tr:hover {
            background-color: #f8fbff;
        }

        .es-avatar {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            color: #ffffff;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .es-footer {
            padding: 12px 18px;
            background: #ffffff;
            border-top: 1px solid #eef2f6;
        }

        body.dashboard-dark .es-card,
        body.dashboard-dark .es-kpi-card {
            background: #111c33 !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .es-toolbar,
        body.dashboard-dark .es-footer {
            background: #0d1629 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .es-table thead th {
            background: #0b1324 !important;
            color: #94a3b8 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .es-table tbody td {
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.12) !important;
        }
    </style>
@endpush

@section('content')
    @php
        $items = collect($employeeSalaries->items() ?? $employeeSalaries);
        $totalCount = method_exists($employeeSalaries, 'total') ? $employeeSalaries->total() : $items->count();
        $activeCount = $items->where('status', 'active')->count();
        $pageMonthlyCtc = $items->where('status', 'active')->sum(fn ($s) => (float) $s->ctc_monthly);
        $pageNetPay = $items->where('status', 'active')->sum(fn ($s) => (float) ($s->net_take_home ?? 0));
    @endphp

    <div class="container-fluid es-wrap py-2">

        {{-- Executive Hero Banner --}}
        <div class="es-hero">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative" style="z-index: 1;">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="es-hero-pill">
                            <i class="fa-solid fa-indian-rupee-sign"></i>
                            Compensation &amp; CTC Management
                        </span>
                        <span class="es-hero-pill">
                            <i class="fa-solid fa-users text-info"></i>
                            {{ $totalCount }} Salary Records
                        </span>
                    </div>

                    <h3 class="mb-1 fw-bold text-white">Employee Salaries</h3>
                    <p class="mb-0" style="color: rgba(226, 232, 240, 0.85); font-size: 13.5px;">
                        Manage monthly CTC, custom Basic overrides, statutory deductions, and net take-home pay
                    </p>
                </div>

                <div>
                    <a href="{{ route('employee-salaries.create') }}"
                        class="btn btn-light fw-bold px-4 py-2 rounded-3 shadow-sm text-primary">
                        <i class="fa-solid fa-plus me-1"></i> Add Employee Salary
                    </a>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 shadow-sm">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- KPI Grid --}}
        <div class="es-kpi-grid">
            <div class="es-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Total Records</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 22px;">{{ $totalCount }}</div>
                </div>
                <span class="es-kpi-icon bg-primary-subtle text-primary">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </span>
            </div>

            <div class="es-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Active (This Page)</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 22px;">{{ $activeCount }}</div>
                </div>
                <span class="es-kpi-icon bg-success-subtle text-success">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
            </div>

            <div class="es-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Page Monthly CTC</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 20px;">₹{{ number_format($pageMonthlyCtc, 0) }}</div>
                </div>
                <span class="es-kpi-icon bg-info-subtle text-info">
                    <i class="fa-solid fa-wallet"></i>
                </span>
            </div>

            <div class="es-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Page Net Take-Home</div>
                    <div class="fw-bold text-success mt-1" style="font-size: 20px;">₹{{ number_format($pageNetPay, 0) }}</div>
                </div>
                <span class="es-kpi-icon bg-success-subtle text-success">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </span>
            </div>
        </div>

        {{-- Main Card --}}
        <div class="es-card">
            <div class="es-toolbar">
                <form method="GET" action="{{ route('employee-salaries.index') }}" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-uppercase mb-1" style="font-size: 11px; color: #64748b;">Employee</label>
                        <select name="employee_id" class="form-select rounded-3" style="height: 38px;">
                            <option value="">All Employees</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}"
                                    {{ (string) request('employee_id') === (string) $employee->id ? 'selected' : '' }}>
                                    {{ $employee->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-uppercase mb-1" style="font-size: 11px; color: #64748b;">Search</label>
                        <input type="text" name="search" class="form-control rounded-3" style="height: 38px;"
                            placeholder="Search employee or structure..." value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold text-uppercase mb-1" style="font-size: 11px; color: #64748b;">Status</label>
                        <select name="status" class="form-select rounded-3" style="height: 38px;">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary fw-semibold px-3 rounded-3" style="height: 38px;">
                            <i class="fa-solid fa-magnifying-glass me-1"></i> Filter
                        </button>
                        <a href="{{ route('employee-salaries.index') }}"
                            class="btn btn-light border fw-semibold px-3 rounded-3 d-inline-flex align-items-center" style="height: 38px;">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0 es-table">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>Employee</th>
                            <th>Salary Structure</th>
                            <th>Effective From</th>
                            <th class="text-end">Monthly CTC</th>
                            <th class="text-end">Annual CTC</th>
                            <th class="text-end">Gross Salary</th>
                            <th class="text-end">Employer Cost</th>
                            <th class="text-end">Net Take-Home</th>
                            <th class="text-center">Status</th>
                            <th width="120" class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($employeeSalaries as $key => $employeeSalary)
                            @php
                                $empName = $employeeSalary->employee?->name ?? '-';
                                $empInitial = strtoupper(mb_substr(trim($empName), 0, 1)) ?: 'U';
                            @endphp
                            <tr>
                                <td class="text-muted fw-semibold">{{ $employeeSalaries->firstItem() + $key }}</td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="es-avatar">{{ $empInitial }}</span>
                                        <span class="fw-semibold text-dark">{{ $empName }}</span>
                                    </div>
                                </td>

                                <td>
                                    @if ($employeeSalary->salaryStructure)
                                        <span class="badge bg-primary-subtle text-primary rounded-2 px-2 py-1 fw-medium">
                                            {{ $employeeSalary->salaryStructure->structure_name }}
                                        </span>
                                    @else
                                        <span class="text-muted">Auto Default</span>
                                    @endif
                                </td>

                                <td class="text-muted">
                                    {{ $employeeSalary->effective_from ? $employeeSalary->effective_from->format('d M Y') : '-' }}
                                </td>

                                <td class="text-end fw-semibold">
                                    ₹{{ number_format((float) $employeeSalary->ctc_monthly, 2) }}
                                </td>

                                <td class="text-end text-muted">
                                    ₹{{ number_format((float) $employeeSalary->ctc_annual, 2) }}
                                </td>

                                <td class="text-end">
                                    ₹{{ number_format((float) $employeeSalary->gross_salary, 2) }}
                                </td>

                                <td class="text-end text-muted">
                                    ₹{{ number_format((float) ($employeeSalary->employer_contributions_total ?? 0), 2) }}
                                </td>

                                <td class="text-end fw-bold text-success">
                                    ₹{{ number_format((float) ($employeeSalary->net_take_home ?? 0), 2) }}
                                </td>

                                <td class="text-center">
                                    @if ($employeeSalary->status === 'active')
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1 fw-semibold">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary px-3 py-1 fw-semibold">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <a href="{{ route('employee-salaries.edit', $employeeSalary->id) }}"
                                            class="btn btn-outline-primary btn-sm rounded-3" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('employee-salaries.destroy', $employeeSalary->id) }}"
                                            method="POST" class="d-inline m-0"
                                            onsubmit="return confirm('Are you sure you want to delete this Employee Salary?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-3" title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-file-invoice-dollar fs-2 mb-2 d-block opacity-50"></i>
                                    No Employee Salary Records Found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($employeeSalaries instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="es-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="text-muted" style="font-size: 12.5px;">
                        Showing <strong>{{ $employeeSalaries->firstItem() ?? 0 }}</strong> to
                        <strong>{{ $employeeSalaries->lastItem() ?? 0 }}</strong> of
                        <strong>{{ $employeeSalaries->total() }}</strong> records
                    </div>
                    <div>
                        {{ $employeeSalaries->withQueryString()->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
