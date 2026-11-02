<?php

namespace App\Exports;

use App\Models\TaskMaster;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TaskStartDelayExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{

    public function collection()
    {
        return TaskMaster::with('owner')
            ->get()
            ->map(function ($task) {


                $delay = 0;


                if (
                    $task->PlannedStartDate &&
                    $task->ActualStartDate
                ) {


                    $planned = Carbon::parse(
                        $task->PlannedStartDate
                    )->startOfDay();


                    $actual = Carbon::parse(
                        $task->ActualStartDate
                    )->startOfDay();



                    if ($actual->greaterThan($planned)) {

                        $delay = $planned->diffInDays($actual);
                    }
                }



                return [

                    $task->TaskTitle ?? '-',

                    $task->owner->name ?? 'Unassigned',

                    $task->Status ?? '-',

                    $task->PlannedStartDate ?? '-',

                    $task->ActualStartDate ?? '-',

                    (int)$delay,

                    $task->EstimatedEffort ?? 0,

                    $task->ActualEffort ?? 0,

                    $task->PercentComplete ?? 0,

                ];
            });
    }



    public function headings(): array
    {
        return [

            'Task',
            'Owner',
            'Status',
            'Planned Start Date',
            'Actual Start Date',
            'Start Delay Days',
            'Estimated Effort',
            'Actual Effort',
            'Completion %',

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
                        'rgb' => '198754'
                    ],
                ],

            ],

        ];
    }
}
