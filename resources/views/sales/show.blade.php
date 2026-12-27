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
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--lime:#d8f16a}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}.actions{max-width:1180px;margin:24px auto 12px;padding:0 16px;display:flex;flex-wrap:wrap;align-items:center;justify-content:flex-start;gap:10px}.btn{border:1px solid var(--line);background:#fff;color:var(--ink);min-height:40px;padding:7px 14px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;text-align:center;white-space:nowrap;flex:0 0 auto;font-size:13px;line-height:1.25;font-weight:600;text-decoration:none}.btn:hover{border-color:#9bb7aa;background:#f8fbf8}.btn:disabled{opacity:.6;cursor:wait}.btn-primary{background:var(--green);border-color:var(--green);color:#fff}.btn-primary:hover{background:#125b45;color:#fff}.actions select{border:1px solid var(--line);border-radius:8px;padding:0 10px;background:#fff;color:var(--ink);font:600 13px 'DM Sans',sans-serif}.actions [role=status]{flex:1 0 100%;padding:0 2px;min-height:18px} [hidden]{display:none!important}.receipt{max-width:760px;margin:0 auto 40px;background:#fff;border:1px solid var(--line);border-radius:7px;padding:34px 40px}.receipt-head{display:flex;justify-content:space-between;gap:20px;padding-bottom:22px;border-bottom:2px solid var(--ink)}.brand{font:700 21px 'Space Grotesk',sans-serif;letter-spacing:0}.brand small{display:block;font:500 11px 'DM Sans',sans-serif;color:var(--muted);margin-top:4px}.receipt-meta{text-align:right;font-size:12px;color:var(--muted);line-height:1.8}.receipt-meta strong{display:block;color:var(--ink);font:600 15px 'Space Grotesk',sans-serif}.customer{display:grid;grid-template-columns:1fr 1fr;gap:14px;padding:20px 0;border-bottom:1px solid var(--line)}.label{font-size:9px;text-transform:uppercase;color:var(--muted);font-weight:700;letter-spacing:0}.value{font-size:13px;font-weight:600;margin-top:4px}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:540px;margin:17px 0}th{text-align:left;color:var(--muted);font-size:9px;padding:9px 8px;border-bottom:1px solid var(--line)}td{font-size:12px;padding:11px 8px;border-bottom:1px solid #edf0ed}.right{text-align:right}.type{display:inline-block;padding:3px 5px;border-radius:3px;font-size:8px;text-transform:uppercase;background:#e8eff8;color:#42648f}.type.part{background:#e4f2e9;color:#206344}.totals{width:min(270px,100%);margin:0 0 0 auto}.total-row{display:flex;justify-content:space-between;padding:6px 0;color:var(--muted);font-size:12px}.total-row.grand{border-top:1px solid var(--line);margin-top:6px;padding-top:12px;color:var(--ink);font-weight:700;font-size:14px}.notes{border-top:1px solid var(--line);margin-top:18px;padding-top:14px;font-size:12px;color:var(--muted)}.thank{text-align:center;border-top:1px dashed var(--line);margin-top:24px;padding-top:17px;color:var(--muted);font-size:11px}@media(max-width:700px){.actions{margin:14px 0;padding:0 12px;gap:8px}.btn{white-space:normal;min-height:42px;max-width:calc(50% - 5px);flex:1 1 calc(50% - 5px)}.actions select{max-width:100%;flex:1 1 100%;min-height:42px}.actions [role=status]{flex-basis:100%}.receipt{margin:0 10px 20px;padding:23px 17px}.receipt-head{flex-direction:column}.receipt-meta{text-align:left}.customer{grid-template-columns:1fr 1fr}}@media print{body{background:#fff}.actions{display:none}.receipt{border:0;margin:0 auto;padding:10mm;max-width:none}.receipt,table{break-inside:avoid}@page{margin:12mm}}
    </style>
