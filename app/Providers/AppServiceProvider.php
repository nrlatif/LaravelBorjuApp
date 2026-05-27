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
        $url = config('app.url');
        if (str_starts_with($url, 'https://')) {
            \URL::forceScheme('https');
        } else {
            \URL::forceScheme('http');
        }
        \URL::forceRootUrl($url);

        // Auto check & repair broken or missing storage symlink
        $storageLink = public_path('storage');
        if (is_link($storageLink) && !file_exists($storageLink)) {
            try {
                @unlink($storageLink);
            } catch (\Throwable $e) {}
        }
        if (!file_exists($storageLink)) {
            try {
                \Illuminate\Support\Facades\Artisan::call('storage:link');
            } catch (\Throwable $e) {}
        }
    }
}
