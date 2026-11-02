<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserDocumentController extends Controller
{
    /**
     * Display documents.
     */
    public function index()
    {
        $documents = UserDocument::with([
            'user',
            'createdBy',
            'updatedBy'
        ])
            ->latest('id')
            ->paginate(15);

        return view(
            'hr_corner.doc_library.index',
            compact('documents')
        );
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $users = User::orderBy('name')->get();

        $categories = [
            'Aadhaar Card',
            'PAN Card',
            'Resume',
            'Educational Certificate',
            'Experience Letter',
            'Offer Letter',
            'Appointment Letter',
            'Compensation Letter',
            'Appraisal Letter',
            'Bank Details',
            'Passport',
            'Visa Documents',
            'Other',
        ];

        return view(
            'hr_corner.doc_library.create',
            compact('users', 'categories')
        );
    }

    /**
     * Store document.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',

            'doc_category' => [
                'required',
                'in:Aadhaar Card,PAN Card,Resume,Educational Certificate,Experience Letter,Offer Letter,Appointment Letter,Compensation Letter,Appraisal Letter,Bank Details,Passport,Visa Documents,Other',
            ],

            'document' => 'required|file|max:10240',
        ]);

        $file = $request->file('document');

        $fileName = $file->getClientOriginalName();

        $path = $file->store(
            'user_documents',
            'public'
        );

        UserDocument::create([
            'user_id' => $validated['user_id'],
            'doc_category' => $validated['doc_category'],
            'doc_path' => $path,
            'file_name' => $fileName,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('doc-library.index')
            ->with(
                'success',
                'Document uploaded successfully.'
            );
    }

    /**
     * Display a specific document.
     */
    public function show(UserDocument $document)
    {
        return redirect()
            ->route('doc-library.edit', $document);
    }

    /**
     * Show edit form.
     */
    public function edit(UserDocument $document)
    {
        $users = User::orderBy('name')->get();

        $categories = [
            'Aadhaar Card',
            'PAN Card',
            'Resume',
            'Educational Certificate',
            'Experience Letter',
            'Offer Letter',
            'Appointment Letter',
            'Compensation Letter',
            'Appraisal Letter',
            'Bank Details',
            'Passport',
            'Visa Documents',
            'Other',
        ];

        return view(
            'hr_corner.doc_library.edit',
            compact(
                'document',
                'users',
                'categories'
            )
        );
    }

    /**
     * Update document.
     */
    public function update(
        Request $request,
        UserDocument $document
    ) {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',

            'doc_category' => [
                'required',
                'in:Aadhaar Card,PAN Card,Resume,Educational Certificate,Experience Letter,Offer Letter,Appointment Letter,Compensation Letter,Appraisal Letter,Bank Details,Passport,Visa Documents,Other',
            ],

            'document' => 'nullable|file|max:10240',
        ]);

        $data = [
            'user_id' => $validated['user_id'],
            'doc_category' => $validated['doc_category'],
            'updated_by' => Auth::id(),
        ];

        /*
        |--------------------------------------------------------------------------
        | Replace Existing File
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('document')) {

            if ($document->doc_path) {
                Storage::disk('public')->delete(
                    $document->doc_path
                );
            }

            $file = $request->file('document');

            $data['file_name'] = $file->getClientOriginalName();

            $data['doc_path'] = $file->store(
                'user_documents',
                'public'
            );
        }

        $document->update($data);

        return redirect()
            ->route('doc-library.index')
            ->with(
                'success',
                'Document updated successfully.'
            );
    }

    /**
     * Delete document.
     */
    public function destroy(UserDocument $document)
    {
        /*
        |--------------------------------------------------------------------------
        | Delete Physical File
        |--------------------------------------------------------------------------
        */

        if ($document->doc_path) {
            Storage::disk('public')->delete(
                $document->doc_path
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Database Record
        |--------------------------------------------------------------------------
        */

        $document->delete();

        return redirect()
            ->route('doc-library.index')
            ->with(
                'success',
                'Document deleted successfully.'
            );
    }
}
