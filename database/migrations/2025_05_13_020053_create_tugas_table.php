<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTugasTable extends Migration
{
    public function up()
    {
        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->dateTime('tanggal_pembuatan'); // <-- ubah dari date() ke dateTime()
            $table->dateTime('tanggal_pengiriman'); // <-- ubah dari date() ke dateTime()
            $table->string('file')->nullable();
            $table->foreignId('kelas_id');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tugas');
    }
}
