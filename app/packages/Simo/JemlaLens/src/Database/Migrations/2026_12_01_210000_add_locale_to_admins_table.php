<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Per-user admin language (JemlaLens Stage D, build plan §6).
     *
     * Bagisto stores the language on the channel, not on the user. This
     * adds a nullable `locale` column (ar|fr|en) to the core `admins` table
     * from our own package migration, without touching any core file.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('admins', 'locale')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->string('locale', 5)->nullable()->after('email');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('admins', 'locale')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->dropColumn('locale');
            });
        }
    }
};
