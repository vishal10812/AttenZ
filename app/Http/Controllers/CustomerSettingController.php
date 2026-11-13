<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerSetting;
use Illuminate\Support\Facades\Auth;

class CustomerSettingController extends Controller
{
    public function edit()
    {
        $settings = CustomerSetting::whereIn('param_name', [
            'ats_client_code',
            'ats_system_user_user_id',
            'ats_system_user_user_password',
        ])->get()->keyBy('param_name');

        return view('customer-setting.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'ats_client_code' => 'nullable|string|max:255',
            'ats_system_user_user_id' => 'nullable|string|max:255',
            'ats_system_user_user_password' => 'nullable|string|max:255',
        ]);

        $parameters = [
            'ats_client_code',
            'ats_system_user_user_id',
            'ats_system_user_user_password',
        ];

        foreach ($parameters as $parameter) {
            CustomerSetting::where('param_name', $parameter)->update([
                'param_value' => $request->input($parameter),
                'updated_by' => Auth::id(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Customer settings updated successfully.');
    }
}