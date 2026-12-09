<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Master customer | Bengkel Karsa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--red:#b8453d;--shadow:0 12px 32px rgba(20,40,33,.12)}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:14px 'DM Sans',sans-serif}button,input{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}.sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5;overflow-y:auto}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}.brand-mark{width:37px;height:37px;background:var(--lime);color:var(--ink);display:grid;place-items:center;border-radius:10px}.brand strong{display:block;font:700 16px 'Space Grotesk',sans-serif}.brand small{display:block;color:#a6b3ac;font-size:10px;margin-top:3px}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;align-items:center;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:10px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-chevron{font-size:15px;transition:transform .15s}.nav-group-toggle[aria-expanded=true] .nav-chevron{transform:rotate(180deg)}.nav-submenu{padding-left:7px}.nav-link{height:38px;padding:0 11px;display:flex;align-items:center;color:#b8c5bd;border-radius:7px;margin-bottom:2px;font-size:13px}.nav-link.active,.nav-link:hover{background:#2c4239;color:#fff}.nav-submenu form{margin:0}.nav-submenu form button{width:100%;border:0;background:transparent;text-align:left}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:11px}.side-bottom strong{display:block;color:#ecf0ea;font-size:12px}.workspace{margin-left:238px;padding:0 38px 44px;max-width:1500px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:12px}.user{display:flex;align-items:center;gap:10px;font-size:12px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700}.page-head{display:flex;align-items:end;justify-content:space-between;padding:27px 0 20px}.eyebrow{font-size:10px;color:var(--green);font-weight:700;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:12px}.panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:16px}.panel-head{padding:16px 18px;border-bottom:1px solid var(--line);font:600 15px 'Space Grotesk',sans-serif}.panel-body{padding:18px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;max-width:700px}.form-field{display:flex;flex-direction:column;gap:6px}.form-field label{font-size:10px;color:#53625b;font-weight:700}.form-field input{width:100%;height:38px;border:1px solid var(--line);border-radius:5px;padding:8px 10px;outline:none;font-size:12px}.form-field input:focus{border-color:#5a9a7b;box-shadow:0 0 0 3px #176d5212}.form-field.full{grid-column:1/-1}.btn{border:1px solid var(--line);background:var(--white);color:var(--ink);height:36px;padding:0 12px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;gap:7px;font-size:11px;font-weight:600;white-space:nowrap}.btn-primary{background:var(--green);border-color:var(--green);color:white}.btn-danger{color:var(--red)}.form-actions{display:flex;justify-content:flex-end;gap:7px}.notice{padding:11px 14px;border-radius:6px;margin:0 0 15px;font-size:12px}.notice.success{background:var(--green-soft);color:#205d43}.notice.error{background:#fff0e5;color:#8f4e29}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:680px}th{text-align:left;color:#87928d;font-weight:600;font-size:10px;padding:11px 13px;background:#fbfcfa;border-bottom:1px solid var(--line);white-space:nowrap}td{padding:10px 13px;border-bottom:1px solid #edf0ed;font-size:11px;vertical-align:middle}tbody tr:last-child td{border-bottom:0}.row-form{display:grid;grid-template-columns:minmax(150px,1fr) minmax(140px,.7fr) auto;gap:8px;align-items:center}.row-form input{height:34px;border:1px solid var(--line);border-radius:5px;padding:7px 9px;font-size:11px;min-width:0}.row-actions{display:flex;gap:6px}.pagination{padding:12px 16px;border-top:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;color:var(--muted);font-size:11px}.pagination nav{display:flex;gap:4px}.pagination a,.pagination span{padding:6px 9px;border:1px solid var(--line);border-radius:4px}.empty{text-align:center;padding:30px;color:var(--muted)}@media(max-width:1000px){.workspace{margin-left:210px;padding:0 22px 34px}.sidebar{width:210px}}@media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.topbar{height:58px}.page-head{padding:22px 0 16px;align-items:flex-start;flex-direction:column;gap:10px}.page-head h1{font-size:24px}.row-form{grid-template-columns:1fr 1fr}.row-actions{grid-column:1/-1;justify-content:flex-end}}
    </style>
