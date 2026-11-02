<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserResignation;
use App\Models\ResignationReason;
use App\Models\OffboardingTaskTemplate;
use App\Models\UserOffboardingTask;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class UserResignationController extends Controller
{
    // ============================================================
    // INDEX
    // ============================================================
    public function index()
    {
        $resignations = UserResignation::with([
            'employee',
            'reason',
            'offboardingTasks.template',
            'offboardingTasks.assignedTo',
        ])
            ->orderByDesc('id')
            ->get();

        return view(
            'user_resignations.index',
            compact('resignations')
        );
    }

    // ============================================================
    // CREATE
    // ============================================================
    public function create()
    {
        if (auth()->user()->hasRole(['admin', 'hr'])) {
            // Admin / HR can select any employee
            $users = User::orderBy('name')->get();
        } else {
            // Normal employee can select only himself
            $users = User::where('id', auth()->id())->get();
        }

        $reasons = ResignationReason::where('status', 'ACTIVE')
            ->orderBy('reason_name')
            ->get();

        return view(
            'user_resignations.create',
            compact('users', 'reasons')
        );
    }

    // ============================================================
    // STORE
    // ============================================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'resignation_reason_id' => [
                'required',
                'integer',
                'exists:resignation_reasons,id',
            ],

            'resignation_date' => [
                'required',
                'date',
            ],

            'proposed_last_working_date' => [
                'required',
                'date',
                'after_or_equal:resignation_date',
            ],

            'resignation_details' => [
                'nullable',
                'string',
            ],
        ]);

        $resignation = new UserResignation();

        $resignation->employee_id =
            $validated['employee_id'];

        $resignation->resignation_reason_id =
            $validated['resignation_reason_id'];

        $resignation->resignation_date =
            $validated['resignation_date'];

        $resignation->proposed_last_working_date =
            $validated['proposed_last_working_date'];

        $resignation->resignation_details =
            $validated['resignation_details'] ?? null;

        $resignation->status = 'SUBMITTED';

        $resignation->created_by = Auth::id();

        $resignation->updated_by = Auth::id();

        $resignation->submitted_at = now();

        $resignation->save();

        return redirect()
            ->route('user-resignations.index')
            ->with(
                'success',
                'User resignation submitted successfully.'
            );
    }

    // ============================================================
    // SHOW
    // ============================================================
    public function show(UserResignation $userResignation)
    {
        $userResignation->load([
            'employee',
            'reason',
        ]);

        return view(
            'user_resignations.show',
            compact('userResignation')
        );
    }

    // ============================================================
    // EDIT
    // ============================================================
    public function edit(UserResignation $userResignation)
    {
        $users = User::orderBy('name')->get();

        $reasons = ResignationReason::where('status', 'ACTIVE')
            ->orderBy('reason_name')
            ->get();

        return view(
            'user_resignations.edit',
            compact(
                'userResignation',
                'users',
                'reasons'
            )
        );
    }

    // ============================================================
    // UPDATE
    // ============================================================
    public function update(
        Request $request,
        UserResignation $userResignation
    ) {
        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'resignation_reason_id' => 'required|exists:resignation_reasons,id',
            'resignation_date' => 'required|date',

            'proposed_last_working_date' => [
                'required',
                'date',
                'after_or_equal:resignation_date',
            ],

            'resignation_details' => 'nullable|string',
        ]);

        // Approved / completed resignation cannot be edited.
        if (in_array($userResignation->status, [
            'MANAGER_APPROVED',
            'HR_APPROVED',
            'COMPLETED',
        ])) {
            return redirect()
                ->route('user-resignations.index')
                ->with(
                    'error',
                    'Approved or completed resignation cannot be edited.'
                );
        }

        $userResignation->employee_id =
            $validated['employee_id'];

        $userResignation->resignation_reason_id =
            $validated['resignation_reason_id'];

        $userResignation->resignation_date =
            $validated['resignation_date'];

        $userResignation->proposed_last_working_date =
            $validated['proposed_last_working_date'];

        $userResignation->resignation_details =
            $validated['resignation_details'] ?? null;

        $userResignation->updated_by = Auth::id();

        // REJECTED -> SUBMITTED
        if ($userResignation->status === 'REJECTED') {
            $userResignation->status = 'SUBMITTED';
            $userResignation->submitted_at = now();
            $userResignation->hr_remarks = null;
        }

        $userResignation->save();

        return redirect()
            ->route('user-resignations.index')
            ->with(
                'success',
                'Resignation updated and resubmitted successfully.'
            );
    }

    // ============================================================
    // HR APPROVE + AUTOMATICALLY CREATE ALL ACTIVE TASKS
    // ============================================================
    public function approve(Request $request, $id)
    {
        $validated = $request->validate([
            'hr_remarks' => 'required|string',
        ], [
            'hr_remarks.required' =>
            'HR remarks are required before approving the resignation.',
        ]);

        $createdTasks = 0;

        DB::transaction(function () use (
            $validated,
            $id,
            &$createdTasks
        ) {
            // Lock resignation while processing approval.
            $resignation = UserResignation::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent repeated approval and duplicate task creation.
            if (in_array($resignation->status, [
                'HR_APPROVED',
                'COMPLETED',
            ])) {
                throw ValidationException::withMessages([
                    'hr_remarks' =>
                    'This resignation has already been approved.',
                ]);
            }

            if ($resignation->status === 'REJECTED') {
                throw ValidationException::withMessages([
                    'hr_remarks' =>
                    'A rejected resignation must be resubmitted before approval.',
                ]);
            }

            // Fetch ALL active offboarding templates automatically.
            $templates = OffboardingTaskTemplate::where(
                'status',
                'ACTIVE'
            )
                ->orderBy('display_order')
                ->orderBy('id')
                ->get();

            if ($templates->isEmpty()) {
                throw ValidationException::withMessages([
                    'hr_remarks' =>
                    'No active offboarding task templates are available. Please activate the required templates first.',
                ]);
            }

            // Approve resignation.
            $resignation->update([
                'status' => 'HR_APPROVED',
                'hr_remarks' => $validated['hr_remarks'],
                'approved_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            // Create every active task, skipping existing tasks.
            foreach ($templates as $template) {
                $alreadyExists = UserOffboardingTask::where(
                    'resignation_id',
                    $resignation->id
                )
                    ->where('template_id', $template->id)
                    ->exists();

                if ($alreadyExists) {
                    continue;
                }

                UserOffboardingTask::create([
                    'resignation_id' => $resignation->id,
                    'employee_id' => $resignation->employee_id,
                    'template_id' => $template->id,

                    // Assignment and due date are not configured here.
                    'assigned_to' => null,
                    'due_date' => null,

                    // Tasks must be completed by responsible users.
                    'status' => 'PENDING',

                    'remarks' => null,
                    'completed_by' => null,
                    'completed_at' => null,

                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                $createdTasks++;
            }
        });

        return redirect()
            ->route('user-resignations.index')
            ->with(
                'success',
                "Resignation approved successfully. {$createdTasks} offboarding task(s) created automatically."
            );
    }

    // ============================================================
    // HR REJECT
    // ============================================================
    public function reject(Request $request, $id)
    {
        $request->validate([
            'hr_remarks' => 'required|string',
        ], [
            'hr_remarks.required' =>
            'HR remarks are required before rejecting the resignation.',
        ]);

        $resignation = UserResignation::findOrFail($id);

        if (in_array($resignation->status, [
            'HR_APPROVED',
            'COMPLETED',
        ])) {
            return redirect()
                ->route('user-resignations.index')
                ->with(
                    'error',
                    'An approved or completed resignation cannot be rejected.'
                );
        }

        $resignation->update([
            'status' => 'REJECTED',
            'hr_remarks' => $request->hr_remarks,
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('user-resignations.index')
            ->with(
                'success',
                'Resignation rejected successfully.'
            );
    }

    // ============================================================
    // HR APPROVAL PAGE
    // ============================================================
    public function approvalPage($id)
    {
        $userResignation = UserResignation::with([
            'employee',
            'reason',
        ])->findOrFail($id);

        // Kept for compatibility with the existing approval view.
        // Task selection is no longer required by approve().
        $templates = OffboardingTaskTemplate::where(
            'status',
            'ACTIVE'
        )
            ->orderBy('display_order')
            ->orderBy('id')
            ->get();

        return view(
            'user_resignations.approve',
            compact(
                'userResignation',
                'templates'
            )
        );
    }
}
