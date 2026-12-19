<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Timesheet;
use App\Models\Invoice;
use App\Models\Expense;
use App\Models\AdvanceRequest;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * ATTENDANCE MODEL:
 *   attendance_date (date), punch_at (datetime), punch_type (string),
 *   status (string), user_id, attendance_location_id, location, remarks.
 *
 * Scoping rules:
 *   - Admin: Full access to all data across the company (scopedUserIds = null).
 *   - Manager: Sees own data + data of employees who have his manager_id.
 *   - Employee: Sees own data only, but keeps the company-wide top performer chart.
 */
class DashboardController extends Controller
{
    private const PUNCH_IN_VALUES  = ['in', 'check_in', 'checkin', 'IN', 'Check In', 'CheckIn', 'clock_in'];
    private const PUNCH_OUT_VALUES = ['out', 'check_out', 'checkout', 'OUT', 'Check Out', 'CheckOut', 'clock_out'];
    private const LATE_STATUS_VALUES = ['late', 'Late', 'LATE'];
    private const HALF_DAY_STATUS_VALUES = ['half_day', 'Half Day', 'half day'];
    private const EARLY_LOGOUT_STATUS_VALUES = ['early_logout', 'early_leave', 'Early Logout'];

    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today();

        // 1. Determine Scope based on user role and manager hierarchy
        $scope = $this->determineScope($user);
        $primaryRole = $scope['role'];
        $scopedUserIds = $scope['scopedUserIds']; // null = all (admin), Collection = scoped IDs

        // 2. Fetch scoped dashboard stats
        $dashboard = $this->getDashboardStats($user, $today, $scopedUserIds, $primaryRole, $scope['subordinateIds'] ?? null);

        $data = [
            'primaryRole' => $primaryRole,
            'dashboard'   => $dashboard,
            // Maintain role keys for backward compatibility in views
            $primaryRole  => $dashboard,
        ];

        if ($primaryRole === 'admin' && !isset($data['admin'])) {
            $data['admin'] = $dashboard;
        }

