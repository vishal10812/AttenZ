<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\AttendanceModuleMail;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveTransaction;
use App\Models\LeaveType;
use App\Models\Notification;
use App\Models\User;
use App\Services\FirebaseService;
use App\Services\MailService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

class LeaveApiController extends Controller
{
    /**
     * Auto-initialize missing leave balances for a user for active leave types requiring balance.
     */
    protected function initializeBalancesForUser(int $userId): void
    {
        $leaveTypes = LeaveType::where('status', 'active')
            ->where('require_balance', 1)
            ->get();

        foreach ($leaveTypes as $type) {
            $exists = LeaveBalance::where('leave_type_id', $type->id)
                ->where('user_id', $userId)
                ->exists();

            if (!$exists) {
                LeaveBalance::create([
                    'leave_type_id' => $type->id,
                    'user_id'       => $userId,
                    'balance'       => $type->accrual,
                    'created_by'    => $userId,
                    'updated_by'    => $userId,
                ]);

                if ($type->accrual > 0) {
                    LeaveTransaction::create([
                        'user_id'          => $userId,
                        'leave_type_id'    => $type->id,
                        'transaction_type' => 'credit',
                        'amount'           => $type->accrual,
                        'previous_balance' => 0.00,
                        'current_balance'  => $type->accrual,
                        'remarks'          => 'Initial Accrual on Account Activation',
                        'created_by'       => 1,
                    ]);
                }
            }
        }
    }

    /**
     * Normalize duration string to Title Case.
     */
    protected function normalizeDuration(string $duration): string
    {
        $durationLower = strtolower(trim($duration));

        if ($durationLower === 'first half') {
            return 'First Half';
        } elseif ($durationLower === 'second half') {
            return 'Second Half';
        }

        return 'Full Day';
    }

    /**
     * Fetch accessible leave request for a user (Owner, Manager, Admin, HR).
     */
    protected function getAccessibleLeaveRequest(int $id, User $user): ?LeaveRequest
    {
        $query = LeaveRequest::with([
            'leaveType',
            'employee.manager'
        ])->where('id', $id);

        if (!$user->hasRole('admin') && !$user->hasRole('hr')) {
            $query->where(function ($q) use ($user) {
                $q->where('created_by', $user->id)
                    ->orWhereHas('employee', function ($sub) use ($user) {
                        $sub->where('manager_id', $user->id);
                    });
            });
        }

        return $query->first();
    }

    /**
     * Store notification in DB and send Firebase notification.
     *
     * Recipient:
     * - Submitted => Manager
     * - Approved/Rejected => Employee
     */
    protected function sendLeaveNotification(
        ?User $recipient,
        string $title,
        string $description,
        string $status,
        int $leaveRequestId,
        ?int $createdBy = null
    ): void {
        if (!$recipient) {
            return;
        }

        try {
            /*
             * Store notification in application notification table.
             *
             * app_id = 3 is being used by the existing notification system.
             */
            Notification::create([
                'app_id'     => '3',
                'title'      => $title,
                'description'=> $description,
                'time'       => now()->format('H:i:s'),
                'type'       => 'leave',
                'category'   => 'action',
                'visibility' => 'creator',
                'read'       => 'no',
                'deleted'    => 'no',
                'created_by' => $recipient->id,
                'updated_by' => $createdBy ?? $recipient->id,
            ]);
        } catch (Throwable $notificationEx) {
            Log::error('Leave DB Notification Error', [
                'leave_request_id' => $leaveRequestId,
                'recipient_id'     => $recipient->id,
                'message'          => $notificationEx->getMessage(),
                'file'             => $notificationEx->getFile(),
                'line'             => $notificationEx->getLine(),
            ]);
        }

        /*
         * Firebase Push Notification
         */
        if (!empty($recipient->fcm_token)) {
            try {
                app(FirebaseService::class)->sendToMany(
                    [$recipient->fcm_token],
                    $title,
                    $description,
                    [
                        'type'             => 'leave',
                        'status'           => $status,
                        'leave_request_id' => (string) $leaveRequestId,
                        'notification_type'=> 'leave',
                    ]
                );
            } catch (Throwable $firebaseEx) {
                Log::error('Leave Firebase Notification Error', [
                    'leave_request_id' => $leaveRequestId,
                    'recipient_id'     => $recipient->id,
                    'message'          => $firebaseEx->getMessage(),
                    'file'             => $firebaseEx->getFile(),
                    'line'             => $firebaseEx->getLine(),
                ]);
            }
        } else {
            Log::warning('Leave Firebase Notification Skipped - FCM Token Missing', [
                'leave_request_id' => $leaveRequestId,
                'recipient_id'     => $recipient->id,
            ]);
        }
    }

