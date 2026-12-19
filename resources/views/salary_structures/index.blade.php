@extends('layouts.app')

@section('title', 'Salary Structures')

@push('styles')
    <style>
        .ss-wrap {
            max-width: 1480px;
            margin: 0 auto;
        }

        .ss-hero {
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

        .ss-hero::before {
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

        .ss-hero-pill {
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

        .ss-kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        @media (max-width: 767.98px) {
            .ss-kpi-grid {
                grid-template-columns: 1fr;
            }
        }

        .ss-kpi-card {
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

        .ss-kpi-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .ss-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .ss-toolbar {
            padding: 16px 20px;
            border-bottom: 1px solid #eef2f6;
        }

        .ss-table thead th {
            background: #f8fafc !important;
            color: #475569;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 13px 16px;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .ss-table tbody td {
            padding: 13px 16px;
            font-size: 13.5px;
            vertical-align: middle;
            border-color: #f1f5f9;
            color: #1e293b;
        }

        .ss-table tbody tr:hover {
            background-color: #f8fbff;
        }

        .ss-footer {
            padding: 12px 18px;
            background: #ffffff;
            border-top: 1px solid #eef2f6;
        }

        body.dashboard-dark .ss-card,
        body.dashboard-dark .ss-kpi-card {
            background: #111c33 !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .ss-toolbar,
        body.dashboard-dark .ss-footer {
            background: #0d1629 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .ss-table thead th {
            background: #0b1324 !important;
            color: #94a3b8 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .ss-table tbody td {
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.12) !important;
        }
    </style>
@endpush

@section('content')
    @php
        $items = collect($salaryStructures->items() ?? $salaryStructures);
        $totalCount = method_exists($salaryStructures, 'total') ? $salaryStructures->total() : $items->count();
        $activeCount = $items->where('is_active', 1)->count();
        $inactiveCount = $items->where('is_active', 0)->count();
    @endphp

    <div class="container-fluid ss-wrap py-2">

        {{-- Executive Hero Banner --}}
        <div class="ss-hero">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative" style="z-index: 1;">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="ss-hero-pill">
                            <i class="fa-solid fa-sitemap"></i>
                            Payroll Templates
                        </span>
                        <span class="ss-hero-pill">
                            <i class="fa-solid fa-circle-check text-info"></i>
                            {{ $totalCount }} Structures
                        </span>
                    </div>

                    <h3 class="mb-1 fw-bold text-white">Salary Structures</h3>
                    <p class="mb-0" style="color: rgba(226, 232, 240, 0.85); font-size: 13.5px;">
                        Design reusable CTC component blueprints for departments and employee grades
                    </p>
                </div>

                <div>
                    <a href="{{ route('salary-structures.create') }}"
                        class="btn btn-light fw-bold px-4 py-2 rounded-3 shadow-sm text-primary">
                        <i class="fa-solid fa-plus me-1"></i> Add Salary Structure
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
        <div class="ss-kpi-grid">
            <div class="ss-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Total Structures</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 22px;">{{ $totalCount }}</div>
                </div>
                <span class="ss-kpi-icon bg-primary-subtle text-primary">
                    <i class="fa-solid fa-layer-group"></i>
                </span>
            </div>

            <div class="ss-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Active (This Page)</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 22px;">{{ $activeCount }}</div>
                </div>
                <span class="ss-kpi-icon bg-success-subtle text-success">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
            </div>

            <div class="ss-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Inactive (This Page)</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 22px;">{{ $inactiveCount }}</div>
                </div>
                <span class="ss-kpi-icon bg-secondary-subtle text-secondary">
                    <i class="fa-solid fa-circle-pause"></i>
                </span>
            </div>
        </div>

        {{-- Main Card --}}
        <div class="ss-card">
            <div class="ss-toolbar">
                <form method="GET" action="{{ route('salary-structures.index') }}" class="row g-2 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold text-uppercase mb-1" style="font-size: 11px; color: #64748b;">Search</label>
                        <input type="text" name="search" class="form-control rounded-3" style="height: 38px;"
                            placeholder="Search structure name..." value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-uppercase mb-1" style="font-size: 11px; color: #64748b;">Status</label>
                        <select name="is_active" class="form-select rounded-3" style="height: 38px;">
                            <option value="">All Status</option>
                            <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary fw-semibold px-3 rounded-3" style="height: 38px;">
                            <i class="fa-solid fa-magnifying-glass me-1"></i> Filter
                        </button>
                        <a href="{{ route('salary-structures.index') }}"
                            class="btn btn-light border fw-semibold px-3 rounded-3 d-inline-flex align-items-center" style="height: 38px;">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0 ss-table">
                    <thead>
                        <tr>
                            <th width="70">#</th>
                            <th>Structure Name</th>
                            <th>Description</th>
                            <th width="120" class="text-center">Status</th>
                            <th width="180">Created At</th>
                            <th width="140" class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($salaryStructures as $key => $salaryStructure)
                            <tr>
                                <td class="text-muted fw-semibold">{{ $salaryStructures->firstItem() + $key }}</td>

                                <td class="fw-semibold text-dark">{{ $salaryStructure->structure_name }}</td>

                                <td class="text-muted">{{ $salaryStructure->description ?? '-' }}</td>

                                <td class="text-center">
                                    @if ($salaryStructure->is_active)
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1 fw-semibold">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary px-3 py-1 fw-semibold">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="text-muted">
                                    {{ $salaryStructure->created_at ? $salaryStructure->created_at->format('d M Y, H:i') : '-' }}
                                </td>

                                <td class="text-center">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <a href="{{ route('salary-structures.edit', $salaryStructure->id) }}"
                                            class="btn btn-outline-primary btn-sm rounded-3" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('salary-structures.destroy', $salaryStructure->id) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this Salary Structure?');">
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
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-sitemap fs-2 mb-2 d-block opacity-50"></i>
                                    No Salary Structures Found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($salaryStructures instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="ss-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="text-muted" style="font-size: 12.5px;">
                        Showing <strong>{{ $salaryStructures->firstItem() ?? 0 }}</strong> to
                        <strong>{{ $salaryStructures->lastItem() ?? 0 }}</strong> of
                        <strong>{{ $salaryStructures->total() }}</strong> structures
                    </div>
                    <div>
                        {{ $salaryStructures->withQueryString()->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
