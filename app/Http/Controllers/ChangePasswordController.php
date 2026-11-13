<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    /**
     * Show Change Password Page
     */
    public function index()
    {
        return view('profile.change-password');
    }

    /**
     * Update User Password
     */
    public function update(Request $request)
    {
        // Step 1: Check Old Password
        $request->validate([
            'current_password' => ['required', 'current_password'],
        ], [
            'current_password.required' => 'Please enter your old password.',
            'current_password.current_password' => 'Your old password is incorrect.',
        ]);

        // Step 2: Validate New Password
        $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
            ],
        ], [
            'password.required' => 'Please enter your new password.',
            'password.min' => 'New password must be at least 8 characters.',
            'password.confirmed' => 'New password and confirm password do not match.',
            'password.different' => 'New password must be different from your old password.',
        ]);

        // Step 3: Get Logged-in User
        $user = Auth::user();

        // Step 4: Update Password
        $user->password = Hash::make($request->password);
        $user->save();

        // Step 5: Redirect with Success Message
        return redirect()
            ->route('profile')
            ->with('success', 'Password changed successfully.');
    }
}