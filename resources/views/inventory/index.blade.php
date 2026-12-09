<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Persediaan | Bengkel Karsa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--orange:#c46c37;--orange-soft:#fff0e5;--red:#b8453d;--shadow:0 12px 32px rgba(20,40,33,.12)}
        *{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:14px 'DM Sans',sans-serif}button,input,select,textarea{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}.shell{min-height:100vh}.sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}.brand-mark{width:37px;height:37px;background:var(--lime);color:var(--ink);display:grid;place-items:center;border-radius:10px}.brand strong{display:block;font:700 16px 'Space Grotesk',sans-serif;letter-spacing:0}.brand small{display:block;color:#a6b3ac;font-size:10px;letter-spacing:0;margin-top:3px}.nav-label{padding:0 10px 10px;color:#889890;text-transform:uppercase;font-size:10px;font-weight:700;letter-spacing:0}.nav-link{height:42px;padding:0 11px;display:flex;align-items:center;gap:12px;color:#b8c5bd;border-radius:7px;margin-bottom:4px;font-size:13px}.nav-link.active{background:#2c4239;color:#fff}.nav-link svg{width:17px;height:17px}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:11px;line-height:1.6}.side-bottom strong{display:block;color:#ecf0ea;font-size:12px}.workspace{margin-left:238px;padding:0 38px 44px;max-width:1800px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:12px}.user{display:flex;align-items:center;gap:10px;font-size:12px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700;color:var(--ink)}.page-head{display:flex;align-items:end;justify-content:space-between;padding:27px 0 23px}.eyebrow{font-size:10px;color:var(--green);font-weight:700;letter-spacing:0;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;letter-spacing:0;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:12px}.actions{display:flex;gap:9px}.btn{border:1px solid var(--line);background:var(--white);color:var(--ink);height:38px;padding:0 13px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-size:12px;font-weight:600;white-space:nowrap}.btn svg{width:15px;height:15px}.btn:hover{border-color:#9caca3}.btn-primary{background:var(--green);border-color:var(--green);color:white}.btn-primary:hover{background:#10573f;border-color:#10573f}.btn-quiet{border-color:transparent;background:transparent;color:var(--muted)}.btn-danger{color:var(--red)}.icon-btn{width:32px;height:32px;border:0;border-radius:5px;background:transparent;color:#7a8780;display:grid;place-items:center}.icon-btn:hover{background:#edf1ed;color:var(--ink)}.icon-btn svg{width:16px;height:16px}.notice{padding:11px 14px;border-radius:6px;margin:0 0 15px;font-size:12px}.notice.success{background:var(--green-soft);color:#205d43}.notice.error{background:var(--orange-soft);color:#8f4e29}.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px;margin-bottom:16px}.stat{background:var(--white);border:1px solid var(--line);border-radius:7px;padding:16px 18px;min-height:105px;position:relative;overflow:hidden}.stat:after{content:'';position:absolute;right:-20px;top:-25px;width:80px;height:80px;border:1px solid #e8eee8;border-radius:50%}.stat-label{color:var(--muted);font-size:11px;display:flex;align-items:center;gap:7px}.stat-label svg{width:15px;height:15px;color:var(--green)}.stat-value{font:600 24px 'Space Grotesk',sans-serif;letter-spacing:0;margin-top:13px}.stat-value small{font:500 11px 'DM Sans',sans-serif;color:var(--muted)}.low-banner{display:flex;align-items:center;gap:12px;background:#fff9eb;border:1px solid #f1e2bb;border-radius:7px;padding:12px 15px;margin-bottom:16px}.low-icon{width:31px;height:31px;background:#fff0cf;color:#ad7523;border-radius:6px;display:grid;place-items:center;flex:none}.low-icon svg{width:17px;height:17px}.low-copy{flex:1;min-width:0}.low-copy strong{font-size:12px}.low-copy span{display:block;color:#92784b;font-size:11px;margin-top:3px}.low-items{display:flex;gap:7px;overflow:auto;max-width:55%}.low-pill{background:#fff;border:1px solid #efdfb9;border-radius:4px;padding:6px 8px;white-space:nowrap;font-size:10px}.low-pill b{color:#a66125;margin-left:4px}.panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:16px}.panel-head{padding:16px 18px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:16px}.panel-title{font:600 15px 'Space Grotesk',sans-serif;letter-spacing:0}.panel-title small{font:400 11px 'DM Sans',sans-serif;color:var(--muted);margin-left:7px}.filters{display:flex;align-items:center;gap:8px}.search{position:relative}.search svg{position:absolute;left:10px;top:10px;width:15px;height:15px;color:#89968f}.field,.select{height:35px;border:1px solid var(--line);background:#fff;border-radius:5px;padding:0 10px;color:var(--ink);outline:none;font-size:11px}.search .field{padding-left:32px;width:205px}.field:focus,.select:focus,textarea:focus{border-color:#5a9a7b;box-shadow:0 0 0 3px #176d5212}.filter-check{display:flex;align-items:center;gap:6px;color:var(--muted);font-size:11px;white-space:nowrap}.filter-check input{accent-color:var(--green)}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:760px}th{text-align:left;color:#87928d;font-weight:600;font-size:10px;padding:11px 16px;background:#fbfcfa;border-bottom:1px solid var(--line);white-space:nowrap}td{padding:12px 16px;border-bottom:1px solid #edf0ed;font-size:11px;vertical-align:middle}tbody tr:last-child td{border-bottom:0}tbody tr:hover{background:#fbfcfa}.part-cell{display:flex;align-items:center;gap:10px;min-width:210px}.part-icon{width:34px;height:34px;border-radius:6px;background:#edf4ed;color:var(--green);display:grid;place-items:center;font:700 11px 'Space Grotesk',sans-serif;flex:none}.part-name{font-size:12px;font-weight:700;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.part-meta{font-size:10px;color:var(--muted);margin-top:3px}.sku{font:500 10px 'DM Sans',sans-serif;color:#66746d}.stock-count{font:600 14px 'Space Grotesk',sans-serif}.stock-count.low{color:var(--red)}.stock-tag{display:inline-block;margin-left:5px;padding:3px 6px;border-radius:3px;background:var(--orange-soft);color:#a2552b;font-size:9px}.price{font-weight:600;white-space:nowrap}.row-actions{display:flex;gap:1px;justify-content:end}.empty{text-align:center;padding:35px;color:var(--muted);font-size:12px}.pagination{padding:12px 16px;border-top:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;color:var(--muted);font-size:11px}.pagination nav{display:flex;gap:4px}.pagination a,.pagination span{padding:6px 9px;border:1px solid var(--line);border-radius:4px}.pagination [aria-current=page] span{background:var(--green);border-color:var(--green);color:#fff}.pagination [aria-disabled=true] span{opacity:.45}.lower-grid{display:grid;grid-template-columns:minmax(0,1.3fr) minmax(290px,.7fr);gap:16px}.movement-type{font-size:9px;font-weight:700;text-transform:uppercase;padding:4px 7px;border-radius:3px;letter-spacing:0}.movement-type.masuk{background:var(--green-soft);color:#206344}.movement-type.keluar{background:#fce9e8;color:#a64038}.movement-type.opname{background:#e8eff8;color:#42648f}.qty-plus{color:var(--green);font-weight:700}.qty-minus{color:var(--red);font-weight:700}.empty-small{padding:23px 18px;color:var(--muted);font-size:11px}.modal{width:min(590px,calc(100% - 28px));max-height:calc(100% - 28px);padding:0;border:0;border-radius:9px;box-shadow:var(--shadow);overflow:auto}.modal::backdrop{background:#12221db8;backdrop-filter:blur(2px)}.modal-head{padding:19px 22px 15px;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;align-items:start}.modal-head h2{font:600 18px 'Space Grotesk',sans-serif;letter-spacing:0;margin:0}.modal-head p{font-size:11px;color:var(--muted);margin:5px 0 0}.modal-body{padding:19px 22px}.modal-foot{padding:13px 22px;border-top:1px solid var(--line);display:flex;justify-content:end;gap:8px;background:#fbfcfa}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:13px}.form-field{display:flex;flex-direction:column;gap:6px}.form-field.full{grid-column:1/-1}.form-field label{font-size:10px;color:#53625b;font-weight:700}.form-field input,.form-field select,.form-field textarea{width:100%;min-height:37px;border:1px solid var(--line);border-radius:5px;padding:8px 10px;outline:none;color:var(--ink);background:#fff;font-size:12px}.form-field textarea{min-height:72px;resize:vertical}.form-help{font-size:10px;color:var(--muted);margin-top:1px}.validation{color:var(--red);font-size:10px}.manage-list{border:1px solid var(--line);border-radius:5px;margin-bottom:15px;max-height:180px;overflow:auto}.manage-item{display:flex;align-items:center;justify-content:space-between;padding:8px 10px;border-bottom:1px solid #edf0ed;font-size:11px}.manage-item:last-child{border-bottom:0}.manage-item small{color:var(--muted)}.mobile-menu{display:none}
        @media(max-width:1100px){.workspace{padding:0 22px 34px}.sidebar{width:210px}.workspace{margin-left:210px}.stats{grid-template-columns:repeat(2,minmax(0,1fr))}.low-items{max-width:43%}.panel-head{align-items:flex-start;flex-direction:column}.filters{width:100%;flex-wrap:wrap}}
        @media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.topbar{height:58px}.mobile-menu{display:grid;place-items:center;width:34px;height:34px;border:1px solid var(--line);background:white;border-radius:5px}.topbar-left{display:flex;align-items:center;gap:9px}.crumb{font-size:11px}.page-head{padding:23px 0 16px;align-items:flex-start;gap:12px;flex-direction:column}.page-head h1{font-size:24px}.actions{width:100%}.actions .btn{flex:1}.stats{gap:8px}.stat{padding:13px;min-height:93px}.stat-value{font-size:21px;margin-top:10px}.stat-label{font-size:10px}.low-banner{align-items:flex-start}.low-items{display:none}.low-copy span{line-height:1.5}.panel-head{padding:14px}.filters{display:grid;grid-template-columns:1fr 1fr;gap:7px}.search{grid-column:1/-1}.search .field{width:100%}.filters .select{width:100%}.filter-check{grid-column:1/-1}.panel-title{font-size:14px}.lower-grid{grid-template-columns:1fr;gap:12px}.modal-head,.modal-body{padding-left:16px;padding-right:16px}.modal-foot{padding-left:16px;padding-right:16px}}
        @media(max-width:390px){.stats{grid-template-columns:1fr 1fr}.stat-value{font-size:19px}.form-grid{grid-template-columns:1fr}.form-field.full{grid-column:auto}.actions .btn{font-size:10px;padding:0 8px}.pagination{align-items:flex-start;gap:10px;flex-direction:column}}
    </style>
    <style>
        .sidebar{overflow-y:auto}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;align-items:center;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:10px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-chevron{font-size:15px;transition:transform .15s}.nav-group-toggle[aria-expanded=true] .nav-chevron{transform:rotate(180deg)}.nav-submenu{padding-left:7px}.nav-submenu .nav-link{width:100%;height:38px;margin-bottom:2px;border:0;background:transparent;text-align:left}.nav-submenu .nav-link:hover{background:#22362e;color:#fff}.nav-submenu form{margin:0}.mobile-nav-groups details{border-bottom:1px solid var(--line);padding:10px 0}.mobile-nav-groups summary{font-weight:700;font-size:12px;cursor:pointer}.mobile-nav-groups a,.mobile-nav-groups form button{display:block;width:100%;padding:9px 10px;border:0;background:transparent;text-align:left;color:var(--ink);font-size:12px}.mobile-nav-groups a:hover,.mobile-nav-groups form button:hover{background:#f2f6f1}
    </style>
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('inventory.index') }}">
            <span class="brand-mark"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 18l3 3 5.3-5.3a5 5 0 0 0 6.4-6.4l-3.1 3.1-3-3 3.1-3.1Z"/></svg></span>
            <span><strong>KARSA</strong><small>WORKSHOP CONTROL</small></span>
        </a>
        <nav class="sidebar-menus" aria-label="Navigasi utama">
            <section class="nav-group">
                <button class="nav-group-toggle" type="button" aria-expanded="true" aria-controls="menu-master"><span>Master</span><span class="nav-chevron">⌄</span></button>
                <div class="nav-submenu" id="menu-master">
                    <a class="nav-link active" href="{{ route('inventory.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5z"/><path d="M8 8h8M8 12h8M8 16h4"/></svg>Persediaan</a>
                    <a class="nav-link" href="{{ route('inventory.index') }}#kategori">Kategori</a>
                    <a class="nav-link" href="{{ route('inventory.index') }}#pemasok">Pemasok</a>
                    <a class="nav-link" href="{{ route('customers.index') }}">Customer</a>
                </div>
            </section>
            <section class="nav-group">
                <button class="nav-group-toggle" type="button" aria-expanded="false" aria-controls="menu-transaksi"><span>Transaksi</span><span class="nav-chevron">⌄</span></button>
                <div class="nav-submenu" id="menu-transaksi" hidden>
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
        <div class="side-bottom"><strong>Manajemen bengkel</strong>Sistem persediaan spare part</div>
    </aside>

    <main class="workspace">
        <header class="topbar">
            <div class="topbar-left"><button class="mobile-menu" type="button" aria-label="Buka navigasi" onclick="document.getElementById('mobileNav').showModal()"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><span class="crumb">Bengkel / Persediaan</span></div>
            <div class="user"><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><span>{{ auth()->user()->name }}</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-quiet" type="submit">Keluar</button></form></div>
        </header>

        <section class="page-head">
            <div><div class="eyebrow">Pusat kontrol bengkel</div><h1>Persediaan spare part</h1><p>Pantau ketersediaan, nilai stok, dan pergerakan barang.</p></div>
            <div class="actions">
                <button class="btn" type="button" data-open="movementDialog"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14m-7-7h14"/></svg>Catat mutasi</button>
                <button class="btn btn-primary" type="button" data-open="partDialog" data-mode="create"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14m-7-7h14"/></svg>Tambah spare part</button>
            </div>
        </section>

        @if (session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="notice error" role="alert">{{ session('error') }}</div>@endif
        @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif

        <section class="stats">
            <article class="stat"><div class="stat-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/></svg>Jenis spare part</div><div class="stat-value">{{ number_format($stats['part_count'], 0, ',', '.') }} <small>jenis</small></div></article>
            <article class="stat"><div class="stat-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16v13H4zM8 7V4h8v3m-8 5h8"/></svg>Total unit tersedia</div><div class="stat-value">{{ number_format($stats['unit_count'], 0, ',', '.') }} <small>unit</small></div></article>
            <article class="stat"><div class="stat-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3v18m5-13H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>Nilai persediaan</div><div class="stat-value" style="font-size:21px">Rp {{ number_format($stats['inventory_value'], 0, ',', '.') }}</div></article>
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
                <thead><tr><th>SPARE PART</th><th>KATEGORI</th><th>STOK</th><th>HARGA JUAL</th><th>LOKASI</th><th style="text-align:right">AKSI</th></tr></thead>
                <tbody>
                    @forelse ($parts as $part)
                        <tr>
                            <td><div class="part-cell"><span class="part-icon">{{ strtoupper(substr($part->name, 0, 2)) }}</span><span><span class="part-name" title="{{ $part->name }}">{{ $part->name }}</span><span class="part-meta">{{ $part->sku }} · {{ $part->brand ?: 'Tanpa merek' }}{{ $part->vehicle_model ? ' · '.$part->vehicle_model : '' }}</span></span></div></td>
                            <td>{{ $part->category?->name ?? '—' }}</td>
                            <td><span class="stock-count {{ $part->stock <= $part->minimum_stock ? 'low' : '' }}">{{ $part->stock }}</span> <span class="part-meta">{{ $part->unit }}</span>@if ($part->stock <= $part->minimum_stock)<span class="stock-tag">Min. {{ $part->minimum_stock }}</span>@endif</td>
                            <td class="price">Rp {{ number_format((float) $part->selling_price, 0, ',', '.') }}</td>
                            <td>{{ $part->location ?: '—' }}</td>
                            <td><div class="row-actions">
                                <button class="icon-btn" type="button" title="Catat mutasi" aria-label="Catat mutasi {{ $part->name }}" data-movement-id="{{ $part->id }}" data-movement-name="{{ $part->name }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14m-7-7h14"/><circle cx="12" cy="12" r="9"/></svg></button>
                                <button class="icon-btn" type="button" title="Edit spare part" aria-label="Edit {{ $part->name }}" data-edit-part data-id="{{ $part->id }}" data-sku="{{ $part->sku }}" data-name="{{ $part->name }}" data-brand="{{ $part->brand }}" data-vehicle="{{ $part->vehicle_model }}" data-unit="{{ $part->unit }}" data-stock="{{ $part->stock }}" data-minimum="{{ $part->minimum_stock }}" data-purchase="{{ $part->purchase_price }}" data-selling="{{ $part->selling_price }}" data-location="{{ $part->location }}" data-category="{{ $part->category_id }}" data-supplier="{{ $part->supplier_id }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"/></svg></button>
                                <form method="POST" action="{{ route('inventory.destroy', $part) }}" onsubmit="return confirm('Hapus {{ addslashes($part->name) }}?')">@csrf @method('DELETE')<button class="icon-btn" type="submit" title="Hapus" aria-label="Hapus {{ $part->name }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg></button></form>
                            </div></td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty">Belum ada spare part yang cocok. Tambahkan item baru atau ubah filter pencarian.</div></td></tr>
                    @endforelse
                </tbody>
            </table></div>
            @if ($parts->hasPages())<div class="pagination"><span>Menampilkan {{ $parts->firstItem() }}–{{ $parts->lastItem() }} dari {{ $parts->total() }} item</span>{{ $parts->links() }}</div>@endif
        </section>

        <div class="lower-grid" id="riwayat">
            <section class="panel"><div class="panel-head"><div class="panel-title">Mutasi terbaru <small>8 aktivitas terakhir</small></div><button class="btn" type="button" data-open="movementDialog">Catat mutasi</button></div>
                @if ($recentMovements->isEmpty())<div class="empty-small">Belum ada aktivitas stok. Mutasi pertama akan muncul di sini.</div>@else
                    <div class="table-wrap"><table style="min-width:540px"><thead><tr><th>WAKTU</th><th>SPARE PART</th><th>JENIS</th><th>PERUBAHAN</th><th>STOK AKHIR</th></tr></thead><tbody>
                        @foreach ($recentMovements as $movement)<tr><td>{{ $movement->created_at->format('d/m/Y H:i') }}</td><td><strong>{{ $movement->sparePart?->name ?? 'Item dihapus' }}</strong><div class="part-meta">{{ $movement->reference ?: 'Tanpa referensi' }}</div></td><td><span class="movement-type {{ $movement->type }}">{{ $movement->type }}</span></td><td class="{{ $movement->type === 'masuk' ? 'qty-plus' : ($movement->type === 'keluar' ? 'qty-minus' : '') }}">{{ $movement->type === 'masuk' ? '+' : ($movement->type === 'keluar' ? '−' : '±') }}{{ $movement->quantity }}</td><td>{{ $movement->stock_after }}</td></tr>@endforeach
                    </tbody></table></div>
                @endif
            </section>
            <section class="panel"><div class="panel-head"><div class="panel-title">Katalog bengkel</div></div>
                <div id="kategori" style="padding:16px 18px;border-bottom:1px solid var(--line)"><div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:11px"><strong style="font-size:11px">Kategori</strong><button class="btn" type="button" data-open="categoryDialog">Kelola</button></div>
                    @forelse ($categories->take(4) as $category)<div style="display:flex;justify-content:space-between;padding:6px 0;font-size:11px"><span>{{ $category->name }}</span><span style="color:var(--muted)">{{ $category->spare_parts_count }} item</span></div>@empty<div class="empty-small" style="padding:0">Belum ada kategori.</div>@endforelse
                </div>
                <div id="pemasok" style="padding:16px 18px"><div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:11px"><strong style="font-size:11px">Pemasok</strong><button class="btn" type="button" data-open="supplierDialog">Kelola</button></div>
                    @forelse ($suppliers->take(3) as $supplier)<div style="display:flex;justify-content:space-between;padding:6px 0;font-size:11px;gap:12px"><span>{{ $supplier->name }}</span><span style="color:var(--muted)">{{ $supplier->phone ?: '—' }}</span></div>@empty<div class="empty-small" style="padding:0">Belum ada pemasok.</div>@endforelse
                </div>
            </section>
        </div>
    </main>
</div>

<dialog class="modal" id="partDialog"><form id="partForm" method="POST" action="{{ route('inventory.store') }}">@csrf<input type="hidden" name="_method" id="partMethod" value="POST">
    <div class="modal-head"><div><h2 id="partTitle">Tambah spare part</h2><p>Lengkapi identitas dan parameter persediaan.</p></div><button class="icon-btn" type="button" data-close aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg></button></div>
    <div class="modal-body"><div class="form-grid">
        <div class="form-field"><label for="sku">SKU / Kode barang *</label><input id="sku" name="sku" required maxlength="80" placeholder="Contoh: OIL-10W40-1L"></div>
        <div class="form-field"><label for="partName">Nama spare part *</label><input id="partName" name="name" required maxlength="160" placeholder="Contoh: Oli mesin 10W-40"></div>
        <div class="form-field"><label for="brand">Merek</label><input id="brand" name="brand" maxlength="100"></div>
        <div class="form-field"><label for="vehicle">Model kendaraan</label><input id="vehicle" name="vehicle_model" maxlength="120" placeholder="Contoh: Honda Vario 160"></div>
        <div class="form-field"><label for="partCategory">Kategori</label><select id="partCategory" name="category_id"><option value="">Pilih kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></div>
        <div class="form-field"><label for="partSupplier">Pemasok</label><select id="partSupplier" name="supplier_id"><option value="">Pilih pemasok</option>@foreach ($suppliers as $supplier)<option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach</select></div>
        <div class="form-field"><label for="unit">Satuan *</label><input id="unit" name="unit" required maxlength="24" value="pcs"></div>
        <div class="form-field" id="initialStockField"><label for="initialStock">Stok awal *</label><input id="initialStock" name="initial_stock" type="number" min="0" step="1" value="0"><span class="form-help">Akan dicatat sebagai saldo awal.</span></div>
        <div class="form-field"><label for="minimumStock">Batas stok minimum *</label><input id="minimumStock" name="minimum_stock" type="number" min="0" step="1" value="5" required></div>
        <div class="form-field"><label for="location">Lokasi penyimpanan</label><input id="location" name="location" maxlength="120" placeholder="Contoh: Rak A-02"></div>
        <div class="form-field"><label for="purchasePrice">Harga beli (Rp) *</label><input id="purchasePrice" name="purchase_price" type="number" min="0" step="100" value="0" required></div>
        <div class="form-field"><label for="sellingPrice">Harga jual (Rp) *</label><input id="sellingPrice" name="selling_price" type="number" min="0" step="100" value="0" required></div>
    </div></div><div class="modal-foot"><button class="btn" type="button" data-close>Batal</button><button class="btn btn-primary" type="submit">Simpan spare part</button></div>
</form></dialog>

<dialog class="modal" id="movementDialog"><form id="movementForm" method="POST" action="">@csrf
    <div class="modal-head"><div><h2>Catat mutasi stok</h2><p>Setiap perubahan tersimpan di riwayat persediaan.</p></div><button class="icon-btn" type="button" data-close aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg></button></div>
    <div class="modal-body"><div class="form-grid">
        <div class="form-field full"><label for="movementPart">Spare part *</label><select id="movementPart" required><option value="">Pilih spare part</option>@foreach ($allParts as $part)<option value="{{ $part->id }}">{{ $part->sku }} · {{ $part->name }} (stok {{ $part->stock }})</option>@endforeach</select></div>
        <div class="form-field"><label for="movementType">Jenis mutasi *</label><select name="type" id="movementType" required><option value="masuk">Barang masuk</option><option value="keluar">Barang keluar</option><option value="opname">Penyesuaian stok (opname)</option></select></div>
        <div class="form-field"><label for="movementQuantity" id="quantityLabel">Jumlah *</label><input id="movementQuantity" name="quantity" type="number" min="1" step="1" required><span class="form-help" id="quantityHelp">Jumlah unit yang diterima.</span></div>
        <div class="form-field full"><label for="reference">Referensi / nomor nota</label><input id="reference" name="reference" maxlength="120" placeholder="Contoh: PO-2026-001"></div>
        <div class="form-field full"><label for="notes">Catatan</label><textarea id="notes" name="notes" maxlength="1000" placeholder="Keterangan tambahan"></textarea></div>
    </div></div><div class="modal-foot"><button class="btn" type="button" data-close>Batal</button><button class="btn btn-primary" type="submit">Simpan mutasi</button></div>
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

<dialog class="modal" id="supplierDialog"><form method="POST" action="{{ route('suppliers.store') }}">@csrf
    <div class="modal-head"><div><h2>Kelola pemasok</h2><p>Kontak toko dan distributor spare part.</p></div><button class="icon-btn" type="button" data-close aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg></button></div>
    <div class="modal-body"><div class="manage-list">@forelse ($suppliers as $supplier)<div class="manage-item"><span>{{ $supplier->name }} <small>· {{ $supplier->phone ?: 'tanpa nomor' }}</small></span><form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" onsubmit="return confirm('Hapus pemasok {{ addslashes($supplier->name) }}?')">@csrf @method('DELETE')<button class="icon-btn" type="submit" aria-label="Hapus pemasok {{ $supplier->name }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg></button></form></div>@empty<div class="empty-small">Belum ada pemasok.</div>@endforelse</div><div class="form-grid"><div class="form-field full"><label for="supplierName">Nama pemasok *</label><input id="supplierName" name="name" required maxlength="160"></div><div class="form-field"><label for="supplierPhone">Telepon</label><input id="supplierPhone" name="phone" maxlength="40"></div><div class="form-field"><label for="supplierEmail">Email</label><input id="supplierEmail" name="email" type="email" maxlength="160"></div><div class="form-field full"><label for="supplierAddress">Alamat</label><textarea id="supplierAddress" name="address" maxlength="1000"></textarea></div></div></div>
    <div class="modal-foot"><button class="btn" type="button" data-close>Tutup</button><button class="btn btn-primary" type="submit">Tambah pemasok</button></div>
</form></dialog>

<dialog class="modal" id="mobileNav"><div class="modal-head"><div><h2>KARSA</h2><p>Workshop control</p></div><button class="icon-btn" type="button" data-close aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg></button></div><div class="modal-body mobile-nav-groups">
    <details open><summary>Master</summary><a href="{{ route('inventory.index') }}">Persediaan</a><a href="{{ route('inventory.index') }}#kategori">Kategori</a><a href="{{ route('inventory.index') }}#pemasok">Pemasok</a><a href="{{ route('customers.index') }}">Customer</a></details>
    <details><summary>Transaksi</summary><a href="{{ route('purchases.index') }}">Pembelian</a><a href="{{ route('debts.index') }}">Hutang</a><a href="{{ route('sales.index') }}">Penjualan</a></details>
    <details><summary>Laporan</summary><a href="{{ route('debts.index') }}#laporan-hutang">Laporan hutang</a><a href="{{ route('sales.index') }}#riwayat-transaksi">Riwayat penjualan</a><a href="{{ route('sales.index') }}#riwayat-transaksi">Penjualan kredit</a><a href="{{ route('inventory.index') }}#riwayat">Riwayat mutasi stok</a></details>
    <details><summary>Utility</summary><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form></details>
</div></dialog>

<script>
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
    }));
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
    }
    document.querySelectorAll('[data-edit-part]').forEach((button) => button.addEventListener('click', () => {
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
        document.getElementById('brand').value = data.brand;
        document.getElementById('vehicle').value = data.vehicle;
        document.getElementById('unit').value = data.unit;
        document.getElementById('minimumStock').value = data.minimum;
        document.getElementById('purchasePrice').value = data.purchase;
        document.getElementById('sellingPrice').value = data.selling;
        document.getElementById('location').value = data.location;
        document.getElementById('partCategory').value = data.category;
        document.getElementById('partSupplier').value = data.supplier;
        partDialog.showModal();
    }));

    const categoryEditDialog = document.getElementById('categoryEditDialog');
    const categoryEditForm = document.getElementById('categoryEditForm');
    const categoryBase = @json(url('/categories'));
    document.querySelectorAll('[data-edit-category]').forEach((button) => button.addEventListener('click', () => {
        categoryEditForm.action = `${categoryBase}/${button.dataset.id}`;
        document.getElementById('editCategoryName').value = button.dataset.name;
        categoryEditDialog.showModal();
    }));

    const movementDialog = document.getElementById('movementDialog');
    const movementForm = document.getElementById('movementForm');
    const movementBase = @json(url('/parts'));
    const movementPart = document.getElementById('movementPart');
    function setMovementPart(id) {
        movementPart.value = id || '';
        movementForm.action = id ? `${movementBase}/${id}/movements` : '';
    }
    movementPart.addEventListener('change', () => setMovementPart(movementPart.value));
    document.querySelectorAll('[data-movement-id]').forEach((button) => button.addEventListener('click', () => {
        setMovementPart(button.dataset.movementId);
        movementDialog.showModal();
    }));
    document.getElementById('movementType').addEventListener('change', (event) => {
        const opname = event.target.value === 'opname';
        document.getElementById('movementQuantity').min = opname ? '0' : '1';
        document.getElementById('quantityLabel').textContent = opname ? 'Jumlah fisik saat ini *' : 'Jumlah *';
        document.getElementById('quantityHelp').textContent = opname ? 'Masukkan jumlah hasil hitung fisik.' : 'Jumlah unit yang ' + (event.target.value === 'masuk' ? 'diterima.' : 'dikeluarkan.');
    });
    movementDialog.addEventListener('close', () => {
        movementForm.reset();
        setMovementPart('');
        document.getElementById('movementType').dispatchEvent(new Event('change'));
    });
</script>
</body>
</html>