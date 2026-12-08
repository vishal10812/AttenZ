<?php

namespace App\Services;

use App\Models\ToolsMaster;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ServiceDeskMailService
{
    /**
     * Service Desk configuration se email bhejein.
     *
     * @param string|array $to
     * @param mixed $mailable
     * @param string|null $subject
     * @param string|null $html
     * @param array $cc
     * @param array $bcc
     * @param array $attachments
     * @param object|array|null $customConfig
     */
    public function send(
        $to,
        $mailable = null,
        $subject = null,
        $html = null,
        $cc = [],
        $bcc = [],
        $attachments = [],
        $customConfig = null
    ): bool {
        try {
            $config = $this->resolveConfig($customConfig);

            if (!$config || empty($config->service_desk_email)) {
                Log::warning(
                    'ServiceDeskMailService: service_desk_email is not configured. Email dispatch aborted.',
                    [
                        'to' => $to,
                        'subject' => $subject,
                    ]
                );

                return false;
            }

            $senderEmail = trim((string) $config->service_desk_email);

            if (!filter_var($senderEmail, FILTER_VALIDATE_EMAIL)) {
                Log::warning(
                    'ServiceDeskMailService: service_desk_email is not a valid email address.',
                    [
                        'to' => $to,
                        'subject' => $subject,
                    ]
                );

                return false;
            }

            $authType = strtolower((string) ($config->email_auth_type ?? 'graph_id'));

            if ($authType === 'smtp') {
                return $this->sendUsingSmtp(
                    $config,
                    $senderEmail,
                    $to,
                    $mailable,
                    $subject,
                    $html,
                    $cc,
                    $bcc,
                    $attachments
                );
            }

            return $this->sendUsingGraph(
                $config,
                $to,
                $mailable,
                $subject,
                $html,
                $cc,
                $bcc,
                $attachments
            );
        } catch (Throwable $e) {
            Log::error('ServiceDeskMailService Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'to' => $to,
            ]);

            return false;
        }
    }

    private function sendUsingSmtp(
        object $config,
        string $senderEmail,
        $to,
        $mailable,
        ?string $subject,
        ?string $html,
        array $cc,
        array $bcc,
        array $attachments
    ): bool {
        if (empty($config->smtp_host)) {
            Log::warning('ServiceDeskMailService: SMTP host is not configured.');

            return false;
        }

        Config::set('mail.default', 'smtp');
        Config::set('mail.mailers.smtp.transport', 'smtp');
        Config::set('mail.mailers.smtp.host', $config->smtp_host);
        Config::set('mail.mailers.smtp.port', $config->smtp_port ?? 587);
        Config::set('mail.mailers.smtp.username', $senderEmail);
        Config::set('mail.mailers.smtp.password', $config->support_password ?? '');
        Config::set('mail.mailers.smtp.encryption', $config->smtp_auth ?? 'tls');
        Config::set('mail.from.address', $senderEmail);
        Config::set('mail.from.name', config('app.name', 'Service Desk'));

        app('mail.manager')->forgetMailers();

        $mail = Mail::mailer('smtp')->to($to);

        if (!empty($cc)) {
            $mail->cc($cc);
        }

        if (!empty($bcc)) {
            $mail->bcc($bcc);
        }

        if ($mailable) {
            $mail->send($mailable);

            return true;
        }

        if ($html === null || $html === '') {
            Log::warning('ServiceDeskMailService: No mailable or HTML content was provided.', [
                'to' => $to,
                'subject' => $subject,
            ]);

            return false;
        }

        $mail->send([], [], function ($message) use (
            $senderEmail,
            $to,
            $subject,
            $html,
            $cc,
            $bcc,
            $attachments
        ) {
            $message->from($senderEmail, config('app.name', 'Service Desk'))
                ->to($to)
                ->subject($subject ?? 'Service Desk Notification')
                ->html($html);

            if (!empty($cc)) {
                $message->cc($cc);
            }

            if (!empty($bcc)) {
                $message->bcc($bcc);
            }

            foreach ($attachments as $attachment) {
                if (is_string($attachment) && is_file($attachment)) {
                    $message->attach($attachment);
                }
            }
        });

        return true;
    }

    private function sendUsingGraph(
        object $config,
        $to,
        $mailable,
        ?string $subject,
        ?string $html,
        array $cc,
        array $bcc,
        array $attachments
    ): bool {
        if (!class_exists(\App\Services\GraphMailService::class)) {
            Log::error('ServiceDeskMailService: GraphMailService class was not found.');

            return false;
        }

        $graph = new \App\Services\GraphMailService($config);

        if ($mailable) {
            $html = $mailable->render();

            if (empty($subject) && method_exists($mailable, 'envelope')) {
                $envelope = $mailable->envelope();
                $subject = $envelope->subject ?? null;
            }

            if (empty($subject) && !empty($mailable->subject)) {
                $subject = $mailable->subject;
            }
        }

        if ($html === null || $html === '') {
            Log::warning('ServiceDeskMailService: No mailable or HTML content was provided.', [
                'to' => $to,
                'subject' => $subject,
            ]);

            return false;
        }

        $graph->sendMail(
            $to,
            $subject ?? 'Service Desk Notification',
            $html,
            $cc,
            $bcc,
            $attachments
        );

        return true;
    }

    /**
     * Config precedence:
     * 1. Explicit custom config
     * 2. Tenant ToolsMaster model
     * 3. Master database sys_config table
     * 4. Current tenant session config
     */
    public function resolveConfig($customConfig = null): ?object
    {
        if (!empty($customConfig)) {
            if (is_object($customConfig)) {
                return $customConfig;
            }

            if (is_array($customConfig)) {
                return (object) $customConfig;
            }
        }

        try {
            $toolsMaster = ToolsMaster::query()->first();

            if ($toolsMaster) {
                $config = $this->normalizeConfig($toolsMaster);

                if (!empty($config->service_desk_email)) {
                    return $config;
                }
            }
        } catch (Throwable $e) {
            // ToolsMaster current connection par available na ho toh agla source check karein.
        }

        try {
            $masterConnection = config('database.connections.master_db')
                ? 'master_db'
                : config('database.default', 'mysql');

            $masterDb = DB::connection($masterConnection);

            if ($masterDb->getSchemaBuilder()->hasTable('unione_clients_sys_config')) {
                $sysConfig = $masterDb
                    ->table('unione_clients_sys_config')
                    ->first();

                if ($sysConfig) {
                    $config = $this->normalizeConfig($sysConfig);

                    if (!empty($config->service_desk_email)) {
                        return $config;
                    }
                }
            }
        } catch (Throwable $e) {
            // Master config unavailable ho toh session config check karein.
        }

        try {
            $rawConfig = session('tenant_config.system_config')
                ?? session('tenant_config')
                ?? [];

            if (is_object($rawConfig)) {
                $rawConfig = (array) $rawConfig;
            }

            if (is_array($rawConfig) && isset($rawConfig['system_config'])) {
                $rawConfig = $rawConfig['system_config'];

                if (is_object($rawConfig)) {
                    $rawConfig = (array) $rawConfig;
                }
            }

            if (is_array($rawConfig)) {
                $config = $this->normalizeConfig($rawConfig);

                if (!empty($config->service_desk_email)) {
                    return $config;
                }
            }
        } catch (Throwable $e) {
            // Console/background request mein session unavailable ho sakta hai.
        }

        return null;
    }

    private function normalizeConfig($source): object
    {
        if (is_object($source)) {
            $source = (array) $source;
        }

        if (!is_array($source)) {
            $source = [];
        }

        return (object) [
            'service_desk_email' => trim((string) ($source['service_desk_email'] ?? '')),
            'support_password' => $source['support_password'] ?? '',
            'smtp_host' => $source['smtp_host'] ?? '',
            'smtp_port' => $source['smtp_port'] ?? 587,
            'smtp_auth' => $source['smtp_auth'] ?? 'tls',
            'graph_client_id' => $source['graph_client_id'] ?? '',
            'graph_tenant_id' => $source['graph_tenant_id'] ?? '',
            'graph_client_secret_value' => $source['graph_client_secret_value']
                ?? $source['graph_client_secret']
                ?? '',
            'email_auth_type' => $source['email_auth_type'] ?? 'graph_id',
        ];
    }
}