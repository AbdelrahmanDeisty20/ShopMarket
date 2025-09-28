<?php

namespace App\Providers;

use BezhanSalleh\FilamentLanguageSwitch\Http\Livewire\FilamentLanguageSwitch;
use BezhanSalleh\FilamentLanguageSwitch\LanguageSwitch;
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
        LanguageSwitch::configureUsing(function (LanguageSwitch $switch) {
            $switch->locales(['ar', 'en']);
        });

        // تعيين اللغة أولاً
        app()->setLocale(session('lang', config('app.locale')));

        // بعد كده تحميل الإعدادات
        $setting = app(\App\Settings\GeneralSettings::class);
        view()->share('setting', $setting);
    }
}
