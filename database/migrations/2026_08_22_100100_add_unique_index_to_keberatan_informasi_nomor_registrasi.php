<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Migration pembuatan tabel membuat kolom ini tanpa index unique, sehingga
     * migration penambah kolom tracking melewatinya. Dipasang di sini.
     */
    public function up(): void
    {
        if (! $this->hasUniqueIndex()) {
            Schema::table('keberatan_informasi', function (Blueprint $table) {
                $table->unique('nomor_registrasi');
            });
        }
    }

    public function down(): void
    {
        if ($this->hasUniqueIndex()) {
            Schema::table('keberatan_informasi', function (Blueprint $table) {
                $table->dropUnique(['nomor_registrasi']);
            });
        }
    }

    private function hasUniqueIndex(): bool
    {
        return collect(Schema::getIndexes('keberatan_informasi'))
            ->contains(fn ($index) => $index['columns'] === ['nomor_registrasi'] && $index['unique']);
    }
};
