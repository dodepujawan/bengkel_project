<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spare_part_units', function (Blueprint $table) {
            $table->decimal('hj1', 14, 0)->default(0)->after('conversion_quantity');
            $table->decimal('hj2', 14, 0)->default(0)->after('hj1');
            $table->decimal('hj3', 14, 0)->default(0)->after('hj2');
            $table->decimal('hj4', 14, 0)->default(0)->after('hj3');
            $table->decimal('hj5', 14, 0)->default(0)->after('hj4');
        });
    }

    public function down(): void
    {
        Schema::table('spare_part_units', function (Blueprint $table) {
            $table->dropColumn(['hj1', 'hj2', 'hj3', 'hj4', 'hj5']);
        });
    }
};
