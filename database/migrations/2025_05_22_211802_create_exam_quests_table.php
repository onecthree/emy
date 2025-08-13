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
        Schema::create('exam_quests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id');
            $table->foreignId('user_id');
            $table->foreignId('question_id');
            $table->integer('no');
            $table->text('essay_answer')->nullable();
            $table->integer('multiple_choice_answer')->nullable();
            $table->integer('is_correct')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_quests');
    }
};
