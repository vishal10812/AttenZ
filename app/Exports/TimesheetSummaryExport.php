<?php

namespace App\Exports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TimesheetSummaryExport implements FromCollection, WithHeadings
{
    protected $reports;

    public function __construct($reports)
    {
        $this->reports = $reports;
    }

    public function collection()
    {
        $data = [];

        foreach ($this->reports as $entry) {

            $data[] = [

                // Employee
                $entry->timesheet->user->name ?? '-',

                // Month
                $entry->work_date
                    ? Carbon::parse($entry->work_date)->format('F')
                    : '-',

                // Date
                $entry->work_date
                    ? Carbon::parse($entry->work_date)->format('d-M-Y')
                    : '-',

                // Project
                $entry->subActivity->project->name ?? '-',

                // Activity
                $entry->subActivity->activity->name ?? '-',

                // Sub Activity
                $entry->subActivity->name ?? '-',

                // Customer
                $entry->customer->customer ?? '-',

                // Reference ID
                $entry->request_id ?? '-',

                // Hours
                (int) ($entry->hours ?? 0),

                // Minutes
                (int) ($entry->minutes ?? 0),

                // Total Time
                number_format((float) ($entry->total_time ?? 0), 2),

                // Remarks
                $entry->remarks ?? '-',

                // Status
                ucfirst($entry->timesheet->status ?? '-'),
            ];
        }

        return collect($data);
    }

    public function headings(): array
    {
        return [
            'Employee',
            'Month',
            'Date',
            'Project',
            'Activity',
            'Sub Activity',
            'Customer',
            'Reference ID',
            'Hours',
            'Minutes',
            'Total Time',
            'Remarks',
            'Status',
        ];
    }
}
