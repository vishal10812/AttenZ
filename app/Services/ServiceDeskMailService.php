<?php

namespace App\Services;

use App\Models\ToolsMaster;
use App\Services\GraphMailService;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ServiceDeskMailService
{
    /**
     * Send email notification using Service Desk configuration.
     *
     * @param string|array $to
     * @param mixed $mailable
     * @param string|null $subject
     * @param string|null $html
     * @param array $cc
     * @param array $bcc
     * @param array $attachments
     * @param object|array|null $customConfig Optional pre-resolved mail configuration
     * @return bool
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
    ) {
        try {
            $config = $this->resolveConfig($customConfig);

            if (!$config || empty($config->service_desk_email)) {
                Log::warning('ServiceDeskMailService: service_desk_email is not configured in sys_config. Email dispatch aborted.', [
                    'to'      => $to,
                    'subject' => $subject,
                ]);
                return false;
            }

            $senderEmail = trim($config->service_desk_email);

            if (($config->email_auth_type ?? 'graph_id') === 'smtp' && !empty($config->smtp_host)) {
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

                Mail::mailer('smtp')
                    ->to($to)
                    ->cc($cc)
                    ->bcc($bcc)
                    ->send($mailable);
            } else {
                $graph = new GraphMailService($config);

                if ($mailable) {
                    $html = $mailable->render();

                    if (empty($subject)) {
                        if (method_exists($mailable, 'envelope') && $mailable->envelope()) {
                            $subject = $mailable->envelope()->subject;
                        } elseif (!empty($mailable->subject)) {
                            $subject = $mailable->subject;
                        }
                    }
                }

                $graph->sendMail(
                    $to,
                    $subject ?? 'Service Desk Notification',
                    $html,
                    $cc,
                    $bcc,
                    $attachments
                );
            }

            return true;
        } catch (Throwable $e) {
            Log::error('ServiceDeskMailService Error', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
                'to'      => $to,
            ]);

            return false;
        }
    }

    /**
     * Resolve mail configuration prioritizing passed customConfig, ToolsMaster DB, or safe session/tenant config.
     * Guaranteed to never access array offset on null.
     *
     * @param object|array|null $customConfig
     * @return object|null
     */
    public function resolveConfig($customConfig = null): ?object
    {
        // 1. If explicit config passed, normalize and return it
        if (!empty($customConfig)) {
            if (is_object($customConfig)) {
                return $customConfig;
            }
            if (is_array($customConfig)) {
                return (object) $customConfig;
            }
        }

        // 2. Query ToolsMaster on the current active connection
        try {
            $toolsMaster = ToolsMaster::first();
            if ($toolsMaster && !empty($toolsMaster->service_desk_email)) {
                return (object) [
                    'service_desk_email'         => trim($toolsMaster->service_desk_email),
                    'support_password'           => $toolsMaster->support_password ?? '',
                    'smtp_host'                  => $toolsMaster->smtp_host ?? '',
                    'smtp_port'                  => $toolsMaster->smtp_port ?? 587,
                    'smtp_auth'                  => $toolsMaster->smtp_auth ?? 'tls',
                    'graph_client_id'            => $toolsMaster->graph_client_id ?? '',
                    'graph_tenant_id'            => $toolsMaster->graph_tenant_id ?? '',
                    'graph_client_secret_value'  => $toolsMaster->graph_client_secret_value ?? '',
                    'email_auth_type'            => $toolsMaster->email_auth_type ?? 'graph_id',
                ];
            }
        } catch (Throwable $e) {
            // Ignore if ToolsMaster table does not exist on current connection
        }

        // 3. Query unione_clients_sys_config from master_db / default connection
        try {
            $masterConn = config()->has('database.connections.master_db') ? 'master_db' : 'mysql';
            $masterDb = DB::connection($masterConn);
            if ($masterDb->getSchemaBuilder()->hasTable('unione_clients_sys_config')) {
                $sys = $masterDb->table('unione_clients_sys_config')->first();
                if ($sys && !empty($sys->service_desk_email)) {
                    return (object) [
                        'service_desk_email'         => trim($sys->service_desk_email),
                        'support_password'           => $sys->support_password ?? '',
                        'smtp_host'                  => $sys->smtp_host ?? '',
                        'smtp_port'                  => $sys->smtp_port ?? 587,
                        'smtp_auth'                  => $sys->smtp_auth ?? 'tls',
                        'graph_client_id'            => $sys->graph_client_id ?? '',
                        'graph_tenant_id'            => $sys->graph_tenant_id ?? '',
                        'graph_client_secret_value'  => $sys->graph_client_secret_value ?? '',
                        'email_auth_type'            => $sys->email_auth_type ?? 'graph_id',
                    ];
                }
            }
        } catch (Throwable $e) {
            // Ignore
        }

        // 4. Safe fallback to session (if web request)
        $rawSession = session('tenant_config.system_config') ?? session('tenant_config') ?? [];
        $tenantConfig = is_array($rawSession) ? $rawSession : (is_object($rawSession) ? (array) $rawSession : []);

        $serviceDeskEmail = $tenantConfig['service_desk_email'] ?? null;
        if (empty($serviceDeskEmail)) {
            return null;
        }

        return (object) [
            'service_desk_email'         => trim($serviceDeskEmail),
            'support_password'           => $tenantConfig['support_password'] ?? '',
            'smtp_host'                  => $tenantConfig['smtp_host'] ?? '',
            'smtp_port'                  => $tenantConfig['smtp_port'] ?? 587,
            'smtp_auth'                  => $tenantConfig['smtp_auth'] ?? 'tls',
            'graph_client_id'            => $tenantConfig['graph_client_id'] ?? '',
            'graph_tenant_id'            => $tenantConfig['graph_tenant_id'] ?? '',
            'graph_client_secret_value'  => $tenantConfig['graph_client_secret_value'] ?? ($tenantConfig['graph_client_secret'] ?? ''),
            'email_auth_type'            => $tenantConfig['email_auth_type'] ?? 'graph_id',
        ];
    }
}
