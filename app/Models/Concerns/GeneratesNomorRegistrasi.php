<?php

namespace App\Models\Concerns;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/**
 * Memberi nomor registrasi berurutan per bulan, misalnya REQ-202608-000001.
 *
 * Model yang memakai trait ini wajib mengisi $nomorRegistrasiPrefix.
 */
trait GeneratesNomorRegistrasi
{
    public static function bootGeneratesNomorRegistrasi(): void
    {
        static::creating(function ($model) {
            if (empty($model->nomor_registrasi)) {
                $model->nomor_registrasi = static::generateNomorRegistrasi();
            }
        });
    }

    public static function generateNomorRegistrasi(): string
    {
        $prefix = static::$nomorRegistrasiPrefix;
        $period = date('Ym');

        for ($attempt = 1; ; $attempt++) {
            try {
                return static::ambilNomorBerikutnya($prefix, $period);
            } catch (QueryException $e) {
                // Baris counter baru saja dibuat permohonan lain yang berjalan
                // bersamaan; ulangi agar nomor diambil dari baris tersebut.
                if ($attempt >= 3) {
                    throw $e;
                }
            }
        }
    }

    /**
     * Menaikkan counter di dalam transaksi pendek. Baris counter dikunci
     * selama transaksi, jadi dua permohonan bersamaan mengantre dan tidak
     * pernah membaca angka yang sama.
     */
    protected static function ambilNomorBerikutnya(string $prefix, string $period): string
    {
        return DB::transaction(function () use ($prefix, $period) {
            $sequence = DB::table('registration_counters')
                ->where('prefix', $prefix)
                ->where('period', $period)
                ->lockForUpdate()
                ->value('sequence');

            if ($sequence === null) {
                $sequence = static::nomorTertinggiTerpakai($prefix, $period) + 1;

                DB::table('registration_counters')->insert([
                    'prefix' => $prefix,
                    'period' => $period,
                    'sequence' => $sequence,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $sequence++;

                DB::table('registration_counters')
                    ->where('prefix', $prefix)
                    ->where('period', $period)
                    ->update([
                        'sequence' => $sequence,
                        'updated_at' => now(),
                    ]);
            }

            return sprintf('%s-%s-%06d', $prefix, $period, $sequence);
        });
    }

    /**
     * Cadangan saat counter bulan berjalan belum ada: lanjutkan dari nomor
     * tertinggi yang sudah tersimpan, termasuk yang diisi manual.
     */
    protected static function nomorTertinggiTerpakai(string $prefix, string $period): int
    {
        return (int) static::query()
            ->where('nomor_registrasi', 'like', $prefix.'-'.$period.'-%')
            ->pluck('nomor_registrasi')
            ->map(fn ($nomor) => (int) substr($nomor, strrpos($nomor, '-') + 1))
            ->max();
    }
}
