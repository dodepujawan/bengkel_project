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
            $table->string('status', 20)->default('draft')->after('number');
            $table->timestamp('finished_at')->nullable()->after('change');
        });

        DB::table('sales')->update([
            'status' => 'finished',
            'finished_at' => DB::raw('created_at'),
        ]);
        DB::table('sales')->where('payment_method', 'tunai')->update(['payment_method' => 'cash']);

        Schema::table('sale_items', function (Blueprint $table) {
            $table->decimal('discount_percent', 5, 2)->default(0)->after('unit_price');
            $table->decimal('discount_amount', 14, 2)->default(0)->after('discount_percent');
        });
    }

    public function down(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropColumn(['discount_percent', 'discount_amount']);
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['status', 'finished_at']);
        });
    }
};
