<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->withoutUsernameIndex(fn () => Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('user')->after('password');
            // Nullable: a missing tier means "free" (see User::tier()). Deleting a tier
            // that still has users is refused.
            $table->foreignId('tier_id')->nullable()->after('role')->constrained()->restrictOnDelete();
            $table->timestamp('age_confirmed_at')->nullable()->after('tier_id');
        }));
    }

    public function down(): void
    {
        $this->withoutUsernameIndex(fn () => Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tier_id');
            $table->dropColumn(['role', 'age_confirmed_at']);
        }));
    }

    /**
     * SQLite rebuilds the table to add a foreign key and cannot copy the expression
     * index on lower(name): drop it during the change, then create it again.
     * PostgreSQL alters the table in place and keeps the index.
     */
    private function withoutUsernameIndex(callable $change): void
    {
        $sqlite = DB::getDriverName() === 'sqlite';
        if ($sqlite) {
            DB::statement('DROP INDEX IF EXISTS users_name_lower_unique');
        }

        $change();

        if ($sqlite) {
            DB::statement('CREATE UNIQUE INDEX users_name_lower_unique ON users (lower(name))');
        }
    }
};
