<?php

namespace App\Http\Controllers;

use App\Models\CallReviewerUserAccess;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CallReviewerUserAccessController extends Controller
{
    /**
     * Display all records
     */
    public function index()
    {
        $accesses = CallReviewerUserAccess::with([
            'user',
            'creator',
            'updater'
        ])
            ->latest('id')
            ->get();


        return view(
            'call_reviewer_user_access.index',
            compact('accesses')
        );
    }
    /**
     * Create form
     */
    public function create()
    {
        $users = User::with('team')
            ->where('status', 'active')
            ->whereJsonDoesntContain('roles', 'admin')
            ->orderBy('name')
            ->get();

        // dd($users);

        return view(
            'call_reviewer_user_access.create',
            compact('users')
        );
    }

    /**
     * Store Data
     */
    public function store(Request $request)
    {

        $validated = $request->validate([


            'user_id' => [
                'required',
                'exists:users,id'
            ],


            'user_access_for' => [
                'nullable',
                'array'
            ],


            'user_access_for.*' => [
                'exists:users,id'
            ],


            'listener_access' => [
                'required',
                'in:listener only,listen and record'
            ],

        ]);

        // CallReviewerUserAccess::create([


        //     'user_id' => $validated['user_id'],


        //     'user_access_for' =>
        //     $validated['user_access_for'] ?? [],


        //     'listener_access' =>
        //     $validated['listener_access'],


        //     'created_by' =>
        //     Auth::id(),


        //     'updated_by' =>
        //     Auth::id(),


        // ]);
        
        
         CallReviewerUserAccess::updateOrCreate(
            ['user_id' => $validated['user_id']],
            [
                'user_access_for' => $validated['user_access_for'] ?? [],
                'listener_access' => $validated['listener_access'],
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]
        );

        
        
        
        return redirect()

            ->route('call-reviewer-user-access.index')

            ->with(
                'success',
                'Call reviewer user access created successfully.'
            );
    }

    /**
     * Edit Form
     */
    public function edit(
        CallReviewerUserAccess $callReviewerUserAccess
    ) {

        $users = User::with('team')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        return view(

            'call_reviewer_user_access.edit',

            compact(
                'callReviewerUserAccess',
                'users'
            )

        );
    }

    /**
     * Update Data
     */
    public function update(
        Request $request,
        CallReviewerUserAccess $callReviewerUserAccess
    ) {
        $validated = $request->validate([


            'user_id' => [
                'required',
                'exists:users,id'
            ],

            'user_access_for' => [
                'nullable',
                'array'
            ],

            'user_access_for.*' => [
                'exists:users,id'
            ],

            'listener_access' => [
                'required',
                'in:listener only,listen and record'
            ],


        ]);

        $callReviewerUserAccess->update([

            'user_id' =>
            $validated['user_id'],

            'user_access_for' =>
            $validated['user_access_for'] ?? [],

            'listener_access' =>
            $validated['listener_access'],

            'updated_by' =>
            Auth::id(),


        ]);

        return redirect()

            ->route('call-reviewer-user-access.index')

            ->with(
                'success',
                'Call reviewer user access updated successfully.'
            );
    }


    /**
     * Delete Record
     */
    public function destroy(CallReviewerUserAccess $callReviewerUserAccess)
    {
        $callReviewerUserAccess->delete();

        return redirect()
            ->route('call-reviewer-user-access.index')
            ->with(
                'success',
                'Call reviewer user access deleted successfully.'
            );
    }

    /**
     * Optional Show
     */
    public function show(
        CallReviewerUserAccess $callReviewerUserAccess
    ) {

        return redirect()->route(
            'call-reviewer-user-access.edit',
            $callReviewerUserAccess->id
        );
    }
}