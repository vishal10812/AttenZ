<?php

namespace App\Http\Controllers;

use App\Models\SlaPolicy;
use Illuminate\Http\Request;

class SlaPolicyController extends Controller
{
    public function index(Request $request)
    {
        $query = SlaPolicy::query();

        if ($request->search) {
            $query->where('sla_name', 'like', '%' . $request->search . '%');
        }

        $slaPolicies = $query->latest()->paginate(10);

        return view('sla_policies.index', compact('slaPolicies'));
    }

    public function create()
    {
        return view('sla_policies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'sla_name'           => 'required|max:255',
            'priority_level'     => 'required|in:Low,Medium,High,Critical',
            'response_minutes'   => 'required|integer|min:1',
            'resolution_minutes' => 'required|integer|min:1',
            'description'        => 'required',
            'active'             => 'required|boolean',
        ]);

        SlaPolicy::create($request->all());

        return redirect()->route('sla-policies.index')
            ->with('success', 'SLA Policy created successfully.');
    }

    public function edit(SlaPolicy $sla_policy)
    {
        return view('sla_policies.edit', compact('sla_policy'));
    }

    public function update(Request $request, SlaPolicy $sla_policy)
    {
        $request->validate([
            'sla_name'           => 'required|max:255',
            'priority_level'     => 'required|in:Low,Medium,High,Critical',
            'response_minutes'   => 'required|integer|min:1',
            'resolution_minutes' => 'required|integer|min:1',
            'description'        => 'required',
            'active'             => 'required|boolean',
        ]);

        $sla_policy->update($request->all());

        return redirect()->route('sla-policies.index')
            ->with('success', 'SLA Policy updated successfully.');
    }

    public function destroy(SlaPolicy $sla_policy)
    {
        $sla_policy->delete();

        return redirect()->route('sla-policies.index')
            ->with('success', 'SLA Policy deleted successfully.');
    }
}
