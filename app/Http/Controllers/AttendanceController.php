<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\UserAttendanceLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Notification;

class AttendanceController extends Controller
{
    
    private function saveAttendanceNotification(
    int $createdBy,
    string $title,
    string $description,
    string $category,
    int $updatedBy
): void {
    try {
        Notification::create([
            'app_id' => 1,
            'title' => $title,
            'description' => $description,
            'type' => 'attendance',
            'category' => $category,
            'read' => 'no',
            'deleted' => 'no',
            'created_by' => $createdBy,
            'updated_by' => $updatedBy,
        ]);
    } catch (\Throwable $e) {
        Log::error('Attendance database notification failed', [
            'created_by' => $createdBy,
            'category' => $category,
            'error' => $e->getMessage(),
        ]);
    }
}
    
    
    
    public function index()
    {
        // dd("kljhb");
        $userId = auth()->id();

        // 1. Fetch user's assigned active locations for the dropdown
        $userLocations = UserAttendanceLocation::with('attendanceLocation')
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->get();

        // 2. Today's punches for current status check
        $todayPunches = Attendance::with('attendanceLocation')
            ->where('user_id', $userId)
            ->whereDate('attendance_date', today())
            ->orderBy('punch_at')
            ->get();

        $lastPunch = $todayPunches->last();

        // 3. Table 1: Last 7 days punch records (auto_approved or approved)
        $last7DaysPunches = Attendance::with('attendanceLocation')
            ->where('user_id', $userId)
            ->where('attendance_date', '>=', today()->subDays(7))
            ->whereIn('status', ['auto_approved', 'approved'])
            ->orderBy('punch_at', 'desc')
            ->get();

        // 4. Table 2: My punch requests (pending, approved, or rejected - not auto_approved)
        $punchRequests = Attendance::with('attendanceLocation')
            ->where('user_id', $userId)
            ->whereIn('status', ['pending', 'approved', 'rejected'])
            ->orderBy('punch_at', 'desc')
            ->get();

        return view(
            'attendance.index',
            compact('userLocations', 'todayPunches', 'lastPunch', 'last7DaysPunches', 'punchRequests')
        );
    }

    public function create()
    {
        // dd('AttendanceController@create');
        $userId = auth()->id();

        $locations = UserAttendanceLocation::with('attendanceLocation')
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->get()
            ->pluck('attendanceLocation')
            ->filter(function ($location) {
                return $location && $location->is_active;
            })
            ->values();
            
        // Admins can select any historical date. Other users are limited to
        // today and the previous 5 days (6 calendar dates including today).
        $isAdmin = auth()->user()?->hasRole('admin') ?? false;

        $minAttendanceDate = $isAdmin
            ? '2000-01-01'
            : now()->startOfDay()->subDays(5)->format('Y-m-d');

        $maxAttendanceDate = now()->format('Y-m-d');

        return view('attendance.create', compact(
            'locations',
            'minAttendanceDate',
            'maxAttendanceDate'
        ));

    }

    // public function punch(Request $request)
    // {
    //     $request->validate([
    //         'attendance_date'        => 'required|date|before_or_equal:today',
    //         'punch_time'             => 'required|string',
    //         'punch_type'             => 'required|in:in,out',
    //         'attendance_location_id' => 'required|exists:attendance_locations,id',
    //         'remarks'                => 'required|string|max:500',
    //     ]);

    //     $userId = auth()->id();
    //     $locationId = $request->attendance_location_id;

    //     // Verify that this location is assigned to the user
    //     $userLocation = UserAttendanceLocation::with('attendanceLocation')
    //         ->where('user_id', $userId)
    //         ->where('attendance_location_id', $locationId)
    //         ->where('status', 'active')
    //         ->first();

    //     if (!$userLocation) {
    //         return back()->with(
    //             'error',
    //             'The selected attendance location is not assigned to you.'
    //         );
    //     }

    //     $location = $userLocation->attendanceLocation;
    //     if (!$location || !$location->is_active) {
    //         return back()->with(
    //             'error',
    //             'The selected attendance location is inactive.'
    //         );
    //     }

    //     $punchAt = \Carbon\Carbon::parse($request->attendance_date . ' ' . $request->punch_time);

