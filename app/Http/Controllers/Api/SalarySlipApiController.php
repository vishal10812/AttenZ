<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunComponent;
use App\Models\SalarySlipTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class SalarySlipApiController extends Controller
{
    /**
     * Get Salary Slip
     *
     * POST /api/v1/salary-slip
     */
    public function show(Request $request)
    {
        /*
    |--------------------------------------------------------------------------
    | Validate Request
    |--------------------------------------------------------------------------
    */

        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year'  => 'required|integer|min:2000|max:2100',
        ]);

        /*
    |--------------------------------------------------------------------------
    | Auth User
    |--------------------------------------------------------------------------
    */

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        /*
    |--------------------------------------------------------------------------
    | Get Client ID From Tenant Authentication
    |--------------------------------------------------------------------------
    */

        $clientId = $request->attributes->get('client_id');

        if (!$clientId) {
            return response()->json([
                'success' => false,
                'message' => 'Client ID not found.',
            ], 401);
        }

        $month = (int) $request->month;
        $year  = (int) $request->year;

        /*
    |--------------------------------------------------------------------------
    | Find Payroll Period
    |--------------------------------------------------------------------------
    */

        $payrollPeriod = PayrollPeriod::query()
            ->where('payroll_month', $month)
            ->where('payroll_year', $year)
            ->first();

        if (!$payrollPeriod) {
            return response()->json([
                'success' => false,
                'message' => 'Payroll period not found for selected month and year.',
            ], 404);
        }

        /*
    |--------------------------------------------------------------------------
    | Find Payroll Run
    |--------------------------------------------------------------------------
    */

        $payrollRun = PayrollRun::query()
            ->with([
                'employee',
                'payrollPeriod',
                'payments',
            ])
            ->where('payroll_period_id', $payrollPeriod->id)
            ->where('employee_id', $user->id)
            ->whereIn('status', ['approved', 'paid'])
            ->latest('id')
            ->first();

        if (!$payrollRun) {
            return response()->json([
                'success' => false,
                'message' => 'Salary slip is not available for the selected month.',
            ], 404);
        }

        /*
    |--------------------------------------------------------------------------
    | Payroll Components
    |--------------------------------------------------------------------------
    */

        $components = PayrollRunComponent::query()
            ->where('payroll_run_id', $payrollRun->id)
            ->orderBy('id')
            ->get();

        /*
    |--------------------------------------------------------------------------
    | Earnings / Deductions
    |--------------------------------------------------------------------------
    */

        $earnings = $components
            ->where('component_type', 'earning')
            ->values();

        $deductions = $components
            ->where('component_type', 'deduction')
            ->values();

        /*
    |--------------------------------------------------------------------------
    | Employee
    |--------------------------------------------------------------------------
    */

        $employee = $payrollRun->employee ?? $user;

        $employeeName = $employee->name ?? '-';

        $employeeId = $payrollRun->employee_id;

        $department = optional($employee->department)->name
            ?? $employee->department_name
            ?? '-';

        $designation = optional($employee->designation)->name
            ?? $employee->designation_name
            ?? '-';

        /*
    |--------------------------------------------------------------------------
    | Pay Period
    |--------------------------------------------------------------------------
    */

        $payPeriod = '-';

        if (
            $payrollPeriod->period_start &&
            $payrollPeriod->period_end
        ) {
            $payPeriod =
                Carbon::parse($payrollPeriod->period_start)->format('d M Y')
                . ' - ' .
                Carbon::parse($payrollPeriod->period_end)->format('d M Y');
        }

        /*
    |--------------------------------------------------------------------------
    | Payment Date
    |--------------------------------------------------------------------------
    */

        $paymentDate = '-';

        $payment = $payrollRun->payments->first();

        if ($payment?->payment_date) {
            $paymentDate = Carbon::parse(
                $payment->payment_date
            )->format('d M Y');
        } elseif ($payrollPeriod->period_end) {
            $paymentDate = Carbon::parse(
                $payrollPeriod->period_end
            )->format('d M Y');
        }

        /*
    |--------------------------------------------------------------------------
    | Salary Values
    |--------------------------------------------------------------------------
    */

        $basicSalary = 0;
        $hra = 0;
        $otherAllowances = 0;

        $pf = 0;
        $esi = 0;
        $professionalTax = 0;

        /*
    |--------------------------------------------------------------------------
    | Earnings Calculation
    |--------------------------------------------------------------------------
    */

        foreach ($earnings as $component) {

            $name = strtolower(
                trim($component->component_name ?? '')
            );

            $amount = (float) ($component->amount ?? 0);

            if (
                $name === 'basic salary' ||
                $name === 'basic'
            ) {
                $basicSalary += $amount;
            } elseif (
                $name === 'hra' ||
                str_contains($name, 'house rent')
            ) {
                $hra += $amount;
            } else {
                $otherAllowances += $amount;
            }
        }

        /*
    |--------------------------------------------------------------------------
    | Deduction Calculation
    |--------------------------------------------------------------------------
    */

        foreach ($deductions as $component) {

            $name = strtolower(
                trim($component->component_name ?? '')
            );

            $amount = (float) ($component->amount ?? 0);

            if (
                $name === 'pf' ||
                str_contains($name, 'provident fund')
            ) {
                $pf += $amount;
            } elseif ($name === 'esi') {
                $esi += $amount;
            } elseif (
                $name === 'professional tax' ||
                $name === 'pt'
            ) {
                $professionalTax += $amount;
            }
        }

        /*
    |--------------------------------------------------------------------------
    | Payroll Totals
    |--------------------------------------------------------------------------
    */

        $grossSalary = (float) (
            $payrollRun->gross_earnings ?? 0
        );

        $totalDeductions = (float) (
            $payrollRun->total_deductions ?? 0
        );

        $netSalary = (float) (
            $payrollRun->net_salary ?? 0
        );

        /*
    |--------------------------------------------------------------------------
    | Default Salary Slip Template
    |--------------------------------------------------------------------------
    */

        $template = SalarySlipTemplate::query()
            ->where('is_active', true)
            ->where('is_default', true)
            ->first();

        if (!$template) {
            return response()->json([
                'success' => false,
                'message' => 'No active default salary slip template found.',
            ], 404);
        }

        /*
    |--------------------------------------------------------------------------
    | Template HTML
    |--------------------------------------------------------------------------
    */

        $html = $template->html_content ?? '';

        if (trim($html) === '') {
            return response()->json([
                'success' => false,
                'message' => 'Salary slip template HTML is empty.',
            ], 422);
        }

        /*
    |--------------------------------------------------------------------------
    | Placeholder Replacements
    |--------------------------------------------------------------------------
    */

        $replacements = [

            '{{employee_name}}' => $employeeName,

            '{{employee_id}}' => $employeeId,

            '{{department}}' => $department,

            '{{designation}}' => $designation,

            '{{pay_period}}' => $payPeriod,

            '{{payment_date}}' => $paymentDate,

            '{{working_days}}' => number_format(
                (float) ($payrollRun->working_days ?? 0),
                2
            ),

            '{{present_days}}' => number_format(
                (float) ($payrollRun->present_days ?? 0),
                2
            ),

            '{{paid_days}}' => number_format(
                (float) ($payrollRun->paid_days ?? 0),
                2
            ),

            '{{lop_days}}' => number_format(
                (float) ($payrollRun->lop_days ?? 0),
                2
            ),

            '{{basic_salary}}' => number_format(
                $basicSalary,
                2
            ),

            '{{hra}}' => number_format(
                $hra,
                2
            ),

            '{{other_allowances}}' => number_format(
                $otherAllowances,
                2
            ),

            '{{gross_salary}}' => number_format(
                $grossSalary,
                2
            ),

            '{{gross_earnings}}' => number_format(
                $grossSalary,
                2
            ),

            '{{pf}}' => number_format(
                $pf,
                2
            ),

            '{{esi}}' => number_format(
                $esi,
                2
            ),

            '{{professional_tax}}' => number_format(
                $professionalTax,
                2
            ),

            '{{total_deductions}}' => number_format(
                $totalDeductions,
                2
            ),

            '{{net_salary}}' => number_format(
                $netSalary,
                2
            ),
        ];

        $html = str_replace(
            array_keys($replacements),
            array_map(
                fn($value) => e($value),
                $replacements
            ),
            $html
        );

        /*
    |--------------------------------------------------------------------------
    | Earnings Table
    |--------------------------------------------------------------------------
    */

        $earningsHtml = '';

        foreach ($earnings as $earning) {

            $earningsHtml .= '
            <tr>
                <td style="padding:6px;">
                    ' . e($earning->component_name ?? '') . '
                </td>
                <td style="padding:6px;text-align:right;">
                    ₹' . number_format(
                (float) ($earning->amount ?? 0),
                2
            ) . '
                </td>
            </tr>
        ';
        }

        /*
    |--------------------------------------------------------------------------
    | Deductions Table
    |--------------------------------------------------------------------------
    */

        $deductionsHtml = '';

        foreach ($deductions as $deduction) {

            $deductionsHtml .= '
            <tr>
                <td style="padding:6px;">
                    ' . e($deduction->component_name ?? '') . '
                </td>
                <td style="padding:6px;text-align:right;">
                    ₹' . number_format(
                (float) ($deduction->amount ?? 0),
                2
            ) . '
                </td>
            </tr>
        ';
        }

        /*
    |--------------------------------------------------------------------------
    | Replace Dynamic Placeholders
    |--------------------------------------------------------------------------
    */

        $html = str_replace(
            '{{earnings}}',
            $earningsHtml,
            $html
        );

        $html = str_replace(
            '{{deductions}}',
            $deductionsHtml,
            $html
        );

        /*
    |--------------------------------------------------------------------------
    | Generate PDF
    |--------------------------------------------------------------------------
    */

        try {

            $pdf = Pdf::loadHTML($html);

            $pdf->setPaper(
                'A4',
                'portrait'
            );

            /*
        |--------------------------------------------------------------------------
        | File Name
        |--------------------------------------------------------------------------
        */

            $fileName =
                'salary-slip-' .
                $employeeId .
                '-' .
                $month .
                '-' .
                $year .
                '.pdf';

            /*
        |--------------------------------------------------------------------------
        | Client Salary Slip Storage Path
        |--------------------------------------------------------------------------
        */

            $storagePath =
                'clients/' .
                $clientId .
                '/salary-slips/' .
                $fileName;

            /*
        |--------------------------------------------------------------------------
        | Save PDF
        |--------------------------------------------------------------------------
        */

            Storage::disk('public')->put(
                $storagePath,
                $pdf->output()
            );

            /*
        |--------------------------------------------------------------------------
        | Public PDF URL
        |--------------------------------------------------------------------------
        */

            $downloadPath = url(
                Storage::disk('public')->url($storagePath)
            );
        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Unable to generate salary slip PDF.',
                'error' => $e->getMessage(),
            ], 500);
        }

        /*
    |--------------------------------------------------------------------------
    | API Response
    |--------------------------------------------------------------------------
    */

        return response()->json([

            'success' => true,

            'message' => 'Salary slip fetched successfully.',

            'data' => [

                'employee' => [
                    'id' => $employeeId,
                    'name' => $employeeName,
                    'department' => $department,
                    'designation' => $designation,
                ],

                'payroll' => [
                    'month' => $month,
                    'year' => $year,
                    'status' => $payrollRun->status,
                    'payment_date' => $paymentDate,
                    'pay_period' => $payPeriod,
                ],

                'attendance' => [
                    'working_days' => (float) (
                        $payrollRun->working_days ?? 0
                    ),
                    'present_days' => (float) (
                        $payrollRun->present_days ?? 0
                    ),
                    'paid_days' => (float) (
                        $payrollRun->paid_days ?? 0
                    ),
                    'lop_days' => (float) (
                        $payrollRun->lop_days ?? 0
                    ),
                ],

                'earnings' => $earnings
                    ->map(function ($component) {
                        return [
                            'name' => $component->component_name,
                            'amount' => (float) (
                                $component->amount ?? 0
                            ),
                        ];
                    })
                    ->values(),

                'deductions' => $deductions
                    ->map(function ($component) {
                        return [
                            'name' => $component->component_name,
                            'amount' => (float) (
                                $component->amount ?? 0
                            ),
                        ];
                    })
                    ->values(),

                'summary' => [

                    'basic_salary' => (float) $basicSalary,

                    'hra' => (float) $hra,

                    'other_allowances' => (float) $otherAllowances,

                    'gross_earnings' => (float) $grossSalary,

                    'pf' => (float) $pf,

                    'esi' => (float) $esi,

                    'professional_tax' => (float) $professionalTax,

                    'total_deductions' => (float) $totalDeductions,

                    'net_salary' => (float) $netSalary,
                ],

                'client_id' => $clientId,

                'file_path' => $storagePath,

                'download_url' => $downloadPath,
            ],
        ]);
    }
}
