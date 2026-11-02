<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TimesheetSummaryReportMail extends Mailable
{
    use Queueable, SerializesModels;


    public $fileName;


    public function __construct($fileName)
    {
        $this->fileName = $fileName;
    }



    public function build()
    {
        return $this->subject('Timesheet Summary Report')
            ->view('emails.timesheet_summary_report')
            ->attach(
                storage_path('app/public/' . $this->fileName),
                [
                    'as' => $this->fileName,
                    'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                ]
            );
    }
}