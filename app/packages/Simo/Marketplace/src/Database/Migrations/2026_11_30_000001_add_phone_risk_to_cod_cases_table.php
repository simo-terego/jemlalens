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
        Schema::table('marketplace_cod_cases', function (Blueprint $table) {
            $table->string('customer_phone')->nullable()->after('city');
            $table->boolean('at_risk')->default(false)->after('customer_phone');
            $table->index('customer_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('marketplace_cod_cases', function (Blueprint $table) {
            $table->dropIndex(['customer_phone']);
            $table->dropColumn(['customer_phone', 'at_risk']);
        });
    }
};
