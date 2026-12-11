<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chart_of_accounts', function (Blueprint $table) {
            $table->foreignId('parent_id')->nullable()->constrained('chart_of_accounts')->restrictOnDelete();
            $table->boolean('is_group')->default(false);
            $table->index(['parent_id', 'is_group']);
        });

        $groups = [
            ['1000', 'Aset', 'asset', ['1100', '1110', '1120', '1130', '1200', '1300']],
            ['2000', 'Liabilitas', 'liability', ['2100']],
            ['3000', 'Ekuitas', 'equity', ['3100', '3200']],
            ['4000', 'Pendapatan', 'revenue', ['4100', '4110', '4200']],
            ['4150', 'Kontra pendapatan', 'contra_revenue', ['4190']],
            ['5000', 'Harga pokok penjualan', 'expense', ['5100']],
            ['6000', 'Beban operasional dan penyesuaian', 'expense', ['6100', '6200']],
        ];
        $groupIds = [];

        foreach ($groups as [$code, $name, $type, $children]) {
            $uniqueCode = $code;
            $suffix = 1;
            while (DB::table('chart_of_accounts')->where('code', $uniqueCode)->exists()) {
                $uniqueCode = $code.'-'.$suffix++;
            }

            $groupId = DB::table('chart_of_accounts')->insertGetId([
                'code' => $uniqueCode,
                'name' => $name,
                'type' => $type,
                'normal_balance' => in_array($type, ['liability', 'equity', 'revenue'], true) ? 'credit' : 'debit',
                'is_system' => true,
                'is_active' => true,
                'is_group' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $groupIds[$code] = $groupId;

            DB::table('chart_of_accounts')->whereIn('code', $children)->update(['parent_id' => $groupId]);
        }

        foreach ([
            'asset' => '1000',
            'liability' => '2000',
            'equity' => '3000',
            'revenue' => '4000',
            'contra_revenue' => '4150',
            'expense' => '6000',
        ] as $type => $groupCode) {
            DB::table('chart_of_accounts')
                ->where('is_group', false)
                ->whereNull('parent_id')
                ->where('type', $type)
                ->update(['parent_id' => $groupIds[$groupCode]]);
        }
    }

    public function down(): void
    {
        DB::table('chart_of_accounts')->whereNotNull('parent_id')->update(['parent_id' => null]);
        DB::table('chart_of_accounts')
            ->where('is_group', true)
            ->where('is_system', true)
            ->whereIn('name', ['Aset', 'Liabilitas', 'Ekuitas', 'Pendapatan', 'Kontra pendapatan', 'Harga pokok penjualan', 'Beban operasional dan penyesuaian'])
            ->delete();

        Schema::table('chart_of_accounts', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropIndex(['parent_id', 'is_group']);
            $table->dropColumn(['parent_id', 'is_group']);
        });
    }
};
