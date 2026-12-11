<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spare_parts', function (Blueprint $table) {
            $table->string('hj1_description')->nullable();
            $table->string('hj2_description')->nullable();
            $table->string('hj3_description')->nullable();
            $table->string('hj4_description')->nullable();
            $table->string('hj5_description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('spare_parts', function (Blueprint $table) {
            $table->dropColumn(['hj1_description', 'hj2_description', 'hj3_description', 'hj4_description', 'hj5_description']);
        });
    }
};
