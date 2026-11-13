<?php

namespace App\Http\Controllers;

use App\Exports\OnDutyReportExport;
use App\Models\OnDuty;
use App\Models\User;
use Illuminate\Http\Request;
use App\Mail\OnDutyReportMail;
use App\Services\MailService;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;


class AttendanceOnDutyReportController extends Controller
{
    /**
     * Display On Duty Report
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Employee ko sirf apna naam dikhai dega.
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
        
        

        if ($request->has('search')) {
            $reports = $this->getOnDutyReport($request);
        } else {
            $reports = collect();
        }

        return view(
            'attendance_reports.on_duty_report.index',
            compact(
                'employees',
                'reports'
            )
        );
    }

    /**
     * Export On Duty Report
     */
    public function export(Request $request)
    {
        $reports = $this->getOnDutyReport($request);

        $fileName = 'On_Duty_Report_' . now()->format('Ymd_His') . '.xlsx';

        // Store Excel
        Excel::store(
            new OnDutyReportExport($reports),
            $fileName,
            'public'
        );

        // Send Mail
        $mailService = new MailService();

        $mailService->send(
            Auth::user()->email,
            new OnDutyReportMail($fileName),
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
            new OnDutyReportExport($reports),
            $fileName
        );
    }

    /**
     * Get On Duty Report Data
     */
    private function getOnDutyReport(Request $request)
    {
        $query = OnDuty::with('employee');

        // Employee Filter
        $user = auth()->user();

        // if ($user->hasRole('employee') && !$user->hasRole(['admin', 'manager'])) {

        //     // Employee sirf apni On Duty report dekh sakta hai.
        //     $query->where('user_id', $user->id);

        // } elseif ($request->filled('employee')) {

        //     $employees = is_array($request->employee)
        //         ? $request->employee
        //         : [$request->employee];

        //     $query->whereIn(
        //         'user_id',
        //         $employees
        //     );
        // }
        
        
        if ($user->hasRole('employee') && !$user->hasRole(['admin', 'manager'])) {

    // Existing Employee Logic - No Change
    $query->where('user_id', $user->id);

} elseif ($user->hasRole('contractor') && !$user->hasRole(['admin', 'manager'])) {

    // Contractor - Only Own On Duty Report
    $query->where('user_id', $user->id);

} elseif ($request->filled('employee')) {

    $employees = is_array($request->employee)
        ? $request->employee
        : [$request->employee];

    $query->whereIn(
        'user_id',
        $employees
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

            $query->whereYear('date', $month[0])
                  ->whereMonth('date', $month[1]);
        }

        return $query
            ->orderBy('date', 'desc')
            ->get();
    }
}