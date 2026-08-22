<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Halaman tracking memverifikasi pemohon lewat email, jadi formulir
     * keberatan perlu menyimpannya juga. Nullable karena baris lama belum ada.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('keberatan_informasi', 'email')) {
            Schema::table('keberatan_informasi', function (Blueprint $table) {
                $table->string('email')->nullable()->after('telepon');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('keberatan_informasi', 'email')) {
            Schema::table('keberatan_informasi', function (Blueprint $table) {
                $table->dropColumn('email');
            });
        }
    }
};
