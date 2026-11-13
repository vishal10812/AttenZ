<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WorkFromHome;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Models\Notification;
use App\Services\FirebaseService;

class WorkFromHomeController extends Controller
{ 
   private function saveWfhNotification(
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
            'type' => 'wfh',
            'category' => $category,
            'read' => 'no',
            'deleted' => 'no',
            'created_by' => $createdBy,
            'updated_by' => $updatedBy,
        ]);
    } catch (\Throwable $e) {
        Log::error('WFH database notification failed', [
            'created_by' => $createdBy,
            'category' => $category,
            'actor_id' => $updatedBy,
            'error' => $e->getMessage(),
        ]);
    }
}
    
    
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');

        $query = WorkFromHome::with('employee')->where('user_id', Auth::id());

        if ($status && $status !== 'all') {
            $statusLower = strtolower($status);

            if (
                $statusLower === 'pending' ||
                $statusLower === 'submitted'
            ) {
                $query->whereIn('status', [
                    'submitted',
                    'Pending',
                    'pending'
                ]);
            } else {
                $query->whereIn('status', [
                    $statusLower,
                    ucfirst($statusLower)
                ]);
            }
        }

        $requests = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view(
            'wfh.index',
            compact(
                'requests',
                'status'
            )
        );
    }

    public function create(Request $request)
    {
        $employees = User::orderBy('name')->get();

        return view(
            'wfh.create',
            compact('employees')
        );
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $employee = Auth::user();

        $request->validate([
            'date' => [
                'required',
                'date',
            ],

            'type' => [
                'required',
                'in:fullday,halfday- first,halfday- second',
            ],

            'reason' => [
                'required',
                'string',
                'max:500',
            ],
        ]);

        // Prevent duplicate WFH applications for the same employee and date.
        $duplicateExists = WorkFromHome::where('user_id', $employee->id)
            ->whereDate('date', $request->date)
            ->exists();

        if ($duplicateExists) {
            return back()
                ->withInput()
                ->withErrors([
                    'date' => 'You have already applied for Work From Home on this date.',
                ]);
        }

        try {

            $wfhRequest = WorkFromHome::create([
                'user_id' => $employee->id,
                'date' => $request->date,
                'type' => $request->type,
                'reason' => $request->reason,
                'status' => 'submitted',
                'created_by' => $employee->id,
                'updated_by' => $employee->id,
            ]);

            // Send notification email to empoyee
            $manager = $employee->manager;
            
          $this->saveWfhNotification(
    (int) $employee->id,
    'WFH Submitted',
    'Your Work From Home request has been submitted successfully.',
    'information',
    (int) $employee->id
);

//manager 

if ($manager) {
    $this->saveWfhNotification(
        (int) $employee->id,
        'New WFH Request',
        $employee->name . ' has submitted a new Work From Home request.',
        'action',
        (int) $employee->id
    );
}

            /*
            |--------------------------------------------------------------------------
            | Firebase Notification to Manager
            |--------------------------------------------------------------------------
            */

            if ($manager && !empty($manager->fcm_token)) {
                try {

                    app(FirebaseService::class)->sendToMany(
                        [$manager->fcm_token],
                        'New WFH Request',
                        $employee->name . ' has submitted a new Work From Home request.',
                        [
                            'type' => 'wfh',
                            'status' => 'submitted',
                            'wfh_id' => (string) $wfhRequest->id,
                        ]
                    );

                } catch (\Throwable $e) {

                    Log::error(
                        'WFH submission Firebase notification failed',
                        [
                            'wfh_id' => $wfhRequest->id,
                            'manager_id' => $manager->id,
                            'error' => $e->getMessage(),
                        ]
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

            if ($managerEmail || $attendanceNotificationEmail) {
                try {

                    $toEmail =
                        $managerEmail
                        ?: $attendanceNotificationEmail;

                    $cc = array_filter([
                        $employee->email,
                        $managerEmail
                            ? $attendanceNotificationEmail
                            : null
                    ]);

                    $html = view(
                        'emails.attendance_module_template',
                        [
                            'model' => $wfhRequest,
                            'type' => 'wfh',
                            'status' => 'submitted',

                            'tableData' => [
                                'Employee' =>
                                    $employee->name,

                                'Status' =>
                                    'Submitted',

                                'Date' =>
                                    $wfhRequest->date
                                        ? \Carbon\Carbon::parse(
                                            $wfhRequest->date
                                        )->format('d M Y')
                                        : '-',

                                'Shift Type' =>
                                    ucfirst(
                                        str_replace(
                                            '-',
                                            ' ',
                                            $wfhRequest->type
                                        )
                                    ),

                                'Reason' =>
                                    $wfhRequest->reason ?? '-',
                            ]
                        ]
                    )->render();

                    app(
                        \App\Services\MailService::class
                    )->send(
                        $toEmail,
                        new \App\Mail\AttendanceModuleMail(
                            $wfhRequest,
                            'wfh',
                            'submitted'
                        ),
                        'New WFH Application Submitted by '
                            . $employee->name,
                        $html,
                        $cc
                    );

                } catch (\Throwable $mailEx) {

                    Log::error(
                        'WFH notification email failed: '
                        . $mailEx->getMessage()
                    );
                }
            }

            return redirect()
                ->route('wfh.index')
                ->with(
                    'success',
                    'Work From Home request submitted successfully.'
                );

        } catch (\Exception $e) {

            Log::error(
                'WFH request failed: ' .
                    $e->getMessage()
            );

            return back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }

    public function edit($id)
    {
        $wfh = WorkFromHome::findOrFail($id);

        if ($wfh->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if (
            strtolower($wfh->status)
            !== 'rejected'
        ) {
            return redirect()
                ->route('wfh.index')
                ->with(
                    'error',
                    'Only rejected WFH requests can be edited.'
                );
        }

        return view(
            'wfh.edit',
            compact('wfh')
        );
    }

    public function update(Request $request, $id)
    {
        $wfh = WorkFromHome::findOrFail($id);

        if ($wfh->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if (
            strtolower($wfh->status)
            !== 'rejected'
        ) {
            return redirect()
                ->route('wfh.index')
                ->with(
                    'error',
                    'Only rejected WFH requests can be updated.'
                );
        }

        $request->validate([
            'date' =>
                'required|date',

            'type' =>
                'required|in:fullday,halfday- first,halfday- second',

            'reason' =>
                'required|string|max:500',
        ]);

        // Prevent duplicate WFH dates when resubmitting a rejected request.
        $duplicateExists = WorkFromHome::where('user_id', $wfh->user_id)
            ->whereDate('date', $request->date)
            ->where('id', '!=', $wfh->id)
            ->exists();

        if ($duplicateExists) {
            return back()
                ->withInput()
                ->withErrors([
                    'date' => 'You already have a Work From Home request for this date.',
                ]);
        }

        try {

            $wfh->update([
                'date' =>
                    $request->date,

                'type' =>
                    $request->type,

                'reason' =>
                    $request->reason,

                'status' =>
                    'submitted',

                'updated_by' =>
                    Auth::id(),
            ]);

            return redirect()
                ->route('wfh.index')
                ->with(
                    'success',
                    'Work From Home request updated and resubmitted successfully.'
                );

        } catch (\Exception $e) {

            Log::error(
                'WFH request update failed: '
                . $e->getMessage()
            );

            return back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }
    
    public function cancel($id)
{
    try {
        $wfh = WorkFromHome::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Only submitted WFH requests can be cancelled
        if (strtolower(trim($wfh->status)) !== 'submitted') {
            return redirect()->route('wfh.index')
                ->with('error', 'Only submitted WFH requests can be cancelled.');
        }

        $updated = WorkFromHome::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'submitted')
            ->update([
                'status' => 'cancelled',
                'updated_by' => Auth::id(),
            ]);

        if ($updated === 0) {
            return redirect()->route('wfh.index')
                ->with('error', 'WFH request could not be cancelled.');
        }

        return redirect()->route('wfh.index')
            ->with('success', 'WFH request cancelled successfully.');

    } catch (\Exception $e) {

        Log::error('WFH cancellation failed', [
            'request_id' => $id,
            'user_id' => Auth::id(),
            'error' => $e->getMessage(),
        ]);

        return redirect()->route('wfh.index')
            ->with('error', 'Cancellation failed: ' . $e->getMessage());
    }
}

    public function managerRequests(Request $request)
    {
        $user = Auth::user();

        if (
            !$user ||
            !$user->hasRole([
                'manager',
                'admin'
            ])
        ) {
            abort(403, 'Unauthorized action.');
        }

        $status =
            $request->get(
                'status',
                'submitted'
            );

        $query = WorkFromHome::with([
            'employee'
        ]);

        if (!$user->hasRole(['admin'])) {

            $query->whereHas(
                'employee',
                function ($employeeQuery) use ($user) {

                    $employeeQuery->where(
                        'manager_id',
                        $user->id
                    );
                }
            );
        }

        if (
            $status &&
            $status !== 'all'
        ) {

            $statusLower =
                strtolower($status);

            if (
                $statusLower === 'pending' ||
                $statusLower === 'submitted'
            ) {

                $query->whereIn(
                    'status',
                    [
                        'submitted',
                        'Pending',
                        'pending'
                    ]
                );

            } else {

                $query->whereIn(
                    'status',
                    [
                        $statusLower,
                        ucfirst($statusLower)
                    ]
                );
            }
        }

        $requests = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view(
            'wfh.requests',
            compact(
                'requests',
                'status'
            )
        );
    }

    public function managerProcess(
        Request $request,
        $id
    ) {
        $user = Auth::user();

        if (
            !$user ||
            !$user->hasRole([
                'manager',
                'admin'
            ])
        ) {
            abort(403, 'Unauthorized action.');
        }

        $wfh =
            WorkFromHome::findOrFail($id);

        if (!$user->hasRole(['admin'])) {

            $wfh->load('employee');

            if (
                $wfh->employee?->manager_id
                !== $user->id
            ) {
                abort(
                    403,
                    'Unauthorized action.'
                );
            }
        }

        $request->validate([
            'status' =>
                'required|in:approved,rejected',

            'manager_remarks' =>
                'required|string|max:500',
        ]);

        try {

            $wfh->update([
                'status' =>
                    $request->status,

                'manager_remarks' =>
                    $request->manager_remarks,

                'manager_action_at' =>
                    now(),

                'updated_by' =>
                    $user->id,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Firebase Notification to Employee
            |--------------------------------------------------------------------------
            */

            $employee =
                $wfh->employee;
                
                // save  notification 
                
               if ($employee) {
    $status = strtolower($request->status);

    if ($status === 'approved') {
        $title = 'WFH Approved';
        $description = 'Your Work From Home request has been approved.';
    } else {
        $title = 'WFH Rejected';
        $description = 'Your Work From Home request has been rejected.';
    }

    $this->saveWfhNotification(
        (int) $employee->id,
        $title,
        $description,
        'information',
        (int) $user->id
    );
}

            if (
                $employee &&
                !empty($employee->fcm_token)
            ) {

                try {

                    $status =
                        strtolower(
                            $request->status
                        );

                    if ($status === 'approved') {

                        $title =
                            'WFH Approved';

                        $body =
                            'Your Work From Home request has been approved.';

                    } else {

                        $title =
                            'WFH Rejected';

                        $body =
                            'Your Work From Home request has been rejected.';
                    }

                    app(FirebaseService::class)
                        ->sendToMany(
                            [$employee->fcm_token],
                            $title,
                            $body,
                            [
                                'type' =>
                                    'wfh',

                                'status' =>
                                    $status,

                                'wfh_id' =>
                                    (string) $wfh->id,
                            ]
                        );

                } catch (\Throwable $e) {

                    Log::error(
                        'WFH processing Firebase notification failed',
                        [
                            'wfh_id' =>
                                $wfh->id,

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

            // Send notification email to the employee
            $employee =
                $wfh->employee;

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
                            : null
                    ]);

                    $isApproved =
                        (
                            strtolower(
                                $request->status
                            ) === 'approved'
                        );

                    $status =
                        $isApproved
                            ? 'approved'
                            : 'rejected';

                    $subject =
                        $isApproved
                            ? 'WFH Request Approved'
                            : 'WFH Request Rejected';

                    $mailable =
                        new \App\Mail\AttendanceModuleMail(
                            $wfh,
                            'wfh',
                            $status
                        );

                    $html =
                        view(
                            'emails.attendance_module_template',
                            [
                                'model' =>
                                    $wfh,

                                'type' =>
                                    'wfh',

                                'status' =>
                                    $status,

                                'tableData' => [

                                    'Employee' =>
                                        $employee->name,

                                    'Status' =>
                                        ucfirst($status),

                                    'Date' =>
                                        $wfh->date
                                            ? \Carbon\Carbon::parse(
                                                $wfh->date
                                            )->format('d M Y')
                                            : '-',

                                    'Shift Type' =>
                                        ucfirst(
                                            str_replace(
                                                '-',
                                                ' ',
                                                $wfh->type
                                            )
                                        ),

                                    'Reason' =>
                                        $wfh->reason
                                        ?? '-',

                                    'Manager Remarks' =>
                                        $wfh->manager_remarks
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
                        'WFH manager processing notification email failed: '
                        . $mailEx->getMessage()
                    );
                }
            }

            $message =
                'Work From Home request '
                . $request->status
                . ' successfully.';

            return redirect()
                ->route(
                    'manager.wfh.requests'
                )
                ->with(
                    'success',
                    $message
                );

        } catch (\Exception $e) {

            Log::error(
                'WFH request manager process failed: '
                . $e->getMessage()
            );

            return back()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }
}