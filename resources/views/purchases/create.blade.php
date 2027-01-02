<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $purchase ? 'Edit pembelian' : 'Pembelian baru' }} | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--red:#b8453d;--shadow:0 12px 32px rgba(20,40,33,.12)}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}button,input,select,textarea{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}.sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5;overflow:auto}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}.brand-mark{width:37px;height:37px;background:var(--lime);color:var(--ink);display:grid;place-items:center;border-radius:10px}.brand strong{display:block;font:700 17px 'Space Grotesk',sans-serif}.brand small{display:block;color:#a6b3ac;font-size:11px;margin-top:3px}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-chevron{font-size:16px}.nav-submenu{padding-left:7px}.nav-link{height:38px;padding:0 11px;display:flex;align-items:center;color:#b8c5bd;border-radius:7px;margin-bottom:2px;font-size:14px}.nav-link.active,.nav-link:hover{background:#2c4239;color:#fff}.nav-submenu form{margin:0}.nav-submenu form button{width:100%;border:0;background:transparent;text-align:left}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px}.side-bottom strong{display:block;color:#ecf0ea;font-size:13px}.workspace{margin-left:238px;padding:0 38px 44px;max-width:1600px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:13px}.user{display:flex;align-items:center;gap:10px;font-size:13px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700}.page-head{display:flex;align-items:end;justify-content:space-between;padding:27px 0 20px}.eyebrow{font-size:11px;color:var(--green);font-weight:700;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:13px}.layout{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(280px,.7fr);gap:16px;align-items:start}.panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:15px}.panel-head{padding:15px 17px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:10px}.panel-title{font:600 15px 'Space Grotesk',sans-serif}.panel-body{padding:17px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}.form-field{display:flex;flex-direction:column;gap:6px}.form-field.full{grid-column:1/-1}.form-field label{font-size:11px;color:#53625b;font-weight:700}.form-field input,.form-field select,.form-field textarea{width:100%;min-height:37px;border:1px solid var(--line);border-radius:5px;padding:8px 10px;outline:none;color:var(--ink);background:#fff;font-size:13px}.form-field textarea{min-height:68px;resize:vertical}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:660px}th{text-align:left;color:#87928d;font-weight:600;font-size:9px;padding:10px 11px;background:#fbfcfa;border-bottom:1px solid var(--line);white-space:nowrap}td{padding:9px 11px;border-bottom:1px solid #edf0ed;font-size:12px;vertical-align:middle}.line-part{font-weight:700}.line-meta{display:block;font-size:11px;color:var(--muted);margin-top:3px}.qty-input{width:82px!important}.cost-input{width:135px!important}.btn{border:1px solid var(--line);background:#fff;color:var(--ink);height:37px;padding:0 12px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;gap:7px;font-size:12px;font-weight:600;white-space:nowrap}.btn-primary{background:var(--green);border-color:var(--green);color:white}.btn-danger{color:var(--red)}.icon-btn{width:28px;height:28px;border:0;border-radius:4px;background:transparent;color:var(--red);font-size:17px}.summary{padding:15px 17px}.summary-row{display:flex;justify-content:space-between;margin-bottom:12px;color:var(--muted);font-size:12px}.summary-row.total{border-top:1px solid var(--line);padding-top:13px;margin-top:13px;color:var(--ink);font-weight:700}.summary-row.total strong{font:600 22px 'Space Grotesk',sans-serif}.submit-row{display:flex;gap:8px;margin-top:15px}.submit-row .btn-primary{flex:1}.notice{padding:11px 14px;border-radius:6px;margin:0 0 15px;font-size:13px}.notice.success{background:var(--green-soft);color:#205d43}.notice.error{background:#fff0e5;color:#8f4e29}.draft-banner{background:white;border:1px solid var(--line);border-radius:6px;padding:11px 14px;margin-bottom:15px;font-size:12px}.draft-banner span{color:var(--muted)}.payment-dialog{width:min(440px,calc(100% - 28px));padding:0;border:0;border-radius:9px;box-shadow:var(--shadow)}.payment-dialog::backdrop{background:#12221db8;backdrop-filter:blur(2px)}.payment-dialog form{margin:0}.payment-dialog .panel-body{padding:17px}.payment-dialog .panel-head{padding:17px}.payment-summary,.payment-difference{display:flex;justify-content:space-between;padding:11px 12px;margin-bottom:15px;background:#f5f7f3;border-radius:5px;font-size:13px}.payment-summary strong{font:600 17px 'Space Grotesk',sans-serif}.payment-difference{margin:12px 0 0;background:var(--green-soft);color:#205d43}.payment-difference[data-credit=true]{background:#fff0d6;color:#8b5a15}.modal-foot{display:flex;justify-content:flex-end;gap:8px;padding:13px 17px;border-top:1px solid var(--line)}.payment-error{color:var(--red);font-size:12px;margin-top:9px}#postPurchase:disabled{opacity:.55;cursor:not-allowed}@media(max-width:1000px){.workspace{margin-left:210px;padding:0 22px 34px}.sidebar{width:210px}.layout{grid-template-columns:minmax(0,1fr) 280px}}@media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.topbar{height:58px}.page-head{padding:22px 0 16px;align-items:flex-start;flex-direction:column;gap:10px}.page-head h1{font-size:24px}.layout{grid-template-columns:1fr}.form-grid{grid-template-columns:1fr}.form-field.full{grid-column:auto}}
        .part-picker{max-width:260px;min-height:37px;height:auto;white-space:normal;text-align:left}.part-picker-meta{display:block;color:var(--muted);font-size:11px;margin-top:3px}.discount-input{width:76px!important}.search-dialog{width:min(620px,calc(100% - 28px));max-height:80vh;padding:0;border:0;border-radius:9px;box-shadow:var(--shadow)}.search-dialog::backdrop{background:#12221db8;backdrop-filter:blur(2px)}.search-dialog .panel-body{max-height:65vh;overflow:auto}.search-results{display:grid;gap:6px;margin-top:12px}.search-result{display:flex;width:100%;justify-content:space-between;align-items:center;text-align:left;border:1px solid var(--line);background:#fff;border-radius:6px;padding:11px 12px;color:var(--ink)}.search-result:hover,.search-result:focus{border-color:var(--green);background:var(--green-soft)}.search-result small{display:block;color:var(--muted);margin-top:4px}.search-empty{padding:16px;text-align:center;color:var(--muted)}
    </style>
    <style>
        .sidebar{display:none}.workspace{max-width:1450px;margin:0 auto;padding:0 24px 40px}.topbar{height:52px}.page-head{padding:17px 0 13px}.page-head h1{font-size:25px}.page-head p{font-size:14px}.layout{grid-template-columns:minmax(0,1.8fr) minmax(330px,.8fr);gap:18px}.panel{margin-bottom:12px;box-shadow:0 4px 14px rgba(20,40,33,.06)}.panel-head{padding:13px 16px}.panel-title{font-size:17px}.panel-body{padding:15px}.form-field label{font-size:13px}.form-field input,.form-field select,.form-field textarea{font-size:14px;min-height:40px}.table-wrap.purchase-lines-wrap{max-height:min(45vh,360px);overflow:auto}.purchase-lines-wrap th{position:sticky;top:0;z-index:2;background:#fbfcfa}.purchase-lines-wrap th,.purchase-lines-wrap td{font-size:13px}.summary-row{font-size:14px}.summary-row.total{font-size:15px}.tax-mode-field{margin:17px 0 10px}.tax-mode-field small{font-size:12px;color:var(--muted)}.purchase-actions{display:grid;gap:8px;margin-top:16px}.purchase-actions .btn{width:100%;height:auto;min-height:42px;white-space:normal}.layout aside{position:sticky;top:12px}
        @media(max-width:900px){.layout{grid-template-columns:1fr}.layout aside{position:static}}
        @media(max-width:720px){.workspace{padding:0 14px 28px}.topbar{height:58px}.page-head{padding:16px 0 12px;align-items:flex-start;flex-direction:column;gap:8px}.layout{grid-template-columns:1fr}.form-grid{grid-template-columns:1fr 1fr}.panel-head{padding:11px 12px}.panel-body{padding:12px}}
        @media(max-width:420px){.form-grid{grid-template-columns:1fr}.form-field.full{grid-column:auto}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="workspace">
    <header class="topbar"><span class="crumb">Bengkel / Transaksi / Pembelian / {{ $purchase ? 'Edit draft' : 'Baru' }}</span><div class="user"><a class="btn" href="{{ route('accounting.index') }}">Keuangan / COA</a><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div></header>
    <section class="page-head"><div><div class="eyebrow">Pengadaan barang</div><h1>{{ $purchase ? 'Edit Draft Pembelian' : 'Pembelian baru' }}</h1><p>Pilih supplier dan barang yang dibeli. Stok bertambah setelah pembelian diposting.</p></div><a class="btn" href="{{ route('purchases.index') }}">Kembali ke pembelian</a></section>
    @if (session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
    @unless ($accountingEnabled)<div class="notice error" role="status">Atur saldo awal dan biaya FIFO persediaan sebelum posting transaksi. <a href="{{ route('accounting.setup') }}">Siapkan sekarang</a>.</div>@endunless
    <div class="draft-banner">Nomor pembelian: <strong id="purchaseNumber">{{ $purchase?->number ?? 'Dibuat saat Draft disimpan' }}</strong> · <span>{{ $purchase ? 'Draft' : 'Belum disimpan' }}</span></div>
    <div class="notice error" id="draftError" role="alert" hidden></div>
    <form id="purchaseForm" method="POST" action="{{ $purchase ? route('purchases.drafts.update', $purchase) : route('purchases.drafts.store') }}" data-store-url="{{ route('purchases.drafts.store') }}" data-catalog-url="{{ route('purchases.catalog.search') }}" data-draft-base="{{ url('/purchases/drafts') }}" data-draft-id="{{ $purchase?->id ?? '' }}">
        @csrf @if ($purchase) @method('PUT') @endif
        <div class="layout">
            <div>
                <section class="panel"><div class="panel-head"><div class="panel-title">Supplier &amp; faktur pembelian</div></div><div class="panel-body"><div class="form-grid">
                    <div class="form-field"><label for="supplierId">Supplier *</label><select id="supplierId" name="supplier_id" required><option value="">Pilih supplier</option>@foreach ($suppliers as $supplier)<option value="{{ $supplier->id }}" @selected((string) old('supplier_id', $purchase?->supplier_id) === (string) $supplier->id)>{{ $supplier->name }}{{ $supplier->phone ? ' · '.$supplier->phone : '' }}</option>@endforeach</select></div>
                    <div class="form-field"><label for="supplierInvoice">Nomor faktur supplier</label><input id="supplierInvoice" name="supplier_invoice_number" maxlength="120" value="{{ old('supplier_invoice_number', $purchase?->supplier_invoice_number) }}" placeholder="Nomor pada nota supplier"></div>
                    <div class="form-field full"><label for="purchaseNotes">Catatan</label><textarea id="purchaseNotes" name="notes" maxlength="1000" placeholder="Catatan pembelian">{{ old('notes', $purchase?->notes) }}</textarea></div>
                </div></div></section>
                <section class="panel"><div class="panel-head"><div class="panel-title">Barang yang Dibeli</div><button class="btn" id="addLine" type="button">+ Tambah baris</button></div><div class="table-wrap purchase-lines-wrap"><table><thead><tr><th>BARANG</th><th>QTY</th><th>DISKON</th><th>HARGA BELI / UNIT</th><th>SUBTOTAL</th><th></th></tr></thead><tbody id="purchaseLines"></tbody></table></div></section>
            </div>
            <aside><section class="panel"><div class="panel-head"><div class="panel-title">Ringkasan pembelian</div></div><div class="summary">
                <div class="summary-row"><span>Jumlah jenis barang</span><strong id="lineCount">0</strong></div>
                <div class="summary-row"><span>Total unit</span><strong id="unitCount">0</strong></div>
                <div class="summary-row"><span>Diskon item</span><strong id="discountLabel">Rp 0</strong></div>
                <div class="form-field tax-mode-field"><label for="taxMode">Perlakuan PPN</label><select id="taxMode" name="tax_mode" required><option value="exclude" @selected(old('tax_mode', $purchase?->tax_mode ?? 'exclude') === 'exclude')>Exclude PPN</option><option value="include" @selected(old('tax_mode', $purchase?->tax_mode) === 'include')>Include PPN</option><option value="non_ppn" @selected(old('tax_mode', $purchase?->tax_mode) === 'non_ppn')>Non PPN exclude</option></select><small>Tarif PPN 11%. Include akan memisahkan DPP dari subtotal.</small></div>
                <div class="summary-row"><span>DPP / subtotal setelah diskon</span><strong id="dppLabel">Rp 0</strong></div>
                <div class="summary-row"><span id="ppnLabel">PPN (11%)</span><strong id="taxLabel">Rp 0</strong></div>
                <div class="summary-row total"><span>Total pembelian</span><strong id="totalLabel">Rp 0</strong></div>
                <div class="purchase-actions"><button class="btn" id="saveDraft" type="button">Simpan Draft</button><button class="btn btn-primary" id="postPurchase" type="button">Posting / Proses Pembayaran</button><a class="btn" href="{{ route('purchases.index') }}">Kembali ke pembelian</a></div>
            </div></section>
                <div style="font-size:11px;color:var(--muted)">Posting menambah stok dan membuat catatan pembelian. Sisa pembayaran kredit masuk ke utang supplier.</div>
            </aside>
        </div>
    </form>
</main>
<dialog class="search-dialog" id="partSearchDialog">
    <div class="panel-head"><div class="panel-title">Cari barang</div><button class="icon-btn" id="closePartSearch" type="button" aria-label="Tutup">×</button></div>
    <div class="panel-body"><div class="form-field"><label for="partSearchInput">Kode barang / nama</label><input id="partSearchInput" type="search" autocomplete="off" placeholder="Ketik minimal 2 karakter SKU atau nama"></div><div id="partSearchStatus" class="search-empty" role="status">Ketik minimal 2 karakter untuk mencari barang.</div><div class="search-results" id="partSearchResults" role="listbox"></div><button class="btn" id="partSearchMore" type="button" hidden>Muat 20 hasil lagi</button></div>
</dialog>
<dialog class="payment-dialog" id="paymentDialog"><form id="paymentForm">
    <div class="panel-head"><div class="panel-title">Posting pembelian</div><button class="icon-btn" id="closePayment" type="button" aria-label="Tutup">×</button></div>
    <div class="panel-body">
        <div class="payment-summary"><span>Total pembelian</span><strong id="paymentTotal">Rp 0</strong></div>
        <div class="form-field"><label for="paymentMethod">Jenis pembayaran *</label><select id="paymentMethod" required><option value="cash">Cash / Tunai</option><option value="transfer">Transfer</option><option value="credit">Kredit / Utang supplier</option></select></div>
        <div class="form-field" style="margin-top:12px"><label for="amountPaid">Dibayar / DP (Rp) *</label><input id="amountPaid" type="number" min="0" step="1" required></div>
        <div class="payment-difference" id="paymentDifference"><span id="differenceTitle">Kembalian</span><strong id="differenceAmount">Rp 0</strong></div>
        <small id="debtHint" hidden>Sisa pembayaran akan dibuat sebagai utang baru di Buku Utang supplier.</small>
        <div class="payment-error" id="paymentError" role="alert" hidden></div>
    </div>
    <div class="modal-foot"><button class="btn" id="cancelPayment" type="button">Batal</button><button class="btn btn-primary" id="confirmPayment" type="submit">Posting Pembelian</button></div>
</form></dialog>
<script>
    document.querySelectorAll('.nav-group-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            document.getElementById(toggle.getAttribute('aria-controls')).hidden = expanded;
        });
    });

    const form = document.getElementById('purchaseForm');
    const linesBody = document.getElementById('purchaseLines');
    // This contains only items already selected in an edited draft, not the full catalog.
    const parts = @json($parts);
    const lines = @json($initialItems);
    const money = (value) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value);
    const lineGrossCents = (line) => Math.round((Number(line.unit_cost) || 0) * 100) * (Number(line.quantity) || 0);
    const lineDiscountCents = (line) => Math.round(lineGrossCents(line) * (Number(line.discount_percent) || 0) / 100);
    const lineTotalCents = (line) => lineGrossCents(line) - lineDiscountCents(line);
    const lineSubtotalCents = () => lines.reduce((sum, line) => sum + lineTotalCents(line), 0);
    const taxMode = document.getElementById('taxMode');
    const PPN_RATE = 11;
    const taxBreakdown = () => {
        const lineSubtotal = lineSubtotalCents();
        if (taxMode.value === 'include') {
            const dpp = Math.round(lineSubtotal * 100 / (100 + PPN_RATE));
            return { dpp, tax: lineSubtotal - dpp, total: lineSubtotal };
        }
        if (taxMode.value === 'exclude') {
            const tax = Math.round(lineSubtotal * PPN_RATE / 100);
            return { dpp: lineSubtotal, tax, total: lineSubtotal + tax };
        }
        return { dpp: lineSubtotal, tax: 0, total: lineSubtotal };
    };
    const total = () => taxBreakdown().total;
    const paymentDialog = document.getElementById('paymentDialog');
    const paymentForm = document.getElementById('paymentForm');
    const partSearchDialog = document.getElementById('partSearchDialog');
    const partSearchInput = document.getElementById('partSearchInput');
    const partSearchResults = document.getElementById('partSearchResults');
    const partSearchStatus = document.getElementById('partSearchStatus');
    const partSearchMore = document.getElementById('partSearchMore');
    const catalogUrl = form.dataset.catalogUrl;
    const paymentMethod = document.getElementById('paymentMethod');
    const amountPaid = document.getElementById('amountPaid');
    const paymentError = document.getElementById('paymentError');
    let draftId = form.dataset.draftId || '';
    let saving = false;
    let activeLineIndex = null;
    let requestController;
    let nextCatalogCursor = null;
    let catalogSearchTimer;

    function renderPartSearchResults(matches, append = false) {
        if (!append) partSearchResults.replaceChildren();
        if (matches.length === 0) {
            if (!append) partSearchStatus.textContent = 'Barang tidak ditemukan.';
            return;
        }
        matches.forEach((part) => {
            const result = document.createElement('button');
            result.className = 'search-result';
            result.type = 'button';
            result.setAttribute('role', 'option');
            const details = document.createElement('span');
            details.textContent = `${part.sku} · ${part.name}`;
            const meta = document.createElement('small');
            meta.textContent = `Stok ${part.stock} ${part.unit} · Harga beli Rp ${money(Number(part.purchase_price))}`;
            details.append(meta);
            const choose = document.createElement('strong');
            choose.textContent = 'Pilih';
            result.append(details, choose);
            result.addEventListener('click', () => selectPart(part));
            partSearchResults.append(result);
        });
    }

    async function searchPartCatalog(cursor = null, append = false) {
        requestController?.abort();
        const controller = new AbortController();
        requestController = controller;
        const query = partSearchInput.value.trim();
        if (query.length < 2) {
            if (!append) partSearchResults.replaceChildren();
            nextCatalogCursor = null;
            partSearchMore.hidden = true;
            partSearchStatus.textContent = 'Ketik minimal 2 karakter untuk mencari barang.';
            return;
        }

        const params = new URLSearchParams({ q: query });
        if (cursor) params.set('cursor', cursor);
        partSearchStatus.textContent = 'Mencari barang...';
        partSearchMore.hidden = true;
        try {
            const response = await fetch(`${catalogUrl}?${params}`, {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
            });
            if (!response.ok) throw new Error('Pencarian barang gagal. Coba ulangi.');
            const data = await response.json();
            if (controller.signal.aborted || partSearchInput.value.trim() !== query) return;
            renderPartSearchResults(data.data, append);
            nextCatalogCursor = data.next_cursor;
            partSearchMore.hidden = !data.has_more;
            partSearchStatus.textContent = data.data.length
                ? `${data.data.length} barang ditampilkan${data.has_more ? '. Muat lagi untuk hasil berikutnya.' : '.'}`
                : (append ? 'Tidak ada hasil tambahan.' : 'Barang tidak ditemukan.');
        } catch (error) {
            if (error.name === 'AbortError') return;
            if (!append) partSearchResults.replaceChildren();
            partSearchMore.hidden = true;
            partSearchStatus.textContent = 'Katalog gagal dimuat. Coba cari kembali.';
        }
    }

    function openPartSearch(index) {
        activeLineIndex = index;
        partSearchInput.value = '';
        partSearchDialog.showModal();
        searchPartCatalog();
        partSearchInput.focus();
    }

    function selectPart(part) {
        const line = lines[activeLineIndex];
        if (!line) return;
        const cachedIndex = parts.findIndex((item) => Number(item.id) === Number(part.id));
        if (cachedIndex < 0) parts.push(part);
        else parts[cachedIndex] = part;
        line.spare_part_id = Number(part.id);
        line.unit_cost = Number(part.purchase_price) || 0;
        const selectedIndex = activeLineIndex;
        if (activeLineIndex === lines.length - 1 && lines.length < 100) {
            lines.push({ spare_part_id: '', quantity: 1, unit_cost: 0, discount_percent: 0 });
        }
        partSearchDialog.close();
        renderLines();
        linesBody.querySelectorAll('.qty-input')[selectedIndex]?.focus();
    }

    function renderLines() {
        linesBody.replaceChildren();
        lines.forEach((line, index) => {
            const row = document.createElement('tr');
            const partCell = document.createElement('td');
            const selectedPart = parts.find((part) => Number(line.spare_part_id) === Number(part.id));
            const partPicker = document.createElement('button');
            partPicker.className = 'btn part-picker';
            partPicker.type = 'button';
            partPicker.textContent = selectedPart ? `${selectedPart.sku} · ${selectedPart.name}` : 'Cari / pilih barang';
            partPicker.setAttribute('aria-label', selectedPart ? `Ganti barang ${selectedPart.sku}` : 'Cari kode atau nama barang');
            partPicker.addEventListener('click', () => openPartSearch(index));
            partCell.append(partPicker);
            if (selectedPart) {
                const partMeta = document.createElement('small');
                partMeta.className = 'part-picker-meta';
                partMeta.textContent = `Stok ${selectedPart.stock} ${selectedPart.unit}`;
                partCell.append(partMeta);
            }

            const quantityCell = document.createElement('td');
            const quantity = document.createElement('input');
            quantity.className = 'qty-input';
            quantity.type = 'number';
            quantity.min = '1';
            quantity.max = '999999';
            quantity.value = String(line.quantity || 1);
            quantity.required = true;
            quantity.setAttribute('aria-label', 'Jumlah barang');
            quantity.addEventListener('input', () => {
                line.quantity = Number(quantity.value) || 1;
                subtotalCell.textContent = `Rp ${money(lineTotalCents(line) / 100)}`;
                updateTotals();
            });
            quantityCell.append(quantity);

            const discountCell = document.createElement('td');
            const discount = document.createElement('input');
            discount.className = 'discount-input';
            discount.type = 'number';
            discount.min = '0';
            discount.max = '100';
            discount.step = '0.01';
            discount.value = String(line.discount_percent ?? 0);
            discount.required = true;
            discount.setAttribute('aria-label', 'Diskon persen');
            discount.addEventListener('input', () => {
                line.discount_percent = Math.max(0, Math.min(Number(discount.value) || 0, 100));
                subtotalCell.textContent = `Rp ${money(lineTotalCents(line) / 100)}`;
                updateTotals();
            });
            discountCell.append(discount, document.createTextNode(' %'));

            const costCell = document.createElement('td');
            const cost = document.createElement('input');
            cost.className = 'cost-input';
            cost.type = 'number';
            cost.min = '0';
            cost.step = '1';
            cost.value = String(line.unit_cost ?? 0);
            cost.required = true;
            cost.setAttribute('aria-label', 'Harga beli per unit');
            cost.addEventListener('input', () => {
                line.unit_cost = Number(cost.value) || 0;
                subtotalCell.textContent = `Rp ${money(lineTotalCents(line) / 100)}`;
                updateTotals();
            });
            costCell.append(cost);

            const subtotalCell = document.createElement('td');
            subtotalCell.className = 'line-total';
            subtotalCell.textContent = `Rp ${money(lineTotalCents(line) / 100)}`;

            const actionCell = document.createElement('td');
            const remove = document.createElement('button');
            remove.className = 'icon-btn';
            remove.type = 'button';
            remove.setAttribute('aria-label', 'Hapus barang');
            remove.textContent = '×';
            remove.addEventListener('click', () => {
                lines.splice(index, 1);
                renderLines();
            });
            actionCell.append(remove);
            row.append(partCell, quantityCell, discountCell, costCell, subtotalCell, actionCell);
            linesBody.append(row);
        });
        updateTotals();
    }

    function updateTotals() {
        const selectedLines = lines.filter((line) => line.spare_part_id);
        const breakdown = taxBreakdown();
        document.getElementById('lineCount').textContent = String(selectedLines.length);
        document.getElementById('unitCount').textContent = String(selectedLines.reduce((sum, line) => sum + (Number(line.quantity) || 0), 0));
        document.getElementById('discountLabel').textContent = `Rp ${money(selectedLines.reduce((sum, line) => sum + lineDiscountCents(line), 0) / 100)}`;
        document.getElementById('dppLabel').textContent = `Rp ${money(breakdown.dpp / 100)}`;
        document.getElementById('ppnLabel').textContent = taxMode.value === 'non_ppn' ? 'PPN (Non PPN)' : `PPN (${PPN_RATE}%)`;
        document.getElementById('taxLabel').textContent = `Rp ${money(breakdown.tax / 100)}`;
        document.getElementById('totalLabel').textContent = `Rp ${money(breakdown.total / 100)}`;
        document.getElementById('paymentTotal').textContent = `Rp ${money(total() / 100)}`;
        updatePaymentDifference();
    }

    function updatePaymentDifference() {
        const credit = paymentMethod.value === 'credit';
        const paid = Math.round((Number(amountPaid.value) || 0) * 100);
        const delta = credit ? Math.max(0, total() - paid) : Math.max(0, paid - total());
        document.getElementById('differenceTitle').textContent = credit ? 'Sisa utang supplier' : 'Kembalian';
        document.getElementById('paymentDifference').dataset.credit = String(credit);
        document.getElementById('differenceAmount').textContent = `Rp ${money(delta / 100)}`;
        document.getElementById('debtHint').hidden = !credit;
    }

    document.getElementById('addLine').addEventListener('click', () => {
        if (lines.length >= 100) return;
        lines.push({ spare_part_id: '', quantity: 1, unit_cost: 0, discount_percent: 0 });
        renderLines();
    });

    partSearchInput.addEventListener('input', () => {
        clearTimeout(catalogSearchTimer);
        catalogSearchTimer = setTimeout(() => searchPartCatalog(), 250);
    });
    partSearchMore.addEventListener('click', () => {
        if (nextCatalogCursor) searchPartCatalog(nextCatalogCursor, true);
    });
    document.getElementById('closePartSearch').addEventListener('click', () => partSearchDialog.close());
    partSearchInput.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter') return;
        event.preventDefault();
        partSearchResults.querySelector('.search-result')?.click();
    });
    partSearchDialog.addEventListener('close', () => {
        clearTimeout(catalogSearchTimer);
        requestController?.abort();
    });

    linesBody.addEventListener('keydown', async (event) => {
        if (event.key !== 'Enter') return;
        const control = event.target.closest('.part-picker, .qty-input, .discount-input, .cost-input');
        if (!control) return;
        event.preventDefault();

        if (control.classList.contains('part-picker')) {
            openPartSearch(Array.from(linesBody.querySelectorAll('.part-picker')).indexOf(control));
            return;
        }
        if (control.classList.contains('cost-input')) {
            const message = document.getElementById('draftError');
            try {
                if (await saveDraft()) {
                    message.className = 'notice success';
                    message.textContent = 'Draft pembelian berhasil disimpan.';
                    message.hidden = false;
                }
            } catch (error) {
                message.className = 'notice error';
                message.textContent = error.message;
                message.hidden = false;
            }
            return;
        }

        const controls = Array.from(control.closest('tr').querySelectorAll('.part-picker, .qty-input, .discount-input, .cost-input'));
        const nextControl = controls[controls.indexOf(control) + 1];
        nextControl?.focus();
    });

    form.addEventListener('submit', (event) => event.preventDefault());

    function draftBody() {
        const selectedLines = lines.filter((line) => line.spare_part_id);
        if (selectedLines.length === 0) throw new Error('Pilih minimal satu barang sebelum menyimpan pembelian.');
        return {
            supplier_id: document.getElementById('supplierId').value,
            supplier_invoice_number: document.getElementById('supplierInvoice').value,
            notes: document.getElementById('purchaseNotes').value,
            tax_mode: taxMode.value,
            items: selectedLines.map((line) => ({
                spare_part_id: line.spare_part_id,
                quantity: line.quantity,
                unit_cost: line.unit_cost,
                discount_percent: Number(line.discount_percent) || 0,
            })),
        };
    }

    async function saveDraft() {
        if (saving) throw new Error('Draft sedang disimpan. Tunggu sebentar lalu coba lagi.');
        if (!form.reportValidity()) return false;
        saving = true;
        try {
            const response = await fetch(draftId ? `${form.dataset.draftBase}/${draftId}` : form.dataset.storeUrl, {
                method: draftId ? 'PUT' : 'POST',
                headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify(draftBody()),
            });
            const data = await response.json();
            if (!response.ok) {
                const firstError = Object.values(data.errors || {})[0]?.[0];
                throw new Error(firstError || data.message || 'Draft pembelian gagal disimpan.');
            }
            draftId = String(data.id);
            form.dataset.draftId = draftId;
            document.getElementById('purchaseNumber').textContent = data.number;
            return true;
        } finally {
            saving = false;
        }
    }

    paymentMethod.addEventListener('change', () => {
        amountPaid.value = paymentMethod.value === 'credit' ? '0' : String(Math.round(total() / 100));
        updatePaymentDifference();
        paymentError.hidden = true;
    });
    taxMode.addEventListener('change', () => {
        amountPaid.value = paymentMethod.value === 'credit' ? '0' : String(Math.round(total() / 100));
        updateTotals();
    });
    amountPaid.addEventListener('input', updatePaymentDifference);
    document.getElementById('saveDraft').addEventListener('click', async (event) => {
        const button = event.currentTarget;
        const message = document.getElementById('draftError');
        button.disabled = true;
        message.hidden = true;
        try {
            if (await saveDraft()) {
                message.className = 'notice success';
                message.textContent = 'Draft pembelian berhasil disimpan.';
                message.hidden = false;
            }
        } catch (error) {
            message.className = 'notice error';
            message.textContent = error.message;
            message.hidden = false;
        } finally {
            button.disabled = false;
        }
    });
    document.getElementById('postPurchase').addEventListener('click', async () => {
        paymentError.hidden = true;
        try {
            if (!await saveDraft()) return;
            paymentMethod.value = 'cash';
            amountPaid.value = String(Math.round(total() / 100));
            updatePaymentDifference();
            paymentDialog.showModal();
        } catch (error) {
            const draftError = document.getElementById('draftError');
            draftError.textContent = error.message;
            draftError.hidden = false;
        }
    });
    document.getElementById('closePayment').addEventListener('click', () => paymentDialog.close());
    document.getElementById('cancelPayment').addEventListener('click', () => paymentDialog.close());
    paymentForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!draftId || !paymentForm.reportValidity()) return;
        const button = document.getElementById('confirmPayment');
        button.disabled = true;
        paymentError.hidden = true;
        try {
            const response = await fetch(`${form.dataset.draftBase}/${draftId}/post`, {
                method: 'POST',
                headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ payment_method: paymentMethod.value, paid: amountPaid.value }),
            });
            const data = await response.json();
            if (!response.ok) {
                const firstError = Object.values(data.errors || {})[0]?.[0];
                throw new Error(firstError || data.message || 'Pembelian gagal diposting.');
            }
            window.location.assign(data.redirect);
        } catch (error) {
            paymentError.textContent = error.message;
            paymentError.hidden = false;
        } finally {
            button.disabled = false;
        }
    });
    renderLines();
    if (new URLSearchParams(window.location.search).get('action') === 'payment' && draftId && lines.length) {
        document.getElementById('postPurchase').click();
    }
</script>
@include('partials.menu-icons')
@include('partials.tutorial-modal')
</body>
</html>
<!-- tes -->
