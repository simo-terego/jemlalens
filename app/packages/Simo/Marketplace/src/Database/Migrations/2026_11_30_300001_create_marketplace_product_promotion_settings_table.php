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
        Schema::create('marketplace_product_promotion_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('product_id')->unique();
            $table->boolean('eligible_as_gift')->default(false);
            $table->boolean('gift_tier_1')->default(false);
            $table->boolean('gift_tier_2')->default(false);
            $table->boolean('show_fbt')->default(false);
            $table->boolean('in_daily_deal')->default(false);
            $table->boolean('buy_two_enabled')->default(false);
            $table->boolean('buy_two_custom_terms')->default(false);
            $table->boolean('low_stock_badge')->default(false);
            $table->boolean('free_delivery_eligible')->default(true);
            $table->boolean('coupon_tier_eligible')->default(true);
            $table->json('fbt_complementary')->nullable();
            $table->unsignedTinyInteger('buy_two_group_size')->nullable();
            $table->unsignedTinyInteger('buy_two_percent_off')->nullable();
            $table->decimal('buy_two_max_price', 12, 2)->nullable();
            $table->dateTime('deal_ends_at')->nullable();
            $table->unsignedInteger('deal_limit')->nullable();
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
            $table->index('eligible_as_gift');
            $table->index('in_daily_deal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_product_promotion_settings');
    }
};
