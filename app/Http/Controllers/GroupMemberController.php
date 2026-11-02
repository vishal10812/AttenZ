<?php

namespace App\Http\Controllers;

use App\Models\GroupMember;
use App\Models\SupportGroup;
use App\Models\User;
use App\Models\GroupType;
use Illuminate\Http\Request;

class GroupMemberController extends Controller
{
    public function index(Request $request)
    {
        $query = GroupMember::with(['supportGroup', 'user']);

        $selectedGroup = $request->group_id;

        if ($selectedGroup) {
            $query->where('group_id', $selectedGroup);
        }

        $groupMembers = $query->latest()->paginate(10);

        return view('group_members.index', compact(
            'groupMembers',
            'selectedGroup'
        ));
    }

    public function create(Request $request)
    {
        $groups = SupportGroup::where('status', 1)
            ->orderBy('group_name')
            ->get();

        $users = User::orderBy('name')->get();

        $selectedGroup = $request->group_id;

        return view('group_members.create', compact(
            'groups',
            'users',
            'selectedGroup'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'group_id'      => 'required|exists:support_groups,id',
            'user_id'       => 'required|exists:users,id',
        ]);

        $groupMember = GroupMember::create($request->all());

        return redirect()->route('group-members.index', array_filter([
            'group_id'      => $request->origin_group_id,
        ]))->with('success', 'Group member added successfully.');
    }

    public function edit(GroupMember $group_member)
    {
        $groups = SupportGroup::where('status', 1)->get();
        $users = User::orderBy('name')->get();

        return view('group_members.edit', compact(
            'group_member',
            'groups',
            'users'
        ));
    }

    public function update(Request $request, GroupMember $group_member)
    {
        $request->validate([
            'group_id'      => 'required|exists:support_groups,id',
            'user_id'       => 'required|exists:users,id',
        ]);

        $group_member->update($request->all());

        return redirect()->route('group-members.index', ['group_id' => $group_member->group_id])
            ->with('success', 'Group member updated successfully.');
    }

    public function destroy(GroupMember $group_member)
    {
        $group_id = $group_member->group_id;
        $group_member->delete();

        return redirect()->route('group-members.index', ['group_id' => $group_id])
            ->with('success', 'Group member deleted successfully.');
    }
}
