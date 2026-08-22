<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('keberatan_informasi', function (Blueprint $table) {
            if (!Schema::hasColumn('keberatan_informasi', 'nomor_registrasi')) {
                $table->string('nomor_registrasi', 50)->unique()->after('id');
            }
            if (!Schema::hasColumn('keberatan_informasi', 'status')) {
                $table->enum('status', ['pending', 'diproses', 'selesai', 'ditolak'])->default('pending')->after('nomor_registrasi');
            }
            if (!Schema::hasColumn('keberatan_informasi', 'admin_reply')) {
                $table->text('admin_reply')->nullable()->after('status');
            }
            if (!Schema::hasColumn('keberatan_informasi', 'replied_at')) {
                $table->timestamp('replied_at')->nullable()->after('admin_reply');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('keberatan_informasi', function (Blueprint $table) {
            if (Schema::hasColumn('keberatan_informasi', 'nomor_registrasi')) {
                $table->dropColumn('nomor_registrasi');
            }
            if (Schema::hasColumn('keberatan_informasi', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('keberatan_informasi', 'admin_reply')) {
                $table->dropColumn('admin_reply');
            }
            if (Schema::hasColumn('keberatan_informasi', 'replied_at')) {
                $table->dropColumn('replied_at');
            }
        });
    }
};
