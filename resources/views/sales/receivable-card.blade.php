<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kartu piutang · {{ $customer->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a}
        *{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}button,input{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}
        .sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5;overflow:auto}.brand{display:flex;align-items:center;padding:3px 9px 35px}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-submenu{padding-left:7px}.nav-link{height:38px;padding:0 11px;display:flex;align-items:center;color:#b8c5bd;border-radius:7px;margin-bottom:2px;font-size:14px}.nav-link.active,.nav-link:hover{background:#2c4239;color:#fff}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px}.side-bottom strong{display:block;color:#ecf0ea;font-size:13px}
        .workspace{margin-left:238px;padding:0 38px 44px;max-width:1800px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:13px}.user{display:flex;align-items:center;gap:10px;font-size:13px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700}.page-head{display:flex;align-items:end;justify-content:space-between;gap:12px;padding:27px 0 20px}.eyebrow{font-size:11px;color:var(--green);font-weight:700;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:13px}.actions{display:flex;gap:8px}
        .panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:16px}.panel-head{padding:16px 18px;border-bottom:1px solid var(--line);font:600 16px 'Space Grotesk',sans-serif;display:flex;justify-content:space-between;align-items:center;gap:10px}.customer{padding:18px;display:grid;grid-template-columns:repeat(3,minmax(120px,1fr));gap:16px}.label{font-size:10px;color:var(--muted);font-weight:700;text-transform:uppercase}.value{margin-top:5px;font-weight:600}.filters{padding:16px;display:flex;align-items:end;gap:10px;flex-wrap:wrap}.field label{display:block;margin-bottom:5px;font-size:12px;font-weight:700}.field input{height:36px;border:1px solid var(--line);border-radius:5px;padding:0 9px;background:#fff}.metrics{display:grid;grid-template-columns:repeat(5,minmax(130px,1fr));gap:10px;margin-bottom:16px}.metric{background:#fff;border:1px solid var(--line);border-radius:7px;padding:14px}.metric span{display:block;font-size:10px;color:var(--muted);font-weight:700;text-transform:uppercase}.metric strong{display:block;margin-top:8px;font-size:16px;text-align:right}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:860px}th{text-align:left;color:#87928d;font-weight:600;font-size:10px;padding:10px 12px;background:#fbfcfa;border-bottom:1px solid var(--line);white-space:nowrap}td{padding:10px 12px;border-bottom:1px solid #edf0ed;font-size:11px;vertical-align:middle}.money{text-align:right;white-space:nowrap}.price{font-weight:700}.code{font-weight:700;color:var(--green)}.btn{border:1px solid var(--line);background:#fff;color:var(--ink);height:36px;padding:0 12px;border-radius:5px;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;white-space:nowrap}.btn-primary{background:var(--green);border-color:var(--green);color:#fff}.empty{text-align:center;padding:28px;color:var(--muted)}
        @media(max-width:1000px){.workspace{margin-left:210px;padding:0 22px 34px}.sidebar{width:210px}.metrics{grid-template-columns:repeat(3,1fr)}}@media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.topbar{height:58px}.page-head{align-items:flex-start;flex-direction:column;padding:22px 0 16px}.page-head h1{font-size:24px}.customer{grid-template-columns:1fr 1fr}.metrics{grid-template-columns:1fr 1fr}}
        @media print{body{background:#fff;font-size:11px}.sidebar,.topbar,.no-print{display:none!important}.workspace{max-width:none;margin:0;padding:0}.page-head{padding:0 0 12px}.page-head h1{font-size:20px}.panel,.metric{border:0;border-radius:0;box-shadow:none}.panel{margin:0}.customer{padding:12px 0}.metrics{gap:4px;margin-bottom:8px}.metric{padding:8px 4px}.metric strong{font-size:12px}.table-wrap{overflow:visible}table{min-width:0}.panel-head{padding:8px 0}th,td{padding:6px 5px}@page{margin:12mm}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="workspace">
    <header class="topbar"><span class="crumb">Bengkel / Piutang / Kartu Piutang</span><div class="user"><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div></header>
    <section class="page-head"><div><div class="eyebrow">Kartu piutang customer</div><h1>{{ $customer->name }}</h1><p>Riwayat nota, pembayaran, dan retur untuk periode {{ $start->format('d/m/Y') }} – {{ $end->format('d/m/Y') }}.</p></div><div class="actions no-print"><a class="btn" href="{{ route('receivables.index', ['start_date' => $start->toDateString(), 'end_date' => $end->toDateString()]) }}">Kembali</a><button class="btn btn-primary" type="button" onclick="window.print()">Cetak Kartu Piutang</button></div></section>
    <form class="panel filters no-print" method="GET" action="{{ route('receivables.customers.show', $customer) }}">
        <div class="field"><label for="start-date">Dari tanggal</label><input id="start-date" name="start_date" type="date" value="{{ $start->toDateString() }}" required></div>
        <div class="field"><label for="end-date">Sampai tanggal</label><input id="end-date" name="end_date" type="date" value="{{ $end->toDateString() }}" required></div>
        <button class="btn btn-primary" type="submit">Tampilkan periode</button>
    </form>
    <section class="panel">
        <div class="customer">
            <div><div class="label">Kode customer</div><div class="value">{{ $customer->code ?: '—' }}</div></div>
            <div><div class="label">Telepon</div><div class="value">{{ $customer->phone ?: '—' }}</div></div>
            <div><div class="label">Alamat</div><div class="value">{{ $customer->address ?: '—' }}</div></div>
        </div>
    </section>
    <section class="metrics">
        <div class="metric"><span>Saldo awal</span><strong>{{ number_format($summary['opening_balance_cents'] / 100, 0, ',', '.') }}</strong></div>
        <div class="metric"><span>Piutang</span><strong>{{ number_format($summary['receivables_cents'] / 100, 0, ',', '.') }}</strong></div>
        <div class="metric"><span>Bayar</span><strong>{{ number_format($summary['payments_cents'] / 100, 0, ',', '.') }}</strong></div>
        <div class="metric"><span>Retur</span><strong>{{ number_format($summary['returns_cents'] / 100, 0, ',', '.') }}</strong></div>
        <div class="metric"><span>Saldo akhir</span><strong>{{ number_format($summary['ending_balance_cents'] / 100, 0, ',', '.') }}</strong></div>
    </section>
    <section class="panel">
        <div class="panel-head"><span>Detail transaksi piutang</span><small>{{ $rows->count() - 1 }} transaksi</small></div>
        <div class="table-wrap"><table><thead><tr><th>TANGGAL</th><th>NOMOR</th><th>KETERANGAN</th><th class="money">PIUTANG</th><th class="money">BAYAR</th><th class="money">RETUR</th><th class="money">SALDO</th></tr></thead><tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>{{ $row['number'] === 'SALDO AWAL' ? $start->format('d/m/Y') : $row['date']->format('d/m/Y') }}</td>
                    <td class="{{ $row['number'] === 'SALDO AWAL' ? 'code' : '' }}">{{ $row['number'] }}</td>
                    <td>{{ $row['description'] }}</td>
                    <td class="money">{{ $row['receivable_cents'] ? number_format($row['receivable_cents'] / 100, 0, ',', '.') : '—' }}</td>
                    <td class="money">{{ $row['payment_cents'] ? number_format($row['payment_cents'] / 100, 0, ',', '.') : '—' }}</td>
                    <td class="money">{{ $row['return_cents'] ? number_format($row['return_cents'] / 100, 0, ',', '.') : '—' }}</td>
                    <td class="money price">{{ number_format($row['balance_cents'] / 100, 0, ',', '.') }}</td>
                </tr>
            @endforeach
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