    //     // Prevent future punch times (allowing 24 hours buffer for timezone differences)
    //     if ($punchAt->gt(now()->addHours(24))) {
    //         return back()->with(
    //             'error',
    //             'You cannot request a punch time in the future.'
    //         );
    //     }

    //     $punchType = $request->punch_type;

    //     // Create the manual request punch with status = 'pending'
    //     $attendance = Attendance::create([
    //         'user_id'                => $userId,
    //         'attendance_location_id' => $location->id,
    //         'attendance_date'        => $request->attendance_date,
    //         'punch_at'               => $punchAt,
    //         'punch_type'             => $punchType,
    //         'punch_source'           => 'Manual',
    //         'status'                 => 'pending',
    //         'remarks'                => $request->remarks,
    //         'created_by'             => $userId,
    //     ]);

    //     // Send notification email to manager
    //     $employee = auth()->user();
    //     $manager = $employee->manager;
    //     $config = \App\Models\ToolsMaster::first();
    //     $attendanceNotificationEmail = $config?->attendance_notification_email;
    //     $managerEmail = $manager?->email;

    //     if ($managerEmail || $attendanceNotificationEmail) {
    //         try {
    //             $toEmail = $managerEmail ?: $attendanceNotificationEmail;
    //             $cc = array_filter([$employee->email, $managerEmail ? $attendanceNotificationEmail : null]);

    //             $attendance->load(['user.manager', 'attendanceLocation']);

    //             $html = view('emails.attendance_module_template', [
    //                 'model' => $attendance,
    //                 'type' => 'manual_punch',
    //                 'status' => 'submitted',
    //                 'tableData' => [
    //                     'Employee' => $employee->name,
    //                     'Status'   => 'Submitted (Pending review)',
    //                     'Date'     => $attendance->attendance_date ? \Carbon\Carbon::parse($attendance->attendance_date)->format('d M Y') : '-',
    //                     'Punch Time' => $attendance->punch_at ? \Carbon\Carbon::parse($attendance->punch_at)->format('h:i A') : '-',
    //                     'Punch Type' => strtoupper($attendance->punch_type ?? '-'),
    //                     'Punch Source' => ucfirst($attendance->punch_source ?? '-'),
    //                     'Location Name' => $attendance->attendanceLocation?->location_name ?? '-',
    //                     'Location Type' => ucfirst($attendance->attendanceLocation?->type ?? '-'),
    //                     'Remarks'  => $attendance->remarks ?? '-',
    //                 ]
    //             ])->render();

    //             app(\App\Services\MailService::class)->send(
    //                 $toEmail,
    //                 new \App\Mail\AttendanceModuleMail($attendance, 'manual_punch', 'submitted'),
    //                 'New Attendance Punch Request Submitted by ' . $employee->name,
    //                 $html,
    //                 $cc
    //             );
    //         } catch (\Throwable $mailEx) {
    //             \Illuminate\Support\Facades\Log::error('Attendance punch notification email failed: ' . $mailEx->getMessage());
    //         }
    //     }

