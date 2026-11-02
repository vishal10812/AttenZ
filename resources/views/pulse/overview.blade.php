@extends('layouts.app')

@section('title', 'UNIView - Monitoring & Activity Overview')

@section('content')
<div class="container-fluid py-2">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-eye text-primary me-2"></i>UNIView Endpoint Monitoring</h3>
            <p class="text-muted mb-0">Admin review panel for screenshots, browser searches, and application usage logs.</p>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <a href="{{ route('uniview.user-mappings') }}" class="btn btn-outline-primary btn-sm px-3 position-relative">
                <i class="fa-solid fa-users-gear me-1"></i> User Mappings
                @if(($unmappedCount ?? 0) > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark border">
                        {{ $unmappedCount }}
                    </span>
                @endif
            </a>
            <a href="{{ route('uniview.screenshots') }}" class="btn btn-primary btn-sm px-3">
                <i class="fa-solid fa-desktop me-1"></i> View Screenshots
            </a>
            <a href="{{ route('uniview.browser-activity') }}" class="btn btn-outline-primary btn-sm px-3">
                <i class="fa-solid fa-globe me-1"></i> Browser Logs
            </a>
            <a href="{{ route('uniview.app-activity') }}" class="btn btn-outline-primary btn-sm px-3">
                <i class="fa-solid fa-window-restore me-1"></i> App Logs
            </a>
            <a href="{{ route('uniview.livestream') }}" class="btn btn-outline-danger btn-sm px-3">
                <i class="fa-solid fa-video me-1"></i> Live Stream
            </a>
        </div>
    </div>

    {{-- Filters Card --}}
    <div class="card shadow-sm border-0 mb-4 bg-white">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('uniview.overview') }}" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Filter by User / Employee</label>
                    <select name="user" class="form-select form-select-sm">
                        <option value="">-- All Users --</option>
                        @foreach($trackedUsers as $u)
                            @php
                                $map = $userMappings[$u] ?? null;
                                $display = $map && $map->user ? "{$map->user->name} ({$u})" : $u;
                            @endphp
                            <option value="{{ $u }}" {{ request('user') == $u ? 'selected' : '' }}>{{ $display }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">From Date</label>
                    <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">To Date</label>
                    <input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}">
                </div>

                <div class="col-md-3 d-flex gap-2 align-items-end mt-auto">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="fa-solid fa-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('uniview.overview') }}" class="btn btn-light btn-sm border px-3">
                        <i class="fa-solid fa-rotate-left me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Stats Row --}}
    <div class="row g-3 mb-4">
        {{-- Screenshots Stat --}}
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100 bg-white">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary me-3">
                        <i class="fa-solid fa-camera fa-2x"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-semibold">Total Screenshots</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ number_format($totalScreenshots) }}</h4>
                        <span class="badge bg-primary-subtle text-primary mt-1">+{{ $todayScreenshots }} today</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Browser Searches Stat --}}
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100 bg-white">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success me-3">
                        <i class="fa-solid fa-magnifying-glass fa-2x"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-semibold">Browser & Search Logs</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ number_format($totalBrowserLogs) }}</h4>
                        <span class="badge bg-success-subtle text-success mt-1">+{{ $todayBrowserLogs }} today</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Application Logs Stat --}}
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100 bg-white">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-3 p-3 bg-info bg-opacity-10 text-info me-3">
                        <i class="fa-solid fa-laptop-code fa-2x"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-semibold">Application Sessions</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ number_format($totalAppLogs) }}</h4>
                        <span class="badge bg-info-subtle text-info mt-1">+{{ $todayAppLogs }} today</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tracked Users Stat --}}
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100 bg-white">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-3 p-3 bg-warning bg-opacity-10 text-warning me-3">
                        <i class="fa-solid fa-users fa-2x"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-semibold">Tracked Endpoints</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ $trackedUsers->count() }}</h4>
                        <div class="mt-1 d-flex gap-1 flex-wrap">
                            <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $mappedCount ?? 0 }} Mapped</span>
                            @if(($unmappedCount ?? 0) > 0)
                                <a href="{{ route('uniview.user-mappings') }}" class="badge bg-warning-subtle text-warning border border-warning-subtle text-decoration-none">
                                    {{ $unmappedCount }} Unmapped
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Top Apps & Searches Row --}}
    <div class="row g-3 mb-4">
        {{-- Top Applications --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-chart-pie text-info me-2"></i>Top Applications Used</h6>
                    <a href="{{ route('uniview.app-activity') }}" class="btn btn-link btn-sm text-decoration-none">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Application</th>
                                    <th class="text-center">Sessions</th>
                                    <th class="text-end">Total Duration</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topApps as $app)
                                    <tr>
                                        <td>
                                            <i class="fa-solid fa-cube text-primary me-2"></i>
                                            <span class="fw-semibold">{{ $app->app_name }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-light text-dark border">{{ $app->count }}</span>
                                        </td>
                                        <td class="text-end text-muted">
                                            @php
                                                $mins = floor($app->total_seconds / 60);
                                                $secs = $app->total_seconds % 60;
                                            @endphp
                                            {{ $mins }}m {{ $secs }}s
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">No application activity recorded yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Top Search Queries --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-magnifying-glass text-success me-2"></i>Top Search Queries</h6>
                    <a href="{{ route('uniview.browser-activity') }}" class="btn btn-link btn-sm text-decoration-none">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Search Query</th>
                                    <th>Engine</th>
                                    <th class="text-end">Count</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topSearches as $search)
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary-subtle text-primary me-1"><i class="fa-solid fa-search"></i></span>
                                            <span class="fw-semibold">{{ $search->search_query }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-secondary border">{{ $search->search_engine ?? 'Web' }}</span>
                                        </td>
                                        <td class="text-end fw-bold text-dark">{{ $search->count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">No search activity recorded yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Screenshots Preview Grid --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0"><i class="fa-solid fa-camera text-primary me-2"></i>Recent Screenshots Preview</h6>
            <a href="{{ route('uniview.screenshots') }}" class="btn btn-primary btn-sm">Full Gallery</a>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @forelse($recentScreenshots as $ss)
                    <div class="col-md-3 col-sm-6">
                        <div class="card h-100 border shadow-sm rounded-3 overflow-hidden">
                            <a href="{{ route('uniview.screenshot.file', $ss->id) }}" target="_blank">
                                <img src="{{ route('uniview.screenshot.file', $ss->id) }}" class="card-img-top bg-dark object-fit-cover" style="height: 140px;" alt="Screenshot">
                            </a>
                            <div class="card-body p-2">
                                @php
                                    $map = $userMappings[$ss->asset_user_id] ?? null;
                                    $emp = $ss->user ?? $map?->user;
                                @endphp
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    @if($emp)
                                        <span class="badge bg-primary-subtle text-primary small text-truncate" style="max-width: 140px;" title="{{ $emp->name }} ({{ $ss->asset_user_id }})">
                                            <i class="fa-solid fa-user me-1"></i>{{ $emp->name }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-dark small text-truncate" style="max-width: 140px;" title="{{ $ss->asset_user_id ?? 'Unknown' }}">
                                            <i class="fa-brands fa-windows me-1"></i>{{ $ss->asset_user_id ?? 'Unknown' }}
                                        </span>
                                    @endif
                                    <small class="text-muted" style="font-size: 0.75rem;">{{ $ss->created_on ? \Carbon\Carbon::parse($ss->created_on)->diffForHumans() : '' }}</small>
                                </div>
                                <div class="small text-muted text-truncate" title="{{ $ss->created_on }}">
                                    <i class="fa-regular fa-clock me-1"></i>{{ $ss->created_on }}
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-5">
                        <i class="fa-solid fa-image fa-3x mb-3 text-secondary opacity-50"></i>
                        <p class="mb-0">No screenshots recorded yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
