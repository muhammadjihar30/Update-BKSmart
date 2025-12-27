<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use App\Models\SystemSetting;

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
        // Use Bootstrap 5 pagination views globally
        Paginator::useBootstrapFive();

        // Share app name to all views
        View::composer('*', function ($view) {
            $appName = SystemSetting::get('app_name', 'BK Konseling');
            $view->with('appName', $appName);
        });
    }
}

