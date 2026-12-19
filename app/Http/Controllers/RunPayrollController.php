<?php

namespace App\Http\Controllers;

use App\Models\EmployeeSalary;
use App\Models\PayrollAuditLog;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunComponent;
use App\Models\User;
use App\Services\PayrollCalculationService;
use App\Services\PayrollTenantSchemaService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RunPayrollController extends Controller
{
    public function __construct(
        protected PayrollCalculationService $payrollCalculationService,
        protected PayrollTenantSchemaService $schemaService
    ) {
    }

    /**
     * Show Run Payroll page.
     */
    public function create(PayrollPeriod $payrollPeriod)
    {
        $this->schemaService->ensureUpgraded();
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        if (in_array($payrollPeriod->status, ['processed', 'locked'])) {
            return back()->with(
                'error',
                'Processed or locked Payroll Period cannot be run again.'
            );
        }

        $employees = User::query()
            ->orderBy('name')
            ->get()
            ->filter(fn ($employee) => $employee->hasRole('employee'))
            ->values();

        $payrollRuns = PayrollRun::query()
            ->with(['employee', 'employeeSalary.salaryStructure'])
            ->where('payroll_period_id', $payrollPeriod->id)
            ->orderByDesc('id')
            ->get();

        $activeSalariesByEmployee = EmployeeSalary::query()
            ->where('status', 'active')
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->get()
            ->unique('employee_id')
            ->keyBy('employee_id');

        $existingRunsByEmployee = $payrollRuns->keyBy('employee_id');

        $employeeSalaries = collect();

        return view(
            'payroll_periods.run_payroll.index',
            compact('payrollPeriod', 'employees', 'employeeSalaries', 'payrollRuns', 'activeSalariesByEmployee', 'existingRunsByEmployee')
        );
    }

    /**
     * Run payroll for selected employees using centralized PayrollCalculationService.
     */
    public function run(Request $request, PayrollPeriod $payrollPeriod)
    {
        $this->schemaService->ensureUpgraded();
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        if (in_array($payrollPeriod->status, ['processed', 'locked'])) {
            return back()->with(
                'error',
                'Processed or locked Payroll Period cannot be run again.'
            );
        }

        $validated = $request->validate([
            'employee_ids' => ['required', 'array', 'min:1'],
            'employee_ids.*' => ['required', 'integer', 'exists:users,id'],
        ]);

        $employeeIds = collect($validated['employee_ids'])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $employees = User::query()
            ->whereIn('id', $employeeIds)
            ->get()
            ->filter(fn ($employee) => $employee->hasRole('employee'))
            ->values();

        if ($employees->isEmpty()) {
            return back()
                ->withInput()
                ->with('error', 'No valid employees were selected.');
        }

        $periodEnd = Carbon::parse($payrollPeriod->period_end)->toDateString();

        $employeeSalaries = EmployeeSalary::query()
            ->with(['employee', 'salaryStructure'])
            ->whereIn('employee_id', $employees->pluck('id'))
            ->where('status', 'active')
            ->orderBy('employee_id')
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->get();

        if ($employeeSalaries->isEmpty()) {
            return back()
                ->withInput()
                ->with('error', 'No active salary records found for the selected employees.');
        }

        $createdCount = 0;
        $skippedCount = 0;
        $failedMessages = [];

        DB::transaction(function () use (
            $employeeSalaries,
            $payrollPeriod,
            $periodEnd,
            $user,
            &$createdCount,
            &$skippedCount,
            &$failedMessages
        ) {
            $salaryByEmployee = $employeeSalaries->groupBy('employee_id');

            foreach ($salaryByEmployee as $employeeId => $salaryRecords) {
                $alreadyExists = PayrollRun::query()
                    ->where('payroll_period_id', $payrollPeriod->id)
                    ->where('employee_id', $employeeId)
                    ->exists();

                if ($alreadyExists) {
                    $skippedCount++;
                    continue;
                }

                // Prefer active salary effective on or before period end; fallback to latest active
                $activeSalary = $salaryRecords
                    ->first(function ($salary) use ($periodEnd) {
                        return $salary->effective_from
                            && Carbon::parse($salary->effective_from)->toDateString() <= $periodEnd;
                    }) ?? $salaryRecords->first();

                if (!$activeSalary || (float) $activeSalary->ctc_monthly <= 0) {
                    continue;
                }

                $calculated = $this->payrollCalculationService->calculatePayrollRun(
                    $activeSalary,
                    $payrollPeriod
                );

                if (!$calculated['ctc_reconciled']) {
                    $empName = $activeSalary->employee?->name ?? "Employee #{$employeeId}";
                    $failedMessages[] = "{$empName}: " . implode(' ', $calculated['reconciliation_errors']);
                    continue;
                }

                if ($calculated['gross_earnings'] <= 0 && empty($calculated['component_rows'])) {
                    continue;
                }

                $attendance = $calculated['attendance'];

                $payrollRun = PayrollRun::create([
                    'payroll_period_id' => $payrollPeriod->id,
                    'employee_id' => $employeeId,
                    'employee_salary_id' => $activeSalary->id,
                    'working_days' => $attendance['working_days'],
                    'present_days' => $attendance['present_days'],
                    'paid_leave_days' => $attendance['paid_leave_days'],
                    'unpaid_leave_days' => $attendance['unpaid_leave_days'],
                    'weekly_off_days' => $attendance['weekly_off_days'],
                    'holiday_days' => $attendance['holiday_days'],
                    'paid_days' => $attendance['paid_days'],
                    'lop_days' => $attendance['lop_days'],
                    'ctc_monthly' => $calculated['ctc_monthly'],
                    'gross_earnings' => $calculated['gross_earnings'],
                    'employer_epf' => $calculated['employer_epf'],
                    'employer_esi' => $calculated['employer_esi'],
                    'employer_contributions_total' => $calculated['employer_contributions_total'],
                    'total_deductions' => $calculated['total_deductions'],
                    'net_salary' => $calculated['net_salary'],
                    'payable_salary' => $calculated['payable_salary'],
                    'ctc_reconciled' => $calculated['ctc_reconciled'],
                    'status' => 'draft',
                    'remarks' => 'Automatically generated from Monthly CTC, statutory rules, and attendance.',
                    'calculation_snapshot' => $calculated['calculation_snapshot'],
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                ]);

                foreach ($calculated['component_rows'] as $componentRow) {
                    PayrollRunComponent::create([
                        'payroll_run_id' => $payrollRun->id,
                        'component_id' => $componentRow['component_id'],
                        'component_type' => $componentRow['component_type'],
                        'monthly_amount' => $componentRow['monthly_amount'] ?? $componentRow['amount'],
                        'amount' => $componentRow['amount'],
                        'formula_remark' => $componentRow['formula_remark'],
                        'created_by' => $user->id,
                        'updated_by' => $user->id,
                    ]);
                }

                if (Schema::hasTable('payroll_audit_logs')) {
                    PayrollAuditLog::create([
                        'entity_type' => 'payroll_run',
                        'entity_id' => $payrollRun->id,
                        'action' => 'generated',
                        'new_values' => [
                            'ctc_monthly' => $calculated['ctc_monthly'],
                            'gross_earnings' => $calculated['gross_earnings'],
                            'employer_contributions_total' => $calculated['employer_contributions_total'],
                            'total_deductions' => $calculated['total_deductions'],
                            'net_salary' => $calculated['net_salary'],
                        ],
                        'performed_by' => $user->id,
                        'created_at' => now(),
                    ]);
                }

                $createdCount++;
            }

            if ($createdCount > 0 && $payrollPeriod->status === 'draft') {
                $payrollPeriod->update([
                    'status' => 'processing',
                    'processed_by' => $user->id,
                    'processed_at' => now(),
                    'updated_by' => $user->id,
                ]);
            }
        });

        if ($createdCount === 0 && !empty($failedMessages)) {
            return back()
                ->withInput()
                ->with('error', 'Payroll failed CTC reconciliation: ' . implode(' | ', $failedMessages));
        }

        if ($createdCount === 0) {
            return back()
                ->withInput()
                ->with('error', 'No new payroll records were created. Please check active Employee Salary records or existing payroll runs.');
        }

        $message = 'Payroll created successfully for ' . $createdCount . ' employee(s).';
        if ($skippedCount > 0) {
            $message .= ' ' . $skippedCount . ' employee(s) were skipped because payroll already exists for this period.';
        }
        if (!empty($failedMessages)) {
            $message .= ' Warnings: ' . implode(' | ', $failedMessages);
        }

        return redirect()
            ->route('payroll-periods.run-payroll.create', $payrollPeriod)
            ->with('success', $message);
    }
}
