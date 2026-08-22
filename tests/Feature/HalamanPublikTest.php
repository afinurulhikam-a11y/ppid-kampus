<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanPublikTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_halaman_render_di_semua_bahasa(): void
    {
        $paths = [
            '', '/profil/tugas', '/profil/profilppid', '/profil/strukturorganisasi',
            '/profil/visimisi', '/profil/kontak', '/publikasi/berita', '/publikasi/direktori',
            '/publikasi/surveykepuasan', '/formulir/permintaaninformasi', '/formulir/keberataninformasi',
            '/informasi/informasiberkala', '/informasi/informasiberkala/lhkpn',
            '/informasi/informasisertamerta', '/informasi/informasisetiapsaat',
            '/informasi/informasisetiapsaat/pedoman', '/informasi/informasisetiapsaat/datastatistik',
            '/informasi/informasisetiapsaat/layananinformasipublik',
            '/informasi/informasisetiapsaat/jadwalpelayanan', '/informasi/informasidikecualikan',
            '/informasi/regulasi', '/informasi/daftarinformasipublik',
            '/layanan/prosedurkeberatan', '/layanan/maklumat', '/layanan/standarpelayanan',
            '/tracking',
        ];

        $gagal = [];

        foreach (['id', 'en', 'zh', 'ar'] as $locale) {
            foreach ($paths as $path) {
                $url = '/'.$locale.$path;
                $status = $this->get($url)->getStatusCode();

                if ($status !== 200) {
                    $gagal[] = $url.' => '.$status;
                }
            }
        }

        $this->assertSame([], $gagal, "Halaman gagal render:\n".implode("\n", $gagal));
    }
}
