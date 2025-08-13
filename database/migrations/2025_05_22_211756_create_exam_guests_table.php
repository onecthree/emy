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
        Schema::create('exam_guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id');
            $table->foreignId('user_id');
            $table->json('orders');
            $table->decimal('score', 3, 0)->nullable();
            $table->json('corrections')->nullable();
            $table->timestamp('started_at');
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_guests');
    }
};
