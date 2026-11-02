<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CompOffReportExport implements FromCollection, WithHeadings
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

                'Employee Name' => $report->employee->name ?? '',

                'Month' => \Carbon\Carbon::parse($report->day_worked)->format('F Y'),

                'Day Worked' => \Carbon\Carbon::parse($report->day_worked)->format('d/m/Y'),

                'Reason' => $report->reason,

                'Status' => ucfirst($report->status),

            ];

        });
    }

    public function headings(): array
    {
        return [

            'Employee Name',
            'Month',
            'Day Worked',
            'Reason',
            'Status',

        ];
    }
}