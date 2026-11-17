<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttendancePunchAuditRequest;
use App\Mail\AttendanceModuleMail;
use App\Models\Attendance;
use App\Models\AttendancePunchAudit;
use App\Models\AttendanceSetting;
use App\Models\Holiday;
use App\Models\User;
use App\Models\UserAttendanceLocation;
use App\Services\MailService;
use App\Services\FirebaseService;
use Throwable;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class AttendanceApiController extends Controller
{
    public function userLocations($userId)
    {
        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $locations = UserAttendanceLocation::with([
            'attendanceLocation.shiftSchedule.daySchedules'
        ])
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->get()
            ->map(function ($item) {

                $location = $item->attendanceLocation;
                $shiftSchedule = $location->shiftSchedule;

                return [
                    'location_id' => $location->id,
                    'location_name' => $location->location_name,
                    'type' => $location->type,
                    'latitude' => $location->latitude,
                    'longitude' => $location->longitude,
                    'radius' => $location->radius,
                    'is_active' => $location->is_active,

                    'shift_schedule' => [
                        'id' => $shiftSchedule?->id,
                        'name' => $shiftSchedule?->shift_schedule_name,

                        'day_shift_schedule' => $shiftSchedule
                            ? $shiftSchedule->daySchedules->map(function ($day) {
                                return [
                                    'day' => $day->day,
                                    'start_time' => $day->start_time,
                                    'end_time' => $day->end_time,
                                    'grace_minutes' => $day->grace_minutes,
                                ];
                            })->values()
                            : [],
                    ],
                ];
            });

        if ($locations->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No attendance locations assigned.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Locations fetched successfully.',
            'data' => $locations
        ]);
    }


    // public function userPunch(Request $request, MailService $mailService)
    // {
    //     $request->validate([
    //         'user_id' => 'required|exists:users,id',
    //         'location_id' => 'required|exists:attendance_locations,id',
    //         'punch_type' => 'required|in:in,out',
    //         'punch_source' => 'required',
    //         'status' => 'required',
    //         'remarks' => 'nullable|string',
    //         'punch_at' => 'nullable|date',
    //     ]);

    //     // Check if punch out request
    //     if ($request->punch_type === 'out') {

    //         $punchAt = $request->filled('punch_at')
    //             ? \Carbon\Carbon::parse($request->punch_at)
    //             : now();

    //         $lastPunch = Attendance::where('user_id', $request->user_id)
    //             ->whereDate('punch_at', $punchAt->toDateString())
    //             ->orderByDesc('punch_at')
    //             ->orderByDesc('id')
    //             ->first();

    //         // No active punch in found
    //         if (!$lastPunch || $lastPunch->punch_type === 'out') {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'User is already punched out or no active punch-in found.'
    //             ], 200);
    //         }

    //         // Auto/manual punch out remarks
    //         $request->merge([
    //             'remarks' => $request->remarks ?? 'Punch out successful.',
    //         ]);
    //     }

    //     $punchAt = $request->filled('punch_at')
    //         ? \Carbon\Carbon::parse($request->punch_at)
    //         : now();

    //     $attendance = Attendance::create([
    //         'user_id' => $request->user_id,
    //         'attendance_location_id' => $request->location_id,
    //         'attendance_date' => $punchAt->toDateString(),
    //         'punch_at' => $punchAt,
    //         'punch_type' => $request->punch_type,
    //         'punch_source' => $request->punch_source,
    //         'status' => $request->status,
    //         'remarks' => $request->remarks,
    //         'created_by' => $request->user_id,
    //         'updated_by' => $request->user_id,
    //     ]);

    //     $attendance->load([
    //         'user.manager',
    //         'attendanceLocation'
    //     ]);

    //     try {

    //         $config = ToolsMaster::first();

    //         $managerEmail = $attendance->user?->manager?->email;
    //         $userEmail = $attendance->user?->email;

    //         if ($managerEmail) {

    //             $cc = array_filter([
    //                 $config?->attendance_notification_email,
    //                 $userEmail,
    //             ]);

    //             $mailService->send(
    //                 $managerEmail,
    //                 new AttendanceModuleMail($attendance, 'punch', 'punch'),
    //                 null,
    //                 null,
    //                 $cc
    //             );
    //         }
    //     } catch (Exception $e) {

    //         Log::error('Attendance Email Failed', [
    //             'message' => $e->getMessage(),
    //             'file' => $e->getFile(),
    //             'line' => $e->getLine(),
    //         ]);
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'message' => $request->punch_type === 'out'
    //             ? 'Punch out successful.'
    //             : 'Punch in successful.',
    //         'data' => $attendance,
    //     ]);
    // }
    
    public function userPunch(Request $request, MailService $mailService)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'location_id' => 'nullable|exists:attendance_locations,id',
            'location_type' => 'nullable|in:standard,current,other',
            'location' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'punch_type' => 'required|in:in,out',
            'punch_source' => 'required',
            'status' => 'required',
            'remarks' => 'nullable|string',
            'punch_at' => 'nullable|date',
        ]);

        // Check if punch out request
        if ($request->punch_type === 'out') {
            $punchAt = $request->filled('punch_at')
                ? \Carbon\Carbon::parse($request->punch_at)
                : now();

            $lastPunch = Attendance::where('user_id', $request->user_id)
                ->whereDate('punch_at', $punchAt->toDateString())
                ->orderByDesc('punch_at')
                ->orderByDesc('id')
                ->first();

            // No active punch in found
            if (!$lastPunch || $lastPunch->punch_type === 'out') {
                return response()->json([
                    'success' => false,
                    'message' => 'User is already punched out or no active punch-in found.'
                ], 200);
            }

            // Auto/manual punch out remarks
            $request->merge([
                'remarks' => $request->remarks ?? 'Punch out successful.',
            ]);
        }

        $punchAt = $request->filled('punch_at')
            ? \Carbon\Carbon::parse($request->punch_at)
            : now();

        $attendance = Attendance::create([
            'user_id' => $request->user_id,
            'attendance_location_id' => $request->location_id,
            'location_type' => $request->location_type,
            'location' => $request->location,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'attendance_date' => $punchAt->toDateString(),
            'punch_at' => $punchAt,
            'punch_type' => $request->punch_type,
            'punch_source' => $request->punch_source,
            'status' => $request->status,
            'remarks' => $request->remarks,
            'created_by' => $request->user_id,
            'updated_by' => $request->user_id,
        ]);

        $attendance->load([
            'user.manager',
            'attendanceLocation'
        ]);
        
        
        // Firebase push notification: employee and manager
