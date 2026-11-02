<?php

namespace App\Http\Controllers;

use App\Models\EmployeeSalary;
use App\Models\EmployeeSalaryComponent;
use App\Models\SalaryStructure;
use App\Models\SalaryComponentsList;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeSalaryController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Employee Salary List
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        $query = EmployeeSalary::with([
            'employee',
            'salaryStructure',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Employee Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('employee_id')) {

            $query->where(
                'employee_id',
                $request->input('employee_id')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Salary Structure Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('salary_structure_id')) {

            $query->where(
                'salary_structure_id',
                $request->input('salary_structure_id')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Status Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {

            $query->where(
                'status',
                $request->input('status')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->input('search');

            $query->where(function ($q) use ($search) {

                $q->where(
                    'component_name',
                    'like',
                    '%' . $search . '%'
                )
                    ->orWhere(
                        'ctc_monthly',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'gross_salary',
                        'like',
                        '%' . $search . '%'
                    );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Employee Salaries
        |--------------------------------------------------------------------------
        */

        $employeeSalaries = $query
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Employees
        |--------------------------------------------------------------------------
        */

        $employees = User::query()
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Salary Structures
        |--------------------------------------------------------------------------
        */

        $salaryStructures = SalaryStructure::query()
            ->where('is_active', 1)
            ->orderBy('structure_name')
            ->get();

        return view(
            'employee_salary.index',
            compact(
                'employeeSalaries',
                'employees',
                'salaryStructures'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Create
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        /*
        |--------------------------------------------------------------------------
        | Employees
        |--------------------------------------------------------------------------
        */

        $employees = User::query()
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Salary Structures
        |--------------------------------------------------------------------------
        */

        $salaryStructures = SalaryStructure::query()
            ->where('is_active', 1)
            ->orderBy('structure_name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Salary Components
        |--------------------------------------------------------------------------
        */

        $components = SalaryComponentsList::query()
            ->where('active', 1)
            ->orderBy('component_name')
            ->get();

        return view(
            'employee_salary.create',
            compact(
                'employees',
                'salaryStructures',
                'components'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        /*
        |--------------------------------------------------------------------------
        | Validation
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            'employee_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'salary_structure_id' => [
                'nullable',
                'integer',
                'exists:salary_structures,id',
            ],

            'effective_from' => [
                'required',
                'date',
            ],

            'ctc_monthly' => [
                'required',
                'numeric',
                'min:0',
            ],

            'ctc_annual' => [
                'required',
                'numeric',
                'min:0',
            ],

            'gross_salary' => [
                'required',
                'numeric',
                'min:0',
            ],

            /*
            |--------------------------------------------------------------------------
            | Salary Components
            |--------------------------------------------------------------------------
            */

            'components' => [
                'required',
                'array',
                'min:1',
            ],

            'components.*.component_name' => [
                'required',
                'string',
                'max:255',
            ],

            'components.*.component_amount' => [
                'required',
                'numeric',
                'min:0',
            ],

            /*
            |--------------------------------------------------------------------------
            | Applicable Fields
            |--------------------------------------------------------------------------
            */

            'pf_applicable' => [
                'nullable',
                'boolean',
            ],

            'esi_applicable' => [
                'nullable',
                'boolean',
            ],

            'pt_applicable' => [
                'nullable',
                'boolean',
            ],

            'tds_applicable' => [
                'nullable',
                'boolean',
            ],

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

            'status' => [
                'required',
                'in:active,inactive',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | First Component
        |--------------------------------------------------------------------------
        */

        $firstComponent = $validated['components'][0];


        /*
        |--------------------------------------------------------------------------
        | Employee Salary
        |--------------------------------------------------------------------------
        */

        $employeeSalary = EmployeeSalary::create([

            'employee_id' =>
            $validated['employee_id'],

            'salary_structure_id' =>
            $validated['salary_structure_id'] ?? null,

            'effective_from' =>
            $validated['effective_from'],

            'ctc_monthly' =>
            $validated['ctc_monthly'],

            'ctc_annual' =>
            $validated['ctc_annual'],

            'gross_salary' =>
            $validated['gross_salary'],

            /*
            |--------------------------------------------------------------------------
            | Existing fields kept for compatibility
            |--------------------------------------------------------------------------
            */

            'component_name' =>
            $firstComponent['component_name'],

            'amount' =>
            $firstComponent['component_amount'],

            'pf_applicable' =>
            $request->has('pf_applicable') ? 1 : 0,

            'esi_applicable' =>
            $request->has('esi_applicable') ? 1 : 0,

            'pt_applicable' =>
            $request->has('pt_applicable') ? 1 : 0,

            'tds_applicable' =>
            $request->has('tds_applicable') ? 1 : 0,

            'status' =>
            $validated['status'],

            'created_by' =>
            $user->id,

            'updated_by' =>
            $user->id,
        ]);


        /*
        |--------------------------------------------------------------------------
        | Employee Salary Components
        |--------------------------------------------------------------------------
        */

        foreach ($validated['components'] as $component) {

            EmployeeSalaryComponent::create([

                'employee_id' =>
                $validated['employee_id'],

                'component_name' =>
                $component['component_name'],

                'component_amount' =>
                $component['component_amount'],

                'created_by' =>
                $user->id,

                'updated_by' =>
                $user->id,
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('employee-salaries.index')
            ->with(
                'success',
                'Employee Salary created successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Get Salary Structure Components (AJAX)
    |--------------------------------------------------------------------------
    */

    public function getSalaryStructureComponents($id)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        $salaryStructure = SalaryStructure::with(['components.component'])
            ->where('is_active', 1)
            ->findOrFail($id);

        $components = $salaryStructure->components
            ->where('is_active', 1)
            ->filter(function ($item) {
                return $item->component !== null;
            })
            ->sortBy('display_order')
            ->map(function ($item) {
                return [
                    'component_name' => $item->component->component_name,
                    'component_amount' => (float) $item->amount,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'components' => $components,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */

    public function edit(EmployeeSalary $employeeSalary)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        /*
        |--------------------------------------------------------------------------
        | Employees
        |--------------------------------------------------------------------------
        */

        $employees = User::query()
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Salary Structures
        |--------------------------------------------------------------------------
        */

        $salaryStructures = SalaryStructure::query()
            ->where('is_active', 1)
            ->orderBy('structure_name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Salary Components List
        |--------------------------------------------------------------------------
        */

        $components = SalaryComponentsList::query()
            ->where('active', 1)
            ->orderBy('component_name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Employee Components
        |--------------------------------------------------------------------------
        */

        $employeeComponents = EmployeeSalaryComponent::query()
            ->where(
                'employee_id',
                $employeeSalary->employee_id
            )
            ->orderBy('id')
            ->get();

        return view(
            'employee_salary.edit',
            compact(
                'employeeSalary',
                'employees',
                'salaryStructures',
                'employeeComponents',
                'components'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        EmployeeSalary $employeeSalary
    ) {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        /*
        |--------------------------------------------------------------------------
        | Validation
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            'employee_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'salary_structure_id' => [
                'nullable',
                'integer',
                'exists:salary_structures,id',
            ],

            'effective_from' => [
                'required',
                'date',
            ],

            'ctc_monthly' => [
                'required',
                'numeric',
                'min:0',
            ],

            'ctc_annual' => [
                'required',
                'numeric',
                'min:0',
            ],

            'gross_salary' => [
                'required',
                'numeric',
                'min:0',
            ],

            /*
            |--------------------------------------------------------------------------
            | Salary Components
            |--------------------------------------------------------------------------
            */

            'components' => [
                'required',
                'array',
                'min:1',
            ],

            'components.*.component_name' => [
                'required',
                'string',
                'max:255',
            ],

            'components.*.component_amount' => [
                'required',
                'numeric',
                'min:0',
            ],

            /*
            |--------------------------------------------------------------------------
            | Applicable Fields
            |--------------------------------------------------------------------------
            */

            'pf_applicable' => [
                'nullable',
                'boolean',
            ],

            'esi_applicable' => [
                'nullable',
                'boolean',
            ],

            'pt_applicable' => [
                'nullable',
                'boolean',
            ],

            'tds_applicable' => [
                'nullable',
                'boolean',
            ],

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

            'status' => [
                'required',
                'in:active,inactive',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | First Component
        |--------------------------------------------------------------------------
        */

        $firstComponent = $validated['components'][0];


        /*
        |--------------------------------------------------------------------------
        | Old Employee ID
        |--------------------------------------------------------------------------
        */

        $oldEmployeeId = $employeeSalary->employee_id;


        /*
        |--------------------------------------------------------------------------
        | Employee Salary Update
        |--------------------------------------------------------------------------
        */

        $employeeSalary->update([

            'employee_id' =>
            $validated['employee_id'],

            'salary_structure_id' =>
            $validated['salary_structure_id'] ?? null,

            'effective_from' =>
            $validated['effective_from'],

            'ctc_monthly' =>
            $validated['ctc_monthly'],

            'ctc_annual' =>
            $validated['ctc_annual'],

            'gross_salary' =>
            $validated['gross_salary'],

            /*
            |--------------------------------------------------------------------------
            | Existing fields kept for compatibility
            |--------------------------------------------------------------------------
            */

            'component_name' =>
            $firstComponent['component_name'],

            'amount' =>
            $firstComponent['component_amount'],

            'pf_applicable' =>
            $request->has('pf_applicable') ? 1 : 0,

            'esi_applicable' =>
            $request->has('esi_applicable') ? 1 : 0,

            'pt_applicable' =>
            $request->has('pt_applicable') ? 1 : 0,

            'tds_applicable' =>
            $request->has('tds_applicable') ? 1 : 0,

            'status' =>
            $validated['status'],

            'updated_by' =>
            $user->id,
        ]);


        /*
        |--------------------------------------------------------------------------
        | Delete Old Employee Components
        |--------------------------------------------------------------------------
        */

        EmployeeSalaryComponent::where(
            'employee_id',
            $oldEmployeeId
        )->delete();


        /*
        |--------------------------------------------------------------------------
        | Save Updated Employee Components
        |--------------------------------------------------------------------------
        */

        foreach ($validated['components'] as $component) {

            EmployeeSalaryComponent::create([

                'employee_id' =>
                $validated['employee_id'],

                'component_name' =>
                $component['component_name'],

                'component_amount' =>
                $component['component_amount'],

                'created_by' =>
                $user->id,

                'updated_by' =>
                $user->id,
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('employee-salaries.index')
            ->with(
                'success',
                'Employee Salary updated successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Delete
    |--------------------------------------------------------------------------
    */

    public function destroy(EmployeeSalary $employeeSalary)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Employee Components
        |--------------------------------------------------------------------------
        */

        EmployeeSalaryComponent::where(
            'employee_id',
            $employeeSalary->employee_id
        )->delete();


        /*
        |--------------------------------------------------------------------------
        | Delete Employee Salary
        |--------------------------------------------------------------------------
        */

        $employeeSalary->delete();


        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('employee-salaries.index')
            ->with(
                'success',
                'Employee Salary deleted successfully.'
            );
    }
}