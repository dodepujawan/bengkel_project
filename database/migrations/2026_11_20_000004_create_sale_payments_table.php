<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->restrictOnDelete();
            $table->string('method', 24);
            $table->decimal('amount', 14, 2);
            $table->text('notes')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('paid_at');
            $table->timestamps();
            $table->index(['sale_id', 'paid_at']);
        });

        DB::table('sales')
            ->where('status', 'finished')
            ->where('paid', '>', 0)
            ->orderBy('id')
            ->get(['id', 'payment_method', 'total', 'paid', 'finished_at', 'created_at', 'user_id'])
            ->each(function (object $sale): void {
                $amount = min((float) $sale->total, (float) $sale->paid);
                if ($amount <= 0) {
                    return;
                }

                $paidAt = $sale->finished_at ?? $sale->created_at;
                DB::table('sale_payments')->insert([
                    'sale_id' => $sale->id,
                    'method' => $sale->payment_method,
                    'amount' => number_format($amount, 2, '.', ''),
                    'notes' => 'Pembayaran saat transaksi selesai',
                    'user_id' => $sale->user_id,
                    'paid_at' => $paidAt,
                    'created_at' => $paidAt,
                    'updated_at' => $paidAt,
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_payments');
    }
};
