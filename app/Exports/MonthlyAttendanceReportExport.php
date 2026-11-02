<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MonthlyAttendanceReportExport implements FromCollection, WithHeadings
{
    protected $reports;

    public function __construct($reports)
    {
        $this->reports = $reports;
    }

    public function collection()
    {
        return collect($this->reports)->map(function ($report) {

            return [
                'Employee Name' =>
                $report['employee_name'] ?? '',

                'Month' =>
                $report['month'] ?? '',

                'Avg Worked Hours' =>
                $report['avg_worked_hours'] ?? '0h 0m',

                'Paid Leaves' =>
                $report['paid_leaves'] ?? 0,

                'Unpaid Leaves' =>
                $report['unpaid_leaves'] ?? 0,

                'WFH' =>
                $report['wfh'] ?? 0,

                'Total Avg Hours' =>
                $report['total_avg_hours'] ?? '0h 0m',

                'Shortage Hours' =>
                $report['shortage_hours'] ?? '0h 0m',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Employee Name',
            'Month',
            'Avg Worked Hours',
            'Paid Leaves',
            'Unpaid Leaves',
            'WFH',
            'Total Avg Hours',
            'Shortage Hours',
        ];
    }
}