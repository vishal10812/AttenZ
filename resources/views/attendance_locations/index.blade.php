@extends('layouts.app')

@section('title', 'Attendance Locations')

@push('styles')
    <style>
        .attloc-wrap {
            max-width: 1480px;
            margin: 0 auto;
        }

        /* Executive Hero Banner */
        .attloc-hero {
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

        .attloc-hero::before {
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

        .attloc-hero-pill {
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
        .attloc-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        @media (max-width: 991.98px) {
            .attloc-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            .attloc-kpi-grid {
                grid-template-columns: 1fr;
            }
        }

        .attloc-kpi-card {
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

        .attloc-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
        }

        .attloc-kpi-icon {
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
        .attloc-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .attloc-toolbar {
            padding: 14px 20px;
            border-bottom: 1px solid #eef2f6;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .attloc-filter-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: nowrap;
        }

        @media (max-width: 767.98px) {
            .attloc-filter-right {
                flex-wrap: wrap;
                width: 100%;
            }
        }

        .attloc-type-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .attloc-type-pill {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 999px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .attloc-type-pill:hover {
            border-color: #2563eb;
            color: #2563eb;
        }

        .attloc-type-pill.active {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border-color: #2563eb;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        .attloc-search-wrap {
            position: relative;
            width: 240px;
            flex-shrink: 0;
        }

        .attloc-search-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
            pointer-events: none;
        }

        .attloc-search-input {
            padding-left: 34px !important;
            height: 38px;
            width: 100%;
            border-radius: 10px !important;
            font-size: 13px;
            border: 1px solid #cbd5e1;
        }

        .attloc-status-select {
            height: 38px;
            width: 145px !important;
            flex-shrink: 0;
            border-radius: 10px !important;
            font-size: 13px;
            border: 1px solid #cbd5e1;
        }

        .attloc-table thead th {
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

        .attloc-table tbody td {
            padding: 13px 16px;
            font-size: 13.5px;
            vertical-align: middle;
            border-color: #f1f5f9;
            color: #1e293b;
        }

        .attloc-table tbody tr:hover {
            background-color: #f8fbff;
        }

        .attloc-loc-tile {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: #eff6ff;
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .attloc-loc-tile.is-home {
            background: #ecfeff;
            color: #0891b2;
        }

        .attloc-footer {
            padding: 12px 18px;
            background: #ffffff;
            border-top: 1px solid #eef2f6;
        }

        /* Dark Theme Support */
        body.dashboard-dark .attloc-card,
        body.dashboard-dark .attloc-kpi-card {
            background: #111c33 !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
            color: #e2e8f0 !important;
        }

        body.dashboard-dark .attloc-toolbar,
        body.dashboard-dark .attloc-footer {
            background: #0d1629 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .attloc-type-pill {
            background: #0b1324;
            border-color: rgba(148, 163, 184, 0.25);
            color: #cbd5e1;
        }

        body.dashboard-dark .attloc-type-pill.active {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border-color: #3b82f6;
            color: #ffffff;
        }

        body.dashboard-dark .attloc-table thead th {
            background: #0b1324 !important;
            color: #94a3b8 !important;
            border-color: rgba(148, 163, 184, 0.16) !important;
        }

        body.dashboard-dark .attloc-table tbody td {
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.12) !important;
        }

        body.dashboard-dark .attloc-loc-tile {
            background: rgba(37, 99, 235, 0.2);
            color: #60a5fa;
        }

        body.dashboard-dark .attloc-loc-tile.is-home {
            background: rgba(6, 182, 212, 0.18);
            color: #22d3ee;
        }
    </style>
@endpush

@section('content')
    @php
        $locItems = collect($locations->items() ?? $locations);
        $totalLocations = $totalLocations ?? (method_exists($locations, 'total') ? $locations->total() : $locItems->count());
        $activeCount = $activeCount ?? $locItems->where('is_active', 1)->count();
        $officeCount = $officeCount ?? $locItems->where('type', 'office')->count();
        $homeCount = $homeCount ?? $locItems->where('type', 'home')->count();
        $currentType = request('type', 'all');
        $currentStatus = request('status', 'all');
        $currentSearch = request('search', '');
    @endphp

    <div class="container-fluid attloc-wrap py-2">

        {{-- Executive Hero Banner --}}
        <div class="attloc-hero">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative" style="z-index: 1;">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="attloc-hero-pill">
                            <i class="fa-solid fa-location-dot"></i>
                            Geofence &amp; Location Management
                        </span>
                        <span class="attloc-hero-pill">
                            <i class="fa-solid fa-circle-check text-info"></i>
                            {{ $activeCount }} Active on Page
                        </span>
                    </div>

                    <h3 class="mb-1 fw-bold text-white">Attendance Locations</h3>
                    <p class="mb-0" style="color: rgba(226, 232, 240, 0.85); font-size: 13.5px;">
                        Configure office &amp; home geofence coordinates, radius limits, and assign employees
                    </p>
                </div>

                <div>
                    <a href="{{ route('attendance-locations.create') }}"
                        class="btn btn-light fw-bold px-4 py-2 rounded-3 shadow-sm text-primary">
                        <i class="fa-solid fa-plus me-1"></i> Add Location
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

        {{-- 4-Card KPI Grid --}}
        <div class="attloc-kpi-grid">
            <div class="attloc-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Total Locations</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 22px;">{{ $totalLocations }}</div>
                </div>
                <span class="attloc-kpi-icon bg-primary-subtle text-primary">
                    <i class="fa-solid fa-map-pin"></i>
                </span>
            </div>

            <div class="attloc-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Active Locations</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 22px;">{{ $activeCount }}</div>
                </div>
                <span class="attloc-kpi-icon bg-success-subtle text-success">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
            </div>

            <div class="attloc-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Office</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 22px;">{{ $officeCount }}</div>
                </div>
                <span class="attloc-kpi-icon bg-warning-subtle text-warning">
                    <i class="fa-solid fa-building"></i>
                </span>
            </div>

            <div class="attloc-kpi-card">
                <div>
                    <div class="text-muted" style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Home</div>
                    <div class="fw-bold text-dark mt-1" style="font-size: 22px;">{{ $homeCount }}</div>
                </div>
                <span class="attloc-kpi-icon bg-info-subtle text-info">
                    <i class="fa-solid fa-house"></i>
                </span>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="attloc-card">
            <form method="GET" action="{{ route('attendance-locations.index') }}" id="attlocFilterForm" class="attloc-toolbar">
                <input type="hidden" name="type" id="attlocTypeInput" value="{{ $currentType }}">

                <div class="attloc-type-pills" id="attlocTypePills">
                    <button type="button" class="attloc-type-pill {{ $currentType === 'all' ? 'active' : '' }}" data-type="all">All</button>
                    <button type="button" class="attloc-type-pill {{ $currentType === 'office' ? 'active' : '' }}" data-type="office">Office</button>
                    <button type="button" class="attloc-type-pill {{ $currentType === 'home' ? 'active' : '' }}" data-type="home">Home</button>
                </div>

                <div class="attloc-filter-right">
                    <select name="status" id="attlocStatusFilter" class="form-select attloc-status-select">
                        <option value="all" {{ $currentStatus === 'all' ? 'selected' : '' }}>All Status</option>
                        <option value="active" {{ $currentStatus === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $currentStatus === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>

                    <div class="attloc-search-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" name="search" id="attlocSearch"
                            class="form-control attloc-search-input"
                            value="{{ $currentSearch }}"
                            placeholder="Search location & press Enter...">
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm fw-semibold px-3 rounded-3" style="height: 38px;">
                        Search
                    </button>

                    @if (request()->filled('search') || ($currentType !== 'all') || ($currentStatus !== 'all'))
                        <a href="{{ route('attendance-locations.index') }}"
                            class="btn btn-light border btn-sm fw-semibold px-3 rounded-3 d-inline-flex align-items-center"
                            style="height: 38px;">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover mb-0 attloc-table">
                    <thead>
                        <tr>
                            <th>Location</th>
                            <th class="text-center">Type</th>
                            <th>Coordinates</th>
                            <th class="text-center">Radius</th>
                            <th class="text-center">Status</th>
                            <th width="170" class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($locations as $location)
                            @php
                                $locType = strtolower($location->type ?? 'office');
                                $locStatus = $location->is_active ? 'active' : 'inactive';
                            @endphp
                            <tr class="attloc-row"
                                data-type="{{ $locType }}"
                                data-status="{{ $locStatus }}"
                                data-search="{{ strtolower($location->location_name . ' ' . $locType . ' ' . $locStatus) }}">
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="attloc-loc-tile {{ $locType === 'home' ? 'is-home' : '' }}">
                                            <i class="fa-solid {{ $locType === 'home' ? 'fa-house' : 'fa-building' }}"></i>
                                        </span>
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $location->location_name }}</div>
                                            <div class="text-muted" style="font-size: 11.5px;">ID #{{ $location->id }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-center">
                                    @if ($locType === 'home')
                                        <span class="badge rounded-pill bg-info-subtle text-info px-3 py-1 fw-semibold">
                                            Home
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-1 fw-semibold">
                                            Office
                                        </span>
                                    @endif
                                </td>

                                <td class="text-muted" style="font-size: 12.5px;">
                                    <i class="fa-solid fa-crosshairs text-primary me-1 opacity-75"></i>
                                    {{ $location->latitude ?? '-' }}, {{ $location->longitude ?? '-' }}
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-light text-dark border rounded-pill px-3 py-1 fw-semibold">
                                        {{ $location->radius }} m
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if ($location->is_active)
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
                                        <a href="{{ route('user-attendance-locations.index', ['attendance_location_id' => $location->id]) }}"
                                            class="btn btn-outline-info btn-sm rounded-3" title="Assign Users">
                                            <i class="fa-solid fa-users"></i>
                                        </a>

                                        <a href="{{ route('attendance-locations.edit', $location->id) }}"
                                            class="btn btn-outline-primary btn-sm rounded-3" title="Edit Location">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('attendance-locations.destroy', $location->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm rounded-3"
                                                onclick="return confirm('Delete this location?')" title="Delete Location">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-map-location-dot fs-2 mb-2 d-block opacity-50"></i>
                                    No attendance locations found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($locations instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="attloc-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="text-muted" style="font-size: 12.5px;">
                        Showing <strong>{{ $locations->firstItem() ?? 0 }}</strong> to
                        <strong>{{ $locations->lastItem() ?? 0 }}</strong> of
                        <strong>{{ $locations->total() }}</strong> locations
                    </div>
                    <div>
                        {{ $locations->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const form = document.getElementById('attlocFilterForm');
            const typeInput = document.getElementById('attlocTypeInput');
            const statusSelect = document.getElementById('attlocStatusFilter');
            const pills = document.querySelectorAll('#attlocTypePills .attloc-type-pill');

            pills.forEach(pill => {
                pill.addEventListener('click', function () {
                    if (typeInput) typeInput.value = this.dataset.type || 'all';
                    form?.submit();
                });
            });

            statusSelect?.addEventListener('change', function () {
                form?.submit();
            });
        })();
    </script>
@endpush
