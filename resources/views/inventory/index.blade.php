<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Persediaan | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--orange:#c46c37;--orange-soft:#fff0e5;--red:#b8453d;--shadow:0 12px 32px rgba(20,40,33,.12)}
        *{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:16px 'DM Sans',sans-serif}button,input,select,textarea{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}.shell{min-height:100vh}.sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}.brand-mark{width:37px;height:37px;background:var(--lime);color:var(--ink);display:grid;place-items:center;border-radius:10px}.brand strong{display:block;font:700 17px 'Space Grotesk',sans-serif;letter-spacing:0}.brand small{display:block;color:#a6b3ac;font-size:11px;letter-spacing:0;margin-top:3px}.nav-label{padding:0 10px 10px;color:#889890;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:0}.nav-link{height:42px;padding:0 11px;display:flex;align-items:center;gap:12px;color:#b8c5bd;border-radius:7px;margin-bottom:4px;font-size:15px}.nav-link.active{background:#2c4239;color:#fff}.nav-link svg{width:17px;height:17px}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px;line-height:1.6}.side-bottom strong{display:block;color:#ecf0ea;font-size:13px}.workspace{margin-left:238px;padding:0 38px 44px;max-width:1800px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:13px}.user{display:flex;align-items:center;gap:10px;font-size:13px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700;color:var(--ink)}.page-head{display:flex;align-items:end;justify-content:space-between;padding:27px 0 23px}.eyebrow{font-size:11px;color:var(--green);font-weight:700;letter-spacing:0;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;letter-spacing:0;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:13px}.actions{display:flex;gap:9px;flex-wrap:wrap}.actions .btn{flex:0 1 auto}.actions .btn-primary{margin-left:auto}.btn{border:1px solid var(--line);background:var(--white);color:var(--ink);height:38px;padding:0 13px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-size:13px;font-weight:600;white-space:nowrap}.btn svg{width:15px;height:15px}.btn:hover{border-color:#9caca3}.btn-primary{background:var(--green);border-color:var(--green);color:white}.btn-primary:hover{background:#10573f;border-color:#10573f}.btn-quiet{border-color:transparent;background:transparent;color:var(--muted)}.btn-danger{color:var(--red)}.icon-btn{width:32px;height:32px;border:0;border-radius:5px;background:transparent;color:#7a8780;display:grid;place-items:center}.icon-btn:hover{background:#edf1ed;color:var(--ink)}.icon-btn svg{width:16px;height:16px}.notice{padding:11px 14px;border-radius:6px;margin:0 0 15px;font-size:13px}.notice.success{background:var(--green-soft);color:#205d43}.notice.error{background:var(--orange-soft);color:#8f4e29}.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px;margin-bottom:16px}.stat{background:var(--white);border:1px solid var(--line);border-radius:7px;padding:16px 18px;min-height:105px;position:relative;overflow:hidden}.stat:after{content:'';position:absolute;right:-20px;top:-25px;width:80px;height:80px;border:1px solid #e8eee8;border-radius:50%}.stat-label{color:var(--muted);font-size:12px;display:flex;align-items:center;gap:7px}.stat-label svg{width:15px;height:15px;color:var(--green)}.stat-value{font:600 24px 'Space Grotesk',sans-serif;letter-spacing:0;margin-top:13px}.stat-value small{font:500 12px 'DM Sans',sans-serif;color:var(--muted)}.low-banner{display:flex;align-items:center;gap:12px;background:#fff9eb;border:1px solid #f1e2bb;border-radius:7px;padding:12px 15px;margin-bottom:16px}.low-icon{width:31px;height:31px;background:#fff0cf;color:#ad7523;border-radius:6px;display:grid;place-items:center;flex:none}.low-icon svg{width:17px;height:17px}.low-copy{flex:1;min-width:0}.low-copy strong{font-size:13px}.low-copy span{display:block;color:#92784b;font-size:12px;margin-top:3px}.low-items{display:flex;gap:7px;overflow:auto;max-width:55%}.low-pill{background:#fff;border:1px solid #efdfb9;border-radius:4px;padding:6px 8px;white-space:nowrap;font-size:11px}.low-pill b{color:#a66125;margin-left:4px}.panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:16px}.panel-head{padding:16px 18px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:16px}.panel-title{font:600 16px 'Space Grotesk',sans-serif;letter-spacing:0}.panel-title small{font:400 12px 'DM Sans',sans-serif;color:var(--muted);margin-left:7px}.filters{display:flex;align-items:center;gap:8px}.search{position:relative}.search svg{position:absolute;left:10px;top:10px;width:15px;height:15px;color:#89968f}.field,.select{height:35px;border:1px solid var(--line);background:#fff;border-radius:5px;padding:0 10px;color:var(--ink);outline:none;font-size:12px}.search .field{padding-left:32px;width:205px}.field:focus,.select:focus,textarea:focus{border-color:#5a9a7b;box-shadow:0 0 0 3px #176d5212}.filter-check{display:flex;align-items:center;gap:6px;color:var(--muted);font-size:12px;white-space:nowrap}.filter-check input{accent-color:var(--green)}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:760px}th{text-align:left;color:#87928d;font-weight:600;font-size:12px;padding:12px 16px;background:#fbfcfa;border-bottom:1px solid var(--line);white-space:nowrap}td{padding:12px 16px;border-bottom:1px solid #edf0ed;font-size:13px;vertical-align:middle}tbody tr:last-child td{border-bottom:0}tbody tr:hover{background:#fbfcfa}.part-cell{display:flex;align-items:center;gap:10px;min-width:210px}.part-icon{width:34px;height:34px;border-radius:6px;background:#edf4ed;color:var(--green);display:grid;place-items:center;font:700 12px 'Space Grotesk',sans-serif;flex:none}.part-name{font-size:13px;font-weight:700;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.part-meta{font-size:11px;color:var(--muted);margin-top:3px}.sku{font:500 11px 'DM Sans',sans-serif;color:#66746d}.stock-count{font:600 15px 'Space Grotesk',sans-serif}.stock-count.low{color:var(--red)}.stock-tag{display:inline-block;margin-left:5px;padding:3px 6px;border-radius:3px;background:var(--orange-soft);color:#a2552b;font-size:9px}.price{font-weight:600;white-space:nowrap}.row-actions{display:flex;gap:1px;justify-content:end}.empty{text-align:center;padding:35px;color:var(--muted);font-size:13px}.pagination{padding:12px 16px;border-top:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;color:var(--muted);font-size:12px}.pagination nav{display:flex;gap:4px}.pagination a,.pagination span{padding:6px 9px;border:1px solid var(--line);border-radius:4px}.pagination [aria-current=page] span{background:var(--green);border-color:var(--green);color:#fff}.pagination [aria-disabled=true] span{opacity:.45}.lower-grid{display:grid;grid-template-columns:minmax(0,1.3fr) minmax(290px,.7fr);gap:16px}.movement-type{font-size:9px;font-weight:700;text-transform:uppercase;padding:4px 7px;border-radius:3px;letter-spacing:0}.movement-type.masuk{background:var(--green-soft);color:#206344}.movement-type.keluar{background:#fce9e8;color:#a64038}.movement-type.opname{background:#e8eff8;color:#42648f}.qty-plus{color:var(--green);font-weight:700}.qty-minus{color:var(--red);font-weight:700}.empty-small{padding:23px 18px;color:var(--muted);font-size:12px}.modal{width:min(780px,calc(100% - 28px));max-height:calc(100% - 28px);padding:0;border:0;border-radius:9px;box-shadow:var(--shadow);overflow:auto}.modal::backdrop{background:#12221db8;backdrop-filter:blur(2px)}.modal-head{padding:19px 22px 15px;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;align-items:start}.modal-head h2{font:600 18px 'Space Grotesk',sans-serif;letter-spacing:0;margin:0}.modal-head p{font-size:12px;color:var(--muted);margin:5px 0 0}.modal-body{padding:19px 22px}.modal-foot{padding:13px 22px;border-top:1px solid var(--line);display:flex;justify-content:end;gap:8px;background:#fbfcfa}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:13px}.form-field{display:flex;flex-direction:column;gap:6px}.form-field.full{grid-column:1/-1}.form-field label{font-size:12px;color:#53625b;font-weight:700}.form-field input,.form-field select,.form-field textarea{width:100%;min-height:37px;border:1px solid var(--line);border-radius:5px;padding:8px 10px;outline:none;color:var(--ink);background:#fff;font-size:13px}.form-field textarea{min-height:72px;resize:vertical}.form-help{font-size:12px;color:var(--muted);margin-top:1px}.validation{color:var(--red);font-size:11px}.manage-list{border:1px solid var(--line);border-radius:5px;margin-bottom:15px;max-height:180px;overflow:auto}.manage-item{display:flex;align-items:center;justify-content:space-between;padding:8px 10px;border-bottom:1px solid #edf0ed;font-size:12px}.manage-item:last-child{border-bottom:0}.manage-item small{color:var(--muted)}.mobile-menu{display:none}
        @media(max-width:1100px){.workspace{padding:0 22px 34px}.sidebar{width:210px}.workspace{margin-left:210px}.stats{grid-template-columns:repeat(2,minmax(0,1fr))}.low-items{max-width:43%}.panel-head{align-items:flex-start;flex-direction:column}.filters{width:100%;flex-wrap:wrap}}
        @media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.topbar{height:58px}.mobile-menu{display:grid;place-items:center;width:34px;height:34px;border:1px solid var(--line);background:white;border-radius:5px}.topbar-left{display:flex;align-items:center;gap:9px}.crumb{font-size:12px}.page-head{padding:23px 0 16px;align-items:flex-start;gap:12px;flex-direction:column}.page-head h1{font-size:24px}.actions{width:100%}.actions .btn{flex:1}.stats{gap:8px}.stat{padding:13px;min-height:93px}.stat-value{font-size:21px;margin-top:10px}.stat-label{font-size:11px}.low-banner{align-items:flex-start}.low-items{display:none}.low-copy span{line-height:1.5}.panel-head{padding:14px}.filters{display:grid;grid-template-columns:1fr 1fr;gap:7px}.search{grid-column:1/-1}.search .field{width:100%}.filters .select{width:100%}.filter-check{grid-column:1/-1}.panel-title{font-size:15px}.lower-grid{grid-template-columns:1fr;gap:12px}.modal-head,.modal-body{padding-left:16px;padding-right:16px}.modal-foot{padding-left:16px;padding-right:16px}}
        @media(max-width:390px){.stats{grid-template-columns:1fr 1fr}.stat-value{font-size:19px}.form-grid{grid-template-columns:1fr}.form-field.full{grid-column:auto}.actions .btn{font-size:11px;padding:0 8px}.pagination{align-items:flex-start;gap:10px;flex-direction:column}}
    </style>
    <style>
        .sidebar{overflow-y:auto}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;align-items:center;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-chevron{font-size:16px;transition:transform .15s}.nav-group-toggle[aria-expanded=true] .nav-chevron{transform:rotate(180deg)}.nav-submenu{padding-left:7px}.nav-submenu .nav-link{width:100%;height:38px;margin-bottom:2px;border:0;background:transparent;text-align:left}.nav-submenu .nav-link:hover{background:#22362e;color:#fff}.nav-submenu form{margin:0}.mobile-nav-groups details{border-bottom:1px solid var(--line);padding:10px 0}.mobile-nav-groups summary{font-weight:700;font-size:13px;cursor:pointer}.mobile-nav-groups a,.mobile-nav-groups form button{display:block;width:100%;padding:9px 10px;border:0;background:transparent;text-align:left;color:var(--ink);font-size:13px}.mobile-nav-groups a:hover,.mobile-nav-groups form button:hover{background:#f2f6f1}
    </style>
    <style>
        @media(max-width:720px){.actions{flex-wrap:wrap}.actions .btn{flex:1 1 calc(50% - 5px)}}
    </style>
</head>
<body>
<div class="shell">
    @include('partials.sidebar')
<main class="workspace">
        <header class="topbar">
            <div class="topbar-left"><button class="mobile-menu" type="button" aria-label="Buka navigasi" onclick="document.getElementById('mobileNav').showModal()"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><span class="crumb">Bengkel / Persediaan</span></div>
            <div class="user"><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><span>{{ auth()->user()->name }}</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-quiet" type="submit">Keluar</button></form></div>
        </header>

        <section class="page-head">
            <div><div class="eyebrow">Pusat kontrol bengkel</div><h1>Persediaan spare part</h1><p>Pantau ketersediaan dan nilai stok spare part.</p></div>
            <div class="actions">
                <a class="btn" href="{{ route('accounting.index') }}">Keuangan / COA</a>
                <button class="btn" id="kategori" type="button" data-open="categoryDialog">Kelola kategori</button>
                <button class="btn" type="button" data-open="brandDialog">Kelola merek</button>
                <button class="btn" type="button" data-open="unitDialog">Kelola satuan</button>
                <button class="btn" type="button" data-open="hjNameDialog">Nama harga jual</button>
                <button class="btn" type="button" data-open="movementDialog"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14m-7-7h14"/></svg>Catat mutasi</button>
                <button class="btn btn-primary" type="button" data-open="partDialog" data-mode="create"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14m-7-7h14"/></svg>Tambah spare part</button>
            </div>
        </section>

        @if (session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="notice error" role="alert">{{ session('error') }}</div>@endif
        @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
        @unless ($accountingEnabled)<div class="notice error" role="status">Akuntansi belum dimulai. <a href="{{ route('accounting.setup') }}">Atur saldo awal dan biaya FIFO persediaan</a> sebelum memposting transaksi.</div>@endunless

        <section class="stats">
            <article class="stat"><div class="stat-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/></svg>Jenis spare part</div><div class="stat-value">{{ number_format($stats['part_count'], 0, ',', '.') }} <small>jenis</small></div></article>
            <article class="stat"><div class="stat-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16v13H4zM8 7V4h8v3m-8 5h8"/></svg>Total unit tersedia</div><div class="stat-value">{{ number_format($stats['unit_count'], 0, ',', '.') }} <small>unit</small></div></article>
            <article class="stat"><div class="stat-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3v18m5-13H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>Nilai persediaan</div><div class="stat-value" style="font-size:21px">{{ number_format($stats['inventory_value'], 0, ',', '.') }}</div></article>
            <article class="stat"><div class="stat-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m10.3 3.9-8 14A1.4 1.4 0 0 0 3.5 20h17a1.4 1.4 0 0 0 1.2-2.1l-8-14a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4m0 3h.01"/></svg>Perlu restok</div><div class="stat-value" style="color:{{ $stats['low_stock_count'] ? 'var(--orange)' : 'var(--ink)' }}">{{ number_format($stats['low_stock_count'], 0, ',', '.') }} <small>jenis</small></div></article>
        </section>

        @if ($lowStockParts->isNotEmpty())
            <div class="low-banner"><span class="low-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m10.3 3.9-8 14A1.4 1.4 0 0 0 3.5 20h17a1.4 1.4 0 0 0 1.2-2.1l-8-14a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4m0 3h.01"/></svg></span><div class="low-copy"><strong>{{ $stats['low_stock_count'] }} spare part perlu diperiksa</strong><span>Stok sudah menyentuh atau berada di bawah batas minimum.</span></div><div class="low-items">@foreach ($lowStockParts as $part)<span class="low-pill">{{ $part->name }} <b>{{ $part->stock }} {{ $part->unit }}</b></span>@endforeach</div></div>
        @endif

        <section class="panel">
            <div class="panel-head"><div class="panel-title">Daftar spare part <small>{{ $parts->total() }} item</small></div>
                <form class="filters" method="GET" action="{{ route('inventory.index') }}">
                    <label class="search"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg><input class="field" type="search" name="search" placeholder="Cari nama, SKU, merek..." value="{{ request('search') }}"></label>
                    <select class="select" name="category" aria-label="Filter kategori" onchange="this.form.submit()"><option value="">Semua kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>@endforeach</select>
                    <label class="filter-check"><input type="checkbox" name="low_stock" value="1" @checked(request()->boolean('low_stock')) onchange="this.form.submit()">Stok menipis</label>
                    <button class="btn" type="submit" aria-label="Cari">Terapkan</button>
                </form>
            </div>
            <div class="table-wrap"><table>
                <thead><tr><th>KODE BARANG</th><th>NAMA BARANG</th><th>KATEGORI</th><th>STOK</th><th>HARGA JUAL</th><th>LOKASI</th><th style="text-align:right">AKSI</th></tr></thead>
                <tbody>
                    @forelse ($parts as $part)
                        <tr>
                            <td><span class="part-code" tistle="{{ $part->sku }}">{{ $part->sku }}</span></td>
                            <td><div class="part-cell">@if ($part->image_path)<img class="part-icon" src="{{ asset('storage/'.$part->image_path) }}" alt="{{ $part->name }}" style="object-fit:cover">@else<span class="part-icon">{{ strtoupper(substr($part->name, 0, 2)) }}</span>@endif<span><span class="part-name" title="{{ $part->name }}">{{ $part->name }}</span><span class="part-meta">{{ $part->brandRelation?->name ?? ($part->brand ?: 'Tanpa merek') }}{{ $part->vehicle_model ? ' · '.$part->vehicle_model : '' }}</span></span></div></td>
                            <td>{{ $part->category?->name ?? '—' }}</td>
                            <td><span class="stock-count {{ $part->stock <= $part->minimum_stock ? 'low' : '' }}">{{ $part->stock }}</span> <span class="part-meta">{{ $part->unit }}</span>@if ($part->stock <= $part->minimum_stock)<span class="stock-tag">Min. {{ $part->minimum_stock }}</span>@endif</td>
                            <td class="price">{{ number_format($part->min_hj_price, 0, ',', '.') }}</td>
                            <td>{{ $part->location ?: '—' }}</td>
                            <td><div class="row-actions">
                                <button class="icon-btn" type="button" title="Catat mutasi" aria-label="Catat mutasi {{ $part->name }}" data-movement-id="{{ $part->id }}" data-movement-sku="{{ $part->sku }}" data-movement-name="{{ $part->name }}" data-movement-stock="{{ $part->stock }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14m-7-7h14"/><circle cx="12" cy="12" r="9"/></svg></button>
                                <button class="icon-btn" type="button" title="Edit spare part" aria-label="Edit {{ $part->name }}" data-edit-part data-id="{{ $part->id }}" data-sku="{{ $part->sku }}" data-name="{{ $part->name }}" data-brand-id="{{ $part->brand_id }}" data-vehicle="{{ $part->vehicle_model }}" data-unit="{{ $part->unit }}" data-stock="{{ $part->stock }}" data-minimum="{{ $part->minimum_stock }}" data-purchase="{{ $part->purchase_price }}" data-service-price="{{ $part->service_price }}" data-selling="{{ $part->selling_price }}" data-hj1="{{ $part->hj1 }}" data-hj2="{{ $part->hj2 }}" data-hj3="{{ $part->hj3 }}" data-hj4="{{ $part->hj4 }}" data-hj5="{{ $part->hj5 }}" data-hj1-description="{{ $part->hj1_description }}" data-hj2-description="{{ $part->hj2_description }}" data-hj3-description="{{ $part->hj3_description }}" data-hj4-description="{{ $part->hj4_description }}" data-hj5-description="{{ $part->hj5_description }}" data-location="{{ $part->location }}" data-category="{{ $part->category_id }}" data-supplier="{{ $part->supplier_id }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"/></svg></button>
                                <form method="POST" action="{{ route('inventory.destroy', $part) }}" onsubmit="return confirm('Hapus {{ addslashes($part->name) }}?')">@csrf @method('DELETE')<button class="icon-btn" type="submit" title="Hapus" aria-label="Hapus {{ $part->name }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg></button></form>
                            </div></td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty">Belum ada spare part yang cocok. Tambahkan item baru atau ubah filter pencarian.</div></td></tr>
                    @endforelse
                </tbody>
            </table></div>
            @if ($parts->hasPages())<div class="pagination"><span>Menampilkan {{ $parts->firstItem() }}–{{ $parts->lastItem() }} dari {{ $parts->total() }} item</span>{{ $parts->links() }}</div>@endif
        </section>

    </main>
</div>

<dialog class="modal" id="partDialog"><form id="partForm" method="POST" action="{{ route('inventory.store') }}" enctype="multipart/form-data">@csrf<input type="hidden" name="_method" id="partMethod" value="POST">
    <div class="modal-head"><div><h2 id="partTitle">Tambah spare part</h2><p>Lengkapi identitas dan parameter persediaan.</p></div><button class="icon-btn" type="button" data-close aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg></button></div>
    <div class="modal-body"><div class="form-grid">
        <div class="form-field"><label for="sku">SKU / Kode barang *</label><input id="sku" name="sku" required maxlength="80" placeholder="Contoh: OIL-10W40-1L"></div>
        <div class="form-field"><label for="partName">Nama spare part *</label><input id="partName" name="name" required maxlength="160" placeholder="Contoh: Oli mesin 10W-40"></div>
        <div class="form-field"><label for="partBrand">Merek</label><select id="partBrand" name="brand_id"><option value="">Pilih merek</option>@foreach ($brands as $brand)<option value="{{ $brand->id }}">{{ $brand->name }}</option>@endforeach</select></div>
        <div class="form-field"><label for="vehicle">Model kendaraan</label><input id="vehicle" name="vehicle_model" maxlength="120" placeholder="Contoh: Honda Vario 160"></div>
        <div class="form-field full"><label for="partImage">Gambar spare part</label><input id="partImage" name="image" type="file" accept="image/*"></div>
        <div class="form-field"><label for="partCategory">Kategori</label><select id="partCategory" name="category_id"><option value="">Pilih kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></div>
        <div class="form-field"><label for="partSupplier">Pemasok</label><select id="partSupplier" name="supplier_id"><option value="">Pilih pemasok</option>@foreach ($suppliers as $supplier)<option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach</select></div>
        <div class="form-field"><label for="unit">Satuan *</label><input id="unit" name="unit" required maxlength="24" value="pcs"></div>
        <div class="form-field" id="initialStockField"><label for="initialStock">Stok awal *</label><input id="initialStock" name="initial_stock" type="number" min="0" step="1" value="0"><span class="form-help">Akan dicatat sebagai saldo awal.</span></div>
        <div class="form-field"><label for="minimumStock">Batas stok minimum *</label><input id="minimumStock" name="minimum_stock" type="number" min="0" step="1" value="5" required></div>
        <div class="form-field"><label for="location">Lokasi penyimpanan</label><input id="location" name="location" maxlength="120" placeholder="Contoh: Rak A-02"></div>
        <div class="form-field"><label for="purchasePrice">Harga beli (<span class="unit-label">pcs</span>) *</label><input id="purchasePrice" name="purchase_price" class="money-input" type="text" inputmode="decimal" value="0" required></div>
        <div class="form-field"><label for="servicePrice">Harga jasa (opsional)</label><input id="servicePrice" name="service_price" class="money-input" type="text" inputmode="decimal" placeholder="Kosongkan jika tidak ada"></div>
        <div class="form-field full">
            <label>Harga jual (HJ1–HJ5)</label>
            <div class="hj-group">
                <div class="hj-item"><label for="hj1"><span class="unit-label">pcs</span> · {{ $hjNames['hj1'] }} (default)</label><input id="hj1" name="hj1" class="money-input" type="text" inputmode="decimal" value="0" required><input id="hj1_description" name="hj1_description" type="text" maxlength="60" placeholder="Keterangan" style="margin-top:5px"></div>
                <div class="hj-item"><label for="hj2"><span class="unit-label">pcs</span> · {{ $hjNames['hj2'] }}</label><input id="hj2" name="hj2" class="money-input" type="text" inputmode="decimal" value="0"><input id="hj2_description" name="hj2_description" type="text" maxlength="60" placeholder="Keterangan" style="margin-top:5px"></div>
                <div class="hj-item"><label for="hj3"><span class="unit-label">pcs</span> · {{ $hjNames['hj3'] }}</label><input id="hj3" name="hj3" class="money-input" type="text" inputmode="decimal" value="0"><input id="hj3_description" name="hj3_description" type="text" maxlength="60" placeholder="Keterangan" style="margin-top:5px"></div>
                <div class="hj-item"><label for="hj4"><span class="unit-label">pcs</span> · {{ $hjNames['hj4'] }}</label><input id="hj4" name="hj4" class="money-input" type="text" inputmode="decimal" value="0"><input id="hj4_description" name="hj4_description" type="text" maxlength="60" placeholder="Keterangan" style="margin-top:5px"></div>
                <div class="hj-item"><label for="hj5"><span class="unit-label">pcs</span> · {{ $hjNames['hj5'] }}</label><input id="hj5" name="hj5" class="money-input" type="text" inputmode="decimal" value="0"><input id="hj5_description" name="hj5_description" type="text" maxlength="60" placeholder="Keterangan" style="margin-top:5px"></div>
            </div>
            <span class="form-help">HJ1 = harga jual default. HJ2–HJ5 otomatis mengikuti HJ1 bila dikosongkan.</span>
        </div>
        <div class="form-field full">
            <label>Satuan tambahan & harga (opsional)</label>
            <div id="extraUnitsList"></div>
            <button class="btn" type="button" id="addExtraUnit">+ Tambah satuan</button>
            <span class="form-help">Setiap satuan tambahan punya isi konversi dan harga HJ1–HJ5 sendiri.</span>
        </div>
    </div></div><div class="modal-foot"><button class="btn" type="button" data-close>Batal</button><button class="btn btn-primary" type="submit">Simpan spare part</button></div>
</form></dialog>

<dialog class="modal" id="movementDialog"><form id="movementForm" method="POST" action="">@csrf
    <div class="modal-head"><div><h2>Catat stok opname</h2><p>Stok fisik direkonsiliasi dengan FIFO dan jurnal.</p></div><button class="icon-btn" type="button" data-close aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg></button></div>
    <div class="modal-body"><div class="form-grid">
        <div class="form-field full"><label for="movementPartSearch">Cari spare part *</label><input class="field" id="movementPartSearch" type="search" placeholder="Ketik nama atau SKU"><select id="movementPart" required><option value="">Pilih spare part</option></select></div>
        <input type="hidden" name="type" value="opname">
        <div class="form-field"><label for="movementQuantity" id="quantityLabel">Jumlah fisik *</label><input id="movementQuantity" name="quantity" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="10" autocomplete="off" required><span class="form-help" id="quantityHelp">Masukkan hasil hitung; FIFO dan jurnal disesuaikan otomatis.</span></div>
        @if ($accountingEnabled)<div class="form-field" id="movementCostField"><label id="movementCostLabel" for="movementUnitCost">Biaya fallback / unit</label><input id="movementUnitCost" name="unit_cost" class="money-input" type="text" inputmode="decimal"><span class="form-help" id="movementCostHelp">Untuk opname surplus saja jika barang belum punya riwayat pembelian posted.</span></div>@endif
        <div class="form-field full"><label for="reference">Referensi / nomor nota</label><input id="reference" name="reference" maxlength="120" placeholder="Contoh: PO-2026-001"></div>
        <div class="form-field full"><label for="notes">Catatan</label><textarea id="notes" name="notes" maxlength="1000" placeholder="Keterangan tambahan"></textarea></div>
    @unless ($accountingEnabled)<p class="form-help">Atur tanggal mulai pembukuan sebelum memproses opname.</p>@endunless
    </div></div><div class="modal-foot"><button class="btn" type="button" data-close>Batal</button><button class="btn btn-primary" type="submit" @disabled(!$accountingEnabled)>Simpan opname</button></div>
</form></dialog>

<dialog class="modal" id="categoryDialog">
    <div class="modal-head"><div><h2>Kelola kategori</h2><p>Tambah, ubah, atau hapus kategori spare part.</p></div><button class="icon-btn" type="button" data-close aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg></button></div>
    <div class="modal-body"><div class="manage-list">@forelse ($categories as $category)<div class="manage-item"><span>{{ $category->name }} <small>· {{ $category->spare_parts_count }} item</small></span><div class="row-actions"><button class="icon-btn" type="button" title="Edit kategori" aria-label="Edit kategori {{ $category->name }}" data-edit-category data-id="{{ $category->id }}" data-name="{{ $category->name }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"/></svg></button><form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }}?')">@csrf @method('DELETE')<button class="icon-btn" type="submit" aria-label="Hapus kategori {{ $category->name }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg></button></form></div></div>@empty<div class="empty-small">Belum ada kategori.</div>@endforelse</div>
        <form id="categoryCreateForm" method="POST" action="{{ route('categories.store') }}">@csrf<div class="form-field"><label for="categoryName">Nama kategori baru *</label><input id="categoryName" name="name" required maxlength="100" placeholder="Contoh: Sistem pengereman"></div></form>
    </div>
    <div class="modal-foot"><button class="btn" type="button" data-close>Tutup</button><button class="btn btn-primary" type="submit" form="categoryCreateForm">Tambah kategori</button></div>
