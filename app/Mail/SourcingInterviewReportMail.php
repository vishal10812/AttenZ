<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SourcingInterviewReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $todayInterviews;
    public $otherInterviews;

    /**
     * Create a new message instance.
     */
    public function __construct($todayInterviews, $otherInterviews)
    {
        $this->todayInterviews = $todayInterviews;
        $this->otherInterviews = $otherInterviews;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Daily Sourcing Interview Status Report - ' . now()->format('d-M-Y'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.sourcing_interview_report',
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
