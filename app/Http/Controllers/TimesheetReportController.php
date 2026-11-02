<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Timesheet;
use App\Models\TimesheetEntry;
use App\Models\User;
use App\Models\Customer;
// use App\Models\SubActivity;
use App\Models\Project;

use App\Exports\TimesheetStatusExport;
use App\Mail\TimesheetStatusReportMail;

use App\Exports\TimesheetSummaryExport;
use App\Mail\TimesheetSummaryReportMail;
use App\Services\MailService;

use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;



class TimesheetReportController extends Controller
{


    /*
    |--------------------------------------------------------------------------
    | SUMMARY REPORT
    |--------------------------------------------------------------------------
    */



    // public function summary(Request $request)
    // {


    //     $employees = User::where('status', 'active')
    //         ->orderBy('name')
    //         ->get();



    //     $customers = Customer::orderBy('customer')
    //         ->get();



    //     $projects = Project::where('status', 'active')
    //         ->orderBy('name')
    //         ->get();



    //     $reports = collect();



    //     if ($request->has('search')) {


    //         $reports = $this->getSummaryReport($request);
    //     }




    //     return view(
    //         'timesheets.timesheets_reports.summary_report.index',
    //         compact(
    //             'employees',
    //             'customers',
    //             'projects',
    //             'reports'
    //         )
    //     );
    // }



    public function summary(Request $request)
    {
        $employees = User::where('status', 'active')
            ->orderBy('name')
            ->get();

        $customers = Customer::orderBy('customer')
            ->get();

        $projects = Project::where('status', 'active')
            ->orderBy('name')
            ->get();

        $reports = collect();

        if ($request->has('search')) {
            $reports = $this->getSummaryReport($request, true);
        }

        return view(
            'timesheets.timesheets_reports.summary_report.index',
            compact(
                'employees',
                'customers',
                'projects',
                'reports'
            )
        );
    }


    /**
     * Summary Report
     *
     * Only APPROVED timesheets
     * Employee + Date + Customer + Project filters
     */
    private function getSummaryReport(Request $request, $paginate = true)
    {
        $customerIds = array_filter(
            (array) $request->input('customer', [])
        );

        $projectIds = array_filter(
            (array) $request->input('project', [])
        );

        $employeeIds = array_filter(
            (array) $request->input('employee', [])
        );

        /*
    |--------------------------------------------------------------------------
    | TIMESHEET ENTRY QUERY
    |--------------------------------------------------------------------------
    */

        $query = TimesheetEntry::query()
            ->select('timesheet_entries.*')
            ->join(
                'timesheets',
                'timesheet_entries.timesheet_id',
                '=',
                'timesheets.id'
            )
            ->join(
                'users',
                'timesheets.user_id',
                '=',
                'users.id'
            )
            ->with([
                'timesheet.user',
                'customer',
                'subActivity.project',
                'subActivity.activity',
            ]);

        /*
    |--------------------------------------------------------------------------
    | ONLY APPROVED TIMESHEETS
    |--------------------------------------------------------------------------
    */

        $query->where('timesheets.status', 'approved');

        /*
    |--------------------------------------------------------------------------
    | EMPLOYEE FILTER
    |--------------------------------------------------------------------------
    |
    | Employee = All
    | => employeeIds empty
    | => no employee filter
    |
    */

        if (!empty($employeeIds)) {
            $query->whereIn(
                'timesheets.user_id',
                $employeeIds
            );
        }

        /*
    |--------------------------------------------------------------------------
    | FROM DATE
    |--------------------------------------------------------------------------
    */

        if ($request->filled('from_date')) {
            $query->whereDate(
                'timesheet_entries.work_date',
                '>=',
                $request->from_date
            );
        }

        /*
    |--------------------------------------------------------------------------
    | TO DATE
    |--------------------------------------------------------------------------
    */

        if ($request->filled('to_date')) {
            $query->whereDate(
                'timesheet_entries.work_date',
                '<=',
                $request->to_date
            );
        }

        /*
    |--------------------------------------------------------------------------
    | CUSTOMER FILTER
    |--------------------------------------------------------------------------
    |
    | Customer = All
    | => customerIds empty
    | => NO customer condition
    | => blank/null customer entries ALSO included
    |
    */

        if (!empty($customerIds)) {
            $query->whereIn(
                'timesheet_entries.customer_id',
                $customerIds
            );
        }

        /*
    |--------------------------------------------------------------------------
    | PROJECT FILTER
    |--------------------------------------------------------------------------
    |
    | Project = All
    | => no project condition
    | => entries without project ALSO included
    |
    */

        if (!empty($projectIds)) {
            $query->whereHas(
                'subActivity',
                function ($q) use ($projectIds) {
                    $q->whereIn(
                        'project_id',
                        $projectIds
                    );
                }
            );
        }

        /*
    |--------------------------------------------------------------------------
    | SORTING
    |--------------------------------------------------------------------------
    |
    | First Employee name
    | Then Date ascending
    | Then Entry ID
    |
    | Example:
    |
    | Km Sonee
    |   01-Aug
    |   02-Aug
    |   ...
    |   31-Aug
    |
    | Nikita
    |   01-Aug
    |   02-Aug
    |   ...
    |
    */

        $query
            ->orderBy('users.name', 'asc')
            ->orderBy('timesheet_entries.work_date', 'asc')
            ->orderBy('timesheet_entries.id', 'asc');

        /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */

        if ($paginate) {
            return $query
                ->paginate(20)
                ->withQueryString();
        }

        /*
    |--------------------------------------------------------------------------
    | EXPORT / MAIL
    |--------------------------------------------------------------------------
    */

        return $query->get();
    }


