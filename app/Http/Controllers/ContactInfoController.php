<?php

namespace App\Http\Controllers;

use App\Models\ContactInfo;
use App\Models\User;
use Illuminate\Http\Request;

class ContactInfoController extends Controller
{
    /**
     * Show Contact Information Form (Create/Edit)
     */
    public function edit($userId)
    {
        $user = User::findOrFail($userId);

        $contactInfo = ContactInfo::firstOrNew([
            'user_id' => $userId
        ]);

        return view('address.edit', compact('user', 'contactInfo'));
    }

    /**
     * Store Contact Information
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'             => 'required|exists:users,id',
            'name'                => 'nullable|string|max:255',
            'mobile'              => 'nullable|string|max:20',
            'email'               => 'nullable|email|max:255',
            'current_address'     => 'nullable|string',
            'permanent_address'   => 'nullable|string',
            'emergency_address'   => 'nullable|string',
            'emergency_name'   => 'nullable|string',
            'emergency_mobile'   => 'nullable|string',
        ]);

        ContactInfo::updateOrCreate(
            ['user_id' => $validated['user_id']],
            $validated
        );

        return redirect()
            ->route('users.contact-info', $validated['user_id'])
            ->with('success', 'Contact information saved successfully.');
    }

    /**
     * Update Contact Information
     */
    public function update(Request $request, ContactInfo $contactInfo)
    {
        $validated = $request->validate([
            'name'                => 'nullable|string|max:255',
            'mobile'              => 'nullable|string|max:20',
            'email'               => 'nullable|email|max:255',
            'current_address'     => 'nullable|string',
            'permanent_address'   => 'nullable|string',
            'emergency_address'   => 'nullable|string',
            'emergency_name'   => 'nullable|string',
            'emergency_mobile'   => 'nullable|string',
        ]);

        $contactInfo->update($validated);

        return redirect()
            ->route('users.contact-info', $contactInfo->user_id)
            ->with('success', 'Contact information updated successfully.');
    }

    /**
     * Delete Contact Information
     */
    public function destroy(ContactInfo $contactInfo)
    {
        $userId = $contactInfo->user_id;

        $contactInfo->delete();

        return redirect()
            ->route('users.contact-info', $userId)
            ->with('success', 'Contact information deleted successfully.');
    }
}
