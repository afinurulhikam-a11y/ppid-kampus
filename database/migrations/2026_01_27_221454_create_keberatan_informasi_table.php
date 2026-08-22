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
        Schema::create('keberatan_informasi', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_registrasi');
            $table->string('nomor_pendaftaran')->nullable();
            $table->text('tujuan_penggunaan')->nullable();
            $table->string('nama');
            $table->text('alamat');
            $table->string('pekerjaan');
            $table->string('telepon');
            $table->string('nama_kuasa')->nullable();
            $table->text('alamat_kuasa')->nullable();
            $table->string('telepon_kuasa')->nullable();
            $table->json('alasan');
            $table->date('tanggal_tanggapan');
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
        Schema::dropIfExists('keberatan_informasi');
    }
};
