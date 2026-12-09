<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Transaksi baru | Bengkel Karsa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--red:#b8453d;--orange:#c46c37;--shadow:0 12px 32px rgba(20,40,33,.12)}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:14px 'DM Sans',sans-serif}button,input,select,textarea{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}.sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}.brand-mark{width:37px;height:37px;background:var(--lime);color:var(--ink);display:grid;place-items:center;border-radius:10px}.brand strong{display:block;font:700 16px 'Space Grotesk',sans-serif;letter-spacing:0}.brand small{display:block;color:#a6b3ac;font-size:10px;letter-spacing:0;margin-top:3px}.nav-label{padding:0 10px 10px;color:#889890;text-transform:uppercase;font-size:10px;font-weight:700;letter-spacing:0}.nav-link{height:42px;padding:0 11px;display:flex;align-items:center;gap:12px;color:#b8c5bd;border-radius:7px;margin-bottom:4px;font-size:13px}.nav-link.active{background:#2c4239;color:#fff}.nav-link svg{width:17px;height:17px}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:11px;line-height:1.6}.side-bottom strong{display:block;color:#ecf0ea;font-size:12px}.workspace{margin-left:238px;padding:0 38px 44px;max-width:1800px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:12px}.user{display:flex;align-items:center;gap:10px;font-size:12px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700;color:var(--ink)}.btn{border:1px solid var(--line);background:var(--white);color:var(--ink);height:38px;padding:0 13px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-size:12px;font-weight:600;white-space:nowrap}.btn:hover{border-color:#9caca3}.btn-primary{background:var(--green);border-color:var(--green);color:white}.btn-primary:hover{background:#10573f}.btn svg{width:15px;height:15px}.page-head{display:flex;align-items:end;justify-content:space-between;padding:27px 0 20px}.eyebrow{font-size:10px;color:var(--green);font-weight:700;letter-spacing:0;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;letter-spacing:0;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:12px}.layout{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(310px,.75fr);gap:16px;align-items:start}.panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:15px}.panel-head{padding:15px 17px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:10px}.panel-title{font:600 14px 'Space Grotesk',sans-serif;letter-spacing:0}.panel-body{padding:17px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}.form-field{display:flex;flex-direction:column;gap:6px}.form-field.full{grid-column:1/-1}.form-field label{font-size:10px;color:#53625b;font-weight:700}.form-field input,.form-field select,.form-field textarea{width:100%;min-height:37px;border:1px solid var(--line);border-radius:5px;padding:8px 10px;outline:none;color:var(--ink);background:#fff;font-size:12px}.form-field input:focus,.form-field select:focus,.form-field textarea:focus{border-color:#5a9a7b;box-shadow:0 0 0 3px #176d5212}.form-field textarea{min-height:68px;resize:vertical}.field-hint{font-size:10px;color:var(--muted)}.search-wrap{position:relative}.search-box{display:flex;gap:8px}.search-box input{height:42px;padding-left:36px;font-size:12px}.search-icon{position:absolute;left:12px;top:13px;width:16px;height:16px;color:#87928d}.results{position:absolute;top:calc(100% + 5px);left:0;right:0;background:white;border:1px solid var(--line);border-radius:6px;box-shadow:var(--shadow);z-index:4;max-height:310px;overflow:auto}.result{width:100%;display:grid;grid-template-columns:minmax(0,1fr) auto;gap:10px;text-align:left;padding:10px 12px;border:0;border-bottom:1px solid #edf0ed;background:white;color:var(--ink)}.result:last-child{border-bottom:0}.result:hover:not(:disabled){background:#f4f8f2}.result:disabled{opacity:.55;cursor:not-allowed}.result-name{font-size:12px;font-weight:700}.result-code{font-size:10px;color:var(--green);font-weight:700;margin-bottom:3px}.result-meta{font-size:10px;color:var(--muted);margin-top:3px}.result-price{text-align:right;font-size:11px;font-weight:700;white-space:nowrap}.result-type{display:inline-block;margin-left:6px;padding:3px 5px;border-radius:3px;font-size:8px;text-transform:uppercase;letter-spacing:0;background:#e8eff8;color:#42648f}.result-type.part{background:var(--green-soft);color:#206344}.no-results{padding:14px;color:var(--muted);font-size:11px}.empty-lines{padding:25px 12px;text-align:center;color:var(--muted);font-size:11px}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:550px}th{text-align:left;color:#87928d;font-weight:600;font-size:9px;padding:10px 11px;background:#fbfcfa;border-bottom:1px solid var(--line);white-space:nowrap}td{padding:10px 11px;border-bottom:1px solid #edf0ed;font-size:11px;vertical-align:middle}tbody tr:last-child td{border-bottom:0}.line-code{font-size:9px;color:var(--green);font-weight:700}.line-name{font-size:11px;font-weight:600;margin-top:2px}.line-kind{display:inline-block;padding:3px 5px;border-radius:3px;background:#e8eff8;color:#42648f;font-size:8px;text-transform:uppercase}.line-kind.part{background:var(--green-soft);color:#206344}.qty-input{width:62px;height:30px;border:1px solid var(--line);border-radius:4px;padding:4px 6px;font-size:11px}.money{white-space:nowrap;font-weight:600}.remove-btn{border:0;background:transparent;color:#a17b74;width:27px;height:27px;border-radius:4px;font-size:17px}.remove-btn:hover{background:#fce9e8;color:var(--red)}.summary{padding:15px 17px}.summary-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;color:var(--muted);font-size:11px}.summary-row.total{border-top:1px solid var(--line);padding-top:13px;margin-top:13px;color:var(--ink);font-size:12px;font-weight:700}.summary-row.total strong{font:600 22px 'Space Grotesk',sans-serif}.pay-fields{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:17px}.change-box{background:var(--green-soft);border-radius:5px;padding:10px 11px;margin-top:10px;display:flex;justify-content:space-between;color:#205d43;font-size:11px}.submit-row{display:flex;gap:8px;margin-top:14px}.submit-row .btn-primary{flex:1}.notice{padding:11px 14px;border-radius:6px;margin:0 0 15px;font-size:12px}.notice.error{background:#fff0e5;color:#8f4e29}.customer-grid{display:grid;grid-template-columns:1fr 1fr;gap:11px}.customer-grid .full{grid-column:1/-1}.errors{font-size:10px;color:var(--red);margin-top:3px}.search-hint{font-size:10px;color:var(--muted);margin-top:7px}.kbd{display:inline-block;border:1px solid var(--line);border-radius:3px;padding:1px 5px;background:#fbfcfa;font:10px monospace}.mobile-menu{display:none}@media(max-width:1050px){.workspace{margin-left:210px;padding:0 22px 34px}.sidebar{width:210px}.layout{grid-template-columns:minmax(0,1.3fr) minmax(280px,.8fr)}}@media(max-width:780px){.layout{grid-template-columns:1fr}.form-grid{grid-template-columns:1fr 1fr}.workspace{margin-left:210px;padding:0 16px 28px}}@media(max-width:650px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.topbar{height:58px}.topbar-left{display:flex;align-items:center;gap:9px}.mobile-menu{display:grid;place-items:center;width:34px;height:34px;border:1px solid var(--line);background:white;border-radius:5px}.crumb{font-size:11px}.page-head{padding:21px 0 16px}.page-head h1{font-size:24px}.page-head p{font-size:11px}.panel-body{padding:13px}.panel-head{padding:13px}.user>span:first-child{display:none}}@media(max-width:390px){.form-grid,.customer-grid,.pay-fields{grid-template-columns:1fr}.form-field.full,.customer-grid .full{grid-column:auto}.page-head{align-items:flex-start;gap:10px;flex-direction:column}.page-head .btn{width:100%}}
    </style>
    <style>
        .search-box input.form-field{display:block;width:100%;height:42px;flex:1;border:1px solid var(--line);border-radius:5px;padding:8px 10px 8px 36px;outline:none;background:#fff;color:var(--ink);font-size:12px}
        .search-box input.form-field:focus{border-color:#5a9a7b;box-shadow:0 0 0 3px #176d5212}
        .draft-banner{display:flex;align-items:center;gap:11px;padding:11px 14px;margin:0 0 15px;border:1px solid var(--line);border-radius:6px;background:#fff}.draft-dot{width:9px;height:9px;border-radius:50%;background:#a7b3ac;flex:none}.draft-banner[data-state=saving] .draft-dot{background:#d39231}.draft-banner[data-state=saved] .draft-dot{background:var(--green)}.draft-banner[data-state=error] .draft-dot{background:var(--red)}.draft-banner>div{flex:1;min-width:0}.draft-banner strong{display:block;font-size:11px}.draft-banner span:not(.draft-dot):not(.draft-badge){display:block;color:var(--muted);font-size:10px;margin-top:3px;overflow-wrap:anywhere}.draft-badge{padding:4px 7px;border-radius:4px;background:#fff0d6;color:#966218;font-size:9px;font-weight:700;letter-spacing:0}.draft-banner[data-state=saved] .draft-badge{background:var(--green-soft);color:#205d43}.discount-input{width:66px;height:30px;border:1px solid var(--line);border-radius:4px;padding:4px 6px;font-size:10px}.discount-cell{white-space:nowrap}.discount-cell small{color:var(--muted);font-size:9px}.draft-error{padding:10px 12px;border-radius:5px;background:#fff0e5;color:#8f4e29;font-size:11px;margin:0 0 12px}#finishSale:disabled{opacity:.5;cursor:not-allowed}
        .payment-dialog{width:min(440px,calc(100% - 28px));padding:0;border:0;border-radius:9px;box-shadow:var(--shadow)}.payment-dialog::backdrop{background:#12221db8;backdrop-filter:blur(2px)}.payment-dialog form{margin:0}.payment-dialog .panel-head{padding:17px;border-bottom:1px solid var(--line)}.payment-dialog .panel-body{padding:17px}.payment-summary{display:flex;justify-content:space-between;padding:11px 12px;margin-bottom:15px;background:#f5f7f3;border-radius:5px;font-size:12px}.payment-summary strong{font:600 16px 'Space Grotesk',sans-serif}.payment-dialog .modal-foot{display:flex;justify-content:flex-end;gap:8px;padding:13px 17px;border-top:1px solid var(--line)}.payment-dialog .error{color:var(--red);font-size:11px;margin-top:9px}
    </style>
    <style>
        .sidebar{overflow-y:auto}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;align-items:center;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:10px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-chevron{font-size:15px;transition:transform .15s}.nav-group-toggle[aria-expanded=true] .nav-chevron{transform:rotate(180deg)}.nav-submenu{padding-left:7px}.nav-submenu .nav-link{width:100%;height:38px;margin-bottom:2px}.nav-submenu .nav-link:hover{background:#22362e;color:#fff}.nav-submenu form{margin:0}.nav-submenu form .nav-link{border:0;background:transparent;text-align:left}
    </style>
</head>
<body>
<aside class="sidebar">
    <a class="brand" href="{{ route('inventory.index') }}"><span class="brand-mark"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 18l3 3 5.3-5.3a5 5 0 0 0 6.4-6.4l-3.1 3.1-3-3 3.1-3.1Z"/></svg></span><span><strong>KARSA</strong><small>WORKSHOP CONTROL</small></span></a>
    <nav class="sidebar-menus" aria-label="Navigasi utama">
        <section class="nav-group">
            <button class="nav-group-toggle" type="button" aria-expanded="false" aria-controls="menu-master"><span>Master</span><span class="nav-chevron">⌄</span></button>
            <div class="nav-submenu" id="menu-master" hidden>
                <a class="nav-link" href="{{ route('inventory.index') }}">Persediaan</a>
                <a class="nav-link" href="{{ route('inventory.index') }}#kategori">Kategori</a>
                <a class="nav-link" href="{{ route('inventory.index') }}#pemasok">Pemasok</a>
                <a class="nav-link" href="{{ route('customers.index') }}">Customer</a>
            </div>
        </section>
        <section class="nav-group">
            <button class="nav-group-toggle" type="button" aria-expanded="true" aria-controls="menu-transaksi"><span>Transaksi</span><span class="nav-chevron">⌄</span></button>
            <div class="nav-submenu" id="menu-transaksi">
                <a class="nav-link" href="{{ route('purchases.index') }}">Pembelian</a>
                <a class="nav-link" href="{{ route('debts.index') }}">Hutang</a>
                <a class="nav-link" href="{{ route('sales.index') }}">Penjualan</a>
            </div>
        </section>
        <section class="nav-group">
            <button class="nav-group-toggle" type="button" aria-expanded="false" aria-controls="menu-laporan"><span>Laporan</span><span class="nav-chevron">⌄</span></button>
            <div class="nav-submenu" id="menu-laporan" hidden>
                <a class="nav-link" href="{{ route('debts.index') }}#laporan-hutang">Laporan hutang</a>
                <a class="nav-link" href="{{ route('sales.index') }}#riwayat-transaksi">Riwayat penjualan</a>
                <a class="nav-link" href="{{ route('sales.index') }}#riwayat-transaksi">Penjualan kredit</a>
                <a class="nav-link" href="{{ route('inventory.index') }}#riwayat">Riwayat mutasi stok</a>
            </div>
        </section>
        <section class="nav-group">
            <button class="nav-group-toggle" type="button" aria-expanded="false" aria-controls="menu-utility"><span>Utility</span><span class="nav-chevron">⌄</span></button>
            <div class="nav-submenu" id="menu-utility" hidden>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-link" type="submit">Keluar</button></form>
            </div>
        </section>
    </nav>
    <div class="side-bottom"><strong>{{ auth()->user()->name }}</strong>Sistem persediaan spare part</div>
</aside>
<main class="workspace">
    <header class="topbar"><div class="topbar-left"><button class="mobile-menu" type="button" aria-label="Kembali ke transaksi" onclick="window.location='{{ route('sales.index') }}'"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg></button><span class="crumb">Bengkel / Penjualan / Transaksi baru</span></div><div class="user"><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div></header>
    <section class="page-head"><div><div class="eyebrow">Kasir bengkel</div><h1>Transaksi baru</h1><p>Tambah jasa dan spare part ke satu nota penjualan.</p></div><a class="btn" href="{{ route('sales.index') }}">Kembali ke penjualan</a></section>
    @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
    <div class="draft-banner" id="draftBanner" data-state="{{ $draft ? 'saved' : 'new' }}"><span class="draft-dot"></span><div><strong id="draftState">{{ $draft ? 'Draft tersimpan' : 'Draft belum dibuat' }}</strong><span id="draftNumber">{{ $draft?->number ?? 'Draft tersimpan otomatis saat item pertama ditambahkan.' }}</span></div><span class="draft-badge" id="draftBadge">{{ $draft ? 'DRAFT' : 'BARU' }}</span></div>
    <form id="saleForm" method="POST" action="{{ route('sales.drafts.store') }}" data-draft-id="{{ $draft?->id ?? '' }}" data-create-url="{{ route('sales.drafts.store') }}" data-draft-base="{{ url('/sales/drafts') }}">@csrf
        <div class="layout">
            <div>
                <section class="panel"><div class="panel-head"><div class="panel-title">Data pelanggan dan kendaraan <span class="field-hint">Opsional</span></div><a class="btn" href="{{ route('customers.index') }}" target="_blank">Kelola customer</a></div><div class="panel-body"><div class="customer-grid">
                    <div class="form-field full"><label for="customerSelect">Pilih dari master customer</label><select id="customerSelect" name="customer_id"><option value="">Customer umum / isi manual</option>@foreach ($customers as $customer)<option value="{{ $customer->id }}" data-name="{{ $customer->name }}" data-phone="{{ $customer->phone }}" @selected((string) old('customer_id', $draft?->customer_id) === (string) $customer->id)>{{ $customer->name }}{{ $customer->phone ? ' · '.$customer->phone : '' }}</option>@endforeach</select></div>
                    <div class="form-field"><label for="customerName">Nama pelanggan</label><input id="customerName" name="customer_name" maxlength="160" value="{{ old('customer_name', $draft?->customer_name) }}" placeholder="Pelanggan umum"></div>
                    <div class="form-field"><label for="customerPhone">Nomor telepon</label><input id="customerPhone" name="customer_phone" maxlength="40" value="{{ old('customer_phone', $draft?->customer_phone) }}" placeholder="08xx-xxxx-xxxx"></div>
                    <div class="form-field"><label for="vehiclePlate">Nomor polisi</label><input id="vehiclePlate" name="vehicle_plate" maxlength="24" value="{{ old('vehicle_plate', $draft?->vehicle_plate) }}" placeholder="B 1234 XYZ"></div>
                    <div class="form-field"><label for="vehicleModel">Kendaraan</label><input id="vehicleModel" name="vehicle_model" maxlength="120" value="{{ old('vehicle_model', $draft?->vehicle_model) }}" placeholder="Honda Vario 160"></div>
                    <div class="form-field full"><label for="saleNotes">Catatan transaksi</label><textarea id="saleNotes" name="notes" maxlength="1000" placeholder="Keluhan, pekerjaan, atau catatan tambahan">{{ old('notes', $draft?->notes) }}</textarea></div>
                </div></div></section>
                <section class="panel"><div class="panel-head"><div class="panel-title">Pilih jasa atau spare part</div><div class="catalog-actions" style="display:flex;gap:8px;flex-wrap:wrap;justify-content:flex-end"><button class="btn btn-primary" id="addSparePart" type="button"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14m-7-7h14"/></svg>Tambah spare part</button><a class="btn" href="{{ route('sales.index') }}#services" target="_blank">Kelola katalog jasa</a></div></div><div class="panel-body">
                    <div class="search-wrap"><div class="search-box"><svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg><input id="catalogSearch" class="form-field" type="search" autocomplete="off" placeholder="Cari kode jasa, SKU spare part, atau nama..." aria-label="Cari jasa atau spare part"></div><div class="results" id="searchResults" hidden></div></div>
                    <div class="search-hint">Cari berdasarkan kode atau nama, atau gunakan tombol Tambah spare part untuk memilih stok yang tersedia.</div>
                </div></section>
                <section class="panel"><div class="panel-head"><div class="panel-title">Item transaksi <span id="itemCount" class="field-hint">{{ $draft?->items->count() ?? 0 }} item</span></div></div><div class="table-wrap"><table><thead><tr><th>ITEM</th><th>JENIS</th><th>HARGA</th><th>DISKON</th><th>QTY</th><th>SUBTOTAL</th><th></th></tr></thead><tbody id="saleLines"><tr><td colspan="7"><div class="empty-lines">Cari dan pilih jasa atau spare part untuk menambahkannya ke transaksi.</div></td></tr></tbody></table></div></section>
            </div>
            <aside>
                <section class="panel"><div class="panel-head"><div class="panel-title">Ringkasan pembayaran</div></div><div class="summary">
                    <div class="summary-row"><span>Jumlah unit</span><strong id="summaryCount">{{ $draft?->items->sum('quantity') ?? 0 }}</strong></div>
                    <div class="summary-row"><span>Total sebelum diskon</span><strong id="subtotalLabel">Rp 0</strong></div>
                    <div class="summary-row"><span>Diskon item</span><strong id="discountLabel">Rp 0</strong></div>
                    <div class="summary-row total"><span>Total transaksi</span><strong id="totalLabel">Rp {{ number_format((float) ($draft?->total ?? 0), 0, ',', '.') }}</strong></div>
                    <div class="field-hint">Detail pembayaran dipilih saat proses. Item saat ini disimpan sebagai Draft.</div>
                    <div class="submit-row"><a class="btn" href="{{ route('sales.index') }}">Kembali</a><button class="btn btn-primary" id="finishSale" type="button" @disabled(!$draft || !$draft->items->count())>Posting / Proses Bayar</button></div>
                </div></section>
                <div class="field-hint">Draft tersimpan otomatis. Stok spare part baru dipotong setelah transaksi di-Finish.</div>
            </aside>
        </div>
    </form>
</main>
<dialog class="payment-dialog" id="paymentDialog">
    <form id="paymentForm">
        <div class="panel-head"><div class="panel-title">Proses pembayaran</div><button class="remove-btn" id="closePayment" type="button" aria-label="Tutup">×</button></div>
        <div class="panel-body">
            <div class="payment-summary"><span>Total invoice</span><strong id="paymentTotal">Rp 0</strong></div>
            <div class="form-field"><label for="paymentMethod">Jenis pembayaran *</label><select id="paymentMethod" name="payment_method" required><option value="cash">Cash / Tunai</option><option value="qris">QRIS</option><option value="gojek">Gojek</option><option value="transfer">Transfer bank</option><option value="debit">Kartu debit</option><option value="ovo">OVO</option><option value="dana">DANA</option><option value="other">Lainnya</option><option value="credit">Kredit / Piutang</option></select></div>
            <div class="form-field" style="margin-top:12px"><label for="amountPaid">Dibayar / DP (Rp) *</label><input id="amountPaid" name="paid" type="number" min="0" step="1" required></div>
            <div class="change-box" id="paymentDifference"><span id="paymentDifferenceTitle">Kembalian</span><strong id="changeLabel">Rp 0</strong></div>
            <div class="error" id="paymentError" role="alert" hidden></div>
        </div>
        <div class="modal-foot"><button class="btn" id="cancelPayment" type="button">Batal</button><button class="btn btn-primary" id="confirmPayment" type="submit">Proses &amp; Buat Invoice</button></div>
    </form>
</dialog>
<script>
    document.querySelectorAll('.nav-group-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            document.getElementById(toggle.getAttribute('aria-controls')).hidden = expanded;
        });
    });
    const searchInput = document.getElementById('catalogSearch');
    const results = document.getElementById('searchResults');
    const addSparePartButton = document.getElementById('addSparePart');
    const linesBody = document.getElementById('saleLines');
    const form = document.getElementById('saleForm');
    const items = @json($initialItems);
    const customerSelect = document.getElementById('customerSelect');
    let searchTimer;
    let requestController;
    let draftId = document.getElementById('saleForm').dataset.draftId || null;
    let saveTimer;
    let saving = false;
    let saveQueued = false;
    let savePromise = Promise.resolve();
    let draftNumber = document.getElementById('draftNumber').textContent;
    const searchUrl = @json(route('sales.catalog.search'));
    const money = (value) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value);
    const grossCents = () => items.reduce((sum, item) => sum + Math.round(item.price * 100) * item.quantity, 0);
    const discountCents = () => items.reduce((sum, item) => sum + Math.round(Math.round(item.price * 100) * item.quantity * Number(item.discount_percent || 0) / 100), 0);
    const totalCents = () => grossCents() - discountCents();
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const draftBanner = document.getElementById('draftBanner');
    const finishButton = document.getElementById('finishSale');
    const paymentDialog = document.getElementById('paymentDialog');
    const paymentForm = document.getElementById('paymentForm');
    const paymentMethod = document.getElementById('paymentMethod');
    const amountPaid = document.getElementById('amountPaid');
    const paymentError = document.getElementById('paymentError');
    const confirmPayment = document.getElementById('confirmPayment');

    function setDraftState(state, message, number = null) {
        draftBanner.dataset.state = state;
        document.getElementById('draftState').textContent = message;
        if (number) draftNumber = `Nomor transaksi ${number}`;
        document.getElementById('draftNumber').textContent = draftNumber;
        document.getElementById('draftBadge').textContent = state === 'saved' ? 'DRAFT' : state === 'saving' ? 'MENYIMPAN' : state === 'error' ? 'PERIKSA' : 'BARU';
    }

    function renderResults(matches) {
        results.replaceChildren();
        if (!matches.length) {
            const empty = document.createElement('div');
            empty.className = 'no-results';
            empty.textContent = 'Kode atau nama tidak ditemukan di katalog aktif.';
            results.append(empty);
        } else {
            matches.forEach((item) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'result';
                button.disabled = item.type === 'part' && item.stock < 1;
                const details = document.createElement('span');
                const code = document.createElement('span');
                code.className = 'result-code';
                code.textContent = item.code;
                const type = document.createElement('span');
                type.className = `result-type ${item.type}`;
                type.textContent = item.type === 'part' ? 'Spare part' : 'Jasa';
                code.append(type);
                const name = document.createElement('span');
                name.className = 'result-name';
                name.textContent = item.name;
                const meta = document.createElement('span');
                meta.className = 'result-meta';
                meta.textContent = item.type === 'part' ? `Stok tersedia: ${item.stock} ${item.unit}` : 'Layanan bengkel';
                details.append(code, document.createElement('br'), name, document.createElement('br'), meta);
                const price = document.createElement('span');
                price.className = 'result-price';
                price.textContent = `Rp ${money(item.price)}`;
                button.append(details, price);
                button.addEventListener('click', () => {
                    addItem(item);
                    results.hidden = true;
                    searchInput.value = '';
                    searchInput.focus();
                });
                results.append(button);
            });
        }
        results.hidden = false;
    }

    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimer);
        if (requestController) requestController.abort();
        const query = searchInput.value.trim();
        if (query.length < 2) {
            results.hidden = true;
            return;
        }
        searchTimer = setTimeout(async () => {
            requestController = new AbortController();
            try {
                const response = await fetch(`${searchUrl}?q=${encodeURIComponent(query)}`, {
                    headers: { Accept: 'application/json' },
                    signal: requestController.signal,
                });
                if (!response.ok) throw new Error('Pencarian katalog gagal.');
                renderResults(await response.json());
            } catch (error) {
                if (error.name !== 'AbortError') {
                    results.replaceChildren();
                    const message = document.createElement('div');
                    message.className = 'no-results';
                    message.textContent = 'Tidak dapat memuat katalog. Coba lagi.';
                    results.append(message);
                    results.hidden = false;
                }
            }
        }, 220);
    });

    addSparePartButton.addEventListener('click', async () => {
        addSparePartButton.disabled = true;
        try {
            const response = await fetch(`${searchUrl}?type=part`, {
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) throw new Error('Katalog spare part gagal dimuat.');
            renderResults(await response.json());
            searchInput.focus();
        } catch (error) {
            results.replaceChildren();
            const message = document.createElement('div');
            message.className = 'no-results';
            message.textContent = 'Tidak dapat memuat spare part. Coba lagi.';
            results.append(message);
            results.hidden = false;
        } finally {
            addSparePartButton.disabled = false;
        }
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('.search-wrap')) results.hidden = true;
    });

    function addItem(item) {
        const existing = items.find((line) => line.type === item.type && line.id === item.id);
        if (existing) {
            if (item.type === 'part' && existing.quantity >= item.stock) return;
            existing.quantity += 1;
        } else {
            items.push({ ...item, quantity: 1, discount_percent: 0 });
        }
        renderLines();
    }

    function renderLines(shouldSave = true) {
        linesBody.replaceChildren();
        if (!items.length) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 7;
            cell.className = 'empty-lines';
            cell.textContent = 'Cari dan pilih jasa atau spare part untuk menambahkannya ke transaksi.';
            row.append(cell);
            linesBody.append(row);
        }

        items.forEach((item, index) => {
            const row = document.createElement('tr');
            const identity = document.createElement('td');
            const code = document.createElement('div');
            code.className = 'line-code';
            code.textContent = item.code;
            const name = document.createElement('div');
            name.className = 'line-name';
            name.textContent = item.name;
            identity.append(code, name);
            const typeCell = document.createElement('td');
            const type = document.createElement('span');
            type.className = `line-kind ${item.type}`;
            type.textContent = item.type === 'part' ? 'Spare part' : 'Jasa';
            typeCell.append(type);
            const unitPrice = document.createElement('td');
            unitPrice.className = 'money';
            unitPrice.textContent = `Rp ${money(item.price)}`;
            const discountCell = document.createElement('td');
            discountCell.className = 'discount-cell';
            const discount = document.createElement('input');
            discount.className = 'discount-input';
            discount.type = 'number';
            discount.min = '0';
            discount.max = '100';
            discount.step = '0.01';
            discount.value = String(item.discount_percent ?? 0);
            discount.setAttribute('aria-label', `Diskon persen ${item.name}`);
            discount.addEventListener('change', () => {
                const value = Number.parseFloat(discount.value);
                item.discount_percent = Math.max(0, Math.min(Number.isFinite(value) ? value : 0, 100));
                renderLines();
            });
            discountCell.append(discount, document.createTextNode(' '));
            const percent = document.createElement('small');
            percent.textContent = '%';
            discountCell.append(percent);
            const quantityCell = document.createElement('td');
            const quantity = document.createElement('input');
            quantity.className = 'qty-input';
            quantity.type = 'number';
            quantity.min = '1';
            quantity.max = '9999';
            quantity.step = '1';
            quantity.value = String(item.quantity);
            quantity.setAttribute('aria-label', `Jumlah ${item.name}`);
            quantity.addEventListener('change', () => {
                const value = Number.parseInt(quantity.value, 10);
                item.quantity = Math.max(1, Math.min(Number.isFinite(value) ? value : 1, Number(quantity.max)));
                renderLines();
            });
            quantityCell.append(quantity);
            const subtotal = document.createElement('td');
            subtotal.className = 'money';
            const lineGrossCents = Math.round(item.price * 100) * item.quantity;
            const lineDiscountCents = Math.round(lineGrossCents * Number(item.discount_percent || 0) / 100);
            subtotal.textContent = `Rp ${money((lineGrossCents - lineDiscountCents) / 100)}`;
            const removeCell = document.createElement('td');
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'remove-btn';
            remove.setAttribute('aria-label', `Hapus ${item.name}`);
            remove.textContent = '×';
            remove.addEventListener('click', () => {
                items.splice(index, 1);
                renderLines();
            });
            removeCell.append(remove);
            row.append(identity, typeCell, unitPrice, discountCell, quantityCell, subtotal, removeCell);
            const typeInput = document.createElement('input');
            typeInput.type = 'hidden';
            typeInput.name = `items[${index}][type]`;
            typeInput.value = item.type;
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = `items[${index}][id]`;
            idInput.value = String(item.id);
            const quantityInput = document.createElement('input');
            quantityInput.type = 'hidden';
            quantityInput.name = `items[${index}][quantity]`;
            quantityInput.value = String(item.quantity);
            const discountInput = document.createElement('input');
            discountInput.type = 'hidden';
            discountInput.name = `items[${index}][discount_percent]`;
            discountInput.value = String(item.discount_percent ?? 0);
            row.append(typeInput, idInput, quantityInput, discountInput);
            linesBody.append(row);
        });

        document.getElementById('itemCount').textContent = `${items.length} item`;
        document.getElementById('summaryCount').textContent = String(items.reduce((sum, item) => sum + item.quantity, 0));
        document.getElementById('subtotalLabel').textContent = `Rp ${money(grossCents() / 100)}`;
        document.getElementById('discountLabel').textContent = `Rp ${money(discountCents() / 100)}`;
        document.getElementById('totalLabel').textContent = `Rp ${money(totalCents() / 100)}`;
        finishButton.disabled = !draftId || items.length === 0;
        document.getElementById('paymentTotal').textContent = `Rp ${money(totalCents() / 100)}`;
        updatePaymentSummary();
        if (shouldSave) scheduleDraftSave();
    }

    function updatePaymentSummary() {
        const paid = Math.round((Number.parseFloat(amountPaid.value) || 0) * 100);
        const total = totalCents();
        const method = paymentMethod.value;
        const credit = method === 'credit';
        const difference = document.getElementById('paymentDifference');
        document.getElementById('paymentDifferenceTitle').textContent = credit ? 'Sisa piutang' : 'Kembalian';
        difference.dataset.kind = credit ? 'due' : 'change';
        document.getElementById('changeLabel').textContent = `Rp ${money((credit ? Math.max(0, total - paid) : Math.max(0, paid - total)) / 100)}`;
    }

    function draftBody() {
        return {
            customer_id: customerSelect.value || null,
            customer_name: document.getElementById('customerName').value,
            customer_phone: document.getElementById('customerPhone').value,
            vehicle_plate: document.getElementById('vehiclePlate').value,
            vehicle_model: document.getElementById('vehicleModel').value,
            notes: document.getElementById('saleNotes').value,
            items: items.map((item) => ({
                type: item.type,
                id: item.id,
                quantity: item.quantity,
                discount_percent: item.discount_percent ?? 0,
            })),
        };
    }

    function scheduleDraftSave() {
        if (!draftId && !items.length) return;
        clearTimeout(saveTimer);
        saveTimer = setTimeout(() => {
            saveQueued = true;
            saveDraft();
        }, 450);
    }

    async function saveDraft() {
        clearTimeout(saveTimer);
        if (saving) {
            saveQueued = true;
            return savePromise;
        }
        if (!draftId && !items.length) return false;

        saving = true;
        savePromise = (async () => {
            do {
                saveQueued = false;
                setDraftState('saving', 'Menyimpan Draft...');
                const url = draftId ? `${form.dataset.draftBase}/${draftId}` : form.dataset.createUrl;
                const response = await fetch(url, {
                    method: draftId ? 'PUT' : 'POST',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify(draftBody()),
                });
                const data = await response.json();
                if (!response.ok) {
                    const firstError = Object.values(data.errors || {})[0]?.[0];
                    throw new Error(firstError || data.message || 'Draft gagal disimpan.');
                }

                draftId = String(data.id);
                form.dataset.draftId = draftId;
                setDraftState('saved', 'Draft tersimpan otomatis', data.number);
                let catalogChanged = false;
                data.items.forEach((saved) => {
                    const current = items.find((item) => item.type === saved.type && Number(item.id) === Number(saved.id));
                    if (current) {
                        catalogChanged ||= current.price !== saved.price;
                        current.price = saved.price;
                        current.stock = saved.stock;
                        current.unit = saved.unit;
                    }
                });
                if (catalogChanged) renderLines(false);
                finishButton.disabled = items.length === 0;
            } while (saveQueued);

            return true;
        })().catch((error) => {
            setDraftState('error', error.message);
            return false;
        }).finally(() => {
            saving = false;
        });

        return savePromise;
    }

    amountPaid.addEventListener('input', () => {
        paymentError.hidden = true;
        updatePaymentSummary();
    });
    paymentMethod.addEventListener('change', () => {
        amountPaid.value = paymentMethod.value === 'credit' ? '0' : (totalCents() / 100).toFixed(2);
        paymentError.hidden = true;
        updatePaymentSummary();
    });
    finishButton.addEventListener('click', async () => {
        finishButton.disabled = true;
        const saved = await saveDraft();
        if (saved && draftId && items.length) {
            paymentMethod.value = 'cash';
            amountPaid.value = (totalCents() / 100).toFixed(2);
            paymentError.hidden = true;
            updatePaymentSummary();
            paymentDialog.showModal();
        }
        finishButton.disabled = !draftId || items.length === 0;
    });
    document.getElementById('closePayment').addEventListener('click', () => paymentDialog.close());
    document.getElementById('cancelPayment').addEventListener('click', () => paymentDialog.close());
    paymentForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!draftId) return;
        confirmPayment.disabled = true;
        paymentError.hidden = true;
        try {
            const response = await fetch(`${form.dataset.draftBase}/${draftId}/finish`, {
                method: 'POST',
                headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ payment_method: paymentMethod.value, paid: amountPaid.value }),
            });
            const data = await response.json();
            if (!response.ok) {
                const firstError = Object.values(data.errors || {})[0]?.[0];
                throw new Error(firstError || data.message || 'Transaksi belum dapat diselesaikan.');
            }
            window.location.assign(data.redirect);
        } catch (error) {
            paymentError.textContent = error.message;
            paymentError.hidden = false;
        } finally {
            confirmPayment.disabled = false;
        }
    });
    customerSelect.addEventListener('change', () => {
        const selected = customerSelect.selectedOptions[0];
        if (customerSelect.value) {
            document.getElementById('customerName').value = selected.dataset.name;
            document.getElementById('customerPhone').value = selected.dataset.phone || '';
        }
        scheduleDraftSave();
    });
    ['customerName', 'customerPhone'].forEach((id) => {
        document.getElementById(id).addEventListener('input', () => {
            customerSelect.value = '';
            scheduleDraftSave();
        });
    });
    ['vehiclePlate', 'vehicleModel', 'saleNotes'].forEach((id) => {
        document.getElementById(id).addEventListener('input', scheduleDraftSave);
    });
    form.addEventListener('submit', (event) => event.preventDefault());

    if (draftId) setDraftState('saved', 'Draft tersimpan otomatis', draftNumber.replace('Nomor transaksi ', ''));
    renderLines(false);
    updatePaymentSummary();
    if (new URLSearchParams(window.location.search).get('action') === 'payment' && draftId && items.length) {
        finishButton.click();
    }
</script>
</body>
</html>