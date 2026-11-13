<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceMetric;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\OnDuty;
use App\Models\User;
use App\Models\WorkFromHome;
use App\Models\WorkingDayMinHour;
use App\Services\AttendanceCalculator;
use App\Exports\AttendanceReportExport;
use App\Mail\AttendanceReportMail;
use App\Services\MailService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceReportController extends Controller
{
    protected AttendanceCalculator $calculator;

    public function __construct(AttendanceCalculator $calculator)
    {
        $this->calculator = $calculator;
    }

    /**
     * Daily Attendance Report
     */
    public function index(Request $request)
    {

        // dd("tfeqgvwdnbs");
        /*
        |--------------------------------------------------------------------------
        | Employees
        |--------------------------------------------------------------------------
        */

        // $employeesQuery = User::where('status', 'active')
        //     ->orderBy('name');

        // if (!Auth::user()->hasAnyRole(['admin', 'manager'])) {
        //     $employeesQuery->where('id', Auth::id());
        // }

        // $employees = $employeesQuery->get();
        
        
        $employeesQuery = User::where('status', 'active')
    ->orderBy('name');

$user = Auth::user();

// Contractor ko sirf apna naam dikhega
if ($user->hasRole('contractor')) {

    $employeesQuery->where('id', $user->id);

// Existing Employee logic
} elseif (!$user->hasAnyRole(['admin', 'manager'])) {

    $employeesQuery->where('id', $user->id);
}

$employees = $employeesQuery->get();

        /*
        |--------------------------------------------------------------------------
        | Reports
        |--------------------------------------------------------------------------
        */

        $reports = collect();

        /*
        |--------------------------------------------------------------------------
        | Generate Report Only When Search Is Applied
        |--------------------------------------------------------------------------
        */

        if ($request->has('search')) {
            $reports = $this->getDailyReport($request);
        }

        return view(
            'attendance_reports.reports.daily_report.index',
            compact(
                'employees',
                'reports'
            )
        );
    }

    /**
     * =========================================================================
     * EXPORT ATTENDANCE REPORT + SEND MAIL
     * =========================================================================
     */
    public function export(Request $request)
    {
        /*
    |--------------------------------------------------------------------------
    | Generate Same Report With Selected Filters
    |--------------------------------------------------------------------------
    */

        $reports = $this->getDailyReport($request);

        /*
        |--------------------------------------------------------------------------
        | Excel Export Values
        |--------------------------------------------------------------------------
        | Keep the screen's "Xh Ym" display, but export shortage as decimal hours.
        */

        $exportReports = $reports->map(function ($report) {
            $report['shortage_hours'] = (float) (
                $report['shortage_hours_decimal'] ?? $report['shortage_hours'] ?? 0.00
            );

            unset($report['shortage_hours_decimal']);

            return $report;
        });

        /*
    |--------------------------------------------------------------------------
    | Excel File Name
    |--------------------------------------------------------------------------
    */

        $fileName =
            'Attendance_Report_' .
            now()->format('Ymd_His') .
            '.xlsx';

        /*
    |--------------------------------------------------------------------------
    | Store Excel File
    |--------------------------------------------------------------------------
    */

        Excel::store(
            new AttendanceReportExport($exportReports),
            $fileName,
            'public'
        );

        /*
    |--------------------------------------------------------------------------
    | Full File Path
    |--------------------------------------------------------------------------
    */

        $filePath = storage_path(
            'app/public/' . $fileName
        );

        /*
    |--------------------------------------------------------------------------
    | Send Email
    |--------------------------------------------------------------------------
    */

        $mailService = new MailService();

        $mailService->send(
            Auth::user()->email,
            new AttendanceReportMail($fileName),
            null,
            null,
            [
                'attendance.notify@unibs.in'
            ],
            [],
            [
                $filePath
            ]
        );




        /*
    |--------------------------------------------------------------------------
    | Download Excel
    |--------------------------------------------------------------------------
    */

        return Excel::download(
            new AttendanceReportExport($exportReports),
            $fileName
        );
    }

    /**
     * =========================================================================
     * GENERATE / UPDATE ATTENDANCE METRICS
     * =========================================================================
     */
    public function generateMetricsForDate(string $date): void
    {
        $date = Carbon::parse($date)->toDateString();

        /*
        |--------------------------------------------------------------------------
        | Active Employees
        |--------------------------------------------------------------------------
        */

        $employees = User::where('status', 'active')
            ->orderBy('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Working Day Minimum Hours
        |--------------------------------------------------------------------------
        */

        $workingDays = WorkingDayMinHour::pluck(
            'minimum_hours',
            'day'
        );

        /*
        |--------------------------------------------------------------------------
        | Generate Metric For Every Employee
        |--------------------------------------------------------------------------
        */

        foreach ($employees as $employee) {

            /*
            |--------------------------------------------------------------------------
            | Attendance Punches - Same Query As Punch Audit Report
            |--------------------------------------------------------------------------
            */

            $punches = Attendance::where('user_id', $employee->id)
                ->whereIn('status', ['approved', 'auto_approved'])
                ->whereDate('attendance_date', $date)
                ->whereIn('punch_type', ['in', 'out'])
                ->orderBy('punch_at')
                ->get();

            /*
            |--------------------------------------------------------------------------
            | Calculate All IN/OUT Sessions Using Shared Calculator
            |--------------------------------------------------------------------------
            */

            $summary = $this->calculator->calculate($punches);

            // Calculate exact punch duration in seconds from the calculator sessions.
            // Sessions must contain their original IN/OUT timestamps.
            $workedSeconds = 0;
            $sessions = $summary['sessions'] ?? [];

            if (!empty($sessions)) {
                foreach ($sessions as $session) {
                    if (
                        !isset($session['in'], $session['out']) ||
                        !$session['in'] ||
                        !$session['out']
                    ) {
                        continue;
                    }

                    $inTime = $session['in'] instanceof Carbon
                        ? $session['in']
                        : Carbon::parse($session['in']);

                    $outTime = $session['out'] instanceof Carbon
                        ? $session['out']
                        : Carbon::parse($session['out']);

                    $seconds = $outTime->getTimestamp() - $inTime->getTimestamp();

                    if ($seconds > 0) {
                        $workedSeconds += $seconds;
                    }
                }
            } elseif (isset($summary['seconds'])) {
                $workedSeconds = max(0, (int) $summary['seconds']);
            } else {
                // Compatibility fallback; minutes-only output cannot recover seconds.
                $workedSeconds = max(0, (int) ($summary['minutes'] ?? 0) * 60);
            }

            $punchHours = round($workedSeconds / 3600, 5);

            /*
            |--------------------------------------------------------------------------
            | On Duty
            |--------------------------------------------------------------------------
            */

            $onDutySeconds = 0;

            $onDuties = OnDuty::where(
                'user_id',
                $employee->id
            )
                ->where(
                    'date',
                    $date
                )
                ->where(
                    'status',
                    'approved'
                )
                ->get();

            foreach ($onDuties as $onDuty) {

                if (
                    $onDuty->start_time &&
                    $onDuty->end_time
                ) {

                    $start = Carbon::parse(
                        $onDuty->start_time
                    );

                    $end = Carbon::parse(
                        $onDuty->end_time
                    );

                    if (
                        $end->greaterThan($start)
                    ) {

                        $onDutySeconds += max(
                            0,
                            $end->getTimestamp() - $start->getTimestamp()
                        );
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | On Duty Hours
            |--------------------------------------------------------------------------
            */

            $onDutyHours = round($onDutySeconds / 3600, 5);

            /*
            |--------------------------------------------------------------------------
            | Average Worked Hours
            |--------------------------------------------------------------------------
            */

            $totalSeconds = $workedSeconds + $onDutySeconds;
            $avgHours = round($totalSeconds / 3600, 5);

            /*
            |--------------------------------------------------------------------------
            | Working Day Minimum Hours
            |--------------------------------------------------------------------------
            */

            $day = Carbon::parse($date);

            $dayName = $day->format('l');

            $minimumHours =
                (float) (
                    $workingDays[$dayName] ?? 0
                );

            /*
            |--------------------------------------------------------------------------
            | Approved Leave Check
            |--------------------------------------------------------------------------
            */

            $approvedLeave = LeaveRequest::where('created_by', $employee->id)
                ->where('status', 'approved')
                ->whereDate('start_date', '<=', $date)
                ->whereDate('end_date', '>=', $date)
                ->first();

            /*
            |--------------------------------------------------------------------------
            | Shortage Hours
            |--------------------------------------------------------------------------
            | Half-day leave requires 4.5 hours. Full-day leave requires 0 hours.
            */

            $requiredHours = $minimumHours;

            if ($approvedLeave) {
                $leaveDays = (float) ($approvedLeave->leave_days ?? 0);
                $requiredHours = ($leaveDays == 0.5) ? 4.5 : 0.0;
            }

            if ($requiredHours <= 0) {
                $shortageHours = 0.0;
            } else {
                $requiredSeconds = (int) round($requiredHours * 3600);
                $shortageSeconds = $requiredSeconds - $totalSeconds;
                $shortageHours = round($shortageSeconds / 3600, 5);
            }

            /*
            |--------------------------------------------------------------------------
            | CREATE / UPDATE ATTENDANCE METRIC
            |--------------------------------------------------------------------------
            */

            $attendanceMetric =
                AttendanceMetric::where(
                    'user_id',
                    $employee->id
                )
                ->where(
                    'date',
                    $date
                )
                ->first();

            if ($attendanceMetric) {

                $data = [

                    'avg_hours' =>
                    $avgHours,

                    'shortage_hours' =>
                    $shortageHours,

                    'punch_hours' =>
                    $punchHours,

                    'on_duty_hours' =>
                    $onDutyHours,

                    'updated_by' =>
                    auth()->id(),
                ];

                if (
                    is_null(
                        $attendanceMetric->created_by
                    )
                ) {

                    $data['created_by'] =
                        auth()->id();
                }

                $attendanceMetric->update(
                    $data
                );
            } else {

                AttendanceMetric::create([

                    'user_id' =>
                    $employee->id,

                    'date' =>
                    $date,

                    'avg_hours' =>
                    $avgHours,

                    'shortage_hours' =>
                    $shortageHours,

                    'punch_hours' =>
                    $punchHours,

                    'on_duty_hours' =>
                    $onDutyHours,

                    'created_by' =>
                    auth()->id(),

                    'updated_by' =>
                    null,
                ]);
            }
        }
    }

    /**
     * =========================================================================
     * DAILY ATTENDANCE REPORT
     * =========================================================================
     *
     * IMPORTANT:
     *
     * This method is READ ONLY for attendance_metrics.
     */
    private function getDailyReport(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Date Range
        |--------------------------------------------------------------------------
        */

        $previousDay = Carbon::yesterday();

        $fromDate = $request->filled('from_date')
            ? Carbon::parse(
                $request->from_date
            )->startOfDay()
            : $previousDay->copy()->startOfDay();

        $toDate = $request->filled('to_date')
            ? Carbon::parse(
                $request->to_date
            )->endOfDay()
            : $previousDay->copy()->endOfDay();

        /*
        |--------------------------------------------------------------------------
        | Selected Employees
        |--------------------------------------------------------------------------
        */

        //         $employeeIds = null;

        // $user = Auth::user();

        // if (!$user->hasAnyRole(['admin', 'manager'])) {
        //     // Employee-only users can see only their own attendance report
        //     $employeeIds = [$user->id];
        // } elseif ($request->filled('employee')) {
        //     // Admin/manager users can filter by employee
        //     $employeeIds = (array) $request->employee;
        // }
        
        
        $employeeIds = null;

$user = Auth::user();

// Contractor ko sirf apni report milegi
if ($user->hasRole('contractor')) {

    $employeeIds = [$user->id];

// Existing Employee logic
} elseif (!$user->hasAnyRole(['admin', 'manager'])) {

    $employeeIds = [$user->id];

} elseif ($request->filled('employee')) {

    $employeeIds = (array) $request->employee;
}

        /*
        |--------------------------------------------------------------------------
        | Refresh Attendance Metrics For Requested Date Range
        |--------------------------------------------------------------------------
        | Attendance Report reads saved attendance_metrics rows. Refresh them
        | before reading so the report uses the latest approved/auto-approved
        | punches and the same AttendanceCalculator logic as Punch Audit.
        */

        $refreshDate = $fromDate->copy()->startOfDay();
        $lastRefreshDate = $toDate->copy()->startOfDay();
        $today = Carbon::today();

        // Do not generate or refresh attendance metrics for future dates.
        if ($lastRefreshDate->gt($today)) {
            $lastRefreshDate = $today->copy();
        }

        while ($refreshDate->lte($lastRefreshDate)) {
            $this->generateMetricsForDate($refreshDate->toDateString());
            $refreshDate->addDay();
        }

        /*
        |--------------------------------------------------------------------------
        | Attendance Metrics
        |--------------------------------------------------------------------------
        */

        $metricQuery = AttendanceMetric::whereBetween(
            'date',
            [
                $fromDate->toDateString(),
                $toDate->toDateString()
            ]
        );

        if ($employeeIds) {

            $metricQuery->whereIn(
                'user_id',
                $employeeIds
            );
        }

        $metrics = $metricQuery
            ->orderBy('user_id')
            ->orderBy('date')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | No Metrics = No Report Rows
        |--------------------------------------------------------------------------
        */

        if ($metrics->isEmpty()) {
            return collect();
        }

        /*
        |--------------------------------------------------------------------------
        | Employees For Existing Metrics
        |--------------------------------------------------------------------------
        */

        $employees = User::whereIn(
            'id',
            $metrics->pluck('user_id')->unique()
        )
            ->where('status', 'active')
            ->orderBy('name')
            ->get()
            ->keyBy('id');

        /*
        |--------------------------------------------------------------------------
        | Working Day Minimum Hours
        |--------------------------------------------------------------------------
        */

        $workingDays = WorkingDayMinHour::pluck(
            'minimum_hours',
            'day'
        );

        /*
        |--------------------------------------------------------------------------
        | Holidays
        |--------------------------------------------------------------------------
        */

        $holidays = Holiday::whereBetween(
            'holiday_date',
            [
                $fromDate->toDateString(),
                $toDate->toDateString()
            ]
        )
            ->get()
            ->keyBy(function ($holiday) {

                return Carbon::parse(
                    $holiday->holiday_date
                )->format('Y-m-d');
            });

        /*
        |--------------------------------------------------------------------------
        | Approved Leave Requests
        |--------------------------------------------------------------------------
        */

        $leaves = LeaveRequest::with([
            'employee',
            'leaveType'
        ])
            ->where('status', 'approved')
            ->where(function ($query) use (
                $fromDate,
                $toDate
            ) {

                $query
                    ->whereBetween(
                        'start_date',
                        [
                            $fromDate->toDateString(),
                            $toDate->toDateString()
                        ]
                    )
                    ->orWhereBetween(
                        'end_date',
                        [
                            $fromDate->toDateString(),
                            $toDate->toDateString()
                        ]
                    )
                    ->orWhere(function ($query) use (
                        $fromDate,
                        $toDate
                    ) {

                        $query
                            ->where(
                                'start_date',
                                '<=',
                                $fromDate->toDateString()
                            )
                            ->where(
                                'end_date',
                                '>=',
                                $toDate->toDateString()
                            );
                    });
            })
            ->when(
                $employeeIds,
                function ($query) use ($employeeIds) {

                    $query->whereIn(
                        'created_by',
                        $employeeIds
                    );
                }
            )
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Approved On Duty
        |--------------------------------------------------------------------------
        */

        $onDuties = OnDuty::whereBetween(
            'date',
            [
                $fromDate->toDateString(),
                $toDate->toDateString()
            ]
        )
            ->where(
                'status',
                'approved'
            )
            ->when(
                $employeeIds,
                function ($query) use ($employeeIds) {

                    $query->whereIn(
                        'user_id',
                        $employeeIds
                    );
                }
            )
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Approved WFH
        |--------------------------------------------------------------------------
        */

        $wfhs = WorkFromHome::whereBetween(
            'date',
            [
                $fromDate->toDateString(),
                $toDate->toDateString()
            ]
        )
            ->where(
                'status',
                'approved'
            )
            ->when(
                $employeeIds,
                function ($query) use ($employeeIds) {

                    $query->whereIn(
                        'user_id',
                        $employeeIds
                    );
                }
            )
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Generate Report
        |--------------------------------------------------------------------------
        */

        $reports = collect();

        foreach ($metrics as $metric) {

            $employee =
                $employees->get(
                    $metric->user_id
                );

            if (!$employee) {
                continue;
            }

            $date = Carbon::parse(
                $metric->date
            );

            $dateString =
                $date->format('Y-m-d');

            /*
            |--------------------------------------------------------------------------
            | Stored Metric Values
            |--------------------------------------------------------------------------
            */

            $punchHours =
                (float) (
                    $metric->punch_hours ?? 0
                );

            $avgHours =
                (float) (
                    $metric->avg_hours ?? 0
                );

            $shortageHours =
                (float) (
                    $metric->shortage_hours ?? 0
                );

            $onDutyHours =
                (float) (
                    $metric->on_duty_hours ?? 0
                );

            /*
            |--------------------------------------------------------------------------
            | Display Values
            |--------------------------------------------------------------------------
            */

            $punchHoursDisplay =
                $this->formatDecimalHours(
                    $punchHours
                );

            $avgHoursDisplay =
                $this->formatDecimalHours(
                    $avgHours
                );

           $shortageHoursDisplay = number_format(
    $shortageHours ?? 0,
    2,
    '.',
    ''
);

            $onDutyHoursDisplay =
                $this->formatDecimalHours(
                    $onDutyHours
                );

            /*
            |--------------------------------------------------------------------------
            | Holiday
            |--------------------------------------------------------------------------
            */

            $isHoliday =
                $holidays->has(
                    $dateString
                );

            /*
            |--------------------------------------------------------------------------
            | Working Day
            |--------------------------------------------------------------------------
            */

            $dayName =
                $date->format('l');

            $minimumHours =
                (float) (
                    $workingDays[$dayName] ?? 0
                );

            $isNonWorkingDay =
                $minimumHours <= 0;

            /*
            |--------------------------------------------------------------------------
            | Leave
            |--------------------------------------------------------------------------
            */

            $paidLeave = false;

            $unpaidLeave = false;

            /*
            |--------------------------------------------------------------------------
            | Leave Type Name
            |--------------------------------------------------------------------------
            |
            | Database ke leave_types relation se actual name liya jayega.
            |
            */

            $leaveType = '-';

            /*
            |--------------------------------------------------------------------------
            | Leave Duration
            |--------------------------------------------------------------------------
            |
            | Existing database field leave_days use hoga.
            |
            */

            $leaveDuration = '-';
            $leaveDaysDisplay = '-';

            foreach ($leaves as $leave) {

                $leaveStart =
                    Carbon::parse(
                        $leave->start_date
                    )->startOfDay();

                $leaveEnd =
                    Carbon::parse(
                        $leave->end_date
                    )->endOfDay();

                if (
                    $leave->created_by == $employee->id &&
                    $date->between(
                        $leaveStart,
                        $leaveEnd,
                        true
                    )
                ) {

                    if (
                        $leave->status ===
                        'approved'
                    ) {

                        /*
                        |--------------------------------------------------------------------------
                        | LEAVE TYPE FROM DATABASE
                        |--------------------------------------------------------------------------
                        */

                        if ($leave->leaveType) {

                            $leaveType =
                                $leave->leaveType->name ?? '-';
                        } else {

                            $leaveType = '-';
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | LEAVE DURATION FROM DATABASE
                        |--------------------------------------------------------------------------
                        |
                        | leave_days database value:
                        |
                        | 1   = Full Day
                        | 0.5 = Half Day
                        |
                        */

                        $leaveDays =
                            (float) (
                                $leave->leave_days ?? 0
                            );

                        $leaveDaysDisplay = $leave->leave_days ?? '-';

                        if ($leaveDays == 0.5) {

                            $leaveDuration =
                                'Half Day';
                        } elseif ($leaveDays >= 1) {

                            $leaveDuration =
                                'Full Day';
                        } else {

                            $leaveDuration =
                                '-';
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | PAID / UNPAID
                        |--------------------------------------------------------------------------
                        */

                        if (
                            $leave->leaveType &&
                            $leave->leaveType->paid
                        ) {

                            $paidLeave = true;
                        } else {

                            $unpaidLeave = true;
                        }

                        break;
                    }
                }
            }

            // Recalculate shortage for approved leave so older metrics also show
            // the correct value: half-day requires 4.5 hours; full-day is zero.
            if ($paidLeave || $unpaidLeave) {
                $leaveDaysForShortage = (float) ($leaveDays ?? 0);

                if ($leaveDaysForShortage == 0.5) {
                    $shortageHours = round(4.5 - $avgHours, 5);
                } else {
                    $shortageHours = 0.00;
                }

                $shortageHoursDisplay = number_format($shortageHours, 2, '.', '');
            }

            // Holiday shortage must be zero on the screen and in Excel export.
            if ($isHoliday) {
                $shortageHours = 0.00;
                $shortageHoursDisplay = '0.00';
            }

            // Future dates must not show shortage, including previously saved metrics.
            if ($date->copy()->startOfDay()->gt(Carbon::today())) {
                $shortageHours = 0.00;
                $shortageHoursDisplay = '0.00';
            }

            /*
            |--------------------------------------------------------------------------
            | WFH
            |--------------------------------------------------------------------------
            */

            $wfh =
                $wfhs
                ->where(
                    'user_id',
                    $employee->id
                )
                ->where(
                    'date',
                    $dateString
                )
                ->first();

            $wfhType = 'No';

            if ($wfh) {

                $wfhType =
                    $wfh->type ?? 'Yes';
            }

            /*
            |--------------------------------------------------------------------------
            | Month
            |--------------------------------------------------------------------------
            */

            $month =
                $date->format('F Y');

            /*
            |--------------------------------------------------------------------------
            | Add Report Row
            |--------------------------------------------------------------------------
            */

            $reports->push([

                'employee_id' =>
                $employee->id,

                'employee_name' =>
                $employee->name,

                'month' =>
                $month,

                'avg_worked_hours' =>
                $avgHoursDisplay,

                'date' =>
                $date->format('d-m-Y'),

                'paid_leave' =>
                $paidLeave
                    ? 'Yes'
                    : 'No',

                'unpaid_leave' =>
                $unpaidLeave
                    ? 'Yes'
                    : 'No',

                /*
                | Leave Type Name
                */
                'leave_type' =>
                $leaveType,

                /*
                | Leave Duration
                */
                'leave_duration' =>
                $leaveDuration,

                /*
                | Keep existing leave_days also
                */
                'leave_days' =>
                $leaveDaysDisplay,

                'holiday' =>
                $isHoliday
                    ? 'Yes'
                    : 'No',

                'non_working_day' =>
                $isNonWorkingDay
                    ? 'Yes'
                    : 'No',

                'on_duty_hours' =>
                $onDutyHoursDisplay,

                'wfh' =>
                $wfhType,

                'punch_hours' =>
                $punchHoursDisplay,

                // Screen display value (for example, 0h 37m).
                'shortage_hours' =>
                $shortageHoursDisplay,

                // Numeric decimal-hours value used by Excel export.
                'shortage_hours_decimal' =>
                round((float) $shortageHours, 5),
            ]);
        }

        return $reports;
    }

    /**
     * =========================================================================
     * Format Decimal Hours
     * =========================================================================
     */
    private function formatDecimalHours(
        float $hours
    ): string {

        $totalMinutes = (int) round($hours * 60);
        $sign = $totalMinutes < 0 ? '-' : '';
        $totalMinutes = abs($totalMinutes);

        $wholeHours = intdiv($totalMinutes, 60);
        $remainingMinutes = $totalMinutes % 60;

        return $sign . "{$wholeHours}h {$remainingMinutes}m";
    }

    /**
     * =========================================================================
     * Format Minutes
     * =========================================================================
     */
    private function formatMinutes(
        int $minutes
    ): string {

        $hours =
            floor(
                $minutes / 60
            );

        $mins =
            $minutes % 60;

        return "{$hours}h {$mins}m";
    }
}