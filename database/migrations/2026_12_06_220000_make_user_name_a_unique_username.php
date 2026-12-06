<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * users.name becomes the public username ("pseudo"): 20 chars max and unique
 * regardless of case. The validation (HasUsernameRules) gives a clear message;
 * this index is the last line of defence (concurrent sign-ups, direct writes).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name', 20)->change();
        });

        // Expression index: supported by PostgreSQL (prod, CI) and SQLite (local tests).
        DB::statement('CREATE UNIQUE INDEX users_name_lower_unique ON users (lower(name))');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS users_name_lower_unique');

        Schema::table('users', function (Blueprint $table) {
            $table->string('name', 255)->change();
        });
    }
};
