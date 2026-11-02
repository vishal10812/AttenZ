<?php
 
namespace App\Http\Controllers;
 
use App\Models\SalaryComponentsList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 
class SalaryComponentsListController extends Controller
{
    public function index()
    {
        $components = SalaryComponentsList::latest()
            ->paginate(20);
 
        return view(
            'salary_components_list.index',
            compact('components')
        );
    }
 
 
    public function create()
    {
        return view(
            'salary_components_list.create'
        );
    }
 
 
    public function store(Request $request)
    {
        $validated = $request->validate([
            'component_name' => [
                'required',
                'string',
                'max:255',
            ],
 
            'type' => [
                'required',
                'in:earning,deduction',
            ],
 
            'component_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
 
            'calculation_type' => [
                'required',
                'in:fixed,percentage',
            ],
 
            'percentage_of' => [
                'nullable',
                'string',
                'max:50',
            ],
 
            'amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
 
            'display_order' => [
                'nullable',
                'integer',
                'min:1',
            ],
 
            'is_taxable' => [
                'nullable',
                'boolean',
            ],
 
            'is_pf_applicable' => [
                'nullable',
                'boolean',
            ],
 
            'is_esi_applicable' => [
                'nullable',
                'boolean',
            ],
 
            'active' => [
                'nullable',
                'boolean',
            ],
        ]);
 
 
        SalaryComponentsList::create([
            'component_name' =>
            $validated['component_name'],
 
            'type' =>
            $validated['type'],
 
            'component_amount' =>
            $validated['component_amount'] ?? 0,
 
            'calculation_type' =>
            $validated['calculation_type'],
 
            'percentage_of' =>
            $validated['percentage_of'] ?? null,
 
            'amount' =>
            $validated['amount'] ?? 0,
 
            'display_order' =>
            $validated['display_order'] ?? 1,
 
            'is_taxable' =>
            $request->has('is_taxable') ? 1 : 0,
 
            'is_pf_applicable' =>
            $request->has('is_pf_applicable') ? 1 : 0,
 
            'is_esi_applicable' =>
            $request->has('is_esi_applicable') ? 1 : 0,
 
            'active' =>
            $request->has('active') ? 1 : 0,
 
            'created_by' =>
            Auth::id(),
 
            'updated_by' =>
            Auth::id(),
        ]);
 
 
        return redirect()
            ->route('salary-components-list.index')
            ->with(
                'success',
                'Salary Component created successfully.'
            );
    }
 
 
    public function edit(
        SalaryComponentsList $salaryComponentsList
    ) {
        return view(
            'salary_components_list.edit',
            compact('salaryComponentsList')
        );
    }
 
 
    public function update(
        Request $request,
        SalaryComponentsList $salaryComponentsList
    ) {
        $validated = $request->validate([
            'component_name' => [
                'required',
                'string',
                'max:255',
            ],
 
            'type' => [
                'required',
                'in:earning,deduction',
            ],
 
            'component_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
 
            'calculation_type' => [
                'required',
                'in:fixed,percentage',
            ],
 
            'percentage_of' => [
                'nullable',
                'string',
                'max:50',
            ],
 
            'amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
 
            'display_order' => [
                'nullable',
                'integer',
                'min:1',
            ],
 
            'is_taxable' => [
                'nullable',
                'boolean',
            ],
 
            'is_pf_applicable' => [
                'nullable',
                'boolean',
            ],
 
            'is_esi_applicable' => [
                'nullable',
                'boolean',
            ],
 
            'active' => [
                'nullable',
                'boolean',
            ],
        ]);
 
 
        $salaryComponentsList->update([
            'component_name' =>
            $validated['component_name'],
 
            'type' =>
            $validated['type'],
 
            'component_amount' =>
            $validated['component_amount'] ?? 0,
 
            'calculation_type' =>
            $validated['calculation_type'],
 
            'percentage_of' =>
            $validated['percentage_of'] ?? null,
 
            'amount' =>
            $validated['amount'] ?? 0,
 
            'display_order' =>
            $validated['display_order'] ?? 1,
 
            'is_taxable' =>
            $request->has('is_taxable') ? 1 : 0,
 
            'is_pf_applicable' =>
            $request->has('is_pf_applicable') ? 1 : 0,
 
            'is_esi_applicable' =>
            $request->has('is_esi_applicable') ? 1 : 0,
 
            'active' =>
            $request->has('active') ? 1 : 0,
 
            'updated_by' =>
            Auth::id(),
        ]);
 
 
        return redirect()
            ->route('salary-components-list.index')
            ->with(
                'success',
                'Salary Component updated successfully.'
            );
    }
 
 
    public function destroy(
        SalaryComponentsList $salaryComponentsList
    ) {
        $salaryComponentsList->delete();
 
        return redirect()
            ->route('salary-components-list.index')
            ->with(
                'success',
                'Salary Component deleted successfully.'
            );
    }
}