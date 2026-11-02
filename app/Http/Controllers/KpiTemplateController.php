<?php

namespace App\Http\Controllers;

use App\Models\KpiTemplate;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KpiTemplateController extends Controller
{
    public function index(Request $request)
    {
        $query = KpiTemplate::with([
            'creator',
            'updater',
        ]);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('team_id', 'like', '%' . $search . '%')
                    ->orWhere('target', 'like', '%' . $search . '%')
                    ->orWhere('weightage', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Active / Inactive filter
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $kpiTemplates = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('kpi_templates.index', compact('kpiTemplates'));
    }

    public function create()
    {
        $teams = Team::orderBy('team_name')->get();

        return view('kpi_templates.create', compact('teams'));
    }

    // public function create()
    // {
    //     return view('kpi_templates.create');
    // }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'team_id' => [
                'required',
                'integer',
            ],

            'target' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999999999.99',
            ],

            'weightage' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ], [
            'name.required' => 'KPI template name is required.',

            'team_id.required' => 'Team is required.',
            'team_id.integer' => 'Team must be a valid number.',

            'target.numeric' => 'Target must be a number.',
            'target.min' => 'Target cannot be negative.',

            'weightage.numeric' => 'Weightage must be a number.',
            'weightage.min' => 'Weightage cannot be negative.',
            'weightage.max' => 'Weightage cannot be greater than 100.',

            'is_active.required' => 'Status is required.',
        ]);

        $validated['created_by'] = Auth::id();

        KpiTemplate::create($validated);

        return redirect()
            ->route('kpi-templates.index')
            ->with('success', 'KPI template created successfully.');
    }

    public function edit(KpiTemplate $kpiTemplate)
    {
        $teams = Team::orderBy('team_name')->get();

        return view(
            'kpi_templates.edit',
            compact('kpiTemplate', 'teams')
        );
    }

    public function update(Request $request, KpiTemplate $kpiTemplate)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'team_id' => [
                'required',
                'integer',
            ],

            'target' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999999999.99',
            ],

            'weightage' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ], [
            'name.required' => 'KPI template name is required.',

            'team_id.required' => 'Team is required.',
            'team_id.integer' => 'Team must be a valid number.',

            'target.numeric' => 'Target must be a number.',
            'target.min' => 'Target cannot be negative.',

            'weightage.numeric' => 'Weightage must be a number.',
            'weightage.min' => 'Weightage cannot be negative.',
            'weightage.max' => 'Weightage cannot be greater than 100.',

            'is_active.required' => 'Status is required.',
        ]);

        $validated['updated_by'] = Auth::id();

        $kpiTemplate->update($validated);

        return redirect()
            ->route('kpi-templates.index')
            ->with('success', 'KPI template updated successfully.');
    }

    public function destroy(KpiTemplate $kpiTemplate)
    {
        $kpiTemplate->delete();

        return redirect()
            ->route('kpi-templates.index')
            ->with('success', 'KPI template deleted successfully.');
    }
}
