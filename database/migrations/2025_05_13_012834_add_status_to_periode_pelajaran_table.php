<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('periode_pelajaran', function (Blueprint $table) {
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif')->after('kelas_id');
        });
    }

    public function down(): void
    {
        Schema::table('periode_pelajaran', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
