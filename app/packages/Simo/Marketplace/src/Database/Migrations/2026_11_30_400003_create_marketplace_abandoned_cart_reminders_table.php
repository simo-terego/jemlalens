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
        Schema::create('marketplace_abandoned_cart_reminders', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('cart_id')->unique();
            $table->unsignedInteger('customer_id')->nullable();
            $table->string('phone', 30)->nullable();
            $table->timestamp('reminded_at')->nullable();
            $table->timestamps();

            $table->index('customer_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_abandoned_cart_reminders');
    }
};
