<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Deleting an account must delete everything tied to it (spec O7, GDPR art. 17).
 * sessions.user_id had no foreign key: the user's other open sessions (with IP
 * address and user agent) stayed in the table after the account was deleted.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Orphan rows would make the new constraint fail.
        DB::table('sessions')
            ->whereNotNull('user_id')
            ->whereNotIn('user_id', DB::table('users')->select('id'))
            ->delete();

        Schema::table('sessions', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sessions', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
    }
};
