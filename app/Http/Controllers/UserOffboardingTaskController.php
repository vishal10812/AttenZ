<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserOffboardingTask;
use App\Models\UserResignation;
use App\Models\OffboardingTaskTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserOffboardingTaskController extends Controller
{
    // ============================================================
    // HELPER: CALCULATE DUE DATE
    // ============================================================
    private function calculateDueDate($template, $manualDueDate = null)
    {
        // Manual due date takes priority.
        if (!empty($manualDueDate)) {
            return $manualDueDate;
        }

        // No due date if due_days is not configured.
        if ($template->due_days === null) {
            return null;
        }

        // Calculate due date from the current date.
        return now()
            ->startOfDay()
            ->addDays((int) $template->due_days)
            ->toDateString();
    }

    // ============================================================
    // INDEX
    // ============================================================
    public function index()
    {
        if (auth()->user()->hasRole(['admin', 'hr'])) {
            $tasks = UserOffboardingTask::with([
                'employee',
                'template',
                'assignedTo',
            ])
                ->orderByDesc('id')
                ->get();
        } else {
            $tasks = UserOffboardingTask::with([
                'employee',
                'template',
                'assignedTo',
            ])
                ->where('employee_id', auth()->id())
                ->orderByDesc('id')
                ->get();
        }

        /*
         * Set due dates for existing tasks where:
         * - due_date is NULL
         * - template has due_days configured
         *
         * Existing non-null due dates will not be overwritten.
         */
        foreach ($tasks as $task) {
            if (
                $task->due_date === null &&
                $task->template &&
                $task->template->due_days !== null
            ) {
                $task->due_date = $this->calculateDueDate(
                    $task->template
                );

                $task->updated_by = Auth::id();
                $task->save();
            }
        }

        $users = User::orderBy('name')->get();

        return view(
            'user_offboarding_tasks.index',
            compact('tasks', 'users')
        );
    }

    // ============================================================
    // CREATE
    // ============================================================
    public function create()
    {
        if (!Auth::user()->hasRole(['admin', 'hr'])) {
            abort(403);
        }

        $resignations = UserResignation::with('employee')
            ->where('status', 'HR_APPROVED')
            ->orderByDesc('id')
            ->get();

        $templates = OffboardingTaskTemplate::where('status', 'ACTIVE')
            ->orderBy('display_order')
            ->orderBy('id')
            ->get();

        $users = User::orderBy('name')->get();

        return view(
            'user_offboarding_tasks.create',
            compact(
                'resignations',
                'templates',
                'users'
            )
        );
    }

    // ============================================================
    // STORE
    // ============================================================
    public function store(Request $request)
    {
        if (!Auth::user()->hasRole(['admin', 'hr'])) {
            abort(403);
        }

        $validated = $request->validate([
            'resignation_id' => [
                'required',
                'integer',
                'exists:user_resignations,id',
            ],
            'employee_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
            'template_id' => [
                'required',
                'integer',
                'exists:offboarding_task_templates,id',
            ],
            'assigned_to' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],
            'due_date' => [
                'nullable',
                'date',
            ],
            'status' => [
                'required',
                'in:PENDING,IN_PROGRESS,COMPLETED,WAIVED',
            ],
            'remarks' => [
                'nullable',
                'string',
            ],
        ]);

        // Prevent duplicate tasks for the same resignation and template.
        $exists = UserOffboardingTask::where(
            'resignation_id',
            $validated['resignation_id']
        )
            ->where(
                'template_id',
                $validated['template_id']
            )
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'This offboarding task already exists for this resignation.'
                );
        }

        $template = OffboardingTaskTemplate::findOrFail(
            $validated['template_id']
        );

        // Calculate due date automatically if not manually provided.
        $dueDate = $this->calculateDueDate(
            $template,
            $validated['due_date'] ?? null
        );

        $task = new UserOffboardingTask();

        $task->resignation_id = $validated['resignation_id'];
        $task->employee_id = $validated['employee_id'];
        $task->template_id = $validated['template_id'];
        $task->assigned_to = $validated['assigned_to'] ?? null;
        $task->due_date = $dueDate;
        $task->status = $validated['status'];
        $task->remarks = $validated['remarks'] ?? null;
        $task->created_by = Auth::id();
        $task->updated_by = Auth::id();

        if ($task->status === 'COMPLETED') {
            $task->completed_by = Auth::id();
            $task->completed_at = now();
        }

        $task->save();

        return redirect()
            ->route('user-offboarding-tasks.index')
            ->with(
                'success',
                'Offboarding task created successfully.'
            );
    }

    // ============================================================
    // SHOW
    // ============================================================
    public function show(UserOffboardingTask $userOffboardingTask)
    {
        $user = Auth::user();

        if (
            $user->hasRole('employee') &&
            $userOffboardingTask->employee_id != $user->id
        ) {
            abort(403);
        }

        $userOffboardingTask->load([
            'employee',
            'assignedTo',
            'template',
            'resignation',
            'completedBy',
            'createdBy',
            'updatedBy',
        ]);

        return view(
            'user_offboarding_tasks.show',
            compact('userOffboardingTask')
        );
    }

    // ============================================================
    // EDIT
    // ============================================================
    public function edit(UserOffboardingTask $userOffboardingTask)
    {
        $userOffboardingTask->load([
            'employee',
            'resignation',
            'template',
            'assignedTo',
        ]);

        $resignations = UserResignation::with('employee')
            ->where('status', 'HR_APPROVED')
            ->orderByDesc('id')
            ->get();

        $templates = OffboardingTaskTemplate::where('status', 'ACTIVE')
            ->orderBy('display_order')
            ->orderBy('id')
            ->get();

        $users = User::orderBy('name')->get();

        return view(
            'user_offboarding_tasks.edit',
            compact(
                'userOffboardingTask',
                'resignations',
                'templates',
                'users'
            )
        );
    }

    // ============================================================
    // UPDATE SINGLE TASK
    // ============================================================
    public function update(
        Request $request,
        UserOffboardingTask $userOffboardingTask
    ) {
        $validated = $request->validate([
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'status' => 'required|in:PENDING,IN_PROGRESS,COMPLETED,WAIVED',
            'remarks' => 'nullable|string',
        ]);

        $userOffboardingTask->assigned_to =
            $validated['assigned_to'] ?? null;

        $userOffboardingTask->due_date =
            $validated['due_date'] ?? null;

        $userOffboardingTask->status =
            $validated['status'];

        $userOffboardingTask->remarks =
            $validated['remarks'] ?? null;

        $userOffboardingTask->updated_by = Auth::id();

        if ($userOffboardingTask->status === 'COMPLETED') {
            $userOffboardingTask->completed_by =
                $userOffboardingTask->completed_by ?? Auth::id();

            $userOffboardingTask->completed_at =
                $userOffboardingTask->completed_at ?? now();
        } else {
            $userOffboardingTask->completed_by = null;
            $userOffboardingTask->completed_at = null;
        }

        $userOffboardingTask->save();

        return redirect()
            ->route('user-offboarding-tasks.index')
            ->with(
                'success',
                'Offboarding task updated successfully.'
            );
    }

    // ============================================================
    // BULK UPDATE TASK STATUS AND ASSIGNED USER
    // ============================================================
    public function bulkUpdate(Request $request)
    {
        //   dd("sdafghj");

        if (!Auth::user()->hasRole(['admin', 'hr'])) {
            abort(403);
        }

        $validated = $request->validate([
            'tasks' => ['required', 'array', 'min:1'],

            'tasks.*.status' => [
                'required',
                'in:PENDING,IN_PROGRESS,COMPLETED,WAIVED',
            ],

            'tasks.*.assigned_to' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['tasks'] as $taskId => $taskData) {
                $task = UserOffboardingTask::findOrFail($taskId);

                $task->status = $taskData['status'];

                $task->assigned_to =
                    $taskData['assigned_to'] ?? null;

                $task->updated_by = Auth::id();

                if ($task->status === 'COMPLETED') {
                    $task->completed_by =
                        $task->completed_by ?? Auth::id();

                    $task->completed_at =
                        $task->completed_at ?? now();
                } else {
                    $task->completed_by = null;
                    $task->completed_at = null;
                }

                $task->save();
            }
        });

        return redirect()
            ->back()
            ->with(
                'success',
                'Offboarding task statuses and assignments updated successfully.'
            );
    }

    // ============================================================
    // DESTROY
    // ============================================================
    // public function destroy(
    //     UserOffboardingTask $userOffboardingTask
    // ) {
    //     if (!Auth::user()->hasRole(['admin', 'hr'])) {
    //         abort(403);
    //     }

    //     $userOffboardingTask->delete();

    //     return redirect()
    //         ->route('user-offboarding-tasks.index')
    //         ->with(
    //             'success',
    //             'Offboarding task deleted successfully.'
    //         );
    // }
}
