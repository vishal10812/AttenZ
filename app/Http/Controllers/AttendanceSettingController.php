<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceSettingController extends Controller
{
    public function index()
    {
        $settings = AttendanceSetting::orderBy('id')->get();

        return view('attendance_settings.index', compact('settings'));
    }

    public function edit(AttendanceSetting $attendanceSetting)
    {
        return view('attendance_settings.edit', compact('attendanceSetting'));
    }

    public function update(Request $request, AttendanceSetting $attendanceSetting)
    {
        $request->validate([
            'param_value' => 'required',
        ]);

        $attendanceSetting->update([
            'param_value' => $request->param_value,
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('attendance-settings.index')
            ->with('success', 'Attendance setting updated successfully.');
    }
}
