<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom ini sempat ditambahkan langsung di database tanpa migration, jadi
     * setiap langkah dijaga agar aman dijalankan di database lama maupun baru.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('permintaan_informasi', 'nomor_registrasi')) {
            Schema::table('permintaan_informasi', function (Blueprint $table) {
                $table->string('nomor_registrasi', 50)->nullable()->after('id');
            });
        }

        $this->backfillNomorRegistrasi();

        if (! $this->hasUniqueIndex()) {
            Schema::table('permintaan_informasi', function (Blueprint $table) {
                $table->unique('nomor_registrasi');
            });
        }
    }

    public function down(): void
    {
        if ($this->hasUniqueIndex()) {
            Schema::table('permintaan_informasi', function (Blueprint $table) {
                $table->dropUnique(['nomor_registrasi']);
            });
        }

        if (Schema::hasColumn('permintaan_informasi', 'nomor_registrasi')) {
            Schema::table('permintaan_informasi', function (Blueprint $table) {
                $table->dropColumn('nomor_registrasi');
            });
        }
    }

    /**
     * Beri nomor pada baris lama supaya index unique bisa dipasang.
     */
    private function backfillNomorRegistrasi(): void
    {
        $lastSequence = [];

        $existing = DB::table('permintaan_informasi')
            ->whereNotNull('nomor_registrasi')
            ->where('nomor_registrasi', '<>', '')
            ->pluck('nomor_registrasi');

        foreach ($existing as $nomor) {
            $parts = explode('-', $nomor);

            if (count($parts) === 3) {
                $lastSequence[$parts[1]] = max($lastSequence[$parts[1]] ?? 0, (int) $parts[2]);
            }
        }

        $kosong = DB::table('permintaan_informasi')
            ->where(function ($query) {
                $query->whereNull('nomor_registrasi')->orWhere('nomor_registrasi', '');
            })
            ->orderBy('id')
            ->get(['id', 'created_at']);

        foreach ($kosong as $row) {
            $period = date('Ym', strtotime($row->created_at ?? 'now'));
            $lastSequence[$period] = ($lastSequence[$period] ?? 0) + 1;

            DB::table('permintaan_informasi')
                ->where('id', $row->id)
                ->update([
                    'nomor_registrasi' => sprintf('REQ-%s-%06d', $period, $lastSequence[$period]),
                ]);
        }
    }

    private function hasUniqueIndex(): bool
    {
        return collect(Schema::getIndexes('permintaan_informasi'))
            ->contains(fn ($index) => $index['columns'] === ['nomor_registrasi'] && $index['unique']);
    }
};
