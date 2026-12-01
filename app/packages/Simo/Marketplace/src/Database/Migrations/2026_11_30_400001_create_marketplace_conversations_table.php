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
        Schema::create('marketplace_conversations', function (Blueprint $table) {
            $table->id();
            $table->string('customer_phone', 30);
            $table->string('customer_name')->nullable();
            $table->unsignedInteger('cod_case_id')->nullable();
            $table->unsignedInteger('order_id')->nullable();
            $table->string('channel', 16)->default('whatsapp');
            $table->boolean('ai_paused')->default(false);
            $table->string('status', 16)->default('open');
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();

            $table->index(['customer_phone', 'status']);
            $table->index('cod_case_id');
            $table->index('order_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_conversations');
    }
};
