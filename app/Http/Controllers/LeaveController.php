<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $leaves = Leave::latest()->get();

        return view('leave.index', compact('leaves'));
    }

     public function managerIndex()
    {
        
      
        $user = Auth::user();

        if (! $user->hasAnyRole(['admin', 'manager'])) {
            abort(403, 'Unauthorized Access');
        }

        $query = LeaveRequest::with([
            'leaveType',
            'employee',
        ])
            ->where('status', 'submitted');

        // Managers can approve only their employees' requests; Admin can approve all
        if (! $user->hasRole('admin')) {
            $query->whereHas('employee', function ($q) use ($user) {
                $q->where('manager_id', $user->id);
            });
        }

        $leaveRequests = $query
            ->latest()
            ->paginate(10);

        return view('leave_requests.manager', compact('leaveRequests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('leave.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'leave_type' => 'required',
            'duration'   => 'required',
            'start_date' => 'required|date',
            'end_date'   => 'required|date',
        ]);

        Leave::create([
            'leave_type' => $request->leave_type,
            'duration'   => $request->duration,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'remarks'    => $request->remarks,
        ]);

        return redirect()
            ->route('leave.index')
            ->with('success', 'Leave created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Leave $leave)
    {
        return view('leave.show', compact('leave'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $leave = Leave::findOrFail($id);

    return view('leave.edit', compact('leave'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Leave $leave)
    {
        $request->validate([
            'leave_type' => 'required',
            'duration'   => 'required',
            'start_date' => 'required|date',
            'end_date'   => 'required|date',
        ]);

        $leave->update([
            'leave_type' => $request->leave_type,
            'duration'   => $request->duration,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'remarks'    => $request->remarks,
        ]);

        return redirect()
            ->route('leave.index')
            ->with('success', 'Leave updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Leave $leave)
    {
        $leave->delete();

        return redirect()
            ->route('leave.index')
            ->with('success', 'Leave deleted successfully.');
    }
}