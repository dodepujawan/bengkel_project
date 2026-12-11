<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Saldo awal | FinLedger Workshop</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f5f7f3;color:#172522;font:15px Arial,sans-serif}.wrap{max-width:960px;margin:24px auto;padding:20px}.panel{background:#fff;border:1px solid #e4e9e5;border-radius:8px;padding:20px;margin-bottom:15px}.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.field{display:grid;gap:6px}.field label{font-size:13px;font-weight:700}.field input{height:40px;padding:8px;border:1px solid #dfe6e0;border-radius:5px}.table{width:100%;border-collapse:collapse}.table td,.table th{text-align:left;padding:9px;border-bottom:1px solid #edf0ed;font-size:13px}.table th{font-size:11px;color:#75817c}.cost{width:150px;height:36px;border:1px solid #dfe6e0;border-radius:5px;padding:6px}.btn{height:42px;border:0;border-radius:6px;padding:0 16px;background:#176d52;color:white;font-weight:700;cursor:pointer}.error{padding:10px;background:#fff0e5;color:#8f4e29;margin-bottom:12px;border-radius:5px}.help{color:#75817c;font-size:13px;line-height:1.55}.right{text-align:right}@media(max-width:640px){.wrap{margin:0;padding:12px}.grid{grid-template-columns:1fr}.cost{width:100px}}
    </style>
    <style>
        .accounting-sidebar{position:fixed;inset:0 auto 0 0;width:220px;padding:24px 16px;background:#172522;color:#e8eee8}.accounting-brand{display:flex;align-items:center;gap:10px;color:#fff;text-decoration:none}.accounting-brand-mark{width:36px;height:36px;display:grid;place-items:center;border-radius:9px;background:#d8f16a;color:#172522;font-weight:700}.accounting-brand strong,.accounting-brand small{display:block}.accounting-brand small{margin-top:3px;color:#a6b3ac;font-size:11px}.accounting-menu-label{margin:34px 10px 10px;color:#a6b3ac;font-size:11px;font-weight:700;letter-spacing:.08em}.accounting-sidebar nav{display:grid;gap:5px}.accounting-nav-link{display:block;padding:11px;border-radius:6px;color:#c3cec7;text-decoration:none;font-size:14px}.accounting-nav-link:hover,.accounting-nav-link.active{background:#2c4239;color:#fff}.accounting-content{max-width:960px;margin:24px 0 0 220px;padding:20px}@media(max-width:640px){.accounting-sidebar{position:static;width:auto;padding:12px 14px;display:flex;align-items:center;gap:20px}.accounting-menu-label{display:none}.accounting-sidebar nav{display:flex;flex-wrap:wrap;gap:4px}.accounting-nav-link{padding:9px}.accounting-content{max-width:none;margin:0;padding:12px}.accounting-brand small{display:none}}
    </style>
    <style>@media(min-width:781px){.accounting-sidebar{height:100vh;overflow-y:auto;overscroll-behavior:contain;scrollbar-width:thin;scrollbar-color:#50645b transparent}}</style>
</head>
<body>
    @include('partials.accounting-sidebar')
    <main class="wrap accounting-content">
    <h1>Saldo awal pembukuan</h1><p class="help">Isi nilai saldo pada tanggal mulai. Transaksi lama tidak dibuatkan jurnal otomatis; masukkan saldo piutang dan utang berjalan di bawah. Untuk barang yang saldo stok dan biayanya sudah siap, masukkan harga pokok per unit. Baris biaya boleh dikosongkan dan dilengkapi bertahap nanti dari menu Transaksi Pending Stok. Selisih aset dan utang akan dicatat sebagai modal awal.</p>
    @if ($errors->any())<div class="error" role="alert">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('accounting.opening.store') }}">@csrf
        <section class="panel"><h2>Tanggal &amp; saldo awal</h2><div class="grid">
            <div class="field"><label for="start_date">Mulai pembukuan</label><input id="start_date" name="start_date" type="date" value="{{ old('start_date', now()->toDateString()) }}" required></div>
            <div class="field"><label for="cash">Saldo kas (Rp)</label><input id="cash" name="cash" type="number" min="0" step="0.01" value="{{ old('cash', 0) }}" required></div>
            <div class="field"><label for="bank">Saldo bank (Rp)</label><input id="bank" name="bank" type="number" min="0" step="0.01" value="{{ old('bank', 0) }}" required></div>
            <div class="field"><label for="receivables">Piutang pelanggan (Rp)</label><input id="receivables" name="receivables" type="number" min="0" step="0.01" value="{{ old('receivables', 0) }}" required></div>
            <div class="field"><label for="payables">Utang supplier (Rp)</label><input id="payables" name="payables" type="number" min="0" step="0.01" value="{{ old('payables', 0) }}" required></div>
        </div></section>
        <section class="panel"><h2>Biaya awal stok</h2><div style="overflow:auto"><table class="table"><thead><tr><th>SKU / BARANG</th><th class="right">STOK</th><th class="right">HARGA POKOK / UNIT</th></tr></thead><tbody>
            @forelse ($parts as $part)<tr><td>{{ $part->sku }} · {{ $part->name }}</td><td class="right">{{ $part->stock }}</td><td class="right"><input class="cost" type="number" min="0" step="0.01" name="stock_costs[{{ $part->id }}]" value="{{ old('stock_costs.'.$part->id) }}" aria-label="Harga pokok awal {{ $part->name }}"></td></tr>
            @empty<tr><td colspan="3">Belum ada stok awal.</td></tr>@endforelse
        </tbody></table></div></section>
        <button class="btn" type="submit">Simpan saldo awal &amp; mulai akuntansi</button>
    </form>
</main></body></html>
