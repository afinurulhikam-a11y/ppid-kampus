<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sumber nomor urut registrasi. Sebelumnya nomor dihitung dari baris
     * terakhir di tabel permohonan, sehingga dua kiriman yang bersamaan bisa
     * mendapat nomor yang sama. Counter ini dikunci per baris saat dinaikkan.
     */
    public function up(): void
    {
        Schema::create('registration_counters', function (Blueprint $table) {
            $table->id();
            $table->string('prefix', 10);
            $table->string('period', 6);
            $table->unsignedInteger('sequence')->default(0);
            $table->timestamps();

            $table->unique(['prefix', 'period']);
        });

        $this->seedFromExisting('REQ', 'permintaan_informasi');
        $this->seedFromExisting('OBJ', 'keberatan_informasi');
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_counters');
    }

    /**
     * Mulai counter dari nomor tertinggi yang sudah terpakai agar nomor baru
     * tidak menabrak data lama.
     */
    private function seedFromExisting(string $prefix, string $table): void
    {
        $tertinggi = [];

        $nomorTerpakai = DB::table($table)
            ->whereNotNull('nomor_registrasi')
            ->where('nomor_registrasi', 'like', $prefix.'-%')
            ->pluck('nomor_registrasi');

        foreach ($nomorTerpakai as $nomor) {
            $parts = explode('-', $nomor);

            if (count($parts) === 3) {
                $tertinggi[$parts[1]] = max($tertinggi[$parts[1]] ?? 0, (int) $parts[2]);
            }
        }

        foreach ($tertinggi as $period => $sequence) {
            DB::table('registration_counters')->insert([
                'prefix' => $prefix,
                'period' => $period,
                'sequence' => $sequence,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
};
