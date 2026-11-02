<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CompOff;
use App\Models\Notification;
use App\Services\FirebaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class CompOffApiController extends Controller
{
    /**
     * Save Comp-Off database notification.
     */
    private function saveCompOffNotification(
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
                'type' => 'compoff',
                'category' => $category,
                'read' => 'no',
                'deleted' => 'no',
                'created_by' => $createdBy,
                'updated_by' => $updatedBy,
            ]);
        } catch (\Throwable $e) {
            Log::error('Comp Off database notification failed', [
                'created_by' => $createdBy,
                'category' => $category,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Get Comp-Off Requests.
     */
    public function getCompOffRequests(Request $request)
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

        $query = CompOff::query()
            ->where('user_id', $request->employee_id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if (
            $request->filled('start_date') &&
            $request->filled('end_date')
        ) {
            $query->whereBetween('day_worked', [
                $request->start_date,
                $request->end_date
            ]);
        } elseif ($request->filled('start_date')) {
            $query->whereDate(
                'day_worked',
                '>=',
                $request->start_date
            );
        } elseif ($request->filled('end_date')) {
            $query->whereDate(
                'day_worked',
                '<=',
                $request->end_date
            );
        }

        $requests = $query
            ->latest('id')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Comp-Off requests fetched successfully.',
            'data'    => $requests,
        ], 200);
    }

    /**
     * Apply Comp-Off.
     */
    public function applyCompOff(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'employee_id' => [
                'required',
                'integer',
                'exists:users,id'
            ],
            'day_worked' => [
                'required',
                'date'
            ],
            'reason' => [
                'required',
                'string',
                'max:500'
            ],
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
        | Employee
        |--------------------------------------------------------------------------
        */

        $employee = User::find($request->employee_id);

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Employee not found.',
            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | Create Comp-Off
        |--------------------------------------------------------------------------
        */

        $compOff = CompOff::create([
            'user_id'    => $request->employee_id,
            'day_worked' => $request->day_worked,
            'reason'     => $request->reason,
            'status'     => 'submitted',
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Find Employee Manager
        |--------------------------------------------------------------------------
        */

        $manager = $employee->manager;

        /*
        |--------------------------------------------------------------------------
        | Employee Database Notification
        |--------------------------------------------------------------------------
        */

        $this->saveCompOffNotification(
            (int) $employee->id,
            'Comp Off Submitted',
            'Your Comp Off request has been submitted successfully.',
            'information',
            (int) $employee->id
        );

        /*
        |--------------------------------------------------------------------------
        | Manager Database Notification
        |--------------------------------------------------------------------------
        */

        if ($manager) {
            $this->saveCompOffNotification(
                (int) $employee->id,
                'New Comp Off Request',
                $employee->name . ' has submitted a new Comp Off request.',
                'action',
                (int) $employee->id
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Firebase Notification - Manager
        |--------------------------------------------------------------------------
        */

        if ($manager && !empty($manager->fcm_token)) {
            try {
                $firebaseResult = app(FirebaseService::class)
                    ->sendToMany(
                        [$manager->fcm_token],
                        'New Comp Off Request',
                        $employee->name . ' has submitted a new Comp Off request.',
                        [
                            'type' => 'compoff',
                            'status' => 'submitted',
                            'compoff_id' => (string) $compOff->id,
                        ]
                    );

                Log::info('COMPOFF SUBMIT FIREBASE RESULT', [
                    'compoff_id' => $compOff->id,
                    'manager_id' => $manager->id,
                    'success_count' =>
                        $firebaseResult['success_count'] ?? 0,
                    'failure_count' =>
                        $firebaseResult['failure_count'] ?? 0,
                    'failures' =>
                        $firebaseResult['failures'] ?? [],
                ]);

            } catch (\Throwable $e) {
                Log::error(
                    'Comp Off submission Firebase notification failed',
                    [
                        'compoff_id' => $compOff->id,
                        'manager_id' => $manager->id,
                        'error' => $e->getMessage(),
                    ]
                );
            }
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
        | Send Mail To Manager
        |--------------------------------------------------------------------------
        */

        if ($managerEmail || $attendanceNotificationEmail) {
            try {
                $toEmail =
                    $managerEmail
                    ?: $attendanceNotificationEmail;

                $cc = array_filter([
                    $employee->email,
                    $managerEmail
                        ? $attendanceNotificationEmail
                        : null,
                ]);

                $html = view(
                    'emails.attendance_module_template',
                    [
                        'model' => $compOff,
                        'type' => 'comp_off',
                        'status' => 'submitted',
                        'tableData' => [
                            'Employee' =>
                                $employee->name,

                            'Status' =>
                                'Submitted',

                            'Day Worked' =>
                                $compOff->day_worked
                                    ? \Carbon\Carbon::parse(
                                        $compOff->day_worked
                                    )->format('d M Y')
                                    : '-',

                            'Reason' =>
                                $compOff->reason ?? '-',
                        ]
                    ]
                )->render();

                app(\App\Services\MailService::class)->send(
                    $toEmail,
                    new \App\Mail\AttendanceModuleMail(
                        $compOff,
                        'comp_off',
                        'submitted'
                    ),
                    'New Comp-Off Application Submitted by '
                        . $employee->name,
                    $html,
                    $cc
                );

            } catch (\Throwable $mailEx) {
                Log::error(
                    'Comp-Off API notification email failed: '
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
            'message' => 'Comp-Off request submitted successfully.',
            'data' => $compOff,
        ], 201);
    }

    /**
     * Approve / Reject Comp-Off.
     */
    public function updateCompOffStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'comp_off_id' => [
                'required',
                'integer',
                'exists:comp_off,id'
            ],
            'status' => [
                'required',
                'in:approved,rejected'
            ],
            'remark' => [
                'required',
                'string',
                'max:1000'
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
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
        | Get Comp-Off With Employee
        |--------------------------------------------------------------------------
        */

        $compOff = CompOff::with('employee')
            ->find($request->comp_off_id);

        if (!$compOff) {
            return response()->json([
                'success' => false,
                'message' => 'Comp-Off request not found.',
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
                    'message' =>
                        'You are not authorized to update Comp-Off status.',
                ], 403);
            }

            $employee = $compOff->employee;

            if (
                !$employee ||
                $employee->manager_id != $user->id
            ) {
                return response()->json([
                    'success' => false,
                    'message' =>
                        'You are not authorized to update this Comp-Off request.',
                ], 403);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Update Comp-Off Status
        |--------------------------------------------------------------------------
        */

        $compOff->update([
            'status' =>
                $request->status,

            'manager_remarks' =>
                $request->remark,

            'manager_action_at' =>
                now(),

            'updated_by' =>
                $user->id,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Reload Employee
        |--------------------------------------------------------------------------
        */

        $compOff->load('employee');

        $employee = $compOff->employee;

        /*
        |--------------------------------------------------------------------------
        | Employee Database Notification
        |--------------------------------------------------------------------------
        */

        if ($employee) {

            $status = strtolower(
                $request->status
            );

            if ($status === 'approved') {

                $title =
                    'Comp Off Approved';

                $description =
                    'Your Comp Off request has been approved.';

            } else {

                $title =
                    'Comp Off Rejected';

                $description =
                    'Your Comp Off request has been rejected.';
            }

            $this->saveCompOffNotification(
                (int) $employee->id,
                $title,
                $description,
                'information',
                (int) $user->id
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Firebase Notification - Employee
        |--------------------------------------------------------------------------
        */

        if (
            $employee &&
            !empty($employee->fcm_token)
        ) {
            try {

                $status =
                    strtolower($request->status);

                if ($status === 'approved') {

                    $title =
                        'Comp Off Approved';

                    $body =
                        'Your Comp Off request has been approved.';

                } else {

                    $title =
                        'Comp Off Rejected';

                    $body =
                        'Your Comp Off request has been rejected.';
                }

                $firebaseResult = app(FirebaseService::class)
                    ->sendToMany(
                        [$employee->fcm_token],
                        $title,
                        $body,
                        [
                            'type' =>
                                'compoff',

                            'status' =>
                                $status,

                            'compoff_id' =>
                                (string) $compOff->id,
                        ]
                    );

                Log::info('COMPOFF PROCESS FIREBASE RESULT', [
                    'compoff_id' =>
                        $compOff->id,

                    'employee_id' =>
                        $employee->id,

                    'status' =>
                        $status,

                    'success_count' =>
                        $firebaseResult['success_count'] ?? 0,

                    'failure_count' =>
                        $firebaseResult['failure_count'] ?? 0,

                    'failures' =>
                        $firebaseResult['failures'] ?? [],
                ]);

            } catch (\Throwable $e) {

                Log::error(
                    'Comp Off processing Firebase notification failed',
                    [
                        'compoff_id' =>
                            $compOff->id,

                        'employee_id' =>
                            $employee->id,

                        'status' =>
                            $request->status,

                        'error' =>
                            $e->getMessage(),
                    ]
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Tenant Attendance Notification Email
        |--------------------------------------------------------------------------
        */

        $employeeEmail =
            $employee?->email;

        $tenantConfig =
            session('tenant_config.system_config')
            ?? session('tenant_config')
            ?? [];

        $attendanceNotificationEmail =
            $tenantConfig[
                'attendance_notification_email'
            ]
            ?? null;

        /*
        |--------------------------------------------------------------------------
        | Send Mail To Employee
        |--------------------------------------------------------------------------
        */

        if (
            $employeeEmail ||
            $attendanceNotificationEmail
        ) {

            try {

                $toEmail =
                    $employeeEmail
                    ?: $attendanceNotificationEmail;

                $cc = array_filter([
                    $user->email,

                    $employeeEmail
                        ? $attendanceNotificationEmail
                        : null,
                ]);

                $isApproved =
                    strtolower(
                        $request->status
                    ) === 'approved';

                $status =
                    $isApproved
                        ? 'approved'
                        : 'rejected';

                $subject =
                    $isApproved
                        ? 'Comp-Off Request Approved'
                        : 'Comp-Off Request Rejected';

                $mailable =
                    new \App\Mail\AttendanceModuleMail(
                        $compOff,
                        'comp_off',
                        $status
                    );

                $html =
                    view(
                        'emails.attendance_module_template',
                        [
                            'model' =>
                                $compOff,

                            'type' =>
                                'comp_off',

                            'status' =>
                                $status,

                            'tableData' => [

                                'Employee' =>
                                    $employee?->name ?? '-',

                                'Status' =>
                                    ucfirst($status),

                                'Day Worked' =>
                                    $compOff->day_worked
                                        ? \Carbon\Carbon::parse(
                                            $compOff->day_worked
                                        )->format('d M Y')
                                        : '-',

                                'Reason' =>
                                    $compOff->reason ?? '-',

                                'Manager Remarks' =>
                                    $compOff->manager_remarks
                                    ?? '-',
                            ]
                        ]
                    )->render();

                app(
                    \App\Services\MailService::class
                )->send(
                    $toEmail,
                    $mailable,
                    $subject,
                    $html,
                    $cc
                );

            } catch (\Throwable $mailEx) {

                Log::error(
                    'Comp-Off API manager processing notification email failed: '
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
            'message' =>
                'Comp-Off status updated successfully.',
            'data' =>
                $compOff,
        ], 200);
    }

    /**
     * Get Manager Comp-Off Requests.
     */
    public function getManagerCompOffRequests(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'status' => [
                'nullable',
                'in:submitted,approved,rejected'
            ],
            'page' => [
                'nullable',
                'integer',
                'min:1'
            ],
            'per_page' => [
                'nullable',
                'integer',
                'min:1',
                'max:100'
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $status =
            $request->get(
                'status',
                'submitted'
            );

        $perPage =
            $request->get(
                'per_page',
                10
            );

        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */

        if ($user->hasRole('admin')) {

            $compOffRequests =
                CompOff::with('employee')
                    ->where('status', $status)
                    ->latest('id')
                    ->paginate($perPage);

            $data =
                $compOffRequests
                    ->getCollection()
                    ->map(function ($compOff) {

                        return [
                            'id' =>
                                $compOff->id,

                            'user_id' =>
                                $compOff->user_id,

                            'employee_name' =>
                                $compOff->employee?->name,

                            'day_worked' =>
                                $compOff->day_worked,

                            'reason' =>
                                $compOff->reason,

                            'status' =>
                                $compOff->status,

                            'manager_remarks' =>
                                $compOff->manager_remarks,

                            'manager_action_at' =>
                                $compOff->manager_action_at,

                            'created_by' =>
                                $compOff->created_by,

                            'updated_by' =>
                                $compOff->updated_by,

                            'created_at' =>
                                $compOff->created_at,

                            'updated_at' =>
                                $compOff->updated_at,
                        ];
                    });

            return response()->json([
                'success' => true,
                'message' =>
                    'Comp-Off requests fetched successfully.',
                'user_id' =>
                    $user->id,
                'role' =>
                    'admin',
                'status' =>
                    $status,
                'data' =>
                    $data->values(),

                'pagination' => [
                    'current_page' =>
                        $compOffRequests->currentPage(),

                    'per_page' =>
                        $compOffRequests->perPage(),

                    'total' =>
                        $compOffRequests->total(),

                    'last_page' =>
                        $compOffRequests->lastPage(),

                    'from' =>
                        $compOffRequests->firstItem(),

                    'to' =>
                        $compOffRequests->lastItem(),

                    'has_more_pages' =>
                        $compOffRequests->hasMorePages(),
                ],
            ], 200);
        }

        /*
        |--------------------------------------------------------------------------
        | MANAGER
        |--------------------------------------------------------------------------
        */

        if ($user->hasRole('manager')) {

            $employeeIds =
                User::where(
                    'manager_id',
                    $user->id
                )->pluck('id');

            $compOffRequests =
                CompOff::with('employee')
                    ->whereIn(
                        'user_id',
                        $employeeIds
                    )
                    ->where(
                        'status',
                        $status
                    )
                    ->latest('id')
                    ->paginate($perPage);

            $data =
                $compOffRequests
                    ->getCollection()
                    ->map(function ($compOff) {

                        return [
                            'id' =>
                                $compOff->id,

                            'user_id' =>
                                $compOff->user_id,

                            'employee_name' =>
                                $compOff->employee?->name,

                            'day_worked' =>
                                $compOff->day_worked,

                            'reason' =>
                                $compOff->reason,

                            'status' =>
                                $compOff->status,

                            'manager_remarks' =>
                                $compOff->manager_remarks,

                            'manager_action_at' =>
                                $compOff->manager_action_at,

                            'created_by' =>
                                $compOff->created_by,

                            'updated_by' =>
                                $compOff->updated_by,

                            'created_at' =>
                                $compOff->created_at,

                            'updated_at' =>
                                $compOff->updated_at,
                        ];
                    });

            return response()->json([
                'success' => true,
                'message' =>
                    'Comp-Off requests fetched successfully.',
                'user_id' =>
                    $user->id,
                'role' =>
                    'manager',
                'employee_count' =>
                    $employeeIds->count(),
                'employee_ids' =>
                    $employeeIds,
                'status' =>
                    $status,
                'data' =>
                    $data->values(),

                'pagination' => [
                    'current_page' =>
                        $compOffRequests->currentPage(),

                    'per_page' =>
                        $compOffRequests->perPage(),

                    'total' =>
                        $compOffRequests->total(),

                    'last_page' =>
                        $compOffRequests->lastPage(),

                    'from' =>
                        $compOffRequests->firstItem(),

                    'to' =>
                        $compOffRequests->lastItem(),

                    'has_more_pages' =>
                        $compOffRequests->hasMorePages(),
                ],
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' =>
                'You are not authorized to view Comp-Off requests.',
        ], 403);
    }
}