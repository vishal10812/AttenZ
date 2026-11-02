<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;


class TimesheetStatusExport implements FromCollection, WithHeadings
{

    protected $report;
    protected $weeks;


    public function __construct($report,$weeks)
    {
        $this->report = $report;
        $this->weeks = $weeks;
    }



    public function collection()
    {

        $data=[];


        foreach($this->report as $employee)
        {

            $row=[];


            $row[]=$employee['name'];


            foreach($this->weeks as $week)
            {

                $row[] =
                $employee['status'][$week['label']]
                ?? 'Not Submitted';

            }


            $data[]=$row;

        }


        return collect($data);

    }




    public function headings(): array
    {

        $headings=[
            'Employee'
        ];


        foreach($this->weeks as $week)
        {
            $headings[]=$week['label'];
        }


        return $headings;

    }

}