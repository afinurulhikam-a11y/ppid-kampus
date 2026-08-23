<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/**
 * Header keamanan dasar untuk seluruh halaman publik.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        if ($this->pakaiCsp($request)) {
            $response->headers->set('Content-Security-Policy', $this->policy());
        }

        return $response;
    }

    private function pakaiCsp(Request $request): bool
    {
        // Panel admin memakai Livewire dengan kebutuhan skrip yang berbeda,
        // jadi Content-Security-Policy hanya dipasang di halaman publik.
        if ($request->is('admin', 'admin/*')) {
            return false;
        }

        // Saat 'npm run dev' berjalan, seluruh aset dilayani server Vite di
        // origin lain - biasanya http://[::1]:5173. Alamat IPv6 tidak sah
        // sebagai sumber CSP sehingga tidak bisa diizinkan, dan akibatnya situs
        // lokal kehilangan seluruh gaya. Karena itu CSP dilewati khusus saat
        // pengembangan dengan server Vite hidup. Di lingkungan testing dan
        // produksi aturan tetap dipasang.
        if (app()->environment('local') && Vite::isRunningHot()) {
            return false;
        }

        return true;
    }

    /**
     * Sumber luar yang diizinkan hanya Google reCAPTCHA. Font Awesome sudah
     * dibundel lokal, sehingga tidak ada CDN lain yang perlu dibuka.
     */
    private function policy(): string
    {
        $recaptcha = 'https://www.google.com https://www.gstatic.com';
        $nonce = Vite::cspNonce();

        return implode('; ', [
            "default-src 'self'",

            // Setiap <script> di situs ini membawa nonce yang sama, sehingga
            // skrip sisipan hasil serangan XSS tidak akan dijalankan peramban.
            // 'strict-dynamic' membuat skrip yang dimuat oleh skrip bernonce
            // (misalnya berkas tambahan milik reCAPTCHA) tetap ikut dipercaya.
            // Daftar host disertakan sebagai cadangan untuk peramban lama yang
            // belum mengenal 'strict-dynamic'.
            "script-src 'nonce-{$nonce}' 'strict-dynamic' 'self' {$recaptcha} https:",

            // Seluruh atribut style="..." sudah dipindah menjadi kelas di
            // resources/css/partials/utilitas.css, dan setiap blok <style>
            // membawa nonce - sehingga 'unsafe-inline' tidak diperlukan lagi.
            // Konsekuensinya, atribut style="..." baru akan diabaikan peramban
            // tanpa pesan kesalahan.
            "style-src 'nonce-{$nonce}' 'self'",

            "img-src 'self' data:",
            "font-src 'self' data:",
            "connect-src 'self'",
            // 'self' diperlukan: halaman informasi menyematkan berkas PDF milik
            // situs sendiri lewat <iframe>. Tanpa ini peramban memblokir seluruh
            // penampil PDF dan pengunjung hanya melihat tombol unduh.
            "frame-src 'self' {$recaptcha}",
            "frame-ancestors 'self'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);
    }
}