try {
    $employee = $attendance->user;
    $manager = $employee?->manager;

    $punchType = strtolower($attendance->punch_type);
    $action = $punchType === 'out' ? 'Punch Out' : 'Punch In';
    $time = Carbon::parse($attendance->punch_at)->format('h:i A');

    // Notify employee
    $this->sendPunchNotification(
        $employee,
        "Your {$action} Successful",
        "Your {$action} has been recorded at {$time}.",
        $punchType,
        (int) $attendance->id
    );

    // Notify manager
    if ($manager) {
        $this->sendPunchNotification(
            $manager,
            "Employee {$action}",
            ($employee?->name ?? 'Employee') .
                " has completed {$action} at {$time}.",
            $punchType,
            (int) $attendance->id
        );
    }
} catch (Throwable $e) {
    Log::error('Punch Firebase notification failed', [
        'attendance_id' => $attendance->id,
        'message' => $e->getMessage(),
    ]);
}

        try {
             $tenantConfig =
                session('tenant_config.system_config')
                ?? session('tenant_config')
                ?? [];

            $attendanceNotificationEmail =
                $tenantConfig['attendance_notification_email']
                ?? null;
            $managerEmail = $attendance->user?->manager?->email;
            $userEmail = $attendance->user?->email;

            if ($managerEmail) {
                $cc = array_filter([
                    $attendanceNotificationEmail,
                    $userEmail,
                ]);

                $mailService->send(
                    $managerEmail,
                    new AttendanceModuleMail($attendance, 'punch', 'punch'),
                    null,
                    null,
                    $cc
                );
            }
        } catch (Exception $e) {
            Log::error('Attendance Email Failed', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => $request->punch_type === 'out'
                ? 'Punch out successful.'
                : 'Punch in successful.',
            'data' => $attendance,
        ]);
    }
    //api

    public function punchRequest(Request $request)
{
    $request->validate([
        'attendance_date'        => 'required|date|before_or_equal:today',
        'punch_time'             => 'required|string',
        'punch_type'             => 'required|in:in,out',
        'attendance_location_id' => 'required|exists:attendance_locations,id',
        'remarks'                => 'nullable|string|max:500',
    ]);

    $user = auth()->user();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthenticated.',
        ], 401);
    }

    $userId = $user->id;

    /*
    |--------------------------------------------------------------------------
    | Check whether location is assigned to logged-in user
    |--------------------------------------------------------------------------
    */

    $userLocation = UserAttendanceLocation::with('attendanceLocation')
        ->where('user_id', $userId)
        ->where(
            'attendance_location_id',
            $request->attendance_location_id
        )
        ->where('status', 'active')
        ->first();

    if (!$userLocation) {
        return response()->json([
            'success' => false,
            'message' => 'The selected attendance location is not assigned to you.',
        ], 422);
    }

    /*
    |--------------------------------------------------------------------------
    | Check location active
    |--------------------------------------------------------------------------
    */

    $location = $userLocation->attendanceLocation;

    if (!$location || !$location->is_active) {
        return response()->json([
            'success' => false,
            'message' => 'The selected attendance location is inactive.',
        ], 422);
    }

    /*
    |--------------------------------------------------------------------------
    | Create punch datetime
    |--------------------------------------------------------------------------
    */

    try {

        $punchAt = Carbon::parse(
            $request->attendance_date . ' ' . $request->punch_time
        );

    } catch (\Throwable $e) {

        return response()->json([
            'success' => false,
            'message' => 'Invalid punch date or time.',
        ], 422);
    }

    /*
    |--------------------------------------------------------------------------
    | Prevent future punch
    |--------------------------------------------------------------------------
    */

    if ($punchAt->gt(now()->addHours(24))) {

        return response()->json([
            'success' => false,
            'message' => 'You cannot request a punch time in the future.',
        ], 422);
    }

    /*
    |--------------------------------------------------------------------------
    | Create Manual Punch Request
    |--------------------------------------------------------------------------
    */

    $attendance = Attendance::create([
        'user_id'                => $userId,
        'attendance_location_id' => $location->id,
        'attendance_date'        => $request->attendance_date,
        'punch_at'               => $punchAt,
        'punch_type'             => $request->punch_type,
        'punch_source'           => 'Manual',
        'status'                 => 'pending',
        'remarks'                => $request->remarks,
        'created_by'             => $userId,
    ]);

    /*
    |--------------------------------------------------------------------------
    | Load relations
    |--------------------------------------------------------------------------
    */

    $attendance->load([
        'user.manager',
        'attendanceLocation'
    ]);

    /*
    |--------------------------------------------------------------------------
    | Send email to manager
    |--------------------------------------------------------------------------
    */

    try {

        $tenantConfig =
                session('tenant_config.system_config')
                ?? session('tenant_config')
                ?? [];

            $attendanceNotificationEmail =
                $tenantConfig['attendance_notification_email']
                ?? null;

        $managerEmail = $attendance->user?->manager?->email;
        $userEmail = $attendance->user?->email;

        if ($managerEmail) {

            $cc = array_filter([
                $attendanceNotificationEmail,
                $userEmail,
            ]);

            $mailService = app(MailService::class);

            $mailService->send(
                $managerEmail,
                new AttendanceModuleMail(
                    $attendance,
                    'manual_punch',
                    'submitted'
                ),
                'New Attendance Punch Request',
                null,
                $cc
            );
        }

    } catch (Exception $e) {

        Log::error('Punch Request Email Failed', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Response
    |--------------------------------------------------------------------------
    */

    return response()->json([
        'success' => true,
        'message' => 'Punch request submitted successfully. Waiting for manager approval.',
        'data' => [
            'id' => $attendance->id,
            'user_id' => $attendance->user_id,
            'attendance_date' => $attendance->attendance_date?->format('Y-m-d'),
            'punch_time' => $attendance->punch_at?->format('H:i:s'),
            'punch_type' => $attendance->punch_type,
            'punch_source' => $attendance->punch_source,
            'status' => $attendance->status,
            'remarks' => $attendance->remarks,
            'attendance_location_id' => $attendance->attendance_location_id,
            'location_name' => $attendance->attendanceLocation?->location_name,
        ],
    ], 201);
}



//pending request 

// public function getPunchRequests(Request $request)
// {
//     $user = auth()->user();

//     if (!$user || !$user->hasRole(['manager', 'admin'])) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Unauthorized action.'
//         ], 403);
//     }

//     $query = Attendance::with([
//         'user',
//         'attendanceLocation'
//     ]);

//     // Admin → all requests
//     // Manager → only their employees
//     if (!$user->hasRole('admin')) {
//         $query->whereHas('user', function ($q) use ($user) {
//             $q->where('manager_id', $user->id);
//         });
//     }

//     $query->where('status', 'pending');

//     $requests = $query
//         ->latest('id')
//         ->get()
//         ->map(function ($attendance) {
//             return [
//                 'id' => $attendance->id,
//                 'user_id' => $attendance->user_id,
//                 'employee_name' => $attendance->user?->name,
//                 'employee_email' => $attendance->user?->email,
//                 'attendance_date' => optional($attendance->attendance_date)->format('Y-m-d'),
//                 'punch_time' => optional($attendance->punch_at)->format('H:i:s'),
//                 'punch_type' => $attendance->punch_type,
//                 'punch_source' => $attendance->punch_source,
//                 'status' => $attendance->status,
//                 'remarks' => $attendance->remarks,
//                 'location' => [
//                     'id' => $attendance->attendanceLocation?->id,
//                     'name' => $attendance->attendanceLocation?->location_name,
//                     'type' => $attendance->attendanceLocation?->type,
//                 ],
//             ];
//         });

//     return response()->json([
//         'success' => true,
//         'message' => 'Punch requests fetched successfully.',
//         'count' => $requests->count(),
//         'data' => $requests,
//     ]);
// }


// public function getPunchRequests(Request $request)
// {
//     $user = auth()->user();

//     if (!$user || !$user->hasRole(['manager', 'admin'])) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Unauthorized action.'
//         ], 403);
//     }

//     $query = Attendance::with([
//         'user',
//         'attendanceLocation'
//     ]);

//     // Admin → All employees' requests
//     // Manager → Only their employees' requests
//     if (!$user->hasRole('admin')) {
//         $query->whereHas('user', function ($q) use ($user) {
//             $q->where('manager_id', $user->id);
//         });
//     }

//     // Fetch Pending, Approved, Rejected and all other statuses
//     $requests = $query
//         ->latest('id')
//         ->get()
//         ->map(function ($attendance) {
//             return [
//                 'id' => $attendance->id,
//                 'user_id' => $attendance->user_id,
//                 'employee_name' => $attendance->user?->name,
//                 'employee_email' => $attendance->user?->email,
//                 'attendance_date' => optional($attendance->attendance_date)->format('Y-m-d'),
//                 'punch_time' => optional($attendance->punch_at)->format('H:i:s'),
//                 'punch_type' => $attendance->punch_type,
//                 'punch_source' => $attendance->punch_source,
//                 'status' => $attendance->status,
//                 'remarks' => $attendance->remarks,
//                 'location' => [
//                     'id' => $attendance->attendanceLocation?->id,
//                     'name' => $attendance->attendanceLocation?->location_name,
//                     'type' => $attendance->attendanceLocation?->type,
//                 ],
//             ];
//         });

//     return response()->json([
//         'success' => true,
//         'message' => 'Punch requests fetched successfully.',
//         'count' => $requests->count(),
//         'data' => $requests,
//     ]);
// }

//vishal
// public function getPunchRequests(Request $request)
// {
//     $user = auth()->user();

//     if (!$user || !$user->hasRole(['manager', 'admin'])) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Unauthorized action.'
//         ], 403);
//     }

//     $query = Attendance::with([
//         'user',
//         'attendanceLocation'
//     ]);

//     // Admin → All employees' requests
//     // Manager → Only their employees' requests
//     if (!$user->hasRole('admin')) {
//         $query->whereHas('user', function ($q) use ($user) {
//             $q->where('manager_id', $user->id);
//         });
//     }

//     // Only Pending, Approved and Rejected requests
//     $query->whereIn('status', [
//         'pending',
//         'approved',
//         'rejected'
//     ]);

//     // Latest requests first
//     $query->latest('id');

//     // Optional limit: fetch the number of records passed in the URL
//     if ($request->filled('limit')) {
//         $limit = (int) $request->input('limit');

//         if ($limit > 0) {
//             $query->limit($limit);
//         }
//     }

//     $requests = $query
//         ->get()
//         ->map(function ($attendance) {
//             return [
//                 'id' => $attendance->id,
//                 'user_id' => $attendance->user_id,
//                 'employee_name' => $attendance->user?->name,
//                 'employee_email' => $attendance->user?->email,
//                 'attendance_date' => optional($attendance->attendance_date)->format('Y-m-d'),
//                 'punch_time' => optional($attendance->punch_at)->format('H:i:s'),
//                 'punch_type' => $attendance->punch_type,
//                 'punch_source' => $attendance->punch_source,
//                 'status' => $attendance->status,
//                 'remarks' => $attendance->remarks,
//                 'location' => [
//                     'id' => $attendance->attendanceLocation?->id,
//                     'name' => $attendance->attendanceLocation?->location_name,
//                     'type' => $attendance->attendanceLocation?->type,
//                 ],
//             ];
//         });

//     return response()->json([
//         'success' => true,
//         'message' => 'Punch requests fetched successfully.',
//         'count' => $requests->count(),
//         'data' => $requests,
//     ]);
// }




public function getPunchRequests(Request $request)
{
    $user = $request->user();

    // Authentication check
    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthenticated. Please login again.'
        ], 401);
    }

    // Allow Admin, Manager and Employee
    if (!$user->hasRole(['admin', 'manager', 'user', 'employee'])) {
        return response()->json([
            'success' => false,
            'message' => 'You are not authorized to access punch requests.'
        ], 403);
    }

    $query = Attendance::with([
        'user',
        'attendanceLocation'
    ]);

    // Admin: All employees
    if ($user->hasRole('admin')) {

        // No user filter

    }
    // Manager: Only assigned employees
    elseif ($user->hasRole('manager')) {

        $query->whereHas('user', function ($q) use ($user) {
            $q->where('manager_id', $user->id);
        });

    }
    // Employee: Only own requests
    else {

        $query->where('user_id', $user->id);

    }

    $query->whereIn('status', [
        'pending',
        'approved',
        'rejected'
    ]);

    $query->orderByDesc('id');

    if ($request->filled('limit')) {
        $limit = (int) $request->input('limit');

        if ($limit > 0) {
            $query->limit(min($limit, 500));
        }
    }

    $requests = $query->get()->map(function ($attendance) {

        return [
            'id' => $attendance->id,
            'user_id' => $attendance->user_id,
            'employee_name' => $attendance->user?->name,
            'employee_email' => $attendance->user?->email,

            'attendance_date' => optional(
                $attendance->attendance_date
            )->format('Y-m-d'),

            'punch_time' => optional(
                $attendance->punch_at
            )->format('H:i:s'),

            'punch_type' => $attendance->punch_type,
            'punch_source' => $attendance->punch_source,
            'status' => $attendance->status,
            'remarks' => $attendance->remarks,

            'location' => [
                'id' => $attendance->attendanceLocation?->id,
                'name' => $attendance->attendanceLocation?->location_name,
                'type' => $attendance->attendanceLocation?->type,
            ],
        ];
    });

    return response()->json([
        'success' => true,
        'message' => 'Punch requests fetched successfully.',
        'count' => $requests->count(),
        'data' => $requests,
    ]);
}






