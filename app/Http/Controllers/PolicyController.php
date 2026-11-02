<?php

namespace App\Http\Controllers;

use App\Models\Policy;
use App\Models\PolicyParam;
use App\Models\PolicyParamList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PolicyController extends Controller
{
    /**
     * Display a listing of policies.
     */
    public function index()
    {
        $policies = Policy::with('policyParams.param')
            ->orderByDesc('id')
            ->get();

        return view(
            'policy.index',
            compact('policies')
        );
    }

    /**
     * Show the form for creating a new policy.
     */
    public function create()
    {
        $policyParams = PolicyParamList::orderBy('param_name')
            ->get();

        return view(
            'policy.create',
            compact('policyParams')
        );
    }

    /**
     * Store a newly created policy.
     */
    public function store(Request $request)
    {
        $request->validate([
            'policy_name'     => 'required|string|max:255',
            'version'         => 'required|integer|min:1',
            'status'          => 'required|in:active,inactive',
            'policy_param_id' => 'required|exists:policy_param_list,id',
            'param_value'     => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {

            /*
             * First create Policy
             */
            $policy = Policy::create([
                'policy_name' => $request->policy_name,
                'version'     => $request->version,
                'status'      => $request->status,
                'created_by'  => Auth::id(),
                'updated_by'  => Auth::id(),
            ]);

            /*
             * Selected Policy Param List
             */
            $param = PolicyParamList::findOrFail(
                $request->policy_param_id
            );

            /*
             * Save in policy_params table
             */
            PolicyParam::create([
                'policy_id'  => $policy->id,
                'param_id'   => $param->id,
                'param_value' => $request->param_value
                    ?? $param->default_param_value,
                'status'     => 'active',
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);
        });

        return redirect()
            ->route('policy.index')
            ->with(
                'success',
                'Policy created successfully.'
            );
    }

    /**
     * Display the specified policy.
     */
    public function show(Policy $policy)
    {
        $policy->load('policyParams.param');

        return view(
            'policy.show',
            compact('policy')
        );
    }

    /**
     * Show the form for editing the specified policy.
     */
    public function edit(Policy $policy)
    {
        /*
         * All Policy Params for dropdown
         */
        $policyParams = PolicyParamList::orderBy('param_name')
            ->get();

        /*
         * Current Policy Param
         */
        $selectedPolicyParam = PolicyParam::where(
            'policy_id',
            $policy->id
        )->first();

        return view(
            'policy.edit',
            compact(
                'policy',
                'policyParams',
                'selectedPolicyParam'
            )
        );
    }

    /**
     * Update the specified policy.
     */
    public function update(
        Request $request,
        Policy $policy
    ) {
        $request->validate([
            'policy_name'     => 'required|string|max:255',
            'version'         => 'required|integer|min:1',
            'status'          => 'required|in:active,inactive',
            'policy_param_id' => 'required|exists:policy_param_list,id',
            'param_value'     => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $policy) {

            /*
             * Update Policy
             */
            $policy->update([
                'policy_name' => $request->policy_name,
                'version'     => $request->version,
                'status'      => $request->status,
                'updated_by'  => Auth::id(),
            ]);

            /*
             * Selected Policy Param from master list
             */
            $param = PolicyParamList::findOrFail(
                $request->policy_param_id
            );

            /*
             * Existing Policy Param
             */
            $policyParam = PolicyParam::where(
                'policy_id',
                $policy->id
            )->first();

            if ($policyParam) {

                /*
                 * Update existing mapping
                 */
                $policyParam->update([
                    'param_id' => $param->id,
                    'param_value' => $request->filled('param_value')
                        ? $request->param_value
                        : $param->default_param_value,
                    'updated_by' => Auth::id(),
                ]);
            } else {

                /*
                 * If mapping doesn't exist,
                 * create it.
                 */
                PolicyParam::create([
                    'policy_id' => $policy->id,
                    'param_id' => $param->id,
                    'param_value' => $request->param_value
                        ?? $param->default_param_value,
                    'status' => 'active',
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);
            }
        });

        return redirect()
            ->route('policy.index')
            ->with(
                'success',
                'Policy updated successfully.'
            );
    }

    /**
     * Remove the specified policy.
     */
    public function destroy(Policy $policy)
    {
        DB::transaction(function () use ($policy) {

            /*
             * Delete Policy Params first
             */
            PolicyParam::where(
                'policy_id',
                $policy->id
            )->delete();

            /*
             * Delete Policy
             */
            $policy->delete();
        });

        return redirect()
            ->route('policy.index')
            ->with(
                'success',
                'Policy deleted successfully.'
            );
    }
}
