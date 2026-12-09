<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\SiteSetting;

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
        // Share site settings globally to all views if the table exists
        if (Schema::hasTable('site_settings')) {
            $siteSettings = SiteSetting::pluck('value', 'key')->all();
            View::share('globalSettings', $siteSettings);
        }
    }
}
