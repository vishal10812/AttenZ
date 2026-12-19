@extends('layouts.app')

@section('title', 'Holiday Calendar')

@push('styles')
    <style>
        .hol-wrap {
            max-width: 1480px;
            margin: 0 auto;
        }

        /* Hero Banner */
        .hol-hero {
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

        .hol-hero::before {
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

        .hol-hero-pill {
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

        /* KPI Cards */
        .hol-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        @media (max-width: 991.98px) {
            .hol-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            .hol-kpi-grid {
                grid-template-columns: 1fr;
            }
        }

        .hol-kpi-card {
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

        .hol-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
        }

        .hol-kpi-icon {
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
        .hol-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .hol-toolbar {
            padding: 16px 20px;
            border-bottom: 1px solid #eef2f6;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .hol-type-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .hol-type-pill {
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

        .hol-type-pill:hover {
            border-color: #2563eb;
            color: #2563eb;
        }

        .hol-type-pill.active {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border-color: #2563eb;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        .hol-search-wrap {
            position: relative;
            width: 240px;
            max-width: 100%;
        }

        .hol-search-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .hol-search-input {
            padding-left: 34px !important;
            height: 36px;
            border-radius: 10px !important;
            font-size: 13px;
            border: 1px solid #cbd5e1;
        }

        .hol-year-select {
            height: 36px;
            border-radius: 10px !important;
            font-size: 13px;
            border: 1px solid #cbd5e1;
            min-width: 115px;
        }

        .hol-table thead th {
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

        .hol-table tbody td {
            padding: 13px 16px;
            font-size: 13.5px;
            vertical-align: middle;
            border-color: #f1f5f9;
            color: #1e293b;
        }

        .hol-table tbody tr:hover {
            background-color: #f8fbff;
        }

        /* Calendar Date Tile */
        .hol-cal-tile {
            width: 44px;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #dbeafe;
            background: #ffffff;
            text-align: center;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.08);
        }

        .hol-cal-month {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 2px 0;
            line-height: 1.2;
        }

        .hol-cal-day {
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            padding: 3px 0;
            line-height: 1.1;
        }

        /* Dark Theme Support */
        body.dashboard-dark .hol-card,
        body.dashboard-dark .hol-kpi-card {
            background: #111c33 !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .hol-toolbar {
            background: #0d1629 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .hol-type-pill {
            background: #0b1324;
            border-color: rgba(148, 163, 184, 0.25);
            color: #cbd5e1;
        }

        body.dashboard-dark .hol-type-pill.active {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border-color: #3b82f6;
            color: #ffffff;
        }

        body.dashboard-dark .hol-table thead th {
            background: #0b1324 !important;
            color: #94a3b8 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .hol-table tbody td {
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.12) !important;
        }

        body.dashboard-dark .hol-cal-tile {
            background: #0b1324;
            border-color: rgba(59, 130, 246, 0.35);
        }

        body.dashboard-dark .hol-cal-day {
            color: #f1f5f9;
        }
    </style>
@endpush

@section('content')
    @php
        $isAdmin = Auth::user()->hasRole('admin');
        $nationalCount = $holidays->where('holiday_type', 'National')->count();
        $stateCount = $holidays->where('holiday_type', 'State')->count();
        $othersCount = $holidays->where('holiday_type', 'Others')->count();
        $yearsList = $holidays->pluck('holiday_year')->filter()->unique()->sortDesc()->values();

        $today = \Carbon\Carbon::today();
        $nextHoliday = $holidays
            ->filter(fn ($h) => \Carbon\Carbon::parse($h->holiday_date)->startOfDay()->gte($today))
            ->sortBy('holiday_date')
            ->first();
    @endphp

    <div class="container-fluid hol-wrap py-2">

        {{-- Executive Hero Banner --}}
        <div class="hol-hero">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative" style="z-index: 1;">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="hol-hero-pill">
                            <i class="fa-solid fa-calendar-days"></i>
                            Company Holiday Calendar
                        </span>
                        @if ($nextHoliday)
                            @php
                                $nextDate = \Carbon\Carbon::parse($nextHoliday->holiday_date)->startOfDay();
                                $daysLeft = $today->diffInDays($nextDate);
                            @endphp
                            <span class="hol-hero-pill">
                                <i class="fa-regular fa-clock text-info"></i>
                                Next: {{ $nextHoliday->description }} · {{ $nextDate->format('d M Y') }}
                                ({{ $daysLeft === 0 ? 'Today' : $daysLeft . 'd left' }})
                            </span>
                        @endif
                    </div>

                    <h3 class="mb-1 fw-bold text-white">Holiday Calendar</h3>
                    <p class="mb-0" style="color: rgba(226, 232, 240, 0.85); font-size: 13.5px;">
                        Track National, State, and Other scheduled holidays across the organization
                    </p>
                </div>

                @if ($isAdmin)
                    <div>
                        <a href="{{ route('holidays.create') }}"
                            class="btn btn-light fw-bold px-4 py-2 rounded-3 shadow-sm text-primary">
                            <i class="fa-solid fa-plus me-1"></i> Add Holiday
                        </a>
                    </div>
                @endif
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- 4-Card KPI Grid --}}
        <div class="hol-kpi-grid">
            <div class="hol-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Total Holidays</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 22px;">{{ $holidays->count() }}</div>
                </div>
                <span class="hol-kpi-icon bg-primary-subtle text-primary">
                    <i class="fa-solid fa-calendar-check"></i>
                </span>
            </div>

            <div class="hol-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">National</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 22px;">{{ $nationalCount }}</div>
                </div>
                <span class="hol-kpi-icon bg-success-subtle text-success">
                    <i class="fa-solid fa-flag"></i>
                </span>
            </div>

            <div class="hol-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">State</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 22px;">{{ $stateCount }}</div>
                </div>
                <span class="hol-kpi-icon bg-warning-subtle text-warning">
                    <i class="fa-solid fa-map-location-dot"></i>
                </span>
            </div>

            <div class="hol-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Others</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 22px;">{{ $othersCount }}</div>
                </div>
                <span class="hol-kpi-icon bg-info-subtle text-info">
                    <i class="fa-solid fa-star"></i>
                </span>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="hol-card">
            <div class="hol-toolbar">
                <div class="hol-type-pills" id="holTypePills">
                    <button type="button" class="hol-type-pill active" data-type="all">All</button>
                    <button type="button" class="hol-type-pill" data-type="National">National</button>
                    <button type="button" class="hol-type-pill" data-type="State">State</button>
                    <button type="button" class="hol-type-pill" data-type="Others">Others</button>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <select id="holYearFilter" class="form-select hol-year-select">
                        <option value="all">All Years</option>
                        @foreach ($yearsList as $yr)
                            <option value="{{ $yr }}">{{ $yr }}</option>
                        @endforeach
                    </select>

                    <div class="hol-search-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="holSearch" class="form-control hol-search-input"
                            placeholder="Search holiday or day...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0 hol-table">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>Date</th>
                            <th>Day</th>
                            <th>Holiday Name</th>
                            <th class="text-center">Year</th>
                            <th class="text-center">Type</th>
                            <th class="text-center">Timeline</th>
                            @if ($isAdmin)
                                <th width="130" class="text-center">Action</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($holidays as $key => $holiday)
                            @php
                                $dateObj = \Carbon\Carbon::parse($holiday->holiday_date)->startOfDay();
                                $hType = $holiday->holiday_type;
                                $isUpcoming = $dateObj->gte($today);
                            @endphp
                            <tr class="hol-row"
                                data-type="{{ $hType }}"
                                data-year="{{ $holiday->holiday_year }}"
                                data-search="{{ strtolower($holiday->holiday_year . ' ' . $holiday->description . ' ' . $hType . ' ' . $dateObj->format('d M Y l')) }}">
                                <td class="text-muted fw-semibold">{{ $key + 1 }}</td>

                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="hol-cal-tile">
                                            <div class="hol-cal-month">{{ $dateObj->format('M') }}</div>
                                            <div class="hol-cal-day">{{ $dateObj->format('d') }}</div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $dateObj->format('d M Y') }}</div>
                                            <div class="text-muted" style="font-size: 11.5px;">{{ $dateObj->format('F') }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 fw-medium">
                                        {{ $dateObj->format('l') }}
                                    </span>
                                </td>

                                <td class="fw-semibold text-dark">{{ $holiday->description }}</td>

                                <td class="text-center">
                                    <span class="badge bg-light text-dark border rounded-pill px-3 py-1 fw-semibold">
                                        {{ $holiday->holiday_year }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if ($hType === 'National')
                                        <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1 fw-semibold">
                                            National
                                        </span>
                                    @elseif ($hType === 'State')
                                        <span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-1 fw-semibold">
                                            State
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-info-subtle text-info px-3 py-1 fw-semibold">
                                            {{ $hType }}
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if ($dateObj->equalTo($today))
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1 fw-semibold">
                                            Today
                                        </span>
                                    @elseif ($isUpcoming)
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1 fw-semibold">
                                            Upcoming
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary px-3 py-1 fw-semibold">
                                            Completed
                                        </span>
                                    @endif
                                </td>

                                @if ($isAdmin)
                                    <td class="text-center">
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <a href="{{ route('holidays.edit', $holiday->id) }}"
                                                class="btn btn-outline-primary btn-sm rounded-3" title="Edit Holiday">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>

                                            <form action="{{ route('holidays.destroy', $holiday->id) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this holiday?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-outline-danger btn-sm rounded-3" title="Delete Holiday">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isAdmin ? 8 : 7 }}" class="text-center py-5 text-muted">
                                    <i class="fa-regular fa-calendar-xmark fs-2 mb-2 d-block opacity-50"></i>
                                    No holidays found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            let activeType = 'all';
            const searchInput = document.getElementById('holSearch');
            const yearSelect = document.getElementById('holYearFilter');
            const pills = document.querySelectorAll('#holTypePills .hol-type-pill');
            const rows = document.querySelectorAll('.hol-row');

            function filterHolidays() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                const yr = yearSelect?.value || 'all';

                rows.forEach(row => {
                    const matchType = activeType === 'all' || row.dataset.type === activeType;
                    const matchYear = yr === 'all' || row.dataset.year === yr;
                    const matchSearch = !q || (row.dataset.search || '').includes(q);
                    row.style.display = (matchType && matchYear && matchSearch) ? '' : 'none';
                });
            }

            pills.forEach(pill => {
                pill.addEventListener('click', function () {
                    pills.forEach(p => p.classList.remove('active'));
                    this.classList.add('active');
                    activeType = this.dataset.type || 'all';
                    filterHolidays();
                });
            });

            searchInput?.addEventListener('input', filterHolidays);
            yearSelect?.addEventListener('change', filterHolidays);
        })();
    </script>
@endpush
