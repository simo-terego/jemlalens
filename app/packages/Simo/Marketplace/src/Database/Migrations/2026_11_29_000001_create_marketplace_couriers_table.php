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
        Schema::create('marketplace_couriers', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('external');
            $table->string('name');
            $table->string('code')->unique();
            $table->string('phone')->nullable();
            $table->json('zone_rates')->nullable();
            $table->text('api_credentials')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_couriers');
    }
};