</head>
<body>
<div class="actions"><a class="btn" href="{{ route('sales.index') }}">Kembali ke penjualan</a><a class="btn" href="{{ route('accounting.index') }}">Keuangan / COA</a>@if ($sale->stock_status === 'PENDING')<a class="btn" href="{{ route('sales.pending-stock') }}">Stok menunggu rekonsiliasi</a>@endif @if ($returnable)<a class="btn btn-primary" href="{{ route('sales.returns.create', $sale) }}">Retur penjualan</a>@endif<button class="btn btn-primary" type="button" onclick="window.print()">Cetak nota (PDF)</button><button class="btn" id="qz-print" type="button" data-payload-url="{{ route('sales.print-data', $sale) }}" data-certificate-url="{{ route('qz.certificate') }}" data-signature-url="{{ route('qz.signature') }}" data-preference-url="{{ route('qz.printer-preference.update') }}" data-default-printer="{{ $defaultPrinterName ?? '' }}" data-signed="{{ $qzSignedPrintingAvailable ? '1' : '0' }}">Cetak Dot Matrix (QZ)</button><select id="qz-printer-select" aria-label="Pilih printer default" hidden style="height:38px;max-width:210px"><option value="">Pilih printer...</option></select><button class="btn" id="qz-save-printer" type="button" hidden>Simpan printer</button><button class="btn" id="qz-change-printer" type="button">Pilih/ganti printer</button><a class="btn" href="{{ asset('receipt-preview.html') }}" target="_blank" rel="noopener">Simulasi 16 item</a><span id="qz-print-status" role="status" aria-live="polite" style="align-self:center;font-size:12px;color:var(--muted)"></span></div>
@if ($sale->stock_status === 'PENDING')<div class="actions" style="justify-content:flex-start;color:#8f4e29;font-size:13px">Invoice sah; stok dan HPP FIFO belum diposting. Nota pelanggan tetap dapat dicetak.</div>@endif
<main class="receipt">
    <header class="receipt-head"><div class="brand">@include('partials.workshop-logo', ['width' => '150px'])<small>WORKSHOP CONTROL · BENGKEL KENDARAAN</small></div><div class="receipt-meta"><strong>{{ $sale->number }}</strong>{{ $sale->created_at->format('d/m/Y H:i') }}<br>Kasir: {{ $sale->user?->name ?? 'Pengguna dihapus' }}</div></header>
    <section class="customer"><div><div class="label">Pelanggan</div><div class="value">{{ $sale->customer_name ?: 'Pelanggan umum' }}</div><div class="value" style="font-weight:400;color:var(--muted)">{{ $sale->customer_phone ?: '—' }}</div></div><div><div class="label">Kendaraan</div><div class="value">{{ $sale->vehicle_model ?: '—' }}</div><div class="value" style="font-weight:400;color:var(--muted)">{{ $sale->vehicle_plate ?: '—' }}</div></div></section>
    <div class="table-wrap"><table><thead><tr><th>ITEM</th><th>JENIS</th><th class="right">QTY</th><th class="right">HARGA</th><th class="right">DISKON</th><th class="right">SUBTOTAL</th></tr></thead><tbody>@foreach ($sale->items as $item)<tr><td><strong>{{ $item->name }}</strong><div style="font-size:9px;color:var(--muted);margin-top:3px">{{ $item->code }}</div></td><td><span class="type {{ $item->item_type }}">{{ $item->parent_sale_item_id ? 'Pemasangan' : ($item->item_type === 'part' ? 'Spare part' : 'Jasa') }}</span></td><td class="right">{{ $item->quantity }}</td><td class="right">Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}</td><td class="right">{{ number_format((float) $item->discount_percent, 2, ',', '.') }}%<br>Rp {{ number_format((float) $item->discount_amount, 0, ',', '.') }}</td><td class="right">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td></tr>@endforeach</tbody></table></div>
    <section class="totals"><div class="total-row"><span>Subtotal</span><span>Rp {{ number_format((float) $sale->total + (float) $discountTotal, 0, ',', '.') }}</span></div><div class="total-row"><span>Diskon item</span><span>− Rp {{ number_format((float) $discountTotal, 0, ',', '.') }}</span></div><div class="total-row grand"><span>Total</span><strong>Rp {{ number_format((float) $sale->total, 0, ',', '.') }}</strong></div><div class="total-row"><span>Dibayar · {{ strtoupper($sale->payment_method) }}</span><span>Rp {{ number_format((float) $sale->paid, 0, ',', '.') }}</span></div>@if ($sale->payment_method === 'credit')<div class="total-row"><span>Sisa piutang</span><span>Rp {{ number_format((float) $sale->remaining, 0, ',', '.') }}</span></div>@elseif ($sale->change > 0)<div class="total-row"><span>Kembalian</span><span>Rp {{ number_format((float) $sale->change, 0, ',', '.') }}</span></div>@endif</section>
    @if ($sale->returns->isNotEmpty())<section class="notes"><strong>Riwayat retur</strong>@foreach ($sale->returns as $return)<div>{{ $return->number }} · {{ $return->return_date->format('d/m/Y') }} · Rp {{ number_format((float) $return->total, 0, ',', '.') }} · {{ $return->settlement_method === 'cash' ? 'Refund kas' : 'Pengurang piutang' }}</div>@endforeach</section>@endif
    @if ($sale->notes)<div class="notes"><strong>Catatan</strong><br>{{ $sale->notes }}</div>@endif
    <div class="thank">Terima kasih telah mempercayakan perawatan kendaraan Anda kepada FinLedger Workshop.</div>
