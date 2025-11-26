<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Notification;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // ✅ Force HTTPS in production to avoid 405 on POST
        if (env('APP_ENV') === 'production') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // 📨 Share unread notification count with all views
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            $unreadCount = auth()->check()
                ? \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count()
                : 0;

            $view->with('unreadNotificationCount', $unreadCount);
        });
    }
}
