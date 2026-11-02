<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ticket Notification</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">

    @if($notificationType === 'raised')
        <h2 style="color: #2c3e50;">New Ticket Raised</h2>
        <p>Dear L1 Support Team,</p>
        <p>A new support ticket has been raised and assigned to your queue. Please review and assign it accordingly.</p>
    @elseif($notificationType === 'received')
        <h2 style="color: #27ae60;">Ticket Received & Created</h2>
        <p>Dear {{ $ticket->requester_name }},</p>
        <p>Thank you for reaching out. We have received your email and generated a support ticket. Our team is reviewing it and will respond according to our service level agreement.</p>
    @else
        <h2 style="color: #e74c3c;">SLA Response Warning Alert</h2>
        <p>Dear L1 Support Team,</p>
        <p>This is a warning alert that the following ticket remains <strong>unassigned</strong>. The SLA response deadline is approaching or has passed.</p>
        <p style="font-size: 16px; color: #d35400; font-weight: bold;">
            Time remaining for response: {{ $timeLeft }}
        </p>
    @endif

    <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; border-color: #ddd; width: 100%; max-width: 600px; margin-top: 15px; margin-bottom: 20px;">
        <tr>
            <th align="left" style="background-color: #f8f9fa; width: 35%;">Ticket Number</th>
            <td style="font-weight: bold; font-family: monospace;">{{ $ticket->ticket_no }}</td>
        </tr>
        <tr>
            <th align="left" style="background-color: #f8f9fa;">Subject</th>
            <td>{{ $ticket->subject }}</td>
        </tr>
        <tr>
            <th align="left" style="background-color: #f8f9fa;">Requester</th>
            <td>{{ $ticket->requester_name }} ({{ $ticket->requester_email }})</td>
        </tr>
        <tr>
            <th align="left" style="background-color: #f8f9fa;">Type</th>
            <td>{{ $ticket->ticket_type }}</td>
        </tr>
        <tr>
            <th align="left" style="background-color: #f8f9fa;">Priority</th>
            <td>
                <span style="padding: 3px 8px; border-radius: 4px; font-weight: bold; font-size: 12px;
                    @if($ticket->priority === 'Critical') background-color: #fde8e8; color: #9b1c1c;
                    @elseif($ticket->priority === 'High') background-color: #fdf6b2; color: #723b11;
                    @elseif($ticket->priority === 'Medium') background-color: #e1effe; color: #1e429f;
                    @else background-color: #f3f4f6; color: #374151;
                    @endif border: 1px solid #ddd;">
                    {{ $ticket->priority }}
                </span>
            </td>
        </tr>
        <tr>
            <th align="left" style="background-color: #f8f9fa;">Created At</th>
            <td>{{ $ticket->created_at->format('d-M-Y H:i') }}</td>
        </tr>
        @if($ticket->response_due_at)
            <tr>
                <th align="left" style="background-color: #f8f9fa;">Response Due At</th>
                <td>{{ \Carbon\Carbon::parse($ticket->response_due_at)->format('d-M-Y H:i') }}</td>
            </tr>
        @endif
    </table>

    <p>
        Please visit the <a href="{{ route('tickets.show', $ticket->id) }}" style="color: #3498db; text-decoration: none; font-weight: bold;">Tools Portal</a> to review and assign this ticket.
    </p>

    <hr style="border: 0; border-top: 1px solid #eee; margin-top: 30px;">
    <p style="font-size: 12px; color: #777;">
        Regards,<br>
        {{ config('app.name') }} IT Helpdesk
    </p>
</body>
</html>
