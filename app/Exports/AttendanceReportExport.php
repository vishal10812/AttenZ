<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AttendanceReportExport implements FromCollection, WithHeadings
{
    protected $reports;

    public function __construct($reports)
    {
        $this->reports = $reports;
    }

    public function collection()
    {
        return collect($this->reports)->map(function ($report) {

            // Shortage Hours ko decimal number mein export karein
            $shortageHours = $report['shortage_hours'] ?? 0;

            if (is_numeric($shortageHours)) {
                $shortageHours = (float) $shortageHours;
            } else {
                $shortageHours = 0.00;
            }

            return [
                'Employee Name' =>
                    $report['employee_name'] ?? '',

                'Month' =>
                    $report['month'] ?? '',

                'Date' =>
                    $report['date'] ?? '',

                'Day' =>
                    !empty($report['date'])
                        ? \Carbon\Carbon::createFromFormat(
                            'd-m-Y',
                            $report['date']
                        )->format('l')
                        : '',

                'Avg Worked Hours' =>
                    $report['avg_worked_hours'] ?? '0h 0m',

                'Punch Hours' =>
                    $report['punch_hours'] ?? '0h 0m',

                'On Duty Hours' =>
                    $report['on_duty_hours'] ?? '0h 0m',

                // Excel mein decimal number
                'Shortage Hours' => $shortageHours,

                'Paid Leave' =>
                    $report['paid_leave'] ?? 'No',

                'Unpaid Leave' =>
                    $report['unpaid_leave'] ?? 'No',

                'Leave Type' =>
                    $report['leave_type'] ?? '-',

                'Leave Days' =>
                    $report['leave_days'] ?? '-',

                'Leave Duration' =>
                    $report['leave_duration'] ?? '-',

                'Holiday' =>
                    $report['holiday'] ?? 'No',

                'Non Working Day' =>
                    $report['non_working_day'] ?? 'No',

                'WFH' =>
                    $report['wfh'] ?? 'No',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Employee Name',
            'Month',
            'Date',
            'Day',
            'Avg Worked Hours',
            'Punch Hours',
            'On Duty Hours',
            'Shortage Hours',
            'Paid Leave',
            'Unpaid Leave',
            'Leave Type',
            'Leave Days',
            'Leave Duration',
            'Holiday',
            'Non Working Day',
            'WFH',
        ];
    }
}