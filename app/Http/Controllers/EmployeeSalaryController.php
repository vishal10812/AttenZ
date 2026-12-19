<?php

namespace App\Http\Controllers;

use App\Models\EmployeeSalary;
use App\Models\EmployeeSalaryComponent;
use App\Models\PayrollAuditLog;
use App\Models\ProfessionalTaxSlab;
use App\Models\SalaryComponentsList;
use App\Models\SalaryStructure;
use App\Models\User;
use App\Services\PayrollCalculationService;
use App\Services\PayrollTenantSchemaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class EmployeeSalaryController extends Controller
{
    public function __construct(
        protected PayrollCalculationService $payrollCalculationService,
        protected PayrollTenantSchemaService $schemaService
    ) {
    }

    public function index(Request $request)
    {
        $this->schemaService->ensureUpgraded();
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        $query = EmployeeSalary::with(['employee', 'salaryStructure']);

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->input('employee_id'));
        }

        if ($request->filled('salary_structure_id')) {
            $query->where('salary_structure_id', $request->input('salary_structure_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('component_name', 'like', '%' . $search . '%')
                    ->orWhere('ctc_monthly', 'like', '%' . $search . '%')
                    ->orWhere('gross_salary', 'like', '%' . $search . '%');
            });
        }

        $employeeSalaries = $query
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $employeesQuery = User::query()->orderBy('name');
        if (Schema::hasColumn('users', 'branch_id') && Schema::hasTable('branches')) {
            $employeesQuery->with('branch');
        }
        $employees = $employeesQuery->get();
        $salaryStructures = SalaryStructure::query()
            ->where('is_active', 1)
            ->orderBy('structure_name')
            ->get();

        return view(
            'employee_salary.index',
            compact('employeeSalaries', 'employees', 'salaryStructures')
        );
    }

    public function create()
    {
        $this->schemaService->ensureUpgraded();
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        $employeesQuery = User::query()->orderBy('name');
        if (Schema::hasColumn('users', 'branch_id') && Schema::hasTable('branches')) {
            $employeesQuery->with('branch');
        }
        $employees = $employeesQuery->get();
        $salaryStructures = SalaryStructure::query()
            ->where('is_active', 1)
            ->orderBy('structure_name')
            ->get();
        $components = SalaryComponentsList::query()
            ->where('active', 1)
            ->orderBy('display_order')
            ->orderBy('component_name')
            ->get();
        $ptStates = $this->getAvailablePtStates();
        $defaultPtState = $this->payrollCalculationService->stringSetting('PAYROLL_DEFAULT_PT_STATE', 'Maharashtra');
        $defaultTaxRegime = $this->payrollCalculationService->stringSetting('PAYROLL_DEFAULT_TAX_REGIME', 'new');

        return view(
            'employee_salary.create',
            compact('employees', 'salaryStructures', 'components', 'ptStates', 'defaultPtState', 'defaultTaxRegime')
        );
    }

    /**
     * Live automatic CTC breakdown preview for HR/Admin before saving.
     */
    public function preview(Request $request)
    {
        $this->schemaService->ensureUpgraded();
        $user = Auth::user();

        if (!$user || !$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        $validated = $request->validate([
            'employee_id' => ['nullable', 'integer', 'exists:users,id'],
            'salary_structure_id' => ['nullable', 'integer', 'exists:salary_structures,id'],
            'effective_from' => ['nullable', 'date'],
            'ctc_monthly' => ['required', 'numeric', 'min:0'],
            'custom_basic_monthly' => ['nullable', 'numeric', 'min:0'],
            'custom_hra_monthly' => ['nullable', 'numeric', 'min:0'],
            'pf_applicable' => ['nullable', 'boolean'],
            'esi_applicable' => ['nullable', 'boolean'],
            'pt_applicable' => ['nullable', 'boolean'],
            'pt_state' => ['nullable', 'string', 'max:100'],
            'tds_applicable' => ['nullable', 'boolean'],
            'tax_regime' => ['nullable', 'in:new,old'],
        ]);

        $calculation = $this->payrollCalculationService->calculateFromMonthlyCtc([
            'monthly_ctc' => (float) $validated['ctc_monthly'],
            'custom_basic_monthly' => $validated['custom_basic_monthly'] ?? null,
            'custom_hra_monthly' => $validated['custom_hra_monthly'] ?? null,
            'salary_structure_id' => $validated['salary_structure_id'] ?? null,
            'employee_id' => $validated['employee_id'] ?? null,
            'as_of_date' => $validated['effective_from'] ?? now()->toDateString(),
            'pf_applicable' => $request->boolean('pf_applicable'),
            'esi_applicable' => $request->boolean('esi_applicable'),
            'pt_applicable' => $request->boolean('pt_applicable'),
            'pt_state' => $validated['pt_state'] ?? null,
            'tds_applicable' => $request->boolean('tds_applicable'),
            'tax_regime' => $validated['tax_regime'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'data' => $calculation,
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:users,id'],
            'salary_structure_id' => ['nullable', 'integer', 'exists:salary_structures,id'],
            'effective_from' => ['required', 'date'],
            'ctc_monthly' => ['required', 'numeric', 'min:0'],
            'custom_basic_monthly' => ['nullable', 'numeric', 'min:0'],
            'custom_hra_monthly' => ['nullable', 'numeric', 'min:0'],
            'pf_applicable' => ['nullable', 'boolean'],
            'esi_applicable' => ['nullable', 'boolean'],
            'pt_applicable' => ['nullable', 'boolean'],
            'pt_state' => ['nullable', 'string', 'max:100'],
            'tds_applicable' => ['nullable', 'boolean'],
            'tax_regime' => ['nullable', 'in:new,old'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $calculation = $this->payrollCalculationService->calculateFromMonthlyCtc([
            'monthly_ctc' => (float) $validated['ctc_monthly'],
            'custom_basic_monthly' => $validated['custom_basic_monthly'] ?? null,
            'custom_hra_monthly' => $validated['custom_hra_monthly'] ?? null,
            'salary_structure_id' => $validated['salary_structure_id'] ?? null,
            'employee_id' => (int) $validated['employee_id'],
            'as_of_date' => $validated['effective_from'],
            'pf_applicable' => $request->boolean('pf_applicable'),
            'esi_applicable' => $request->boolean('esi_applicable'),
            'pt_applicable' => $request->boolean('pt_applicable'),
            'pt_state' => $validated['pt_state'] ?? null,
            'tds_applicable' => $request->boolean('tds_applicable'),
            'tax_regime' => $validated['tax_regime'] ?? null,
        ]);

        if (!$calculation['ctc_reconciled']) {
            return back()
                ->withInput()
                ->withErrors(['ctc_monthly' => implode(' ', $calculation['reconciliation_errors']) ?: 'CTC reconciliation failed.']);
        }

        $firstEarning = $calculation['earnings'][0] ?? null;

        DB::transaction(function () use ($validated, $request, $calculation, $firstEarning, $user) {
            if ($validated['status'] === 'active') {
                // Keep historical revisions inactive when a new active revision is added
                EmployeeSalary::query()
                    ->where('employee_id', $validated['employee_id'])
                    ->where('status', 'active')
                    ->update([
                        'status' => 'inactive',
                        'updated_by' => $user->id,
                    ]);
            }

            $employeeSalary = EmployeeSalary::create([
                'employee_id' => $validated['employee_id'],
                'salary_structure_id' => $validated['salary_structure_id'] ?? null,
                'effective_from' => $validated['effective_from'],
                'ctc_monthly' => $calculation['monthly_ctc'],
                'ctc_annual' => $calculation['annual_ctc'],
                'gross_salary' => $calculation['gross_earnings'],
                'employer_epf' => $calculation['employer_epf'],
                'employer_esi' => $calculation['employer_esi'],
                'employer_contributions_total' => $calculation['employer_contributions_total'],
                'total_deductions' => $calculation['total_deductions'],
                'net_take_home' => $calculation['net_take_home'],
                'component_name' => $firstEarning['component_name'] ?? 'Basic',
                'amount' => $firstEarning['amount'] ?? 0,
                'pf_applicable' => $request->boolean('pf_applicable') ? 1 : 0,
                'esi_applicable' => $request->boolean('esi_applicable') ? 1 : 0,
                'pt_applicable' => $request->boolean('pt_applicable') ? 1 : 0,
                'pt_state' => $calculation['pt_state'],
                'tds_applicable' => $request->boolean('tds_applicable') ? 1 : 0,
                'tax_regime' => $calculation['tds_details']['tax_regime'],
                'status' => $validated['status'],
                'ctc_reconciled' => $calculation['ctc_reconciled'],
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            $this->persistSalaryComponents($employeeSalary, $calculation, $user->id);

            if (Schema::hasTable('payroll_audit_logs')) {
                PayrollAuditLog::create([
                    'entity_type' => 'employee_salary',
                    'entity_id' => $employeeSalary->id,
                    'action' => 'created',
                    'new_values' => [
                        'ctc_monthly' => $calculation['monthly_ctc'],
                        'gross_salary' => $calculation['gross_earnings'],
                        'employer_contributions_total' => $calculation['employer_contributions_total'],
                        'net_take_home' => $calculation['net_take_home'],
                    ],
                    'performed_by' => $user->id,
                    'created_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('employee-salaries.index')
            ->with('success', 'Employee Salary calculated and saved successfully.');
    }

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
            ->filter(fn ($item) => $item->component !== null)
            ->sortBy('display_order')
            ->map(function ($item) {
                return [
                    'component_id' => $item->component_id,
                    'component_name' => $item->component->component_name,
                    'calculation_type' => $item->calculation_type ?: $item->component->calculation_type,
                    'percentage_of' => $item->percentage_of ?: $item->component->percentage_of,
                    'percentage_value' => (float) ($item->percentage_value ?? $item->component->default_value ?? 0),
                    'component_amount' => (float) $item->amount,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'components' => $components,
        ]);
    }

    public function edit(EmployeeSalary $employeeSalary)
    {
        $this->schemaService->ensureUpgraded();
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        $employeesQuery = User::query()->orderBy('name');
        if (Schema::hasColumn('users', 'branch_id') && Schema::hasTable('branches')) {
            $employeesQuery->with('branch');
        }
        $employees = $employeesQuery->get();
        $salaryStructures = SalaryStructure::query()
            ->where('is_active', 1)
            ->orderBy('structure_name')
            ->get();
        $components = SalaryComponentsList::query()
            ->where('active', 1)
            ->orderBy('display_order')
            ->orderBy('component_name')
            ->get();

        $employeeComponents = EmployeeSalaryComponent::query()
            ->where('employee_salary_id', $employeeSalary->id)
            ->orderBy('id')
            ->get();

        if ($employeeComponents->isEmpty()) {
            $employeeComponents = EmployeeSalaryComponent::query()
                ->where('employee_id', $employeeSalary->employee_id)
                ->whereNull('employee_salary_id')
                ->orderBy('id')
                ->get();
        }

        $ptStates = $this->getAvailablePtStates();
        $defaultPtState = $employeeSalary->pt_state
            ?: $this->payrollCalculationService->stringSetting('PAYROLL_DEFAULT_PT_STATE', 'Maharashtra');
        $defaultTaxRegime = $employeeSalary->tax_regime
            ?: $this->payrollCalculationService->stringSetting('PAYROLL_DEFAULT_TAX_REGIME', 'new');

        $savedBasicComp = $employeeComponents->first(function ($c) {
            return str_contains(strtolower((string) $c->component_name), 'basic');
        });
        $customBasicMonthly = ($savedBasicComp && str_contains(strtolower((string) ($savedBasicComp->remarks ?? '')), 'custom basic'))
            ? (float) $savedBasicComp->amount
            : null;

        $savedHraComp = $employeeSalary->components->first(function ($row) {
            $name = strtolower(trim((string) ($row->component->component_name ?? '')));
            return in_array($name, ['hra', 'house rent allowance'], true);
        });
        $customHraMonthly = ($savedHraComp && str_contains(strtolower((string) ($savedHraComp->remarks ?? '')), 'custom hra'))
            ? (float) $savedHraComp->amount
            : null;

        $initialPreview = $this->payrollCalculationService->calculateFromMonthlyCtc([
            'monthly_ctc' => (float) $employeeSalary->ctc_monthly,
            'custom_basic_monthly' => $customBasicMonthly,
            'custom_hra_monthly' => $customHraMonthly,
            'salary_structure_id' => $employeeSalary->salary_structure_id,
            'employee_id' => (int) $employeeSalary->employee_id,
            'as_of_date' => optional($employeeSalary->effective_from)->format('Y-m-d') ?? now()->toDateString(),
            'pf_applicable' => (bool) $employeeSalary->pf_applicable,
            'esi_applicable' => (bool) $employeeSalary->esi_applicable,
            'pt_applicable' => (bool) $employeeSalary->pt_applicable,
            'pt_state' => $defaultPtState,
            'tds_applicable' => (bool) $employeeSalary->tds_applicable,
            'tax_regime' => $defaultTaxRegime,
        ]);

        return view(
            'employee_salary.edit',
            compact(
                'employeeSalary',
                'employees',
                'salaryStructures',
                'employeeComponents',
                'components',
                'ptStates',
                'defaultPtState',
                'defaultTaxRegime',
                'customBasicMonthly',
                'customHraMonthly',
                'initialPreview'
            )
        );
    }

    public function update(Request $request, EmployeeSalary $employeeSalary)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:users,id'],
            'salary_structure_id' => ['nullable', 'integer', 'exists:salary_structures,id'],
            'effective_from' => ['required', 'date'],
            'ctc_monthly' => ['required', 'numeric', 'min:0'],
            'custom_basic_monthly' => ['nullable', 'numeric', 'min:0'],
            'custom_hra_monthly' => ['nullable', 'numeric', 'min:0'],
            'pf_applicable' => ['nullable', 'boolean'],
            'esi_applicable' => ['nullable', 'boolean'],
            'pt_applicable' => ['nullable', 'boolean'],
            'pt_state' => ['nullable', 'string', 'max:100'],
            'tds_applicable' => ['nullable', 'boolean'],
            'tax_regime' => ['nullable', 'in:new,old'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $calculation = $this->payrollCalculationService->calculateFromMonthlyCtc([
            'monthly_ctc' => (float) $validated['ctc_monthly'],
            'custom_basic_monthly' => $validated['custom_basic_monthly'] ?? null,
            'custom_hra_monthly' => $validated['custom_hra_monthly'] ?? null,
            'salary_structure_id' => $validated['salary_structure_id'] ?? null,
            'employee_id' => (int) $validated['employee_id'],
            'as_of_date' => $validated['effective_from'],
            'pf_applicable' => $request->boolean('pf_applicable'),
            'esi_applicable' => $request->boolean('esi_applicable'),
            'pt_applicable' => $request->boolean('pt_applicable'),
            'pt_state' => $validated['pt_state'] ?? null,
            'tds_applicable' => $request->boolean('tds_applicable'),
            'tax_regime' => $validated['tax_regime'] ?? null,
        ]);

        if (!$calculation['ctc_reconciled']) {
            return back()
                ->withInput()
                ->withErrors(['ctc_monthly' => implode(' ', $calculation['reconciliation_errors']) ?: 'CTC reconciliation failed.']);
        }

        $firstEarning = $calculation['earnings'][0] ?? null;
        $oldValues = $employeeSalary->only(['ctc_monthly', 'gross_salary', 'employer_contributions_total', 'net_take_home', 'status']);

        DB::transaction(function () use ($employeeSalary, $validated, $request, $calculation, $firstEarning, $oldValues, $user) {
            if ($validated['status'] === 'active') {
                EmployeeSalary::query()
                    ->where('employee_id', $validated['employee_id'])
                    ->where('id', '!=', $employeeSalary->id)
                    ->where('status', 'active')
                    ->update([
                        'status' => 'inactive',
                        'updated_by' => $user->id,
                    ]);
            }

            $employeeSalary->update([
                'employee_id' => $validated['employee_id'],
                'salary_structure_id' => $validated['salary_structure_id'] ?? null,
                'effective_from' => $validated['effective_from'],
                'ctc_monthly' => $calculation['monthly_ctc'],
                'ctc_annual' => $calculation['annual_ctc'],
                'gross_salary' => $calculation['gross_earnings'],
                'employer_epf' => $calculation['employer_epf'],
                'employer_esi' => $calculation['employer_esi'],
                'employer_contributions_total' => $calculation['employer_contributions_total'],
                'total_deductions' => $calculation['total_deductions'],
                'net_take_home' => $calculation['net_take_home'],
                'component_name' => $firstEarning['component_name'] ?? 'Basic',
                'amount' => $firstEarning['amount'] ?? 0,
                'pf_applicable' => $request->boolean('pf_applicable') ? 1 : 0,
                'esi_applicable' => $request->boolean('esi_applicable') ? 1 : 0,
                'pt_applicable' => $request->boolean('pt_applicable') ? 1 : 0,
                'pt_state' => $calculation['pt_state'],
                'tds_applicable' => $request->boolean('tds_applicable') ? 1 : 0,
                'tax_regime' => $calculation['tds_details']['tax_regime'],
                'status' => $validated['status'],
                'ctc_reconciled' => $calculation['ctc_reconciled'],
                'updated_by' => $user->id,
            ]);

            EmployeeSalaryComponent::where('employee_salary_id', $employeeSalary->id)->delete();

            $this->persistSalaryComponents($employeeSalary, $calculation, $user->id);

            if (Schema::hasTable('payroll_audit_logs')) {
                PayrollAuditLog::create([
                    'entity_type' => 'employee_salary',
                    'entity_id' => $employeeSalary->id,
                    'action' => 'updated',
                    'old_values' => $oldValues,
                    'new_values' => [
                        'ctc_monthly' => $calculation['monthly_ctc'],
                        'gross_salary' => $calculation['gross_earnings'],
                        'employer_contributions_total' => $calculation['employer_contributions_total'],
                        'net_take_home' => $calculation['net_take_home'],
                        'status' => $validated['status'],
                    ],
                    'performed_by' => $user->id,
                    'created_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('employee-salaries.index')
            ->with('success', 'Employee Salary recalculated and updated successfully.');
    }

    public function destroy(EmployeeSalary $employeeSalary)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        DB::transaction(function () use ($employeeSalary, $user) {
            EmployeeSalaryComponent::where('employee_salary_id', $employeeSalary->id)->delete();

            if (Schema::hasTable('payroll_audit_logs')) {
                PayrollAuditLog::create([
                    'entity_type' => 'employee_salary',
                    'entity_id' => $employeeSalary->id,
                    'action' => 'deleted',
                    'old_values' => $employeeSalary->toArray(),
                    'performed_by' => $user->id,
                    'created_at' => now(),
                ]);
            }

            $employeeSalary->delete();
        });

        return redirect()
            ->route('employee-salaries.index')
            ->with('success', 'Employee Salary deleted successfully.');
    }

    private function persistSalaryComponents(EmployeeSalary $employeeSalary, array $calculation, int $userId): void
    {
        $rows = array_merge(
            $calculation['earnings'],
            $calculation['employer_contributions'],
            $calculation['deductions']
        );

        foreach ($rows as $row) {
            EmployeeSalaryComponent::create([
                'employee_salary_id' => $employeeSalary->id,
                'employee_id' => $employeeSalary->employee_id,
                'component_id' => $row['component_id'],
                'component_name' => $row['component_name'],
                'component_type' => $row['component_type'],
                'component_amount' => $row['amount'],
                'formula_remark' => $row['formula_remark'] ?? null,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
        }
    }

    private function getAvailablePtStates(): array
    {
        $states = [];
        if (Schema::hasTable('professional_tax_slabs')) {
            $states = ProfessionalTaxSlab::query()
                ->where('is_active', true)
                ->distinct()
                ->orderBy('state')
                ->pluck('state')
                ->toArray();
        }

        return !empty($states) ? $states : ['Maharashtra', 'Karnataka', 'Gujarat', 'West Bengal', 'Delhi'];
    }
}