// accept or reject 


// public function processPunchRequest(Request $request, $id)
// {
//     $user = auth()->user();

//     if (!$user || !$user->hasRole(['manager', 'admin'])) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Unauthorized action.'
//         ], 403);
//     }

//     $request->validate([
//         'status' => 'required|in:approved,rejected',
//         'manager_remarks' => 'required|string|max:500',
//     ]);

//     $attendance = Attendance::with([
//         'user.manager',
//         'attendanceLocation'
//     ])->find($id);

//     if (!$attendance) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Punch request not found.'
//         ], 404);
//     }

//     // Manager sirf apne employee ka request process kar sakta hai
//     if (
//         !$user->hasRole('admin') &&
//         $attendance->user?->manager_id != $user->id
//     ) {
//         return response()->json([
//             'success' => false,
//             'message' => 'You are not authorized to process this punch request.'
//         ], 403);
//     }

//     // Sirf pending request process hogi
//     if ($attendance->status !== 'pending') {
//         return response()->json([
//             'success' => false,
//             'message' => 'This punch request has already been processed.'
//         ], 422);
//     }

//     $status = $request->status;

//     $attendance->update([
//         'status' => $status,
//         'remarks' => $request->manager_remarks,
//         'updated_by' => $user->id,
//     ]);

//     /*
//     |--------------------------------------------------------------------------
//     | Send email to employee
//     |--------------------------------------------------------------------------
//     */

