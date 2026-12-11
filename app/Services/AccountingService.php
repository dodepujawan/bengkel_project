<?php

namespace App\Services;

use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SalePayment;
use App\Models\ReceivableReceipt;
use App\Models\PayableReceipt;
use Illuminate\Validation\ValidationException;

class AccountingService
{
    public function post(
        string $date,
        ?string $reference,
        string $description,
        string $sourceType,
        ?int $sourceId,
        ?int $userId,
        array $lines,
    ): JournalEntry {
        $lines = collect($lines)
            ->map(fn (array $line) => [
                'account' => $line['account'],
                'debit' => max(0, (int) ($line['debit'] ?? 0)),
                'credit' => max(0, (int) ($line['credit'] ?? 0)),
                'description' => $line['description'] ?? null,
            ])
            ->filter(fn (array $line) => $line['debit'] > 0 || $line['credit'] > 0)
            ->values();

        $debits = $lines->sum('debit');
        $credits = $lines->sum('credit');
        if ($lines->count() < 2 || $debits === 0 || $debits !== $credits) {
            throw ValidationException::withMessages(['accounting' => 'Jurnal tidak seimbang; transaksi tidak dapat diposting.']);
        }

        $accounts = ChartOfAccount::query()
            ->whereIn('code', $lines->pluck('account')->unique())
            ->get()
            ->keyBy('code');

        if ($accounts->count() !== $lines->pluck('account')->unique()->count()) {
            throw ValidationException::withMessages(['accounting' => 'Akun COA transaksi belum tersedia.']);
        }
        if ($accounts->contains(fn (ChartOfAccount $account) => $account->is_group || ! $account->is_active)) {
            throw ValidationException::withMessages(['accounting' => 'Jurnal hanya dapat menggunakan akun detail yang aktif.']);
        }

        $entry = JournalEntry::query()->create([
            'entry_date' => $date,
            'reference' => $reference,
            'description' => $description,
            'source_type' => $sourceType,
            'source_id' => $sourceId,
            'user_id' => $userId,
        ]);

        foreach ($lines as $line) {
            $entry->lines()->create([
                'account_id' => $accounts->get($line['account'])->id,
                'debit' => $this->money($line['debit']),
                'credit' => $this->money($line['credit']),
                'description' => $line['description'],
            ]);
        }

        return $entry;
    }

    public function recordSale(Sale $sale, int $userId): void
    {
        $totalCents = $this->cents($sale->total);
        $cashCents = $sale->payment_method === 'cash'
            ? $totalCents - $this->cents($sale->change)
            : $this->cents($sale->paid);
        $receivableCents = $totalCents - $cashCents;
        $lines = [
            ['account' => $this->cashAccount($sale->payment_method), 'debit' => $cashCents],
            ['account' => '11200000', 'debit' => $receivableCents],
            ['account' => '41000000', 'credit' => $sale->items->where('item_type', 'part')->sum(fn ($item) => $this->cents($item->subtotal))],
            ['account' => '41100000', 'credit' => $sale->items->where('item_type', 'service')->sum(fn ($item) => $this->cents($item->subtotal))],
        ];

        if ($totalCents === 0) {
            return;
        }

        $this->post($sale->finished_at->toDateString(), $sale->number, 'Penjualan '.$sale->number, 'sale', $sale->id, $userId, $lines);
    }

    public function recordSaleCost(Sale $sale, int $userId, int $costCents): void
    {
        if ($costCents < 1) {
            return;
        }

        $this->post(
            $sale->finished_at->toDateString(),
            $sale->number,
            'HPP penjualan '.$sale->number,
            'sale_cogs',
            $sale->id,
            $userId,
            [
                ['account' => '51000000', 'debit' => $costCents],
                ['account' => '12000000', 'credit' => $costCents],
            ],
        );
    }

    public function recordSalePayment(SalePayment $payment, Sale $sale, int $userId): void
    {
        $amountCents = $this->cents($payment->amount);
        $this->post(
            $payment->paid_at->toDateString(),
            'PBYR-'.$payment->id,
            'Pembayaran piutang penjualan '.$sale->number,
            'sale_payment',
            $payment->id,
            $userId,
            [
                ['account' => $this->cashAccount($payment->method), 'debit' => $amountCents],
                ['account' => '11200000', 'credit' => $amountCents],
            ],
        );
    }

    public function recordReceivableReceipt(ReceivableReceipt $receipt, int $userId): void
    {
        $amountCents = $this->cents($receipt->total);
        $cashAccount = $receipt->method === 'transfer'
            ? $receipt->bank_account_code
            : '11000000';
        if ($cashAccount === null) {
            throw ValidationException::withMessages(['bank_account_code' => 'Pilih akun bank untuk pembayaran transfer.']);
        }

        JournalEntry::query()
            ->where('source_type', 'receivable_receipt')
            ->where('source_id', $receipt->id)
            ->first()
            ?->delete();

        $this->post(
            $receipt->paid_at->toDateString(),
            $receipt->number,
            'Penerimaan piutang '.$receipt->number,
            'receivable_receipt',
            $receipt->id,
            $userId,
            [
                ['account' => $cashAccount, 'debit' => $amountCents],
                ['account' => '11200000', 'credit' => $amountCents],
            ],
        );
    }

    public function recordPayableReceipt(PayableReceipt $receipt, int $userId): void
    {
        $amountCents = $this->cents($receipt->total);
        $cashAccount = $receipt->method === 'transfer'
            ? $receipt->bank_account_code
            : '11000000';
        if ($cashAccount === null) {
            throw ValidationException::withMessages(['bank_account_code' => 'Pilih akun bank untuk pembayaran transfer.']);
        }

        JournalEntry::query()
            ->where('source_type', 'payable_receipt')
            ->where('source_id', $receipt->id)
            ->first()
            ?->delete();

        $this->post(
            $receipt->paid_at->toDateString(),
            $receipt->number,
            'Pembayaran hutang '.$receipt->number,
            'payable_receipt',
            $receipt->id,
            $userId,
            [
                ['account' => '21000000', 'debit' => $amountCents],
                ['account' => $cashAccount, 'credit' => $amountCents],
            ],
        );
    }

    public function recordPurchase(Purchase $purchase, int $userId, int $inventoryCents, array $paymentLines): void
    {
        $lines = [
            ['account' => '12000000', 'debit' => $inventoryCents],
            ['account' => '13000000', 'debit' => $this->cents($purchase->tax_amount)],
            ...$paymentLines,
        ];
        $this->post($purchase->posted_at->toDateString(), $purchase->number, 'Pembelian '.$purchase->number, 'purchase', $purchase->id, $userId, $lines);
    }

    public function cashAccount(string $method): string
    {
        return in_array($method, ['transfer', 'qris', 'gojek', 'debit', 'ovo', 'dana'], true) ? '11100000' : '11000000';
    }

    public function cents(string|float|int $amount): int
    {
        return (int) round((float) $amount * 100);
    }

    public function money(int $cents): string
    {
        return intdiv($cents, 100).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }
}
