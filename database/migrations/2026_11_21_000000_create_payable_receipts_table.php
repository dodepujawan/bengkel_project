<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payable_receipts', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20)->unique();
            $table->foreignId('supplier_id')->constrained()->restrictOnDelete();
            $table->string('method', 24);
            $table->string('status', 12)->default('draft');
            $table->string('bank_account_code', 20)->nullable();
            $table->decimal('total', 14, 2);
            $table->text('notes')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('paid_at');
            $table->timestamps();
            $table->index(['supplier_id', 'paid_at']);
        });

        Schema::create('payable_receipt_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payable_receipt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('purchase_id')->constrained()->restrictOnDelete();
            $table->decimal('amount', 14, 2);
            $table->timestamps();
            $table->unique(['payable_receipt_id', 'purchase_id']);
        });

        Schema::create('payable_receipt_sequences', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->primary();
            $table->unsignedInteger('last_number')->default(0);
        });

        Schema::table('purchase_payments', function (Blueprint $table) {
            $table->foreignId('payable_receipt_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('purchase_payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('payable_receipt_id');
        });

        Schema::dropIfExists('payable_receipt_sequences');
        Schema::dropIfExists('payable_receipt_items');
        Schema::dropIfExists('payable_receipts');
    }
};
