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
        Schema::create('survey_kepuasans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email');
            $table->string('instansi')->nullable();
            $table->string('jenis_layanan');
            $table->integer('akses_informasi');
            $table->integer('kecepatan_pelayanan');
            $table->integer('kejelasan_informasi');
            $table->integer('sikap_petugas');
            $table->integer('prosedur_pelayanan');
            $table->integer('sarana_prasarana');
            $table->text('saran')->nullable();
            $table->text('kritik')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_kepuasans');
    }
};
