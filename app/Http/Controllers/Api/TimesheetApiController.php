<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use App\Models\Project;
use App\Models\Activity;
use App\Models\SubActivity;
use App\Models\Timesheet;
use App\Models\TimesheetEntry;
use App\Models\AttendanceMetric;
use App\Models\Customer;
use App\Mail\TimesheetSubmittedMail;
use App\Mail\TimesheetStatusMail;
use App\Services\MailService;

class TimesheetApiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | API 1: CREATE TIMESHEET
    |--------------------------------------------------------------------------
    | POST /api/v1/timesheets
    */

    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'week_start'   => 'required|date_format:Y-m-d',
            'week_end'     => 'required|date_format:Y-m-d|after_or_equal:week_start',
            'user_remarks' => 'nullable|string',
            'tasks'        => 'required|array|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $userId = Auth::id();

        try {
            return DB::transaction(function () use ($request, $userId) {

                $existing = Timesheet::where('user_id', $userId)
                    ->whereDate('week_start', $request->week_start)
                    ->first();

                if ($existing) {
                    return response()->json([
                        'status'  => false,
                        'message' => 'Timesheet already exists for this week.',
                        'data'    => [
                            'timesheet_id' => $existing->id,
                        ],
                    ], 409);
                }

                $timesheet = Timesheet::create([
                    'user_id'       => $userId,
                    'week_start'    => $request->week_start,
                    'week_end'      => $request->week_end,
                    'total_hours'   => 0,
                    'total_minutes' => 0,
                    'total_time'    => 0.00,
                    'user_remarks'  => $request->user_remarks,
                    'status'        => 'draft',
                    'created_by'    => $userId,
                    'updated_by'    => $userId,
                ]);

                $this->saveEntries(
                    $timesheet,
                    $request->tasks,
                    $userId
                );

                $this->updateTimesheetTotal($timesheet);

                $timesheet->load([
                    'entries.subActivity.activity',
                    'entries.customer',
                ]);

                return response()->json([
                    'status'  => true,
                    'message' => 'Timesheet created successfully.',
                    'data'    => $timesheet,
                ], 201);
            });

        } catch (ValidationException $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed.',
                'errors'  => $e->errors(),
            ], 422);

        } catch (\Throwable $e) {
            Log::error('Timesheet API create failed.', $this->exceptionLogContext($e, [
                'user_id' => $userId,
                'week_start' => $request->week_start,
                'week_end' => $request->week_end,
            ]));
            return response()->json([
                'status' => false,
                'message' => 'Unable to create timesheet. Check laravel.log for details.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | API 2: EDIT / UPDATE / SAVE / SUBMIT / APPROVE / REJECT
    |--------------------------------------------------------------------------
    | POST /api/v1/timesheets/{id}/edit
    */

    public function edit(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'action'          => 'required|in:edit,update,save,submit,approve,reject',
            'user_remarks'    => 'nullable|string',
            'manager_remarks' => 'nullable|string|max:500',
            'tasks'           => 'sometimes|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $action = $request->action;
        $loggedInUserId = Auth::id();

        $timesheet = Timesheet::with([
            'user',
            'manager',
            'entries.subActivity.activity',
            'entries.customer',
        ])->find($id);

        if (!$timesheet) {
            return response()->json([
                'status'  => false,
                'message' => 'Timesheet not found.',
            ], 404);
        }


        /*
        |--------------------------------------------------------------------------
        | EDIT: FETCH TIMESHEET
        |--------------------------------------------------------------------------
        */

        if ($action === 'edit') {

            if ((int) $timesheet->user_id !== (int) $loggedInUserId) {
                return response()->json([
                    'status'  => false,
                    'message' => 'You are not authorized to view this timesheet.',
                ], 403);
            }

            return $this->editResponse($timesheet);
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE / SAVE
        |--------------------------------------------------------------------------
        */

        if (in_array($action, ['update', 'save'])) {

            if ((int) $timesheet->user_id !== (int) $loggedInUserId) {
                return response()->json([
                    'status'  => false,
                    'message' => 'You are not authorized to update this timesheet.',
                ], 403);
            }

            if (!in_array($timesheet->status, ['draft', 'rejected'])) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Only draft or rejected timesheets can be updated.',
                ], 422);
            }

            $validator = Validator::make($request->all(), [
                'week_start'   => 'sometimes|required|date_format:Y-m-d',
                'week_end'     => 'sometimes|required|date_format:Y-m-d',
                'user_remarks' => 'sometimes|nullable|string',
                'tasks'        => 'required|array|min:1',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation failed.',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            try {
                return DB::transaction(function () use (
                    $request,
                    $timesheet,
                    $loggedInUserId,
                    $action
                ) {

                    $timesheet->update([
                        'week_start' => $request->week_start
                            ?? $timesheet->week_start,

                        'week_end' => $request->week_end
                            ?? $timesheet->week_end,

                        'user_remarks' => $request->has('user_remarks')
                            ? $request->user_remarks
                            : $timesheet->user_remarks,

                        'status'     => 'draft',
                        'updated_by' => $loggedInUserId,
                    ]);

                    // Delete old entries and insert updated entries
                    $timesheet->entries()->delete();

                    $this->saveEntries(
                        $timesheet,
                        $request->tasks,
                        $loggedInUserId
                    );

                    $this->updateTimesheetTotal($timesheet);

                    $timesheet->load([
                        'entries.subActivity.activity',
                        'entries.customer',
                    ]);

                    return response()->json([
                        'status'  => true,
                        'message' => $action === 'save'
                            ? 'Timesheet saved successfully.'
                            : 'Timesheet updated successfully.',
                        'data' => $timesheet,
                    ]);
                });

            } catch (ValidationException $e) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation failed.',
                    'errors'  => $e->errors(),
                ], 422);

            } catch (\Throwable $e) {
                Log::error('Timesheet API update/save failed.', $this->exceptionLogContext($e, [
                    'timesheet_id' => $timesheet->id,
                    'user_id' => $loggedInUserId,
                    'action' => $action,
                ]));
                return response()->json([
                    'status' => false,
                    'message' => 'Unable to update timesheet. Check laravel.log for details.',
                    'error' => $e->getMessage(),
                ], 500);
            }
        }


        /*
        |--------------------------------------------------------------------------
        | SUBMIT TIMESHEET
        |--------------------------------------------------------------------------
        */

        if ($action === 'submit') {

            if ((int) $timesheet->user_id !== (int) $loggedInUserId) {
                return response()->json([
                    'status'  => false,
                    'message' => 'You are not authorized to submit this timesheet.',
                ], 403);
            }

            if (!in_array($timesheet->status, ['draft', 'rejected'])) {
                return response()->json([
                    'status'  => false,
                    'message' => 'This timesheet cannot be submitted in its current status.',
                ], 422);
            }

            $entries = $timesheet->entries()->get();

            if ($entries->isEmpty()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Please add timesheet entries before submitting.',
                ], 422);
            }

            // Contractors can submit effort beyond attendance hours.
            // Keep the existing attendance restriction for all other users.
            if (!Auth::user()->hasRole('contractor')) {
                $dailyTotals = $entries->groupBy('work_date');

                foreach ($dailyTotals as $date => $dateEntries) {

                    $submittedMinutes = $dateEntries->sum(function ($entry) {
                        return ((int) $entry->hours * 60)
                            + (int) $entry->minutes;
                    });

                    $attendance = AttendanceMetric::where('user_id', $loggedInUserId)
                        ->whereDate('date', $date)
                        ->first();

                    if ($attendance) {
                        $allowedMinutes = (int) round(
                            ((float) $attendance->avg_hours) * 60
                        );

                        if ($submittedMinutes > $allowedMinutes) {
                            return response()->json([
                                'status'  => false,
                                'message' => "Submitted hours exceed attendance hours for {$date}.",
                                'data'    => [
                                    'date'              => $date,
                                    'submitted_minutes' => $submittedMinutes,
                                    'allowed_minutes'   => $allowedMinutes,
                                ],
                            ], 422);
                        }
                    }
                }
            }

            $timesheet->update([
                'status'             => 'submitted',
                'user_submission_at' => now(),
                'updated_by'         => $loggedInUserId,
            ]);

            // Notify the assigned manager after successful submission.
            $timesheet->loadMissing(['user.manager', 'entries.subActivity.activity', 'entries.customer']);
            $this->sendTimesheetSubmittedEmail($timesheet);

            $timesheet->load([
                'entries.subActivity.activity',
                'entries.customer',
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Timesheet submitted successfully.',
                'data'    => $timesheet,
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | APPROVE TIMESHEET
        |--------------------------------------------------------------------------
        */

        if ($action === 'approve') {

            if (
                !$timesheet->user ||
                (int) $timesheet->user->manager_id !== (int) $loggedInUserId
            ) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Only the assigned manager can approve this timesheet.',
                ], 403);
            }

            if ($timesheet->status !== 'submitted') {
                return response()->json([
                    'status'  => false,
                    'message' => 'Only submitted timesheets can be approved.',
                ], 422);
            }

            $timesheet->update([
                'status'            => 'approved',
                'manager_id'        => $loggedInUserId,
                'manager_action_at' => now(),
                'manager_remarks'   => $request->manager_remarks,
                'updated_by'        => $loggedInUserId,
            ]);

            // Notify the employee after approval.
            $timesheet->loadMissing(['user.manager', 'entries.subActivity.activity', 'entries.customer']);
            $this->sendTimesheetStatusEmail($timesheet, 'approved');

            return response()->json([
                'status'  => true,
                'message' => 'Timesheet approved successfully.',
                'data'    => $timesheet->fresh()->load([
                    'entries.subActivity.activity',
                    'entries.customer',
                ]),
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | REJECT TIMESHEET
        |--------------------------------------------------------------------------
        */

        if ($action === 'reject') {

            if (
                !$timesheet->user ||
                (int) $timesheet->user->manager_id !== (int) $loggedInUserId
            ) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Only the assigned manager can reject this timesheet.',
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'manager_remarks' => 'required|string|min:5|max:500',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Rejection remarks are required.',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            if ($timesheet->status !== 'submitted') {
                return response()->json([
                    'status'  => false,
                    'message' => 'Only submitted timesheets can be rejected.',
                ], 422);
            }

            $timesheet->update([
                'status'            => 'rejected',
                'manager_id'        => $loggedInUserId,
                'manager_action_at' => now(),
                'manager_remarks'   => $request->manager_remarks,
                'updated_by'        => $loggedInUserId,
            ]);

            // Notify the employee after rejection.
            $timesheet->loadMissing(['user.manager', 'entries.subActivity.activity', 'entries.customer']);
            $this->sendTimesheetStatusEmail($timesheet, 'rejected');

            return response()->json([
                'status'  => true,
                'message' => 'Timesheet rejected successfully.',
                'data'    => $timesheet->fresh()->load([
                    'entries.subActivity.activity',
                    'entries.customer',
                ]),
            ]);
        }

        return response()->json([
            'status'  => false,
            'message' => 'Invalid action.',
        ], 422);
    }


    // /*
    // |--------------------------------------------------------------------------
    // | SAVE TIMESHEET ENTRIES
    // |--------------------------------------------------------------------------
    // */

    /*
    |--------------------------------------------------------------------------
    | TIMESHEET EMAIL NOTIFICATIONS
    |--------------------------------------------------------------------------
    */


    private function sendTimesheetSubmittedEmail(Timesheet $timesheet): void
    {
        $context = ['timesheet_id' => $timesheet->id, 'employee_id' => $timesheet->user_id, 'action' => 'submitted'];
        try {
            $timesheet->loadMissing(['user.manager']);
            $employee = $timesheet->user;
            $managerEmail = $employee?->manager?->email;

            if (!$employee || !$managerEmail) {
                Log::warning('Timesheet submission email skipped: employee or manager email missing.', $context + [
                    'employee_exists' => (bool) $employee,
                    'manager_id' => $employee?->manager_id,
                    'employee_email' => $employee?->email,
                ]);
                return;
            }

            $html = view('emails.timesheet-submitted', ['timesheet' => $timesheet])->render();
            $cc = array_values(array_unique(array_filter([$employee->email, 'timesheet.notify@unibs.in'])));
            Log::info('Timesheet submission email send attempt.', $context + [
                'to' => $managerEmail, 'cc' => $cc,
                'mail_class' => TimesheetSubmittedMail::class, 'view' => 'emails.timesheet-submitted',
            ]);

            $result = app(MailService::class)->send(
                $managerEmail, new TimesheetSubmittedMail($timesheet),
                'Timesheet Submitted - ' . ($employee->name ?? 'Employee'), $html, $cc, []
            );

            if ($result === false) {
                Log::error('Timesheet submission MailService returned false.', $context + [
                    'to' => $managerEmail, 'cc' => $cc,
                ]);
            } else {
                Log::info('Timesheet submission email send call completed.', $context + [
                    'to' => $managerEmail, 'cc' => $cc,
                    'result_type' => get_debug_type($result),
                    'result' => is_scalar($result) || $result === null ? $result : null,
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Timesheet submission email failed.', $this->exceptionLogContext($e, $context));
        }
    }

    private function sendTimesheetStatusEmail(Timesheet $timesheet, string $status): void
    {
        $context = ['timesheet_id' => $timesheet->id, 'employee_id' => $timesheet->user_id, 'action' => $status];
        try {
            $timesheet->loadMissing(['user.manager']);
            $employee = $timesheet->user;
            $employeeEmail = $employee?->email;

            if (!$employee || !$employeeEmail) {
                Log::warning('Timesheet status email skipped: employee email missing.', $context + [
                    'employee_exists' => (bool) $employee,
                    'manager_id' => $employee?->manager_id,
                ]);
                return;
            }

            $html = view('emails.timesheet-status', ['timesheet' => $timesheet])->render();
            $cc = array_values(array_unique(array_filter([$employee?->manager?->email, 'timesheet.notify@unibs.in'])));
            Log::info('Timesheet status email send attempt.', $context + [
                'to' => $employeeEmail, 'cc' => $cc,
                'mail_class' => TimesheetStatusMail::class, 'view' => 'emails.timesheet-status',
            ]);

            $result = app(MailService::class)->send(
                $employeeEmail, new TimesheetStatusMail($timesheet),
                'Timesheet ' . ucfirst($status) . ' - ' . ($employee->name ?? 'Employee'), $html, $cc, []
            );

            if ($result === false) {
                Log::error('Timesheet status MailService returned false.', $context + [
                    'to' => $employeeEmail, 'cc' => $cc,
                ]);
            } else {
                Log::info('Timesheet status email send call completed.', $context + [
                    'to' => $employeeEmail, 'cc' => $cc,
                    'result_type' => get_debug_type($result),
                    'result' => is_scalar($result) || $result === null ? $result : null,
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Timesheet status email failed.', $this->exceptionLogContext($e, $context));
        }
    }

    private function exceptionLogContext(\Throwable $e, array $context = []): array
    {
        return array_merge($context, [
            'exception' => get_class($e), 'error' => $e->getMessage(),
            'file' => $e->getFile(), 'line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
        ]);
    }

    private function saveEntries($timesheet, array $tasks, $userId)
    {
        $model = new TimesheetEntry();
        $table = $model->getTable();
        $connection = $model->getConnection();
        $hasTaskIdColumn = $connection->getSchemaBuilder()->hasColumn($table, 'task_id');

        Log::info('Timesheet entries saving started.', [
            'timesheet_id' => $timesheet->id, 'user_id' => $userId,
            'table' => $table, 'connection' => $model->getConnectionName(),
            'task_id_column_exists' => $hasTaskIdColumn,
        ]);

        if (!$hasTaskIdColumn) {
            Log::critical('task_id column missing from timesheet entries table.', [
                'timesheet_id' => $timesheet->id, 'table' => $table,
                'connection' => $model->getConnectionName(),
            ]);
            throw new \RuntimeException("Column task_id does not exist in {$table}.");
        }

        foreach ($tasks as $date => $rows) {
            if (!Carbon::hasFormat($date, 'Y-m-d')) {
                throw ValidationException::withMessages(['tasks' => ["Invalid work date: {$date}"]]);
            }
            if (!is_array($rows)) {
                throw ValidationException::withMessages(['tasks' => ["Invalid task data for {$date}."]]);
            }

            $hours = $rows['hours'] ?? [];
            $minutes = $rows['minutes'] ?? [];
            $subActivityIds = $rows['sub_activity_id'] ?? [];
            $taskIds = $rows['task_id'] ?? [];
            $customerIds = $rows['customer_id'] ?? [];
            $requestIds = $rows['request_id'] ?? [];
            $descriptions = $rows['description'] ?? [];

            foreach ([
                'hours' => $hours, 'minutes' => $minutes, 'sub_activity_id' => $subActivityIds,
                'task_id' => $taskIds, 'customer_id' => $customerIds,
                'request_id' => $requestIds, 'description' => $descriptions,
            ] as $field => $value) {
                if (!is_array($value)) {
                    throw ValidationException::withMessages(["tasks.{$date}.{$field}" => ['This field must be an array.']]);
                }
            }

            Log::debug('Task IDs received in timesheet API payload.', [
                'timesheet_id' => $timesheet->id, 'work_date' => $date, 'task_ids' => $taskIds,
            ]);

            foreach ($hours as $index => $hour) {
                $minute = $minutes[$index] ?? 0;
                $subActivityId = $subActivityIds[$index] ?? null;
                $taskId = $taskIds[$index] ?? null;
                $customerId = $customerIds[$index] ?? null;
                $requestId = $requestIds[$index] ?? null;
                $description = $descriptions[$index] ?? null;

                if (!is_numeric($hour) || $hour < 0 || $hour > 24) {
                    throw ValidationException::withMessages(["tasks.{$date}.hours.{$index}" => ['Hours must be between 0 and 24.']]);
                }
                if (!is_numeric($minute) || $minute < 0 || $minute > 59) {
                    throw ValidationException::withMessages(["tasks.{$date}.minutes.{$index}" => ['Minutes must be between 0 and 59.']]);
                }
                if ($taskId !== null && (!filter_var($taskId, FILTER_VALIDATE_INT) || (int) $taskId < 1)) {
                    Log::warning('Invalid task_id in timesheet request.', [
                        'timesheet_id' => $timesheet->id, 'date' => $date,
                        'row_index' => $index, 'task_id_received' => $taskId,
                    ]);
                    throw ValidationException::withMessages(["tasks.{$date}.task_id.{$index}" => ['Task ID must be a valid positive integer.']]);
                }
                if ($taskId === null) {
                    Log::warning('task_id missing for timesheet row; null will be saved.', [
                        'timesheet_id' => $timesheet->id, 'date' => $date,
                        'row_index' => $index, 'task_ids_received' => $taskIds,
                    ]);
                }

                $subActivityExists = DB::connection('tenant')->table('sub_activities')
                    ->where('id', $subActivityId)->where('status', 'active')->exists();
                if (!$subActivityId || !$subActivityExists) {
                    throw ValidationException::withMessages([
                        "tasks.{$date}.sub_activity_id.{$index}" => ['Please select a valid active sub activity.'],
                    ]);
                }

                if ($customerId) {
                    $customerExists = Customer::where('id', $customerId)->where('status', 'active')->exists();
                    if (!$customerExists) {
                        throw ValidationException::withMessages([
                            "tasks.{$date}.customer_id.{$index}" => ['Please select a valid active customer.'],
                        ]);
                    }
                    if (Auth::user()->hasRole('contractor')) {
                        $mapped = DB::table('customer_contractor_mappings')
                            ->where('contractor_id', $userId)->where('customer_id', $customerId)->exists();
                        if (!$mapped) {
                            throw ValidationException::withMessages([
                                "tasks.{$date}.customer_id.{$index}" => ['You are not mapped to the selected customer.'],
                            ]);
                        }
                    }
                }

                try {
                    $entry = new TimesheetEntry();
                    $entry->forceFill([
                        'timesheet_id' => $timesheet->id, 'work_date' => $date,
                        'sub_activity_id' => $subActivityId, 'task_id' => $taskId,
                        'hours' => (int) $hour, 'minutes' => (int) $minute,
                        'remarks' => $description, 'customer_id' => $customerId,
                        'request_id' => $requestId, 'created_by' => $userId, 'updated_by' => $userId,
                    ]);

                    Log::debug('Saving timesheet entry row.', [
                        'timesheet_id' => $timesheet->id, 'date' => $date,
                        'row_index' => $index, 'task_id_to_save' => $taskId,
                    ]);

                    $entry->save();
                    $entry->refresh();

                    if ((string) $entry->task_id !== (string) $taskId) {
                        Log::error('task_id mismatch after database insert.', [
                            'timesheet_id' => $timesheet->id, 'entry_id' => $entry->id,
                            'task_id_sent' => $taskId, 'task_id_read_back' => $entry->task_id,
                            'table' => $table,
                        ]);
                        throw new \RuntimeException("task_id was not persisted for entry {$entry->id}.");
                    }

                    Log::info('Timesheet entry saved and task_id verified.', [
                        'timesheet_id' => $timesheet->id, 'entry_id' => $entry->id,
                        'date' => $date, 'row_index' => $index,
                        'task_id_sent' => $taskId, 'task_id_saved' => $entry->task_id,
                        'table' => $table,
                    ]);
                } catch (\Throwable $e) {
                    Log::error('Timesheet entry insert failed.', $this->exceptionLogContext($e, [
                        'timesheet_id' => $timesheet->id, 'date' => $date,
                        'row_index' => $index, 'task_id_received' => $taskId,
                        'table' => $table, 'connection' => $model->getConnectionName(),
                    ]));
                    throw $e;
                }
            }
        }

        Log::info('Timesheet entries saving completed.', ['timesheet_id' => $timesheet->id]);
    }

    private function updateTimesheetTotal($timesheet)
    {
        $entries = $timesheet->entries()->get();

        $totalMinutes = $entries->sum(function ($entry) {
            return ((int) $entry->hours * 60)
                + (int) $entry->minutes;
        });

        $totalHours = intdiv($totalMinutes, 60);
        $remainingMinutes = $totalMinutes % 60;

        // DECIMAL(4,2): 4 hours 30 minutes = 4.50
        $decimalTime = number_format($totalMinutes / 60, 2, '.', '');

        $timesheet->update([
            'total_hours'   => $totalHours,
            'total_minutes' => $remainingMinutes,
            'total_time'    => $decimalTime,
        ]);
    }


    // /*
    // |--------------------------------------------------------------------------
    // | EDIT API RESPONSE
    // |--------------------------------------------------------------------------
    // */

    private function editResponse($timesheet)
    {
        $groupedTasks = [];

        foreach ($timesheet->entries as $entry) {

            $date = Carbon::parse($entry->work_date)->format('Y-m-d');

            $subActivity = $entry->subActivity;
            $activity = $subActivity?->activity;

            if (!isset($groupedTasks[$date])) {
                $groupedTasks[$date] = [
                    'id'                => [],
                    'activity_id'       => [],
                    'activity_name'     => [],
                    'sub_activity_id'   => [],
                    'sub_activity_name' => [],
                    'task_id'            => [],
                    'customer_id'       => [],
                    'request_id'        => [],
                    'hours'             => [],
                    'minutes'           => [],
                    'description'       => [],
                ];
            }

            $groupedTasks[$date]['id'][] = $entry->id;

            $groupedTasks[$date]['activity_id'][] =
                $activity?->id;

            $groupedTasks[$date]['activity_name'][] =
                $activity?->name;

            $groupedTasks[$date]['sub_activity_id'][] =
                $subActivity?->id;

            $groupedTasks[$date]['sub_activity_name'][] =
                $subActivity?->name;

            $groupedTasks[$date]['task_id'][] =
                $entry->task_id;

            $groupedTasks[$date]['customer_id'][] =
                $entry->customer_id;

            $groupedTasks[$date]['request_id'][] =
                $entry->request_id;

            $groupedTasks[$date]['hours'][] =
                $entry->hours;

            $groupedTasks[$date]['minutes'][] =
                $entry->minutes;

            $groupedTasks[$date]['description'][] =
                $entry->remarks;
        }

        return response()->json([
            'status'  => true,
            'message' => 'Timesheet details fetched successfully.',
            'data'    => [
                'timesheet' => $timesheet,
                'tasks'     => $groupedTasks,
            ],
        ]);
    }
    
    
//     public function edit(Request $request, $id)
// {
//     $loggedInUserId = Auth::id();

//     // 1. Common validation
//     $validator = Validator::make($request->all(), [
//         'action'          => 'required|in:edit,update,save,submit,approve,reject',
//         'user_remarks'    => 'nullable|string',
//         'manager_remarks' => 'nullable|string|max:500',
//         'tasks'           => 'sometimes|array',
//     ]);

//     if ($validator->fails()) {
//         return response()->json([
//             'status'  => false,
//             'message' => 'Validation failed.',
//             'errors'  => $validator->errors(),
//         ], 422);
//     }

//     $action = $request->action;

//     // 2. Fetch timesheet
//     $timesheet = Timesheet::with([
//         'user',
//         'manager',
//         'entries.subActivity.activity',
//         'entries.customer',
//     ])->find($id);

//     if (!$timesheet) {
//         return response()->json([
//             'status'  => false,
//             'message' => 'Timesheet not found.',
//         ], 404);
//     }

//     // Check owner and assigned manager
//     $isOwner = (int) $timesheet->user_id === (int) $loggedInUserId;

//     $isAssignedManager = $timesheet->user
//         && (int) $timesheet->user->manager_id === (int) $loggedInUserId;

//     /*
//     |--------------------------------------------------------------------------
//     | 3. EDIT - Employee and assigned manager can view
//     |--------------------------------------------------------------------------
//     */

//     if ($action === 'edit') {

//         // Employee can view own timesheet.
//         // Assigned manager can view submitted timesheet.
//         if (
//             !$isOwner &&
//             !($isAssignedManager && $timesheet->status === 'submitted')
//         ) {
//             return response()->json([
//                 'status'  => false,
//                 'message' => 'You are not authorized to view this timesheet.',
//             ], 403);
//         }

//         return $this->editResponse($timesheet);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | 4. UPDATE / SAVE - Employee only
//     |--------------------------------------------------------------------------
//     */

//     if (in_array($action, ['update', 'save'])) {

//         if (!$isOwner) {
//             return response()->json([
//                 'status'  => false,
//                 'message' => 'Only the employee can update this timesheet.',
//             ], 403);
//         }

//         if (!in_array($timesheet->status, ['draft', 'rejected'])) {
//             return response()->json([
//                 'status'  => false,
//                 'message' => 'Only draft or rejected timesheets can be updated.',
//             ], 422);
//         }

//         $validator = Validator::make($request->all(), [
//             'week_start'   => 'sometimes|required|date_format:Y-m-d',
//             'week_end'     => 'sometimes|required|date_format:Y-m-d',
//             'user_remarks' => 'sometimes|nullable|string',
//             'tasks'        => 'required|array|min:1',
//         ]);

//         if ($validator->fails()) {
//             return response()->json([
//                 'status'  => false,
//                 'message' => 'Validation failed.',
//                 'errors'  => $validator->errors(),
//             ], 422);
//         }

//         // Validate effective week dates
//         $weekStart = $request->week_start ?? $timesheet->week_start;
//         $weekEnd = $request->week_end ?? $timesheet->week_end;

//         if (Carbon::parse($weekEnd)->lt(Carbon::parse($weekStart))) {
//             return response()->json([
//                 'status'  => false,
//                 'message' => 'Week end must be after or equal to week start.',
//             ], 422);
//         }

//         try {

//             return DB::transaction(function () use (
//                 $request,
//                 $timesheet,
//                 $loggedInUserId,
//                 $action,
//                 $weekStart,
//                 $weekEnd
//             ) {

//                 $timesheet->update([
//                     'week_start' => $weekStart,
//                     'week_end'   => $weekEnd,

//                     'user_remarks' => $request->has('user_remarks')
//                         ? $request->user_remarks
//                         : $timesheet->user_remarks,

//                     'status'            => 'draft',
//                     'manager_remarks'   => null,
//                     'manager_action_at' => null,
//                     'user_submission_at' => null,
//                     'updated_by'        => $loggedInUserId,
//                 ]);

//                 // Replace old entries with complete submitted task list
//                 $timesheet->entries()->delete();

//                 $this->saveEntries(
//                     $timesheet,
//                     $request->tasks,
//                     $loggedInUserId
//                 );

//                 // Calculate total hours, minutes and decimal time
//                 $this->updateTimesheetTotal($timesheet);

//                 $timesheet->load([
//                     'entries.subActivity.activity',
//                     'entries.customer',
//                 ]);

//                 return response()->json([
//                     'status'  => true,
//                     'message' => $action === 'save'
//                         ? 'Timesheet saved successfully as draft.'
//                         : 'Timesheet updated successfully.',
//                     'data' => $timesheet,
//                 ], 200);
//             });

//         } catch (ValidationException $e) {

//             return response()->json([
//                 'status'  => false,
//                 'message' => 'Validation failed.',
//                 'errors'  => $e->errors(),
//             ], 422);

//         } catch (\Throwable $e) {

//             return response()->json([
//                 'status'  => false,
//                 'message' => 'Unable to update timesheet.',
//                 'error'   => $e->getMessage(),
//             ], 500);
//         }
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | 5. SUBMIT - Employee only
//     |--------------------------------------------------------------------------
//     */

//     if ($action === 'submit') {

//         if (!$isOwner) {
//             return response()->json([
//                 'status'  => false,
//                 'message' => 'Only the employee can submit this timesheet.',
//             ], 403);
//         }

//         if (!in_array($timesheet->status, ['draft', 'rejected'])) {
//             return response()->json([
//                 'status'  => false,
//                 'message' => 'Only draft or rejected timesheets can be submitted.',
//             ], 422);
//         }

//         $entries = $timesheet->entries()->get();

//         if ($entries->isEmpty()) {
//             return response()->json([
//                 'status'  => false,
//                 'message' => 'Please add timesheet entries before submitting.',
//             ], 422);
//         }

//         // Check daily effort against attendance hours
//         $dailyTotals = $entries->groupBy('work_date');

//         foreach ($dailyTotals as $date => $dateEntries) {

//             $submittedMinutes = $dateEntries->sum(function ($entry) {
//                 return ((int) $entry->hours * 60)
//                     + (int) $entry->minutes;
//             });

//             $attendance = AttendanceMetric::where('user_id', $loggedInUserId)
//                 ->whereDate('date', $date)
//                 ->first();

//             if ($attendance) {

//                 $allowedMinutes = (int) round(
//                     ((float) $attendance->avg_hours) * 60
//                 );

//                 if ($submittedMinutes > $allowedMinutes) {
//                     return response()->json([
//                         'status'  => false,
//                         'message' => "Submitted hours exceed attendance hours for {$date}.",
//                         'data'    => [
//                             'date'              => $date,
//                             'submitted_minutes' => $submittedMinutes,
//                             'allowed_minutes'   => $allowedMinutes,
//                         ],
//                     ], 422);
//                 }
//             }
//         }

//         $timesheet->update([
//             'status'             => 'submitted',
//             'user_submission_at' => now(),
//             'updated_by'         => $loggedInUserId,
//         ]);

//         return response()->json([
//             'status'  => true,
//             'message' => 'Timesheet submitted successfully.',
//             'data'    => $timesheet->fresh()->load([
//                 'entries.subActivity.activity',
//                 'entries.customer',
//             ]),
//         ], 200);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | 6. APPROVE - Assigned manager only
//     |--------------------------------------------------------------------------
//     */

//     if ($action === 'approve') {

//         if (!$isAssignedManager) {
//             return response()->json([
//                 'status'  => false,
//                 'message' => 'Only the assigned manager can approve this timesheet.',
//             ], 403);
//         }

//         if ($timesheet->status !== 'submitted') {
//             return response()->json([
//                 'status'  => false,
//                 'message' => 'Only submitted timesheets can be approved.',
//             ], 422);
//         }

//         $timesheet->update([
//             'status'            => 'approved',
//             'manager_id'        => $loggedInUserId,
//             'manager_action_at' => now(),
//             'manager_remarks'   => $request->manager_remarks,
//             'updated_by'        => $loggedInUserId,
//         ]);

//         return response()->json([
//             'status'  => true,
//             'message' => 'Timesheet approved successfully.',
//             'data'    => $timesheet->fresh()->load([
//                 'entries.subActivity.activity',
//                 'entries.customer',
//             ]),
//         ], 200);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | 7. REJECT - Assigned manager only
//     |--------------------------------------------------------------------------
//     */

//     if ($action === 'reject') {

//         if (!$isAssignedManager) {
//             return response()->json([
//                 'status'  => false,
//                 'message' => 'Only the assigned manager can reject this timesheet.',
//             ], 403);
//         }

//         $validator = Validator::make($request->all(), [
//             'manager_remarks' => 'required|string|min:5|max:500',
//         ]);

//         if ($validator->fails()) {
//             return response()->json([
//                 'status'  => false,
//                 'message' => 'Rejection remarks are required.',
//                 'errors'  => $validator->errors(),
//             ], 422);
//         }

//         if ($timesheet->status !== 'submitted') {
//             return response()->json([
//                 'status'  => false,
//                 'message' => 'Only submitted timesheets can be rejected.',
//             ], 422);
//         }

//         $timesheet->update([
//             'status'            => 'rejected',
//             'manager_id'        => $loggedInUserId,
//             'manager_action_at' => now(),
//             'manager_remarks'   => $request->manager_remarks,
//             'updated_by'        => $loggedInUserId,
//         ]);

//         return response()->json([
//             'status'  => true,
//             'message' => 'Timesheet rejected successfully.',
//             'data'    => $timesheet->fresh()->load([
//                 'entries.subActivity.activity',
//                 'entries.customer',
//             ]),
//         ], 200);
//     }

//     return response()->json([
//         'status'  => false,
//         'message' => 'Invalid action.',
//     ], 422);
// }


public function getProjects()
{
    try {

        $projects = Project::with([
            'activities' => function ($query) {
                $query->where('status', 'active')
                    ->select([
                        'id',
                        'project_id',
                       
                        'name',
                        'status'
                    ])
                    ->orderBy('name');
            },

            'activities.subActivities' => function ($query) {
                $query->where('status', 'active')
                    ->select([
                        'id',
                        'project_id',
                        'activity_id',
                        'name',
                        'status'
                    ])
                    ->orderBy('name');
            }

        ])
        ->where('status', 'active')
        ->select('id', 'name', 'status')
        ->orderBy('name')
        ->get();

        return response()->json([
            'status' => true,
            'message' => 'Projects fetched successfully.',
            'data' => $projects
        ], 200);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => 'Unable to fetch projects.',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function getCustomers()
{
    try {

        $loggedInUser = Auth::user();

        $customerQuery = Customer::where('status', 'active')
            ->select('customers.id', 'customers.customer')
            ->orderBy('customers.customer');

        // Contractors see only customers mapped to their own contractor ID.
        // Other roles retain the existing active-customer list.
        if ($loggedInUser && $loggedInUser->hasRole('contractor')) {
            $customerQuery->join(
                'customer_contractor_mappings',
                'customer_contractor_mappings.customer_id',
                '=',
                'customers.id'
            )->where(
                'customer_contractor_mappings.contractor_id',
                $loggedInUser->id
            )->distinct();
        }

        $customers = $customerQuery->get();

        return response()->json([
            'status' => true,
            'message' => 'Customers fetched successfully.',
            'data' => $customers
        ], 200);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => 'Unable to fetch customers.',
            'error' => $e->getMessage()
        ], 500);
    }
}



public function getTimesheets(Request $request)
{
    try {

        $loggedInUser = Auth::user();

        // Pagination validation
        $validator = Validator::make($request->all(), [
            'page'     => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

        // Default latest 10 records
        $perPage = $request->input('per_page', 10);

        $query = Timesheet::with([
            'user',
            'manager',
            'entries.subActivity.activity',
            'entries.customer'
        ]);

        // Employee sees only own timesheets
        // Manager sees all timesheets
        if (!$loggedInUser->hasRole('manager')) {
            $query->where('user_id', $loggedInUser->id);
        }

        // Latest timesheets first
        $timesheets = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage);

        return response()->json([
            'status' => true,
            'message' => 'Timesheets fetched successfully.',
            'pagination' => [
                'current_page' => $timesheets->currentPage(),
                'per_page' => $timesheets->perPage(),
                'total_records' => $timesheets->total(),
                'last_page' => $timesheets->lastPage(),
                'next_page_url' => $timesheets->nextPageUrl(),
                'prev_page_url' => $timesheets->previousPageUrl(),
            ],
            'data' => $timesheets->items()
        ], 200);

    } catch (\Throwable $e) {

        return response()->json([
            'status' => false,
            'message' => 'Unable to fetch timesheets.',
            'error' => $e->getMessage()
        ], 500);
    }
}



}