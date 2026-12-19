<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunComponent;
use App\Models\SalarySlipTemplate;
use App\Services\PayrollCalculationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SalarySlipApiController extends Controller
{
    /**
     * Get Salary Slip
     *
     * POST /api/v1/salary-slip
     */
    public function show(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000|max:2100',
        ]);

        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $clientId = $request->attributes->get('client_id');
        if (!$clientId) {
            return response()->json([
                'success' => false,
                'message' => 'Client ID not found.',
            ], 401);
        }

        $month = (int) $request->month;
        $year = (int) $request->year;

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

        $payrollRun = PayrollRun::query()
            ->with(['employee', 'payrollPeriod', 'payments'])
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

        $components = PayrollRunComponent::query()
            ->with('component')
            ->where('payroll_run_id', $payrollRun->id)
            ->orderBy('id')
            ->get();

        $earnings = $components->filter(function ($row) {
            $type = strtolower((string) ($row->component_type ?: ($row->component->contribution_type ?? ($row->component->type ?? ''))));
            return $type === 'earning';
        })->values();

        $deductions = $components->filter(function ($row) {
            $type = strtolower((string) ($row->component_type ?: ($row->component->contribution_type ?? ($row->component->type ?? ''))));
            return in_array($type, ['deduction', 'employee_deduction'], true);
        })->values();

        $employerContributions = $components->filter(function ($row) {
            $type = strtolower((string) ($row->component_type ?: ($row->component->contribution_type ?? ($row->component->type ?? ''))));
            return $type === 'employer_contribution';
        })->values();

        $employee = $payrollRun->employee ?? $user;
        $employeeName = $employee->name ?? '-';
        $employeeId = $payrollRun->employee_id;

        $department = optional($employee->department)->name
            ?? ($employee->department_name ?? optional($employee->team)->name ?? '-');
        $designation = optional($employee->designation)->name
            ?? ($employee->designation_name ?? '-');

        $payPeriod = '-';
        if ($payrollPeriod->period_start && $payrollPeriod->period_end) {
            $payPeriod = Carbon::parse($payrollPeriod->period_start)->format('d M Y')
                . ' - '
                . Carbon::parse($payrollPeriod->period_end)->format('d M Y');
        }

        $paymentDate = '-';
        $payment = $payrollRun->payments->first();
        if ($payment?->payment_date) {
            $paymentDate = Carbon::parse($payment->payment_date)->format('d M Y');
        } elseif ($payrollPeriod->period_end) {
            $paymentDate = Carbon::parse($payrollPeriod->period_end)->format('d M Y');
        }

        $basicSalary = 0.0;
        $hra = 0.0;
        $specialAllowance = 0.0;
        $otherAllowances = 0.0;

        foreach ($earnings as $component) {
            $name = strtolower(trim((string) ($component->component->component_name ?? '')));
            $amount = (float) ($component->amount ?? 0);

            if ($name === 'basic salary' || $name === 'basic') {
                $basicSalary += $amount;
            } elseif ($name === 'hra' || str_contains($name, 'house rent')) {
                $hra += $amount;
            } else {
                if ($name === 'special allowance') {
                    $specialAllowance += $amount;
                }
                $otherAllowances += $amount;
            }
        }

        $pf = 0.0;
        $esi = 0.0;
        $professionalTax = 0.0;
        $tds = 0.0;
        $otherDeductions = 0.0;

        foreach ($deductions as $component) {
            $name = strtolower(trim((string) ($component->component->component_name ?? '')));
            $amount = (float) ($component->amount ?? 0);

            if (in_array($name, ['pf', 'epf', 'employee epf', 'employee pf'], true) || str_contains($name, 'provident fund')) {
                $pf += $amount;
            } elseif (in_array($name, ['esi', 'esi employee', 'employee esi'], true)) {
                $esi += $amount;
            } elseif ($name === 'professional tax' || $name === 'pt') {
                $professionalTax += $amount;
            } elseif ($name === 'tds') {
                $tds += $amount;
            } else {
                $otherDeductions += $amount;
            }
        }

        $grossSalary = (float) ($payrollRun->gross_earnings ?? 0);
        $totalDeductions = (float) ($payrollRun->total_deductions ?? 0);
        $netSalary = (float) ($payrollRun->net_salary ?? 0);
        $employerEpf = (float) ($payrollRun->employer_epf ?? 0);
        $employerEsi = (float) ($payrollRun->employer_esi ?? 0);
        $employerContribTotal = (float) ($payrollRun->employer_contributions_total ?? round($employerEpf + $employerEsi, 2));
        $ctcMonthly = (float) ($payrollRun->ctc_monthly ?? round($grossSalary + $employerContribTotal, 2));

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

        $html = $template->html_content ?? '';
        if (trim($html) === '') {
            return response()->json([
                'success' => false,
                'message' => 'Salary slip template HTML is empty.',
            ], 422);
        }

        $calcService = app(PayrollCalculationService::class);
        $netSalaryInWords = $calcService->amountInWordsIndian($netSalary);

        $replacements = [
            '{{company_name}}' => $calcService->stringSetting('PAYROLL_COMPANY_NAME', 'UNIBS'),
            '{{company_subtitle}}' => $calcService->stringSetting('PAYROLL_COMPANY_SUBTITLE', 'Human Resources & Payroll'),
            '{{slip_footer_note}}' => $calcService->stringSetting('PAYROLL_SLIP_FOOTER_NOTE', 'This is a system generated salary slip and does not require a signature.'),
            '{{net_salary_in_words}}' => $netSalaryInWords,
            '{{employee_name}}' => $employeeName,
            '{{employee_id}}' => $employeeId,
            '{{department}}' => $department,
            '{{designation}}' => $designation,
            '{{pay_period}}' => $payPeriod,
            '{{payment_date}}' => $paymentDate,
            '{{working_days}}' => number_format((float) ($payrollRun->working_days ?? 0), 2),
            '{{present_days}}' => number_format((float) ($payrollRun->present_days ?? 0), 2),
            '{{paid_leave_days}}' => number_format((float) ($payrollRun->paid_leave_days ?? 0), 2),
            '{{unpaid_leave_days}}' => number_format((float) ($payrollRun->unpaid_leave_days ?? 0), 2),
            '{{weekly_off_days}}' => number_format((float) ($payrollRun->weekly_off_days ?? 0), 2),
            '{{holiday_days}}' => number_format((float) ($payrollRun->holiday_days ?? 0), 2),
            '{{paid_days}}' => number_format((float) ($payrollRun->paid_days ?? 0), 2),
            '{{lop_days}}' => number_format((float) ($payrollRun->lop_days ?? 0), 2),
            '{{basic_salary}}' => number_format($basicSalary, 2),
            '{{hra}}' => number_format($hra, 2),
            '{{special_allowance}}' => number_format($specialAllowance, 2),
            '{{other_allowances}}' => number_format($otherAllowances, 2),
            '{{gross_salary}}' => number_format($grossSalary, 2),
            '{{gross_earnings}}' => number_format($grossSalary, 2),
            '{{pf}}' => number_format($pf, 2),
            '{{esi}}' => number_format($esi, 2),
            '{{professional_tax}}' => number_format($professionalTax, 2),
            '{{tds}}' => number_format($tds, 2),
            '{{other_deductions}}' => number_format($otherDeductions, 2),
            '{{total_deductions}}' => number_format($totalDeductions, 2),
            '{{net_salary}}' => number_format($netSalary, 2),
            '{{ctc_monthly}}' => number_format($ctcMonthly, 2),
            '{{ctc_annual}}' => number_format($ctcMonthly * 12, 2),
            '{{employer_epf}}' => number_format($employerEpf, 2),
            '{{employer_esi}}' => number_format($employerEsi, 2),
            '{{employer_contributions_total}}' => number_format($employerContribTotal, 2),
        ];

        $html = str_replace(
            array_keys($replacements),
            array_map(fn ($value) => e($value), $replacements),
            $html
        );

        $earningsHtml = '';
        foreach ($earnings as $earning) {
            $earningsHtml .= '<tr><td style="padding:6px;">'
                . e($earning->component->component_name ?? '')
                . '</td><td style="padding:6px;text-align:right;">₹'
                . number_format((float) ($earning->amount ?? 0), 2)
                . '</td></tr>';
        }

        $deductionsHtml = '';
        foreach ($deductions as $deduction) {
            $deductionsHtml .= '<tr><td style="padding:6px;">'
                . e($deduction->component->component_name ?? '')
                . '</td><td style="padding:6px;text-align:right;">₹'
                . number_format((float) ($deduction->amount ?? 0), 2)
                . '</td></tr>';
        }

        $employerHtml = '';
        foreach ($employerContributions as $contrib) {
            $employerHtml .= '<tr><td style="padding:6px;">'
                . e($contrib->component->component_name ?? '')
                . '</td><td style="padding:6px;text-align:right;">₹'
                . number_format((float) ($contrib->amount ?? 0), 2)
                . '</td></tr>';
        }

        $html = str_replace(
            ['{{earnings}}', '{{deductions}}', '{{employer_contributions}}'],
            [$earningsHtml, $deductionsHtml, $employerHtml],
            $html
        );

        try {
            $pdf = Pdf::loadHTML($html);
            $pdf->setPaper('A4', 'portrait');

            $fileName = 'salary-slip-' . $employeeId . '-' . $month . '-' . $year . '.pdf';
            $storagePath = 'clients/' . $clientId . '/salary-slips/' . $fileName;

            Storage::disk('public')->put($storagePath, $pdf->output());
            $downloadPath = url(Storage::disk('public')->url($storagePath));
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to generate salary slip PDF.',
                'error' => $e->getMessage(),
            ], 500);
        }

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
                    'working_days' => (float) ($payrollRun->working_days ?? 0),
                    'present_days' => (float) ($payrollRun->present_days ?? 0),
                    'paid_leave_days' => (float) ($payrollRun->paid_leave_days ?? 0),
                    'unpaid_leave_days' => (float) ($payrollRun->unpaid_leave_days ?? 0),
                    'weekly_off_days' => (float) ($payrollRun->weekly_off_days ?? 0),
                    'holiday_days' => (float) ($payrollRun->holiday_days ?? 0),
                    'paid_days' => (float) ($payrollRun->paid_days ?? 0),
                    'lop_days' => (float) ($payrollRun->lop_days ?? 0),
                ],
                'earnings' => $earnings->map(fn ($component) => [
                    'name' => $component->component->component_name ?? '',
                    'amount' => (float) ($component->amount ?? 0),
                ])->values(),
                'deductions' => $deductions->map(fn ($component) => [
                    'name' => $component->component->component_name ?? '',
                    'amount' => (float) ($component->amount ?? 0),
                ])->values(),
                'employer_contributions' => $employerContributions->map(fn ($component) => [
                    'name' => $component->component->component_name ?? '',
                    'amount' => (float) ($component->amount ?? 0),
                ])->values(),
                'summary' => [
                    'ctc_monthly' => $ctcMonthly,
                    'ctc_annual' => round($ctcMonthly * 12, 2),
                    'basic_salary' => (float) $basicSalary,
                    'hra' => (float) $hra,
                    'special_allowance' => (float) $specialAllowance,
                    'other_allowances' => (float) $otherAllowances,
                    'gross_earnings' => (float) $grossSalary,
                    'employer_epf' => (float) $employerEpf,
                    'employer_esi' => (float) $employerEsi,
                    'employer_contributions_total' => (float) $employerContribTotal,
                    'pf' => (float) $pf,
                    'esi' => (float) $esi,
                    'professional_tax' => (float) $professionalTax,
                    'tds' => (float) $tds,
                    'other_deductions' => (float) $otherDeductions,
                    'total_deductions' => (float) $totalDeductions,
                    'net_salary' => (float) $netSalary,
                    'net_salary_in_words' => $netSalaryInWords,
                ],
                'client_id' => $clientId,
                'file_path' => $storagePath,
                'download_url' => $downloadPath,
            ],
        ]);
    }
}
