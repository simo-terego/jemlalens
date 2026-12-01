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
        Schema::table('sellers', function (Blueprint $table) {
            $table->string('banner_path')->nullable()->after('description');
            $table->string('logo_path')->nullable()->after('banner_path');
            $table->string('facebook_url')->nullable()->after('logo_path');
            $table->string('instagram_url')->nullable()->after('facebook_url');
            $table->string('whatsapp')->nullable()->after('instagram_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sellers', function (Blueprint $table) {
            $table->dropColumn(['banner_path', 'logo_path', 'facebook_url', 'instagram_url', 'whatsapp']);
        });
    }
};
