<?php

namespace App\Http\Controllers;

use App\Models\Policy;
use App\Models\PolicyParam;
use App\Models\PolicyParamList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PolicyParamController extends Controller
{
    /**
     * Display policy parameters.
     */
    public function index(Policy $policy)
    {
        $policyParams = PolicyParam::with('param')
            ->where('policy_id', $policy->id)
            ->get();

        return view(
            'policy_params.index',
            compact('policy', 'policyParams')
        );
    }


    /**
     * Show form to add a parameter.
     */
    public function create(Policy $policy)
    {
        /*
         * All parameters are available because
         * the same parameter can be added with
         * different values/status.
         */
        $params = PolicyParamList::orderBy('param_name')
            ->get();

        return view(
            'policy_params.create',
            compact('policy', 'params')
        );
    }


    /**
     * Store a new policy parameter.
     */
    public function store(Request $request, Policy $policy)
    {
        $request->validate([
            'param_id' => [
                'required',
                'exists:policy_param_list,id',

                /*
                 * Same parameter can be added multiple times,
                 * but exact same parameter + value + status
                 * should not be duplicated.
                 */
                function ($attribute, $value, $fail) use ($policy, $request) {

                    $exists = PolicyParam::where('policy_id', $policy->id)
                        ->where('param_id', $value)
                        ->where('param_value', $request->param_value)
                        ->where('status', $request->status)
                        ->exists();

                    if ($exists) {
                        $fail(
                            'This parameter with the same value and status is already added to this policy.'
                        );
                    }
                },
            ],

            'param_value' => [
                'required',
                'in:true,false',
            ],

            'status' => [
                'required',
                'in:active,inactive',
            ],
        ]);

        PolicyParam::create([
            'policy_id'   => $policy->id,
            'param_id'    => $request->param_id,
            'param_value' => $request->param_value,
            'status'      => $request->status,
            'created_by'  => Auth::id(),
            'updated_by'  => Auth::id(),
        ]);

        return redirect()
            ->route('policy.params.index', $policy->id)
            ->with('success', 'Parameter added successfully.');
    }


    /**
     * Show edit form.
     */
    public function edit(
        Policy $policy,
        PolicyParam $policyParam
    ) {
        /*
         * Load all parameters for edit dropdown.
         */
        $params = PolicyParamList::orderBy('param_name')
            ->get();

        return view(
            'policy_params.edit',
            compact(
                'policy',
                'policyParam',
                'params'
            )
        );
    }


    /**
     * Update policy parameter.
     */
    public function update(
        Request $request,
        Policy $policy,
        PolicyParam $policyParam
    ) {
        $request->validate([
            'param_id' => [
                'required',
                'exists:policy_param_list,id',

                /*
                 * Same parameter can exist multiple times
                 * with different value/status.
                 *
                 * Exact same parameter + value + status
                 * is not allowed for another row.
                 */
                function ($attribute, $value, $fail) use ($policy, $policyParam, $request) {

                    $exists = PolicyParam::where('policy_id', $policy->id)
                        ->where('param_id', $value)
                        ->where('param_value', $request->param_value)
                        ->where('status', $request->status)
                        ->where('id', '!=', $policyParam->id)
                        ->exists();

                    if ($exists) {
                        $fail(
                            'This parameter with the same value and status is already added to this policy.'
                        );
                    }
                },
            ],

            'param_value' => [
                'required',
                'in:true,false',
            ],

            'status' => [
                'required',
                'in:active,inactive',
            ],
        ]);

        /*
         * Update parameter, value and status.
         */
        $policyParam->update([
            'param_id'    => $request->param_id,
            'param_value' => $request->param_value,
            'status'      => $request->status,
            'updated_by'  => Auth::id(),
        ]);

        return redirect()
            ->route('policy.params.index', $policy->id)
            ->with('success', 'Parameter updated successfully.');
    }


    /**
     * Delete policy parameter.
     */
    public function destroy(
        Policy $policy,
        PolicyParam $policyParam
    ) {
        $policyParam->delete();

        return redirect()
            ->route('policy.params.index', $policy->id)
            ->with('success', 'Parameter deleted successfully.');
    }
}
