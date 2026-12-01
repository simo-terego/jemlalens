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
        Schema::create('marketplace_seller_follows', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('customer_id');
            $table->unsignedBigInteger('seller_id');
            $table->timestamps();

            $table->unique(['customer_id', 'seller_id']);
            $table->index('seller_id');
        });

        Schema::create('marketplace_recently_viewed', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('customer_id')->nullable();
            $table->string('session_id', 64)->nullable();
            $table->unsignedInteger('product_id');
            $table->timestamp('viewed_at')->useCurrent();
            $table->timestamps();

            $table->index(['customer_id', 'viewed_at']);
            $table->index(['session_id', 'viewed_at']);
        });

        Schema::create('marketplace_review_replies', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('review_id');
            $table->unsignedBigInteger('seller_id');
            $table->text('reply');
            $table->timestamps();

            $table->unique('review_id');
            $table->index('seller_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_review_replies');
        Schema::dropIfExists('marketplace_recently_viewed');
        Schema::dropIfExists('marketplace_seller_follows');
    }
};
