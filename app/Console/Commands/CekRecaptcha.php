<?php

namespace App\Console\Commands;

use App\Rules\Recaptcha;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

/**
 * Memeriksa konfigurasi reCAPTCHA tanpa perlu membuka peramban.
 *
 * Dibuat setelah menemukan kasus nyata: site key dan secret key tertukar isinya.
 * Gejalanya membingungkan - formulir menolak semua kiriman, sementara tidak ada
 * pesan kesalahan di mana pun karena skrip Google gagal dimuat dalam diam.
 */
class CekRecaptcha extends Command
{
    protected $signature = 'ppid:cek-recaptcha';

    protected $description = 'Memeriksa apakah kunci reCAPTCHA terpasang dengan benar';

    private string $kesalahanTerakhir = '';

    public function handle(): int
    {
        $siteKey = config('services.recaptcha.site_key');
        $secret = config('services.recaptcha.secret');

        if (empty($siteKey) && empty($secret)) {
            $this->warn('reCAPTCHA belum dikonfigurasi.');
            $this->line('Formulir tetap berjalan tanpa penyaring bot; hanya batas laju kiriman yang aktif.');
            $this->line('Isi RECAPTCHA_SITE_KEY dan RECAPTCHA_SECRET di .env untuk mengaktifkannya.');

            return self::SUCCESS;
        }

        if (empty($siteKey) || empty($secret)) {
            $this->error('Hanya salah satu kunci yang terisi. Keduanya harus diisi.');

            return self::FAILURE;
        }

        $this->line('Memeriksa ke server Google...');

        $siteKeySah = $this->diterimaGoogle($siteKey);
        $secretSah = $this->diterimaGoogle($secret);

        if ($siteKeySah === null) {
            $this->error('Tidak bisa menghubungi Google: '.$this->kesalahanTerakhir);
            $this->line('Periksa koneksi internet server.');

            return self::FAILURE;
        }

        // Site key dipakai di halaman dan diterima api.js; secret key tidak.
        // Kalau justru secret yang diterima, isian keduanya tertukar.
        if (! $siteKeySah && $secretSah) {
            $this->error('RECAPTCHA_SITE_KEY dan RECAPTCHA_SECRET tertukar isinya.');
            $this->line('Tukar kedua nilainya di .env, lalu jalankan: php artisan config:clear');

            return self::FAILURE;
        }

        if (! $siteKeySah) {
            $this->error('RECAPTCHA_SITE_KEY ditolak Google.');
            $this->line('Salin ulang site key dari https://www.google.com/recaptcha/admin');
            $this->line('Pastikan kuncinya bertipe reCAPTCHA v3, bukan v2.');

            return self::FAILURE;
        }

        if ($secretSah) {
            $this->warn('RECAPTCHA_SECRET tampak berisi site key, bukan secret key.');
            $this->line('Periksa kembali di https://www.google.com/recaptcha/admin');

            return self::FAILURE;
        }

        $this->info('Konfigurasi reCAPTCHA sudah benar.');
        $this->line('Ambang skor: '.config('services.recaptcha.min_score'));
        $this->line('Aktif untuk formulir publik: '.(Recaptcha::aktif() ? 'ya' : 'tidak'));
        $this->newLine();
        $this->line('Pemeriksaan ini tidak bisa memastikan daftar domain sudah benar.');
        $this->line('Buka salah satu formulir di peramban: bila muncul peringatan kuning');
        $this->line('"Verifikasi keamanan tidak dapat dimuat", domain situs belum terdaftar.');

        return self::SUCCESS;
    }

    /**
     * api.js hanya menerima site key. Mengembalikan null bila Google tidak bisa
     * dihubungi, sehingga masalah jaringan tidak salah dilaporkan sebagai kunci
     * yang keliru.
     */
    private function diterimaGoogle(string $kunci): ?bool
    {
        try {
            return Http::timeout(15)
                ->get('https://www.google.com/recaptcha/api.js', ['render' => $kunci])
                ->successful();
        } catch (\Throwable $e) {
            $this->kesalahanTerakhir = $e->getMessage();

            return null;
        }
    }
}
