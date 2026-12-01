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
        Schema::create('marketplace_call_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cod_case_id')->constrained('marketplace_cod_cases')->cascadeOnDelete();
            $table->unsignedBigInteger('agent_id')->nullable();
            $table->string('outcome');
            $table->text('note')->nullable();
            $table->timestamp('called_at')->nullable();
            $table->timestamp('next_call_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_call_logs');
    }
};