    /**
     * Get Leave Balances for User.
     */
    public function leaveBalance(Request $request): JsonResponse
    {
        $currentUser = Auth::user();
        $targetUserId = $currentUser->id;

        if (
            $request->filled('user_id') &&
            $currentUser->hasAnyRole(['admin', 'hr', 'manager'])
        ) {
            $targetUserId = intval($request->input('user_id'));
        }

        $this->initializeBalancesForUser($targetUserId);

        $leaveTypes = LeaveType::where('status', 'active')
            ->orderBy('leave_name')
            ->get()
            ->map(function ($leaveType) use ($targetUserId) {
                $balance = null;

                if ($leaveType->require_balance) {
                    $leaveBalance = LeaveBalance::where('leave_type_id', $leaveType->id)
                        ->where('user_id', $targetUserId)
                        ->first();

                    $balance = $leaveBalance
                        ? (float) $leaveBalance->balance
                        : 0.00;
                }

                return [
                    'leave_type_id'   => (int) $leaveType->id,
                    'leave_name'      => $leaveType->leave_name,
                    'require_balance' => (bool) $leaveType->require_balance,
                    'paid'            => (bool) $leaveType->paid,
                    'accrual'         => (float) $leaveType->accrual,
                    'balance'         => $balance,
                ];
            });

        return response()->json([
            'status'  => true,
            'message' => 'Leave balance fetched successfully.',
            'data'    => $leaveTypes,
        ], 200);
    }
    
// public function leaveBalance(Request $request): JsonResponse
// {
//     try {
//         // 1. Validate logged-in user
//         $currentUser = Auth::user();

//         if (!$currentUser) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Unauthenticated.',
//             ], 401);
//         }

//         // 2. Validate client_code
//         $request->validate([
//             'client_code' => ['required', 'string'],
//             'user_id' => ['nullable', 'integer'],
//         ]);

//         $clientCode = trim($request->input('client_code'));

//         // Compare against the authenticated user's client_code.
//         // This assumes client_code is stored on the users table.
//         if (
//             empty($currentUser->client_code) ||
//             !hash_equals(
//                 (string) $currentUser->client_code,
//                 $clientCode
//             )
//         ) {
//             Log::warning('Leave balance client code mismatch.', [
//                 'authenticated_user_id' => $currentUser->id,
//             ]);

//             return response()->json([
//                 'success' => false,
//                 'message' => 'Invalid client code.',
//             ], 403);
//         }

//         // 3. Determine which user's balance to retrieve
//         $targetUser = $currentUser;

//         $role = strtolower((string) (
//             $currentUser->role ?? ''
//         ));

//         $canViewOtherUsers = in_array(
//             $role,
//             ['admin', 'hr', 'manager'],
//             true
//         );

//         if ($request->filled('user_id')) {
//             if (!$canViewOtherUsers) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'You are not authorized to view another user\'s leave balance.',
//                 ], 403);
//             }

//             $targetUser = \App\Models\User::query()
//                 ->where('id', $request->integer('user_id'))
//                 ->where('client_code', $clientCode)
//                 ->first();

//             if (!$targetUser) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'User not found for this client.',
//                 ], 404);
//             }
//         }

//         // 4. Fetch active leave types and initialize missing balances
//         $leaveTypes = LeaveType::query()
//             ->where('status', 'active')
//             ->get();

//         DB::transaction(function () use ($leaveTypes, $targetUser) {
//             foreach ($leaveTypes as $leaveType) {
//                 LeaveBalance::firstOrCreate(
//                     [
//                         'user_id' => $targetUser->id,
//                         'leave_type_id' => $leaveType->id,
//                     ],
//                     [
//                         'balance' => 0,
//                     ]
//                 );
//             }
//         });

//         // 5. Fetch the user's leave balances
//         $balances = LeaveBalance::query()
//             ->where('user_id', $targetUser->id)
//             ->whereIn('leave_type_id', $leaveTypes->pluck('id'))
//             ->with('leaveType')
//             ->get();

//         // 6. Return response
//         return response()->json([
//             'success' => true,
//             'message' => 'Leave balance retrieved successfully.',
//             'data' => [
//                 'user_id' => $targetUser->id,
//                 'client_code' => $clientCode,
//                 'balances' => $balances,
//             ],
//         ], 200);

//     } catch (\Illuminate\Validation\ValidationException $e) {
//         throw $e;
//     } catch (\Throwable $e) {
//         Log::error('Leave balance API failed.', [
//             'user_id' => Auth::id(),
//             'exception' => $e->getMessage(),
//             'file' => $e->getFile(),
//             'line' => $e->getLine(),
//         ]);

//         return response()->json([
//             'success' => false,
//             'message' => 'Unable to retrieve leave balance.',
//         ], 500);
//     }
// }


    /**
     * Apply Leave Request.
     */
    // public function applyLeave(Request $request): JsonResponse
    // {
    //     $currentUser = Auth::user();
    //     $isHrOrAdmin = $currentUser->hasAnyRole(['admin', 'hr']);

    //     $validator = Validator::make(
    //         $request->all(),
    //         [
    //             'leave_type_id' => 'required|exists:leave_types,id',
    //             'start_date'    => 'required|date',
    //             'end_date'      => 'nullable|date|after_or_equal:start_date',
    //             'duration'      => 'required|in:full day,first half,second half,Full Day,First Half,Second Half',
    //             'remarks'       => 'nullable|string|max:1000',
    //             'user_id'       => $isHrOrAdmin
    //                 ? 'nullable|exists:users,id'
    //                 : 'prohibited',
    //         ],
    //         [
    //             'leave_type_id.required'  => 'Leave type is required.',
    //             'leave_type_id.exists'    => 'The selected leave type is invalid.',
    //             'start_date.required'     => 'Start date is required.',
    //             'start_date.date'         => 'Start date must be a valid date.',
    //             'end_date.date'           => 'End date must be a valid date.',
    //             'end_date.after_or_equal' => 'End date must be on or after the start date.',
    //             'duration.required'       => 'Leave duration is required.',
    //             'duration.in'             => 'Duration must be Full Day, First Half, or Second Half.',
    //         ]
    //     );

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Validation failed.',
    //             'errors'  => $validator->errors(),
    //         ], 422);
    //     }

    //     $userId = ($isHrOrAdmin && $request->filled('user_id'))
    //         ? intval($request->input('user_id'))
    //         : $currentUser->id;

    //     $targetUser = User::find($userId);

    //     if (!$targetUser) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Target user not found.',
    //         ], 404);
    //     }

    //     $this->initializeBalancesForUser($userId);

    //     $duration = $this->normalizeDuration(
    //         $request->input('duration')
    //     );

    //     $startDate = Carbon::parse(
    //         $request->input('start_date')
    //     );

    //     if ($duration === 'Full Day') {
    //         $endDate = $request->filled('end_date')
    //             ? Carbon::parse($request->input('end_date'))
    //             : $startDate;

    //         $leaveDays = $startDate->diffInDays($endDate) + 1;
    //     } else {
    //         $endDate = $startDate;
    //         $leaveDays = 0.5;
    //     }

    //     // Check for existing overlapping leaves
    //     // excluding rejected and cancelled
    //     $overlapExists = LeaveRequest::where(
    //         'created_by',
    //         $userId
    //     )
    //         ->whereIn('status', ['submitted', 'approved'])
    //         ->where(function ($query) use ($startDate, $endDate) {
    //             $query->whereBetween(
    //                 'start_date',
    //                 [
    //                     $startDate->format('Y-m-d'),
    //                     $endDate->format('Y-m-d')
    //                 ]
    //             )
    //                 ->orWhereBetween(
    //                     'end_date',
    //                     [
    //                         $startDate->format('Y-m-d'),
    //                         $endDate->format('Y-m-d')
    //                     ]
    //                 )
    //                 ->orWhere(function ($q) use ($startDate, $endDate) {
    //                     $q->where(
    //                         'start_date',
    //                         '<=',
    //                         $startDate->format('Y-m-d')
    //                     )
    //                         ->where(
    //                             'end_date',
    //                             '>=',
    //                             $endDate->format('Y-m-d')
    //                         );
    //                 });
    //         })
    //         ->exists();

    //     if ($overlapExists) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Leave already applied for the selected dates.',
    //         ], 422);
    //     }

    //     $leaveType = LeaveType::findOrFail(
    //         $request->input('leave_type_id')
    //     );

    //     DB::beginTransaction();

    //     try {
    //         $paidDays = 0;
    //         $lwpDays = 0;

    //         if (
    //             $leaveType->require_balance &&
    //             $leaveType->paid
    //         ) {
    //             $balanceRecord = LeaveBalance::where(
    //                 'user_id',
    //                 $userId
    //             )
    //                 ->where(
    //                     'leave_type_id',
    //                     $leaveType->id
    //                 )
    //                 ->lockForUpdate()
    //                 ->first();