</dialog>

<dialog class="modal" id="categoryEditDialog"><form id="categoryEditForm" method="POST" action="">@csrf @method('PUT')
    <div class="modal-head"><div><h2>Edit kategori</h2><p>Nama baru akan diterapkan ke spare part terkait.</p></div><button class="icon-btn" type="button" data-close aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg></button></div>
    <div class="modal-body"><div class="form-field"><label for="editCategoryName">Nama kategori *</label><input id="editCategoryName" name="name" required maxlength="100"></div></div>
    <div class="modal-foot"><button class="btn" type="button" data-close>Batal</button><button class="btn btn-primary" type="submit">Simpan perubahan</button></div>
</form></dialog>

<dialog class="modal" id="hjNameDialog">
    <form method="POST" action="{{ route('settings.hj-names.update') }}">@csrf @method('PUT')
        <div class="modal-head"><div><h2>Nama harga jual (HJ1-HJ5)</h2><p>Ubah label tiap tingkatan harga jual pada form master barang.</p></div><button class="icon-btn" type="button" data-close aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg></button></div>
        <div class="modal-body"><div class="form-grid">
            @foreach (['hj1' => 'HJ1', 'hj2' => 'HJ2', 'hj3' => 'HJ3', 'hj4' => 'HJ4', 'hj5' => 'HJ5'] as $key => $default)
                <div class="form-field"><label for="{{ $key }}_name">{{ $default }}</label><input id="{{ $key }}_name" name="{{ $key }}_name" value="{{ $hjNames[$key] }}" maxlength="40" placeholder="Contoh: Harga Ecer"></div>
            @endforeach
        </div></div>
        <div class="modal-foot"><button class="btn" type="button" data-close>Batal</button><button class="btn btn-primary" type="submit">Simpan nama</button></div>
    </form>
