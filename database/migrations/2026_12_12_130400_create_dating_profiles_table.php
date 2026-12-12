<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dating_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('display_name', 40);
            $table->unsignedTinyInteger('age');
            // May reveal sexual orientation (GDPR art. 9): stored only with explicit consent.
            $table->string('looking_for', 10);
            $table->timestamp('looking_for_consent_at')->nullable();
            $table->json('interests');
            $table->string('humor_style', 20);
            $table->string('bio', 500)->nullable();
            $table->string('goal', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dating_profiles');
    }
};
