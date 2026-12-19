<?php

namespace App\Http\Controllers;

use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunComponent;
use App\Models\SalarySlipTemplate;
use App\Models\User;
use App\Services\FileUploadService;
use App\Services\PayrollCalculationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SalarySlipController extends Controller
{
    protected FileUploadService $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->hasAnyRole(['admin', 'accounts'])) {
            $employees = User::query()->orderBy('name')->get();
        } else {
            $employees = User::query()->where('id', $user->id)->get();
        }

        $template = SalarySlipTemplate::query()
            ->where('is_active', true)
            ->where('is_default', true)
            ->first();

        $defaultDate = now()->subMonth();
        $month = (int) $request->input('month', $defaultDate->month);
        $year = (int) $request->input('year', $defaultDate->year);

        $employeeId = $user->hasAnyRole(['admin', 'accounts'])
            ? $request->input('employee_id')
            : $user->id;

        $payrollPeriod = null;
        $payrollRun = null;
        $earnings = collect();
        $deductions = collect();
        $employerContributions = collect();

        if ($employeeId) {
            $payrollPeriod = PayrollPeriod::query()
                ->where('payroll_month', $month)
                ->where('payroll_year', $year)
                ->first();

            if ($payrollPeriod) {
                $payrollRun = PayrollRun::query()
                    ->with(['employee', 'payrollPeriod', 'payments'])
                    ->where('payroll_period_id', $payrollPeriod->id)
                    ->where('employee_id', $employeeId)
                    ->whereIn('status', ['approved', 'paid'])
                    ->latest('id')
                    ->first();

                if ($payrollRun) {
                    [$earnings, $deductions, $employerContributions] = $this->partitionRunComponents($payrollRun->id);
                }
            }
        }

        $years = range(now()->year - 5, now()->year + 1);

        return view(
            'salary_slip_view.index',
            compact(
                'employees',
                'month',
                'year',
                'years',
                'employeeId',
                'template',
                'payrollPeriod',
                'payrollRun',
                'earnings',
                'deductions',
                'employerContributions'
            )
        );
    }

    public function pdf(PayrollRun $payrollRun)
    {
        $user = Auth::user();

        if (
            !$user->hasAnyRole(['admin', 'accounts']) &&
            $payrollRun->employee_id != $user->id
        ) {
            abort(403, 'Unauthorized Access');
        }

        if (!in_array($payrollRun->status, ['approved', 'paid'], true)) {
            abort(404, 'Salary slip is not available for this payroll run.');
        }

        $payrollRun->load(['employee', 'payrollPeriod', 'payments']);

        [$earnings, $deductions, $employerContributions] = $this->partitionRunComponents($payrollRun->id);

        $template = SalarySlipTemplate::query()
            ->where('is_active', true)
            ->where('is_default', true)
            ->first();

        if (!$template) {
            $calcService = app(PayrollCalculationService::class);
            $companyName = $calcService->stringSetting('PAYROLL_COMPANY_NAME', 'UNIBS');
            $companySubtitle = $calcService->stringSetting('PAYROLL_COMPANY_SUBTITLE', 'Human Resources & Payroll');
            $footerNote = $calcService->stringSetting('PAYROLL_SLIP_FOOTER_NOTE', 'This is a system generated salary slip and does not require a signature.');
            $netSalaryInWords = $calcService->amountInWordsIndian((float) $payrollRun->net_salary);

            $html = view('salary_slip_view.pdf', compact(
                'payrollRun',
                'earnings',
                'deductions',
                'employerContributions',
                'companyName',
                'companySubtitle',
                'footerNote',
                'netSalaryInWords'
            ))->render();
        } else {
            $html = $this->renderTemplateHtml($template->html_content, $payrollRun, $earnings, $deductions, $employerContributions);
        }

        $pdf = Pdf::loadHTML($html);
        $pdf->setPaper('A4', 'portrait');

        $fileName = 'salary-slip-'
            . $payrollRun->employee_id
            . '-'
            . $payrollRun->id
            . '-'
            . Str::uuid()
            . '.pdf';

        $tempPath = storage_path('app/' . $fileName);
        file_put_contents($tempPath, $pdf->output());

        $file = new UploadedFile(
            $tempPath,
            $fileName,
            'application/pdf',
            null,
            true
        );

        $this->fileUploadService->upload($file, 'salary-slips');

        @unlink($tempPath);

        return $pdf->download($fileName);
    }

    /**
     * Render dynamic template HTML cleanly for both Web preview and PDF.
     */
    public function renderTemplateHtml(
        string $html,
        PayrollRun $payrollRun,
        Collection $earnings,
        Collection $deductions,
        Collection $employerContributions
    ): string {
        $grossSalary = (float) $payrollRun->gross_earnings;
        $totalDeductions = (float) $payrollRun->total_deductions;
        $netSalary = (float) $payrollRun->net_salary;

        $basicSalary = $this->findComponentAmount($earnings, ['basic', 'basic salary']);
        $hra = $this->findComponentAmount($earnings, ['hra', 'house rent allowance']);
        $specialAllowance = $this->findComponentAmount($earnings, ['special allowance']);

        $otherAllowances = $earnings->filter(function ($row) {
            $name = strtolower(trim($row->component->component_name ?? ''));
            return !in_array($name, ['basic', 'basic salary', 'hra', 'house rent allowance'], true);
        })->sum('amount');

        $pf = $this->findComponentAmount($deductions, ['pf', 'epf', 'employee epf', 'employee pf']);
        $esi = $this->findComponentAmount($deductions, ['esi', 'esi employee', 'employee esi']);
        $professionalTax = $this->findComponentAmount($deductions, ['professional tax', 'pt']);
        $tds = $this->findComponentAmount($deductions, ['tds']);
        $otherDeductions = $deductions->filter(function ($row) {
            $name = strtolower(trim($row->component->component_name ?? ''));
            return !in_array($name, ['pf', 'epf', 'employee epf', 'employee pf', 'esi', 'esi employee', 'employee esi', 'professional tax', 'pt', 'tds'], true);
        })->sum('amount');

        $employerEpf = (float) ($payrollRun->employer_epf ?? 0) ?: $this->findComponentAmount($employerContributions, ['employer epf', 'employer pf']);
        $employerEsi = (float) ($payrollRun->employer_esi ?? 0) ?: $this->findComponentAmount($employerContributions, ['employer esi']);
        $employerContribTotal = (float) ($payrollRun->employer_contributions_total ?? 0) ?: round($employerEpf + $employerEsi, 2);

        $employeeName = $payrollRun->employee?->name ?? '-';
        $employeeId = $payrollRun->employee_id;
        $department = $payrollRun->employee?->department?->name ?? ($payrollRun->employee?->team?->name ?? '-');
        $designation = $payrollRun->employee?->designation?->name ?? '-';

        $payPeriod = '-';
        if ($payrollRun->payrollPeriod?->payroll_month && $payrollRun->payrollPeriod?->payroll_year) {
            $periodStart = Carbon::create(
                (int) $payrollRun->payrollPeriod->payroll_year,
                (int) $payrollRun->payrollPeriod->payroll_month,
                1
            )->startOfDay();
            $periodEnd = $periodStart->copy()->endOfMonth();
            $payPeriod = $periodStart->format('d M Y') . ' - ' . $periodEnd->format('d M Y');
        }

        $paymentDate = '-';
        $payment = $payrollRun->payments->first();
        if ($payment?->payment_date) {
            $paymentDate = Carbon::parse($payment->payment_date)->format('d M Y');
        } elseif ($payrollRun->payrollPeriod?->period_end) {
            $paymentDate = Carbon::parse($payrollRun->payrollPeriod->period_end)->format('d M Y');
        }

        $calcService = app(PayrollCalculationService::class);

        $replacements = [
            'company_name' => $calcService->stringSetting('PAYROLL_COMPANY_NAME', 'UNIBS'),
            'company_subtitle' => $calcService->stringSetting('PAYROLL_COMPANY_SUBTITLE', 'Human Resources & Payroll'),
            'slip_footer_note' => $calcService->stringSetting('PAYROLL_SLIP_FOOTER_NOTE', 'This is a system generated salary slip and does not require a signature.'),
            'net_salary_in_words' => $calcService->amountInWordsIndian($netSalary),
            'employee_name' => $employeeName,
            'employee_id' => $employeeId,
            'department' => $department,
            'designation' => $designation,
            'pay_period' => $payPeriod,
            'payment_date' => $paymentDate,
            'working_days' => number_format((float) $payrollRun->working_days, 2),
            'present_days' => number_format((float) $payrollRun->present_days, 2),
            'paid_leave_days' => number_format((float) ($payrollRun->paid_leave_days ?? 0), 2),
            'unpaid_leave_days' => number_format((float) ($payrollRun->unpaid_leave_days ?? 0), 2),
            'weekly_off_days' => number_format((float) ($payrollRun->weekly_off_days ?? 0), 2),
            'holiday_days' => number_format((float) ($payrollRun->holiday_days ?? 0), 2),
            'paid_days' => number_format((float) $payrollRun->paid_days, 2),
            'lop_days' => number_format((float) $payrollRun->lop_days, 2),
            'basic_salary' => number_format((float) $basicSalary, 2),
            'hra' => number_format((float) $hra, 2),
            'special_allowance' => number_format((float) $specialAllowance, 2),
            'other_allowances' => number_format((float) $otherAllowances, 2),
            'gross_salary' => number_format((float) $grossSalary, 2),
            'gross_earnings' => number_format((float) $grossSalary, 2),
            'pf' => number_format((float) $pf, 2),
            'esi' => number_format((float) $esi, 2),
            'professional_tax' => number_format((float) $professionalTax, 2),
            'tds' => number_format((float) $tds, 2),
            'other_deductions' => number_format((float) $otherDeductions, 2),
            'total_deductions' => number_format((float) $totalDeductions, 2),
            'net_salary' => number_format((float) $netSalary, 2),
            'ctc_monthly' => number_format((float) ($payrollRun->ctc_monthly ?? ($grossSalary + $employerContribTotal)), 2),
            'ctc_annual' => number_format((float) (($payrollRun->ctc_monthly ?? ($grossSalary + $employerContribTotal)) * 12), 2),
            'employer_epf' => number_format((float) $employerEpf, 2),
            'employer_esi' => number_format((float) $employerEsi, 2),
            'employer_contributions_total' => number_format((float) $employerContribTotal, 2),
        ];

        foreach ($replacements as $key => $value) {
            $html = preg_replace(
                '/\{\{\s*' . preg_quote($key, '/') . '\s*\}\}/',
                e($value),
                $html
            );
        }

        $earningsRowsHtml = $this->buildTableRowsHtml($earnings, 'No earnings found');
        $deductionsRowsHtml = $this->buildTableRowsHtml($deductions, 'No deductions found');
        $employerRowsHtml = $this->buildTableRowsHtml($employerContributions, 'No employer contributions');

        $html = str_replace(
            ['{{earnings}}', '{{deductions}}', '{{employer_contributions}}'],
            [$earningsRowsHtml, $deductionsRowsHtml, $employerRowsHtml],
            $html
        );

        $html = preg_replace_callback(
            '/@forelse\s*\(\s*\$earnings\s+as\s+\$earning\s*\)(.*?)@empty(.*?)@endforelse/s',
            fn ($matches) => $earnings->isEmpty() ? $matches[2] : $earningsRowsHtml,
            $html
        );

        $html = preg_replace_callback(
            '/@forelse\s*\(\s*\$deductions\s+as\s+\$deduction\s*\)(.*?)@empty(.*?)@endforelse/s',
            fn ($matches) => $deductions->isEmpty() ? $matches[2] : $deductionsRowsHtml,
            $html
        );

        $html = preg_replace(
            [
                '/\{\{\s*\$payrollRun->employee->name\s*\}\}/',
                '/\{\{\s*\$payrollRun->employee_id\s*\}\}/',
                '/\{\{\s*\$payrollRun->working_days\s*\}\}/',
                '/\{\{\s*\$payrollRun->present_days\s*\}\}/',
                '/\{\{\s*\$payrollRun->paid_days\s*\}\}/',
                '/\{\{\s*\$payrollRun->lop_days\s*\}\}/',
                '/\{\{\s*--.*?--\s*\}\}/s',
            ],
            [
                e($employeeName),
                e($employeeId),
                e(number_format((float) $payrollRun->working_days, 2)),
                e(number_format((float) $payrollRun->present_days, 2)),
                e(number_format((float) $payrollRun->paid_days, 2)),
                e(number_format((float) $payrollRun->lop_days, 2)),
                '',
            ],
            $html
        );

        return $html;
    }

    private function partitionRunComponents(int $payrollRunId): array
    {
        $components = PayrollRunComponent::query()
            ->with('component')
            ->where('payroll_run_id', $payrollRunId)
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

        return [$earnings, $deductions, $employerContributions];
    }

    private function findComponentAmount(Collection $rows, array $aliases): float
    {
        $match = $rows->first(function ($row) use ($aliases) {
            $name = strtolower(trim($row->component->component_name ?? ''));
            return in_array($name, $aliases, true);
        });

        return (float) ($match?->amount ?? 0);
    }

    private function buildTableRowsHtml(Collection $rows, string $emptyText): string
    {
        if ($rows->isEmpty()) {
            return '<tr><td colspan="2" style="padding: 6px; text-align: center;">' . e($emptyText) . '</td></tr>';
        }

        $html = '';
        foreach ($rows as $row) {
            $html .= '<tr>'
                . '<td style="padding: 6px;">' . e($row->component->component_name ?? '-') . '</td>'
                . '<td style="padding: 6px; text-align: right;">₹' . number_format((float) $row->amount, 2) . '</td>'
                . '</tr>';
        }

        return $html;
    }
}
