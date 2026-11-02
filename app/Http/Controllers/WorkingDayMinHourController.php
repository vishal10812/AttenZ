<?php

namespace App\Http\Controllers;

use App\Models\WorkingDayMinHour;
use Illuminate\Http\Request;

class WorkingDayMinHourController extends Controller
{
    public function index()
    {
        $workingDays = WorkingDayMinHour::orderBy('id')->get();

        return view(
            'working-day-min-hours.index',
            compact('workingDays')
        );
    }

    // Show Edit Form
    public function edit($id)
    {
        $workingDay = WorkingDayMinHour::findOrFail($id);

        return view(
            'working-day-min-hours.edit',
            compact('workingDay')
        );
    }

    // Update Working Day Hours
    public function update(Request $request, $id)
    {
        $request->validate([
            'minimum_hours' => 'required|numeric|min:0|max:24',
        ]);

        $workingDay = WorkingDayMinHour::findOrFail($id);

        $workingDay->minimum_hours = $request->minimum_hours;
        $workingDay->save();

        return redirect()
            ->route('working-day-hours')
            ->with('success', 'Working hours updated successfully.');
    }
}