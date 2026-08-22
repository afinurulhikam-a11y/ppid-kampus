<?php

namespace Tests\Feature;

use App\Mail\PermintaanInformasiMail;
use App\Mail\PermohonanBaruMail;
use App\Models\KeberatanInformasi;
use App\Models\PermintaanInformasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PermohonanTest extends TestCase
{
    use RefreshDatabase;

    public function test_permohonan_informasi_mendapat_nomor_registrasi(): void
    {
        $response = $this->post('/id/formulir/permintaaninformasi', $this->dataPermintaan());

        $response->assertSessionHas('success');
        $this->assertSame(
            'REQ-'.date('Ym').'-000001',
            PermintaanInformasi::first()->nomor_registrasi
        );
    }

    public function test_nomor_registrasi_tidak_pernah_kembar(): void
    {
        foreach (range(1, 5) as $i) {
            PermintaanInformasi::create($this->dataPermintaan());
        }

        $nomor = PermintaanInformasi::pluck('nomor_registrasi');

        $this->assertCount(5, $nomor->unique());
        $this->assertSame('REQ-'.date('Ym').'-000005', $nomor->last());
    }

    public function test_keberatan_bisa_dilacak_dengan_email_pemohon(): void
    {
        $keberatan = KeberatanInformasi::create($this->dataKeberatan());

        $response = $this->post('/id/tracking/check', [
            'nomor_registrasi' => $keberatan->nomor_registrasi,
            'email' => 'pemohon@example.com',
        ]);

        $response->assertOk();
        $response->assertViewIs('tracking.detail');
        $response->assertViewHas('type', 'keberatan');
    }

    public function test_keberatan_tidak_terbuka_dengan_email_yang_salah(): void
    {
        $keberatan = KeberatanInformasi::create($this->dataKeberatan());

        $response = $this->post('/id/tracking/check', [
            'nomor_registrasi' => $keberatan->nomor_registrasi,
            'email' => 'oranglain@example.com',
        ]);

        $response->assertSessionHasErrors('error');
    }

    public function test_endpoint_publik_tidak_membocorkan_identitas_pemohon(): void
    {
        $permintaan = PermintaanInformasi::create($this->dataPermintaan());

        $response = $this->getJson('/api/permintaan/'.$permintaan->nomor_registrasi);

        $response->assertOk();
        $response->assertJsonMissingPath('data.nama');
        $response->assertJsonMissingPath('data.email');
        $response->assertJsonPath('data.status', 'pending');
    }

    public function test_pemohon_dan_petugas_sama_sama_dapat_email(): void
    {
        Mail::fake();
        config(['ppid.email' => 'petugas@ppid.test']);

        $this->post('/id/formulir/permintaaninformasi', $this->dataPermintaan());

        // Mailable memakai antrean, jadi diperiksa dengan assertQueued.
        Mail::assertQueued(PermintaanInformasiMail::class, fn ($mail) => $mail->hasTo('pemohon@example.com'));
        Mail::assertQueued(PermohonanBaruMail::class, fn ($mail) => $mail->hasTo('petugas@ppid.test'));
    }

    public function test_petugas_diberi_tahu_saat_ada_keberatan_baru(): void
    {
        Mail::fake();
        config(['ppid.email' => 'petugas@ppid.test']);

        $this->post('/id/formulir/keberataninformasi', $this->dataKeberatan());

        Mail::assertQueued(PermohonanBaruMail::class, fn ($mail) => $mail->hasTo('petugas@ppid.test'));
    }

    public function test_pemberitahuan_dilewati_kalau_email_petugas_belum_diisi(): void
    {
        Mail::fake();
        config(['ppid.email' => null]);

        $response = $this->post('/id/formulir/permintaaninformasi', $this->dataPermintaan());

        // Permohonan tetap harus berhasil walau petugas tidak diberi tahu.
        $response->assertSessionHas('success');
        Mail::assertNotQueued(PermohonanBaruMail::class);
    }

    public function test_panel_admin_dilayani_di_path_admin(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    private function dataPermintaan(): array
    {
        return [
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
        ];
    }

    private function dataKeberatan(): array
    {
        return [
            'nomor_pendaftaran' => 'REQ-'.date('Ym').'-000001',
            'nama' => 'Pemohon Uji',
            'alamat' => 'Semarang',
            'pekerjaan' => 'Mahasiswa',
            'telepon' => '081234567890',
            'email' => 'pemohon@example.com',
            'alasan' => ['permohonan_ditolak'],
            'tanggal_tanggapan' => now()->toDateTimeString(),
        ];
    }
}
