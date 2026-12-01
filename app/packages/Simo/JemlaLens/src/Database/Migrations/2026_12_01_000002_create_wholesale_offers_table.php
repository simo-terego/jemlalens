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
        Schema::create('wholesale_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            // Bagisto products.id is an unsigned INT (not bigint), so a
            // foreignId (bigint) would fail the FK with errno 150.
            $table->unsignedInteger('product_id')->nullable();
            $table->foreign('product_id')->references('id')->on('products')->nullOnDelete();
            $table->string('name');
            $table->string('name_fr')->nullable();
            $table->string('name_ar')->nullable();
            $table->decimal('wholesale_price', 10, 2);
            $table->unsignedInteger('min_qty')->default(1);
            $table->unsignedInteger('stock_qty')->default(0);
            $table->string('image_path')->nullable();
            $table->string('image_hash', 16)->nullable();
            $table->string('dominant_color', 7)->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamp('valid_until')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wholesale_offers');
    }
};
