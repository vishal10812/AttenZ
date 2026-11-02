@extends('layouts.app')

@section('title', 'UNIView - Application & Software Activity')

@php
if (!function_exists('formatDurationHuman')) {
    function formatDurationHuman($seconds) {
        $seconds = (int)$seconds;
        if ($seconds <= 0) return '0s';
        $h = floor($seconds / 3600);
        $m = floor(($seconds % 3600) / 60);
        $s = $seconds % 60;
        $out = [];
        if ($h > 0) $out[] = "{$h}h";
        if ($m > 0) $out[] = "{$m}m";
        if ($s > 0 || empty($out)) $out[] = "{$s}s";
        return implode(' ', $out);
    }
}
@endphp

@section('content')
<div class="container-fluid py-3">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="fa-solid fa-layer-group text-primary me-2"></i>Application & Software Activity
            </h4>
            <p class="text-muted small mb-0">
                Track all opened applications, clubbed time usage, idle periods, and window-level detailed analytics.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('uniview.user-mappings') }}" class="btn btn-outline-primary btn-sm">
                <i class="fa-solid fa-users-gear me-1"></i> User Mappings
            </a>
            <a href="{{ route('uniview.overview') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Overview
            </a>
            <a href="{{ route('uniview.livestream') }}" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-video me-1"></i> Live Screen View
            </a>
        </div>
    </div>

    {{-- Metric Summary Cards --}}
    <div class="row g-3 mb-4">
        {{-- Card 1: Total Tracked Time --}}
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="rounded-3 p-3 bg-primary-subtle text-primary me-3 fs-4">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Total Monitored Time</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ formatDurationHuman($totalSecondsAll) }}</h4>
                        <small class="text-muted">Across all software & idle time</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 2: Active Working Time --}}
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="rounded-3 p-3 bg-success-subtle text-success me-3 fs-4">
                        <i class="fa-solid fa-laptop-code"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Active Work Time</span>
                        <h4 class="fw-bold mb-0 text-success">{{ formatDurationHuman($activeSecondsTotal) }}</h4>
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0">
                            {{ $activeRatio }}% Active
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 3: Idle Time (> 5 mins) --}}
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="rounded-3 p-3 bg-warning-subtle text-warning me-3 fs-4">
                        <i class="fa-solid fa-moon"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Idle / Away Time</span>
                        <h4 class="fw-bold mb-0 text-warning">{{ formatDurationHuman($idleSecondsTotal) }}</h4>
                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2 py-0">
                            Inactive &gt; 5 mins
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 4: Distinct Applications --}}
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="rounded-3 p-3 bg-info-subtle text-info me-3 fs-4">
                        <i class="fa-solid fa-cubes"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Software Tracked</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ $clubbedApps->count() }} Apps</h4>
                        <small class="text-muted">Unique applications used</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="card shadow-sm border-0 mb-4 bg-white rounded-3">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('uniview.app-activity') }}" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">User / Employee</label>
                    <select name="user" class="form-select form-select-sm">
                        <option value="">-- All Users --</option>
                        @foreach($users as $u)
                            @php
                                $map = $userMappings[$u] ?? null;
                                $display = $map && $map->user ? "{$map->user->name} ({$u})" : $u;
                            @endphp
                            <option value="{{ $u }}" {{ request('user') == $u ? 'selected' : '' }}>{{ $display }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Application Name</label>
                    <input type="text" name="app" class="form-control form-control-sm" placeholder="Search app, e.g. Chrome, VS Code, Idle..." value="{{ request('app') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">From Date</label>
                    <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">To Date</label>
                    <input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}">
                </div>

                <div class="col-md-2 d-flex gap-1 align-items-end mt-auto">
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="fa-solid fa-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('uniview.app-activity') }}" class="btn btn-light btn-sm border" title="Reset Filters">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Navigation Tabs: Clubbed Applications vs Raw Session Logs --}}
    <ul class="nav nav-pills mb-3 gap-2" id="activityTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active px-3 py-2 fw-semibold rounded-pill" id="clubbed-tab" data-bs-toggle="pill" data-bs-target="#clubbed-pane" type="button" role="tab" aria-controls="clubbed-pane" aria-selected="true">
                <i class="fa-solid fa-chart-pie me-1"></i> Clubbed Applications ({{ $clubbedApps->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link px-3 py-2 fw-semibold rounded-pill" id="raw-tab" data-bs-toggle="pill" data-bs-target="#raw-pane" type="button" role="tab" aria-controls="raw-pane" aria-selected="false">
                <i class="fa-solid fa-list-ul me-1"></i> All Session Logs ({{ $activities->total() }})
            </button>
        </li>
    </ul>

    <div class="tab-content" id="activityTabsContent">

        {{-- TAB 1: CLUBBED APPLICATIONS TABLE --}}
        <div class="tab-pane fade show active" id="clubbed-pane" role="tabpanel" aria-labelledby="clubbed-tab">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">Aggregated Software Usage</h6>
                        <small class="text-muted">Total time clubbed per application. Click any application to see detailed window titles & session records.</small>
                    </div>
                    <span class="badge bg-light text-secondary border px-3 py-2">
                        Total Apps: {{ $clubbedApps->count() }}
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="50" class="text-center">#</th>
                                    <th>Application</th>
                                    <th>Process Executable</th>
                                    <th style="min-width: 220px;">Clubbed Time Spent</th>
                                    <th>Total Sessions</th>
                                    <th>Active Users</th>
                                    <th>Last Active</th>
                                    <th class="text-end pe-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($clubbedApps as $index => $app)
                                    @php
                                        $isIdle = stripos($app->app_name, 'idle') !== false;
                                        $durationSec = (int)$app->total_duration;
                                        $percent = $totalSecondsAll > 0 ? round(($durationSec / $totalSecondsAll) * 100, 1) : 0;
                                    @endphp
                                    <tr class="app-clickable-row" data-app="{{ $app->app_name }}" role="button" title="Click to view detailed overview">
                                        <td class="text-center text-muted fw-semibold">{{ $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($isIdle)
                                                    <span class="rounded-3 p-2 bg-warning-subtle text-warning me-2 border border-warning-subtle">
                                                        <i class="fa-solid fa-moon"></i>
                                                    </span>
                                                    <div>
                                                        <span class="fw-bold text-dark">{{ $app->app_name }}</span>
                                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle ms-1 small">Idle (&gt; 5m)</span>
                                                    </div>
                                                @else
                                                    <span class="rounded-3 p-2 bg-primary-subtle text-primary me-2 border border-primary-subtle">
                                                        <i class="fa-solid fa-cube"></i>
                                                    </span>
                                                    <div>
                                                        <span class="fw-bold text-dark">{{ $app->app_name }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <code class="text-secondary bg-light px-2 py-1 rounded small border">{{ $app->process_name ?? '--' }}</code>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <span class="fw-bold {{ $isIdle ? 'text-warning' : 'text-primary' }}">
                                                    {{ formatDurationHuman($durationSec) }}
                                                </span>
                                                <small class="text-muted">{{ $percent }}%</small>
                                            </div>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar {{ $isIdle ? 'bg-warning' : 'bg-primary' }}" role="progressbar" style="width: {{ $percent }}%;" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border px-2 py-1">
                                                <i class="fa-solid fa-arrow-pointer text-muted me-1"></i>{{ number_format($app->session_count) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">
                                                <i class="fa-solid fa-users me-1"></i>{{ $app->user_count }}
                                            </span>
                                        </td>
                                        <td class="text-muted small">
                                            @if($app->last_captured_at)
                                                <div>{{ \Carbon\Carbon::parse($app->last_captured_at)->format('Y-m-d H:i') }}</div>
                                                <small class="text-secondary">{{ \Carbon\Carbon::parse($app->last_captured_at)->diffForHumans() }}</small>
                                            @else
                                                --
                                            @endif
                                        </td>
                                        <td class="text-end pe-3">
                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 view-app-details-btn" data-app="{{ $app->app_name }}">
                                                <i class="fa-solid fa-chart-simple me-1"></i> Detailed Overview
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-5">
                                            <i class="fa-solid fa-cubes fa-3x mb-3 text-secondary opacity-50"></i>
                                            <h6 class="fw-bold">No Clubbed Application Activity Found</h6>
                                            <p class="text-muted mb-0">No application usage records match the current filter criteria.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 2: RAW CHRONOLOGICAL ACTIVITY SESSIONS --}}
        <div class="tab-pane fade" id="raw-pane" role="tabpanel" aria-labelledby="raw-tab">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">Chronological Activity Log</h6>
                        <small class="text-muted">Individual window switches and duration recordings.</small>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="60">#</th>
                                    <th>User</th>
                                    <th>Application</th>
                                    <th>Process Executable</th>
                                    <th>Window / Document Title</th>
                                    <th>Duration</th>
                                    <th class="text-end pe-3">Captured At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($activities as $act)
                                    @php
                                        $actIsIdle = stripos($act->app_name, 'idle') !== false;
                                    @endphp
                                    <tr>
                                        <td class="text-muted small">{{ $act->id }}</td>
                                        <td>
                                            @php
                                                $map = $userMappings[$act->asset_user_id] ?? null;
                                                $emp = $act->user ?? $map?->user;
                                            @endphp
                                            @if($emp)
                                                <div class="d-flex align-items-center">
                                                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center me-2 flex-shrink-0"
                                                         style="width: 32px; height: 32px; font-size: 12px;" title="{{ $emp->name }}">
                                                        {{ strtoupper(substr($emp->name, 0, 2)) }}
                                                    </div>
                                                    <div>
                                                        <span class="fw-bold text-dark d-block small">{{ $emp->name }}</span>
                                                        <small class="text-muted d-block" style="font-size: 11px;">
                                                            <i class="fa-brands fa-windows me-1 text-secondary"></i>{{ $act->asset_user_id }}
                                                            @if($emp->team)
                                                                &bull; {{ $emp->team->name }}
                                                            @endif
                                                        </small>
                                                    </div>
                                                </div>
                                            @else
                                                <div>
                                                    <span class="badge bg-light text-dark border fw-semibold">
                                                        <i class="fa-brands fa-windows me-1 text-secondary"></i>{{ $act->asset_user_id ?? 'Unknown' }}
                                                    </span>
                                                    <a href="{{ route('uniview.user-mappings') }}" class="badge bg-warning-subtle text-warning border border-warning-subtle text-decoration-none small d-inline-block mt-1">
                                                        Map User
                                                    </a>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="rounded p-1 {{ $actIsIdle ? 'bg-warning-subtle text-warning border-warning-subtle' : 'bg-light text-primary' }} border me-2">
                                                    <i class="fa-solid {{ $actIsIdle ? 'fa-moon' : 'fa-cube' }}"></i>
                                                </span>
                                                <span class="fw-bold text-dark">{{ $act->app_name }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <code class="text-secondary bg-light px-2 py-1 rounded small border">{{ $act->process_name ?? '--' }}</code>
                                        </td>
                                        <td style="max-width: 320px;" class="text-truncate" title="{{ $act->window_title }}">
                                            <span class="text-dark">{{ $act->window_title ?? '(No window title)' }}</span>
                                        </td>
                                        <td>
                                            @if(($act->duration_seconds ?? 0) > 0)
                                                <span class="badge {{ $actIsIdle ? 'bg-warning-subtle text-warning border-warning-subtle' : 'bg-info-subtle text-info border-info-subtle' }} border px-2 py-1">
                                                    <i class="fa-regular fa-clock me-1"></i>{{ formatDurationHuman($act->duration_seconds) }}
                                                </span>
                                            @else
                                                <span class="badge bg-light text-muted border px-2 py-1">Opened</span>
                                            @endif
                                        </td>
                                        <td class="text-end text-muted small pe-3" title="{{ $act->captured_at }}">
                                            <div>{{ $act->captured_at ? \Carbon\Carbon::parse($act->captured_at)->format('Y-m-d H:i:s') : '' }}</div>
                                            <small class="text-secondary">{{ $act->captured_at ? \Carbon\Carbon::parse($act->captured_at)->diffForHumans() : '' }}</small>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-5">
                                            <i class="fa-solid fa-window-restore fa-3x mb-3 text-secondary opacity-50"></i>
                                            <h6 class="fw-bold">No Application Activity Found</h6>
                                            <p class="text-muted mb-0">No software activity records match the selected filter criteria.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Pagination for Raw Logs --}}
            <div class="d-flex justify-content-center mt-4">
                {{ $activities->links() }}
            </div>
        </div>
    </div>

</div>

{{-- DETAILED APPLICATION OVERVIEW MODAL --}}
<div class="modal fade" id="appDetailModal" tabindex="-1" aria-labelledby="appDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            {{-- Modal Header --}}
            <div class="modal-header bg-light border-0 py-3">
                <div class="d-flex align-items-center">
                    <span id="modalAppIcon" class="rounded-3 p-2 bg-primary-subtle text-primary border border-primary-subtle me-3 fs-4">
                        <i class="fa-solid fa-cube"></i>
                    </span>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="modalAppName">Application Overview</h5>
                        <code id="modalProcessName" class="text-secondary small bg-white px-2 py-0 border rounded mt-1 d-inline-block">--</code>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Modal Body --}}
            <div class="modal-body p-4">
                {{-- Spinner Loader --}}
                <div id="modalLoading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading detailed overview...</span>
                    </div>
                    <p class="text-muted mt-2 small">Analyzing application breakdown and session logs...</p>
                </div>

                {{-- Content Container --}}
                <div id="modalContent" style="display: none;">
                    {{-- Quick Stats Banner inside Modal --}}
                    <div class="row g-2 mb-4">
                        <div class="col-sm-3">
                            <div class="p-3 bg-light rounded-3 border text-center">
                                <span class="text-muted small fw-semibold text-uppercase d-block">Total Time Spent</span>
                                <h4 id="modalTotalTime" class="fw-bold text-primary mb-0">--</h4>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="p-3 bg-light rounded-3 border text-center">
                                <span class="text-muted small fw-semibold text-uppercase d-block">Total Sessions</span>
                                <h4 id="modalTotalSessions" class="fw-bold text-dark mb-0">--</h4>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="p-3 bg-light rounded-3 border text-center">
                                <span class="text-muted small fw-semibold text-uppercase d-block">Active Users</span>
                                <h4 id="modalUserCount" class="fw-bold text-dark mb-0">--</h4>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="p-3 bg-light rounded-3 border text-center">
                                <span class="text-muted small fw-semibold text-uppercase d-block">Last Activity</span>
                                <span id="modalLastSeen" class="fw-bold text-dark d-block mt-1">--</span>
                            </div>
                        </div>
                    </div>

                    {{-- Modal Tabs: Window Breakdown vs Session History --}}
                    <ul class="nav nav-tabs mb-3" id="modalTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-semibold" id="windows-tab" data-bs-toggle="tab" data-bs-target="#windows-pane" type="button" role="tab">
                                <i class="fa-solid fa-folder-tree me-1"></i> Window & Document Breakdown
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold" id="history-tab" data-bs-toggle="tab" data-bs-target="#history-pane" type="button" role="tab">
                                <i class="fa-solid fa-clock-rotate-left me-1"></i> Recent Session Records
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="modalTabsContent">
                        {{-- Tab A: Window / Document Titles Breakdown --}}
                        <div class="tab-pane fade show active" id="windows-pane" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Window / Document Title</th>
                                            <th style="min-width: 180px;">Time Spent</th>
                                            <th>Interaction Count</th>
                                            <th class="text-end">Last Seen</th>
                                        </tr>
                                    </thead>
                                    <tbody id="modalWindowBreakdownBody">
                                        {{-- Injected dynamically --}}
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tab B: Recent Session History --}}
                        <div class="tab-pane fade" id="history-pane" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>User</th>
                                            <th>Window Title</th>
                                            <th>Duration</th>
                                            <th class="text-end">Timestamp</th>
                                        </tr>
                                    </thead>
                                    <tbody id="modalSessionHistoryBody">
                                        {{-- Injected dynamically --}}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="modal-footer bg-light border-0 py-2">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('appDetailModal');
    const modal = new bootstrap.Modal(modalEl);

    const modalLoading = document.getElementById('modalLoading');
    const modalContent = document.getElementById('modalContent');
    const modalAppName = document.getElementById('modalAppName');
    const modalProcessName = document.getElementById('modalProcessName');
    const modalAppIcon = document.getElementById('modalAppIcon');
    const modalTotalTime = document.getElementById('modalTotalTime');
    const modalTotalSessions = document.getElementById('modalTotalSessions');
    const modalUserCount = document.getElementById('modalUserCount');
    const modalLastSeen = document.getElementById('modalLastSeen');
    const modalWindowBreakdownBody = document.getElementById('modalWindowBreakdownBody');
    const modalSessionHistoryBody = document.getElementById('modalSessionHistoryBody');

    // Helper: format seconds to "Xh Ym Zs"
    function formatSeconds(sec) {
        sec = parseInt(sec) || 0;
        if (sec <= 0) return '0s';
        const h = Math.floor(sec / 3600);
        const m = Math.floor((sec % 3600) / 60);
        const s = sec % 60;
        const parts = [];
        if (h > 0) parts.push(h + 'h');
        if (m > 0) parts.push(m + 'm');
        if (s > 0 || parts.length === 0) parts.push(s + 's');
        return parts.join(' ');
    }

    function openAppDetails(appName) {
        if (!appName) return;

        // Reset and show modal in loading state
        modalLoading.style.display = 'block';
        modalContent.style.display = 'none';
        modalAppName.textContent = appName;
        modalProcessName.textContent = 'Loading...';

        const isIdle = appName.toLowerCase().includes('idle');
        if (isIdle) {
            modalAppIcon.className = 'rounded-3 p-2 bg-warning-subtle text-warning border border-warning-subtle me-3 fs-4';
            modalAppIcon.innerHTML = '<i class="fa-solid fa-moon"></i>';
        } else {
            modalAppIcon.className = 'rounded-3 p-2 bg-primary-subtle text-primary border border-primary-subtle me-3 fs-4';
            modalAppIcon.innerHTML = '<i class="fa-solid fa-cube"></i>';
        }

        modal.show();

        // Fetch detailed overview from backend
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set('app', appName);

        fetch('{{ route("uniview.app-activity.details") }}?' + urlParams.toString(), {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (!data.success) {
                alert('Could not fetch application details.');
                modal.hide();
                return;
            }

            modalAppName.textContent = data.app_name;
            modalProcessName.textContent = data.process_name || '--';
            modalTotalTime.textContent = formatSeconds(data.total_duration);
            modalTotalSessions.textContent = (data.total_sessions || 0).toLocaleString();
            modalUserCount.textContent = (data.user_count || 0) + ' User' + (data.user_count === 1 ? '' : 's');
            modalLastSeen.textContent = data.last_seen || '--';

            // 1. Populate Window / Document Titles Breakdown
            modalWindowBreakdownBody.innerHTML = '';
            if (data.window_breakdown && data.window_breakdown.length > 0) {
                const totalAppTime = parseInt(data.total_duration) || 1;
                data.window_breakdown.forEach(item => {
                    const duration = parseInt(item.total_duration) || 0;
                    const percent = Math.min(100, Math.round((duration / totalAppTime) * 100));
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td style="max-width: 450px;" class="text-truncate" title="${escapeHtml(item.title)}">
                            <span class="fw-semibold text-dark">${escapeHtml(item.title)}</span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold ${isIdle ? 'text-warning' : 'text-primary'}">${formatSeconds(duration)}</span>
                                <small class="text-muted">${percent}%</small>
                            </div>
                            <div class="progress" style="height: 5px;">
                                <div class="progress-bar ${isIdle ? 'bg-warning' : 'bg-primary'}" style="width: ${percent}%;"></div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-secondary border">${parseInt(item.count || 0).toLocaleString()}</span>
                        </td>
                        <td class="text-end text-muted small">${item.last_seen ? item.last_seen.substring(0, 16) : '--'}</td>
                    `;
                    modalWindowBreakdownBody.appendChild(tr);
                });
            } else {
                modalWindowBreakdownBody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">No window details recorded.</td></tr>';
            }

            // 2. Populate Session History
            modalSessionHistoryBody.innerHTML = '';
            if (data.recent_sessions && data.recent_sessions.length > 0) {
                data.recent_sessions.forEach((s, idx) => {
                    const dur = parseInt(s.duration_seconds) || 0;
                    const userBadge = s.employee_name 
                        ? `<span class="fw-bold text-dark small">${escapeHtml(s.employee_name)}</span><br><small class="text-muted font-monospace" style="font-size:10px;"><i class="fa-brands fa-windows me-1"></i>${escapeHtml(s.user)}</small>`
                        : `<span class="badge bg-light text-secondary border">${escapeHtml(s.user)}</span>`;
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td class="text-muted small">${idx + 1}</td>
                        <td>${userBadge}</td>
                        <td style="max-width: 400px;" class="text-truncate" title="${escapeHtml(s.window_title)}">${escapeHtml(s.window_title)}</td>
                        <td>
                            ${dur > 0 
                                ? `<span class="badge ${isIdle ? 'bg-warning-subtle text-warning' : 'bg-info-subtle text-info'} border">${formatSeconds(dur)}</span>` 
                                : '<span class="badge bg-light text-muted border">Opened</span>'}
                        </td>
                        <td class="text-end text-muted small">
                            <div>${s.captured_at}</div>
                            <small class="text-secondary">${s.time_ago}</small>
                        </td>
                    `;
                    modalSessionHistoryBody.appendChild(tr);
                });
            } else {
                modalSessionHistoryBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">No session records available.</td></tr>';
            }

            // Show content
            modalLoading.style.display = 'none';
            modalContent.style.display = 'block';
        })
        .catch(err => {
            console.error('Error loading app details:', err);
            modalLoading.style.display = 'none';
            alert('Failed to load application details.');
        });
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Attach click listeners to rows & buttons
    document.querySelectorAll('.app-clickable-row, .view-app-details-btn').forEach(el => {
        el.addEventListener('click', function (e) {
            const app = this.getAttribute('data-app');
            if (app) {
                openAppDetails(app);
            }
        });
    });
});
</script>
@endpush
@endsection
