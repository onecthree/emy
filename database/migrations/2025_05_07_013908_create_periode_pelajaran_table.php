<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periode_pelajaran', function (Blueprint $table) {
            $table->id();
            $table->string('tahun_ajaran'); // Contoh: 2025-2026

            // Relasi ke wali kelas (guru)
            $table->foreignId('guru_id');

            // Relasi ke kelas
            $table->foreignId('kelas_id');


            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periode_pelajaran');
    }
};
