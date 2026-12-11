<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->string('tax_mode', 20)->default('non_ppn');
            $table->decimal('tax_rate', 5, 2)->default(11);
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('tax_amount', 14, 2)->default(0);
        });

        DB::table('purchases')->update(['subtotal' => DB::raw('total')]);
    }

    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn(['tax_mode', 'tax_rate', 'subtotal', 'tax_amount']);
        });
    }
};
