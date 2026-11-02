<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use App\Models\Ticket;
use App\Models\TicketConversation;
use App\Models\SupportGroup;
use App\Models\SlaPolicy;
use App\Models\TicketActivityLog;
use App\Models\TicketAttachment;
use App\Models\User;
use App\Models\ToolsMaster;
use GuzzleHttp\Client;

class ProcessGraphEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $messageId;
    protected $clientCode;

    public function __construct(string $messageId, string $clientCode)
    {
        $this->messageId = $messageId;
        $this->clientCode = $clientCode;
    }

    public function handle()
    {
        Log::info("ProcessGraphEmailJob started for Message ID: {$this->messageId} and Client: {$this->clientCode}");

        // 1. Configure tenant database dynamically
        if ($this->clientCode && $this->clientCode !== 'fallback') {
            try {
                $tenantService = app(\App\Services\TenantService::class);
                $masterToken = $tenantService->getAccessToken($this->clientCode);
                $tenant = $tenantService->getTenantConfig($this->clientCode, $masterToken);
                $tenantService->configureTenant($tenant);
            } catch (\Throwable $e) {
                Log::error("ProcessGraphEmailJob Database Override Error: " . $e->getMessage());
                $this->release(30);
                return;
            }
        } else {
            try {
                $currentDb = DB::connection()->getDatabaseName();
                if (strpos($currentDb, '_tools') !== false) {
                    $tenantDb = str_replace('_tools', '_unione', $currentDb);
                    $masterConfig = config('database.connections.mysql');
                    $tenantUser = str_replace('_tools', '_unione', $masterConfig['username'] ?? '');

                    $masterConfig['database'] = $tenantDb;
                    if (!empty($tenantUser)) {
                        $masterConfig['username'] = $tenantUser;
                    }

                    config(['database.connections.mysql' => $masterConfig]);
                    config(['database.connections.tenant' => $masterConfig]);
                    DB::purge('mysql');
                    DB::reconnect('mysql');
                    DB::purge('tenant');
                    DB::reconnect('tenant');
                    DB::setDefaultConnection('mysql');
                }
            } catch (\Throwable $e) {
                Log::error("ProcessGraphEmailJob Fallback Routing Error: " . $e->getMessage());
            }
        }

        // 2. Load Tools Master settings
        $config = ToolsMaster::first();
        $targetMail = !empty($config?->service_desk_email) ? trim($config->service_desk_email) : null;
        if (!$config || !$targetMail) {
            Log::warning("ProcessGraphEmailJob: service_desk_email is not configured in sys_config for client: {$this->clientCode}. Skipping ticket creation.");
            return;
        }

        // 3. Check for duplicate ticket based on email_message_id
        if (Ticket::where('email_message_id', $this->messageId)->exists()) {
            Log::info("ProcessGraphEmailJob Info: Ticket already exists for email {$this->messageId}. Skipping.");
            return;
        }

        if (TicketActivityLog::where('remarks', 'like', "%{$this->messageId}%")->exists()) {
            Log::info("ProcessGraphEmailJob Info: Reply already recorded for email {$this->messageId}. Skipping.");
            return;
        }

        // 4. Fetch email details from Microsoft Graph
        try {
            $accessToken = $this->getGraphAccessToken($config);
            $messageData = $this->fetchEmailFromGraph($config, $accessToken);
            if (!$messageData) {
                return;
            }

            $subject = $messageData['subject'] ?? 'No Subject';
            $body = $this->parseEmailBody($messageData);
            $senderEmail = $messageData['from']['emailAddress']['address'] ?? null;
            $senderName = $messageData['from']['emailAddress']['name'] ?? $senderEmail;
            $conversationThreadId = $messageData['conversationId'] ?? null;

            if (!$senderEmail) {
                Log::warning("ProcessGraphEmailJob Warning: Email lacks sender address: {$this->messageId}");
                return;
            }

            // Verify message was addressed to service_desk_email (no fallback)
            $recipients = [];
            foreach ($messageData['toRecipients'] ?? [] as $to) {
                if (!empty($to['emailAddress']['address'])) {
                    $recipients[] = strtolower(trim($to['emailAddress']['address']));
                }
            }
            foreach ($messageData['ccRecipients'] ?? [] as $cc) {
                if (!empty($cc['emailAddress']['address'])) {
                    $recipients[] = strtolower(trim($cc['emailAddress']['address']));
                }
            }

            if (!in_array(strtolower($targetMail), $recipients)) {
                Log::info("ProcessGraphEmailJob: Email {$this->messageId} was not addressed to service_desk_email ({$targetMail}). Recipients: " . implode(', ', $recipients) . ". Skipping ticket creation.");
                $this->markGraphMessageAsRead($config, $accessToken);
                return;
            }

            // Skip automated notifications, loopback, bounce/NDR emails
            if (
                str_starts_with($subject, 'New Ticket Raised:') ||
                str_starts_with($subject, 'SLA Response Warning:') ||
                str_starts_with($subject, 'Undeliverable:') ||
                str_starts_with($subject, 'Delivery Status Notification') ||
                str_starts_with($subject, 'Automatic reply:') ||
                str_starts_with($subject, 'Auto-Response:') ||
                stripos($senderEmail, 'postmaster') !== false ||
                stripos($senderEmail, 'mailer-daemon') !== false ||
                stripos($senderEmail, 'MicrosoftExchange') !== false
            ) {
                Log::info("ProcessGraphEmailJob: Skipping automated/bounce email with subject '{$subject}'");
                $this->markGraphMessageAsRead($config, $accessToken);
                return;
            }

            // 5. Check if this is a reply to an existing ticket
            $existingTicket = $this->findExistingTicket($subject, $conversationThreadId);

            if ($existingTicket) {
                // Add reply to existing ticket
                $this->addReplyToExistingTicket($existingTicket, $body, $senderEmail, $senderName, $messageData, $config, $accessToken);
            } else {
                // Create new ticket
                $ticket = $this->createTicketFromEmail($subject, $body, $senderEmail, $senderName, $conversationThreadId, $config);
                if ($ticket && ($messageData['hasAttachments'] ?? false)) {
                    $this->fetchGraphAttachments($config, $accessToken, $ticket);
                }
            }

            // 6. Mark message as read
            $this->markGraphMessageAsRead($config, $accessToken);

        } catch (\Throwable $e) {
            Log::error("ProcessGraphEmailJob Exception: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            $this->fail($e);
        }
    }

    /**
     * Parse and clean HTML email body into clean, structured plain text.
     */
    protected function parseEmailBody(array $messageData): string
    {
        $contentType = strtolower($messageData['body']['contentType'] ?? 'html');
        $content = $messageData['body']['content'] ?? ($messageData['bodyPreview'] ?? '');

        if ($contentType === 'html' || strpos($content, '<html') !== false || strpos($content, '<p') !== false || strpos($content, '<table') !== false) {
            // 1. Remove <head>, <style>, and <script> tags
            $content = preg_replace('/<head[^>]*>[\s\S]*?<\/head>/i', '', $content);
            $content = preg_replace('/<style[^>]*>[\s\S]*?<\/style>/i', '', $content);
            $content = preg_replace('/<script[^>]*>[\s\S]*?<\/script>/i', '', $content);

            // 2. Convert common HTML block elements to line breaks and spacing
            $content = preg_replace('/<br\s*\/?>/i', "\n", $content);
            $content = preg_replace('/<\/(p|div|h[1-6]|li)>/i', "\n\n", $content);
            $content = preg_replace('/<\/tr>/i', "\n", $content);
            $content = preg_replace('/<(th|td)[^>]*>/i', "  ", $content);
            $content = preg_replace('/<\/(th|td)>/i', "  ", $content);

                // 3. Strip all remaining HTML tags
                $content = strip_tags($content);

                // 4. Decode HTML entities (e.g. &nbsp;, &amp;, &lt;, &gt;)
                $content = html_entity_decode($content, ENT_QUOTES | ENT_HTML5, 'UTF-8');

                // 5. Clean up excessive whitespace and extra newlines
                $content = preg_replace("/[ \t]+/", " ", $content);
                $content = preg_replace("/\n\s*\n\s*\n+/", "\n\n", $content);
                $content = trim($content);
                }

                return $content;
                }

                protected function findExistingTicket($subject, $conversationThreadId)
                {
                // 1. Match ticket number in subject (e.g. TKT-6A84497C233EC)
                if (preg_match('/(TKT-[A-Z0-9]+)/i', $subject, $matches)) {
                $ticketNo = strtoupper($matches[1]);
                $ticket = Ticket::where('ticket_no', $ticketNo)->first();
                if ($ticket) {
                return $ticket;
                }
                }

                // 2. Match conversation thread ID
                if (!empty($conversationThreadId) && Schema::hasColumn('tickets', 'email_thread_id')) {
                $ticket = Ticket::where('email_thread_id', $conversationThreadId)->first();
                if ($ticket) {
                return $ticket;
                }
                }

                return null;
                }

                protected function addReplyToExistingTicket($ticket, $body, $senderEmail, $senderName, $messageData,
                $config, $accessToken)
                {
                $user = User::where('email', $senderEmail)->first();
                $userId = $user ? $user->id : null;

                $conversationData = [
                'ticket_id' => $ticket->id,
                'message' => $body,
                ];

                if (Schema::hasColumn('ticket_conversations', 'user_id')) {
                $conversationData['user_id'] = $userId;
                } elseif (Schema::hasColumn('ticket_conversations', 'sender_id')) {
                $conversationData['sender_id'] = $userId;
                }

                if (Schema::hasColumn('ticket_conversations', 'sender_name')) {
                $conversationData['sender_name'] = $senderName;
                }

                if (Schema::hasColumn('ticket_conversations', 'sender_email')) {
                $conversationData['sender_email'] = $senderEmail;
                }

                if (Schema::hasColumn('ticket_conversations', 'is_internal')) {
                $conversationData['is_internal'] = 0;
                }

                if (Schema::hasColumn('ticket_conversations', 'email_message_id')) {
                $conversationData['email_message_id'] = $this->messageId;
                }

                $conversation = TicketConversation::create($conversationData);

                if ($messageData['hasAttachments'] ?? false) {
                $this->fetchGraphAttachments($config, $accessToken, $ticket, $conversation->id);
                }

                TicketActivityLog::create([
                'ticket_id' => $ticket->id,
                'action_type' => 'Reply',
                'field_name' => 'conversation',
                'old_value' => null,
                'new_value' => 'New email reply received',
                'performed_by' => $userId,
                'remarks' => "Email reply from {$senderEmail} [MsgId: {$this->messageId}]",
                'created_at' => now(),
                ]);

                if (in_array($ticket->status, ['Resolved', 'Closed'])) {
                $ticket->update([
                'status' => 'In Progress',
                'sub_status' => 'Reopened by Requester'
                ]);
                } else {
                $ticket->touch();
                }

                Log::info("ProcessGraphEmailJob: Reply added to Ticket {$ticket->ticket_no} from {$senderEmail}");

                try {
                    $mailable = new \App\Mail\TicketNotificationMail($ticket, 'reply', $body);
                    app(\App\Services\ServiceDeskMailService::class)->send($senderEmail, $mailable, null, null, [], [], [], $config);
                } catch (\Throwable $e) {
                    Log::error("ProcessGraphEmailJob failed to send reply confirmation: " . $e->getMessage());
                }
                }

                protected function createTicketFromEmail($subject, $body, $senderEmail, $senderName,
                $conversationThreadId, $config)
                {
                $ticketNo = 'TKT-' . strtoupper(uniqid());

                $priority = 'Low';
                $text = strtolower($subject . ' ' . $body);
                if (strpos($text, 'urgent') !== false || strpos($text, 'critical') !== false || strpos($text,
                'emergency') !== false) {
                $priority = 'Critical';
                } elseif (strpos($text, 'high') !== false || strpos($text, 'asap') !== false) {
                $priority = 'High';
                } elseif (strpos($text, 'medium') !== false) {
                $priority = 'Medium';
                }

                $slaPolicy = SlaPolicy::where('priority_level', $priority)->where('active', 1)->first();
                if (!$slaPolicy) {
                $slaPolicy = SlaPolicy::create([
                'sla_name' => "Default {$priority} SLA Policy",
                'priority_level' => $priority,
                'response_minutes' => 120,
                'resolution_minutes' => 480,
                'active' => 1,
                ]);
                }

                $serviceDeskEmail = !empty($config?->service_desk_email) ? trim($config->service_desk_email) : '';
                $l1Group = SupportGroup::firstOrCreate(
                    ['group_name' => 'L1'],
                    ['description' => 'Level 1 Support Triage Group', 'email' => $serviceDeskEmail, 'status' => 1]
                );

                $user = User::where('email', $senderEmail)->first();
                $userId = $user ? $user->id : null;
                $userName = $user ? $user->name : $senderName;

                $ticketData = [
                'ticket_no' => $ticketNo,
                'subject' => $subject,
                'description' => $body,
                'requester_id' => $userId,
                'requester_name' => $userName,
                'requester_email' => $senderEmail,
                'ticket_type' => 'Incident',
                'source' => 'Email',
                'priority' => $priority,
                'status' => 'Submitted',
                'assigned_group_id' => $l1Group->id,
                'sla_id' => $slaPolicy->id,
                'response_due_at' => now()->addMinutes($slaPolicy->response_minutes),
                'resolution_due_at' => now()->addMinutes($slaPolicy->resolution_minutes),
                'email_message_id' => $this->messageId,
                'created_by' => $userId,
                'updated_by' => $userId,
                ];

                if (Schema::hasColumn('tickets', 'email_thread_id')) {
                $ticketData['email_thread_id'] = $conversationThreadId;
                }

                $ticket = Ticket::create($ticketData);

                TicketActivityLog::create([
                'ticket_id' => $ticket->id,
                'action_type' => 'Create',
                'field_name' => 'status',
                'new_value' => 'Submitted',
                'performed_by' => $userId,
                'remarks' => 'Ticket created automatically via Microsoft Graph Webhook.',
                'created_at' => now(),
                ]);

                Log::info("ProcessGraphEmailJob: Ticket {$ticketNo} created successfully from email!");

                try {
                    $mailable = new \App\Mail\TicketNotificationMail($ticket, 'raised');
                    app(\App\Services\ServiceDeskMailService::class)->send($senderEmail, $mailable, null, null, [], [], [], $config);
                } catch (\Throwable $e) {
                    Log::error("ProcessGraphEmailJob failed to send raised email to requester: " . $e->getMessage());
                }

                return $ticket;
                }

                protected function getGraphAccessToken($config)
                {
                $client = new Client();
                $response = $client->post(
                "https://login.microsoftonline.com/{$config->graph_tenant_id}/oauth2/v2.0/token",
                [
                'form_params' => [
                'client_id' => $config->graph_client_id,
                'client_secret' => $config->graph_client_secret_value,
                'scope' => 'https://graph.microsoft.com/.default',
                'grant_type' => 'client_credentials',
                ],
                ]
                );
                $body = json_decode($response->getBody(), true);
                return $body['access_token'];
                }

                protected function fetchEmailFromGraph($config, $accessToken)
                {
                $client = new Client();
                $targetMail = !empty($config?->service_desk_email) ? trim($config->service_desk_email) : null;
                if (!$targetMail) {
                    Log::warning("ProcessGraphEmailJob: Cannot fetch email, service_desk_email is not configured.");
                    return null;
                }
                $supportEmail = urlencode($targetMail);
                try {
                $response = $client->get(
                "https://graph.microsoft.com/v1.0/users/{$supportEmail}/messages/{$this->messageId}",
                [
                'headers' => [
                'Authorization' => "Bearer {$accessToken}",
                'Accept' => 'application/json',
                ],
                ]
                );
                return json_decode($response->getBody(), true);
                } catch (\GuzzleHttp\Exception\ClientException $e) {
                if ($e->getResponse() && $e->getResponse()->getStatusCode() === 404) {
                Log::warning("ProcessGraphEmailJob: Message {$this->messageId} not found. Skipping.");
                return null;
                }
                throw $e;
                }
                }

                protected function markGraphMessageAsRead($config, $accessToken)
                {
                try {
                $client = new Client();
                $targetMail = !empty($config?->service_desk_email) ? trim($config->service_desk_email) : null;
                if (!$targetMail) {
                    return;
                }
                $supportEmail = urlencode($targetMail);
                $client->patch(
                "https://graph.microsoft.com/v1.0/users/{$supportEmail}/messages/{$this->messageId}",
                [
                'headers' => [
                'Authorization' => "Bearer {$accessToken}",
                'Content-Type' => 'application/json',
                ],
                'json' => ['isRead' => true],
                ]
                );
                } catch (\Throwable $e) {
                Log::error("ProcessGraphEmailJob failed to mark message as read: " . $e->getMessage());
                }
                }

                protected function fetchGraphAttachments($config, $accessToken, $ticket, $conversationId = null)
                {
                try {
                $client = new Client();
                $targetMail = !empty($config?->service_desk_email) ? trim($config->service_desk_email) : null;
                if (!$targetMail) {
                    return;
                }
                $supportEmail = urlencode($targetMail);
                $response = $client->get(
                "https://graph.microsoft.com/v1.0/users/{$supportEmail}/messages/{$this->messageId}/attachments",
                [
                'headers' => [
                'Authorization' => "Bearer {$accessToken}",
                'Accept' => 'application/json',
                ],
                ]
                );

                $data = json_decode($response->getBody(), true);
                foreach ($data['value'] ?? [] as $attachment) {
                if ($attachment['@odata.type'] === '#microsoft.graph.fileAttachment') {
                $fileName = $attachment['name'];
                $contentBytes = base64_decode($attachment['contentBytes']);
                $storagePath = 'ticket-attachments/' . uniqid() . '_' . $fileName;
                Storage::disk('public')->put($storagePath, $contentBytes);

                $attachmentData = [
                'ticket_id' => $ticket->id,
                'file_name' => $fileName,
                'original_file_name' => $fileName,
                'file_path' => $storagePath,
                'file_size' => $attachment['size'],
                'uploaded_by' => $ticket->requester_id,
                'created_at' => now(),
                ];

                if ($conversationId && Schema::hasColumn('ticket_attachments', 'conversation_id')) {
                $attachmentData['conversation_id'] = $conversationId;
                }

                TicketAttachment::create($attachmentData);
                }
                }
                } catch (\Throwable $e) {
                Log::error("ProcessGraphEmailJob Attachment Error: " . $e->getMessage());
                }
                }
                }