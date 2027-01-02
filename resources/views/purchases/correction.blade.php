<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Koreksi {{ $purchase->number }} | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--green:#176d52;--green-soft:#e4f2e9;--red:#b8453d}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}button,input,textarea{font:inherit}.wrap{max-width:980px;margin:26px auto;padding:0 18px}.head{display:flex;justify-content:space-between;align-items:center;gap:14px;margin-bottom:16px}.head h1{font:600 25px 'Space Grotesk',sans-serif;margin:0}.btn{border:1px solid var(--line);background:#fff;color:var(--ink);height:38px;padding:0 13px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;text-decoration:none}.btn-primary{background:var(--green);border-color:var(--green);color:#fff}.panel{background:#fff;border:1px solid var(--line);border-radius:8px;padding:20px;margin-bottom:14px}.help{color:var(--muted);font-size:13px;line-height:1.6;margin:5px 0 0}.notice{padding:11px 14px;border-radius:6px;margin-bottom:14px;font-size:13px}.notice.warning{background:#fff6dd;color:#805b09}.notice.error{background:#fff0e5;color:#8f4e29}.table-wrap{overflow:auto;margin:16px -4px}table{width:100%;border-collapse:collapse;min-width:680px}th{text-align:left;color:var(--muted);font-size:10px;padding:10px 8px;border-bottom:1px solid var(--line)}td{font-size:13px;padding:10px 8px;border-bottom:1px solid #edf0ed}.right{text-align:right}.field{display:grid;gap:6px;margin:12px 0}.field label{font-size:13px;font-weight:700}.field input,.field textarea{width:100%;min-height:40px;padding:8px 10px;border:1px solid var(--line);border-radius:5px}.field textarea{min-height:72px}.qty,.money{width:135px;text-align:right}.validation-error{color:var(--red);font-size:12px}.actions{display:flex;justify-content:flex-end;gap:8px;margin-top:16px}@media(max-width:600px){.wrap{padding:0 11px;margin:14px auto}.head{align-items:flex-start;flex-direction:column}.panel{padding:14px}}
    </style>
