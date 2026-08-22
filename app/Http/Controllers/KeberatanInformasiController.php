<?php

namespace App\Http\Controllers;

use App\Mail\PermohonanBaruMail;
use App\Models\KeberatanInformasi;
use App\Rules\Recaptcha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class KeberatanInformasiController extends Controller
{
    public function submit(Request $request)
    {
        // Prevent duplicate submission - check if same data exists within last 1 minute
        $recentSubmission = KeberatanInformasi::where('nama', $request->nama)
            ->where('telepon', $request->telepon)
            ->where('created_at', '>', now()->subMinute())
            ->first();

        if ($recentSubmission) {
            return redirect()->back()->with('success', 'Pernyataan keberatan sudah dikirim sebelumnya dengan Nomor Registrasi: ' . $recentSubmission->nomor_registrasi);
        }

        // Validasi data
        $alasanSah = [
            'permohonan_ditolak',
            'informasi_berkala_tidak_disediakan',
            'permintaan_tidak_ditanggapi',
            'permintaan_ditanggapi_tidak_sebagaimana',
            'permintaan_tidak_dipenuhi',
            'biaya_tidak_wajar',
            'informasi_melebihi_waktu',
        ];

        $validated = $request->validate([
            'nomor_pendaftaran' => 'required|string|max:50',
            'tujuan_penggunaan' => 'nullable|string|max:2000',
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'pekerjaan' => 'required|string|max:255',
            'telepon' => ['required', 'string', 'max:20', 'regex:/^[0-9+][0-9\s().-]{7,}$/'],
            'email' => 'required|email|max:255',
            'nama_kuasa' => 'nullable|string|max:255',
            'alamat_kuasa' => 'nullable|string|max:500',
            'telepon_kuasa' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+][0-9\s().-]{7,}$/'],
            'alasan' => 'required|array|min:1',
            'alasan.*' => ['string', 'in:'.implode(',', $alasanSah)],
            'tanggal_tanggapan' => 'required|date',
            'recaptcha_token' => Recaptcha::aktif() ? ['required', new Recaptcha('keberatan_informasi')] : [],
        ], [
            'telepon.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, dan tanda + ( ) - .',
            'telepon_kuasa.regex' => 'Nomor telepon kuasa hanya boleh berisi angka, spasi, dan tanda + ( ) - .',
            'alasan.required' => 'Pilih minimal satu alasan pengajuan keberatan.',
            'alasan.*.in' => 'Alasan keberatan yang dipilih tidak dikenali.',
        ], [
            'nomor_pendaftaran' => 'nomor pendaftaran',
            'tujuan_penggunaan' => 'tujuan penggunaan',
            'nama_kuasa' => 'nama kuasa',
            'alamat_kuasa' => 'alamat kuasa',
            'telepon_kuasa' => 'telepon kuasa',
            'tanggal_tanggapan' => 'tanggal tanggapan',
        ]);

        unset($validated['recaptcha_token']);

        // Simpan ke database - nomor_registrasi akan auto-generate oleh model
        try {
            $keberatan = KeberatanInformasi::create($validated);

            $this->beritahuPetugas($keberatan);

            return redirect()->back()->with('success', 'Pernyataan keberatan berhasil dikirim dengan Nomor Registrasi: ' . $keberatan->nomor_registrasi . '. Tim PPID akan menghubungi Anda segera.');
        } catch (\Exception $e) {
            // Tanpa ini penyebab kegagalan tidak pernah sampai ke admin.
            Log::error('Gagal menyimpan keberatan informasi', ['exception' => $e]);

            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengirim pernyataan keberatan. Silakan coba lagi.');
        }
    }

    /**
     * Memberi tahu petugas PPID bahwa ada pernyataan keberatan masuk.
     */
    private function beritahuPetugas(KeberatanInformasi $keberatan): void
    {
        $tujuan = config('ppid.email');

        if (empty($tujuan)) {
            return;
        }

        try {
            Mail::to($tujuan)->send(new PermohonanBaruMail(
                jenis: 'Pernyataan Keberatan',
                nomorRegistrasi: $keberatan->nomor_registrasi,
                rincian: [
                    'Nama Pemohon' => $keberatan->nama,
                    'Email' => $keberatan->email,
                    'Telepon' => $keberatan->telepon,
                    'Pekerjaan' => $keberatan->pekerjaan,
                    'Nomor Pendaftaran' => $keberatan->nomor_pendaftaran,
                    'Tujuan Penggunaan' => $keberatan->tujuan_penggunaan,
                    'Alasan Keberatan' => implode(', ', $keberatan->alasan ?? []),
                    'Batas Tanggapan' => optional($keberatan->tanggal_tanggapan)->format('d F Y, H:i'),
                ],
            ));
        } catch (\Exception $e) {
            Log::error('Gagal mengirim pemberitahuan keberatan baru ke petugas PPID', [
                'nomor_registrasi' => $keberatan->nomor_registrasi,
                'exception' => $e,
            ]);
        }
    }
}
