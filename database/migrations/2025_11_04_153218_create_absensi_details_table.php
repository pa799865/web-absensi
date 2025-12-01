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
        Schema::create('absensi_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('absensi_harian_id')->constrained('absensi_harian')->onDelete('cascade');
            $table->foreignId('karyawan_id')->constrained('users')->onDelete('cascade');
            $table->time('jam_masuk')->nullable();
            $table->time('jam_pulang')->nullable();
            $table->string('bukti_masuk')->nullable();
            $table->text('deskripsi_masuk')->nullable();
            $table->string('bukti_pulang')->nullable();
            $table->text('deskripsi_pulang')->nullable();
            $table->string('keterangan')->nullable(); // contoh: Hadir, Izin, Sakit, dll
            $table->integer('uang_makan')->nullable();
            $table->string('izin')->nullable();
            $table->text('deskripsi_izin')->nullable();
            $table->string('bukti_sakit')->nullable();
            $table->text('deskripsi_sakit')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi_details');
    }
};