    /*
    |--------------------------------------------------------------------------
    | SUMMARY REPORT DATA
    |--------------------------------------------------------------------------
    */



    // private function getSummaryReport(Request $request)
    // {
    //     $customerIds = $request->filled('customer') ? (array) $request->customer : [];
    //     $projectIds  = $request->filled('project')  ? (array) $request->project  : [];
    //     $employeeIds = $request->filled('employee') ? (array) $request->employee : [];

    //     $query = Timesheet::with([
    //         'user',
    //         'entries' => function ($q) use ($customerIds, $projectIds, $request) {
    //             if (!empty($customerIds)) {
    //                 $q->whereIn('customer_id', $customerIds);
    //             }

    //             if (!empty($projectIds)) {
    //                 $q->whereHas('subActivity', function ($subQ) use ($projectIds) {
    //                     $subQ->whereIn('project_id', $projectIds);
    //                 });
    //             }

    //             if ($request->filled('from_date')) {
    //                 $q->whereDate('work_date', '>=', $request->from_date);
    //             }

    //             if ($request->filled('to_date')) {
    //                 $q->whereDate('work_date', '<=', $request->to_date);
    //             }
    //         },
    //         'entries.customer',
    //         'entries.subActivity.project',
    //         'entries.subActivity.activity'
    //     ]);

    //     // Employee Filter
    //     if (!empty($employeeIds)) {
    //         $query->whereIn(
    //             'user_id',
    //             $employeeIds
    //         );
    //     }

    //     // From Date
    //     if ($request->filled('from_date')) {
    //         $query->whereDate(
    //             'week_end',
    //             '>=',
    //             $request->from_date
    //         );
    //     }

    //     // To Date
    //     if ($request->filled('to_date')) {
    //         $query->whereDate(
    //             'week_start',
    //             '<=',
    //             $request->to_date
    //         );
    //     }

    //     // Customer Filter
    //     if (!empty($customerIds)) {
    //         $query->whereHas(
    //             'entries',
    //             function ($q) use ($customerIds) {
    //                 $q->whereIn(
    //                     'customer_id',
    //                     $customerIds
    //                 );
    //             }
    //         );
    //     }

    //     // Project Filter
    //     if (!empty($projectIds)) {
    //         $query->whereHas(
    //             'entries.subActivity',
    //             function ($q) use ($projectIds) {
    //                 $q->whereIn(
    //                     'project_id',
    //                     $projectIds
    //                 );
    //             }
    //         );
    //     }

