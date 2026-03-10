<?php

namespace Sabuj073\BulkSms;

use Illuminate\Support\ServiceProvider;

class BulkSmsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/bulk-sms.php', 'bulk-sms');

        $this->app->singleton(BulkSmsManager::class, function ($app) {
            return new BulkSmsManager(config('bulk-sms'));
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/bulk-sms.php' => config_path('bulk-sms.php'),
            ], 'bulk-sms-config');
        }
    }
}
