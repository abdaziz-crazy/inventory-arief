<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rules\Password;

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
        // Paksa semua tautan memakai https, hanya jika situs memang dialamatkan lewat https
        if (app()->environment('production') && str_starts_with(config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
        Password::defaults(function () {
            return Password::min(8)
                ->letters()      // harus ada huruf
                ->mixedCase()    // harus ada huruf besar dan kecil
                ->numbers();      // harus ada angka
        });
    }
}
