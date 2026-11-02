<?php

namespace App\Http\Controllers;

use App\Models\InvoiceSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceSettingController extends Controller
{
    /**
     * Display the setting.
     */
    public function index()
    {
        $setting = InvoiceSetting::first();

        return view('invoice_settings.index', compact('setting'));
    }

    /**
     * Edit the setting.
     */
    public function edit(InvoiceSetting $invoiceSetting)
    {
        return view('invoice_settings.edit', compact('invoiceSetting'));
    }

    /**
     * Update the setting.
     */
    public function update(Request $request, InvoiceSetting $invoiceSetting)
    {
        $request->validate([
            'gst_percentage' => 'required|numeric|min:0|max:100',
            'tds_percentage' => 'required|numeric|min:0|max:100',
        ]);

        $invoiceSetting->update([
            'gst_percentage' => $request->gst_percentage,
            'tds_percentage' => $request->tds_percentage,
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('invoice-settings.index')
            ->with('success', 'Invoice Settings Updated Successfully.');
    }
}
