<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Multi harga | FinLedger Workshop</title>
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--red:#b8453d}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}button,input,select{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}.sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5;overflow:auto}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-submenu{padding-left:7px}.nav-link{height:38px;padding:0 11px;display:flex;align-items:center;gap:9px;color:#b8c5bd;border-radius:7px;margin-bottom:2px;font-size:14px}.nav-link.active,.nav-link:hover{background:#2c4239;color:#fff}.nav-submenu form{margin:0}.nav-submenu form button{width:100%;border:0;background:transparent;text-align:left}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px}.side-bottom strong{display:block;color:#ecf0ea;font-size:13px}.workspace{margin-left:238px;padding:0 38px 44px;max-width:1600px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:13px}.user{display:flex;align-items:center;gap:10px;font-size:13px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700;color:var(--ink)}.page-head{display:flex;align-items:flex-end;justify-content:space-between;padding:27px 0 23px}.eyebrow{font-size:11px;color:var(--green);font-weight:700;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:13px}.panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:16px;padding:18px}.panel h2{font:600 16px 'Space Grotesk',sans-serif;margin:0 0 8px}.btn{border:1px solid var(--line);background:var(--white);color:var(--ink);height:36px;padding:0 12px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;white-space:nowrap}.btn-primary{background:var(--green);border-color:var(--green);color:#fff}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px;align-items:end}.field{display:grid;gap:6px}.field label{font-size:12px;font-weight:700;color:#52635b}.field input,.field select{height:36px;border:1px solid #dce5de;border-radius:5px;padding:6px;background:#fff}.table{width:100%;border-collapse:collapse}.table th,.table td{text-align:left;padding:9px;border-bottom:1px solid #edf0ed;font-size:12px}.right{text-align:right!important}.muted{color:#75817c}.notice{padding:11px 14px;border-radius:6px;margin:0 0 15px;font-size:13px;background:var(--green-soft);color:#205d43}.notice.error{background:#fff0e5;color:#8f4e29}.wrap{max-width:1180px;margin:0 auto;padding:8px 0 0}@media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.page-head{align-items:flex-start;flex-direction:column;padding:22px 0 16px}}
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
        <section class="panel"><h2>{{ $list->name }} @if($list->is_default)<small>(default)</small>@endif</h2><p class="muted">Kode: {{ $list->code }}</p>
            <form class="grid" method="POST" action="{{ route('pricing.items.update', $list) }}">@csrf
                <div class="field"><label>Jenis</label><select name="item_type"><option value="part">Spare part</option><option value="service">Jasa</option></select></div>
                <div class="field"><label>Item</label><select name="item_id" required><optgroup label="Spare part">@foreach($parts as $part)<option value="{{ $part->id }}">{{ $part->sku }} - {{ $part->name }}</option>@endforeach</optgroup><optgroup label="Jasa">@foreach($services as $service)<option value="{{ $service->id }}">{{ $service->code }} - {{ $service->name }}</option>@endforeach</optgroup></select></div>
                <div class="field"><label>Harga</label><input name="price" type="number" min="0" step="0.01" required placeholder="0"></div><div><button class="btn btn-primary" type="submit">Simpan harga</button></div>
            </form>
            <div style="overflow:auto;margin-top:16px"><table class="table"><thead><tr><th>JENIS</th><th>ITEM</th><th class="right">HARGA SETELAN</th></tr></thead><tbody>@forelse($list->items as $item)<tr><td>{{ $item->item_type === 'part' ? 'Spare part' : 'Jasa' }}</td><td>{{ $item->item_type === 'part' ? ($parts->firstWhere('id', $item->spare_part_id)?->name ?? 'Item dihapus') : ($services->firstWhere('id', $item->service_id)?->name ?? 'Jasa dihapus') }}</td><td class="right">Rp {{ number_format($item->price, 0, ',', '.') }}</td></tr>@empty<tr><td colspan="3" class="muted">Belum ada harga khusus. Sistem memakai harga umum.</td></tr>@endforelse</tbody></table></div>
        </section>
    @endforeach
</div></main>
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
</body></html>
