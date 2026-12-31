<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Multi harga | FinLedger Workshop</title>
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--red:#b8453d}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}button,input,select{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}.sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5;overflow:auto}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-submenu{padding-left:7px}.nav-link{height:38px;padding:0 11px;display:flex;align-items:center;gap:9px;color:#b8c5bd;border-radius:7px;margin-bottom:2px;font-size:14px}.nav-link.active,.nav-link:hover{background:#2c4239;color:#fff}.nav-submenu form{margin:0}.nav-submenu form button{width:100%;border:0;background:transparent;text-align:left}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px}.side-bottom strong{display:block;color:#ecf0ea;font-size:13px}.workspace{margin-left:238px;padding:0 38px 44px;max-width:1600px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:13px}.user{display:flex;align-items:center;gap:10px;font-size:13px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700;color:var(--ink)}.page-head{display:flex;align-items:flex-end;justify-content:space-between;padding:27px 0 23px}.eyebrow{font-size:11px;color:var(--green);font-weight:700;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:13px}.panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:16px;padding:18px}.panel h2{font:600 16px 'Space Grotesk',sans-serif;margin:0 0 8px}.btn{border:1px solid var(--line);background:var(--white);color:var(--ink);height:36px;padding:0 12px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;white-space:nowrap}.btn-primary{background:var(--green);border-color:var(--green);color:#fff}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,240px),1fr));gap:16px;align-items:end}.field{min-width:0}.item-picker{position:relative}.item-results{position:absolute;top:100%;left:0;right:0;z-index:6;background:#fff;border:1px solid var(--line);border-radius:5px;box-shadow:var(--shadow);max-height:230px;overflow:auto;margin-top:3px}.item-option{display:block;width:100%;text-align:left;padding:8px 10px;border:0;border-bottom:1px solid #edf0ed;background:#fff;font-size:12px;cursor:pointer}.item-option:hover{background:var(--green-soft)}.item-empty{padding:10px;color:var(--muted);font-size:12px}.panel-muted{background:#fbfcfa;border-style:dashed}.panel-muted details>summary{display:flex;align-items:center;justify-content:space-between;gap:10px;cursor:pointer;list-style:none}.panel-muted details>summary::-webkit-details-marker{display:none}.panel-muted details>summary::after{content:'⌄';font-size:16px;color:var(--muted)}.panel-muted details[open]>summary::after{transform:rotate(180deg)}.panel-muted details>summary h2{margin:0}.panel-muted .note-block{background:#fff9eb;border:1px solid #f1e2bb;border-radius:5px;padding:10px 12px;margin:12px 0}.panel-muted .note-block strong{color:#a2552b}.field{display:grid;gap:6px}.field label{font-size:12px;font-weight:700;color:#52635b}.field input,.field select{height:36px;border:1px solid #dce5de;border-radius:5px;padding:6px;background:#fff}.table{width:100%;border-collapse:collapse}.table th,.table td{text-align:left;padding:9px;border-bottom:1px solid #edf0ed;font-size:12px}.right{text-align:right!important}.row-actions{display:flex;gap:5px;justify-content:flex-end}.row-actions form{margin:0}.btn-small{height:28px;padding:0 8px;font-size:11px}.muted{color:#75817c}.notice{padding:11px 14px;border-radius:6px;margin:0 0 15px;font-size:13px;background:var(--green-soft);color:#205d43}.notice.error{background:#fff0e5;color:#8f4e29}.wrap{max-width:1180px;margin:0 auto;padding:8px 0 0}@media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.page-head{align-items:flex-start;flex-direction:column;padding:22px 0 16px}.panel{padding:13px}.table{font-size:11px;min-width:560px}.grid{gap:10px}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="workspace"><div class="wrap">
    <header class="topbar"><span class="crumb">Bengkel / Master / Multi harga</span><div class="user"><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div></header>
    <section class="page-head"><div><div class="eyebrow">Master penjualan</div><h1>Multi harga</h1><p>Harga awal mengikuti harga umum. Harga khusus hanya perlu diisi bila berbeda.</p></div></section>
    @if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="notice error">{{ $errors->first() }}</div>@endif
    <section class="panel"><h2>Tambah daftar harga</h2><form class="grid" method="POST" action="{{ route('pricing.store') }}">@csrf<div class="field"><label>Kode</label><input name="code" placeholder="bengkel" required></div><div class="field"><label>Nama</label><input name="name" placeholder="Harga Bengkel" required></div><div><button class="btn btn-primary" type="submit">Tambah</button></div></form></section>
    @foreach($lists as $list)
        @if($list->is_default)
            <section class="panel panel-muted"><details>
                <summary><h2>Harga Umum (default) <small>(opsional)</small></h2><span class="muted">Klik untuk mengatur</span></summary>
                <p class="muted note-block">Daftar default <strong>bukan</strong> harga khusus customer. Harga di bawah hanya pengaturan umum; kosongkan saja bila tidak perlu — transaksi otomatis memakai <strong>HJ1</strong>. Untuk harga khusus Bambang, tambahkan daftar baru di atas.</p>
                <p class="muted">Kode: {{ $list->code }}</p>
                <form class="grid" method="POST" action="{{ route('pricing.items.update', $list) }}" data-price-form>@csrf
                    <div class="field"><label>Jenis</label><select name="item_type" data-item-type><option value="part">Spare part</option><option value="service">Jasa</option></select></div>
                    <div class="field item-picker"><label>Item</label><input type="search" data-item-search placeholder="Ketik SKU/kode atau nama..." autocomplete="off"><input type="hidden" name="item_id" data-item-id required><div class="item-results" data-item-results hidden></div><span class="muted" data-item-label>Belum ada item dipilih</span></div>
                    <div class="field"><label>Harga</label><input name="price" type="number" min="0" step="0.01" required placeholder="0"></div><div><button class="btn btn-primary" type="submit">Simpan harga</button></div>
                </form>
                <div style="overflow:auto;margin-top:16px"><table class="table mobile-table-wide"><thead><tr><th>JENIS</th><th>ITEM</th><th class="right">HARGA SETELAN</th><th class="right">AKSI</th></tr></thead><tbody>@forelse($list->items as $item)<tr><td>{{ $item->item_type === 'part' ? 'Spare part' : 'Jasa' }}</td><td>{{ $item->item_type === 'part' ? ($parts->firstWhere('id', $item->spare_part_id)?->name ?? 'Item dihapus') : ($services->firstWhere('id', $item->service_id)?->name ?? 'Jasa dihapus') }}</td><td class="right">Rp {{ number_format($item->price, 0, ',', '.') }}</td><td class="right"><div class="row-actions"><button type="button" class="btn btn-small" data-edit-price data-type="{{ $item->item_type }}" data-item-id="{{ $item->item_type === 'part' ? $item->spare_part_id : $item->service_id }}" data-price="{{ $item->price }}" data-label="{{ $item->item_type === 'part' ? ($parts->firstWhere('id', $item->spare_part_id)?->name ?? 'Item dihapus') : ($services->firstWhere('id', $item->service_id)?->name ?? 'Jasa dihapus') }}">Edit</button><form method="POST" action="{{ route('pricing.items.destroy', [$list, $item]) }}" onsubmit="return confirm('Hapus harga khusus ini?')">@csrf @method('DELETE')<button class="btn btn-small btn-danger" type="submit">Hapus</button></form></div></td></tr>@empty<tr><td colspan="4" class="muted">Belum ada pengaturan umum. Transaksi memakai HJ1.</td></tr>@endforelse</tbody></table></div>
            </details></section>
        @else
            <section class="panel" id="list-{{ $list->id }}"><h2>{{ $list->name }}</h2><p class="muted">Kode: {{ $list->code }} · Harga khusus untuk customer yang memakai daftar ini.</p>
                <form class="grid" method="POST" action="{{ route('pricing.items.update', $list) }}" data-price-form>@csrf
                    <div class="field"><label>Jenis</label><select name="item_type" data-item-type><option value="part">Spare part</option><option value="service">Jasa</option></select></div>
                    <div class="field item-picker"><label>Item</label><input type="search" data-item-search placeholder="Ketik SKU/kode atau nama..." autocomplete="off"><input type="hidden" name="item_id" data-item-id required><div class="item-results" data-item-results hidden></div><span class="muted" data-item-label>Belum ada item dipilih</span></div>
                    <div class="field"><label>Harga</label><input name="price" type="number" min="0" step="0.01" required placeholder="0"></div><div><button class="btn btn-primary" type="submit">Simpan harga</button></div>
                </form>
                <div style="overflow:auto;margin-top:16px"><table class="table mobile-table-wide"><thead><tr><th>JENIS</th><th>ITEM</th><th class="right">HARGA SETELAN</th><th class="right">AKSI</th></tr></thead><tbody>@forelse($list->items as $item)<tr><td>{{ $item->item_type === 'part' ? 'Spare part' : 'Jasa' }}</td><td>{{ $item->item_type === 'part' ? ($parts->firstWhere('id', $item->spare_part_id)?->name ?? 'Item dihapus') : ($services->firstWhere('id', $item->service_id)?->name ?? 'Jasa dihapus') }}</td><td class="right">Rp {{ number_format($item->price, 0, ',', '.') }}</td><td class="right"><div class="row-actions"><button type="button" class="btn btn-small" data-edit-price data-type="{{ $item->item_type }}" data-item-id="{{ $item->item_type === 'part' ? $item->spare_part_id : $item->service_id }}" data-price="{{ $item->price }}" data-label="{{ $item->item_type === 'part' ? ($parts->firstWhere('id', $item->spare_part_id)?->name ?? 'Item dihapus') : ($services->firstWhere('id', $item->service_id)?->name ?? 'Jasa dihapus') }}">Edit</button><form method="POST" action="{{ route('pricing.items.destroy', [$list, $item]) }}" onsubmit="return confirm('Hapus harga khusus ini?')">@csrf @method('DELETE')<button class="btn btn-small btn-danger" type="submit">Hapus</button></form></div></td></tr>@empty<tr><td colspan="4" class="muted">Belum ada harga khusus. Cukup isi barang yang harganya berbeda; lainnya otomatis HJ1.</td></tr>@endforelse</tbody></table></div>
            </section>
        @endif
    @endforeach
