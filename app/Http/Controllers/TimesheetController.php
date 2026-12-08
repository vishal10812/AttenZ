<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTimesheetRequest;
use App\Mail\TimesheetSubmittedMail;
use App\Models\Customer;
use App\Models\Project;
use App\Models\Timesheet;
use App\Models\TimesheetEntry;
use App\Models\ToolsMaster;
use App\Services\MailService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\CustomerContractorMapping;
use Illuminate\Validation\ValidationException;
use App\Models\AttendanceMetric;
use App\Models\OnDuty;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class TimesheetController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $timesheets = Timesheet::where('user_id', Auth::id())
            ->orderBy('week_start', 'desc')
            ->paginate(10);

        return view('timesheets.index', compact('timesheets'));
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $user = Auth::user();
        
        // add 
        
        
        // ///  // Attendance metrics for the logged-in employee
        // $attendanceMetrics = AttendanceMetric::where('user_id', $user->id)
        //     ->get(['date', 'avg_hours', 'on_duty_hours'])
        //     ->mapWithKeys(function ($metric) {
        //         return [
        //             Carbon::parse($metric->date)->format('Y-m-d') => [
        //                 'avg_hours' => (float) ($metric->avg_hours ?? 0),
        //                 'on_duty_hours' => (float) ($metric->on_duty_hours ?? 0),
        //             ],
        //         ];
        //     })
        //     ->toArray();
        
        
        
$attendanceMetrics = AttendanceMetric::where('user_id', $user->id)
    ->get()
    ->mapWithKeys(function ($metric) {
        return [
            Carbon::parse($metric->date)->format('Y-m-d') => [
                'avg_hours' => (float) ($metric->avg_hours ?? 0),
                'on_duty_hours' => (float) ($metric->on_duty_hours ?? 0),
                'wfh_hours' => (float) ($metric->wfh_hours ?? 0),
            ],
        ];
    })
    ->toArray();

        
        
        

        //
