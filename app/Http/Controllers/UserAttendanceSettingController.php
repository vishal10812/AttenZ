<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AttendanceSetting;
use App\Models\UserAttendanceSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAttendanceSettingController extends Controller
{
    // Display all user attendance settings
    public function index()
    {
        $settings = UserAttendanceSetting::join(
            'users',
            'users.id',
            '=',
            'user_attendance_settings.user_id'
        )
        ->join(
            'attendance_settings',
            'attendance_settings.id',
            '=',
            'user_attendance_settings.param_id'
        )
        ->select(
            'user_attendance_settings.*',
            'users.name as user_name',
            'attendance_settings.param_name',
            'attendance_settings.param_value as master_param_value'
        )
        ->orderBy('user_attendance_settings.id', 'desc')
        ->get();

        return view('user-attendance-settings.index', compact('settings'));
    }

    // Show create form
    public function create()
    {
        $users = User::select('id', 'name')
            ->orderBy('name')
            ->get();

        $parameters = AttendanceSetting::select(
            'id',
            'param_name',
            'param_value'
        )
        ->orderBy('param_name')
        ->get();

        return view(
            'user-attendance-settings.create',
            compact('users', 'parameters')
        );
    }

    // Store new setting
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'param_id' => 'required|exists:attendance_settings,id',
            'param_value' => 'required|string|max:255',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $parameter = AttendanceSetting::findOrFail($validated['param_id']);

        // If master value is true/false, user value must also be true/false
        if ($this->isBooleanValue($parameter->param_value)) {

            if (!$this->isBooleanValue($validated['param_value'])) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'param_value' => 'Please select True or False.'
                    ]);
            }
        }

        // Check duplicate employee parameter
        $exists = UserAttendanceSetting::where(
            'user_id',
            $validated['user_id']
        )
        ->where('param_id', $validated['param_id'])
        ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'param_id' => 'This parameter is already assigned to this employee.'
                ]);
        }

        UserAttendanceSetting::create([
            'user_id' => $validated['user_id'],
            'param_id' => $validated['param_id'],
            'param_value' => $this->normalizeValue($validated['param_value']),
            'remarks' => $validated['remarks'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('user-attendance-settings.index')
            ->with('success', 'User attendance setting created successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $setting = UserAttendanceSetting::findOrFail($id);

        $users = User::select('id', 'name')
            ->orderBy('name')
            ->get();

        $parameters = AttendanceSetting::select(
            'id',
            'param_name',
            'param_value'
        )
        ->orderBy('param_name')
        ->get();

        return view(
            'user-attendance-settings.edit',
            compact('setting', 'users', 'parameters')
        );
    }

    // Update setting
    public function update(Request $request, $id)
    {
        $setting = UserAttendanceSetting::findOrFail($id);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'param_id' => 'required|exists:attendance_settings,id',
            'param_value' => 'required|string|max:255',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $parameter = AttendanceSetting::findOrFail($validated['param_id']);

        // If master value is true/false, user value must also be true/false
        if ($this->isBooleanValue($parameter->param_value)) {

            if (!$this->isBooleanValue($validated['param_value'])) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'param_value' => 'Please select True or False.'
                    ]);
            }
        }

        // Check duplicate employee parameter excluding current record
        $exists = UserAttendanceSetting::where(
            'user_id',
            $validated['user_id']
        )
        ->where('param_id', $validated['param_id'])
        ->where('id', '!=', $id)
        ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'param_id' => 'This parameter is already assigned to this employee.'
                ]);
        }

        $setting->update([
            'user_id' => $validated['user_id'],
            'param_id' => $validated['param_id'],
            'param_value' => $this->normalizeValue($validated['param_value']),
            'remarks' => $validated['remarks'] ?? null,
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('user-attendance-settings.index')
            ->with('success', 'User attendance setting updated successfully.');
    }

    // Delete setting
    public function destroy($id)
    {
        $setting = UserAttendanceSetting::findOrFail($id);

        $setting->delete();

        return redirect()
            ->route('user-attendance-settings.index')
            ->with('success', 'User attendance setting deleted successfully.');
    }

    // Check whether value is true or false
    private function isBooleanValue($value)
    {
        return in_array(
            strtolower(trim((string) $value)),
            ['true', 'false'],
            true
        );
    }

    // Normalize boolean values before saving
    private function normalizeValue($value)
    {
        $value = trim((string) $value);

        if ($this->isBooleanValue($value)) {
            return strtolower($value);
        }

        return $value;
    }
}