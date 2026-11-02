<?php

namespace App\Http\Controllers;

use App\Models\CallReviewSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CallReviewSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $settings = CallReviewSetting::orderBy('id')->get();

        return view('call_review_settings.index', compact('settings'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CallReviewSetting $callReviewSetting)
    {
        return view('call_review_settings.edit', compact('callReviewSetting'));
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, CallReviewSetting $callReviewSetting)
    {
        $request->validate([
            'param_value' => 'required|string|max:255',
        ]);

        $callReviewSetting->update([
            'param_value' => $request->param_value,
            'updated_by'  => Auth::id(), // or auth()->id()
        ]);

        return redirect()
            ->route('call-review-settings.index')
            ->with('success', 'Setting updated successfully.');
    }
}