    //             $availableBalance = $balanceRecord
    //                 ? (float) $balanceRecord->balance
    //                 : 0.00;

    //             if ($availableBalance >= $leaveDays) {
    //                 $paidDays = $leaveDays;

    //                 $previousBalance = $availableBalance;
    //                 $newBalance = $availableBalance - $leaveDays;

    //                 if ($balanceRecord) {
    //                     $balanceRecord->balance = $newBalance;
    //                     $balanceRecord->save();
    //                 } else {
    //                     $balanceRecord = LeaveBalance::create([
    //                         'leave_type_id' => $leaveType->id,
    //                         'user_id'       => $userId,
    //                         'balance'       => $newBalance,
    //                         'created_by'    => $currentUser->id,
    //                         'updated_by'    => $currentUser->id,
    //                     ]);
    //                 }

    //                 LeaveTransaction::create([
    //                     'user_id'          => $userId,
    //                     'leave_type_id'    => $leaveType->id,
    //                     'transaction_type' => 'debit',
    //                     'amount'           => $leaveDays,
    //                     'previous_balance' => $previousBalance,
    //                     'current_balance'  => $newBalance,
    //                     'remarks'          => 'Leave Application Submitted (Pending Approval)',
    //                     'created_by'       => $currentUser->id,
    //                 ]);
    //             } else {
    //                 $paidDays = $availableBalance;
    //                 $lwpDays = $leaveDays - $availableBalance;

    //                 $previousBalance = $availableBalance;
    //                 $newBalance = 0.00;

    //                 if ($balanceRecord) {
    //                     $balanceRecord->balance = 0.00;
    //                     $balanceRecord->save();
    //                 }

    //                 LeaveTransaction::create([
    //                     'user_id'          => $userId,
    //                     'leave_type_id'    => $leaveType->id,
    //                     'transaction_type' => 'debit',
    //                     'amount'           => $paidDays,
    //                     'previous_balance' => $previousBalance,
    //                     'current_balance'  => $newBalance,
    //                     'remarks'          => 'Leave Application Submitted (Partial LWP)',
    //                     'created_by'       => $currentUser->id,
    //                 ]);
    //             }
    //         } else {
    //             if ($leaveType->paid) {
    //                 $paidDays = $leaveDays;
    //             } else {
    //                 $lwpDays = $leaveDays;
    //             }
    //         }

    //         $leaveRequest = LeaveRequest::create([
    //             'leave_type_id' => $leaveType->id,
    //             'duration'      => $duration,
    //             'start_date'    => $startDate->format('Y-m-d'),
    //             'end_date'      => $endDate->format('Y-m-d'),
    //             'leave_days'    => $leaveDays,
    //             'paid_days'     => $paidDays,
    //             'lwp_days'      => $lwpDays,
    //             'remarks'       => $request->input('remarks'),
    //             'status'        => 'submitted',
    //             'created_by'    => $userId,
    //             'updated_by'    => $currentUser->id,
    //         ]);

    //         DB::commit();

    //         /*
    //          * ============================================================
    //          * LEAVE SUBMITTED NOTIFICATION
    //          * ============================================================
    //          *
    //          * Notification goes to employee's manager.
    //          */
    //         try {
    //             $leaveRequest->load([
    //                 'leaveType',
    //                 'employee.manager'
    //             ]);

    //             $manager = $targetUser->manager;

    //             if ($manager) {
    //                 $notificationTitle = 'New Leave Application Submitted';

    //                 $notificationDescription =
    //                     $targetUser->name .
    //                     ' has submitted a leave request for ' .
    //                     $leaveRequest->leaveType->leave_name .
    //                     ' from ' .
    //                     $leaveRequest->start_date->format('d M Y') .
    //                     ' to ' .
    //                     $leaveRequest->end_date->format('d M Y') .
    //                     '.';

    //                 $this->sendLeaveNotification(
    //                     $manager,
    //                     $notificationTitle,
    //                     $notificationDescription,
    //                     'submitted',
    //                     (int) $leaveRequest->id,
    //                     $targetUser->id
    //                 );
    //             }
    //         } catch (Throwable $notificationEx) {
    //             Log::error('Leave submitted notification error', [
    //                 'leave_request_id' => $leaveRequest->id,
    //                 'message'           => $notificationEx->getMessage(),
    //             ]);
    //         }

    //         /*
    //          * Send Leave Application Email
    //          * Same tenant-config email flow used in CompOffController.
    //          */
    //         try {
    //             $targetUser->loadMissing('manager');
    //             $leaveRequest->loadMissing('leaveType');

    //             $tenantConfig =
    //                 session('tenant_config.system_config')
    //                 ?? session('tenant_config')
    //                 ?? [];

    //             $attendanceNotificationEmail =
    //                 $tenantConfig['attendance_notification_email']
    //                 ?? null;

    //             $managerEmail = $targetUser->manager?->email;

    //             if ($managerEmail || $attendanceNotificationEmail) {
    //                 $toEmail = $managerEmail ?: $attendanceNotificationEmail;

    //                 $cc = array_filter([
    //                     $targetUser->email,
    //                     $managerEmail ? $attendanceNotificationEmail : null,
    //                 ]);

    //                 $html = view(
    //                     'emails.attendance_module_template',
    //                     [
    //                         'model' => $leaveRequest,
    //                         'type' => 'leave',
    //                         'status' => 'submitted',
    //                         'tableData' => [
    //                             'Employee' => $targetUser->name,
    //                             'Status' => 'Submitted',
    //                             'Dates' =>
    //                                 $leaveRequest->start_date->format('d M Y') .
    //                                 ' to ' .
    //                                 $leaveRequest->end_date->format('d M Y'),
    //                             'Duration' => ucfirst($leaveRequest->duration),
    //                             'Leave Type' =>
    //                                 $leaveRequest->leaveType->leave_name ?? 'None',
    //                             'Remarks' => $leaveRequest->remarks ?? '-',
    //                         ],
    //                     ]
    //                 )->render();

    //                 app(MailService::class)->send(
    //                     $toEmail,
    //                     new AttendanceModuleMail(
    //                         $leaveRequest,
    //                         'leave',
    //                         'submitted'
    //                     ),
    //                     'New Leave Application Submitted by ' . $targetUser->name,
    //                     $html,
    //                     $cc
    //                 );

    //                 Log::info('Leave application email sent to MailService', [
    //                     'leave_request_id' => $leaveRequest->id,
    //                     'to' => $toEmail,
    //                     'cc' => $cc,
    //                 ]);
    //             } else {
    //                 Log::warning('Leave email skipped: No recipient found', [
    //                     'leave_request_id' => $leaveRequest->id,
    //                     'employee_id' => $targetUser->id,
    //                 ]);
    //             }
    //         } catch (Throwable $mailEx) {
    //             Log::error('Leave application email failed', [
    //                 'leave_request_id' => $leaveRequest->id,
    //                 'message' => $mailEx->getMessage(),
    //                 'file' => $mailEx->getFile(),
    //                 'line' => $mailEx->getLine(),
    //             ]);
    //         }

