<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\PermintaanInformasiMail;
use App\Mail\PermohonanBaruMail;
use App\Models\PermintaanInformasi;
use App\Rules\Recaptcha;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PermintaanInformasiController extends Controller
{
    public function submit(Request $request)
    {
        // Validasi data
        // Batas panjang dipasang di semua kolom teks supaya kiriman otomatis
        // tidak bisa menjejali database dengan ribuan karakter.
        $validated = $request->validate([
            'rincian_informasi' => 'required|string|max:5000',
            'tujuan' => 'required|string|max:2000',
            'nama' => 'required|string|max:255',
            'nik' => 'required|digits:16',
            'alamat' => 'required|string|max:500',
            'telepon' => ['required', 'string', 'max:20', 'regex:/^[0-9+][0-9\s().-]{7,}$/'],
            'email' => 'required|email|max:255',
            'nama_lembaga' => 'nullable|string|max:255',
            'jabatan_pemohon' => 'nullable|string|max:255',
            'pengguna_informasi' => 'required|in:perorangan,lembaga',
            'cara_memperoleh' => 'required|in:langsung,email,fax,via_pos',
            'format_informasi' => 'required|in:tercetak,terekam',
            'recaptcha_token' => Recaptcha::aktif() ? ['required', new Recaptcha('permintaan_informasi')] : [],
        ], [
            'nik.digits' => 'Nomor KTP/NIK harus terdiri dari 16 angka.',
            'telepon.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, dan tanda + ( ) - .',
        ], [
            'rincian_informasi' => 'rincian informasi',
            'tujuan' => 'tujuan penggunaan',
            'nik' => 'nomor KTP/NIK',
            'nama_lembaga' => 'nama lembaga',
            'jabatan_pemohon' => 'jabatan pemohon',
            'pengguna_informasi' => 'pengguna informasi',
            'cara_memperoleh' => 'cara memperoleh informasi',
            'format_informasi' => 'format informasi',
        ]);

        unset($validated['recaptcha_token']);

        // Simpan ke database
        try {
            $permintaan = PermintaanInformasi::create($validated);
        } catch (\Exception $e) {
            // Tanpa ini penyebab kegagalan tidak pernah sampai ke admin.
            Log::error('Gagal menyimpan permintaan informasi', ['exception' => $e]);

            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengirim permohonan. Silakan coba lagi.');
        }

        // Permohonan sudah tersimpan. Email hanya konfirmasi, jadi kegagalan
        // pengiriman tidak boleh dilaporkan sebagai permohonan yang gagal -
        // pemohon tetap harus menerima nomor registrasinya.
        try {
            // Data diambil dari model, bukan dari input, supaya kolom opsional
            // yang tidak diisi tetap ada sebagai null di template email.
            Mail::to($permintaan->email, $permintaan->nama)
                ->send(new PermintaanInformasiMail($permintaan->toArray()));
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email konfirmasi permintaan informasi', [
                'nomor_registrasi' => $permintaan->nomor_registrasi,
                'exception' => $e,
            ]);
        }

        $this->beritahuPetugas($permintaan);

        return redirect()->back()->with('success', 'Permohonan informasi berhasil dikirim. Nomor registrasi Anda: ' . $permintaan->nomor_registrasi . '. Silakan cek email Anda untuk detail lebih lanjut.');
    }

    /**
     * Memberi tahu petugas PPID bahwa ada permohonan masuk. Tanpa ini
     * permohonan baru hanya terlihat kalau panel admin kebetulan dibuka.
     */
    private function beritahuPetugas(PermintaanInformasi $permintaan): void
    {
        $tujuan = config('ppid.email');

        if (empty($tujuan)) {
            return;
        }

        try {
            Mail::to($tujuan)->send(new PermohonanBaruMail(
                jenis: 'Permohonan Informasi',
                nomorRegistrasi: $permintaan->nomor_registrasi,
                rincian: [
                    'Nama Pemohon' => $permintaan->nama,
                    'Email' => $permintaan->email,
                    'Telepon' => $permintaan->telepon,
                    'Pengguna Informasi' => $permintaan->pengguna_informasi,
                    'Nama Lembaga' => $permintaan->nama_lembaga,
                    'Rincian Informasi' => $permintaan->rincian_informasi,
                    'Tujuan Penggunaan' => $permintaan->tujuan,
                    'Cara Memperoleh' => $permintaan->cara_memperoleh,
                    'Format Informasi' => $permintaan->format_informasi,
                ],
            ));
        } catch (\Exception $e) {
            Log::error('Gagal mengirim pemberitahuan permohonan baru ke petugas PPID', [
                'nomor_registrasi' => $permintaan->nomor_registrasi,
                'exception' => $e,
            ]);
        }
    }

    /**
     * Dipakai formulir keberatan untuk mengisi otomatis tanggal tanggapan dari
     * nomor permohonan. Endpoint ini terbuka untuk umum, jadi jawabannya
     * dibatasi pada tanggal tanggapan dan status saja - identitas pemohon
     * tidak pernah ikut dikirim.
     */
    public function getByNomor($nomorRegistrasi)
    {
        $permintaan = PermintaanInformasi::where('nomor_registrasi', $nomorRegistrasi)->first();

        if (!$permintaan) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor registrasi tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'nomor_registrasi' => $permintaan->nomor_registrasi,
                'replied_at' => $permintaan->replied_at ? $permintaan->replied_at->format('Y-m-d\TH:i') : null,
                'status' => $permintaan->status,
            ]
        ]);
    }
}
