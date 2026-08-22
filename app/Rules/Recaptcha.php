<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Memverifikasi token Google reCAPTCHA v3 ke server Google.
 *
 * Aturan ini menjadi tidak aktif selama services.recaptcha.secret kosong,
 * supaya formulir tetap bisa dipakai saat pengembangan lokal dan saat kunci
 * belum diisi ketika deploy. Gunakan Recaptcha::aktif() untuk mengetahui
 * apakah aturan ini perlu dipasang.
 */
class Recaptcha implements ValidationRule
{
    public function __construct(
        private string $action,
    ) {}

    public static function aktif(): bool
    {
        return ! empty(config('services.recaptcha.secret'));
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! self::aktif()) {
            return;
        }

        if (! is_string($value) || $value === '') {
            $fail('Verifikasi keamanan gagal. Silakan muat ulang halaman dan coba lagi.');

            return;
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => config('services.recaptcha.secret'),
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ]);
        } catch (\Exception $e) {
            // Google tidak bisa dihubungi. Kiriman diteruskan supaya pemohon
            // asli tidak ikut terblokir saat jaringan bermasalah; batas laju
            // di route yang menahan penyalahgunaan.
            Log::warning('Verifikasi reCAPTCHA tidak bisa dijangkau, kiriman diloloskan', [
                'action' => $this->action,
                'exception' => $e,
            ]);

            return;
        }

        $hasil = $response->json();

        if (! ($hasil['success'] ?? false)) {
            Log::warning('Token reCAPTCHA ditolak Google', [
                'action' => $this->action,
                'error-codes' => $hasil['error-codes'] ?? null,
            ]);

            $fail('Verifikasi keamanan gagal. Silakan muat ulang halaman dan coba lagi.');

            return;
        }

        // Token yang sah untuk halaman lain tidak boleh dipakai di sini.
        if (isset($hasil['action']) && $hasil['action'] !== $this->action) {
            $fail('Verifikasi keamanan gagal. Silakan muat ulang halaman dan coba lagi.');

            return;
        }

        $skor = (float) ($hasil['score'] ?? 0);

        if ($skor < (float) config('services.recaptcha.min_score')) {
            Log::warning('Kiriman ditolak karena skor reCAPTCHA rendah', [
                'action' => $this->action,
                'score' => $skor,
            ]);

            $fail('Kiriman Anda terdeteksi sebagai aktivitas otomatis. Bila ini keliru, silakan hubungi petugas PPID.');
        }
    }
}
