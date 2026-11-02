<?php

namespace App\Http\Controllers;

use App\Models\ResignationReason;
use Illuminate\Http\Request;

class ResignationReasonController extends Controller
{
    // ============================================================
    // INDEX
    // ============================================================
    public function index()
    {
        $reasons = ResignationReason::orderBy('id', 'desc')->get();

        return view(
            'resignation_reasons.index',
            compact('reasons')
        );
    }

    // ============================================================
    // CREATE
    // ============================================================
    public function create()
    {
        return view('resignation_reasons.create');
    }

    // ============================================================
    // STORE
    // ============================================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reason_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:ACTIVE,INACTIVE',
        ]);

        ResignationReason::create($validated);

        return redirect()
            ->route('resignation-reasons.index')
            ->with('success', 'Resignation reason created successfully.');
    }

    // ============================================================
    // EDIT
    // ============================================================
    public function edit(ResignationReason $resignationReason)
    {
        return view(
            'resignation_reasons.edit',
            compact('resignationReason')
        );
    }

    // ============================================================
    // UPDATE
    // ============================================================
    public function update(
        Request $request,
        ResignationReason $resignationReason
    ) {
        $validated = $request->validate([
            'reason_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:ACTIVE,INACTIVE',
        ]);

        $resignationReason->update($validated);

        return redirect()
            ->route('resignation-reasons.index')
            ->with('success', 'Resignation reason updated successfully.');
    }

    // ============================================================
    // DESTROY
    // ============================================================
    public function destroy(ResignationReason $resignationReason)
    {
        $resignationReason->delete();

        return redirect()
            ->route('resignation-reasons.index')
            ->with('success', 'Resignation reason deleted successfully.');
    }
}
