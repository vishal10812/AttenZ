<?php

namespace App\Http\Controllers;

use App\Models\KpiTemplate;
use App\Models\RatingMaster;
use App\Models\UserAppraisal;
use App\Models\UserAppraisalKpi;
use App\Models\UserKpiAppraisalRemark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAppraisalKpiController extends Controller
{
    /**
     * =========================================================
     * ALL KPI INDEX
     * =========================================================
     */
    public function index(UserAppraisal $userAppraisal)
    {
        $userAppraisal->load([
            'user',
            'manager',
            'appraisalCycle',
        ]);

        $kpis = UserAppraisalKpi::with([
            'kpiTemplate.team',
            'selfRating',
            'managerRating',
        ])
            ->where('user_appraisal_id', $userAppraisal->id)
            ->orderBy('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | ALL KPIs SUBMITTED
        |--------------------------------------------------------------------------
        */

        $allKpisSubmitted = $kpis->isNotEmpty()
            && $kpis->every(function ($kpi) {
                return in_array($kpi->status, [
                    'Submitted',
                    'Reviewed',
                    'Approved',
                ]);
            });

        /*
        |--------------------------------------------------------------------------
        | ALL KPIs REVIEWED
        |--------------------------------------------------------------------------
        */

        $allKpisReviewed = $kpis->isNotEmpty()
            && $kpis->every(function ($kpi) {
                return in_array($kpi->status, [
                    'Reviewed',
                    'Approved',
                ]);
            });

        return view(
            'user_appraisals.index_kpi',
            compact(
                'userAppraisal',
                'kpis',
                'allKpisSubmitted',
                'allKpisReviewed'
            )
        );
    }


    /**
     * =========================================================
     * EMPLOYEE SUBMIT APPRAISAL FOR APPROVAL
     * =========================================================
     */
    public function submitForApproval(
        Request $request,
        UserAppraisal $userAppraisal
    ) {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | AUTHORIZATION
        |--------------------------------------------------------------------------
        */

        if (
            !$user->hasRole('admin') &&
            $userAppraisal->user_id != $user->id
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | USER REMARKS
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'user_remarks' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | GET ALL KPIs
        |--------------------------------------------------------------------------
        */

        $kpis = UserAppraisalKpi::where(
            'user_appraisal_id',
            $userAppraisal->id
        )->get();

        /*
        |--------------------------------------------------------------------------
        | CHECK KPI EXISTS
        |--------------------------------------------------------------------------
        */

        if ($kpis->isEmpty()) {
            return back()->with(
                'error',
                'No KPI found for this appraisal.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | CHECK ALL KPI SUBMITTED
        |--------------------------------------------------------------------------
        */

        foreach ($kpis as $kpi) {

            if (
                !in_array(
                    $kpi->status,
                    [
                        'Submitted',
                        'Reviewed',
                        'Approved',
                    ]
                )
            ) {
                return back()->with(
                    'error',
                    'Please submit all KPIs before submitting the appraisal for approval.'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE USER APPRAISAL
        |--------------------------------------------------------------------------
        */

        $userAppraisal->user_remarks =
            $validated['user_remarks'];

        $userAppraisal->status =
            'Submitted';

        $userAppraisal->updated_by =
            Auth::id();

        $userAppraisal->save();

        /*
        |--------------------------------------------------------------------------
        | SUCCESS
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('user-appraisals.index')
            ->with(
                'success',
                'Appraisal submitted for approval successfully.'
            );
    }


    /**
     * =========================================================
     * ASSIGN KPI PAGE
     * =========================================================
     */
    public function create(UserAppraisal $userAppraisal)
    {
        $userAppraisal->load([
            'user',
            'manager',
            'appraisalCycle',
            'kpis.kpiTemplate.team',
        ]);

        $kpiTemplates = KpiTemplate::with('team')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        $assignedKpiIds = UserAppraisalKpi::where(
            'user_appraisal_id',
            $userAppraisal->id
        )
            ->pluck('kpi_template_id')
            ->toArray();

        return view(
            'user_appraisals.assign_kpi',
            compact(
                'userAppraisal',
                'kpiTemplates',
                'assignedKpiIds'
            )
        );
    }


    /**
     * =========================================================
     * ASSIGN KPI
     * =========================================================
     */
    public function store(
        Request $request,
        UserAppraisal $userAppraisal
    ) {
        $validated = $request->validate([
            'kpi_template_ids' => [
                'required',
                'array',
            ],

            'kpi_template_ids.*' => [
                'required',
                'integer',
                'exists:kpi_template,id',
            ],
        ], [
            'kpi_template_ids.required' =>
            'Please select at least one KPI.',
        ]);

        foreach ($validated['kpi_template_ids'] as $kpiTemplateId) {

            $kpiTemplate = KpiTemplate::find($kpiTemplateId);

            if (!$kpiTemplate) {
                continue;
            }

            UserAppraisalKpi::firstOrCreate(
                [
                    'user_appraisal_id' =>
                    $userAppraisal->id,

                    'kpi_template_id' =>
                    $kpiTemplate->id,
                ],
                [
                    'target' =>
                    $kpiTemplate->target,

                    'actual' =>
                    null,

                    'achievement_percentage' =>
                    null,

                    'self_rating_id' =>
                    null,

                    'manager_rating_id' =>
                    null,

                    'status' =>
                    'Pending',

                    'created_by' =>
                    Auth::id(),

                    'updated_by' =>
                    null,
                ]
            );
        }

        return redirect()
            ->route(
                'user-appraisals.assign-kpi',
                $userAppraisal->id
            )
            ->with(
                'success',
                'KPI assigned successfully.'
            );
    }


    /**
     * =========================================================
     * EDIT KPI
     * =========================================================
     */
    public function edit(UserAppraisalKpi $userAppraisalKpi)
    {
        /*
        |--------------------------------------------------------------------------
        | LOAD KPI RELATIONS
        |--------------------------------------------------------------------------
        */

        $userAppraisalKpi->load([
            'userAppraisal.user',
            'userAppraisal.manager',
            'userAppraisal.appraisalCycle',
            'kpiTemplate.team',
            'selfRating',
            'managerRating',
        ]);

        /*
        |--------------------------------------------------------------------------
        | GET ALL KPIs
        |--------------------------------------------------------------------------
        */

        $kpis = UserAppraisalKpi::with([
            'kpiTemplate.team',
        ])
            ->where(
                'user_appraisal_id',
                $userAppraisalKpi->user_appraisal_id
            )
            ->orderBy('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | RATINGS
        |--------------------------------------------------------------------------
        */

        $ratings = RatingMaster::orderByDesc(
            'rating_value'
        )->get();

        /*
        |--------------------------------------------------------------------------
        | CURRENT INDEX
        |--------------------------------------------------------------------------
        */

        $currentIndex = $kpis->search(
            function ($kpi) use ($userAppraisalKpi) {
                return $kpi->id == $userAppraisalKpi->id;
            }
        );

        /*
        |--------------------------------------------------------------------------
        | PREVIOUS KPI
        |--------------------------------------------------------------------------
        */

        $previousKpi = $kpis->get(
            $currentIndex - 1
        );

        /*
        |--------------------------------------------------------------------------
        | NEXT KPI
        |--------------------------------------------------------------------------
        */

        $nextKpi = $kpis->get(
            $currentIndex + 1
        );

        /*
        |--------------------------------------------------------------------------
        | REMARK HISTORY
        |--------------------------------------------------------------------------
        */

        $remarksQuery = UserKpiAppraisalRemark::with([
            'createdByUser',
        ])
            ->where(
                'user_appraisal_kpi_id',
                $userAppraisalKpi->id
            );

        /*
         * Employee can see only his own remarks
         * for this specific KPI.
         */
        if (Auth::user()->hasRole('employee')) {

            $remarksQuery->where(
                'created_by',
                Auth::id()
            );
        }

        $remarks = $remarksQuery
            ->orderByDesc('id')
            ->get();

        $remark = $remarks->first();

        return view(
            'user_appraisals.edit_kpi',
            compact(
                'userAppraisalKpi',
                'kpis',
                'ratings',
                'currentIndex',
                'previousKpi',
                'nextKpi',
                'remark',
                'remarks'
            )
        );
    }


    /**
     * =========================================================
     * UPDATE KPI
     * =========================================================
     */
    public function update(
        Request $request,
        UserAppraisalKpi $userAppraisalKpi
    ) {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | ROLE CHECK
        |--------------------------------------------------------------------------
        */

        $isEmployee = $user->hasRole('employee');

        $canManageKpi = $user->hasRole([
            'admin',
            'hr',
            'manager',
        ]);

        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'target' =>
            'nullable|numeric|min:0',

            'actual' =>
            'nullable|numeric|min:0',

            'achievement_percentage' =>
            'nullable|numeric|min:0',

            'self_rating_id' =>
            'nullable|integer|exists:rating_master,id',

            'manager_rating_id' =>
            'nullable|integer|exists:rating_master,id',

            'status' =>
            'nullable|in:Pending,Submitted,Reviewed,Approved',

            'remark_type' =>
            'nullable|in:General,Achievement,Improvement,Feedback',

            'remarks' =>
            'nullable|string',
        ]);

        /*
        |--------------------------------------------------------------------------
        | PREVIOUS KPI
        |--------------------------------------------------------------------------
        */

        $previousKpi = UserAppraisalKpi::where(
            'user_appraisal_id',
            $userAppraisalKpi->user_appraisal_id
        )
            ->where(
                'id',
                '<',
                $userAppraisalKpi->id
            )
            ->orderByDesc('id')
            ->first();

        /*
        |--------------------------------------------------------------------------
        | NEXT KPI
        |--------------------------------------------------------------------------
        */

        $nextKpi = UserAppraisalKpi::where(
            'user_appraisal_id',
            $userAppraisalKpi->user_appraisal_id
        )
            ->where(
                'id',
                '>',
                $userAppraisalKpi->id
            )
            ->orderBy('id')
            ->first();


        /*
        |--------------------------------------------------------------------------
        | =========================================================
        | MANAGER / ADMIN / HR
        | =========================================================
        |--------------------------------------------------------------------------
        |
        | VERY IMPORTANT:
        |
        | Manager can review/rate the KPI regardless of its current
        | status.
        |
        | Example:
        |
        | Employee submits
        |       ↓
        | KPI = Submitted
        |       ↓
        | Manager gives rating
        |       ↓
        | KPI = Reviewed
        |       ↓
        | Manager can change rating again
        |       ↓
        | KPI = Approved
        |
        | Status does NOT lock manager rating.
        |
        */

        if ($canManageKpi) {

            /*
            |--------------------------------------------------------------------------
            | MANAGER RATING
            |--------------------------------------------------------------------------
            */

            if ($request->has('manager_rating_id')) {

                $managerRatingId = $request->input('manager_rating_id');

                /*
                |--------------------------------------------------------------------------
                | KPI TABLE
                |--------------------------------------------------------------------------
                */

                if (
                    $managerRatingId === null ||
                    $managerRatingId === ''
                ) {
                    $userAppraisalKpi->manager_rating_id = null;
                } else {
                    $userAppraisalKpi->manager_rating_id =
                        (int) $managerRatingId;
                }

                /*
                |--------------------------------------------------------------------------
                | PARENT USER APPRAISAL TABLE
                |--------------------------------------------------------------------------
                */

                if (
                    $managerRatingId === null ||
                    $managerRatingId === ''
                ) {
                    $userAppraisalKpi->userAppraisal->manager_rating_id = null;
                } else {
                    $userAppraisalKpi->userAppraisal->manager_rating_id =
                        (int) $managerRatingId;
                }

                /*
                |--------------------------------------------------------------------------
                | SAVE BOTH
                |--------------------------------------------------------------------------
                */

                $userAppraisalKpi->save();

                $userAppraisalKpi->userAppraisal->updated_by =
                    Auth::id();

                $userAppraisalKpi->userAppraisal->save();
            }

            /*
            |--------------------------------------------------------------------------
            | EMPLOYEE TARGET
            |--------------------------------------------------------------------------
            */

            if ($request->has('target')) {

                $userAppraisalKpi->target =
                    $request->input('target');
            }


            /*
            |--------------------------------------------------------------------------
            | EMPLOYEE ACTUAL
            |--------------------------------------------------------------------------
            */

            if ($request->has('actual')) {

                $userAppraisalKpi->actual =
                    $request->input('actual');
            }


            /*
            |--------------------------------------------------------------------------
            | EMPLOYEE ACHIEVEMENT
            |--------------------------------------------------------------------------
            */

            if ($request->has('achievement_percentage')) {

                $userAppraisalKpi->achievement_percentage =
                    $request->input('achievement_percentage');
            }

            /*
            |--------------------------------------------------------------------------
            | STATUS
            |--------------------------------------------------------------------------
            */

            if ($request->has('status')) {

                $userAppraisalKpi->status =
                    $request->input('status');
            }


            /*
            |--------------------------------------------------------------------------
            | UPDATED BY
            |--------------------------------------------------------------------------
            */

            $userAppraisalKpi->updated_by =
                Auth::id();


            /*
            |--------------------------------------------------------------------------
            | SAVE KPI
            |--------------------------------------------------------------------------
            */

            $userAppraisalKpi->save();


            /*
            |--------------------------------------------------------------------------
            | SAVE MANAGER REMARK
            |--------------------------------------------------------------------------
            */

            if ($request->filled('remarks')) {

                if ($user->hasRole('admin')) {

                    $remarksBy = 'Admin';
                } elseif ($user->hasRole('manager')) {

                    $remarksBy = 'Manager';
                } elseif ($user->hasRole('hr')) {

                    $remarksBy = 'HR';
                } else {

                    $remarksBy = 'User';
                }


                UserKpiAppraisalRemark::create([
                    'user_appraisal_kpi_id' =>
                    $userAppraisalKpi->id,

                    'remarks_by' =>
                    $remarksBy,

                    'remarks' =>
                    $validated['remarks'],

                    'remark_type' =>
                    $validated['remark_type'] ?? 'General',

                    'created_by' =>
                    Auth::id(),
                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | NEXT KPI
            |--------------------------------------------------------------------------
            */

            if (
                $request->input('navigation') === 'next' &&
                $nextKpi
            ) {

                return redirect()
                    ->route(
                        'user-appraisal-kpis.edit',
                        $nextKpi->id
                    )
                    ->with(
                        'success',
                        'Manager rating saved successfully. Next KPI opened.'
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | PREVIOUS KPI
            |--------------------------------------------------------------------------
            */

            if (
                $request->input('navigation') === 'previous' &&
                $previousKpi
            ) {

                return redirect()
                    ->route(
                        'user-appraisal-kpis.edit',
                        $previousKpi->id
                    )
                    ->with(
                        'success',
                        'Manager rating saved successfully. Previous KPI opened.'
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | FINISH
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->route(
                    'user-appraisal-kpis.index',
                    $userAppraisalKpi->user_appraisal_id
                )
                ->with(
                    'success',
                    'Manager rating saved successfully.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | =========================================================
        | EMPLOYEE
        | =========================================================
        |--------------------------------------------------------------------------
        */

        if ($isEmployee) {

            /*
            |--------------------------------------------------------------------------
            | EMPLOYEE KPI LOCK
            |--------------------------------------------------------------------------
            */

            $employeeKpiLocked = in_array(
                $userAppraisalKpi->status,
                [
                    // 'Submitted',
                    // 'Reviewed',
                    'Approved',
                ]
            );


            /*
            |--------------------------------------------------------------------------
            | EMPLOYEE SUBMITTED / REVIEWED / APPROVED
            |--------------------------------------------------------------------------
            |
            | Employee cannot change KPI details.
            | Employee can add remarks.
            |
            */

            if ($employeeKpiLocked) {

                if ($request->filled('remarks')) {

                    UserKpiAppraisalRemark::create([
                        'user_appraisal_kpi_id' =>
                        $userAppraisalKpi->id,

                        'remarks_by' =>
                        'Employee',

                        'remarks' =>
                        $validated['remarks'],

                        'remark_type' =>
                        $validated['remark_type'] ?? 'General',

                        'created_by' =>
                        Auth::id(),
                    ]);
                }


                /*
                |--------------------------------------------------------------------------
                | NEXT
                |--------------------------------------------------------------------------
                */

                if (
                    $request->input('navigation') === 'next' &&
                    $nextKpi
                ) {

                    return redirect()
                        ->route(
                            'user-appraisal-kpis.edit',
                            $nextKpi->id
                        )
                        ->with(
                            'success',
                            'Remark saved successfully.'
                        );
                }


                /*
                |--------------------------------------------------------------------------
                | PREVIOUS
                |--------------------------------------------------------------------------
                */

                if (
                    $request->input('navigation') === 'previous' &&
                    $previousKpi
                ) {

                    return redirect()
                        ->route(
                            'user-appraisal-kpis.edit',
                            $previousKpi->id
                        )
                        ->with(
                            'success',
                            'Remark saved successfully.'
                        );
                }


                return redirect()
                    ->route(
                        'user-appraisal-kpis.edit',
                        $userAppraisalKpi->id
                    )
                    ->with(
                        'success',
                        'Remark saved successfully.'
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | EMPLOYEE ACTUAL
            |--------------------------------------------------------------------------
            */

            if ($request->has('actual')) {

                $userAppraisalKpi->actual =
                    $request->input('actual');
            }


            /*
            |--------------------------------------------------------------------------
            | EMPLOYEE ACHIEVEMENT
            |--------------------------------------------------------------------------
            */

            if ($request->has('achievement_percentage')) {

                $userAppraisalKpi->achievement_percentage =
                    $request->input('achievement_percentage');
            }


            /*
            |--------------------------------------------------------------------------
            | EMPLOYEE SELF RATING
            |--------------------------------------------------------------------------
            */

            if ($request->has('self_rating_id')) {

                $selfRatingId =
                    $request->input('self_rating_id');

                /*
                | Empty selection means remove rating.
                */

                if (
                    $selfRatingId === null ||
                    $selfRatingId === ''
                ) {

                    // KPI rating
                    $userAppraisalKpi->self_rating_id = null;

                    // Parent appraisal rating
                    $userAppraisalKpi->userAppraisal->self_rating_id = null;
                } else {

                    $selfRatingId = (int) $selfRatingId;

                    // KPI rating
                    $userAppraisalKpi->self_rating_id =
                        $selfRatingId;

                    // Parent appraisal rating
                    $userAppraisalKpi->userAppraisal->self_rating_id =
                        $selfRatingId;
                }

                $userAppraisalKpi->userAppraisal->save();
            }


            /*
            |--------------------------------------------------------------------------
            | EMPLOYEE SUBMIT KPI
            |--------------------------------------------------------------------------
            */

            if (
                $userAppraisalKpi->status === 'Pending' &&
                $request->input('status') === 'Submitted'
            ) {

                $userAppraisalKpi->status =
                    'Submitted';
            }


            /*
            |--------------------------------------------------------------------------
            | UPDATED BY
            |--------------------------------------------------------------------------
            */

            $userAppraisalKpi->updated_by =
                Auth::id();


            /*
            |--------------------------------------------------------------------------
            | SAVE EMPLOYEE KPI
            |--------------------------------------------------------------------------
            */

            $userAppraisalKpi->save();


            /*
            |--------------------------------------------------------------------------
            | EMPLOYEE REMARK
            |--------------------------------------------------------------------------
            */

            if ($request->filled('remarks')) {

                UserKpiAppraisalRemark::create([
                    'user_appraisal_kpi_id' =>
                    $userAppraisalKpi->id,

                    'remarks_by' =>
                    'Employee',

                    'remarks' =>
                    $validated['remarks'],

                    'remark_type' =>
                    $validated['remark_type'] ?? 'General',

                    'created_by' =>
                    Auth::id(),
                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | NEXT KPI
            |--------------------------------------------------------------------------
            */

            if (
                $request->input('navigation') === 'next' &&
                $nextKpi
            ) {

                return redirect()
                    ->route(
                        'user-appraisal-kpis.edit',
                        $nextKpi->id
                    )
                    ->with(
                        'success',
                        'KPI saved successfully. Next KPI opened.'
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | PREVIOUS KPI
            |--------------------------------------------------------------------------
            */

            if (
                $request->input('navigation') === 'previous' &&
                $previousKpi
            ) {

                return redirect()
                    ->route(
                        'user-appraisal-kpis.edit',
                        $previousKpi->id
                    )
                    ->with(
                        'success',
                        'KPI saved successfully. Previous KPI opened.'
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | FINISH
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->route(
                    'user-appraisal-kpis.index',
                    $userAppraisalKpi->user_appraisal_id
                )
                ->with(
                    'success',
                    'KPI saved successfully.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | UNAUTHORIZED
        |--------------------------------------------------------------------------
        */

        abort(403);
    }


    /**
     * =========================================================
     * MANAGER APPROVE ALL KPIs
     * =========================================================
     */
    public function approve(
        Request $request,
        UserAppraisal $userAppraisal
    ) {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | AUTHORIZATION
        |--------------------------------------------------------------------------
        */

        if (
            !$user->hasRole('admin') &&
            $userAppraisal->manager_id != $user->id
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | FINAL MANAGER REMARKS
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'manager_remarks' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | CHECK APPRAISAL STATUS
        |--------------------------------------------------------------------------
        */

        if (
            !in_array(
                $userAppraisal->status,
                [
                    'Submitted',
                    'Manager Review',
                ]
            )
        ) {
            return back()->with(
                'error',
                'This appraisal cannot be approved in its current status.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | GET KPIs
        |--------------------------------------------------------------------------
        */

        $kpis = UserAppraisalKpi::where(
            'user_appraisal_id',
            $userAppraisal->id
        )->get();

        if ($kpis->isEmpty()) {
            return back()->with(
                'error',
                'No KPI found for this appraisal.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | APPROVE ALL KPIs
        |--------------------------------------------------------------------------
        */

        foreach ($kpis as $kpi) {

            $kpi->status = 'Approved';
            $kpi->updated_by = Auth::id();
            $kpi->save();
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE PARENT APPRAISAL
        |--------------------------------------------------------------------------
        */

        $userAppraisal->manager_remarks =
            $validated['manager_remarks'];

        $userAppraisal->status =
            'Manager Approved';

        $userAppraisal->updated_by =
            Auth::id();

        $userAppraisal->save();

        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route(
                'manager-appraisals.index'
            )
            ->with(
                'success',
                'All KPIs reviewed and manager approved successfully.'
            );
    }


    /**
     * =========================================================
     * REJECT ALL KPIs
     * =========================================================
     */
    public function reject(UserAppraisal $userAppraisal)
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | AUTHORIZATION
        |--------------------------------------------------------------------------
        */

        if (
            !$user->hasRole('admin') &&
            $userAppraisal->manager_id != $user->id
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | CHECK APPRAISAL STATUS
        |--------------------------------------------------------------------------
        |
        | Manager can reject:
        |
        | Submitted
        | Manager Review
        | Manager Approved
        |
        | This allows manager to reject an appraisal even if it
        | was approved by mistake.
        |
        */

        if (
            !in_array(
                $userAppraisal->status,
                [
                'Submitted',
                'Manager Review',
                'Manager Approved',
                'HR Rejected',
                ]
            )
        ) {
            return back()->with(
                'error',
                'This appraisal cannot be rejected in its current status.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | GET ALL KPIs
        |--------------------------------------------------------------------------
        */

        $kpis = UserAppraisalKpi::where(
            'user_appraisal_id',
            $userAppraisal->id
        )->get();

        /*
        |--------------------------------------------------------------------------
        | RESET ALL KPIs TO PENDING
        |--------------------------------------------------------------------------
        |
        | This makes all KPI fields editable again for the employee.
        |
        */

        foreach ($kpis as $kpi) {

            $kpi->status = 'Pending';

            $kpi->updated_by = Auth::id();

            $kpi->save();
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE PARENT APPRAISAL
        |--------------------------------------------------------------------------
        */

        $userAppraisal->status =
            'Manager Rejected';

        $userAppraisal->updated_by =
            Auth::id();

        $userAppraisal->save();

        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route(
                'manager-appraisals.index'
            )
            ->with(
                'success',
                'Appraisal rejected successfully. Employee can now update and resubmit the KPIs.'
            );
    }


    /**
     * =========================================================
     * DELETE KPI
     * =========================================================
     */
    public function destroy(
        UserAppraisalKpi $userAppraisalKpi
    ) {
        $userAppraisalKpi->delete();

        return back()->with(
            'success',
            'KPI removed successfully.'
        );
    }
}
