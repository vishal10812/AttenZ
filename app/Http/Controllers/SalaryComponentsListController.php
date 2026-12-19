<?php

namespace App\Http\Controllers;

use App\Models\SalaryComponentsList;
use App\Services\PayrollTenantSchemaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalaryComponentsListController extends Controller
{
    public function __construct(protected PayrollTenantSchemaService $schemaService)
    {
    }

    public function index()
    {
        $this->schemaService->ensureUpgraded();
        $components = SalaryComponentsList::query()
            ->orderBy('display_order')
            ->orderByDesc('id')
            ->paginate(20);

        return view(
            'salary_components_list.index',
            compact('components')
        );
    }

    public function create()
    {
        return view('salary_components_list.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'component_name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:earning,deduction,employer_contribution'],
            'contribution_type' => ['nullable', 'in:earning,employee_deduction,employer_contribution'],
            'calculation_type' => ['required', 'in:fixed,percentage,balancing,statutory'],
            'calculation_basis' => ['nullable', 'string', 'max:50'],
            'percentage_of' => ['nullable', 'string', 'max:50'],
            'default_value' => ['nullable', 'numeric', 'min:0'],
            'component_amount' => ['nullable', 'numeric', 'min:0'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'display_order' => ['nullable', 'integer', 'min:1'],
            'included_in_ctc' => ['nullable', 'boolean'],
            'deduct_from_net_salary' => ['nullable', 'boolean'],
            'is_taxable' => ['nullable', 'boolean'],
            'is_pf_applicable' => ['nullable', 'boolean'],
            'is_esi_applicable' => ['nullable', 'boolean'],
            'active' => ['nullable', 'boolean'],
        ]);

        $contributionType = $validated['contribution_type']
            ?? ($validated['type'] === 'deduction' ? 'employee_deduction' : $validated['type']);

        $defaultValue = $validated['default_value']
            ?? $validated['amount']
            ?? $validated['component_amount']
            ?? 0;

        SalaryComponentsList::create([
            'component_name' => $validated['component_name'],
            'type' => $validated['type'],
            'contribution_type' => $contributionType,
            'included_in_ctc' => $request->has('included_in_ctc')
                ? $request->boolean('included_in_ctc')
                : ($contributionType !== 'employee_deduction'),
            'deduct_from_net_salary' => $request->has('deduct_from_net_salary')
                ? $request->boolean('deduct_from_net_salary')
                : ($contributionType === 'employee_deduction'),
            'calculation_type' => $validated['calculation_type'],
            'calculation_basis' => $validated['calculation_basis'] ?? null,
            'percentage_of' => $validated['percentage_of'] ?? null,
            'default_value' => $defaultValue,
            'display_order' => $validated['display_order'] ?? 1,
            'is_taxable' => $request->boolean('is_taxable'),
            'is_pf_applicable' => $request->boolean('is_pf_applicable'),
            'is_esi_applicable' => $request->boolean('is_esi_applicable'),
            'active' => $request->boolean('active'),
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('salary-components-list.index')
            ->with('success', 'Salary Component created successfully.');
    }

    public function edit(SalaryComponentsList $salaryComponentsList)
    {
        return view(
            'salary_components_list.edit',
            compact('salaryComponentsList')
        );
    }

    public function update(Request $request, SalaryComponentsList $salaryComponentsList)
    {
        $validated = $request->validate([
            'component_name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:earning,deduction,employer_contribution'],
            'contribution_type' => ['nullable', 'in:earning,employee_deduction,employer_contribution'],
            'calculation_type' => ['required', 'in:fixed,percentage,balancing,statutory'],
            'calculation_basis' => ['nullable', 'string', 'max:50'],
            'percentage_of' => ['nullable', 'string', 'max:50'],
            'default_value' => ['nullable', 'numeric', 'min:0'],
            'component_amount' => ['nullable', 'numeric', 'min:0'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'display_order' => ['nullable', 'integer', 'min:1'],
            'included_in_ctc' => ['nullable', 'boolean'],
            'deduct_from_net_salary' => ['nullable', 'boolean'],
            'is_taxable' => ['nullable', 'boolean'],
            'is_pf_applicable' => ['nullable', 'boolean'],
            'is_esi_applicable' => ['nullable', 'boolean'],
            'active' => ['nullable', 'boolean'],
        ]);

        $contributionType = $validated['contribution_type']
            ?? ($validated['type'] === 'deduction' ? 'employee_deduction' : $validated['type']);

        $defaultValue = $validated['default_value']
            ?? $validated['amount']
            ?? $validated['component_amount']
            ?? $salaryComponentsList->default_value
            ?? 0;

        $salaryComponentsList->update([
            'component_name' => $validated['component_name'],
            'type' => $validated['type'],
            'contribution_type' => $contributionType,
            'included_in_ctc' => $request->has('included_in_ctc')
                ? $request->boolean('included_in_ctc')
                : ($contributionType !== 'employee_deduction'),
            'deduct_from_net_salary' => $request->has('deduct_from_net_salary')
                ? $request->boolean('deduct_from_net_salary')
                : ($contributionType === 'employee_deduction'),
            'calculation_type' => $validated['calculation_type'],
            'calculation_basis' => $validated['calculation_basis'] ?? null,
            'percentage_of' => $validated['percentage_of'] ?? null,
            'default_value' => $defaultValue,
            'display_order' => $validated['display_order'] ?? 1,
            'is_taxable' => $request->boolean('is_taxable'),
            'is_pf_applicable' => $request->boolean('is_pf_applicable'),
            'is_esi_applicable' => $request->boolean('is_esi_applicable'),
            'active' => $request->boolean('active'),
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('salary-components-list.index')
            ->with('success', 'Salary Component updated successfully.');
    }

    public function destroy(SalaryComponentsList $salaryComponentsList)
    {
        $salaryComponentsList->delete();

        return redirect()
            ->route('salary-components-list.index')
            ->with('success', 'Salary Component deleted successfully.');
    }
}
