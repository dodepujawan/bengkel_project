<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Neraca saldo | FinLedger Workshop</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f5f7f3;color:#172522;font:15px Arial,sans-serif}.wrap{max-width:1240px;margin:24px auto;padding:20px}.head,.filter{display:flex;align-items:center;justify-content:space-between;gap:12px}.head h1{margin:0}.muted{color:#75817c}.panel{background:#fff;border:1px solid #e4e9e5;border-radius:8px;padding:18px;margin:16px 0}.filter{flex-wrap:wrap;justify-content:flex-start}.filter label{display:grid;gap:5px;font-size:12px;font-weight:700}.filter input{height:38px;min-width:170px;padding:6px;border:1px solid #dfe6e0;border-radius:5px}.btn{display:inline-flex;align-items:center;height:38px;padding:0 13px;border:1px solid #dfe6e0;border-radius:5px;background:#fff;color:#172522;text-decoration:none;cursor:pointer}.primary{background:#176d52;border-color:#176d52;color:#fff}.table-wrap{overflow:auto}.table{width:100%;border-collapse:collapse;min-width:920px}.table th,.table td{text-align:left;padding:9px 7px;border-bottom:1px solid #edf0ed;font-size:13px;white-space:nowrap}.table th{font-size:11px;color:#75817c}.table thead tr:first-child th{text-align:center;background:#f1f5ef}.right{text-align:right!important}.total{font-weight:700;border-top:2px solid #172522}.accounting-sidebar{position:fixed;inset:0 auto 0 0;width:220px;padding:24px 16px;background:#172522;color:#e8eee8}.accounting-brand{display:flex;align-items:center;gap:10px;color:#fff;text-decoration:none}.accounting-brand-mark{width:36px;height:36px;display:grid;place-items:center;border-radius:9px;background:#d8f16a;color:#172522;font-weight:700}.accounting-brand strong,.accounting-brand small{display:block}.accounting-brand small{margin-top:3px;color:#a6b3ac;font-size:11px}.accounting-menu-label{margin:34px 10px 10px;color:#a6b3ac;font-size:11px;font-weight:700;letter-spacing:.08em}.accounting-sidebar nav{display:grid;gap:5px}.accounting-nav-link{display:block;padding:11px;border-radius:6px;color:#c3cec7;text-decoration:none;font-size:14px}.accounting-nav-link:hover,.accounting-nav-link.active{background:#2c4239;color:#fff}.accounting-content{max-width:1240px;margin:24px 0 0 220px;padding:20px}@media(max-width:720px){.accounting-sidebar{position:static;width:auto;padding:12px 14px;display:flex;align-items:center;gap:20px}.accounting-menu-label{display:none}.accounting-sidebar nav{display:flex;flex-wrap:wrap;gap:4px}.accounting-nav-link{padding:9px}.accounting-content{max-width:none;margin:0;padding:12px}.accounting-brand small{display:none}.wrap{margin:0;padding:12px}.head,.filter{align-items:flex-start;flex-direction:column}.filter label,.filter input{width:100%}}
    </style>
    <style>@media(min-width:781px){.accounting-sidebar{height:100vh;overflow-y:auto;overscroll-behavior:contain;scrollbar-width:thin;scrollbar-color:#50645b transparent}}</style>
</head>
<body>
    @include('partials.accounting-sidebar')
    <main class="wrap accounting-content">
        <header class="head"><div><p class="muted">Laporan akuntansi</p><h1>Neraca saldo</h1><p class="muted">Saldo awal, mutasi, dan saldo akhir akun detail.</p></div><a class="btn" href="{{ route('accounting.balance-sheet') }}">Neraca</a></header>
        @unless ($initialized)<section class="panel">Akuntansi belum diinisialisasi. Neraca saldo ditampilkan berdasarkan jurnal yang tersedia; <a href="{{ route('accounting.setup') }}">atur saldo awal</a> untuk mengaktifkan pencatatan.</section>@endunless
        <section class="panel">
            <form class="filter" method="GET">
                <label>Dari<input name="from" type="date" value="{{ $from }}" required></label>
                <label>Sampai<input name="to" type="date" value="{{ $to }}" required></label>
                <button class="btn primary" type="submit">Tampilkan</button>
            </form>
        </section>
        <section class="panel table-wrap">
            <table class="table">
                <thead>
                    <tr><th rowspan="2">KODE</th><th rowspan="2">NAMA AKUN</th><th colspan="2">SALDO AWAL</th><th colspan="2">MUTASI PERIODE</th><th colspan="2">SALDO AKHIR</th></tr>
                    <tr><th class="right">DEBIT</th><th class="right">KREDIT</th><th class="right">DEBIT</th><th class="right">KREDIT</th><th class="right">DEBIT</th><th class="right">KREDIT</th></tr>
                </thead>
                <tbody>
                    @foreach ($accounts as $account)
                        <tr>
                            <td>{{ $account['code'] }}</td><td>{{ $account['name'] }}</td>
                            <td class="right">{{ $account['opening_debit'] ? number_format($account['opening_debit'] / 100, 0, ',', '.') : '—' }}</td>
                            <td class="right">{{ $account['opening_credit'] ? number_format($account['opening_credit'] / 100, 0, ',', '.') : '—' }}</td>
                            <td class="right">{{ $account['period_debit'] ? number_format($account['period_debit'] / 100, 0, ',', '.') : '—' }}</td>
                            <td class="right">{{ $account['period_credit'] ? number_format($account['period_credit'] / 100, 0, ',', '.') : '—' }}</td>
                            <td class="right">{{ $account['closing_debit'] ? number_format($account['closing_debit'] / 100, 0, ',', '.') : '—' }}</td>
                            <td class="right">{{ $account['closing_credit'] ? number_format($account['closing_credit'] / 100, 0, ',', '.') : '—' }}</td>
                        </tr>
                    @endforeach
                    <tr class="total">
                        <td colspan="2">TOTAL</td>
                        <td class="right">{{ number_format($totals['opening_debit'] / 100, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format($totals['opening_credit'] / 100, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format($totals['period_debit'] / 100, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format($totals['period_credit'] / 100, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format($totals['closing_debit'] / 100, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format($totals['closing_credit'] / 100, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </section>
    </main>
@include('partials.tutorial-modal')
</body>
</html>
