<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserLiveLocationSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserLiveLocationSettingController extends Controller
{
    /**
     * Display a listing of live location settings.
     */
    public function index()
    {
        $settings = UserLiveLocationSetting::with('user')
            ->latest('id')
            ->paginate(10);

        return view(
            'user_live_location_settings.index',
            compact('settings')
        );
    }

    /**
     * Show the form for creating a new setting.
     */
    public function create()
    {
        $users = User::orderBy('name')->get();

        return view(
            'user_live_location_settings.create',
            compact('users')
        );
    }

    /**
     * Store a newly created setting.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                'exists:users,id',
                'unique:user_live_location_settings,user_id',
            ],

            'tracking_enabled' => [
                'required',
                'boolean',
            ],

            'tracking_interval_seconds' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        UserLiveLocationSetting::create($validated);

        return redirect()
            ->route('user-live-location-settings.index')
            ->with(
                'success',
                'Live location setting created successfully.'
            );
    }

    /**
     * Show the form for editing the specified setting.
     */
    public function edit(UserLiveLocationSetting $userLiveLocationSetting)
    {
        $users = User::orderBy('name')->get();

        return view(
            'user_live_location_settings.edit',
            compact(
                'userLiveLocationSetting',
                'users'
            )
        );
    }

    /**
     * Update the specified setting.
     */
    public function update(
        Request $request,
        UserLiveLocationSetting $userLiveLocationSetting
    ) {
        $validated = $request->validate([
            'user_id' => [
                'required',
                'exists:users,id',
                'unique:user_live_location_settings,user_id,' .
                    $userLiveLocationSetting->id,
            ],

            'tracking_enabled' => [
                'required',
                'boolean',
            ],

            'tracking_interval_seconds' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $validated['updated_by'] = Auth::id();

        $userLiveLocationSetting->update($validated);

        return redirect()
            ->route('user-live-location-settings.index')
            ->with(
                'success',
                'Live location setting updated successfully.'
            );
    }

    /**
     * Remove the specified setting.
     */
    public function destroy(
        UserLiveLocationSetting $userLiveLocationSetting
    ) {
        $userLiveLocationSetting->delete();

        return redirect()
            ->route('user-live-location-settings.index')
            ->with(
                'success',
                'Live location setting deleted successfully.'
            );
    }
}