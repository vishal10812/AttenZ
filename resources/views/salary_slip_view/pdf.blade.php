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

        <h2>UNIBS</h2>

        <h4>Salary Slip</h4>

        <div class="period">

            {{ $payrollRun->payrollPeriod->period_start
                ? \Carbon\Carbon::parse($payrollRun->payrollPeriod->period_start)->format('d M Y')
                : '' }}

            -

            {{ $payrollRun->payrollPeriod->period_end
                ? \Carbon\Carbon::parse($payrollRun->payrollPeriod->period_end)->format('d M Y')
                : '' }}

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
                <strong>Paid Days:</strong>
                {{ $payrollRun->paid_days }}
            </td>

            <td>
                <strong>LOP Days:</strong>
                {{ $payrollRun->lop_days }}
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

                                {{ $earning->component_name }}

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

                                {{ $deduction->component_name }}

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

        Net Salary:

        ₹{{ number_format($payrollRun->net_salary, 2) }}

    </div>


    {{-- Footer --}}
    <div class="footer">

        This is a system generated salary slip.

    </div>

</body>

</html>
