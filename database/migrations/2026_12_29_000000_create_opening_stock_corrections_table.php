<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opening_stock_correction_number_sequences', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->primary();
            $table->unsignedInteger('last_number')->default(0);
        });

        Schema::create('opening_stock_corrections', function (Blueprint $table) {
            $table->id();
            $table->string('number', 32)->nullable()->unique();
            $table->foreignId('batch_id')->constrained('opening_stock_batches')->restrictOnDelete();
            $table->foreignId('part_id')->constrained('spare_parts')->restrictOnDelete();
            $table->string('type', 24);
            $table->decimal('old_value', 14, 2);
            $table->decimal('new_value', 14, 2);
            $table->unsignedInteger('delta_quantity')->nullable();
            $table->decimal('delta_amount', 14, 2);
            $table->text('reason');
            $table->date('correction_date');
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['batch_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opening_stock_corrections');
        Schema::dropIfExists('opening_stock_correction_number_sequences');
    }
};
