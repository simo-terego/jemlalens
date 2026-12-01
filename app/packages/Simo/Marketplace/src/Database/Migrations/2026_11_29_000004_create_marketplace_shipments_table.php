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
        Schema::create('marketplace_shipments', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('order_id')->unique();
            $table->foreign('order_id')->references('id')->on('orders')->cascadeOnDelete();
            $table->foreignId('courier_id')->nullable()->constrained('marketplace_couriers')->nullOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained('marketplace_couriers')->nullOnDelete();
            $table->string('tracking_number')->nullable();
            $table->string('status')->default('created');
            $table->string('label_url')->nullable();
            $table->decimal('cod_amount', 12, 4)->default(0);
            $table->decimal('delivery_fee', 12, 4)->default(0);
            $table->timestamp('dispatched_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_shipments');
    }
};
