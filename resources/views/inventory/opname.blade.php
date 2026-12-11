<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Stok Opname | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--red:#b8453d}
        *{box-sizing:border-box}
        body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}
        button,input,select{font:inherit}
        button{cursor:pointer}
        a{color:inherit;text-decoration:none}
        .sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5;overflow:auto}
        .brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}
        .sidebar-menus{display:grid;gap:8px}
        .nav-group-toggle{width:100%;display:flex;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em}
        .nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}
        .nav-submenu{padding-left:7px}
        .nav-link{height:38px;padding:0 11px;display:flex;align-items:center;gap:9px;color:#b8c5bd;border-radius:7px;margin-bottom:2px;font-size:14px}
        .nav-link.active,.nav-link:hover{background:#2c4239;color:#fff}
        .nav-submenu form{margin:0}
        .nav-submenu form button{width:100%;border:0;background:transparent;text-align:left}
        .side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px}
        .side-bottom strong{display:block;color:#ecf0ea;font-size:13px}
        .workspace{margin-left:238px;padding:0 38px 140px;max-width:1600px}
        .topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}
        .crumb{color:var(--muted);font-size:13px}
        .user{display:flex;align-items:center;gap:10px;font-size:13px}
        .avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700;color:var(--ink)}
        .page-head{display:flex;align-items:flex-end;justify-content:space-between;padding:27px 0 23px}
        .eyebrow{font-size:11px;color:var(--green);font-weight:700;text-transform:uppercase;margin-bottom:6px}
        .page-head h1{font:600 27px 'Space Grotesk',sans-serif;margin:0}
        .page-head p{margin:6px 0 0;color:var(--muted);font-size:13px}
        .actions{display:flex;gap:10px}
        .wrap{max-width:900px}
        .card{background:#fff;border:1px solid #e4e9e5;border-radius:16px;padding:20px;margin-bottom:16px;box-shadow:0 6px 22px rgba(20,40,33,.05)}
        .card h2{font:600 20px 'Space Grotesk',sans-serif;margin:0 0 5px}
        .card .muted{color:#75817c;font-size:13px;margin:0 0 14px;line-height:1.6}
        .banner{padding:13px 15px;border-radius:12px;margin-bottom:16px;font-size:14px;line-height:1.6}
        .banner.warn{background:#fff0d6;color:#8f4e29;border:1px solid #f3ddb8}
        .banner.ok{background:#e4f2e9;color:#205d43;border:1px solid #c8e6d2}
        .banner.error{background:#fbe9e7;color:#a64038;border:1px solid #f2cfc9}
        .banner a{font-weight:700;text-decoration:underline}
        label{display:block;font-size:13px;font-weight:700;color:#526158;margin:0 0 7px}
        input,select{width:100%;min-height:52px;border:1px solid #e4e9e5;border-radius:11px;padding:0 14px;font-size:17px;background:#fff;color:#172522}
        input:focus,select:focus{outline:none;border-color:#176d52;box-shadow:0 0 0 3px rgba(23,109,82,.13)}
        .field{margin-bottom:15px}
        .grid{display:grid;grid-template-columns:1fr;gap:13px}
        @media(min-width:640px){.grid{grid-template-columns:1fr 1fr}}
        .search-box{position:relative}
        .search-box input{font-size:19px;min-height:58px;padding-left:48px}
        .search-box .search-icon{position:absolute;left:15px;top:50%;transform:translateY(-50%);color:#8a9790;width:20px;height:20px}
        .results{list-style:none;margin:10px 0 0;padding:0;border-top:1px solid #eef1ee}
        .results li{border-bottom:1px solid #eef1ee}
        .results button{width:100%;display:flex;flex-direction:column;align-items:flex-start;gap:2px;background:transparent;border:0;padding:13px 10px;text-align:left;color:#172522;border-radius:8px}
        .results button:hover{background:#f1f6f2}
        .results .sku{font-size:13px;color:#176d52;font-weight:700}
        .results .nm{font-size:16px;font-weight:600}
        .results .sub{font-size:12px;color:#75817c}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:52px;padding:0 18px;border-radius:11px;border:1px solid #e4e9e5;background:#fff;color:#172522;font-weight:700;font-size:15px}
        .btn:hover{border-color:#9caca3}
        .btn-primary{background:#176d52;border-color:#176d52;color:#fff}
        .btn-primary:hover{background:#10573f;border-color:#10573f}
        .btn-block{width:100%}
        .btn-quiet{background:transparent;border-color:transparent;color:#176d52}
        .divider{border:0;border-top:1px solid #eef1ee;margin:16px 0}
        .part-summary{background:#f1f6f2;border:1px solid #dbe7de;border-radius:12px;padding:13px 15px;margin-bottom:15px}
        .part-summary .sku{font-size:13px;color:#176d52;font-weight:700}
        .part-summary .nm{font-size:17px;font-weight:700}
        .part-summary .sub{font-size:13px;color:#75817c;margin-top:3px}
        .badge{display:inline-block;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:700}
        .badge.done{background:#e4f2e9;color:#205d43}
        .badge.todo{background:#fff0d6;color:#8f4e29}
        .draft-empty{padding:22px 10px;text-align:center;color:#8a9790;font-size:14px}
        .draft-item{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:13px 0;border-bottom:1px solid #eef1ee}
        .draft-item:last-child{border-bottom:0}
        .draft-item .meta{min-width:0}
        .draft-item .nm{font-weight:700;font-size:15px}
        .draft-item .sub{font-size:12px;color:#75817c;margin-top:2px}
        .draft-item .qty{font-weight:700;color:#176d52;white-space:nowrap;font-size:15px}
        .icon-del{width:42px;height:42px;border:0;border-radius:10px;background:#fbe9e7;color:#b8453d;display:grid;place-items:center;flex:none}
        .icon-del svg{width:18px;height:18px}
        .counter{font-size:13px;color:#75817c;font-weight:600}
        .save-bar{position:fixed;left:238px;right:0;bottom:0;z-index:15;background:rgba(245,247,243,.96);border-top:1px solid #e4e9e5;padding:12px 38px}
        .save-bar .inner{max-width:900px;display:flex;align-items:center;gap:12px}
        .save-bar .count{font-size:14px;color:#172522;font-weight:700;white-space:nowrap}
        .modal{border:0;border-radius:14px;padding:0;max-width:520px;width:calc(100vw - 32px);box-shadow:0 24px 60px rgba(20,40,33,.25);background:#fff}
        .modal::backdrop{background:rgba(20,40,33,.45)}
        .modal-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;padding:18px 20px 14px;border-bottom:1px solid #eef1ee}
        .modal-head h2{font:600 18px 'Space Grotesk',sans-serif;margin:0}
        .modal-head p{color:var(--muted);font-size:12px;margin:4px 0 0}
        .modal-body{padding:16px 20px 20px}
        .icon-btn{width:34px;height:34px;border:1px solid #e4e9e5;border-radius:8px;background:#fff;display:grid;place-items:center;flex:none}
        .icon-btn svg{width:16px;height:16px}
        .modal .results{max-height:52vh;overflow:auto}
        @media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 120px}.page-head{align-items:flex-start;flex-direction:column;padding:22px 0 16px}.save-bar{left:0;padding:12px 16px}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="workspace">
<header class="topbar"><span class="crumb">Bengkel / Transaksi / Stok Opname</span><div class="user"><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div></header>
<section class="page-head"><div><div class="eyebrow">Penyesuaian persediaan</div><h1>Stok Opname</h1><p>Masukkan stok fisik; sistem menghitung selisih dari stok komputer.</p></div><div class="actions"><a class="btn" href="{{ route('inventory.index') }}">← Persediaan</a></div></section>
<div class="wrap">
    @if (session('success'))<div class="banner ok" id="opnameSuccess" role="status">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="banner error" role="alert">{{ session('error') }}</div>@endif
    @if ($errors->any())<div class="banner error" role="alert">{{ $errors->first() }}</div>@endif
    @unless ($accountingEnabled)
        <div class="banner warn" role="status"><strong>Akuntansi belum dimulai.</strong> <a href="{{ route('accounting.setup') }}">Atur tanggal mulai pembukuan</a> terlebih dahulu agar stok opname dicatat sebagai saldo awal (FIFO + jurnal).</div>
    @else
        <div class="banner ok" role="status">Setiap entri dicatat sebagai <strong>saldo awal</strong>: membentuk layer biaya FIFO dan jurnal persediaan.</div>
    @endunless
    @if ($drafts->isNotEmpty())
    <section class="card">
        <h2>Draft tersimpan</h2>
        <p class="muted">Lanjutkan hitung fisik yang belum selesai, atau proses langsung sebagai penyesuaian stok.</p>
        @foreach ($drafts as $savedDraft)
        <div class="draft-item">
            <div class="meta">
                <div class="nm">Draft {{ $savedDraft->created_at->format('d/m/Y H:i') }}</div>
                <div class="sub">{{ count($savedDraft->lines) }} barang · {{ implode(', ', array_slice(array_map(fn ($line) => $line['sku'] ?? ($line['name'] ?? '?'), $savedDraft->lines), 0, 3)) }}{{ count($savedDraft->lines) > 3 ? ', …' : '' }}</div>
            </div>
            <div style="display:flex;gap:8px;align-items:center;flex:none">
                <a class="btn" style="min-height:0;padding:8px 12px;font-size:12px" href="{{ route('inventory.opname', ['draft' => $savedDraft->id]) }}">Lanjutkan</a>
                <form method="POST" action="{{ route('inventory.opname-drafts.process', $savedDraft) }}" onsubmit="return confirm('Proses draft ini sebagai penyesuaian stok?')" style="margin:0">@csrf<button class="btn btn-primary" style="min-height:0;padding:8px 12px;font-size:12px" type="submit">Proses</button></form>
                <form method="POST" action="{{ route('inventory.opname-drafts.destroy', $savedDraft) }}" onsubmit="return confirm('Hapus draft ini?')" style="margin:0">@csrf @method('DELETE')<button class="btn" style="min-height:0;padding:8px 12px;font-size:12px" type="submit">Hapus</button></form>
            </div>
        </div>
        @endforeach
    </section>
    @endif
    <section class="card">
        <h2>Cari barang</h2>
        <p class="muted">Scan barcode atau ketik SKU / nama barang, lalu masukkan jumlah stok fisik. Sistem akan menghitung selisih terhadap stok komputer.</p>
        <div class="search-box">
            <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
            <input type="search" id="searchInput" placeholder="Ketik SKU atau nama barang…" autocomplete="off" autofocus>
        </div>
        <ul class="results" id="results" hidden></ul>
    </section>

    <section class="card" id="existingPanel" hidden>
        <h2>Masukkan jumlah fisik</h2>
        <div class="part-summary" id="existingSummary"></div>
        <div class="grid">
            <div class="field"><label for="existingQty">Jumlah fisik (hasil hitung) *</label><input type="number" id="existingQty" min="0" step="1" inputmode="numeric" placeholder="0"></div>
            <div class="field"><label for="existingCost">Harga pokok / unit (Rp) *</label><input type="number" id="existingCost" min="0" step="0.01" inputmode="decimal" placeholder="0"></div>
        </div>
        <div style="display:flex;gap:10px;justify-content:flex-end"><button class="btn btn-quiet" type="button" id="existingCancel">Batal</button><button class="btn btn-primary" type="button" id="existingAdd">Tambah ke daftar</button></div>
    </section>

    <section class="card" id="newPanel" hidden>
        <h2>Master barang baru</h2>
        <p class="muted">Barang belum ada di master. Lengkapi komponennya, lalu jumlah fisik hasil hitung.</p>
        <div class="grid">
            <div class="field"><label for="newSku">SKU / Kode barang *</label><div style="display:flex;gap:8px"><input id="newSku" maxlength="80" placeholder="Contoh: FILTER-002" style="flex:1;min-width:0"><button class="btn" type="button" id="newSkuSearch" style="flex:none">Cari master</button></div></div>
            <div class="field"><label for="newName">Nama barang *</label><input id="newName" maxlength="160" placeholder="Contoh: Filter udara"></div>
            <div class="field"><label for="newUnit">Satuan *</label><input id="newUnit" maxlength="24" value="pcs"></div>
            <div class="field"><label for="newExtraUnitName">Satuan tambahan (opsional)</label><input id="newExtraUnitName" maxlength="24" placeholder="Contoh: box"></div>
            <div class="field"><label for="newExtraUnitConversion">Isi per satuan tambahan</label><input id="newExtraUnitConversion" type="number" min="1" step="1" inputmode="numeric" placeholder="Contoh: 12"></div>
            <div class="field"><label for="newCategorySelect">Kategori</label><select id="newCategorySelect"><option value="">Tanpa kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach<option value="__new__">＋ Kategori baru…</option></select><input id="newCategoryText" maxlength="100" placeholder="Nama kategori baru" style="margin-top:8px" hidden></div>
            <div class="field"><label for="newBrandSelect">Merek</label><select id="newBrandSelect"><option value="">Tanpa merek</option>@foreach ($brands as $brand)<option value="{{ $brand->id }}">{{ $brand->name }}</option>@endforeach<option value="__new__">＋ Merek baru…</option></select><input id="newBrandText" maxlength="100" placeholder="Nama merek baru" style="margin-top:8px" hidden></div>
            <div class="field"><label for="newSupplier">Pemasok</label><select id="newSupplier"><option value="">Tanpa pemasok</option>@foreach ($suppliers as $supplier)<option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach</select></div>
            <div class="field"><label for="newPurchase">Harga pokok / unit (Rp) *</label><input id="newPurchase" type="number" min="0" step="100" inputmode="decimal" placeholder="0"></div>
            <div class="field"><label for="newSelling">Harga jual (Rp)</label><input id="newSelling" type="number" min="0" step="100" inputmode="decimal" placeholder="0"></div>
            <div class="field"><label for="newMinimum">Stok minimum</label><input id="newMinimum" type="number" min="0" step="1" value="0" inputmode="numeric"></div>
            <div class="field"><label for="newLocation">Lokasi penyimpanan</label><input id="newLocation" maxlength="120" placeholder="Contoh: Rak B-03"></div>
            <div class="field"><label for="newQty">Jumlah fisik (hasil hitung) *</label><input id="newQty" type="number" min="0" step="1" inputmode="numeric" placeholder="0"></div>
        </div>
        <div style="display:flex;gap:10px;justify-content:flex-end"><button class="btn btn-quiet" type="button" id="newCancel">Batal</button><button class="btn btn-primary" type="button" id="newAdd">Tambah master + ke daftar</button></div>
    </section>

    <section class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px"><h2 style="margin:0">Daftar hitung sesi ini</h2><span style="display:flex;align-items:center;gap:12px"><span class="counter" id="draftCount">0 barang</span><button id="clearDraft" type="button" class="btn btn-quiet" style="min-height:0;padding:4px 8px;font-size:12px" hidden>Hapus semua</button></span></div>
        <p class="muted">Barang yang sudah dihitung. Simpan untuk menyesuaikan stok sistem dengan jumlah fisik.</p>
        <div id="draftList"><div class="draft-empty">Belum ada barang dihitung.</div></div>
    </section>

    <div class="save-bar">
        <div class="inner">
            <span class="count" id="saveCount">0 barang</span>
            <form id="opnameForm" method="POST" action="{{ route('inventory.opname.store') }}" style="flex:1;display:flex;gap:8px;margin:0">@csrf @if ($draft)<input type="hidden" name="draft_id" value="{{ $draft->id }}">@endif <div id="linesContainer"></div><button class="btn" type="submit" name="intent" value="draft" id="draftBtn" disabled>Simpan Draft</button><button class="btn btn-primary" type="submit" name="intent" value="post" id="saveBtn" disabled>Proses opname</button></form>
        </div>
    </div>
</div>
</main>
<dialog class="modal" id="masterSearchDialog">
    <div class="modal-head"><div><h2>Cari master barang</h2><p>Periksa apakah barang sudah terdaftar di master beserta stoknya.</p></div><button class="icon-btn" type="button" data-close aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg></button></div>
    <div class="modal-body">
        <div class="search-box"><svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg><input type="search" id="masterSearchInput" placeholder="Ketik SKU atau nama barang…" autocomplete="off"></div>
        <ul class="results" id="masterResults" hidden></ul>
    </div>
</dialog>
<script>
    const parts = @json($parts);
    const state = { lines: [] };
    let selectedPartId = null;

    const $ = (id) => document.getElementById(id);
    const fmt = (n) => new Intl.NumberFormat('id-ID').format(n || 0);
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    const searchInput = $('searchInput');
    const results = $('results');
    searchInput.addEventListener('input', () => renderResults(searchInput.value.trim()));
    searchInput.addEventListener('keydown', (e) => {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        const q = searchInput.value.trim().toLowerCase();
        if (!q) return;
        const exact = parts.find(p => (p.sku || '').toLowerCase() === q) || parts.find(p => (p.name || '').toLowerCase() === q);
        if (exact) { selectPart(exact.id); return; }
        const visible = parts.filter(p => (p.sku || '').toLowerCase().includes(q) || (p.name || '').toLowerCase().includes(q));
        if (visible.length === 1) selectPart(visible[0].id);
    });

    function renderResults(query) {
        results.innerHTML = '';
        if (!query) { results.hidden = true; return; }
        const q = query.toLowerCase();
        const matches = parts.filter(p => (p.sku || '').toLowerCase().includes(q) || (p.name || '').toLowerCase().includes(q)).slice(0, 8);
        matches.forEach(p => {
            const li = document.createElement('li');
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.innerHTML = '<span class="sku">' + esc(p.sku) + (p.fifo_opening_confirmed ? ' · ✓ sudah dikonfirmasi' : '') + '</span><span class="nm">' + esc(p.name) + '</span><span class="sub">Stok tercatat: ' + p.stock + ' ' + esc(p.unit) + '</span>';
            btn.addEventListener('click', () => selectPart(p.id));
            li.appendChild(btn);
            results.appendChild(li);
        });
        const li = document.createElement('li');
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.innerHTML = '<span class="nm">＋ Buat master baru: "' + esc(query) + '"</span>';
        btn.addEventListener('click', () => openNewMaster(query));
        li.appendChild(btn);
        results.appendChild(li);
        results.hidden = false;
    }

    const masterSearchDialog = $('masterSearchDialog');
    const masterSearchInput = $('masterSearchInput');
    const masterResults = $('masterResults');
    $('newSkuSearch').addEventListener('click', () => {
        masterSearchInput.value = $('newSku').value.trim();
        masterSearchDialog.showModal();
        renderMasterResults(masterSearchInput.value.trim());
        masterSearchInput.focus();
    });
    masterSearchDialog.querySelectorAll('[data-close]').forEach((btn) => btn.addEventListener('click', () => masterSearchDialog.close()));
    masterSearchInput.addEventListener('input', () => renderMasterResults(masterSearchInput.value.trim()));
    masterSearchInput.addEventListener('keydown', (e) => {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        const q = masterSearchInput.value.trim().toLowerCase();
        if (!q) return;
        const exact = parts.find(p => (p.sku || '').toLowerCase() === q) || parts.find(p => (p.name || '').toLowerCase() === q);
        if (exact) { masterSearchDialog.close(); selectPart(exact.id); return; }
        const visible = parts.filter(p => (p.sku || '').toLowerCase().includes(q) || (p.name || '').toLowerCase().includes(q));
        if (visible.length === 1) { masterSearchDialog.close(); selectPart(visible[0].id); }
    });

    function renderMasterResults(query) {
        masterResults.innerHTML = '';
        if (!query) { masterResults.hidden = true; return; }
        const q = query.toLowerCase();
        const matches = parts.filter(p => (p.sku || '').toLowerCase().includes(q) || (p.name || '').toLowerCase().includes(q)).slice(0, 25);
        if (!matches.length) {
            masterResults.hidden = false;
            masterResults.innerHTML = '<li><div class="draft-empty">Tidak ada master barang yang cocok.</div></li>';
            return;
        }
        matches.forEach(p => {
            const li = document.createElement('li');
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.innerHTML = '<span class="sku">' + esc(p.sku) + '</span><span class="nm">' + esc(p.name) + '</span><span class="sub">Stok: ' + p.stock + ' ' + esc(p.unit) + '</span>';
            btn.addEventListener('click', () => { masterSearchDialog.close(); selectPart(p.id); });
            li.appendChild(btn);
            masterResults.appendChild(li);
        });
        masterResults.hidden = false;
    }

    function selectPart(id) {
        selectedPartId = String(id);
        const p = parts.find(x => String(x.id) === String(id));
        if (!p) return;
        $('existingSummary').innerHTML = '<span class="sku">' + esc(p.sku) + '</span> <span class="badge ' + (p.fifo_opening_confirmed ? 'done' : 'todo') + '">' + (p.fifo_opening_confirmed ? 'sudah dikonfirmasi' : 'belum dikonfirmasi') + '</span><div class="nm">' + esc(p.name) + '</div><div class="sub">Stok tercatat: ' + p.stock + ' ' + esc(p.unit) + ' · Harga pokok master: Rp ' + fmt(parseFloat(p.purchase_price) || 0) + '</div>';
        $('existingQty').value = '';
        $('existingCost').value = parseFloat(p.purchase_price) || 0;
        $('newPanel').hidden = true;
        $('existingPanel').hidden = false;
        $('existingQty').focus();
    }

    $('existingAdd').addEventListener('click', () => {
        const qty = parseInt($('existingQty').value, 10);
        const cost = parseFloat($('existingCost').value);
        if (isNaN(qty) || qty < 0) { alert('Masukkan jumlah fisik yang benar.'); return; }
        if (isNaN(cost) || cost <= 0) { alert('Harga pokok harus lebih dari nol untuk saldo awal.'); return; }
        const p = parts.find(x => String(x.id) === String(selectedPartId));
        addLine({ part_id: String(p.id), quantity: qty, unit_cost: cost, sku: p.sku, name: p.name, unit: p.unit });
    });
    $('existingCancel').addEventListener('click', () => { $('existingPanel').hidden = true; });
    ['existingQty', 'existingCost'].forEach(id => $(id).addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); $('existingAdd').click(); } }));

    function openNewMaster(sku) {
        $('existingPanel').hidden = true;
        $('newPanel').hidden = false;
        $('newSku').value = sku || '';
        $('newName').value = '';
        $('newUnit').value = 'pcs';
        $('newExtraUnitName').value = '';
        $('newExtraUnitConversion').value = '';
        $('newCategorySelect').value = '';
        $('newCategoryText').hidden = true;
        $('newBrandSelect').value = '';
        $('newBrandText').hidden = true;
        $('newSupplier').value = '';
        $('newPurchase').value = '';
        $('newSelling').value = '';
        $('newMinimum').value = 0;
        $('newLocation').value = '';
        $('newQty').value = '';
        (sku ? $('newName') : $('newSku')).focus();
    }

    $('newCategorySelect').addEventListener('change', (e) => { $('newCategoryText').hidden = e.target.value !== '__new__'; });
    $('newBrandSelect').addEventListener('change', (e) => { $('newBrandText').hidden = e.target.value !== '__new__'; });

    $('newAdd').addEventListener('click', () => {
        const sku = $('newSku').value.trim();
        const name = $('newName').value.trim();
        const qty = parseInt($('newQty').value, 10);
        const cost = parseFloat($('newPurchase').value);
        if (!sku || !name) { alert('SKU dan nama barang wajib diisi.'); return; }
        if (isNaN(qty) || qty < 0) { alert('Masukkan jumlah fisik yang benar.'); return; }
        if (isNaN(cost) || cost <= 0) { alert('Harga pokok harus lebih dari nol untuk saldo awal.'); return; }
        const cat = $('newCategorySelect').value;
        const brd = $('newBrandSelect').value;
        addLine({
            part_id: null, quantity: qty, unit_cost: cost, sku, name,
            unit: $('newUnit').value.trim() || 'pcs',
            extra_unit_name: $('newExtraUnitName').value.trim(),
            extra_unit_conversion: parseInt($('newExtraUnitConversion').value, 10) || null,
            category_id: (cat && cat !== '__new__') ? cat : null,
            new_category: cat === '__new__' ? $('newCategoryText').value.trim() : null,
            brand_id: (brd && brd !== '__new__') ? brd : null,
            new_brand: brd === '__new__' ? $('newBrandText').value.trim() : null,
            supplier_id: $('newSupplier').value || null,
            purchase_price: cost,
            selling_price: parseFloat($('newSelling').value) || 0,
            minimum_stock: parseInt($('newMinimum').value, 10) || 0,
            location: $('newLocation').value.trim(),
        });
    });
    $('newCancel').addEventListener('click', () => { $('newPanel').hidden = true; });

    function lineKey(line) { return line.part_id ? ('p' + line.part_id) : ('n' + line.sku.toUpperCase()); }

    function addLine(line) {
        const key = lineKey(line);
        state.lines = state.lines.filter(l => lineKey(l) !== key);
        state.lines.push(line);
        renderDraft();
        $('existingPanel').hidden = true;
        $('newPanel').hidden = true;
        searchInput.value = '';
        results.hidden = true;
        searchInput.focus();
    }

    function removeLine(key) {
        state.lines = state.lines.filter(l => lineKey(l) !== key);
        renderDraft();
    }

    function renderDraft() {
        const list = $('draftList');
        if (!state.lines.length) {
            list.innerHTML = '<div class="draft-empty">Belum ada barang dihitung.</div>';
        } else {
            list.innerHTML = state.lines.map(line => {
                const key = lineKey(line);
                const qtyLabel = line.quantity + ' ' + esc(line.unit);
                const badge = line.part_id ? '' : '<span class="badge todo">baru</span>';
                return '<div class="draft-item"><div class="meta"><div class="nm">' + esc(line.sku) + ' · ' + esc(line.name) + ' ' + badge + '</div><div class="sub">Jumlah fisik ' + qtyLabel + ' · Harga pokok Rp ' + fmt(parseFloat(line.unit_cost)) + '</div></div><div class="qty">' + qtyLabel + '</div><button class="icon-del" type="button" data-remove="' + key + '" aria-label="Hapus ' + esc(line.name) + '"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg></button></div>';
            }).join('');
            list.querySelectorAll('[data-remove]').forEach(b => b.addEventListener('click', () => removeLine(b.dataset.remove)));
        }
        const label = state.lines.length + ' barang';
        $('draftCount').textContent = label;
        $('saveCount').textContent = label;
        $('clearDraft').hidden = state.lines.length === 0;
        renderHidden();
        persistDraft();
    }

    function renderHidden() {
        const container = $('linesContainer');
        container.innerHTML = '';
        const keys = ['part_id','quantity','unit_cost','sku','name','unit','extra_unit_name','extra_unit_conversion','category_id','new_category','brand_id','new_brand','supplier_id','purchase_price','selling_price','minimum_stock','location'];
        state.lines.forEach((line, i) => {
            keys.forEach(k => {
                const v = line[k];
                if (v === undefined || v === null || v === '') return;
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = 'lines[' + i + '][' + k + ']';
                inp.value = v;
                container.appendChild(inp);
            });
        });
        $('saveBtn').disabled = state.lines.length === 0;
        $('draftBtn').disabled = state.lines.length === 0;
    }

    function persistDraft() {
        try { localStorage.setItem('opname.draft', JSON.stringify(state.lines)); } catch (e) {}
    }
    function clearDraftStorage() {
        try { localStorage.removeItem('opname.draft'); } catch (e) {}
    }

    $('clearDraft').addEventListener('click', () => {
        if (state.lines.length && confirm('Hapus semua entri pada daftar hitung?')) {
            state.lines = [];
            renderDraft();
        }
    });

    const serverDraftLines = @json($draft ? $draft->lines : null);
    if (!document.getElementById('opnameSuccess')) {
        if (Array.isArray(serverDraftLines)) {
            state.lines = serverDraftLines;
            clearDraftStorage();
        } else {
            try {
                const saved = JSON.parse(localStorage.getItem('opname.draft') || '[]');
                if (Array.isArray(saved)) {
                    const validIds = new Set(parts.map(p => String(p.id)));
                    state.lines = saved.filter(l => l && (l.part_id ? validIds.has(String(l.part_id)) : (l.sku && l.name)) && Number(l.quantity) >= 0);
                }
            } catch (e) {
                state.lines = [];
            }
        }
    } else {
        clearDraftStorage();
    }

    renderDraft();
</script>
<script>
    document.querySelectorAll('.nav-group-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            document.getElementById(toggle.getAttribute('aria-controls')).hidden = expanded;
        });
    });
</script>
@include('partials.menu-icons')
</body>
</html>
