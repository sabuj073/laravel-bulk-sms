<?php

namespace Sabuj073\BulkSms;

use Sabuj073\BulkSms\Drivers\HttpDriver;
use Sabuj073\BulkSms\Drivers\SslWirelessDriver;
use Sabuj073\BulkSms\Drivers\TwilioDriver;

class BulkSmsManager
{
    protected array $config;
    protected ?SmsDriverInterface $driver = null;
    protected ?string $currentDriver = null;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function driver(?string $name = null): SmsDriverInterface
    {
        $name = $name ?? $this->config['default'];
        if ($this->driver && $this->currentDriver === $name) {
            return $this->driver;
        }
        $this->currentDriver = $name;
        $driverConfig = $this->config['drivers'][$name] ?? null;
        if (!$driverConfig) {
            throw new \InvalidArgumentException("SMS driver [{$name}] is not configured.");
        }
        $this->driver = $this->resolveDriver($driverConfig);
        return $this->driver;
    }

    protected function resolveDriver(array $config): SmsDriverInterface
    {
        return match ($config['driver'] ?? 'http') {
            'http' => new HttpDriver($config),
            'ssl_wireless' => new SslWirelessDriver($config),
            'twilio' => new TwilioDriver($config),
            default => new HttpDriver($config),
        };
    }

    public function send(string $to, string $message, ?string $sender = null): array
    {
        return $this->driver()->send($to, $message, $sender);
    }

    public function sendBulk(array $recipients, string $message, ?string $sender = null): array
    {
        $results = [];
        foreach ($recipients as $to) {
            $results[$to] = $this->send($to, $message, $sender);
        }
        return $results;
    }
}