</head>
<body>
<main class="wrap">
    <header class="head"><div><h1>Koreksi Pembelian</h1><p class="help">Invoice {{ $purchase->number }} · {{ $purchase->supplier?->name ?? 'Supplier dihapus' }}</p></div><a class="btn" href="{{ route('purchases.show', $purchase) }}">Kembali ke invoice</a></header>
    <div class="notice warning">Form ini untuk membetulkan salah input qty atau harga, bukan untuk retur fisik barang. Koreksi hanya dapat diposting sebelum layer invoice dipakai penjualan atau dibuat retur. Transaksi asal tetap tersimpan di riwayat.</div>
    @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('purchases.corrections.store', $purchase) }}">
        @csrf
        <section class="panel" id="correction-form" data-tax-mode="{{ $purchase->tax_mode }}" data-old-total="{{ $purchase->total }}">
            <h2>Periksa qty dan harga yang benar</h2>
            <p class="help">Diskon per baris dan mode PPN tetap mengikuti invoice asal. Ubah hanya baris yang salah.</p>
            <div class="table-wrap"><table>
                <thead><tr><th>BARANG</th><th class="right">QTY SAAT INI</th><th class="right">QTY BENAR</th><th class="right">HARGA SAAT INI</th><th class="right">HARGA BENAR</th><th class="right">DISKON</th></tr></thead>
                <tbody>
                @foreach ($purchase->items as $item)
                    <tr data-discount-percent="{{ $item->discount_percent }}">
                        <td><strong>{{ $item->name }}</strong><div class="help">{{ $item->sku }}</div><input type="hidden" name="items[{{ $loop->index }}][purchase_item_id]" value="{{ $item->id }}"></td>
                        <td class="right">{{ $item->quantity }}</td>
                        <td class="right"><input class="qty correction-quantity" type="number" name="items[{{ $loop->index }}][quantity]" min="0" max="999999" value="{{ old('items.'.$loop->index.'.quantity', $item->quantity) }}" required></td>
                        <td class="right">Rp {{ number_format((float) $item->unit_cost, 2, ',', '.') }}</td>
                        <td class="right"><input class="money correction-unit-cost" type="number" name="items[{{ $loop->index }}][unit_cost]" min="0" max="999999999999.99" step="0.01" value="{{ old('items.'.$loop->index.'.unit_cost', $item->unit_cost) }}" required></td>
                        <td class="right">{{ number_format((float) $item->discount_percent, 2, ',', '.') }}%</td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
            <div class="notice warning" id="correction-preview" aria-live="polite"></div>
            <div class="field"><label for="correction_date">Tanggal koreksi</label><input id="correction_date" type="date" name="correction_date" min="{{ $purchase->posted_at->toDateString() }}" max="{{ now()->toDateString() }}" value="{{ old('correction_date', now()->toDateString()) }}" required>@error('correction_date')<small class="validation-error">{{ $message }}</small>@enderror</div>
            <div class="field"><label for="reason">Alasan koreksi (wajib untuk audit)</label><textarea id="reason" name="reason" maxlength="1000" required>{{ old('reason') }}</textarea>@error('reason')<small class="validation-error">{{ $message }}</small>@enderror</div>
            <p class="help">Qty stok akan disesuaikan. Jika nilai invoice turun melebihi utang yang belum dibayar, selisih dicatat sebagai piutang pengembalian supplier. Koreksi ini tidak mengubah HPP penjualan yang sudah tercatat.</p>
            <div class="actions"><a class="btn" href="{{ route('purchases.show', $purchase) }}">Batal</a><button class="btn btn-primary" type="submit" onclick="return confirm('Posting koreksi pembelian ini? Stok, nilai FIFO, total invoice, dan jurnal akan diperbarui.')">Posting koreksi</button></div>
        </section>
    </form>
</main>
<script>
    const correctionForm = document.getElementById('correction-form');
    const currency = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });
    const preview = document.getElementById('correction-preview');
    const recalculate = () => {
        let lineTotalCents = 0;
        correctionForm.querySelectorAll('tbody tr').forEach((row) => {
            const quantity = Number(row.querySelector('.correction-quantity').value) || 0;
            const unitCost = Number(row.querySelector('.correction-unit-cost').value) || 0;
            const discountPercent = Number(row.dataset.discountPercent) || 0;
            const grossCents = Math.round(quantity * unitCost * 100);
            lineTotalCents += grossCents - Math.round(grossCents * discountPercent / 100);
        });

        const taxMode = correctionForm.dataset.taxMode;
        const subtotalCents = taxMode === 'include' ? Math.floor((lineTotalCents * 100 + 55) / 111) : lineTotalCents;
        const taxCents = taxMode === 'exclude' ? Math.floor((subtotalCents * 11 + 50) / 100)
            : (taxMode === 'include' ? lineTotalCents - subtotalCents : 0);
        const totalCents = taxMode === 'exclude' ? subtotalCents + taxCents : lineTotalCents;
        const oldTotalCents = Math.round(Number(correctionForm.dataset.oldTotal) * 100);
        const difference = totalCents - oldTotalCents;
        const direction = difference > 0 ? 'bertambah' : (difference < 0 ? 'berkurang' : 'tidak berubah');
        preview.textContent = `Perkiraan total baru: Rp ${currency.format(totalCents / 100)}. Total saat ini: Rp ${currency.format(oldTotalCents / 100)}. Selisih: Rp ${currency.format(Math.abs(difference) / 100)} ${direction}. Nilai final dihitung ulang server saat dikirim.`;
    };
    correctionForm.addEventListener('input', (event) => {
        if (event.target.matches('.correction-quantity, .correction-unit-cost')) recalculate();
    });
    recalculate();
</script>
@include('partials.tutorial-modal')
</body>
</html>
