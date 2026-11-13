<?php

namespace App\Http\Controllers;

use App\Models\AttendanceMetric;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\WorkFromHome;
use App\Exports\MonthlyAttendanceReportExport;
use App\Mail\MonthlyAttendanceReportMail;
use App\Services\MailService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class MonthlyAttendanceReportController extends Controller
{
    /**
     * Monthly Attendance Report
     */
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Default Month = Current Month
        |--------------------------------------------------------------------------
        */

        $month = $request->input(
            'month',
            now()->format('Y-m')
        );

        /*
        |--------------------------------------------------------------------------
        | Employees
        |--------------------------------------------------------------------------
        */

        $employeesQuery = User::where('status', 'active')
            ->orderBy('name');

        // if (!Auth::user()->hasAnyRole(['admin', 'manager'])) {
        //     $employeesQuery->where('id', Auth::id());
        // }
        
        
        $user = Auth::user();

if ($user->hasRole('contractor')) {

    // Contractor - Only Own Name
    $employeesQuery->where('id', $user->id);

} elseif (!$user->hasAnyRole(['admin', 'manager'])) {

    // Existing Employee Logic - No Change
    $employeesQuery->where('id', $user->id);
}

        $employees = $employeesQuery->get();

        /*
        |--------------------------------------------------------------------------
        | Report
        |--------------------------------------------------------------------------
        */

        $report = collect();

        if ($request->has('search')) {
            $employeeIds = $request->input('employee_id', []);

            // if (!Auth::user()->hasAnyRole(['admin', 'manager'])) {
            //     $employeeIds = [Auth::id()];
            // }
            
            
            $user = Auth::user();

if ($user->hasRole('contractor')) {

    // Contractor - Only Own Report
    $employeeIds = [$user->id];

} elseif (!$user->hasAnyRole(['admin', 'manager'])) {

    // Existing Employee Logic - No Change
    $employeeIds = [$user->id];
}

            $report = $this->getMonthlyReport(
                $month,
                $employeeIds
            );
        }

        return view(
            'attendance_reports.reports.monthly_report.index',
            compact(
                'employees',
                'report',
                'month'
            )
        );
    }

    /**
     * Export Monthly Report
     */
    public function export(Request $request)
    {



        $employeeIds = $request->input('employee_id', []);

        // if (!Auth::user()->hasAnyRole(['admin', 'manager'])) {
        //     $employeeIds = [Auth::id()];
        // }
        
        
        $user = Auth::user();

if ($user->hasRole('contractor')) {

    // Contractor - Only Own Export
    $employeeIds = [$user->id];

} elseif (!$user->hasAnyRole(['admin', 'manager'])) {

    // Existing Employee Logic - No Change
    $employeeIds = [$user->id];
}

        $reports = $this->getMonthlyReport(
            $request->input(
                'month',
                now()->format('Y-m')
            ),
            $employeeIds
        );

        $fileName =
            'Monthly_Attendance_Report_' .
            now()->format('Ymd_His') .
            '.xlsx';

        Excel::store(
            new MonthlyAttendanceReportExport($reports),
            $fileName,
            'public'
        );

        $mailService = new MailService();

        $mailService->send(
            Auth::user()->email,
            new MonthlyAttendanceReportMail($fileName),
            null,
            null,
            [
                'attendance.notify@unibs.in'
            ],
            [],
            [
                storage_path(
                    'app/public/' . $fileName
                )
            ]
        );

        return Excel::download(
            new MonthlyAttendanceReportExport($reports),
            $fileName
        );
    }

    /**
     * Generate Monthly Report
     */
    private function getMonthlyReport(
        string $month,
        array $employeeIds = []
    ) {
        /*
        |--------------------------------------------------------------------------
        | Month Start / End
        |--------------------------------------------------------------------------
        */

        $startDate = Carbon::createFromFormat(
            'Y-m',
            $month
        )->startOfMonth();

        $endDate = Carbon::createFromFormat(
            'Y-m',
            $month
        )->endOfMonth();

        /*
        |--------------------------------------------------------------------------
        | Holidays In Selected Month
        |--------------------------------------------------------------------------
        | Holiday dates are excluded from monthly worked-hours averages and
        | shortage totals.
        */

        $holidays = Holiday::whereBetween(
            'holiday_date',
            [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ]
        )
            ->get()
            ->keyBy(function ($holiday) {
                return Carbon::parse($holiday->holiday_date)->format('Y-m-d');
            });

        /*
        |--------------------------------------------------------------------------
        | Attendance Metrics
        |--------------------------------------------------------------------------
        |
        | Monthly report is READ ONLY.
        |
        | We only read attendance_metrics.
        |
        */

        $metricQuery = AttendanceMetric::whereBetween(
            'date',
            [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Employee Filter
        |--------------------------------------------------------------------------
        */

        if (!empty($employeeIds)) {
            $metricQuery->whereIn(
                'user_id',
                $employeeIds
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Get Metrics
        |--------------------------------------------------------------------------
        */

        $metrics = $metricQuery
            ->orderBy('user_id')
            ->orderBy('date')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | No Metrics
        |--------------------------------------------------------------------------
        */

        if ($metrics->isEmpty()) {
            return collect();
        }

        /*
        |--------------------------------------------------------------------------
        | Employees
        |--------------------------------------------------------------------------
        */

        $userIds = $metrics
            ->pluck('user_id')
            ->unique()
            ->values();

        $users = User::whereIn('id', $userIds)
            ->where('status', 'active')
            ->orderBy('name')
            ->get()
            ->keyBy('id');

        /*
        |--------------------------------------------------------------------------
        | Approved Leaves
        |--------------------------------------------------------------------------
        */

        $leaves = LeaveRequest::with([
            'leaveType'
        ])
            ->where('status', 'approved')
            ->where(function ($query) use (
                $startDate,
                $endDate
            ) {

                $query
                    ->whereBetween(
                        'start_date',
                        [
                            $startDate->toDateString(),
                            $endDate->toDateString(),
                        ]
                    )
                    ->orWhereBetween(
                        'end_date',
                        [
                            $startDate->toDateString(),
                            $endDate->toDateString(),
                        ]
                    )
                    ->orWhere(function ($query) use (
                        $startDate,
                        $endDate
                    ) {

                        $query
                            ->where(
                                'start_date',
                                '<=',
                                $startDate->toDateString()
                            )
                            ->where(
                                'end_date',
                                '>=',
                                $endDate->toDateString()
                            );
                    });
            })
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Approved WFH
        |--------------------------------------------------------------------------
        */

        $wfhs = WorkFromHome::where(
            'status',
            'approved'
        )
            ->whereBetween(
                'date',
                [
                    $startDate->toDateString(),
                    $endDate->toDateString(),
                ]
            )
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Group Metrics By Employee
        |--------------------------------------------------------------------------
        */

        $groupedMetrics = $metrics->groupBy(
            'user_id'
        );

        /*
        |--------------------------------------------------------------------------
        | Final Report
        |--------------------------------------------------------------------------
        */

        $report = collect();

        foreach ($groupedMetrics as $userId => $employeeMetrics) {

            $employee = $users->get($userId);

            if (!$employee) {
                continue;
            }

            // Exclude holiday-date metrics from monthly worked-hours and shortage calculations.
            $employeeWorkingMetrics = $employeeMetrics->filter(function ($metric) use ($holidays) {
                $metricDate = Carbon::parse($metric->date)->format('Y-m-d');
                return !$holidays->has($metricDate);
            });

            /*
            |--------------------------------------------------------------------------
            | Total Avg Hours
            |--------------------------------------------------------------------------
            |
            | Sum of daily avg_hours
            |
            */

            // Round each day's hours to whole minutes before summing,
            // so the monthly total matches the sum of daily report display values.
            $totalWorkedMinutes = $employeeWorkingMetrics->sum(
                function ($metric) {
                    return (int) round(
                        (float) ($metric->avg_hours ?? 0) * 60
                    );
                }
            );

            $totalAvgHours = $totalWorkedMinutes / 60;

            /*
            |--------------------------------------------------------------------------
            | Avg Worked Hours
            |--------------------------------------------------------------------------
            |
            | Average of daily avg_hours
            |
            */

            $avgWorkedHours = 0;

            if ($employeeWorkingMetrics->count() > 0) {

                $avgWorkedHours =
                    $totalAvgHours /
                    $employeeWorkingMetrics->count();
            }

            /*
            |--------------------------------------------------------------------------
            | Shortage Hours
            |--------------------------------------------------------------------------
            |
            | Sum of daily shortage_hours
            |
            */

            $totalShortageHours = $employeeWorkingMetrics->sum(
                function ($metric) {
                    return (float) (
                        $metric->shortage_hours ?? 0
                    );
                }
            );

            /*
            |--------------------------------------------------------------------------
            | Paid / Unpaid Leaves
            |--------------------------------------------------------------------------
            */

            $paidLeaveDays = 0;

            $unpaidLeaveDays = 0;

            foreach ($leaves as $leave) {

                /*
                |--------------------------------------------------------------------------
                | Employee ID
                |--------------------------------------------------------------------------
                */

                $leaveEmployeeId = null;

                if (
                    isset($leave->employee_id)
                ) {

                    $leaveEmployeeId =
                        $leave->employee_id;
                } elseif (
                    isset($leave->user_id)
                ) {

                    $leaveEmployeeId =
                        $leave->user_id;
                } elseif (
                    isset($leave->created_by)
                ) {

                    $leaveEmployeeId =
                        $leave->created_by;
                }

                if (
                    !$leaveEmployeeId ||
                    (int) $leaveEmployeeId !==
                    (int) $employee->id
                ) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Leave Dates
                |--------------------------------------------------------------------------
                */

                $leaveStart = Carbon::parse(
                    $leave->start_date
                )->startOfDay();

                $leaveEnd = Carbon::parse(
                    $leave->end_date
                )->endOfDay();

                /*
                |--------------------------------------------------------------------------
                | Month Overlap
                |--------------------------------------------------------------------------
                */

                $effectiveStart =
                    $leaveStart->greaterThan(
                        $startDate
                    )
                    ? $leaveStart->copy()
                    : $startDate->copy();

                $effectiveEnd =
                    $leaveEnd->lessThan(
                        $endDate
                    )
                    ? $leaveEnd->copy()
                    : $endDate->copy();

                if (
                    $effectiveStart->greaterThan(
                        $effectiveEnd
                    )
                ) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Leave Days In Selected Month
                |--------------------------------------------------------------------------
                */

                $days =
                    $effectiveStart->diffInDays(
                        $effectiveEnd
                    ) + 1;

                /*
                |--------------------------------------------------------------------------
                | Paid / Unpaid
                |--------------------------------------------------------------------------
                */

                $isPaid = false;

                if (
                    $leave->leaveType
                ) {

                    $isPaid =
                        (bool) $leave
                            ->leaveType
                            ->paid;
                } elseif (
                    isset($leave->paid)
                ) {

                    $isPaid =
                        (bool) $leave->paid;
                }

                if ($isPaid) {

                    $paidLeaveDays += $days;
                } else {

                    $unpaidLeaveDays += $days;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | WFH Days
            |--------------------------------------------------------------------------
            */

            $wfhDays = $wfhs
                ->filter(function ($wfh) use ($employee) {

                    return (int) $wfh->user_id ===
                        (int) $employee->id;
                })
                ->count();

            /*
            |--------------------------------------------------------------------------
            | Add Report
            |--------------------------------------------------------------------------
            */

            $report->push([

                'employee_id' =>
                $employee->id,

                'employee_name' =>
                $employee->name,

                'month' =>
                $startDate->format('F Y'),

                'avg_worked_hours' =>
                $this->formatDecimalHours(
                    $avgWorkedHours
                ),

                'paid_leaves' =>
                round($paidLeaveDays),

                'unpaid_leaves' =>
                round($unpaidLeaveDays),

                'wfh' =>
                $wfhDays,

                'total_avg_hours' =>
                $this->formatDecimalHours(
                    $totalAvgHours
                ),

                'shortage_hours' =>
                $this->formatDecimalHours(
                    $totalShortageHours
                ),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Sort By Employee Name
        |--------------------------------------------------------------------------
        */

        return $report
            ->sortBy('employee_name')
            ->values();
    }

    /**
     * Convert Decimal Hours
     *
     * Example:
     *
     * 9.30 => 9h 18m
     * 8.50 => 8h 30m
     */
    private function formatDecimalHours(
        float $hours
    ): string {

        $totalMinutes = (int) round(
            $hours * 60
        );

        return $this->formatMinutes(
            $totalMinutes
        );
    }

    /**
     * Format Minutes
     *
     * Example:
     *
     * 558 => 9h 18m
     */
    private function formatMinutes(
        int $minutes
    ): string {

        $hours = floor(
            $minutes / 60
        );

        $mins = $minutes % 60;

        return "{$hours}h {$mins}m";
    }
}