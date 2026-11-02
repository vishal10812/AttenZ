<?php

namespace App\Http\Controllers;

use App\Models\UserAppraisal;
use App\Models\UserAppraisalKpi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagerAppraisalController extends Controller
{
    /**
     * Manager Appraisal Index
     *
     * Manager:
     * - Can see only his employees
     *
     * Admin:
     * - Can see all employee appraisals
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = UserAppraisal::with([
            'user',
            'manager',
            'appraisalCycle',
        ]);

        /*
         * Admin can see all appraisals.
         *
         * Manager can see only
         * appraisals assigned to him.
         */
        if (
            !$user->hasRole('admin') &&
            !$user->hasRole('hr')
        ) {

            $query->where('manager_id', $user->id);
        }

        /*
         * Employee search
         */
        if ($request->filled('search')) {

            $search = $request->search;

            $query->whereHas('user', function ($q) use ($search) {

                $q->where(
                    'name',
                    'like',
                    '%' . $search . '%'
                );

            });
        }

        /*
         * Status filter
         */
        if ($request->filled('status')) {

            $query->where(
                'status',
                $request->status
            );

        }

        /*
         * Show latest appraisals first
         */
        $appraisals = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'manager_appraisals.index',
            compact('appraisals')
        );
    }


    /**
     * Manager Approval Screen
     *
     * Shows all KPIs of one employee
     * in one table.
     */
    public function show(UserAppraisal $userAppraisal)
    {
        $user = Auth::user();

        /*
         * Manager can only access
         * his own employee appraisal.
         *
         * Admin can access all.
         */
        if (
            !$user->hasRole('admin') &&
            !$user->hasRole('hr') &&
            $userAppraisal->manager_id != $user->id
        ) {

            abort(403);
        }

        /*
         * Load appraisal relationships.
         */
        $userAppraisal->load([
            'user',
            'manager',
            'appraisalCycle',
        ]);

        /*
         * Load ALL KPIs.
         */
        $kpis = UserAppraisalKpi::with([
            'kpiTemplate.team',
            'selfRating',
            'managerRating',
        ])
            ->where(
                'user_appraisal_id',
                $userAppraisal->id
            )
            ->get();

        return view(
            'manager_appraisals.show',
            compact(
                'userAppraisal',
                'kpis'
            )
        );
    }
}
