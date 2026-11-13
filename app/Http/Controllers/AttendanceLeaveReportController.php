<?php

namespace App\Http\Controllers;

use App\Exports\LeaveReportExport;
use App\Mail\LeaveReportMail;
use App\Services\MailService;
use Illuminate\Support\Facades\Auth;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

class AttendanceLeaveReportController extends Controller
{
    /**
     * Display Leave Report
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // if ($user->hasRole('employee') && !$user->hasRole(['admin', 'manager'])) {
        //     $employees = User::where('id', $user->id)->get();
        // } else {
        //     $employees = User::where('status', 'active')
        //         ->orderBy('name')
        //         ->get();
        // }
        
       if ($user->hasRole('employee') && !$user->hasRole(['admin', 'manager'])) {

    // Existing Employee Logic - No Change
    $employees = User::where('id', $user->id)->get();

} elseif ($user->hasRole('contractor') && !$user->hasRole(['admin', 'manager'])) {

    // Contractor - Only Own Name
    $employees = User::where('id', $user->id)->get();

} else {

    $employees = User::where('status', 'active')
        ->orderBy('name')
        ->get();
}
        

        // Leave Types
        $leaveTypes = LeaveType::orderBy('leave_name')
            ->get();

        // Leave Reports
        if ($request->has('search')) {
            $reports = $this->getLeaveReport($request);
        } else {
            $reports = collect();
        }

        return view(
            'attendance_reports.leave_report.index',
            compact(
                'employees',
                'leaveTypes',
                'reports'
            )
        );
    }

    /**
     * Export Leave Report
     */
    public function export(Request $request)
    {
        $reports = $this->getLeaveReport($request);

        $fileName = 'Leave_Report_' . now()->format('Ymd_His') . '.xlsx';

        // Store Excel
        Excel::store(
            new LeaveReportExport($reports),
            $fileName,
            'public'
        );

        // Send Mail
        $mailService = new MailService();

        $mailService->send(
            Auth::user()->email,
            new LeaveReportMail($fileName),
            null,
            null,
            ['attendance.notify@unibs.in'],
            [],
            [
                storage_path('app/public/' . $fileName)
            ]
        );

        // Download Excel
        return Excel::download(
            new LeaveReportExport($reports),
            $fileName
        );
    }

    /**
     * Get Leave Report Data
     */
    private function getLeaveReport(Request $request)
    {
        $query = LeaveRequest::with([
            'employee',
            'leaveType'
        ]);

        // Employee Filter
        $user = Auth::user();

        // if ($user->hasRole('employee') && !$user->hasRole(['admin', 'manager'])) {
        //     $query->where('created_by', $user->id);
        // } elseif ($request->filled('employee')) {
        //     $employees = is_array($request->employee)
        //         ? $request->employee
        //         : [$request->employee];

        //     $query->whereIn(
        //         'created_by',
        //         $employees
        //     );
        // }
        
        
        if ($user->hasRole('employee') && !$user->hasRole(['admin', 'manager'])) {

    // Existing Employee Logic - No Change
    $query->where('created_by', $user->id);

} elseif ($user->hasRole('contractor') && !$user->hasRole(['admin', 'manager'])) {

    // Contractor - Only Own Leave Reports
    $query->where('created_by', $user->id);

} elseif ($request->filled('employee')) {

    $employees = is_array($request->employee)
        ? $request->employee
        : [$request->employee];

    $query->whereIn(
        'created_by',
        $employees
    );
}



        // Leave Type Filter
        if ($request->filled('leave_type')) {
            $query->whereIn(
                'leave_type_id',
                $request->leave_type
            );
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->whereIn(
                'status',
                $request->status
            );
        }

        // Month Filter
        if ($request->filled('month')) {
            $month = explode('-', $request->month);

            $query->whereYear(
                'start_date',
                $month[0]
            )
                ->whereMonth(
                    'start_date',
                    $month[1]
                );
        }

        //         $reports = $this->getLeaveReport($request);

        // dd($query->toSql(), $query->getBindings(), $query->get());

        return $query
            ->orderBy('start_date', 'desc')
            ->get();
    }
}