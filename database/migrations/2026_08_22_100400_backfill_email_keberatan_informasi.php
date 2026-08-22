<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Keberatan diajukan atas sebuah permohonan, jadi pemohonnya orang yang
     * sama. Baris lama yang belum punya email diisi dari permohonan yang
     * ditunjuk lewat nomor_pendaftaran, supaya bisa dilacak pemiliknya.
     */
    public function up(): void
    {
        $tanpaEmail = DB::table('keberatan_informasi')
            ->whereNull('email')
            ->whereNotNull('nomor_pendaftaran')
            ->get(['id', 'nomor_pendaftaran']);

        foreach ($tanpaEmail as $keberatan) {
            $email = DB::table('permintaan_informasi')
                ->where('nomor_registrasi', $keberatan->nomor_pendaftaran)
                ->value('email');

            if ($email) {
                DB::table('keberatan_informasi')
                    ->where('id', $keberatan->id)
                    ->update(['email' => $email]);
            }
        }
    }

    public function down(): void
    {
        // Tidak ada yang perlu dibalik: pengisian email tidak menghapus data.
    }
};
