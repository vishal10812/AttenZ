<?php

namespace App\Http\Controllers;

use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunComponent;
use App\Models\PayrollPayment;
use App\Models\EmployeeSalary;
use App\Models\User;
use App\Models\SalaryComponentsList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PayrollRunController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Index
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        $query = PayrollRun::with([
            'payrollPeriod',
            'employee',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Payroll Period Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('payroll_period_id')) {
            $query->where(
                'payroll_period_id',
                $request->input('payroll_period_id')
            );
        }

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
        | Status Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->input('status')
            );
        }

        $payrollRuns = $query
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $payrollPeriods = PayrollPeriod::query()
            ->orderByDesc('payroll_year')
            ->orderByDesc('payroll_month')
            ->get();

        $employees = User::query()
            ->orderBy('name')
            ->get();

        return view(
            'payroll_runs.index',
            compact(
                'payrollRuns',
                'payrollPeriods',
                'employees'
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

        $payrollPeriods = PayrollPeriod::query()
            ->where('status', '!=', 'locked')
            ->orderByDesc('payroll_year')
            ->orderByDesc('payroll_month')
            ->get();

        $employees = User::query()
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Active Salary Components
        |--------------------------------------------------------------------------
        */

        $components = SalaryComponentsList::query()
            ->where('active', 1)
            ->orderBy('component_name')
            ->get();

        return view(
            'payroll_runs.create',
            compact(
                'payrollPeriods',
                'employees',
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

        $validated = $request->validate([
            'payroll_period_id' => [
                'required',
                'exists:payroll_periods,id',
            ],

            'employee_id' => [
                'required',
                'exists:users,id',
            ],

            'working_days' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'present_days' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'paid_days' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'lop_days' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'gross_earnings' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'total_deductions' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'net_salary' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'payable_salary' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'status' => [
                'required',
                'in:draft,approved,paid',
            ],

            'remarks' => [
                'nullable',
                'string',
            ],

            /*
            |--------------------------------------------------------------------------
            | Payroll Run Components
            |--------------------------------------------------------------------------
            */

            'components' => [
                'nullable',
                'array',
            ],

            'components.*.component_id' => [
                'required',
                'integer',
                'exists:salary_components_list,id',
            ],

            'components.*.amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'components.*.formula_remark' => [
                'nullable',
                'string',
                'max:255',
            ],

            /*
            |--------------------------------------------------------------------------
            | Payroll Payments
            |--------------------------------------------------------------------------
            */

            'payments' => [
                'nullable',
                'array',
            ],

            'payments.*.payment_date' => [
                'nullable',
                'date',
            ],

            'payments.*.payment_mode' => [
                'nullable',
                'in:bank_transfer,upi,cash,cheque',
            ],

            'payments.*.utr_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'payments.*.amount_paid' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'payments.*.payment_status' => [
                'nullable',
                'in:pending,processed,failed',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Check Payroll Period
        |--------------------------------------------------------------------------
        */

        $payrollPeriod = PayrollPeriod::findOrFail(
            $validated['payroll_period_id']
        );

        if ($payrollPeriod->status === 'locked') {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Locked Payroll Period cannot be modified.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Duplicate Check
        |--------------------------------------------------------------------------
        */

        $exists = PayrollRun::where(
            'payroll_period_id',
            $validated['payroll_period_id']
        )
            ->where(
                'employee_id',
                $validated['employee_id']
            )
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'employee_id' =>
                    'Payroll Run already exists for this employee in the selected Payroll Period.',
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Salary
        |--------------------------------------------------------------------------
        */

        $grossEarnings = (float) (
            $validated['gross_earnings'] ?? 0
        );

        $totalDeductions = (float) (
            $validated['total_deductions'] ?? 0
        );

        $netSalary = (float) (
            $validated['net_salary']
            ?? ($grossEarnings - $totalDeductions)
        );

        $payableSalary = (float) (
            $validated['payable_salary']
            ?? $netSalary
        );


        /*
        |--------------------------------------------------------------------------
        | Create Payroll Run
        |--------------------------------------------------------------------------
        */

        $payrollRun = PayrollRun::create([
            'payroll_period_id' =>
            $validated['payroll_period_id'],

            'employee_id' =>
            $validated['employee_id'],

            'working_days' =>
            $validated['working_days'] ?? 0,

            'present_days' =>
            $validated['present_days'] ?? 0,

            'paid_days' =>
            $validated['paid_days'] ?? 0,

            'lop_days' =>
            $validated['lop_days'] ?? 0,

            'gross_earnings' =>
            $grossEarnings,

            'total_deductions' =>
            $totalDeductions,

            'net_salary' =>
            round($netSalary, 2),

            'payable_salary' =>
            round($payableSalary, 2),

            'status' =>
            $validated['status'],

            'remarks' =>
            $validated['remarks'] ?? null,

            'created_by' =>
            $user->id,

            'updated_by' =>
            $user->id,
        ]);


        /*
        |--------------------------------------------------------------------------
        | Save Payroll Run Components
        |--------------------------------------------------------------------------
        */

        if (!empty($validated['components'])) {

            foreach ($validated['components'] as $component) {

                $payrollRun->components()->create([

                    'component_id' =>
                    $component['component_id'],

                    'amount' =>
                    $component['amount'] ?? 0,

                    'formula_remark' =>
                    $component['formula_remark'] ?? null,

                    'created_by' =>
                    $user->id,

                    'updated_by' =>
                    $user->id,
                ]);
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Save Payroll Payments
        |--------------------------------------------------------------------------
        */

        if (!empty($validated['payments'])) {

            foreach ($validated['payments'] as $payment) {

                $payrollRun->payments()->create([

                    'payment_date' =>
                    $payment['payment_date'] ?? null,

                    'payment_mode' =>
                    $payment['payment_mode']
                        ?? 'bank_transfer',

                    'utr_number' =>
                    $payment['utr_number'] ?? null,

                    'amount_paid' =>
                    $payment['amount_paid'] ?? null,

                    'payment_status' =>
                    $payment['payment_status']
                        ?? 'pending',

                    'created_by' =>
                    $user->id,

                    'updated_by' =>
                    $user->id,
                ]);
            }
        }


        return redirect()
            ->route('payroll-runs.index')
            ->with(
                'success',
                'Payroll Run created successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */

    public function edit(PayrollRun $payrollRun)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        $payrollRun->load([
            'payrollPeriod',
            'employee',
            'components.component',
            'payments',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Load Existing Components
        |--------------------------------------------------------------------------
        */

        $payrollRunComponents = $payrollRun->components()
            ->with('component')
            ->orderBy('id')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Load Existing Payments
        |--------------------------------------------------------------------------
        */

        $payrollPayments = $payrollRun->payments()
            ->orderBy('id')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Payroll Periods
        |--------------------------------------------------------------------------
        */

        $payrollPeriods = PayrollPeriod::query()
            ->where('status', '!=', 'locked')
            ->orderByDesc('payroll_year')
            ->orderByDesc('payroll_month')
            ->get();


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
        | Active Salary Components
        |--------------------------------------------------------------------------
        */

        $components = SalaryComponentsList::query()
            ->where('active', 1)
            ->orderBy('component_name')
            ->get();


        return view(
            'payroll_runs.edit',
            compact(
                'payrollRun',
                'payrollPeriods',
                'employees',
                'components',
                'payrollRunComponents',
                'payrollPayments'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */

    public function update( Request $request,  PayrollRun $payrollRun)
     {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        if ($payrollRun->status === 'paid') {
            return back()
                ->with(
                    'error',
                    'Paid Payroll Run cannot be modified.'
                );
        }


        $validated = $request->validate([
            'payroll_period_id' => [
                'required',
                'exists:payroll_periods,id',
            ],

            'employee_id' => [
                'required',
                'exists:users,id',
            ],

            'working_days' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'present_days' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'paid_days' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'lop_days' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'gross_earnings' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'total_deductions' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'net_salary' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'payable_salary' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'status' => [
                'required',
                'in:draft,approved,paid',
            ],

            'remarks' => [
                'nullable',
                'string',
            ],

            /*
            |--------------------------------------------------------------------------
            | Payroll Run Components
            |--------------------------------------------------------------------------
            */

            'components' => [
                'nullable',
                'array',
            ],

            'components.*.component_id' => [
                'required',
                'integer',
                'exists:salary_components_list,id',
            ],

            'components.*.amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'components.*.formula_remark' => [
                'nullable',
                'string',
                'max:255',
            ],

            /*
            |--------------------------------------------------------------------------
            | Payroll Payments
            |--------------------------------------------------------------------------
            */

            'payments' => [
                'nullable',
                'array',
            ],

            'payments.*.payment_date' => [
                'nullable',
                'date',
            ],

            'payments.*.payment_mode' => [
                'nullable',
                'in:bank_transfer,upi,cash,cheque',
            ],

            'payments.*.utr_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'payments.*.amount_paid' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'payments.*.payment_status' => [
                'nullable',
                'in:pending,processed,failed',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Check Payroll Period
        |--------------------------------------------------------------------------
        */

        $payrollPeriod = PayrollPeriod::findOrFail(
            $validated['payroll_period_id']
        );

        if ($payrollPeriod->status === 'locked') {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Locked Payroll Period cannot be modified.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Duplicate Check
        |--------------------------------------------------------------------------
        */

        $exists = PayrollRun::where(
            'payroll_period_id',
            $validated['payroll_period_id']
        )
            ->where(
                'employee_id',
                $validated['employee_id']
            )
            ->where(
                'id',
                '!=',
                $payrollRun->id
            )
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'employee_id' =>
                    'Payroll Run already exists for this employee in the selected Payroll Period.',
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Salary
        |--------------------------------------------------------------------------
        */

        $grossEarnings = (float) (
            $validated['gross_earnings'] ?? 0
        );

        $totalDeductions = (float) (
            $validated['total_deductions'] ?? 0
        );

        $netSalary = (float) (
            $validated['net_salary']
            ?? ($grossEarnings - $totalDeductions)
        );

        $payableSalary = (float) (
            $validated['payable_salary']
            ?? $netSalary
        );


        /*
        |--------------------------------------------------------------------------
        | Update Payroll Run
        |--------------------------------------------------------------------------
        */

        $payrollRun->update([

            'payroll_period_id' =>
            $validated['payroll_period_id'],

            'employee_id' =>
            $validated['employee_id'],

            'working_days' =>
            $validated['working_days'] ?? 0,

            'present_days' =>
            $validated['present_days'] ?? 0,

            'paid_days' =>
            $validated['paid_days'] ?? 0,

            'lop_days' =>
            $validated['lop_days'] ?? 0,

            'gross_earnings' =>
            $grossEarnings,

            'total_deductions' =>
            $totalDeductions,

            'net_salary' =>
            round($netSalary, 2),

            'payable_salary' =>
            round($payableSalary, 2),

            'status' =>
            $validated['status'],

            'remarks' =>
            $validated['remarks'] ?? null,

            'updated_by' =>
            $user->id,
        ]);


        /*
        |--------------------------------------------------------------------------
        | Remove Old Components
        |--------------------------------------------------------------------------
        */

        $payrollRun->components()->delete();


        /*
        |--------------------------------------------------------------------------
        | Save Updated Components
        |--------------------------------------------------------------------------
        */

        if (!empty($validated['components'])) {

            foreach ($validated['components'] as $component) {

                $payrollRun->components()->create([

                    'component_id' =>
                    $component['component_id'],

                    'amount' =>
                    $component['amount'] ?? 0,

                    'formula_remark' =>
                    $component['formula_remark'] ?? null,

                    'created_by' =>
                    $user->id,

                    'updated_by' =>
                    $user->id,
                ]);
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Remove Old Payments
        |--------------------------------------------------------------------------
        */

        $payrollRun->payments()->delete();


        /*
        |--------------------------------------------------------------------------
        | Save Updated Payments
        |--------------------------------------------------------------------------
        */

        if (!empty($validated['payments'])) {

            foreach ($validated['payments'] as $payment) {

                $payrollRun->payments()->create([

                    'payment_date' =>
                    $payment['payment_date'] ?? null,

                    'payment_mode' =>
                    $payment['payment_mode']
                        ?? 'bank_transfer',

                    'utr_number' =>
                    $payment['utr_number'] ?? null,

                    'amount_paid' =>
                    $payment['amount_paid'] ?? null,

                    'payment_status' =>
                    $payment['payment_status']
                        ?? 'pending',

                    'created_by' =>
                    $user->id,

                    'updated_by' =>
                    $user->id,
                ]);
            }
        }


        return redirect()
            ->route('payroll-runs.index')
            ->with(
                'success',
                'Payroll Run updated successfully.'
            );
    }


    /**
     * Destroy Payroll Run.
     */
    
    public function destroy(PayrollRun $payrollRun)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        // Paid Payroll Run cannot be deleted
        if ($payrollRun->status === 'paid') {
            return redirect()
                ->route('payroll-runs.index')
                ->with(
                    'error',
                    'Paid Payroll Run cannot be deleted.'
                );
        }

        // Delete child Payroll Run Components first
        $payrollRun->components()->delete();

        // Delete child Payroll Payments
        $payrollRun->payments()->delete();

        // Delete Payroll Run
        $payrollRun->delete();

        return redirect()
            ->route('payroll-runs.index')
            ->with(
                'success',
                'Payroll Run deleted successfully.'
            );
    }
}
