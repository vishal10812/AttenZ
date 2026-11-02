<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TimesheetStatusReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $fileName;


    public function __construct($fileName)
    {
        $this->fileName = $fileName;
    }


    public function build()
    {

        $path = storage_path('app/public/'.$this->fileName);


        return $this->subject('Timesheet Status Report')
            ->view('emails.timesheet_status_report')
            ->attach(
                $path,
                [
                    'as' => $this->fileName,
                    'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                ]
            );

    }
}