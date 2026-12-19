<?php

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PayrollRegisterExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(protected Collection $payrollRuns)
    {
    }

    public function collection(): Collection
    {
        return $this->payrollRuns->map(function ($run) {
            $periodLabel = $run->payrollPeriod
                ? Carbon::create($run->payrollPeriod->payroll_year, $run->payrollPeriod->payroll_month, 1)->format('M Y')
                : '-';

            $payment = $run->payments->first();

            return [
                'Run ID' => $run->id,
                'Period' => $periodLabel,
                'Employee ID' => $run->employee_id,
                'Employee Name' => $run->employee?->name ?? '-',
                'Working Days' => (float) $run->working_days,
                'Present Days' => (float) $run->present_days,
                'Paid Leave Days' => (float) ($run->paid_leave_days ?? 0),
                'Holiday Days' => (float) ($run->holiday_days ?? 0),
                'Weekly Off Days' => (float) ($run->weekly_off_days ?? 0),
                'Paid Days' => (float) $run->paid_days,
                'LOP Days' => (float) $run->lop_days,
                'Monthly CTC' => (float) ($run->ctc_monthly ?? 0),
                'Gross Earnings' => (float) $run->gross_earnings,
                'Employer EPF' => (float) ($run->employer_epf ?? 0),
                'Employer ESI' => (float) ($run->employer_esi ?? 0),
                'Employer Cost Total' => (float) ($run->employer_contributions_total ?? 0),
                'Total Deductions' => (float) $run->total_deductions,
                'Net Salary' => (float) $run->net_salary,
                'Payable Salary' => (float) $run->payable_salary,
                'Status' => ucfirst((string) $run->status),
                'Payment Mode' => $payment?->payment_mode ?? '-',
                'UTR / Reference' => $payment?->utr_number ?? '-',
                'Payment Date' => $payment?->payment_date ? Carbon::parse($payment->payment_date)->format('Y-m-d') : '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Run ID',
            'Period',
            'Employee ID',
            'Employee Name',
            'Working Days',
            'Present Days',
            'Paid Leave Days',
            'Holiday Days',
            'Weekly Off Days',
            'Paid Days',
            'LOP Days',
            'Monthly CTC',
            'Gross Earnings',
            'Employer EPF',
            'Employer ESI',
            'Employer Cost Total',
            'Total Deductions',
            'Net Salary',
            'Payable Salary',
            'Status',
            'Payment Mode',
            'UTR / Reference',
            'Payment Date',
        ];
    }
}
