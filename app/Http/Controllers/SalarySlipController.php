<?php

namespace App\Http\Controllers;

use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunComponent;
use App\Models\SalarySlipTemplate;
use App\Models\User;
use App\Services\FileUploadService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SalarySlipController extends Controller
{
    // File upload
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

        if ($user->hasAnyRole(['admin', 'accounts'])) {
            $employeeId = $request->input('employee_id');
        } else {
            $employeeId = $user->id;
        }

        $payrollPeriod = null;
        $payrollRun = null;
        $earnings = collect();
        $deductions = collect();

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
                    $components = PayrollRunComponent::query()
                        ->where('payroll_run_id', $payrollRun->id)
                        ->orderBy('id')
                        ->get();

                    $earnings = $components->where('component_type', 'earning');
                    $deductions = $components->where('component_type', 'deduction');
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
                'deductions'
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

        $payrollRun->load([
            'employee',
            'payrollPeriod',
            'payments',
        ]);

        $components = PayrollRunComponent::query()
            ->where('payroll_run_id', $payrollRun->id)
            ->orderBy('id')
            ->get();

        $earnings = $components->where('component_type', 'earning');
        $deductions = $components->where('component_type', 'deduction');

        $template = SalarySlipTemplate::query()
            ->where('is_active', true)
            ->where('is_default', true)
            ->first();

        if (!$template) {
            abort(404, 'No active default salary slip template found.');
        }

        $grossSalary = (float) $payrollRun->gross_earnings;
        $totalDeductions = (float) $payrollRun->total_deductions;
        $netSalary = (float) $payrollRun->net_salary;

        $basicSalary = $earnings->firstWhere('component_name', 'Basic Salary')?->amount ?? 0;
        $hra = $earnings->firstWhere('component_name', 'HRA')?->amount ?? 0;

        $otherAllowances = $earnings->filter(function ($component) {
            return !in_array(
                strtolower(trim($component->component_name)),
                ['basic salary', 'hra'],
                true
            );
        })->sum('amount');

        $pf = $deductions->firstWhere('component_name', 'PF')?->amount ?? 0;
        $esi = $deductions->firstWhere('component_name', 'ESI')?->amount ?? 0;
        $professionalTax = $deductions->firstWhere('component_name', 'Professional Tax')?->amount ?? 0;

        $employeeName = $payrollRun->employee?->name ?? '-';
        $employeeId = $payrollRun->employee_id;
        $department = $payrollRun->employee?->department?->name ?? '-';
        $designation = $payrollRun->employee?->designation?->name ?? '-';

        $payPeriod = '-';

        if (
            $payrollRun->payrollPeriod &&
            $payrollRun->payrollPeriod->period_start &&
            $payrollRun->payrollPeriod->period_end
        ) {
            $payPeriod =
                Carbon::parse($payrollRun->payrollPeriod->period_start)->format('d M Y')
                . ' - ' .
                Carbon::parse($payrollRun->payrollPeriod->period_end)->format('d M Y');
        }

        $paymentDate = '-';
        $payment = $payrollRun->payments->first();

        if ($payment?->payment_date) {
            $paymentDate = Carbon::parse($payment->payment_date)->format('d M Y');
        } elseif (
            $payrollRun->payrollPeriod &&
            $payrollRun->payrollPeriod->period_end
        ) {
            $paymentDate = Carbon::parse($payrollRun->payrollPeriod->period_end)->format('d M Y');
        }

        $html = $template->html_content;

        $replacements = [
            'employee_name' => $employeeName,
            'employee_id' => $employeeId,
            'department' => $department,
            'designation' => $designation,
            'pay_period' => $payPeriod,
            'payment_date' => $paymentDate,
            'working_days' => number_format((float) $payrollRun->working_days, 2),
            'present_days' => number_format((float) $payrollRun->present_days, 2),
            'paid_days' => number_format((float) $payrollRun->paid_days, 2),
            'lop_days' => number_format((float) $payrollRun->lop_days, 2),
            'basic_salary' => number_format((float) $basicSalary, 2),
            'hra' => number_format((float) $hra, 2),
            'other_allowances' => number_format((float) $otherAllowances, 2),
            'gross_salary' => number_format((float) $grossSalary, 2),
            'pf' => number_format((float) $pf, 2),
            'esi' => number_format((float) $esi, 2),
            'professional_tax' => number_format((float) $professionalTax, 2),
            'total_deductions' => number_format((float) $totalDeductions, 2),
            'net_salary' => number_format((float) $netSalary, 2),
        ];

        foreach ($replacements as $key => $value) {
            $html = preg_replace(
                '/\{\{\s*' . preg_quote($key, '/') . '\s*\}\}/',
                e($value),
                $html
            );
        }

        $html = preg_replace_callback(
            '/@forelse\s*\(\s*\$earnings\s+as\s+\$earning\s*\)(.*?)@empty(.*?)@endforelse/s',
            function ($matches) use ($earnings) {
                if ($earnings->isEmpty()) {
                    return $matches[2];
                }

                $rows = '';

                foreach ($earnings as $earning) {
                    $rows .= '
                        <tr>
                            <td style="padding: 6px;">
                                ' . e($earning->component_name) . '
                            </td>
                            <td style="padding: 6px; text-align: right;">
                                ₹' . number_format((float) $earning->amount, 2) . '
                            </td>
                        </tr>
                    ';
                }

                return $rows;
            },
            $html
        );

        $html = preg_replace_callback(
            '/@forelse\s*\(\s*\$deductions\s+as\s+\$deduction\s*\)(.*?)@empty(.*?)@endforelse/s',
            function ($matches) use ($deductions) {
                if ($deductions->isEmpty()) {
                    return $matches[2];
                }

                $rows = '';

                foreach ($deductions as $deduction) {
                    $rows .= '
                        <tr>
                            <td style="padding: 6px;">
                                ' . e($deduction->component_name) . '
                            </td>
                            <td style="padding: 6px; text-align: right;">
                                ₹' . number_format((float) $deduction->amount, 2) . '
                            </td>
                        </tr>
                    ';
                }

                return $rows;
            },
            $html
        );

        $html = preg_replace(
            '/\{\{\s*\$payrollRun->employee->name\s*\}\}/',
            e($employeeName),
            $html
        );

        $html = preg_replace(
            '/\{\{\s*\$payrollRun->employee_id\s*\}\}/',
            e($employeeId),
            $html
        );

        $html = preg_replace(
            '/\{\{\s*\$payrollRun->working_days\s*\}\}/',
            e(number_format((float) $payrollRun->working_days, 2)),
            $html
        );

        $html = preg_replace(
            '/\{\{\s*\$payrollRun->present_days\s*\}\}/',
            e(number_format((float) $payrollRun->present_days, 2)),
            $html
        );

        $html = preg_replace(
            '/\{\{\s*\$payrollRun->paid_days\s*\}\}/',
            e(number_format((float) $payrollRun->paid_days, 2)),
            $html
        );

        $html = preg_replace(
            '/\{\{\s*\$payrollRun->lop_days\s*\}\}/',
            e(number_format((float) $payrollRun->lop_days, 2)),
            $html
        );

        $html = preg_replace(
            '/\{\{\s*--.*?--\s*\}\}/s',
            '',
            $html
        );

        $pdf = Pdf::loadHTML($html);
        $pdf->setPaper('A4', 'portrait');

        /*
        |--------------------------------------------------------------------------
        | Save PDF using FileUploadService
        |--------------------------------------------------------------------------
        */

        $fileName = 'salary-slip-'
            . $payrollRun->employee_id
            . '-'
            . $payrollRun->id
            . '-'
            . Str::uuid()
            . '.pdf';

        $tempPath = storage_path('app/' . $fileName);

        file_put_contents(
            $tempPath,
            $pdf->output()
        );

        $file = new UploadedFile(
            $tempPath,
            $fileName,
            'application/pdf',
            null,
            true
        );

        $path = $this->fileUploadService->upload(
            $file,
            'salary-slips'
        );

        @unlink($tempPath);

        return $pdf->download($fileName);
    }
}
