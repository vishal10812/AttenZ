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
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * ATTENDANCE MODEL (confirmed schema):
 *   attendance_date (date), punch_at (datetime), punch_type (string),
 *   status (string), user_id, attendance_location_id, location, remarks.
 *
 * Ye ek PUNCH-LOG table hai — har row ek single punch event hai (check-in
 * YA check-out), row-per-day summary nahi. Isliye:
 *   - "Present" = us din us user ka KOI BHI punch record exist karta hai
 *     (status/punch_type ki exact value pe depend nahi karta).
 *   - "Hours worked" = ek din ke andar IN-type punch ka sabse pehla time
 *     aur OUT-type punch ka sabse aakhri time — unka difference.
 *
 * `punch_type` aur `status` ke EXACT string values (jaise 'in'/'out' ya
 * 'check_in'/'check_out', 'present'/'late') abhi bhi confirm nahi hain,
 * isliye PUNCH_IN_VALUES / PUNCH_OUT_VALUES / LATE_STATUS_VALUES me common
 * variations ki list di hai (whereIn se match). Agar aapka actual value in
 * listo me nahi hai, wahi ek TODO cheez bata dijiye, ek line add kar denge.
 *
 * Baaki tables (leave_requests, timesheets, invoices, expenses,
 * advance_requests, tickets, users.manager, devices) ka schema abhi bhi
 * pata nahi — unke liye purana column-auto-detect + safe-wrapper approach
 * hi chal raha hai.
 */
class DashboardController extends Controller
{
    // Punch-type / status guesses — jo bhi match kare wo use hoga.
    private const PUNCH_IN_VALUES  = ['in', 'check_in', 'checkin', 'IN', 'Check In', 'CheckIn', 'clock_in'];
    private const PUNCH_OUT_VALUES = ['out', 'check_out', 'checkout', 'OUT', 'Check Out', 'CheckOut', 'clock_out'];
    private const LATE_STATUS_VALUES = ['late', 'Late', 'LATE'];
    private const HALF_DAY_STATUS_VALUES = ['half_day', 'Half Day', 'half day'];
    private const EARLY_LOGOUT_STATUS_VALUES = ['early_logout', 'early_leave', 'Early Logout'];

    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today();

        $data = ['primaryRole' => $this->primaryRole($user)];

        if ($user->hasRole('admin')) {
            $data['admin'] = $this->getAdminStats($today);
        } elseif ($user->hasRole('hr')) {
            $data['hr'] = $this->getHrStats($today);
        } elseif ($user->hasRole('accounts')) {
            $data['accounts'] = $this->getAccountsStats();
        } elseif ($user->hasRole('manager')) {
            $data['manager'] = $this->getManagerStats($user, $today);
        } else {
            $data['employee'] = $this->getEmployeeStats($user, $today);
        }

