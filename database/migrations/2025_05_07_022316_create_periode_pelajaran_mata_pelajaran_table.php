<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('periode_pelajaran_mata_pelajaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_pelajaran_id');
            $table->foreignId('mata_pelajaran_id');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periode_pelajaran_mata_pelajaran');
    }
};