</dialog>

<dialog class="modal" id="brandDialog">
    <div class="modal-head"><div><h2>Kelola merek</h2><p>Tambah, ubah, atau hapus merek spare part.</p></div><button class="icon-btn" type="button" data-close aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg></button></div>
    <div class="modal-body"><div class="manage-list">@forelse ($brands as $brand)<div class="manage-item"><span>{{ $brand->name }} <small>· {{ $brand->spare_parts_count }} item</small></span><div class="row-actions"><button class="icon-btn" type="button" title="Edit merek" aria-label="Edit merek {{ $brand->name }}" data-edit-brand data-id="{{ $brand->id }}" data-name="{{ $brand->name }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"/></svg></button><form method="POST" action="{{ route('brands.destroy', $brand) }}" onsubmit="return confirm('Hapus merek {{ addslashes($brand->name) }}?')">@csrf @method('DELETE')<button class="icon-btn" type="submit" aria-label="Hapus merek {{ $brand->name }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg></button></form></div></div>@empty<div class="empty-small">Belum ada merek.</div>@endforelse</div>
        <form id="brandCreateForm" method="POST" action="{{ route('brands.store') }}">@csrf<div class="form-field"><label for="brandName">Nama merek baru *</label><input id="brandName" name="name" required maxlength="100" placeholder="Contoh: AHM"></div></form>
    </div>
    <div class="modal-foot"><button class="btn" type="button" data-close>Tutup</button><button class="btn btn-primary" type="submit" form="brandCreateForm">Tambah merek</button></div>
