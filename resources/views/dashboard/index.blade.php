@extends('layouts.app')

@section('title', 'Dashboard | AttenZ')
@section('breadcrumb', 'Overview')

@push('styles')
<style>
    /* Rich Non-White Dashboard Canvas */
    .main-content {
        background:
            radial-gradient(circle at 12% 8%, rgba(37, 99, 235, 0.09) 0%, transparent 36%),
            radial-gradient(circle at 88% 14%, rgba(124, 58, 237, 0.08) 0%, transparent 34%),
            radial-gradient(circle at 50% 92%, rgba(16, 185, 129, 0.07) 0%, transparent 40%),
            linear-gradient(180deg, #eaf0fa 0%, #eef2f9 45%, #e5ecf6 100%) !important;
    }

    .cmd-wrapper {
        max-width: 1520px;
        margin: 0 auto;
    }

    /* Executive Hero Banner */
    .cmd-banner {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 52%, #2563eb 100%);
        border: 1px solid rgba(147, 197, 253, 0.22);
        padding: 26px 30px;
        color: #ffffff;
        box-shadow: 0 14px 34px rgba(30, 58, 138, 0.22);
    }

    .cmd-banner::before {
        content: "";
        position: absolute;
        top: -60px;
        right: 160px;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(96, 165, 250, 0.28) 0%, transparent 70%);
        pointer-events: none;
    }

    .cmd-banner-art {
        position: absolute;
        right: 16px;
        bottom: 0;
        width: 250px;
        height: 128px;
        opacity: 0.28;
        pointer-events: none;
    }

    .cmd-role-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 11px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #ffffff;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        backdrop-filter: blur(6px);
    }

    .cmd-live-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #4ade80;
        display: inline-block;
        box-shadow: 0 0 0 3px rgba(74, 222, 128, 0.25);
        animation: cmdPulse 1.8s infinite;
    }

    @keyframes cmdPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.55; transform: scale(1.18); }
    }

    .cmd-btn-primary {
        background: #ffffff;
        color: #1d4ed8;
        border: 1px solid #ffffff;
        border-radius: 10px;
        padding: 8px 18px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        text-decoration: none;
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.16);
        transition: all 0.15s ease;
    }

    .cmd-btn-primary:hover {
        background: #eff6ff;
        color: #1e40af;
        transform: translateY(-1px);
    }

    .cmd-btn-outline {
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 10px;
        padding: 8px 18px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        text-decoration: none;
        backdrop-filter: blur(6px);
        transition: all 0.15s ease;
    }

    .cmd-btn-outline:hover {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .cmd-date-glass {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.24);
        backdrop-filter: blur(10px);
        border-radius: 14px;
        padding: 10px 16px;
        color: #ffffff;
    }

    /* Vibrant Gradient KPI Cards */
    .cmd-kpi {
        position: relative;
        overflow: hidden;
        border-radius: 18px;
        padding: 20px 20px;
        color: #ffffff;
        height: 100%;
        border: 1px solid rgba(255, 255, 255, 0.18);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .cmd-kpi::after {
        content: "";
        position: absolute;
        right: -22px;
        bottom: -26px;
        width: 105px;
        height: 105px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.12);
        pointer-events: none;
    }

    .cmd-kpi:hover {
        transform: translateY(-3px);
    }

    .cmd-kpi-blue {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        box-shadow: 0 10px 24px rgba(37, 99, 235, 0.24);
    }

    .cmd-kpi-green {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        box-shadow: 0 10px 24px rgba(16, 185, 129, 0.24);
    }

    .cmd-kpi-red {
        background: linear-gradient(135deg, #f43f5e 0%, #dc2626 100%);
        box-shadow: 0 10px 24px rgba(239, 68, 68, 0.24);
    }

    .cmd-kpi-purple {
        background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%);
        box-shadow: 0 10px 24px rgba(124, 58, 237, 0.24);
    }

    .cmd-kpi-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        background: rgba(255, 255, 255, 0.20);
        border: 1px solid rgba(255, 255, 255, 0.26);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
        backdrop-filter: blur(4px);
    }

    .cmd-kpi-value {
        font-size: 30px;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.12;
        margin: 3px 0 4px;
    }

    .cmd-kpi-label {
        font-size: 12.5px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.88);
    }

    .cmd-kpi-sub {
        font-size: 12px;
        color: rgba(255, 255, 255, 0.84);
    }

    .cmd-kpi-badge {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.25);
        font-size: 11px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
    }

    /* Colored Tinted Panels */
    .cmd-panel {
        border-radius: 18px;
        padding: 20px 22px;
        height: 100%;
        border: 1px solid rgba(203, 213, 225, 0.7);
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        position: relative;
        overflow: hidden;
    }

    .cmd-panel-blue {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.96) 0%, #f1f6ff 100%);
        border-top: 3px solid #2563eb;
    }

    .cmd-panel-green {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.96) 0%, #eefcf5 100%);
        border-top: 3px solid #10b981;
    }

    .cmd-panel-red {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.96) 0%, #fff4f5 100%);
        border-top: 3px solid #ef4444;
    }

    .cmd-panel-sky {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.96) 0%, #f0f9ff 100%);
        border-top: 3px solid #0ea5e9;
    }

    .cmd-panel-violet {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.96) 0%, #f6f2ff 100%);
        border-top: 3px solid #8b5cf6;
    }

    .cmd-panel-dark {
        background: linear-gradient(160deg, #0f172a 0%, #1e293b 100%);
        border: 1px solid rgba(148, 163, 184, 0.22);
        border-top: 3px solid #38bdf8;
        color: #ffffff;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.16);
    }

    .cmd-panel-title {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }

    .cmd-panel-dark .cmd-panel-title {
        color: #ffffff;
    }

    .cmd-panel-sub {
        font-size: 12px;
        color: #64748b;
    }

    .cmd-panel-dark .cmd-panel-sub {
        color: #94a3b8;
    }

    /* Quick Actions (Dark Glass Buttons) */
    .cmd-quick-btn {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 11px;
        width: 100%;
        padding: 11px 14px;
        border-radius: 12px;
        border: 1px solid rgba(148, 163, 184, 0.18);
        background: rgba(255, 255, 255, 0.07);
        color: #f1f5f9;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .cmd-quick-btn:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border-color: rgba(147, 197, 253, 0.45);
        color: #ffffff;
        transform: translateX(2px);
    }

    .cmd-quick-btn .q-icon {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: rgba(56, 189, 248, 0.16);
        color: #38bdf8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }

    .cmd-quick-btn:hover .q-icon {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
    }

    /* List Rows */
    .cmd-list-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 12px;
        border: 1px solid rgba(226, 232, 240, 0.85);
        background: rgba(255, 255, 255, 0.85);
        text-decoration: none;
        color: #0f172a;
        transition: all 0.15s ease;
    }

    .cmd-list-row:hover {
        background: #ffffff;
        border-color: #93c5fd;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.08);
        color: #0f172a;
        transform: translateY(-1px);
    }

    .cmd-icon-box {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .cmd-donut-wrap {
        position: relative;
        width: 158px;
        height: 158px;
        flex-shrink: 0;
    }

    .cmd-donut-center {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }

    .cmd-stat-chip {
        padding: 6px 10px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.82);
        border: 1px solid rgba(226, 232, 240, 0.85);
    }

    /* ==================== DARK THEME ==================== */
    body.dashboard-dark .main-content {
        background:
            radial-gradient(circle at 12% 8%, rgba(37, 99, 235, 0.14) 0%, transparent 36%),
            radial-gradient(circle at 88% 14%, rgba(124, 58, 237, 0.12) 0%, transparent 34%),
            linear-gradient(180deg, #070d1a 0%, #0b1324 50%, #080f1d 100%) !important;
    }

    body.dashboard-dark .navbar {
        background-color: #0f172a !important;
        border-bottom-color: rgba(148, 163, 184, 0.16) !important;
    }

    body.dashboard-dark .navbar .text-dark,
    body.dashboard-dark .navbar .sidebar-toggle-btn,
    body.dashboard-dark .navbar #navbarFullscreenBtn,
    body.dashboard-dark .navbar #dashboardThemeToggle,
    body.dashboard-dark .navbar #dashboardThemeToggle span,
    body.dashboard-dark .navbar #notificationDropdownBtn {
        color: #e2e8f0 !important;
    }

    body.dashboard-dark .navbar .sidebar-toggle-btn,
    body.dashboard-dark .navbar #navbarFullscreenBtn,
    body.dashboard-dark .navbar #dashboardThemeToggle {
        background: rgba(255, 255, 255, 0.08) !important;
        border-color: rgba(148, 163, 184, 0.22) !important;
    }

    body.dashboard-dark .navbar .text-muted {
        color: #94a3b8 !important;
    }

    body.dashboard-dark .cmd-panel:not(.cmd-panel-dark) {
        background: linear-gradient(180deg, #111c33 0%, #0d1629 100%) !important;
        border-color: rgba(148, 163, 184, 0.16) !important;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.32);
    }

    body.dashboard-dark .cmd-panel-title,
    body.dashboard-dark .cmd-donut-center span,
    body.dashboard-dark .cmd-stat-chip strong,
    body.dashboard-dark .cmd-stat-chip span {
        color: #f1f5f9 !important;
    }

    body.dashboard-dark .cmd-panel-sub,
    body.dashboard-dark .cmd-donut-center small,
    body.dashboard-dark .cmd-list-row .text-muted {
        color: #94a3b8 !important;
    }

    body.dashboard-dark .cmd-list-row,
    body.dashboard-dark .cmd-stat-chip {
        background: rgba(255, 255, 255, 0.05) !important;
        border-color: rgba(148, 163, 184, 0.14) !important;
        color: #e2e8f0 !important;
    }

    body.dashboard-dark .cmd-list-row:hover {
        background: rgba(37, 99, 235, 0.16) !important;
        border-color: rgba(96, 165, 250, 0.4) !important;
        color: #ffffff !important;
    }

    body.dashboard-dark #activityRangeSelect {
        background-color: #0f172a;
        color: #e2e8f0;
        border-color: rgba(148, 163, 184, 0.28) !important;
    }
