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

        if ($siteKeySah === null) {
            $this->error('Tidak bisa menghubungi Google: '.$this->kesalahanTerakhir);
            $this->line('Periksa koneksi internet server.');

            return self::FAILURE;
        }

        if (! $siteKeySah) {
            $this->error('Google menolak RECAPTCHA_SITE_KEY pada endpoint reCAPTCHA v3.');
            $this->newLine();
            $this->line('Penyebab yang paling sering, berurutan dari yang paling mungkin:');
            $this->line('  1. Kuncinya bertipe v2, bukan v3. Buka');
            $this->line('     https://www.google.com/recaptcha/admin lalu lihat baris');
            $this->line('     "reCAPTCHA type" pada pengaturan situs. Kode di sini hanya');
            $this->line('     bekerja dengan v3.');
            $this->line('  2. Site key salah salin, atau situsnya sudah dihapus.');
            $this->newLine();
            $this->line('Perintah ini tidak bisa memastikan yang mana - periksa langsung di');
            $this->line('konsol reCAPTCHA.');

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
     * Menguji apakah endpoint reCAPTCHA v3 menerima kunci ini.
     *
     * Catatan: jawaban 200 di sini TIDAK membuktikan sebuah nilai adalah site
     * key, dan 400 tidak membuktikan nilainya tertukar - endpoint ini pernah
     * menjawab 200 untuk nilai yang bukan site key. Karena itu hasilnya hanya
     * dilaporkan apa adanya, tanpa menyimpulkan sebabnya.
     *
     * Mengembalikan null bila Google tidak bisa dihubungi, sehingga masalah
     * jaringan tidak salah dilaporkan sebagai kunci yang keliru.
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
