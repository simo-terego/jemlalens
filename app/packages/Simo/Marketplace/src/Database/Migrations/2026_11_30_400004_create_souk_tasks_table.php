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
        Schema::create('souk_tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('product_id');
            $table->string('sku')->nullable();
            $table->string('product_name');
            $table->unsignedInteger('quantity_needed')->default(1);
            $table->string('status', 24)->default('open');
            $table->unsignedInteger('claimed_by')->nullable();
            $table->timestamp('claimed_at')->nullable();
            $table->decimal('price_paid', 12, 2)->nullable();
            $table->string('source_market')->nullable();
            $table->unsignedInteger('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->text('refuse_reason')->nullable();
            $table->timestamp('escalated_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['product_id', 'status']);
            $table->index('status');
            $table->index('claimed_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('souk_tasks');
    }
};
