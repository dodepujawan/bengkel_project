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
        <div class="banner warn" role="status"><strong>Akuntansi belum dimulai.</strong> <a href="{{ route('accounting.setup') }}">Atur tanggal mulai pembukuan</a> sebelum memproses penyesuaian stok.</div>
    @else
        <div class="banner ok" role="status">Opname hanya merekonsiliasi jumlah stok. Selisih kurang memakai FIFO dari layer tertua; surplus membuat layer baru memakai biaya pembelian posted terakhir. Harga jual barang tidak diubah.</div>
    @endunless
    <div class="banner warn" id="legacyDraftWarning" role="alert" hidden>Draft lama tidak memiliki snapshot stok yang aman untuk direkonsiliasi. Hapus entri lama, hitung ulang barang dari katalog, lalu simpan ulang draft.</div>
    @if ($drafts->isNotEmpty())
    <section class="card">
        <h2>Draft tersimpan</h2>
        <p class="muted">Lanjutkan hasil hitung yang stok sistemnya belum berubah, atau hitung ulang bila ada transaksi setelah draft dibuat.</p>
        @foreach ($drafts as $savedDraft)
        <div class="draft-item">
            <div class="meta">
                <div class="nm">Draft {{ $savedDraft->created_at->format('d/m/Y H:i') }}</div>
                <div class="sub">{{ count($savedDraft->lines) }} barang · {{ implode(', ', array_slice(array_map(fn ($line) => $line['sku'] ?? ($line['name'] ?? '?'), $savedDraft->lines), 0, 3)) }}{{ count($savedDraft->lines) > 3 ? ', …' : '' }}</div>
            </div>
            <div style="display:flex;gap:8px;align-items:center;flex:none">
                <a class="btn" style="min-height:0;padding:8px 12px;font-size:12px" href="{{ route('inventory.opname', ['draft' => $savedDraft->id]) }}">Lanjutkan</a>
                <form method="POST" action="{{ route('inventory.opname-drafts.process', $savedDraft) }}" onsubmit="return confirm('Proses draft rekonsiliasi stok ini?')" style="margin:0">@csrf<button class="btn btn-primary" style="min-height:0;padding:8px 12px;font-size:12px" type="submit">Proses</button></form>
                <form method="POST" action="{{ route('inventory.opname-drafts.destroy', $savedDraft) }}" onsubmit="return confirm('Hapus draft ini?')" style="margin:0">@csrf @method('DELETE')<button class="btn" style="min-height:0;padding:8px 12px;font-size:12px" type="submit">Hapus</button></form>
            </div>
        </div>
        @endforeach
    </section>
    @endif
    <section class="card">
        <h2>Cari barang</h2>
        <p class="muted">Ketik minimal 2 karakter SKU atau nama barang. Barang harus sudah ada di master; master barang baru dibuat dari menu Persediaan.</p>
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
            <div class="field"><label for="existingQty">Jumlah fisik (hasil hitung) *</label><input type="text" id="existingQty" inputmode="numeric" pattern="[0-9]*" maxlength="10" autocomplete="off" placeholder="Contoh: 12"></div>
            <div class="field" id="fallbackCostField" hidden><label for="fallbackCost">Biaya fallback per unit (Rp) *</label><input type="text" id="fallbackCost" inputmode="decimal" autocomplete="off" placeholder="Hanya untuk surplus tanpa riwayat pembelian"><span class="form-help">Barang ini belum memiliki pembelian posted. Biaya ini hanya dipakai untuk layer surplus yang baru.</span></div>
        </div>
        <div style="display:flex;gap:10px;justify-content:flex-end"><button class="btn btn-quiet" type="button" id="existingCancel">Batal</button><button class="btn btn-primary" type="button" id="existingAdd">Tambah ke daftar</button></div>
    </section>

    <section class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px"><h2 style="margin:0">Daftar hitung sesi ini</h2><span style="display:flex;align-items:center;gap:12px"><span class="counter" id="draftCount">0 barang</span><button id="clearDraft" type="button" class="btn btn-quiet" style="min-height:0;padding:4px 8px;font-size:12px" hidden>Hapus semua</button></span></div>
        <p class="muted">Selisih nol tidak membuat mutasi atau jurnal. Selisih stok diposting bersama perubahan layer FIFO dan jurnal penyesuaian.</p>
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
<script>
    const state = { lines: [] };
    const $ = (id) => document.getElementById(id);
    const fmt = (n) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(n || 0);
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const searchInput = $('searchInput');
    const results = $('results');
    const searchUrl = @json(route('inventory.opname.catalog.search'));
    let selectedPart = null;
    let searchSequence = 0;
    let searchTimer;

    function normalizeDecimal(value) {
        const filtered = String(value).replace(/[^\d.,]/g, '');
        const separator = filtered.search(/[.,]/);
        if (separator < 0) return filtered;
        const integer = filtered.slice(0, separator).replace(/\D/g, '');
        const fraction = filtered.slice(separator + 1).replace(/\D/g, '').slice(0, 2);
        return (integer || '0') + (fraction ? '.' + fraction : '.');
    }

    function bindDigitInput(input) {
        input.addEventListener('input', () => {
            const caret = input.selectionStart ?? input.value.length;
            const value = input.value.replace(/\D/g, '');
            const nextCaret = input.value.slice(0, caret).replace(/\D/g, '').length;
            input.value = value;
            input.setSelectionRange(nextCaret, nextCaret);
        });
    }

    function bindDecimalInput(input) {
        input.addEventListener('input', () => {
            const caret = input.selectionStart ?? input.value.length;
            const value = normalizeDecimal(input.value);
            const nextCaret = normalizeDecimal(input.value.slice(0, caret)).length;
            input.value = value;
            input.setSelectionRange(nextCaret, nextCaret);
        });
        input.addEventListener('blur', () => {
            if (input.value.endsWith('.')) input.value = input.value.slice(0, -1);
        });
    }

    bindDigitInput($('existingQty'));
    bindDecimalInput($('fallbackCost'));

    async function searchParts(query) {
        const sequence = ++searchSequence;
        results.replaceChildren();
        if (query.length < 2) {
            results.hidden = false;
            const item = document.createElement('li');
            item.innerHTML = '<div class="draft-empty">Ketik minimal 2 karakter SKU atau nama barang.</div>';
            results.appendChild(item);
            return;
        }

        const item = document.createElement('li');
        item.innerHTML = '<div class="draft-empty">Mencari barang…</div>';
        results.appendChild(item);
        results.hidden = false;
        try {
            const response = await fetch(`${searchUrl}?search=${encodeURIComponent(query)}`, { headers: { Accept: 'application/json' } });
            if (!response.ok || sequence !== searchSequence) return;
            const { parts } = await response.json();
            results.replaceChildren();
            if (!parts.length) {
                const empty = document.createElement('li');
                empty.innerHTML = '<div class="draft-empty">Barang tidak ditemukan. Buat master barang dari menu Persediaan terlebih dahulu.</div>';
                results.appendChild(empty);
                return;
            }
            parts.forEach((part) => {
                const li = document.createElement('li');
                const button = document.createElement('button');
                button.type = 'button';
                button.innerHTML = '<span class="sku">' + esc(part.sku) + '</span><span class="nm">' + esc(part.name) + '</span><span class="sub">Stok sistem: ' + fmt(part.stock) + ' ' + esc(part.unit) + (part.latest_purchase_unit_cost ? ' · Biaya pembelian terakhir tersedia' : ' · Belum ada pembelian posted') + '</span>';
                button.addEventListener('click', () => selectPart(part));
                li.appendChild(button);
                results.appendChild(li);
            });
        } catch {
            if (sequence !== searchSequence) return;
            results.innerHTML = '<li><div class="draft-empty">Katalog gagal dimuat. Coba cari kembali.</div></li>';
        }
    }

    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimer);
        const query = searchInput.value.trim();
        if (!query) {
            searchSequence++;
            results.hidden = true;
            return;
        }
        searchTimer = setTimeout(() => searchParts(query), 250);
    });
    searchInput.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter') return;
        event.preventDefault();
        const firstResult = results.querySelector('button');
        if (firstResult && !results.hidden) firstResult.click();
    });

    function selectPart(part) {
        selectedPart = part;
        $('existingSummary').innerHTML = '<span class="sku">' + esc(part.sku) + '</span><div class="nm">' + esc(part.name) + '</div><div class="sub">Stok sistem: ' + fmt(part.stock) + ' ' + esc(part.unit) + (part.latest_purchase_unit_cost ? ' · Surplus memakai biaya pembelian posted terakhir.' : ' · Jika ada surplus, biaya fallback diperlukan karena belum ada riwayat pembelian posted.') + '</div>';
        $('existingQty').value = '';
        $('fallbackCost').value = '';
        $('fallbackCostField').hidden = true;
        $('existingPanel').hidden = false;
        results.hidden = true;
        searchInput.value = '';
        $('existingQty').focus();
    }

    function updateFallbackVisibility() {
        if (!selectedPart) return;
        const physical = Number($('existingQty').value);
        const requiresFallback = Number.isInteger(physical)
            && physical > Number(selectedPart.stock)
            && !selectedPart.latest_purchase_unit_cost;
        $('fallbackCostField').hidden = !requiresFallback;
    }

    $('existingQty').addEventListener('input', updateFallbackVisibility);
    $('existingAdd').addEventListener('click', () => {
        if (!selectedPart) return;
        const rawQuantity = $('existingQty').value;
        const quantity = Number(rawQuantity);
        if (!/^[0-9]+$/.test(rawQuantity) || !Number.isSafeInteger(quantity) || quantity > 4294967295) {
            alert('Jumlah fisik harus berupa angka bulat yang valid.');
            $('existingQty').focus();
            return;
        }

        const line = {
            part_id: String(selectedPart.id),
            system_stock: Number(selectedPart.stock),
            quantity,
            sku: selectedPart.sku,
            name: selectedPart.name,
            unit: selectedPart.unit,
            latest_purchase_unit_cost: selectedPart.latest_purchase_unit_cost,
        };
        if (quantity > Number(selectedPart.stock) && !selectedPart.latest_purchase_unit_cost) {
            const fallback = normalizeDecimal($('fallbackCost').value);
            if (!/^\d+(\.\d{1,2})?$/.test(fallback) || Number(fallback) <= 0) {
                alert('Isi biaya fallback yang valid untuk surplus barang tanpa riwayat pembelian.');
                $('fallbackCostField').hidden = false;
                $('fallbackCost').focus();
                return;
            }
            line.fallback_unit_cost = fallback;
        }
        addLine(line);
    });
    $('existingCancel').addEventListener('click', () => {
        selectedPart = null;
        $('existingPanel').hidden = true;
    });
    ['existingQty', 'fallbackCost'].forEach((id) => $(id).addEventListener('keydown', (event) => {
        if (event.key === 'Enter') { event.preventDefault(); $('existingAdd').click(); }
    }));

    function lineKey(line) { return 'p' + line.part_id; }
    function addLine(line) {
        state.lines = state.lines.filter((existing) => lineKey(existing) !== lineKey(line));
        state.lines.push(line);
        selectedPart = null;
        $('existingPanel').hidden = true;
        renderDraft();
        searchInput.focus();
    }
    function removeLine(key) {
        state.lines = state.lines.filter((line) => lineKey(line) !== key);
        renderDraft();
    }

    function renderDraft() {
        const list = $('draftList');
        if (!state.lines.length) {
            list.innerHTML = '<div class="draft-empty">Belum ada barang dihitung.</div>';
        } else {
            list.innerHTML = state.lines.map((line) => {
                const key = lineKey(line);
                const difference = Number(line.quantity) - Number(line.system_stock);
                const delta = difference > 0 ? `+${fmt(difference)}` : fmt(difference);
                const valuation = difference > 0
                    ? (line.latest_purchase_unit_cost ? 'biaya pembelian terakhir' : `biaya fallback Rp ${fmt(Number(line.fallback_unit_cost))}`)
                    : (difference < 0 ? 'biaya FIFO layer tertua' : 'tanpa penyesuaian nilai');
                return '<div class="draft-item"><div class="meta"><div class="nm">' + esc(line.sku) + ' · ' + esc(line.name) + '</div><div class="sub">Sistem ' + fmt(line.system_stock) + ' → fisik ' + fmt(line.quantity) + ' ' + esc(line.unit) + ' · Selisih ' + delta + ' · ' + valuation + '</div></div><div class="qty">' + fmt(line.quantity) + ' ' + esc(line.unit) + '</div><button class="icon-del" type="button" data-remove="' + key + '" aria-label="Hapus ' + esc(line.name) + '"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg></button></div>';
            }).join('');
            list.querySelectorAll('[data-remove]').forEach((button) => button.addEventListener('click', () => removeLine(button.dataset.remove)));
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
        container.replaceChildren();
        const keys = ['part_id', 'system_stock', 'quantity', 'fallback_unit_cost'];
        state.lines.forEach((line, index) => keys.forEach((key) => {
            if (line[key] === undefined || line[key] === null || line[key] === '') return;
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = `lines[${index}][${key}]`;
            input.value = line[key];
            container.appendChild(input);
        }));
        $('saveBtn').disabled = state.lines.length === 0;
        $('draftBtn').disabled = state.lines.length === 0;
    }

    function persistDraft() {
        try { localStorage.setItem('opname.draft', JSON.stringify(state.lines)); } catch {}
    }
    function clearDraftStorage() {
        try { localStorage.removeItem('opname.draft'); } catch {}
    }
    $('clearDraft').addEventListener('click', () => {
        if (state.lines.length && confirm('Hapus semua entri pada daftar hitung?')) {
            state.lines = [];
            renderDraft();
        }
    });

    const serverDraftLines = @json($draftLines);
    const validLine = (line) => line && line.part_id && line.system_stock !== undefined && Number.isInteger(Number(line.system_stock)) && Number.isInteger(Number(line.quantity)) && Number(line.quantity) >= 0;
    let legacyLinesFound = false;
    if (!document.getElementById('opnameSuccess')) {
        let savedLines = [];
        if (Array.isArray(serverDraftLines)) {
            savedLines = serverDraftLines;
            clearDraftStorage();
        } else {
            try { savedLines = JSON.parse(localStorage.getItem('opname.draft') || '[]'); } catch {}
        }
        state.lines = savedLines.filter(validLine);
        legacyLinesFound = savedLines.length !== state.lines.length;
    } else {
        clearDraftStorage();
    }
    $('legacyDraftWarning').hidden = !legacyLinesFound;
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
@include('partials.tutorial-modal')
<style>
    @media screen and (max-width:560px){.draft-item>div:last-child{flex-wrap:wrap;justify-content:flex-end}}
</style>
</body>
</html>
