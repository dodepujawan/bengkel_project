<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nota {{ $sale->number }} | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--lime:#d8f16a}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}.actions{max-width:760px;margin:28px auto 12px;display:flex;justify-content:space-between;gap:8px}.btn{border:1px solid var(--line);background:#fff;color:var(--ink);height:38px;padding:0 13px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;font-size:13px;font-weight:600}.btn-primary{background:var(--green);border-color:var(--green);color:#fff}.receipt{max-width:760px;margin:0 auto 40px;background:#fff;border:1px solid var(--line);border-radius:7px;padding:34px 40px}.receipt-head{display:flex;justify-content:space-between;gap:20px;padding-bottom:22px;border-bottom:2px solid var(--ink)}.brand{font:700 21px 'Space Grotesk',sans-serif;letter-spacing:0}.brand small{display:block;font:500 11px 'DM Sans',sans-serif;color:var(--muted);margin-top:4px}.receipt-meta{text-align:right;font-size:12px;color:var(--muted);line-height:1.8}.receipt-meta strong{display:block;color:var(--ink);font:600 15px 'Space Grotesk',sans-serif}.customer{display:grid;grid-template-columns:1fr 1fr;gap:14px;padding:20px 0;border-bottom:1px solid var(--line)}.label{font-size:9px;text-transform:uppercase;color:var(--muted);font-weight:700;letter-spacing:0}.value{font-size:13px;font-weight:600;margin-top:4px}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:540px;margin:17px 0}th{text-align:left;color:var(--muted);font-size:9px;padding:9px 8px;border-bottom:1px solid var(--line)}td{font-size:12px;padding:11px 8px;border-bottom:1px solid #edf0ed}.right{text-align:right}.type{display:inline-block;padding:3px 5px;border-radius:3px;font-size:8px;text-transform:uppercase;background:#e8eff8;color:#42648f}.type.part{background:#e4f2e9;color:#206344}.totals{width:min(270px,100%);margin:0 0 0 auto}.total-row{display:flex;justify-content:space-between;padding:6px 0;color:var(--muted);font-size:12px}.total-row.grand{border-top:1px solid var(--line);margin-top:6px;padding-top:12px;color:var(--ink);font-weight:700;font-size:14px}.notes{border-top:1px solid var(--line);margin-top:18px;padding-top:14px;font-size:12px;color:var(--muted)}.thank{text-align:center;border-top:1px dashed var(--line);margin-top:24px;padding-top:17px;color:var(--muted);font-size:11px}@media(max-width:600px){.receipt{margin:0 10px 20px;padding:23px 17px}.actions{margin:14px 10px}.receipt-head{flex-direction:column}.receipt-meta{text-align:left}.customer{grid-template-columns:1fr 1fr}}@media print{body{background:#fff}.actions{display:none}.receipt{border:0;margin:0 auto;padding:10mm;max-width:none}.receipt,table{break-inside:avoid}@page{margin:12mm}}
    </style>
</head>
<body>
<div class="actions"><a class="btn" href="{{ route('sales.index') }}">Kembali ke penjualan</a><a class="btn" href="{{ route('accounting.index') }}">Keuangan / COA</a>@if ($sale->stock_status === 'PENDING')<a class="btn" href="{{ route('sales.pending-stock') }}">Stok menunggu rekonsiliasi</a>@endif @if ($returnable)<a class="btn btn-primary" href="{{ route('sales.returns.create', $sale) }}">Retur penjualan</a>@endif<button class="btn btn-primary" type="button" onclick="window.print()">Cetak nota (PDF)</button><button class="btn" id="qz-print" type="button" data-payload-url="{{ route('sales.print-data', $sale) }}" data-certificate-url="{{ route('qz.certificate') }}" data-signature-url="{{ route('qz.signature') }}" data-signed="{{ $qzSignedPrintingAvailable ? '1' : '0' }}">Cetak Dot Matrix (QZ)</button><a class="btn" href="{{ asset('receipt-preview.html') }}" target="_blank" rel="noopener">Simulasi 16 item</a><span id="qz-print-status" role="status" aria-live="polite" style="align-self:center;font-size:12px;color:var(--muted)"></span></div>
@if ($sale->stock_status === 'PENDING')<div class="actions" style="justify-content:flex-start;color:#8f4e29;font-size:13px">Invoice sah; stok dan HPP FIFO belum diposting. Nota pelanggan tetap dapat dicetak.</div>@endif
<main class="receipt">
    <header class="receipt-head"><div class="brand">@include('partials.workshop-logo', ['width' => '150px'])<small>WORKSHOP CONTROL · BENGKEL KENDARAAN</small></div><div class="receipt-meta"><strong>{{ $sale->number }}</strong>{{ $sale->created_at->format('d/m/Y H:i') }}<br>Kasir: {{ $sale->user?->name ?? 'Pengguna dihapus' }}</div></header>
    <section class="customer"><div><div class="label">Pelanggan</div><div class="value">{{ $sale->customer_name ?: 'Pelanggan umum' }}</div><div class="value" style="font-weight:400;color:var(--muted)">{{ $sale->customer_phone ?: '—' }}</div></div><div><div class="label">Kendaraan</div><div class="value">{{ $sale->vehicle_model ?: '—' }}</div><div class="value" style="font-weight:400;color:var(--muted)">{{ $sale->vehicle_plate ?: '—' }}</div></div></section>
    <div class="table-wrap"><table><thead><tr><th>ITEM</th><th>JENIS</th><th class="right">QTY</th><th class="right">HARGA</th><th class="right">DISKON</th><th class="right">SUBTOTAL</th></tr></thead><tbody>@foreach ($sale->items as $item)<tr><td><strong>{{ $item->name }}</strong><div style="font-size:9px;color:var(--muted);margin-top:3px">{{ $item->code }}</div></td><td><span class="type {{ $item->item_type }}">{{ $item->item_type === 'part' ? 'Spare part' : 'Jasa' }}</span></td><td class="right">{{ $item->quantity }}</td><td class="right">Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}</td><td class="right">{{ number_format((float) $item->discount_percent, 2, ',', '.') }}%<br>Rp {{ number_format((float) $item->discount_amount, 0, ',', '.') }}</td><td class="right">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td></tr>@endforeach</tbody></table></div>
    <section class="totals"><div class="total-row"><span>Subtotal</span><span>Rp {{ number_format((float) $sale->total + (float) $discountTotal, 0, ',', '.') }}</span></div><div class="total-row"><span>Diskon item</span><span>− Rp {{ number_format((float) $discountTotal, 0, ',', '.') }}</span></div><div class="total-row grand"><span>Total</span><strong>Rp {{ number_format((float) $sale->total, 0, ',', '.') }}</strong></div><div class="total-row"><span>Dibayar · {{ strtoupper($sale->payment_method) }}</span><span>Rp {{ number_format((float) $sale->paid, 0, ',', '.') }}</span></div>@if ($sale->payment_method === 'credit')<div class="total-row"><span>Sisa piutang</span><span>Rp {{ number_format((float) $sale->remaining, 0, ',', '.') }}</span></div>@elseif ($sale->change > 0)<div class="total-row"><span>Kembalian</span><span>Rp {{ number_format((float) $sale->change, 0, ',', '.') }}</span></div>@endif</section>
    @if ($sale->returns->isNotEmpty())<section class="notes"><strong>Riwayat retur</strong>@foreach ($sale->returns as $return)<div>{{ $return->number }} · {{ $return->return_date->format('d/m/Y') }} · Rp {{ number_format((float) $return->total, 0, ',', '.') }} · {{ $return->settlement_method === 'cash' ? 'Refund kas' : 'Pengurang piutang' }}</div>@endforeach</section>@endif
    @if ($sale->notes)<div class="notes"><strong>Catatan</strong><br>{{ $sale->notes }}</div>@endif
    <div class="thank">Terima kasih telah mempercayakan perawatan kendaraan Anda kepada FinLedger Workshop.</div>