//     try {

//         $config = ToolsMaster::first();

//         $employee = $attendance->user;
//         $employeeEmail = $employee?->email;

//         if ($employeeEmail) {

//             $cc = array_filter([
//                 $employee?->manager?->email,
//                 $config?->attendance_notification_email,
//             ]);

//             $mailService = app(MailService::class);

//             $mailService->send(
//                 $employeeEmail,
//                 new AttendanceModuleMail(
//                     $attendance,
//                     'manual_punch',
//                     $status
//                 ),
//                 'Attendance Punch Request ' . ucfirst($status),
//                 null,
//                 $cc
//             );
//         }

//     } catch (\Throwable $e) {

//         Log::error('Punch Request Process Email Failed', [
//             'message' => $e->getMessage(),
//             'file' => $e->getFile(),
//             'line' => $e->getLine(),
//         ]);
//     }

//     return response()->json([
//         'success' => true,
//         'message' => 'Punch request ' . $status . ' successfully.',
//         'data' => [
//             'id' => $attendance->id,
//             'user_id' => $attendance->user_id,
//             'status' => $attendance->status,
//             'manager_remarks' => $attendance->remarks,
//             'updated_by' => $attendance->updated_by,
//         ],
//     ]);
// }

public function processPunchRequest(Request $request)
{
 
// dd("esgfc");
    $user = auth()->user();
 
    // dd($user);
 
    if (!$user || !$user->hasRole(['manager', 'admin'])) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized action.'
        ], 403);
    }
 
    $request->validate([
        'attendance_id'   => 'required|integer|exists:attendances,id',
        'status'          => 'required|in:approved,rejected',
        'manager_remarks' => 'required|string|max:500',
    ]);
 
    $attendance = Attendance::with([
        'user.manager',
        'attendanceLocation'
    ])->find($request->attendance_id);
 
    if (!$attendance) {
        return response()->json([
            'success' => false,
            'message' => 'Punch request not found.'
        ], 404);
    }
 
    // Manager sirf apne employee ka request process kar sakta hai
    if (
        !$user->hasRole('admin') &&
        $attendance->user?->manager_id != $user->id
    ) {
        return response()->json([
            'success' => false,
            'message' => 'You are not authorized to process this punch request.'
        ], 403);
    }
 
    // Sirf pending request process hogi
    if ($attendance->status !== 'pending') {
        return response()->json([
            'success' => false,
            'message' => 'This punch request has already been processed.'
        ], 422);
    }
 
    $status = $request->status;
 
    $attendance->update([
        'status'     => $status,
        'remarks'    => $request->manager_remarks,
        'updated_by' => $user->id,
    ]);
 
    /*
    |--------------------------------------------------------------------------
    | Send email to employee
    |--------------------------------------------------------------------------
    */
 
    try {
 
        $tenantConfig =
                session('tenant_config.system_config')
                ?? session('tenant_config')
                ?? [];

            $attendanceNotificationEmail =
                $tenantConfig['attendance_notification_email']
                ?? null;
 
        $employee = $attendance->user;
        $employeeEmail = $employee?->email;
 
        if ($employeeEmail) {
 
            $cc = array_filter([
                $employee?->manager?->email,
                $attendanceNotificationEmail,
            ]);
 
            $mailService = app(MailService::class);
 
            $mailService->send(
                $employeeEmail,
                new AttendanceModuleMail(
                    $attendance,
                    'manual_punch',
                    $status
                ),
                'Attendance Punch Request ' . ucfirst($status),
                null,
                $cc
            );
        }
 
    } catch (\Throwable $e) {
 
        Log::error('Punch Request Process Email Failed', [
            'message' => $e->getMessage(),
            'file'    => $e->getFile(),
            'line'    => $e->getLine(),
        ]);
    }
 
    return response()->json([
        'success' => true,
        'message' => 'Punch request ' . $status . ' successfully.',
        'data' => [
            'id'              => $attendance->id,
            'user_id'         => $attendance->user_id,
            'status'          => $attendance->status,
            'manager_remarks' => $attendance->remarks,
            'updated_by'      => $attendance->updated_by,
        ],
    ]);
}




    public function getUserPunches(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        $query = Attendance::with([
            'attendanceLocation',
            'user'
        ])->where('user_id', $request->user_id);

        if ($request->filled('start_date') && $request->filled('end_date')) {

            $query->whereBetween('punch_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
            ]);
        } else {

            $query->whereDate('punch_at', today());
        }

        $records = $query->orderByDesc('punch_at')
            ->orderByDesc('id')
            ->get()
            ->map(function ($attendance) {

                return [
                    'id' => $attendance->id,
                    'user_id' => $attendance->user_id,
                    'employee_name' => $attendance->user?->name,
                    'attendance_date' => optional($attendance->attendance_date)->format('Y-m-d'),
                    'punch_at' => optional($attendance->punch_at)->format('Y-m-d H:i:s'),
                    'punch_type' => $attendance->punch_type,
                    'punch_source' => $attendance->punch_source,
                    'status' => $attendance->status,
                    'location_type' => $attendance->location_type,
                    'location_current' => $attendance->location,
                    'latitude' => $attendance->latitude,
                    'longitude' => $attendance->longitude,
                    'remarks' => $attendance->remarks,
                    'location' => [
                        'id' => $attendance->attendanceLocation?->id,
                        'location_name' => $attendance->attendanceLocation?->location_name,
                        'type' => $attendance->attendanceLocation?->type,
                    ],
                ];
            });

        if ($records->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No attendance records found.',
                'punch_count' => 0,
                'data' => []
            ], 200);
        }

        $response = [
            'success' => true,
            'message' => 'Attendance records fetched successfully.',
            'punch_count' => $records->count(),
            'data' => $records,
        ];

        if ($request->boolean('punch_count')) {
            unset($response['data']);
        }

        return response()->json($response);
    }
    
    

