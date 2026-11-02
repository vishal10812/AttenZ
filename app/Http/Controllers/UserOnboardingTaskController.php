<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserOnboarding;
use App\Models\UserOnboardingTask;
use App\Models\OnboardingTaskTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserOnboardingTaskController extends Controller
{
    /**
     * Display onboarding tasks in template display order.
     */
    public function index(Request $request)
    {
        $allowedStatuses = [
            'PENDING',
            'IN_PROGRESS',
            'COMPLETED',
            'CANCELLED',
        ];

        $query = UserOnboardingTask::with([
            'onboarding.user',
            'taskTemplate',
            'assignedTo',
            'createdBy',
            'updatedBy',
        ])
            ->join(
                'onboarding_task_template as task_templates',
                'user_onboarding_tasks.task_template_id',
                '=',
                'task_templates.id'
            )
            ->select('user_onboarding_tasks.*')
            ->orderBy('task_templates.display_order', 'asc')
            ->orderBy('user_onboarding_tasks.id', 'asc');

        // Search by task name, employee, assigned user or remarks.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where(
                    'user_onboarding_tasks.remarks',
                    'like',
                    '%' . $search . '%'
                )
                    ->orWhereHas('taskTemplate', function ($taskQuery) use ($search) {
                        $taskQuery->where(
                            'task_name',
                            'like',
                            '%' . $search . '%'
                        );
                    })
                    ->orWhereHas('assignedTo', function ($userQuery) use ($search) {
                        $userQuery->where(
                            'name',
                            'like',
                            '%' . $search . '%'
                        );
                    })
                    ->orWhereHas('onboarding.user', function ($userQuery) use ($search) {
                        $userQuery->where(
                            'name',
                            'like',
                            '%' . $search . '%'
                        );
                    });
            });
        }

        // Status filter.
        if (
            $request->filled('status') &&
            in_array($request->status, $allowedStatuses, true)
        ) {
            $query->where(
                'user_onboarding_tasks.status',
                $request->status
            );
        }

        // Filter tasks by onboarding employee.
        if ($request->filled('onboarding_id')) {
            $query->where(
                'user_onboarding_tasks.onboarding_id',
                $request->onboarding_id
            );
        }

        // Due-date range filters.
        if ($request->filled('due_from')) {
            $query->whereDate(
                'user_onboarding_tasks.due_date',
                '>=',
                $request->due_from
            );
        }

        if ($request->filled('due_to')) {
            $query->whereDate(
                'user_onboarding_tasks.due_date',
                '<=',
                $request->due_to
            );
        }

        $tasks = $query
            ->paginate(10)
            ->withQueryString();

        // Dashboard summary counts.
        $today = now()->toDateString();

        $stats = [
            'total' => UserOnboardingTask::count(),

            'pending' => UserOnboardingTask::where(
                'status',
                'PENDING'
            )->count(),

            'in_progress' => UserOnboardingTask::where(
                'status',
                'IN_PROGRESS'
            )->count(),

            'completed' => UserOnboardingTask::where(
                'status',
                'COMPLETED'
            )->count(),

            'overdue' => UserOnboardingTask::whereNotNull('due_date')
                ->whereDate('due_date', '<', $today)
                ->whereNotIn('status', ['COMPLETED', 'CANCELLED'])
                ->count(),
        ];

        return view(
            'onboarding.tasks.index',
            compact('tasks', 'stats')
        );
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $onboardings = UserOnboarding::with('user')
            ->latest('id')
            ->get();

        $taskTemplates = OnboardingTaskTemplate::query()
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $users = User::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('onboarding.tasks.create', compact(
            'onboardings',
            'taskTemplates',
            'users'
        ));
    }

    /**
     * Store a newly created onboarding task.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'onboarding_id' => [
                'required',
                'integer',
                'exists:user_onboarding,id',
            ],
            'task_template_id' => [
                'required',
                'integer',
                'exists:onboarding_task_template,id',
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
                'in:PENDING,IN_PROGRESS,COMPLETED,CANCELLED',
            ],
            'completed_at' => [
                'nullable',
                'date',
            ],
            'remarks' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        if (
            $validated['status'] === 'COMPLETED' &&
            empty($validated['completed_at'])
        ) {
            $validated['completed_at'] = now();
        }

        if ($validated['status'] !== 'COMPLETED') {
            $validated['completed_at'] = null;
        }

        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        UserOnboardingTask::create($validated);

        return redirect()
            ->route('onboarding.tasks.index')
            ->with('success', 'Onboarding task created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(UserOnboardingTask $task)
    {
        $onboardings = UserOnboarding::with('user')
            ->latest('id')
            ->get();

        $taskTemplates = OnboardingTaskTemplate::query()
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $users = User::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('onboarding.tasks.edit', compact(
            'task',
            'onboardings',
            'taskTemplates',
            'users'
        ));
    }

    /**
     * Update onboarding task.
     */
    public function update(Request $request, UserOnboardingTask $task)
    {
        $validated = $request->validate([
            'onboarding_id' => [
                'required',
                'integer',
                'exists:user_onboarding,id',
            ],
            'task_template_id' => [
                'required',
                'integer',
                'exists:onboarding_task_template,id',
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
                'in:PENDING,IN_PROGRESS,COMPLETED,CANCELLED',
            ],
            'completed_at' => [
                'nullable',
                'date',
            ],
            'remarks' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        if (
            $validated['status'] === 'COMPLETED' &&
            empty($validated['completed_at'])
        ) {
            $validated['completed_at'] = now();
        }

        if ($validated['status'] !== 'COMPLETED') {
            $validated['completed_at'] = null;
        }

        $validated['updated_by'] = Auth::id();

        $task->update($validated);

        return redirect()
            ->route('onboarding.tasks.index')
            ->with('success', 'Onboarding task updated successfully.');
    }

    /**
     * Quickly update task status from the task list.
     */
    public function updateStatus(Request $request, UserOnboardingTask $task)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:PENDING,IN_PROGRESS,COMPLETED,CANCELLED',
            ],
        ]);

        $status = $validated['status'];

        $task->status = $status;

        if ($status === 'COMPLETED') {
            if (!$task->completed_at) {
                $task->completed_at = now();
            }
        } else {
            $task->completed_at = null;
        }

        $task->updated_by = Auth::id();
        $task->save();

        return redirect()
            ->back()
            ->with('success', 'Task status updated successfully.');
    }

    /**
     * Bulk update statuses for tasks displayed on the current page.
     */
    public function bulkUpdateStatuses(Request $request)
    {
        $validated = $request->validate([
            'statuses' => [
                'required',
                'array',
                'min:1',
            ],
            'statuses.*' => [
                'required',
                'in:PENDING,IN_PROGRESS,COMPLETED,CANCELLED',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['statuses'] as $taskId => $status) {
                $task = UserOnboardingTask::find($taskId);

                if (!$task) {
                    continue;
                }

                $task->status = $status;

                if ($status === 'COMPLETED') {
                    if (!$task->completed_at) {
                        $task->completed_at = now();
                    }
                } else {
                    $task->completed_at = null;
                }

                $task->updated_by = Auth::id();
                $task->save();
            }
        });

        return redirect()
            ->back()
            ->with('success', 'Task statuses updated successfully.');
    }

    /**
     * Delete onboarding task.
     */
    public function destroy(UserOnboardingTask $task)
    {
        $task->delete();

        return redirect()
            ->route('onboarding.tasks.index')
            ->with('success', 'Onboarding task deleted successfully.');
    }
}