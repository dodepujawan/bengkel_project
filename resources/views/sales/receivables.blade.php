<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Piutang customer | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a}
        *{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}button,input,select,textarea{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}
        .sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5;overflow:auto}.brand{display:flex;align-items:center;padding:3px 9px 35px}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-submenu{padding-left:7px}.nav-link{height:38px;padding:0 11px;display:flex;align-items:center;color:#b8c5bd;border-radius:7px;margin-bottom:2px;font-size:14px}.nav-link.active,.nav-link:hover{background:#2c4239;color:#fff}.nav-submenu form{margin:0}.nav-submenu form button{width:100%;border:0;background:transparent;text-align:left}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px}.side-bottom strong{display:block;color:#ecf0ea;font-size:13px}
        .workspace{margin-left:238px;padding:0 38px 44px;max-width:1800px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:13px}.user{display:flex;align-items:center;gap:10px;font-size:13px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700}.page-head{display:flex;align-items:end;justify-content:space-between;gap:12px;padding:27px 0 20px}.eyebrow{font-size:11px;color:var(--green);font-weight:700;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:13px}
        .panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:16px}.panel-head{padding:16px 18px;border-bottom:1px solid var(--line);font:600 16px 'Space Grotesk',sans-serif;display:flex;justify-content:space-between;align-items:center;gap:10px}.panel-head small{font:400 12px 'DM Sans',sans-serif;color:var(--muted)}.filter{padding:18px;display:flex;align-items:end;gap:12px;flex-wrap:wrap}.field{min-width:min(360px,100%);flex:1}.field label{display:block;margin-bottom:6px;font-size:12px;font-weight:700}.field select{width:100%;height:40px;border:1px solid var(--line);border-radius:5px;padding:0 10px;background:white}
        .table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:850px}th{text-align:left;color:#87928d;font-weight:600;font-size:11px;padding:11px 13px;background:#fbfcfa;border-bottom:1px solid var(--line);white-space:nowrap}td{padding:12px 13px;border-bottom:1px solid #edf0ed;font-size:12px;vertical-align:middle}.code{font-weight:700;color:var(--green)}.sub{font-size:11px;color:var(--muted);margin-top:3px}.price{font-weight:700;white-space:nowrap}.btn{border:1px solid var(--line);background:#fff;color:var(--ink);height:36px;padding:0 12px;border-radius:5px;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;white-space:nowrap}.btn-primary{background:var(--green);border-color:var(--green);color:#fff}.notice{padding:11px 14px;border-radius:6px;margin:0 0 15px;font-size:13px}.notice.success{background:var(--green-soft);color:#205d43}.notice.error{background:#fff0e5;color:#8f4e29}.empty{text-align:center;padding:30px;color:var(--muted)}.pagination{padding:12px 16px;border-top:1px solid var(--line);display:flex;justify-content:space-between;color:var(--muted);font-size:12px}.pagination nav{display:flex;gap:4px}.pagination a,.pagination span{padding:6px 9px;border:1px solid var(--line);border-radius:4px}
        .receivables-table{min-width:980px}.money{text-align:right;white-space:nowrap}.allocation-input{width:155px;height:36px;border:1px solid var(--line);border-radius:5px;padding:0 9px;background:#fff;text-align:right}.receipt-form{padding:18px}.receipt-fields{display:grid;grid-template-columns:repeat(4,minmax(150px,1fr));gap:12px;margin-bottom:18px}.receipt-fields label{display:block;font-size:12px;font-weight:700;margin-bottom:5px}.receipt-fields input,.receipt-fields select,.receipt-fields textarea{width:100%;border:1px solid var(--line);border-radius:5px;padding:9px;background:white}.receipt-fields .wide{grid-column:span 2}.receipt-actions{display:flex;align-items:center;justify-content:space-between;gap:10px;padding-top:16px}.receipt-actions>div{display:flex;gap:8px}.status{display:inline-flex;padding:5px 9px;border-radius:20px;font-size:11px;font-weight:700}.status.draft{background:#fff2d6;color:#805b09}.status.posted{background:var(--green-soft);color:#205d43}.inline-form{display:inline}.btn-danger{color:#a5362d;border-color:#efcfcc}.total-preview{font-weight:700;color:var(--green)}.customer-select{padding:18px;display:flex;align-items:end;gap:10px}.customer-select .field{max-width:460px}
        @media(max-width:1000px){.workspace{margin-left:210px;padding:0 22px 34px}.sidebar{width:210px}}@media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.topbar{height:58px}.page-head{align-items:flex-start;flex-direction:column;padding:22px 0 16px}.page-head h1{font-size:24px}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="workspace">
    <header class="topbar"><span class="crumb">Bengkel / Transaksi / Piutang</span><div class="user"><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div></header>
    <section class="page-head"><div><div class="eyebrow">Pembayaran customer</div><h1>{{ $isList ? 'Pembayaran Piutang' : ($editingReceipt ? 'Edit '.$editingReceipt->number : 'Tambah Pembayaran Piutang') }}</h1><p>{{ $isList ? 'Kelola draft dan bukti pembayaran piutang yang sudah diposting.' : 'Pilih nota dan alokasi pembayaran; draft belum mengubah saldo piutang.' }}</p></div>@if ($isList)<a class="btn btn-primary" href="{{ route('receivables.create') }}">Tambah transaksi pembayaran</a>@else<a class="btn" href="{{ route('receivables.receipts.index') }}">Kembali ke pembayaran piutang</a>@endif</section>
    @if (session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
    @if ($isList)
        <section class="panel">
            <div class="panel-head"><span>Daftar bukti pembayaran piutang</span><small>{{ $receipts->total() }} bukti AR</small></div>
            <div class="table-wrap"><table><thead><tr><th>NOMOR AR</th><th>CUSTOMER</th><th>STATUS</th><th>TGL BAYAR</th><th>JENIS BAYAR</th><th class="money">NILAI BAYAR</th><th>AKSI</th></tr></thead><tbody>
                @forelse ($receipts as $receipt)
                    <tr>
                        <td class="code">{{ $receipt->number }}</td>
                        <td>{{ $receipt->customer?->name ?? 'Customer dihapus' }}</td>
                        <td><span class="status {{ $receipt->status }}">{{ $receipt->status === 'posted' ? 'Posted' : 'Draft' }}</span></td>
                        <td>{{ $receipt->paid_at?->format('d/m/Y') }}</td>
                        <td>{{ $receipt->method === 'transfer' ? 'Transfer bank' : 'Cash / Tunai' }}</td>
                        <td class="price money">{{ number_format((float) $receipt->total, 0, ',', '.') }}</td>
                        <td>
                            <a class="btn" href="{{ route('receivables.edit', $receipt) }}">Edit</a>
                            <form class="inline-form" method="POST" action="{{ route('receivables.receipts.destroy', $receipt) }}" onsubmit="return confirm('Hapus bukti AR {{ $receipt->number }}? Jika sudah Posted, alokasi dan jurnalnya juga akan dibatalkan.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty<tr><td colspan="7"><div class="empty">Belum ada bukti AR. Klik “Tambah transaksi pembayaran” untuk memulai.</div></td></tr>@endforelse
            </tbody></table></div>
            @if ($receipts->hasPages())<div class="pagination"><span>Menampilkan {{ $receipts->firstItem() }}–{{ $receipts->lastItem() }} dari {{ $receipts->total() }} bukti</span>{{ $receipts->links() }}</div>@endif
        </section>
    @else
        <section class="panel">
            @if (! $editingReceipt)
                <form method="GET" action="{{ route('receivables.create') }}" class="customer-select">
                    <div class="field"><label for="customer-id">Customer</label><select id="customer-id" name="customer_id" required><option value="">Pilih customer bersaldo</option>@foreach ($customers as $customer)<option value="{{ $customer->id }}" @selected((int) $selectedCustomerId === (int) $customer->id)>{{ $customer->name }} · {{ number_format((float) $customer->receivable_total, 0, ',', '.') }}</option>@endforeach</select></div>
                    <button class="btn btn-primary" type="submit">Tampilkan nota</button>
                </form>
            @endif
            @if ($selectedCustomerId && $selectedCustomer)
                <div class="panel-head"><span>{{ $editingReceipt ? 'Bukti: '.$editingReceipt->number.' · '.$selectedCustomer->name : 'Nota bersaldo · '.$selectedCustomer->name }}</span><small>@if ($editingReceipt)<span class="status {{ $editingReceipt->status }}">{{ $editingReceipt->status === 'posted' ? 'Posted' : 'Draft' }}</span>@else {{ $receivables->count() }} nota @endif</small></div>
                @if ($receivables->isNotEmpty())
                    <form method="POST" action="{{ $editingReceipt ? route('receivables.receipts.update', $editingReceipt) : route('receivables.receipts.store') }}" class="receipt-form" id="receivable-receipt-form">
                        @csrf
                        @if ($editingReceipt) @method('PUT') @else <input type="hidden" name="customer_id" value="{{ $selectedCustomerId }}"> @endif
                        <div class="receipt-fields">
                            @if ($editingReceipt)<div><label for="receipt-number">Nomor bukti AR</label><input id="receipt-number" name="number" maxlength="20" value="{{ old('number', $editingReceipt->number) }}" required></div>@endif
                            <div><label for="receipt-paid-at">Tanggal bayar</label><input id="receipt-paid-at" name="paid_at" type="date" value="{{ old('paid_at', $editingReceipt?->paid_at?->toDateString() ?? now()->toDateString()) }}" required></div>
                            <div><label for="receipt-method">Jenis bayar</label><select id="receipt-method" name="method" required><option value="cash" @selected(old('method', $editingReceipt?->method ?? 'cash') === 'cash')>Cash / Tunai</option><option value="transfer" @selected(old('method', $editingReceipt?->method ?? '') === 'transfer')>Transfer bank</option></select></div>
                            <div id="receipt-bank-field"><label for="receipt-bank-account">Akun bank</label><select id="receipt-bank-account" name="bank_account_code"><option value="11100000" @selected(old('bank_account_code', $editingReceipt?->bank_account_code ?? '11100000') === '11100000')>Bank · COA 11100000</option></select></div>
                            <div class="wide"><label for="receipt-notes">Catatan</label><textarea id="receipt-notes" name="notes" rows="2" maxlength="1000">{{ old('notes', $editingReceipt?->notes) }}</textarea></div>
                        </div>
                        @if ($editingReceipt?->status === 'draft')<div class="notice error">Bukti berstatus Draft. Saldo piutang dan jurnal belum berubah sampai bukti diposting.</div>@endif
                        <div class="table-wrap"><table class="receivables-table"><thead><tr><th>NOMOR NOTA</th><th>TANGGAL</th><th class="money">TOTAL NOTA</th><th class="money">POTONGAN RETUR</th><th class="money">DIBAYAR</th><th class="money">SISA SETELAH RETUR</th><th class="money">NILAI BAYAR</th></tr></thead><tbody>
                            @foreach ($receivables as $sale)
                                @php($allocationValue = old('allocations.'.$sale->id, $sale->receipt_allocation))
                                <tr>
                                    <td><a class="code" href="{{ route('sales.show', $sale) }}">{{ $sale->number }}</a><div class="sub">{{ $sale->items_count }} item</div></td>
                                    <td>{{ $sale->finished_at?->format('d/m/Y') }}</td>
                                    <td class="price money">{{ number_format((float) $sale->total, 0, ',', '.') }}</td>
                                    <td class="money">{{ number_format((float) $sale->receivable_return_credit, 0, ',', '.') }}</td>
                                    <td class="money">{{ number_format((float) $sale->paid, 0, ',', '.') }}</td>
                                    <td class="price money">{{ number_format((float) $sale->remaining, 0, ',', '.') }}</td>
                                    <td class="money"><input class="allocation-input" name="allocations[{{ $sale->id }}]" type="text" inputmode="numeric" value="{{ is_numeric($allocationValue) ? number_format((float) $allocationValue, 0, ',', '.') : '' }}" placeholder="Kosong = tidak dibayar" aria-label="Nilai bayar nota {{ $sale->number }}"></td>
                                </tr>
                            @endforeach
                        </tbody></table></div>
                        <div class="receipt-actions"><span>Total pembayaran: <strong class="total-preview" id="receipt-total-preview">0</strong></span><div>
                            @if (! $editingReceipt || $editingReceipt->status === 'draft')<button class="btn" type="submit" name="intent" value="draft">Simpan Draft</button>@endif
                            <button class="btn btn-primary" type="submit" name="intent" value="post" data-post-receipt>{{ ! $editingReceipt ? 'Posting Langsung' : ($editingReceipt->status === 'posted' ? 'Simpan dan Posting' : 'Posting Bukti AR') }}</button>
                        </div></div>
                    </form>
                @else
                    <div class="empty">Customer ini tidak memiliki nota dengan saldo yang dapat dibayar.</div>
                @endif
            @elseif (! $editingReceipt)
                <div class="empty">Pilih customer untuk menampilkan nota bersaldo.</div>
            @endif
        </section>
    @endif
</main>
<script>
    document.querySelectorAll('.nav-group-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            document.getElementById(toggle.getAttribute('aria-controls')).hidden = expanded;
        });
    });
    const receiptMethod = document.getElementById('receipt-method');
    const receiptBankField = document.getElementById('receipt-bank-field');
    const receiptBankAccount = document.getElementById('receipt-bank-account');
    const receiptTotalPreview = document.getElementById('receipt-total-preview');
    const updateReceiptForm = () => {
        if (!receiptMethod) return;
        const isTransfer = receiptMethod.value === 'transfer';
        receiptBankField.hidden = !isTransfer;
        receiptBankAccount.disabled = !isTransfer;
        receiptBankAccount.required = isTransfer;
        const total = [...document.querySelectorAll('.allocation-input')]
            .reduce((sum, input) => sum + (Number(input.value.replace(/\D/g, '')) || 0), 0);
        receiptTotalPreview.textContent = new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 0,
        }).format(total);
    };
    if (receiptMethod && receiptBankField && receiptBankAccount) {
        receiptMethod.addEventListener('change', updateReceiptForm);
        document.querySelectorAll('.allocation-input').forEach((input) => {
            input.addEventListener('focus', () => {
                input.value = input.value.replace(/\D/g, '');
            });
            input.addEventListener('input', updateReceiptForm);
            input.addEventListener('blur', () => {
                const digits = input.value.replace(/\D/g, '');
                input.value = digits ? new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Number(digits)) : '';
                updateReceiptForm();
            });
        });
        updateReceiptForm();
    }
    const receivableReceiptForm = document.getElementById('receivable-receipt-form');
    const allocationInputs = receivableReceiptForm ? [...receivableReceiptForm.querySelectorAll('.allocation-input')] : [];
    receivableReceiptForm?.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter' || event.isComposing) return;
        const target = event.target;
        if (!(target instanceof HTMLElement)) return;
        if (target.tagName === 'BUTTON' || target.tagName === 'TEXTAREA') return;
        if (target.classList.contains('allocation-input')) {
            event.preventDefault();
            const index = allocationInputs.indexOf(target);
            const nextAllocation = allocationInputs[index + 1];
            if (nextAllocation) {
                nextAllocation.focus();
            } else {
                receivableReceiptForm.querySelector('button[name="intent"][value="draft"]')?.click();
            }
            return;
        }

        const focusable = [...receivableReceiptForm.querySelectorAll(
            'input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), button:not([disabled])',
        )].filter((element) => element instanceof HTMLElement && element.getClientRects().length > 0);
        const currentIndex = focusable.indexOf(target);
        if (currentIndex === -1) return;

        const next = focusable[currentIndex + 1];
        if (next) {
            event.preventDefault();
            next.focus();
        }
    });
    receivableReceiptForm?.addEventListener('submit', () => {
        document.querySelectorAll('.allocation-input').forEach((input) => {
            input.value = input.value.replace(/\D/g, '');
        });
    });
    document.querySelectorAll('[data-post-receipt]').forEach((button) => {
        button.addEventListener('click', (event) => {
            if (!confirm('Posting bukti AR akan memperbarui saldo nota dan jurnal. Lanjutkan?')) event.preventDefault();
        });
    });
    document.querySelector('.allocation-input')?.focus();
</script>
@include('partials.menu-icons')
@include('partials.tutorial-modal')
</body>
</html>
