<?php

namespace App\Exports;

use App\Models\TaskMaster;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class TaskExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{

    protected $tasks;


    public function __construct($tasks)
    {
        $this->tasks = $tasks;
    }


    public function collection()
    {
        return $this->tasks->map(function ($task) {

            return [

                $task->TaskID,

                $task->TaskTitle,

                $task->TaskDescription,

                $task->owner->name ?? '',

                $task->Status,

                $task->priority,

                $task->PercentComplete . '%',

                $task->PlannedStartDate
                    ? Carbon::parse($task->PlannedStartDate)->format('d-m-Y')
                    : '',

                $task->PlannedEndDate
                    ? Carbon::parse($task->PlannedEndDate)->format('d-m-Y')
                    : '',

                $task->ActualStartDate
                    ? Carbon::parse($task->ActualStartDate)->format('d-m-Y')
                    : '',

                $task->ActualEndDate
                    ? Carbon::parse($task->ActualEndDate)->format('d-m-Y')
                    : '',


                $task->EstimatedEffort,

                $task->ActualEffort,


                $task->product,

                $task->environment,


                $task->follow_up_needed ? 'Yes' : 'No',


                $task->follow_up_date
                    ? Carbon::parse($task->follow_up_date)->format('d-m-Y')
                    : '',


                $task->follow_up_time,


                $task->created_at
                    ? Carbon::parse($task->created_at)->format('d-m-Y H:i')
                    : '',

            ];
        });
    }



    public function headings(): array
    {
        return [

            'Task ID',
            'Task Title',
            'Description',
            'Owner',
            'Status',
            'Priority',
            'Progress',
            'Planned Start Date',
            'Planned End Date',
            'Actual Start Date',
            'Actual End Date',
            'Estimated Effort',
            'Actual Effort',
            'Product',
            'Environment',
            'Follow Up Needed',
            'Follow Up Date',
            'Follow Up Time',
            'Created Date'

        ];
    }



    public function styles(Worksheet $sheet)
    {

        return [

            1 => [

                'font' => [
                    'bold' => true,
                    'color' => [
                        'rgb' => 'FFFFFF'
                    ],
                ],

                'fill' => [

                    'fillType' => 'solid',

                    'startColor' => [

                        'rgb' => '008000'

                    ]

                ]

            ]

        ];
    }
}
