# Laravel Bulk SMS

Bulk SMS for Laravel with configurable gateways. Supports generic HTTP API (value/paid format), SSL Wireless, and Twilio.

## Installation

```bash
composer require sabuj073/laravel-bulk-sms
```

```bash
php artisan vendor:publish --tag=bulk-sms-config
```

## Configuration

Set `BULK_SMS_DRIVER` to one of: `http`, `ssl_wireless`, `twilio`.

### Generic HTTP driver (any gateway – value/paid format)

Use when your provider gives you a URL and parameter names (e.g. `number`, `message`, `sender`).

```env
BULK_SMS_DRIVER=http
BULK_SMS_HTTP_URL=https://api.your-gateway.com/send
BULK_SMS_HTTP_METHOD=GET
BULK_SMS_PARAM_TO=number
BULK_SMS_PARAM_MESSAGE=message
BULK_SMS_PARAM_SENDER=sender
BULK_SMS_AUTH_TYPE=basic
BULK_SMS_USERNAME=user
BULK_SMS_PASSWORD=pass
```

Or `BULK_SMS_AUTH_TYPE=bearer` with `BULK_SMS_API_KEY`.

### SSL Wireless

```env
BULK_SMS_DRIVER=ssl_wireless
SSL_SMS_API_TOKEN=your_token
SSL_SMS_SID=your_sid
```

### Twilio

```env
BULK_SMS_DRIVER=twilio
TWILIO_ACCOUNT_SID=xxx
TWILIO_AUTH_TOKEN=xxx
TWILIO_FROM=+1234567890
```

## Usage

```php
use Sabuj073\BulkSms\BulkSmsManager;

$sms = app(BulkSmsManager::class);
$result = $sms->send('+8801XXXXXXXXX', 'Your message');
// $result = ['success' => true/false, 'status' => 200, 'body' => ...]

$results = $sms->sendBulk(['+8801...', '+8801...'], 'Bulk message');
```

Use another driver once:

```php
$sms->driver('twilio')->send($to, $message);
```
