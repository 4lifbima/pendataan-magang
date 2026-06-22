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
        Schema::create('magang', function (Blueprint $table) {
            $table->id();
            $table->string('nim_anggota_1');
            $table->string('nama_anggota_1');
            $table->string('nim_anggota_2')->nullable();
            $table->string('nama_anggota_2')->nullable();
            $table->string('instansi');
            $table->string('kecamatan');
            $table->string('kabupaten_kota');
            $table->text('rencana_aplikasi');
            $table->enum('durasi', ['1.5 Bulan', '4 Bulan']);
            $table->enum('status_lokasi', ['Belum Fix', 'Fix'])->default('Belum Fix');
            $table->boolean('is_verified')->default(false);
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('magang');
    }
};
