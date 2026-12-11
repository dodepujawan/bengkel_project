<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->decimal('cost_total', 14, 2)->default(0);
        });

        Schema::create('chart_of_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 120);
            $table->string('type', 20);
            $table->string('normal_balance', 6);
            $table->boolean('is_system')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['type', 'is_active']);
        });

        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->date('entry_date');
            $table->string('reference', 50)->nullable();
            $table->string('description', 255);
            $table->string('source_type', 40)->nullable();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['source_type', 'source_id']);
            $table->index(['entry_date', 'id']);
        });

        Schema::create('journal_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journal_entry_id')->constrained()->cascadeOnDelete();
            $table->foreignId('account_id')->constrained('chart_of_accounts')->restrictOnDelete();
            $table->decimal('debit', 14, 2)->default(0);
            $table->decimal('credit', 14, 2)->default(0);
            $table->string('description', 255)->nullable();
            $table->timestamps();
            $table->index(['account_id', 'journal_entry_id']);
        });

        Schema::create('inventory_cost_layers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spare_part_id')->constrained()->restrictOnDelete();
            $table->string('source_type', 40);
            $table->unsignedBigInteger('source_id');
            $table->unsignedInteger('quantity_received');
            $table->unsignedInteger('quantity_remaining');
            $table->decimal('value_remaining', 14, 2);
            $table->timestamp('created_at')->useCurrent();
            $table->index(['spare_part_id', 'created_at', 'id']);
            $table->unique(['source_type', 'source_id']);
        });

        Schema::create('sale_item_fifo_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('inventory_cost_layer_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->decimal('cost_total', 14, 2);
            $table->timestamps();
            $table->index(['sale_item_id', 'id']);
        });

        Schema::create('accounting_settings', function (Blueprint $table) {
            $table->id();
            $table->date('start_date');
            $table->timestamp('initialized_at');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
        });

        Schema::create('operating_expenses', function (Blueprint $table) {
            $table->id();
            $table->date('expense_date');
            $table->foreignId('account_id')->constrained('chart_of_accounts')->restrictOnDelete();
            $table->string('description', 255);
            $table->decimal('amount', 14, 2);
            $table->string('payment_account', 20);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        foreach ([
            ['1100', 'Kas', 'asset', 'debit'],
            ['1110', 'Bank', 'asset', 'debit'],
            ['1120', 'Piutang pelanggan', 'asset', 'debit'],
            ['1130', 'Piutang retur pembelian', 'asset', 'debit'],
            ['1200', 'Persediaan barang', 'asset', 'debit'],
            ['1300', 'PPN masukan', 'asset', 'debit'],
            ['2100', 'Utang supplier', 'liability', 'credit'],
            ['3100', 'Modal pemilik', 'equity', 'credit'],
            ['3200', 'Saldo awal / laba ditahan', 'equity', 'credit'],
            ['4100', 'Pendapatan penjualan barang', 'revenue', 'credit'],
            ['4110', 'Pendapatan jasa', 'revenue', 'credit'],
            ['4200', 'Keuntungan penyesuaian persediaan', 'revenue', 'credit'],
            ['4190', 'Retur penjualan', 'contra_revenue', 'debit'],
            ['5100', 'Harga pokok penjualan', 'expense', 'debit'],
            ['6100', 'Biaya operasional', 'expense', 'debit'],
            ['6200', 'Kerugian penyesuaian persediaan', 'expense', 'debit'],
        ] as [$code, $name, $type, $normalBalance]) {
            DB::table('chart_of_accounts')->insert([
                'code' => $code,
                'name' => $name,
                'type' => $type,
                'normal_balance' => $normalBalance,
                'is_system' => true,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('operating_expenses');
        Schema::dropIfExists('accounting_settings');
        Schema::dropIfExists('sale_item_fifo_allocations');
        Schema::dropIfExists('inventory_cost_layers');
        Schema::dropIfExists('journal_lines');
        Schema::dropIfExists('journal_entries');
        Schema::dropIfExists('chart_of_accounts');

        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropColumn('cost_total');
        });
    }
};
