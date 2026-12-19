<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\PersonalInfo;
use App\Models\AssetAllocation;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Personal information
        $personalInfo = PersonalInfo::with('designation')->where('user_id', $user->id)->first();

        // Allocated assets
        $assets = AssetAllocation::where('employee_id', $user->id)->get();

        // Related employee information
        $user->load([
            'team',
            'branch',
            'baseLocation',
            'currentLocation',
            'manager',
            'designation',
        ]);
        
     
        return view('profile.index', compact(
            'user',
            'personalInfo',
            'assets'
        ));
    }

    public function idCard()
    {
        $user = Auth::user();

        $personalInfo = PersonalInfo::with('designation')->where('user_id', $user->id)->first();

        $user->load([
            'team',
            'branch',
            'baseLocation',
            'currentLocation',
            'manager',
            'designation',
        ]);

        return view('profile.id-card', compact(
            'user',
            'personalInfo'
        ));
    }
}