<?php

namespace App\Exports;

use App\Models\TaskMaster;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TaskDelayExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return TaskMaster::with('owner')
            ->get()
            ->filter(function ($task) {

                // Skip task if Planned End Date is empty
                if (!$task->PlannedEndDate) {
                    return false;
                }

                $plannedEndDate = Carbon::parse(
                    $task->PlannedEndDate
                );

                // If Actual End Date exists
                if ($task->ActualEndDate) {

                    $actualEndDate = Carbon::parse(
                        $task->ActualEndDate
                    );

                    return $actualEndDate->greaterThan(
                        $plannedEndDate
                    );
                }

                // If Actual End Date is empty,
                // check whether Planned End Date has passed
                return now()->greaterThan(
                    $plannedEndDate
                );
            })
            ->map(function ($task) {

                $delayDays = 0;

                // Safety check
                if (!$task->PlannedEndDate) {

                    return [
                        $task->TaskTitle,
                        $task->owner->name ?? 'Unassigned',
                        $task->Status,
                        $task->priority,
                        '-',
                        $task->ActualEndDate ?? '-',
                        0,
                    ];
                }

                $plannedEndDate = Carbon::parse(
                    $task->PlannedEndDate
                );

                // Completed task
                if ($task->ActualEndDate) {

                    $actualEndDate = Carbon::parse(
                        $task->ActualEndDate
                    );

                    if ($actualEndDate->greaterThan($plannedEndDate)) {

                        $delayDays = $plannedEndDate->diffInDays(
                            $actualEndDate
                        );
                    }
                } else {

                    // Task is not completed
                    if (now()->greaterThan($plannedEndDate)) {

                        $delayDays = $plannedEndDate->diffInDays(
                            now()
                        );
                    }
                }

                return [

                    $task->TaskTitle,

                    $task->owner->name ?? 'Unassigned',

                    $task->Status,

                    $task->priority,

                    $task->PlannedEndDate,

                    $task->ActualEndDate ?? '-',

                    (int) $delayDays,

                ];
            });
    }


    public function headings(): array
    {
        return [

            'Task',
            'Owner',
            'Status',
            'Priority',
            'Planned End Date',
            'Actual End Date',
            'Delay Days',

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