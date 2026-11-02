<?php

namespace App\Http\Controllers;

use App\Models\PolicyParamList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PolicyParamListController extends Controller
{
    /**
     * Display the policy parameter list.
     */
    public function index()
    {
        $paramLists = PolicyParamList::with([
            'creator',
            'updater',
        ])
            ->latest()
            ->paginate(10);

        return view(
            'policy_param_list.index',
            compact('paramLists')
        );
    }


    /**
     * Show edit form.
     */
    public function edit(PolicyParamList $policyParamList)
    {
        return view(
            'policy_param_list.edit',
            compact('policyParamList')
        );
    }


    /**
     * Update policy parameter.
     */
    public function update(
        Request $request,
        PolicyParamList $policyParamList
    ) {
        $request->validate([
            'param_name' => [
                'required',
                'string',
                'max:255',
            ],

            'default_param_value' => [
                'required',
                'in:true,false',
            ],
        ]);

        $policyParamList->update([
            'param_name'           => $request->param_name,
            'default_param_value'  => $request->default_param_value,
            'updated_by'           => Auth::id(),
        ]);

        return redirect()
            ->route('policy-param-list.index')
            ->with(
                'success',
                'Policy parameter updated successfully.'
            );
    }
}
