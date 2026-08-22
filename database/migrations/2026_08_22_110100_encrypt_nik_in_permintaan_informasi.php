<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * NIK adalah data pribadi yang secara khusus dilindungi UU PDP, dan selama
     * ini tersimpan apa adanya. Kolomnya diubah menjadi teks karena hasil
     * enkripsi jauh lebih panjang dari 16 karakter, lalu isi lama dienkripsi.
     *
     * Enkripsi memakai APP_KEY. Kehilangan APP_KEY berarti kehilangan seluruh
     * NIK yang tersimpan - simpan salinannya bersama cadangan basis data.
     */
    public function up(): void
    {
        Schema::table('permintaan_informasi', function (Blueprint $table) {
            $table->text('nik')->change();
        });

        DB::table('permintaan_informasi')
            ->select('id', 'nik')
            ->orderBy('id')
            ->chunk(200, function ($baris) {
                foreach ($baris as $item) {
                    if ($item->nik === null || $item->nik === '' || $this->sudahTerenkripsi($item->nik)) {
                        continue;
                    }

                    DB::table('permintaan_informasi')
                        ->where('id', $item->id)
                        ->update(['nik' => Crypt::encryptString($item->nik)]);
                }
            });
    }

    public function down(): void
    {
        DB::table('permintaan_informasi')
            ->select('id', 'nik')
            ->orderBy('id')
            ->chunk(200, function ($baris) {
                foreach ($baris as $item) {
                    if ($item->nik === null || ! $this->sudahTerenkripsi($item->nik)) {
                        continue;
                    }

                    DB::table('permintaan_informasi')
                        ->where('id', $item->id)
                        ->update(['nik' => Crypt::decryptString($item->nik)]);
                }
            });

        Schema::table('permintaan_informasi', function (Blueprint $table) {
            $table->string('nik', 16)->change();
        });
    }

    /**
     * Menjaga migration tetap aman bila dijalankan ulang di basis data yang
     * sebagian isinya sudah terenkripsi.
     */
    private function sudahTerenkripsi(string $nilai): bool
    {
        try {
            Crypt::decryptString($nilai);

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
};