$approvedLeaves = DB::connection('tenant')
    ->table('leave_requests as lr')
    ->leftJoin('leave_types as lt', 'lt.id', '=', 'lr.leave_type_id')
    ->where('lr.created_by', auth()->id())
    ->where('lr.status', 'approved')
    ->select(
        'lr.start_date',
        'lr.end_date',
        'lr.duration',
        'lr.leave_days',
        'lt.leave_name as type'
    )
    ->get()
    ->map(function ($leave) {
        return [
            'start_date' => \Carbon\Carbon::parse($leave->start_date)->format('Y-m-d'),
            'end_date' => \Carbon\Carbon::parse($leave->end_date)->format('Y-m-d'),
            'type' => $leave->type ?? 'Leave',
            'duration' => $leave->duration ?? 'Full Day',
            'leave_days' => (float) ($leave->leave_days ?? 0),
        ];
    })
    ->toArray();


        /*
        |--------------------------------------------------------------------------
        | Projects
        |--------------------------------------------------------------------------
        | Active projects
        | Active activities
        | Active sub activities
        */

        $projects = Project::with([
            'activities' => function ($query) {
                $query->where('status', 'active')
                    ->orderBy('name')
                    ->with([
                        'subActivities' => function ($query) {
                            $query->where('status', 'active')
                                ->orderBy('name');
                        }
                    ]);
            }
        ])
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Customers
        |--------------------------------------------------------------------------
        | Contractor:
        | Assigned active customers only.
        |
        | Employee / Other Users:
        | Active + Inactive customers.
        */

        if ($user->hasRole('contractor')) {

            $customerIds = CustomerContractorMapping::where(
                'contractor_id',
                $user->id
            )
                ->pluck('customer_id');

            $customers = Customer::whereIn('id', $customerIds)
                ->orderBy('customer')
                ->get();
        } else {

            $customers = Customer::orderBy('customer')
                ->get();
        }

        // dd($customers);

        return view('timesheets.create', compact(
            'projects',
            'attendanceMetrics',
            'customers',
            'approvedLeaves',
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(StoreTimesheetRequest $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Week
        |--------------------------------------------------------------------------
        */

        $existing = Timesheet::where('user_id', Auth::id())
            ->where('week_start', $request->week_start)
            ->first();

        if ($existing) {
            return redirect()
                ->route('timesheets.create')
                ->with(
                    'error',
                    'Timesheet for this week already exists.'
                );
        }
        
        //add
        
        
        
$timesheet = null;

        DB::transaction(function () use ($request, &$timesheet) {

            /*
            |--------------------------------------------------------------------------
            | Calculate Total Minutes
            |--------------------------------------------------------------------------
            */

            $grandTotalMinutes = 0;

            foreach ($request->tasks as $rows) {

                foreach ($rows['hours'] as $i => $h) {

                    $hours = (int) ($h ?? 0);
                    $minutes = (int) ($rows['minutes'][$i] ?? 0);

                    if ($minutes >= 60) {
                        $hours += intdiv($minutes, 60);
                        $minutes = $minutes % 60;
                    }

                    $grandTotalMinutes +=
                        ($hours * 60) + $minutes;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | At Least One Working Time
            |--------------------------------------------------------------------------
            */

            if ($grandTotalMinutes <= 0) {
                throw ValidationException::withMessages([
                    'tasks' =>
                    'At least one task with working hours is required.'
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Total Hours + Minutes
            |--------------------------------------------------------------------------
            */

            $totalHours = intdiv(
                $grandTotalMinutes,
                60
            );

            $totalMinutes = $grandTotalMinutes % 60;

            $totalTime = round(
                $totalHours + ($totalMinutes / 60),
                2
            );

            /*
            |--------------------------------------------------------------------------
            | Create Timesheet
            |--------------------------------------------------------------------------
            */

            $timesheet = Timesheet::create([
                'user_id' => Auth::id(),
                'week_start' => $request->week_start,
                'week_end' => $request->week_end,
                'user_remarks' => $request->user_remarks,
                'status' => 'draft',

                'total_hours' => $totalHours,
                'total_minutes' => $totalMinutes,
                'total_time' => $totalTime,

                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | Create Entries
            |--------------------------------------------------------------------------
            */

            foreach ($request->tasks as $date => $rows) {

                foreach ($rows['hours'] as $i => $h) {

                    $hours = (int) ($h ?? 0);
                    $minutes = (int) ($rows['minutes'][$i] ?? 0);

                    if ($minutes >= 60) {
                        $hours += intdiv($minutes, 60);
                        $minutes = $minutes % 60;
                    }

                    $entryTotalMinutes =
                        ($hours * 60) + $minutes;

                    /*
                    |--------------------------------------------------------------------------
                    | Check Other Data
                    |--------------------------------------------------------------------------
                    */

                    $hasOtherData =
                        !empty($rows['sub_activity_id'][$i]) ||
                        !empty($rows['customer_id'][$i]) ||
                        !empty($rows['request_id'][$i]);

                    /*
                    |--------------------------------------------------------------------------
                    | Data Selected But No Time
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $hasOtherData &&
                        $entryTotalMinutes <= 0
                    ) {
                        throw ValidationException::withMessages([
                            'tasks' =>
                            'Working hours are required for each task row.'
                        ]);
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Time Selected But Sub Activity Missing
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $entryTotalMinutes > 0 &&
                        empty($rows['sub_activity_id'][$i])
                    ) {
                        throw ValidationException::withMessages([
                            'tasks' =>
                            'Sub Activity is required when working time is selected.'
                        ]);
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Skip Empty Row
                    |--------------------------------------------------------------------------
                    */

                    if ($entryTotalMinutes <= 0) {
                        continue;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Save Entry
                    |--------------------------------------------------------------------------
                    */

                    TimesheetEntry::create([
                        'timesheet_id' =>
                        $timesheet->id,

                        'work_date' =>
                        $date,
                        
                        'task_id' => $rows['task_id'][$i] ?? null,

                        'sub_activity_id' =>
                        $rows['sub_activity_id'][$i] ?? null,

                        'hours' =>
                        $hours,

                        'minutes' =>
                        $minutes,

                        'remarks' =>
                        $rows['description'][$i] ?? null,

                        'customer_id' =>
                        $rows['customer_id'][$i] ?? null,

                        'request_id' =>
                        $rows['request_id'][$i] ?? null,

                        'created_by' =>
                        Auth::id(),

                        'updated_by' =>
                        Auth::id(),
                    ]);
                }
            }
        });

        return redirect()
            ->route('timesheets.index')
            ->with(
                'success',
                'Timesheet saved as draft successfully'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | PREVIOUS WEEK
    |--------------------------------------------------------------------------
    */

    public function previousWeek()
    {
        $timesheet = Timesheet::where('user_id', Auth::id())
            ->orderBy('week_start', 'desc')
            ->first();

        if (!$timesheet) {
            return response()->json([]);
        }

        $weekStart = \Carbon\Carbon::parse(
            $timesheet->week_start
        )->startOfDay();

        $entries = TimesheetEntry::where(
            'timesheet_id',
            $timesheet->id
        )
            ->orderBy('work_date')
            ->get()
            ->groupBy(function ($row) use ($weekStart) {

                return $weekStart->diffInDays(
                    \Carbon\Carbon::parse(
                        $row->work_date
                    )->startOfDay()
                );
            })
            ->map(function ($rows) {

                return $rows->map(function ($row) {

                    $storedMinutes =
                        (int) ($row->minutes ?? 0);

                    /*
                    |--------------------------------------------------------------------------
                    | Old Data
                    |--------------------------------------------------------------------------
                    */

                    if ($storedMinutes > 60) {

                        $hours = intdiv(
                            $storedMinutes,
                            60
                        );

                        $minutes =
                            $storedMinutes % 60;
                    } else {

                        $hours =
                            (int) ($row->hours ?? 0);

                        $minutes =
                            $storedMinutes;

                        /*
                        |--------------------------------------------------------------------------
                        | Old Decimal Hours
                        |--------------------------------------------------------------------------
                        */

                        if (
                            $storedMinutes <= 0 &&
                            (float) $row->hours > 0 &&
                            floor((float) $row->hours) !=
                            (float) $row->hours
                        ) {

                            $hours =
                                (int) floor(
                                    (float) $row->hours
                                );

                            $minutes =
                                (int) round(
                                    (
                                        (float) $row->hours -
                                        $hours
                                    ) * 60
                                );
                        }
                    }

                    return [
                        'sub_activity_id' =>
                        $row->sub_activity_id,

                        'customer_id' =>
                        $row->customer_id,

                        'request_id' =>
                        $row->request_id,

                        'hours' =>
                        $hours,

                        'minutes' =>
                        $minutes,

                        'description' =>
                        $row->remarks,
                    ];
                });
            });

        return response()->json($entries);
    }


    /*
    |--------------------------------------------------------------------------
    | SUBMIT
    |--------------------------------------------------------------------------
    */

    public function submit(Timesheet $timesheet)
    {
        if ($timesheet->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array(
            $timesheet->status,
            ['draft', 'rejected']
        )) {
            return back()->with(
                'error',
                'Only draft or rejected timesheets can be submitted.'
            );
        }
        
        
       // add 
       
       if (!Auth::user()->hasRole('contractor')) {

/*
|--------------------------------------------------------------------------
| Restrict Effort More Than Attendance Hours On Submit
|--------------------------------------------------------------------------
*/

$entries = TimesheetEntry::where('timesheet_id', $timesheet->id)
    ->get(['work_date', 'hours', 'minutes']);

$dailyEffort = $entries->groupBy(function ($entry) {
    return \Carbon\Carbon::parse($entry->work_date)->format('Y-m-d');
});

$attendanceMetrics = \App\Models\AttendanceMetric::where(
    'user_id',
    $timesheet->user_id
)
    ->whereIn('date', $dailyEffort->keys())
    ->get(['date', 'avg_hours'])
    ->keyBy(function ($metric) {
        return \Carbon\Carbon::parse($metric->date)->format('Y-m-d');
    });

foreach ($dailyEffort as $date => $dateEntries) {

    $effortMinutes = $dateEntries->sum(function ($entry) {
        return ((int) $entry->hours * 60)
            + (int) $entry->minutes;
    });

    $metric = $attendanceMetrics->get($date);

    $attendanceMinutes = $metric
        ? (int) round((float) $metric->avg_hours * 60)
        : 0;

    if ($effortMinutes > $attendanceMinutes) {
        return back()->with(
            'error',
            sprintf(
                '%s: Effort cannot exceed attendance hours (%dh %dm).',
                $date,
                intdiv($attendanceMinutes, 60),
                $attendanceMinutes % 60
            )
        );
    }
}

        }

        $timesheet->update([
            'status' =>
            'submitted',

            'user_submission_at' =>
            now(),
        ]);

        // $config = ToolsMaster::first();

        try {

            $html = view(
                'emails.timesheet-submitted',
                [
                    'timesheet' =>
                    $timesheet,
                ]
            )->render();

            $to =
                $timesheet->user->manager->email;

            $cc = array_filter([
                $timesheet->user->email,
                'timesheet.notify@unibs.in',
            ]);

            app(MailService::class)->send(
                $to,
                new TimesheetSubmittedMail($timesheet),
                'Timesheet Submitted - ' .
                    $timesheet->user->name,
                $html,
                $cc,
                []
            );
        } catch (\Throwable $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );
        }

        return redirect()
            ->route('timesheets.index')
            ->with(
                'success',
                'Timesheet submitted successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $timesheet = Timesheet::with('user')
            ->findOrFail($id);

        $entries = TimesheetEntry::with([
            'subActivity',
            'subActivity.activity',
            'subActivity.activity.project',
            'customer',
        ])
            ->where(
                'timesheet_id',
                $timesheet->id
            )
            ->orderBy('work_date')
            ->paginate(10);

        /*
        |--------------------------------------------------------------------------
        | Calculate Total From Entries
        |--------------------------------------------------------------------------
        */

        $allEntries = TimesheetEntry::where(
            'timesheet_id',
            $timesheet->id
        )->get();

        $totalMinutes =
            $allEntries->sum(function ($entry) {

                $storedMinutes =
                    (int) ($entry->minutes ?? 0);

                if ($storedMinutes > 60) {
                    return $storedMinutes;
                }

                return (
                    ((int) ($entry->hours ?? 0)) * 60
                ) + $storedMinutes;
            });

        $totalHours = round(
            $totalMinutes / 60,
            2
        );

        return view(
            'timesheets.show',
            compact(
                'timesheet',
                'entries',
                'totalHours'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(Timesheet $timesheet)
    {
        if ($timesheet->user_id !== Auth::id()) {
            abort(403);
        }
        
        $user = Auth::user();
        
        // add
// $dailySummary = [];

// $weekStart = Carbon::parse($timesheet->week_start)->startOfDay();
// $weekEnd = Carbon::parse($timesheet->week_end)->startOfDay();

// $attendanceMetrics = AttendanceMetric::where('user_id', $user->id)
//     ->whereBetween('date', [
//         $weekStart->toDateString(),
//         $weekEnd->toDateString(),
//     ])
//     ->get()
//     ->keyBy(function ($metric) {
//         return Carbon::parse($metric->date)->toDateString();
//     });

// $approvedLeaves = DB::connection('tenant')
//     ->table('leave_requests as lr')
//     ->leftJoin('leave_types as lt', 'lt.id', '=', 'lr.leave_type_id')
//     ->where('lr.created_by', $user->id)
//     ->where('lr.status', 'approved')
//     ->whereDate('lr.start_date', '<=', $weekEnd->toDateString())
//     ->whereDate('lr.end_date', '>=', $weekStart->toDateString())
//     ->select(
//         'lr.start_date',
//         'lr.end_date',
//         'lr.duration',
//         'lr.leave_days',
//         'lt.leave_name as type'
//     )
//     ->get();

// foreach (\Carbon\CarbonPeriod::create($weekStart, $weekEnd) as $day) {
//     $date = $day->toDateString();
//     $metric = $attendanceMetrics->get($date);

//     $leaveForDay = $approvedLeaves->filter(function ($leave) use ($date) {
//         return $date >= Carbon::parse($leave->start_date)->toDateString()
//             && $date <= Carbon::parse($leave->end_date)->toDateString();
//     });

//     $dailySummary[$date] = [
//         'attendance_hours' => (float) ($metric->avg_hours ?? 0),
//         'on_duty_hours' => (float) ($metric->on_duty_hours ?? 0),
//         'leave' => $leaveForDay->map(function ($leave) {
//             return [
//                 'type' => $leave->type ?? 'Leave',
//                 'duration' => $leave->duration ?? '',
//                 'leave_days' => $leave->leave_days ?? 0,
//             ];
//         })->values()->all(),
//     ];
// }



$dailySummary = [];

$weekStart = Carbon::parse($timesheet->week_start)->startOfDay();
$weekEnd = Carbon::parse($timesheet->week_end)->startOfDay();

$attendanceMetrics = AttendanceMetric::where('user_id', $user->id)
    ->whereBetween('date', [
        $weekStart->toDateString(),
        $weekEnd->toDateString(),
    ])
    ->get()
    ->keyBy(function ($metric) {
        return Carbon::parse($metric->date)->toDateString();
    });

$approvedLeaves = DB::connection('tenant')
    ->table('leave_requests as lr')
    ->leftJoin('leave_types as lt', 'lt.id', '=', 'lr.leave_type_id')
    ->where('lr.created_by', $user->id)
    ->where('lr.status', 'approved')
    ->whereDate('lr.start_date', '<=', $weekEnd->toDateString())
    ->whereDate('lr.end_date', '>=', $weekStart->toDateString())
    ->select(
        'lr.start_date',
        'lr.end_date',
        'lr.duration',
        'lr.leave_days',
        'lt.leave_name as type'
    )
    ->get();

foreach (\Carbon\CarbonPeriod::create($weekStart, $weekEnd) as $day) {
    $date = $day->toDateString();
    $metric = $attendanceMetrics->get($date);

    $leaveForDay = $approvedLeaves->filter(function ($leave) use ($date) {
        return $date >= Carbon::parse($leave->start_date)->toDateString()
            && $date <= Carbon::parse($leave->end_date)->toDateString();
    });

    $dailySummary[$date] = [
        'attendance_hours' => (float) ($metric->avg_hours ?? 0),
        'on_duty_hours' => (float) ($metric->on_duty_hours ?? 0),
        'wfh_hours' => (float) ($metric->wfh_hours ?? 0),
        'leave' => $leaveForDay->map(function ($leave) {
            return [
                'type' => $leave->type ?? 'Leave',
                'duration' => $leave->duration ?? '',
                'leave_days' => $leave->leave_days ?? 0,
            ];
        })->values()->all(),
    ];
}



        if (!in_array(
            $timesheet->status,
            ['draft', 'rejected']
        )) {
            return redirect()
                ->route(
                    'timesheets.show',
                    $timesheet->id
                )
                ->with(
                    'error',
                    'Only draft or rejected timesheets can be edited.'
                );
        }

        $timesheet->load([
            'entries' => function ($query) {
                $query->orderBy('work_date');
            },

            'entries.subActivity',

            'entries.subActivity.activity',

            'entries.subActivity.activity.project',
        ]);

        $timesheetData = $timesheet->entries
            ->groupBy('work_date')
            ->map(function ($rows) {

                return $rows->map(function ($row) {

                    $projectId = null;
                    $activityId = null;

                    if ($row->subActivity) {

                        $activityId =
                            $row->subActivity->activity_id;

                        if ($row->subActivity->activity) {

                            $projectId =
                                $row->subActivity
                                ->activity
                                ->project_id;
                        }
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Stored Hours + Minutes
                    |--------------------------------------------------------------------------
                    */

                    $storedMinutes =
                        (int) ($row->minutes ?? 0);

                    if ($storedMinutes > 60) {

                        $hours =
                            intdiv(
                                $storedMinutes,
                                60
                            );

                        $minutes =
                            $storedMinutes % 60;
                    } else {

                        $hours =
                            (int) ($row->hours ?? 0);

                        $minutes =
                            $storedMinutes;

                        /*
                        |--------------------------------------------------------------------------
                        | Old Decimal Hours
                        |--------------------------------------------------------------------------
                        */

                        if (
                            $storedMinutes <= 0 &&
                            (float) $row->hours > 0 &&
                            floor((float) $row->hours) !=
                            (float) $row->hours
                        ) {

                            $hours =
                                (int) floor(
                                    (float) $row->hours
                                );

                            $minutes =
                                (int) round(
                                    (
                                        (float) $row->hours -
                                        $hours
                                    ) * 60
                                );
                        }
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Normalize Minutes
                    |--------------------------------------------------------------------------
                    */

                    if ($minutes >= 60) {

                        $hours +=
                            intdiv(
                                $minutes,
                                60
                            );

                        $minutes =
                            $minutes % 60;
                    }

                    return [
                        'id' =>
                        $row->id,

                        'project_id' =>
                        $projectId,

                        'activity_id' =>
                        $activityId,
                        
                        'task_id' => $row->task_id,

                        'sub_activity_id' =>
                        $row->sub_activity_id,

                        'customer_id' =>
                        $row->customer_id,

                        'request_id' =>
                        $row->request_id,

                        'hours' =>
                        $hours,

                        'minutes' =>
                        $minutes,

                        'description' =>
                        $row->remarks ?? '',
                    ];
                });
            });

        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | Customers
        |--------------------------------------------------------------------------
        | Contractor:
        | Assigned active customers only.
        |
        | Employee / Other Users:
        | Active + Inactive customers.
        */

        if ($user->hasRole('contractor')) {

            $customerIds = CustomerContractorMapping::where(
                'contractor_id',
                $user->id
            )
                ->pluck('customer_id');

            $customers = Customer::whereIn('id', $customerIds)
                ->orderBy('customer')
                ->get();
        } else {

            $customers = Customer::orderBy('customer')
                ->get();
        }

        /*
        |--------------------------------------------------------------------------
        | Projects
        |--------------------------------------------------------------------------
        */

        $projects = Project::with([
            'activities.subActivities'
        ])
            ->orderBy('name')
            ->get();

        return view('timesheets.edit', [
            'timesheet' =>
            $timesheet,

            'timesheetData' =>
            $timesheetData,

            'customers' =>
            $customers,

            'projects' =>
            $projects,
            
             'dailySummary' => $dailySummary, 

            'weekStartFormatted' =>
            $timesheet->week_start
                ? \Carbon\Carbon::parse(
                    $timesheet->week_start
                )->format('Y-m-d')
                : '',
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        StoreTimesheetRequest $request,
        Timesheet $timesheet
    ) {
        if ($timesheet->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array(
            $timesheet->status,
            ['draft', 'rejected']
        )) {
            return back()->with(
                'error',
                'Only draft or rejected timesheets can be updated.'
            );
        }  
        
        
        
        // add 
        
        
        
DB::transaction(function () use (
            $request,
            $timesheet
        ) {

            /*
            |--------------------------------------------------------------------------
            | Calculate Grand Total
            |--------------------------------------------------------------------------
            */

            $grandTotalMinutes = 0;

            foreach ($request->tasks as $rows) {

                foreach ($rows['hours'] as $i => $h) {

                    $hours =
                        (int) ($h ?? 0);

                    $minutes =
                        (int) ($rows['minutes'][$i] ?? 0);

                    if ($minutes >= 60) {

                        $hours +=
                            intdiv(
                                $minutes,
                                60
                            );

                        $minutes =
                            $minutes % 60;
                    }

                    $grandTotalMinutes +=
                        ($hours * 60) +
                        $minutes;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | At Least One Working Time
            |--------------------------------------------------------------------------
            */

            if ($grandTotalMinutes <= 0) {
                throw ValidationException::withMessages([
                    'tasks' =>
                    'At least one task with working hours is required.'
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Total
            |--------------------------------------------------------------------------
            */

            $totalHours =
                intdiv(
                    $grandTotalMinutes,
                    60
                );

            $totalMinutes =
                $grandTotalMinutes % 60;

            $totalTime =
                round(
                    $totalHours +
                        ($totalMinutes / 60),
                    2
                );

            /*
            |--------------------------------------------------------------------------
            | Update Timesheet
            |--------------------------------------------------------------------------
            */

            $timesheet->update([
                'week_start' =>
                $request->week_start,

                'week_end' =>
                $request->week_end,

                'user_remarks' =>
                $request->user_remarks,

                'total_hours' =>
                $totalHours,

                'total_minutes' =>
                $totalMinutes,

                'total_time' =>
                $totalTime,

                'user_submission_at' =>
                $request->user_submission_at,

                'updated_by' =>
                Auth::id(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | Delete Existing Entries
            |--------------------------------------------------------------------------
            */

            $timesheet->entries()->delete();

            /*
            |--------------------------------------------------------------------------
            | Create Updated Entries
            |--------------------------------------------------------------------------
            */

            foreach ($request->tasks as $date => $rows) {

                foreach ($rows['hours'] as $i => $h) {

                    $hours =
                        (int) ($h ?? 0);

                    $minutes =
                        (int) ($rows['minutes'][$i] ?? 0);

                    if ($minutes >= 60) {

                        $hours +=
                            intdiv(
                                $minutes,
                                60
                            );

                        $minutes =
                            $minutes % 60;
                    }

                    $entryTotalMinutes =
                        ($hours * 60) +
                        $minutes;

                    /*
                    |--------------------------------------------------------------------------
                    | Check Other Data
                    |--------------------------------------------------------------------------
                    */

                    $hasOtherData =
                        !empty($rows['sub_activity_id'][$i]) ||
                        !empty($rows['customer_id'][$i]) ||
                        !empty($rows['request_id'][$i]); 
                         !empty($rows['task_id'][$i]);

                    /*
                    |--------------------------------------------------------------------------
                    | Other Data Without Time
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $hasOtherData &&
                        $entryTotalMinutes <= 0
                    ) {
                        throw ValidationException::withMessages([
                            'tasks' =>
                            'Working hours are required for each task row.'
                        ]);
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Time Without Sub Activity
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $entryTotalMinutes > 0 &&
                        empty($rows['sub_activity_id'][$i])
                    ) {
                        throw ValidationException::withMessages([
                            'tasks' =>
                            'Sub Activity is required when working time is selected.'
                        ]);
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Skip Empty Row
                    |--------------------------------------------------------------------------
                    */

                    if ($entryTotalMinutes <= 0) {
                        continue;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Save Entry
                    |--------------------------------------------------------------------------
                    */

                    TimesheetEntry::create([
                        'timesheet_id' =>
                        $timesheet->id,

                        'work_date' =>
                        $date,

                        'customer_id' =>
                        $rows['customer_id'][$i] ?? null,

                        'request_id' =>
                        $rows['request_id'][$i] ?? null,

                        'sub_activity_id' =>
                        $rows['sub_activity_id'][$i] ?? null,
                        
                        'task_id' =>
    $rows['task_id'][$i] ?? null,

                        'hours' =>
                        $hours,

                        'minutes' =>
                        $minutes,

                        'remarks' =>
                        $rows['description'][$i] ?? null,

                        'updated_by' =>
                        Auth::id(),

                        'created_by' =>
                        Auth::id(),
                    ]);
                }
            }
        });

        return redirect()
            ->route('timesheets.index')
            ->with(
                'success',
                'Timesheet updated successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy(Timesheet $timesheet)
    {
        if ($timesheet->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array(
            $timesheet->status,
            ['draft', 'rejected']
        )) {
            return back()->with(
                'error',
                'Only draft or rejected timesheets can be deleted.'
            );
        }

        DB::transaction(function () use ($timesheet) {

            $timesheet->entries()->delete();

            $timesheet->delete();
        });

        return redirect()
            ->route('timesheets.index')
            ->with(
                'success',
                'Timesheet deleted successfully.'
            );
    }
    
    
    // timesheet
    
    
    public function daySummary(Request $request)
    {
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
        ]);

        $userId = Auth::id();
        $date = $validated['date'];

        $metric = AttendanceMetric::where('user_id', $userId)
            ->whereDate('date', $date)
            ->first();

        $leaves = LeaveRequest::with('leaveType')
            ->where('created_by', $userId)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date)
            ->get();

        return response()->json([
            'date' => $date,

            'avg_hours' => (float) ($metric->avg_hours ?? 0),

            'attendance_minutes' => (int) round(
                (float) ($metric->avg_hours ?? 0) * 60
            ),

            'on_duty_hours' => (float) ($metric->on_duty_hours ?? 0),

            'leaves' => $leaves->map(function ($leave) {
                return [
                    'type' => $leave->leaveType?->leave_name
                        ?? 'Leave',

                    'duration' => $leave->duration
                        ?? 'Not specified',

                    'leave_days' => (float) ($leave->leave_days ?? 0),
                ];
            })->values(),
        ]);
    }


    private function validateAttendanceEffort(
        array $tasks,
        int $userId
    ): void {
        foreach ($tasks as $date => $rows) {
            if (!is_array($rows)) {
                continue;
            }

            $metric = AttendanceMetric::where('user_id', $userId)
                ->whereDate('date', $date)
                ->first();

            $limitMinutes = (int) round(
                (float) ($metric->avg_hours ?? 0) * 60
            );

            $dayMinutes = 0;

            foreach (($rows['hours'] ?? []) as $i => $hours) {
                $h = (int) ($hours ?? 0);
                $m = (int) ($rows['minutes'][$i] ?? 0);

                $dayMinutes += ($h * 60) + $m;
            }

            if ($dayMinutes > $limitMinutes) {
                $limitHours = intdiv($limitMinutes, 60);
                $limitMins = $limitMinutes % 60;

                $enteredHours = intdiv($dayMinutes, 60);
                $enteredMins = $dayMinutes % 60;

                throw ValidationException::withMessages([
                    'tasks' => sprintf(
                        '%s: Total effort %02d H %02d M exceeds attendance limit %02d H %02d M.',
                        $date,
                        $enteredHours,
                        $enteredMins,
                        $limitHours,
                        $limitMins
                    ),
                ]);
            }
        }
    }
    
    
    
    
    
}