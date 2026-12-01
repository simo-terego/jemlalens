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
        Schema::create('souk_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('souk_task_id');
            $table->decimal('amount', 12, 2);
            $table->unsignedInteger('paid_to')->nullable();
            $table->unsignedInteger('paid_by')->nullable();
            $table->string('method', 24)->default('cash');
            $table->timestamp('paid_at')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index('souk_task_id');
            $table->foreign('souk_task_id')->references('id')->on('souk_tasks')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('souk_payments');
    }
};