// public function getUserPunches(Request $request)
// {
//     $request->validate([
//         'user_id' => 'required|exists:users,id',
//         'start_date' => 'nullable|date',
//         'end_date' => 'nullable|date',
//     ]);

//     $query = Attendance::with([
//         'attendanceLocation',
//         'user'
//     ])->where('user_id', $request->user_id);

//     if ($request->filled('start_date') && $request->filled('end_date')) {

//         $query->whereBetween('punch_at', [
//             $request->start_date . ' 00:00:00',
//             $request->end_date . ' 23:59:59',
//         ]);

//     } else {

//         $query->whereDate('punch_at', today());
//     }

//     $attendanceRecords = $query->orderByDesc('punch_at')
//         ->orderByDesc('id')
//         ->get();

//     // Get unique attendance dates
//     $attendanceDates = $attendanceRecords
//         ->pluck('attendance_date')
//         ->filter()
//         ->map(function ($date) {
//             return Carbon::parse($date)->toDateString();
//         })
//         ->unique()
//         ->values();

//     // Fetch shortage hours from attendance_metrics
//     $shortageHours = AttendanceMetric::where(
//         'user_id',
//         $request->user_id
//     )
//         ->whereIn('date', $attendanceDates)
//         ->get()
//         ->keyBy(function ($metric) {
//             return Carbon::parse($metric->date)->toDateString();
//         });

