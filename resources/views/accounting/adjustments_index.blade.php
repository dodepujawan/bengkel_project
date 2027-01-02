<!DnomoOCTYPE5 html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jurnal penyesuaian | FinLedger Workshop</title>
    <style>

        *{box-sizing:border-box}body{margin:0;background:#f5f7f3;color:#172522;font:15px Arial,sans-serif}.accounting-sidebar{z-index:5}.wrap{max-width:1100px;margin:24px 0 0 238px;padding:20px}.head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:16px}.head h1{margin:0;font-size:24px}.muted{color:#75817c;margin:5px 0 0;font-size:13px}.panel{background:#fff;border:1px solid #e4e9e5;border-radius:8px;padding:20px;margin-bottom:16px}.btn{display:inline-flex;align-items:center;justify-content:center;min-height:38px;padding:0 14px;border:1px solid #dfe6e0;border-radius:6px;background:#fff;color:#172522;text-decoration:none;font-weight:600;cursor:pointer}.primary{background:#176d52;border-color:#176d52;color:#fff}.notice{padding:10px 12px;border-radius:5px;margin:12px 0;background:#e4f2e9;color:#205d43}.table{width:100%;border-collapse:collapse}.table th,.table td{text-align:left;padding:11px 9px;border-bottom:1px solid #edf0ed;font-size:13px}.table th{font-size:11px;color:#75817c}.right{text-align:right}.sub{font-size:11px;color:#75817c;margin-top:3px}.table th:nth-last-child(3),.table td:nth-last-child(3),.table th:nth-last-child(2),.table td:nth-last-child(2){text-align:right}.actions{display:flex;gap:5px;align-items:center}.status{display:inline-block;padding:5px 8px;border-radius:5px;background:#fff0d6;color:#8b5a15;font-size:11px;font-weight:700}.status.posted{background:#e4f2e9;color:#205d43}
        .accounting-sidebar{position:fixed;inset:0 auto 0 0;width:238px;height:100vh;display:flex;flex-direction:column;overflow:hidden;padding:24px 16px;background:#172522;color:#e8eee8;z-index:10}.accounting-sidebar .accounting-brand{flex:none;padding-bottom:18px}.accounting-sidebar nav{display:grid;align-content:start;gap:5px;flex:1;min-height:0;overflow-y:auto;overscroll-behavior:contain;padding:0 2px 12px 0;scrollbar-width:thin;scrollbar-color:#50645b transparent}.accounting-sidebar nav>section{flex:none}.accounting-sidebar .accounting-menu-submenu{padding-left:7px}.accounting-sidebar .accounting-nav-link{display:block;padding:10px 11px;border-radius:6px;color:#c3cec7;text-decoration:none;font-size:14px}.accounting-sidebar .accounting-nav-link:hover,.accounting-sidebar .accounting-nav-link.active{background:#2c4239;color:#fff}.accounting-content{max-width:1100px;margin:24px 0 0 238px;padding:20px}
        @media(max-width:720px){.accounting-sidebar{position:static;width:auto;height:auto;max-height:none;overflow:visible;padding:12px 14px;display:flex;align-items:stretch;gap:12px}.accounting-sidebar nav{display:grid;grid-template-columns:1fr;gap:4px;overflow:visible}.accounting-content{max-width:none;margin:0;padding:12px}.wrap{margin:0;padding:12px}.head{align-items:flex-start;flex-direction:column}.actions{flex-wrap:wrap}}
    </style>
</head>
<body>
@include('partials.accounting-sidebar')
<main class="accounting-content wrap">
    <header class="head"><div><p class="muted">Bengkel / Akuntansi</p><h1>Jurnal penyesuaian</h1><p class="muted">Daftar bukti jurnal penyesuaian dan status posting.</p></div><a class="btn primary" href="{{ route('accounting.adjustments.create') }}">+ Tambah jurnal</a></header>
    @if(session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
    <section class="panel"><div class="table-wrap"><table class="table mobile-table-xwide"><thead><tr><th>TANGGAL</th><th>NO. BUKTI</th><th>KETERANGAN</th><th>STATUS</th><th class="right">DEBIT</th><th class="right">KREDIT</th><th>AKSI</th></tr></thead><tbody>
        @forelse($adjustments as $entry)

        <tr><td>{{ $entry->entry_date->format('d/m/Y') }}</td><td>{{ $entry->reference }}</td><td>{{ $entry->description }}<div class="sub">{{ $entry->lines->pluck('account.code')->implode(', ') }}</div></td><td><span class="status {{ $entry->status === 'posted' ? 'posted' : '' }}">{{ $entry->status === 'draft' ? 'Draft' : 'Posted' }}</span></td><td class="right">Rp {{ number_format((float)$entry->lines->sum('debit'),2,',','.') }}</td><td class="right">Rp {{ number_format((float)$entry->lines->sum('credit'),2,',','.') }}</td><td><div class="actions"><a class="btn" href="{{ route('accounting.adjustments.edit',$entry) }}" title="Edit">Edit</a>@if($entry->status === 'draft')<form method="POST" action="{{ route('accounting.adjustments.post',$entry) }}">@csrf<button class="btn primary" type="submit" title="Posting">Posting</button></form><form method="POST" action="{{ route('accounting.adjustments.destroy',$entry) }}">@csrf @method('DELETE')<button class="btn" type="submit" title="Hapus">Hapus</button></form>@endif</div></td></tr>
        @empty<tr><td colspan="7">Belum ada bukti jurnal penyesuaian.</td></tr>@endforelse
    </tbody></table></div>{{ $adjustments->links() }}</section>
</main>
@include('partials.tutorial-modal')
</body>
</html>
