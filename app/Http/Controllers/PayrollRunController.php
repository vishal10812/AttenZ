<?php

namespace App\Http\Controllers;

use App\Exports\PayrollRegisterExport;
use App\Models\EmployeeSalary;
use App\Models\PayrollAuditLog;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\SalaryComponentsList;
use App\Models\User;
use App\Services\PayrollCalculationService;
use App\Services\PayrollTenantSchemaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;

class PayrollRunController extends Controller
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

        $query = $this->buildFilteredQuery($request)
            ->with(['payrollPeriod', 'employee', 'components.component', 'payments']);

        $summaryQuery = $this->buildFilteredQuery($request);
        $summary = [
            'total_runs' => (clone $summaryQuery)->count(),
            'total_ctc' => (float) (clone $summaryQuery)->sum('ctc_monthly'),
            'total_gross' => (float) (clone $summaryQuery)->sum('gross_earnings'),
            'total_employer_cost' => (float) (clone $summaryQuery)->sum('employer_contributions_total'),
            'total_deductions' => (float) (clone $summaryQuery)->sum('total_deductions'),
            'total_net_payable' => (float) (clone $summaryQuery)->sum('net_salary'),
            'total_lop_days' => (float) (clone $summaryQuery)->sum('lop_days'),
            'draft_count' => (clone $summaryQuery)->where('status', 'draft')->count(),
            'approved_count' => (clone $summaryQuery)->where('status', 'approved')->count(),
            'paid_count' => (clone $summaryQuery)->where('status', 'paid')->count(),
        ];

        $payrollRuns = $query
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $auditLogsByRun = Schema::hasTable('payroll_audit_logs')
            ? PayrollAuditLog::with('performer')
                ->where('entity_type', 'payroll_run')
                ->whereIn('entity_id', $payrollRuns->pluck('id'))
                ->orderByDesc('id')
                ->get()
                ->groupBy('entity_id')
            : collect();

        $payrollPeriods = PayrollPeriod::query()
            ->orderByDesc('payroll_year')
            ->orderByDesc('payroll_month')
            ->get();

        $employees = User::query()->orderBy('name')->get();

        return view(
            'payroll_runs.index',
            compact('payrollRuns', 'payrollPeriods', 'employees', 'summary', 'auditLogsByRun')
        );
    }

    public function export(Request $request)
    {
        $this->schemaService->ensureUpgraded();
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        $runs = $this->buildFilteredQuery($request)
            ->with(['payrollPeriod', 'employee', 'payments'])
            ->orderByDesc('id')
            ->get();

        $fileName = 'Payroll_Register_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new PayrollRegisterExport($runs), $fileName);
    }

    public function create()
    {
        $this->schemaService->ensureUpgraded();
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        $payrollPeriods = PayrollPeriod::query()
            ->where('status', '!=', 'locked')
            ->orderByDesc('payroll_year')
            ->orderByDesc('payroll_month')
            ->get();

        $employees = User::query()->orderBy('name')->get();

        $components = SalaryComponentsList::query()
            ->where('active', 1)
            ->orderBy('display_order')
            ->orderBy('component_name')
            ->get();

        return view(
            'payroll_runs.create',
            compact('payrollPeriods', 'employees', 'components')
        );
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        $validated = $this->validatePayrollRun($request);

        $payrollPeriod = PayrollPeriod::findOrFail($validated['payroll_period_id']);

        if ($payrollPeriod->status === 'locked') {
            return back()
                ->withInput()
                ->with('error', 'Locked Payroll Period cannot be modified.');
        }

        $exists = PayrollRun::where('payroll_period_id', $validated['payroll_period_id'])
            ->where('employee_id', $validated['employee_id'])
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'employee_id' => 'Payroll Run already exists for this employee in the selected Payroll Period.',
                ]);
        }

        $employeeSalary = $this->resolveEmployeeSalary(
            (int) $validated['employee_id'],
            $validated['gross_earnings'] ?? null
        );

        if (!$employeeSalary) {
            return back()
                ->withInput()
                ->withErrors(['employee_id' => 'No active Employee Salary configured for this employee.']);
        }

        $attendanceOverride = $this->extractAttendanceOverride($validated);
        $submittedComponents = $validated['components'] ?? null;

        $calculated = $this->payrollCalculationService->calculatePayrollRun(
            $employeeSalary,
            $payrollPeriod,
            $attendanceOverride,
            !empty($submittedComponents) ? $submittedComponents : null
        );

        if (!$calculated['ctc_reconciled']) {
            return back()
                ->withInput()
                ->withErrors(['gross_earnings' => implode(' ', $calculated['reconciliation_errors']) ?: 'CTC reconciliation failed.']);
        }

        DB::transaction(function () use ($validated, $calculated, $employeeSalary, $user) {
            $attendance = $calculated['attendance'];

            $payrollRun = PayrollRun::create([
                'payroll_period_id' => $validated['payroll_period_id'],
                'employee_id' => $validated['employee_id'],
                'employee_salary_id' => $employeeSalary->id,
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
                'status' => $validated['status'],
                'remarks' => $validated['remarks'] ?? null,
                'calculation_snapshot' => $calculated['calculation_snapshot'],
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            $this->syncComponentsAndPayments($payrollRun, $calculated['component_rows'], $validated['payments'] ?? [], $user->id);

            $this->logAudit($payrollRun->id, 'created', null, [
                'status' => $payrollRun->status,
                'gross_earnings' => $payrollRun->gross_earnings,
                'total_deductions' => $payrollRun->total_deductions,
                'net_salary' => $payrollRun->net_salary,
            ], null, $user->id);
        });

        return redirect()
            ->route('payroll-runs.index')
            ->with('success', 'Payroll Run created successfully.');
    }

    public function edit(PayrollRun $payrollRun)
    {
        $this->schemaService->ensureUpgraded();
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        $payrollRun->load(['payrollPeriod', 'employee', 'components.component', 'payments']);

        $payrollRunComponents = $payrollRun->components()
            ->with('component')
            ->orderBy('id')
            ->get();

        $payrollPayments = $payrollRun->payments()->orderBy('id')->get();

        $payrollPeriods = PayrollPeriod::query()
            ->where('status', '!=', 'locked')
            ->orderByDesc('payroll_year')
            ->orderByDesc('payroll_month')
            ->get();

        $employees = User::query()->orderBy('name')->get();

        $components = SalaryComponentsList::query()
            ->where('active', 1)
            ->orderBy('display_order')
            ->orderBy('component_name')
            ->get();

        return view(
            'payroll_runs.edit',
            compact('payrollRun', 'payrollPeriods', 'employees', 'components', 'payrollRunComponents', 'payrollPayments')
        );
    }

    public function update(Request $request, PayrollRun $payrollRun)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        if ($payrollRun->status === 'paid') {
            return back()->with('error', 'Paid Payroll Run cannot be modified.');
        }

        $validated = $this->validatePayrollRun($request);

        $payrollPeriod = PayrollPeriod::findOrFail($validated['payroll_period_id']);

        if ($payrollPeriod->status === 'locked') {
            return back()
                ->withInput()
                ->with('error', 'Locked Payroll Period cannot be modified.');
        }

        if ($payrollRun->status === 'approved') {
            if ($validated['status'] !== 'paid') {
                return back()
                    ->withInput()
                    ->with('error', 'Approved Payroll Run cannot be modified directly. Reverse it to Draft first or mark it Paid.');
            }

            DB::transaction(function () use ($payrollRun, $validated, $user) {
                $oldStatus = $payrollRun->status;
                $payrollRun->update([
                    'status' => 'paid',
                    'remarks' => $validated['remarks'] ?? $payrollRun->remarks,
                    'updated_by' => $user->id,
                ]);

                $payrollRun->payments()->delete();
                $this->savePayments($payrollRun, $validated['payments'] ?? [], $user->id);

                $this->logAudit($payrollRun->id, 'marked_paid', ['status' => $oldStatus], ['status' => 'paid'], null, $user->id);
            });

            return redirect()
                ->route('payroll-runs.index')
                ->with('success', 'Payroll Run marked as Paid.');
        }

        $exists = PayrollRun::where('payroll_period_id', $validated['payroll_period_id'])
            ->where('employee_id', $validated['employee_id'])
            ->where('id', '!=', $payrollRun->id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'employee_id' => 'Payroll Run already exists for this employee in the selected Payroll Period.',
                ]);
        }

        $employeeSalary = $payrollRun->employeeSalary
            ?: $this->resolveEmployeeSalary((int) $validated['employee_id'], $validated['gross_earnings'] ?? null);

        if (!$employeeSalary) {
            return back()
                ->withInput()
                ->withErrors(['employee_id' => 'No active Employee Salary configured for this employee.']);
        }

        $attendanceOverride = $this->extractAttendanceOverride($validated);
        $submittedComponents = $validated['components'] ?? null;

        $calculated = $this->payrollCalculationService->calculatePayrollRun(
            $employeeSalary,
            $payrollPeriod,
            $attendanceOverride,
            !empty($submittedComponents) ? $submittedComponents : null,
            $payrollRun->id
        );

        if (!$calculated['ctc_reconciled']) {
            return back()
                ->withInput()
                ->withErrors(['gross_earnings' => implode(' ', $calculated['reconciliation_errors']) ?: 'CTC reconciliation failed.']);
        }

        $oldValues = $payrollRun->only(['status', 'gross_earnings', 'total_deductions', 'net_salary']);

        DB::transaction(function () use ($payrollRun, $validated, $calculated, $employeeSalary, $oldValues, $user) {
            $attendance = $calculated['attendance'];

            $payrollRun->update([
                'payroll_period_id' => $validated['payroll_period_id'],
                'employee_id' => $validated['employee_id'],
                'employee_salary_id' => $employeeSalary->id,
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
                'status' => $validated['status'],
                'remarks' => $validated['remarks'] ?? null,
                'calculation_snapshot' => $calculated['calculation_snapshot'],
                'updated_by' => $user->id,
            ]);

            $payrollRun->components()->delete();
            $payrollRun->payments()->delete();

            $this->syncComponentsAndPayments($payrollRun, $calculated['component_rows'], $validated['payments'] ?? [], $user->id);

            $this->logAudit($payrollRun->id, 'updated', $oldValues, [
                'status' => $payrollRun->status,
                'gross_earnings' => $payrollRun->gross_earnings,
                'total_deductions' => $payrollRun->total_deductions,
                'net_salary' => $payrollRun->net_salary,
            ], null, $user->id);
        });

        return redirect()
            ->route('payroll-runs.index')
            ->with('success', 'Payroll Run updated successfully.');
    }

    public function approve(PayrollRun $payrollRun)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        if ($payrollRun->status !== 'draft') {
            return back()->with('error', 'Only Draft Payroll Runs can be approved.');
        }

        if ($payrollRun->payrollPeriod?->status === 'locked') {
            return back()->with('error', 'Locked Payroll Period cannot be modified.');
        }

        if (!$payrollRun->ctc_reconciled) {
            return back()->with('error', 'Cannot approve a Payroll Run with CTC reconciliation mismatch.');
        }

        DB::transaction(function () use ($payrollRun, $user) {
            $payrollRun->update([
                'status' => 'approved',
                'updated_by' => $user->id,
            ]);

            $this->logAudit($payrollRun->id, 'approved', ['status' => 'draft'], ['status' => 'approved'], null, $user->id);
        });

        return back()->with('success', 'Payroll Run approved successfully.');
    }

    public function recalculate(PayrollRun $payrollRun)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        if ($payrollRun->status !== 'draft') {
            return back()->with('error', 'Only Draft Payroll Runs can be recalculated.');
        }

        $payrollPeriod = $payrollRun->payrollPeriod;
        if (!$payrollPeriod || $payrollPeriod->status === 'locked') {
            return back()->with('error', 'Locked or missing Payroll Period cannot be recalculated.');
        }

        $employeeSalary = $payrollRun->employeeSalary
            ?: $this->resolveEmployeeSalary((int) $payrollRun->employee_id, $payrollRun->gross_earnings);

        if (!$employeeSalary) {
            return back()->with('error', 'No active Employee Salary found for recalculation.');
        }

        $calculated = $this->payrollCalculationService->calculatePayrollRun(
            $employeeSalary,
            $payrollPeriod,
            null,
            null,
            $payrollRun->id
        );

        if (!$calculated['ctc_reconciled']) {
            return back()->with('error', 'Recalculation failed CTC reconciliation: ' . implode(' ', $calculated['reconciliation_errors']));
        }

        $oldValues = $payrollRun->only(['gross_earnings', 'total_deductions', 'net_salary', 'paid_days', 'lop_days']);

        DB::transaction(function () use ($payrollRun, $calculated, $employeeSalary, $oldValues, $user) {
            $attendance = $calculated['attendance'];

            $payrollRun->update([
                'employee_salary_id' => $employeeSalary->id,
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
                'calculation_snapshot' => $calculated['calculation_snapshot'],
                'updated_by' => $user->id,
            ]);

            $payrollRun->components()->delete();
            $this->syncComponentsAndPayments($payrollRun, $calculated['component_rows'], [], $user->id);

            $this->logAudit($payrollRun->id, 'recalculated', $oldValues, [
                'gross_earnings' => $payrollRun->gross_earnings,
                'total_deductions' => $payrollRun->total_deductions,
                'net_salary' => $payrollRun->net_salary,
                'paid_days' => $payrollRun->paid_days,
                'lop_days' => $payrollRun->lop_days,
            ], null, $user->id);
        });

        return back()->with('success', 'Payroll Run recalculated from latest CTC, statutory rules, and attendance.');
    }

    public function bulkApprove(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        $validated = $request->validate([
            'run_ids' => ['required', 'array', 'min:1'],
            'run_ids.*' => ['integer', 'exists:payroll_runs,id'],
        ]);

        $approvedCount = 0;

        DB::transaction(function () use ($validated, $user, &$approvedCount) {
            $runs = PayrollRun::with('payrollPeriod')
                ->whereIn('id', $validated['run_ids'])
                ->where('status', 'draft')
                ->where('ctc_reconciled', true)
                ->get();

            foreach ($runs as $run) {
                if ($run->payrollPeriod?->status === 'locked') {
                    continue;
                }

                $run->update([
                    'status' => 'approved',
                    'updated_by' => $user->id,
                ]);

                $this->logAudit($run->id, 'approved', ['status' => 'draft'], ['status' => 'approved'], 'Bulk approval', $user->id);
                $approvedCount++;
            }
        });

        if ($approvedCount === 0) {
            return back()->with('error', 'No eligible Draft Payroll Runs were selected for approval.');
        }

        return back()->with('success', "{$approvedCount} Payroll Run(s) approved successfully.");
    }

    public function bulkMarkPaid(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        $validated = $request->validate([
            'run_ids' => ['required', 'array', 'min:1'],
            'run_ids.*' => ['integer', 'exists:payroll_runs,id'],
            'payment_date' => ['required', 'date'],
            'payment_mode' => ['required', 'in:bank_transfer,upi,cash,cheque'],
            'utr_number' => ['nullable', 'string', 'max:100'],
        ]);

        $paidCount = 0;

        DB::transaction(function () use ($validated, $user, &$paidCount) {
            $runs = PayrollRun::with('payrollPeriod')
                ->whereIn('id', $validated['run_ids'])
                ->where('status', 'approved')
                ->get();

            foreach ($runs as $run) {
                if ($run->payrollPeriod?->status === 'locked') {
                    continue;
                }

                $run->update([
                    'status' => 'paid',
                    'updated_by' => $user->id,
                ]);

                $run->payments()->create([
                    'payment_date' => $validated['payment_date'],
                    'payment_mode' => $validated['payment_mode'],
                    'utr_number' => $validated['utr_number'] ?? null,
                    'amount_paid' => $run->payable_salary,
                    'payment_status' => 'processed',
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                ]);

                $this->logAudit($run->id, 'marked_paid', ['status' => 'approved'], [
                    'status' => 'paid',
                    'payment_date' => $validated['payment_date'],
                    'payment_mode' => $validated['payment_mode'],
                    'utr_number' => $validated['utr_number'] ?? null,
                ], 'Bulk payment disbursement', $user->id);

                $paidCount++;
            }
        });

        if ($paidCount === 0) {
            return back()->with('error', 'No eligible Approved Payroll Runs were selected to mark as Paid.');
        }

        return back()->with('success', "{$paidCount} Payroll Run(s) marked as Paid.");
    }

    /**
     * Authorized reversal of an approved payroll run back to draft.
     */
    public function reverse(Request $request, PayrollRun $payrollRun)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        if ($payrollRun->status === 'paid') {
            return back()->with('error', 'Paid Payroll Run cannot be reversed.');
        }

        if ($payrollRun->payrollPeriod?->status === 'locked') {
            return back()->with('error', 'Locked Payroll Period cannot be reversed.');
        }

        if ($payrollRun->status !== 'approved') {
            return back()->with('error', 'Only approved Payroll Runs can be reversed to draft.');
        }

        $reason = trim((string) $request->input('reason', 'Reversed for correction'));

        DB::transaction(function () use ($payrollRun, $reason, $user) {
            $payrollRun->update([
                'status' => 'draft',
                'remarks' => trim(($payrollRun->remarks ? $payrollRun->remarks . "\n" : '') . "Reversed by {$user->name}: {$reason}"),
                'updated_by' => $user->id,
            ]);

            $this->logAudit($payrollRun->id, 'reversed_to_draft', ['status' => 'approved'], ['status' => 'draft'], $reason, $user->id);
        });

        return redirect()
            ->route('payroll-runs.edit', $payrollRun)
            ->with('success', 'Payroll Run reversed to Draft for editing.');
    }

    public function destroy(PayrollRun $payrollRun)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        if (in_array($payrollRun->status, ['approved', 'paid'], true)) {
            return redirect()
                ->route('payroll-runs.index')
                ->with('error', 'Approved or Paid Payroll Run cannot be deleted. Reverse approved runs to Draft first.');
        }

        DB::transaction(function () use ($payrollRun, $user) {
            $this->logAudit($payrollRun->id, 'deleted', $payrollRun->only(['payroll_period_id', 'employee_id', 'status', 'net_salary']), null, null, $user->id);

            $payrollRun->components()->delete();
            $payrollRun->payments()->delete();
            $payrollRun->delete();
        });

        return redirect()
            ->route('payroll-runs.index')
            ->with('success', 'Payroll Run deleted successfully.');
    }

    private function buildFilteredQuery(Request $request)
    {
        $query = PayrollRun::query();

        if ($request->filled('payroll_period_id')) {
            $query->where('payroll_period_id', $request->input('payroll_period_id'));
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->input('employee_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return $query;
    }

    private function validatePayrollRun(Request $request): array
    {
        return $request->validate([
            'payroll_period_id' => ['required', 'exists:payroll_periods,id'],
            'employee_id' => ['required', 'exists:users,id'],
            'working_days' => ['nullable', 'numeric', 'min:0'],
            'present_days' => ['nullable', 'numeric', 'min:0'],
            'paid_leave_days' => ['nullable', 'numeric', 'min:0'],
            'unpaid_leave_days' => ['nullable', 'numeric', 'min:0'],
            'weekly_off_days' => ['nullable', 'numeric', 'min:0'],
            'holiday_days' => ['nullable', 'numeric', 'min:0'],
            'paid_days' => ['nullable', 'numeric', 'min:0'],
            'lop_days' => ['nullable', 'numeric', 'min:0'],
            'gross_earnings' => ['nullable', 'numeric', 'min:0'],
            'total_deductions' => ['nullable', 'numeric', 'min:0'],
            'net_salary' => ['nullable', 'numeric', 'min:0'],
            'payable_salary' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,approved,paid'],
            'remarks' => ['nullable', 'string'],
            'components' => ['nullable', 'array'],
            'components.*.component_id' => ['required', 'integer', 'exists:salary_components_list,id'],
            'components.*.amount' => ['nullable', 'numeric', 'min:0'],
            'components.*.formula_remark' => ['nullable', 'string', 'max:255'],
            'payments' => ['nullable', 'array'],
            'payments.*.payment_date' => ['nullable', 'date'],
            'payments.*.payment_mode' => ['nullable', 'in:bank_transfer,upi,cash,cheque'],
            'payments.*.utr_number' => ['nullable', 'string', 'max:100'],
            'payments.*.amount_paid' => ['nullable', 'numeric', 'min:0'],
            'payments.*.payment_status' => ['nullable', 'in:pending,processed,failed'],
        ]);
    }

    private function resolveEmployeeSalary(int $employeeId, $fallbackGross = null): ?EmployeeSalary
    {
        $salary = EmployeeSalary::query()
            ->where('employee_id', $employeeId)
            ->where('status', 'active')
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->first();

        if ($salary) {
            return $salary;
        }

        if ($fallbackGross !== null && (float) $fallbackGross > 0) {
            $gross = (float) $fallbackGross;
            return new EmployeeSalary([
                'employee_id' => $employeeId,
                'ctc_monthly' => $gross,
                'ctc_annual' => $gross * 12,
                'gross_salary' => $gross,
                'pf_applicable' => false,
                'esi_applicable' => false,
                'pt_applicable' => false,
                'tds_applicable' => false,
            ]);
        }

        return null;
    }

    private function extractAttendanceOverride(array $validated): ?array
    {
        $keys = ['working_days', 'present_days', 'paid_days', 'lop_days', 'paid_leave_days', 'unpaid_leave_days', 'weekly_off_days', 'holiday_days'];
        foreach ($keys as $key) {
            if (array_key_exists($key, $validated) && $validated[$key] !== null) {
                return array_intersect_key($validated, array_flip($keys));
            }
        }
        return null;
    }

    private function syncComponentsAndPayments(PayrollRun $payrollRun, array $componentRows, array $payments, int $userId): void
    {
        foreach ($componentRows as $componentRow) {
            $payrollRun->components()->create([
                'component_id' => $componentRow['component_id'],
                'component_type' => $componentRow['component_type'] ?? 'earning',
                'monthly_amount' => $componentRow['monthly_amount'] ?? $componentRow['amount'],
                'amount' => $componentRow['amount'],
                'formula_remark' => $componentRow['formula_remark'],
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
        }

        $this->savePayments($payrollRun, $payments, $userId);
    }

    private function savePayments(PayrollRun $payrollRun, array $payments, int $userId): void
    {
        foreach ($payments as $payment) {
            if (empty($payment['payment_date']) && empty($payment['amount_paid']) && empty($payment['utr_number'])) {
                continue;
            }

            $payrollRun->payments()->create([
                'payment_date' => $payment['payment_date'] ?? null,
                'payment_mode' => $payment['payment_mode'] ?? 'bank_transfer',
                'utr_number' => $payment['utr_number'] ?? null,
                'amount_paid' => $payment['amount_paid'] ?? null,
                'payment_status' => $payment['payment_status'] ?? 'pending',
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
        }
    }

    private function logAudit(
        int $entityId,
        string $action,
        ?array $oldValues,
        ?array $newValues,
        ?string $remarks,
        int $userId
    ): void {
        if (!Schema::hasTable('payroll_audit_logs')) {
            return;
        }

        PayrollAuditLog::create([
            'entity_type' => 'payroll_run',
            'entity_id' => $entityId,
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'remarks' => $remarks,
            'performed_by' => $userId,
            'created_at' => now(),
        ]);
    }
}