        return view('dashboard.index', $data);
    }

    private function primaryRole($user): string
    {
        foreach (['admin', 'hr', 'accounts', 'manager', 'employee'] as $role) {
            if ($user->hasRole($role)) {
                return $role;
            }
        }
        return optional($user->roles->first())->name ?? 'employee';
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
     |  ATTENDANCE HELPERS (punch-log aware)
     |----------------------------------------------------------------- */

    /** Distinct user IDs jinka kam-se-kam ek punch record diye gaye din hai. */
    private function presentUserIds(Carbon $date)
    {
        return Attendance::whereDate('attendance_date', $date)
            ->distinct()
            ->pluck('user_id');
    }

    /** Kitne distinct users ka diye gaye din punch record hai. */
    private function presentCount(Carbon $date): int
    {
        return $this->safeCount(fn () => $this->presentUserIds($date)->count(), 'attendance.presentCount');
    }

    /**
     * Har user ke liye diye gaye din ka pehla IN-punch aur aakhri OUT-punch
     * nikaal ke hours-worked calculate karta hai.
     * Returns: collection [user_id => hours (float)]
     */
    private function hoursWorkedByUser(Carbon $date)
    {
        $rows = Attendance::whereDate('attendance_date', $date)
            ->select('user_id', 'punch_type', 'punch_at')
            ->get();

        $byUser = [];
        foreach ($rows->groupBy('user_id') as $userId => $punches) {
            $firstIn = $punches->whereIn('punch_type', self::PUNCH_IN_VALUES)->min('punch_at');
            $lastOut = $punches->whereIn('punch_type', self::PUNCH_OUT_VALUES)->max('punch_at');

            if ($firstIn && $lastOut) {
                try {
                    $minutes = Carbon::parse($lastOut)->diffInMinutes(Carbon::parse($firstIn));
                    $byUser[$userId] = round($minutes / 60, 1);
                } catch (\Throwable $e) {
                    // skip unparseable
                }
            }
        }

        return collect($byUser);
    }

    /** Total hours worked (sab users ka sum) diye gaye din. */
    private function totalHoursWorked(Carbon $date): int
    {
        return $this->safeCount(fn () => (int) round($this->hoursWorkedByUser($date)->sum()), 'attendance.totalHours');
    }

    /** Late punches count (IN-punch jiska status LATE_STATUS_VALUES me ho). */
    private function lateCount(Carbon $date): int
    {
        return $this->safeCount(fn () => Attendance::whereDate('attendance_date', $date)
            ->whereIn('punch_type', self::PUNCH_IN_VALUES)
            ->whereIn('status', self::LATE_STATUS_VALUES)
            ->count(), 'attendance.lateCount');
    }

    /* ===================================================================
     |  ADMIN — full command-center dashboard, dynamic data
     |=================================================================== */
    private function getAdminStats(Carbon $today): array
    {
        $weekAgo = $today->copy()->subDays(6);

        $deptCol = $this->resolveColumn('users', ['department', 'department_name']);
        $deptIdCol = $this->resolveColumn('users', ['department_id']);
        $nameCol = $this->resolveColumn('users', ['name'], 'name');

        $lrFromCol    = $this->resolveColumn('leave_requests', ['from_date', 'start_date', 'leave_from', 'from']);
        $lrToCol      = $this->resolveColumn('leave_requests', ['to_date', 'end_date', 'leave_to', 'to']);
        $lrStatusCol  = $this->resolveColumn('leave_requests', ['status', 'leave_status'], 'status');
        $lrPriorityCol = $this->resolveColumn('leave_requests', ['priority', 'urgency']);

        // ---- top-level counts ---------------------------------------------------
        $totalEmployees = $this->safeCount(fn () => User::count(), 'admin.total');
        $roleCount = $this->safeCount(fn () => Schema::hasTable('roles') ? DB::table('roles')->count() : 0, 'admin.roles');
        $departmentCount = $this->safeCount(function () use ($deptCol, $deptIdCol) {
            if (Schema::hasTable('departments')) {
                return DB::table('departments')->count();
            }
            if ($deptCol) {
                return User::whereNotNull($deptCol)->distinct()->count($deptCol);
            }
            return 0;
        }, 'admin.departments');

        $presentToday = $this->presentCount($today);
        $lateToday = $this->lateCount($today);
        $onTimeToday = max($presentToday - $lateToday, 0);

        $onLeaveToday = $this->safeCount(fn () => LeaveRequest::when($lrFromCol, fn ($q) => $q->whereDate($lrFromCol, '<=', $today))
            ->when($lrToCol, fn ($q) => $q->whereDate($lrToCol, '>=', $today))
            ->where($lrStatusCol, 'approved')->count(), 'admin.onLeaveToday');

        $leavePendingTotal = $this->safeCount(fn () => LeaveRequest::where($lrStatusCol, 'pending')->count(), 'admin.leavePending');
        $leaveApprovedTotal = $this->safeCount(fn () => LeaveRequest::where($lrStatusCol, 'approved')->count(), 'admin.leaveApproved');

        $notMarked = max($totalEmployees - $presentToday - $onLeaveToday, 0);

        $missedPunchToday = 0; // TODO: exact status value pata chalte hi yahan wire karenge
        $alertsToday = $lateToday + $missedPunchToday;
        $alertsThisWeek = $this->safeCount(fn () => Attendance::whereBetween('attendance_date', [$weekAgo, $today])
            ->whereIn('punch_type', self::PUNCH_IN_VALUES)
            ->whereIn('status', array_merge(self::LATE_STATUS_VALUES, self::HALF_DAY_STATUS_VALUES, self::EARLY_LOGOUT_STATUS_VALUES))
            ->count(), 'admin.alertsWeek');
        $unresolvedAlerts = $leavePendingTotal + $missedPunchToday;

        // ---- attendance activity chart (last 7 days) ---------------------------
        $activityLabels = [];
        $activityCheckins = [];
        $activityHours = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = $today->copy()->subDays($i);
            $activityLabels[] = $day->format('m-d');
            $activityCheckins[] = $this->presentCount($day);
            $activityHours[] = $this->totalHoursWorked($day);
        }

        // ---- employee status donut ------------------------------------------
        $absentToday = max($totalEmployees - $presentToday - $onLeaveToday, 0);

        // ---- top performers (attendance % this month, top 6) ----------------
        $topPerformers = $this->safeArray(function () use ($deptCol, $deptIdCol, $nameCol, $today) {
            $monthStart = $today->copy()->startOfMonth();
            $workingDays = max($today->diffInWeekdays($monthStart) + 1, 1);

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

                $pct = min(round(($row->present_days / $workingDays) * 100), 100);
                $out[] = ['name' => $u->{$nameCol} ?? 'Employee', 'dept' => $dept, 'pct' => $pct];
            }
            return $out;
        }, 'admin.topPerformers');

        // ---- issue types breakdown (last 7 days) -----------------------------
        $lateThisWeek = $this->safeCount(fn () => Attendance::whereBetween('attendance_date', [$weekAgo, $today])
            ->whereIn('punch_type', self::PUNCH_IN_VALUES)->whereIn('status', self::LATE_STATUS_VALUES)->count(), 'admin.issue.late');
        $earlyLogoutThisWeek = $this->safeCount(fn () => Attendance::whereBetween('attendance_date', [$weekAgo, $today])
            ->whereIn('punch_type', self::PUNCH_OUT_VALUES)->whereIn('status', self::EARLY_LOGOUT_STATUS_VALUES)->count(), 'admin.issue.earlyLogout');
        $halfDayThisWeek = $this->safeCount(fn () => Attendance::whereBetween('attendance_date', [$weekAgo, $today])
            ->whereIn('status', self::HALF_DAY_STATUS_VALUES)->distinct('attendance_date')->count(), 'admin.issue.halfDay');
        $unapprovedLeave = $this->safeCount(fn () => LeaveRequest::when($lrFromCol, fn ($q) => $q->whereBetween($lrFromCol, [$weekAgo, $today]))
            ->where($lrStatusCol, 'rejected')->count(), 'admin.issue.unapprovedLeave');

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

        // ---- leave priority split (pending requests) -------------------------
        $leaveHigh = $leaveMedium = $leaveLow = 0;
        if ($lrPriorityCol) {
            $leaveHigh = $this->safeCount(fn () => LeaveRequest::where($lrStatusCol, 'pending')->where($lrPriorityCol, 'high')->count(), 'admin.leaveHigh');
            $leaveMedium = $this->safeCount(fn () => LeaveRequest::where($lrStatusCol, 'pending')->where($lrPriorityCol, 'medium')->count(), 'admin.leaveMedium');
            $leaveLow = $this->safeCount(fn () => LeaveRequest::where($lrStatusCol, 'pending')->where($lrPriorityCol, 'low')->count(), 'admin.leaveLow');
        } elseif ($lrFromCol && $lrToCol) {
            $pending = $this->safeGet(fn () => LeaveRequest::where($lrStatusCol, 'pending')->get([$lrFromCol, $lrToCol]), 'admin.leavePendingList');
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

        // ---- department attendance (present % per department, today) --------
        $deptAttendance = $this->safeArray(function () use ($deptCol, $deptIdCol, $today) {
            if (!$deptCol && !$deptIdCol) return [];

            $depts = $deptCol
                ? User::whereNotNull($deptCol)->distinct()->pluck($deptCol)
                : (Schema::hasTable('departments') ? DB::table('departments')->pluck('name', 'id') : collect());

            $presentIds = $this->presentUserIds($today);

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
        }, 'admin.deptAttendance');

        // ---- daily attendance last 7 days (present/absent bar) ---------------
        $dailyLabels = [];
        $dailyPresent = [];
        $dailyAbsent = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = $today->copy()->subDays($i);
            $dailyLabels[] = $day->format('m-d');
            $p = $this->presentCount($day);
            $dailyPresent[] = $p;
            $dailyAbsent[] = max($totalEmployees - $p, 0);
        }

        // ---- top employees by hours worked today ------------------------------
        $hoursWorked = $this->safeArray(function () use ($today, $nameCol) {
            $byUser = $this->hoursWorkedByUser($today)->sortDesc()->take(6);
            $out = [];
            foreach ($byUser as $userId => $hrs) {
                $u = User::find($userId);
                $out[] = ['name' => $u->{$nameCol} ?? 'Employee', 'hours' => $hrs];
            }
            return $out;
        }, 'admin.hoursWorked');

        // ---- recent activity feed (latest punches) -----------------------------
        $recentActivity = $this->safeArray(function () use ($nameCol) {
            $rows = Attendance::latest('punch_at')->take(6)->get();
            $out = [];
            foreach ($rows as $r) {
                $u = User::find($r->user_id);
                $label = in_array($r->punch_type, self::PUNCH_IN_VALUES) ? 'checked_in'
                    : (in_array($r->punch_type, self::PUNCH_OUT_VALUES) ? 'checked_out' : ($r->punch_type ?? 'punch'));
                $out[] = [
                    'emp' => $u->{$nameCol} ?? 'Employee',
                    'type' => $label,
                    'time' => $r->punch_at ? Carbon::parse($r->punch_at)->diffForHumans() : '',
                ];
            }
            return $out;
        }, 'admin.recentActivity');

        $recentActivityTotal = $this->safeCount(fn () => Attendance::whereBetween('attendance_date', [$weekAgo, $today])->count(), 'admin.recentActivityTotal');

        // ---- biometric device health (MDM devices, if table exists) -----------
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

        return [
            'totalEmployees' => $totalEmployees,
            'departmentCount' => $departmentCount,
            'roleCount' => $roleCount,
            'presentToday' => $presentToday,
            'onTimeToday' => $onTimeToday,
            'lateToday' => $lateToday,
            'onLeaveToday' => $onLeaveToday,
            'notMarked' => $notMarked,
            'alertsToday' => $alertsToday,
            'alertsThisWeek' => $alertsThisWeek,
            'unresolvedAlerts' => $unresolvedAlerts,
            'leaveApprovedTotal' => $leaveApprovedTotal,
            'leavePendingTotal' => $leavePendingTotal,
            'absentToday' => $absentToday,

            'activityLabels' => $activityLabels,
            'activityHours' => $activityHours,
            'activityCheckins' => $activityCheckins,

            'topPerformers' => $topPerformers,
            'issueTypes' => $issueTypes,
            'leaveHigh' => $leaveHigh,
            'leaveMedium' => $leaveMedium,
            'leaveLow' => $leaveLow,

            'recentActivity' => $recentActivity,
            'recentActivityTotal' => $recentActivityTotal,

            'dailyLabels' => $dailyLabels,
            'dailyPresent' => $dailyPresent,
            'dailyAbsent' => $dailyAbsent,

            'deptAttendance' => $deptAttendance,

            'hoursWorked' => $hoursWorked,

            'totalDevices' => $totalDevices,
            'activeDevices' => $activeDevices,
            'offlineDevices' => $offlineDevices,
            'activePct' => $activePct,
        ];
    }

    /* ===================================================================
     |  HR
     |=================================================================== */
    private function getHrStats(Carbon $today): array
    {
        $lrFromCol   = $this->resolveColumn('leave_requests', ['from_date', 'start_date', 'leave_from', 'from']);
        $lrToCol     = $this->resolveColumn('leave_requests', ['to_date', 'end_date', 'leave_to', 'to']);
        $lrStatusCol = $this->resolveColumn('leave_requests', ['status', 'leave_status'], 'status');
        $ticketStatusCol = $this->resolveColumn('tickets', ['status'], 'status');

        $totalEmployees = $this->safeCount(fn () => User::count(), 'hr.total');
        $presentToday = $this->presentCount($today);
        $onLeaveToday = $this->safeCount(fn () => LeaveRequest::when($lrFromCol, fn ($q) => $q->whereDate($lrFromCol, '<=', $today))
            ->when($lrToCol, fn ($q) => $q->whereDate($lrToCol, '>=', $today))->where($lrStatusCol, 'approved')->count(), 'hr.onLeave');
        $openTickets = $this->safeCount(fn () => Ticket::whereIn($ticketStatusCol, ['open', 'pending'])->count(), 'hr.tickets');

        $recentLeaveRequests = $this->safeGet(function () {
            $q = LeaveRequest::latest()->take(6);
            if (method_exists(LeaveRequest::class, 'user')) $q->with('user');
            return $q->get();
        }, 'hr.recentLeave');

        return compact('totalEmployees', 'presentToday', 'onLeaveToday', 'openTickets', 'recentLeaveRequests');
    }

    /* ===================================================================
     |  ACCOUNTS
     |=================================================================== */
    private function getAccountsStats(): array
    {
        $expenseStatusCol = $this->resolveColumn('expenses', ['status'], 'status');
        $advanceStatusCol = $this->resolveColumn('advance_requests', ['status'], 'status') ?? $this->resolveColumn('advances', ['status'], 'status');
        $invoiceStatusCol = $this->resolveColumn('invoices', ['status', 'payment_status'], 'status');

        $pendingExpenses = $this->safeCount(fn () => Expense::where($expenseStatusCol, 'pending')->count(), 'accounts.expenses');
        $pendingAdvances = $this->safeCount(fn () => AdvanceRequest::where($advanceStatusCol, 'pending')->count(), 'accounts.advances');
        $invoicesDue = $this->safeCount(fn () => Invoice::where($invoiceStatusCol, 'unpaid')->count(), 'accounts.invoices');
        $recentInvoices = $this->safeGet(fn () => Invoice::latest()->take(6)->get(), 'accounts.recentInvoices');

        return compact('pendingExpenses', 'pendingAdvances', 'invoicesDue', 'recentInvoices');
    }

    /* ===================================================================
     |  MANAGER
     |=================================================================== */
    private function getManagerStats($user, Carbon $today): array
    {
        $managerCol = $this->resolveColumn('users', ['manager_id', 'reporting_to', 'manager']);
        $teamIds = $this->safeGet(fn () => $managerCol ? User::where($managerCol, $user->id)->pluck('id') : collect(), 'manager.teamIds');

        $lrStatusCol = $this->resolveColumn('leave_requests', ['status', 'leave_status'], 'status');
        $tsStatusCol = $this->resolveColumn('timesheets', ['status'], 'status');

        $teamSize = $teamIds->count();
        $presentIds = $this->presentUserIds($today);
        $teamPresentToday = $teamIds->intersect($presentIds)->count();

        $pendingLeaveApprovals = $this->safeCount(fn () => LeaveRequest::whereIn('user_id', $teamIds)->where($lrStatusCol, 'pending')->count(), 'manager.pendingLeave');
        $pendingTimesheetApprovals = $this->safeCount(fn () => Timesheet::whereIn('user_id', $teamIds)->where($tsStatusCol, 'submitted')->count(), 'manager.pendingTs');

        $pendingLeaveList = $this->safeGet(function () use ($teamIds, $lrStatusCol) {
            $q = LeaveRequest::whereIn('user_id', $teamIds)->where($lrStatusCol, 'pending')->latest()->take(6);
            if (method_exists(LeaveRequest::class, 'user')) $q->with('user');
            return $q->get();
        }, 'manager.pendingLeaveList');

        return compact('teamSize', 'teamPresentToday', 'pendingLeaveApprovals', 'pendingTimesheetApprovals', 'pendingLeaveList');
    }

    /* ===================================================================
     |  EMPLOYEE (default)
     |=================================================================== */
    private function getEmployeeStats($user, Carbon $today): array
    {
        $monthStart = $today->copy()->startOfMonth();

        $lrStatusCol = $this->resolveColumn('leave_requests', ['status', 'leave_status'], 'status');
        $tsStatusCol = $this->resolveColumn('timesheets', ['status'], 'status');
        $ticketStatusCol = $this->resolveColumn('tickets', ['status'], 'status');
        $ticketUserCol = $this->resolveColumn('tickets', ['created_by', 'user_id', 'requester_id'], 'user_id');

        $myAttendanceThisMonth = $this->safeCount(fn () => Attendance::where('user_id', $user->id)
            ->whereBetween('attendance_date', [$monthStart, $today])
            ->distinct('attendance_date')->count('attendance_date'), 'employee.attendance');

        $workingDaysSoFar = max($today->diffInWeekdays($monthStart) + 1, 1);
        $myAttendancePct = round(($myAttendanceThisMonth / $workingDaysSoFar) * 100);

        $myPendingLeave = $this->safeCount(fn () => LeaveRequest::where('user_id', $user->id)->where($lrStatusCol, 'pending')->count(), 'employee.leave');
        $myPendingTimesheet = $this->safeCount(fn () => Timesheet::where('user_id', $user->id)->where($tsStatusCol, 'draft')->count(), 'employee.timesheet');
        $myOpenTickets = $this->safeCount(fn () => Ticket::where($ticketUserCol, $user->id)->whereIn($ticketStatusCol, ['open', 'pending'])->count(), 'employee.tickets');

        $myRecentAttendance = $this->safeGet(function () use ($user) {
            $records = Attendance::where('user_id', $user->id)->latest('punch_at')->take(7)->get();

            return $records->map(fn ($row) => (object) [
                'display_date' => $row->attendance_date,
                'display_status' => in_array($row->punch_type, self::PUNCH_IN_VALUES) ? 'Checked in'
                    : (in_array($row->punch_type, self::PUNCH_OUT_VALUES) ? 'Checked out' : ($row->status ?? $row->punch_type ?? 'n/a')),
            ]);
        }, 'employee.recentAttendance');

        return compact('myAttendancePct', 'myPendingLeave', 'myPendingTimesheet', 'myOpenTickets', 'myRecentAttendance');
    }
}