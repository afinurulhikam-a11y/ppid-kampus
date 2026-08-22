<?php

namespace Tests\Feature;

use App\Models\KeberatanInformasi;
use App\Models\News;
use App\Models\PermintaanInformasi;
use App\Models\SurveyKepuasan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeranPenggunaTest extends TestCase
{
    use RefreshDatabase;

    public function test_akun_baru_berperan_petugas_bukan_admin(): void
    {
        $user = User::create([
            'name' => 'Petugas Baru',
            'email' => 'petugas@ppid.test',
            'password' => 'rahasia-sekali',
        ]);

        $this->assertSame(User::PERAN_PETUGAS, $user->fresh()->role);
        $this->assertFalse($user->fresh()->isAdmin());
    }

    public function test_petugas_boleh_membalas_permohonan_tapi_tidak_menghapusnya(): void
    {
        $petugas = $this->buatPengguna(User::PERAN_PETUGAS);
        $permintaan = PermintaanInformasi::create($this->dataPermintaan());
        $keberatan = KeberatanInformasi::create($this->dataKeberatan());

        $this->assertTrue($petugas->can('update', $permintaan), 'Petugas harus bisa membalas permohonan');
        $this->assertTrue($petugas->can('update', $keberatan), 'Petugas harus bisa membalas keberatan');

        $this->assertFalse($petugas->can('delete', $permintaan), 'Petugas tidak boleh menghapus permohonan');
        $this->assertFalse($petugas->can('delete', $keberatan), 'Petugas tidak boleh menghapus keberatan');
    }

    public function test_petugas_tidak_boleh_mengelola_berita(): void
    {
        $petugas = $this->buatPengguna(User::PERAN_PETUGAS);
        $berita = $this->buatBerita();

        $this->assertTrue($petugas->can('viewAny', News::class));
        $this->assertFalse($petugas->can('create', News::class));
        $this->assertFalse($petugas->can('update', $berita));
        $this->assertFalse($petugas->can('delete', $berita));
    }

    public function test_petugas_tidak_boleh_menghapus_jawaban_survey(): void
    {
        $petugas = $this->buatPengguna(User::PERAN_PETUGAS);
        $survey = SurveyKepuasan::create($this->dataSurvey());

        $this->assertFalse($petugas->can('delete', $survey));
    }

    public function test_admin_berwenang_penuh(): void
    {
        $admin = $this->buatPengguna(User::PERAN_ADMIN);
        $permintaan = PermintaanInformasi::create($this->dataPermintaan());
        $berita = $this->buatBerita();

        $this->assertTrue($admin->can('update', $permintaan));
        $this->assertTrue($admin->can('delete', $permintaan));
        $this->assertTrue($admin->can('create', News::class));
        $this->assertTrue($admin->can('delete', $berita));
    }

    public function test_hanya_admin_yang_boleh_mengelola_akun(): void
    {
        $admin = $this->buatPengguna(User::PERAN_ADMIN);
        $petugas = $this->buatPengguna(User::PERAN_PETUGAS);

        $this->assertTrue($admin->can('viewAny', User::class));
        $this->assertTrue($admin->can('create', User::class));
        $this->assertTrue($admin->can('update', $petugas));

        $this->assertFalse($petugas->can('viewAny', User::class));
        $this->assertFalse($petugas->can('create', User::class));
        $this->assertFalse($petugas->can('update', $admin), 'Petugas tidak boleh menaikkan perannya sendiri');
    }

    public function test_admin_tidak_bisa_menghapus_akunnya_sendiri(): void
    {
        $admin = $this->buatPengguna(User::PERAN_ADMIN);
        $lain = $this->buatPengguna(User::PERAN_PETUGAS);

        // Menghapus akun sendiri akan mengunci diri sendiri di luar panel.
        $this->assertFalse($admin->can('delete', $admin));
        $this->assertTrue($admin->can('delete', $lain));
    }

    private function buatPengguna(string $peran): User
    {
        return User::create([
            'name' => 'Pengguna '.$peran,
            'email' => $peran.'@ppid.test',
            'password' => 'rahasia-sekali',
            'role' => $peran,
        ]);
    }

    private function buatBerita(): News
    {
        return News::create([
            'title' => 'Berita Uji',
            'excerpt' => 'Ringkasan',
            'content' => 'Isi berita',
            'is_published' => true,
            'published_at' => now(),
            'user_id' => User::create([
                'name' => 'Penulis',
                'email' => 'penulis@ppid.test',
                'password' => 'rahasia-sekali',
            ])->id,
        ]);
    }

    private function dataPermintaan(): array
    {
        return [
            'rincian_informasi' => 'Data anggaran',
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

    private function dataSurvey(): array
    {
        return [
            'nama' => 'Responden',
            'email' => 'responden@example.com',
            'jenis_layanan' => 'Permohonan Informasi',
            'akses_informasi' => 4,
            'kecepatan_pelayanan' => 4,
            'kejelasan_informasi' => 4,
            'sikap_petugas' => 5,
            'prosedur_pelayanan' => 4,
            'sarana_prasarana' => 4,
        ];
    }
}
