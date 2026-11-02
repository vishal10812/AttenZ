<?php

namespace App\Http\Controllers;

use App\Models\OnboardingTaskTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnboardingTaskTemplateController extends Controller
{
    public function index()
    {
        $templates = OnboardingTaskTemplate::with([
            'createdBy',
            'updatedBy'
        ])
            ->latest('id')
            ->paginate(15);

        return view(
            'onboarding.task_template.index',
            compact('templates')
        );
    }

    public function create()
    {
        return view('onboarding.task_template.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'task_name' => 'required|string|max:255',
            'owner_type' => 'required|in:HR,IT,ADMIN,MANAGER',
            'is_mandatory' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:0',
            'due_days' => 'required|integer|min:0',
        ]);

        $validated['is_mandatory'] = $request->boolean('is_mandatory');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        OnboardingTaskTemplate::create($validated);

        return redirect()
            ->route('onboarding.task-template.index')
            ->with('success', 'Task template created successfully.');
    }

    public function edit(OnboardingTaskTemplate $taskTemplate)
    {
        return view(
            'onboarding.task_template.edit',
            compact('taskTemplate')
        );
    }

    public function update(
        Request $request,
        OnboardingTaskTemplate $taskTemplate
    ) {
        $validated = $request->validate([
            'task_name' => 'required|string|max:255',
            'owner_type' => 'required|in:HR,IT,ADMIN,MANAGER',
            'is_mandatory' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:0',
            'due_days' => 'required|integer|min:0',
        ]);

        $validated['is_mandatory'] = $request->boolean('is_mandatory');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['updated_by'] = Auth::id();

        $taskTemplate->update($validated);

        return redirect()
            ->route('onboarding.task-template.index')
            ->with('success', 'Task template updated successfully.');
    }

    public function destroy(OnboardingTaskTemplate $taskTemplate)
    {
        $taskTemplate->delete();

        return redirect()
            ->route('onboarding.task-template.index')
            ->with('success', 'Task template deleted successfully.');
    }
}