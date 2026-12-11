<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hutang supplier | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--red:#b8453d}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}button,input,select{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}.sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5;overflow:auto}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}.brand-mark{width:37px;height:37px;background:var(--lime);color:var(--ink);display:grid;place-items:center;border-radius:10px}.brand strong{display:block;font:700 17px 'Space Grotesk',sans-serif}.brand small{display:block;color:#a6b3ac;font-size:11px;margin-top:3px}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-submenu{padding-left:7px}.nav-link{height:38px;padding:0 11px;display:flex;align-items:center;color:#b8c5bd;border-radius:7px;margin-bottom:2px;font-size:14px}.nav-link.active,.nav-link:hover{background:#2c4239;color:#fff}.nav-submenu form{margin:0}.nav-submenu form button{width:100%;border:0;background:transparent;text-align:left}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px}.side-bottom strong{display:block;color:#ecf0ea;font-size:13px}.workspace{margin-left:238px;padding:0 38px 44px;max-width:1800px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:13px}.user{display:flex;align-items:center;gap:10px;font-size:13px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700}.page-head{display:flex;align-items:end;justify-content:space-between;padding:27px 0 20px}.eyebrow{font-size:11px;color:var(--green);font-weight:700;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:13px}.panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:16px}.panel-head{padding:16px 18px;border-bottom:1px solid var(--line);font:600 16px 'Space Grotesk',sans-serif;display:flex;justify-content:space-between;align-items:center;gap:10px}.panel-head small{font:400 12px 'DM Sans',sans-serif;color:var(--muted)}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:900px}th{text-align:left;color:#87928d;font-weight:600;font-size:11px;padding:11px 13px;background:#fbfcfa;border-bottom:1px solid var(--line);white-space:nowrap}td{padding:11px 13px;border-bottom:1px solid #edf0ed;font-size:12px;vertical-align:middle}.code{font-weight:700;color:var(--green)}.sub{font-size:11px;color:var(--muted);margin-top:3px}.price{font-weight:700;white-space:nowrap}.btn{border:1px solid var(--line);background:#fff;color:var(--ink);height:34px;padding:0 10px;border-radius:5px;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;white-space:nowrap}.btn-primary{background:var(--green);border-color:var(--green);color:#fff}.status{display:inline-block;padding:4px 7px;border-radius:4px;background:var(--green-soft);color:#205d43;font-size:9px;font-weight:700;text-transform:uppercase}.status.open{background:#fff0d6;color:#966218}.notice{padding:11px 14px;border-radius:6px;margin:0 0 15px;font-size:13px}.notice.success{background:var(--green-soft);color:#205d43}.notice.error{background:#fff0e5;color:#8f4e29}.empty{text-align:center;padding:30px;color:var(--muted)}.pagination{padding:12px 16px;border-top:1px solid var(--line);display:flex;justify-content:space-between;color:var(--muted);font-size:12px}.pagination nav{display:flex;gap:4px}.pagination a,.pagination span{padding:6px 9px;border:1px solid var(--line);border-radius:4px}.payment-dialog{width:min(460px,calc(100% - 28px));border:1px solid var(--line);border-radius:10px;padding:0;color:var(--ink);box-shadow:0 24px 70px #17252244}.payment-dialog::backdrop{background:#10211dcc}.payment-dialog form{padding:22px}.payment-dialog h2{margin:0 0 5px;font:600 20px 'Space Grotesk',sans-serif}.payment-dialog p{margin:0 0 18px;color:var(--muted);font-size:13px}.payment-dialog label{display:block;margin:12px 0 5px;font-size:12px;font-weight:700}.payment-dialog input,.payment-dialog select,.payment-dialog textarea{width:100%;border:1px solid var(--line);border-radius:5px;padding:9px;font:inherit}.payment-dialog textarea{min-height:72px;resize:vertical}.dialog-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:18px}@media(max-width:1000px){.workspace{margin-left:210px;padding:0 22px 34px}.sidebar{width:210px}}@media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.topbar{height:58px}.page-head{padding:22px 0 16px;align-items:flex-start;flex-direction:column;gap:10px}.page-head h1{font-size:24px}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="workspace">
    <header class="topbar"><span class="crumb">Bengkel / Transaksi / Hutang</span><div class="user"><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div></header>
    <section class="page-head"><div><div class="eyebrow">Pembayaran supplier</div><h1>Hutang</h1><p>Daftar supplier dengan tagihan pembelian yang belum lunas.</p></div><button class="btn btn-primary" type="button" data-open-supplier-payment>Pembayaran hutang baru</button></section>
    @if (session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
    <section class="panel"><div class="panel-head"><span>Daftar supplier dengan hutang</span><small>{{ $suppliers->count() }} supplier</small></div><div class="table-wrap"><table><thead><tr><th>SUPPLIER</th><th>JUMLAH TAGIHAN</th><th>SISA HUTANG</th><th>AKSI</th></tr></thead><tbody>
        @forelse ($suppliers as $supplier)<tr><td><strong>{{ $supplier->name }}</strong></td><td>{{ $supplier->debt_count }} tagihan</td><td class="price">Rp {{ number_format((float) $supplier->debt_total, 0, ',', '.') }}</td><td><button class="btn btn-primary" type="button" data-open-supplier-payment data-supplier-id="{{ $supplier->id }}">Pembayaran</button></td></tr>
        @empty<tr><td colspan="4"><div class="empty">Belum ada supplier dengan hutang yang belum lunas.</div></td></tr>@endforelse
    </tbody></table></div></section>
    @if ($selectedSupplierId)
        <section class="panel"><div class="panel-head"><span>Tagihan belum lunas · {{ $selectedSupplier?->name ?? 'Supplier' }}</span><small>{{ $selectedDebtCount }} tagihan · Sisa Rp {{ number_format((float) $selectedDebtTotal, 0, ',', '.') }}</small></div><div class="table-wrap"><table><thead><tr><th>NOMOR PEMBELIAN</th><th>FAKTUR</th><th>TANGGAL</th><th>TOTAL</th><th>DIBAYAR</th><th>SISA</th><th>AKSI</th></tr></thead><tbody>
            @forelse ($debts as $debt)<tr><td><a class="code" href="{{ route('purchases.show', $debt) }}">{{ $debt->number }}</a></td><td>{{ $debt->supplier_invoice_number ?: '—' }}</td><td>{{ $debt->posted_at?->format('d/m/Y') }}</td><td class="price">Rp {{ number_format((float) $debt->total, 0, ',', '.') }}</td><td>Rp {{ number_format((float) $debt->paid, 0, ',', '.') }}</td><td class="price">Rp {{ number_format((float) $debt->remaining, 0, ',', '.') }}</td><td><button class="btn btn-primary" type="button" data-payment-url="{{ route('debts.payments.store', $debt) }}" data-payment-max="{{ $debt->remaining }}" data-payment-title="{{ $debt->number }}">Bayar</button></td></tr>
            @empty<tr><td colspan="7"><div class="empty">Supplier ini tidak memiliki tagihan yang belum lunas.</div></td></tr>@endforelse
        </tbody></table></div>@if ($debts->hasPages())<div class="pagination"><span>Menampilkan {{ $debts->firstItem() }}–{{ $debts->lastItem() }} dari {{ $debts->total() }} tagihan</span>{{ $debts->links() }}</div>@endif</section>
    @endif
    <section class="panel" id="laporan-hutang"><div class="panel-head"><span>Laporan hutang supplier</span><small>Riwayat seluruh pembelian yang sudah diposting</small></div><div class="table-wrap"><table><thead><tr><th>NOMOR PEMBELIAN</th><th>TANGGAL</th><th>SUPPLIER</th><th>FAKTUR</th><th>TOTAL</th><th>DIBAYAR</th><th>SISA HUTANG</th><th>STATUS</th></tr></thead><tbody>
        @forelse ($report as $entry)<tr><td><a class="code" href="{{ route('purchases.show', $entry) }}">{{ $entry->number }}</a></td><td>{{ $entry->posted_at?->format('d/m/Y H:i') }}</td><td>{{ $entry->supplier?->name ?? 'Supplier dihapus' }}</td><td>{{ $entry->supplier_invoice_number ?: '—' }}</td><td class="price">Rp {{ number_format((float) $entry->total, 0, ',', '.') }}</td><td>Rp {{ number_format((float) $entry->paid, 0, ',', '.') }}</td><td class="price">Rp {{ number_format((float) $entry->remaining, 0, ',', '.') }}</td><td><span class="status {{ (float) $entry->remaining > 0 ? 'open' : '' }}">{{ (float) $entry->remaining > 0 ? 'Belum lunas' : 'Lunas' }}</span></td></tr>
        @empty<tr><td colspan="8"><div class="empty">Belum ada data hutang.</div></td></tr>@endforelse
    </tbody></table></div>@if ($report->hasPages())<div class="pagination"><span>Menampilkan {{ $report->firstItem() }}–{{ $report->lastItem() }} dari {{ $report->total() }} transaksi</span>{{ $report->links() }}</div>@endif</section>
    <dialog class="payment-dialog" id="supplier-payment-dialog" aria-labelledby="supplier-payment-title">
        <form method="GET" action="{{ route('debts.index') }}">
            <h2 id="supplier-payment-title">Pembayaran hutang baru</h2>
            <p>Pilih supplier untuk menampilkan tagihan pembelian yang belum lunas.</p>
            @if ($suppliers->isNotEmpty())
                <label for="supplier-id">Supplier</label>
                <select id="supplier-id" name="supplier_id" required><option value="">Pilih supplier...</option>@foreach ($suppliers as $supplier)<option value="{{ $supplier->id }}" @selected((string) $selectedSupplierId === (string) $supplier->id)>{{ $supplier->name }} · {{ $supplier->debt_count }} tagihan · Rp {{ number_format((float) $supplier->debt_total, 0, ',', '.') }}</option>@endforeach</select>
                <div class="dialog-actions"><button class="btn" type="button" data-close-supplier-payment>Batal</button><button class="btn btn-primary" type="submit">Tampilkan tagihan</button></div>
            @else
                <p class="empty">Tidak ada supplier dengan hutang terbuka.</p>
                <div class="dialog-actions"><button class="btn" type="button" data-close-supplier-payment>Tutup</button></div>
            @endif
        </form>
    </dialog>
    <dialog class="payment-dialog" id="payment-dialog" aria-labelledby="payment-title">
        <form id="payment-form" method="POST" action="">
            @csrf
            <h2 id="payment-title">Bayar hutang supplier</h2>
            <p id="payment-invoice"></p>
            <label for="payment-method">Metode pembayaran</label>
            <select id="payment-method" name="method" required><option value="cash">Cash / Tunai</option><option value="transfer">Transfer</option></select>
            <label for="payment-amount">Jumlah bayar</label>
            <input id="payment-amount" name="amount" type="number" min="0.01" step="0.01" required>
            <label for="payment-notes">Catatan</label>
            <textarea id="payment-notes" name="notes" maxlength="1000"></textarea>
            <div class="dialog-actions"><button class="btn" type="button" data-payment-close>Batal</button><button class="btn btn-primary" type="submit">Simpan pembayaran</button></div>
        </form>
    </dialog>
</main>
<script>
    document.querySelectorAll('.nav-group-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            document.getElementById(toggle.getAttribute('aria-controls')).hidden = expanded;
        });
    });
    const paymentDialog = document.getElementById('payment-dialog');
    const paymentForm = document.getElementById('payment-form');
    const paymentAmount = document.getElementById('payment-amount');
    const supplierPaymentDialog = document.getElementById('supplier-payment-dialog');
    const supplierSelect = document.getElementById('supplier-id');
    document.querySelectorAll('[data-open-supplier-payment]').forEach((button) => {
        button.addEventListener('click', () => {
            if (supplierSelect) supplierSelect.value = button.dataset.supplierId || '';
            supplierPaymentDialog.showModal();
        });
    });
    document.querySelector('[data-close-supplier-payment]')?.addEventListener('click', () => supplierPaymentDialog.close());
    document.querySelectorAll('[data-payment-url]').forEach((button) => {
        button.addEventListener('click', () => {
            paymentForm.action = button.dataset.paymentUrl;
            paymentAmount.max = button.dataset.paymentMax;
            paymentAmount.value = '';
            document.getElementById('payment-invoice').textContent = `${button.dataset.paymentTitle} · Sisa Rp ${Number(button.dataset.paymentMax).toLocaleString('id-ID')}`;
            paymentDialog.showModal();
        });
    });
    document.querySelector('[data-payment-close]').addEventListener('click', () => paymentDialog.close());
</script>
@include('partials.menu-icons')
</body>
</html>
