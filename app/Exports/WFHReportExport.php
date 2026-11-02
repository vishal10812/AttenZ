<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class WFHReportExport implements FromCollection, WithHeadings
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

                'Date' => \Carbon\Carbon::parse($report->date)->format('d/m/Y'),

                'Type' => ucfirst(str_replace('_', ' ', $report->type)),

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
            'Type',
            'Reason',
            'Status',

        ];
    }
}