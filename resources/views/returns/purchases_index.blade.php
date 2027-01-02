<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Retur Pembelian | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--red:#b8453d}
        *{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}
        button,input,select,textarea{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}
        .sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5;overflow:auto}
        .brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}
        .sidebar-menus{display:grid;gap:8px}
        .nav-group-toggle{width:100%;display:flex;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em}
        .nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}
        .nav-submenu{padding-left:7px}
        .nav-link{height:38px;padding:0 11px;display:flex;align-items:center;gap:9px;color:#b8c5bd;border-radius:7px;margin-bottom:2px;font-size:14px}
        .nav-link.active,.nav-link:hover{background:#2c4239;color:#fff}
        .nav-submenu form{margin:0}.nav-submenu form button{width:100%;border:0;background:transparent;text-align:left}
        .side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px}
        .side-bottom strong{display:block;color:#ecf0ea;font-size:13px}
        .workspace{margin-left:238px;padding:0 38px 44px;max-width:1600px}
        .topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}
        .crumb{color:var(--muted);font-size:13px}
        .user{display:flex;align-items:center;gap:10px;font-size:13px}
        .avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700;color:var(--ink)}
        .page-head{display:flex;align-items:flex-end;justify-content:space-between;padding:27px 0 23px}
        .eyebrow{font-size:11px;color:var(--green);font-weight:700;text-transform:uppercase;margin-bottom:6px}
        .page-head h1{font:600 27px 'Space Grotesk',sans-serif;margin:0}
        .page-head p{color:var(--muted);margin:6px 0 0}
        .panel{background:var(--white);border:1px solid var(--line);border-radius:7px;padding:18px;margin-bottom:15px}
        .panel-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;font-weight:700;font-size:15px}
        .panel-head small{color:var(--muted);font-weight:400;font-size:12px}
        .table-wrap{overflow:auto}
        .table{width:100%;border-collapse:collapse}
        .table th,.table td{text-align:left;padding:10px 8px;border-bottom:1px solid #edf0ed;font-size:13px;vertical-align:middle}
        .table th{font-size:11px;color:#75817c;white-space:nowrap}
        .right{text-align:right}
        .code{font-weight:700;color:var(--green)}
        .sub{color:var(--muted);font-size:12px}
        .price{white-space:nowrap}
        .btn{display:inline-flex;align-items:center;justify-content:center;min-height:40px;padding:0 14px;border:1px solid #dfe6e0;border-radius:6px;background:#fff;color:#172522;text-decoration:none;font-weight:700;font-size:13px;white-space:nowrap}
        .btn-primary{background:var(--green);border-color:var(--green);color:#fff}
        .notice{padding:10px 12px;border-radius:6px;margin-bottom:14px;font-size:13px}
        .notice.success{background:#e4f2e9;color:#205d43}
        .notice.error{background:#fff0e5;color:#8f4e29}
        .empty{padding:28px;text-align:center;color:#75817c}
        .pagination{display:flex;align-items:center;justify-content:space-between;gap:12px;padding-top:14px;font-size:13px;color:#75817c}
        .pagination .btn{min-height:34px}
        @media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.page-head{align-items:flex-start;flex-direction:column;padding:22px 0 16px}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="workspace">
    <header class="topbar"><span class="crumb">Bengkel / Transaksi / Retur Pembelian</span><div class="user"><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div></header>
    <section class="page-head"><div><div class="eyebrow">Retur beli</div><h1>Retur pembelian</h1><p>Pilih invoice pembelian yang sudah diposting sebagai sumber retur.</p></div></section>
    @if (session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="notice error" role="alert">{{ session('error') }}</div>@endif
    @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
    <section class="panel"><div class="panel-head">Pilih invoice pembelian <small>{{ $purchases->total() }} invoice dapat diretur</small></div><div class="table-wrap"><table class="table">
        <thead><tr><th>NOMOR</th><th>SUPPLIER</th><th>FAKTUR SUPPLIER</th><th class="right">ITEM</th><th class="right">TOTAL</th><th>TANGGAL</th><th></th></tr></thead>
        <tbody>
            @forelse ($purchases as $purchase)
                <tr>
                    <td><a class="code" href="{{ route('purchases.show', $purchase) }}">{{ $purchase->number }}</a></td>
                    <td>{{ $purchase->supplier?->name ?? 'Supplier dihapus' }}</td>
                    <td>{{ $purchase->supplier_invoice_number ?: '—' }}</td>
                    <td class="right">{{ $purchase->items_count }} baris</td>
                    <td class="right price">Rp {{ number_format((float) $purchase->total, 0, ',', '.') }}</td>
                    <td>{{ ($purchase->posted_at ?? $purchase->created_at)->format('d/m/Y') }}</td>
                    <td class="right"><a class="btn btn-primary" href="{{ route('purchases.returns.create', $purchase) }}">Buat retur</a></td>
                </tr>
            @empty
                <tr><td colspan="7"><div class="empty">Belum ada invoice pembelian yang dapat diretur. Retur hanya bisa dibuat dari pembelian yang sudah diposting.</div></td></tr>
            @endforelse
        </tbody>
    </table></div>@if ($purchases->hasPages())<div class="pagination"><span>Menampilkan {{ $purchases->firstItem() }}–{{ $purchases->lastItem() }} dari {{ $purchases->total() }} invoice</span>{{ $purchases->links() }}</div>@endif</section>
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
@include('partials.menu-icons')
@include('partials.tutorial-modal')
</body>
</html>

