<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Retur {{ $sale->number }} | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--red:#b8453d}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}button,input,select,textarea{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}.sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5;overflow:auto}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-submenu{padding-left:7px}.nav-link{height:38px;padding:0 11px;display:flex;align-items:center;gap:9px;color:#b8c5bd;border-radius:7px;margin-bottom:2px;font-size:14px}.nav-link.active,.nav-link:hover{background:#2c4239;color:#fff}.nav-submenu form{margin:0}.nav-submenu form button{width:100%;border:0;background:transparent;text-align:left}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px}.side-bottom strong{display:block;color:#ecf0ea;font-size:13px}.workspace{margin-left:238px;padding:0 38px 44px;max-width:1600px}.wrap{max-width:950px;margin:0 auto}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:13px}.user{display:flex;align-items:center;gap:10px;font-size:13px}.page-head{display:flex;align-items:flex-end;justify-content:space-between;padding:27px 0 23px}.eyebrow{font-size:11px;color:var(--green);font-weight:700;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;margin:0}.panel{background:var(--white);border:1px solid var(--line);border-radius:7px;padding:18px;margin-bottom:15px}.panel h2{font:600 16px 'Space Grotesk',sans-serif;margin:0 0 8px}.table{width:100%;border-collapse:collapse}.table th,.table td{text-align:left;padding:10px 8px;border-bottom:1px solid #edf0ed;font-size:13px}.table th{font-size:11px;color:#75817c}.right{text-align:right}.qty{width:100px;padding:7px;border:1px solid #dfe6e0;border-radius:5px}.field{display:grid;gap:6px;margin:12px 0}.field label{font-size:13px;font-weight:700}.field input,.field select,.field textarea{min-height:38px;border:1px solid #dfe6e0;border-radius:5px;padding:7px}.grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}.btn{display:inline-flex;align-items:center;justify-content:center;min-height:40px;padding:0 14px;border:1px solid #dfe6e0;border-radius:6px;background:#fff;color:#172522;text-decoration:none;font-weight:700;font-size:13px;white-space:nowrap}.btn-primary{background:var(--green);border-color:var(--green);color:#fff}.error{padding:10px;background:#fff0e5;color:#8f4e29;border-radius:5px;margin-bottom:12px}.muted{color:#75817c;font-size:12px}@media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.page-head{align-items:flex-start;flex-direction:column;padding:22px 0 16px}.grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="workspace"><div class="wrap">
    <header class="topbar"><span class="crumb">Bengkel / Transaksi / Retur Penjualan</span><div class="user"><a class="btn" href="{{ route('sales.show', $sale) }}">Kembali ke nota</a></div></header>
    <section class="page-head"><div><div class="eyebrow">Retur penjualan</div><h1>Retur {{ $sale->number }}</h1></div></section>
    @if ($errors->any())<div class="error" role="alert">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('sales.returns.store', $sale) }}">@csrf
        <section class="panel"><h2>Pilih barang atau jasa yang diretur</h2><p class="muted">Jumlah retur tidak boleh melebihi sisa jumlah pada nota. Barang akan dikembalikan ke stok FIFO.</p><div class="table-wrap"><table class="table mobile-table-wide"><thead><tr><th>ITEM</th><th class="right">TERJUAL</th><th class="right">SUDAH DIRETUR</th><th class="right">SISA</th><th class="right">QTY RETUR</th></tr></thead><tbody>
            @foreach ($sale->items as $item)@php($remaining = $item->quantity - (int) ($returned[$item->id] ?? 0))<tr><td>{{ $item->name }}<div class="muted">{{ $item->parent_sale_item_id ? 'PEMASANGAN' : strtoupper($item->item_type) }} · Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}</div><input type="hidden" name="items[{{ $loop->index }}][sale_item_id]" value="{{ $item->id }}"></td><td class="right">{{ $item->quantity }}</td><td class="right">{{ (int) ($returned[$item->id] ?? 0) }}</td><td class="right">{{ $remaining }}</td><td class="right"><input class="qty" type="number" name="items[{{ $loop->index }}][quantity]" min="1" max="{{ $remaining }}" value="{{ old('items.'.$loop->index.'.quantity') }}" placeholder="—" @disabled($remaining < 1)></td></tr>@endforeach
        </tbody></table></div></section>
        <section class="panel"><div class="grid"><div class="field"><label for="return_date">Tanggal retur</label><input id="return_date" name="return_date" type="date" value="{{ old('return_date', now()->toDateString()) }}" required></div><div class="field"><label for="settlement_method">Penyelesaian nilai retur</label><select id="settlement_method" name="settlement_method"><option value="cash">Refund dari kas</option><option value="receivable">Kurangi piutang pelanggan</option></select></div></div><div class="field"><label for="notes">Catatan</label><textarea id="notes" name="notes" rows="2" maxlength="1000"></textarea></div><button class="btn btn-primary" type="submit">Simpan retur penjualan</button></section>
    </form>
</div></main>
<script>
    document.querySelectorAll('.nav-group-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            document.getElementById(toggle.getAttribute('aria-controls')).hidden = expanded;
        });
    });

    const qtyInputs = Array.from(document.querySelectorAll('input.qty:not(:disabled)'));
    qtyInputs.forEach((input, index) => {
        input.addEventListener('keydown', (event) => {
            if (event.key !== 'Enter') {
                return;
            }
            event.preventDefault();
            const next = qtyInputs[index + 1];
            if (next) {
                next.focus();
                next.select();
            }
        });
    });
</script>
@include('partials.menu-icons')
@include('partials.tutorial-modal')
</body></html>
