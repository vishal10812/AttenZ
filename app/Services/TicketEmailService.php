<?php

namespace App\Services;

use App\Mail\TicketNotificationMail;
use App\Models\SlaPolicy;
use App\Models\SupportGroup;
use App\Models\Ticket;
use App\Models\TicketActivityLog;
use App\Models\TicketAttachment;
use App\Models\TicketConversation;
use App\Models\ToolsMaster;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketEmailService
{
    protected ?object $tenantSystemConfig = null;
    protected ?object $mailConfig = null;
    protected ?ToolsMaster $toolsMaster = null;
    protected ServiceDeskMailService $mailService;

    public function __construct(ServiceDeskMailService $mailService)
    {
        $this->mailService = $mailService;
    }

    /**
     * Resolve tenant mail configuration from sys config table of tenants in master_db (unibs_tools).
     *
     * @param string|null $clientCode
     * @return object
     */
    public function resolveTenantMailConfig(?string $clientCode = null): object
    {
        // 1. If already resolved during configureConnection (e.g. from TenantService API), return directly
        if ($this->tenantSystemConfig) {
            return $this->tenantSystemConfig;
        }

        $config = null;

        // 2. Try master database connection (never query master tables on 'tenant' connection!)
        $masterConn = 'mysql';
        if (config()->has('database.connections.master_db')) {
            $configuredMaster = config('database.connections.master_db.database');
            $envDb = env('DB_DATABASE');
            // If master_db database is defaulted to unibs_tools but env DB_DATABASE has _tools (e.g. ats_user_tools), update it
            if ($configuredMaster === 'unibs_tools' && $envDb && str_contains($envDb, '_tools')) {
                config(['database.connections.master_db.database' => $envDb]);
            }
            $masterConn = 'master_db';
        }

        try {
            $masterDb = DB::connection($masterConn);

            // If clientCode is provided, match by client_code
            if (!empty($clientCode)) {
                // Check unione_clients_sys_config
                if ($masterDb->getSchemaBuilder()->hasTable('unione_clients_sys_config') &&
                    $masterDb->getSchemaBuilder()->hasTable('unione_clients_master')) {
                    $config = $masterDb->table('unione_clients_sys_config as s')
                        ->join('unione_clients_master as m', 's.client_id', '=', 'm.id')
                        ->where('m.client_code', $clientCode)
                        ->select('s.*', 'm.client_code', 'm.client_name')
                        ->first();
                }

                // Check ats_clients_sys_config
                if (!$config && $masterDb->getSchemaBuilder()->hasTable('ats_clients_sys_config') &&
                    $masterDb->getSchemaBuilder()->hasTable('ats_clients_master')) {
                    $config = $masterDb->table('ats_clients_sys_config as s')
                        ->join('ats_clients_master as m', 's.client_id', '=', 'm.id')
                        ->where('m.client_code', $clientCode)
                        ->select('s.*', 'm.client_code', 'm.client_name')
                        ->first();
                }

                // Check lms_clients_sys_config
                if (!$config && $masterDb->getSchemaBuilder()->hasTable('lms_clients_sys_config') &&
                    $masterDb->getSchemaBuilder()->hasTable('lms_clients_master')) {
                    $config = $masterDb->table('lms_clients_sys_config as s')
                        ->join('lms_clients_master as m', 's.client_id', '=', 'm.id')
                        ->where('m.client_code', $clientCode)
                        ->select('s.*', 'm.client_code', 'm.client_name')
                        ->first();
                }
            } else {
                // No clientCode provided: match by current tenant database name
                $currentDb = DB::connection()->getDatabaseName();

                if ($masterDb->getSchemaBuilder()->hasTable('unione_clients_sys_config')) {
                    $config = $masterDb->table('unione_clients_sys_config as s')
                        ->leftJoin('unione_clients_master as m', 's.client_id', '=', 'm.id')
                        ->where('s.db_name', $currentDb)
                        ->select('s.*', 'm.client_code', 'm.client_name')
                        ->first();
                }

                if (!$config && $masterDb->getSchemaBuilder()->hasTable('ats_clients_sys_config')) {
                    $config = $masterDb->table('ats_clients_sys_config as s')
                        ->leftJoin('ats_clients_master as m', 's.client_id', '=', 'm.id')
                        ->where('s.db_name', $currentDb)
                        ->select('s.*', 'm.client_code', 'm.client_name')
                        ->first();
                }

                if (!$config && $masterDb->getSchemaBuilder()->hasTable('lms_clients_sys_config')) {
                    $config = $masterDb->table('lms_clients_sys_config as s')
                        ->leftJoin('lms_clients_master as m', 's.client_id', '=', 'm.id')
                        ->where('s.db_name', $currentDb)
                        ->select('s.*', 'm.client_code', 'm.client_name')
                        ->first();
                }
            }

            // Fallback to tools_master on master connection
            if (!$config && $masterDb->getSchemaBuilder()->hasTable('tools_master')) {
                $config = $masterDb->table('tools_master')->first();
            }
        } catch (\Throwable $e) {
            Log::warning('TicketEmailService: Could not query master_db for tenant sys config: ' . $e->getMessage());
        }

        // 3. Fallback: Check tools_master on mysql connection if not on tenant
        if (!$config) {
            try {
                if (DB::getDefaultConnection() !== 'tenant' && Schema::hasTable('tools_master')) {
                    $config = ToolsMaster::first();
                } elseif (Schema::connection('mysql')->hasTable('tools_master')) {
                    $config = DB::connection('mysql')->table('tools_master')->first();
                }
            } catch (\Throwable $t) {
                // Ignore
            }
        }

        if (!$config) {
            throw new \RuntimeException('No ToolsMaster or Tenant SysConfig record found for mail processing.');
        }

        $serviceDeskEmail = !empty($config->service_desk_email) ? trim($config->service_desk_email) : '';

        return (object) [
            'service_desk_email'         => $serviceDeskEmail,
            'support_user'               => $serviceDeskEmail,
            'support_password'           => $config->support_password ?? '',
            'email_auth_type'            => $config->email_auth_type ?? 'smtp',
            'graph_client_id'            => $config->graph_client_id ?? '',
            'graph_tenant_id'            => $config->graph_tenant_id ?? '',
            'graph_client_secret_id'     => $config->graph_client_secret_id ?? '',
            'graph_client_secret_value'  => $config->graph_client_secret_value ?? '',
            'graph_client_expiry_date'   => $config->graph_client_expiry_date ?? null,
            'graph_redirect_url'         => $config->graph_redirect_url ?? '',
            'smtp_host'                  => $config->smtp_host ?? '',
            'smtp_port'                  => $config->smtp_port ?? 587,
            'smtp_auth'                  => $config->smtp_auth ?? 'tls',
            'imap_host'                  => $config->imap_host ?? ($config->smtp_host ?? ''),
            'db_name'                    => $config->db_name ?? DB::connection()->getDatabaseName(),
            'client_code'                => $config->client_code ?? null,
            'client_name'                => $config->client_name ?? null,
        ];
    }

    /**
     * Ensure mail configuration is loaded. Called automatically before processing.
     */
    protected function ensureToolsMasterLoaded(?string $clientCode = null): void
    {
        if (!$this->mailConfig) {
            $this->mailConfig = $this->resolveTenantMailConfig($clientCode);
        }
    }

    /**
     * Configure tenant connection if running from CLI.
     */
    public function configureConnection(?string $clientCode = null): void
    {
        if (app()->runningInConsole() && !empty($clientCode)) {
            // First try TenantService API
            try {
                $tenantService = app(TenantService::class);
                $masterToken = $tenantService->getAccessToken($clientCode);
                $tenant = $tenantService->getTenantConfig($clientCode, $masterToken);
                $tenantService->configureTenant($tenant);

                // Cache tenant system config so we don't query tools_master on the tenant DB
                if (!empty($tenant['system_config'])) {
                    $sys = (object) $tenant['system_config'];
                    $serviceDeskEmail = !empty($sys->service_desk_email) ? trim($sys->service_desk_email) : '';
                    $this->tenantSystemConfig = (object) [
                        'service_desk_email'         => $serviceDeskEmail,
                        'support_user'               => $serviceDeskEmail,
                        'support_password'           => $sys->support_password ?? '',
                        'email_auth_type'            => $sys->email_auth_type ?? 'smtp',
                        'graph_client_id'            => $sys->graph_client_id ?? '',
                        'graph_tenant_id'            => $sys->graph_tenant_id ?? '',
                        'graph_client_secret_id'     => $sys->graph_client_secret_id ?? '',
                        'graph_client_secret_value'  => $sys->graph_client_secret_value ?? '',
                        'graph_client_expiry_date'   => $sys->graph_client_expiry_date ?? null,
                        'graph_redirect_url'         => $sys->graph_redirect_url ?? '',
                        'smtp_host'                  => $sys->smtp_host ?? '',
                        'smtp_port'                  => $sys->smtp_port ?? 587,
                        'smtp_auth'                  => $sys->smtp_auth ?? 'tls',
                        'imap_host'                  => $sys->imap_host ?? ($sys->smtp_host ?? ''),
                        'db_name'                    => $sys->db_name ?? DB::connection()->getDatabaseName(),
                        'client_code'                => $clientCode,
                        'client_name'                => $tenant['client_master']['client_name'] ?? null,
                    ];
                    $this->mailConfig = $this->tenantSystemConfig;
                }
                return;
            } catch (\Throwable $e) {
                Log::warning("TenantService API unreachable for [{$clientCode}], attempting direct master_db connection: " . $e->getMessage());
            }

            // Direct database connection fallback from master_db
            try {
                $masterConn = config()->has('database.connections.master_db') ? 'master_db' : 'mysql';
                $masterDb = DB::connection($masterConn);
                $tenantRecord = null;
                if ($masterDb->getSchemaBuilder()->hasTable('unione_clients_sys_config')) {
                    $tenantRecord = $masterDb->table('unione_clients_sys_config as s')
                        ->join('unione_clients_master as m', 's.client_id', '=', 'm.id')
                        ->where('m.client_code', $clientCode)
                        ->select('s.*', 'm.client_code', 'm.client_name')
                        ->first();
                }
                if (!$tenantRecord && $masterDb->getSchemaBuilder()->hasTable('ats_clients_sys_config')) {
                    $tenantRecord = $masterDb->table('ats_clients_sys_config as s')
                        ->join('ats_clients_master as m', 's.client_id', '=', 'm.id')
                        ->where('m.client_code', $clientCode)
                        ->select('s.*', 'm.client_code', 'm.client_name')
                        ->first();
                }

                if ($tenantRecord && !empty($tenantRecord->db_name)) {
                    $tenantConfig = [
                        'driver'    => 'mysql',
                        'host'      => $tenantRecord->db_host ?: '127.0.0.1',
                        'port'      => $tenantRecord->db_mysql_port ?: 3306,
                        'database'  => $tenantRecord->db_name,
                        'username'  => $tenantRecord->db_username ?: 'root',
                        'password'  => $tenantRecord->db_password ?: '',
                        'charset'   => 'utf8mb4',
                        'collation' => 'utf8mb4_unicode_ci',
                    ];
                    config(['database.connections.tenant' => $tenantConfig]);
                    config(['database.connections.mysql' => $tenantConfig]);
                    DB::purge('tenant');
                    DB::reconnect('tenant');
                    DB::purge('mysql');
                    DB::reconnect('mysql');
                    DB::setDefaultConnection('mysql');
                    Log::info("TicketEmailService: Configured direct tenant database connection for [{$clientCode}] -> [{$tenantRecord->db_name}]");

                    $serviceDeskEmail = !empty($tenantRecord->service_desk_email) ? trim($tenantRecord->service_desk_email) : '';

                    $this->tenantSystemConfig = (object) [
                        'service_desk_email'         => $serviceDeskEmail,
                        'support_user'               => $serviceDeskEmail,
                        'support_password'           => $tenantRecord->support_password ?? '',
                        'email_auth_type'            => $tenantRecord->email_auth_type ?? 'smtp',
                        'graph_client_id'            => $tenantRecord->graph_client_id ?? '',
                        'graph_tenant_id'            => $tenantRecord->graph_tenant_id ?? '',
                        'graph_client_secret_id'     => $tenantRecord->graph_client_secret_id ?? '',
                        'graph_client_secret_value'  => $tenantRecord->graph_client_secret_value ?? '',
                        'graph_client_expiry_date'   => $tenantRecord->graph_client_expiry_date ?? null,
                        'smtp_host'                  => $tenantRecord->smtp_host ?? '',
                        'smtp_port'                  => $tenantRecord->smtp_port ?? 587,
                        'smtp_auth'                  => $tenantRecord->smtp_auth ?? 'tls',
                        'imap_host'                  => $tenantRecord->imap_host ?? ($tenantRecord->smtp_host ?? ''),
                        'db_name'                    => $tenantRecord->db_name,
                        'client_code'                => $clientCode,
                        'client_name'                => $tenantRecord->client_name ?? null,
                    ];
                    $this->mailConfig = $this->tenantSystemConfig;
                }
            } catch (\Throwable $e2) {
                Log::error("Direct master_db tenant connection failed for [{$clientCode}]: " . $e2->getMessage());
            }
        }
    }

    /**
     * Main entry point to fetch and process incoming emails from configured mail sources.
     *
     * @param string|null $clientCode
     * @param int $limit
     * @return array
     */
    public function fetchAndProcessEmails(?string $clientCode = null, int $limit = 20): array
    {
        $this->configureConnection($clientCode);

        try {
            $mailConfig = $this->resolveTenantMailConfig($clientCode);
        } catch (\Throwable $e) {
            Log::warning('TicketEmailService: ' . $e->getMessage());
            return [
                'status'    => 'skipped',
                'message'   => $e->getMessage(),
                'processed' => 0,
                'created'   => 0,
                'replies'   => 0,
            ];
        }

        $this->mailConfig = $mailConfig;

        if (empty($mailConfig->service_desk_email)) {
            Log::warning("TicketEmailService: No service_desk_email configured in sys_config for tenant [{$mailConfig->client_code}]. Skipping ticket creation (no fallback allowed).");
            return [
                'status'             => 'skipped',
                'service_desk_email' => 'NOT CONFIGURED',
                'message'            => "No service_desk_email configured in sys_config for tenant [{$mailConfig->client_code}]. Ticket creation requires service_desk_email.",
                'processed'          => 0,
                'created'            => 0,
                'replies'            => 0,
                'errors'             => [],
            ];
        }

        $activeEmail = $mailConfig->service_desk_email;
        Log::info("TicketEmailService: Polling Service Desk mailbox [{$activeEmail}] for tenant [{$mailConfig->client_code}] (DB: {$mailConfig->db_name})...");

        $stats = [
            'status'             => 'success',
            'service_desk_email' => $activeEmail,
            'tenant'             => $mailConfig->client_code,
            'db_name'            => $mailConfig->db_name,
            'processed'          => 0,
            'created'            => 0,
            'replies'            => 0,
            'errors'             => [],
        ];

        $authType = $mailConfig->email_auth_type ?? 'graph_id';

        // 1. Process via Microsoft Graph if configured
        if ($authType === 'graph_id') {
            $graphStats = $this->fetchFromMicrosoftGraph($mailConfig, $limit);
            $stats['processed'] += $graphStats['processed'];
            $stats['created']   += $graphStats['created'];
            $stats['replies']   += $graphStats['replies'];
            $stats['errors']     = array_merge($stats['errors'], $graphStats['errors']);
        }

        // 2. Process via IMAP if configured
        if ($authType === 'smtp' && !empty($mailConfig->service_desk_email) && !empty($mailConfig->support_password)) {
            $imapStats = $this->fetchFromImap($mailConfig, $limit);
            $stats['processed'] += $imapStats['processed'];
            $stats['created']   += $imapStats['created'];
            $stats['replies']   += $imapStats['replies'];
            $stats['errors']     = array_merge($stats['errors'], $imapStats['errors']);
        }

        return $stats;
    }

    /**
     * Fetch unread emails using Microsoft Graph API.
     */
    protected function fetchFromMicrosoftGraph(object $config, int $limit): array
    {
        $stats = ['processed' => 0, 'created' => 0, 'replies' => 0, 'errors' => []];

        try {
            $graphService = new GraphMailService($config);
            $messages = $graphService->getUnreadMessages($limit);

            foreach ($messages as $msg) {
                try {
                    $fromAddress = $msg['from']['emailAddress']['address'] ?? '';
                    $fromName    = $msg['from']['emailAddress']['name'] ?? '';
                    $subject     = $msg['subject'] ?? '';
                    $bodyContent = $msg['body']['content'] ?? ($msg['bodyPreview'] ?? '');
                    $bodyType    = $msg['body']['contentType'] ?? 'Text';

                    $attachments = [];
                    if (!empty($msg['attachments'])) {
                        foreach ($msg['attachments'] as $att) {
                            if (!empty($att['contentBytes'])) {
                                $attachments[] = [
                                    'name'         => $att['name'] ?? 'attachment',
                                    'content'      => base64_decode($att['contentBytes']),
                                    'size'         => $att['size'] ?? strlen(base64_decode($att['contentBytes'])),
                                    'content_type' => $att['contentType'] ?? 'application/octet-stream',
                                ];
                            }
                        }
                    }

                    $recipients = [];
                    foreach (array_merge($msg['toRecipients'] ?? [], $msg['ccRecipients'] ?? []) as $r) {
                        if (!empty($r['emailAddress']['address'])) {
                            $recipients[] = strtolower(trim($r['emailAddress']['address']));
                        }
                    }

                    $emailData = [
                        'from_email'      => $fromAddress,
                        'from_name'       => $fromName,
                        'subject'         => $subject,
                        'body_text'       => ($bodyType === 'Text') ? $bodyContent : strip_tags($bodyContent),
                        'body_html'       => ($bodyType === 'HTML' || $bodyType === 'html') ? $bodyContent : null,
                        'message_id'      => $msg['internetMessageId'] ?? $msg['id'],
                        'conversation_id' => $msg['conversationId'] ?? null,
                        'in_reply_to'     => null,
                        'attachments'     => $attachments,
                        'recipients'      => $recipients,
                    ];

                    $result = $this->processEmailMessage($emailData);

                    // Mark as read in Microsoft Graph
                    if (!empty($msg['id'])) {
                        $graphService->markMessageAsRead($msg['id']);
                    }

                    $stats['processed']++;
                    if ($result['type'] === 'created') {
                        $stats['created']++;
                    } elseif ($result['type'] === 'reply') {
                        $stats['replies']++;
                    }
                } catch (\Throwable $e) {
                    $errorMsg = "Error processing Graph email [ID: " . ($msg['id'] ?? 'unknown') . "]: " . $e->getMessage();
                    Log::error($errorMsg);
                    $stats['errors'][] = $errorMsg;
                }
            }
        } catch (\Throwable $e) {
            $errorMsg = 'Failed to fetch emails via Microsoft Graph: ' . $e->getMessage();
            Log::error($errorMsg);
            $stats['errors'][] = $errorMsg;
        }

        return $stats;
    }

    /**
     * Fetch unread emails using standard IMAP.
     */
    protected function fetchFromImap(object $config, int $limit): array
    {
        $stats = ['processed' => 0, 'created' => 0, 'replies' => 0, 'errors' => []];

        if (!function_exists('imap_open')) {
            Log::warning('TicketEmailService: PHP IMAP extension is not available.');
            return $stats;
        }

        $host = $config->smtp_host ?: 'localhost';
        // Check standard IMAP ports (993 for SSL, 143 for non-SSL)
        $flags = ($config->smtp_auth === 'ssl' || $config->smtp_auth === 'tls') ? '/imap/ssl/novalidate-cert' : '/imap/notls';
        $port = ($config->smtp_auth === 'ssl' || $config->smtp_auth === 'tls') ? 993 : 143;
        $mailbox = "{" . $host . ":{$port}" . $flags . "}INBOX";

        $inbox = @imap_open($mailbox, $config->service_desk_email, $config->support_password, 0, 1);
        if (!$inbox) {
            Log::error('TicketEmailService IMAP connection failed: ' . imap_last_error());
            return $stats;
        }

        try {
            $emails = imap_search($inbox, 'UNSEEN');
            if ($emails) {
                rsort($emails);
                $emails = array_slice($emails, 0, $limit);

                foreach ($emails as $emailNumber) {
                    try {
                        $overview = imap_fetch_overview($inbox, $emailNumber, 0);
                        $header   = imap_headerinfo($inbox, $emailNumber);

                        $fromAddress = $header->from[0]->mailbox . '@' . $header->from[0]->host;
                        $fromName    = isset($header->from[0]->personal) ? imap_utf8($header->from[0]->personal) : $fromAddress;
                        $subject     = isset($overview[0]->subject) ? imap_utf8($overview[0]->subject) : '(No Subject)';
                        $messageId   = $header->message_id ?? null;
                        $inReplyTo   = $header->in_reply_to ?? ($header->references ?? null);

                        $body = $this->getImapBody($inbox, $emailNumber);
                        $attachments = $this->getImapAttachments($inbox, $emailNumber);

                        $recipients = [];
                        foreach (array_merge((array)($header->to ?? []), (array)($header->cc ?? [])) as $r) {
                            if (isset($r->mailbox) && isset($r->host)) {
                                $recipients[] = strtolower(trim($r->mailbox . '@' . $r->host));
                            }
                        }

                        $emailData = [
                            'from_email'      => $fromAddress,
                            'from_name'       => $fromName,
                            'subject'         => $subject,
                            'body_text'       => $body['text'] ?: strip_tags($body['html']),
                            'body_html'       => $body['html'] ?: null,
                            'message_id'      => $messageId,
                            'conversation_id' => null,
                            'in_reply_to'     => $inReplyTo,
                            'attachments'     => $attachments,
                            'recipients'      => $recipients,
                        ];

                        $result = $this->processEmailMessage($emailData);

                        // Mark as read
                        imap_setflag_full($inbox, $emailNumber, "\\Seen");

                        $stats['processed']++;
                        if ($result['type'] === 'created') {
                            $stats['created']++;
                        } elseif ($result['type'] === 'reply') {
                            $stats['replies']++;
                        }
                    } catch (\Throwable $e) {
                        $errorMsg = "Error processing IMAP email [Msg #{$emailNumber}]: " . $e->getMessage();
                        Log::error($errorMsg);
                        $stats['errors'][] = $errorMsg;
                    }
                }
            }
        } finally {
            if ($inbox) {
                imap_close($inbox);
            }
            if (function_exists('imap_errors')) {
                imap_errors();
            }
        }

        return $stats;
    }

    /**
     * Core business logic: Process an incoming email payload (works with Graph, IMAP, or Webhooks).
     *
     * @param array $emailData
     * @return array
     */
    public function processEmailMessage(array $emailData): array
    {
        // Ensure mail config is loaded (critical for webhook path where fetchAndProcessEmails isn't called)
        $this->ensureToolsMasterLoaded();
        if (!$this->mailConfig) {
            throw new \RuntimeException('TicketEmailService: No mail configuration found. Cannot process email.');
        }

        // Enforce: strictly require service_desk_email configured (no fallback)
        $targetServiceEmail = !empty($this->mailConfig->service_desk_email) ? strtolower(trim($this->mailConfig->service_desk_email)) : '';
        if (empty($targetServiceEmail)) {
            Log::warning("TicketEmailService: No service_desk_email configured in sys_config. Skipping ticket processing (no fallback allowed).");
            return ['type' => 'skipped', 'reason' => 'no_service_desk_email'];
        }

        $fromEmail = strtolower(trim($emailData['from_email'] ?? ''));
        $fromName  = trim($emailData['from_name'] ?? '');
        $subject   = trim($emailData['subject'] ?? '(No Subject)');
        $bodyText  = trim($emailData['body_text'] ?? '');
        $bodyHtml  = $emailData['body_html'] ?? null;
        $messageId = $emailData['message_id'] ?? null;
        $convId    = $emailData['conversation_id'] ?? null;
        $inReplyTo = $emailData['in_reply_to'] ?? null;
        $attachments = $emailData['attachments'] ?? [];

        if (empty($fromEmail)) {
            throw new \InvalidArgumentException('Sender email address is missing.');
        }

        // Enforce: ticket should be created only if mail was sent to service_desk_email
        if (!empty($emailData['recipients']) && is_array($emailData['recipients'])) {
            $recipients = array_map('strtolower', array_map('trim', $emailData['recipients']));
            if (!in_array($targetServiceEmail, $recipients)) {
                Log::info("TicketEmailService: Skipping email [{$subject}]. Not sent to service_desk_email [{$targetServiceEmail}].");
                return ['type' => 'skipped', 'reason' => 'not_sent_to_service_desk_email'];
            }
        }

        // Avoid infinite mail loops if email is an automated system notification
        $isSystemNotification = preg_match('/\[TKT-[A-Z0-9]+\]\s*(New Ticket Raised|Ticket Received|Response SLA|SLA Response|Ticket Update)/i', $subject);
        if ($isSystemNotification) {
            Log::info("TicketEmailService: Skipping system notification email to prevent loop: {$subject}");
            return ['type' => 'skipped', 'reason' => 'system_notification'];
        }

        // Filter out bounce notifications and automated out-of-office emails
        if (preg_match('/(mailer-daemon|postmaster|microsoftexchange)/i', $fromEmail)) {
            Log::info("TicketEmailService: Skipping bounce daemon email from {$fromEmail}");
            return ['type' => 'skipped', 'reason' => 'mailer_daemon'];
        }

        if (preg_match('/^(undeliverable|delivery status notification|out of office|automatic reply):/i', $subject)) {
            Log::info("TicketEmailService: Skipping bounce / out-of-office message: {$subject}");
            return ['type' => 'skipped', 'reason' => 'bounce_message'];
        }

        // Clean body text
        $finalBody = !empty($bodyText) ? $bodyText : (!empty($bodyHtml) ? strip_tags($bodyHtml) : 'No content provided.');

        // Step 1: Check if this email is a response/reply to an existing ticket
        $ticket = $this->findExistingTicket($subject, $messageId, $inReplyTo, $convId);

        if ($ticket) {
            return $this->handleTicketReply($ticket, $fromEmail, $fromName, $finalBody, $attachments);
        }

        // Step 2: Create a brand new ticket
        return $this->handleNewTicket($fromEmail, $fromName, $subject, $finalBody, $messageId, $convId, $attachments);
    }

    /**
     * Check if the email corresponds to an existing ticket.
     */
    protected function findExistingTicket(string $subject, ?string $messageId, ?string $inReplyTo, ?string $convId): ?Ticket
    {
        // 1. Look for ticket number pattern in subject e.g. TKT-67B3C... or [TKT-12345]
        if (preg_match('/(TKT-[A-Z0-9]+)/i', $subject, $matches)) {
            $ticketNo = strtoupper($matches[1]);
            $ticket = Ticket::where('ticket_no', $ticketNo)->first();
            if ($ticket) {
                return $ticket;
            }
        }

        // 2. Look by In-Reply-To header
        if (!empty($inReplyTo)) {
            $ticket = Ticket::where('email_message_id', $inReplyTo)
                ->orWhere('email_thread_id', $inReplyTo)
                ->first();
            if ($ticket) {
                return $ticket;
            }
        }

        // 3. Look by conversation ID
        if (!empty($convId)) {
            $ticket = Ticket::where('email_thread_id', $convId)->first();
            if ($ticket) {
                return $ticket;
            }
        }

        return null;
    }

    /**
     * Add reply as conversation to existing ticket.
     */
    protected function handleTicketReply(Ticket $ticket, string $fromEmail, string $fromName, string $body, array $attachments): array
    {
        $user = User::where('email', $fromEmail)->first();

        // Create thread conversation entry
        $conv = TicketConversation::create([
            'ticket_id'          => $ticket->id,
            'message'            => $body,
            'is_public'          => 1,
            'posted_by'          => $user?->id,
            'posted_by_name'     => $user?->name ?? ($fromName ?: $fromEmail),
            'communication_type' => 'Email',
            'created_at'         => now(),
        ]);

        // Save attachments
        $this->saveAttachments($ticket->id, $conv->id, $attachments, $user?->id);

        // If ticket was resolved/closed or waiting for user input, reopen/resume it
        if (in_array($ticket->status, ['Resolved', 'Closed', 'Pending User Input'])) {
            // The Ticket model's updating event will automatically log this status change
            $ticket->update([
                'status'     => 'In Progress',
                'updated_by' => $user?->id,
            ]);
        }

        // Audit log for reply
        TicketActivityLog::create([
            'ticket_id'    => $ticket->id,
            'action_type'  => 'Email_Reply',
            'field_name'   => 'conversation',
            'old_value'    => null,
            'new_value'    => Str::limit($body, 100),
            'performed_by' => $user?->id,
            'remarks'      => "New reply received via email from {$fromEmail}",
            'created_at'   => now(),
        ]);

        Log::info("TicketEmailService: Appended email reply to Ticket #{$ticket->ticket_no} from {$fromEmail}");

        return [
            'type'      => 'reply',
            'ticket_id' => $ticket->id,
            'ticket_no' => $ticket->ticket_no,
        ];
    }

    /**
     * Create brand new ticket from incoming email.
     */
    protected function handleNewTicket(
        string $fromEmail,
        string $fromName,
        string $subject,
        string $body,
        ?string $messageId,
        ?string $convId,
        array $attachments
    ): array {
        $ticketNo = 'TKT-' . strtoupper(uniqid());
        $user = User::where('email', $fromEmail)->first();

        // Detect priority from subject or body content
        $textForPriority = $subject . ' ' . $body;
        if (preg_match('/\b(critical|outage|emergency|system down|sev1|p1)\b/i', $textForPriority)) {
            $priority = 'Critical';
            $impact   = 'High';
            $urgency  = 'High';
        } elseif (preg_match('/\b(urgent|high priority|asap|important|sev2|p2)\b/i', $textForPriority)) {
            $priority = 'High';
            $impact   = 'High';
            $urgency  = 'Medium';
        } else {
            $priority = 'Medium';
            $impact   = 'Medium';
            $urgency  = 'Medium';
        }

        // Find or create SLA policy
        $slaPolicy = SlaPolicy::where('priority_level', $priority)->where('active', 1)->first();
        if (!$slaPolicy) {
            $responseMinutes = match ($priority) {
                'Critical' => 30,
                'High'     => 60,
                default    => 120,
            };
            $resolutionMinutes = match ($priority) {
                'Critical' => 240,
                'High'     => 480,
                default    => 1440,
            };

            $slaPolicy = SlaPolicy::create([
                'sla_name'           => "Default {$priority} SLA Policy",
                'priority_level'     => $priority,
                'response_minutes'   => $responseMinutes,
                'resolution_minutes' => $resolutionMinutes,
                'active'             => 1,
                'description'        => "Automated fallback SLA policy for {$priority} priority",
            ]);
        }

        // Find or create default L1 support group
        $l1Group = SupportGroup::firstOrCreate(
            ['group_name' => 'L1'],
            [
                'description' => 'Level 1 Support Triage Group',
                'email'       => $this->mailConfig->service_desk_email,
                'status'      => 1,
            ]
        );

        $requesterName = $user?->name ?? (!empty($fromName) ? $fromName : explode('@', $fromEmail)[0]);

        $ticketData = [
            'ticket_no'              => $ticketNo,
            'subject'                => $subject,
            'description'            => $body,
            'requester_id'           => $user?->id,
            'requester_name'         => $requesterName,
            'requester_email'        => $fromEmail,
            'requester_mobile'       => $user?->personal_mobile,
            'company_id'             => $user?->company_id,
            'department_id'          => $user?->department_id,
            'ticket_type'            => 'Incident',
            'source'                 => 'Email',
            'priority'               => $priority,
            'impact'                 => $impact,
            'urgency'                => $urgency,
            'status'                 => 'Open',
            'assigned_group_id'      => $l1Group->id,
            'assigned_group_type_id' => $l1Group->group_type_id,
            'sla_id'                 => $slaPolicy->id,
            'response_due_at'        => now()->addMinutes($slaPolicy->response_minutes),
            'resolution_due_at'      => now()->addMinutes($slaPolicy->resolution_minutes),
            'email_message_id'       => $messageId,
            'email_thread_id'        => $convId,
            'created_by'             => $user?->id,
            'updated_by'             => $user?->id,
        ];

        $ticket = Ticket::create($ticketData);

        // Save attachments
        $this->saveAttachments($ticket->id, null, $attachments, $user?->id);

        Log::info("TicketEmailService: Created new Ticket #{$ticketNo} from email [{$fromEmail} - {$subject}]");

        // 1. Dispatch acknowledgment email to requester
        try {
            $ackMailable = new TicketNotificationMail(
                $ticket,
                'received',
                null,
                "[{$ticket->ticket_no}] Ticket Received: {$ticket->subject}"
            );
            $this->mailService->send($fromEmail, $ackMailable, null, null, [], [], [], $this->mailConfig);
        } catch (\Throwable $e) {
            Log::error("Failed to send ticket received confirmation to {$fromEmail}: " . $e->getMessage());
        }

        // 2. Dispatch alert email to L1 Support Group
        try {
            if (!empty($l1Group->email) && strtolower($l1Group->email) !== $fromEmail) {
                $l1Mailable = new TicketNotificationMail($ticket, 'raised');
                $this->mailService->send($l1Group->email, $l1Mailable, null, null, [], [], [], $this->mailConfig);
            }
        } catch (\Throwable $e) {
            Log::error("Failed to send ticket raised notification to L1 group [{$l1Group->email}]: " . $e->getMessage());
        }

        return [
            'type'      => 'created',
            'ticket_id' => $ticket->id,
            'ticket_no' => $ticket->ticket_no,
        ];
    }

    /**
     * Save raw file attachments into storage and database records.
     */
    protected function saveAttachments(int $ticketId, ?int $conversationId, array $attachments, ?int $uploadedBy): void
    {
        foreach ($attachments as $att) {
            try {
                $rawContent = $att['content'] ?? '';
                if (empty($rawContent)) {
                    continue;
                }

                $originalName = $att['name'] ?? 'attachment';
                $ext = pathinfo($originalName, PATHINFO_EXTENSION);
                $hashName = Str::random(40) . ($ext ? ".{$ext}" : '');
                $path = 'ticket_attachments/' . $hashName;

                Storage::disk('local')->put($path, $rawContent);

                TicketAttachment::create([
                    'ticket_id'          => $ticketId,
                    'conversation_id'    => $conversationId,
                    'file_name'          => $hashName,
                    'original_file_name' => $originalName,
                    'file_path'          => $path,
                    'file_size'          => $att['size'] ?? strlen($rawContent),
                    'uploaded_by'        => $uploadedBy,
                    'created_at'         => now(),
                ]);
            } catch (\Throwable $e) {
                Log::error("Failed to save attachment for ticket #{$ticketId}: " . $e->getMessage());
            }
        }
    }

    /**
     * Helper to parse IMAP message body.
     */
    protected function getImapBody($inbox, int $emailNumber): array
    {
        $structure = @imap_fetchstructure($inbox, $emailNumber);
        $result = ['text' => '', 'html' => ''];

        if (!$structure) {
            $body = @imap_body($inbox, $emailNumber);
            return ['text' => $body ?: '', 'html' => ''];
        }

        if (empty($structure->parts)) {
            $body = @imap_body($inbox, $emailNumber);
            if ($structure->encoding == 3) {
                $body = base64_decode($body);
            } elseif ($structure->encoding == 4) {
                $body = quoted_printable_decode($body);
            }
            if ($structure->subtype === 'HTML') {
                $result['html'] = $body;
            } else {
                $result['text'] = $body;
            }
            return $result;
        }

        $this->parseImapParts($inbox, $emailNumber, $structure->parts, '', $result);
        return $result;
    }

    protected function parseImapParts($inbox, int $emailNumber, array $parts, string $prefix, array &$result): void
    {
        foreach ($parts as $index => $part) {
            $partNumber = $prefix ? "{$prefix}." . ($index + 1) : (string)($index + 1);

            if ($part->type == 0) { // Text
                $content = @imap_fetchbody($inbox, $emailNumber, $partNumber);
                if ($part->encoding == 3) {
                    $content = base64_decode($content);
                } elseif ($part->encoding == 4) {
                    $content = quoted_printable_decode($content);
                }

                if (strtoupper($part->subtype) === 'HTML') {
                    $result['html'] .= $content;
                } else {
                    $result['text'] .= $content;
                }
            } elseif (!empty($part->parts)) {
                $this->parseImapParts($inbox, $emailNumber, $part->parts, $partNumber, $result);
            }
        }
    }

    /**
     * Helper to extract attachments from an IMAP email.
     */
    protected function getImapAttachments($inbox, int $emailNumber): array
    {
        $attachments = [];
        $structure = @imap_fetchstructure($inbox, $emailNumber);

        if (empty($structure->parts)) {
            return $attachments;
        }

        $this->extractImapAttachments($inbox, $emailNumber, $structure->parts, '', $attachments);
        return $attachments;
    }

    protected function extractImapAttachments($inbox, int $emailNumber, array $parts, string $prefix, array &$attachments): void
    {
        foreach ($parts as $index => $part) {
            $partNumber = $prefix ? "{$prefix}." . ($index + 1) : (string)($index + 1);

            $isAttachment = false;
            $filename = '';

            if ($part->ifdparameters) {
                foreach ($part->dparameters as $object) {
                    if (strtolower($object->attribute) === 'filename') {
                        $isAttachment = true;
                        $filename = $object->value;
                    }
                }
            }

            if ($part->ifparameters) {
                foreach ($part->parameters as $object) {
                    if (strtolower($object->attribute) === 'name') {
                        $isAttachment = true;
                        $filename = $object->value;
                    }
                }
            }

            if ($isAttachment && $filename) {
                $content = @imap_fetchbody($inbox, $emailNumber, $partNumber);
                if ($part->encoding == 3) {
                    $content = base64_decode($content);
                } elseif ($part->encoding == 4) {
                    $content = quoted_printable_decode($content);
                }

                $attachments[] = [
                    'name'    => imap_utf8($filename),
                    'content' => $content,
                    'size'    => strlen($content),
                ];
            }

            if (!empty($part->parts)) {
                $this->extractImapAttachments($inbox, $emailNumber, $part->parts, $partNumber, $attachments);
            }
        }
    }
}
