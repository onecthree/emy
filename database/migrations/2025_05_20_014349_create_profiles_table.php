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
       Schema::create('profiles', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id');
        $table->string('telepon')->nullable();
        $table->date('tanggal_lahir')->nullable();
        $table->string('agama')->nullable();
        $table->string('jenis_kelamin')->nullable();
        $table->string('alamat')->nullable();
        $table->string('nama_ortu')->nullable();
        $table->string('alamat_ortu')->nullable();
        $table->string('telepon_ortu')->nullable();
        $table->string('status_akademik')->nullable();
        $table->string('dosen_wali')->nullable();
        $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
