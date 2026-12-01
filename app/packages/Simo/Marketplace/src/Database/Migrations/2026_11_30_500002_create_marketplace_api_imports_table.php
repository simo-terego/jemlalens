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
        Schema::create('marketplace_api_imports', function (Blueprint $table) {
            $table->id();
            $table->string('external_id', 255);
            $table->string('type', 30);
            $table->unsignedInteger('order_id')->nullable();
            $table->unsignedInteger('product_id')->nullable();
            $table->unsignedBigInteger('api_key_id')->nullable();
            $table->timestamps();

            $table->unique(['external_id', 'type']);
            $table->index('order_id');
            $table->index('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_api_imports');
    }
};
