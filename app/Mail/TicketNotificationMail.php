<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Ticket $ticket;
    public string $notificationType;
    public ?string $timeLeft;
    public ?string $customSubject;

    public function __construct(Ticket $ticket, string $notificationType = 'raised', ?string $timeLeft = null, ?string $customSubject = null)
    {
        $this->ticket           = $ticket;
        $this->notificationType = $notificationType;
        $this->timeLeft         = $timeLeft;
        $this->customSubject    = $customSubject;
    }

    public function envelope(): Envelope
    {
        if ($this->customSubject) {
            $subject = $this->customSubject;
        } elseif ($this->notificationType === 'raised') {
            $subject = "[{$this->ticket->ticket_no}] New Ticket Raised: {$this->ticket->subject}";
        } elseif ($this->notificationType === 'sla_warning') {
            $subject = "[SLA Warning] [{$this->ticket->ticket_no}] Response SLA Approaching/Overdue: {$this->ticket->subject}";
        } elseif ($this->notificationType === 'received') {
            $subject = "[{$this->ticket->ticket_no}] Ticket Created via Email: {$this->ticket->subject}";
        } else {
            $subject = "[{$this->ticket->ticket_no}] Ticket Update: {$this->ticket->subject}";
        }

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket_notification_template',
            with: [
                'ticket'           => $this->ticket,
                'notificationType' => $this->notificationType,
                'timeLeft'         => $this->timeLeft,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
