<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Watcher;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class WatcherController extends Controller
{
    public function index(Request $request)
    {
        $query = Watcher::with(['ticket', 'user', 'creator']);
        
        if ($request->filled('ticket_id')) {
            $query->where('ticket_id', $request->ticket_id);
        }

        $watchers = $query->latest()->paginate(15);
        $tickets = Ticket::latest()->get();
        $users = User::orderBy('name')->get();

        return view('watchers.index', compact('watchers', 'tickets', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'user_id'   => 'required|exists:users,id',
        ]);

        $exists = Watcher::where('ticket_id', $request->ticket_id)
            ->where('user_id', $request->user_id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'This user is already watching this ticket.');
        }

        Watcher::create([
            'ticket_id'  => $request->ticket_id,
            'user_id'    => $request->user_id,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Watcher added successfully.');
    }

    public function destroy(string $id)
    {
        $watcher = Watcher::findOrFail($id);
        $watcher->delete();

        return redirect()->back()->with('success', 'Watcher removed successfully.');
    }
}
