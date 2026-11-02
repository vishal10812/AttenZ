<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\AttendanceMetric;
use App\Models\LeaveRequest;
use App\Models\OnDuty;
use App\Models\User;
use App\Models\WorkingDayMinHour;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class AttendanceMetricsService
{
    protected AttendanceCalculator $attendanceCalculator;

    public function __construct(AttendanceCalculator $attendanceCalculator)
    {
        $this->attendanceCalculator = $attendanceCalculator;
    }

    /**
     * Recalculate attendance metrics for one employee and one date.
     */
    public function recalculateEmployeeDate(
        int $userId,
        string $date
    ): ?AttendanceMetric {
        $date = Carbon::parse($date)->toDateString();

        // Get active employee
        $employee = User::where('id', $userId)
            ->where('status', 'active')
            ->first();

        if (!$employee) {
            return null;
        }

        // Get minimum working hours for each weekday
        $workingDays = WorkingDayMinHour::pluck(
            'minimum_hours',
            'day'
        );

        // Get approved or auto-approved attendance punches
        $punches = Attendance::where('user_id', $employee->id)
            ->whereIn('status', ['approved', 'auto_approved'])
            ->whereDate('attendance_date', $date)
            ->whereIn('punch_type', ['in', 'out'])
            ->orderBy('punch_at')
            ->get();

        /*
         * Calculate punch duration using AttendanceCalculator.
         * Calculate seconds from sessions to preserve precision.
         */
        $attendance = $this->attendanceCalculator->calculate($punches);

        $workedSeconds = 0;

        $sessions = $attendance['sessions'] ?? [];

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

                $seconds = $outTime->getTimestamp()
                    - $inTime->getTimestamp();

                if ($seconds > 0) {
                    $workedSeconds += $seconds;
                }
            }
        } elseif (isset($attendance['seconds'])) {
            // Use exact seconds if available
            $workedSeconds = max(
                0,
                (int) $attendance['seconds']
            );
        } else {
            // Compatibility fallback for older calculators
            $workedSeconds = max(
                0,
                (int) ($attendance['minutes'] ?? 0) * 60
            );
        }

        // Punch duration in decimal hours
        $punchHours = round($workedSeconds / 3600, 5);

        /*
         * Calculate approved on-duty duration in seconds.
         */
        $onDutySeconds = 0;

        $onDuties = OnDuty::where('user_id', $employee->id)
            ->whereDate('date', $date)
            ->where('status', 'approved')
            ->get();

        foreach ($onDuties as $onDuty) {
            if (
                empty($onDuty->start_time) ||
                empty($onDuty->end_time)
            ) {
                continue;
            }

            $start = Carbon::parse($onDuty->start_time);
            $end = Carbon::parse($onDuty->end_time);

            if ($end->greaterThan($start)) {
                $seconds = $end->getTimestamp()
                    - $start->getTimestamp();

                if ($seconds > 0) {
                    $onDutySeconds += $seconds;
                }
            }
        }

        // On-duty duration in decimal hours
        $onDutyHours = round($onDutySeconds / 3600, 5);

        // Total work = punch duration + approved on-duty duration
        $totalSeconds = $workedSeconds + $onDutySeconds;

        // Average worked hours
        $avgHours = round($totalSeconds / 3600, 5);

        // Minimum working hours for the date's weekday
        $dayName = Carbon::parse($date)->format('l');

        $minimumHours = (float) ($workingDays[$dayName] ?? 0);

        /*
         * Find approved leave covering this date.
         */
        $approvedLeave = LeaveRequest::where(
                'created_by',
                $employee->id
            )
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date)
            ->first();

        /*
         * Shortage calculation:
         * - Normal day: use configured minimum hours.
         * - Half-day leave: require 4.5 hours.
         * - Full-day leave: shortage is zero.
         */
        $shortageHours = 0.0;

        if ($minimumHours > 0) {
            $requiredHours = $minimumHours;

            if ($approvedLeave) {
                $duration = strtolower(
                    trim((string) $approvedLeave->duration)
                );

                if (in_array($duration, [
                    'half day',
                    'first half',
                    'second half',
                ], true)) {
                    $requiredHours = 4.5;
                } else {
                    // Full-day approved leave
                    $requiredHours = 0;
                }
            }

            if ($requiredHours > 0) {
                $requiredSeconds = (int) round(
                    $requiredHours * 3600
                );

                $shortageSeconds = $requiredSeconds - $totalSeconds;

                // Shortage cannot be negative
                $shortageHours = round(
                    max(0, $shortageSeconds) / 3600,
                    5
                );
            }
        }

        // Find existing attendance metric
        $attendanceMetric = AttendanceMetric::where(
                'user_id',
                $employee->id
            )
            ->where('date', $date)
            ->first();

        $data = [
            'avg_hours'      => $avgHours,
            'shortage_hours' => $shortageHours,
            'punch_hours'    => $punchHours,
            'on_duty_hours'  => $onDutyHours,
            'updated_by'     => auth()->id(),
        ];

        if ($attendanceMetric) {
            if (is_null($attendanceMetric->created_by)) {
                $data['created_by'] = auth()->id();
            }

            $attendanceMetric->update($data);

            return $attendanceMetric->fresh();
        }

        return AttendanceMetric::create([
            'user_id'        => $employee->id,
            'date'           => $date,
            'avg_hours'      => $avgHours,
            'shortage_hours' => $shortageHours,
            'punch_hours'    => $punchHours,
            'on_duty_hours'  => $onDutyHours,
            'created_by'     => auth()->id(),
            'updated_by'     => null,
        ]);
    }

    /**
     * Recalculate all active employees for one date.
     */
    public function generateMetricsForDate(string $date): int
    {
        $date = Carbon::parse($date)->toDateString();

        $employees = User::where('status', 'active')
            ->orderBy('id')
            ->get();

        $count = 0;

        foreach ($employees as $employee) {
            $metric = $this->recalculateEmployeeDate(
                $employee->id,
                $date
            );

            if ($metric) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Recalculate metrics for a date range.
     *
     * If employeeIds are provided, only those employees are processed.
     * Otherwise, all active employees are processed.
     */
    public function recalculatePeriod(
        string $startDate,
        string $endDate,
        array $employeeIds = []
    ): int {
        $startDate = Carbon::parse($startDate)->startOfDay();
        $endDate = Carbon::parse($endDate)->startOfDay();

        if ($endDate->lt($startDate)) {
            throw new \InvalidArgumentException(
                'End date must be greater than or equal to start date.'
            );
        }

        $employeesQuery = User::where('status', 'active');

        if (!empty($employeeIds)) {
            $employeesQuery->whereIn('id', $employeeIds);
        }

        $employees = $employeesQuery
            ->orderBy('id')
            ->get();

        $period = CarbonPeriod::create(
            $startDate,
            $endDate
        );

        $count = 0;

        foreach ($period as $date) {
            $dateString = $date->toDateString();

            foreach ($employees as $employee) {
                $metric = $this->recalculateEmployeeDate(
                    $employee->id,
                    $dateString
                );

                if ($metric) {
                    $count++;
                }
            }
        }

        return $count;
    }
}