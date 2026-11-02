<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserOnboarding;
use App\Models\UserOnboardingTask;
use App\Models\OnboardingTaskTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class UserOnboardingController extends Controller
{
    /**
     * Display onboarding records with search, filters and task progress.
     */
    public function index(Request $request)
    {
        $query = UserOnboarding::with([
            'user',
            'createdBy',
            'updatedBy',
        ]);

        // Employee name search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('user', function ($userQuery) use ($search) {
                $userQuery->where('name', 'like', '%' . $search . '%');
            });
        }

        // Status filter
        $allowedStatuses = [
            'offer_accepted',
            'backout',
            'docs_share',
            'joined',
            'in_progress',
            'bgv_innititead',
            'bgv_completed',
        ];

        if (
            $request->filled('status') &&
            in_array($request->status, $allowedStatuses, true)
        ) {
            $query->where('status', $request->status);
        }

        // Created date filters
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $onboardings = $query
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        // Overall onboarding summary
        $stats = [
            'total' => UserOnboarding::count(),

            'offer_accepted' => UserOnboarding::where(
                'status',
                'offer_accepted'
            )->count(),

            'in_progress' => UserOnboarding::where(
                'status',
                'in_progress'
            )->count(),

            'joined' => UserOnboarding::where(
                'status',
                'joined'
            )->count(),
        ];

        // Task progress for onboarding records on the current page
        $onboardingIds = $onboardings->getCollection()->pluck('id');

        $taskProgress = collect();

        if ($onboardingIds->isNotEmpty()) {
            $taskProgress = UserOnboardingTask::query()
                ->select(
                    'onboarding_id',
                    DB::raw('COUNT(*) as total_tasks'),
                    DB::raw(
                        "SUM(CASE WHEN status = 'COMPLETED' THEN 1 ELSE 0 END) as completed_tasks"
                    )
                )
                ->whereIn('onboarding_id', $onboardingIds)
                ->groupBy('onboarding_id')
                ->get()
                ->keyBy('onboarding_id');
        }

        return view(
            'onboarding.initiate.index',
            compact('onboardings', 'stats', 'taskProgress')
        );
    }

    /**
     * Show onboarding initiation form.
     */
    public function create()
    {
        $users = User::orderBy('name')->get();

        return view('onboarding.initiate.create', compact('users'));
    }

    /**
     * Resolve the assigned user from the template owner type.
     */
    private function getTaskAssignee(
        UserOnboarding $onboarding,
        string $ownerType
    ): ?int {
        $ownerType = strtoupper(trim($ownerType));

        // Get the onboarding employee
        $employee = User::find($onboarding->user_id);

        if (!$employee) {
            return null;
        }

        // MANAGER: use the employee's reporting manager
        if ($ownerType === 'MANAGER') {
            if (!$employee->manager_id) {
                return null;
            }

            $manager = User::where('id', $employee->manager_id)
                ->where('status', 'active')
                ->first();

            return $manager?->id;
        }

        // HR, ADMIN and IT: find an active user with the matching role
        $roleMap = [
            'HR' => ['HR'],
            'ADMIN' => ['ADMIN'],
            'IT' => ['IT'],
        ];

        if (!isset($roleMap[$ownerType])) {
            return null;
        }

        $requiredRoles = $roleMap[$ownerType];

        $assignee = User::where('status', 'active')
            ->orderBy('id')
            ->get()
            ->first(function ($user) use ($requiredRoles) {
                $userRoles = $user->roles ?? [];

                if (is_string($userRoles)) {
                    $userRoles = json_decode($userRoles, true) ?? [];
                }

                if (!is_array($userRoles)) {
                    return false;
                }

                $normalizedRoles = array_map(
                    fn ($role) => strtoupper(trim((string) $role)),
                    $userRoles
                );

                return !empty(
                    array_intersect($requiredRoles, $normalizedRoles)
                );
            });

        return $assignee?->id;
    }

    /**
     * Create onboarding and automatically generate its tasks
     * according to template display order.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'offer_date' => 'nullable|date',
            'offer_accepted_date' => 'nullable|date',
            'joining_date' => 'nullable|date',
            'status' => 'required|in:offer_accepted,backout,docs_share,joined,in_progress,bgv_innititead,bgv_completed',
        ]);

        DB::transaction(function () use ($validated) {
            $validated['created_by'] = Auth::id();
            $validated['updated_by'] = Auth::id();

            $onboarding = UserOnboarding::create($validated);

            // Process active templates in ascending display order
            $taskTemplates = OnboardingTaskTemplate::where('is_active', 1)
                ->orderBy('display_order', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            foreach ($taskTemplates as $template) {
                // Assign according to the template owner type
                $assignedUserId = $this->getTaskAssignee(
                    $onboarding,
                    (string) $template->owner_type
                );

                // Calculate due date from joining date
                $baseDate = $onboarding->joining_date
                    ? Carbon::parse($onboarding->joining_date)->startOfDay()
                    : now()->startOfDay();

                UserOnboardingTask::firstOrCreate(
                    [
                        'onboarding_id' => $onboarding->id,
                        'task_template_id' => $template->id,
                    ],
                    [
                        'assigned_to' => $assignedUserId,
                        'status' => 'PENDING',
                        'due_date' => $baseDate
                            ->copy()
                            ->addDays((int) ($template->due_days ?? 1))
                            ->toDateString(),
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]
                );
            }
        });

        return redirect()
            ->route('onboarding.initiate.index')
            ->with(
                'success',
                'Onboarding initiated and tasks assigned successfully.'
            );
    }

    /**
     * Show onboarding details.
     */
    public function show(UserOnboarding $onboarding)
    {
        return view('onboarding.initiate.show', compact('onboarding'));
    }

    /**
     * Show edit onboarding form.
     */
    public function edit(UserOnboarding $onboarding)
    {
        $users = User::orderBy('name')->get();

        return view(
            'onboarding.initiate.edit',
            compact('onboarding', 'users')
        );
    }

    /**
     * Update onboarding record.
     */
    public function update(Request $request, UserOnboarding $onboarding)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'offer_date' => 'nullable|date',
            'offer_accepted_date' => 'nullable|date',
            'joining_date' => 'nullable|date',
            'status' => 'required|in:offer_accepted,backout,docs_share,joined,in_progress,bgv_innititead,bgv_completed',
        ]);

        $validated['updated_by'] = Auth::id();

        $onboarding->update($validated);

        return redirect()
            ->route('onboarding.initiate.index')
            ->with('success', 'Onboarding updated successfully.');
    }

    /**
     * Delete onboarding record.
     */
    public function destroy(UserOnboarding $onboarding)
    {
        $onboarding->delete();

        return redirect()
            ->route('onboarding.initiate.index')
            ->with('success', 'Onboarding deleted successfully.');
    }
}