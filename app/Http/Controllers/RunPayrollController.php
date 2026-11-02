<?php

namespace App\Http\Controllers;

use App\Models\EmployeeSalary;
use App\Models\EmployeeSalaryComponent;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunComponent;
use App\Models\SalaryComponentsList;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RunPayrollController extends Controller
{
    /**
     * Show Run Payroll page.
     */
    public function create(PayrollPeriod $payrollPeriod)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        /*
         * Processed / locked payroll period cannot be run.
         */
        if (in_array($payrollPeriod->status, ['processed', 'locked'])) {
            return back()->with(
                'error',
                'Processed or locked Payroll Period cannot be run again.'
            );
        }

        /*
         * Get only users having employee role.
         *
         * hasRole('employee') also works when employee has
         * multiple roles.
         */
        $employees = User::query()
            ->orderBy('name')
            ->get()
            ->filter(function ($employee) {
                return $employee->hasRole('employee');
            })
            ->values();

        /*
         * Initially no salary data is shown.
         * Salary data will appear after Run Payroll.
         */
        $employeeSalaries = collect();

        return view(
            'payroll_periods.run_payroll.index',
            compact(
                'payrollPeriod',
                'employees',
                'employeeSalaries'
            )
        );
    }


    /**
     * Run payroll for selected employees.
     */
    public function run(
        Request $request,
        PayrollPeriod $payrollPeriod
    ) {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'accounts'])) {
            abort(403, 'Unauthorized Access');
        }

        /*
         * Processed / locked payroll period cannot be run.
         */
        if (in_array($payrollPeriod->status, ['processed', 'locked'])) {
            return back()->with(
                'error',
                'Processed or locked Payroll Period cannot be run again.'
            );
        }

        /*
         * Validate selected employees.
         */
        $validated = $request->validate([
            'employee_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'employee_ids.*' => [
                'required',
                'integer',
                'exists:users,id',
            ],
        ]);

        /*
         * Remove duplicate employee IDs.
         */
        $employeeIds = collect($validated['employee_ids'])
            ->map(function ($id) {
                return (int) $id;
            })
            ->unique()
            ->values();

        /*
         * Get selected employees.
         *
         * Employee role is checked again for security.
         */
        $employees = User::query()
            ->whereIn('id', $employeeIds)
            ->get()
            ->filter(function ($employee) {
                return $employee->hasRole('employee');
            })
            ->values();

        if ($employees->isEmpty()) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'No valid employees were selected.'
                );
        }

        /*
         * ---------------------------------------------------------
         * EMPLOYEE SALARY
         * ---------------------------------------------------------
         *
         * We only use EmployeeSalary for salary-level information
         * such as gross salary.
         *
         * Multiple salary components are stored separately in
         * employee_salary_components.
         */
        $employeeSalaries = EmployeeSalary::query()
            ->with([
                'employee',
                'salaryStructure',
            ])
            ->whereIn(
                'employee_id',
                $employees->pluck('id')
            )
            ->where('status', 'active')
            ->orderBy('employee_id')
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->get();

        if ($employeeSalaries->isEmpty()) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'No active salary records found for the selected employees.'
                );
        }

        /*
         * ---------------------------------------------------------
         * PAYROLL PERIOD DATES
         * ---------------------------------------------------------
         */
        $periodStart = Carbon::parse(
            $payrollPeriod->period_start
        );

        $periodEnd = Carbon::parse(
            $payrollPeriod->period_end
        );

        /*
         * Temporary working-day calculation.
         *
         * Later attendance / leave / holiday calculation
         * can be added here.
         */
        $workingDays = $periodStart->diffInDays($periodEnd) + 1;

        $createdCount = 0;
        $skippedCount = 0;

        DB::transaction(function () use (
            $employeeSalaries,
            $employees,
            $payrollPeriod,
            $user,
            $workingDays,
            &$createdCount,
            &$skippedCount
        ) {

            /*
             * Group EmployeeSalary records employee-wise.
             */
            $salaryByEmployee = $employeeSalaries
                ->groupBy('employee_id');

            foreach ($salaryByEmployee as $employeeId => $salaryRecords) {

                /*
                 * -------------------------------------------------
                 * DUPLICATE PAYROLL CHECK
                 * -------------------------------------------------
                 *
                 * Same employee can have payroll for:
                 *
                 * August
                 * September
                 * October
                 *
                 * But only one payroll run per employee
                 * for the same payroll period.
                 */
                $alreadyExists = PayrollRun::query()
                    ->where(
                        'payroll_period_id',
                        $payrollPeriod->id
                    )
                    ->where(
                        'employee_id',
                        $employeeId
                    )
                    ->exists();

                if ($alreadyExists) {
                    $skippedCount++;
                    continue;
                }


                /*
                 * -------------------------------------------------
                 * GROSS SALARY
                 * -------------------------------------------------
                 *
                 * Gross salary comes from EmployeeSalary.
                 *
                 * We take the latest active salary record
                 * having gross_salary.
                 */
                $salaryWithGross = $salaryRecords
                    ->first(function ($salary) {
                        return !is_null($salary->gross_salary);
                    });

                $grossEarnings = 0;

                if ($salaryWithGross) {
                    $grossEarnings = (float) $salaryWithGross->gross_salary;
                }


                /*
                 * -------------------------------------------------
                 * GET MULTIPLE EMPLOYEE COMPONENTS
                 * -------------------------------------------------
                 *
                 * IMPORTANT:
                 *
                 * EmployeeSalaryController saves multiple
                 * components into employee_salary_components.
                 *
                 * Example:
                 *
                 * basic = 15000
                 * EPF   = 2500
                 *
                 * So we must read that table here.
                 */
                $employeeComponents = EmployeeSalaryComponent::query()
                    ->where(
                        'employee_id',
                        $employeeId
                    )
                    ->orderBy('id')
                    ->get();


                /*
                 * Component rows which will be saved into
                 * payroll_run_components.
                 */
                $componentRows = [];

                /*
                 * Total deductions.
                 */
                $totalDeductions = 0;


                /*
                 * -------------------------------------------------
                 * PROCESS EACH COMPONENT
                 * -------------------------------------------------
                 */
                foreach ($employeeComponents as $employeeComponent) {

                    $componentName = trim(
                        (string) $employeeComponent->component_name
                    );

                    /*
                     * Empty component name = skip.
                     */
                    if ($componentName === '') {
                        continue;
                    }


                    /*
                     * Find matching component from master list.
                     *
                     * Example:
                     *
                     * EmployeeSalaryComponent:
                     * EPF
                     *
                     * SalaryComponentsList:
                     * EPF / Deduction / Active
                     */
                    $component = SalaryComponentsList::query()
                        ->where(
                            'component_name',
                            $componentName
                        )
                        ->where('active', true)
                        ->first();


                    /*
                     * If exact name is not found,
                     * try case-insensitive matching.
                     *
                     * This handles:
                     *
                     * EPF
                     * epf
                     * Epf
                     */
                    if (!$component) {

                        $component = SalaryComponentsList::query()
                            ->where('active', true)
                            ->get()
                            ->first(function ($masterComponent) use (
                                $componentName
                            ) {
                                return strtolower(
                                    trim(
                                        $masterComponent->component_name
                                    )
                                ) === strtolower(
                                    $componentName
                                );
                            });
                    }


                    /*
                     * Master component not found.
                     */
                    if (!$component) {
                        continue;
                    }


                    /*
                     * Component amount.
                     */
                    $amount = (float) $employeeComponent->component_amount;


                    /*
                     * -------------------------------------------------
                     * DEDUCTION
                     * -------------------------------------------------
                     *
                     * EPF
                     * TDS
                     * Professional Tax
                     * ESI Employee
                     *
                     * etc.
                     */
                    if ($component->type === 'deduction') {
                        $totalDeductions += $amount;
                    }


                    /*
                     * Save component breakdown.
                     */
                    $componentRows[] = [
                        'component_id' => $component->id,

                        'amount' => $amount,

                        'formula_remark' =>
                        'Amount taken from Employee Salary Component.',

                        'created_by' => $user->id,

                        'updated_by' => $user->id,
                    ];
                }


                /*
                 * -------------------------------------------------
                 * FALLBACK
                 * -------------------------------------------------
                 *
                 * If there is no gross salary and no usable
                 * component, don't create payroll.
                 */
                if (
                    $grossEarnings <= 0 &&
                    empty($componentRows)
                ) {
                    continue;
                }


                /*
                 * -------------------------------------------------
                 * NET SALARY
                 * -------------------------------------------------
                 */
                $netSalary =
                    $grossEarnings - $totalDeductions;


                /*
                 * -------------------------------------------------
                 * PAYABLE SALARY
                 * -------------------------------------------------
                 *
                 * For now:
                 *
                 * Payable = Net Salary
                 *
                 * Later attendance / LOP adjustments can be
                 * applied here.
                 */
                $payableSalary = $netSalary;


                /*
                 * -------------------------------------------------
                 * CREATE PAYROLL RUN
                 * -------------------------------------------------
                 */
                $payrollRun = PayrollRun::create([

                    'payroll_period_id' =>
                    $payrollPeriod->id,

                    'employee_id' =>
                    $employeeId,

                    /*
                     * Temporary attendance values.
                     */
                    'working_days' =>
                    $workingDays,

                    'present_days' =>
                    $workingDays,

                    'paid_days' =>
                    $workingDays,

                    'lop_days' =>
                    0,

                    /*
                     * Salary.
                     */
                    'gross_earnings' =>
                    $grossEarnings,

                    'total_deductions' =>
                    $totalDeductions,

                    'net_salary' =>
                    $netSalary,

                    'payable_salary' =>
                    $payableSalary,

                    /*
                     * Initial payroll status.
                     */
                    'status' =>
                    'draft',

                    'remarks' =>
                    'Payroll created from Employee Salary and Employee Salary Components.',

                    'created_by' =>
                    $user->id,

                    'updated_by' =>
                    $user->id,
                ]);


                /*
                 * -------------------------------------------------
                 * CREATE PAYROLL RUN COMPONENTS
                 * -------------------------------------------------
                 */
                foreach ($componentRows as $componentRow) {

                    PayrollRunComponent::create([

                        'payroll_run_id' =>
                        $payrollRun->id,

                        'component_id' =>
                        $componentRow['component_id'],

                        'amount' =>
                        $componentRow['amount'],

                        'formula_remark' =>
                        $componentRow['formula_remark'],

                        'created_by' =>
                        $componentRow['created_by'],

                        'updated_by' =>
                        $componentRow['updated_by'],
                    ]);
                }


                /*
                 * Employee payroll created.
                 */
                $createdCount++;
            }
        });


        /*
         * ---------------------------------------------------------
         * NO PAYROLL CREATED
         * ---------------------------------------------------------
         */
        if ($createdCount === 0) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'No new payroll records were created. Please check active Employee Salary and Employee Salary Components.'
                );
        }


        /*
         * ---------------------------------------------------------
         * SUCCESS MESSAGE
         * ---------------------------------------------------------
         */
        $message =
            'Payroll created successfully for '
            . $createdCount
            . ' employee(s).';


        if ($skippedCount > 0) {

            $message .=
                ' '
                . $skippedCount
                . ' employee(s) were skipped because payroll already exists for this period.';
        }


        /*
         * Redirect back to Run Payroll page.
         */
        return redirect()
            ->route(
                'payroll-periods.run-payroll.create',
                $payrollPeriod
            )
            ->with(
                'success',
                $message
            );
    }
}