//     $records = $attendanceRecords->map(function ($attendance) use ($shortageHours) {

//         $attendanceDate = $attendance->attendance_date
//             ? Carbon::parse($attendance->attendance_date)->toDateString()
//             : null;

//         $metric = $attendanceDate
//             ? $shortageHours->get($attendanceDate)
//             : null;

//         // Convert decimal hours into hours and minutes
//         $shortageFormatted = null;

//         if ($metric && $metric->shortage_hours !== null) {
//             $shortageValue = (float) $metric->shortage_hours;

//             $totalMinutes = (int) round(abs($shortageValue) * 60);

//             $hours = intdiv($totalMinutes, 60);
//             $minutes = $totalMinutes % 60;

//             $shortageFormatted = ($shortageValue < 0 ? '-' : '')
//                 . $hours . ' hours '
//                 . $minutes . ' minutes';
//         }

//         return [
//             'id' => $attendance->id,
//             'user_id' => $attendance->user_id,
//             'employee_name' => $attendance->user?->name,
//             'attendance_date' => $attendanceDate,
//             'punch_at' => $attendance->punch_at
//                 ? Carbon::parse($attendance->punch_at)->format('Y-m-d H:i:s')
//                 : null,
//             'punch_type' => $attendance->punch_type,
//             'punch_source' => $attendance->punch_source,
//             'status' => $attendance->status,
//             'location_type' => $attendance->location_type,
//             'location_current' => $attendance->location,
//             'latitude' => $attendance->latitude,
//             'longitude' => $attendance->longitude,
//             'remarks' => $attendance->remarks,

