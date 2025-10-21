<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 加载订阅通知配置
        config([
            'subscription.notify_email' => env('SUBSCRIPTION_NOTIFY_EMAIL', 'taterli1024@gmail.com'),
        ]);
    }
}