    //     return $query
    //         ->orderBy(
    //             'week_start',
    //             'desc'
    //         )
    //         ->get();
    // }








    /*
    |--------------------------------------------------------------------------
    | SUMMARY EXPORT
    |--------------------------------------------------------------------------
    */



    public function summaryExport(Request $request)
    {


        $reports = $this->getSummaryReport($request, false);



        $fileName = 'Timesheet_Summary_Report_'
            . now()->format('Ymd_His')
            . '.xlsx';





        Excel::store(

            new TimesheetSummaryExport($reports),

            $fileName,

            'public'

        );







        $mailService = new MailService();



        $mailService->send(

            Auth::user()->email,

            new TimesheetSummaryReportMail($fileName),

            null,

            null,

            ['attendance.notify@unibs.in'],

            [],

            [
                storage_path(
                    'app/public/' . $fileName
                )
            ]

        );







        return Excel::download(

            new TimesheetSummaryExport($reports),

            $fileName

        );
    }











    /*
    |--------------------------------------------------------------------------
    | SUMMARY MAIL
    |--------------------------------------------------------------------------
    */



    public function summaryMail(Request $request)
    {

        $reports = $this->getSummaryReport($request);


        $fileName = 'Timesheet_Summary_Report_'
            . now()->format('Ymd_His')
            . '.xlsx';



        Excel::store(
            new TimesheetSummaryExport($reports),
            $fileName,
            'public'
        );



        $mailService = new MailService();




        $mailService->send(

            Auth::user()->email,

            new TimesheetSummaryReportMail($fileName),

            null,

            null,

            ['attendance.notify@unibs.in'],

            [],

            [
                storage_path(
                    'app/public/' . $fileName
                )
            ]

        );


        return back()->with(
            'success',
            'Summary Report Mail Sent Successfully'
        );
    }


    // SUMMARY END
































    /*
|--------------------------------------------------------------------------
| STATUS REPORT
|--------------------------------------------------------------------------
*/

    public function status(Request $request)
    {

        $employees = User::where('status', 'active')
            ->orderBy('name')
            ->get();


        $weeks = [];

        $report = [];



        if ($request->has('search')) {

            $data = $this->getStatusReport($request);


            $weeks  = $data['weeks'];

            $report = $data['report'];
        }



        return view(
            'timesheets.timesheets_reports.status_report.index',
            compact(
                'employees',
                'weeks',
                'report'
            )
        );
    }






    /*
|--------------------------------------------------------------------------
| STATUS REPORT DATA
|--------------------------------------------------------------------------
*/

    private function getStatusReport(Request $request)
    {


        /*
    |--------------------------------------------------------------------------
    | Date Range
    |--------------------------------------------------------------------------
    */

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $start = Carbon::parse($request->start_date)
                ->startOfWeek();

            $end = Carbon::parse($request->end_date)
                ->endOfDay();
        }




        switch ($request->date_range) {

            case 'this_week':

                $start = Carbon::now()->startOfWeek();

                $end = Carbon::now()->endOfWeek();

                break;



            case 'last_week':

                $start = Carbon::now()
                    ->subWeek()
                    ->startOfWeek();

                $end = Carbon::now()
                    ->subWeek()
                    ->endOfWeek();

                break;



            case 'this_month':

                $start = Carbon::now()
                    ->startOfMonth();

                $end = Carbon::now()
                    ->endOfMonth();

                break;



            case 'last_month':

                $start = Carbon::now()
                    ->subMonth()
                    ->startOfMonth();

                $end = Carbon::now()
                    ->subMonth()
                    ->endOfMonth();

                break;



            case 'last_two_month':

                $start = Carbon::now()
                    ->subMonths(2)
                    ->startOfMonth();

                $end = Carbon::now()
                    ->endOfMonth();

                break;



            default:

                $start = Carbon::now()
                    ->startOfMonth();

                $end = Carbon::now()
                    ->endOfMonth();

                break;
        }







        /*
    |--------------------------------------------------------------------------
    | Generate Weekly Columns
    |--------------------------------------------------------------------------
    */


        $weeks = [];


