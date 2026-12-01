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
        Schema::create('marketplace_cod_cases', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('order_id')->unique();
            $table->foreign('order_id')->references('id')->on('orders')->cascadeOnDelete();
            $table->foreignId('seller_id')->nullable()->constrained('sellers')->nullOnDelete();
            $table->string('status')->default('new');
            $table->string('confirmation_status')->nullable();
            $table->unsignedInteger('call_attempts')->default(0);
            $table->timestamp('last_called_at')->nullable();
            $table->timestamp('next_call_at')->nullable();
            $table->text('call_notes')->nullable();
            $table->decimal('cod_amount', 12, 4)->default(0);
            $table->string('city')->nullable();
            $table->foreignId('courier_id')->nullable()->constrained('marketplace_couriers')->nullOnDelete();
            $table->string('tracking_number')->nullable();
            $table->unsignedBigInteger('assigned_to')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_cod_cases');
    }
};
