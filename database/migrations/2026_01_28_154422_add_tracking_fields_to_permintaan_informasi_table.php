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
        Schema::table('permintaan_informasi', function (Blueprint $table) {
            if (!Schema::hasColumn('permintaan_informasi', 'admin_reply')) {
                $table->text('admin_reply')->nullable()->after('catatan_admin');
            }
            if (!Schema::hasColumn('permintaan_informasi', 'replied_at')) {
                $table->timestamp('replied_at')->nullable()->after('admin_reply');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permintaan_informasi', function (Blueprint $table) {
            if (Schema::hasColumn('permintaan_informasi', 'admin_reply')) {
                $table->dropColumn('admin_reply');
            }
            if (Schema::hasColumn('permintaan_informasi', 'replied_at')) {
                $table->dropColumn('replied_at');
            }
        });
    }
};
