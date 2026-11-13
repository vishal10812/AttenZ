<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CompOff;
use Illuminate\Http\Request;
use App\Exports\CompOffReportExport;
use App\Mail\CompOffReportMail;
use App\Services\MailService;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceCompOffReportController extends Controller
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
            $reports = $this->getCompOffReport($request);
        } else {
            $reports = collect();
        }

        return view(
            'attendance_reports.comp_off_report.index',
            compact(
                'employees',
                'reports'
            )
        );
    }

    public function export(Request $request)
    {
        $reports = $this->getCompOffReport($request);

        $fileName = 'CompOff_Report_' . now()->format('Ymd_His') . '.xlsx';

        Excel::store(
            new CompOffReportExport($reports),
            $fileName,
            'public'
        );

        $mailService = new MailService();

        $mailService->send(
            Auth::user()->email,
            new CompOffReportMail($fileName),
            null,
            null,
            ['attendance.notify@unibs.in'],
            [],
            [
                storage_path('app/public/' . $fileName)
            ]
        );

        return Excel::download(
            new CompOffReportExport($reports),
            $fileName
        );
    }

    private function getCompOffReport(Request $request)
    {
        $query = CompOff::with('employee');

        // Employee Filter
        $user = auth()->user();

        // if ($user->hasRole('employee') && !$user->hasRole(['admin', 'manager'])) {

        //     // Employee sirf apni Comp Off report dekh sakta hai.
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

    // Contractor - Only Own Comp Off Report
    $query->where('user_id', $user->id);

} elseif ($request->filled('employee')) {

    $employees = is_array($request->employee)
        ? $request->employee
        : [$request->employee];

    $query->whereIn('user_id', $employees);
}

        if ($request->filled('status')) {
            $query->whereIn('status', $request->status);
        }

        if ($request->filled('month')) {

            $month = explode('-', $request->month);

            $query->whereYear('day_worked', $month[0])
                  ->whereMonth('day_worked', $month[1]);
        }

        return $query
            ->orderBy('day_worked', 'desc')
            ->get();
    }
}