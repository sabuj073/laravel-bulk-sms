<?php

namespace Sabuj073\BulkSms\Drivers;

use Illuminate\Support\Facades\Http;
use Sabuj073\BulkSms\SmsDriverInterface;

class SslWirelessDriver implements SmsDriverInterface
{
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function send(string $to, string $message, ?string $sender = null): array
    {
        $url = $this->config['url'] ?? 'https://smsplus.sslwireless.com/api/v3/send-sms/plain';
        $response = Http::get($url, [
            'api_token' => $this->config['api_token'] ?? '',
            'sid' => $this->config['sid'] ?? '',
            'msisdn' => $to,
            'sms' => $message,
            'csms_id' => uniqid('', true),
        ]);

        $body = $response->json() ?? [];
        $success = $response->successful() && (($body['status'] ?? '') === 'SUCCESS' || ($body['success'] ?? false));
        return [
            'success' => $success,
            'status' => $response->status(),
            'body' => $body,
        ];
    }
}
