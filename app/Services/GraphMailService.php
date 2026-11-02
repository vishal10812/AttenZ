<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class GraphMailService
{
    protected $clientId;
    protected $tenantId;
    protected $clientSecret;
    protected $fromEmail;

    public function __construct($config)
    {
        $this->clientId     = $config->graph_client_id;
        $this->tenantId     = $config->graph_tenant_id;
        $this->clientSecret = $config->graph_client_secret_value;
        $this->fromEmail    = !empty($config->service_desk_email)
            ? trim($config->service_desk_email)
            : ($config->support_user ?? '');
    }

    private function getAccessToken()
    {
        $client = new Client();

        $response = $client->post(
            "https://login.microsoftonline.com/{$this->tenantId}/oauth2/v2.0/token",
            [
                'form_params' => [
                    'client_id'     => $this->clientId,
                    'client_secret' => $this->clientSecret,
                    'scope'         => 'https://graph.microsoft.com/.default',
                    'grant_type'    => 'client_credentials',
                ],
            ]
        );

        $body = json_decode($response->getBody(), true);

        return $body['access_token'];
    }

    public function sendMail(
        $to,
        $subject,
        $html,
        $cc = [],
        $bcc = [],
        $attachments = []
    ) {

        try {

            $token = $this->getAccessToken();

            $client = new Client();

            $graphAttachments = [];

            foreach ($attachments as $file) {

                if (file_exists($file)) {

                    $graphAttachments[] = [
                        '@odata.type'  => '#microsoft.graph.fileAttachment',
                        'name'         => basename($file),
                        'contentBytes' => base64_encode(file_get_contents($file)),
                    ];
                }
            }

            $response = $client->post(
                "https://graph.microsoft.com/v1.0/users/{$this->fromEmail}/sendMail",
                [
                    'headers' => [
                        'Authorization' => "Bearer {$token}",
                        'Content-Type'  => 'application/json',
                    ],
                    'json' => [
                        'message' => [
                            'subject' => $subject,

                            'body' => [
                                'contentType' => 'HTML',
                                'content'     => $html,
                            ],

                            'toRecipients' => collect((array)$to)->map(function ($email) {
                                return [
                                    'emailAddress' => [
                                        'address' => $email,
                                    ],
                                ];
                            })->values()->all(),

                            'ccRecipients' => collect((array)$cc)->map(function ($email) {
                                return [
                                    'emailAddress' => [
                                        'address' => $email,
                                    ],
                                ];
                            })->values()->all(),

                            'bccRecipients' => collect((array)$bcc)->map(function ($email) {
                                return [
                                    'emailAddress' => [
                                        'address' => $email,
                                    ],
                                ];
                            })->values()->all(),

                            'attachments' => $graphAttachments,
                        ],

                        'saveToSentItems' => true,
                    ],
                ]
            );
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            Log::error('GraphMailService sendMail ClientException: ' . $e->getMessage());
        } catch (\Exception $e) {
            Log::error('GraphMailService sendMail Exception: ' . $e->getMessage());
        }
    }

    public function getUnreadMessages($top = 50)
    {
        try {
            $token = $this->getAccessToken();

            $client = new Client();

            $userMail = urlencode($this->fromEmail);

            $response = $client->get(
                "https://graph.microsoft.com/v1.0/users/{$userMail}/mailFolders/inbox/messages",
                [
                    'headers' => [
                        'Authorization' => "Bearer {$token}",
                        'Accept'        => 'application/json',
                    ],
                    'query' => [
                        '$filter'  => 'isRead eq false',
                        '$select'  => 'id,subject,from,toRecipients,ccRecipients,receivedDateTime,isRead,bodyPreview,body,internetMessageId,conversationId,hasAttachments',
                        '$expand'  => 'attachments',
                        '$orderby' => 'receivedDateTime desc',
                        '$top'     => $top,
                    ],
                ]
            );

            $body = json_decode($response->getBody()->getContents(), true);

            return $body['value'] ?? [];

        } catch (\Throwable $e) {

            Log::error('Failed to fetch emails via Microsoft Graph: ' . $e->getMessage());

            return [];
        }
    }

    /**
     * Mark a processed email message as read in Microsoft Graph.
     *
     * @param string $messageId
     * @return void
     */
    public function markMessageAsRead($messageId)
    {
        if (empty($this->fromEmail) || empty($messageId)) {
            return;
        }

        try {
            $token = $this->getAccessToken();

            $client = new Client();

            $userMail = urlencode($this->fromEmail);

            $client->patch(
                "https://graph.microsoft.com/v1.0/users/{$userMail}/messages/{$messageId}",
                [
                    'headers' => [
                        'Authorization' => "Bearer {$token}",
                        'Content-Type'  => 'application/json',
                    ],
                    'json' => [
                        'isRead' => true,
                    ],
                ]
            );
        } catch (\Throwable $e) {
            Log::error("Failed to mark message {$messageId} as read in Microsoft Graph: " . $e->getMessage());
        }
    }
}