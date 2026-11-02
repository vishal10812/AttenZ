<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SalesFollowUpReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $todayFollowUps;
    public $remainingFollowUps;

    /**
     * Create a new message instance.
     *
     * @param mixed $todayFollowUps
     * @param mixed $remainingFollowUps
     */
    public function __construct($todayFollowUps, $remainingFollowUps)
    {
        $this->todayFollowUps = $todayFollowUps;
        $this->remainingFollowUps = $remainingFollowUps;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Daily CRM Sales Follow-up Report - ' . today()->format('d M Y'))
            ->view('emails.sales-follow-up-reminder');
    }
}
