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
        Schema::create('permintaan_informasi', function (Blueprint $table) {
            $table->id();
            $table->text('rincian_informasi');
            $table->text('tujuan');
            $table->string('nama');
            $table->string('nik', 16);
            $table->text('alamat');
            $table->string('telepon');
            $table->string('email');
            $table->string('nama_lembaga')->nullable();
            $table->string('jabatan_pemohon')->nullable();
            $table->enum('pengguna_informasi', ['perorangan', 'lembaga']);
            $table->enum('cara_memperoleh', ['langsung', 'email', 'fax', 'via_pos']);
            $table->enum('format_informasi', ['tercetak', 'terekam']);
            $table->enum('status', ['pending', 'diproses', 'selesai', 'ditolak'])->default('pending');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permintaan_informasi');
    }
};
