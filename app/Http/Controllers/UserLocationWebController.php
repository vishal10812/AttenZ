<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserLocationWebController extends Controller
{
    /**
     * Display the location map tracking dashboard.
     */
    public function index()
    {
        $currentUser = auth()->user();
        if (!$currentUser) {
            return redirect()->route('login');
        }

        // Determine if user has admin/manager privileges
        $isAdminOrManager = $currentUser->hasRole('admin') || $currentUser->hasRole('manager');

        // If admin/manager, fetch all users to populate the selection dropdown
        $users = [];
        if ($isAdminOrManager) {
            $users = User::orderBy('name', 'asc')->get(['id', 'name', 'email']);
        }

        return view('location.map', compact('users', 'isAdminOrManager', 'currentUser'));
    }
}
