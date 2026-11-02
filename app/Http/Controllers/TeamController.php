<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeamController extends Controller
{
    /**
     * Display Team List
     */
    public function index(Request $request)
    {
        $query = Team::query();

        // Search
        if ($request->filled('search')) {
            $query->where('team_name', 'like', '%' . $request->search . '%');
        }

        $teams = $query->latest()->paginate(10);

        return view('teams.index', compact('teams'));
    }

    /**
     * Show Create Form
     */
    public function create()
    {
        return view('teams.create');
    }

    /**
     * Store Team
     */
    public function store(Request $request)
    {
        $request->validate([
            'team_name' => 'required|string|max:150|unique:teams,team_name',
            // 'status' => 'required|boolean',
            // 'status_message' => 'nullable|string|max:255',
        ]);

        Team::create([
            'team_name'      => $request->team_name,
            // 'status'         => $request->status,
            // 'status_message' => $request->status_message,
            'created_by'     => Auth::id(),
        ]);

        return redirect()
            ->route('teams.index')
            ->with('success', 'Team created successfully.');
    }
}
