<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buku besar | FinLedger Workshop</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f5f7f3;color:#172522;font:15px Arial,sans-serif}.wrap{max-width:1180px;margin:24px auto;padding:20px}.head,.filter{display:flex;align-items:center;justify-content:space-between;gap:12px}.head h1{margin:0}.muted{color:#75817c}.panel{background:#fff;border:1px solid #e4e9e5;border-radius:8px;padding:18px;margin:16px 0}.filter{flex-wrap:wrap;justify-content:flex-start}.filter label{display:grid;gap:5px;font-size:12px;font-weight:700}.filter input,.filter select{height:38px;min-width:170px;padding:6px;border:1px solid #dfe6e0;border-radius:5px;background:#fff}.btn{display:inline-flex;align-items:center;height:38px;padding:0 13px;border:1px solid #dfe6e0;border-radius:5px;background:#fff;color:#172522;text-decoration:none;cursor:pointer}.primary{background:#176d52;border-color:#176d52;color:#fff}.table-wrap{overflow:auto}.table{width:100%;border-collapse:collapse;min-width:760px}.table th,.table td{text-align:left;padding:9px 7px;border-bottom:1px solid #edf0ed;font-size:13px;white-space:nowrap}.table th{font-size:11px;color:#75817c}.right{text-align:right!important}.total{font-weight:700;border-top:2px solid #172522}.summary{display:flex;gap:24px;flex-wrap:wrap}.summary strong{display:block;margin-top:5px}.accounting-sidebar{position:fixed;inset:0 auto 0 0;width:220px;padding:24px 16px;background:#172522;color:#e8eee8}.accounting-brand{display:flex;align-items:center;gap:10px;color:#fff;text-decoration:none}.accounting-brand-mark{width:36px;height:36px;display:grid;place-items:center;border-radius:9px;background:#d8f16a;color:#172522;font-weight:700}.accounting-brand strong,.accounting-brand small{display:block}.accounting-brand small{margin-top:3px;color:#a6b3ac;font-size:11px}.accounting-menu-label{margin:34px 10px 10px;color:#a6b3ac;font-size:11px;font-weight:700;letter-spacing:.08em}.accounting-sidebar nav{display:grid;gap:5px}.accounting-nav-link{display:block;padding:11px;border-radius:6px;color:#c3cec7;text-decoration:none;font-size:14px}.accounting-nav-link:hover,.accounting-nav-link.active{background:#2c4239;color:#fff}.accounting-content{max-width:1180px;margin:24px 0 0 220px;padding:20px}@media(max-width:720px){.accounting-sidebar{position:static;width:auto;padding:12px 14px;display:flex;align-items:center;gap:20px}.accounting-menu-label{display:none}.accounting-sidebar nav{display:flex;flex-wrap:wrap;gap:4px}.accounting-nav-link{padding:9px}.accounting-content{max-width:none;margin:0;padding:12px}.accounting-brand small{display:none}.wrap{margin:0;padding:12px}.head,.filter{align-items:flex-start;flex-direction:column}.filter label,.filter input,.filter select{width:100%}}
    </style>
    <style>
        .coa-picker{display:grid;gap:6px;min-width:min(360px,100%);flex:1}
        .coa-picker input{width:100%;background:#f7f9f6}
        .coa-dialog{width:min(560px,calc(100% - 28px));max-height:82vh;padding:0;border:1px solid #dfe6e0;border-radius:9px;background:#fff;color:#172522;box-shadow:0 24px 70px #17252230}
        .coa-dialog::backdrop{background:#17252270}
        .coa-dialog-head,.coa-dialog-foot{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:15px 18px}
        .coa-dialog-head{border-bottom:1px solid #edf0ed}
        .coa-dialog-head h2{margin:0;font-size:17px}
        .coa-dialog-body{padding:16px 18px}
        .coa-dialog-body input{width:100%;height:40px;padding:8px 10px;border:1px solid #dfe6e0;border-radius:5px}
        .coa-results{display:grid;gap:6px;max-height:48vh;overflow:auto;margin-top:12px}
        .coa-result{display:flex;align-items:center;gap:12px;width:100%;padding:10px;border:1px solid #edf0ed;border-radius:5px;background:#fff;text-align:left;cursor:pointer}
        .coa-result:hover,.coa-result:focus-visible{border-color:#176d52;background:#f1f7f2}
        .coa-result-code{min-width:56px;color:#176d52;font:700 13px monospace}
        .coa-dialog-foot{justify-content:flex-end;border-top:1px solid #edf0ed}
        @media(max-width:720px){.coa-picker{width:100%}}
    </style>
    <style>@media(min-width:781px){.accounting-sidebar{height:100vh;overflow-y:auto;overscroll-behavior:contain;scrollbar-width:thin;scrollbar-color:#50645b transparent}}</style>
</head>
<body>
    @include('partials.accounting-sidebar')
    <main class="wrap accounting-content">
        <header class="head"><div><p class="muted">Laporan akuntansi</p><h1>Buku besar</h1><p class="muted">{{ $account->code }} · {{ $account->name }}</p></div><a class="btn" href="{{ route('accounting.balance-sheet') }}">Neraca</a></header>
        @unless ($initialized)<section class="panel">Akuntansi belum diinisialisasi. Buku besar ditampilkan berdasarkan jurnal yang tersedia; <a href="{{ route('accounting.setup') }}">atur saldo awal</a> untuk mengaktifkan pencatatan.</section>@endunless
        <section class="panel">
            <form class="filter" method="GET">
                <div class="coa-picker"><label for="selected-coa">COA</label><input id="selected-coa" value="{{ $account->code }} · {{ $account->name }}" readonly><input id="account-id" type="hidden" name="account_id" value="{{ $account->id }}"><button class="btn" type="button" id="open-coa-picker">Cari COA</button></div>
                <label>Dari<input name="from" type="date" value="{{ $from }}" required></label>
                <label>Sampai<input name="to" type="date" value="{{ $to }}" required></label>
                <button class="btn primary" type="submit">Tampilkan</button>
            </form>
        </section>
        @php
            $openingSide = $openingBalance >= 0
                ? ($account->normal_balance === 'debit' ? 'D' : 'K')
                : ($account->normal_balance === 'debit' ? 'K' : 'D');
            $closingSide = $closingBalance >= 0
                ? ($account->normal_balance === 'debit' ? 'D' : 'K')
                : ($account->normal_balance === 'debit' ? 'K' : 'D');
        @endphp
        <section class="panel">
            <div class="summary">
                <div>Saldo awal<strong>{{ $openingSide }} Rp {{ number_format(abs($openingBalance) / 100, 0, ',', '.') }}</strong></div>
                <div>Total debit<strong>Rp {{ number_format($debitTotal / 100, 0, ',', '.') }}</strong></div>
                <div>Total kredit<strong>Rp {{ number_format($creditTotal / 100, 0, ',', '.') }}</strong></div>
                <div>Saldo akhir<strong>{{ $closingSide }} Rp {{ number_format(abs($closingBalance) / 100, 0, ',', '.') }}</strong></div>
            </div>
        </section>
        <section class="panel table-wrap">
            <table class="table">
                <thead><tr><th>TANGGAL</th><th>REFERENSI</th><th>KETERANGAN</th><th class="right">DEBIT</th><th class="right">KREDIT</th><th class="right">SALDO</th></tr></thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        @php
                            $side = $transaction['balance'] >= 0
                                ? ($account->normal_balance === 'debit' ? 'D' : 'K')
                                : ($account->normal_balance === 'debit' ? 'K' : 'D');
                        @endphp
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($transaction['date'])->format('d/m/Y') }}</td>
                            <td>{{ $transaction['reference'] ?: '—' }}</td>
                            <td>{{ $transaction['description'] ?: '—' }}</td>
                            <td class="right">{{ $transaction['debit'] ? number_format($transaction['debit'] / 100, 0, ',', '.') : '—' }}</td>
                            <td class="right">{{ $transaction['credit'] ? number_format($transaction['credit'] / 100, 0, ',', '.') : '—' }}</td>
                            <td class="right">{{ $side }} {{ number_format(abs($transaction['balance']) / 100, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Tidak ada jurnal pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>
    <dialog class="coa-dialog" id="coa-dialog" aria-labelledby="coa-dialog-title">
        <div class="coa-dialog-head"><div><h2 id="coa-dialog-title">Pilih akun COA</h2><p class="muted">Cari berdasarkan kode atau nama akun.</p></div><button class="btn" type="button" id="close-coa-picker">Tutup</button></div>
        <div class="coa-dialog-body">
            <label for="coa-search">Pencarian COA</label>
            <input id="coa-search" type="search" placeholder="Ketik kode atau nama akun…" autocomplete="off">
            <div class="coa-results" id="coa-results">
                @foreach ($accounts as $option)
                    <button class="coa-result" type="button" data-account-id="{{ $option->id }}" data-account-code="{{ $option->code }}" data-account-name="{{ $option->name }}" data-search="{{ \Illuminate\Support\Str::lower($option->code.' '.$option->name) }}">
                        <span class="coa-result-code">{{ $option->code }}</span><span>{{ $option->name }}</span>
                    </button>
                @endforeach
                <p class="muted" id="coa-empty" hidden>COA tidak ditemukan.</p>
            </div>
        </div>
        <div class="coa-dialog-foot"><button class="btn" type="button" id="cancel-coa-picker">Batal</button></div>
    </dialog>
    <script>
        const coaDialog = document.getElementById('coa-dialog');
        const coaSearch = document.getElementById('coa-search');
        const coaResults = [...document.querySelectorAll('.coa-result')];
        const coaEmpty = document.getElementById('coa-empty');

        document.getElementById('open-coa-picker').addEventListener('click', () => {
            coaDialog.showModal();
            coaSearch.value = '';
            coaResults.forEach((result) => { result.hidden = false; });
            coaEmpty.hidden = true;
            coaSearch.focus();
        });
        document.getElementById('close-coa-picker').addEventListener('click', () => coaDialog.close());
        document.getElementById('cancel-coa-picker').addEventListener('click', () => coaDialog.close());
        coaSearch.addEventListener('input', () => {
            const query = coaSearch.value.trim().toLocaleLowerCase();
            let visible = 0;
            coaResults.forEach((result) => {
                result.hidden = !result.dataset.search.includes(query);
                if (!result.hidden) visible += 1;
            });
            coaEmpty.hidden = visible > 0;
        });
        coaResults.forEach((result) => {
            result.addEventListener('click', () => {
                document.getElementById('account-id').value = result.dataset.accountId;
                document.getElementById('selected-coa').value = `${result.dataset.accountCode} · ${result.dataset.accountName}`;
                coaDialog.close();
            });
        });
    </script>
@include('partials.tutorial-modal')
</body>
</html>