    //     return redirect()
    //         ->route('attendance.index')
    //         ->with(
    //             'success',
    //             'Manual punch ' . ucfirst($punchType) . '  request submitted for manager approval.'
    //         );
    // }
      public function punch(Request $request)
    {
        /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

        $rules = [
            'attendance_date' => 'required|date|before_or_equal:today',
            'punch_time'      => 'required|string',
            'punch_type'      => 'required|in:in,out',
            'location_type'   => 'required|in:standard,current,other',
            'remarks'         => 'required|string|max:500',
        ];

        /*
    |--------------------------------------------------------------------------
    | Location Based Validation
    |--------------------------------------------------------------------------
    */

        if ($request->location_type === 'standard') {

            // Standard location must have selected location ID
            $rules['attendance_location_id'] = [
                'required',
                'exists:attendance_locations,id',
            ];

            // These are NOT required for standard location
            $rules['location'] = [
                'nullable',
                'string',
                'max:255',
            ];

            $rules['latitude'] = [
                'nullable',
                'numeric',
            ];

            $rules['longitude'] = [
                'nullable',
                'numeric',
            ];
        } elseif ($request->location_type === 'current') {

            // No standard location ID required
            $rules['attendance_location_id'] = [
                'nullable',
            ];

            // Location name is optional because GPS itself identifies location
            $rules['location'] = [
                'nullable',
                'string',
                'max:255',
            ];

            // GPS coordinates are required
            $rules['latitude'] = [
                'required',
                'numeric',
                'between:-90,90',
            ];

            $rules['longitude'] = [
                'required',
                'numeric',
                'between:-180,180',
            ];
        } elseif ($request->location_type === 'other') {

            // No standard location ID required
            $rules['attendance_location_id'] = [
                'nullable',
            ];

            // Other location name is required
            $rules['location'] = [
                'required',
                'string',
                'max:255',
            ];

            // GPS is not required
            $rules['latitude'] = [
                'nullable',
                'numeric',
            ];

            $rules['longitude'] = [
                'nullable',
                'numeric',
            ];
        }

        // Server-side date restriction: admins have unrestricted historical
        // access; everyone else can request only the previous 5 days.
        $currentUser = auth()->user();
        $isAdmin = $currentUser && $currentUser->hasRole('admin');

        if (!$isAdmin) {
            $rules['attendance_date'] .= '|after_or_equal:' . now()->startOfDay()->subDays(5)->toDateString();
        }

        $request->validate($rules);


        /*
    |--------------------------------------------------------------------------
    | Current User
    |--------------------------------------------------------------------------
    */

        $userId = auth()->id();

        $locationType = $request->location_type;

        $locationId = null;
        $locationModel = null;


        /*
    |--------------------------------------------------------------------------
    | STANDARD LOCATION
    |--------------------------------------------------------------------------
    */

        if ($locationType === 'standard') {

            $locationId = $request->attendance_location_id;

            /*
        |--------------------------------------------------------------------------
        | Verify location is assigned to user
        |--------------------------------------------------------------------------
        */

            $userLocation = UserAttendanceLocation::with('attendanceLocation')
                ->where('user_id', $userId)
                ->where('attendance_location_id', $locationId)
                ->where('status', 'active')
                ->first();

            if (!$userLocation) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'The selected attendance location is not assigned to you.'
                    );
            }


            /*
        |--------------------------------------------------------------------------
        | Check location is active
        |--------------------------------------------------------------------------
        */

            $locationModel = $userLocation->attendanceLocation;

