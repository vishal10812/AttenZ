<?php

namespace App\Http\Controllers;

use App\Services\TicketEmailService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TicketInboundEmailController extends Controller
{
    protected TicketEmailService $emailService;

    public function __construct(TicketEmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    /**
     * Webhook endpoint to receive inbound emails from providers
     * (e.g. SendGrid Inbound Parse, Mailgun, Postmark, AWS SES, or custom webhook forwarders).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function handleWebhook(Request $request): JsonResponse
    {
        Log::info('TicketInboundEmailController: Inbound email webhook received.');

        try {
            // Optional tenant client code parameter (header or query or body)
            $clientCode = $request->header('X-Client-Code') ?: $request->input('client_code');
            if ($clientCode) {
                $this->emailService->configureConnection($clientCode);
            }

            // Normalize sender email
            $from = $request->input('from') ?: ($request->input('sender') ?: $request->input('From'));
            $fromEmail = '';
            $fromName = '';

            if (is_string($from)) {
                if (preg_match('/(.*)<(.+)>/', $from, $matches)) {
                    $fromName  = trim($matches[1], " \"'");
                    $fromEmail = trim($matches[2]);
                } else {
                    $fromEmail = trim($from);
                    $fromName  = explode('@', $fromEmail)[0];
                }
            } elseif (is_array($from)) {
                $fromEmail = $from['email'] ?? ($from['address'] ?? '');
                $fromName  = $from['name'] ?? '';
            }

            if (empty($fromEmail)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sender email address is required in webhook payload.',
                ], 422);
            }

            $subject   = $request->input('subject') ?: ($request->input('Subject') ?: '(No Subject)');
            $bodyText  = $request->input('text') ?: ($request->input('body-plain') ?: ($request->input('stripped-text') ?: ''));
            $bodyHtml  = $request->input('html') ?: ($request->input('body-html') ?: ($request->input('stripped-html') ?: null));
            $messageId = $request->input('message-id') ?: ($request->input('Message-Id') ?: null);
            $inReplyTo = $request->input('in-reply-to') ?: ($request->input('In-Reply-To') ?: null);

            // Process uploaded files if sent as multipart form
            $attachments = [];
            if ($request->hasFile('attachments')) {
                foreach ((array) $request->file('attachments') as $file) {
                    $attachments[] = [
                        'name'    => $file->getClientOriginalName(),
                        'content' => file_get_contents($file->getRealPath()),
                        'size'    => $file->getSize(),
                    ];
                }
            }

            $emailData = [
                'from_email'      => $fromEmail,
                'from_name'       => $fromName,
                'subject'         => $subject,
                'body_text'       => $bodyText,
                'body_html'       => $bodyHtml,
                'message_id'      => $messageId,
                'conversation_id' => null,
                'in_reply_to'     => $inReplyTo,
                'attachments'     => $attachments,
            ];

            $result = $this->emailService->processEmailMessage($emailData);

            return response()->json([
                'success' => true,
                'message' => 'Inbound email processed successfully.',
                'result'  => $result,
            ], 200);
        } catch (\Throwable $e) {
            Log::error('TicketInboundEmailController Webhook Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to process inbound email: ' . $e->getMessage(),
            ], 500);
        }
    }
}
