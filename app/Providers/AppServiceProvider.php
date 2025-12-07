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
        // Register notification composer for all layouts
        view()->composer(
            ['layouts.admin', 'layouts.teacher', 'layouts.student', 'layouts.app'],
            \App\View\Composers\NotificationComposer::class
        );
    }
}
