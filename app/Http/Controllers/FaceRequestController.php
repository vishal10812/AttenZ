<?php

namespace App\Http\Controllers;

use App\Models\UserFaceRecognition;
use Illuminate\Http\Request;

class FaceRequestController extends Controller
{
    /**
     * Display all face recognition requests.
     */
    public function index(Request $request)
    {
        $request->validate([
            'status' => 'nullable|in:submitted,approved,rejected',
            'search' => 'nullable|string|max:255',
        ]);

        $query = UserFaceRecognition::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        $faceRequests = $query
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('face_requests.index', compact('faceRequests'));
    }

    /**
     * Display a single face recognition request.
     */
    public function show($id)
    {
        $faceRequest = UserFaceRecognition::with('user')
            ->findOrFail($id);

        return view('face_requests.show', compact('faceRequest'));
    }

    /**
     * Approve a pending face recognition request.
     */
    public function approve($id)
    {
        $faceRequest = UserFaceRecognition::findOrFail($id);

        if ($faceRequest->status !== 'submitted') {
            return redirect()
                ->route('face-request.index')
                ->with('error', 'Only pending face requests can be approved.');
        }

        $faceRequest->status = 'approved';
        $faceRequest->updated_by = auth()->id();
        $faceRequest->save();

        return redirect()
            ->route('face-request.index')
            ->with('success', 'Face request approved successfully.');
    }

    /**
     * Reject a pending face recognition request.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:2000',
        ]);

        $faceRequest = UserFaceRecognition::findOrFail($id);

        if ($faceRequest->status !== 'submitted') {
            return redirect()
                ->route('face-request.index')
                ->with('error', 'Only pending face requests can be rejected.');
        }

        $faceRequest->status = 'rejected';
        $faceRequest->rejection_reason = $request->rejection_reason;
        $faceRequest->updated_by = auth()->id();
        $faceRequest->save();

        return redirect()
            ->route('face-request.index')
            ->with('success', 'Face request rejected successfully.');
    }
}