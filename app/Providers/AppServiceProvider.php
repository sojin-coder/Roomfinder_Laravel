<?php
namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            try {
                $setting = Setting::first();
            } catch (\Throwable $e) {
                $setting = null;
            }

            $view->with('setting', $setting ?: (object) [
                'site_name' => 'RoomFinder',
                'slogan' => 'Find a Room. Start Your Journey.',
                'logo_url' => null,
            ]);
        });
    }
}