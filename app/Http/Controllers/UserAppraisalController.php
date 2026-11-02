<?php

namespace App\Http\Controllers;

use App\Models\AppraisalCycle;
use App\Models\User;
use App\Models\UserAppraisal;
use App\Models\UserAppraisalKpi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAppraisalController extends Controller
{
    /**
     * =========================================================
     * INDEX
     * =========================================================
     */
    public function index(Request $request)
    {
        $query = UserAppraisal::with([
            'user',
            'manager',
            'skipManager',
            'appraisalCycle',
            'creator',
            'updater',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Employee Access
        |--------------------------------------------------------------------------
        | Admin / Manager can see all appraisals.
        | Other users can see only their own appraisal.
        |--------------------------------------------------------------------------
        */

        if (!Auth::user()->hasRole(['admin', 'manager'])) {
            $query->where(
                'user_id',
                Auth::id()
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery
                        ->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });

                $q->orWhereHas('manager', function ($managerQuery) use ($search) {
                    $managerQuery
                        ->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });

                $q->orWhereHas('appraisalCycle', function ($cycleQuery) use ($search) {
                    $cycleQuery->where(
                        'name',
                        'like',
                        '%' . $search . '%'
                    );
                });

                $q->orWhere(
                    'status',
                    'like',
                    '%' . $search . '%'
                );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Status Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {

            $query->where(
                'status',
                $request->status
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Appraisal Cycle Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('appraisal_cycle_id')) {

            $query->where(
                'appraisal_cycle_id',
                $request->appraisal_cycle_id
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Get Appraisals
        |--------------------------------------------------------------------------
        */

        $userAppraisals = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view(
            'user_appraisals.index',
            compact('userAppraisals')
        );
    }


    /**
     * =========================================================
     * CREATE
     * =========================================================
     */
    public function create()
    {
        /*
        |--------------------------------------------------------------------------
        | Only Admin / Manager
        |--------------------------------------------------------------------------
        */

        if ($user->hasRole('manager')) {

            // Manager can see only his own employees
            $query->where('manager_id', $user->id);
        } elseif (
            !$user->hasRole('admin') &&
            !$user->hasRole('hr')
        ) {

            // Employee can see only his own appraisal
            $query->where('user_id', $user->id);
        }

        /*
        |--------------------------------------------------------------------------
        | Active Appraisal Cycles
        |--------------------------------------------------------------------------
        */

        $appraisalCycles = AppraisalCycle::where(
            'status',
            'Active'
        )
            ->orderBy('start_date', 'desc')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Employees
        |--------------------------------------------------------------------------
        */

        $users = User::where(
            'status',
            'active'
        )
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Managers
        |--------------------------------------------------------------------------
        */

        $managers = User::where(
            'status',
            'active'
        )
            ->where(function ($query) {

                $query->whereJsonContains(
                    'roles',
                    'manager'
                )->orWhereJsonContains(
                    'roles',
                    'admin'
                );
            })
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Skip Managers
        |--------------------------------------------------------------------------
        */

        $skipManagers = User::where(
            'status',
            'active'
        )
            ->where(function ($query) {

                $query->whereJsonContains(
                    'roles',
                    'manager'
                )->orWhereJsonContains(
                    'roles',
                    'admin'
                );
            })
            ->orderBy('name')
            ->get();

        return view(
            'user_appraisals.create',
            compact(
                'appraisalCycles',
                'users',
                'managers',
                'skipManagers'
            )
        );
    }


    /**
     * =========================================================
     * STORE
     * =========================================================
     */
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Only Admin / Manager
        |--------------------------------------------------------------------------
        */

        if (!Auth::user()->hasRole(['admin', 'manager'])) {
            abort(403);
        }

        $validated = $request->validate([

            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'appraisal_cycle_id' => [
                'required',
                'integer',
                'exists:appraisal_cycle,id',
            ],

            'manager_id' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],

            'skip_manager_id' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],

            'user_remarks' => [
                'nullable',
                'string',
            ],

        ], [

            'user_id.required' =>
            'Employee is required.',

            'user_id.exists' =>
            'Selected employee is invalid.',

            'appraisal_cycle_id.required' =>
            'Appraisal cycle is required.',

            'appraisal_cycle_id.exists' =>
            'Selected appraisal cycle is invalid.',

            'manager_id.exists' =>
            'Selected manager is invalid.',

            'skip_manager_id.exists' =>
            'Selected skip manager is invalid.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Appraisal
        |--------------------------------------------------------------------------
        */

        $exists = UserAppraisal::where(
            'user_id',
            $validated['user_id']
        )
            ->where(
                'appraisal_cycle_id',
                $validated['appraisal_cycle_id']
            )
            ->exists();

        if ($exists) {

            return back()
                ->withInput()
                ->withErrors([
                    'user_id' =>
                    'An appraisal already exists for this employee in the selected appraisal cycle.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Default Values
        |--------------------------------------------------------------------------
        */

        $validated['status'] = 'Draft';

        $validated['created_by'] = Auth::id();

        /*
        |--------------------------------------------------------------------------
        | Create
        |--------------------------------------------------------------------------
        */

        UserAppraisal::create($validated);

        return redirect()
            ->route('user-appraisals.index')
            ->with(
                'success',
                'User appraisal created successfully.'
            );
    }


    /**
     * =========================================================
     * EDIT
     * =========================================================
     */
    public function edit(UserAppraisal $userAppraisal)
    {
        /*
        |--------------------------------------------------------------------------
        | Employee Access Validation
        |--------------------------------------------------------------------------
        */

        if (
            !Auth::user()->hasRole(['admin', 'manager']) &&
            $userAppraisal->user_id != Auth::id()
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | Only Admin / Manager can edit appraisal
        |--------------------------------------------------------------------------
        */

        if (!Auth::user()->hasRole(['admin', 'manager'])) {
            abort(403);
        }

        $appraisalCycles = AppraisalCycle::orderBy(
            'start_date',
            'desc'
        )->get();

        $users = User::where(
            'status',
            'active'
        )
            ->orderBy('name')
            ->get();

        $managers = User::where(
            'status',
            'active'
        )
            ->where(function ($query) {

                $query->whereJsonContains(
                    'roles',
                    'manager'
                )->orWhereJsonContains(
                    'roles',
                    'admin'
                );
            })
            ->orderBy('name')
            ->get();

        $skipManagers = User::where(
            'status',
            'active'
        )
            ->where(function ($query) {

                $query->whereJsonContains(
                    'roles',
                    'manager'
                )->orWhereJsonContains(
                    'roles',
                    'admin'
                );
            })
            ->orderBy('name')
            ->get();

        $userAppraisal->load([
            'user',
            'manager',
            'skipManager',
            'appraisalCycle',
        ]);

        return view(
            'user_appraisals.edit',
            compact(
                'userAppraisal',
                'appraisalCycles',
                'users',
                'managers',
                'skipManagers'
            )
        );
    }


    /**
     * =========================================================
     * EDIT ALL KPIs FOR MANAGER REVIEW
     * =========================================================
     */
    public function editKpis(UserAppraisal $userAppraisal)
    {
        /*
        |--------------------------------------------------------------------------
        | Only Admin / Manager can access
        |--------------------------------------------------------------------------
        */

        if (!Auth::user()->hasRole(['admin', 'manager'])) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | Get first KPI of this appraisal
        |--------------------------------------------------------------------------
        */

        $firstKpi = UserAppraisalKpi::where(
            'user_appraisal_id',
            $userAppraisal->id
        )
            ->orderBy('id')
            ->first();

        /*
        |--------------------------------------------------------------------------
        | No KPI assigned
        |--------------------------------------------------------------------------
        */

        if (!$firstKpi) {
            return back()->with(
                'error',
                'No KPI has been assigned to this appraisal.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Open existing single KPI edit page
        |--------------------------------------------------------------------------
        */

        return redirect()->route(
            'user-appraisal-kpis.edit',
            $firstKpi->id
        );
    }


    /**
     * =========================================================
     * FINAL APPROVE APPRAISAL
     * =========================================================
     */
    public function approve(Request $request, $id)
    {
        /*
        |--------------------------------------------------------------------------
        | Only Admin / Manager can approve
        |--------------------------------------------------------------------------
        */

        if (!Auth::user()->hasRole(['admin', 'manager'])) {
            abort(403);
        }

        $appraisal = UserAppraisal::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Manager Remarks Are Required
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'manager_remarks' => [
                'required',
                'string',
                'max:5000',
            ],
        ], [
            'manager_remarks.required' =>
            'Manager remarks are required before approving the appraisal.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Save Manager Remarks
        |--------------------------------------------------------------------------
        */

        $appraisal->manager_remarks =
            trim($request->manager_remarks);

        /*
        |--------------------------------------------------------------------------
        | Manager Approved
        |--------------------------------------------------------------------------
        */

        $appraisal->status = 'Manager Approved';

        $appraisal->updated_by = Auth::id();

        $appraisal->save();

        return redirect()
            ->route('manager-appraisals.index')
            ->with(
                'success',
                'Appraisal approved successfully.'
            );
    }


    /**
     * =========================================================
     * MANAGER REJECT APPRAISAL
     * =========================================================
     */
    public function reject(Request $request, $id)
    {
        /*
        |--------------------------------------------------------------------------
        | Only Admin / Manager can reject
        |--------------------------------------------------------------------------
        */

        if (!Auth::user()->hasRole(['admin', 'manager'])) {
            abort(403);
        }

        $appraisal = UserAppraisal::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Manager Remarks Are Required
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'manager_remarks' => [
                'required',
                'string',
                'max:5000',
            ],
        ], [
            'manager_remarks.required' =>
            'Manager remarks are required before rejecting the appraisal.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Save Manager Remarks
        |--------------------------------------------------------------------------
        */

        $appraisal->manager_remarks =
            trim($request->manager_remarks);

        /*
        |--------------------------------------------------------------------------
        | Manager Rejected
        |--------------------------------------------------------------------------
        */

        $appraisal->status = 'Manager Rejected';

        $appraisal->updated_by = Auth::id();

        $appraisal->save();

        return redirect()
            ->route('manager-appraisals.index')
            ->with(
                'success',
                'Appraisal rejected successfully. Employee can now edit and resubmit the appraisal.'
            );
    }


    /**
     * =========================================================
     * EMPLOYEE RESUBMIT APPRAISAL
     * =========================================================
     */
    public function resubmit(UserAppraisal $userAppraisal)
    {
        /*
    |--------------------------------------------------------------------------
    | Only Employee Who Owns The Appraisal
    |--------------------------------------------------------------------------
    */

        if ($userAppraisal->user_id != Auth::id()) {
            abort(403);
        }

        /*
    |--------------------------------------------------------------------------
    | Only Manager Rejected Appraisal Can Be Resubmitted
    |--------------------------------------------------------------------------
    */

        if ($userAppraisal->status !== 'Manager Rejected') {

            return back()->with(
                'error',
                'Only a manager rejected appraisal can be resubmitted.'
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Reset Parent Appraisal To Draft
    |--------------------------------------------------------------------------
    |
    | Employee needs to submit all KPIs again.
    |
    */

        $userAppraisal->status = 'Draft';

        $userAppraisal->updated_by = Auth::id();

        $userAppraisal->save();

        /*
    |--------------------------------------------------------------------------
    | Reset KPI Statuses
    |--------------------------------------------------------------------------
    |
    | Previously submitted/reviewed/approved KPIs must become
    | Pending again so employee can update and submit them.
    |
    */

        UserAppraisalKpi::where(
            'user_appraisal_id',
            $userAppraisal->id
        )->update([
            'status' => 'Pending',
            'updated_at' => now(),
        ]);

        /*
    |--------------------------------------------------------------------------
    | Redirect To KPI Page
    |--------------------------------------------------------------------------
    */

        return redirect()
            ->route(
                'user-appraisal-kpis.index',
                $userAppraisal->id
            )
            ->with(
                'success',
                'Appraisal reopened successfully. Please review and submit all KPIs again.'
            );
    }


    /**
     * =========================================================
     * UPDATE
     * =========================================================
     */
    public function update(
        Request $request,
        UserAppraisal $userAppraisal
    ) {
        /*
        |--------------------------------------------------------------------------
        | Only Admin / Manager
        |--------------------------------------------------------------------------
        */

        if (!Auth::user()->hasRole(['admin', 'manager'])) {
            abort(403);
        }

        $validated = $request->validate([

            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'appraisal_cycle_id' => [
                'required',
                'integer',
                'exists:appraisal_cycle,id',
            ],

            'manager_id' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],

            'skip_manager_id' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],

            'status' => [
                'required',
                'in:Draft,Submitted,Manager Review,Manager Approved,Manager Rejected,Completed',
            ],

            'user_remarks' => [
                'nullable',
                'string',
            ],

            'manager_remarks' => [
                'nullable',
                'string',
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Appraisal
        |--------------------------------------------------------------------------
        */

        $exists = UserAppraisal::where(
            'user_id',
            $validated['user_id']
        )
            ->where(
                'appraisal_cycle_id',
                $validated['appraisal_cycle_id']
            )
            ->where(
                'id',
                '!=',
                $userAppraisal->id
            )
            ->exists();

        if ($exists) {

            return back()
                ->withInput()
                ->withErrors([
                    'user_id' =>
                    'An appraisal already exists for this employee in the selected appraisal cycle.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Updated By
        |--------------------------------------------------------------------------
        */

        $validated['updated_by'] = Auth::id();

        /*
        |--------------------------------------------------------------------------
        | Update
        |--------------------------------------------------------------------------
        */

        $userAppraisal->update($validated);

        return redirect()
            ->route('user-appraisals.index')
            ->with(
                'success',
                'User appraisal updated successfully.'
            );
    }


    /**
     * =========================================================
     * DELETE
     * =========================================================
     */
    public function destroy(UserAppraisal $userAppraisal)
    {
        /*
        |--------------------------------------------------------------------------
        | Only Admin / Manager
        |--------------------------------------------------------------------------
        */

        if (!Auth::user()->hasRole(['admin', 'manager'])) {
            abort(403);
        }

        $userAppraisal->delete();

        return redirect()
            ->route('user-appraisals.index')
            ->with(
                'success',
                'User appraisal deleted successfully.'
            );
    }


    public function hrApprove(Request $request, $id)
    {
        if (!Auth::user()->hasRole(['hr', 'admin'])) {
            abort(403);
        }

        $appraisal = UserAppraisal::findOrFail($id);

        if ($appraisal->status !== 'Manager Approved') {
            return back()->with(
                'error',
                'This appraisal is not available for HR approval.'
            );
        }

        $request->validate([
            'hr_remarks' => [
                'required',
                'string',
                'max:5000',
            ],
        ], [
            'hr_remarks.required' =>
            'HR remarks are required before approving the appraisal.',
        ]);

        $appraisal->hr_remarks = trim($request->hr_remarks);

        // Final HR status
        $appraisal->status = 'HR Approved';

        $appraisal->updated_by = Auth::id();

        $appraisal->save();

        return redirect()
            ->route('hr-appraisals.index')
            ->with(
                'success',
                'Appraisal approved by HR successfully.'
            );
    }

  
public function hrReject(Request $request, $id)
{
    if (!Auth::user()->hasRole(['hr', 'admin'])) {
        abort(403);
    }

    $appraisal = UserAppraisal::findOrFail($id);

    if (!in_array($appraisal->status, ['Manager Approved', 'HR Approved'])) {
        return back()->with(
            'error',
            'This appraisal is not available for HR rejection.'
        );
    }

    $request->validate([
        'hr_remarks' => [
            'required',
            'string',
            'max:5000',
        ],
    ], [
        'hr_remarks.required' =>
        'HR remarks are required before rejecting the appraisal.',
    ]);

    $appraisal->hr_remarks = trim($request->hr_remarks);

    $appraisal->status = 'HR Rejected';

    $appraisal->updated_by = Auth::id();

    $appraisal->save();

    return redirect()
        ->route('hr-appraisals.index')
        ->with(
            'success',
            'Appraisal rejected by HR and sent back to manager.'
        );
}



    public function managerResubmitToHr(Request $request, $id)
    {
        if (!Auth::user()->hasRole(['manager', 'admin'])) {
            abort(403);
        }

        $appraisal = UserAppraisal::findOrFail($id);

        if ($appraisal->status !== 'HR Rejected') {
            return back()->with(
                'error',
                'Only an HR rejected appraisal can be resubmitted to HR.'
            );
        }

        $request->validate([
            'manager_remarks' => [
                'required',
                'string',
                'max:5000',
            ],
        ], [
            'manager_remarks.required' =>
            'Manager remarks are required before resubmitting the appraisal.',
        ]);

        $appraisal->manager_remarks = trim($request->manager_remarks);

        // Send back to HR
        $appraisal->status = 'Manager Approved';

        $appraisal->updated_by = Auth::id();

        $appraisal->save();

        return redirect()
            ->route('manager-appraisals.index')
            ->with(
                'success',
                'Appraisal resubmitted to HR successfully.'
            );
    }
}
