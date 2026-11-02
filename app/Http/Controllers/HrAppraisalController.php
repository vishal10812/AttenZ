<?php

namespace App\Http\Controllers;

use App\Models\UserAppraisal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HrAppraisalController extends Controller
{
    /**
     * =========================================================
     * HR APPRAISAL INDEX
     * =========================================================
     */
    public function index(Request $request)
    {
        if (!Auth::user()->hasRole(['hr', 'admin'])) {
            abort(403);
        }

        $query = UserAppraisal::with([
            'user',
            'manager',
            'appraisalCycle',
        ]);

        /*
         * HR can see:
         *
         * Manager Approved = waiting for HR action
         * HR Approved      = already approved
         * HR Rejected      = already rejected
         */
        $query->whereIn('status', [
            'Manager Approved',
            'HR Approved',
            'HR Rejected',
        ]);

        /*
         * SEARCH
         */
        if ($request->filled('search')) {

            $search = trim($request->search);

            $query->where(function ($q) use ($search) {

                $q->whereHas('user', function ($userQuery) use ($search) {

                    $userQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");

                });

            });
        }

        /*
         * STATUS FILTER
         */
        if ($request->filled('status')) {

            $query->where(
                'status',
                $request->status
            );
        }

        $userAppraisals = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view(
            'hr_appraisals.index',
            compact('userAppraisals')
        );
    }
}