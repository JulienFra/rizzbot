<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scenarios', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100);
            $table->text('context');
            $table->unsignedTinyInteger('difficulty');
            // A scenario with attempts cannot be deleted: deactivate it with is_active.
            $table->foreignId('skill_focus_id')->constrained('skills')->restrictOnDelete();
            // Who the user talks to in this scenario: woman, man or any (gender-neutral).
            // Matched against DatingProfile.looking_for, never sent to the model.
            $table->string('match_gender', 10)->default('any');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'match_gender']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scenarios');
    }
};