</main>
<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.5/qz-tray.js"></script>
<script src="{{ asset('js/receipt-layout.js') }}"></script>
<script>
(() => {
    const button = document.getElementById('qz-print');
    const status = document.getElementById('qz-print-status');
    let signingAlgorithm = 'SHA512';
    const say = (message) => { status.textContent = message; };

    if (!button) return;
    button.addEventListener('click', async () => {
        button.disabled = true;
        try {
            if (!window.qz || !window.ReceiptLayout) throw new Error('QZ Tray atau modul layout belum termuat. Periksa koneksi internet.');
            const response = await fetch(button.dataset.payloadUrl, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('Data nota gagal dimuat (' + response.status + ').');
            const sale = await response.json();
            const pages = ReceiptLayout.buildPages(sale);
            const printData = ReceiptLayout.toEscp(pages);

            if (button.dataset.signed === '1') {
                qz.security.setCertificatePromise((resolve, reject) => {
                    fetch(button.dataset.certificateUrl, { cache: 'no-store' }).then((res) => res.ok ? res.text() : Promise.reject(new Error('Sertifikat QZ tidak dapat diambil.'))).then(resolve).catch(reject);
                });
                qz.security.setSignaturePromise((toSign) => (resolve, reject) => {
                    fetch(button.dataset.signatureUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
                        body: JSON.stringify({ request: toSign, algorithm: signingAlgorithm })
                    }).then((res) => res.ok ? res.text() : Promise.reject(new Error('Penandatanganan QZ gagal.'))).then(resolve).catch(reject);
                });
            }

            say('Menghubungkan ke QZ Tray...');
            if (!qz.websocket.isActive()) await qz.websocket.connect();
            const qzVersion = await qz.api.getVersion();
            signingAlgorithm = /^2\.0(?:\.|$)/.test(qzVersion) ? 'SHA1' : 'SHA512';
            if (button.dataset.signed === '1') qz.security.setSignatureAlgorithm(signingAlgorithm);
            const printers = await qz.printers.find();
            if (!printers.length) throw new Error('Printer tidak ditemukan. Pastikan LQ-310 sudah terpasang dan aktif.');
            const selected = window.prompt('Pilih printer dengan mengetik nomor:\n' + printers.map((name, index) => (index + 1) + '. ' + name).join('\n'), '1');
            if (selected === null) { say('Cetak dibatalkan.'); return; }
            const printerIndex = Number(selected) - 1;
            if (!Number.isInteger(printerIndex) || !printers[printerIndex]) throw new Error('Nomor printer tidak valid.');

            say('Mengirim ' + pages.length + ' halaman ke ' + printers[printerIndex] + '...');
            const config = qz.configs.create(printers[printerIndex], { encoding: 'CP437', jobName: 'Nota ' + sale.number });
            await qz.print(config, [{ type: 'raw', format: 'command', flavor: 'plain', data: printData, options: { language: 'ESCP' } }]);
            say('Berhasil dikirim ke antrean printer.');
        } catch (error) {
            console.error(error);
            say(error.message || 'Cetak gagal.');
            window.alert(error.message || 'Cetak gagal.');
        } finally {
            button.disabled = false;
        }
    });
})();
</script>
</body>
</html>
