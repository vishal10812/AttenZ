<?php

namespace App\Exports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OnDutyReportExport implements FromCollection, WithHeadings
{
    protected $reports;

    public function __construct($reports)
    {
        $this->reports = $reports;
    }

    public function collection()
    {
        return collect($this->reports)->map(function ($report) {

            $start = Carbon::parse($report->start_time);
            $end = Carbon::parse($report->end_time);

            return [

                'Employee Name' => $report->employee->name ?? '',

                'Date' => Carbon::parse($report->date)->format('d/m/Y'),

                'Start Time' => $start->format('h:i A'),

                'End Time' => $end->format('h:i A'),

                'Duration' => $start->diff($end)->format('%h Hour %i Min'),

                'Reason' => $report->reason,

                'Status' => ucfirst($report->status),

            ];
        });
    }

    public function headings(): array
    {
        return [

            'Employee Name',
            'Date',
            'Start Time',
            'End Time',
            'Duration',
            'Reason',
            'Status',

        ];
    }
}