        $current = $start->copy()
            ->startOfWeek();



        while ($current <= $end) {


            $weekStart = $current->copy();

            $weekEnd = $current->copy()
                ->endOfWeek();



            $weeks[] = [

                'start' => $weekStart->format('Y-m-d'),

                'end' => $weekEnd->format('Y-m-d'),


                'label' =>

                $weekStart->format('d-M-Y')
                    . ' To ' .
                    $weekEnd->format('d-M-Y')

            ];



            $current->addWeek();
        }








        /*
    |--------------------------------------------------------------------------
    | Employee Filter
    |--------------------------------------------------------------------------
    */


        $employeeQuery = User::where('status', 'active');


        if ($request->filled('employee')) {

            $employeeQuery->whereIn(
                'id',
                $request->employee
            );
        }



        $employees = $employeeQuery
            ->orderBy('name')
            ->get();








        /*
    |--------------------------------------------------------------------------
    | Timesheet Data
    |--------------------------------------------------------------------------
    */


        $timesheets = Timesheet::whereBetween(
            'week_start',
            [
                $start->format('Y-m-d'),
                $end->format('Y-m-d')
            ]
        )
            ->get()
            ->groupBy('user_id');








        /*
    |--------------------------------------------------------------------------
    | Create Employee Wise Status Matrix
    |--------------------------------------------------------------------------
    */


        $report = [];



        foreach ($employees as $employee) {


            foreach ($weeks as $week) {

                $employeeTimesheets = $timesheets->get($employee->id);


                $timesheet = null;


                if ($employeeTimesheets) {

                    $timesheet = $employeeTimesheets->first(function ($item) use ($week) {

                        return Carbon::parse($item->week_start)
                            ->format('Y-m-d')
                            ==
                            $week['start'];
                    });
                }





                if (!$timesheet) {

                    $status = "Not Submitted";
                } else {

                    $status = ucfirst($timesheet->status);
                }





                /*
            |--------------------------------------------------------------------------
            | Status Filter
            |--------------------------------------------------------------------------
            */

                if (
                    $request->filled('status')
                    &&
                    !in_array(
                        $status,
                        $request->status
                    )
                ) {
                    continue;
                }






                $report[$employee->id] = [
                    'name' => $employee->name,
                    'status' => $report[$employee->id]['status'] ?? []
                ];


                $report[$employee->id]['status'][$week['label']] = $status;
            }
        }







        return [

            'weeks' => $weeks,

            'report' => $report

        ];
    }



    //  STATUS  EXPORT 


    public function statusExport(Request $request)
    {

        $data = $this->getStatusReport($request);


        $fileName = 'Timesheet_Status_Report_'
            . now()->format('Ymd_His')
            . '.xlsx';



        Excel::store(
            new TimesheetStatusExport(
                $data['report'],
                $data['weeks']
            ),
            $fileName,
            'public'
        );



        // Mail Send




        $mailService = new MailService();




        $mailService->send(

            Auth::user()->email,

            new TimesheetStatusReportMail($fileName),
            null,

            null,

            ['attendance.notify@unibs.in'],

            [],

            [
                storage_path(
                    'app/public/' . $fileName
                )
            ]

        );




        // Download Excel

        return Excel::download(

            new TimesheetStatusExport(
                $data['report'],
                $data['weeks']
            ),

            $fileName

        );
    }










    // STATUS MAIL 


    public function statusMail(Request $request)
    {

        $data = $this->getStatusReport($request);



        $fileName = 'Timesheet_Status_Report_'
            . now()->format('Ymd_His')
            . '.xlsx';



        Excel::store(
            new TimesheetStatusExport(
                $data['report'],
                $data['weeks']
            ),
            $fileName,
            'public'
        );






        $mailService = new MailService();

        $mailService->send(

            Auth::user()->email,

            new TimesheetStatusReportMail($fileName),

            null,

            null,

            ['attendance.notify@unibs.in'],

            [],

            [
                storage_path(
                    'app/public/' . $fileName
                )
            ]

        );


        return back()->with(
            'success',
            'Status Report Mail Sent Successfully'
        );
    }
}
