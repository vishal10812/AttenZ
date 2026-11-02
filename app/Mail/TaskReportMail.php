<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TaskReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $filePath;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
    }


    public function build()
    {


//    dd($this->filePath);
        return $this
            ->subject('Task Completion Delay Report')
            ->view('emails.task_report')
            ->attach(
                $this->filePath,
                [
                    'as' => 'Task_Completion_Delay_Report.xlsx',
                    'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                ]
            );
    }
}