//             'shortage_hours' => $shortageFormatted,

//             'location' => [
//                 'id' => $attendance->attendanceLocation?->id,
//                 'location_name' => $attendance->attendanceLocation?->location_name,
//                 'type' => $attendance->attendanceLocation?->type,
//             ],
//         ];
//     });

//     if ($records->isEmpty()) {
//         return response()->json([
//             'success' => false,
//             'message' => 'No attendance records found.',
//             'punch_count' => 0,
//             'data' => []
//         ], 200);
//     }

//     $response = [
//         'success' => true,
//         'message' => 'Attendance records fetched successfully.',
//         'punch_count' => $records->count(),
//         'data' => $records,
//     ];

//     if ($request->boolean('punch_count')) {
//         unset($response['data']);
//     }

//     return response()->json($response);
// }


    

    public function getAttendancePunchAudit(Request $request)
    {
        $query = AttendancePunchAudit::query();

        if ($request->filled('start_date') && $request->filled('end_date')) {

            $query->whereBetween(
                'created_at',
                [
                    Carbon::parse($request->start_date)->startOfDay(),
                    Carbon::parse($request->end_date)->endOfDay()
                ]
            );
        } else {

            $query->whereDate('created_at', today());
        }

        $records = $query
            ->latest('created_at')
            ->get();

        return response()->json([
            'success' => true,
            'count' => $records->count(),
            'data' => $records
        ]);
    }

    public function storeAttendancePunchAudit(AttendancePunchAuditRequest $request)
    {
        $audit = AttendancePunchAudit::create(
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Audit saved successfully.',
            'id' => $audit->id,
        ], 201);
    }

    public function holidays(Request $request)
    {
        $request->validate([
            'year' => ['required', 'digits:4'],
        ]);

        $holidays = Holiday::query()
            ->where('holiday_year', $request->year)
            ->orderBy('holiday_date')
            ->get([
                'id',
                'holiday_year',
                'holiday_date',
                'description',
                'holiday_type',
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Holiday list fetched successfully.',
            'data' => $holidays,
        ]);
    }

    public function getAttendancePunchSettingApi()
    {
        $settings = AttendanceSetting::select(
            'id',
            'param_name',
            'param_value',
            'remarks'
        )
            ->orderBy('param_name')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Attendance settings fetched successfully.',
            'data' => $settings,
        ], 200);
    }
    
    /**
 * Send Firebase push notification without saving to database.
 */
protected function sendPunchNotification(
    ?User $recipient,
    string $title,
    string $description,
    string $punchType,
    int $attendanceId
): void {
    if (!$recipient || empty($recipient->fcm_token)) {
        Log::warning('Punch notification skipped: FCM token missing', [
            'recipient_id' => $recipient?->id,
            'attendance_id' => $attendanceId,
        ]);

        return;
    }

    try {
        app(FirebaseService::class)->sendToMany(
            [$recipient->fcm_token],
            $title,
            $description,
            [
                'type' => 'attendance',
                'notification_type' => 'attendance',
                'punch_type' => $punchType,
                'attendance_id' => (string) $attendanceId,
            ]
        );
    } catch (Throwable $e) {
        Log::error('Punch Firebase notification failed', [
            'recipient_id' => $recipient->id,
            'attendance_id' => $attendanceId,
            'message' => $e->getMessage(),
        ]);
    }
}
}