    //         return response()->json([
    //             'status'  => true,
    //             'message' => 'Leave applied successfully.',
    //             'data'    => $leaveRequest->load('leaveType'),
    //         ], 201);

    //     } catch (Exception $e) {
    //         DB::rollBack();

    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Failed to apply leave: ' .
    //                 $e->getMessage(),
    //         ], 500);
    //     }
    // }
    
    
    
public function applyLeave(Request $request): JsonResponse
{
    /*
    |--------------------------------------------------------------------------
    | Authentication
    |--------------------------------------------------------------------------
    */

    $currentUser = Auth::user();

    if (!$currentUser) {
        return response()->json([
            'status' => false,
            'message' => 'Unauthenticated.',
        ], 401);
    }

    $isHrOrAdmin = $currentUser->hasAnyRole(['admin', 'hr']);

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    $validator = Validator::make(
        $request->all(),
        [
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date'    => 'required|date',
            'end_date'      => 'nullable|date|after_or_equal:start_date',
            'duration'      => 'required|in:full day,first half,second half,Full Day,First Half,Second Half',
            'remarks'       => 'nullable|string|max:1000',
            'user_id'       => $isHrOrAdmin
                ? 'nullable|integer|exists:users,id'
                : 'prohibited',
        ],
        [
            'leave_type_id.required'  => 'Leave type is required.',
            'leave_type_id.exists'    => 'The selected leave type is invalid.',
            'start_date.required'     => 'Start date is required.',
            'start_date.date'         => 'Start date must be a valid date.',
            'end_date.date'           => 'End date must be a valid date.',
            'end_date.after_or_equal' => 'End date must be on or after the start date.',
            'duration.required'       => 'Leave duration is required.',
            'duration.in'             => 'Invalid leave duration.',
        ]
    );

    if ($validator->fails()) {
        return response()->json([
            'status'  => false,
            'message' => 'Validation failed.',
            'errors'  => $validator->errors(),
        ], 422);
    }

    /*
    |--------------------------------------------------------------------------
    | Determine Employee
    |--------------------------------------------------------------------------
    */

    $userId = ($isHrOrAdmin && $request->filled('user_id'))
        ? (int) $request->input('user_id')
        : $currentUser->id;

    $targetUser = User::find($userId);

    if (!$targetUser) {
        return response()->json([
            'status'  => false,
            'message' => 'Target user not found.',
        ], 404);
    }

    /*
    |--------------------------------------------------------------------------
    | Initialize Leave Balance
    |--------------------------------------------------------------------------
    */

    $this->initializeBalancesForUser($userId);

    $duration = $this->normalizeDuration(
        $request->input('duration')
    );

    $startDate = Carbon::parse(
        $request->input('start_date')
    );

    if ($duration === 'Full Day') {

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->input('end_date'))
            : $startDate->copy();

        $leaveDays = $startDate->diffInDays($endDate) + 1;

    } else {

        $endDate = $startDate->copy();
        $leaveDays = 0.5;
    }

    /*
    |--------------------------------------------------------------------------
    | Check Existing Overlapping Leaves
    |--------------------------------------------------------------------------
    */

    $overlapExists = LeaveRequest::where('created_by', $userId)
        ->whereIn('status', ['submitted', 'approved'])
        ->where(function ($query) use ($startDate, $endDate) {

            $query->whereBetween('start_date', [
                $startDate->format('Y-m-d'),
                $endDate->format('Y-m-d')
            ])

            ->orWhereBetween('end_date', [
                $startDate->format('Y-m-d'),
                $endDate->format('Y-m-d')
            ])

            ->orWhere(function ($q) use ($startDate, $endDate) {

                $q->where('start_date', '<=', $startDate->format('Y-m-d'))
                  ->where('end_date', '>=', $endDate->format('Y-m-d'));

            });
        })
        ->exists();

    if ($overlapExists) {
        return response()->json([
            'status'  => false,
            'message' => 'Leave already applied for the selected dates.',
        ], 422);
    }

    /*
    |--------------------------------------------------------------------------
    | Get Leave Type
    |--------------------------------------------------------------------------
    */

    $leaveType = LeaveType::findOrFail(
        $request->input('leave_type_id')
    );

    DB::beginTransaction();

