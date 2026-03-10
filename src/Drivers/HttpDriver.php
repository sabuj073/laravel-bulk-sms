<?php

namespace Sabuj073\BulkSms\Drivers;

use Illuminate\Support\Facades\Http;
use Sabuj073\BulkSms\SmsDriverInterface;

class HttpDriver implements SmsDriverInterface
{
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function send(string $to, string $message, ?string $sender = null): array
    {
        $url = $this->config['url'] ?? '';
        if (empty($url)) {
            return ['success' => false, 'error' => 'SMS HTTP URL not configured'];
        }

        $params = $this->config['params'] ?? [];
        $payload = [
            $params['to'] ?? 'number' => $to,
            $params['message'] ?? 'message' => $message,
        ];
        if (($params['sender'] ?? null) && $sender) {
            $payload[$params['sender']] = $sender;
        }

        $auth = $this->config['auth'] ?? [];
        $request = Http::withHeaders($this->config['headers'] ?? []);

        if (($auth['type'] ?? 'none') === 'basic' && !empty($auth['username'])) {
            $request = $request->withBasicAuth($auth['username'], $auth['password'] ?? '');
        }
        if (($auth['type'] ?? '') === 'bearer' && !empty($auth['api_key'])) {
            $request = $request->withToken($auth['api_key']);
        }

        $method = strtoupper($this->config['method'] ?? 'GET');
        $response = $method === 'POST'
            ? $request->asForm()->post($url, $payload)
            : $request->get($url, $payload);

        $success = $response->successful();
        return [
            'success' => $success,
            'status' => $response->status(),
            'body' => $response->json() ?? $response->body(),
        ];
    }
}