        return view('dashboard.index', $data);
    }

    /**
     * AJAX endpoint for Attendance Activity range switcher (7 / 14 / 30 days),
     * strictly scoped by the logged-in user's role.
     */
    public function getDashboardData(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();
        $scope = $this->determineScope($user);
        $scopedUserIds = $scope['scopedUserIds'];

        $days = (int) $request->integer('days', 7);
        if (!in_array($days, [7, 14, 30], true)) {
            $days = 7;
        }

        $labels = [];
        $checkins = [];
        $hours = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $day = $today->copy()->subDays($i);
            $labels[] = $days <= 7 ? $day->format('D') : $day->format('d M');
            $checkins[] = $this->presentCount($day, $scopedUserIds);
            $hours[] = $this->totalHoursWorked($day, $scopedUserIds);
        }

        return response()->json([
            'days'     => $days,
            'role'     => $scope['role'],
            'labels'   => $labels,
            'checkins' => $checkins,
            'hours'    => $hours,
        ]);
    }

    /**
     * Determines user role and scoped user IDs:
     * - admin: access to all data (scopedUserIds = null)
     * - manager: own data + data of employees where manager_id = user->id
     * - employee: own data only (scopedUserIds = [user->id])
     */
    private function determineScope($user): array
    {
        // 1. Admin: access to all data
        if ($user->hasRole('admin')) {
            return [
                'role'           => 'admin',
                'scopedUserIds'  => null,
                'subordinateIds' => null,
            ];
        }

        // 2. Manager: check 'manager' role or existence of reporting subordinates
        $managerCol = $this->resolveColumn('users', ['manager_id', 'reporting_to', 'manager'], 'manager_id');
        $subordinates = $managerCol
            ? User::where($managerCol, $user->id)->pluck('id')
            : collect();

        if ($user->hasRole('manager') || $subordinates->isNotEmpty()) {
            // Manager sees their own data AND data of employees who have his manager id
            $scopedUserIds = $subordinates->push($user->id)->unique()->values();

            return [
                'role'           => 'manager',
                'scopedUserIds'  => $scopedUserIds,
                'subordinateIds' => $subordinates->filter(fn ($id) => $id != $user->id)->values(),
            ];
        }

        // 3. HR (if assigned and not admin/manager): company-wide visibility
        if ($user->hasRole('hr')) {
            return [
                'role'           => 'hr',
                'scopedUserIds'  => null,
                'subordinateIds' => null,
            ];
        }

        // 4. Default: Employee (can see their own data only, but keeps the top performer chart)
        return [
            'role'           => 'employee',
            'scopedUserIds'  => collect([$user->id]),
            'subordinateIds' => collect(),
        ];
    }

    private function resolveColumn(string $table, array $candidates, ?string $default = null): ?string
    {
        if (!Schema::hasTable($table)) {
            return $default;
        }
        foreach ($candidates as $col) {
            if (Schema::hasColumn($table, $col)) {
                return $col;
            }
        }
        return $default;
    }

    private function safeCount(\Closure $cb, string $ctx = ''): int
    {
        try {
            return (int) $cb();
        } catch (\Throwable $e) {
            Log::warning("Dashboard safeCount failed [{$ctx}]: " . $e->getMessage());
            return 0;
        }
    }

    private function safeGet(\Closure $cb, string $ctx = '')
    {
        try {
            return $cb();
        } catch (\Throwable $e) {
            Log::warning("Dashboard safeGet failed [{$ctx}]: " . $e->getMessage());
            return collect();
        }
    }

    private function safeArray(\Closure $cb, string $ctx = ''): array
    {
        try {
            return $cb();
        } catch (\Throwable $e) {
            Log::warning("Dashboard safeArray failed [{$ctx}]: " . $e->getMessage());
            return [];
        }
    }

    /* -------------------------------------------------------------------
     |  ATTENDANCE HELPERS (punch-log aware, scoped by user IDs)
     |----------------------------------------------------------------- */

    private function presentUserIds(Carbon $date, ?Collection $scopedUserIds = null)
    {
        $q = Attendance::whereDate('attendance_date', $date);
        if ($scopedUserIds !== null) {
            $q->whereIn('user_id', $scopedUserIds);
        }
        return $q->distinct()->pluck('user_id');
    }

    private function presentCount(Carbon $date, ?Collection $scopedUserIds = null): int
    {
        return $this->safeCount(fn () => $this->presentUserIds($date, $scopedUserIds)->count(), 'attendance.presentCount');
    }

    /**
     * Calculates hours worked per user on a given date.
     * Guaranteed non-negative using abs() and max(0, ...).
     */
    private function hoursWorkedByUser(Carbon $date, ?Collection $scopedUserIds = null)
    {
        $q = Attendance::whereDate('attendance_date', $date);
        if ($scopedUserIds !== null) {
            $q->whereIn('user_id', $scopedUserIds);
        }
        $rows = $q->select('user_id', 'punch_type', 'punch_at')->get();

        $byUser = [];
        foreach ($rows->groupBy('user_id') as $userId => $punches) {
            $firstIn = $punches->whereIn('punch_type', self::PUNCH_IN_VALUES)->min('punch_at');
            $lastOut = $punches->whereIn('punch_type', self::PUNCH_OUT_VALUES)->max('punch_at');

            if ($firstIn && $lastOut) {
                try {
                    $minutes = abs(Carbon::parse($firstIn)->diffInMinutes(Carbon::parse($lastOut)));
                    $byUser[$userId] = max(0, round($minutes / 60, 2));
                } catch (\Throwable $e) {
                    // skip unparseable
                }
            } elseif ($firstIn && $date->isToday()) {
                // If checked in today without checkout yet, calculate active time up to now
                try {
                    $minutes = abs(Carbon::parse($firstIn)->diffInMinutes(Carbon::now()));
                    $byUser[$userId] = max(0, min(round($minutes / 60, 2), 24.0));
                } catch (\Throwable $e) {}
            }
        }

        return collect($byUser);
    }

    private function totalHoursWorked(Carbon $date, ?Collection $scopedUserIds = null): int
    {
        return $this->safeCount(fn () => (int) round($this->hoursWorkedByUser($date, $scopedUserIds)->sum()), 'attendance.totalHours');
    }

    private function lateCount(Carbon $date, ?Collection $scopedUserIds = null): int
    {
        return $this->safeCount(function () use ($date, $scopedUserIds) {
            $q = Attendance::whereDate('attendance_date', $date)
                ->whereIn('punch_type', self::PUNCH_IN_VALUES)
                ->whereIn('status', self::LATE_STATUS_VALUES);
            if ($scopedUserIds !== null) {
                $q->whereIn('user_id', $scopedUserIds);
            }
            return $q->count();
        }, 'attendance.lateCount');
    }

    /* ===================================================================
     |  SCOPED DASHBOARD STATS GENERATION
     |=================================================================== */
    private function getDashboardStats($user, Carbon $today, ?Collection $scopedUserIds, string $primaryRole, ?Collection $subordinateIds = null): array
    {
        $weekAgo = $today->copy()->subDays(6);
        $monthStart = $today->copy()->startOfMonth();
        $workingDaysMonth = max($today->diffInWeekdays($monthStart) + 1, 1);

        $deptCol = $this->resolveColumn('users', ['department', 'department_name']);
        $deptIdCol = $this->resolveColumn('users', ['department_id']);
        $nameCol = $this->resolveColumn('users', ['name'], 'name');
        $managerCol = $this->resolveColumn('users', ['manager_id', 'reporting_to', 'manager'], 'manager_id');

        $lrFromCol    = $this->resolveColumn('leave_requests', ['start_date', 'from_date', 'leave_from', 'from']);
        $lrToCol      = $this->resolveColumn('leave_requests', ['end_date', 'to_date', 'leave_to', 'to']);
        $lrStatusCol  = $this->resolveColumn('leave_requests', ['status', 'leave_status'], 'status');
        $lrPriorityCol = $this->resolveColumn('leave_requests', ['priority', 'urgency']);
        $lrUserCol    = $this->resolveColumn('leave_requests', ['created_by', 'user_id'], 'created_by');

        $tsStatusCol  = $this->resolveColumn('timesheets', ['status'], 'status');
        $tsUserCol    = $this->resolveColumn('timesheets', ['user_id', 'created_by'], 'user_id');

        $ticketStatusCol = $this->resolveColumn('tickets', ['status'], 'status');
        $ticketUserCol   = $this->resolveColumn('tickets', ['requester_id', 'user_id', 'created_by'], 'requester_id');

        // ---- 1. Top-Level Entity Counts ---------------------------------------
        if ($scopedUserIds === null) {
            // Admin: All users in the company
            $totalEmployees = $this->safeCount(fn () => User::count(), 'stats.totalEmployees');
            $roleCount = $this->safeCount(fn () => Schema::hasTable('roles') ? DB::table('roles')->count() : 0, 'stats.roles');
            $departmentCount = $this->safeCount(function () use ($deptCol, $deptIdCol) {
                if (Schema::hasTable('departments')) {
                    return DB::table('departments')->count();
                }
                if ($deptCol) {
                    return User::whereNotNull($deptCol)->distinct()->count($deptCol);
                }
                return 0;
            }, 'stats.departments');
        } elseif ($primaryRole === 'manager') {
            // Manager: Total team members (reporting employees + manager)
            $totalEmployees = $scopedUserIds->count();
            $roleCount = 1;
            $departmentCount = $this->safeCount(function () use ($deptCol, $deptIdCol, $scopedUserIds) {
                if ($deptCol) {
                    return User::whereIn('id', $scopedUserIds)->whereNotNull($deptCol)->distinct()->count($deptCol);
                }
                return 1;
            }, 'stats.departments');
        } else {
            // Employee: Self
            $totalEmployees = 1;
            $roleCount = 1;
            $departmentCount = 1;
        }

        // ---- 2. Attendance & Presence Today -----------------------------------
        $presentToday = $this->presentCount($today, $scopedUserIds);
        $lateToday = $this->lateCount($today, $scopedUserIds);
        $onTimeToday = max($presentToday - $lateToday, 0);

        // Leaves today within scope
        $onLeaveToday = $this->safeCount(function () use ($today, $lrFromCol, $lrToCol, $lrStatusCol, $lrUserCol, $scopedUserIds) {
            $q = LeaveRequest::where($lrStatusCol, 'approved')
                ->when($lrFromCol, fn ($query) => $query->whereDate($lrFromCol, '<=', $today))
                ->when($lrToCol, fn ($query) => $query->whereDate($lrToCol, '>=', $today));
            if ($scopedUserIds !== null && $lrUserCol) {
                $q->whereIn($lrUserCol, $scopedUserIds);
            }
            return $q->count();
        }, 'stats.onLeaveToday');

        $leavePendingTotal = $this->safeCount(function () use ($lrStatusCol, $lrUserCol, $scopedUserIds) {
            $q = LeaveRequest::whereIn($lrStatusCol, ['pending', 'submitted']);
            if ($scopedUserIds !== null && $lrUserCol) {
                $q->whereIn($lrUserCol, $scopedUserIds);
            }
            return $q->count();
        }, 'stats.leavePending');

        $leaveApprovedTotal = $this->safeCount(function () use ($lrStatusCol, $lrUserCol, $scopedUserIds) {
            $q = LeaveRequest::where($lrStatusCol, 'approved');
            if ($scopedUserIds !== null && $lrUserCol) {
                $q->whereIn($lrUserCol, $scopedUserIds);
            }
            return $q->count();
        }, 'stats.leaveApproved');

        $notMarked = max($totalEmployees - $presentToday - $onLeaveToday, 0);
        $absentToday = $notMarked;

        $missedPunchToday = 0;
        $alertsToday = $lateToday + $missedPunchToday;

        $alertsThisWeek = $this->safeCount(function () use ($weekAgo, $today, $scopedUserIds) {
            $q = Attendance::whereBetween('attendance_date', [$weekAgo, $today])
                ->whereIn('punch_type', self::PUNCH_IN_VALUES)
                ->whereIn('status', array_merge(self::LATE_STATUS_VALUES, self::HALF_DAY_STATUS_VALUES, self::EARLY_LOGOUT_STATUS_VALUES));
            if ($scopedUserIds !== null) {
                $q->whereIn('user_id', $scopedUserIds);
            }
            return $q->count();
        }, 'stats.alertsWeek');

        $unresolvedAlerts = $leavePendingTotal + $missedPunchToday;

        // ---- 3. Attendance Activity Chart (Last 7 Days) ------------------------
        $activityLabels = [];
        $activityCheckins = [];
        $activityHours = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = $today->copy()->subDays($i);
            $activityLabels[] = $day->format('D');
            $activityCheckins[] = $this->presentCount($day, $scopedUserIds);
            $activityHours[] = $this->totalHoursWorked($day, $scopedUserIds);
        }

        // ---- 4. TOP PERFORMERS (Attendance % this month, Top 6) ----------------
        // CRITICAL: Company-wide leaderboard so all users can see top performers.
        $topPerformers = $this->safeArray(function () use ($deptCol, $deptIdCol, $nameCol, $today, $workingDaysMonth) {
            $monthStart = $today->copy()->startOfMonth();

            $rows = Attendance::select('user_id', DB::raw('COUNT(DISTINCT attendance_date) as present_days'))
                ->whereBetween('attendance_date', [$monthStart, $today])
                ->groupBy('user_id')
                ->orderByDesc('present_days')
                ->take(6)
                ->get();

            $out = [];
            foreach ($rows as $row) {
                $u = User::find($row->user_id);
                if (!$u) continue;

                $dept = $deptCol ? ($u->{$deptCol} ?? '—') : '—';
                if ($dept === '—' && $deptIdCol && Schema::hasTable('departments')) {
                    $dept = DB::table('departments')->where('id', $u->{$deptIdCol})->value('name') ?? '—';
                }

                $pct = min(round(($row->present_days / $workingDaysMonth) * 100), 100);
                $out[] = [
                    'id'   => $u->id,
                    'name' => $u->{$nameCol} ?? 'Employee',
                    'dept' => $dept,
                    'pct'  => $pct,
                ];
            }
            return $out;
        }, 'stats.topPerformers');

        // ---- 5. Attendance Issues Breakdown (Last 7 Days) ----------------------
        $lateThisWeek = $this->safeCount(function () use ($weekAgo, $today, $scopedUserIds) {
            $q = Attendance::whereBetween('attendance_date', [$weekAgo, $today])
                ->whereIn('punch_type', self::PUNCH_IN_VALUES)
                ->whereIn('status', self::LATE_STATUS_VALUES);
            if ($scopedUserIds !== null) {
                $q->whereIn('user_id', $scopedUserIds);
            }
            return $q->count();
        }, 'stats.issue.late');

        $earlyLogoutThisWeek = $this->safeCount(function () use ($weekAgo, $today, $scopedUserIds) {
            $q = Attendance::whereBetween('attendance_date', [$weekAgo, $today])
                ->whereIn('punch_type', self::PUNCH_OUT_VALUES)
                ->whereIn('status', self::EARLY_LOGOUT_STATUS_VALUES);
            if ($scopedUserIds !== null) {
                $q->whereIn('user_id', $scopedUserIds);
            }
            return $q->count();
        }, 'stats.issue.earlyLogout');

        $halfDayThisWeek = $this->safeCount(function () use ($weekAgo, $today, $scopedUserIds) {
            $q = Attendance::whereBetween('attendance_date', [$weekAgo, $today])
                ->whereIn('status', self::HALF_DAY_STATUS_VALUES);
            if ($scopedUserIds !== null) {
                $q->whereIn('user_id', $scopedUserIds);
            }
            return $q->distinct('attendance_date')->count();
        }, 'stats.issue.halfDay');

        $unapprovedLeave = $this->safeCount(function () use ($weekAgo, $today, $scopedUserIds, $lrFromCol, $lrStatusCol, $lrUserCol) {
            $q = LeaveRequest::when($lrFromCol, fn ($query) => $query->whereBetween($lrFromCol, [$weekAgo, $today]))
                ->whereIn($lrStatusCol, ['rejected', 'cancelled']);
            if ($scopedUserIds !== null && $lrUserCol) {
                $q->whereIn($lrUserCol, $scopedUserIds);
            }
            return $q->count();
        }, 'stats.issue.unapprovedLeave');

        $issueTypes = [
            ['name' => 'Late Login', 'count' => $lateThisWeek],
            ['name' => 'Early Logout', 'count' => $earlyLogoutThisWeek],
            ['name' => 'Half Day', 'count' => $halfDayThisWeek],
            ['name' => 'Unapproved Leave', 'count' => $unapprovedLeave],
        ];
        $issueMax = max(array_map(fn ($i) => $i['count'], $issueTypes) ?: [1]) ?: 1;
        foreach ($issueTypes as &$it) {
            $it['pct'] = round(($it['count'] / $issueMax) * 100);
        }
        unset($it);

        // ---- 6. Leave Priority Split (Scoped) ----------------------------------
        $leaveHigh = $leaveMedium = $leaveLow = 0;
        if ($lrPriorityCol) {
            $leaveHigh = $this->safeCount(function () use ($lrStatusCol, $lrPriorityCol, $lrUserCol, $scopedUserIds) {
                $q = LeaveRequest::whereIn($lrStatusCol, ['pending', 'submitted'])->where($lrPriorityCol, 'high');
                if ($scopedUserIds !== null && $lrUserCol) $q->whereIn($lrUserCol, $scopedUserIds);
                return $q->count();
            }, 'stats.leaveHigh');

            $leaveMedium = $this->safeCount(function () use ($lrStatusCol, $lrPriorityCol, $lrUserCol, $scopedUserIds) {
                $q = LeaveRequest::whereIn($lrStatusCol, ['pending', 'submitted'])->where($lrPriorityCol, 'medium');
                if ($scopedUserIds !== null && $lrUserCol) $q->whereIn($lrUserCol, $scopedUserIds);
                return $q->count();
            }, 'stats.leaveMedium');

            $leaveLow = $this->safeCount(function () use ($lrStatusCol, $lrPriorityCol, $lrUserCol, $scopedUserIds) {
                $q = LeaveRequest::whereIn($lrStatusCol, ['pending', 'submitted'])->where($lrPriorityCol, 'low');
                if ($scopedUserIds !== null && $lrUserCol) $q->whereIn($lrUserCol, $scopedUserIds);
                return $q->count();
            }, 'stats.leaveLow');
        } elseif ($lrFromCol && $lrToCol) {
            $pending = $this->safeGet(function () use ($lrStatusCol, $lrFromCol, $lrToCol, $lrUserCol, $scopedUserIds) {
                $q = LeaveRequest::whereIn($lrStatusCol, ['pending', 'submitted']);
                if ($scopedUserIds !== null && $lrUserCol) $q->whereIn($lrUserCol, $scopedUserIds);
                return $q->get([$lrFromCol, $lrToCol]);
            }, 'stats.leavePendingList');

            foreach ($pending as $lr) {
                try {
                    $days = Carbon::parse($lr->{$lrToCol})->diffInDays(Carbon::parse($lr->{$lrFromCol})) + 1;
                } catch (\Throwable $e) {
                    $days = 1;
                }
                if ($days > 3) $leaveHigh++;
                elseif ($days > 1) $leaveMedium++;
                else $leaveLow++;
            }
        }

        // ---- 7. Department / Team Attendance Donut -----------------------------
        $deptAttendance = $this->safeArray(function () use ($deptCol, $deptIdCol, $nameCol, $today, $scopedUserIds, $primaryRole) {
            if ($primaryRole === 'admin' || $scopedUserIds === null) {
                // Admin: present % across departments
                if (!$deptCol && !$deptIdCol) return [];
                $depts = $deptCol
                    ? User::whereNotNull($deptCol)->distinct()->pluck($deptCol)
                    : (Schema::hasTable('departments') ? DB::table('departments')->pluck('name', 'id') : collect());

                $presentIds = $this->presentUserIds($today, null);
                $out = [];
                foreach ($depts as $key => $deptName) {
                    $userIds = $deptCol
                        ? User::where($deptCol, $deptName)->pluck('id')
                        : User::where($deptIdCol, $key)->pluck('id');
                    $total = $userIds->count();
                    if ($total === 0) continue;
                    $present = $userIds->intersect($presentIds)->count();
                    $out[] = ['name' => $deptName, 'pct' => round(($present / $total) * 100)];
                }
                return array_slice($out, 0, 6);
            }

            if ($primaryRole === 'manager') {
                // Manager: breakdown of attendance % per team member this month
                $monthStart = $today->copy()->startOfMonth();
                $workingDays = max($today->diffInWeekdays($monthStart) + 1, 1);
                $out = [];
                foreach ($scopedUserIds as $uid) {
                    $u = User::find($uid);
                    if (!$u) continue;
                    $pDays = Attendance::where('user_id', $uid)
                        ->whereBetween('attendance_date', [$monthStart, $today])
                        ->distinct('attendance_date')
                        ->count('attendance_date');
                    $pct = min(round(($pDays / $workingDays) * 100), 100);
                    $out[] = ['name' => $u->{$nameCol} ?? 'Member', 'pct' => $pct];
                }
                return array_slice($out, 0, 6);
            }

            return [];
        }, 'stats.deptAttendance');

        // ---- 8. Daily Attendance (Last 7 Days) ----------------------------------
        $dailyLabels = [];
        $dailyPresent = [];
        $dailyAbsent = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = $today->copy()->subDays($i);
            $dailyLabels[] = $day->format('m-d');
            $p = $this->presentCount($day, $scopedUserIds);
            $dailyPresent[] = $p;
            $dailyAbsent[] = max($totalEmployees - $p, 0);
        }

        // ---- 9. Top Employees by Hours Worked (Today) --------------------------
        // Fixed: Always positive, sorted descending with proper abs() computation
        $hoursWorked = $this->safeArray(function () use ($today, $nameCol, $scopedUserIds, $primaryRole, $user) {
            if ($primaryRole === 'employee') {
                // For employee: daily hours worked over past 6 days
                $out = [];
                for ($i = 5; $i >= 0; $i--) {
                    $d = $today->copy()->subDays($i);
                    $byU = $this->hoursWorkedByUser($d, $scopedUserIds);
                    $hrs = (float) $byU->get($user->id, 0);
                    $out[] = ['name' => $d->format('D, d M'), 'hours' => max(0, $hrs)];
                }
                return $out;
            }

            // Admin & Manager: Hours worked today
            $byUser = $this->hoursWorkedByUser($today, $scopedUserIds)->sortDesc()->take(6);
            $out = [];
            foreach ($byUser as $userId => $hrs) {
                $u = User::find($userId);
                $out[] = ['name' => $u->{$nameCol} ?? 'Employee', 'hours' => max(0, (float) $hrs)];
            }
            return $out;
        }, 'stats.hoursWorked');

        // ---- 10. RECENT ACTIVITY FEED ------------------------------------------
        // Requirement:
        // - Admin: sees all records of the CURRENT DAY ($today).
        // - Non-admin: shows present members of logged-in user's team AND where they are manager (current day).
        if ($primaryRole === 'admin') {
            // Admin: All records of current day
            $recentActivityTotal = $this->safeCount(fn () => Attendance::whereDate('attendance_date', $today)->count(), 'admin.recentActivityTotal');

            $recentActivity = $this->safeArray(function () use ($nameCol, $today) {
                $rows = Attendance::whereDate('attendance_date', $today)
                    ->latest('punch_at')
                    ->take(50)
                    ->get();

                $out = [];
                foreach ($rows as $r) {
                    $u = User::find($r->user_id);
                    $label = in_array($r->punch_type, self::PUNCH_IN_VALUES) ? 'checked_in'
                        : (in_array($r->punch_type, self::PUNCH_OUT_VALUES) ? 'checked_out' : ($r->punch_type ?? 'punch'));
                    $out[] = [
                        'emp'      => $u->{$nameCol} ?? 'Employee',
                        'type'     => $label,
                        'time'     => $r->punch_at ? Carbon::parse($r->punch_at)->diffForHumans() : '',
                        'raw_time' => $r->punch_at ? Carbon::parse($r->punch_at)->format('h:i A') : '',
                        'tag'      => null,
                    ];
                }
                return $out;
            }, 'admin.recentActivity');
        } else {
            // Non-admin: Present members of logged in user's team AND where they are manager
            $teamUserIds = $user->team_id ? User::where('team_id', $user->team_id)->pluck('id') : collect();
            $managedUserIds = $managerCol ? User::where($managerCol, $user->id)->pluck('id') : collect();

            $relevantUserIds = $teamUserIds
                ->merge($managedUserIds)
                ->push($user->id)
                ->unique()
                ->values();

            // Find which relevant members are present today
            $presentMembersToday = Attendance::whereDate('attendance_date', $today)
                ->whereIn('user_id', $relevantUserIds)
                ->distinct()
                ->pluck('user_id');

            // Total present members in team & managed group today
            $recentActivityTotal = $presentMembersToday->count();

            $recentActivity = $this->safeArray(function () use ($nameCol, $today, $presentMembersToday, $user, $managedUserIds, $teamUserIds) {
                $rows = Attendance::whereDate('attendance_date', $today)
                    ->whereIn('user_id', $presentMembersToday)
                    ->latest('punch_at')
                    ->take(50)
                    ->get();

                $out = [];
                foreach ($rows as $r) {
                    $u = User::find($r->user_id);
                    $label = in_array($r->punch_type, self::PUNCH_IN_VALUES) ? 'checked_in'
                        : (in_array($r->punch_type, self::PUNCH_OUT_VALUES) ? 'checked_out' : ($r->punch_type ?? 'punch'));

                    $tag = null;
                    if ($r->user_id == $user->id) {
                        $tag = 'You';
                    } elseif ($managedUserIds->contains($r->user_id)) {
                        $tag = 'Report';
                    } elseif ($teamUserIds->contains($r->user_id)) {
                        $tag = 'Team';
                    }

                    $out[] = [
                        'emp'      => $u->{$nameCol} ?? 'Employee',
                        'type'     => $label,
                        'time'     => $r->punch_at ? Carbon::parse($r->punch_at)->diffForHumans() : '',
                        'raw_time' => $r->punch_at ? Carbon::parse($r->punch_at)->format('h:i A') : '',
                        'tag'      => $tag,
                    ];
                }
                return $out;
            }, 'nonAdmin.recentActivity');
        }

        // ---- 11. Role-Specific Details ----------------------------------------
        // Employee specifics:
        $myAttendanceThisMonth = $this->safeCount(fn () => Attendance::where('user_id', $user->id)
            ->whereBetween('attendance_date', [$monthStart, $today])
            ->distinct('attendance_date')->count('attendance_date'), 'employee.attendance');

        $myAttendancePct = min(round(($myAttendanceThisMonth / $workingDaysMonth) * 100), 100);

        $myPunchToday = Attendance::where('user_id', $user->id)
            ->whereDate('attendance_date', $today)
            ->orderBy('punch_at')
            ->get();
        $myFirstIn = $myPunchToday->whereIn('punch_type', self::PUNCH_IN_VALUES)->min('punch_at');
        $myLastOut = $myPunchToday->whereIn('punch_type', self::PUNCH_OUT_VALUES)->max('punch_at');
        $myHoursToday = 0;
        if ($myFirstIn && $myLastOut) {
            try {
                $myHoursToday = max(0, round(abs(Carbon::parse($myFirstIn)->diffInMinutes(Carbon::parse($myLastOut))) / 60, 1));
            } catch (\Throwable $e) {}
        } elseif ($myFirstIn && $today->isToday()) {
            try {
                $myHoursToday = max(0, round(abs(Carbon::parse($myFirstIn)->diffInMinutes(Carbon::now())) / 60, 1));
            } catch (\Throwable $e) {}
        }

        $myPendingLeave = $this->safeCount(fn () => LeaveRequest::when($lrUserCol, fn ($q) => $q->where($lrUserCol, $user->id))
            ->whereIn($lrStatusCol, ['pending', 'submitted'])->count(), 'employee.leave');

        $myPendingTimesheet = $this->safeCount(fn () => Timesheet::when($tsUserCol, fn ($q) => $q->where($tsUserCol, $user->id))
            ->whereIn($tsStatusCol, ['draft', 'submitted'])->count(), 'employee.timesheet');

        $myOpenTickets = $this->safeCount(fn () => Ticket::when($ticketUserCol, fn ($q) => $q->where($ticketUserCol, $user->id))
            ->whereIn($ticketStatusCol, ['open', 'pending'])->count(), 'employee.tickets');

        $myLeaveDaysThisMonth = $this->safeCount(fn () => LeaveRequest::when($lrUserCol, fn ($q) => $q->where($lrUserCol, $user->id))
            ->where($lrStatusCol, 'approved')
            ->when($lrFromCol, fn ($q) => $q->whereDate($lrFromCol, '<=', $today))
            ->when($lrToCol, fn ($q) => $q->whereDate($lrToCol, '>=', $monthStart))
            ->count(), 'employee.leaveDays');
        $myAbsentDaysThisMonth = max($workingDaysMonth - $myAttendanceThisMonth - $myLeaveDaysThisMonth, 0);

        $myRecentLeaves = collect();
        if ($primaryRole === 'employee') {
            $myRecentLeaves = $this->safeGet(function () use ($user, $lrUserCol) {
                return LeaveRequest::when($lrUserCol, fn ($q) => $q->where($lrUserCol, $user->id))->latest()->take(5)->get();
            }, 'employee.myRecentLeaves');
        }

        // Manager specifics:
        $pendingTeamLeaves = collect();
        $pendingTeamTimesheets = 0;
        if ($primaryRole === 'manager' && $subordinateIds && $subordinateIds->isNotEmpty()) {
            $pendingTeamLeaves = $this->safeGet(function () use ($subordinateIds, $lrStatusCol, $lrUserCol) {
                $q = LeaveRequest::whereIn($lrUserCol, $subordinateIds)
                    ->whereIn($lrStatusCol, ['pending', 'submitted'])
                    ->latest()
                    ->take(5);
                if (method_exists(LeaveRequest::class, 'user')) {
                    $q->with('user');
                }
                return $q->get();
            }, 'manager.pendingTeamLeaves');

            $pendingTeamTimesheets = $this->safeCount(function () use ($subordinateIds, $tsStatusCol, $tsUserCol) {
                return Timesheet::whereIn($tsUserCol, $subordinateIds)
                    ->whereIn($tsStatusCol, ['submitted', 'pending'])
                    ->count();
            }, 'manager.pendingTeamTimesheets');
        }

        // Admin specifics (Biometric Device Health):
        $devicesTable = Schema::hasTable('devices') ? 'devices' : (Schema::hasTable('mdm_devices') ? 'mdm_devices' : null);
        $totalDevices = 0;
        $activeDevices = 0;
        $offlineDevices = 0;
        if ($devicesTable) {
            $heartbeatCol = $this->resolveColumn($devicesTable, ['last_heartbeat_at', 'last_seen_at', 'updated_at']);
            $totalDevices = $this->safeCount(fn () => DB::table($devicesTable)->count(), 'admin.devices.total');
            if ($heartbeatCol) {
                $cutoff = Carbon::now()->subMinutes(15);
                $activeDevices = $this->safeCount(fn () => DB::table($devicesTable)->where($heartbeatCol, '>=', $cutoff)->count(), 'admin.devices.active');
            }
            $offlineDevices = max($totalDevices - $activeDevices, 0);
        }
        $activePct = $totalDevices > 0 ? round(($activeDevices / $totalDevices) * 100) : 0;

        // ---- 12. Status Percentages (Donut) -----------------------------------
        $statusDenominator = max($totalEmployees, 1);
        $presentPct = (int) round(($presentToday / $statusDenominator) * 100);
        $onLeavePct = (int) round(($onLeaveToday / $statusDenominator) * 100);
        $absentPct  = max(0, 100 - $presentPct - $onLeavePct);
        if ($totalEmployees === 0) {
            $presentPct = $absentPct = $onLeavePct = 0;
        }

        // ---- 13. Role-Wise Pending Approvals ----------------------------------
        $pendingApprovals = $this->buildRolePendingApprovals(
            $primaryRole,
            $user,
            $scopedUserIds,
            $subordinateIds,
            $leavePendingTotal,
            $pendingTeamLeaves->count(),
            $pendingTeamTimesheets,
            $myPendingLeave,
            $myPendingTimesheet,
            $myOpenTickets
        );
        $pendingApprovalsTotal = collect($pendingApprovals)->sum('count');

        // ---- 14. Upcoming Events (Birthdays, Anniversaries, Next Holiday) -----
        $upcomingEvents = $this->getUpcomingEvents($today, $scopedUserIds);

        return [
            'totalEmployees'      => $totalEmployees,
            'departmentCount'     => $departmentCount,
            'roleCount'           => $roleCount,
            'presentToday'        => $presentToday,
            'onTimeToday'         => $onTimeToday,
            'lateToday'           => $lateToday,
            'onLeaveToday'        => $onLeaveToday,
            'notMarked'           => $notMarked,
            'absentToday'         => $absentToday,
            'alertsToday'         => $alertsToday,
            'alertsThisWeek'      => $alertsThisWeek,
            'unresolvedAlerts'    => $unresolvedAlerts,
            'leaveApprovedTotal'  => $leaveApprovedTotal,
            'leavePendingTotal'   => $leavePendingTotal,

            'activityLabels'      => $activityLabels,
            'activityHours'       => $activityHours,
            'activityCheckins'    => $activityCheckins,

            'topPerformers'       => $topPerformers, // Company-wide leaderboard
            'issueTypes'          => $issueTypes,
            'leaveHigh'           => $leaveHigh,
            'leaveMedium'         => $leaveMedium,
            'leaveLow'            => $leaveLow,

            'recentActivity'      => $recentActivity,
            'recentActivityTotal' => $recentActivityTotal,

            'dailyLabels'         => $dailyLabels,
            'dailyPresent'        => $dailyPresent,
            'dailyAbsent'         => $dailyAbsent,

            'deptAttendance'      => $deptAttendance,
            'hoursWorked'         => $hoursWorked,

            // Employee specifics
            'myAttendancePct'        => $myAttendancePct,
            'myAttendanceThisMonth'  => $myAttendanceThisMonth,
            'myWorkingDaysMonth'     => $workingDaysMonth,
            'myFirstIn'              => $myFirstIn,
            'myLastOut'              => $myLastOut,
            'myHoursToday'           => $myHoursToday,
            'myPendingLeave'         => $myPendingLeave,
            'myPendingTimesheet'     => $myPendingTimesheet,
            'myOpenTickets'          => $myOpenTickets,
            'myLeaveDaysThisMonth'   => $myLeaveDaysThisMonth,
            'myAbsentDaysThisMonth'  => $myAbsentDaysThisMonth,
            'myRecentLeaves'         => $myRecentLeaves,

            // Manager specifics
            'subordinatesCount'      => $subordinateIds ? $subordinateIds->count() : 0,
            'pendingTeamLeaves'      => $pendingTeamLeaves,
            'pendingTeamTimesheets'  => $pendingTeamTimesheets,

            // Admin specifics
            'totalDevices'        => $totalDevices,
            'activeDevices'       => $activeDevices,
            'offlineDevices'      => $offlineDevices,
            'activePct'           => $activePct,

            // Command center additions
            'presentPct'            => $presentPct,
            'absentPct'             => $absentPct,
            'onLeavePct'            => $onLeavePct,
            'pendingApprovals'      => $pendingApprovals,
            'pendingApprovalsTotal' => $pendingApprovalsTotal,
            'upcomingEvents'        => $upcomingEvents,
        ];
    }

    /**
     * Role-wise pending approvals list for the dashboard panel.
     */
    private function buildRolePendingApprovals(
        string $primaryRole,
        $user,
        ?Collection $scopedUserIds,
        ?Collection $subordinateIds,
        int $leavePendingTotal,
        int $teamLeavePendingCount,
        int $pendingTeamTimesheets,
        int $myPendingLeave,
        int $myPendingTimesheet,
        int $myOpenTickets
    ): array {
        if ($primaryRole === 'admin' || $primaryRole === 'hr') {
            $deviceApprovals = $this->safeCount(function () {
                if (Schema::hasTable('biometric_users')) {
                    return DB::table('biometric_users')->whereNull('user_id')->count();
                }
                if (Schema::hasTable('attendance_requests')) {
                    return DB::table('attendance_requests')->whereIn('status', ['pending', 'submitted'])->count();
                }
                return 0;
            }, 'approvals.device');

            $faceApprovals = $this->safeCount(function () {
                if (Schema::hasTable('face_requests')) {
                    return DB::table('face_requests')->whereIn('status', ['pending', 'submitted'])->count();
                }
                return 0;
            }, 'approvals.face');

            return [
                [
                    'label' => 'Device Approvals',
                    'count' => $deviceApprovals,
                    'route' => route('biometric.index'),
                    'icon'  => 'fa-solid fa-tablet-screen-button',
                    'bg'    => '#eff6ff',
                    'color' => '#2563eb',
                ],
                [
                    'label' => 'Face Approvals',
                    'count' => $faceApprovals,
                    'route' => route('face-request.index'),
                    'icon'  => 'fa-regular fa-face-smile',
                    'bg'    => '#f5f3ff',
                    'color' => '#7c3aed',
                ],
                [
                    'label' => 'Leave Requests',
                    'count' => $leavePendingTotal,
                    'route' => route('leave-requests.manager'),
                    'icon'  => 'fa-regular fa-calendar-xmark',
                    'bg'    => '#fdf2f8',
                    'color' => '#db2777',
                ],
            ];
        }

        if ($primaryRole === 'manager') {
            $regularizePending = $this->safeCount(function () use ($subordinateIds) {
                if (!$subordinateIds || $subordinateIds->isEmpty()) {
                    return 0;
                }
                if (Schema::hasTable('attendance_requests')) {
                    return DB::table('attendance_requests')
                        ->whereIn('user_id', $subordinateIds)
                        ->whereIn('status', ['pending', 'submitted'])
                        ->count();
                }
                return 0;
            }, 'approvals.managerRegularize');

            return [
                [
                    'label' => 'Team Leave Requests',
                    'count' => $teamLeavePendingCount,
                    'route' => route('leave-requests.manager'),
                    'icon'  => 'fa-regular fa-calendar-xmark',
                    'bg'    => '#fdf2f8',
                    'color' => '#db2777',
                ],
                [
                    'label' => 'Team Timesheets',
                    'count' => $pendingTeamTimesheets,
                    'route' => route('timesheet-approvals.index'),
                    'icon'  => 'fa-regular fa-clock',
                    'bg'    => '#eff6ff',
                    'color' => '#2563eb',
                ],
                [
                    'label' => 'Regularize Requests',
                    'count' => $regularizePending,
                    'route' => route('manager.attendance.requests'),
                    'icon'  => 'fa-solid fa-pen-to-square',
                    'bg'    => '#f5f3ff',
                    'color' => '#7c3aed',
                ],
            ];
        }

        // Employee
        return [
            [
                'label' => 'My Pending Leaves',
                'count' => $myPendingLeave,
                'route' => route('leave-requests.index'),
                'icon'  => 'fa-regular fa-calendar-xmark',
                'bg'    => '#fdf2f8',
                'color' => '#db2777',
            ],
            [
                'label' => 'My Pending Timesheets',
                'count' => $myPendingTimesheet,
                'route' => route('timesheets.index'),
                'icon'  => 'fa-regular fa-clock',
                'bg'    => '#eff6ff',
                'color' => '#2563eb',
            ],
            [
                'label' => 'My Open Tickets',
                'count' => $myOpenTickets,
                'route' => route('dashboard.index'),
                'icon'  => 'fa-solid fa-ticket',
                'bg'    => '#f5f3ff',
                'color' => '#7c3aed',
            ],
        ];
    }

    /**
     * Dynamically fetches upcoming birthdays, work anniversaries, and next holiday.
     */
    private function getUpcomingEvents(Carbon $today, ?Collection $scopedUserIds): array
    {
        $dobCol = $this->resolveColumn('users', ['dob', 'date_of_birth', 'birth_date']);
        $dojCol = $this->resolveColumn('users', ['joining_date', 'date_of_joining', 'doj']);

        $weekDates = collect();
        for ($i = 0; $i < 7; $i++) {
            $weekDates->push($today->copy()->addDays($i)->format('m-d'));
        }

        $birthdays = 0;
        if ($dobCol) {
            $birthdays = $this->safeCount(function () use ($dobCol, $weekDates, $scopedUserIds) {
                $q = User::whereNotNull($dobCol);
                if ($scopedUserIds !== null) {
                    $q->whereIn('id', $scopedUserIds);
                }
                return $q->pluck($dobCol)->filter(function ($d) use ($weekDates) {
                    try {
                        return $weekDates->contains(Carbon::parse($d)->format('m-d'));
                    } catch (\Throwable $e) {
                        return false;
                    }
                })->count();
            }, 'events.birthdays');
        }

        $anniversaries = 0;
        if ($dojCol) {
            $anniversaries = $this->safeCount(function () use ($dojCol, $weekDates, $today, $scopedUserIds) {
                $q = User::whereNotNull($dojCol);
                if ($scopedUserIds !== null) {
                    $q->whereIn('id', $scopedUserIds);
                }
                return $q->pluck($dojCol)->filter(function ($d) use ($weekDates, $today) {
                    try {
                        $parsed = Carbon::parse($d);
                        return $parsed->year < $today->year && $weekDates->contains($parsed->format('m-d'));
                    } catch (\Throwable $e) {
                        return false;
                    }
                })->count();
            }, 'events.anniversaries');
        }

        $nextHoliday = $this->safeArray(function () use ($today) {
            if (!Schema::hasTable('holidays')) {
                return [];
            }
            $dateCol = $this->resolveColumn('holidays', ['date', 'holiday_date', 'from_date']);
            $nameCol = $this->resolveColumn('holidays', ['name', 'title', 'holiday_name']);
            if (!$dateCol || !$nameCol) {
                return [];
            }
            $row = DB::table('holidays')
                ->whereDate($dateCol, '>=', $today)
                ->orderBy($dateCol)
                ->first();

            if (!$row) {
                return [];
            }
            return [
                'name' => $row->{$nameCol},
                'date' => Carbon::parse($row->{$dateCol})->format('d M Y'),
            ];
        }, 'events.nextHoliday');

        return [
            'birthdaysThisWeek'     => $birthdays,
            'anniversariesThisWeek' => $anniversaries,
            'nextHoliday'           => $nextHoliday,
        ];
    }
}
