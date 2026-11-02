<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GroupType;
use Illuminate\Http\Request;

class GroupTypeController extends Controller
{
    public function index()
    {
        $groupTypes = GroupType::latest()->paginate(10);
        return view('group_types.index', compact('groupTypes'));
    }

    public function create()
    {
        return view('group_types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:group_types,name',
            'description' => 'nullable|string',
            'status'      => 'required|in:0,1',
        ]);

        GroupType::create($request->all());

        return redirect()->route('group-types.index')->with('success', 'Group Type created successfully.');
    }

    public function show(string $id)
    {
        $groupType = GroupType::findOrFail($id);
        return view('group_types.show', compact('groupType'));
    }

    public function edit(string $id)
    {
        $groupType = GroupType::findOrFail($id);
        return view('group_types.edit', compact('groupType'));
    }

    public function update(Request $request, string $id)
    {
        $groupType = GroupType::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255|unique:group_types,name,' . $groupType->id,
            'description' => 'nullable|string',
            'status'      => 'required|in:0,1',
        ]);

        $groupType->update($request->all());

        return redirect()->route('group-types.index')->with('success', 'Group Type updated successfully.');
    }

    public function destroy(string $id)
    {
        $groupType = GroupType::findOrFail($id);
        $groupType->delete();

        return redirect()->route('group-types.index')->with('success', 'Group Type deleted successfully.');
    }
}
