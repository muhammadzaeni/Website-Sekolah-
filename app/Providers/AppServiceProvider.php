<?php

namespace App\Providers;

use App\Models\SchoolSetting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        View::composer('*', function ($view) {
            if (array_key_exists('schoolSetting', $view->getData())) {
                return;
            }

            try {
                if (Schema::hasTable('school_settings')) {
                    $view->with('schoolSetting', SchoolSetting::current());
                }
            } catch (\Throwable $e) {
                // Skip during initial setup before migrations run
            }
        });
    }
}
