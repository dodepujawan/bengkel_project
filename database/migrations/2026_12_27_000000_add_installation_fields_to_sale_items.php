<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->foreignId('parent_sale_item_id')->nullable()->constrained('sale_items')->cascadeOnDelete();
            $table->unsignedInteger('installation_quantity')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('parent_sale_item_id');
            $table->dropColumn('installation_quantity');
        });
    }
};
