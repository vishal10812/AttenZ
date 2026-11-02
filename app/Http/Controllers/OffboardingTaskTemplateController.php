<?php

namespace App\Http\Controllers;

use App\Models\OffboardingTaskTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class OffboardingTaskTemplateController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $templates = OffboardingTaskTemplate::orderBy('display_order')
            ->orderBy('id')
            ->get();

        return view(
            'offboarding_task_templates.index',
            compact('templates')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('offboarding_task_templates.create');
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([

            'task_name' => [
                'required',
                'string',
                'max:200',
                'unique:offboarding_task_templates,task_name',
            ],

            'task_category' => [
                'required',
                Rule::in([
                    'HR',
                    'IT',
                    'ADMIN',
                    'FINANCE',
                    'MANAGER',
                    'OTHERS',
                ]),
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'display_order' => [
                'required',
                'integer',
                'min:1',
            ],

            'due_days' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'mandatory_flag' => [
                'nullable',
                'boolean',
            ],

            'status' => [
                'required',
                Rule::in([
                    'ACTIVE',
                    'INACTIVE',
                ]),
            ],
        ]);

        $validated['mandatory_flag'] =
            $request->has('mandatory_flag') ? 1 : 0;

        $validated['created_by'] = Auth::id();

        OffboardingTaskTemplate::create($validated);

        return redirect()
            ->route('offboarding-task-templates.index')
            ->with(
                'success',
                'Offboarding task template created successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $template = OffboardingTaskTemplate::findOrFail($id);

        return view(
            'offboarding_task_templates.edit',
            compact('template')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $template = OffboardingTaskTemplate::findOrFail($id);

        $validated = $request->validate([

            'task_name' => [
                'required',
                'string',
                'max:200',
                Rule::unique(
                    'offboarding_task_templates',
                    'task_name'
                )->ignore($template->id),
            ],

            'task_category' => [
                'required',
                Rule::in([
                    'HR',
                    'IT',
                    'ADMIN',
                    'FINANCE',
                    'MANAGER',
                    'OTHERS',
                ]),
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'display_order' => [
                'required',
                'integer',
                'min:1',
            ],

            'due_days' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'mandatory_flag' => [
                'nullable',
                'boolean',
            ],

            'status' => [
                'required',
                Rule::in([
                    'ACTIVE',
                    'INACTIVE',
                ]),
            ],
        ]);

        $validated['mandatory_flag'] =
            $request->has('mandatory_flag') ? 1 : 0;

        $validated['updated_by'] = Auth::id();

        $template->update($validated);

        return redirect()
            ->route('offboarding-task-templates.index')
            ->with(
                'success',
                'Offboarding task template updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $template = OffboardingTaskTemplate::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Soft delete through INACTIVE status
        |--------------------------------------------------------------------------
        */

        $template->update([
            'status' => 'INACTIVE',
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('offboarding-task-templates.index')
            ->with(
                'success',
                'Offboarding task template deactivated successfully.'
            );
    }
}
