<?php

namespace App\Http\Controllers;

use App\Mail\UserCreatedMail;
use App\Models\ContactInfo;
use App\Models\Customer;
use App\Models\PersonalInfo;
use App\Models\DesignationMaster;
use App\Models\User;
use App\Models\Team;
use App\Models\Branch;
use App\Services\MailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Throwable;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::user()->hasRole(['admin', 'it admin'])) {
            abort(403, 'Unauthorized');
        }

        /*
        |--------------------------------------------------------------------------
        | Search Filters
        |--------------------------------------------------------------------------
        */
        $name = trim($request->input('name', ''));
        $email = trim($request->input('email', ''));
        $officalMobile = trim($request->input('offical_mobile', ''));
        $role = trim($request->input('role', ''));
        $status = trim($request->input('status', ''));
        $personalMobile = trim($request->input('personal_mobile', ''));

        /*
        |--------------------------------------------------------------------------
        | Admin
        |--------------------------------------------------------------------------
        */
        if (Auth::user()->hasRole('admin')) {

            $query = User::with(['manager', 'team']);
            
            
           
            // Name
            if ($name !== '') {
                $query->where('name', 'like', '%' . $name . '%');
            }

            // Email
            if ($email !== '') {
                $query->where('email', 'like', '%' . $email . '%');
            }

            // Official Mobile
            if ($officalMobile !== '') {
                $query->where(
                    'offical_mobile',
                    'like',
                    '%' . $officalMobile . '%'
                );
            }

            // Role
            if ($role !== '') {
                $query->where(
                    'roles',
                    'like',
                    '%' . $role . '%'
                );
            }

            // Status
            if ($status !== '') {
                $query->where(
                    'status',
                    'like',
                    '%' . $status . '%'
                );
            }

            // Personal Mobile
            if ($personalMobile !== '') {
                $query->where(
                    'personal_mobile',
                    'like',
                    '%' . $personalMobile . '%'
                );
            }

            $users = $query
                ->latest()
                ->paginate(10)
                ->withQueryString();
                
                // dd($users);
        } else {

            /*
            |--------------------------------------------------------------------------
            | Employee - Only Own Profile
            |--------------------------------------------------------------------------
            */

            $query = User::with('manager')
                ->where('id', Auth::id());

            // Name
            if ($name !== '') {
                $query->where('name', 'like', '%' . $name . '%');
            }

            // Email
            if ($email !== '') {
                $query->where('email', 'like', '%' . $email . '%');
            }

            // Official Mobile
            if ($officalMobile !== '') {
                $query->where(
                    'offical_mobile',
                    'like',
                    '%' . $officalMobile . '%'
                );
            }

            // Role
            if ($role !== '') {
                $query->where(
                    'roles',
                    'like',
                    '%' . $role . '%'
                );
            }

            // Status
            if ($status !== '') {
                $query->where(
                    'status',
                    'like',
                    '%' . $status . '%'
                );
            }

            // Personal Mobile
            if ($personalMobile !== '') {
                $query->where(
                    'personal_mobile',
                    'like',
                    '%' . $personalMobile . '%'
                );
            }

            $users = $query
                ->paginate(10)
                ->withQueryString();
        }

        $customers = Customer::orderBy('customer')
            ->get()
            ->keyBy('id');
            
            // dd($users);
            
           

        return view('users.index', compact(
            'users',
            'customers'
        ));
    }

    public function create()
    {
        if (!Auth::user()->hasRole(['admin', 'it admin'])) {
            abort(403, 'Only admins are allowed');
        }

        $managers = User::whereJsonContains('roles', 'admin')
            ->orWhereJsonContains('roles', 'manager')
            ->get();

        $customers = Customer::orderBy('customer')->get();
        $teams = Team::orderBy('team_name')->get();

        // Fetch active branches for the dropdown
        $branches = Branch::where('status', 'Active')
            ->orderBy('branch_name')
            ->get();

        return view('users.create', compact(
            'managers',
            'customers',
            'teams',
            'branches'
        ));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->hasRole(['admin'])) {
            abort(403, 'Only admins are allowed');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',

            'personal_mobile' => 'required|string|max:20',

            'offical_mobile' => 'required|string|max:20',
            'roles' => 'required|array',
            'roles.*' => 'in:admin,manager,office admin,it admin,hr,accounts,sourcing,sales,contractor,employee,customer,tender executive',
            'team_id' => 'nullable|exists:teams,id',

            // Branch validation
            'branch_id' => 'required|exists:branches,id',
            'base_location_id' => 'nullable|exists:branches,id',
            'current_location_id' => 'nullable|exists:branches,id',

            'customers' => 'nullable|array',
            'customers.*' => 'exists:customers,id',

            'status' => 'required|in:active,inactive,resigned,onboarding',
            'manager_id' => 'nullable|exists:users,id',

            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required|min:8',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $plainPassword = $request->password;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,

            'personal_mobile' => $request->personal_mobile,
            'offical_mobile' => $request->offical_mobile,

            'roles' => array_map('strtolower', $request->roles),
            'team_id' => $request->team_id,

            // Save selected branch
            'branch_id' => $request->branch_id,
            'base_location_id' => $request->base_location_id,
            'current_location_id' => $request->current_location_id,

            'customers' => $request->customers ?? [],
            'status' => $request->status,
            'manager_id' => $request->filled('manager_id') ? $request->manager_id : null,
            'password' => Hash::make($request->password),
        ]);

        try {
            $html = view('emails.email', [
                'user' => $user,
                'plainPassword' => $plainPassword,
            ])->render();

            app(MailService::class)->send(
                $user->email,
                new UserCreatedMail($user, $plainPassword),
                'Your Account Has Been Created',
                $html
            );
        } catch (Throwable $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'User created successfully');
    }

    public function edit($id)
    {
        if (!Auth::user()->hasRole(['admin'])) {
            abort(403, 'Only admins are allowed');
        }

        $user = User::findOrFail($id);

        $managers = User::where(function ($q) {
            $q->whereJsonContains('roles', 'admin')
                ->orWhereJsonContains('roles', 'manager');
        })
            ->where('id', '!=', $user->id)
            ->get();

        $customers = Customer::orderBy('customer')->get();
        $teams = Team::orderBy('team_name')->get();

        // Fetch branches for the edit dropdown
        $branches = Branch::where('status', 'Active')
            ->orderBy('branch_name')
            ->get();

        return view('users.edit', compact(
            'user',
            'managers',
            'customers',
            'teams',
            'branches'
        ));
    }

    // public function show($id)
    // {
    //
    //     if (!Auth::user()->hasRole(['admin', 'employee'])) {
    //         abort(403, 'Unauthorized');
    //     }
    //
    //     // Employee can view only their own profile
    //     if (Auth::user()->hasRole('employee') && Auth::id() != $id) {
    //         abort(403, 'You are not authorized to view this user.');
    //     }
    //
    //     $user = User::with('manager')->findOrFail($id);
    //
    //     $customers = Customer::whereIn(
    //         'id',
    //         $user->customers ?? []
    //     )->get();
    //
    //     return view('users.show', compact(
    //         'user',
    //         'customers'
    //     ));
    // }

    public function show($id)
    {
        $authUser = Auth::user();

        if (!$authUser) {
            abort(403, 'Unauthorized');
        }

        // Admin can view any user's profile
        if ($authUser->hasRole('admin')) {
            // Allow access
        } elseif (
            $authUser->hasRole('employee')
            && (int) $authUser->id === (int) $id
        ) {
            // Employee can view only their own profile
        } else {
            abort(403, 'You are not authorized to view this user.');
        }

        $user = User::with([
            'manager',
            'branch',
            'baseLocation',
            'currentLocation',
        ])->findOrFail($id);

        $customers = Customer::whereIn(
            'id',
            $user->customers ?? []
        )->get();

        return view('users.show', compact(
            'user',
            'customers'
        ));
    }

    public function update(Request $request, $id)
    {
        // dd($request->status);

        if (!Auth::user()->hasRole(['admin'])) {
            abort(403, 'Only admins are allowed');
        }

        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,

            'personal_mobile' => 'required|string|max:20',
            'offical_mobile' => 'required|string|max:20',
            'roles' => 'required|array',
            'roles.*' => 'in:admin,manager,office admin,it admin,hr,accounts,sourcing,sales,contractor,employee,customer,tender executive',
            'team_id' => 'nullable|exists:teams,id',

            // Branch validation
            'branch_id' => 'required|exists:branches,id',
            'base_location_id' => 'nullable|exists:branches,id',
            'current_location_id' => 'nullable|exists:branches,id',

            'customers' => 'nullable|array',
            'customers.*' => 'exists:customers,id',

            'status' => 'required|in:active,inactive,resigned,onboarding',
            'manager_id' => 'nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,

            'personal_mobile' => $request->personal_mobile,

            'offical_mobile' => $request->offical_mobile,

            'roles' => array_map('strtolower', $request->roles),
            'customers' => $request->customers ?? [],
            'status' => $request->status,
            'manager_id' => $request->filled('manager_id') ? $request->manager_id : null,
            'team_id' => $request->team_id,

            // Update selected branch
            'branch_id' => $request->branch_id,
            'base_location_id' => $request->base_location_id,
            'current_location_id' => $request->current_location_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully');
    }

    public function destroy(User $user)
    {
        if (!Auth::user()->hasRole(['admin'])) {
            abort(403, 'Only admins are allowed');
        }

        $user->delete();

        return back()->with('success', 'User deleted');
    }

    // start sugrive code
    public function personalInfo(User $user)
    {
        $personalInfo = PersonalInfo::firstOrNew([
            'user_id' => $user->id
        ]);

        $design = DesignationMaster::where('is_active', 1)
            ->orderByDesc('designation_level')
            ->orderBy('designation_name')
            ->get();

        return view('personal_info.edit', compact(
            'user',
            'personalInfo',
            'design'
        ));
    }

    public function address(User $user)
    {
        $contactInfo = ContactInfo::firstOrNew([
            'user_id' => $user->id
        ]);

        return view('address.edit', compact('user', 'contactInfo')) ->with('success', 'User updated successfully');
    }
    // end sugrive code
}