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
        Schema::create('marketplace_pos_registers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('opened_by');
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->decimal('opening_cash', 12, 4)->default(0);
            $table->decimal('closing_cash', 12, 4)->nullable();
            $table->decimal('expected_cash', 12, 4)->nullable();
            $table->decimal('difference', 12, 4)->nullable();
            $table->string('status')->default('open');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_pos_registers');
    }
};
