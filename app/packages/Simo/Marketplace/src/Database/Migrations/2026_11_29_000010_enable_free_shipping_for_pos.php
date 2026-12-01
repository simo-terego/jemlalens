<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('core_config')->updateOrInsert(
            ['code' => 'sales.carriers.free.active', 'channel_code' => 'default'],
            ['value' => '1', 'locale_code' => null, 'updated_at' => now()]
        );

        DB::table('core_config')->updateOrInsert(
            ['code' => 'sales.carriers.free.title', 'channel_code' => 'default'],
            ['value' => 'In-store pickup (POS)', 'locale_code' => null, 'updated_at' => now()]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('core_config')
            ->where('code', 'sales.carriers.free.active')
            ->where('channel_code', 'default')
            ->delete();

        DB::table('core_config')
            ->where('code', 'sales.carriers.free.title')
            ->where('channel_code', 'default')
            ->delete();
    }
};