</head>
<body>
<aside class="sidebar">
    <a class="brand" href="{{ route('inventory.index') }}"><span class="brand-mark">K</span><span><strong>KARSA</strong><small>WORKSHOP CONTROL</small></span></a>
    <nav class="sidebar-menus" aria-label="Navigasi utama">
        <section>
            <button class="nav-group-toggle" type="button" aria-expanded="true" aria-controls="menu-master"><span>Master</span><span class="nav-chevron">⌄</span></button>
            <div class="nav-submenu" id="menu-master">
                <a class="nav-link" href="{{ route('inventory.index') }}">Persediaan</a>
                <a class="nav-link" href="{{ route('inventory.index') }}#kategori">Kategori</a>
                <a class="nav-link" href="{{ route('inventory.index') }}#pemasok">Pemasok</a>
                <a class="nav-link active" href="{{ route('customers.index') }}">Customer</a>
            </div>
        </section>
        <section>
            <button class="nav-group-toggle" type="button" aria-expanded="false" aria-controls="menu-transaksi"><span>Transaksi</span><span class="nav-chevron">⌄</span></button>
            <div class="nav-submenu" id="menu-transaksi" hidden><a class="nav-link" href="{{ route('purchases.index') }}">Pembelian</a><a class="nav-link" href="{{ route('debts.index') }}">Hutang</a><a class="nav-link" href="{{ route('sales.index') }}">Penjualan</a></div>
        </section>
        <section>
            <button class="nav-group-toggle" type="button" aria-expanded="false" aria-controls="menu-laporan"><span>Laporan</span><span class="nav-chevron">⌄</span></button>
            <div class="nav-submenu" id="menu-laporan" hidden><a class="nav-link" href="{{ route('debts.index') }}#laporan-hutang">Laporan hutang</a><a class="nav-link" href="{{ route('sales.index') }}#riwayat-transaksi">Riwayat penjualan</a><a class="nav-link" href="{{ route('inventory.index') }}#riwayat">Riwayat mutasi stok</a></div>
        </section>
        <section>
            <button class="nav-group-toggle" type="button" aria-expanded="false" aria-controls="menu-utility"><span>Utility</span><span class="nav-chevron">⌄</span></button>
            <div class="nav-submenu" id="menu-utility" hidden><form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-link" type="submit">Keluar</button></form></div>
        </section>
    </nav>
    <div class="side-bottom"><strong>{{ auth()->user()->name }}</strong>Master customer bengkel</div>
</aside>
<main class="workspace">
    <header class="topbar"><span class="crumb">Bengkel / Master / Customer</span><div class="user"><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div></header>
    <section class="page-head"><div><div class="eyebrow">Data master</div><h1>Customer</h1><p>Kelola nama dan nomor telepon customer untuk dipilih saat transaksi.</p></div></section>
    @if (session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
    <section class="panel">
        <div class="panel-head">Tambah customer</div>
        <div class="panel-body"><form method="POST" action="{{ route('customers.store') }}">@csrf
            <div class="form-grid">
                <div class="form-field"><label for="customerName">Nama customer *</label><input id="customerName" name="name" maxlength="160" value="{{ old('name') }}" required></div>
                <div class="form-field"><label for="customerPhone">Nomor telepon</label><input id="customerPhone" name="phone" maxlength="40" value="{{ old('phone') }}"></div>
                <div class="form-field full form-actions"><button class="btn btn-primary" type="submit">Simpan customer</button></div>
            </div>
        </form></div>
    </section>
    <section class="panel">
        <div class="panel-head">Daftar customer <small style="font:400 11px 'DM Sans',sans-serif;color:var(--muted)">{{ $customers->total() }} data</small></div>
        <div class="table-wrap"><table><thead><tr><th>NAMA</th><th>NOMOR TELEPON</th><th>AKSI</th></tr></thead><tbody>
            @forelse ($customers as $customer)
                <tr><td colspan="3"><form class="row-form" method="POST" action="{{ route('customers.update', $customer) }}">@csrf @method('PUT')
                    <input name="name" aria-label="Nama customer {{ $customer->name }}" value="{{ $customer->name }}" maxlength="160" required>
                    <input name="phone" aria-label="Nomor telepon {{ $customer->name }}" value="{{ $customer->phone }}" maxlength="40">
                    <div class="row-actions"><button class="btn" type="submit">Simpan</button></div>
                </form>
                <form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Hapus customer {{ addslashes($customer->name) }}? Transaksi sebelumnya tetap menyimpan data customer.')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit" style="margin:6px 0 0">Hapus</button></form></td></tr>
            @empty
                <tr><td colspan="3"><div class="empty">Belum ada customer. Tambahkan customer melalui form di atas.</div></td></tr>
            @endforelse
        </tbody></table></div>
        @if ($customers->hasPages())<div class="pagination"><span>Menampilkan {{ $customers->firstItem() }}–{{ $customers->lastItem() }} dari {{ $customers->total() }} customer</span>{{ $customers->links() }}</div>@endif
    </section>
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
