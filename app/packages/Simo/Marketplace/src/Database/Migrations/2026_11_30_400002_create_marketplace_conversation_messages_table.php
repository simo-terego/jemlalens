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
        Schema::create('marketplace_conversation_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('conversation_id');
            $table->string('direction', 8);
            $table->text('body');
            $table->string('intent', 32)->nullable();
            $table->unsignedInteger('product_id')->nullable();
            $table->unsignedInteger('sent_by')->nullable();
            $table->timestamps();

            $table->index('conversation_id');
            $table->foreign('conversation_id')->references('id')->on('marketplace_conversations')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_conversation_messages');
    }
};
