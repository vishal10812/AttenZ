<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Salary Slip</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0 0 5px;
            font-size: 22px;
        }

        .header h4 {
            margin: 0;
            font-size: 15px;
        }

        .period {
            margin-top: 5px;
            font-size: 12px;
        }

        .employee-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .employee-table td {
            padding: 6px;
            border: 1px solid #ddd;
        }

        .salary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .salary-table th,
        .salary-table td {
            border: 1px solid #ccc;
            padding: 8px;
        }

        .salary-table th {
            text-align: left;
        }

        .amount {
            text-align: right;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .total {
            font-weight: bold;
        }

        .net-salary {
            margin-top: 20px;
            border: 2px solid #222;
            padding: 12px;
            text-align: right;
            font-size: 15px;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
        }
    </style>

</head>

<body>

    {{-- Header --}}
    <div class="header">

        <h2>{{ $companyName ?? 'UNIBS' }}</h2>

        @if (!empty($companySubtitle))
            <div style="font-size: 11px; color: #555; margin-bottom: 4px;">{{ $companySubtitle }}</div>
        @endif

        <h4>Salary Slip</h4>

        <div class="period">

            @if ($payrollRun->payrollPeriod)
                @php
                    $pdfPeriodStart = \Carbon\Carbon::create(
                        (int) $payrollRun->payrollPeriod->payroll_year,
                        (int) $payrollRun->payrollPeriod->payroll_month,
                        1,
                    )->startOfDay();
                    $pdfPeriodEnd = $pdfPeriodStart->copy()->endOfMonth();
                @endphp

                {{ $pdfPeriodStart->format('d M Y') }} - {{ $pdfPeriodEnd->format('d M Y') }}
            @endif

        </div>

    </div>


    {{-- Employee Details --}}
    <table class="employee-table">

        <tr>

            <td>
                <strong>Employee Name:</strong>
                {{ $payrollRun->employee->name ?? '-' }}
            </td>

            <td>
                <strong>Employee ID:</strong>
                {{ $payrollRun->employee_id }}
            </td>

        </tr>

        <tr>
            <td>
                <strong>Department:</strong>
                {{ $payrollRun->employee?->department?->name ?? ($payrollRun->employee?->team?->name ?? '-') }}
            </td>
            <td>
                <strong>Designation:</strong>
                {{ $payrollRun->employee?->designation?->name ?? '-' }}
            </td>
        </tr>

        <tr>

            <td>
                <strong>Working Days:</strong>
                {{ $payrollRun->working_days }}
            </td>

            <td>
                <strong>Present Days:</strong>
                {{ $payrollRun->present_days }}
            </td>

        </tr>

        <tr>

            <td>
                <strong>Paid Leave / Holidays / W-Off:</strong>
                {{ $payrollRun->paid_leave_days ?? 0 }} / {{ $payrollRun->holiday_days ?? 0 }} / {{ $payrollRun->weekly_off_days ?? 0 }}
            </td>

            <td>
                <strong>Paid Days / LOP Days:</strong>
                {{ $payrollRun->paid_days }} / {{ $payrollRun->lop_days }}
            </td>

        </tr>

    </table>


    {{-- Earnings & Deductions --}}
    <table class="salary-table">

        <tr>

            {{-- Earnings --}}
            <th width="50%">

                <div class="section-title">
                    Earnings
                </div>

            </th>

            {{-- Deductions --}}
            <th width="50%">

                <div class="section-title">
                    Deductions
                </div>

            </th>

        </tr>


        <tr>

            {{-- Earnings --}}
            <td valign="top">

                <table width="100%" style="border-collapse: collapse;">

                    @forelse($earnings as $earning)
                        <tr>

                            <td style="padding: 6px;">

                                {{ $earning->component->component_name ?? '-' }}

                            </td>

                            <td style="padding: 6px; text-align: right;">

                                ₹{{ number_format($earning->amount, 2) }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="2" style="padding: 6px; text-align: center;">

                                No earnings found

                            </td>

                        </tr>
                    @endforelse

                    <tr>

                        <td style="padding: 8px; font-weight: bold;">

                            Gross Earnings

                        </td>

                        <td style="padding: 8px; text-align: right; font-weight: bold;">

                            ₹{{ number_format($payrollRun->gross_earnings, 2) }}

                        </td>

                    </tr>

                </table>

            </td>


            {{-- Deductions --}}
            <td valign="top">

                <table width="100%" style="border-collapse: collapse;">

                    @forelse($deductions as $deduction)
                        <tr>

                            <td style="padding: 6px;">

                                {{ $deduction->component->component_name ?? '-' }}

                            </td>

                            <td style="padding: 6px; text-align: right;">

                                ₹{{ number_format($deduction->amount, 2) }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="2" style="padding: 6px; text-align: center;">

                                No deductions found

                            </td>

                        </tr>
                    @endforelse

                    <tr>

                        <td style="padding: 8px; font-weight: bold;">

                            Total Deductions

                        </td>

                        <td style="padding: 8px; text-align: right; font-weight: bold;">

                            ₹{{ number_format($payrollRun->total_deductions, 2) }}

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>


    {{-- Net Salary --}}
    <div class="net-salary">

        Net Take-Home Salary:

        ₹{{ number_format($payrollRun->net_salary, 2) }}

        @if (!empty($netSalaryInWords))
            <div style="font-size: 11px; font-weight: normal; color: #444; margin-top: 4px;">
                ({{ $netSalaryInWords }})
            </div>
        @endif

    </div>

    {{-- Informational Employer Contributions / CTC Breakdown --}}
    <table class="employee-table" style="margin-top: 15px;">
        <tr>
            <td colspan="4"><strong>CTC &amp; Employer Contributions (Informational Only — Not Deducted from Take-Home)</strong></td>
        </tr>
        <tr>
            <td><strong>Monthly CTC:</strong> ₹{{ number_format((float) ($payrollRun->ctc_monthly ?? 0), 2) }}</td>
            <td><strong>Employer EPF:</strong> ₹{{ number_format((float) ($payrollRun->employer_epf ?? 0), 2) }}</td>
            <td><strong>Employer ESI:</strong> ₹{{ number_format((float) ($payrollRun->employer_esi ?? 0), 2) }}</td>
            <td><strong>Total Employer Cost:</strong> ₹{{ number_format((float) ($payrollRun->employer_contributions_total ?? 0), 2) }}</td>
        </tr>
    </table>


    {{-- Footer --}}
    <div class="footer">

        {{ $footerNote ?? 'This is a system generated salary slip.' }}

    </div>

</body>

</html>
