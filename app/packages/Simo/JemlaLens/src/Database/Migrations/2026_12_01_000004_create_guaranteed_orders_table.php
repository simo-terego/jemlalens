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
        Schema::create('guaranteed_orders', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 30)->unique();
            $table->string('buyer_name');
            $table->string('buyer_phone');
            $table->foreignId('offer_id')->constrained('wholesale_offers')->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->unsignedInteger('qty');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('handling_fee', 10, 2)->default(20);
            $table->decimal('total', 12, 2);
            $table->string('status', 20)->default('pending');
            $table->string('courier')->nullable();
            $table->string('tracking_no')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guaranteed_orders');
    }
};
