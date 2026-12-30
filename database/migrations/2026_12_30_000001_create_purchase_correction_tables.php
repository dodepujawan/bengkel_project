<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_corrections', function (Blueprint $table) {
            $table->id();
            $table->string('number', 32)->nullable()->unique();
            $table->foreignId('purchase_id')->constrained()->restrictOnDelete();
            $table->date('correction_date');
            $table->decimal('subtotal_before', 14, 2);
            $table->decimal('subtotal_after', 14, 2);
            $table->decimal('tax_before', 14, 2);
            $table->decimal('tax_after', 14, 2);
            $table->decimal('total_before', 14, 2);
            $table->decimal('total_after', 14, 2);
            $table->text('reason');
            $table->foreignId('journal_entry_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
            $table->index(['purchase_id', 'correction_date']);
        });

        Schema::create('purchase_correction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_correction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('purchase_item_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity_before');
            $table->unsignedInteger('quantity_after');
            $table->decimal('unit_cost_before', 14, 2);
            $table->decimal('unit_cost_after', 14, 2);
            $table->decimal('subtotal_before', 14, 2);
            $table->decimal('subtotal_after', 14, 2);
            $table->timestamps();
            $table->unique(['purchase_correction_id', 'purchase_item_id'], 'purchase_correction_items_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_correction_items');
        Schema::dropIfExists('purchase_corrections');
    }
};
