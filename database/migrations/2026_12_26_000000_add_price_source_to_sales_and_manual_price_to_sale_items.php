<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->string('price_source', 16)->nullable()->after('notes');
        });

        Schema::table('sale_items', function (Blueprint $table) {
            $table->boolean('is_manual_price')->default(false)->after('unit_price');
        });

        $draftIds = DB::table('sales')->where('status', 'draft')->pluck('id');
        if ($draftIds->isNotEmpty()) {
            DB::table('sale_items')->whereIn('sale_id', $draftIds)->update(['is_manual_price' => true]);
        }

        $hjNames = [
            'hj1_name' => 'HJ1 · Eceran',
            'hj2_name' => 'HJ2 · Grosir',
            'hj3_name' => 'HJ3 · Bengkel / Langganan',
            'hj4_name' => 'HJ4 · Barang + Pasang',
            'hj5_name' => 'HJ5 · Khusus',
        ];
        foreach ($hjNames as $key => $value) {
            DB::table('settings')->insertOrIgnore([
                'key' => $key,
                'value' => $value,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropColumn('is_manual_price');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn('price_source');
        });
    }
};
