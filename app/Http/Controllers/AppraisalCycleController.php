<?php

namespace App\Http\Controllers;

use App\Models\AppraisalCycle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppraisalCycleController extends Controller
{
    /**
     * Display appraisal cycles.
     */
    public function index(Request $request)
    {
        $query = AppraisalCycle::with([
            'creator',
            'updater',
        ]);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('status', 'like', '%' . $search . '%');
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $appraisalCycles = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('appraisal_cycles.index', compact('appraisalCycles'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('appraisal_cycles.create');
    }

    /**
     * Store appraisal cycle.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:Draft,Active,Closed',
        ], [
            'name.required' => 'Appraisal cycle name is required.',
            'start_date.required' => 'Start date is required.',
            'end_date.required' => 'End date is required.',
            'end_date.after_or_equal' => 'End date must be greater than or equal to start date.',
            'status.required' => 'Status is required.',
        ]);

        $validated['created_by'] = Auth::id();

        AppraisalCycle::create($validated);

        return redirect()
            ->route('appraisal-cycles.index')
            ->with('success', 'Appraisal cycle created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(AppraisalCycle $appraisalCycle)
    {
        return view('appraisal_cycles.edit', compact('appraisalCycle'));
    }

    /**
     * Update appraisal cycle.
     */
    public function update(Request $request, AppraisalCycle $appraisalCycle)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:Draft,Active,Closed',
        ], [
            'name.required' => 'Appraisal cycle name is required.',
            'start_date.required' => 'Start date is required.',
            'end_date.required' => 'End date is required.',
            'end_date.after_or_equal' => 'End date must be greater than or equal to start date.',
            'status.required' => 'Status is required.',
        ]);

        $validated['updated_by'] = Auth::id();

        $appraisalCycle->update($validated);

        return redirect()
            ->route('appraisal-cycles.index')
            ->with('success', 'Appraisal cycle updated successfully.');
    }

    /**
     * Delete appraisal cycle.
     */
    public function destroy(AppraisalCycle $appraisalCycle)
    {
        $appraisalCycle->delete();

        return redirect()
            ->route('appraisal-cycles.index')
            ->with('success', 'Appraisal cycle deleted successfully.');
    }

    /**
     * Show users for appraisal initiation.
     */
    /**
     * Show users for appraisal initiation.
     */
    public function initiate(AppraisalCycle $appraisalCycle)
    {
        // Only Active appraisal cycle can be initiated
        if ($appraisalCycle->status !== 'Active') {
            return redirect()
                ->route('appraisal-cycles.index')
                ->with(
                    'error',
                    'Appraisal initiation is not allowed. The appraisal cycle must be Active.'
                );
        }

        $user = Auth::user();

        $query = \App\Models\User::with('team')
            ->where('status', 'active');

        // Manager can see only his own employees
        if ($user->hasRole('manager')) {
            $query->where('manager_id', $user->id);
        }

        $users = $query
            ->orderBy('name')
            ->get();

        return view('appraisal_cycles.initiate', compact(
            'appraisalCycle',
            'users'
        ));
    }

    /**
     * Create user appraisal records.
     */
    public function initiateStore(Request $request, AppraisalCycle $appraisalCycle)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'required|integer|exists:users,id',
        ]);

        foreach ($request->user_ids as $userId) {

            $user = \App\Models\User::find($userId);

            // Prevent duplicate appraisal for same user and cycle
            $exists = \App\Models\UserAppraisal::where(
                'user_id',
                $userId
            )
                ->where(
                    'appraisal_cycle_id',
                    $appraisalCycle->id
                )
                ->exists();

            if ($exists) {
                continue;
            }

            \App\Models\UserAppraisal::create([
                'user_id' => $userId,
                'appraisal_cycle_id' => $appraisalCycle->id,
                'manager_id' => $user->manager_id ?? null,
                'status' => 'Draft',
                'created_by' => Auth::id(),
            ]);
        }

        return redirect()
            ->route('appraisal-cycles.index')
            ->with(
                'success',
                'Appraisal initiated successfully.'
            );
    }
}
