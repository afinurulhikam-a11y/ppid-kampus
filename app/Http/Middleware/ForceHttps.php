<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mengalihkan pengunjung yang datang lewat http ke https saat berjalan di
 * produksi.
 *
 * URL::forceScheme() hanya membuat tautan yang dihasilkan aplikasi memakai
 * https; pengunjung yang mengetik sendiri "http://" tidak ikut dialihkan.
 * Pengalihan di web server tetap lebih cepat, tetapi aturan di sini membuat
 * situs tetap aman meski konfigurasi server terlewat dipasang.
 */
class ForceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->secure() && app()->environment('production')) {
            return redirect()->secure($request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
