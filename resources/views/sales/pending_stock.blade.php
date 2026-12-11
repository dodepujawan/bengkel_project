<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transaksi pending stok | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--orange:#fff0d6;--red:#b8453d}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}a{color:inherit;text-decoration:none}.sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5;overflow:auto}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}.brand-mark{width:37px;height:37px;background:var(--lime);color:var(--ink);display:grid;place-items:center;border-radius:10px;font-weight:700}.brand strong,.brand small{display:block}.brand strong{font:700 17px 'Space Grotesk',sans-serif}.brand small{color:#a6b3ac;font-size:11px;margin-top:3px}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700}.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-submenu{padding-left:7px}.nav-link{height:38px;padding:0 11px;display:flex;align-items:center;color:#b8c5bd;border-radius:7px;font-size:14px}.nav-link.active,.nav-link:hover{background:#2c4239;color:#fff}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px}.side-bottom strong{display:block;color:#ecf0ea}.workspace{margin-left:238px;padding:0 34px 40px;max-width:1600px}.topbar{height:70px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;color:var(--muted);font-size:13px}.page-head{display:flex;justify-content:space-between;align-items:end;gap:15px;padding:25px 0 18px}.page-head h1{font:600 26px 'Space Grotesk',sans-serif;margin:0}.page-head p{color:var(--muted);font-size:13px;margin:6px 0 0}.btn{display:inline-flex;align-items:center;justify-content:center;min-height:36px;padding:0 12px;border:1px solid var(--line);border-radius:5px;background:#fff;color:var(--ink);font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap}.btn-primary{background:var(--green);border-color:var(--green);color:white}.panel{background:#fff;border:1px solid var(--line);border-radius:7px;margin-bottom:16px;overflow:hidden}.panel-head{padding:15px 17px;border-bottom:1px solid var(--line);font-weight:700}.notice{padding:11px 14px;border-radius:6px;margin:0 0 14px;font-size:13px}.notice.success{background:var(--green-soft);color:#205d43}.notice.error{background:#fff0e5;color:#8f4e29}.help{font-size:12px;color:var(--muted);line-height:1.55}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:780px}th{text-align:left;padding:10px 13px;background:#fbfcfa;color:#87928d;font-size:11px;border-bottom:1px solid var(--line)}td{padding:12px 13px;border-bottom:1px solid #edf0ed;font-size:12px;vertical-align:top}.code{font-weight:700;color:var(--green)}.sub{margin-top:4px;color:var(--muted);font-size:11px}.status{display:inline-block;padding:4px 7px;border-radius:4px;background:var(--orange);color:#966218;font-size:9px;font-weight:700}.item-list{display:grid;gap:6px}.item-line{padding:7px;background:#f8faf7;border-radius:4px}.shortage{color:var(--red);font-weight:700}.opening-list{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:10px;padding:14px}.opening-card{border:1px solid var(--line);border-radius:6px;padding:13px}.opening-card h3{margin:0 0 5px;font-size:14px}.opening-card p{margin:0 0 10px}.opening-form{display:grid;grid-template-columns:1fr 1fr;gap:8px}.opening-form label{display:grid;gap:4px;color:var(--muted);font-size:11px}.opening-form input{width:100%;height:34px;border:1px solid var(--line);border-radius:4px;padding:6px}.opening-form button{grid-column:1/-1}.empty{padding:25px;text-align:center;color:var(--muted);font-size:13px}.pagination{padding:12px 15px;border-top:1px solid var(--line);font-size:12px;color:var(--muted)}@media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 13px 25px}.page-head{align-items:flex-start;flex-direction:column}.page-head h1{font-size:23px}.opening-list{grid-template-columns:1fr}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="workspace">
    <header class="topbar"><span>Bengkel / Transaksi / Pending stok</span><span>{{ now()->format('d/m/Y') }}</span></header>
    <section class="page-head"><div><h1>Transaksi pending stok</h1><p>Invoice sudah sah. Stok dan HPP menunggu saldo/layer FIFO tersedia.</p></div><a class="btn" href="{{ route('sales.index') }}">Kembali ke penjualan</a></section>
    @if (session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="notice error" role="alert">{{ session('error') }}</div>@endif
    @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
    <section class="panel">
        <div class="panel-head">Input saldo awal bertahap <div class="help">Tanggal efektif FIFO: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}. Isi hanya stok lama yang belum tercatat pada stok saat ini; biaya awal otomatis disarankan dari harga beli master.</div></div>
        @if ($unconfirmedParts->isEmpty())
            <div class="empty">Semua master barang sudah dikonfirmasi untuk FIFO.</div>
        @else
            <div class="opening-list">
                @foreach ($unconfirmedParts as $part)
                    <article class="opening-card">
                        <h3>{{ $part->sku }} · {{ $part->name }}</h3>
                        <p class="help">Stok tercatat: {{ $part->stock }} {{ $part->unit }} · Layer tersedia: {{ (int) ($part->fifo_quantity ?? 0) }}</p>
                        <form class="opening-form" method="POST" action="{{ route('inventory.opening-balances.store', $part) }}">@csrf
                            <label>Tambahan stok lama ({{ $part->unit }})<input type="number" name="additional_quantity" min="0" max="4294967295" value="0" required></label>
                            <label>Harga pokok / unit<input type="number" name="unit_cost" min="0" step="0.01" value="{{ $part->purchase_price }}" required></label>
                            <button class="btn btn-primary" type="submit">Simpan &amp; rekonsiliasi</button>
                        </form>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
    <section class="panel">
        <div class="panel-head">Antrean invoice pending <span class="help">{{ $sales->total() }} invoice</span></div>
        <div class="table-wrap"><table><thead><tr><th>INVOICE</th><th>PELANGGAN</th><th>ITEM / KEKURANGAN FIFO</th><th>PEMBAYARAN</th><th>AKSI</th></tr></thead><tbody>
            @forelse ($sales as $sale)
                <tr>
                    <td><a class="code" href="{{ route('sales.show', $sale) }}">{{ $sale->number }}</a><div class="sub">{{ $sale->finished_at?->format('d/m/Y H:i') }}</div></td>
                    <td>{{ $sale->customer_name ?: 'Pelanggan umum' }}<div class="sub">{{ $sale->user?->name ?? 'Kasir' }}</div></td>
                    <td><div class="item-list">@foreach ($sale->items as $item)<div class="item-line"><strong>{{ $item->name }}</strong> · {{ $item->quantity }} {{ $item->item_type === 'part' ? ($item->sparePart?->unit ?? 'unit') : 'jasa' }} @if ($item->item_type === 'part')<div class="sub">@if (! $item->sparePart?->fifo_opening_confirmed)Saldo awal barang belum dikonfirmasi.@else Layer efektif hingga tanggal invoice: {{ (int) $item->fifo_available }}; stok sistem: {{ $item->sparePart?->stock ?? 0 }}. @if ($item->stock_shortage > 0)<span class="shortage">Kurang {{ $item->stock_shortage }}.</span>@else Menunggu invoice lebih lama pada barang yang sama.@endif @endif</div>@endif</div>@endforeach</div></td>
                    <td><span class="status">{{ $sale->payment_status }}</span><div class="sub">Total Rp {{ number_format((float) $sale->total, 0, ',', '.') }}</div></td>
                    <td><form method="POST" action="{{ route('sales.reconcile-stock', $sale) }}">@csrf<button class="btn btn-primary" type="submit">Posting stok / rekonsiliasi</button></form></td>
                </tr>
            @empty<tr><td colspan="5"><div class="empty">Tidak ada invoice yang menunggu stok FIFO.</div></td></tr>@endforelse
        </tbody></table></div>
        @if ($sales->hasPages())<div class="pagination">Menampilkan {{ $sales->firstItem() }}–{{ $sales->lastItem() }} dari {{ $sales->total() }} invoice {{ $sales->links() }}</div>@endif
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
