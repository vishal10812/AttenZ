<?php

namespace App\Services;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Throwable;

class MailService
{
    public function send(
        $to,
        $mailable = null,
        $subject = null,
        $html = null,
        $cc = [],
        $bcc = [],
        $attachments = []
    ) {
        try {
            $config = $this->getMailConfig();
            
          
Log::info('SMTP Configuration Debug', [
    'smtp_host' => $config->smtp_host,
    'smtp_port' => $config->smtp_port,
    'email_auth_type' => $config->email_auth_type,
]);


            if (!$config || empty($config->support_user)) {
                throw new \Exception('Mail configuration or support user email not found.');
            }

            if ($config->email_auth_type === 'smtp' && !empty($config->smtp_host)) {

                Config::set('mail.default', 'smtp');

                Config::set('mail.mailers.smtp.transport', 'smtp');
                Config::set('mail.mailers.smtp.host', $config->smtp_host);
                Config::set('mail.mailers.smtp.port', $config->smtp_port);
                Config::set('mail.mailers.smtp.username', $config->support_user);
                Config::set('mail.mailers.smtp.password', $config->support_password);
                Config::set('mail.mailers.smtp.encryption', $config->smtp_auth);

                Config::set('mail.from.address', $config->support_user);
                Config::set('mail.from.name', config('app.name'));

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

                    if (method_exists($mailable, 'envelope')) {

                        $subject = $mailable->envelope()->subject;
                    } else {

                        $mailable->build();

                        $subject = $mailable->subject;
                    }
                }

                $graph->sendMail(
                    $to,
                    $subject,
                    $html,
                    $cc,
                    $bcc,
                    $attachments
                );
            }

            return true;
        } catch (Throwable $e) {

            Log::error('MailService Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            throw $e;
        }
    }

    /**
     * Get mail configuration prioritizing current client's system config from session over ToolsMaster.
     */
    protected function getMailConfig()
    {
        $tenantConfig = session('tenant_config.system_config') ?? session('tenant_config') ?? null;
        
        Log::info('Tenant SMTP Source Debug', [
    'system_config_type' => gettype($tenantConfig),
    'smtp_host' => data_get($tenantConfig, 'smtp_host'),
    'smtp_port' => data_get($tenantConfig, 'smtp_port'),
    'email_auth_type' => data_get($tenantConfig, 'email_auth_type'),
]);
    //     $tenantConfig = session('tenant_config.system_config')
    // ?? session('tenant_config')
    // ?? [];

        $supportUser = $tenantConfig['support_user']
            ?? $tenantConfig['support_email'];

        $supportPassword = $tenantConfig['support_password'];

        $smtpHost = $tenantConfig['smtp_host'];

        $smtpPort = $tenantConfig['smtp_port'];

        $smtpAuth = $tenantConfig['smtp_auth'];

        $graphClientId = $tenantConfig['graph_client_id'];

        $graphTenantId = $tenantConfig['graph_tenant_id'];

        // $graphClientSecret = $tenantConfig['graph_client_secret_value']
        //     ?? $tenantConfig['graph_client_secret'];
        
        
$graphClientSecret = $tenantConfig['graph_client_secret_value']
    ?? $tenantConfig['graph_client_secret']
    ?? null;


        $emailAuthType = $tenantConfig['email_auth_type']
            ?? $toolsMaster?->email_auth_type
            ?? 'graph_id';
        
        // $emailAuthType = $tenantConfig['email_auth_type'] ?? 'graph_id';

        return (object) [
            'support_user'              => $supportUser,
            'support_password'          => $supportPassword,
            'smtp_host'                 => $smtpHost,
            'smtp_port'                 => $smtpPort,
            'smtp_auth'                 => $smtpAuth,
            'graph_client_id'           => $graphClientId,
            'graph_tenant_id'           => $graphTenantId,
            'graph_client_secret_value' => $graphClientSecret,
            'email_auth_type'           => $emailAuthType,
        ];
    }
}