<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OnDuty;
use App\Models\User;
use App\Models\Notification;
use App\Services\FirebaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class OnDutyApiController extends Controller
{
    /**
     * Store DB Notification + Send Firebase Push Notification
     */
    protected function sendOnDutyNotification(
        ?User $recipient,
        string $title,
        string $description,
        string $status,
        OnDuty $onDuty,
        ?int $updatedBy = null
    ): void {
        try {
            if (!$recipient) {
                return;
            }

            /*
            |--------------------------------------------------------------------------
            | Store Notification In Database
            |--------------------------------------------------------------------------
            */

            Notification::create([
                'app_id'      => '3',
                'title'       => $title,
                'description' => $description,
                'time'        => now()->format('H:i:s'),
                'type'        => 'onduty',
                'category'    => 'action',
                'visibility'  => 'creator',
                'read'        => 'no',
                'deleted'     => 'no',
                'created_by'  => $recipient->id,
                'updated_by'  => $updatedBy,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Firebase Push Notification
            |--------------------------------------------------------------------------
            */

            if (!empty($recipient->fcm_token)) {

                app(FirebaseService::class)->sendToMany(
                    [$recipient->fcm_token],
                    $title,
                    $description,
                    [
                        'type'         => 'onduty',
                        'status'       => $status,
                        'on_duty_id'   => (string) $onDuty->id,
                        'user_id'      => (string) $onDuty->user_id,
                        'screen'       => 'onduty',
                    ]
                );
            }

        } catch (\Throwable $notificationEx) {

            /*
            |--------------------------------------------------------------------------
            | Notification failure should NOT break On Duty API
            |--------------------------------------------------------------------------
            */

            Log::error('On Duty Notification Error', [
                'on_duty_id' => $onDuty->id ?? null,
                'recipient_id' => $recipient?->id,
                'message' => $notificationEx->getMessage(),
                'file' => $notificationEx->getFile(),
                'line' => $notificationEx->getLine(),
            ]);
        }
    }


    /**
     * Fetch On Duty Requests
     */
    public function getOnDutyRequests(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => ['required', 'integer'],
            'start_date'  => ['nullable', 'date'],
            'end_date'    => ['nullable', 'date', 'after_or_equal:start_date'],
            'status'      => ['nullable', 'in:submitted,approved,rejected'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $query = OnDuty::query()
            ->where('user_id', $request->employee_id);

        // Agar status nahi bheja to submitted + approved + rejected sab aayenge
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Dono dates hain
        if ($request->filled('start_date') && $request->filled('end_date')) {

            $query->whereBetween('date', [
                $request->start_date,
                $request->end_date
            ]);

        // Sirf start_date hai
        } elseif ($request->filled('start_date')) {

            $query->whereDate('date', '>=', $request->start_date);

        // Sirf end_date hai
        } elseif ($request->filled('end_date')) {

            $query->whereDate('date', '<=', $request->end_date);
        }

        $onDutyRequests = $query
            ->latest('id')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'On Duty requests fetched successfully.',
            'data'    => $onDutyRequests,
        ], 200);
    }


    /**
     * Apply On Duty Request
     */
    public function applyOnDuty(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date'       => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time'   => ['required', 'date_format:H:i', 'after:start_time'],
            'reason'     => ['required', 'string', 'max:1000'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        /*
        |--------------------------------------------------------------------------
        | Start / End DateTime
        |--------------------------------------------------------------------------
        */

        $startDateTime = $request->date . ' ' . $request->start_time . ':00';
        $endDateTime   = $request->date . ' ' . $request->end_time . ':00';

        /*
        |--------------------------------------------------------------------------
        | Create On Duty
        |--------------------------------------------------------------------------
        */

        $onDuty = OnDuty::create([
            'user_id'    => $user->id,
            'date'       => $request->date,
            'start_time' => $startDateTime,
            'end_time'   => $endDateTime,
            'reason'     => $request->reason,
            'status'     => 'submitted',
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Employee / Manager
        |--------------------------------------------------------------------------
        */

        $employee = $user;

        $manager = $employee->manager;

        /*
        |--------------------------------------------------------------------------
        | DB Notification + Firebase Notification To Manager
        |--------------------------------------------------------------------------
        */

        if ($manager) {

            $description =
                $employee->name
                . ' has submitted an On Duty request for '
                . (\Carbon\Carbon::parse($onDuty->date)->format('d M Y'));

            $this->sendOnDutyNotification(
                $manager,
                'New On Duty Request',
                $description,
                'submitted',
                $onDuty,
                $employee->id
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Tenant Attendance Notification Email
        |--------------------------------------------------------------------------
        */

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
        | Send Email To Manager
        |--------------------------------------------------------------------------
        */

        if ($managerEmail || $attendanceNotificationEmail) {

            try {

                $toEmail = $managerEmail ?: $attendanceNotificationEmail;

                $cc = array_filter([
                    $employee->email,
                    $managerEmail ? $attendanceNotificationEmail : null,
                ]);

                $html = view('emails.attendance_module_template', [
                    'model' => $onDuty,
                    'type' => 'onduty',
                    'status' => 'submitted',

                    'tableData' => [
                        'Employee' => $employee->name,

                        'Status' => 'Submitted',

                        'Date' => $onDuty->date
                            ? \Carbon\Carbon::parse($onDuty->date)->format('d M Y')
                            : '-',

                        'Hours' => ($onDuty->start_time && $onDuty->end_time)
                            ? "{$onDuty->start_time->format('h:i A')} to {$onDuty->end_time->format('h:i A')}"
                            : '-',

                        'Reason' => $onDuty->reason ?? '-',
                    ]

                ])->render();

                app(\App\Services\MailService::class)->send(

                    $toEmail,

                    new \App\Mail\AttendanceModuleMail(
                        $onDuty,
                        'onduty',
                        'submitted'
                    ),

                    'New On Duty Application Submitted by ' . $employee->name,

                    $html,

                    $cc
                );

            } catch (\Throwable $mailEx) {

                Log::error(
                    'On Duty API notification email failed: '
                        . $mailEx->getMessage()
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | API Response
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'success' => true,
            'message' => 'On Duty request submitted successfully.',
            'data'    => $onDuty,
        ], 201);
    }


    /**
     * Update On Duty Status
     */
    public function updateOnDutyStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'on_duty_id' => ['required', 'integer', 'exists:on_duty,id'],
            'status'     => ['required', 'in:approved,rejected'],
            'remark'     => ['required', 'string', 'max:1000'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        /*
        |--------------------------------------------------------------------------
        | Get On Duty With Employee
        |--------------------------------------------------------------------------
        */

        $onDuty = OnDuty::with('employee')
            ->find($request->on_duty_id);

        if (!$onDuty) {
            return response()->json([
                'success' => false,
                'message' => 'On Duty request not found.',
            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | Manager / Admin Authorization
        |--------------------------------------------------------------------------
        */

        if (!$user->hasRole('admin')) {

            if (!$user->hasRole('manager')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not authorized to update On Duty status.',
                ], 403);
            }

            $employee = $onDuty->employee;

            if (!$employee || $employee->manager_id != $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not authorized to update this On Duty request.',
                ], 403);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Update Status
        |--------------------------------------------------------------------------
        */

        $onDuty->update([
            'status'            => $request->status,
            'manager_remarks'   => $request->remark,
            'manager_action_at' => now(),
            'updated_by'        => $user->id,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Reload Employee
        |--------------------------------------------------------------------------
        */

        $onDuty->load('employee');

        $employee = $onDuty->employee;

        /*
        |--------------------------------------------------------------------------
        | DB Notification + Firebase Notification To Employee
        |--------------------------------------------------------------------------
        */

        if ($employee) {

            $isApproved = strtolower($request->status) === 'approved';

            $title = $isApproved
                ? 'On Duty Request Approved'
                : 'On Duty Request Rejected';

            $description = $isApproved
                ? 'Your On Duty request for '
                    . (\Carbon\Carbon::parse($onDuty->date)->format('d M Y'))
                    . ' has been approved.'
                : 'Your On Duty request for '
                    . (\Carbon\Carbon::parse($onDuty->date)->format('d M Y'))
                    . ' has been rejected. Reason: '
                    . ($onDuty->manager_remarks ?? '-');

            $this->sendOnDutyNotification(
                $employee,
                $title,
                $description,
                strtolower($request->status),
                $onDuty,
                $user->id
            );
        }

        $employeeEmail = $employee?->email;

        /*
        |--------------------------------------------------------------------------
        | Tenant Attendance Notification Email
        |--------------------------------------------------------------------------
        */

        $tenantConfig =
            session('tenant_config.system_config')
            ?? session('tenant_config')
            ?? [];

        $attendanceNotificationEmail =
            $tenantConfig['attendance_notification_email']
            ?? null;

        /*
        |--------------------------------------------------------------------------
        | Send Mail To Employee
        |--------------------------------------------------------------------------
        */

        if ($employeeEmail || $attendanceNotificationEmail) {

            try {

                $toEmail = $employeeEmail
                    ?: $attendanceNotificationEmail;

                $cc = array_filter([
                    $user->email,
                    $employeeEmail
                        ? $attendanceNotificationEmail
                        : null,
                ]);

                $isApproved =
                    strtolower($request->status) === 'approved';

                $status = $isApproved
                    ? 'approved'
                    : 'rejected';

                $subject = $isApproved
                    ? 'On Duty Request Approved'
                    : 'On Duty Request Rejected';

                $mailable = new \App\Mail\AttendanceModuleMail(
                    $onDuty,
                    'onduty',
                    $status
                );

                $html = view('emails.attendance_module_template', [

                    'model' => $onDuty,

                    'type' => 'onduty',

                    'status' => $status,

                    'tableData' => [

                        'Employee' => $employee?->name ?? '-',

                        'Status' => ucfirst($status),

                        'Date' => $onDuty->date
                            ? \Carbon\Carbon::parse($onDuty->date)->format('d M Y')
                            : '-',

                        'Hours' => ($onDuty->start_time && $onDuty->end_time)
                            ? "{$onDuty->start_time->format('h:i A')} to {$onDuty->end_time->format('h:i A')}"
                            : '-',

                        'Reason' => $onDuty->reason ?? '-',

                        'Manager Remarks' =>
                            $onDuty->manager_remarks ?? '-',
                    ]

                ])->render();

                app(\App\Services\MailService::class)->send(

                    $toEmail,

                    $mailable,

                    $subject,

                    $html,

                    $cc
                );

            } catch (\Throwable $mailEx) {

                Log::error(
                    'On Duty API manager processing notification email failed: '
                        . $mailEx->getMessage()
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | API Response
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'success' => true,
            'message' => 'On Duty status updated successfully.',
            'data'    => $onDuty,
        ], 200);
    }


    /**
     * Fetch Submitted / Approved / Rejected On Duty Requests for Manager
     */
    public function getManagerOnDutyRequests(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        // Status + Pagination validation
        $validator = Validator::make($request->all(), [
            'status' => ['nullable', 'in:submitted,approved,rejected'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Default status = submitted
        $status = $request->get('status', 'submitted');

        // Default pagination
        $perPage = $request->get('per_page', 10);

        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */

        if ($user->hasRole('admin')) {

            $onDutyRequests = OnDuty::with('employee')
                ->where('status', $status)
                ->latest('id')
                ->paginate($perPage);

            $data = $onDutyRequests->getCollection()->map(function ($onDuty) {

                return [
                    'id' => $onDuty->id,
                    'user_id' => $onDuty->user_id,
                    'employee_name' => $onDuty->employee?->name,
                    'date' => $onDuty->date,
                    'start_time' => $onDuty->start_time,
                    'end_time' => $onDuty->end_time,
                    'reason' => $onDuty->reason,
                    'status' => $onDuty->status,
                    'manager_remarks' => $onDuty->manager_remarks,
                    'manager_action_at' => $onDuty->manager_action_at,
                    'created_by' => $onDuty->created_by,
                    'updated_by' => $onDuty->updated_by,
                    'created_at' => $onDuty->created_at,
                    'updated_at' => $onDuty->updated_at,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'On Duty requests fetched successfully.',
                'user_id' => $user->id,
                'role' => 'admin',
                'status' => $status,
                'data' => $data->values(),

                'pagination' => [
                    'current_page' => $onDutyRequests->currentPage(),
                    'per_page' => $onDutyRequests->perPage(),
                    'total' => $onDutyRequests->total(),
                    'last_page' => $onDutyRequests->lastPage(),
                    'from' => $onDutyRequests->firstItem(),
                    'to' => $onDutyRequests->lastItem(),
                    'has_more_pages' => $onDutyRequests->hasMorePages(),
                ],
            ], 200);
        }

        /*
        |--------------------------------------------------------------------------
        | MANAGER
        |--------------------------------------------------------------------------
        */

        if ($user->hasRole('manager')) {

            $employeeIds = User::where('manager_id', $user->id)
                ->pluck('id');

            $onDutyRequests = OnDuty::with('employee')
                ->whereIn('user_id', $employeeIds)
                ->where('status', $status)
                ->latest('id')
                ->paginate($perPage);

            $data = $onDutyRequests->getCollection()->map(function ($onDuty) {

                return [
                    'id' => $onDuty->id,
                    'user_id' => $onDuty->user_id,
                    'employee_name' => $onDuty->employee?->name,
                    'date' => $onDuty->date,
                    'start_time' => $onDuty->start_time,
                    'end_time' => $onDuty->end_time,
                    'reason' => $onDuty->reason,
                    'status' => $onDuty->status,
                    'manager_remarks' => $onDuty->manager_remarks,
                    'manager_action_at' => $onDuty->manager_action_at,
                    'created_by' => $onDuty->created_by,
                    'updated_by' => $onDuty->updated_by,
                    'created_at' => $onDuty->created_at,
                    'updated_at' => $onDuty->updated_at,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'On Duty requests fetched successfully.',
                'user_id' => $user->id,
                'role' => 'manager',
                'employee_count' => $employeeIds->count(),
                'employee_ids' => $employeeIds,
                'status' => $status,
                'data' => $data->values(),

                'pagination' => [
                    'current_page' => $onDutyRequests->currentPage(),
                    'per_page' => $onDutyRequests->perPage(),
                    'total' => $onDutyRequests->total(),
                    'last_page' => $onDutyRequests->lastPage(),
                    'from' => $onDutyRequests->firstItem(),
                    'to' => $onDutyRequests->lastItem(),
                    'has_more_pages' => $onDutyRequests->hasMorePages(),
                ],
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'You are not authorized to view On Duty requests.',
        ], 403);
    }
}