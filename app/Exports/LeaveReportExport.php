<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LeaveReportExport implements FromCollection, WithHeadings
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

                'Leave Type' => $report->leaveType->leave_name ?? '',

                'Month' => $report->start_date
                    ? \Carbon\Carbon::parse($report->start_date)->format('F Y')
                    : '',

                'From Date' => $report->start_date
                    ? \Carbon\Carbon::parse($report->start_date)->format('d-M-Y')
                    : '',

                'To Date' => $report->end_date
                    ? \Carbon\Carbon::parse($report->end_date)->format('d-M-Y')
                    : '',

                'Duration' => match ($report->duration) {
                    'full_day' => 'Full Day',
                    'half_day' => 'Half Day',
                    default => $report->duration ?? '',
                },

                'Status' => ucfirst($report->status),

            ];
        });
    }

    public function headings(): array
    {
        return [

            'Employee Name',
            'Leave Type',
            'Month',
            'From Date',
            'To Date',
            'Duration',
            'Status',

        ];
    }
}
