<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receivable_receipts', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20)->unique();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->string('method', 24);
            $table->string('status', 12)->default('draft');
            $table->string('bank_account_code', 20)->nullable();
            $table->decimal('total', 14, 2);
            $table->text('notes')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('paid_at');
            $table->timestamps();
            $table->index(['customer_id', 'paid_at']);
        });

        Schema::create('receivable_receipt_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receivable_receipt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sale_id')->constrained()->restrictOnDelete();
            $table->decimal('amount', 14, 2);
            $table->timestamps();
            $table->unique(['receivable_receipt_id', 'sale_id']);
        });

        Schema::create('receivable_receipt_sequences', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->primary();
            $table->unsignedInteger('last_number')->default(0);
        });

        Schema::table('sale_payments', function (Blueprint $table) {
            $table->foreignId('receivable_receipt_id')
                ->nullable()
                ->after('sale_id')
                ->constrained()
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sale_payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('receivable_receipt_id');
        });

        Schema::dropIfExists('receivable_receipt_sequences');
        Schema::dropIfExists('receivable_receipt_items');
        Schema::dropIfExists('receivable_receipts');
    }
};
