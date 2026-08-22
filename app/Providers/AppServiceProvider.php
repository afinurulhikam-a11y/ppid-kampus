<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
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
        // Semua tautan dan redirect memakai https saat berjalan di produksi,
        // termasuk yang dibuat di dalam email.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Satu nonce per permintaan, dipakai di Content-Security-Policy dan di
        // setiap tag <script>. Dengan begitu script-src tidak perlu lagi
        // membuka 'unsafe-inline' - celah utama yang dimanfaatkan serangan XSS.
        Vite::useCspNonce();
    }
}
