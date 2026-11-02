<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PolicyMaster;
use App\Models\UserPolicyAcceptance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserPolicyAcceptanceController extends Controller
{
    /**
     * Display policy acceptance records.
     */
    public function index()
    {
        $acceptances = UserPolicyAcceptance::with([
            'user',
            'policy',
            'createdBy',
            'updatedBy'
        ])
            ->latest('id')
            ->paginate(15);

        return view(
            'hr_corner.policy_acceptance.index',
            compact('acceptances')
        );
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $users = User::orderBy('name')->get();

        $policies = PolicyMaster::where('is_active', true)
            ->orderBy('policy_name')
            ->get();

        return view(
            'hr_corner.policy_acceptance.create',
            compact('users', 'policies')
        );
    }

    /**
     * Store policy acceptance.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'policy_id' => 'required|exists:policy_master,id',
            'accepted_flag' => 'required|boolean',
            'accepted_at' => 'required|date',
            'remarks' => 'nullable|string|max:500',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        UserPolicyAcceptance::create($validated);

        return redirect()
            ->route('policy-acceptance.index')
            ->with(
                'success',
                'Policy acceptance created successfully.'
            );
    }

    /**
     * Show edit form.
     */
    public function edit(UserPolicyAcceptance $policyAcceptance)
    {
        $users = User::orderBy('name')->get();

        $policies = PolicyMaster::where('is_active', true)
            ->orderBy('policy_name')
            ->get();

        return view(
            'hr_corner.policy_acceptance.edit',
            compact(
                'policyAcceptance',
                'users',
                'policies'
            )
        );
    }

    /**
     * Update policy acceptance.
     */
    public function update(
        Request $request,
        UserPolicyAcceptance $policyAcceptance
    ) {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'policy_id' => 'required|exists:policy_master,id',
            'accepted_flag' => 'required|boolean',
            'accepted_at' => 'required|date',
            'remarks' => 'nullable|string|max:500',
        ]);

        $validated['updated_by'] = Auth::id();

        $policyAcceptance->update($validated);

        return redirect()
            ->route('policy-acceptance.index')
            ->with(
                'success',
                'Policy acceptance updated successfully.'
            );
    }

    /**
     * Delete policy acceptance.
     */
    public function destroy(UserPolicyAcceptance $policyAcceptance)
    {
        $policyAcceptance->delete();

        return redirect()
            ->route('policy-acceptance.index')
            ->with(
                'success',
                'Policy acceptance deleted successfully.'
            );
    }
}
