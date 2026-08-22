<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Header keamanan dasar untuk seluruh halaman publik.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Panel admin memakai Livewire dengan kebutuhan skrip yang berbeda,
        // jadi Content-Security-Policy hanya dipasang di halaman publik.
        $halamanAdmin = $request->is('admin', 'admin/*');

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        if (! $halamanAdmin) {
            $response->headers->set('Content-Security-Policy', $this->policy());
        }

        return $response;
    }

    /**
     * Sumber luar yang diizinkan hanya Google reCAPTCHA. Font Awesome sudah
     * dibundel lokal, sehingga tidak ada CDN lain yang perlu dibuka.
     */
    private function policy(): string
    {
        $recaptcha = 'https://www.google.com https://www.gstatic.com';

        return implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' {$recaptcha}",
            "style-src 'self' 'unsafe-inline'",
            "img-src 'self' data:",
            "font-src 'self' data:",
            "connect-src 'self'",
            "frame-src {$recaptcha}",
            "frame-ancestors 'self'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);
    }
}
