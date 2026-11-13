<?php

namespace App\Http\Controllers;

use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\LeaveTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\Log;

class LeaveRequestController extends Controller
{
    
    private function saveLeaveNotification(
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
            'type' => 'leave',
            'category' => $category,
            'read' => 'no',
            'deleted' => 'no',
            'created_by' => $createdBy,
            'updated_by' => $updatedBy,
        ]);
    } catch (\Throwable $e) {
        Log::error('Leave database notification failed', [
            'created_by' => $createdBy,
            'category' => $category,
            'error' => $e->getMessage(),
        ]);
    }
}
    
    
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $this->initializeBalancesForUser($user->id);

        $query = LeaveRequest::with([
            'leaveType',
            'employee',
        ]);

        if (!$user->hasRole(['admin', 'hr'])) {
            $query->where('created_by', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $leaveRequests = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $leaveBalances = LeaveBalance::whereHas(
            'leaveType',
            function ($q) {
                $q->where('require_balance', 1)
                    ->where('status', 'active');
            }
        )
            ->with('leaveType')
            ->where('user_id', $user->id)
            ->get();

        $leaveTransactions = LeaveTransaction::with([
            'leaveType',
            'creator',
        ])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view(
            'leave_requests.index',
            compact(
                'leaveRequests',
                'leaveBalances',
                'leaveTransactions'
            )
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $currentUser = Auth::user();

        $isHrOrAdmin = $currentUser->hasAnyRole([
            'admin',
            'hr',
        ]);

        $userId = $currentUser->id;

        if ($isHrOrAdmin) {

            if ($request->filled('user_id')) {
                $userId = intval($request->user_id);
            } elseif (old('user_id')) {
                $userId = intval(old('user_id'));
            }
        }

        $this->initializeBalancesForUser($userId);

        $leaveTypes = LeaveType::where(
            'status',
            'active'
        )
            ->leftJoin(
                'leave_balances',
                function ($join) use ($userId) {

                    $join->on(
                        'leave_types.id',
                        '=',
                        'leave_balances.leave_type_id'
                    )
                        ->where(
                            'leave_balances.user_id',
                            '=',
                            $userId
                        );
                }
            )
            ->select(
                'leave_types.*',
                'leave_balances.balance'
            )
            ->orderBy('leave_name')
            ->get();

        foreach ($leaveTypes as $type) {
            $type->balance = (float) (
                $type->balance ?? 0
            );
        }

        $users = [];

        if ($isHrOrAdmin) {
            $users = User::orderBy('name')->get();
        }

        return view(
            'leave_requests.create',
            compact(
                'leaveTypes',
                'users',
                'userId'
            )
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $currentUser = Auth::user();

        $isHrOrAdmin = $currentUser->hasRole([
            'admin',
            'hr',
        ]);

        $rules = [
            'leave_type_id' => 'required|exists:leave_types,id',
            'duration' => 'required|in:Full Day,First Half,Second Half',
            'start_date' => 'required|date',
            'end_date' => 'required_if:duration,Full Day|nullable|date|after_or_equal:start_date',
            'remarks' => 'nullable|string|max:1000',
        ];

        if ($isHrOrAdmin) {
            $rules['user_id'] =
                'required|exists:users,id';
        }

        $validated = $request->validate($rules);

        $userId = $isHrOrAdmin
            ? intval($validated['user_id'])
            : $currentUser->id;

        $this->initializeBalancesForUser($userId);

        /*
        |--------------------------------------------------------------------------
        | Calculate requested duration
        |--------------------------------------------------------------------------
        */

        $durationDays = 0.5;

        $startDate = \Carbon\Carbon::parse(
            $validated['start_date']
        );

        if ($validated['duration'] === 'Full Day') {

            $endDate = \Carbon\Carbon::parse(
                $validated['end_date']
            );

            $durationDays =
                $startDate->diffInDays($endDate) + 1;

        } else {

            $endDate = $startDate;
        }

        /*
        |--------------------------------------------------------------------------
        | Fetch leave type
        |--------------------------------------------------------------------------
        */

        $leaveType = LeaveType::findOrFail(
            $validated['leave_type_id']
        );

        $paidDays = 0;
        $lwpDays = 0;

        /*
        |--------------------------------------------------------------------------
        | Leave Balance
        |--------------------------------------------------------------------------
        */

        if (
            $leaveType->require_balance
            &&
            $leaveType->paid
        ) {

            $balanceRecord = LeaveBalance::where(
                'leave_type_id',
                $validated['leave_type_id']
            )
                ->where(
                    'user_id',
                    $userId
                )
                ->first();

            $availableBalance = $balanceRecord
                ? (float) $balanceRecord->balance
                : 0.00;

            if ($availableBalance >= $durationDays) {

                $paidDays = $durationDays;

                $previousBalance =
                    $availableBalance;

                $newBalance =
                    $availableBalance - $durationDays;

                if ($balanceRecord) {

                    $balanceRecord->balance =
                        $newBalance;

                    $balanceRecord->save();

                } else {

                    $balanceRecord = LeaveBalance::create([
                        'leave_type_id' =>
                            $validated['leave_type_id'],

                        'user_id' =>
                            $userId,

                        'balance' =>
                            $newBalance,

                        'created_by' =>
                            $currentUser->id,

                        'updated_by' =>
                            $currentUser->id,
                    ]);
                }

                LeaveTransaction::create([
                    'user_id' =>
                        $userId,

                    'leave_type_id' =>
                        $validated['leave_type_id'],

                    'transaction_type' =>
                        'debit',

                    'amount' =>
                        $durationDays,

                    'previous_balance' =>
                        $previousBalance,

                    'current_balance' =>
                        $newBalance,

                    'remarks' =>
                        'Leave Application Submitted (Pending Approval)',

                    'created_by' =>
                        $currentUser->id,
                ]);

            } else {

                $paidDays = $availableBalance;

                $lwpDays =
                    $durationDays - $availableBalance;

                $previousBalance =
                    $availableBalance;

                $newBalance = 0.00;

                if ($balanceRecord) {

                    $balanceRecord->balance =
                        0.00;

                    $balanceRecord->save();
                }

                LeaveTransaction::create([
                    'user_id' =>
                        $userId,

                    'leave_type_id' =>
                        $validated['leave_type_id'],

                    'transaction_type' =>
                        'debit',

                    'amount' =>
                        $paidDays,

                    'previous_balance' =>
                        $previousBalance,

                    'current_balance' =>
                        $newBalance,

                    'remarks' =>
                        'Leave Application Submitted (Partial LWP)',

                    'created_by' =>
                        $currentUser->id,
                ]);
            }

        } else {

            if ($leaveType->paid) {
                $paidDays = $durationDays;
            } else {
                $lwpDays = $durationDays;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Create Leave Request
        |--------------------------------------------------------------------------
        */

        $leaveRequest = LeaveRequest::create([
            'leave_type_id' =>
                $validated['leave_type_id'],

            'duration' =>
                $validated['duration'],

            'start_date' =>
                $validated['start_date'],

            'end_date' =>
                $validated['duration'] === 'Full Day'
                    ? $validated['end_date']
                    : $validated['start_date'],

            'leave_days' =>
                $durationDays,

            'paid_days' =>
                $paidDays,

            'lwp_days' =>
                $lwpDays,

            'remarks' =>
                $validated['remarks'] ?? null,

            'status' =>
                'submitted',

            'created_by' =>
                $userId,

            'updated_by' =>
                $currentUser->id,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Employee + Manager
        |--------------------------------------------------------------------------
        */

        $targetUser = User::findOrFail($userId);

        $manager = $targetUser->manager;

        $managerEmail = $manager?->email;
        
        /*
|--------------------------------------------------------------------------
| DATABASE NOTIFICATION - EMPLOYEE
|--------------------------------------------------------------------------
*/

$this->saveLeaveNotification(
    (int) $targetUser->id,
    'Leave Submitted',
    'Your leave request has been submitted successfully.',
    'information',
    (int) $targetUser->id
);

/*
|--------------------------------------------------------------------------
| DATABASE NOTIFICATION - MANAGER
|--------------------------------------------------------------------------
*/

if ($manager) {
    $this->saveLeaveNotification(
        (int) $targetUser->id,
        'New Leave Request',
        $targetUser->name . ' has submitted a new leave request.',
        'action',
        (int) $targetUser->id
    );
}

        /*
        |--------------------------------------------------------------------------
        | FIREBASE - SUBMITTED
        | Employee submits leave -> Manager gets notification
        |--------------------------------------------------------------------------
        */

        if (!$manager) {

            Log::warning(
                'Leave submission Firebase notification skipped: Manager not found',
                [
                    'leave_request_id' =>
                        $leaveRequest->id,

                    'employee_id' =>
                        $targetUser->id,

                    'manager_id' =>
                        $targetUser->manager_id,
                ]
            );

        } elseif (empty($manager->fcm_token)) {

            Log::warning(
                'Leave submission Firebase notification skipped: Manager FCM token is empty',
                [
                    'leave_request_id' =>
                        $leaveRequest->id,

                    'employee_id' =>
                        $targetUser->id,

                    'manager_id' =>
                        $manager->id,
                ]
            );

        } else {

            try {

                app(FirebaseService::class)->sendToMany(
                    [$manager->fcm_token],

                    'New Leave Request',

                    $targetUser->name
                        . ' has submitted a new leave request.',

                    [
                        'type' =>
                            'leave',

                        'status' =>
                            'submitted',

                        'leave_request_id' =>
                            (string) $leaveRequest->id,
                    ]
                );

                Log::info(
                    'Leave submission Firebase notification sent successfully',
                    [
                        'leave_request_id' =>
                            $leaveRequest->id,

                        'employee_id' =>
                            $targetUser->id,

                        'manager_id' =>
                            $manager->id,
                    ]
                );

            } catch (\Throwable $e) {

                Log::error(
                    'Leave submission Firebase notification failed',
                    [
                        'leave_request_id' =>
                            $leaveRequest->id,

                        'employee_id' =>
                            $targetUser->id,

                        'manager_id' =>
                            $manager->id,

                        'error' =>
                            $e->getMessage(),
                    ]
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Tenant Config
        |--------------------------------------------------------------------------
        */

        $tenantConfig =
            session('tenant_config.system_config')
            ?? session('tenant_config')
            ?? [];

        $attendanceNotificationEmail =
            $tenantConfig[
                'attendance_notification_email'
            ] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Manager Email Fallback
        |--------------------------------------------------------------------------
        */

        if (empty($managerEmail)) {

            $managerEmail =
                $tenantConfig[
                    'attendance_notification_email'
                ]
                ?? $tenantConfig['hr_email']
                ?? User::whereJsonContains(
                    'roles',
                    'admin'
                )->first()?->email;
        }

        /*
        |--------------------------------------------------------------------------
        | Submission Email
        |--------------------------------------------------------------------------
        */

        if (
            $managerEmail
            ||
            $attendanceNotificationEmail
        ) {

            try {

                $toEmail =
                    $managerEmail
                    ?: $attendanceNotificationEmail;

                $cc = array_filter([
                    $targetUser->email,

                    $managerEmail
                        ? $attendanceNotificationEmail
                        : null,
                ]);

                $isUnpaid =
                    (
                        $leaveRequest->leaveType
                        &&
                        $leaveRequest
                            ->leaveType
                            ->paid == 0
                    );

                if ($isUnpaid) {

                    $cc = array_filter(
                        array_merge(
                            $cc,
                            [
                                $tenantConfig[
                                    'hr_email'
                                ] ?? null,

                                $tenantConfig[
                                    'accounts_email'
                                ] ?? null,
                            ]
                        )
                    );
                }

                $html = view(
                    'emails.attendance_module_template',
                    [
                        'model' =>
                            $leaveRequest,

                        'type' =>
                            'leave',

                        'status' =>
                            'submitted',

                        'tableData' => [

                            'Employee' =>
                                $targetUser->name,

                            'Status' =>
                                'Submitted',

                            'Dates' =>
                                "{$leaveRequest->start_date->format('d M Y')} to {$leaveRequest->end_date->format('d M Y')}",

                            'Duration' =>
                                ucfirst(
                                    $leaveRequest->duration
                                ),

                            'Leave Type' =>
                                $leaveRequest
                                    ->leaveType
                                    ->leave_name
                                ?? 'None',

                            'Remarks' =>
                                $leaveRequest
                                    ->remarks
                                ?? '-',
                        ],
                    ]
                )->render();

                app(
                    \App\Services\MailService::class
                )->send(
                    $toEmail,

                    new \App\Mail\AttendanceModuleMail(
                        $leaveRequest,
                        'leave',
                        'submitted'
                    ),

                    'New Leave Application Submitted by '
                    . $targetUser->name,

                    $html,

                    $cc
                );

            } catch (\Throwable $e) {

                return back()->with(
                    'error',
                    $e->getMessage()
                );
            }
        }

        return redirect()
            ->route('leave-requests.index')
            ->with(
                'success',
                'Leave applied successfully.'
            );
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $leaveRequest = LeaveRequest::with(
            'leaveType'
        )->findOrFail($id);

        if (
            !Auth::user()->hasAnyRole([
                'admin',
                'hr',
                'manager',
            ])
            &&
            $leaveRequest->created_by != Auth::id()
        ) {
            abort(403);
        }

        return view(
            'leave_requests.show',
            compact('leaveRequest')
        );
    }

    /**
     * Show the form for editing.
     */
    public function edit(string $id)
    {
        $leaveRequest =
            LeaveRequest::findOrFail($id);

        if (
            !Auth::user()->hasAnyRole([
                'admin',
                'hr',
                'manager',
            ])
            &&
            $leaveRequest->created_by != Auth::id()
        ) {
            abort(403);
        }

        $userId = Auth::id();

        $this->initializeBalancesForUser($userId);

        $leaveTypes = LeaveType::where(
            'status',
            'active'
        )
            ->leftJoin(
                'leave_balances',
                function ($join) use ($userId) {

                    $join->on(
                        'leave_types.id',
                        '=',
                        'leave_balances.leave_type_id'
                    )
                        ->where(
                            'leave_balances.user_id',
                            '=',
                            $userId
                        );
                }
            )
            ->select(
                'leave_types.*',
                'leave_balances.balance'
            )
            ->orderBy('leave_name')
            ->get();

        foreach ($leaveTypes as $type) {

            $type->balance =
                (float) (
                    $type->balance ?? 0
                );
        }

        return view(
            'leave_requests.edit',
            compact(
                'leaveRequest',
                'leaveTypes'
            )
        );
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, $id)
    {
        $leaveRequest =
            LeaveRequest::findOrFail($id);

        if (
            !Auth::user()->hasAnyRole([
                'admin',
                'hr',
                'manager',
            ])
            &&
            $leaveRequest->created_by != Auth::id()
        ) {
            abort(403);
        }

        if (
            strtolower(
                $leaveRequest->status
            ) !== 'submitted'
        ) {

            return redirect()
                ->route('leave-requests.index')
                ->with(
                    'error',
                    'Only submitted leave requests can be updated.'
                );
        }

        $validated = $request->validate([
            'leave_type_id' =>
                'required|exists:leave_types,id',

            'duration' =>
                'required|in:Full Day,First Half,Second Half',

            'start_date' =>
                'required|date',

            'end_date' =>
                'required_if:duration,Full Day|nullable|date|after_or_equal:start_date',

            'remarks' =>
                'nullable|string|max:1000',
        ]);

        $userId =
            $leaveRequest->created_by;

        $this->initializeBalancesForUser(
            $userId
        );

        $oldPaidDays =
            (float) (
                $leaveRequest->paid_days ?? 0
            );

        if ($oldPaidDays > 0) {

            $oldBalanceRecord =
                LeaveBalance::where(
                    'leave_type_id',
                    $leaveRequest->leave_type_id
                )
                    ->where(
                        'user_id',
                        $userId
                    )
                    ->first();

            if ($oldBalanceRecord) {

                $oldBalanceRecord->balance +=
                    $oldPaidDays;

                $oldBalanceRecord->save();
            }
        }

        $durationDays = 0.5;

        $startDate =
            \Carbon\Carbon::parse(
                $validated['start_date']
            );

        if (
            $validated['duration']
            === 'Full Day'
        ) {

            $endDate =
                \Carbon\Carbon::parse(
                    $validated['end_date']
                );

            $durationDays =
                $startDate->diffInDays(
                    $endDate
                ) + 1;

        } else {

            $endDate = $startDate;
        }

        $leaveType =
            LeaveType::findOrFail(
                $validated['leave_type_id']
            );

        $paidDays = 0;
        $lwpDays = 0;

        if (
            $leaveType->require_balance
            &&
            $leaveType->paid
        ) {

            $balanceRecord =
                LeaveBalance::where(
                    'leave_type_id',
                    $validated['leave_type_id']
                )
                    ->where(
                        'user_id',
                        $userId
                    )
                    ->first();

            $availableBalance =
                $balanceRecord
                ? (float) $balanceRecord->balance
                : 0.00;

            if (
                $availableBalance
                >= $durationDays
            ) {

                $paidDays =
                    $durationDays;

                $previousBalance =
                    $availableBalance;

                $newBalance =
                    $availableBalance
                    - $durationDays;

                if ($balanceRecord) {

                    $balanceRecord->balance =
                        $newBalance;

                    $balanceRecord->save();

                } else {

                    $balanceRecord =
                        LeaveBalance::create([
                            'leave_type_id' =>
                                $validated[
                                    'leave_type_id'
                                ],

                            'user_id' =>
                                $userId,

                            'balance' =>
                                $newBalance,

                            'created_by' =>
                                Auth::id(),

                            'updated_by' =>
                                Auth::id(),
                        ]);
                }

                LeaveTransaction::create([
                    'user_id' =>
                        $userId,

                    'leave_type_id' =>
                        $validated[
                            'leave_type_id'
                        ],

                    'transaction_type' =>
                        'debit',

                    'amount' =>
                        $durationDays,

                    'previous_balance' =>
                        $previousBalance,

                    'current_balance' =>
                        $newBalance,

                    'remarks' =>
                        'Leave Application Updated (ID: '
                        . $leaveRequest->id
                        . ')',

                    'created_by' =>
                        Auth::id(),
                ]);

            } else {

                $paidDays =
                    $availableBalance;

                $lwpDays =
                    $durationDays
                    - $availableBalance;

                $previousBalance =
                    $availableBalance;

                $newBalance = 0.00;

                if ($balanceRecord) {

                    $balanceRecord->balance =
                        0.00;

                    $balanceRecord->save();
                }

                LeaveTransaction::create([
                    'user_id' =>
                        $userId,

                    'leave_type_id' =>
                        $validated[
                            'leave_type_id'
                        ],

                    'transaction_type' =>
                        'debit',

                    'amount' =>
                        $paidDays,

                    'previous_balance' =>
                        $previousBalance,

                    'current_balance' =>
                        $newBalance,

                    'remarks' =>
                        'Leave Application Updated '
                        . '(Partial LWP, ID: '
                        . $leaveRequest->id
                        . ')',

                    'created_by' =>
                        Auth::id(),
                ]);
            }

        } else {

            if ($leaveType->paid) {
                $paidDays =
                    $durationDays;
            } else {
                $lwpDays =
                    $durationDays;
            }
        }

        $leaveRequest->update([
            'leave_type_id' =>
                $validated['leave_type_id'],

            'duration' =>
                $validated['duration'],

            'start_date' =>
                $validated['start_date'],

            'end_date' =>
                $validated['duration'] === 'Full Day'
                    ? $validated['end_date']
                    : $validated['start_date'],

            'leave_days' =>
                $durationDays,

            'paid_days' =>
                $paidDays,

            'lwp_days' =>
                $lwpDays,

            'remarks' =>
                $validated['remarks'] ?? null,

            'updated_by' =>
                Auth::id(),
        ]);

        return redirect()
            ->route('leave-requests.index')
            ->with(
                'success',
                'Leave updated successfully.'
            );
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(string $id)
    {
        $leaveRequest =
            LeaveRequest::findOrFail($id);

        if (
            !Auth::user()->hasAnyRole([
                'admin',
                'hr',
            ])
            &&
            $leaveRequest->created_by != Auth::id()
        ) {
            abort(403);
        }

        if (
            strtolower(
                $leaveRequest->status
            ) === 'submitted'
        ) {

            $daysToRestore =
                (float) (
                    $leaveRequest->paid_days ?? 0
                );

            if (
                $daysToRestore > 0
                &&
                (
                    $leaveRequest
                        ->leaveType
                        ?->require_balance
                    ?? 1
                )
            ) {

                $balanceRecord =
                    LeaveBalance::where(
                        'leave_type_id',
                        $leaveRequest->leave_type_id
                    )
                        ->where(
                            'user_id',
                            $leaveRequest->created_by
                        )
                        ->first();

                if ($balanceRecord) {

                    $previousBalance =
                        (float) $balanceRecord->balance;

                    $newBalance =
                        $previousBalance
                        + $daysToRestore;

                    $balanceRecord->balance =
                        $newBalance;

                    $balanceRecord->save();

                    LeaveTransaction::create([
                        'user_id' =>
                            $leaveRequest->created_by,

                        'leave_type_id' =>
                            $leaveRequest->leave_type_id,

                        'transaction_type' =>
                            'credit',

                        'amount' =>
                            $daysToRestore,

                        'previous_balance' =>
                            $previousBalance,

                        'current_balance' =>
                            $newBalance,

                        'remarks' =>
                            'Leave Request Deleted (ID: '
                            . $leaveRequest->id
                            . ') - Balance Restored',

                        'created_by' =>
                            Auth::id(),
                    ]);
                }
            }
        }

        $leaveRequest->delete();

        return redirect()
            ->route('leave-requests.index')
            ->with(
                'success',
                'Leave request deleted successfully.'
            );
    }

    /**
     * Cancel leave request.
     */
//     public function cancel(string $id)
//     {
//         $leaveRequest =
//             LeaveRequest::findOrFail($id);

//         // if (
//         //     $leaveRequest->created_by != Auth::id()
//         //     ||
//         //     !in_array(
//         //         strtolower(
//         //             $leaveRequest->status
//         //         ),
//         //         [
//         //             'submitted',
//         //             'rejected',
//         //         ]
//         //     )
//         // ) {
        
//         if (
//     $leaveRequest->created_by != Auth::id()
//     ||
//     strtolower($leaveRequest->status) !== 'submitted'
// ) {
//     return back()->with(
//         'error',
//         'Only submitted leave requests can be cancelled.'
//     );
// }

//             return back()->with(
//                 'error',
//                 'This leave request cannot be cancelled.'
//             );
//         }


     public function cancel(string $id)
{
    $leaveRequest = LeaveRequest::findOrFail($id);

    if (
        $leaveRequest->created_by != Auth::id()
        ||
        strtolower($leaveRequest->status) !== 'submitted'
    ) {
        return back()->with(
            'error',
            'Only submitted leave requests can be cancelled.'
        );
    }


        $daysToRestore =
            (float) (
                $leaveRequest->paid_days ?? 0
            );

        if (
            $daysToRestore > 0
            &&
            (
                $leaveRequest
                    ->leaveType
                    ?->require_balance
                ?? 1
            )
        ) {

            $balanceRecord =
                LeaveBalance::where(
                    'leave_type_id',
                    $leaveRequest->leave_type_id
                )
                    ->where(
                        'user_id',
                        $leaveRequest->created_by
                    )
                    ->first();

            $previousBalance =
                $balanceRecord
                ? (float) $balanceRecord->balance
                : 0.00;

            $newBalance =
                $previousBalance
                + $daysToRestore;

            if ($balanceRecord) {

                $balanceRecord->balance =
                    $newBalance;

                $balanceRecord->save();

            } else {

                LeaveBalance::create([
                    'leave_type_id' =>
                        $leaveRequest->leave_type_id,

                    'user_id' =>
                        $leaveRequest->created_by,

                    'balance' =>
                        $newBalance,

                    'created_by' =>
                        Auth::id(),

                    'updated_by' =>
                        Auth::id(),
                ]);
            }

            LeaveTransaction::create([
                'user_id' =>
                    $leaveRequest->created_by,

                'leave_type_id' =>
                    $leaveRequest->leave_type_id,

                'transaction_type' =>
                    'credit',

                'amount' =>
                    $daysToRestore,

                'previous_balance' =>
                    $previousBalance,

                'current_balance' =>
                    $newBalance,

                'remarks' =>
                    'Leave Request Cancelled (ID: '
                    . $leaveRequest->id
                    . ') - Balance Restored',

                'created_by' =>
                    Auth::id(),
            ]);
        }

        $leaveRequest->update([
            'status' =>
                'cancelled',

            'updated_by' =>
                Auth::id(),
        ]);

        return redirect()
            ->route('leave-requests.index')
            ->with(
                'success',
                'Leave request cancelled successfully.'
            );
    }

    /**
     * Manager listing.
     */
    public function managerIndex(Request $request)
    {
        $user = Auth::user();

        if (
            !$user->hasAnyRole([
                'admin',
                'manager',
                'hr',
            ])
        ) {
            abort(403, 'Unauthorized Access');
        }

        $query = LeaveRequest::with([
            'leaveType',
            'employee',
        ]);

        $status =
            $request->input(
                'status',
                'submitted'
            );

        if (
            $status !== 'all'
            &&
            !empty($status)
        ) {

            $query->where(
                'status',
                $status
            );
        }

        if (
            !$user->hasRole('admin')
            &&
            !$user->hasRole('hr')
        ) {

            $query->whereHas(
                'employee',
                function ($q) use ($user) {

                    $q->where(
                        'manager_id',
                        $user->id
                    );
                }
            );
        }

        if ($request->filled('user_id')) {

            $query->where(
                'created_by',
                intval($request->user_id)
            );
        }

        if ($request->filled('search')) {

            $search =
                trim($request->search);

            $query->where(
                function ($q) use ($search) {

                    $q->whereHas(
                        'employee',
                        function ($emp) use ($search) {

                            $emp->where(
                                'name',
                                'like',
                                "%{$search}%"
                            )
                                ->orWhere(
                                    'email',
                                    'like',
                                    "%{$search}%"
                                );
                        }
                    )
                        ->orWhereHas(
                            'leaveType',
                            function ($lt) use ($search) {

                                $lt->where(
                                    'leave_name',
                                    'like',
                                    "%{$search}%"
                                );
                            }
                        )
                        ->orWhere(
                            'remarks',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhere(
                            'manager_remarks',
                            'like',
                            "%{$search}%"
                        );
                }
            );
        }

        $leaveRequests = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'leave_requests.manager',
            compact('leaveRequests')
        );
    }

    /**
     * Approve leave request.
     */
    public function approved(Request $request, $id)
    {
        $user = Auth::user();

        if (
            !$user->hasAnyRole([
                'admin',
                'manager',
                'hr',
            ])
        ) {

            return back()->with(
                'error',
                'Unauthorized access.'
            );
        }

        $leaveRequest =
            $this->getAccessibleLeaveRequest(
                $id,
                $user
            );

        if (!$leaveRequest) {

            return back()->with(
                'error',
                'Leave request not found or you do not have manager permission to approve this request.'
            );
        }

        if (!$leaveRequest->employee) {

            return back()->with(
                'error',
                'Employee record not found.'
            );
        }

        if (
            strtolower(
                $leaveRequest->status
            ) !== 'submitted'
        ) {

            return redirect()
                ->route(
                    'leave-requests.manager'
                )
                ->with(
                    'error',
                    'Only submitted leave requests can be approved.'
                );
        }

        $validated = $request->validate([
            'manager_remarks' =>
                'required|string|max:1000',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Calculate duration
        |--------------------------------------------------------------------------
        */

        $durationDays = 0.5;

        if (
            strtolower(
                $leaveRequest->duration
            ) === 'full day'
        ) {

            $startDate =
                \Carbon\Carbon::parse(
                    $leaveRequest->start_date
                );

            $endDate =
                \Carbon\Carbon::parse(
                    $leaveRequest->end_date
                );

            $durationDays =
                $startDate->diffInDays(
                    $endDate
                ) + 1;
        }

        $leaveType =
            $leaveRequest->leaveType;

        $alreadyDeducted =
            (
                $leaveRequest->paid_days !== null
                &&
                $leaveRequest->paid_days > 0
            );

        if (
            !$alreadyDeducted
            &&
            $leaveType
            &&
            $leaveType->require_balance
            &&
            $leaveType->paid
        ) {

            $balanceRecord =
                LeaveBalance::where(
                    'leave_type_id',
                    $leaveRequest->leave_type_id
                )
                    ->where(
                        'user_id',
                        $leaveRequest->created_by
                    )
                    ->first();

            $availableBalance =
                $balanceRecord
                ? (float) $balanceRecord->balance
                : 0.00;

            if (
                $availableBalance
                < $durationDays
            ) {

                return back()->with(
                    'error',
                    'Employee has insufficient leave balance to approve this request.'
                );
            }

            $previousBalance =
                $availableBalance;

            $newBalance =
                $previousBalance
                - (float) $durationDays;

            if ($balanceRecord) {

                $balanceRecord->balance =
                    $newBalance;

                $balanceRecord->save();
            }

            LeaveTransaction::create([
                'user_id' =>
                    $leaveRequest->created_by,

                'leave_type_id' =>
                    $leaveRequest->leave_type_id,

                'transaction_type' =>
                    'debit',

                'amount' =>
                    $durationDays,

                'previous_balance' =>
                    $previousBalance,

                'current_balance' =>
                    $newBalance,

                'remarks' =>
                    'Leave Request Approved (ID: '
                    . $leaveRequest->id
                    . ')',

                'created_by' =>
                    $user->id,
            ]);

            $leaveRequest->paid_days =
                $durationDays;
        }

        $leaveRequest->update([
            'status' =>
                'approved',

            'manager_remarks' =>
                $validated['manager_remarks'],

            'manager_action_at' =>
                now(),

            'updated_by' =>
                $user->id,
        ]);
        
        /*
|--------------------------------------------------------------------------
| DATABASE NOTIFICATION - APPROVED
|--------------------------------------------------------------------------
*/

$employee = $leaveRequest->employee;

if ($employee) {
    $this->saveLeaveNotification(
        (int) $employee->id,
        'Leave Approved',
        'Your leave request has been approved.',
        'information',
        (int) $user->id
    );
}

        /*
        |--------------------------------------------------------------------------
        | FIREBASE - APPROVED
        | Manager approves -> Employee gets notification
        |--------------------------------------------------------------------------
        */

        $leaveRequest->load('employee');

        $employee =
            $leaveRequest->employee;

        if (!$employee) {

            Log::error(
                'Leave approval Firebase notification failed: Employee not found',
                [
                    'leave_request_id' =>
                        $leaveRequest->id,

                    'created_by' =>
                        $leaveRequest->created_by,
                ]
            );

        } elseif (empty($employee->fcm_token)) {

            Log::warning(
                'Leave approval Firebase notification skipped: Employee FCM token is empty',
                [
                    'leave_request_id' =>
                        $leaveRequest->id,

                    'employee_id' =>
                        $employee->id,
                ]
            );

        } else {

            try {

                $firebaseResult =
                    app(FirebaseService::class)->sendToMany(
                        [$employee->fcm_token],

                        'Leave Approved',

                        'Your leave request has been approved.',

                        [
                            'type' =>
                                'leave',

                            'status' =>
                                'approved',

                            'leave_request_id' =>
                                (string) $leaveRequest->id,
                        ]
                    );

                if (
                    ($firebaseResult['success_count'] ?? 0) > 0
                ) {

                    Log::info(
                        'Leave approval Firebase notification sent successfully',
                        [
                            'leave_request_id' =>
                                $leaveRequest->id,

                            'employee_id' =>
                                $employee->id,

                            'success_count' =>
                                $firebaseResult['success_count'],

                            'failure_count' =>
                                $firebaseResult['failure_count'],
                        ]
                    );

                } else {

                    Log::error(
                        'Leave approval Firebase notification failed',
                        [
                            'leave_request_id' =>
                                $leaveRequest->id,

                            'employee_id' =>
                                $employee->id,

                            'success_count' =>
                                $firebaseResult['success_count'] ?? 0,

                            'failure_count' =>
                                $firebaseResult['failure_count'] ?? 0,
                        ]
                    );
                }

            } catch (\Throwable $e) {

                Log::error(
                    'Leave approval Firebase notification exception',
                    [
                        'leave_request_id' =>
                            $leaveRequest->id,

                        'employee_id' =>
                            $employee->id,

                        'error' =>
                            $e->getMessage(),
                    ]
                );
                
                Log::info('LEAVE FIREBASE DEBUG', [
    'leave_request_id' => $leaveRequest->id,
    'employee_id' => $employee->id,
    'employee_name' => $employee->name,
    'fcm_token_exists' => !empty($employee->fcm_token),
    'fcm_token_length' => strlen((string) $employee->fcm_token),
    'firebase_result' => $firebaseResult,
]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Approval Email
        |--------------------------------------------------------------------------
        */

        $employee =
            $leaveRequest->employee;

        $employeeEmail =
            $employee?->email;

        $tenantConfig =
            session(
                'tenant_config.system_config'
            )
            ?? session('tenant_config')
            ?? [];

        $attendanceNotificationEmail =
            $tenantConfig[
                'attendance_notification_email'
            ] ?? null;

        if (
            $employeeEmail
            ||
            $attendanceNotificationEmail
        ) {

            try {

                $toEmail =
                    $employeeEmail
                    ?: $attendanceNotificationEmail;

                $cc = array_filter([
                    $attendanceNotificationEmail,
                ]);

                $isUnpaid =
                    (
                        $leaveRequest->leaveType
                        &&
                        $leaveRequest
                            ->leaveType
                            ->paid == 0
                    );

                if ($isUnpaid) {

                    $hrEmail =
                        $tenantConfig[
                            'hr_email'
                        ] ?? null;

                    $accountsEmail =
                        $tenantConfig[
                            'accounts_email'
                        ] ?? null;

                    $managerEmail =
                        $employee?->manager?->email;

                    $cc = array_filter([
                        $hrEmail,
                        $accountsEmail,
                        $managerEmail,
                        $attendanceNotificationEmail,
                        $user->email,
                    ]);
                }

                $html = view(
                    'emails.attendance_module_template',
                    [
                        'model' =>
                            $leaveRequest,

                        'type' =>
                            'leave',

                        'status' =>
                            'approved',

                        'tableData' => [

                            'Employee' =>
                                $employee->name,

                            'Status' =>
                                'Approved',

                            'Dates' =>
                                "{$leaveRequest->start_date->format('d M Y')} to {$leaveRequest->end_date->format('d M Y')}",

                            'Duration' =>
                                ucfirst(
                                    $leaveRequest->duration
                                ),

                            'Leave Type' =>
                                $leaveRequest
                                    ->leaveType
                                    ->leave_name
                                ?? 'None',

                            'Remarks' =>
                                $leaveRequest
                                    ->remarks
                                ?? '-',

                            'Manager Remarks' =>
                                $leaveRequest
                                    ->manager_remarks
                                ?? '-',
                        ],
                    ]
                )->render();

                app(
                    \App\Services\MailService::class
                )->send(
                    $toEmail,

                    new \App\Mail\AttendanceModuleMail(
                        $leaveRequest,
                        'leave',
                        'approved'
                    ),

                    'Leave Request Approved',

                    $html,

                    $cc
                );

                if ($isUnpaid) {

                    $accountsEmail =
                        $tenantConfig[
                            'accounts_email'
                        ] ?? null;

                    if ($accountsEmail) {

                        $htmlAccounts = view(
                            'emails.attendance_module_template',
                            [
                                'model' =>
                                    $leaveRequest,

                                'type' =>
                                    'leave',

                                'status' =>
                                    'approved_accounts',

                                'tableData' => [

                                    'Employee' =>
                                        $employee->name,

                                    'Email' =>
                                        $employee->email
                                        ?? '-',

                                    'Leave Type' =>
                                        (
                                            $leaveRequest
                                                ->leaveType
                                                ->leave_name
                                            ?? 'None'
                                        )
                                        . ' (Unpaid)',

                                    'Duration' =>
                                        ucfirst(
                                            $leaveRequest
                                                ->duration
                                        ),

                                    'Start Date' =>
                                        $leaveRequest
                                            ->start_date
                                            ?->format(
                                                'd M Y'
                                            )
                                        ?? '-',

                                    'End Date' =>
                                        $leaveRequest
                                            ->end_date
                                            ?->format(
                                                'd M Y'
                                            )
                                        ?? '-',

                                    'Manager Remarks' =>
                                        $leaveRequest
                                            ->manager_remarks
                                        ?? '-',
                                ],
                            ]
                        )->render();

                        app(
                            \App\Services\MailService::class
                        )->send(
                            $accountsEmail,

                            new \App\Mail\AttendanceModuleMail(
                                $leaveRequest,
                                'leave',
                                'approved_accounts'
                            ),

                            'Unpaid Leave Approved - '
                            . (
                                $employee->name
                                ?? 'Employee'
                            ),

                            $htmlAccounts,

                            $cc
                        );
                    }
                }

            } catch (\Throwable $e) {

                return back()->with(
                    'error',
                    $e->getMessage()
                );
            }
        }

        return redirect()
            ->route(
                'leave-requests.manager'
            )
            ->with(
                'success',
                'Leave request approved successfully.'
            );
    }

    /**
     * Reject leave request.
     */
    public function rejected(Request $request, $id)
    {
        $user = Auth::user();

        if (
            !$user->hasAnyRole([
                'admin',
                'manager',
            ])
        ) {

            abort(
                403,
                'Unauthorized'
            );
        }

        $leaveRequest =
            $this->getAccessibleLeaveRequest(
                $id,
                $user
            );

        if (!$leaveRequest) {

            return back()->with(
                'error',
                'Leave request not found or you do not have manager permission to reject this request.'
            );
        }

        if (!$leaveRequest->employee) {

            return back()->with(
                'error',
                'Employee record not found.'
            );
        }

        if (
            strtolower(
                $leaveRequest->status
            ) !== 'submitted'
        ) {

            return redirect()
                ->route(
                    'leave-requests.manager'
                )
                ->with(
                    'error',
                    'Only submitted leave requests can be rejected.'
                );
        }

        $validated = $request->validate([
            'manager_remarks' =>
                'required|string|max:1000',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Restore Paid Leave Balance
        |--------------------------------------------------------------------------
        */

        $daysToRestore =
            (float) (
                $leaveRequest->paid_days ?? 0
            );

        if (
            $daysToRestore > 0
            &&
            (
                $leaveRequest
                    ->leaveType
                    ?->require_balance
                ?? 1
            )
        ) {

            $balanceRecord =
                LeaveBalance::where(
                    'leave_type_id',
                    $leaveRequest->leave_type_id
                )
                    ->where(
                        'user_id',
                        $leaveRequest->created_by
                    )
                    ->first();

            $previousBalance =
                $balanceRecord
                ? (float) $balanceRecord->balance
                : 0.00;

            $newBalance =
                $previousBalance
                + $daysToRestore;

            if ($balanceRecord) {

                $balanceRecord->balance =
                    $newBalance;

                $balanceRecord->save();

            } else {

                LeaveBalance::create([
                    'leave_type_id' =>
                        $leaveRequest->leave_type_id,

                    'user_id' =>
                        $leaveRequest->created_by,

                    'balance' =>
                        $newBalance,

                    'created_by' =>
                        $user->id,

                    'updated_by' =>
                        $user->id,
                ]);
            }

            LeaveTransaction::create([
                'user_id' =>
                    $leaveRequest->created_by,

                'leave_type_id' =>
                    $leaveRequest->leave_type_id,

                'transaction_type' =>
                    'credit',

                'amount' =>
                    $daysToRestore,

                'previous_balance' =>
                    $previousBalance,

                'current_balance' =>
                    $newBalance,

                'remarks' =>
                    'Leave Request Rejected (ID: '
                    . $leaveRequest->id
                    . ') - Balance Restored',

                'created_by' =>
                    $user->id,
            ]);
        }

        $leaveRequest->update([
            'status' =>
                'rejected',

            'manager_remarks' =>
                $validated['manager_remarks'],

            'manager_action_at' =>
                now(),

            'updated_by' =>
                $user->id,
        ]);
        
        
        /*
|--------------------------------------------------------------------------
| DATABASE NOTIFICATION - REJECTED
|--------------------------------------------------------------------------
*/

$employee = $leaveRequest->employee;

if ($employee) {
    $this->saveLeaveNotification(
        (int) $employee->id,
        'Leave Rejected',
        'Your leave request has been rejected.',
        'information',
        (int) $user->id
    );
}

        /*
        |--------------------------------------------------------------------------
        | FIREBASE - REJECTED
        | Manager rejects -> Employee gets notification
        |--------------------------------------------------------------------------
        */

        $leaveRequest->load('employee');

        $employee =
            $leaveRequest->employee;

        if (!$employee) {

            Log::error(
                'Leave rejection Firebase notification failed: Employee not found',
                [
                    'leave_request_id' =>
                        $leaveRequest->id,

                    'created_by' =>
                        $leaveRequest->created_by,
                ]
            );

        } elseif (empty($employee->fcm_token)) {

            Log::warning(
                'Leave rejection Firebase notification skipped: Employee FCM token is empty',
                [
                    'leave_request_id' =>
                        $leaveRequest->id,

                    'employee_id' =>
                        $employee->id,
                ]
            );

        } else {

            try {

                $firebaseResult =
                    app(FirebaseService::class)->sendToMany(
                        [$employee->fcm_token],

                        'Leave Rejected',

                        'Your leave request has been rejected.',

                        [
                            'type' =>
                                'leave',

                            'status' =>
                                'rejected',

                            'leave_request_id' =>
                                (string) $leaveRequest->id,
                        ]
                    );

                if (
                    ($firebaseResult['success_count'] ?? 0) > 0
                ) {

                    Log::info(
                        'Leave rejection Firebase notification sent successfully',
                        [
                            'leave_request_id' =>
                                $leaveRequest->id,

                            'employee_id' =>
                                $employee->id,

                            'success_count' =>
                                $firebaseResult['success_count'],

                            'failure_count' =>
                                $firebaseResult['failure_count'],
                        ]
                    );

                } else {

                    Log::error(
                        'Leave rejection Firebase notification failed',
                        [
                            'leave_request_id' =>
                                $leaveRequest->id,

                            'employee_id' =>
                                $employee->id,

                            'success_count' =>
                                $firebaseResult['success_count'] ?? 0,

                            'failure_count' =>
                                $firebaseResult['failure_count'] ?? 0,
                        ]
                    );
                }

            } catch (\Throwable $e) {

                Log::error(
                    'Leave rejection Firebase notification exception',
                    [
                        'leave_request_id' =>
                            $leaveRequest->id,

                        'employee_id' =>
                            $employee->id,

                        'error' =>
                            $e->getMessage(),
                    ]
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Rejection Email
        |--------------------------------------------------------------------------
        */

        $employee =
            $leaveRequest->employee;

        $employeeEmail =
            $employee?->email;

        $tenantConfig =
            session(
                'tenant_config.system_config'
            )
            ?? session('tenant_config')
            ?? [];

        $attendanceNotificationEmail =
            $tenantConfig[
                'attendance_notification_email'
            ] ?? null;

        if (
            $employeeEmail
            ||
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

                $isUnpaid =
                    (
                        $leaveRequest->leaveType
                        &&
                        $leaveRequest
                            ->leaveType
                            ->paid == 0
                    );

                if ($isUnpaid) {

                    $cc = array_filter(
                        array_merge(
                            $cc,
                            [
                                $tenantConfig[
                                    'hr_email'
                                ] ?? null,

                                $tenantConfig[
                                    'accounts_email'
                                ] ?? null,
                            ]
                        )
                    );
                }

                $html = view(
                    'emails.attendance_module_template',
                    [
                        'model' =>
                            $leaveRequest,

                        'type' =>
                            'leave',

                        'status' =>
                            'rejected',

                        'tableData' => [

                            'Employee' =>
                                $employee->name,

                            'Status' =>
                                'Rejected',

                            'Dates' =>
                                "{$leaveRequest->start_date->format('d M Y')} to {$leaveRequest->end_date->format('d M Y')}",

                            'Duration' =>
                                ucfirst(
                                    $leaveRequest->duration
                                ),

                            'Leave Type' =>
                                $leaveRequest
                                    ->leaveType
                                    ->leave_name
                                ?? 'None',

                            'Remarks' =>
                                $leaveRequest
                                    ->remarks
                                ?? '-',

                            'Manager Remarks' =>
                                $leaveRequest
                                    ->manager_remarks
                                ?? '-',
                        ],
                    ]
                )->render();

                app(
                    \App\Services\MailService::class
                )->send(
                    $toEmail,

                    new \App\Mail\AttendanceModuleMail(
                        $leaveRequest,
                        'leave',
                        'rejected'
                    ),

                    'Leave Request Rejected',

                    $html,

                    $cc
                );

            } catch (\Throwable $e) {

                return back()->with(
                    'error',
                    $e->getMessage()
                );
            }
        }

        return redirect()
            ->route(
                'leave-requests.manager'
            )
            ->with(
                'success',
                'Leave request rejected successfully.'
            );
    }

    /**
     * Get accessible leave request.
     */
    protected function getAccessibleLeaveRequest(
        $id,
        $user
    ) {

        $query = LeaveRequest::with([
            'leaveType',
            'employee',
        ])
            ->where('id', $id);

        if (
            !$user->hasRole('admin')
            &&
            !$user->hasRole('hr')
        ) {

            $query->whereHas(
                'employee',
                function ($q) use ($user) {

                    $q->where(
                        'manager_id',
                        $user->id
                    );
                }
            );
        }

        return $query->first();
    }

    /**
     * Initialize balances.
     */
    protected function initializeBalancesForUser(
        $userId
    ) {

        $leaveTypes = LeaveType::where(
            'status',
            'active'
        )
            ->where(
                'require_balance',
                1
            )
            ->get();

        foreach ($leaveTypes as $type) {

            $exists =
                LeaveBalance::where(
                    'leave_type_id',
                    $type->id
                )
                    ->where(
                        'user_id',
                        $userId
                    )
                    ->exists();

            if (!$exists) {

                $balanceRecord =
                    LeaveBalance::create([
                        'leave_type_id' =>
                            $type->id,

                        'user_id' =>
                            $userId,

                        'balance' =>
                            $type->accrual,

                        'created_by' =>
                            $userId,

                        'updated_by' =>
                            $userId,
                    ]);

                if ($type->accrual > 0) {

                    LeaveTransaction::create([
                        'user_id' =>
                            $userId,

                        'leave_type_id' =>
                            $type->id,

                        'transaction_type' =>
                            'credit',

                        'amount' =>
                            $type->accrual,

                        'previous_balance' =>
                            0.00,

                        'current_balance' =>
                            $type->accrual,

                        'remarks' =>
                            'Initial Accrual on Account Activation',

                        'created_by' =>
                            1,
                    ]);
                }
            }
        }
    }

    /**
     * Fallback route handler.
     */
    public function test()
    {
        return redirect()
            ->route(
                'leave-requests.index'
            );
    }
}