<?php

namespace App\Http\Controllers;

use App\Models\AttendanceLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceLocationController extends Controller
{
    public function index(Request $request)
    {
        $query = AttendanceLocation::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('location_name', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type') && in_array($request->type, ['office', 'home'], true)) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'], true)) {
            $query->where('is_active', $request->status === 'active' ? 1 : 0);
        }

        $locations = $query->latest()
            ->paginate(20)
            ->withQueryString();

        $totalLocations = AttendanceLocation::count();
        $activeCount = AttendanceLocation::where('is_active', 1)->count();
        $officeCount = AttendanceLocation::where('type', 'office')->count();
        $homeCount = AttendanceLocation::where('type', 'home')->count();

        return view(
            'attendance_locations.index',
            compact('locations', 'totalLocations', 'activeCount', 'officeCount', 'homeCount')
        );
    }

    public function create()
    {
        return view('attendance_locations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'location_name' => 'required|max:255',
            'type' => 'required|in:office,home',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'required|integer|min:1',

        ]);

        AttendanceLocation::create([
            'location_name' => $request->location_name,
            'type' => $request->type,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius' => $request->radius,
            'is_active' => $request->has('is_active'),
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);


        return redirect()
            ->route('attendance-locations.index')
            ->with('success', 'Location created successfully.');
    }

    public function edit(AttendanceLocation $attendanceLocation)
    {
        return view(
            'attendance_locations.edit',
            compact('attendanceLocation')
        );
    }

    public function update(Request $request, AttendanceLocation $attendanceLocation)
    {
        $request->validate([
            'location_name' => 'required|max:255',
            'type' => 'required|in:office,home',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'required|integer|min:1',

        ]);

        $attendanceLocation->update([
            'location_name' => $request->location_name,
            'type' => $request->type,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius' => $request->radius,
            'is_active' => $request->has('is_active'),
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('attendance-locations.index')
            ->with('success', 'Location updated successfully.');
    }

    public function destroy(AttendanceLocation $attendanceLocation)
    {
        $attendanceLocation->delete();

        return redirect()
            ->route('attendance-locations.index')
            ->with('success', 'Location deleted successfully.');
    }
}
