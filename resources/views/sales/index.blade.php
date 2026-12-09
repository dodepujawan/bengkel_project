<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Penjualan | Bengkel Karsa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--red:#b8453d;--shadow:0 12px 32px rgba(20,40,33,.12)}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:14px 'DM Sans',sans-serif}button,input,textarea{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}.sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}.brand-mark{width:37px;height:37px;background:var(--lime);color:var(--ink);display:grid;place-items:center;border-radius:10px}.brand strong{display:block;font:700 16px 'Space Grotesk',sans-serif;letter-spacing:0}.brand small{display:block;color:#a6b3ac;font-size:10px;letter-spacing:0;margin-top:3px}.nav-label{padding:0 10px 10px;color:#889890;text-transform:uppercase;font-size:10px;font-weight:700;letter-spacing:0}.nav-link{height:42px;padding:0 11px;display:flex;align-items:center;gap:12px;color:#b8c5bd;border-radius:7px;margin-bottom:4px;font-size:13px}.nav-link.active{background:#2c4239;color:#fff}.nav-link svg{width:17px;height:17px}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:11px;line-height:1.6}.side-bottom strong{display:block;color:#ecf0ea;font-size:12px}.workspace{margin-left:238px;padding:0 38px 44px;max-width:1800px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:12px}.user{display:flex;align-items:center;gap:10px;font-size:12px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700;color:var(--ink)}.btn{border:1px solid var(--line);background:var(--white);color:var(--ink);height:38px;padding:0 13px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-size:12px;font-weight:600;white-space:nowrap}.btn:hover{border-color:#9caca3}.btn-primary{background:var(--green);border-color:var(--green);color:white}.btn-primary:hover{background:#10573f}.btn svg{width:15px;height:15px}.page-head{display:flex;align-items:end;justify-content:space-between;padding:27px 0 23px}.eyebrow{font-size:10px;color:var(--green);font-weight:700;letter-spacing:0;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;letter-spacing:0;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:12px}.stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px;margin-bottom:17px}.stat{background:var(--white);border:1px solid var(--line);border-radius:7px;padding:16px 18px;min-height:100px}.stat-label{color:var(--muted);font-size:11px}.stat-value{font:600 24px 'Space Grotesk',sans-serif;letter-spacing:0;margin-top:13px}.stat-value small{font:500 11px 'DM Sans',sans-serif;color:var(--muted)}.panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:16px}.panel-head{padding:16px 18px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:12px}.panel-title{font:600 15px 'Space Grotesk',sans-serif;letter-spacing:0}.panel-title small{font:400 11px 'DM Sans',sans-serif;color:var(--muted);margin-left:7px}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:680px}th{text-align:left;color:#87928d;font-weight:600;font-size:10px;padding:11px 16px;background:#fbfcfa;border-bottom:1px solid var(--line);white-space:nowrap}td{padding:12px 16px;border-bottom:1px solid #edf0ed;font-size:11px;vertical-align:middle}tbody tr:last-child td{border-bottom:0}tbody tr:hover{background:#fbfcfa}.code{font:600 11px 'DM Sans',sans-serif;color:var(--green)}.sub{font-size:10px;color:var(--muted);margin-top:3px}.price{font-weight:700;white-space:nowrap}.status{display:inline-block;padding:4px 7px;border-radius:4px;background:var(--green-soft);color:#205d43;font-size:9px;font-weight:700}.status.off{background:#f0f1ee;color:#727b76}.actions{display:flex;gap:7px}.icon-btn{width:31px;height:31px;border:0;border-radius:5px;background:transparent;color:#7a8780;display:grid;place-items:center}.icon-btn:hover{background:#edf1ed;color:var(--ink)}.icon-btn svg{width:16px;height:16px}.empty{text-align:center;padding:35px;color:var(--muted);font-size:12px}.pagination{padding:12px 16px;border-top:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;color:var(--muted);font-size:11px}.pagination nav{display:flex;gap:4px}.pagination a,.pagination span{padding:6px 9px;border:1px solid var(--line);border-radius:4px}.pagination [aria-current=page] span{background:var(--green);border-color:var(--green);color:#fff}.notice{padding:11px 14px;border-radius:6px;margin:0 0 15px;font-size:12px}.notice.success{background:var(--green-soft);color:#205d43}.notice.error{background:#fff0e5;color:#8f4e29}.modal{width:min(560px,calc(100% - 28px));max-height:calc(100% - 28px);padding:0;border:0;border-radius:9px;box-shadow:var(--shadow);overflow:auto}.modal::backdrop{background:#12221db8;backdrop-filter:blur(2px)}.modal-head{padding:19px 22px 15px;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;align-items:start}.modal-head h2{font:600 18px 'Space Grotesk',sans-serif;letter-spacing:0;margin:0}.modal-head p{font-size:11px;color:var(--muted);margin:5px 0 0}.modal-body{padding:19px 22px}.modal-foot{padding:13px 22px;border-top:1px solid var(--line);display:flex;justify-content:end;gap:8px;background:#fbfcfa}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:13px}.form-field{display:flex;flex-direction:column;gap:6px}.form-field.full{grid-column:1/-1}.form-field label{font-size:10px;color:#53625b;font-weight:700}.form-field input,.form-field textarea{width:100%;min-height:37px;border:1px solid var(--line);border-radius:5px;padding:8px 10px;outline:none;color:var(--ink);background:#fff;font-size:12px}.form-field textarea{min-height:72px;resize:vertical}.manage-list{border:1px solid var(--line);border-radius:5px;max-height:165px;overflow:auto;margin-bottom:15px}.manage-item{display:flex;align-items:center;justify-content:space-between;padding:8px 10px;border-bottom:1px solid #edf0ed;font-size:11px}.manage-item:last-child{border-bottom:0}.manage-item small{color:var(--muted)}@media(max-width:1000px){.workspace{margin-left:210px;padding:0 22px 34px}.sidebar{width:210px}.stats{grid-template-columns:repeat(3,minmax(0,1fr))}}@media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.topbar{height:58px}.crumb{font-size:11px}.page-head{padding:23px 0 16px;align-items:flex-start;gap:12px;flex-direction:column}.page-head h1{font-size:24px}.stats{grid-template-columns:1fr 1fr;gap:8px}.stat{padding:13px;min-height:88px}.stat-value{font-size:21px;margin-top:10px}.panel-head{padding:14px}.form-grid{grid-template-columns:1fr}.form-field.full{grid-column:auto}}@media(max-width:390px){.stats{grid-template-columns:1fr 1fr}.page-head .btn{width:100%}}
    </style>
    <style>
        .status.draft{background:#fff0d6;color:#966218}.draft-count{padding:12px 15px;margin-bottom:15px;border:1px solid #efdfb9;border-radius:6px;background:#fff9eb;color:#775927;font-size:11px}.draft-count a{font-weight:700;text-decoration:underline;text-underline-offset:2px}.sales-status{display:inline-block;padding:4px 7px;border-radius:4px;background:var(--green-soft);color:#205d43;font-size:9px;font-weight:700;text-transform:uppercase}.sales-status.draft{background:#fff0d6;color:#966218}
        @media(max-width:1000px){.stats{grid-template-columns:repeat(2,minmax(0,1fr))}}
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
                <a class="nav-link active" href="{{ route('sales.index') }}">Penjualan</a>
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
    <header class="topbar"><span class="crumb">Bengkel / Penjualan</span><div class="user"><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn" type="submit">Keluar</button></form></div></header>
    <section class="page-head"><div><div class="eyebrow">Kasir bengkel</div><h1>Transaksi penjualan</h1><p>Gabungkan jasa servis dan spare part dalam satu nota.</p></div><div class="actions"><a class="btn btn-primary" href="{{ route('sales.create') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14m-7-7h14"/></svg>Transaksi baru</a></div></section>
    @if (session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
    <section class="panel" id="riwayat-transaksi"><div class="panel-head"><div class="panel-title">Riwayat transaksi <small>{{ $sales->total() }} nota</small></div></div><div class="table-wrap"><table><thead><tr><th>NOMOR TRANSAKSI</th><th>PELANGGAN / KENDARAAN</th><th>ITEM</th><th>STATUS</th><th>PEMBAYARAN</th><th>TOTAL</th><th>WAKTU</th><th></th></tr></thead><tbody>
        @forelse ($sales as $sale)<tr><td><a class="code" href="{{ $sale->status === 'draft' ? route('sales.edit', $sale) : route('sales.show', $sale) }}">{{ $sale->number }}</a><div class="sub">{{ $sale->user?->name ?? 'Pengguna dihapus' }}</div></td><td>{{ $sale->customer_name ?: 'Pelanggan umum' }}<div class="sub">{{ $sale->vehicle_plate ?: 'Tanpa nomor polisi' }}{{ $sale->vehicle_model ? ' · '.$sale->vehicle_model : '' }}</div></td><td>{{ $sale->items_count }} baris</td><td><span class="sales-status {{ $sale->status === 'draft' ? 'draft' : '' }}">{{ $sale->status === 'draft' ? 'Draft' : 'Selesai' }}</span></td><td style="text-transform:uppercase">{{ $sale->status === 'draft' ? 'Belum dibayar' : ($sale->payment_method === 'credit' ? 'Kredit · Piutang' : $sale->payment_method) }}</td><td class="price">Rp {{ number_format((float) $sale->total, 0, ',', '.') }}</td><td>{{ ($sale->finished_at ?? $sale->created_at)->format('d/m/Y H:i') }}</td><td>@if ($sale->status === 'draft')<div class="actions"><a class="btn" href="{{ route('sales.edit', $sale) }}">Edit</a><a class="btn btn-primary" href="{{ route('sales.edit', ['sale' => $sale, 'action' => 'payment']) }}">Posting</a><form method="POST" action="{{ route('sales.drafts.destroy', $sale) }}" onsubmit="return confirm('Hapus Draft {{ addslashes($sale->number) }}?')">@csrf @method('DELETE')<button class="btn" type="submit">Delete</button></form></div>@else<a class="btn" href="{{ route('sales.show', $sale) }}">Lihat invoice</a>@endif</td></tr>@empty<tr><td colspan="8"><div class="empty">Belum ada transaksi. Buat transaksi pertama untuk mulai mencatat penjualan.</div></td></tr>@endforelse
    </tbody></table></div>@if ($sales->hasPages())<div class="pagination"><span>Menampilkan {{ $sales->firstItem() }}–{{ $sales->lastItem() }} dari {{ $sales->total() }} nota</span>{{ $sales->links() }}</div>@endif</section>
</main>

<script>
    document.querySelectorAll('.nav-group-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            document.getElementById(toggle.getAttribute('aria-controls')).hidden = expanded;
        });
    });
</script>
</body>
</html>