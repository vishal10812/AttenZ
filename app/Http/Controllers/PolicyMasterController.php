<?php

namespace App\Http\Controllers;

use App\Models\PolicyMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PolicyMasterController extends Controller
{
    /**
     * Display a listing of policies.
     */
    public function index()
    {
        $policies = PolicyMaster::with([
            'createdBy',
            'updatedBy'
        ])
            ->latest('id')
            ->paginate(15);

        return view(
            'hr_corner.policies.index',
            compact('policies')
        );
    }

    /**
     * Show the form for creating a new policy.
     */
    public function create()
    {
        return view('hr_corner.policies.create');
    }

    /**
     * Store a newly created policy.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'policy_code' => 'required|string|max:50',
            'policy_name' => 'required|string|max:255',
            'version_no' => 'required|string|max:20',
            'policy_description' => 'nullable|string',
            'attachment_path' => 'nullable|string|max:500',
            'is_mandatory' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after_or_equal:effective_from',
        ]);

        $validated['is_mandatory'] = $request->boolean('is_mandatory');
        $validated['is_active'] = $request->boolean('is_active');

        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        PolicyMaster::create($validated);

        return redirect()
            ->route('policy.index')
            ->with('success', 'Policy created successfully.');
    }

    /**
     * Show the form for editing the specified policy.
     */
    public function edit(PolicyMaster $policy)
    {
        return view(
            'hr_corner.policies.edit',
            compact('policy')
        );
    }

    /**
     * Update the specified policy.
     */
    public function update(
        Request $request,
        PolicyMaster $policy
    ) {
        $validated = $request->validate([
            'policy_code' => 'required|string|max:50',
            'policy_name' => 'required|string|max:255',
            'version_no' => 'required|string|max:20',
            'policy_description' => 'nullable|string',
            'attachment_path' => 'nullable|string|max:500',
            'is_mandatory' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after_or_equal:effective_from',
        ]);

        $validated['is_mandatory'] = $request->boolean('is_mandatory');
        $validated['is_active'] = $request->boolean('is_active');

        $validated['updated_by'] = Auth::id();

        $policy->update($validated);

        return redirect()
            ->route('policy.index')
            ->with('success', 'Policy updated successfully.');
    }

    /**
     * Remove the specified policy.
     */
    public function destroy(PolicyMaster $policy)
    {
        $policy->delete();

        return redirect()
            ->route('policy.index')
            ->with('success', 'Policy deleted successfully.');
    }
}
