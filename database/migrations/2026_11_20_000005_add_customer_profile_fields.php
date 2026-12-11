<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('code', 24)->nullable()->unique();
            $table->text('address')->nullable();
            $table->string('email', 160)->nullable();
            $table->string('vehicle_plate', 24)->nullable();
            $table->string('vehicle_color', 40)->nullable();
            $table->unsignedSmallInteger('vehicle_year')->nullable();
        });

        DB::table('customers')->orderBy('id')->get(['id'])->each(function (object $customer): void {
            DB::table('customers')->where('id', $customer->id)->update([
                'code' => 'CUS-'.str_pad((string) $customer->id, 6, '0', STR_PAD_LEFT),
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropColumn(['code', 'address', 'email', 'vehicle_plate', 'vehicle_color', 'vehicle_year']);
        });
    }
};
