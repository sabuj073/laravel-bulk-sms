<?php

namespace Sabuj073\BulkSms;

interface SmsDriverInterface
{
    public function send(string $to, string $message, ?string $sender = null): array;
}
