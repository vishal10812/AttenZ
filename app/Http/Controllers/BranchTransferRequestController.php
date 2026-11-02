<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchTransferRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BranchTransferRequestController extends Controller
{
    /**
     * Check whether the logged-in user can approve/reject requests.
     */
    private function authorizeApproval(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->hasAnyRole([
                'admin',
                'Admin',
                'manager',
                'Manager',
                'hr',
                'HR',
            ]),
            403,
            'You are not authorized to approve branch transfers.'
        );
    }

    /**
     * Display branch transfer requests.
     */
    public function index(Request $request)
    {
        $query = BranchTransferRequest::with([
            'employee',
            'currentBranch',
            'requestedBranch',
            'requester',
            'approver',
        ]);

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->whereHas('employee', function ($q) use ($search) {
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('current_branch_id')) {
            $query->where(
                'current_branch_id',
                $request->input('current_branch_id')
            );
        }

        if ($request->filled('requested_branch_id')) {
            $query->where(
                'requested_branch_id',
                $request->input('requested_branch_id')
            );
        }

        $requests = $query->latest('id')
            ->paginate(15)
            ->withQueryString();

        $branches = Branch::orderBy('branch_name')->get();

        $counts = [
            'total' => BranchTransferRequest::count(),
            'pending' => BranchTransferRequest::where(
                'status',
                'Pending'
            )->count(),
            'approved' => BranchTransferRequest::where(
                'status',
                'Approved'
            )->count(),
            'rejected' => BranchTransferRequest::where(
                'status',
                'Rejected'
            )->count(),
        ];

        return view(
            'branch_transfer_requests.index',
            compact('requests', 'branches', 'counts')
        );
    }

    /**
     * Show the create form.
     */
    public function create()
    {
        $employees = User::orderBy('name')->get();

        $branches = Branch::orderBy('branch_name')->get();

        return view(
            'branch_transfer_requests.create',
            compact('employees', 'branches')
        );
    }

    /**
     * Save a new branch transfer request.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
            'current_branch_id' => [
                'required',
                'integer',
                'exists:branches,id',
            ],
            'requested_branch_id' => [
                'required',
                'integer',
                'different:current_branch_id',
                'exists:branches,id',
            ],
            'effective_date' => [
                'required',
                'date',
            ],
            'reason' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        $employee = User::findOrFail($validated['employee_id']);

        // The selected current branch must match the employee's assigned branch.
        if (
            !$employee->branch_id ||
            (int) $employee->branch_id !==
            (int) $validated['current_branch_id']
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'current_branch_id' =>
                        'The selected current branch does not match the employee assigned branch.',
                ]);
        }

        // Prevent multiple pending requests for the same employee.
        $duplicate = BranchTransferRequest::where(
            'employee_id',
            $employee->id
        )
            ->where('status', 'Pending')
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'employee_id' =>
                        'This employee already has a pending transfer request.',
                ]);
        }

        BranchTransferRequest::create([
            'employee_id' => $validated['employee_id'],
            'current_branch_id' => $validated['current_branch_id'],
            'requested_branch_id' => $validated['requested_branch_id'],
            'effective_date' => $validated['effective_date'],
            'reason' => $validated['reason'],
            'status' => 'Pending',
            'requested_by' => auth()->id(),
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('branch-transfer-requests.index')
            ->with(
                'success',
                'Branch transfer request created successfully.'
            );
    }

    /**
     * Display one request.
     */
    public function show(
        BranchTransferRequest $branchTransferRequest
    ) {
        $branchTransferRequest->load([
            'employee',
            'currentBranch',
            'requestedBranch',
            'requester',
            'approver',
            'creator',
            'updater',
        ]);

        return view(
            'branch_transfer_requests.show',
            compact('branchTransferRequest')
        );
    }

    /**
     * Show the edit form for a pending request.
     */
    public function edit(
        BranchTransferRequest $branchTransferRequest
    ) {
        abort_unless(
            $branchTransferRequest->status === 'Pending',
            403,
            'Only pending requests can be edited.'
        );

        $employees = User::orderBy('name')->get();
        $branches = Branch::orderBy('branch_name')->get();

        return view(
            'branch_transfer_requests.edit',
            compact(
                'branchTransferRequest',
                'employees',
                'branches'
            )
        );
    }

    /**
     * Update a pending request.
     */
    public function update(
        Request $request,
        BranchTransferRequest $branchTransferRequest
    ) {
        abort_unless(
            $branchTransferRequest->status === 'Pending',
            403,
            'Only pending requests can be edited.'
        );

        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
            'current_branch_id' => [
                'required',
                'integer',
                'exists:branches,id',
            ],
            'requested_branch_id' => [
                'required',
                'integer',
                'different:current_branch_id',
                'exists:branches,id',
            ],
            'effective_date' => [
                'required',
                'date',
            ],
            'reason' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        $employee = User::findOrFail($validated['employee_id']);

        if (
            !$employee->branch_id ||
            (int) $employee->branch_id !==
            (int) $validated['current_branch_id']
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'current_branch_id' =>
                        'The selected current branch does not match the employee assigned branch.',
                ]);
        }

        $duplicate = BranchTransferRequest::where(
            'employee_id',
            $employee->id
        )
            ->where('status', 'Pending')
            ->where('id', '!=', $branchTransferRequest->id)
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'employee_id' =>
                        'This employee already has another pending transfer request.',
                ]);
        }

        $branchTransferRequest->update([
            'employee_id' => $validated['employee_id'],
            'current_branch_id' => $validated['current_branch_id'],
            'requested_branch_id' => $validated['requested_branch_id'],
            'effective_date' => $validated['effective_date'],
            'reason' => $validated['reason'],
            'updated_by' => auth()->id(),
        ]);

        return redirect()
            ->route('branch-transfer-requests.index')
            ->with(
                'success',
                'Branch transfer request updated successfully.'
            );
    }

    /**
     * Approve a request and update the employee's branch.
     */
    public function approve(
        BranchTransferRequest $branchTransferRequest
    ) {
        $this->authorizeApproval();

        DB::transaction(function () use ($branchTransferRequest) {
            $transfer = BranchTransferRequest::whereKey(
                $branchTransferRequest->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $transfer->status === 'Pending',
                422,
                'Only pending requests can be approved.'
            );

            $employee = User::whereKey($transfer->employee_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Do not approve if the employee's branch changed after the request.
            if (
                !$employee->branch_id ||
                (int) $employee->branch_id !==
                (int) $transfer->current_branch_id
            ) {
                abort(
                    422,
                    'The employee current branch has changed or is not assigned. Please review the request.'
                );
            }

            // Update all three location fields when the transfer is approved.
            $employee->branch_id = $transfer->requested_branch_id;
            $employee->base_location_id = $transfer->requested_branch_id;
            $employee->current_location_id = $transfer->requested_branch_id;
            $employee->save();

            $transfer->status = 'Approved';
            $transfer->approved_by = auth()->id();
            $transfer->approved_at = now();
            $transfer->updated_by = auth()->id();
            $transfer->save();
        });

        return redirect()
            ->route('branch-transfer-requests.index')
            ->with(
                'success',
                'Transfer approved and employee branch and locations updated successfully.'
            );
    }

    /**
     * Reject a pending request.
     */
    public function reject(
        Request $request,
        BranchTransferRequest $branchTransferRequest
    ) {
        $this->authorizeApproval();

        $validated = $request->validate([
            'remarks' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        $updated = BranchTransferRequest::whereKey(
            $branchTransferRequest->id
        )
            ->where('status', 'Pending')
            ->update([
                'status' => 'Rejected',
                'remarks' => $validated['remarks'],
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'updated_by' => auth()->id(),
                'updated_at' => now(),
            ]);

        if (!$updated) {
            return back()->withErrors([
                'status' =>
                    'Only pending requests can be rejected.',
            ]);
        }

        return redirect()
            ->route('branch-transfer-requests.index')
            ->with(
                'success',
                'Branch transfer request rejected successfully.'
            );
    }

    /**
     * Cancel a pending request.
     */
    public function cancel(
        BranchTransferRequest $branchTransferRequest
    ) {
        abort_unless(
            $branchTransferRequest->status === 'Pending',
            403,
            'Only pending requests can be cancelled.'
        );

        $branchTransferRequest->update([
            'status' => 'Cancelled',
            'updated_by' => auth()->id(),
        ]);

        return redirect()
            ->route('branch-transfer-requests.index')
            ->with(
                'success',
                'Branch transfer request cancelled successfully.'
            );
    }

    /**
     * Delete a pending request.
     */
    public function destroy(
        BranchTransferRequest $branchTransferRequest
    ) {
        $this->authorizeApproval();

        abort_unless(
            $branchTransferRequest->status === 'Pending',
            403,
            'Only pending requests can be deleted.'
        );

        $branchTransferRequest->delete();

        return redirect()
            ->route('branch-transfer-requests.index')
            ->with(
                'success',
                'Branch transfer request deleted successfully.'
            );
    }
}