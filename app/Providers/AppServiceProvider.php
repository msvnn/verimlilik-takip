<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191); // Daha önce eklediğimiz MySQL fix'i

        // Ayarlar tablosu var mı kontrol et (Hata almamak için)
        if (Schema::hasTable('settings')) {
            // Tüm ayarları çek ve 'global_settings' adıyla her yerde ulaşılabilir yap!
            $settings = Setting::pluck('value', 'key')->toArray();
            View::share('global_settings', $settings);
        }
    }
}