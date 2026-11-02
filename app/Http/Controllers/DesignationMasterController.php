<?php

namespace App\Http\Controllers;

use App\Models\DesignationMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DesignationMasterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Display Designation List
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = DesignationMaster::query();

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('designation_code', 'like', "%{$search}%")
                    ->orWhere('designation_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Status Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        /*
        |--------------------------------------------------------------------------
        | Get Designations
        |--------------------------------------------------------------------------
        */

        $designations = $query
            ->orderByDesc('designation_level')
            ->orderBy('designation_name')
            ->paginate(15)
            ->withQueryString();

        return view('designation_master.index', compact('designations'));
    }

    /*
    |--------------------------------------------------------------------------
    | Show Create Form
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('designation_master.create');
    }

    /*
    |--------------------------------------------------------------------------
    | Store Designation
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'designation_code' => [
                'required',
                'string',
                'max:50',
                'unique:designation_master,designation_code',
            ],

            'designation_name' => [
                'required',
                'string',
                'max:150',
                'unique:designation_master,designation_name',
            ],

            'designation_level' => [
                'required',
                'integer',
                'min:0',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'is_top_designation' => [
                'nullable',
                'boolean',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Default Checkbox Values
        |--------------------------------------------------------------------------
        */

        $validated['is_top_designation'] = $request->has('is_top_designation');
        $validated['is_active'] = $request->has('is_active');

        /*
        |--------------------------------------------------------------------------
        | Created By
        |--------------------------------------------------------------------------
        */

        $validated['created_by'] = Auth::id();

        /*
        |--------------------------------------------------------------------------
        | Save Designation
        |--------------------------------------------------------------------------
        */

        DesignationMaster::create($validated);

        return redirect()
            ->route('designation-master.index')
            ->with('success', 'Designation created successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Display Designation
    |--------------------------------------------------------------------------
    */

    public function show(DesignationMaster $designationMaster)
    {
        return view('designation_master.show', compact('designationMaster'));
    }

    /*
    |--------------------------------------------------------------------------
    | Show Edit Form
    |--------------------------------------------------------------------------
    */

    public function edit(DesignationMaster $designationMaster)
    {
        return view('designation_master.edit', compact('designationMaster'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Designation
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, DesignationMaster $designationMaster)
    {
        $validated = $request->validate([
            'designation_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('designation_master', 'designation_code')
                    ->ignore($designationMaster->id),
            ],

            'designation_name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('designation_master', 'designation_name')
                    ->ignore($designationMaster->id),
            ],

            'designation_level' => [
                'required',
                'integer',
                'min:0',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'is_top_designation' => [
                'nullable',
                'boolean',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Checkbox Values
        |--------------------------------------------------------------------------
        */

        $validated['is_top_designation'] = $request->has('is_top_designation');
        $validated['is_active'] = $request->has('is_active');

        /*
        |--------------------------------------------------------------------------
        | Updated By
        |--------------------------------------------------------------------------
        */

        $validated['updated_by'] = Auth::id();

        /*
        |--------------------------------------------------------------------------
        | Update Designation
        |--------------------------------------------------------------------------
        */

        $designationMaster->update($validated);

        return redirect()
            ->route('designation-master.index')
            ->with('success', 'Designation updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Designation
    |--------------------------------------------------------------------------
    */

    public function destroy(DesignationMaster $designationMaster)
    {
        /*
        |--------------------------------------------------------------------------
        | Check Whether Designation Is Being Used
        |--------------------------------------------------------------------------
        */

        if ($designationMaster->personalInfos()->exists()) {
            return redirect()
                ->route('designation-master.index')
                ->with('error', 'This designation is already assigned to an employee and cannot be deleted.');
        }

        /*
        |--------------------------------------------------------------------------
        | Delete
        |--------------------------------------------------------------------------
        */

        $designationMaster->delete();

        return redirect()
            ->route('designation-master.index')
            ->with('success', 'Designation deleted successfully.');
    }
}
