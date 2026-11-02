<?php

namespace App\Http\Controllers;

use App\Models\EmployeeFamily;
use App\Models\FamilyRelationship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeFamilyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $families = EmployeeFamily::with('relationship')
    //         ->where('employee_id', $employee_id)
    //         ->get();

    //     return view('employee-family.index', compact('families'));
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $relationships = FamilyRelationship::orderBy('relationship_code')->get();

        $employee_id = $request->employee_id;

        return view('employee-family.create', compact('relationships', 'employee_id'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'relationship_id' => 'required|exists:family_relationships,id',
            'member_name'     => 'required|string|max:200',
            'gender'          => 'nullable|string|max:20',
            'date_of_birth'   => 'nullable|date',
            'mobile_no'       => 'nullable|string|max:20',
            'occupation'      => 'nullable|string|max:100',
        ]);

        $family = EmployeeFamily::create([
            'employee_id'     => $request->employee_id,
            'relationship_id' => $request->relationship_id,
            'member_name'     => $request->member_name,
            'gender'          => $request->gender,
            'date_of_birth'   => $request->date_of_birth,
            'mobile_no'       => $request->mobile_no,
            'occupation'      => $request->occupation,
            'is_dependent'    => $request->has('is_dependent') ? 1 : 0,
            'created_by'      => Auth::id(),
        ]);

        return redirect()->route('employee-family.show', $request->employee_id);
    }

    /**
     * Display the specified resource.
     */
    public function show($employee_id)
    {
        $families = EmployeeFamily::with('relationship')
            ->where('employee_id', $employee_id)
            ->get();

        return view('employee-family.index', compact('families'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EmployeeFamily $employeeFamily)
    {
        $relationships = FamilyRelationship::orderBy('relationship_code')->get();

        return view('employee-family.edit', compact('employeeFamily', 'relationships'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmployeeFamily $employeeFamily)
    {
        $request->validate([
            'relationship_id' => 'required|exists:family_relationships,id',
            'member_name'     => 'required|string|max:200',
            'gender'          => 'nullable|string|max:20',
            'date_of_birth'   => 'nullable|date',
            'mobile_no'       => 'nullable|string|max:20',
            'occupation'      => 'nullable|string|max:100',
        ]);

        $employeeFamily->update([
            'relationship_id' => $request->relationship_id,
            'member_name'     => $request->member_name,
            'gender'          => $request->gender,
            'date_of_birth'   => $request->date_of_birth,
            'mobile_no'       => $request->mobile_no,
            'occupation'      => $request->occupation,
            'is_dependent'    => $request->has('is_dependent') ? 1 : 0,
            'updated_by'      => Auth::id(),
        ]);

        return redirect()->route('employee-family.show', $employeeFamily->employee_id)
            ->with('success', 'Family member updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmployeeFamily $employeeFamily)
    {
        $employee_id = $employeeFamily->employee_id;

        $employeeFamily->delete();

        return redirect()->route('employee-family.show', $employee_id)
            ->with('success', 'Family member deleted successfully.');
    }
}