</dialog>

<dialog class="modal" id="brandEditDialog"><form id="brandEditForm" method="POST" action="">@csrf @method('PUT')
    <div class="modal-head"><div><h2>Edit merek</h2><p>Nama baru akan diterapkan ke spare part terkait.</p></div><button class="icon-btn" type="button" data-close aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg></button></div>
    <div class="modal-body"><div class="form-field"><label for="editBrandName">Nama merek *</label><input id="editBrandName" name="name" required maxlength="100"></div></div>
    <div class="modal-foot"><button class="btn" type="button" data-close>Batal</button><button class="btn btn-primary" type="submit">Simpan perubahan</button></div>
</form></dialog>

<dialog class="modal" id="unitDialog">
    <div class="modal-head"><div><h2>Kelola satuan</h2><p>Tambah atau hapus satuan penjualan tambahan per spare part.</p></div><button class="icon-btn" type="button" data-close aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg></button></div>
    <div class="modal-body">
        <div class="form-field full"><label for="unitPartSearch">Cari spare part *</label><input class="field" id="unitPartSearch" type="search" placeholder="Ketik nama atau SKU"><select id="unitPartSelect"><option value="">Pilih spare part</option></select></div>
        <div class="manage-list" id="unitList"><div class="empty-small">Pilih spare part untuk melihat satuan tambahan.</div></div>
        <form id="unitCreateForm" method="POST" action="">@csrf
            <div class="form-grid">
                <div class="form-field"><label for="unitName">Nama satuan *</label><input id="unitName" name="name" required maxlength="24" placeholder="Contoh: box"></div>
                <div class="form-field"><label for="unitConversion">Isi per satuan *</label><input id="unitConversion" name="conversion_quantity" type="number" min="1" step="1" required placeholder="Contoh: 12"><span class="form-help">Jumlah satuan dasar dalam satu satuan ini.</span></div>
            </div>
        </form>
    </div>
    <div class="modal-foot"><button class="btn" type="button" data-close>Tutup</button><button class="btn btn-primary" type="submit" form="unitCreateForm" id="addUnitBtn" disabled>Tambah satuan</button></div>
