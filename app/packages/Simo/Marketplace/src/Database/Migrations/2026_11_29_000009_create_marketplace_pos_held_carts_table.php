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
        Schema::create('marketplace_pos_held_carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('register_id')->nullable()->constrained('marketplace_pos_registers')->nullOnDelete();
            $table->unsignedBigInteger('cashier_id');
            $table->json('snapshot');
            $table->string('status')->default('held');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_pos_held_carts');
    }
};