</main>
<script src="{{ asset('js/qz-tray.js') }}"></script>
<script src="{{ asset('js/receipt-layout.js') }}"></script>
<script>
(() => {
    const button = document.getElementById('qz-print');
    const status = document.getElementById('qz-print-status');
    const printerSelect = document.getElementById('qz-printer-select');
    const savePrinterButton = document.getElementById('qz-save-printer');
    const changePrinterButton = document.getElementById('qz-change-printer');
    let availablePrinters = [];
    let signingAlgorithm = 'SHA512';
    const say = (message) => { status.textContent = message; };

    if (!button) return;
    say(button.dataset.defaultPrinter
        ? 'Printer default user ini: ' + button.dataset.defaultPrinter
        : 'Printer default belum disetel. Pilih printer sebelum cetak pertama.');

    function setupSigning() {
        if (button.dataset.signed !== '1') return;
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

    async function getAvailablePrinters() {
        if (!window.qz || !window.ReceiptLayout) throw new Error('QZ Tray atau modul layout belum termuat. Periksa koneksi internet.');
        setupSigning();
        if (!qz.websocket.isActive()) await qz.websocket.connect();
        const qzVersion = await qz.api.getVersion();
        signingAlgorithm = /^2\.0(?:\.|$)/.test(qzVersion) ? 'SHA1' : 'SHA512';
        if (button.dataset.signed === '1') qz.security.setSignatureAlgorithm(signingAlgorithm);
        availablePrinters = await qz.printers.find();
        if (!availablePrinters.length) throw new Error('Printer tidak ditemukan. Pastikan printer sudah terpasang dan aktif.');
        printerSelect.replaceChildren(new Option('Pilih printer...', ''));
        availablePrinters.forEach((name) => printerSelect.add(new Option(name, name)));
        return availablePrinters;
    }

    function showPrinterPicker(message) {
        printerSelect.hidden = false;
        savePrinterButton.hidden = false;
        changePrinterButton.hidden = true;
        say(message);
    }

    function userFacingError(error) {
        const detail = error?.message || '';
        if (/Unable to establish connection with QZ|QZ Tray/i.test(detail)) {
            return 'QZ Tray belum terdeteksi. Instal dan jalankan QZ Tray, lalu muat ulang halaman ini.';
        }
        return detail || 'Terjadi kesalahan saat menghubungkan printer.';
    }

    changePrinterButton.addEventListener('click', async () => {
        changePrinterButton.disabled = true;
        try {
            await getAvailablePrinters();
            printerSelect.value = button.dataset.defaultPrinter || '';
            showPrinterPicker('Pilih printer lalu klik “Simpan printer”. Pilihan ini disimpan untuk user yang sedang login.');
        } catch (error) {
            const message = userFacingError(error);
            say(message);
            window.alert(message);
        } finally {
            changePrinterButton.disabled = false;
        }
    });

    savePrinterButton.addEventListener('click', async () => {
        const printerName = printerSelect.value;
        if (!printerName || !availablePrinters.includes(printerName)) {
            say('Pilih printer yang terdeteksi terlebih dahulu.');
            return;
        }
        savePrinterButton.disabled = true;
        try {
            const response = await fetch(button.dataset.preferenceUrl, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({ printer_name: printerName })
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Pilihan printer gagal disimpan.');
            button.dataset.defaultPrinter = result.printer_name;
            printerSelect.hidden = true;
            savePrinterButton.hidden = true;
            changePrinterButton.hidden = false;
            say('Printer default tersimpan: ' + result.printer_name);
        } catch (error) {
            say(error.message || 'Pilihan printer gagal disimpan.');
            window.alert(error.message || 'Pilihan printer gagal disimpan.');
        } finally {
            savePrinterButton.disabled = false;
        }
    });

    button.addEventListener('click', async () => {
        button.disabled = true;
        try {
            if (!window.qz || !window.ReceiptLayout) throw new Error('QZ Tray atau modul layout belum termuat. Periksa koneksi internet.');
            const response = await fetch(button.dataset.payloadUrl, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('Data nota gagal dimuat (' + response.status + ').');
            const sale = await response.json();
            const pages = ReceiptLayout.buildPages(sale);
            const printData = ReceiptLayout.toEscp(pages);
            say('Menghubungkan ke QZ Tray...');
            const printers = await getAvailablePrinters();
            const savedPrinter = button.dataset.defaultPrinter;
            if (!savedPrinter || !printers.includes(savedPrinter)) {
                printerSelect.value = '';
                showPrinterPicker(savedPrinter
                    ? 'Printer tersimpan tidak ditemukan. Pilih printer baru lalu simpan sebagai default.'
                    : 'Belum ada printer tersimpan. Pilih printer lalu simpan sebelum mencetak.');
                return;
            }

            say('Mengirim ' + pages.length + ' halaman ke ' + savedPrinter + '...');
            const config = qz.configs.create(savedPrinter, { encoding: 'CP437', jobName: 'Nota ' + sale.number });
            await qz.print(config, [{ type: 'raw', format: 'command', flavor: 'plain', data: printData, options: { language: 'ESCP' } }]);
            say('Berhasil dikirim ke antrean ' + savedPrinter + '.');
        } catch (error) {
            console.error(error);
            const message = userFacingError(error);
            say(message);
            window.alert(message);
        } finally {
            button.disabled = false;
        }
    });
})();
</script>
</body>
</html>