</dialog>

<dialog class="modal" id="mobileNav"><div class="modal-head"><div>@include('partials.workshop-logo', ['width' => '180px'])</div><button class="icon-btn" type="button" data-close aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg></button></div><div class="modal-body mobile-nav-groups">
    <details open><summary>Master</summary><a href="{{ route('inventory.index') }}">Persediaan</a><a href="{{ route('inventory.index') }}#kategori">Kategori</a><a href="{{ route('suppliers.index') }}">Pemasok</a><a href="{{ route('customers.index') }}">Customer</a></details>
    <details><summary>Transaksi</summary><a href="{{ route('purchases.index') }}">Pembelian</a><a href="{{ route('debts.index') }}">Hutang</a><a href="{{ route('receivables.index') }}">Piutang</a><a href="{{ route('sales.index') }}">Penjualan</a><a href="{{ route('inventory.opname') }}">Stok opname</a></details>
    <details><summary>Laporan</summary><a href="{{ route('debts.index') }}#laporan-hutang">Laporan hutang</a><a href="{{ route('sales.index') }}#riwayat-transaksi">Riwayat penjualan</a><a href="{{ route('sales.index') }}#riwayat-transaksi">Penjualan kredit</a></details>
    <details><summary>Utility</summary><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form></details>
</div></dialog>

