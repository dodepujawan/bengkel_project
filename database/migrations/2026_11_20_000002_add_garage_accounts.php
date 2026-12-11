<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->renameAccount('3200', 'Laba Ditahan');
        $this->renameAccount('5100', 'HPP Penjualan Barang (FIFO)');

        $hppGroup = DB::table('chart_of_accounts')
            ->where('code', '5000')
            ->where('is_group', true)
            ->first();
        if (! $hppGroup) {
            throw new RuntimeException('Kelompok COA 5000 tidak ditemukan.');
        }
        DB::table('chart_of_accounts')->where('id', $hppGroup->id)->update([
            'name' => 'HPP / Beban Pokok',
            'updated_at' => now(),
        ]);

        foreach ([
            ['2200', 'PPN Keluaran', 'liability', '2000'],
            ['2300', 'Utang Komisi / Jasa Mekanik', 'liability', '2000'],
            ['3900', 'Ekuitas Saldo Awal', 'equity', '3000'],
            ['5110', 'Beban Jasa / Komisi Mekanik', 'expense', '5000'],
        ] as [$code, $name, $type, $parentCode]) {
            $parent = DB::table('chart_of_accounts')
                ->where('code', $parentCode)
                ->where('is_group', true)
                ->first();
            if (! $parent) {
                throw new RuntimeException("Kelompok COA {$parentCode} tidak ditemukan.");
            }

            $existing = DB::table('chart_of_accounts')->where('code', $code)->first();
            if ($existing && ($existing->is_group || $existing->type !== $type)) {
                throw new RuntimeException("Kode COA {$code} sudah digunakan oleh akun dengan jenis berbeda.");
            }

            $values = [
                'name' => $name,
                'type' => $type,
                'normal_balance' => in_array($type, ['liability', 'equity'], true) ? 'credit' : 'debit',
                'is_system' => true,
                'is_active' => true,
                'is_group' => false,
                'parent_id' => $parent->id,
                'updated_at' => now(),
            ];

            if ($existing) {
                DB::table('chart_of_accounts')->where('id', $existing->id)->update($values);
            } else {
                DB::table('chart_of_accounts')->insert([
                    'code' => $code,
                    ...$values,
                    'created_at' => now(),
                ]);
            }
        }

        $openingEquityId = DB::table('chart_of_accounts')->where('code', '3900')->value('id');
        $ownerEquityId = DB::table('chart_of_accounts')->where('code', '3100')->value('id');
        DB::table('journal_lines')
            ->whereIn('journal_entry_id', DB::table('journal_entries')->select('id')->where('source_type', 'opening_stock'))
            ->where('account_id', $ownerEquityId)
            ->update(['account_id' => $openingEquityId]);
    }

    public function down(): void
    {
        $openingEquityId = DB::table('chart_of_accounts')->where('code', '3900')->value('id');
        $ownerEquityId = DB::table('chart_of_accounts')->where('code', '3100')->value('id');
        DB::table('journal_lines')
            ->whereIn('journal_entry_id', DB::table('journal_entries')->select('id')->where('source_type', 'opening_stock'))
            ->where('account_id', $openingEquityId)
            ->update(['account_id' => $ownerEquityId]);

        $newCodes = ['2200', '2300', '3900', '5110'];
        $referencedCodes = DB::table('journal_lines')
            ->join('chart_of_accounts', 'chart_of_accounts.id', '=', 'journal_lines.account_id')
            ->whereIn('chart_of_accounts.code', $newCodes)
            ->pluck('chart_of_accounts.code')
            ->unique()
            ->all();
        if ($referencedCodes !== []) {
            throw new RuntimeException('Migrasi COA tidak dapat dibatalkan karena akun baru sudah digunakan dalam jurnal: '.implode(', ', $referencedCodes));
        }

        DB::table('chart_of_accounts')->whereIn('code', $newCodes)->delete();
        $this->renameAccount('3200', 'Saldo awal / laba ditahan');
        $this->renameAccount('5100', 'Harga pokok penjualan');
        DB::table('chart_of_accounts')
            ->where('code', '5000')
            ->where('is_group', true)
            ->update(['name' => 'Harga pokok penjualan', 'updated_at' => now()]);
    }

    private function renameAccount(string $code, string $name): void
    {
        DB::table('chart_of_accounts')
            ->where('code', $code)
            ->where('is_group', false)
            ->update(['name' => $name, 'updated_at' => now()]);
    }
};
