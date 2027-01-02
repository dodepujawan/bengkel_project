<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembelian {{ $purchase->number }} | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--red:#b8453d}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}button,input,select,textarea{font:inherit}button{cursor:pointer}.actions{max-width:900px;margin:26px auto 12px;display:flex;justify-content:space-between;gap:8px}.btn{border:1px solid var(--line);background:#fff;color:var(--ink);height:38px;padding:0 13px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;font-size:13px;font-weight:600}.btn-primary{background:var(--green);border-color:var(--green);color:#fff}.invoice{max-width:900px;margin:0 auto 36px;background:#fff;border:1px solid var(--line);border-radius:8px;padding:32px 38px}.invoice-head{display:flex;justify-content:space-between;gap:20px;padding-bottom:20px;border-bottom:2px solid var(--ink)}.brand{font:700 21px 'Space Grotesk',sans-serif}.brand small{display:block;font:500 11px 'DM Sans',sans-serif;color:var(--muted);margin-top:4px}.meta{text-align:right;font-size:12px;color:var(--muted);line-height:1.8}.meta strong{display:block;color:var(--ink);font:600 16px 'Space Grotesk',sans-serif}.supplier{display:grid;grid-template-columns:1fr 1fr;gap:15px;padding:19px 0;border-bottom:1px solid var(--line)}.label{font-size:9px;text-transform:uppercase;color:var(--muted);font-weight:700}.value{font-size:13px;font-weight:600;margin-top:5px}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:540px;margin:16px 0}th{text-align:left;color:var(--muted);font-size:9px;padding:9px 8px;border-bottom:1px solid var(--line)}td{font-size:12px;padding:10px 8px;border-bottom:1px solid #edf0ed}.right{text-align:right}.totals{width:min(330px,100%);margin:0 0 0 auto}.total-row{display:flex;justify-content:space-between;padding:6px 0;color:var(--muted);font-size:12px}.total-row.grand{border-top:1px solid var(--line);margin-top:6px;padding-top:12px;color:var(--ink);font-weight:700;font-size:14px}.payments{margin-top:22px;border-top:1px solid var(--line);padding-top:17px}.payments h2{font:600 16px 'Space Grotesk',sans-serif;margin:0 0 12px}.payment-form{background:#f7f9f6;border:1px solid var(--line);border-radius:6px;padding:14px;margin-top:14px}.form-grid{display:grid;grid-template-columns:1fr 1fr 1fr auto;align-items:end;gap:9px}.field{display:flex;flex-direction:column;gap:5px}.field label{font-size:11px;font-weight:700}.field input,.field select{height:36px;border:1px solid var(--line);border-radius:5px;padding:6px 8px;background:#fff;font-size:12px}.notice{padding:10px 12px;border-radius:5px;margin:0 0 12px;font-size:12px}.notice.success{background:var(--green-soft);color:#205d43}.notice.error{background:#fff0e5;color:#8f4e29}
.notice.warning{background:#fff6dd;color:#8a5a00}.notes{border-top:1px solid var(--line);margin-top:18px;padding-top:14px;font-size:12px;color:var(--muted)}@media(max-width:600px){.invoice{margin:0 10px 20px;padding:22px 16px}.actions{margin:14px 10px}.invoice-head{flex-direction:column}.meta{text-align:left}.form-grid{grid-template-columns:1fr 1fr}.form-grid .field:last-of-type{grid-column:1/-1}.supplier{grid-template-columns:1fr 1fr}}@media print{body{background:#fff}.actions,.payment-form,.notice{display:none}.invoice{border:0;margin:0 auto;padding:10mm;max-width:none}@page{margin:12mm}}
    </style>
</head>
<body>
<div class="actions"><a class="btn" href="{{ route('purchases.index') }}">Kembali ke pembelian</a><a class="btn" href="{{ route('accounting.index') }}">Keuangan / COA</a>@if ($returnable)<a class="btn btn-primary" href="{{ route('purchases.returns.create', $purchase) }}">Retur pembelian</a>@endif @if (! $correctionUnavailableReason)<a class="btn btn-primary" href="{{ route('purchases.corrections.create', $purchase) }}">Koreksi pembelian</a>@endif<button class="btn" type="button" onclick="window.print()">Cetak invoice</button></div>
<main class="invoice">
    @if (session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
    @if (session('warning'))<div class="notice warning" role="alert">{{ session('warning') }}</div>@endif
    @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
    @if ($correctionUnavailableReason)<div class="notice warning">Koreksi invoice tidak tersedia: {{ $correctionUnavailableReason }}</div>@endif
    @if ($supplierRefundDue > 0)<div class="notice warning" role="status">Piutang pengembalian supplier akibat koreksi: Rp {{ number_format($supplierRefundDue, 0, ',', '.') }}. Pastikan pengembalian dana dari supplier dipantau.</div>@endif
    <header class="invoice-head"><div class="brand">@include('partials.workshop-logo', ['width' => '150px'])<small>BUKTI PEMBELIAN BARANG</small></div><div class="meta"><strong>{{ $purchase->number }}</strong>{{ $purchase->posted_at->format('d/m/Y H:i') }}<br>Petugas: {{ $purchase->user?->name ?? 'Pengguna dihapus' }}</div></header>
    <section class="supplier">
        <div><div class="label">Supplier</div><div class="value">{{ $purchase->supplier?->name ?? 'Supplier dihapus' }}</div><div class="value" style="font-weight:400;color:var(--muted)">{{ $purchase->supplier?->phone ?: '—' }}</div></div>
        <div><div class="label">Faktur supplier</div><div class="value">{{ $purchase->supplier_invoice_number ?: '—' }}</div><div class="value" style="font-weight:400;color:var(--muted)">Metode: {{ strtoupper($purchase->payment_method) }}</div></div>
    </section>
    <div class="table-wrap"><table><thead><tr><th>SKU / BARANG</th><th class="right">QTY</th><th class="right">HARGA BELI</th><th class="right">DISKON</th><th class="right">SUBTOTAL</th></tr></thead><tbody>
        @foreach ($purchase->items as $item)<tr><td><strong>{{ $item->name }}</strong><div style="font-size:9px;color:var(--muted);margin-top:3px">{{ $item->sku }}</div></td><td class="right">{{ $item->quantity }}</td><td class="right">Rp {{ number_format((float) $item->unit_cost, 0, ',', '.') }}</td><td class="right">{{ number_format((float) $item->discount_percent, 2, ',', '.') }}%<br>Rp {{ number_format((float) $item->discount_amount, 0, ',', '.') }}</td><td class="right">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td></tr>@endforeach
    </tbody></table></div>
    <section class="totals">
        <div class="total-row"><span>Harga barang sebelum diskon</span><strong>Rp {{ number_format((float) $priceTotal, 0, ',', '.') }}</strong></div>
        <div class="total-row"><span>Diskon item</span><span>− Rp {{ number_format((float) $discountTotal, 0, ',', '.') }}</span></div>
        <div class="total-row"><span>Subtotal setelah diskon</span><strong>Rp {{ number_format((float) $itemsSubtotal, 0, ',', '.') }}</strong></div>
        <div class="total-row"><span>DPP</span><strong>Rp {{ number_format((float) $purchase->subtotal, 0, ',', '.') }}</strong></div>
        <div class="total-row"><span>{{ $purchase->tax_mode === 'non_ppn' ? 'PPN (Non PPN)' : 'PPN ('.number_format((float) $purchase->tax_rate, 0).'%)' }}</span><strong>Rp {{ number_format((float) $purchase->tax_amount, 0, ',', '.') }}</strong></div>
        <div class="total-row grand"><span>Total pembelian</span><strong>Rp {{ number_format((float) $purchase->total, 0, ',', '.') }}</strong></div>
        <div class="total-row"><span>Total dibayar</span><span>Rp {{ number_format((float) $purchase->paid, 0, ',', '.') }}</span></div>
        @if ($purchase->change > 0)<div class="total-row"><span>Kembalian</span><span>Rp {{ number_format((float) $purchase->change, 0, ',', '.') }}</span></div>@endif
        <div class="total-row"><strong>Sisa utang supplier</strong><strong>Rp {{ number_format((float) $purchase->remaining, 0, ',', '.') }}</strong></div>
    </section>
    @if ($purchase->returns->isNotEmpty())<section class="payments"><h2>Riwayat retur</h2><div class="table-wrap"><table><thead><tr><th>NOMOR RETUR</th><th>TANGGAL</th><th>PENYELESAIAN</th><th class="right">TOTAL</th></tr></thead><tbody>@foreach ($purchase->returns as $return)<tr><td>{{ $return->number }}</td><td>{{ $return->return_date->format('d/m/Y') }}</td><td>{{ $return->settlement_method === 'supplier_credit' ? 'Pengurang utang' : 'Piutang pengembalian supplier' }}</td><td class="right">Rp {{ number_format((float) $return->total, 0, ',', '.') }}</td></tr>@endforeach</tbody></table></div></section>@endif
    @if ($purchase->corrections->isNotEmpty())<section class="payments"><h2>Riwayat koreksi pembelian</h2><div class="table-wrap"><table><thead><tr><th>NOMOR</th><th>TANGGAL</th><th>ALASAN</th><th class="right">TOTAL SEBELUM</th><th class="right">TOTAL SESUDAH</th></tr></thead><tbody>@foreach ($purchase->corrections as $correction)<tr><td>{{ $correction->number }}</td><td>{{ $correction->correction_date->format('d/m/Y') }}</td><td>{{ $correction->reason }}</td><td class="right">Rp {{ number_format((float) $correction->total_before, 0, ',', '.') }}</td><td class="right">Rp {{ number_format((float) $correction->total_after, 0, ',', '.') }}</td></tr>@endforeach</tbody></table></div></section>@endif
    <section class="payments"><h2>Riwayat pembayaran</h2>
        <div class="table-wrap"><table><thead><tr><th>TANGGAL</th><th>METODE</th><th>CATATAN</th><th class="right">JUMLAH</th></tr></thead><tbody>
            @forelse ($purchase->payments as $payment)<tr><td>{{ $payment->paid_at->format('d/m/Y H:i') }}</td><td>{{ strtoupper($payment->method) }}</td><td>{{ $payment->notes ?: '—' }}</td><td class="right">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td></tr>
            @empty<tr><td colspan="4">Belum ada pembayaran.</td></tr>@endforelse
        </tbody></table></div>
        @if ((float) $purchase->remaining > 0)
            <a class="btn btn-primary" href="{{ route('debts.create', $purchase->supplier_id ? ['supplier_id' => $purchase->supplier_id] : []) }}">Buat bukti pembayaran hutang</a>
        @else
            <div class="notice success">Pembelian ini sudah lunas.</div>
        @endif
    </section>
    @if ($purchase->notes)<div class="notes"><strong>Catatan pembelian</strong><br>{{ $purchase->notes }}</div>@endif
</main>
@include('partials.tutorial-modal')
</body>
</html>
