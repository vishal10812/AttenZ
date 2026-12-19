<?php

namespace App\Http\Controllers;

use App\Models\EmployeeTaxDeclaration;
use App\Models\User;
use App\Services\PayrollCalculationService;
use App\Services\PayrollTenantSchemaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeTaxDeclarationController extends Controller
{
    public function __construct(
        protected PayrollCalculationService $calculator,
        protected PayrollTenantSchemaService $schemaService
    ) {
    }

    public function index(Request $request)
    {
        $this->authorizeAdminOrAccounts();
        $this->schemaService->ensureUpgraded();

        $defaultFy = $this->calculator->resolveFinancialYear(now());

        $query = EmployeeTaxDeclaration::with('employee');

        if ($request->filled('financial_year')) {
            $query->where('financial_year', $request->input('financial_year'));
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->input('employee_id'));
        }

        $declarations = $query
            ->orderByDesc('financial_year')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $employees = User::query()->orderBy('name')->get();
        $financialYears = EmployeeTaxDeclaration::query()
            ->distinct()
            ->orderByDesc('financial_year')
            ->pluck('financial_year')
            ->push($defaultFy)
            ->unique()
            ->sortDesc()
            ->values();

        return view(
            'payroll_settings.tax_declarations.index',
            compact('declarations', 'employees', 'financialYears', 'defaultFy')
        );
    }

    public function store(Request $request)
    {
        $this->authorizeAdminOrAccounts();
        $this->schemaService->ensureUpgraded();

        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:users,id'],
            'financial_year' => ['required', 'string', 'max:20'],
            'tax_regime' => ['required', 'in:new,old'],
            'previous_employer_income' => ['nullable', 'numeric', 'min:0'],
            'previous_tds_deducted' => ['nullable', 'numeric', 'min:0'],
            'declared_investments' => ['nullable', 'numeric', 'min:0'],
            'approved_investments' => ['nullable', 'numeric', 'min:0'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        EmployeeTaxDeclaration::updateOrCreate(
            [
                'employee_id' => $validated['employee_id'],
                'financial_year' => $validated['financial_year'],
            ],
            [
                'tax_regime' => $validated['tax_regime'],
                'previous_employer_income' => $validated['previous_employer_income'] ?? 0,
                'previous_tds_deducted' => $validated['previous_tds_deducted'] ?? 0,
                'declared_investments' => $validated['declared_investments'] ?? 0,
                'approved_investments' => $validated['approved_investments'] ?? 0,
                'remarks' => $validated['remarks'] ?? null,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]
        );

        return redirect()
            ->route('employee-tax-declarations.index')
            ->with('success', 'Employee Tax Declaration saved successfully.');
    }

    public function update(Request $request, EmployeeTaxDeclaration $employeeTaxDeclaration)
    {
        $this->authorizeAdminOrAccounts();
        $this->schemaService->ensureUpgraded();

        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:users,id'],
            'financial_year' => ['required', 'string', 'max:20'],
            'tax_regime' => ['required', 'in:new,old'],
            'previous_employer_income' => ['nullable', 'numeric', 'min:0'],
            'previous_tds_deducted' => ['nullable', 'numeric', 'min:0'],
            'declared_investments' => ['nullable', 'numeric', 'min:0'],
            'approved_investments' => ['nullable', 'numeric', 'min:0'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $employeeTaxDeclaration->update([
            'employee_id' => $validated['employee_id'],
            'financial_year' => $validated['financial_year'],
            'tax_regime' => $validated['tax_regime'],
            'previous_employer_income' => $validated['previous_employer_income'] ?? 0,
            'previous_tds_deducted' => $validated['previous_tds_deducted'] ?? 0,
            'declared_investments' => $validated['declared_investments'] ?? 0,
            'approved_investments' => $validated['approved_investments'] ?? 0,
            'remarks' => $validated['remarks'] ?? null,
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('employee-tax-declarations.index')
            ->with('success', 'Employee Tax Declaration updated successfully.');
    }

    public function destroy(EmployeeTaxDeclaration $employeeTaxDeclaration)
    {
        $this->authorizeAdminOrAccounts();
        $employeeTaxDeclaration->delete();

        return redirect()
            ->route('employee-tax-declarations.index')
            ->with('success', 'Employee Tax Declaration deleted successfully.');
    }

    private function authorizeAdminOrAccounts(): void
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }
    }
}
