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
        Schema::create('marketplace_pos_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('register_id')->constrained('marketplace_pos_registers')->cascadeOnDelete();
            $table->unsignedInteger('order_id')->nullable();
            $table->foreign('order_id')->references('id')->on('orders')->nullOnDelete();
            $table->unsignedBigInteger('cashier_id');
            $table->string('payment_method')->default('cash');
            $table->decimal('total', 12, 4)->default(0);
            $table->decimal('paid', 12, 4)->default(0);
            $table->decimal('change', 12, 4)->default(0);
            $table->decimal('discount_amount', 12, 4)->default(0);
            $table->string('status')->default('completed');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_pos_sales');
    }
};
