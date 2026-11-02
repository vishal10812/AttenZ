<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WorkFromHome;
use App\Models\Notification;
use App\Services\FirebaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class WorkFromHomeApiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | WFH Notification
    |--------------------------------------------------------------------------
    */

    protected function sendWorkFromHomeNotification(
        ?User $recipient,
        string $title,
        string $description,
        string $status,
        WorkFromHome $wfh,
        ?int $updatedBy = null
    ): void {
        try {

            if (!$recipient) {
                return;
            }

            /*
            |--------------------------------------------------------------------------
            | Store Notification
            |--------------------------------------------------------------------------
            */

            Notification::create([
                'app_id' => '3',
                'title' => $title,
                'description' => $description,
                'time' => now()->format('H:i:s'),
                'type' => 'wfh',
                'category' => 'action',
                'visibility' => 'creator',
                'read' => 'no',
                'deleted' => 'no',
                'created_by' => $recipient->id,
                'updated_by' => $updatedBy,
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
                        'type' => 'wfh',
                        'status' => $status,
                        'wfh_id' => (string) $wfh->id,
                        'user_id' => (string) $wfh->user_id,
                        'screen' => 'wfh',
                    ]
                );
            }

        } catch (\Throwable $notificationEx) {

            /*
            |--------------------------------------------------------------------------
            | Notification failure should not break WFH API
            |--------------------------------------------------------------------------
            */

            Log::error('Work From Home Notification Error', [
                'wfh_id' => $wfh->id ?? null,
                'recipient_id' => $recipient?->id,
                'status' => $status,
                'message' => $notificationEx->getMessage(),
                'file' => $notificationEx->getFile(),
                'line' => $notificationEx->getLine(),
            ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Get Employee WFH Requests
    |--------------------------------------------------------------------------
    */

    public function getWorkFromHomeRequests(Request $request)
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

        $query = WorkFromHome::query()
            ->where('user_id', $request->employee_id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {

            $query->whereBetween('date', [
                $request->start_date,
                $request->end_date
            ]);

        } elseif ($request->filled('start_date')) {

            $query->whereDate('date', '>=', $request->start_date);

        } elseif ($request->filled('end_date')) {

            $query->whereDate('date', '<=', $request->end_date);
        }

        $requests = $query
            ->latest('id')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Work From Home requests fetched successfully.',
            'data'    => $requests,
        ], 200);
    }


    /*
    |--------------------------------------------------------------------------
    | Apply Work From Home
    |--------------------------------------------------------------------------
    */

    public function applyWorkFromHome(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'date'   => ['required', 'date'],
            'type'   => ['required', 'string', 'max:100'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Create WFH
        |--------------------------------------------------------------------------
        */

        $wfh = WorkFromHome::create([
            'user_id'    => $user->id,
            'date'       => $request->date,
            'type'       => $request->type,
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
        | STORE + SEND SUBMITTED NOTIFICATION TO MANAGER
        |--------------------------------------------------------------------------
        */

        if ($manager) {

            $this->sendWorkFromHomeNotification(
                $manager,
                'New Work From Home Request',
                $employee->name
                    . ' has submitted a Work From Home request for '
                    . \Carbon\Carbon::parse($wfh->date)->format('d M Y'),
                'submitted',
                $wfh,
                $employee->id
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Existing Email Logic
        |--------------------------------------------------------------------------
        */

        $managerEmail = $manager?->email;

        $tenantConfig =
            session('tenant_config.system_config')
            ?? session('tenant_config')
            ?? [];

        $attendanceNotificationEmail =
            $tenantConfig['attendance_notification_email']
            ?? null;

        if ($managerEmail || $attendanceNotificationEmail) {

            try {

                $toEmail = $managerEmail ?: $attendanceNotificationEmail;

                $cc = array_filter([
                    $employee->email,
                    $managerEmail
                        ? $attendanceNotificationEmail
                        : null,
                ]);

                $html = view('emails.attendance_module_template', [

                    'model' => $wfh,

                    'type' => 'wfh',

                    'status' => 'submitted',

                    'tableData' => [

                        'Employee' => $employee->name,

                        'Status' => 'Submitted',

                        'Date' => $wfh->date
                            ? \Carbon\Carbon::parse(
                                $wfh->date
                            )->format('d M Y')
                            : '-',

                        'Type' => $wfh->type ?? '-',

                        'Reason' => $wfh->reason ?? '-',
                    ]

                ])->render();

                app(\App\Services\MailService::class)->send(

                    $toEmail,

                    new \App\Mail\AttendanceModuleMail(
                        $wfh,
                        'wfh',
                        'submitted'
                    ),

                    'New Work From Home Application Submitted by '
                        . $employee->name,

                    $html,

                    $cc
                );

            } catch (\Throwable $mailEx) {

                Log::error(
                    'Work From Home API notification email failed: '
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
            'message' => 'Work From Home request submitted successfully.',
            'data' => $wfh,
        ], 201);
    }


    /*
    |--------------------------------------------------------------------------
    | Update Work From Home Status
    |--------------------------------------------------------------------------
    */

    public function updateWorkFromHomeStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'wfh_id' => ['required', 'integer', 'exists:work_from_home,id'],
            'status' => ['required', 'in:approved,rejected'],
            'remark' => ['required', 'string', 'max:1000'],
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
        | Get WFH Request
        |--------------------------------------------------------------------------
        */

        $wfh = WorkFromHome::with('employee')
            ->find($request->wfh_id);

        if (!$wfh) {
            return response()->json([
                'success' => false,
                'message' => 'Work From Home request not found.',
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
                    'message' => 'You are not authorized to update Work From Home status.',
                ], 403);
            }

            $employee = $wfh->employee;

            if (!$employee || $employee->manager_id != $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not authorized to update this Work From Home request.',
                ], 403);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Update Status
        |--------------------------------------------------------------------------
        */

        $wfh->status = $request->status;
        $wfh->manager_remarks = $request->remark;
        $wfh->manager_action_at = now();
        $wfh->updated_by = $user->id;
        $wfh->save();

        /*
        |--------------------------------------------------------------------------
        | Reload Employee
        |--------------------------------------------------------------------------
        */

        $wfh->load('employee');

        $employee = $wfh->employee;

        /*
        |--------------------------------------------------------------------------
        | STORE + SEND APPROVED / REJECTED NOTIFICATION TO EMPLOYEE
        |--------------------------------------------------------------------------
        */

        $status = strtolower($request->status);

        $title = $status === 'approved'
            ? 'Work From Home Request Approved'
            : 'Work From Home Request Rejected';

        $description = $status === 'approved'
            ? 'Your Work From Home request for '
                . \Carbon\Carbon::parse($wfh->date)->format('d M Y')
                . ' has been approved.'
            : 'Your Work From Home request for '
                . \Carbon\Carbon::parse($wfh->date)->format('d M Y')
                . ' has been rejected. Remark: '
                . ($wfh->manager_remarks ?? '-');

        $this->sendWorkFromHomeNotification(
            $employee,
            $title,
            $description,
            $status,
            $wfh,
            $user->id
        );

        /*
        |--------------------------------------------------------------------------
        | Existing Tenant Attendance Notification Email
        |--------------------------------------------------------------------------
        */

        $employeeEmail = $employee?->email;

        $tenantConfig =
            session('tenant_config.system_config')
            ?? session('tenant_config')
            ?? [];

        $attendanceNotificationEmail =
            $tenantConfig['attendance_notification_email']
            ?? null;

        /*
        |--------------------------------------------------------------------------
        | Send Mail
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

                $subject = $status === 'approved'
                    ? 'Work From Home Request Approved'
                    : 'Work From Home Request Rejected';

                $mailable = new \App\Mail\AttendanceModuleMail(
                    $wfh,
                    'wfh',
                    $status
                );

                app(\App\Services\MailService::class)->send(
                    $toEmail,
                    $mailable,
                    $subject,
                    null,
                    $cc
                );

            } catch (\Throwable $mailEx) {

                Log::error(
                    'Work From Home API notification email failed.',
                    [
                        'wfh_id' => $wfh->id,
                        'employee_id' => $employee?->id,
                        'employee_email' => $employeeEmail,
                        'status' => $status ?? null,
                        'error' => $mailEx->getMessage(),
                        'file' => $mailEx->getFile(),
                        'line' => $mailEx->getLine(),
                    ]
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
            'message' => 'Work From Home status updated successfully.',
            'data' => $wfh,
        ], 200);
    }


    /*
    |--------------------------------------------------------------------------
    | Manager Work From Home Requests
    |--------------------------------------------------------------------------
    */

    public function getManagerWorkFromHomeRequests(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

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

        $status = $request->get('status', 'submitted');

        $perPage = $request->get('per_page', 10);

        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */

        if ($user->hasRole('admin')) {

            $wfhRequests = WorkFromHome::with('employee')
                ->where('status', $status)
                ->latest('id')
                ->paginate($perPage);

            $data = $wfhRequests->getCollection()->map(function ($wfh) {

                return [
                    'id' => $wfh->id,
                    'user_id' => $wfh->user_id,
                    'employee_name' => $wfh->employee?->name,
                    'date' => $wfh->date,
                    'type' => $wfh->type,
                    'reason' => $wfh->reason,
                    'status' => $wfh->status,
                    'manager_remarks' => $wfh->manager_remarks,
                    'manager_action_at' => $wfh->manager_action_at,
                    'created_by' => $wfh->created_by,
                    'updated_by' => $wfh->updated_by,
                    'created_at' => $wfh->created_at,
                    'updated_at' => $wfh->updated_at,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Work From Home requests fetched successfully.',
                'user_id' => $user->id,
                'role' => 'admin',
                'status' => $status,
                'data' => $data->values(),

                'pagination' => [
                    'current_page' => $wfhRequests->currentPage(),
                    'per_page' => $wfhRequests->perPage(),
                    'total' => $wfhRequests->total(),
                    'last_page' => $wfhRequests->lastPage(),
                    'from' => $wfhRequests->firstItem(),
                    'to' => $wfhRequests->lastItem(),
                    'has_more_pages' => $wfhRequests->hasMorePages(),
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

            $wfhRequests = WorkFromHome::with('employee')
                ->whereIn('user_id', $employeeIds)
                ->where('status', $status)
                ->latest('id')
                ->paginate($perPage);

            $data = $wfhRequests->getCollection()->map(function ($wfh) {

                return [
                    'id' => $wfh->id,
                    'user_id' => $wfh->user_id,
                    'employee_name' => $wfh->employee?->name,
                    'date' => $wfh->date,
                    'type' => $wfh->type,
                    'reason' => $wfh->reason,
                    'status' => $wfh->status,
                    'manager_remarks' => $wfh->manager_remarks,
                    'manager_action_at' => $wfh->manager_action_at,
                    'created_by' => $wfh->created_by,
                    'updated_by' => $wfh->updated_by,
                    'created_at' => $wfh->created_at,
                    'updated_at' => $wfh->updated_at,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Work From Home requests fetched successfully.',
                'user_id' => $user->id,
                'role' => 'manager',
                'employee_count' => $employeeIds->count(),
                'employee_ids' => $employeeIds,
                'status' => $status,
                'data' => $data->values(),

                'pagination' => [
                    'current_page' => $wfhRequests->currentPage(),
                    'per_page' => $wfhRequests->perPage(),
                    'total' => $wfhRequests->total(),
                    'last_page' => $wfhRequests->lastPage(),
                    'from' => $wfhRequests->firstItem(),
                    'to' => $wfhRequests->lastItem(),
                    'has_more_pages' => $wfhRequests->hasMorePages(),
                ],
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'You are not authorized to view Work From Home requests.',
        ], 403);
    }
}