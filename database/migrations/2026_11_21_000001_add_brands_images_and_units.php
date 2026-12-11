<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->timestamps();
        });

        Schema::table('spare_parts', function (Blueprint $table) {
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $table->string('image_path')->nullable();
        });

        Schema::create('spare_part_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spare_part_id')->constrained()->cascadeOnDelete();
            $table->string('name', 24);
            $table->unsignedInteger('conversion_quantity');
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            $table->unique(['spare_part_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spare_part_units');
        Schema::table('spare_parts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('brand_id');
            $table->dropColumn('image_path');
        });
        Schema::dropIfExists('brands');
    }
};
