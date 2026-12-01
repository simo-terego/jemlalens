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
        Schema::create('marketplace_seller_coupons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('sellers')->cascadeOnDelete();
            $table->unsignedInteger('cart_rule_id')->nullable()->index();
            $table->string('name');
            $table->string('code', 32)->nullable()->unique();
            $table->string('discount_type', 10);
            $table->decimal('discount_value', 12, 4);
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('usage_limit')->nullable();
            $table->timestamps();

            $table->index(['seller_id', 'is_active']);
        });

        Schema::create('marketplace_seller_coupon_products', function (Blueprint $table) {
            $table->foreignId('seller_coupon_id')->constrained('marketplace_seller_coupons')->cascadeOnDelete();
            $table->unsignedInteger('product_id');
            $table->primary(['seller_coupon_id', 'product_id']);
            $table->index('product_id');
        });

        Schema::create('marketplace_product_view_days', function (Blueprint $table) {
            $table->unsignedInteger('product_id');
            $table->date('day');
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamps();

            $table->primary(['product_id', 'day']);
            $table->index('day');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_product_view_days');
        Schema::dropIfExists('marketplace_seller_coupon_products');
        Schema::dropIfExists('marketplace_seller_coupons');
    }
};
