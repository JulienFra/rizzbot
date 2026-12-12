<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Third-party data pasted by the user: nickname only (no full name, contact
        // details or photo), deleted after 30 days (expires_at, MatchProfile::prunable()).
        Schema::create('match_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nickname', 40);
            $table->string('platform', 20);
            $table->string('bio', 1000)->nullable();
            $table->json('interests');
            $table->text('prompts')->nullable();
            $table->timestamp('expires_at')->index();
            $table->timestamps();
        });

        Schema::create('openers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_profile_id')->constrained()->cascadeOnDelete();
            $table->string('message', 300);
            $table->string('tone', 20);
            $table->string('angle', 150);
            $table->string('status', 20)->default('proposed');
            $table->foreignId('ai_call_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('openers');
        Schema::dropIfExists('match_profiles');
    }
};
