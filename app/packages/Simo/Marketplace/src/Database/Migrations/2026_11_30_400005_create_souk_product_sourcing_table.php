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
        Schema::create('souk_product_sourcing', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('souk_task_id');
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('price_paid', 12, 2);
            $table->string('market')->nullable();
            $table->unsignedInteger('bought_by')->nullable();
            $table->timestamp('bought_at')->nullable();
            $table->timestamps();

            $table->index('souk_task_id');
            $table->index('product_id');
            $table->foreign('souk_task_id')->references('id')->on('souk_tasks')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('souk_product_sourcing');
    }
};
