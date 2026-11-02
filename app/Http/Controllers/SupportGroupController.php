<?php

namespace App\Http\Controllers;

use App\Models\SupportGroup;
use App\Models\GroupType;
use Illuminate\Http\Request;

class SupportGroupController extends Controller
{
    public function index(Request $request)
    {
        $query = SupportGroup::with('groupType');

        if ($request->search) {
            $query->where('group_name', 'like', '%' . $request->search . '%')
                ->orWhere('email', 'like', '%' . $request->search . '%');
        }

        $supportGroups = $query->latest()->paginate(10);

        return view('support_groups.index', compact('supportGroups'));
    }

    public function create()
    {
        $groupTypes = GroupType::where('status', 1)->orderBy('name')->get();
        return view('support_groups.create', compact('groupTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'group_name'    => 'required|max:255',
            'email'         => 'nullable|email',
            'description'   => 'nullable',
            'status'        => 'required|boolean',
            'group_type_id' => 'required|exists:group_types,id',
        ]);

        SupportGroup::create($request->all());

        return redirect()->route('support-groups.index')
            ->with('success', 'Support Group created successfully.');
    }

    public function edit(SupportGroup $support_group)
    {
        $groupTypes = GroupType::where('status', 1)->orderBy('name')->get();
        return view('support_groups.edit', compact('support_group', 'groupTypes'));
    }

    public function update(Request $request, SupportGroup $support_group)
    {
        $request->validate([
            'group_name'    => 'required|max:255',
            'email'         => 'nullable|email',
            'description'   => 'nullable',
            'status'        => 'required|boolean',
            'group_type_id' => 'required|exists:group_types,id',
        ]);

        $support_group->update($request->all());

        return redirect()->route('support-groups.index')
            ->with('success', 'Support Group updated successfully.');
    }

    public function destroy(SupportGroup $support_group)
    {
        $support_group->delete();

        return redirect()->route('support-groups.index')
            ->with('success', 'Support Group deleted successfully.');
    }
}
