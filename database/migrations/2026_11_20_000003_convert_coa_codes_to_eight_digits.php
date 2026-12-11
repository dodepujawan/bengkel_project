<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $accounts = DB::table('chart_of_accounts')->select('id', 'code')->orderBy('id')->get();
        $mapping = [];
        $targets = [];

        foreach ($accounts as $account) {
            $oldCode = (string) $account->code;
            if (! ctype_digit($oldCode) || strlen($oldCode) > 8) {
                throw new RuntimeException("Kode COA {$oldCode} tidak dapat dikonversi otomatis menjadi delapan digit.");
            }

            $newCode = str_pad($oldCode, 8, '0', STR_PAD_RIGHT);
            $targetKey = 'code:'.$newCode;
            if (isset($targets[$targetKey])) {
                throw new RuntimeException("Konversi kode COA menghasilkan kode duplikat {$newCode}.");
            }
            $targets[$targetKey] = true;
            $mapping[] = [
                'account_id' => $account->id,
                'old_code' => $oldCode,
                'new_code' => $newCode,
            ];
        }

        Schema::create('chart_of_account_code_conversions', function (Blueprint $table) {
            $table->foreignId('account_id')->primary()->constrained('chart_of_accounts')->cascadeOnDelete();
            $table->string('old_code', 20);
            $table->string('new_code', 20);
        });

        if ($mapping !== []) {
            DB::table('chart_of_account_code_conversions')->insert($mapping);

            foreach ($mapping as $conversion) {
                DB::table('chart_of_accounts')
                    ->where('id', $conversion['account_id'])
                    ->update(['code' => 'X'.str_pad((string) $conversion['account_id'], 19, '0', STR_PAD_LEFT)]);
            }

            foreach ($mapping as $conversion) {
                DB::table('chart_of_accounts')
                    ->where('id', $conversion['account_id'])
                    ->update(['code' => $conversion['new_code'], 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        $mapping = DB::table('chart_of_account_code_conversions')->orderBy('account_id')->get();
        foreach ($mapping as $conversion) {
            $currentCode = DB::table('chart_of_accounts')->where('id', $conversion->account_id)->value('code');
            if ($currentCode !== null && $currentCode !== $conversion->new_code) {
                throw new RuntimeException("Kode COA {$conversion->new_code} sudah berubah dan tidak dapat dipulihkan otomatis.");
            }
        }

        foreach ($mapping as $conversion) {
            DB::table('chart_of_accounts')
                ->where('id', $conversion->account_id)
                ->update(['code' => 'X'.str_pad((string) $conversion->account_id, 19, '0', STR_PAD_LEFT)]);
        }
        foreach ($mapping as $conversion) {
            DB::table('chart_of_accounts')
                ->where('id', $conversion->account_id)
                ->update(['code' => $conversion->old_code, 'updated_at' => now()]);
        }

        Schema::dropIfExists('chart_of_account_code_conversions');
    }
};
