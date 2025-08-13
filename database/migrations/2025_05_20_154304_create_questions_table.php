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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id');
            $table->integer('no');
            $table->text('question')->nullable();
            $table->enum('type', [ 'essay', 'multiple_choice' ]);
            $table->text('essay_answer')->nullable();
            $table->json('multiple_choice_answer')->nullable();
            $table->integer('multiple_choice_answered')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
