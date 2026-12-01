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
        Schema::table('order_items', function (Blueprint $table) {
            $table->unsignedBigInteger('seller_id')->nullable()->after('product_id');
            $table->decimal('commission_rate', 5, 2)->nullable()->after('seller_id');
            $table->decimal('commission_amount', 12, 4)->default(0)->after('commission_rate');
            $table->index('seller_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropIndex(['seller_id']);
            $table->dropColumn(['seller_id', 'commission_rate', 'commission_amount']);
        });
    }
};
