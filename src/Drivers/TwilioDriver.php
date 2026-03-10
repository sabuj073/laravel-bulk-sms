<?php

namespace Sabuj073\BulkSms\Drivers;

use Illuminate\Support\Facades\Http;
use Sabuj073\BulkSms\SmsDriverInterface;

class TwilioDriver implements SmsDriverInterface
{
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function send(string $to, string $message, ?string $sender = null): array
    {
        $sid = $this->config['account_sid'] ?? '';
        $token = $this->config['auth_token'] ?? '';
        $from = $sender ?? $this->config['from'] ?? '';

        if (empty($sid) || empty($token) || empty($from)) {
            return ['success' => false, 'error' => 'Twilio credentials or from number not set'];
        }

        $url = "https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json";
        $response = Http::withBasicAuth($sid, $token)
            ->asForm()
            ->post($url, [
                'To' => $to,
                'From' => $from,
                'Body' => $message,
            ]);

        $body = $response->json() ?? [];
        $success = $response->successful() && empty($body['error_code']);
        return [
            'success' => $success,
            'status' => $response->status(),
            'body' => $body,
        ];
    }
}
