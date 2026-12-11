<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_returns', function (Blueprint $table) {
            $table->id();
            $table->string('number', 32)->nullable()->unique();
            $table->foreignId('sale_id')->constrained()->restrictOnDelete();
            $table->date('return_date');
            $table->string('settlement_method', 20);
            $table->decimal('total', 14, 2);
            $table->text('notes')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
            $table->index(['sale_id', 'return_date']);
        });

        Schema::create('sales_return_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_return_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sale_item_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->decimal('amount', 14, 2);
            $table->decimal('cost_total', 14, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('sales_return_fifo_allocations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sales_return_item_id');
            $table->unsignedBigInteger('sale_item_fifo_allocation_id');
            $table->foreign('sales_return_item_id', 'srfa_return_item_fk')
                ->references('id')
                ->on('sales_return_items')
                ->cascadeOnDelete();
            $table->foreign('sale_item_fifo_allocation_id', 'srfa_fifo_alloc_fk')
                ->references('id')
                ->on('sale_item_fifo_allocations')
                ->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->decimal('cost_total', 14, 2);
            $table->timestamps();
            $table->index(['sale_item_fifo_allocation_id', 'id'], 'srfa_fifo_alloc_id_idx');
        });

        Schema::create('purchase_returns', function (Blueprint $table) {
            $table->id();
            $table->string('number', 32)->nullable()->unique();
            $table->foreignId('purchase_id')->constrained()->restrictOnDelete();
            $table->date('return_date');
            $table->string('settlement_method', 20);
            $table->decimal('subtotal', 14, 2);
            $table->decimal('tax_amount', 14, 2)->default(0);
            $table->decimal('total', 14, 2);
            $table->text('notes')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
            $table->index(['purchase_id', 'return_date']);
        });

        Schema::create('purchase_return_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_return_id')->constrained()->cascadeOnDelete();
            $table->foreignId('purchase_item_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->decimal('amount', 14, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_return_items');
        Schema::dropIfExists('purchase_returns');
        Schema::dropIfExists('sales_return_fifo_allocations');
        Schema::dropIfExists('sales_return_items');
        Schema::dropIfExists('sales_returns');
    }
};