<script>
    const formatMoneyInput = (value) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(Number(value) || 0);
    const parseMoneyInput = (raw) => {
        let text = String(raw ?? '').trim().replace(/\s/g, '');
        if (! text) return '';
        if (text.includes(',')) {
            const parts = text.split(',');
            if (parts.length !== 2) return text;
            const whole = parts[0].replace(/\./g, '');
            const frac = parts[1];
            if (! /^\d+$/.test(whole) || ! /^\d{1,2}$/.test(frac)) return text;
            text = `${whole}.${frac}`;
        } else if (/^\d{1,3}(\.\d{3})+$/.test(text)) {
            text = text.replace(/\./g, '');
        }
        const num = Number(text);
        return Number.isFinite(num) ? String(num) : text;
    };
    const normalizeMoneyInputs = (root) => {
        root.querySelectorAll('.money-input').forEach((input) => {
            if (input.disabled) return;
            input.value = parseMoneyInput(input.value);
        });
    };

    document.querySelectorAll('.nav-group-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            document.getElementById(toggle.getAttribute('aria-controls')).hidden = expanded;
        });
    });
    document.querySelectorAll('.mobile-nav-groups a').forEach((link) => link.addEventListener('click', () => {
        document.getElementById('mobileNav').close();
    }));
    const dialogs = [...document.querySelectorAll('dialog')];
    document.querySelectorAll('[data-open]').forEach((button) => button.addEventListener('click', () => {
        const dialog = document.getElementById(button.dataset.open);
        if (button.dataset.mode === 'create') resetPartForm();
        if (dialog) dialog.showModal();
        if (button.dataset.open === 'movementDialog') populatePartSelect(movementPartSearch, movementPart, true);
        if (button.dataset.open === 'unitDialog') populatePartSelect(unitPartSearch, unitPartSelect, false);
    }));
    if (window.location.hash === '#kategori') document.getElementById('categoryDialog').showModal();
    document.querySelectorAll('[data-close]').forEach((button) => button.addEventListener('click', () => button.closest('dialog').close()));
    dialogs.forEach((dialog) => dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    }));

    const partDialog = document.getElementById('partDialog');
    const partForm = document.getElementById('partForm');
    const basePartAction = @json(route('inventory.store'));
    function resetPartForm() {
        partForm.reset();
        partForm.action = basePartAction;
        document.getElementById('partMethod').disabled = true;
        document.getElementById('partTitle').textContent = 'Tambah spare part';
        document.getElementById('initialStockField').hidden = false;
        document.getElementById('initialStock').disabled = false;
        if (window.resetHjPrices) window.resetHjPrices();
        if (window.syncUnitLabels) window.syncUnitLabels();
        if (window.clearExtraUnits) window.clearExtraUnits();
    }
    document.querySelectorAll('[data-edit-part]').forEach((button) => button.addEventListener('click', async () => {
        resetPartForm();
        const data = button.dataset;
        partForm.action = `${basePartAction}/${data.id}`;
        document.getElementById('partMethod').value = 'PUT';
        document.getElementById('partMethod').disabled = false;
        document.getElementById('partTitle').textContent = 'Edit spare part';
        document.getElementById('initialStockField').hidden = true;
        document.getElementById('initialStock').disabled = true;
        document.getElementById('sku').value = data.sku;
        document.getElementById('partName').value = data.name;
        document.getElementById('partBrand').value = data.brandId || '';
        document.getElementById('vehicle').value = data.vehicle;
        document.getElementById('unit').value = data.unit;
        if (window.syncUnitLabels) window.syncUnitLabels();
        document.getElementById('minimumStock').value = data.minimum;
        document.getElementById('purchasePrice').value = formatMoneyInput(data.purchase);
        document.getElementById('servicePrice').value = Number(data.servicePrice) > 0 ? formatMoneyInput(data.servicePrice) : '';
        document.getElementById('hj1').value = formatMoneyInput(data.hj1);
        document.getElementById('hj2').value = formatMoneyInput(data.hj2);
        document.getElementById('hj3').value = formatMoneyInput(data.hj3);
        document.getElementById('hj4').value = formatMoneyInput(data.hj4);
        document.getElementById('hj5').value = formatMoneyInput(data.hj5);
        document.getElementById('hj1_description').value = data.hj1Description || '';
        document.getElementById('hj2_description').value = data.hj2Description || '';
        document.getElementById('hj3_description').value = data.hj3Description || '';
        document.getElementById('hj4_description').value = data.hj4Description || '';
        document.getElementById('hj5_description').value = data.hj5Description || '';
        if (window.resetHjPrices) window.resetHjPrices();
        if (window.loadExtraUnits) {
            try {
                window.loadExtraUnits(await fetchPartUnits(data.id));
            } catch {
                window.loadExtraUnits([]);
            }
        }
        document.getElementById('location').value = data.location;
        document.getElementById('partCategory').value = data.category;
        document.getElementById('partSupplier').value = data.supplier;
        partDialog.showModal();
    }));
    partForm.addEventListener('submit', () => normalizeMoneyInputs(partForm));
    document.getElementById('movementForm')?.addEventListener('submit', (event) => normalizeMoneyInputs(event.currentTarget));
    document.addEventListener('submit', (event) => {
        if (event.target === partForm) normalizeMoneyInputs(partForm);
        else normalizeMoneyInputs(event.target);
    }, true);

    const categoryEditDialog = document.getElementById('categoryEditDialog');
    const categoryEditForm = document.getElementById('categoryEditForm');
    const categoryBase = @json(url('/categories'));
    document.querySelectorAll('[data-edit-category]').forEach((button) => button.addEventListener('click', () => {
        categoryEditForm.action = `${categoryBase}/${button.dataset.id}`;
        document.getElementById('editCategoryName').value = button.dataset.name;
        categoryEditDialog.showModal();
    }));

    const brandEditDialog = document.getElementById('brandEditDialog');
    const brandEditForm = document.getElementById('brandEditForm');
    const brandBase = @json(url('/brands'));
    document.querySelectorAll('[data-edit-brand]').forEach((button) => button.addEventListener('click', () => {
        brandEditForm.action = `${brandBase}/${button.dataset.id}`;
        document.getElementById('editBrandName').value = button.dataset.name;
        brandEditDialog.showModal();
    }));

    const unitBase = @json(url('/parts'));
    const partSearchUrl = @json(route('inventory.parts.search'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const unitPartSelect = document.getElementById('unitPartSelect');
    const unitPartSearch = document.getElementById('unitPartSearch');
    const unitList = document.getElementById('unitList');
    const unitCreateForm = document.getElementById('unitCreateForm');
    const addUnitBtn = document.getElementById('addUnitBtn');
    const partsUnits = new Map();
    async function fetchPartUnits(partId) {
        if (partsUnits.has(partId)) return partsUnits.get(partId);
        const response = await fetch(`${unitBase}/${partId}/units`, { headers: { Accept: 'application/json' } });
        if (!response.ok) throw new Error('Gagal memuat satuan spare part.');
        const { units } = await response.json();
        partsUnits.set(partId, units);
        return units;
    }
    async function populatePartSelect(searchInput, select, includeStock) {
        const requestId = Number(searchInput.dataset.requestId || 0) + 1;
        searchInput.dataset.requestId = String(requestId);
        const selectedId = select.value;
        const selectedText = select.selectedOptions[0]?.textContent || '';
        const params = new URLSearchParams({ search: searchInput.value.trim() });
        try {
            const response = await fetch(`${partSearchUrl}?${params}`, { headers: { Accept: 'application/json' } });
            if (!response.ok || Number(searchInput.dataset.requestId) !== requestId) return;
            const { parts } = await response.json();
            select.replaceChildren(new Option('Pilih spare part', ''));
            parts.forEach((part) => {
                const suffix = includeStock ? ` (stok ${part.stock})` : '';
                select.add(new Option(`${part.sku} · ${part.name}${suffix}`, part.id));
            });
            if (selectedId) {
                if (![...select.options].some((option) => option.value === selectedId)) {
                    select.add(new Option(selectedText, selectedId));
                }
                select.value = selectedId;
            }
            select.dispatchEvent(new Event('change'));
        } catch {
            if (Number(searchInput.dataset.requestId) === requestId) {
                select.replaceChildren(new Option('Katalog gagal dimuat', ''));
            }
        }
    }
    function enablePartSearch(searchInput, select, includeStock) {
        let timer;
        searchInput.addEventListener('input', () => {
            clearTimeout(timer);
            searchInput.dataset.requestId = String(Number(searchInput.dataset.requestId || 0) + 1);
            select.value = '';
            select.dispatchEvent(new Event('change'));
            timer = setTimeout(() => populatePartSelect(searchInput, select, includeStock), 250);
        });
    }
    const movementPartSearch = document.getElementById('movementPartSearch');
    const movementPart = document.getElementById('movementPart');
    enablePartSearch(movementPartSearch, movementPart, true);
    enablePartSearch(unitPartSearch, unitPartSelect, false);
    const trashSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg>';
    async function renderUnitList() {
        const partId = unitPartSelect.value;
        if (!partId) {
            unitList.innerHTML = '<div class="empty-small">Pilih spare part untuk melihat satuan tambahan.</div>';
            addUnitBtn.disabled = true;
            unitCreateForm.action = '';
            return;
        }
        unitCreateForm.action = `${unitBase}/${partId}/units`;
        addUnitBtn.disabled = true;
        unitList.innerHTML = '<div class="empty-small">Memuat satuan...</div>';
        let units;
        try {
            units = await fetchPartUnits(partId);
        } catch {
            if (unitPartSelect.value === partId) unitList.innerHTML = '<div class="empty-small">Satuan gagal dimuat. Coba pilih ulang barang.</div>';
            return;
        }
        if (unitPartSelect.value !== partId) return;
        addUnitBtn.disabled = false;
        unitList.innerHTML = units.length === 0
            ? '<div class="empty-small">Belum ada satuan tambahan.</div>'
            : units.map((unit) => `<div class="manage-item"><span>${unit.name} <small>· isi ${unit.conversion_quantity}</small></span><div class="row-actions"><form method="POST" action="${unitBase}/${partId}/units/${unit.id}" onsubmit="return confirm('Hapus satuan ${unit.name}?')"><input type="hidden" name="_token" value="${csrfToken}"><input type="hidden" name="_method" value="DELETE"><button class="icon-btn" type="submit" aria-label="Hapus satuan ${unit.name}">${trashSvg}</button></form></div></div>`).join('');
    }
    unitPartSelect.addEventListener('change', renderUnitList);
    document.getElementById('unitDialog').addEventListener('close', () => {
        unitPartSelect.value = '';
        unitPartSearch.value = '';
        renderUnitList();
        unitCreateForm.reset();
    });

    const movementDialog = document.getElementById('movementDialog');
    const movementForm = document.getElementById('movementForm');
    const movementBase = @json(url('/parts'));
    function setMovementPart(id, sku = '', name = '', stock = '') {
        if (id && ![...movementPart.options].some((option) => option.value === String(id))) {
            movementPart.add(new Option(`${sku} · ${name} (stok ${stock})`, id));
        }
        movementPart.value = id || '';
        movementForm.action = id ? `${movementBase}/${id}/movements` : '';
    }
    movementPart.addEventListener('change', () => setMovementPart(movementPart.value));
    document.querySelectorAll('[data-movement-id]').forEach((button) => button.addEventListener('click', () => {
        setMovementPart(button.dataset.movementId, button.dataset.movementSku, button.dataset.movementName, button.dataset.movementStock);
        movementDialog.showModal();
        populatePartSelect(movementPartSearch, movementPart, true);
    }));
    const movementQuantity = document.getElementById('movementQuantity');
    movementQuantity?.addEventListener('input', () => {
        const cursor = movementQuantity.selectionStart ?? movementQuantity.value.length;
        const digits = movementQuantity.value.replace(/\D/g, '');
        const nextCursor = movementQuantity.value.slice(0, cursor).replace(/\D/g, '').length;
        movementQuantity.value = digits;
        movementQuantity.setSelectionRange(nextCursor, nextCursor);
    });
    const movementUnitCost = document.getElementById('movementUnitCost');
    if (movementUnitCost) movementUnitCost.required = false;
    movementDialog.addEventListener('close', () => {
        movementForm.reset();
        setMovementPart('');
    });
</script>
<style>
    .inventory-edited-highlight { animation: inventory-edited-pulse 3s ease-out; outline: 3px solid #f0b429; outline-offset: -3px; background-color: #fff8db !important; }
    @keyframes inventory-edited-pulse { 0%, 60% { background-color: #ffe08a; } 100% { background-color: #fff8db; } }
</style>
<script>
    (() => {
        const editedId = new URLSearchParams(window.location.search).get('edited');
        if (!editedId) return;
        const selector = `[data-spare-part-id="${CSS.escape(editedId)}"], [data-part-id="${CSS.escape(editedId)}"]`;
        let row = document.querySelector(selector);
        if (!row) {
            const link = [...document.querySelectorAll('a, form')].find((element) =>
                (element.href || element.action || '').match(new RegExp(`/(?:parts|inventory(?:/spare-parts)?)/${editedId}(?:/edit)?(?:$|[/?])`))
            );
            row = link?.closest('tr, .inventory-card, .part-card');
        }
        if (row) {
            row.classList.add('inventory-edited-highlight');
            row.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    })();
</script>
<script>
    (() => {
        const editForm = null;
        if (!editForm) return;

        const fieldFor = (selector) => editForm.querySelector(selector)?.closest('.field, .form-group, .mb-3, .col, [class*="col-"]');
        const unitField = fieldFor('[name="unit"]');
        const priceFields = ['hj1', 'hj2', 'hj3', 'hj4', 'hj5'].map((name) => fieldFor(`[name="${name}"]`)).filter(Boolean);
        const contentField = editForm.querySelector('[name*="[conversion_quantity]"]')?.closest('.field, .form-group, .mb-3, .col, [class*="col-"]');
        if (unitField && priceFields.length && contentField) {
            const row = document.createElement('div');
            row.className = 'inventory-price-unit-row';
            [unitField, ...priceFields, contentField].forEach((field) => row.append(field));
            const first = unitField.parentElement;
            first.parentElement.insertBefore(row, first);
        }

        const syncUnitPrices = (unitRow) => {
            const conversion = Number(unitRow.querySelector('[name*="[conversion_quantity]"]')?.value || 1);
            if (!Number.isFinite(conversion) || conversion < 1) return;
            ['hj1', 'hj2', 'hj3', 'hj4', 'hj5'].forEach((priceName) => {
                const price = unitRow.querySelector(`[name*="[${priceName}]"]`);
                const base = editForm.querySelector(`[name="${priceName}"]`);
                if (price && base && (!price.value || price.dataset.autoPrice === '1')) {
                    price.value = Math.round(Number(base.value || 0) * conversion);
                    price.dataset.autoPrice = '1';
                }
                price?.addEventListener('input', () => { price.dataset.autoPrice = '0'; });
            });
        };
        editForm.querySelectorAll('[name*="[conversion_quantity]"]').forEach((conversionInput) => {
            const unitRow = conversionInput.closest('.field, .form-group, .mb-3, .row, [class*="col-"]') || conversionInput.parentElement;
            syncUnitPrices(unitRow);
            conversionInput.addEventListener('input', () => syncUnitPrices(unitRow));
        });


    })();
</script>
<style>
    .inventory-price-unit-row { display: grid; grid-template-columns: minmax(110px, .8fr) repeat(5, minmax(80px, 1fr)) minmax(80px, .7fr); gap: .5rem; align-items: end; width: 100%; }
    .inventory-price-unit-row > * { min-width: 0; }
    @media (max-width: 900px) { .inventory-price-unit-row { grid-template-columns: repeat(4, minmax(90px, 1fr)); } }
    @media (max-width: 560px) { .inventory-price-unit-row { grid-template-columns: repeat(2, minmax(110px, 1fr)); } }
</style>
<script>
    (() => {
        const params = new URLSearchParams(window.location.search);
        const editId = params.get('edit');
        if (!editId) return;
        const form = [...document.querySelectorAll('form')].reverse().find((candidate) =>
            (candidate.querySelector('[name="sku"]') || candidate.querySelector('[name="code"]')) && candidate.querySelector('[name="hj1"]')
        );
        const modal = form?.closest('dialog, .modal');
        if (modal?.showModal) modal.showModal();
        else if (modal) {
            modal.classList.add('show');
            modal.style.display = 'block';
            modal.removeAttribute('aria-hidden');
        }
        // Hapus parameter pembuka setelah sekali dipakai agar menutup modal
        // tidak membuka form lagi saat halaman diproses ulang.
        params.delete('edit');
        const cleanUrl = `${window.location.pathname}?${params.toString()}`.replace(/\\?$/, '');
        window.history.replaceState({}, '', cleanUrl);
    })();
</script>
<script>
    (() => {
        let editedRow = null;
        let editor = null;
        let wasOpen = false;

        function pointToEditedRow() {
            if (!editedRow?.isConnected) return;
            document.querySelectorAll('.inventory-edited-highlight').forEach((row) => {
                row.classList.remove('inventory-edited-highlight');
            });
            editedRow.classList.add('inventory-edited-highlight');
            editedRow.setAttribute('tabindex', '-1');
            requestAnimationFrame(() => {
                editedRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
                editedRow.focus({ preventScroll: true });
            });
        }

        // Remember the actual row before the existing edit handler opens its form.
        document.addEventListener('click', (event) => {
            const button = event.target.closest('button, a, [role="button"]');
            const row = button?.closest('tr, .inventory-card, .part-card');
            if (!row || button.closest('dialog, .modal')) return;
            const label = [button.textContent, button.title, button.getAttribute('aria-label'),
                button.className, button.getAttribute('onclick'), ...Object.keys(button.dataset)].join(' ');
            if (!/edit|ubah/i.test(label)) return;
            editedRow = row;
            editor = null;
            wasOpen = false;
        }, true);

        function isOpen(element) {
            return element.matches('dialog') ? element.open
                : !element.hidden && getComputedStyle(element).display !== 'none'
                    && getComputedStyle(element).visibility !== 'hidden';
        }

        // Observe the existing modal lifecycle without reopening it or navigating away.
        const observer = new MutationObserver(() => {
            if (!editedRow) return;
            if (!editor) {
                editor = [...document.querySelectorAll('dialog, .modal')].find((element) =>
                    isOpen(element) && element.querySelector('[name="sku"], [name="code"]')
                );
            }
            if (!editor) return;
            const open = editor.isConnected && isOpen(editor);
            if (wasOpen && !open) {
                wasOpen = false;
                editor = null;
                pointToEditedRow();
            } else {
                wasOpen = open;
            }
        });
        observer.observe(document.body, {
            subtree: true, childList: true, attributes: true,
            attributeFilter: ['open', 'hidden', 'class', 'style', 'aria-hidden'],
        });
    })();
</script>
@include('inventory.save-in-place')
@include('partials.menu-icons')
<style>
    .hj-group {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 10px;
        padding: 12px;
        border: 1px solid #d7e0d9;
        border-radius: 7px;
        background: #f4f9f5;
    }

    .hj-item {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 0;
    }

    .hj-item label {
        font-size: 11px;
        font-weight: 700;
        color: #53625b;
        text-transform: uppercase;
        letter-spacing: .03em;
    }

    .hj-item input {
        width: 100%;
        min-height: 37px;
        border: 1px solid var(--line);
        border-radius: 5px;
        padding: 8px 10px;
        background: #fff;
        color: var(--ink);
        font-size: 13px;
        outline: none;
    }

    .part-code {
        font-family: 'Space Grotesk', ui-monospace, monospace;
        font-size: 12px;
        font-weight: 600;
        color: #44534c;
        letter-spacing: .02em;
        white-space: nowrap;
    }

    .extra-unit-block {
        margin-bottom: 12px;
        padding: 12px;
        border: 1px dashed #cbd7ce;
        border-radius: 7px;
        background: #fbfdfb;
    }

    .extra-unit-head {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
    }

    .extra-unit-head input {
        min-height: 37px;
        border: 1px solid var(--line);
        border-radius: 5px;
        padding: 8px 10px;
        background: #fff;
        font-size: 13px;
    }

    .extra-unit-head .unit-name { flex: 1; min-width: 0; }
    .extra-unit-head .unit-conv { width: 130px; }
    .extra-unit-head .unit-isi-label { font-size: 12px; color: #75817c; white-space: nowrap; }
    .extra-unit-head .unit-remove { flex: none; min-height: 37px; padding: 0 12px; border: 1px solid var(--line); border-radius: 5px; background: #fff; }

    @media (max-width: 720px) {
        .hj-group { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 390px) {
        .hj-group { grid-template-columns: 1fr; }
    }
</style>
<script>
(function () {
    const form = document.getElementById('partForm');
    if (!form) return;
    const hj1 = document.getElementById('hj1');
    if (!hj1) return;
    const hjOther = ['hj2', 'hj3', 'hj4', 'hj5']
        .map((id) => document.getElementById(id))
        .filter(Boolean);
    const custom = new Set();

    function syncFromDefault() {
        const value = hj1.value;
        hjOther.forEach((field) => {
            if (!custom.has(field.id)) field.value = value;
        });
    }

    function markCustom(field) {
        custom.add(field.id);
    }

    function resetCustomFlags() {
        custom.clear();
        const value = hj1.value;
        hjOther.forEach((field) => {
            // HJ2-HJ5 yang nilainya berbeda dari HJ1 dianggap diisi manual.
            if (field.value !== value) custom.add(field.id);
        });
    }

    window.resetHjPrices = resetCustomFlags;

    hj1.addEventListener('input', syncFromDefault);
    hjOther.forEach((field) => {
        field.addEventListener('input', () => markCustom(field));
    });

    // Tampilkan nama satuan pada label harga.
    const unitField = document.getElementById('unit');
    if (unitField) {
        function syncUnitLabels() {
            const unitName = unitField.value.trim() || 'pcs';
            document.querySelectorAll('.unit-label').forEach((span) => { span.textContent = unitName; });
        }
        unitField.addEventListener('input', syncUnitLabels);
        window.syncUnitLabels = syncUnitLabels;
        syncUnitLabels();
    }
})();
(function () {
    const extraUnitsList = document.getElementById('extraUnitsList');
    const addExtraUnitBtn = document.getElementById('addExtraUnit');
    if (!extraUnitsList || !addExtraUnitBtn) return;
    const hjNames = @json($hjNames);
    const escUnit = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    function addExtraUnitBlock(unit) {
        unit = unit || {};
        const block = document.createElement('div');
        block.className = 'extra-unit-block';
        const hjInputs = ['hj1', 'hj2', 'hj3', 'hj4', 'hj5'].map(k => {
            const label = hjNames[k] || k.toUpperCase();
            return '<div class="hj-item"><label>' + label + '</label><input class="unit-' + k + ' money-input" type="text" inputmode="decimal" value="' + formatMoneyInput(unit[k] ?? 0) + '"></div>';
        }).join('');
        block.innerHTML = '<div class="extra-unit-head"><input class="unit-name" maxlength="24" placeholder="Nama satuan (mis. dus)" value="' + escUnit(unit.name || '') + '"><input class="unit-conv" type="number" min="1" step="1" placeholder="Isi (mis. 12)" value="' + (unit.conversion_quantity || '') + '"><small class="unit-isi-label"></small><button class="unit-remove" type="button" data-remove-unit>✕</button></div><div class="hj-group">' + hjInputs + '</div>';
        extraUnitsList.appendChild(block);
        reindexExtraUnits();
        updateUnitIsiLabels();
    }

    function reindexExtraUnits() {
        [...extraUnitsList.querySelectorAll('.extra-unit-block')].forEach((block, i) => {
            block.querySelector('.unit-name').name = 'units[' + i + '][name]';
            block.querySelector('.unit-conv').name = 'units[' + i + '][conversion_quantity]';
            ['hj1', 'hj2', 'hj3', 'hj4', 'hj5'].forEach(k => {
                block.querySelector('.unit-' + k).name = 'units[' + i + '][' + k + ']';
            });
        });
    }

    function updateUnitIsiLabels() {
        const unitName = (document.getElementById('unit')?.value || '').trim() || 'pcs';
        extraUnitsList.querySelectorAll('.extra-unit-block').forEach(block => {
            const conv = block.querySelector('.unit-conv').value.trim();
            block.querySelector('.unit-isi-label').textContent = conv ? ('isi ' + conv + ' ' + unitName) : '';
        });
    }

    addExtraUnitBtn.addEventListener('click', () => addExtraUnitBlock());
    extraUnitsList.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-remove-unit]');
        if (btn) { btn.closest('.extra-unit-block').remove(); reindexExtraUnits(); }
    });
    extraUnitsList.addEventListener('input', (e) => {
        if (e.target.classList.contains('unit-conv')) updateUnitIsiLabels();
    });
    document.getElementById('unit')?.addEventListener('input', updateUnitIsiLabels);

    window.loadExtraUnits = function (units) {
        extraUnitsList.innerHTML = '';
        (units || []).forEach(u => addExtraUnitBlock(u));
    };
    window.clearExtraUnits = function () {
        extraUnitsList.innerHTML = '';
    };
})();
</script>
<script>
(function () {
    const form = document.getElementById('partForm');
    if (!form) return;

    function fieldList() {
        return Array.from(form.querySelectorAll('input, select, textarea')).filter((el) => {
            if (el.type === 'hidden' || el.disabled) return false;
            const style = window.getComputedStyle(el);
            return style.display !== 'none' && style.visibility !== 'hidden';
        });
    }

    form.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter') return;
        const target = event.target;
        if (!(target instanceof HTMLInputElement) && !(target instanceof HTMLSelectElement)) return;
        if (target.type === 'button' || target.type === 'submit') return;

        const fields = fieldList();
        const index = fields.indexOf(target);
        if (index === -1 || index === fields.length - 1) return;

        event.preventDefault();
        const next = fields[index + 1];
        if (next) next.focus();
    });
})();
</script>
<script>
// Satuan tidak lagi meminta konversi; sistem memakai nilai bawaan 1.
document.querySelectorAll('input[name*="conversion_quantity"]').forEach(function (input) {
    input.value = input.value || '1';
    input.type = 'hidden';
    const field = input.closest('.form-group, .field, .col-md-2, .col-md-3, .col-md-4, .col-lg-2, .col-lg-3, .col-lg-4');
    if (field) {
        const label = field.querySelector('label');
        if (label) label.remove();
    }
});
</script>
<script>
(function () {
    const masterUnits = @json($masterUnits->pluck('name'));
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

    function makeUnitSelect(input) {
        if (!input || input.dataset.masterUnitSelect === '1') return;
        const select = document.createElement('select');
        select.name = input.name;
        select.id = input.id;
        select.className = input.className;
        select.required = input.required;
        masterUnits.forEach(function (name) {
            const option = new Option(name, name, false, input.value === name);
            select.appendChild(option);
        });
        input.replaceWith(select);
        select.dataset.masterUnitSelect = '1';
    }

    function addUnitButton(select) {
        if (select.dataset.masterUnitButton === '1') return;
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = '+ Tambah satuan';
        button.className = 'btn btn-secondary btn-sm';
        button.style.marginTop = '4px';
        button.addEventListener('click', async function () {
            const name = window.prompt('Nama satuan baru:');
            if (!name || !name.trim()) return;
            const response = await fetch('{{ route('inventory.units.master.store') }}', {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf},
                body: JSON.stringify({name: name.trim()})
            });
            const data = await response.json();
            if (!response.ok) {
                window.alert(data.message || 'Satuan gagal ditambahkan.');
                return;
            }
            document.querySelectorAll('select[data-master-unit-select="1"]').forEach(function (item) {
                if (![...item.options].some(option => option.value === data.name)) item.add(new Option(data.name, data.name));
            });
            select.value = data.name;
        });
        select.parentElement.appendChild(button);
        select.dataset.masterUnitButton = '1';
    }

    function syncUnitFields(root) {
        (root || document).querySelectorAll('input[name="unit"], input[name$="[name]"]').forEach(makeUnitSelect);
        document.querySelectorAll('select[data-master-unit-select="1"]').forEach(addUnitButton);
    }

    syncUnitFields(document);
    new MutationObserver(function () { syncUnitFields(document); }).observe(document.body, { childList: true, subtree: true });
})();
</script>
</body>
</html>