    try {

        $paidDays = 0;
        $lwpDays = 0;

        /*
        |--------------------------------------------------------------------------
        | Leave Balance Calculation
        |--------------------------------------------------------------------------
        */

        if ($leaveType->require_balance && $leaveType->paid) {

            $balanceRecord = LeaveBalance::where('user_id', $userId)
                ->where('leave_type_id', $leaveType->id)
                ->lockForUpdate()
                ->first();

            $availableBalance = $balanceRecord
                ? (float) $balanceRecord->balance
                : 0.00;

            if ($availableBalance >= $leaveDays) {

                $paidDays = $leaveDays;

                $previousBalance = $availableBalance;
                $newBalance = $availableBalance - $leaveDays;

                if ($balanceRecord) {

                    $balanceRecord->balance = $newBalance;
                    $balanceRecord->save();

                } else {

                    $balanceRecord = LeaveBalance::create([
                        'leave_type_id' => $leaveType->id,
                        'user_id'       => $userId,
                        'balance'       => $newBalance,
                        'created_by'    => $currentUser->id,
                        'updated_by'    => $currentUser->id,
                    ]);
                }

                LeaveTransaction::create([
                    'user_id'          => $userId,
                    'leave_type_id'    => $leaveType->id,
                    'transaction_type' => 'debit',
                    'amount'           => $leaveDays,
                    'previous_balance' => $previousBalance,
                    'current_balance'  => $newBalance,
                    'remarks'          => 'Leave Application Submitted (Pending Approval)',
                    'created_by'       => $currentUser->id,
                ]);

            } else {

                $paidDays = $availableBalance;
                $lwpDays = $leaveDays - $availableBalance;

                $previousBalance = $availableBalance;
                $newBalance = 0.00;

                if ($balanceRecord) {

                    $balanceRecord->balance = 0.00;
                    $balanceRecord->save();
                }

                LeaveTransaction::create([
                    'user_id'          => $userId,
                    'leave_type_id'    => $leaveType->id,
                    'transaction_type' => 'debit',
                    'amount'           => $paidDays,
                    'previous_balance' => $previousBalance,
                    'current_balance'  => $newBalance,
                    'remarks'          => 'Leave Application Submitted (Partial LWP)',
                    'created_by'       => $currentUser->id,
                ]);
            }

        } else {

            if ($leaveType->paid) {
                $paidDays = $leaveDays;
            } else {
                $lwpDays = $leaveDays;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Create Leave Request
        |--------------------------------------------------------------------------
        |
        | created_by = Employee ID (existing ownership structure)
        | updated_by = Logged-in user / API caller
        |
        */

        $leaveRequest = LeaveRequest::create([
            'leave_type_id' => $leaveType->id,
            'duration'      => $duration,
            'start_date'    => $startDate->format('Y-m-d'),
            'end_date'      => $endDate->format('Y-m-d'),
            'leave_days'    => $leaveDays,
            'paid_days'     => $paidDays,
            'lwp_days'      => $lwpDays,
            'remarks'       => $request->input('remarks'),
            'status'        => 'submitted',
            'created_by'    => $userId,
            'updated_by'    => $currentUser->id,
        ]);

        DB::commit();

        /*
        |--------------------------------------------------------------------------
        | Leave Submitted Notification
        |--------------------------------------------------------------------------
        */

        try {

            $leaveRequest->load([
                'leaveType',
                'employee.manager'
            ]);

            $manager = $targetUser->manager;

            if ($manager) {

                $notificationTitle = 'New Leave Application Submitted';

                $notificationDescription =
                    $targetUser->name .
                    ' has submitted a leave request for ' .
                    $leaveRequest->leaveType->leave_name .
                    ' from ' .
                    $leaveRequest->start_date->format('d M Y') .
                    ' to ' .
                    $leaveRequest->end_date->format('d M Y') .
                    '.';

                $this->sendLeaveNotification(
                    $manager,
                    $notificationTitle,
                    $notificationDescription,
                    'submitted',
                    (int) $leaveRequest->id,
                    $targetUser->id
                );
            }

        } catch (Throwable $notificationEx) {

            Log::error('Leave submitted notification error', [
                'leave_request_id' => $leaveRequest->id,
                'message' => $notificationEx->getMessage(),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Send Leave Application Email
        |--------------------------------------------------------------------------
        */

        try {

            $targetUser->loadMissing('manager');
            $leaveRequest->loadMissing('leaveType');

            $tenantConfig =
                session('tenant_config.system_config')
                ?? session('tenant_config')
                ?? [];

            $attendanceNotificationEmail =
                $tenantConfig['attendance_notification_email'] ?? null;

            $managerEmail = $targetUser->manager?->email;

            if ($managerEmail || $attendanceNotificationEmail) {

                $toEmail = $managerEmail ?: $attendanceNotificationEmail;

                $cc = array_filter([
                    $targetUser->email,
                    $managerEmail ? $attendanceNotificationEmail : null,
                ]);

                $html = view(
                    'emails.attendance_module_template',
                    [
                        'model' => $leaveRequest,
                        'type' => 'leave',
                        'status' => 'submitted',
                        'tableData' => [
                            'Employee' => $targetUser->name,
                            'Status' => 'Submitted',
                            'Dates' =>
                                $leaveRequest->start_date->format('d M Y') .
                                ' to ' .
                                $leaveRequest->end_date->format('d M Y'),
                            'Duration' => ucfirst($leaveRequest->duration),
                            'Leave Type' =>
                                $leaveRequest->leaveType->leave_name ?? 'None',
                            'Remarks' => $leaveRequest->remarks ?? '-',
                        ],
                    ]
                )->render();

                app(MailService::class)->send(
                    $toEmail,
                    new AttendanceModuleMail(
                        $leaveRequest,
                        'leave',
                        'submitted'
                    ),
                    'New Leave Application Submitted by ' . $targetUser->name,
                    $html,
                    $cc
                );

                Log::info('Leave application email sent', [
                    'leave_request_id' => $leaveRequest->id,
                    'to' => $toEmail,
                    'cc' => $cc,
                ]);

            } else {

                Log::warning('Leave email skipped: No recipient found', [
                    'leave_request_id' => $leaveRequest->id,
                    'employee_id' => $targetUser->id,
                ]);
            }

        } catch (Throwable $mailEx) {

            Log::error('Leave application email failed', [
                'leave_request_id' => $leaveRequest->id,
                'message' => $mailEx->getMessage(),
                'file' => $mailEx->getFile(),
                'line' => $mailEx->getLine(),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Response
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'status'  => true,
            'message' => 'Leave applied successfully.',
            'data'    => $leaveRequest->load('leaveType'),
        ], 201);

    } catch (Exception $e) {

        DB::rollBack();

        return response()->json([
            'status'  => false,
            'message' => 'Failed to apply leave: ' . $e->getMessage(),
        ], 500);
    }
}


    /**
     * Leave History / Requests Listing for user.
     */
    public function leaveHistory(Request $request): JsonResponse
    {
        $currentUser = Auth::user();
        $targetUserId = $currentUser->id;

        if (
            $request->filled('user_id') &&
            $currentUser->hasAnyRole([
                'admin',
                'hr',
                'manager'
            ])
        ) {
            $targetUserId = intval(
                $request->input('user_id')
            );
        }

        $query = LeaveRequest::with([
            'leaveType',
            'employee:id,name,email'
        ])
            ->where(
                'created_by',
                $targetUserId
            );

        if ($request->filled('status')) {
            $status = strtolower(
                trim($request->input('status'))
            );

            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        if ($request->filled('year')) {
            $query->whereYear(
                'start_date',
                $request->input('year')
            );
        }

        if ($request->filled('month')) {
            $query->whereMonth(
                'start_date',
                $request->input('month')
            );
        }

        $perPage = $request->input(
            'per_page',
            15
        );

        $leaveRequests = $query
            ->latest('id')
            ->paginate($perPage);

        return response()->json([
            'status'  => true,
            'message' => 'Leave history fetched successfully.',
            'data'    => $leaveRequests,
        ], 200);
    }

    /**
     * GET /leave-requests
     *
     * Fetch leave requests for subordinates
     * where users.manager_id = auth_user_id.
     */
    public function leaveRequests(Request $request): JsonResponse
    {
        $currentUser = Auth::user();

        $query = LeaveRequest::with([
            'leaveType:id,leave_name,require_balance,paid,accrual',
            'employee:id,name,email,manager_id',
        ]);

        /*
         * Manager hierarchy filtering.
         */
        if (
            !$currentUser->hasRole('admin') &&
            !$currentUser->hasRole('hr')
        ) {
            $query->whereHas(
                'employee',
                function ($q) use ($currentUser) {
                    $q->where(
                        'manager_id',
                        $currentUser->id
                    );
                }
            );
        }

        /*
         * Status filter.
         */
        if ($request->filled('status')) {
            $status = strtolower(
                trim($request->input('status'))
            );

            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        /*
         * Specific subordinate user filter.
         */
        if ($request->filled('user_id')) {
            $query->where(
                'created_by',
                intval($request->input('user_id'))
            );
        }

        /*
         * Date & period filters.
         */
        if ($request->filled('month')) {
            $query->whereMonth(
                'start_date',
                intval($request->input('month'))
            );
        }

        if ($request->filled('year')) {
            $query->whereYear(
                'start_date',
                intval($request->input('year'))
            );
        }

        if ($request->filled('from_date')) {
            $query->whereDate(
                'start_date',
                '>=',
                $request->input('from_date')
            );
        }

        if ($request->filled('to_date')) {
            $query->whereDate(
                'end_date',
                '<=',
                $request->input('to_date')
            );
        }

        $perPage = intval(
            $request->input('per_page', 20)
        );

        $requests = $query
            ->latest('id')
            ->paginate($perPage);

        return response()->json([
            'status'  => true,
            'message' => 'Leave requests fetched successfully.',
            'data'    => $requests,
        ], 200);
    }

    /**
     * POST /leave-request/update-status
     *
     * Approve / Reject / Cancel Leave.
     */
    public function updateStatus(Request $request): JsonResponse
    {
        $currentUser = Auth::user();

        /*
         * Resolve leave request ID.
         */
        $leaveRequestId =
            $request->input('leaverequestid')
            ?? $request->input('leave_request_id')
            ?? $request->input('leaveRequestId')
            ?? $request->input('id');

        if (!$leaveRequestId) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed.',
                'errors'  => [
                    'leaverequestid' => [
                        'The leaverequestid parameter is required.'
                    ]
                ],
            ], 422);
        }

        /*
         * Resolve manager remark / reason.
         */
        $managerRemark =
            $request->input('manager remark')
            ?? $request->input('manager_remark')
            ?? $request->input('manager_remarks')
            ?? $request->input('managerRemark')
            ?? $request->input('remark')
            ?? $request->input('remarks')
            ?? $request->input('reason')
            ?? '';

        /*
         * Resolve status.
         */
        $rawStatus = strtolower(
            trim(
                (string) $request->input('status')
            )
        );

        $status = null;

        if (
            in_array(
                $rawStatus,
                [
                    'approved',
                    'approve',
                    'approbved'
                ]
            )
        ) {
            $status = 'approved';
        } elseif (
            in_array(
                $rawStatus,
                [
                    'rejected',
                    'reject'
                ]
            )
        ) {
            $status = 'rejected';
        } elseif (
            in_array(
                $rawStatus,
                [
                    'cancelled',
                    'cancel'
                ]
            )
        ) {
            $status = 'cancelled';
        }

        if (!$status) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed.',
                'errors'  => [
                    'status' => [
                        'The status must be approved, reject, or cancel.'
                    ]
                ],
            ], 422);
        }

        $leaveRequest = $this->getAccessibleLeaveRequest(
            (int) $leaveRequestId,
            $currentUser
        );

        if (!$leaveRequest) {
            return response()->json([
                'status'  => false,
                'message' =>
                    'Leave request not found or you do not have permission over this request.',
            ], 404);
        }

        /*
         * Role & status validation.
         */
        if (
            $status === 'approved' ||
            $status === 'rejected'
        ) {
            if (
                !$currentUser->hasAnyRole([
                    'admin',
                    'manager',
                    'hr'
                ])
            ) {
                return response()->json([
                    'status'  => false,
                    'message' =>
                        'Unauthorized. You do not have permission to review or update leave status.',
                ], 403);
            }

            if (
                strtolower($leaveRequest->status)
                !== 'submitted'
            ) {
                return response()->json([
                    'status'  => false,
                    'message' =>
                        "Only submitted leave requests can be updated. This request is currently '{$leaveRequest->status}'.",
                ], 422);
            }

            if (
                $status === 'rejected' &&
                trim($managerRemark) === ''
            ) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation failed.',
                    'errors'  => [
                        'manager remark' => [
                            'Manager remark is required when rejecting a leave request.'
                        ]
                    ],
                ], 422);
            }
        } elseif ($status === 'cancelled') {

            $isOwner =
                $leaveRequest->created_by ==
                $currentUser->id;

            $isManagerOrAdmin =
                $currentUser->hasAnyRole([
                    'admin',
                    'manager',
                    'hr'
                ]);

            if (
                !$isOwner &&
                !$isManagerOrAdmin
            ) {
                return response()->json([
                    'status'  => false,
                    'message' =>
                        'Unauthorized. You do not have permission to cancel this leave request.',
                ], 403);
            }

            if (
                !in_array(
                    strtolower($leaveRequest->status),
                    [
                        'submitted',
                        'rejected'
                    ]
                )
            ) {
                return response()->json([
                    'status'  => false,
                    'message' =>
                        "Only submitted or rejected leave requests can be cancelled. This request is currently '{$leaveRequest->status}'.",
                ], 422);
            }
        }

        DB::beginTransaction();

        try {

            /*
             * ============================================================
             * APPROVED
             * ============================================================
             */
            if ($status === 'approved') {

                /*
                 * If balance was not deducted on application
                 * (legacy request), deduct now.
                 */
                $leaveType = $leaveRequest->leaveType;

                $alreadyDeducted =
                    (
                        $leaveRequest->paid_days !== null &&
                        $leaveRequest->paid_days > 0
                    );

                if (
                    !$alreadyDeducted &&
                    $leaveType &&
                    $leaveType->require_balance &&
                    $leaveType->paid
                ) {
                    $durationDays = 0.5;

                    if (
                        strtolower(
                            $leaveRequest->duration
                        ) === 'full day'
                    ) {
                        $startDate = Carbon::parse(
                            $leaveRequest->start_date
                        );

                        $endDate = Carbon::parse(
                            $leaveRequest->end_date
                        );

                        $durationDays =
                            $startDate->diffInDays(
                                $endDate
                            ) + 1;
                    }

                    $balanceRecord =
                        LeaveBalance::where(
                            'leave_type_id',
                            $leaveRequest->leave_type_id
                        )
                            ->where(
                                'user_id',
                                $leaveRequest->created_by
                            )
                            ->lockForUpdate()
                            ->first();

                    $availableBalance =
                        $balanceRecord
                            ? (float) $balanceRecord->balance
                            : 0.00;

                    if (
                        $availableBalance <
                        $durationDays
                    ) {
                        DB::rollBack();

                        return response()->json([
                            'status'  => false,
                            'message' =>
                                'Employee has insufficient leave balance to approve this request.',
                        ], 422);
                    }

                    $previousBalance =
                        $availableBalance;

                    $newBalance =
                        $previousBalance -
                        (float) $durationDays;

                    if ($balanceRecord) {
                        $balanceRecord->balance =
                            $newBalance;

                        $balanceRecord->save();
                    }

                    LeaveTransaction::create([
                        'user_id'          =>
                            $leaveRequest->created_by,
                        'leave_type_id'    =>
                            $leaveRequest->leave_type_id,
                        'transaction_type' =>
                            'debit',
                        'amount'           =>
                            $durationDays,
                        'previous_balance' =>
                            $previousBalance,
                        'current_balance'  =>
                            $newBalance,
                        'remarks'          =>
                            'Leave Request Approved (ID: ' .
                            $leaveRequest->id .
                            ')',
                        'created_by'       =>
                            $currentUser->id,
                    ]);

                    $leaveRequest->paid_days =
                        $durationDays;
                }

                $leaveRequest->update([
                    'status' =>
                        'approved',
                    'manager_remarks' =>
                        $managerRemark ?: null,
                    'manager_action_at' =>
                        now(),
                    'updated_by' =>
                        $currentUser->id,
                ]);

                DB::commit();

                /*
                 * ========================================================
                 * LEAVE APPROVED NOTIFICATION
                 * ========================================================
                 *
                 * Notification goes to employee.
                 */
                try {
                    $employee =
                        $leaveRequest->employee;

                    if ($employee) {

                        $notificationTitle =
                            'Leave Request Approved';

                        $notificationDescription =
                            'Your leave request for ' .
                            (
                                $leaveRequest
                                    ->leaveType
                                    ->leave_name
                                ?? 'Leave'
                            ) .
                            ' from ' .
                            $leaveRequest
                                ->start_date
                                ->format('d M Y') .
                            ' to ' .
                            $leaveRequest
                                ->end_date
                                ->format('d M Y') .
                            ' has been approved.';

                        $this->sendLeaveNotification(
                            $employee,
                            $notificationTitle,
                            $notificationDescription,
                            'approved',
                            (int) $leaveRequest->id,
                            $currentUser->id
                        );
                    }
                } catch (Throwable $notificationEx) {
                    Log::error(
                        'Leave approved notification error',
                        [
                            'leave_request_id' =>
                                $leaveRequest->id,
                            'message' =>
                                $notificationEx->getMessage(),
                        ]
                    );
                }

                /*
                 * Send Leave Approved Email using tenant configuration.
                 */
                try {
                    $leaveRequest->loadMissing([
                        'leaveType',
                        'employee.manager',
                    ]);

                    $employee = $leaveRequest->employee;
                    $employeeEmail = $employee?->email;

                    // Read email settings from tenant configuration.
                    $tenantConfig = session('tenant_config.system_config')
                        ?? session('tenant_config')
                        ?? [];

                    $attendanceNotificationEmail =
                        $tenantConfig['attendance_notification_email'] ?? null;
                    $hrEmail = $tenantConfig['hr_email'] ?? null;
                    $accountsEmail = $tenantConfig['accounts_email'] ?? null;

                    $isUnpaid = $leaveRequest->leaveType
                        && (int) $leaveRequest->leaveType->paid === 0;

                    if ($employeeEmail || $attendanceNotificationEmail) {
                        $toEmail = $employeeEmail ?: $attendanceNotificationEmail;

                        $cc = array_filter([
                            $employeeEmail ? $attendanceNotificationEmail : null,
                            $currentUser?->email,
                        ]);

                        if ($isUnpaid) {
                            $cc = array_filter(array_merge($cc, [
                                $hrEmail,
                                $accountsEmail,
                                $employee?->manager?->email,
                            ]));
                        }

                        $html = view(
                            'emails.attendance_module_template',
                            [
                                'model' => $leaveRequest,
                                'type' => 'leave',
                                'status' => 'approved',
                                'tableData' => [
                                    'Employee' => $employee?->name ?? '-',
                                    'Status' => 'Approved',
                                    'Dates' =>
                                        $leaveRequest->start_date->format('d M Y') .
                                        ' to ' .
                                        $leaveRequest->end_date->format('d M Y'),
                                    'Duration' => ucfirst($leaveRequest->duration),
                                    'Leave Type' => $leaveRequest->leaveType?->leave_name ?? 'None',
                                    'Remarks' => $leaveRequest->remarks ?? '-',
                                    'Manager Remarks' => $managerRemark ?: '-',
                                ],
                            ]
                        )->render();

                        app(MailService::class)->send(
                            $toEmail,
                            new AttendanceModuleMail($leaveRequest, 'leave', 'approved'),
                            'Leave Request Approved',
                            $html,
                            $cc
                        );

                        Log::info('Leave approval email sent', [
                            'leave_request_id' => $leaveRequest->id,
                            'to' => $toEmail,
                            'cc' => $cc,
                        ]);

                        // Send a separate notification to Accounts for unpaid leave.
                        if ($isUnpaid && $accountsEmail) {
                            $htmlAccounts = view(
                                'emails.attendance_module_template',
                                [
                                    'model' => $leaveRequest,
                                    'type' => 'leave',
                                    'status' => 'approved_accounts',
                                    'tableData' => [
                                        'Employee' => $employee?->name ?? '-',
                                        'Email' => $employeeEmail ?? '-',
                                        'Leave Type' =>
                                            ($leaveRequest->leaveType?->leave_name ?? 'None') . ' (Unpaid)',
                                        'Duration' => ucfirst($leaveRequest->duration),
                                        'Start Date' => $leaveRequest->start_date
                                            ? $leaveRequest->start_date->format('d M Y')
                                            : '-',
                                        'End Date' => $leaveRequest->end_date
                                            ? $leaveRequest->end_date->format('d M Y')
                                            : '-',
                                        'Manager Remarks' => $managerRemark ?: '-',
                                    ],
                                ]
                            )->render();

                            app(MailService::class)->send(
                                $accountsEmail,
                                new AttendanceModuleMail(
                                    $leaveRequest,
                                    'leave',
                                    'approved_accounts'
                                ),
                                'Unpaid Leave Approved - ' . ($employee?->name ?? 'Employee'),
                                $htmlAccounts,
                                []
                            );
                        }
                    } else {
                        Log::warning('Leave approval email skipped: no recipient configured', [
                            'leave_request_id' => $leaveRequest->id,
                            'employee_email' => $employeeEmail,
                        ]);
                    }
                } catch (Throwable $mailEx) {
                    Log::error('Leave approval mail error', [
                        'leave_request_id' => $leaveRequest->id,
                        'message' => $mailEx->getMessage(),
                        'file' => $mailEx->getFile(),
                        'line' => $mailEx->getLine(),
                    ]);
                }

                return response()->json([
                    'status'  => true,
                    'message' =>
                        'Leave request approved successfully.',
                    'data' =>
                        $leaveRequest->fresh([
                            'leaveType',
                            'employee'
                        ]),
                ], 200);

            /*
             * ============================================================
             * REJECTED
             * ============================================================
             */
            } elseif ($status === 'rejected') {

                /*
                 * Restore deducted balance.
                 */
                $daysToRestore =
                    (float) (
                        $leaveRequest->paid_days ?? 0
                    );

                if (
                    $daysToRestore > 0 &&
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
                            ->lockForUpdate()
                            ->first();

                    $previousBalance =
                        $balanceRecord
                            ? (float) $balanceRecord->balance
                            : 0.00;

                    $newBalance =
                        $previousBalance +
                        $daysToRestore;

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
                                $currentUser->id,
                            'updated_by' =>
                                $currentUser->id,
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
                            'Leave Request Rejected (ID: ' .
                            $leaveRequest->id .
                            ') - Balance Restored',
                        'created_by' =>
                            $currentUser->id,
                    ]);
                }

                $leaveRequest->update([
                    'status' =>
                        'rejected',
                    'manager_remarks' =>
                        $managerRemark,
                    'manager_action_at' =>
                        now(),
                    'updated_by' =>
                        $currentUser->id,
                ]);

                DB::commit();

                /*
                 * ========================================================
                 * LEAVE REJECTED NOTIFICATION
                 * ========================================================
                 *
                 * Notification goes to employee.
                 */
                try {
                    $employee =
                        $leaveRequest->employee;

                    if ($employee) {

                        $notificationTitle =
                            'Leave Request Rejected';

                        $notificationDescription =
                            'Your leave request for ' .
                            (
                                $leaveRequest
                                    ->leaveType
                                    ->leave_name
                                ?? 'Leave'
                            ) .
                            ' from ' .
                            $leaveRequest
                                ->start_date
                                ->format('d M Y') .
                            ' to ' .
                            $leaveRequest
                                ->end_date
                                ->format('d M Y') .
                            ' has been rejected.';

                        if (
                            trim($managerRemark) !== ''
                        ) {
                            $notificationDescription .=
                                ' Reason: ' .
                                $managerRemark;
                        }

                        $this->sendLeaveNotification(
                            $employee,
                            $notificationTitle,
                            $notificationDescription,
                            'rejected',
                            (int) $leaveRequest->id,
                            $currentUser->id
                        );
                    }
                } catch (Throwable $notificationEx) {
                    Log::error(
                        'Leave rejected notification error',
                        [
                            'leave_request_id' =>
                                $leaveRequest->id,
                            'message' =>
                                $notificationEx->getMessage(),
                        ]
                    );
                }

                /*
                 * Send Leave Rejected Email using tenant configuration.
                 */
                try {
                    $leaveRequest->loadMissing([
                        'leaveType',
                        'employee.manager',
                    ]);

                    $employee = $leaveRequest->employee;
                    $employeeEmail = $employee?->email;

                    // Read email settings from tenant configuration.
                    $tenantConfig = session('tenant_config.system_config')
                        ?? session('tenant_config')
                        ?? [];

                    $attendanceNotificationEmail =
                        $tenantConfig['attendance_notification_email'] ?? null;
                    $hrEmail = $tenantConfig['hr_email'] ?? null;
                    $accountsEmail = $tenantConfig['accounts_email'] ?? null;

                    $isUnpaid = $leaveRequest->leaveType
                        && (int) $leaveRequest->leaveType->paid === 0;

                    if ($employeeEmail || $attendanceNotificationEmail) {
                        $toEmail = $employeeEmail ?: $attendanceNotificationEmail;

                        $cc = array_filter([
                            $employeeEmail ? $attendanceNotificationEmail : null,
                            $currentUser?->email,
                        ]);

                        if ($isUnpaid) {
                            $cc = array_filter(array_merge($cc, [
                                $hrEmail,
                                $accountsEmail,
                            ]));
                        }

                        $html = view(
                            'emails.attendance_module_template',
                            [
                                'model' => $leaveRequest,
                                'type' => 'leave',
                                'status' => 'rejected',
                                'tableData' => [
                                    'Employee' => $employee?->name ?? '-',
                                    'Status' => 'Rejected',
                                    'Dates' =>
                                        $leaveRequest->start_date->format('d M Y') .
                                        ' to ' .
                                        $leaveRequest->end_date->format('d M Y'),
                                    'Duration' => ucfirst($leaveRequest->duration),
                                    'Leave Type' => $leaveRequest->leaveType?->leave_name ?? 'None',
                                    'Remarks' => $leaveRequest->remarks ?? '-',
                                    'Manager Remarks' => $managerRemark ?: '-',
                                ],
                            ]
                        )->render();

                        app(MailService::class)->send(
                            $toEmail,
                            new AttendanceModuleMail($leaveRequest, 'leave', 'rejected'),
                            'Leave Request Rejected',
                            $html,
                            $cc
                        );

                        Log::info('Leave rejection email sent', [
                            'leave_request_id' => $leaveRequest->id,
                            'to' => $toEmail,
                            'cc' => $cc,
                        ]);
                    } else {
                        Log::warning('Leave rejection email skipped: no recipient configured', [
                            'leave_request_id' => $leaveRequest->id,
                            'employee_email' => $employeeEmail,
                        ]);
                    }
                } catch (Throwable $mailEx) {
                    Log::error('Leave rejection mail error', [
                        'leave_request_id' => $leaveRequest->id,
                        'message' => $mailEx->getMessage(),
                        'file' => $mailEx->getFile(),
                        'line' => $mailEx->getLine(),
                    ]);
                }

                return response()->json([
                    'status'  => true,
                    'message' =>
                        'Leave request rejected successfully.',
                    'data' =>
                        $leaveRequest->fresh([
                            'leaveType',
                            'employee'
                        ]),
                ], 200);

            /*
             * ============================================================
             * CANCELLED
             * ============================================================
             */
            } elseif ($status === 'cancelled') {

                /*
                 * Restore deducted balance.
                 */
                $daysToRestore =
                    (float) (
                        $leaveRequest->paid_days ?? 0
                    );

                if (
                    $daysToRestore > 0 &&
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
                            ->lockForUpdate()
                            ->first();

                    $previousBalance =
                        $balanceRecord
                            ? (float) $balanceRecord->balance
                            : 0.00;

                    $newBalance =
                        $previousBalance +
                        $daysToRestore;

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
                                $currentUser->id,
                            'updated_by' =>
                                $currentUser->id,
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
                            'Leave Request Cancelled (ID: ' .
                            $leaveRequest->id .
                            ') - Balance Restored',
                        'created_by' =>
                            $currentUser->id,
                    ]);
                }

                $leaveRequest->update([
                    'status' =>
                        'cancelled',
                    'manager_remarks' =>
                        $managerRemark
                        ?: $leaveRequest->manager_remarks,
                    'updated_by' =>
                        $currentUser->id,
                ]);

                DB::commit();

                return response()->json([
                    'status'  => true,
                    'message' =>
                        'Leave request cancelled successfully.',
                    'data' =>
                        $leaveRequest->fresh([
                            'leaveType',
                            'employee'
                        ]),
                ], 200);
            }

        } catch (Exception $e) {

            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' =>
                    'Failed to update leave request status: ' .
                    $e->getMessage(),
            ], 500);
        }
    }
}