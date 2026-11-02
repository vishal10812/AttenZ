<?php

namespace App\Http\Controllers;

use App\Models\UserViolation;
use App\Models\UserViolationRemark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserViolationRemarkController extends Controller
{
    /**
     * Store a new remark.
     */
    public function store(
        Request $request,
        UserViolation $userViolation
    ) {
        $request->validate([
            'remark_type' => 'required|string|max:100',
            'remarks' => 'required|string',
            'attachment' => 'nullable|file|max:5120',
        ]);

        $attachmentPath = null;

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')
                ->store('user-violation-remarks', 'public');
        }

        UserViolationRemark::create([
            'violation_id' => $userViolation->id,
            'remark_type' => $request->remark_type,
            'remarks' => $request->remarks,
            'attachment_path' => $attachmentPath,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('user_violations.show', $userViolation)
            ->with('success', 'Remark added successfully.');
    }

    /**
     * Update remark.
     */
    public function update(
        Request $request,
        UserViolation $userViolation,
        UserViolationRemark $remark
    ) {
        if ((int) $remark->violation_id !== (int) $userViolation->id) {
            abort(404);
        }

        $request->validate([
            'remark_type' => 'required|string|max:100',
            'remarks' => 'required|string',
            'attachment' => 'nullable|file|max:5120',
        ]);

        $attachmentPath = $remark->attachment_path;

        if ($request->hasFile('attachment')) {

            if ($attachmentPath) {
                Storage::disk('public')->delete($attachmentPath);
            }

            $attachmentPath = $request->file('attachment')
                ->store('user-violation-remarks', 'public');
        }

        $remark->update([
            'remark_type' => $request->remark_type,
            'remarks' => $request->remarks,
            'attachment_path' => $attachmentPath,
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('user_violations.show', $userViolation)
            ->with('success', 'Remark updated successfully.');
    }

    /**
     * Delete remark.
     */
    public function destroy(
        UserViolation $userViolation,
        UserViolationRemark $remark
    ) {
        if ((int) $remark->violation_id !== (int) $userViolation->id) {
            abort(404);
        }

        if ($remark->attachment_path) {
            Storage::disk('public')->delete(
                $remark->attachment_path
            );
        }

        $remark->delete();

        return redirect()
            ->route('user_violations.show', $userViolation)
            ->with('success', 'Remark deleted successfully.');
    }
}