</div></main>
<script>
    const itemSearchUrl = @json(route('pricing.items.search'));
    document.querySelectorAll('[data-price-form]').forEach((form) => {
        const typeSelect = form.querySelector('[data-item-type]');
        const search = form.querySelector('[data-item-search]');
        const hidden = form.querySelector('[data-item-id]');
        const results = form.querySelector('[data-item-results]');
        const label = form.querySelector('[data-item-label]');
        let timer;
        let controller;

        function clearSelection() {
            hidden.value = '';
            label.textContent = 'Belum ada item dipilih';
            results.hidden = true;
        }

        typeSelect.addEventListener('change', () => {
            clearSelection();
            search.value = '';
        });

        search.addEventListener('input', () => {
            clearTimeout(timer);
            clearSelection();
            const query = search.value.trim();
            if (! query) return;
            timer = setTimeout(async () => {
                if (controller) controller.abort();
                controller = new AbortController();
                try {
                    const response = await fetch(`${itemSearchUrl}?${new URLSearchParams({ q: query, type: typeSelect.value })}`, {
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    });
                    const items = await response.json();
                    results.replaceChildren();
                    if (! items.length) {
                        const empty = document.createElement('div');
                        empty.className = 'item-empty';
                        empty.textContent = 'Tidak ditemukan. Coba kata kunci lain.';
                        results.append(empty);
                    }
                    items.forEach((item) => {
                        const button = document.createElement('button');
                        button.type = 'button';
                        button.className = 'item-option';
                        button.textContent = `${item.code} - ${item.name}`;
                        button.addEventListener('click', () => {
                            hidden.value = item.id;
                            label.textContent = button.textContent;
                            results.hidden = true;
                            search.value = '';
                        });
                        results.append(button);
                    });
                    results.hidden = false;
                } catch (error) {
                    if (error.name !== 'AbortError') results.hidden = true;
                }
            }, 200);
        });
        search.addEventListener('blur', () => setTimeout(() => { results.hidden = true; }, 150));
    });

    document.querySelectorAll('[data-edit-price]').forEach((button) => {
        button.addEventListener('click', () => {
            const form = button.closest('.panel').querySelector('[data-price-form]');
            const typeSelect = form.querySelector('[data-item-type]');
            const hidden = form.querySelector('[data-item-id]');
            const label = form.querySelector('[data-item-label]');
            const price = form.querySelector('[name="price"]');
            typeSelect.value = button.dataset.type;
            hidden.value = button.dataset.itemId;
            label.textContent = button.dataset.label;
            price.value = button.dataset.price;
            form.querySelector('[data-item-search]').value = '';
            form.querySelector('[data-item-results]').hidden = true;
            form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            price.focus();
        });
    });

    document.querySelectorAll('form[method="POST"]').forEach((form) => {
        form.addEventListener('submit', () => sessionStorage.setItem('pricingScroll', String(window.scrollY)));
    });
    window.addEventListener('load', () => {
        const saved = sessionStorage.getItem('pricingScroll');
        if (saved === null) return;
        sessionStorage.removeItem('pricingScroll');
        window.scrollTo(0, Number(saved));
    });

    document.querySelectorAll('.nav-group-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            document.getElementById(toggle.getAttribute('aria-controls')).hidden = expanded;
        });
    });
</script>
@include('partials.menu-icons')
</body></html>
