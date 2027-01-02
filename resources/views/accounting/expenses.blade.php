<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Biaya operasional | FinLedger Workshop</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f5f7f3;color:#172522;font:15px Arial,sans-serif}.wrap{max-width:960px;margin:0 auto;padding:20px}.head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:8px}.head h1{margin:0;font-size:24px}.muted{color:#75817c;margin:5px 0 0;font-size:13px}.panel{background:#fff;border:1px solid #e4e9e5;border-radius:8px;padding:20px;margin-bottom:16px}.panel h2{margin:0 0 14px;font-size:17px}.row{display:flex;gap:10px;margin-bottom:11px}.field{display:grid;gap:5px;flex:1;min-width:0}.field label{font-size:13px;font-weight:700}.field input,.field select{width:100%;height:38px;border:1px solid #dfe6e0;border-radius:5px;padding:7px;background:#fff}.btn{display:inline-flex;align-items:center;justify-content:center;min-height:38px;padding:0 14px;border:1px solid #dfe6e0;border-radius:6px;background:#fff;color:#172522;text-decoration:none;font-weight:600;cursor:pointer}.primary{background:#176d52;border-color:#176d52;color:#fff}.notice{padding:10px 12px;border-radius:5px;margin:12px 0;background:#e4f2e9;color:#205d43}.bad{background:#fff0e5;color:#8f4e29}.table{width:100%;border-collapse:collapse}.table th,.table td{text-align:left;padding:9px;border-bottom:1px solid #edf0ed;font-size:13px}.table th{font-size:11px;color:#75817c}.right{text-align:right}
        .accounting-sidebar{position:fixed;inset:0 auto 0 0;width:220px;padding:24px 16px;background:#172522;color:#e8eee8}.accounting-brand{display:flex;align-items:center;gap:10px;color:#fff;text-decoration:none}.accounting-brand-mark{width:36px;height:36px;display:grid;place-items:center;border-radius:9px;background:#d8f16a;color:#172522;font-weight:700}.accounting-brand strong,.accounting-brand small{display:block}.accounting-brand small{margin-top:3px;color:#a6b3ac;font-size:11px}.accounting-menu-label{margin:34px 10px 10px;color:#a6b3ac;font-size:11px;font-weight:700;letter-spacing:.08em}.accounting-sidebar nav{display:grid;gap:5px}.accounting-nav-link{display:block;padding:11px;border-radius:6px;color:#c3cec7;text-decoration:none;font-size:14px}.accounting-nav-link:hover,.accounting-nav-link.active{background:#2c4239;color:#fff}.accounting-content{max-width:960px;margin:24px 0 0 220px;padding:20px}
        @media(max-width:720px){.accounting-sidebar{position:static;width:auto;padding:12px 14px;display:flex;align-items:center;gap:20px}.accounting-menu-label{display:none}.accounting-sidebar nav{display:flex;flex-wrap:wrap;gap:4px}.accounting-nav-link{padding:9px}.accounting-content{max-width:none;margin:0;padding:12px}.accounting-brand small{display:none}.wrap{margin:0;padding:12px}.row{flex-direction:column}}
    </style>
    <style>@media(min-width:781px){.accounting-sidebar{height:100vh;overflow-y:auto;overscroll-behavior:contain;scrollbar-width:thin;scrollbar-color:#50645b transparent}}</style>
</head>
<body>
    @include('partials.accounting-sidebar')
    <main class="wrap accounting-content">
        <header class="head"><div><p class="muted">Bengkel / Akuntansi</p><h1>Biaya operasional</h1><p class="muted">Catat pengeluaran rutin bengkel: listrik, gaji, sewa, dan lainnya.</p></div></header>
        @if (session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
        @if ($errors->any())<div class="notice bad" role="alert">{{ $errors->first() }}</div>@endif
        @unless ($initialized)<div class="notice bad">Atur saldo awal akuntansi terlebih dahulu sebelum mencatat biaya.</div>@endunless
        @if ($initialized)
        <section class="panel"><h2>Catat biaya</h2>
            <form method="POST" action="{{ route('accounting.expenses.store') }}">@csrf
                <div class="row"><div class="field"><label for="expense_date">Tanggal</label><input id="expense_date" name="expense_date" type="date" value="{{ old('expense_date', now()->toDateString()) }}" required></div><div class="field"><label for="amount">Jumlah (Rp)</label><input id="amount" name="amount" type="number" min="0.01" step="0.01" value="{{ old('amount') }}" required></div></div>
                <div class="row"><div class="field"><label for="account_id">Akun beban</label><select id="account_id" name="account_id" required>@foreach ($expenseAccounts as $account)<option value="{{ $account->id }}">{{ $account->code }} · {{ $account->name }}</option>@endforeach</select></div><div class="field"><label for="payment_account">Dibayar dari</label><select id="payment_account" name="payment_account"><option value="11000000">Kas</option><option value="11100000">Bank</option></select></div></div>
                <div class="row"><div class="field"><label for="description">Keterangan</label><input id="description" name="description" maxlength="255" value="{{ old('description') }}" required></div></div>
                <button class="btn primary" type="submit">Simpan biaya</button>
            </form>
        </section>
        <section class="panel"><h2>Biaya terbaru</h2>
            <div style="overflow:auto"><table class="table"><thead><tr><th>TANGGAL</th><th>AKUN</th><th>KETERANGAN</th><th class="right">JUMLAH</th></tr></thead><tbody>
                @forelse ($expenses as $expense)<tr><td>{{ $expense->expense_date->format('d/m/Y') }}</td><td>{{ $expense->account->code }} · {{ $expense->account->name }}</td><td>{{ $expense->description }}</td><td class="right">Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}</td></tr>@empty<tr><td colspan="4">Belum ada biaya.</td></tr>@endforelse
            </tbody></table></div>{{ $expenses->links() }}
        </section>
        @endif
    </main>
@include('partials.tutorial-modal')
</body></html>
