<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran hutang | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--red:#a5362d}
        *{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}button,input,select,textarea{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}
        .sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5;overflow:auto}.brand{display:flex;align-items:center;padding:3px 9px 35px}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-submenu{padding-left:7px}.nav-link{height:38px;padding:0 11px;display:flex;align-items:center;color:#b8c5bd;border-radius:7px;margin-bottom:2px;font-size:14px}.nav-link.active,.nav-link:hover{background:#2c4239;color:#fff}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px}.side-bottom strong{display:block;color:#ecf0ea;font-size:13px}
        .workspace{margin-left:238px;padding:0 38px 44px;max-width:1800px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:13px}.user{display:flex;align-items:center;gap:10px;font-size:13px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700}.page-head{display:flex;align-items:end;justify-content:space-between;gap:12px;padding:27px 0 20px}.eyebrow{font-size:11px;color:var(--green);font-weight:700;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:13px}
        .panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:16px}.panel-head{padding:16px 18px;border-bottom:1px solid var(--line);font:600 16px 'Space Grotesk',sans-serif;display:flex;justify-content:space-between;align-items:center;gap:10px}.panel-head small{font:400 12px 'DM Sans',sans-serif;color:var(--muted)}.field{min-width:170px}.field label{display:block;margin-bottom:6px;font-size:12px;font-weight:700}.field input,.field select,.field textarea{width:100%;border:1px solid var(--line);border-radius:5px;padding:9px;background:#fff}.field input,.field select{height:39px}.supplier-select{padding:18px;display:flex;align-items:end;gap:10px}.supplier-select .field{max-width:480px;flex:1}
        .table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:950px}th{text-align:left;color:#87928d;font-weight:600;font-size:11px;padding:11px 13px;background:#fbfcfa;border-bottom:1px solid var(--line);white-space:nowrap}td{padding:11px 13px;border-bottom:1px solid #edf0ed;font-size:12px;vertical-align:middle}.money{text-align:right;white-space:nowrap}.price{font-weight:700}.code{font-weight:700;color:var(--green)}.sub{font-size:11px;color:var(--muted);margin-top:3px}.amount-input{width:150px;height:36px;border:1px solid var(--line);border-radius:5px;padding:0 9px;text-align:right}.btn{border:1px solid var(--line);background:#fff;color:var(--ink);height:36px;padding:0 12px;border-radius:5px;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;white-space:nowrap}.btn-primary{background:var(--green);border-color:var(--green);color:#fff}.btn-danger{color:var(--red);border-color:#efcfcc}.status{display:inline-flex;padding:5px 9px;border-radius:20px;font-size:11px;font-weight:700}.status.draft{background:#fff2d6;color:#805b09}.status.posted{background:var(--green-soft);color:#205d43}.notice{padding:11px 14px;border-radius:6px;margin:0 0 15px;font-size:13px}.notice.success{background:var(--green-soft);color:#205d43}.notice.error{background:#fff0e5;color:#8f4e29}.empty{text-align:center;padding:30px;color:var(--muted)}.pagination{padding:12px 16px;border-top:1px solid var(--line);display:flex;justify-content:space-between;color:var(--muted);font-size:12px}.receipt-form{padding:18px}.receipt-fields{display:grid;grid-template-columns:repeat(4,minmax(150px,1fr));gap:12px;margin-bottom:18px}.receipt-fields .wide{grid-column:span 2}.receipt-actions{display:flex;align-items:center;justify-content:space-between;gap:10px;padding-top:16px}.receipt-actions>div{display:flex;gap:8px}.inline-form{display:inline}.total-preview{color:var(--green)}
        @media(max-width:1000px){.workspace{margin-left:210px;padding:0 22px 34px}.sidebar{width:210px}.receipt-fields{grid-template-columns:repeat(2,minmax(150px,1fr))}}@media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.topbar{height:58px}.page-head{align-items:flex-start;flex-direction:column;padding:22px 0 16px}.page-head h1{font-size:24px}.supplier-select{align-items:stretch;flex-direction:column}.receipt-fields{grid-template-columns:1fr 1fr}.receipt-fields .wide{grid-column:span 2}.receipt-actions{align-items:flex-start;flex-direction:column}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="workspace">
    <header class="topbar"><span class="crumb">Bengkel / Hutang / Pembayaran Hutang</span><div class="user"><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div></header>
    <section class="page-head"><div><div class="eyebrow">Pembayaran supplier</div><h1>{{ $isList ? 'Pembayaran Hutang' : ($editingReceipt ? 'Edit '.$editingReceipt->number : 'Tambah Pembayaran Hutang') }}</h1><p>{{ $isList ? 'Kelola draft dan bukti pembayaran hutang yang sudah diposting.' : 'Pilih faktur dan alokasi pembayaran; draft belum mengubah saldo hutang.' }}</p></div>@if ($isList)<a class="btn btn-primary" href="{{ route('debts.create') }}">Tambah transaksi pembayaran</a>@else<a class="btn" href="{{ route('debts.receipts.index') }}">Kembali ke pembayaran hutang</a>@endif</section>
    @if (session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
    @if ($isList)
        <section class="panel">
            <div class="panel-head"><span>Daftar bukti pembayaran hutang</span><small>{{ $receipts->total() }} bukti BH</small></div>
            <div class="table-wrap"><table><thead><tr><th>NOMOR BH</th><th>SUPPLIER</th><th>STATUS</th><th>TGL BAYAR</th><th>JENIS BAYAR</th><th class="money">NILAI BAYAR</th><th>AKSI</th></tr></thead><tbody>
                @forelse ($receipts as $receipt)
                    <tr>
                        <td class="code">{{ $receipt->number }}</td>
                        <td>{{ $receipt->supplier?->name ?? 'Supplier dihapus' }}</td>
                        <td><span class="status {{ $receipt->status }}">{{ $receipt->status === 'posted' ? 'Posted' : 'Draft' }}</span></td>
                        <td>{{ $receipt->paid_at?->format('d/m/Y') }}</td>
                        <td>{{ $receipt->method === 'transfer' ? 'Transfer bank' : 'Cash / Tunai' }}</td>
                        <td class="price money">{{ number_format((float) $receipt->total, 0, ',', '.') }}</td>
                        <td>
                            <a class="btn" href="{{ route('debts.edit', $receipt) }}">Edit</a>
                            <form class="inline-form" method="POST" action="{{ route('debts.receipts.destroy', $receipt) }}" onsubmit="return confirm('Hapus bukti hutang {{ $receipt->number }}? Jika sudah Posted, alokasi dan jurnalnya juga akan dibatalkan.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty<tr><td colspan="7"><div class="empty">Belum ada bukti pembayaran hutang. Klik “Tambah transaksi pembayaran” untuk memulai.</div></td></tr>@endforelse
            </tbody></table></div>
            @if ($receipts->hasPages())<div class="pagination"><span>Menampilkan {{ $receipts->firstItem() }}–{{ $receipts->lastItem() }} dari {{ $receipts->total() }} bukti</span>{{ $receipts->links() }}</div>@endif
        </section>
    @else
        <section class="panel">
            @if (! $editingReceipt)
                <form method="GET" action="{{ route('debts.create') }}" class="supplier-select">
                    <div class="field"><label for="supplier-id">Supplier</label><select id="supplier-id" name="supplier_id" required><option value="">Pilih supplier bersaldo</option>@foreach ($suppliers as $supplier)<option value="{{ $supplier->id }}" @selected((int) $selectedSupplierId === (int) $supplier->id)>{{ $supplier->name }} · {{ number_format((float) $supplier->debt_total, 0, ',', '.') }}</option>@endforeach</select></div>
                    <button class="btn btn-primary" type="submit">Tampilkan faktur</button>
                </form>
            @endif
            @if ($selectedSupplierId && $selectedSupplier)
                <div class="panel-head"><span>{{ $editingReceipt ? 'Bukti: '.$editingReceipt->number.' · '.$selectedSupplier->name : 'Faktur bersaldo · '.$selectedSupplier->name }}</span><small>@if ($editingReceipt)<span class="status {{ $editingReceipt->status }}">{{ $editingReceipt->status === 'posted' ? 'Posted' : 'Draft' }}</span>@else {{ $purchases->count() }} faktur @endif</small></div>
                @if ($purchases->isNotEmpty())
                    <form method="POST" action="{{ $editingReceipt ? route('debts.receipts.update', $editingReceipt) : route('debts.receipts.store') }}" class="receipt-form" id="payable-receipt-form">
                        @csrf
                        @if ($editingReceipt) @method('PUT') @else <input type="hidden" name="supplier_id" value="{{ $selectedSupplierId }}"> @endif
                        <div class="receipt-fields">
                            @if ($editingReceipt)<div class="field"><label for="receipt-number">Nomor bukti hutang</label><input id="receipt-number" name="number" maxlength="20" value="{{ old('number', $editingReceipt->number) }}" required></div>@endif
                            <div class="field"><label for="receipt-paid-at">Tanggal bayar</label><input id="receipt-paid-at" name="paid_at" type="date" value="{{ old('paid_at', $editingReceipt?->paid_at?->toDateString() ?? now()->toDateString()) }}" required></div>
                            <div class="field"><label for="receipt-method">Jenis bayar</label><select id="receipt-method" name="method" required><option value="cash" @selected(old('method', $editingReceipt?->method ?? 'cash') === 'cash')>Cash / Tunai</option><option value="transfer" @selected(old('method', $editingReceipt?->method ?? '') === 'transfer')>Transfer bank</option></select></div>
                            <div class="field" id="receipt-bank-field"><label for="receipt-bank-account">Akun bank</label><select id="receipt-bank-account" name="bank_account_code"><option value="11100000" @selected(old('bank_account_code', $editingReceipt?->bank_account_code ?? '11100000') === '11100000')>Bank · COA 11100000</option></select></div>
                            <div class="field wide"><label for="receipt-notes">Catatan</label><textarea id="receipt-notes" name="notes" rows="2" maxlength="1000">{{ old('notes', $editingReceipt?->notes) }}</textarea></div>
                        </div>
                        @if ($editingReceipt?->status === 'draft')<div class="notice error">Bukti berstatus Draft. Saldo hutang dan jurnal belum berubah sampai bukti diposting.</div>@endif
                        <div class="table-wrap"><table><thead><tr><th>NOMOR PEMBELIAN</th><th>FAKTUR SUPPLIER</th><th>TANGGAL</th><th class="money">TOTAL</th><th class="money">POTONGAN RETUR</th><th class="money">DIBAYAR</th><th class="money">SISA HUTANG</th><th class="money">NILAI BAYAR</th></tr></thead><tbody>
                            @foreach ($purchases as $purchase)
                                @php($allocationValue = old('allocations.'.$purchase->id, $purchase->receipt_allocation))
                                <tr>
                                    <td><a class="code" href="{{ route('purchases.show', $purchase) }}">{{ $purchase->number }}</a><div class="sub">{{ $purchase->items_count }} item</div></td>
                                    <td>{{ $purchase->supplier_invoice_number ?: '—' }}</td>
                                    <td>{{ $purchase->posted_at?->format('d/m/Y') }}</td>
                                    <td class="money">{{ number_format((float) $purchase->total, 0, ',', '.') }}</td>
                                    <td class="money">{{ number_format((float) $purchase->supplier_return_credit, 0, ',', '.') }}</td>
                                    <td class="money">{{ number_format((float) $purchase->paid, 0, ',', '.') }}</td>
                                    <td class="price money">{{ number_format((float) $purchase->editable_remaining, 0, ',', '.') }}</td>
                                    <td class="money"><input class="amount-input" name="allocations[{{ $purchase->id }}]" type="text" inputmode="numeric" value="{{ is_numeric($allocationValue) ? number_format((float) $allocationValue, 0, ',', '.') : '' }}" placeholder="Kosong = tidak dibayar" aria-label="Nilai bayar faktur {{ $purchase->number }}"></td>
                                </tr>
                            @endforeach
                        </tbody></table></div>
                        <div class="receipt-actions"><span>Total pembayaran: <strong class="total-preview" id="receipt-total-preview">0</strong></span><div>
                            @if (! $editingReceipt || $editingReceipt->status === 'draft')<button class="btn" type="submit" name="intent" value="draft">Simpan Draft</button>@endif
                            <button class="btn btn-primary" type="submit" name="intent" value="post" data-post-receipt>{{ ! $editingReceipt ? 'Posting Langsung' : ($editingReceipt->status === 'posted' ? 'Simpan dan Posting' : 'Posting Bukti Hutang') }}</button>
                        </div></div>
                    </form>
                @else
                    <div class="empty">Supplier ini tidak memiliki faktur dengan saldo yang dapat dibayar.</div>
                @endif
            @elseif (! $editingReceipt)
                <div class="empty">Pilih supplier untuk menampilkan faktur bersaldo.</div>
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
    const updateReceiptForm = () => {
        if (!receiptMethod) return;
        const isTransfer = receiptMethod.value === 'transfer';
        receiptBankField.hidden = !isTransfer;
        receiptBankAccount.disabled = !isTransfer;
        receiptBankAccount.required = isTransfer;
        const total = [...document.querySelectorAll('.amount-input')]
            .reduce((sum, input) => sum + (Number(input.value.replace(/\D/g, '')) || 0), 0);
        document.getElementById('receipt-total-preview').textContent = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(total);
    };
    if (receiptMethod && receiptBankField && receiptBankAccount) {
        receiptMethod.addEventListener('change', updateReceiptForm);
        document.querySelectorAll('.amount-input').forEach((input) => {
            input.addEventListener('focus', () => { input.value = input.value.replace(/\D/g, ''); });
            input.addEventListener('input', updateReceiptForm);
            input.addEventListener('blur', () => {
                const digits = input.value.replace(/\D/g, '');
                input.value = digits ? new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Number(digits)) : '';
                updateReceiptForm();
            });
        });
        updateReceiptForm();
    }
    const receiptForm = document.getElementById('payable-receipt-form');
    const amountInputs = receiptForm ? [...receiptForm.querySelectorAll('.amount-input')] : [];
    receiptForm?.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter' || event.isComposing) return;
        const target = event.target;
        if (!(target instanceof HTMLElement)) return;
        if (target.tagName === 'BUTTON' || target.tagName === 'TEXTAREA') return;
        if (target.classList.contains('amount-input')) {
            event.preventDefault();
            const index = amountInputs.indexOf(target);
            const nextAmount = amountInputs[index + 1];
            if (nextAmount) {
                nextAmount.focus();
            } else {
                receiptForm.querySelector('button[name="intent"][value="draft"]')?.click();
            }
            return;
        }
        const focusable = [...receiptForm.querySelectorAll('input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), button:not([disabled])')]
            .filter((element) => element instanceof HTMLElement && element.getClientRects().length > 0);
        const currentIndex = focusable.indexOf(target);
        if (currentIndex === -1) return;
        const next = focusable[currentIndex + 1];
        if (next) {
            event.preventDefault();
            next.focus();
        }
    });
    receiptForm?.addEventListener('submit', () => {
        document.querySelectorAll('.amount-input').forEach((input) => { input.value = input.value.replace(/\D/g, ''); });
    });
    document.querySelectorAll('[data-post-receipt]').forEach((button) => {
        button.addEventListener('click', (event) => {
            if (!confirm('Posting bukti hutang akan memperbarui saldo faktur dan jurnal. Lanjutkan?')) event.preventDefault();
        });
    });
    document.querySelector('.amount-input')?.focus();
</script>
@include('partials.menu-icons')
@include('partials.tutorial-modal')
</body>
</html>