            if (!$locationModel || !$locationModel->is_active) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'The selected attendance location is inactive.'
                    );
            }
        }


        /*
    |--------------------------------------------------------------------------
    | CURRENT LOCATION (GPS)
    |--------------------------------------------------------------------------
    */ elseif ($locationType === 'current') {

            /*
        |--------------------------------------------------------------------------
        | Check GPS coordinates
        |--------------------------------------------------------------------------
        */

            if (
                $request->latitude === null ||
                $request->longitude === null
            ) {

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'GPS latitude and longitude are required for Current Location.'
                    );
            }

            /*
        |--------------------------------------------------------------------------
        | Standard location ID is not used
        |--------------------------------------------------------------------------
        */

            $locationId = null;
            $locationModel = null;

            /*
        |--------------------------------------------------------------------------
        | If location name is empty, create a readable GPS location name
        |--------------------------------------------------------------------------
        */

            if (!$request->filled('location')) {

                $request->merge([
                    'location' =>
                    'GPS Location (' .
                        number_format((float) $request->latitude, 6) .
                        ', ' .
                        number_format((float) $request->longitude, 6) .
                        ')'
                ]);
            }
        }


        /*
    |--------------------------------------------------------------------------
    | OTHER LOCATION
    |--------------------------------------------------------------------------
    */ elseif ($locationType === 'other') {

            /*
        |--------------------------------------------------------------------------
        | Location is already required by validation
        |--------------------------------------------------------------------------
        */

            $locationId = null;
            $locationModel = null;

            /*
        |--------------------------------------------------------------------------
        | Other location does not use GPS
        |--------------------------------------------------------------------------
        */

            $request->merge([
                'latitude' => null,
                'longitude' => null,
            ]);
        }


        /*
    |--------------------------------------------------------------------------
    | Punch Date & Time
    |--------------------------------------------------------------------------
    */

        try {

            $punchAt = \Carbon\Carbon::parse(
                $request->attendance_date . ' ' . $request->punch_time
            );
        } catch (\Throwable $e) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Invalid punch date or time.'
                );
        }


        /*
    |--------------------------------------------------------------------------
    | Prevent Future Punch
    |--------------------------------------------------------------------------
    */

        if ($punchAt->gt(now()->addHours(24))) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'You cannot request a punch time in the future.'
                );
        }


        /*
    |--------------------------------------------------------------------------
    | Punch Type
    |--------------------------------------------------------------------------
    */

        $punchType = $request->punch_type;


        /*
    |--------------------------------------------------------------------------
    | Weekly Manual Punch Regularization Limit
    |--------------------------------------------------------------------------
    */

        $weeklyLimit = \Illuminate\Support\Facades\DB::table('attendance_settings')
            ->where('param_name', 'max_regularization_requests_per_week')
            ->value('param_value');

        $weeklyLimit = max(0, (int) ($weeklyLimit ?? 2));

        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();

        $weeklyManualPunchCount = Attendance::where('user_id', $userId)
            ->where('punch_source', 'Manual')
            ->whereBetween('created_at', [$weekStart, $weekEnd])
            ->count();

        if ($weeklyManualPunchCount >= $weeklyLimit) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    "You have reached the weekly limit of {$weeklyLimit} manual punch regularization requests."
                );
        }


        /*
    |--------------------------------------------------------------------------
    | Create Manual Attendance Request
    |--------------------------------------------------------------------------
    */

        $attendance = Attendance::create([

            'user_id' => $userId,

            /*
        |--------------------------------------------------------------------------
        | Standard Location ID
        |--------------------------------------------------------------------------
        */

            'attendance_location_id' => $locationId,

            /*
        |--------------------------------------------------------------------------
        | Location Information
        |--------------------------------------------------------------------------
        */

            'location_type'  => $request->location_type,
            'location'  => $request->location,
            'latitude'  => $request->latitude,
            'longitude' => $request->longitude,

            /*
        |--------------------------------------------------------------------------
        | Attendance
        |--------------------------------------------------------------------------
        */

            'attendance_date' => $request->attendance_date,

            'punch_at' => $punchAt,

            'punch_type' => $punchType,

            'punch_source' => 'Manual',

            'status' => 'pending',

            'remarks' => $request->remarks,

            'created_by' => $userId,
        ]);


        /*
    |--------------------------------------------------------------------------
    | Send Notification Email
    |--------------------------------------------------------------------------
    */

        $employee = auth()->user();

        $manager = $employee->manager;
        
        
        // Punch In notification only
