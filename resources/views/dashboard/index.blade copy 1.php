@extends('layouts.app')

@section('title', 'Dashboard | AttenZ')

@push('styles')
<style>
    :root {
        --clr-blue: #2563EB;
        --clr-green: #16A34A;
        --clr-red: #DC2626;
        --clr-purple: #7C3AED;
        --clr-amber: #F59E0B;
        --clr-teal: #0D9488;
        --clr-navy: #1E293B;
        --clr-slate: #64748B;
    }
    body { background: #F1F5F9; }

    .banner {
        background: linear-gradient(120deg, #1E3A8A 0%, #1E40AF 45%, #3730A3 100%);
        border-radius: 18px;
        color: #fff;
        padding: 22px 28px;
    }
    .banner .mini-stat {
        background: rgba(255,255,255,.08);
        border-radius: 12px;
        padding: 8px 18px;
        text-align: center;
        min-width: 90px;
    }
    .banner .mini-stat h4 { margin: 0; font-weight: 700; }
    .banner .mini-stat small { opacity: .75; font-size: .7rem; letter-spacing: .5px; }
    .banner .btn-light-o {
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.25);
        color: #fff;
        font-size: .85rem;
    }
    .banner .btn-light-o:hover { background: rgba(255,255,255,.22); color:#fff; }
    .live-dot { width: 8px; height: 8px; border-radius: 50%; background: #22C55E; display: inline-block; animation: pulse 1.5s infinite; }
    @keyframes pulse { 0%{opacity:1} 50%{opacity:.4} 100%{opacity:1} }

    .kpi-card {
        border: none; border-radius: 16px; color: #fff; padding: 18px 20px;
        position: relative; overflow: hidden; min-height: 110px;
    }
    .kpi-card .kpi-icon {
        width: 40px; height: 40px; border-radius: 10px;
        background: rgba(255,255,255,.18);
        display: flex; align-items: center; justify-content: center;
        position: absolute; top: 16px; right: 16px; font-size: 1.1rem;
    }
    .kpi-card h2 { font-weight: 700; margin: 4px 0 2px; }
    .kpi-card .kpi-label { font-size: .72rem; letter-spacing: .5px; opacity: .85; text-transform: uppercase; }
    .kpi-card .kpi-sub { font-size: .78rem; opacity: .9; margin-top: 6px; }
    .kpi-blue   { background: linear-gradient(135deg, #2563EB, #1D4ED8); }
    .kpi-green  { background: linear-gradient(135deg, #16A34A, #15803D); }
    .kpi-red    { background: linear-gradient(135deg, #EF4444, #DC2626); }
    .kpi-purple { background: linear-gradient(135deg, #8B5CF6, #7C3AED); }
    .kpi-teal   { background: linear-gradient(135deg, #14B8A6, #0D9488); }
    .kpi-amber  { background: linear-gradient(135deg, #FBBF24, #F59E0B); }

    .panel { background: #fff; border-radius: 16px; border: 1px solid #EEF1F5; padding: 18px 20px; height: 100%; }
    .panel-head { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; }
    .panel-head h6 { font-weight: 700; margin-bottom: 2px; }
    .panel-head small { color: #94A3B8; }
    .panel-link { color: var(--clr-blue); font-size: .8rem; text-decoration: none; font-weight: 600; white-space: nowrap; }

    .progress-thin { height: 6px; border-radius: 4px; background: #F1F5F9; }
    .mover-row + .mover-row { margin-top: 14px; }
    .rank-badge {
        width: 26px; height: 26px; border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: .75rem; font-weight: 700; background: #F1F5F9; color: #475569;
    }

    .alert-item { display: flex; gap: 10px; align-items: flex-start; padding: 9px 0; border-bottom: 1px dashed #EEF1F5; }
    .alert-item:last-child { border-bottom: none; }
    .alert-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--clr-red); margin-top: 6px; flex-shrink: 0; }

    .split-tile { border-radius: 12px; padding: 14px; text-align: center; }
    .split-high   { background: #FEF2F2; color: var(--clr-red); }
    .split-medium { background: #FFFBEB; color: var(--clr-amber); }
    .split-low    { background: #EFF6FF; color: var(--clr-blue); }

    .role-badge {
        display: inline-block; padding: 3px 10px; border-radius: 999px;
        background: rgba(255,255,255,.15); font-size: .7rem; letter-spacing: .5px;
        text-transform: uppercase; font-weight: 600;
    }

    .recent-activity-scroll::-webkit-scrollbar {
        width: 5px;
    }
    .recent-activity-scroll::-webkit-scrollbar-track {
        background: #F1F5F9;
        border-radius: 4px;
    }
    .recent-activity-scroll::-webkit-scrollbar-thumb {
        background: #CBD5E1;
        border-radius: 4px;
    }
    .recent-activity-scroll::-webkit-scrollbar-thumb:hover {
        background: #94A3B8;
    }
    .recent-activity-scroll {
        scrollbar-width: thin;
        scrollbar-color: #CBD5E1 #F1F5F9;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4 py-4" style="max-width:1500px;">

    {{-- ===================== TOP BANNER ===================== --}}
    <div class="banner mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1" style="opacity:.85; font-size:.85rem;">
                    <i class="bi bi-sun"></i> Good morning, {{ auth()->user()->name }}
                    <span class="role-badge ms-2">{{ ucfirst($primaryRole) }}</span>
                </div>

                @if($primaryRole === 'admin' || $primaryRole === 'hr')
                    <h3 class="fw-bold mb-2">Attendance Command Center</h3>
                    <div class="d-flex align-items-center gap-3" style="font-size:.8rem; opacity:.9;">
                        <span><span class="live-dot me-1"></span>Live</span>
                        <span><i class="bi bi-person-check me-1"></i>{{ $dashboard['presentToday'] }} checked-in</span>
                        <span><i class="bi bi-person-x me-1"></i>{{ $dashboard['notMarked'] }} not marked</span>
                    </div>
                @elseif($primaryRole === 'manager')
                    <h3 class="fw-bold mb-2">Team Attendance Dashboard</h3>
                    <div class="d-flex align-items-center gap-3" style="font-size:.8rem; opacity:.9;">
                        <span><span class="live-dot me-1"></span>Live</span>
                        <span><i class="bi bi-people me-1"></i>{{ $dashboard['presentToday'] }} / {{ $dashboard['totalEmployees'] }} team checked-in</span>
                        <span><i class="bi bi-person-x me-1"></i>{{ $dashboard['notMarked'] }} absent / not marked</span>
                    </div>
                @else
                    <h3 class="fw-bold mb-2">My Attendance Dashboard</h3>
                    <div class="d-flex align-items-center gap-3" style="font-size:.8rem; opacity:.9;">
                        <span><span class="live-dot me-1"></span>Live</span>
                        @if($dashboard['presentToday'])
                            <span><i class="bi bi-check-circle-fill text-success me-1"></i>Checked in @if($dashboard['myFirstIn']) at {{ \Carbon\Carbon::parse($dashboard['myFirstIn'])->format('h:i A') }} @endif</span>
                            <span><i class="bi bi-clock me-1"></i>{{ $dashboard['myHoursToday'] }} hrs worked today</span>
                        @else
                            <span><i class="bi bi-exclamation-circle-fill text-warning me-1"></i>Not checked in yet today</span>
                        @endif
                    </div>
                @endif
            </div>

            <div class="d-flex gap-2 flex-wrap">
                @if($primaryRole === 'admin' || $primaryRole === 'hr')
                    <div class="mini-stat"><h4>{{ $dashboard['totalEmployees'] }}</h4><small>TOTAL EMPLOYEES</small></div>
                    <div class="mini-stat"><h4>{{ $dashboard['presentToday'] }}</h4><small>PRESENT TODAY</small></div>
                    <!--<div class="mini-stat"><h4>{{ $dashboard['alertsToday'] }}</h4><small>ALERTS TODAY</small></div>-->
                    <div class="mini-stat"><h4>{{ $dashboard['onLeaveToday'] }}</h4><small>ON LEAVE</small></div>
                @elseif($primaryRole === 'manager')
                    <div class="mini-stat"><h4>{{ $dashboard['totalEmployees'] }}</h4><small>TEAM SIZE</small></div>
                    <div class="mini-stat"><h4>{{ $dashboard['presentToday'] }}</h4><small>PRESENT TODAY</small></div>
                    <div class="mini-stat"><h4>{{ $dashboard['alertsToday'] }}</h4><small>TEAM ALERTS</small></div>
                    <div class="mini-stat"><h4>{{ $dashboard['onLeaveToday'] }}</h4><small>ON LEAVE</small></div>
                @else
                    <div class="mini-stat"><h4>{{ $dashboard['myAttendancePct'] }}%</h4><small>ATTENDANCE</small></div>
                    <div class="mini-stat"><h4>{{ $dashboard['presentToday'] ? 'PRESENT' : 'ABSENT' }}</h4><small>TODAY STATUS</small></div>
                    <div class="mini-stat"><h4>{{ $dashboard['myPendingLeave'] }}</h4><small>PENDING LEAVE</small></div>
                    <div class="mini-stat"><h4>{{ $dashboard['myOpenTickets'] }}</h4><small>MY TICKETS</small></div>
                @endif
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('attendance.index') }}" class="btn btn-light-o btn-sm rounded-pill px-3"><i class="bi bi-clock me-1"></i>Live Log</a>
                @if($primaryRole === 'admin' || $primaryRole === 'hr')
                    <a href="{{ route('reports.index') }}" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold"><i class="bi bi-graph-up me-1"></i>Reports</a>
                @elseif($primaryRole === 'manager')
                    <a href="{{ route('leave-requests.manager') }}" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold"><i class="bi bi-check2-square me-1"></i>Review Leaves</a>
                @else
                    <a href="{{ route('leave-requests.create') }}" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold"><i class="bi bi-calendar-plus me-1"></i>Apply Leave</a>
                @endif
            </div>
        </div>
    </div>

    {{-- ===================== 4 KPI CARDS ===================== --}}
    <div class="row g-3 mb-4">
        {{-- CARD 1 --}}
        <div class="col-lg-3 col-md-6">
            <div class="kpi-card kpi-blue">
                <div class="kpi-icon"><i class="bi bi-people-fill"></i></div>
                @if($primaryRole === 'admin' || $primaryRole === 'hr')
                    <div class="kpi-label">Total Employees</div>
                    <h2>{{ $dashboard['totalEmployees'] }}</h2>
                    <div class="kpi-sub"><i class="bi bi-building"></i> {{ $dashboard['departmentCount'] }} departments &nbsp;|&nbsp; <i class="bi bi-person-badge"></i> {{ $dashboard['roleCount'] }} roles</div>
                @elseif($primaryRole === 'manager')
                    <div class="kpi-label">Team Members</div>
                    <h2>{{ $dashboard['totalEmployees'] }}</h2>
                    <div class="kpi-sub"><i class="bi bi-person-lines-fill"></i> {{ $dashboard['subordinatesCount'] }} reporting to you &nbsp;|&nbsp; 1 manager (you)</div>
                @else
                    <div class="kpi-label">My Attendance (Month)</div>
                    <h2>{{ $dashboard['myAttendancePct'] }}%</h2>
                    <div class="kpi-sub"><i class="bi bi-calendar-check"></i> {{ $dashboard['myAttendanceThisMonth'] }} days present this month</div>
                @endif
            </div>
        </div>

        {{-- CARD 2 --}}
        <div class="col-lg-3 col-md-6">
            <div class="kpi-card kpi-green">
                <div class="kpi-icon"><i class="bi bi-person-check-fill"></i></div>
                @if($primaryRole === 'admin' || $primaryRole === 'hr' || $primaryRole === 'manager')
                    <div class="kpi-label">Present Today</div>
                    <h2>{{ $dashboard['presentToday'] }}</h2>
                    <div class="kpi-sub"><i class="bi bi-clock"></i> {{ $dashboard['onTimeToday'] }} on time &nbsp;|&nbsp; <i class="bi bi-alarm"></i> {{ $dashboard['lateToday'] }} late</div>
                @else
                    <div class="kpi-label">Today's Status</div>
                    <h2>{{ $dashboard['presentToday'] ? 'Present' : 'Not Marked' }}</h2>
                    <div class="kpi-sub">
                        @if($dashboard['myFirstIn'])
                            <i class="bi bi-box-arrow-in-right"></i> Punch in: {{ \Carbon\Carbon::parse($dashboard['myFirstIn'])->format('h:i A') }}
                        @else
                            <i class="bi bi-hourglass-split"></i> Awaiting first punch
                        @endif
                    </div>
                @endif
            </div>
        </div>

        {{-- CARD 3 --}}
        <!--<div class="col-lg-3 col-md-6">-->
        <!--    <div class="kpi-card kpi-red">-->
        <!--        <div class="kpi-icon"><i class="bi bi-bell-fill"></i></div>-->
        <!--        @if($primaryRole === 'admin' || $primaryRole === 'hr')-->
                    <!--<div class="kpi-label">Alerts Today</div>-->
                    <!--<h2>{{ $dashboard['alertsToday'] }}</h2>-->
                    <!--<div class="kpi-sub"><i class="bi bi-envelope"></i> {{ $dashboard['unresolvedAlerts'] }} unresolved &nbsp;|&nbsp; <i class="bi bi-clock-history"></i> {{ $dashboard['alertsThisWeek'] }} this week</div>-->
        <!--        @elseif($primaryRole === 'manager')-->
        <!--            <div class="kpi-label">Team Alerts</div>-->
        <!--            <h2>{{ $dashboard['alertsToday'] }}</h2>-->
        <!--            <div class="kpi-sub"><i class="bi bi-envelope"></i> {{ $dashboard['unresolvedAlerts'] }} unresolved &nbsp;|&nbsp; <i class="bi bi-clock-history"></i> {{ $dashboard['alertsThisWeek'] }} this week</div>-->
        <!--        @else-->
        <!--            <div class="kpi-card kpi-amber p-0" style="background:none;">-->
        <!--                <div class="kpi-label">Pending Requests</div>-->
        <!--                <h2>{{ $dashboard['myPendingLeave'] + $dashboard['myPendingTimesheet'] }}</h2>-->
        <!--                <div class="kpi-sub"><i class="bi bi-airplane"></i> {{ $dashboard['myPendingLeave'] }} leaves &nbsp;|&nbsp; <i class="bi bi-clock-history"></i> {{ $dashboard['myPendingTimesheet'] }} timesheets</div>-->
        <!--            </div>-->
        <!--        @endif-->
        <!--    </div>-->
        <!--</div>-->

        {{-- CARD 4 --}}
        <div class="col-lg-3 col-md-6">
            <div class="kpi-card kpi-purple">
                <div class="kpi-icon"><i class="bi bi-airplane-fill"></i></div>
                @if($primaryRole === 'admin' || $primaryRole === 'hr')
                    <div class="kpi-label">On Leave</div>
                    <h2>{{ $dashboard['onLeaveToday'] }}</h2>
                    <div class="kpi-sub"><i class="bi bi-calendar-check"></i> {{ $dashboard['leaveApprovedTotal'] }} approved &nbsp;|&nbsp; <i class="bi bi-hourglass-split"></i> {{ $dashboard['leavePendingTotal'] }} pending</div>
                @elseif($primaryRole === 'manager')
                    <div class="kpi-label">Team On Leave</div>
                    <h2>{{ $dashboard['onLeaveToday'] }}</h2>
                    <div class="kpi-sub"><i class="bi bi-calendar-check"></i> {{ $dashboard['leaveApprovedTotal'] }} approved &nbsp;|&nbsp; <i class="bi bi-hourglass-split"></i> {{ $dashboard['pendingTeamLeaves']->count() }} pending approval</div>
                @else
                    <div class="kpi-label">My Open Tickets</div>
                    <h2>{{ $dashboard['myOpenTickets'] }}</h2>
                    <div class="kpi-sub"><i class="bi bi-ticket-detailed"></i> Support tickets assigned / open</div>
                @endif
            </div>
        </div>
    </div>

    {{-- ===================== ATTENDANCE ACTIVITY + STATUS DONUT ===================== --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h6>
                            @if($primaryRole === 'admin' || $primaryRole === 'hr') Attendance Activity
                            @elseif($primaryRole === 'manager') Team Attendance Activity
                            @else My Attendance Activity
                            @endif
                        </h6>
                        <small>
                            @if($primaryRole === 'employee') Daily hours worked & check-ins · last 7 days
                            @elseif($primaryRole === 'manager') Team check-ins & total hours · last 7 days
                            @else Check-ins & hours worked across company · last 7 days
                            @endif
                        </small>
                    </div>
                    <a href="{{ route('attendance.index') }}" class="panel-link">All records <i class="bi bi-chevron-right"></i></a>
                </div>
                <canvas id="attendanceActivityChart" height="90"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h6>
                            @if($primaryRole === 'employee') Monthly Attendance
                            @elseif($primaryRole === 'manager') Team Status
                            @else Employee Status
                            @endif
                        </h6>
                        <small>
                            @if($primaryRole === 'employee') Real-time · {{ $dashboard['myAttendancePct'] }}% attendance
                            @else Real-time · {{ $dashboard['totalEmployees'] > 0 ? round(($dashboard['presentToday'] / $dashboard['totalEmployees']) * 100) : 0 }}% present
                            @endif
                        </small>
                    </div>
                </div>
                <div class="d-flex justify-content-center mb-3">
                    <div style="max-width:180px;"><canvas id="employeeStatusDonut"></canvas></div>
                </div>

                @if($primaryRole === 'employee')
                    @php
                        $workDays = max($dashboard['myWorkingDaysMonth'], 1);
                        $pPct = min(round(($dashboard['myAttendanceThisMonth'] / $workDays) * 100), 100);
                        $aPct = min(round(($dashboard['myAbsentDaysThisMonth'] / $workDays) * 100), 100);
                        $lPct = min(round(($dashboard['myLeaveDaysThisMonth'] / $workDays) * 100), 100);
                    @endphp
                    <div class="mb-2 d-flex justify-content-between small">
                        <span><i class="bi bi-square-fill text-success me-1" style="font-size:.6rem;"></i>Present Days</span>
                        <span class="fw-semibold">{{ $dashboard['myAttendanceThisMonth'] }} days ({{ $pPct }}%)</span>
                    </div>
                    <div class="progress progress-thin mb-3"><div class="progress-bar bg-success" style="width:{{ $pPct }}%"></div></div>

                    <div class="mb-2 d-flex justify-content-between small">
                        <span><i class="bi bi-square-fill text-danger me-1" style="font-size:.6rem;"></i>Absent Days</span>
                        <span class="fw-semibold">{{ $dashboard['myAbsentDaysThisMonth'] }} days ({{ $aPct }}%)</span>
                    </div>
                    <div class="progress progress-thin mb-3"><div class="progress-bar bg-danger" style="width:{{ $aPct }}%"></div></div>

                    <div class="mb-2 d-flex justify-content-between small">
                        <span><i class="bi bi-square-fill text-warning me-1" style="font-size:.6rem;"></i>Approved Leaves</span>
                        <span class="fw-semibold">{{ $dashboard['myLeaveDaysThisMonth'] }} days ({{ $lPct }}%)</span>
                    </div>
                    <div class="progress progress-thin"><div class="progress-bar bg-warning" style="width:{{ $lPct }}%"></div></div>
                @else
                    @php
                        $totalStaff = max($dashboard['totalEmployees'], 1);
                        $presentPct = round(($dashboard['presentToday'] / $totalStaff) * 100);
                        $absentPct = round(($dashboard['absentToday'] / $totalStaff) * 100);
                        $onLeavePct = round(($dashboard['onLeaveToday'] / $totalStaff) * 100);
                    @endphp
                    <div class="mb-2 d-flex justify-content-between small">
                        <span><i class="bi bi-square-fill text-success me-1" style="font-size:.6rem;"></i>Present</span>
                        <span class="fw-semibold">{{ $dashboard['presentToday'] }} &nbsp;{{ $presentPct }}%</span>
                    </div>
                    <div class="progress progress-thin mb-3"><div class="progress-bar bg-success" style="width:{{ $presentPct }}%"></div></div>

                    <div class="mb-2 d-flex justify-content-between small">
                        <span><i class="bi bi-square-fill text-danger me-1" style="font-size:.6rem;"></i>Absent</span>
                        <span class="fw-semibold">{{ $dashboard['absentToday'] }} &nbsp;{{ $absentPct }}%</span>
                    </div>
                    <div class="progress progress-thin mb-3"><div class="progress-bar bg-danger" style="width:{{ $absentPct }}%"></div></div>

                    <div class="mb-2 d-flex justify-content-between small">
                        <span><i class="bi bi-square-fill text-warning me-1" style="font-size:.6rem;"></i>On Leave</span>
                        <span class="fw-semibold">{{ $dashboard['onLeaveToday'] }} &nbsp;{{ $onLeavePct }}%</span>
                    </div>
                    <div class="progress progress-thin"><div class="progress-bar bg-warning" style="width:{{ $onLeavePct }}%"></div></div>
                @endif
            </div>
        </div>
    </div>

    <!--{{-- ===================== TOP PERFORMERS + ISSUES + RECENT ACTIVITY ===================== --}}-->
    <!--<div class="row g-3 mb-4">-->
    <!--    {{-- TOP PERFORMERS CHART: Visible to Employee, Manager, and Admin --}}-->
    <!--    <div class="col-lg-4">-->
    <!--        <div class="panel">-->
    <!--            <div class="panel-head">-->
    <!--                <div>-->
    <!--                    <h6><i class="bi bi-award text-warning me-1"></i> Top Performers</h6>-->
    <!--                    <small>Company-wide attendance this month</small>-->
    <!--                </div>-->
    <!--            </div>-->

    <!--            @forelse($dashboard['topPerformers'] as $i => $p)-->
    <!--                <div class="mover-row">-->
    <!--                    <div class="d-flex justify-content-between align-items-center mb-1">-->
    <!--                        <span class="d-flex align-items-center gap-2">-->
    <!--                            <span class="rank-badge">{{ $i + 1 }}</span>-->
    <!--                            <span class="fw-semibold small">-->
    <!--                                {{ $p['name'] }}-->
    <!--                                @if(auth()->id() == $p['id'])-->
    <!--                                    <span class="badge bg-primary rounded-pill ms-1" style="font-size:.65rem;">You</span>-->
    <!--                                @endif-->
    <!--                            </span>-->
    <!--                        </span>-->
    <!--                        <span class="text-end">-->
    <!--                            <div class="fw-semibold small">{{ $p['pct'] }}%</div>-->
    <!--                            <div class="text-muted" style="font-size:.7rem;">{{ $p['dept'] }}</div>-->
    <!--                        </span>-->
    <!--                    </div>-->
    <!--                    <div class="progress progress-thin"><div class="progress-bar" style="width:{{ $p['pct'] }}%; background:var(--clr-purple);"></div></div>-->
    <!--                </div>-->
    <!--            @empty-->
    <!--                <p class="text-muted small mb-0">No attendance records yet this month.</p>-->
    <!--            @endforelse-->
    <!--        </div>-->
    <!--    </div>-->

    <!--    {{-- ATTENDANCE ISSUES BREAKDOWN --}}-->
    <!--    <div class="col-lg-4">-->
    <!--        <div class="panel">-->
    <!--            <div class="panel-head">-->
    <!--                <div>-->
    <!--                    <h6>-->
    <!--                        @if($primaryRole === 'employee') My Attendance Issues-->
    <!--                        @elseif($primaryRole === 'manager') Team Issues Breakdown-->
    <!--                        @else Attendance Issues Breakdown-->
    <!--                        @endif-->
    <!--                    </h6>-->
    <!--                    <small>By type · last 7 days</small>-->
    <!--                </div>-->
    <!--            </div>-->

    <!--            @forelse($dashboard['issueTypes'] as $t)-->
    <!--                <div class="mb-2">-->
    <!--                    <div class="d-flex justify-content-between small mb-1">-->
    <!--                        <span>{{ $t['name'] }}</span>-->
    <!--                        <span class="fw-semibold">{{ $t['count'] }}</span>-->
    <!--                    </div>-->
    <!--                    <div class="progress progress-thin"><div class="progress-bar" style="width:{{ $t['pct'] }}%; background:#F59E0B;"></div></div>-->
    <!--                </div>-->
    <!--            @empty-->
    <!--                <p class="text-muted small mb-0">No issues recorded.</p>-->
    <!--            @endforelse-->

    <!--            <div class="row g-2 mt-3">-->
    <!--                @if($primaryRole === 'employee')-->
    <!--                    <div class="col-4"><div class="split-tile split-high"><h5 class="fw-bold mb-0">{{ $dashboard['leaveApprovedTotal'] }}</h5><small>Approved</small></div></div>-->
    <!--                    <div class="col-4"><div class="split-tile split-medium"><h5 class="fw-bold mb-0">{{ $dashboard['myPendingLeave'] }}</h5><small>Pending</small></div></div>-->
    <!--                    <div class="col-4"><div class="split-tile split-low"><h5 class="fw-bold mb-0">{{ $dashboard['myOpenTickets'] }}</h5><small>Tickets</small></div></div>-->
    <!--                @else-->
    <!--                    <div class="col-4"><div class="split-tile split-high"><h5 class="fw-bold mb-0">{{ $dashboard['leaveHigh'] }}</h5><small>High</small></div></div>-->
    <!--                    <div class="col-4"><div class="split-tile split-medium"><h5 class="fw-bold mb-0">{{ $dashboard['leaveMedium'] }}</h5><small>Medium</small></div></div>-->
    <!--                    <div class="col-4"><div class="split-tile split-low"><h5 class="fw-bold mb-0">{{ $dashboard['leaveLow'] }}</h5><small>Low</small></div></div>-->
    <!--                @endif-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->

    <!--    {{-- RECENT ACTIVITY FEED --}}-->
    <!--    <div class="col-lg-4">-->
    <!--        <div class="panel">-->
    <!--            <div class="panel-head">-->
    <!--                <div>-->
    <!--                    <h6>-->
    <!--                        Present Today-->
    <!--                        <span class="badge bg-danger rounded-pill ms-1">{{ $dashboard['recentActivityTotal'] }}</span>-->
    <!--                    </h6>-->
    <!--                    <small>-->
    <!--                        @if($primaryRole === 'admin') All records today · Live punch feed-->
    <!--                        @else Present team members · Today-->
    <!--                        @endif-->
    <!--                    </small>-->
    <!--                </div>-->
    <!--            </div>-->

    <!--            <div class="recent-activity-scroll" style="max-height: 330px; overflow-y: auto; padding-right: 6px;">-->
    <!--                @forelse($dashboard['recentActivity'] as $r)-->
    <!--                    <div class="alert-item">-->
    <!--                        <span class="alert-dot" style="background: {{ $r['type'] === 'checked_in' ? 'var(--clr-green)' : 'var(--clr-red)' }};"></span>-->
    <!--                        <div class="w-100">-->
    <!--                            <div class="d-flex justify-content-between align-items-center">-->
    <!--                                <span class="small fw-semibold">-->
    <!--                                    {{ $r['emp'] }}-->
    <!--                                    <span class="{{ $r['type'] === 'checked_in' ? 'text-success' : 'text-danger' }} fw-normal">({{ $r['type'] }})</span>-->
    <!--                                    @if(!empty($r['tag']))-->
    <!--                                        <span class="badge bg-light text-dark border ms-1" style="font-size:.65rem;">{{ $r['tag'] }}</span>-->
    <!--                                    @endif-->
    <!--                                </span>-->
    <!--                                @if(!empty($r['raw_time']))-->
    <!--                                    <span class="text-muted" style="font-size:.7rem;">{{ $r['raw_time'] }}</span>-->
    <!--                                @endif-->
    <!--                            </div>-->
    <!--                            <div class="text-muted" style="font-size:.72rem;">{{ $r['time'] }}</div>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                @empty-->
    <!--                    <p class="text-muted small mb-0">-->
    <!--                        @if($primaryRole === 'admin') No punch records recorded today.-->
    <!--                        @else No team members present yet today.-->
    <!--                        @endif-->
    <!--                    </p>-->
    <!--                @endforelse-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->

    {{-- ===================== DAILY ATTENDANCE + LEAVE SPLIT + DEPT/TEAM ATTENDANCE ===================== --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-4">
            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h6>
                            @if($primaryRole === 'employee') My Daily Attendance
                            @elseif($primaryRole === 'manager') Team Daily Attendance
                            @else Daily Attendance
                            @endif
                        </h6>
                        <small>Present & absent · last 7 days</small>
                    </div>
                    <a href="{{ route('attendance.index') }}" class="panel-link">Records <i class="bi bi-chevron-right"></i></a>
                </div>
                <canvas id="dailyAttendanceChart" height="180"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="panel text-center">
                <div class="panel-head text-start">
                    <div>
                        <h6>
                            @if($primaryRole === 'employee') My Leaves Split
                            @else Leave Priority Split
                            @endif
                        </h6>
                        <small>
                            @if($primaryRole === 'employee') Approved vs Pending leaves
                            @else Pending requests by urgency
                            @endif
                        </small>
                    </div>
                </div>
                <div style="max-width:200px; margin:0 auto;"><canvas id="leavePriorityDonut"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="panel text-center">
                <div class="panel-head text-start">
                    <div>
                        <h6>
                            @if($primaryRole === 'admin' || $primaryRole === 'hr') Department Attendance
                            @elseif($primaryRole === 'manager') Team Members Attendance
                            @else Monthly Summary
                            @endif
                        </h6>
                        <small>
                            @if($primaryRole === 'admin' || $primaryRole === 'hr') % present per department today
                            @elseif($primaryRole === 'manager') % attendance per member this month
                            @else Attendance percentage overview
                            @endif
                        </small>
                    </div>
                </div>
                <div style="max-width:200px; margin:0 auto;"><canvas id="deptAttendanceDonut"></canvas></div>
            </div>
        </div>
    </div>

    {{-- ===================== ISSUES ANALYSIS + HOURS WORKED + ROLE PANEL ===================== --}}
    <div class="row g-3 mb-2">
        <div class="col-lg-4">
            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h6>Attendance Issues Analysis</h6>
                        <small>By count · last 7 days</small>
                    </div>
                </div>
                <canvas id="issuesBar" height="200"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="panel">
                <div class="panel-head">
                    <div>
                        <h6>
                            @if($primaryRole === 'employee') My Hours Worked
                            @elseif($primaryRole === 'manager') Team Hours Worked
                            @else Top Employees — Hours Chart
                            @endif
                        </h6>
                        <small>
                            @if($primaryRole === 'employee') Past 6 days · hours
                            @else Today · hours worked
                            @endif
                        </small>
                    </div>
                </div>
                <canvas id="hoursWorkedBar" height="200"></canvas>
            </div>
        </div>

        {{-- 3RD PANEL: ROLE SPECIFIC --}}
        <div class="col-lg-4">
            @if($primaryRole === 'admin' || $primaryRole === 'hr')
                {{-- Admin / HR: Biometric Device Health --}}
                <div class="panel" style="background: var(--clr-navy); color:#fff;">
                    <div class="panel-head">
                        <div><h6 style="color:#fff;">Biometric Device Health</h6><small style="color:#94A3B8;">Overview</small></div>
                    </div>

                    <div class="d-flex align-items-center gap-3 rounded-3 p-3 mb-2" style="background: rgba(255,255,255,.06);">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(255,255,255,.12);">
                            <i class="bi bi-fingerprint"></i>
                        </div>
                        <div><h4 class="fw-bold mb-0">{{ $dashboard['totalDevices'] }}</h4><small style="color:#94A3B8;">Total Devices</small></div>
                    </div>

                    <div class="d-flex align-items-center gap-3 rounded-3 p-3 mb-2" style="background: rgba(22,163,74,.18);">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(34,197,94,.25);">
                            <i class="bi bi-wifi text-success"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">{{ $dashboard['activeDevices'] }} <small class="fs-6 fw-normal" style="color:#86EFAC;">{{ $dashboard['activePct'] }}%</small></h4>
                            <small style="color:#BBF7D0;">Active · Online Now</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3 rounded-3 p-3" style="background: rgba(220,38,38,.18);">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(239,68,68,.25);">
                            <i class="bi bi-wifi-off text-danger"></i>
                        </div>
                        <div><h4 class="fw-bold mb-0">{{ $dashboard['offlineDevices'] }}</h4><small style="color:#FCA5A5;">Offline Today</small></div>
                    </div>
                </div>

            @elseif($primaryRole === 'manager')
                {{-- Manager: Pending Team Approvals --}}
                <div class="panel">
                    <div class="panel-head">
                        <div>
                            <h6>Pending Team Approvals</h6>
                            <small>Subordinates' requests</small>
                        </div>
                        <a href="{{ route('leave-requests.manager') }}" class="panel-link">Review all <i class="bi bi-chevron-right"></i></a>
                    </div>

                    @forelse($dashboard['pendingTeamLeaves'] as $lr)
                        <div class="alert-item">
                            <span class="alert-dot" style="background: var(--clr-amber);"></span>
                            <div class="w-100">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small fw-semibold">{{ $lr->user->name ?? 'Team Member' }}</span>
                                    <span class="badge bg-warning text-dark" style="font-size:.68rem;">{{ ucfirst($lr->status) }}</span>
                                </div>
                                <div class="text-muted" style="font-size:.72rem;">
                                    {{ \Carbon\Carbon::parse($lr->start_date)->format('d M') }} - {{ \Carbon\Carbon::parse($lr->end_date)->format('d M') }} ({{ $lr->duration ?? 'Full Day' }})
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">No pending leave requests from your team. 🎉</p>
                    @endforelse

                    @if($dashboard['pendingTeamTimesheets'] > 0)
                        <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center">
                            <span class="small text-muted"><i class="bi bi-clock-history me-1"></i>Pending Timesheets</span>
                            <span class="badge bg-primary rounded-pill">{{ $dashboard['pendingTeamTimesheets'] }} to review</span>
                        </div>
                    @endif
                </div>

            @else
                {{-- Employee: My Recent Requests & Tasks --}}
                <div class="panel">
                    <div class="panel-head">
                        <div>
                            <h6>My Recent Requests</h6>
                            <small>Leave submissions & tickets</small>
                        </div>
                        <a href="{{ route('leave-requests.index') }}" class="panel-link">View all <i class="bi bi-chevron-right"></i></a>
                    </div>

                    @forelse($dashboard['myRecentLeaves'] as $lr)
                        <div class="alert-item">
                            <span class="alert-dot" style="background: {{ $lr->status === 'approved' ? 'var(--clr-green)' : ($lr->status === 'rejected' ? 'var(--clr-red)' : 'var(--clr-amber)') }};"></span>
                            <div class="w-100">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small fw-semibold">{{ \Carbon\Carbon::parse($lr->start_date)->format('d M') }} - {{ \Carbon\Carbon::parse($lr->end_date)->format('d M') }}</span>
                                    <span class="badge {{ $lr->status === 'approved' ? 'bg-success' : ($lr->status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}" style="font-size:.68rem;">
                                        {{ ucfirst($lr->status) }}
                                    </span>
                                </div>
                                <div class="text-muted" style="font-size:.72rem;">{{ $lr->duration ?? 'Leave Request' }} · {{ $lr->created_at ? $lr->created_at->diffForHumans() : '' }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">No recent leave requests submitted.</p>
                    @endforelse

                    <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center">
                        <span class="small text-muted"><i class="bi bi-ticket-detailed me-1"></i>Open Support Tickets</span>
                        <span class="badge bg-secondary rounded-pill">{{ $dashboard['myOpenTickets'] }} active</span>
                    </div>
                </div>
            @endif
        </div>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
    const palette = {
        blue:'#2563EB', green:'#16A34A', red:'#DC2626', purple:'#7C3AED',
        amber:'#F59E0B', teal:'#0D9488', slate:'#94A3B8', navy:'#1E293B'
    };
    Chart.defaults.font.family = "inherit";
    Chart.defaults.color = '#64748B';

    function safeRenderChart(canvasId, hasData, builder) {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return;

        if (!hasData) {
            const msg = document.createElement('div');
            msg.className = 'text-muted small text-center py-4';
            msg.textContent = 'No data yet';
            canvas.replaceWith(msg);
            return;
        }

        try {
            builder();
        } catch (err) {
            console.error(`[Dashboard] Chart "${canvasId}" failed to render:`, err);
            const msg = document.createElement('div');
            msg.className = 'text-danger small text-center py-4';
            msg.textContent = 'Chart failed to load — check console (F12)';
            canvas.replaceWith(msg);
        }
    }

    // 1. Attendance Activity - Area Chart
    safeRenderChart('attendanceActivityChart', @json(count($dashboard['activityLabels']) > 0), () => {
        new Chart(document.getElementById('attendanceActivityChart'), {
            type: 'line',
            data: {
                labels: @json($dashboard['activityLabels']),
                datasets: [
                    {
                        label: 'Hours Worked',
                        data: @json($dashboard['activityHours']),
                        borderColor: palette.blue,
                        backgroundColor: 'rgba(37,99,235,0.10)',
                        fill: true, tension: 0.4, pointRadius: 2, borderWidth: 2
                    },
                    {
                        label: 'Check-ins',
                        data: @json($dashboard['activityCheckins']),
                        borderColor: palette.green,
                        backgroundColor: 'rgba(22,163,74,0.10)',
                        fill: true, tension: 0.4, pointRadius: 2, borderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true } } },
                scales: { y: { grid: { color:'#F1F5F9' } }, x: { grid: { display:false } } }
            }
        });
    });

    // 2. Employee / Personal Status Donut
    @if($primaryRole === 'employee')
        safeRenderChart('employeeStatusDonut', true, () => {
            new Chart(document.getElementById('employeeStatusDonut'), {
                type: 'doughnut',
                data: {
                    labels: ['Present Days','Absent Days','Leave Days'],
                    datasets: [{
                        data: [{{ $dashboard['myAttendanceThisMonth'] }}, {{ $dashboard['myAbsentDaysThisMonth'] }}, {{ $dashboard['myLeaveDaysThisMonth'] }}],
                        backgroundColor: [palette.green, palette.red, palette.amber],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true, cutout: '72%',
                    plugins: { legend: { display: false } }
                },
                plugins: [{
                    id: 'centerText',
                    afterDraw(chart) {
                        const {ctx, chartArea:{width,height,left,top}} = chart;
                        ctx.save();
                        ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
                        ctx.font = '700 20px sans-serif'; ctx.fillStyle = '#1E293B';
                        ctx.fillText('{{ $dashboard['myAttendancePct'] }}%', left + width/2, top + height/2 - 8);
                        ctx.font = '600 10px sans-serif'; ctx.fillStyle = '#94A3B8';
                        ctx.fillText('MONTH', left + width/2, top + height/2 + 12);
                        ctx.restore();
                    }
                }]
            });
        });
    @else
        safeRenderChart('employeeStatusDonut', @json(($dashboard['totalEmployees'] ?? 0) > 0), () => {
            new Chart(document.getElementById('employeeStatusDonut'), {
                type: 'doughnut',
                data: {
                    labels: ['Present','Absent','On Leave'],
                    datasets: [{
                        data: [{{ $dashboard['presentToday'] }}, {{ $dashboard['absentToday'] }}, {{ $dashboard['onLeaveToday'] }}],
                        backgroundColor: [palette.green, palette.red, palette.amber],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true, cutout: '72%',
                    plugins: { legend: { display: false } }
                },
                plugins: [{
                    id: 'centerText',
                    afterDraw(chart) {
                        const {ctx, chartArea:{width,height,left,top}} = chart;
                        ctx.save();
                        ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
                        ctx.font = '700 22px sans-serif'; ctx.fillStyle = '#1E293B';
                        ctx.fillText('{{ $dashboard['totalEmployees'] }}', left + width/2, top + height/2 - 8);
                        ctx.font = '600 10px sans-serif'; ctx.fillStyle = '#94A3B8';
                        ctx.fillText('{{ $primaryRole === "manager" ? "TEAM" : "STAFF" }}', left + width/2, top + height/2 + 12);
                        ctx.restore();
                    }
                }]
            });
        });
    @endif

    // 3. Daily Attendance Bar
    safeRenderChart('dailyAttendanceChart', @json(count($dashboard['dailyLabels']) > 0), () => {
        new Chart(document.getElementById('dailyAttendanceChart'), {
            type: 'bar',
            data: {
                labels: @json($dashboard['dailyLabels']),
                datasets: [
                    { label: 'Present', data: @json($dashboard['dailyPresent']), backgroundColor: '#60A5FA', borderRadius: 4 },
                    { label: 'Absent', data: @json($dashboard['dailyAbsent']), backgroundColor: '#1D4ED8', borderRadius: 4 }
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { position:'bottom', labels:{boxWidth:10, usePointStyle:true} } },
                scales: { y: { grid:{color:'#F1F5F9'} }, x: { grid:{display:false} } }
            }
        });
    });

    // 4. Leave Priority / Status Donut
    @if($primaryRole === 'employee')
        safeRenderChart('leavePriorityDonut', @json(($dashboard['leaveApprovedTotal'] + $dashboard['leavePendingTotal']) > 0), () => {
            new Chart(document.getElementById('leavePriorityDonut'), {
                type: 'doughnut',
                data: {
                    labels: ['Approved','Pending'],
                    datasets: [{
                        data: [{{ $dashboard['leaveApprovedTotal'] }}, {{ $dashboard['leavePendingTotal'] }}],
                        backgroundColor: [palette.green, palette.amber],
                        borderWidth: 0
                    }]
                },
                options: { responsive:true, cutout:'72%', plugins:{legend:{position:'bottom', labels:{boxWidth:10,usePointStyle:true}}} },
                plugins: [{
                    id:'centerText2',
                    afterDraw(chart){
                        const {ctx, chartArea:{width,height,left,top}} = chart;
                        ctx.save(); ctx.textAlign='center'; ctx.textBaseline='middle';
                        ctx.font='700 22px sans-serif'; ctx.fillStyle='#1E293B';
                        ctx.fillText('{{ $dashboard['leaveApprovedTotal'] + $dashboard['leavePendingTotal'] }}', left+width/2, top+height/2-8);
                        ctx.font='600 9px sans-serif'; ctx.fillStyle='#94A3B8';
                        ctx.fillText('LEAVES', left+width/2, top+height/2+10);
                        ctx.restore();
                    }
                }]
            });
        });
    @else
        safeRenderChart('leavePriorityDonut', @json(($dashboard['leaveHigh'] + $dashboard['leaveMedium'] + $dashboard['leaveLow']) > 0), () => {
            new Chart(document.getElementById('leavePriorityDonut'), {
                type: 'doughnut',
                data: {
                    labels: ['High','Medium','Low'],
                    datasets: [{
                        data:[{{ $dashboard['leaveHigh'] }}, {{ $dashboard['leaveMedium'] }}, {{ $dashboard['leaveLow'] }}],
                        backgroundColor:[palette.red, palette.amber, palette.blue],
                        borderWidth:0
                    }]
                },
                options: { responsive:true, cutout:'72%', plugins:{legend:{position:'bottom', labels:{boxWidth:10,usePointStyle:true}}} },
                plugins: [{
                    id:'centerText2',
                    afterDraw(chart){
                        const {ctx, chartArea:{width,height,left,top}} = chart;
                        ctx.save(); ctx.textAlign='center'; ctx.textBaseline='middle';
                        ctx.font='700 22px sans-serif'; ctx.fillStyle='#1E293B';
                        ctx.fillText('{{ $dashboard['leaveHigh'] + $dashboard['leaveMedium'] + $dashboard['leaveLow'] }}', left+width/2, top+height/2-8);
                        ctx.font='600 9px sans-serif'; ctx.fillStyle='#94A3B8';
                        ctx.fillText('TOTAL', left+width/2, top+height/2+10);
                        ctx.restore();
                    }
                }]
            });
        });
    @endif

    // 5. Department / Team Attendance Donut
    @if(count($dashboard['deptAttendance']) > 0)
        safeRenderChart('deptAttendanceDonut', true, () => {
            new Chart(document.getElementById('deptAttendanceDonut'), {
                type: 'doughnut',
                data: {
                    labels: @json(collect($dashboard['deptAttendance'])->pluck('name')),
                    datasets: [{
                        data: @json(collect($dashboard['deptAttendance'])->pluck('pct')),
                        backgroundColor: [palette.green, palette.blue, palette.purple, palette.amber, palette.teal, palette.red],
                        borderWidth: 0
                    }]
                },
                options: { responsive:true, cutout:'72%', plugins:{legend:{position:'bottom', labels:{boxWidth:10,usePointStyle:true, font:{size:9}}}} }
            });
        });
    @else
        safeRenderChart('deptAttendanceDonut', true, () => {
            new Chart(document.getElementById('deptAttendanceDonut'), {
                type: 'doughnut',
                data: {
                    labels: ['Present %', 'Remaining'],
                    datasets: [{
                        data: [{{ $dashboard['myAttendancePct'] }}, {{ max(100 - $dashboard['myAttendancePct'], 0) }}],
                        backgroundColor: [palette.green, '#E2E8F0'],
                        borderWidth: 0
                    }]
                },
                options: { responsive:true, cutout:'72%', plugins:{legend:{display:false}} },
                plugins: [{
                    id:'centerTextDept',
                    afterDraw(chart){
                        const {ctx, chartArea:{width,height,left,top}} = chart;
                        ctx.save(); ctx.textAlign='center'; ctx.textBaseline='middle';
                        ctx.font='700 22px sans-serif'; ctx.fillStyle='#1E293B';
                        ctx.fillText('{{ $dashboard['myAttendancePct'] }}%', left+width/2, top+height/2-8);
                        ctx.font='600 9px sans-serif'; ctx.fillStyle='#94A3B8';
                        ctx.fillText('ATTENDANCE', left+width/2, top+height/2+10);
                        ctx.restore();
                    }
                }]
            });
        });
    @endif

    // 6. Attendance Issues Analysis Bar
    safeRenderChart('issuesBar', @json(count($dashboard['issueTypes']) > 0), () => {
        new Chart(document.getElementById('issuesBar'), {
            type: 'bar',
            data: {
                labels: @json(collect($dashboard['issueTypes'])->pluck('name')),
                datasets: [{
                    data: @json(collect($dashboard['issueTypes'])->pluck('count')),
                    backgroundColor: [palette.amber, '#FB923C', palette.blue, palette.red, '#F472B6'],
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display:false } },
                scales: { y: { grid:{color:'#F1F5F9'} }, x: { grid:{display:false}, ticks:{font:{size:9}} } }
            }
        });
    });

    // 7. Hours Worked - Horizontal Bar
    safeRenderChart('hoursWorkedBar', @json(count($dashboard['hoursWorked']) > 0), () => {
        new Chart(document.getElementById('hoursWorkedBar'), {
            type: 'bar',
            data: {
                labels: @json(collect($dashboard['hoursWorked'])->pluck('name')),
                datasets: [{
                    data: @json(collect($dashboard['hoursWorked'])->pluck('hours')),
                    backgroundColor: palette.purple,
                    borderRadius: 4
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                return ' ' + ctx.parsed.x + ' hrs worked';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        min: 0,
                        grid: { color: '#F1F5F9' },
                        ticks: {
                            callback: function(val) { return val + ' h'; }
                        }
                    },
                    y: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endpush
@endsection