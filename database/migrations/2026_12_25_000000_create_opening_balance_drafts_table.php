<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opening_balance_drafts', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary()->default(1);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 20)->default('draft');
            $table->date('start_date')->nullable();
            $table->decimal('cash', 14, 2)->default(0);
            $table->decimal('bank', 14, 2)->default(0);
            $table->decimal('receivables', 14, 2)->default(0);
            $table->decimal('payables', 14, 2)->default(0);
            $table->timestamp('posted_at')->nullable();
            $table->foreignId('posted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opening_balance_drafts');
    }
};