</style>
@endpush

@section('content')
@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $user = auth()->user();
    $isAdminOrHr = in_array($primaryRole, ['admin', 'hr'], true);
    $isManager = $primaryRole === 'manager';
    $isEmployee = !$isAdminOrHr && !$isManager;

    $bannerTitle = $isAdminOrHr
        ? 'Attendance Command Center'
        : ($isManager ? 'Team Attendance Command Center' : 'My Attendance Dashboard');

    $bannerSub = $isAdminOrHr
        ? 'Real-time workforce overview'
        : ($isManager ? 'Real-time team overview' : 'Personal attendance overview');

    $donutLabel = $isAdminOrHr ? 'Staff' : ($isManager ? 'Team' : 'Days');
    $donutCenterValue = $isEmployee
        ? ($dashboard['myWorkingDaysMonth'] ?? 0)
        : ($dashboard['totalEmployees'] ?? 0);

    if ($isEmployee) {
        $empPresent = (int) ($dashboard['myAttendanceThisMonth'] ?? 0);
        $empLeave   = (int) ($dashboard['myLeaveDaysThisMonth'] ?? 0);
        $empAbsent  = (int) ($dashboard['myAbsentDaysThisMonth'] ?? 0);
        $empTotal   = max($empPresent + $empLeave + $empAbsent, 1);
        $donutPresentCount = $empPresent;
        $donutAbsentCount  = $empAbsent;
        $donutLeaveCount   = $empLeave;
        $donutPresentPct   = (int) round(($empPresent / $empTotal) * 100);
        $donutAbsentPct    = (int) round(($empAbsent / $empTotal) * 100);
        $donutLeavePct     = max(0, 100 - $donutPresentPct - $donutAbsentPct);
    } else {
        $donutPresentCount = (int) ($dashboard['presentToday'] ?? 0);
        $donutAbsentCount  = (int) ($dashboard['absentToday'] ?? 0);
        $donutLeaveCount   = (int) ($dashboard['onLeaveToday'] ?? 0);
        $donutPresentPct   = (int) ($dashboard['presentPct'] ?? 0);
        $donutAbsentPct    = (int) ($dashboard['absentPct'] ?? 0);
        $donutLeavePct     = (int) ($dashboard['onLeavePct'] ?? 0);
    }

    $upcoming = $dashboard['upcomingEvents'] ?? [];
    $nextHoliday = $upcoming['nextHoliday'] ?? [];
