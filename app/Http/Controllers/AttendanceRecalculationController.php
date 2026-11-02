<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AttendanceMetricsService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceRecalculationController extends Controller
{
    protected AttendanceMetricsService $metricsService;

    public function __construct(
        AttendanceMetricsService $metricsService
    ) {
        $this->metricsService = $metricsService;
    }

    /**
     * Attendance Recalculation Page
     */
    public function index()
    {


    // dd("test");
        /*
        |--------------------------------------------------------------------------
        | Active Employees
        |--------------------------------------------------------------------------
        */

        $employees = User::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view(
            'attendance_reports.reports.recalculation.index',
            compact('employees')
        );
    }

    /**
     * Recalculate Attendance Metrics
     */
    public function recalculate(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Validation
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'month' => [
                'required',
                'date_format:Y-m',
            ],

            'employee_id' => [
                'nullable',
                'array',
            ],

            'employee_id.*' => [
                'integer',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Selected Month
        |--------------------------------------------------------------------------
        */

        $month = $request->input('month');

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
        | Selected Employees
        |--------------------------------------------------------------------------
        */

        $employeeIds = $request->input(
            'employee_id',
            []
        );

        /*
        |--------------------------------------------------------------------------
        | Recalculate
        |--------------------------------------------------------------------------
        |
        | This will calculate every date of the
        | selected month.
        |
        | Example:
        |
        | August 2026
        |
        | 01-08-2026
        | 02-08-2026
        | 03-08-2026
        | ...
        | 31-08-2026
        |
        | Existing metric -> UPDATE
        | Missing metric  -> CREATE
        |
        */

        $count = $this->metricsService
            ->recalculatePeriod(
                $startDate->toDateString(),
                $endDate->toDateString(),
                $employeeIds
            );

        /*
        |--------------------------------------------------------------------------
        | Success
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->back()
            ->with(
                'success',
                'Attendance recalculation completed successfully. '
                    . $count
                    . ' daily metrics processed for '
                    . $startDate->format('F Y')
                    . '.'
            );
    }
}