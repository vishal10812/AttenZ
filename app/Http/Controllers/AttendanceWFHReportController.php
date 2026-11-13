<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WorkFromHome;
use Illuminate\Http\Request;
use App\Exports\WFHReportExport;
use App\Mail\WFHReportMail;
use App\Services\MailService;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceWFHReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // // Employee ko sirf apna naam dikhai dega.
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
            $reports = $this->getWFHReport($request);
        } else {
            $reports = collect();
        }

        return view(
            'attendance_reports.wfh_report.index',
            compact(
                'employees',
                'reports'
            )
        );
    }

    public function export(Request $request)
    {
        $reports = $this->getWFHReport($request);

        $fileName = 'WFH_Report_' . now()->format('Ymd_His') . '.xlsx';

        // Store Excel
        Excel::store(
            new WFHReportExport($reports),
            $fileName,
            'public'
        );

        // Send Mail
        $mailService = new MailService();

        $mailService->send(
            Auth::user()->email,
            new WFHReportMail($fileName),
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
            new WFHReportExport($reports),
            $fileName
        );
    }

    private function getWFHReport(Request $request)
    {
        $query = WorkFromHome::with('employee');

        // Employee Filter
        $user = auth()->user();

        // if ($user->hasRole('employee') && !$user->hasRole(['admin', 'manager'])) {

        //     // Employee sirf apni WFH report dekh sakta hai.
        //     $query->where('user_id', $user->id);

        // } elseif ($request->filled('employee')) {

        //     $employees = is_array($request->employee)
        //         ? $request->employee
        //         : [$request->employee];

        //     $query->whereIn('user_id', $employees);
        // }
        
        
        if ($user->hasRole('employee') && !$user->hasRole(['admin', 'manager'])) {

    // Existing Employee Logic - No Change
    $query->where('user_id', $user->id);

} elseif ($user->hasRole('contractor') && !$user->hasRole(['admin', 'manager'])) {

    // Contractor - Only Own WFH Report
    $query->where('user_id', $user->id);

} elseif ($request->filled('employee')) {

    $employees = is_array($request->employee)
        ? $request->employee
        : [$request->employee];

    $query->whereIn('user_id', $employees);
}
        
        
        

        // Status Filter
        if ($request->filled('status')) {
            $query->whereIn('status', $request->status);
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