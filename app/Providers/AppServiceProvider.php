<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Helper sınıfını autoload'a ekle
        if (file_exists(app_path('Helpers/ImageHelper.php'))) {
            require_once app_path('Helpers/ImageHelper.php');
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Rate Limiting tanımlamaları
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Form gönderimleri için rate limiting
        RateLimiter::for('form-submission', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
        });

        // Yorum gönderimi için rate limiting
        RateLimiter::for('review-submission', function (Request $request) {
            return Limit::perHour(5)->by($request->user()?->id ?: $request->ip());
        });

        // İlan oluşturma için rate limiting
        RateLimiter::for('listing-creation', function (Request $request) {
            return Limit::perDay(10)->by($request->user()?->id ?: $request->ip());
        });

        // Site ayarlarını tüm sayfalara gönder
        try {
            // Veritabanından ilk ayarı çek
            $settings = Setting::first();
            
            // Eğer ayar varsa gönder, yoksa boş gönder
            View::share('ayarlar', $settings);
            
        } catch (\Exception $e) {
            // Henüz veritabanı tablosu yoksa (migration yapılmadıysa) hata verme, devam et.
        }
    }
}
