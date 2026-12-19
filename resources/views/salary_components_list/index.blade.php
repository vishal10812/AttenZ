@extends('layouts.app')

@section('title', 'Salary Components')

@push('styles')
    <style>
        .sc-wrap {
            max-width: 1480px;
            margin: 0 auto;
        }

        /* Executive Hero Banner */
        .sc-hero {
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

        .sc-hero::before {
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

        .sc-hero-pill {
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

        /* 4-Card KPI Grid */
        .sc-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        @media (max-width: 991.98px) {
            .sc-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            .sc-kpi-grid {
                grid-template-columns: 1fr;
            }
        }

        .sc-kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .sc-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
        }

        .sc-kpi-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        /* Main Table Card */
        .sc-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .sc-toolbar {
            padding: 14px 20px;
            border-bottom: 1px solid #eef2f6;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .sc-type-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .sc-type-pill {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 13px;
            border-radius: 999px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .sc-type-pill:hover {
            border-color: #2563eb;
            color: #2563eb;
        }

        .sc-type-pill.active {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border-color: #2563eb;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        .sc-search-wrap {
            position: relative;
            width: 260px;
            max-width: 100%;
        }

        .sc-search-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
            pointer-events: none;
        }

        .sc-search-input {
            padding-left: 34px !important;
            height: 36px;
            border-radius: 10px !important;
            font-size: 13px;
            border: 1px solid #cbd5e1;
        }

        .sc-table thead th {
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

        .sc-table tbody td {
            padding: 13px 16px;
            font-size: 13.5px;
            vertical-align: middle;
            border-color: #f1f5f9;
            color: #1e293b;
        }

        .sc-table tbody tr:hover {
            background-color: #f8fbff;
        }

        .sc-comp-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        .sc-footer {
            padding: 12px 18px;
            background: #ffffff;
            border-top: 1px solid #eef2f6;
        }

        /* Dark Theme Support */
        body.dashboard-dark .sc-card,
        body.dashboard-dark .sc-kpi-card {
            background: #111c33 !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .sc-toolbar,
        body.dashboard-dark .sc-footer {
            background: #0d1629 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .sc-type-pill {
            background: #0b1324;
            border-color: rgba(148, 163, 184, 0.25);
            color: #cbd5e1;
        }

        body.dashboard-dark .sc-type-pill.active {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border-color: #3b82f6;
            color: #ffffff;
        }

        body.dashboard-dark .sc-table thead th {
            background: #0b1324 !important;
            color: #94a3b8 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .sc-table tbody td {
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.12) !important;
        }

        body.dashboard-dark .sc-comp-icon {
            background: rgba(37, 99, 235, 0.2);
            color: #60a5fa;
        }
    </style>
@endpush

@section('content')
    @php
        $items = collect($components->items() ?? $components);
        $totalCount = method_exists($components, 'total') ? $components->total() : $items->count();
        $earningCount = $items->where('type', 'earning')->count();
        $deductionCount = $items->where('type', 'deduction')->count();
        $employerCount = $items->where('type', 'employer_contribution')->count();
    @endphp

    <div class="container-fluid sc-wrap py-2">

        {{-- Executive Hero Banner --}}
        <div class="sc-hero">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative" style="z-index: 1;">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="sc-hero-pill">
                            <i class="fa-solid fa-cubes"></i>
                            Payroll Building Blocks
                        </span>
                        <span class="sc-hero-pill">
                            <i class="fa-solid fa-shield-halved text-info"></i>
                            {{ $totalCount }} Configured Components
                        </span>
                    </div>

                    <h3 class="mb-1 fw-bold text-white">Salary Components</h3>
                    <p class="mb-0" style="color: rgba(226, 232, 240, 0.85); font-size: 13.5px;">
                        Define earnings, employee deductions, employer contributions, and statutory applicability rules
                    </p>
                </div>

                <div>
                    <a href="{{ route('salary-components-list.create') }}"
                        class="btn btn-light fw-bold px-4 py-2 rounded-3 shadow-sm text-primary">
                        <i class="fa-solid fa-plus me-1"></i> Add Component
                    </a>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- 4-Card KPI Grid --}}
        <div class="sc-kpi-grid">
            <div class="sc-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Total Components</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 22px;">{{ $totalCount }}</div>
                </div>
                <span class="sc-kpi-icon bg-primary-subtle text-primary">
                    <i class="fa-solid fa-layer-group"></i>
                </span>
            </div>

            <div class="sc-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Earnings</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 22px;">{{ $earningCount }}</div>
                </div>
                <span class="sc-kpi-icon bg-success-subtle text-success">
                    <i class="fa-solid fa-arrow-trend-up"></i>
                </span>
            </div>

            <div class="sc-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Deductions</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 22px;">{{ $deductionCount }}</div>
                </div>
                <span class="sc-kpi-icon bg-danger-subtle text-danger">
                    <i class="fa-solid fa-arrow-trend-down"></i>
                </span>
            </div>

            <div class="sc-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Employer Contrib.</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 22px;">{{ $employerCount }}</div>
                </div>
                <span class="sc-kpi-icon bg-info-subtle text-info">
                    <i class="fa-solid fa-building-shield"></i>
                </span>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="sc-card">
            <div class="sc-toolbar">
                <div class="sc-type-pills" id="scTypePills">
                    <button type="button" class="sc-type-pill active" data-type="all">All</button>
                    <button type="button" class="sc-type-pill" data-type="earning">Earning</button>
                    <button type="button" class="sc-type-pill" data-type="deduction">Deduction</button>
                    <button type="button" class="sc-type-pill" data-type="employer_contribution">Employer</button>
                </div>

                <div class="sc-search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="scSearch" class="form-control sc-search-input"
                        placeholder="Search component or rule...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0 sc-table">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>Component Name</th>
                            <th class="text-center">Type</th>
                            <th class="text-center">Calculation</th>
                            <th class="text-center">Order</th>
                            <th class="text-center">Taxable</th>
                            <th class="text-center">PF</th>
                            <th class="text-center">ESI</th>
                            <th class="text-center">Status</th>
                            <th width="130" class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($components as $key => $component)
                            @php
                                $cType = $component->type ?? 'earning';
                            @endphp
                            <tr class="sc-row"
                                data-type="{{ $cType }}"
                                data-search="{{ strtolower($component->component_name . ' ' . $cType . ' ' . $component->calculation_type) }}">
                                <td class="text-muted fw-semibold">
                                    {{ method_exists($components, 'firstItem') ? $components->firstItem() + $key : $key + 1 }}
                                </td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="sc-comp-icon">
                                            <i class="fa-solid {{ $cType === 'earning' ? 'fa-indian-rupee-sign' : ($cType === 'deduction' ? 'fa-minus' : 'fa-building') }}"></i>
                                        </span>
                                        <span class="fw-semibold text-dark">{{ $component->component_name }}</span>
                                    </div>
                                </td>

                                <td class="text-center">
                                    @if ($cType === 'earning')
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1 fw-semibold">
                                            Earning
                                        </span>
                                    @elseif ($cType === 'deduction')
                                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-1 fw-semibold">
                                            Deduction
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1 fw-semibold">
                                            Employer
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-light text-dark border rounded-pill px-3 py-1 fw-medium">
                                        {{ ucfirst($component->calculation_type) }}
                                    </span>
                                </td>

                                <td class="text-center fw-semibold text-muted">
                                    {{ $component->display_order ?? 1 }}
                                </td>

                                <td class="text-center">
                                    <span class="badge rounded-pill {{ $component->is_taxable ? 'bg-info-subtle text-info' : 'bg-secondary-subtle text-secondary' }} px-2 py-1">
                                        {{ $component->is_taxable ? 'Yes' : 'No' }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <span class="badge rounded-pill {{ $component->is_pf_applicable ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary' }} px-2 py-1">
                                        {{ $component->is_pf_applicable ? 'Yes' : 'No' }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <span class="badge rounded-pill {{ $component->is_esi_applicable ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary' }} px-2 py-1">
                                        {{ $component->is_esi_applicable ? 'Yes' : 'No' }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if ($component->active)
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1 fw-semibold">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-1 fw-semibold">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <a href="{{ route('salary-components-list.edit', $component->id) }}"
                                            class="btn btn-outline-primary btn-sm rounded-3" title="Edit Component">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('salary-components-list.destroy', $component->id) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Delete this component?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm rounded-3" title="Delete Component">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-cubes fs-2 mb-2 d-block opacity-50"></i>
                                    No Salary Components Found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($components instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="sc-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="text-muted" style="font-size: 12.5px;">
                        Showing <strong>{{ $components->firstItem() ?? 0 }}</strong> to
                        <strong>{{ $components->lastItem() ?? 0 }}</strong> of
                        <strong>{{ $components->total() }}</strong> components
                    </div>
                    <div>
                        {{ $components->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            let activeType = 'all';
            const searchInput = document.getElementById('scSearch');
            const pills = document.querySelectorAll('#scTypePills .sc-type-pill');
            const rows = document.querySelectorAll('.sc-row');

            function filterComponents() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                rows.forEach(row => {
                    const matchType = activeType === 'all' || row.dataset.type === activeType;
                    const matchSearch = !q || (row.dataset.search || '').includes(q);
                    row.style.display = (matchType && matchSearch) ? '' : 'none';
                });
            }

            pills.forEach(pill => {
                pill.addEventListener('click', function () {
                    pills.forEach(p => p.classList.remove('active'));
                    this.classList.add('active');
                    activeType = this.dataset.type || 'all';
                    filterComponents();
                });
            });

            searchInput?.addEventListener('input', filterComponents);
        })();
    </script>
@endpush
