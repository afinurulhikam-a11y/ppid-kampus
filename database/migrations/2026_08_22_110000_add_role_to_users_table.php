<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membedakan admin dari petugas. Sebelumnya setiap akun yang bisa login
     * dapat menghapus berita dan permohonan tanpa batas.
     *
     * Akun baru sengaja berperan 'petugas'; menaikkannya ke 'admin' adalah
     * tindakan sadar lewat perintah ppid:set-role.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['admin', 'petugas'])->default('petugas')->after('email');
            });
        }

        // Akun yang sudah ada dibuat sebelum ada pembagian peran, dan selama ini
        // memang berwenang penuh - jadi dinaikkan ke admin agar tidak kehilangan
        // akses setelah migration ini dijalankan.
        DB::table('users')->update(['role' => 'admin']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }
};
