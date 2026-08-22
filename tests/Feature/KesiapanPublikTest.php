<?php

namespace Tests\Feature;

use App\Models\PermintaanInformasi;
use App\Rules\Recaptcha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class KesiapanPublikTest extends TestCase
{
    use RefreshDatabase;

    // ---------- reCAPTCHA ----------

    public function test_recaptcha_nonaktif_selama_kunci_kosong(): void
    {
        config(['services.recaptcha.secret' => null]);

        $this->assertFalse(Recaptcha::aktif());
    }

    public function test_kiriman_ditolak_saat_google_menyatakan_token_tidak_sah(): void
    {
        $this->aktifkanRecaptcha(['success' => false, 'error-codes' => ['invalid-input-response']]);

        $response = $this->post('/id/formulir/permintaaninformasi', $this->dataPermintaan(['recaptcha_token' => 'palsu']));

        $response->assertSessionHasErrors('recaptcha_token');
        $this->assertDatabaseCount('permintaan_informasi', 0);
    }

    public function test_kiriman_ditolak_saat_skor_di_bawah_ambang(): void
    {
        $this->aktifkanRecaptcha(['success' => true, 'score' => 0.1, 'action' => 'permintaan_informasi']);

        $response = $this->post('/id/formulir/permintaaninformasi', $this->dataPermintaan(['recaptcha_token' => 'skor-rendah']));

        $response->assertSessionHasErrors('recaptcha_token');
        $this->assertDatabaseCount('permintaan_informasi', 0);
    }

    public function test_kiriman_diterima_saat_token_sah(): void
    {
        Mail::fake();
        $this->aktifkanRecaptcha(['success' => true, 'score' => 0.9, 'action' => 'permintaan_informasi']);

        $response = $this->post('/id/formulir/permintaaninformasi', $this->dataPermintaan(['recaptcha_token' => 'sah']));

        $response->assertSessionHas('success');
        $this->assertDatabaseCount('permintaan_informasi', 1);
    }

    public function test_token_untuk_halaman_lain_tidak_bisa_dipakai_ulang(): void
    {
        $this->aktifkanRecaptcha(['success' => true, 'score' => 0.9, 'action' => 'halaman_lain']);

        $response = $this->post('/id/formulir/permintaaninformasi', $this->dataPermintaan(['recaptcha_token' => 'salah-aksi']));

        $response->assertSessionHasErrors('recaptcha_token');
    }

    public function test_kiriman_tetap_diteruskan_saat_google_tidak_bisa_dihubungi(): void
    {
        Mail::fake();
        config(['services.recaptcha.secret' => 'rahasia']);
        Http::fake(function () {
            throw new \RuntimeException('jaringan mati');
        });

        $response = $this->post('/id/formulir/permintaaninformasi', $this->dataPermintaan(['recaptcha_token' => 'apa-saja']));

        // Pemohon asli tidak boleh ikut terblokir saat layanan Google bermasalah.
        $response->assertSessionHas('success');
    }

    // ---------- Batas laju ----------

    public function test_formulir_menolak_kiriman_berlebihan(): void
    {
        Mail::fake();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/id/formulir/permintaaninformasi', $this->dataPermintaan());
        }

        $this->post('/id/formulir/permintaaninformasi', $this->dataPermintaan())
            ->assertStatus(429);
    }

    // ---------- Validasi ----------

    public function test_nik_harus_16_angka(): void
    {
        $this->post('/id/formulir/permintaaninformasi', $this->dataPermintaan(['nik' => 'abcdefghijklmnop']))
            ->assertSessionHasErrors('nik');

        $this->post('/id/formulir/permintaaninformasi', $this->dataPermintaan(['nik' => '123']))
            ->assertSessionHasErrors('nik');
    }

    public function test_telepon_harus_berupa_angka(): void
    {
        $this->post('/id/formulir/permintaaninformasi', $this->dataPermintaan(['telepon' => 'bukan nomor']))
            ->assertSessionHasErrors('telepon');
    }

    public function test_teks_sangat_panjang_ditolak(): void
    {
        $this->post('/id/formulir/permintaaninformasi', $this->dataPermintaan(['rincian_informasi' => str_repeat('a', 6000)]))
            ->assertSessionHasErrors('rincian_informasi');
    }

    // ---------- Halaman error ----------

    public function test_halaman_404_memakai_tampilan_situs_dan_ikut_bahasa(): void
    {
        foreach (['id', 'en', 'zh', 'ar'] as $locale) {
            $response = $this->get('/'.$locale.'/halaman-yang-tidak-ada');
            $pesan = require lang_path($locale.'/messages.php');

            $response->assertStatus(404);
            $response->assertSee($pesan['errors']['404']['title'], false);
        }
    }

    // ---------- Sitemap & metadata ----------

    public function test_sitemap_berisi_semua_bahasa_dan_xml_valid(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml, 'Sitemap bukan XML yang valid');

        foreach (['id', 'en', 'zh', 'ar'] as $locale) {
            $response->assertSee(url($locale.'/formulir/permintaaninformasi'), false);
        }
    }

    public function test_halaman_publik_membawa_metadata_berbagi(): void
    {
        $response = $this->get('/id');

        $response->assertSee('<meta name="description"', false);
        $response->assertSee('<meta property="og:title"', false);
        $response->assertSee('rel="canonical"', false);
        $response->assertSee('hreflang="ar"', false);
    }

    // ---------- Header keamanan ----------

    public function test_header_keamanan_terpasang_di_halaman_publik(): void
    {
        $response = $this->get('/id');

        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertStringContainsString("default-src 'self'", $response->headers->get('Content-Security-Policy'));
    }

    // ---------- Survey ----------

    public function test_survey_menolak_kiriman_kedua_dari_email_yang_sama(): void
    {
        $this->postJson('/id/publikasi/surveykepuasan/submit', $this->dataSurvey())
            ->assertCreated();

        $this->postJson('/id/publikasi/surveykepuasan/submit', $this->dataSurvey())
            ->assertStatus(429);

        $this->assertDatabaseCount('survey_kepuasans', 1);
    }

    public function test_survey_mengembalikan_kesalahan_per_kolom(): void
    {
        $response = $this->postJson('/id/publikasi/surveykepuasan/submit', $this->dataSurvey([
            'email' => 'bukan-email',
            'akses_informasi' => 9,
        ]));

        // Halaman survey menampilkan daftar ini satu per satu, jadi strukturnya
        // harus tetap ada - bukan sekadar satu pesan umum.
        $response->assertStatus(422);
        $response->assertJsonStructure(['success', 'message', 'errors' => ['email', 'akses_informasi']]);
    }

    // ---------- Data pribadi ----------

    public function test_nik_tersimpan_dalam_keadaan_terenkripsi(): void
    {
        Mail::fake();

        $permintaan = PermintaanInformasi::create($this->dataPermintaan());

        $mentah = DB::table('permintaan_informasi')->where('id', $permintaan->id)->value('nik');

        $this->assertNotSame('3374010101900001', $mentah, 'NIK tidak boleh tersimpan apa adanya');
        $this->assertSame('3374010101900001', $permintaan->fresh()->nik, 'NIK harus terbaca kembali lewat model');
    }

    // ---------- Aksesibilitas ----------

    public function test_halaman_menyediakan_tautan_lompat_ke_konten(): void
    {
        $response = $this->get('/id');

        $response->assertSee('class="skip-link"', false);
        $response->assertSee('id="konten-utama"', false);
    }

    public function test_setiap_halaman_punya_satu_h1(): void
    {
        foreach (['/id', '/id/profil/kontak', '/id/publikasi/berita', '/id/tracking'] as $path) {
            $isi = $this->get($path)->getContent();

            $this->assertSame(1, substr_count($isi, '<h1'), "Halaman {$path} harus punya tepat satu <h1>");
        }
    }

    // ---------- Mode produksi ----------

    public function test_error_produksi_tidak_membocorkan_stack_trace(): void
    {
        config(['app.debug' => false]);

        Route::get('/uji-error-produksi', function () {
            throw new \RuntimeException('rahasia internal: kredensial database');
        })->middleware('web');

        $response = $this->get('/uji-error-produksi');

        $response->assertStatus(500);
        $response->assertDontSee('rahasia internal', false);
        $response->assertDontSee('RuntimeException', false);
        $response->assertSee(__('messages.errors.500.title'), false);
    }

    // ---------- Kebijakan keamanan konten ----------

    public function test_tidak_ada_atribut_style_tersisa_di_view_web(): void
    {
        // style-src tidak lagi mengizinkan 'unsafe-inline', sehingga atribut
        // style="..." akan diabaikan peramban tanpa pesan kesalahan apa pun.
        // Test ini membuat kelalaian itu ketahuan sejak awal.
        $pelanggar = [];

        foreach ($this->berkasViewWeb() as $berkas) {
            $isi = file_get_contents($berkas);

            if (preg_match('/\sstyle="/', $isi)) {
                $pelanggar[] = str_replace(base_path().DIRECTORY_SEPARATOR, '', $berkas);
            }
        }

        $this->assertSame([], $pelanggar,
            "Pindahkan gaya ini menjadi kelas di resources/css/partials/utilitas.css:
".implode("
", $pelanggar));
    }

    public function test_setiap_blok_style_dan_script_membawa_nonce(): void
    {
        $pelanggar = [];

        foreach ($this->berkasViewWeb() as $berkas) {
            $isi = file_get_contents($berkas);

            foreach (['style', 'script'] as $tag) {
                if (preg_match('/<'.$tag.'(?![^>]*nonce=)/', $isi)) {
                    $pelanggar[] = basename($berkas).' <'.$tag.'>';
                }
            }
        }

        $this->assertSame([], $pelanggar,
            "Tambahkan nonce=\"{{ Vite::cspNonce() }}\" pada tag berikut:
".implode("
", $pelanggar));
    }

    /**
     * Template email dikecualikan: klien email membuang blok <style>, sehingga
     * di sana inline style justru diperlukan, dan CSP situs tidak berlaku.
     *
     * @return list<string>
     */
    private function berkasViewWeb(): array
    {
        $berkas = [];

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator(resource_path('views'))
        );

        foreach ($iterator as $item) {
            if (! $item->isFile() || ! str_ends_with($item->getFilename(), '.blade.php')) {
                continue;
            }

            if (str_contains(str_replace(DIRECTORY_SEPARATOR, '/', $item->getPathname()), '/views/emails/')) {
                continue;
            }

            $berkas[] = $item->getPathname();
        }

        return $berkas;
    }

    // ---------- Pembantu ----------

    private function aktifkanRecaptcha(array $jawaban): void
    {
        config(['services.recaptcha.secret' => 'rahasia', 'services.recaptcha.min_score' => 0.5]);

        Http::fake([
            'www.google.com/recaptcha/api/siteverify' => Http::response($jawaban),
        ]);
    }

    private function dataSurvey(array $ganti = []): array
    {
        return array_merge([
            'nama' => 'Responden Uji',
            'email' => 'responden@example.com',
            'jenis_layanan' => 'Permohonan Informasi',
            'akses_informasi' => 4,
            'kecepatan_pelayanan' => 4,
            'kejelasan_informasi' => 4,
            'sikap_petugas' => 5,
            'prosedur_pelayanan' => 4,
            'sarana_prasarana' => 4,
        ], $ganti);
    }

    private function dataPermintaan(array $ganti = []): array
    {
        return array_merge([
            'rincian_informasi' => 'Data anggaran tahun berjalan',
            'tujuan' => 'Penelitian',
            'nama' => 'Pemohon Uji',
            'nik' => '3374010101900001',
            'alamat' => 'Semarang',
            'telepon' => '081234567890',
            'email' => 'pemohon@example.com',
            'pengguna_informasi' => 'perorangan',
            'cara_memperoleh' => 'email',
            'format_informasi' => 'terekam',
        ], $ganti);
    }
}