@endphp

<div class="cmd-wrapper py-2">

    {{-- ===================== TOP EXECUTIVE HERO BANNER ===================== --}}
    <div class="cmd-banner mb-4">
        <svg class="cmd-banner-art d-none d-md-block" viewBox="0 0 240 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 120C45 92 95 82 145 95C185 105 215 88 240 75V120H0Z" fill="#93c5fd"/>
            <rect x="108" y="34" width="28" height="86" rx="4" fill="#60a5fa"/>
            <rect x="142" y="16" width="34" height="104" rx="4" fill="#ffffff"/>
            <rect x="182" y="44" width="26" height="76" rx="4" fill="#60a5fa"/>
            <rect x="150" y="28" width="6" height="70" rx="2" fill="#1e3a8a"/>
            <rect x="162" y="28" width="6" height="70" rx="2" fill="#1e3a8a"/>
        </svg>

        <div class="position-relative d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1" style="font-size: 13.5px; color: rgba(255,255,255,0.88);">
                    <span>{{ $greeting }}, <strong class="text-white">{{ $user->name }}</strong></span>
                    <span class="cmd-role-pill">{{ strtoupper($primaryRole) }}</span>
                </div>

                <h2 class="fw-bold text-white mb-2" style="font-size: 25px; letter-spacing: -0.02em;">
                    {{ $bannerTitle }}
                </h2>

                <div class="d-flex flex-wrap align-items-center gap-3 mb-3" style="font-size: 12.5px; color: rgba(255,255,255,0.88);">
                    <span class="d-inline-flex align-items-center gap-1 fw-semibold text-white">
                        <span class="cmd-live-dot"></span> Live
                    </span>

                    @if($isEmployee)
                        @if($dashboard['presentToday'])
                            <span>• Checked in @if($dashboard['myFirstIn']) at <strong>{{ \Carbon\Carbon::parse($dashboard['myFirstIn'])->format('h:i A') }}</strong>@endif</span>
                            <span>• {{ $dashboard['myHoursToday'] }} hrs worked today</span>
                        @else
                            <span>• Not checked in yet today</span>
                        @endif
                    @else
                        <span>• {{ $dashboard['presentToday'] }} checked-in</span>
                        <span>• {{ $dashboard['notMarked'] }} not marked</span>
                    @endif
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    @if($isEmployee)
                        <a href="{{ route('attendance.index') }}" class="cmd-btn-primary">
                            <i class="fa-solid fa-fingerprint"></i> Punch In / Out
                        </a>
                        <a href="{{ route('leave-requests.index') }}" class="cmd-btn-outline">
                            <i class="fa-regular fa-calendar-plus"></i> Apply Leave
                        </a>
                    @else
                        <a href="{{ route('attendance-reports.punch-report.index') }}" class="cmd-btn-primary">
                            <i class="fa-solid fa-tower-broadcast"></i> Live Log
                        </a>
                        <a href="{{ route('attendance-reports.reports.daily') }}" class="cmd-btn-outline">
                            <i class="fa-solid fa-chart-column"></i> Reports
                        </a>
                    @endif
                </div>
            </div>

            <div class="cmd-date-glass d-flex align-items-center gap-3">
                <div class="cmd-icon-box" style="background: rgba(255,255,255,0.18); color: #ffffff;">
                    <i class="fa-regular fa-calendar"></i>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size: 13.5px;">{{ now()->format('D, d M Y') }}</div>
                    <div style="font-size: 11.5px; color: rgba(255,255,255,0.78);">{{ $bannerSub }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== ROW 1: 4 COLORFUL GRADIENT KPI CARDS ===================== --}}
    <div class="row g-3 mb-4">
        {{-- KPI 1 --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="cmd-kpi cmd-kpi-blue d-flex align-items-center gap-3">
                <div class="cmd-kpi-icon">
                    <i class="fa-solid {{ $isEmployee ? 'fa-calendar-check' : 'fa-users' }}"></i>
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="cmd-kpi-label">
                        {{ $isAdminOrHr ? 'Total Employees' : ($isManager ? 'Team Members' : 'Monthly Attendance') }}
                    </div>
                    <div class="cmd-kpi-value">
                        {{ $isEmployee ? ($dashboard['myAttendancePct'] . '%') : $dashboard['totalEmployees'] }}
                    </div>
                    <div class="cmd-kpi-sub text-truncate">
                        @if($isAdminOrHr)
                            {{ $dashboard['departmentCount'] }} departments | {{ $dashboard['roleCount'] }} roles
                        @elseif($isManager)
                            {{ $dashboard['subordinatesCount'] }} direct reports | {{ $dashboard['departmentCount'] }} dept
                        @else
                            {{ $dashboard['myAttendanceThisMonth'] }} / {{ $dashboard['myWorkingDaysMonth'] }} working days
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- KPI 2 --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="cmd-kpi cmd-kpi-green d-flex align-items-center gap-3">
                <div class="cmd-kpi-icon">
                    <i class="fa-solid {{ $isEmployee ? 'fa-clock' : 'fa-circle-check' }}"></i>
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <span class="cmd-kpi-label">{{ $isEmployee ? 'Hours Today' : 'Present Today' }}</span>
                        <span class="cmd-kpi-badge">
                            @if($isEmployee)
                                {{ $dashboard['presentToday'] ? 'Checked In' : 'Pending' }}
                            @else
                                ↑ {{ $dashboard['presentPct'] ?? 0 }}%
                            @endif
                        </span>
                    </div>
                    <div class="cmd-kpi-value">
                        {{ $isEmployee ? ($dashboard['myHoursToday'] . 'h') : $dashboard['presentToday'] }}
                    </div>
                    <div class="cmd-kpi-sub text-truncate">
                        @if($isEmployee)
                            {{ $dashboard['myFirstIn'] ? 'First In: ' . \Carbon\Carbon::parse($dashboard['myFirstIn'])->format('h:i A') : 'Not punched in yet' }}
                        @else
                            {{ $dashboard['onTimeToday'] }} on time | {{ $dashboard['lateToday'] }} late
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- KPI 3 --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="cmd-kpi cmd-kpi-red d-flex align-items-center gap-3">
                <div class="cmd-kpi-icon">
                    <i class="fa-solid {{ $isEmployee ? 'fa-hourglass-half' : 'fa-triangle-exclamation' }}"></i>
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="cmd-kpi-label">{{ $isEmployee ? 'Pending Requests' : 'Alerts Today' }}</div>
                    <div class="cmd-kpi-value">
                        {{ $isEmployee ? ($dashboard['myPendingLeave'] + $dashboard['myPendingTimesheet']) : $dashboard['alertsToday'] }}
                    </div>
                    <div class="cmd-kpi-sub text-truncate">
                        @if($isEmployee)
                            {{ $dashboard['myPendingLeave'] }} leaves | {{ $dashboard['myPendingTimesheet'] }} timesheets
                        @else
                            {{ $dashboard['unresolvedAlerts'] }} unresolved | {{ $dashboard['alertsThisWeek'] }} this week
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- KPI 4 --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="cmd-kpi cmd-kpi-purple d-flex align-items-center gap-3">
                <div class="cmd-kpi-icon">
                    <i class="fa-regular fa-calendar-minus"></i>
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="cmd-kpi-label">{{ $isEmployee ? 'Leave Days (Month)' : 'On Leave' }}</div>
                    <div class="cmd-kpi-value">
                        {{ $isEmployee ? $dashboard['myLeaveDaysThisMonth'] : $dashboard['onLeaveToday'] }}
                    </div>
                    <div class="cmd-kpi-sub text-truncate">
                        @if($isEmployee)
                            {{ $dashboard['myAbsentDaysThisMonth'] }} absent | {{ $dashboard['myOpenTickets'] }} open tickets
                        @else
                            {{ $dashboard['leaveApprovedTotal'] }} approved | {{ $dashboard['leavePendingTotal'] }} pending
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== ROW 2: ACTIVITY CHART + STATUS DONUT + QUICK ACTIONS ===================== --}}
    <div class="row g-3 mb-4">
        {{-- Attendance Activity --}}
        <div class="col-12 col-lg-5">
            <div class="cmd-panel cmd-panel-blue d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <h6 class="cmd-panel-title">
                            <i class="fa-solid fa-chart-line text-primary me-1"></i> Attendance Activity
                        </h6>
                        <div class="cmd-panel-sub" id="activityRangeSub">
                            {{ $isEmployee ? 'Your check-ins & worked hours' : 'Check-ins & hours worked' }} · Last 7 days
                        </div>
                    </div>
                    <select id="activityRangeSelect" class="form-select form-select-sm w-auto rounded-3 border-primary-subtle" style="font-size: 12px;">
                        <option value="7" selected>Last 7 Days</option>
                        <option value="14">Last 14 Days</option>
                        <option value="30">Last 30 Days</option>
                    </select>
                </div>

                <div class="flex-grow-1" style="min-height: 210px;">
                    <canvas id="attendanceActivityChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Employee Status Donut --}}
        <div class="col-12 col-md-6 col-lg-4">
            <div class="cmd-panel cmd-panel-green d-flex flex-column">
                <div class="mb-3">
                    <h6 class="cmd-panel-title">
                        <i class="fa-regular fa-user text-success me-1"></i>
                        {{ $isEmployee ? 'Monthly Attendance Split' : 'Employee Status' }}
                    </h6>
                    <div class="cmd-panel-sub">
                        {{ $isEmployee ? ($dashboard['myAttendancePct'] . '% attendance this month') : ('Real-time · ' . $donutPresentPct . '% present') }}
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between gap-3 flex-grow-1 my-auto">
                    <div class="cmd-donut-wrap">
                        <canvas id="employeeStatusDonut"></canvas>
                        <div class="cmd-donut-center">
                            <span class="fw-bold text-dark" style="font-size: 24px; line-height: 1.1;">{{ $donutCenterValue }}</span>
                            <small class="text-muted fw-semibold" style="font-size: 11.5px;">{{ $donutLabel }}</small>
                        </div>
                    </div>

                    <div class="flex-grow-1 d-flex flex-column gap-2" style="font-size: 12.5px;">
                        <div class="cmd-stat-chip d-flex align-items-center justify-content-between">
                            <span class="d-inline-flex align-items-center gap-2 text-dark fw-medium">
                                <span class="rounded-circle d-inline-block" style="width:9px; height:9px; background:#10b981;"></span>
                                Present ({{ $donutPresentCount }})
                            </span>
                            <strong class="text-success">{{ $donutPresentPct }}%</strong>
                        </div>
                        <div class="cmd-stat-chip d-flex align-items-center justify-content-between">
                            <span class="d-inline-flex align-items-center gap-2 text-dark fw-medium">
                                <span class="rounded-circle d-inline-block" style="width:9px; height:9px; background:#ef4444;"></span>
                                Absent ({{ $donutAbsentCount }})
                            </span>
                            <strong class="text-danger">{{ $donutAbsentPct }}%</strong>
                        </div>
                        <div class="cmd-stat-chip d-flex align-items-center justify-content-between">
                            <span class="d-inline-flex align-items-center gap-2 text-dark fw-medium">
                                <span class="rounded-circle d-inline-block" style="width:9px; height:9px; background:#8b5cf6;"></span>
                                On Leave ({{ $donutLeaveCount }})
                            </span>
                            <strong style="color:#7c3aed;">{{ $donutLeavePct }}%</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions (Dark Executive Card) --}}
        <div class="col-12 col-md-6 col-lg-3">
            <div class="cmd-panel cmd-panel-dark">
                <div class="mb-3">
                    <h6 class="cmd-panel-title">
                        <i class="fa-solid fa-bolt text-info me-1"></i> Quick Actions
                    </h6>
                    <div class="cmd-panel-sub">Role shortcuts</div>
                </div>

                <div class="d-flex flex-column gap-2">
                    @if($isAdminOrHr)
                        <a href="{{ route('users.index') }}" class="cmd-quick-btn">
                            <span class="d-flex align-items-center gap-2">
                                <span class="q-icon"><i class="fa-solid fa-user-plus"></i></span> Add Employee
                            </span>
                            <i class="fa-solid fa-chevron-right opacity-50" style="font-size:11px;"></i>
                        </a>
                        <a href="{{ route('shift-schedule.index') }}" class="cmd-quick-btn">
                            <span class="d-flex align-items-center gap-2">
                                <span class="q-icon"><i class="fa-regular fa-calendar-plus"></i></span> Create Shift
                            </span>
                            <i class="fa-solid fa-chevron-right opacity-50" style="font-size:11px;"></i>
                        </a>
                        <a href="{{ route('payroll-periods.index') }}" class="cmd-quick-btn">
                            <span class="d-flex align-items-center gap-2">
                                <span class="q-icon"><i class="fa-solid fa-file-invoice-dollar"></i></span> Generate Payroll
                            </span>
                            <i class="fa-solid fa-chevron-right opacity-50" style="font-size:11px;"></i>
                        </a>
                        <a href="{{ route('attendance-reports.reports.daily') }}" class="cmd-quick-btn">
                            <span class="d-flex align-items-center gap-2">
                                <span class="q-icon"><i class="fa-solid fa-chart-line"></i></span> Attendance Report
                            </span>
                            <i class="fa-solid fa-chevron-right opacity-50" style="font-size:11px;"></i>
                        </a>
                    @elseif($isManager)
                        <a href="{{ route('leave-requests.manager') }}" class="cmd-quick-btn">
                            <span class="d-flex align-items-center gap-2">
                                <span class="q-icon"><i class="fa-solid fa-user-check"></i></span> Approve Leaves
                            </span>
                            <i class="fa-solid fa-chevron-right opacity-50" style="font-size:11px;"></i>
                        </a>
                        <a href="{{ route('manager.attendance.requests') }}" class="cmd-quick-btn">
                            <span class="d-flex align-items-center gap-2">
                                <span class="q-icon"><i class="fa-solid fa-pen-to-square"></i></span> Regularize Requests
                            </span>
                            <i class="fa-solid fa-chevron-right opacity-50" style="font-size:11px;"></i>
                        </a>
                        <a href="{{ route('timesheet-approvals.index') }}" class="cmd-quick-btn">
                            <span class="d-flex align-items-center gap-2">
                                <span class="q-icon"><i class="fa-regular fa-clock"></i></span> Approve Timesheets
                            </span>
                            <i class="fa-solid fa-chevron-right opacity-50" style="font-size:11px;"></i>
                        </a>
                        <a href="{{ route('attendance-reports.reports.daily') }}" class="cmd-quick-btn">
                            <span class="d-flex align-items-center gap-2">
                                <span class="q-icon"><i class="fa-solid fa-chart-line"></i></span> Team Report
                            </span>
                            <i class="fa-solid fa-chevron-right opacity-50" style="font-size:11px;"></i>
                        </a>
                    @else
                        <a href="{{ route('attendance.index') }}" class="cmd-quick-btn">
                            <span class="d-flex align-items-center gap-2">
                                <span class="q-icon"><i class="fa-solid fa-fingerprint"></i></span> Punch In / Out
                            </span>
                            <i class="fa-solid fa-chevron-right opacity-50" style="font-size:11px;"></i>
                        </a>
                        <a href="{{ route('leave-requests.index') }}" class="cmd-quick-btn">
                            <span class="d-flex align-items-center gap-2">
                                <span class="q-icon"><i class="fa-regular fa-calendar-plus"></i></span> Apply Leave
                            </span>
                            <i class="fa-solid fa-chevron-right opacity-50" style="font-size:11px;"></i>
                        </a>
                        <a href="{{ route('timesheets.index') }}" class="cmd-quick-btn">
                            <span class="d-flex align-items-center gap-2">
                                <span class="q-icon"><i class="fa-regular fa-clock"></i></span> My Timesheets
                            </span>
                            <i class="fa-solid fa-chevron-right opacity-50" style="font-size:11px;"></i>
                        </a>
                        <a href="{{ route('holidays.index') }}" class="cmd-quick-btn">
                            <span class="d-flex align-items-center gap-2">
                                <span class="q-icon"><i class="fa-solid fa-umbrella-beach"></i></span> Holiday Calendar
                            </span>
                            <i class="fa-solid fa-chevron-right opacity-50" style="font-size:11px;"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== ROW 3: PENDING APPROVALS + RECENT ACTIVITIES + UPCOMING EVENTS ===================== --}}
    <div class="row g-3">
        {{-- Pending Approvals (Role-Wise) --}}
        <div class="col-12 col-lg-4">
            <div class="cmd-panel cmd-panel-red">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="cmd-panel-title">
                        <i class="fa-solid fa-hourglass-half text-danger me-1"></i>
                        {{ $isEmployee ? 'My Pending Items' : 'Pending Approvals' }}
                    </h6>
                    <span class="badge rounded-pill bg-danger px-2.5">{{ $dashboard['pendingApprovalsTotal'] ?? 0 }}</span>
                </div>

                <div class="d-flex flex-column gap-2">
                    @foreach(($dashboard['pendingApprovals'] ?? []) as $item)
                        <a href="{{ $item['route'] }}" class="cmd-list-row">
                            <div class="d-flex align-items-center gap-2">
                                <span class="cmd-icon-box" style="background: {{ $item['bg'] }}; color: {{ $item['color'] }};">
                                    <i class="{{ $item['icon'] }}"></i>
                                </span>
                                <span class="fw-semibold" style="font-size: 13px;">{{ $item['label'] }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge rounded-pill {{ $item['count'] > 0 ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' }}"
                                    style="font-size: 11.5px;">
                                    {{ $item['count'] }}
                                </span>
                                <i class="fa-solid fa-chevron-right text-muted" style="font-size: 11px;"></i>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Recent Activities --}}
        <div class="col-12 col-md-6 col-lg-4">
            <div class="cmd-panel cmd-panel-sky">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="cmd-panel-title">
                        <i class="fa-solid fa-wave-square text-info me-1"></i> Recent Activities
                    </h6>
                    <a href="{{ $isEmployee ? route('attendance.index') : route('attendance-reports.punch-report.index') }}"
                        class="text-decoration-none fw-semibold text-primary" style="font-size: 12px;">
                        View All
                    </a>
                </div>

                <div class="d-flex flex-column gap-2" style="max-height: 215px; overflow-y: auto;">
                    @forelse(array_slice($dashboard['recentActivity'] ?? [], 0, 6) as $act)
                        @php
                            $isCheckIn = ($act['type'] ?? '') === 'checked_in';
                            $pillClass = $isCheckIn ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary';
                            $pillText  = $isCheckIn ? 'Check-in' : 'Check-out';
                            $titleText = $isCheckIn ? 'Employee check-in' : 'Employee check-out';
                        @endphp
                        <div class="cmd-list-row">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <span class="cmd-icon-box bg-primary-subtle text-primary">
                                    <i class="fa-regular fa-user"></i>
                                </span>
                                <div class="min-w-0">
                                    <div class="fw-semibold text-truncate" style="font-size: 13px;">{{ $titleText }}</div>
                                    <div class="text-muted text-truncate" style="font-size: 11.5px;">
                                        {{ $act['emp'] ?? 'Employee' }} · {{ $act['raw_time'] ?: ($act['time'] ?? '') }}
                                    </div>
                                </div>
                            </div>
                            <span class="badge rounded-pill {{ $pillClass }} flex-shrink-0" style="font-size: 11px;">
                                {{ $pillText }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small">
                            <i class="fa-regular fa-clock fs-4 mb-2 d-block opacity-50"></i>
                            No recent punch activity recorded today.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Upcoming Events --}}
        <div class="col-12 col-md-6 col-lg-4">
            <div class="cmd-panel cmd-panel-violet">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="cmd-panel-title">
                        <i class="fa-regular fa-calendar-days me-1" style="color:#7c3aed;"></i> Upcoming Events
                    </h6>
                    <a href="{{ route('holidays.index') }}" class="text-decoration-none fw-semibold text-primary"
                        style="font-size: 12px;">
                        View All
                    </a>
                </div>

                <div class="d-flex flex-column gap-2">
                    <div class="cmd-list-row">
                        <div class="d-flex align-items-center gap-2">
                            <span class="cmd-icon-box" style="background: #fdf2f8; color: #db2777;">
                                <i class="fa-solid fa-cake-candles"></i>
                            </span>
                            <div>
                                <div class="fw-semibold" style="font-size: 13px;">Birthdays</div>
                                <div class="text-muted" style="font-size: 11.5px;">
                                    {{ $upcoming['birthdaysThisWeek'] ?? 0 }} employees this week
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="cmd-list-row">
                        <div class="d-flex align-items-center gap-2">
                            <span class="cmd-icon-box bg-primary-subtle text-primary">
                                <i class="fa-solid fa-award"></i>
                            </span>
                            <div>
                                <div class="fw-semibold" style="font-size: 13px;">Work Anniversaries</div>
                                <div class="text-muted" style="font-size: 11.5px;">
                                    {{ $upcoming['anniversariesThisWeek'] ?? 0 }} employees this week
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="cmd-list-row">
                        <div class="d-flex align-items-center gap-2">
                            <span class="cmd-icon-box bg-danger-subtle text-danger">
                                <i class="fa-solid fa-umbrella-beach"></i>
                            </span>
                            <div>
                                <div class="fw-semibold" style="font-size: 13px;">Holidays</div>
                                <div class="text-muted" style="font-size: 11.5px;">
                                    @if(!empty($nextHoliday['name']))
                                        Next: {{ $nextHoliday['name'] }} · {{ $nextHoliday['date'] }}
                                    @else
                                        No upcoming holidays scheduled
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const activityCtx = document.getElementById('attendanceActivityChart');
    let activityChart = null;

    if (activityCtx) {
        const ctx2d = activityCtx.getContext('2d');
        const blueGrad = ctx2d.createLinearGradient(0, 0, 0, 210);
        blueGrad.addColorStop(0, 'rgba(37, 99, 235, 0.28)');
        blueGrad.addColorStop(1, 'rgba(37, 99, 235, 0.0)');

        const greenGrad = ctx2d.createLinearGradient(0, 0, 0, 210);
        greenGrad.addColorStop(0, 'rgba(16, 185, 129, 0.24)');
        greenGrad.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

        activityChart = new Chart(activityCtx, {
            type: 'line',
            data: {
                labels: @json($dashboard['activityLabels'] ?? []),
                datasets: [
                    {
                        label: 'Check-Ins',
                        data: @json($dashboard['activityCheckins'] ?? []),
                        borderColor: '#10b981',
                        backgroundColor: greenGrad,
                        borderWidth: 2.5,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 3.5,
                        pointBackgroundColor: '#10b981'
                    },
                    {
                        label: 'Hours Worked',
                        data: @json($dashboard['activityHours'] ?? []),
                        borderColor: '#2563eb',
                        backgroundColor: blueGrad,
                        borderWidth: 2.5,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 3.5,
                        pointBackgroundColor: '#2563eb'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, boxWidth: 8, font: { size: 12 } }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(148, 163, 184, 0.16)' },
                        ticks: { font: { size: 11 }, color: '#64748b' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 }, color: '#64748b' }
                    }
                }
            }
        });
    }

    const rangeSelect = document.getElementById('activityRangeSelect');
    const rangeSub = document.getElementById('activityRangeSub');
    if (rangeSelect && activityChart) {
        rangeSelect.addEventListener('change', function() {
            const days = this.value;
            fetch(`{{ route('dashboard.data') }}?days=${encodeURIComponent(days)}`, {
                headers: { 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(res => {
                activityChart.data.labels = res.labels || [];
                activityChart.data.datasets[0].data = res.checkins || [];
                activityChart.data.datasets[1].data = res.hours || [];
                activityChart.update();
                if (rangeSub) {
                    rangeSub.textContent = `Check-ins & hours worked · Last ${days} days`;
                }
            })
            .catch(err => console.error('Activity chart fetch error:', err));
        });
    }

    const donutCtx = document.getElementById('employeeStatusDonut');
    if (donutCtx) {
        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Present', 'Absent', 'On Leave'],
                datasets: [{
                    data: [{{ $donutPresentCount }}, {{ $donutAbsentCount }}, {{ $donutLeaveCount }}],
                    backgroundColor: ['#10b981', '#ef4444', '#8b5cf6'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }

    // Sync Chart.js colors with Global Light / Dark Theme
    function syncDashboardChartTheme(theme) {
        if (!activityChart) return;
        const isDark = theme === 'dark';
        const tickColor = isDark ? '#94a3b8' : '#64748b';
        const gridColor = isDark ? 'rgba(148, 163, 184, 0.12)' : 'rgba(148, 163, 184, 0.16)';
        activityChart.options.scales.y.ticks.color = tickColor;
        activityChart.options.scales.x.ticks.color = tickColor;
        activityChart.options.scales.y.grid.color = gridColor;
        activityChart.options.plugins.legend.labels.color = tickColor;
        activityChart.update();
    }

    syncDashboardChartTheme(localStorage.getItem('attenz_dashboard_theme') || 'light');
    window.addEventListener('attenz:theme-changed', function(e) {
        syncDashboardChartTheme(e.detail?.theme || 'light');
    });
});
</script>
@endpush
