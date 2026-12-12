<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('scenario_id')->constrained()->restrictOnDelete();
            $table->string('answer', 500);
            $table->unsignedTinyInteger('total_score');
            $table->json('strengths');
            $table->json('improvements');
            $table->string('improved_example', 300);
            $table->foreignId('ai_call_id')->nullable()->constrained()->nullOnDelete();
            $table->date('played_on');
            $table->timestamps();

            $table->index(['user_id', 'played_on']);
        });

        Schema::create('attempt_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_attempt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('score');
            $table->timestamps();

            $table->unique(['training_attempt_id', 'skill_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attempt_scores');
        Schema::dropIfExists('training_attempts');
    }
};
