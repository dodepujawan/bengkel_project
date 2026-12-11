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
            $table->string('payment_status', 20)->default('UNPAID')->after('status');
            $table->string('stock_status', 20)->default('PENDING')->after('payment_status');
            $table->index(['payment_status', 'stock_status', 'finished_at']);
        });

        foreach (DB::table('sales')->where('status', 'finished')->get(['id', 'total', 'paid']) as $sale) {
            $paid = (int) round((float) $sale->paid * 100);
            $total = (int) round((float) $sale->total * 100);
            DB::table('sales')->where('id', $sale->id)->update([
                'payment_status' => $paid >= $total ? 'PAID' : ($paid > 0 ? 'PARTIAL' : 'UNPAID'),
                'stock_status' => 'POSTED',
            ]);
        }

        Schema::table('spare_parts', function (Blueprint $table) {
            $table->boolean('fifo_opening_confirmed')->default(false);
        });

        DB::table('spare_parts')
            ->whereIn('id', DB::table('inventory_cost_layers')->select('spare_part_id'))
            ->update(['fifo_opening_confirmed' => true]);

        Schema::table('inventory_cost_layers', function (Blueprint $table) {
            $table->dateTime('effective_at')->nullable()->after('value_remaining');
            $table->index(['spare_part_id', 'effective_at', 'id']);
        });

        DB::table('inventory_cost_layers')->update(['effective_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        Schema::table('inventory_cost_layers', function (Blueprint $table) {
            $table->dropIndex(['spare_part_id', 'effective_at', 'id']);
            $table->dropColumn('effective_at');
        });

        Schema::table('spare_parts', function (Blueprint $table) {
            $table->dropColumn('fifo_opening_confirmed');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->dropIndex(['payment_status', 'stock_status', 'finished_at']);
            $table->dropColumn(['payment_status', 'stock_status']);
        });
    }
};
