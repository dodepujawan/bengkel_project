<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data piutang | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a}
        *{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}button,input,select{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}
        .sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5;overflow:auto}.brand{display:flex;align-items:center;padding:3px 9px 35px}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-submenu{padding-left:7px}.nav-link{height:38px;padding:0 11px;display:flex;align-items:center;color:#b8c5bd;border-radius:7px;margin-bottom:2px;font-size:14px}.nav-link.active,.nav-link:hover{background:#2c4239;color:#fff}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px}.side-bottom strong{display:block;color:#ecf0ea;font-size:13px}
        .workspace{margin-left:238px;padding:0 38px 44px;max-width:1800px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:13px}.user{display:flex;align-items:center;gap:10px;font-size:13px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700}.page-head{display:flex;align-items:end;justify-content:space-between;gap:12px;padding:27px 0 20px}.eyebrow{font-size:11px;color:var(--green);font-weight:700;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:13px}
        .panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:16px}.panel-head{padding:16px 18px;border-bottom:1px solid var(--line);font:600 16px 'Space Grotesk',sans-serif;display:flex;justify-content:space-between;align-items:center;gap:10px}.panel-head small{font:400 12px 'DM Sans',sans-serif;color:var(--muted)}.filters{padding:17px;display:flex;align-items:end;gap:12px;flex-wrap:wrap}.field{min-width:170px}.field label{display:block;margin-bottom:6px;font-size:12px;font-weight:700}.field input{width:100%;height:39px;border:1px solid var(--line);border-radius:5px;padding:0 10px;background:#fff}
        .table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:950px}th{text-align:left;color:#87928d;font-weight:600;font-size:11px;padding:11px 13px;background:#fbfcfa;border-bottom:1px solid var(--line);white-space:nowrap}td{padding:12px 13px;border-bottom:1px solid #edf0ed;font-size:12px;vertical-align:middle}.money{text-align:right;white-space:nowrap}.price{font-weight:700}.code{font-weight:700;color:var(--green)}.sub{font-size:11px;color:var(--muted);margin-top:3px}.btn{border:1px solid var(--line);background:#fff;color:var(--ink);height:36px;padding:0 12px;border-radius:5px;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;white-space:nowrap}.btn-primary{background:var(--green);border-color:var(--green);color:#fff}.empty{text-align:center;padding:30px;color:var(--muted)}.pagination{padding:12px 16px;border-top:1px solid var(--line);display:flex;justify-content:space-between;color:var(--muted);font-size:12px}.summary-total{background:#f8faf7;font-weight:700}
        @media(max-width:1000px){.workspace{margin-left:210px;padding:0 22px 34px}.sidebar{width:210px}}@media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.topbar{height:58px}.page-head{align-items:flex-start;flex-direction:column;padding:22px 0 16px}.page-head h1{font-size:24px}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="workspace">
    <header class="topbar"><span class="crumb">Bengkel / Piutang / Data Piutang</span><div class="user"><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div></header>
    <section class="page-head"><div><div class="eyebrow">Rekap customer</div><h1>Data Piutang</h1><p>Saldo awal, transaksi piutang, pembayaran, retur, dan saldo akhir dalam periode terpilih.</p></div></section>
    @if ($errors->any())<div class="panel" role="alert" style="padding:12px;color:#8f4e29">{{ $errors->first() }}</div>@endif
    <form class="panel filters" method="GET" action="{{ route('receivables.index') }}">
        <div class="field"><label for="start-date">Dari tanggal</label><input id="start-date" name="start_date" type="date" value="{{ $start->toDateString() }}" required></div>
        <div class="field"><label for="end-date">Sampai tanggal</label><input id="end-date" name="end_date" type="date" value="{{ $end->toDateString() }}" required></div>
        <button class="btn btn-primary" type="submit">Tampilkan rekap</button>
        <a class="btn" href="{{ route('receivables.index') }}">Bulan ini</a>
    </form>
    <section class="panel">
        <div class="panel-head"><span>Rekap piutang customer</span><small>{{ $start->format('d/m/Y') }} – {{ $end->format('d/m/Y') }}</small></div>
        <div class="table-wrap"><table><thead><tr><th>CUSTOMER</th><th class="money">SALDO AWAL</th><th class="money">PIUTANG</th><th class="money">BAYAR</th><th class="money">RETUR</th><th class="money">SALDO AKHIR</th><th>AKSI</th></tr></thead><tbody>
            @forelse ($customers as $customer)
                @php($cardUrl = route('receivables.customers.show', ['customer' => $customer->id, 'start_date' => $start->toDateString(), 'end_date' => $end->toDateString()]))
                <tr>
                    <td><a class="code" href="{{ $cardUrl }}">{{ $customer->name }}</a><div class="sub">{{ $customer->code ?: 'Kode belum tersedia' }}{{ $customer->phone ? ' · '.$customer->phone : '' }}</div></td>
                    <td class="money">{{ number_format($customer->opening_balance_cents / 100, 0, ',', '.') }}</td>
                    <td class="money">{{ number_format($customer->receivables_cents / 100, 0, ',', '.') }}</td>
                    <td class="money">{{ number_format($customer->payments_cents / 100, 0, ',', '.') }}</td>
                    <td class="money">{{ number_format($customer->returns_cents / 100, 0, ',', '.') }}</td>
                    <td class="money price">{{ number_format($customer->ending_balance_cents / 100, 0, ',', '.') }}</td>
                    <td><a class="btn" href="{{ $cardUrl }}">Detail / Kartu Piutang</a></td>
                </tr>
            @empty<tr><td colspan="7"><div class="empty">Tidak ada transaksi piutang customer pada periode ini.</div></td></tr>@endforelse
            @if ($customers->isNotEmpty())
                <tr class="summary-total"><td>TOTAL</td><td class="money">{{ number_format($totals['opening'] / 100, 0, ',', '.') }}</td><td class="money">{{ number_format($totals['receivables'] / 100, 0, ',', '.') }}</td><td class="money">{{ number_format($totals['payments'] / 100, 0, ',', '.') }}</td><td class="money">{{ number_format($totals['returns'] / 100, 0, ',', '.') }}</td><td class="money">{{ number_format($totals['ending'] / 100, 0, ',', '.') }}</td><td></td></tr>
            @endif
        </tbody></table></div>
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
@include('partials.menu-icons')
@include('partials.tutorial-modal')
</body>
</html>
