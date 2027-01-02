<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Neraca | FinLedger Workshop</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f5f7f3;color:#172522;font:15px Arial,sans-serif}.wrap{max-width:1240px;margin:24px auto;padding:20px}.head,.filter{display:flex;align-items:center;justify-content:space-between;gap:12px}.head h1{margin:0}.muted{color:#75817c}.panel{background:#fff;border:1px solid #e4e9e5;border-radius:8px;padding:18px;margin:16px 0}.filter{flex-wrap:wrap;justify-content:flex-start}.filter label{display:grid;gap:5px;font-size:12px;font-weight:700}.filter input{height:38px;min-width:170px;padding:6px;border:1px solid #dfe6e0;border-radius:5px}.btn{display:inline-flex;align-items:center;height:38px;padding:0 13px;border:1px solid #dfe6e0;border-radius:5px;background:#fff;color:#172522;text-decoration:none;cursor:pointer}.primary{background:#176d52;border-color:#176d52;color:#fff}.table{width:100%;border-collapse:collapse}.table th,.table td{text-align:left;padding:9px 7px;border-bottom:1px solid #edf0ed;font-size:13px}.table th{font-size:11px;color:#75817c}.right{text-align:right!important}.total{font-weight:700;border-top:2px solid #172522}.grand-total{font-size:16px;background:#f1f5ef}.accounting-sidebar{position:fixed;inset:0 auto 0 0;width:220px;padding:24px 16px;background:#172522;color:#e8eee8}.accounting-brand{display:flex;align-items:center;gap:10px;color:#fff;text-decoration:none}.accounting-brand-mark{width:36px;height:36px;display:grid;place-items:center;border-radius:9px;background:#d8f16a;color:#172522;font-weight:700}.accounting-brand strong,.accounting-brand small{display:block}.accounting-brand small{margin-top:3px;color:#a6b3ac;font-size:11px}.accounting-menu-label{margin:34px 10px 10px;color:#a6b3ac;font-size:11px;font-weight:700;letter-spacing:.08em}.accounting-sidebar nav{display:grid;gap:5px}.accounting-nav-link{display:block;padding:11px;border-radius:6px;color:#c3cec7;text-decoration:none;font-size:14px}.accounting-nav-link:hover,.accounting-nav-link.active{background:#2c4239;color:#fff}.accounting-content{max-width:1240px;margin:24px 0 0 220px;padding:20px}@media(max-width:720px){.accounting-sidebar{position:static;width:auto;padding:12px 14px;display:flex;align-items:center;gap:20px}.accounting-menu-label{display:none}.accounting-sidebar nav{display:flex;flex-wrap:wrap;gap:4px}.accounting-nav-link{padding:9px}.accounting-content{max-width:none;margin:0;padding:12px}.accounting-brand small{display:none}.wrap{margin:0;padding:12px}.head,.filter{align-items:flex-start;flex-direction:column}.filter label,.filter input{width:100%}}
    </style>
</head>
<body>
    @include('partials.accounting-sidebar')
    <main class="wrap accounting-content">
        <header class="head">
            <div>
                <p class="muted">Laporan akuntansi</p>
                <h1>Neraca</h1>
                <p class="muted">Posisi keuangan: aset, liabilitas, dan ekuitas per tanggal tertentu.</p>
            </div>
            <a class="btn" href="{{ route('accounting.trial-balance') }}">Neraca saldo</a>
        </header>

        @unless ($initialized)
            <section class="panel">Akuntansi belum diinisialisasi. Neraca ditampilkan berdasarkan jurnal yang tersedia; <a href="{{ route('accounting.setup') }}">atur saldo awal</a> untuk mengaktifkan pencatatan.</section>
        @endunless

        <section class="panel">
            <form class="filter" method="GET">
                <label>Per tanggal<input name="as_of" type="date" value="{{ $asOf }}" required></label>
                <button class="btn primary" type="submit">Tampilkan</button>
            </form>
        </section>

        <section class="panel">
            <table class="table">
                <thead><tr><th>ASET</th><th class="right">SALDO</th></tr></thead>
                <tbody>
                    @forelse ($balanceSheet['assets'] as $account)
                        <tr><td>{{ $account['code'] }} - {{ $account['name'] }}</td><td class="right">{{ number_format($account['balance'] / 100, 0, ',', '.') }}</td></tr>
                    @empty
                        <tr><td colspan="2" class="muted">Belum ada saldo aset.</td></tr>
                    @endforelse
                    <tr class="total"><td>Total aset</td><td class="right">{{ number_format($balanceSheet['asset_total'] / 100, 0, ',', '.') }}</td></tr>
                </tbody>
            </table>
        </section>

        <section class="panel">
            <table class="table">
                <thead><tr><th>LIABILITAS DAN EKUITAS</th><th class="right">SALDO</th></tr></thead>
                <tbody>
                    @forelse ($balanceSheet['liabilities'] as $account)
                        <tr><td>{{ $account['code'] }} - {{ $account['name'] }}</td><td class="right">{{ number_format($account['balance'] / 100, 0, ',', '.') }}</td></tr>
                    @empty
                        <tr><td colspan="2" class="muted">Belum ada saldo liabilitas.</td></tr>
                    @endforelse
                    <tr class="total"><td>Total liabilitas</td><td class="right">{{ number_format($balanceSheet['liability_total'] / 100, 0, ',', '.') }}</td></tr>
                    @foreach ($balanceSheet['equity'] as $account)
                        <tr><td>{{ $account['code'] }} - {{ $account['name'] }}</td><td class="right">{{ number_format($account['balance'] / 100, 0, ',', '.') }}</td></tr>
                    @endforeach
                    <tr><td>Laba berjalan</td><td class="right">{{ number_format($balanceSheet['current_profit'] / 100, 0, ',', '.') }}</td></tr>
                    <tr class="total grand-total"><td>Total liabilitas dan ekuitas</td><td class="right">{{ number_format(($balanceSheet['liability_total'] + $balanceSheet['equity_total']) / 100, 0, ',', '.') }}</td></tr>
                </tbody>
            </table>
        </section>

        @if ($difference !== 0)
            <section class="panel">Perhatian: neraca belum seimbang dengan selisih {{ number_format(abs($difference) / 100, 0, ',', '.') }}.</section>
        @endif
    </main>
@include('partials.tutorial-modal')
</body>
</html>
