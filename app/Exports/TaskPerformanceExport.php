<?php

namespace App\Exports;

use App\Models\TaskMaster;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class TaskPerformanceExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{

    public function collection()
    {

        return TaskMaster::with('owner')
            ->get()
            ->groupBy('Owner_id')
            ->map(function ($tasks) {


                $total = $tasks->count();


                $completed = $tasks
                    ->where('Status', 'Completed')
                    ->count();



                return [

                    'Owner' =>
                    $tasks->first()->owner->name ?? 'Unassigned',


                    'Total Tasks' =>
                    $total,


                    'Completed Tasks' =>
                    $completed,


                    'Pending Tasks' =>
                    $total - $completed,


                    'Completion Percentage' =>
                    $total > 0
                        ? round(
                            ($completed / $total) * 100,
                            2
                        )
                        : 0,


                    'Estimated Hours' =>
                    $tasks->sum('EstimatedEffort'),


                    'Actual Hours' =>
                    $tasks->sum('ActualEffort'),

                ];
            })
            ->values();
    }



    public function headings(): array
    {
        return [

            'Owner',
            'Total Tasks',
            'Completed Tasks',
            'Pending Tasks',
            'Completion %',
            'Estimated Hours',
            'Actual Hours',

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