if (strtolower($attendance->punch_type) === 'in') {

    // Employee notification
    $this->saveAttendanceNotification(
        (int) $employee->id,
        'Attendance Punch In Submitted',
        'Your Punch In request has been submitted successfully.',
        'information',
        (int) $employee->id
    );

    // Manager notification
    if ($manager) {
        $this->saveAttendanceNotification(
            (int) $employee->id,
            'New Attendance Punch In Request',
            $employee->name . ' has submitted a new Punch In request.',
            'action',
            (int) $employee->id
        );
    }
}

         $tenantConfig =
                session('tenant_config.system_config')
                ?? session('tenant_config')
                ?? [];
 
            $attendanceNotificationEmail =
                $tenantConfig['attendance_notification_email']
                ?? null;

        $managerEmail = $manager?->email;


        /*
    |--------------------------------------------------------------------------
    | Send email only if recipient exists
    |--------------------------------------------------------------------------
    */

        if ($managerEmail || $attendanceNotificationEmail) {

            try {

                $toEmail =
                    $managerEmail ?: $attendanceNotificationEmail;


                /*
            |--------------------------------------------------------------------------
            | CC
            |--------------------------------------------------------------------------
            */

                $cc = array_filter([
                    $employee->email,
                    $managerEmail
                        ? $attendanceNotificationEmail
                        : null
                ]);


                /*
            |--------------------------------------------------------------------------
            | Load Relationships
            |--------------------------------------------------------------------------
            */

                $attendance->load([
                    'user.manager',
                    'attendanceLocation'
                ]);


                /*
            |--------------------------------------------------------------------------
            | Location Name & Type for Email
            |--------------------------------------------------------------------------
            */

                if ($locationType === 'standard') {

                    $emailLocationName =
                        $attendance->attendanceLocation?->location_name
                        ?? '-';

                    $emailLocationType =
                        ucfirst(
                            $attendance->attendanceLocation?->type
                                ?? '-'
                        );
                } elseif ($locationType === 'current') {

                    $emailLocationName =
                        $attendance->location
                        ?? 'Current GPS Location';

                    $emailLocationType =
                        'Current Location (GPS)';
                } else {

                    $emailLocationName =
                        $attendance->location
                        ?? '-';

                    $emailLocationType =
                        'Other Location';
                }


                /*
            |--------------------------------------------------------------------------
            | Email HTML
            |--------------------------------------------------------------------------
            */

                $html = view(
                    'emails.attendance_module_template',
                    [
                        'model' => $attendance,

                        'type' => 'manual_punch',

                        'status' => 'submitted',

                        'tableData' => [

                            'Employee' =>
                            $employee->name,

                            'Status' =>
                            'Submitted (Pending review)',

                            'Date' =>
                            $attendance->attendance_date
                                ? \Carbon\Carbon::parse(
                                    $attendance->attendance_date
                                )->format('d M Y')
                                : '-',

                            'Punch Time' =>
                            $attendance->punch_at
                                ? \Carbon\Carbon::parse(
                                    $attendance->punch_at
                                )->format('h:i A')
                                : '-',

                            'Punch Type' =>
                            strtoupper(
                                $attendance->punch_type ?? '-'
                            ),

                            'Punch Source' =>
                            ucfirst(
                                $attendance->punch_source ?? '-'
                            ),

                            'Location Type' =>
                            $emailLocationType,

                            'Location Name' =>
                            $emailLocationName,

                            'Latitude' =>
                            $attendance->latitude ?? '-',

                            'Longitude' =>
                            $attendance->longitude ?? '-',

                            'Remarks' =>
                            $attendance->remarks ?? '-',
                        ]
                    ]
                )->render();


                /*
            |--------------------------------------------------------------------------
            | Send Email
            |--------------------------------------------------------------------------
            */

                app(\App\Services\MailService::class)->send(
                    $toEmail,

                    new \App\Mail\AttendanceModuleMail(
                        $attendance,
                        'manual_punch',
                        'submitted'
                    ),

                    'New Attendance Punch Request Submitted by '
                        . $employee->name,

                    $html,

                    $cc
                );
            } catch (\Throwable $mailEx) {

                /*
            |--------------------------------------------------------------------------
            | Email Failure Should NOT Fail Attendance Request
            |--------------------------------------------------------------------------
            */

                \Illuminate\Support\Facades\Log::error(
                    'Attendance punch notification email failed: '
                        . $mailEx->getMessage(),
                    [
                        'attendance_id' => $attendance->id ?? null,
                        'user_id' => $userId,
                    ]
                );
            }
        }


        /*
    |--------------------------------------------------------------------------
    | Success
    |--------------------------------------------------------------------------
    */

        return redirect()
            ->route('attendance.index')
            ->with(
                'success',
                'Manual punch '
                    . ucfirst($punchType)
                    . ' request submitted for manager approval.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Manager Approvals Actions
    |--------------------------------------------------------------------------
    */

    public function managerRequests(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole(['manager', 'admin'])) {
            abort(403, 'Unauthorized action.');
        }

        $status = $request->get('status', 'pending');

        $query = Attendance::with(['user', 'attendanceLocation']);

        if (!$user->hasRole(['admin'])) {
            $query->whereHas('user', function ($q) use ($user) {
                $q->where('manager_id', $user->id);
            });
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        } else {
            // Show requests (pending/approved/rejected, excluding auto_approved)
            $query->where('status', '!=', 'auto_approved');
        }

        $requests = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('attendance.requests', compact('requests', 'status'));
    }

    public function managerProcess(Request $request, $id)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole(['manager', 'admin'])) {
            abort(403, 'Unauthorized action.');
        }

        $attendance = Attendance::findOrFail($id);

        if (!$user->hasRole(['admin'])) {
            $attendance->load('user');
            if ($attendance->user?->manager_id !== $user->id) {
                abort(403, 'Unauthorized action.');
            }
        }

        $request->validate([
            'status' => 'required|in:approved,rejected',
            'manager_remarks' => 'required|string|max:500',
        ]);

        try {
            $attendance->update([
                'status' => $request->status,
                'remarks' => $request->manager_remarks,
                'updated_by' => $user->id,
            ]);

            // Send notification email to the employee
            $employee = $attendance->user;
            $employeeEmail = $employee?->email;
           $tenantConfig =
                session('tenant_config.system_config')
                ?? session('tenant_config')
                ?? [];
 
            $attendanceNotificationEmail =
                $tenantConfig['attendance_notification_email']
                ?? null;

            if ($employeeEmail || $attendanceNotificationEmail) {
                try {
                    $toEmail = $employeeEmail ?: $attendanceNotificationEmail;
                    $manager = $employee?->manager;
                    $cc = array_filter([$manager?->email, $employeeEmail ? $attendanceNotificationEmail : null]);

                    $attendance->load(['user.manager', 'attendanceLocation']);

                    $isApproved = $request->status === 'approved';
                    $status = $isApproved ? 'approved' : 'rejected';
                    $mailable = new \App\Mail\AttendanceModuleMail($attendance, 'manual_punch', $status);

                    $html = view('emails.attendance_module_template', [
                        'model' => $attendance,
                        'type' => 'manual_punch',
                        'status' => $status,
                        'tableData' => [
                            'Employee' => $employee->name,
                            'Status'   => ucfirst($status),
                            'Date'     => $attendance->attendance_date ? \Carbon\Carbon::parse($attendance->attendance_date)->format('d M Y') : '-',
                            'Punch Time' => $attendance->punch_at ? \Carbon\Carbon::parse($attendance->punch_at)->format('h:i A') : '-',
                            'Punch Type' => strtoupper($attendance->punch_type ?? '-'),
                            'Punch Source' => ucfirst($attendance->punch_source ?? '-'),
                            'Location Name' => $attendance->attendanceLocation?->location_name ?? '-',
                            'Location Type' => ucfirst($attendance->attendanceLocation?->type ?? '-'),
                            'Remarks'  => $attendance->remarks ?? '-',
                            'Manager Remarks' => $attendance->manager_remarks ?? '-',
                        ]
                    ])->render();

                    app(\App\Services\MailService::class)->send(
                        $toEmail,
                        $mailable,
                        'Attendance Punch Request ' . ucfirst($request->status),
                        $html,
                        $cc
                    );
                } catch (\Throwable $mailEx) {
                    Log::error('Attendance punch process notification email failed: ' . $mailEx->getMessage());
                }
            }

            $message = 'Attendance punch request ' . $request->status . ' successfully.';

            return redirect()
                ->route('manager.attendance.requests')
                ->with('success', $message);
        } catch (\Exception $e) {
            Log::error('Attendance manager process failed: ' . $e->getMessage());

            return back()->with('error', $e->getMessage());
        }
    }


    /**
     * Admin form to mark attendance for an employee.
     * This intentionally bypasses employee location assignments and weekly
     * manual-regularization limits. Access is still restricted to admins.
     */
    public function adminPunchCreate()
    {
        $admin = Auth::user();

        if (!$admin || !$admin->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        // Avoid User::role() scope because it is not available in this project.
        // Use the existing hasRole() method to keep only employee accounts.
        $employees = User::select('id', 'name', 'email')
            ->orderBy('name')
            ->get()
            ->filter(function ($user) {
                return method_exists($user, 'hasRole') && $user->hasRole('employee');
            })
            ->values();

        return redirect()->route('attendance.create');
    }

    /**
     * Save an approved punch on behalf of an employee and create notifications
     * using the same database notification helper as the existing attendance flow.
     */
    /**
     * Save an approved punch on behalf of an employee.
     * An existing Punch In is accepted regardless of whether it came from Mobile,
     * Web, Biometric, Manual, or another allowed source.
     */
    public function adminPunchStore(Request $request)
    {
        $admin = Auth::user();

        if (!$admin || !$admin->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'user_id'         => 'required|integer|exists:users,id',
            'attendance_date' => 'required|date|before_or_equal:today',
            'punch_time'      => 'required|date_format:H:i',
            'punch_type'      => 'required|in:in,out',
            'remarks'         => 'required|string|max:500',
        ]);

        $employee = User::where('id', $validated['user_id'])->first();

        if (
            !$employee ||
            !method_exists($employee, 'hasRole') ||
            !$employee->hasRole('employee')
        ) {
            return back()->withInput()->with('error', 'Please select a valid employee.');
        }

        try {
            $punchAt = Carbon::createFromFormat(
                'Y-m-d H:i',
                $validated['attendance_date'] . ' ' . $validated['punch_time']
            );

            if ($punchAt->isFuture()) {
                return back()->withInput()->with('error', 'Future punch time is not allowed.');
            }

            $attendance = DB::transaction(function () use ($validated, $punchAt, $admin, $employee) {
                // Include punches from phone/mobile and all other sources.
                // Do not restrict this query to approved statuses only; pending
                // Punch In records should also be considered. Rejected records
                // must not count as an active Punch In.
                $lastPunch = Attendance::where('user_id', $employee->id)
                    ->whereDate('attendance_date', $validated['attendance_date'])
                    ->where(function ($query) {
                        $query->whereNull('status')
                            ->orWhere('status', '!=', 'rejected');
                    })
                    ->orderByDesc('punch_at')
                    ->orderByDesc('id')
                    ->lockForUpdate()
                    ->first();

                if (
                    $validated['punch_type'] === 'in' &&
                    $lastPunch &&
                    strtolower((string) $lastPunch->punch_type) === 'in'
                ) {
                    throw new \RuntimeException(
                        'Employee already has an active Punch In. Punch Out is required first.'
                    );
                }

                if (
                    $validated['punch_type'] === 'out' &&
                    (!$lastPunch || strtolower((string) $lastPunch->punch_type) !== 'in')
                ) {
                    throw new \RuntimeException(
                        'Punch In was not found for this employee on the selected date. Please verify the employee ID and attendance date.'
                    );
                }

                if (
                    $validated['punch_type'] === 'out' &&
                    $lastPunch &&
                    $punchAt->lessThanOrEqualTo(Carbon::parse($lastPunch->punch_at))
                ) {
                    throw new \RuntimeException(
                        'Punch Out time must be later than the existing Punch In time.'
                    );
                }

                return Attendance::create([
                    'user_id'                => $employee->id,
                    'attendance_location_id' => null,
                    'location_type'          => 'other',
                    'location'               => 'Marked by Admin',
                    'latitude'               => null,
                    'longitude'              => null,
                    'attendance_date'        => $validated['attendance_date'],
                    'punch_at'               => $punchAt,
                    'punch_type'             => $validated['punch_type'],
                    // The database enum allows Manual, not Admin.
                    'punch_source'           => 'Manual',
                    'status'                 => 'pending',
                    'remarks'                => $validated['remarks'],
                    'created_by'             => $admin->id,
                    'updated_by'             => $admin->id,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('Admin attendance punch failed', [
                'admin_id'    => $admin->id,
                'employee_id' => $employee->id,
                'punch_type'  => $validated['punch_type'],
                'error'       => $e->getMessage(),
            ]);

            return back()->withInput()->with('error', 'Unable to mark attendance. Please check the application logs.');
        }

        $punchLabel = strtolower((string) $attendance->punch_type) === 'in'
            ? 'Punch In'
            : 'Punch Out';
        $dateLabel = Carbon::parse($attendance->attendance_date)->format('d M Y');
        $timeLabel = Carbon::parse($attendance->punch_at)->format('h:i A');

        // Database notification for employee.
        $this->saveAttendanceNotification(
            (int) $employee->id,
            'Attendance ' . $punchLabel . ' Request Submitted',
            'Your ' . $punchLabel . ' request for ' . $dateLabel . ' at ' . $timeLabel
                . ' has been submitted and is waiting for approval. Reason: ' . $attendance->remarks,
            'information',
            (int) $admin->id
        );

        // Database notification for manager, if assigned.
        try {
            $manager = $employee->manager;
        } catch (\Throwable $e) {
            $manager = null;
            Log::error('Unable to load employee manager for attendance notification', [
                'employee_id' => $employee->id,
                'error'       => $e->getMessage(),
            ]);
        }

        if ($manager) {
            $this->saveAttendanceNotification(
                (int) $employee->id,
                'New Admin ' . $punchLabel . ' Approval Request',
                $admin->name . ' submitted a ' . $punchLabel . ' request for ' . $employee->name
                    . ' on ' . $dateLabel . ' at ' . $timeLabel
                    . '. Please review and approve or reject it. Reason: ' . $attendance->remarks,
                'action',
                (int) $admin->id
            );
        }

        // Email notification. Attendance remains saved even if email delivery fails.
        try {
            $tenantConfig = session('tenant_config.system_config')
                ?? session('tenant_config')
                ?? [];

            $attendanceNotificationEmail = $tenantConfig['attendance_notification_email'] ?? null;
            $managerEmail = $manager?->email;
            $employeeEmail = $employee->email;

            $toEmail = $managerEmail ?: ($attendanceNotificationEmail ?: $employeeEmail);

            if ($toEmail) {
                $cc = array_values(array_unique(array_filter([
                    $employeeEmail,
                    $managerEmail,
                    $attendanceNotificationEmail,
                ])));

                $cc = array_values(array_filter($cc, function ($email) use ($toEmail) {
                    return strtolower($email) !== strtolower($toEmail);
                }));

                $attendance->load(['user.manager', 'attendanceLocation']);

                $html = view('emails.attendance_module_template', [
                    'model'  => $attendance,
                    'type'   => 'manual_punch',
                    'status' => 'submitted',
                    'tableData' => [
                        'Employee'      => $employee->name,
                        'Status'        => 'Pending Approval',
                        'Date'          => $dateLabel,
                        'Punch Time'    => $timeLabel,
                        'Punch Type'    => strtoupper((string) $attendance->punch_type),
                        'Punch Source'  => ucfirst((string) $attendance->punch_source),
                        'Location Type' => 'Other',
                        'Location Name' => 'Marked by Admin',
                        'Latitude'      => $attendance->latitude ?? '-',
                        'Longitude'     => $attendance->longitude ?? '-',
                        'Remarks'       => $attendance->remarks ?? '-',
                    ],
                ])->render();

                $mailable = new \App\Mail\AttendanceModuleMail(
                    $attendance,
                    'manual_punch',
                    'submitted'
                );

                app(\App\Services\MailService::class)->send(
                    $toEmail,
                    $mailable,
                    $punchLabel . ' Approval Request Submitted for ' . $employee->name,
                    $html,
                    $cc
                );

                Log::info('Admin attendance punch email submitted to MailService', [
                    'attendance_id' => $attendance->id,
                    'employee_id'   => $employee->id,
                    'recipient'     => $toEmail,
                ]);
            } else {
                Log::warning('Admin attendance punch email skipped: no recipient configured', [
                    'attendance_id' => $attendance->id,
                    'employee_id'   => $employee->id,
                ]);
            }
        } catch (\Throwable $mailEx) {
            Log::error('Admin attendance punch email failed', [
                'attendance_id' => $attendance->id,
                'employee_id'   => $employee->id,
                'error'         => $mailEx->getMessage(),
            ]);
        }

        return redirect()
            ->route('manager.attendance.requests')
            ->with('success', $punchLabel . ' request submitted for approval for ' . $employee->name . '.');
    }

    private function distance(
        $lat1,
        $lon1,
        $lat2,
        $lon2
    ) {
        $earthRadius = 6371000;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a =
            sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) *
            cos(deg2rad($lat2)) *
            sin($dLon / 2) *
            sin($dLon / 2);

        $c = 2 * atan2(
            sqrt($a),
            sqrt(1 - $a)
        );

        return $earthRadius * $c;
    }
}