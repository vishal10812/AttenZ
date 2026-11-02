<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class DesktopSettingController extends Controller
{
    /**
     * Display a listing of the settings.
     */
    public function index()
    {
        $settings = Setting::orderBy('updated_on', 'desc')->get();

        return view('desktop_settings.index', compact('settings'));
    }

    /**
     * Show the form for editing the specified setting.
     */
    public function edit($id)
    {
        $setting = Setting::findOrFail($id);

        return view('desktop_settings.edit', compact('setting'));
    }

    /**
     * Update the specified setting in database.
     */
    public function update(Request $request, $id)
    {
        $setting = Setting::findOrFail($id);

        $validated = $request->validate([
            'param_name' => 'required|string|max:255',
            'param_value' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $setting->update([
            'param_name' => $validated['param_name'],
            'param_value' => $validated['param_value'] ?? null,
            'description' => $validated['description'] ?? null,
            'updated_on' => now(),
            'updated_by' => auth()->id(),
        ]);

        return redirect()
            ->route('desktop-settings.index')
            ->with('success', 'Setting updated successfully.');
    }
}