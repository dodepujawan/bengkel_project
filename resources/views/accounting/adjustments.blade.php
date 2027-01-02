<!DOCTYPE html>
<html lang="an, tidan kd"a den>
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jurnal penyesuaian | FinLedger Workshop</title>
    <style>

        *{box-sizing:border-box}body{margin:0;background:#f5f7f3;color:#172522;font:15px Arial,sans-serif}.wrap{max-width:960px;margin:0 auto;padding:20px}.head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:8px}.head h1{margin:0;font-size:24px}.muted{color:#75817c;margin:5px 0 0;font-size:13px}.panel{background:#fff;border:1px solid #e4e9e5;border-radius:8px;padding:20px;margin-bottom:16px}.panel h2{margin:0 0 14px;font-size:17px}.row{display:flex;gap:10px;margin-bottom:11px;align-items:center}.field{display:grid;gap:5px;flex:1;min-width:0}.field label{font-size:13px;font-weight:700}.field input,.field select{width:100%;height:38px;border:1px solid #dfe6e0;border-radius:5px;padding:7px;background:#fff}.btn{display:inline-flex;align-items:center;justify-content:center;min-height:38px;padding:0 14px;border:1px solid #dfe6e0;border-radius:6px;background:#fff;color:#172522;text-decoration:none;font-weight:600;cursor:pointer}.primary{background:#176d52;border-color:#176d52;color:#fff}.notice{padding:10px 12px;border-radius:5px;margin:12px 0;background:#e4f2e9;color:#205d43}.bad{background:#fff0e5;color:#8f4e29}.table{width:100%;border-collapse:collapse}.table th,.table td{text-align:left;padding:9px;border-bottom:1px solid #edf0ed;font-size:13px}.table th{font-size:11px;color:#75817c}.right{text-align:right}.sub{font-size:11px;color:#75817c;margin-top:3px}.debit-input,.credit-input{width:100%;text-align:right}.total-input{width:100%;height:38px;border:1px solid #dfe6e0;border-radius:5px;padding:7px;background:#f5f7f3;text-align:right;font-weight:700}.table th.right,.table td.right{text-align:right!important}.total-row{display:grid;grid-template-columns:150px 52px minmax(220px,1fr) 150px 150px auto;gap:10px;align-items:center}.total-row #addLine{grid-column:1;justify-self:start}.total-row .total-title{grid-column:2 / 4;font-weight:700}.total-row .total-debit{grid-column:4;text-align:right}.total-row .total-credit{grid-column:5;text-align:right}.total-row .total-spacer{grid-column:6;display:block}@media(max-width:720px){.total-row{grid-template-columns:1fr 1fr}.total-row #addLine,.total-row .total-title,.total-row .total-debit,.total-row .total-credit{grid-column:auto}.total-row .total-spacer{display:none}}
        .accounting-sidebar{position:fixed;inset:0 auto 0 0;width:220px;padding:24px 16px;background:#172522;color:#e8eee8}.accounting-brand{display:flex;align-items:center;gap:10px;color:#fff;text-decoration:none}.accounting-brand-mark{width:36px;height:36px;display:grid;place-items:center;border-radius:9px;background:#d8f16a;color:#172522;font-weight:700}.accounting-brand strong,.accounting-brand small{display:block}.accounting-brand small{margin-top:3px;color:#a6b3ac;font-size:11px}.accounting-menu-label{margin:34px 10px 10px;color:#a6b3ac;font-size:11px;font-weight:700;letter-spacing:.08em}.accounting-sidebar nav{display:grid;gap:5px}.accounting-nav-link{display:block;padding:11px;border-radius:6px;color:#c3cec7;text-decoration:none;font-size:14px}.accounting-nav-link:hover,.accounting-nav-link.active{background:#2c4239;color:#fff}.accounting-content{max-width:960px;margin:24px 0 0 220px;padding:20px}
        @media(max-width:720px){.accounting-sidebar{position:static;width:auto;padding:12px 14px;display:flex;align-items:center;gap:20px}.accounting-menu-label{display:none}.accounting-sidebar nav{display:flex;flex-wrap:wrap;gap:4px}.accounting-nav-link{padding:9px}.accounting-content{max-width:none;margin:0;padding:12px}.accounting-brand small{display:none}.wrap{margin:0;padding:12px}.row{flex-direction:column;align-items:stretch}}
    </style>
    <style>@media(min-width:781px){.accounting-sidebar{height:100vh;overflow-y:auto;overscroll-behavior:contain;scrollbar-width:thin;scrollbar-color:#50645b transparent}}</style>
</head>
<body>
    @include('partials.accounting-sidebar')
    <main class="wrap accounting-content">
        <header class="head"><div><p class="muted">Bengkel / Akuntansi</p><h1>Jurnal penyesuaian</h1><p class="muted">Buat jurnal manual untuk penyesuaian: akrual, koreksi, penyusutan, dan lain-lain.</p></div></header>
        @if (session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
        @if ($errors->any())<div class="notice bad" role="alert">{{ $errors->first() }}</div>@endif
        @unless ($initialized)<div class="notice bad">Atur saldo awal akuntansi terlebih dahulu sebelum membuat jurnal penyesuaian.</div>@endunless
        @if ($initialized)
        <section class="panel">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px"><h2>{{ $editAdjustment ? 'Edit bukti jurnal penyesuaian' : 'Buat jurnal penyesuaian' }}</h2><a class="btn" href="{{ route('accounting.adjustments') }}">Kembali</a></div>
            <form method="POST" action="{{ route('accounting.adjustments.store') }}">@csrf
                @if($editAdjustment)<input type="hidden" name="adjustment_id" value="{{ $editAdjustment->id }}">@endif
                <div class="row"><div class="field"><label for="entry_reference">Nomor bukti jurnal</label><input id="entry_reference" class="journal-number" value="{{ $editAdjustment?->reference ?? 'Otomatis saat disimpan' }}" readonly></div><div class="field"><label for="entry_date">Tanggal jurnal</label><input id="entry_date" name="entry_date" type="date" value="{{ old('entry_date', $editAdjustment?->entry_date?->toDateString() ?? now()->toDateString()) }}" required></div><div class="field" style="flex:2"><label for="description">Keterangan / memo</label><input id="description" name="description" maxlength="255" value="{{ old('description', $editAdjustment?->description) }}" placeholder="Contoh: Penyesuaian penyusutan peralatan" required></div></div>
                                 <div class="table-wrap"><table class="table mobile-table-xwide"><thead><tr><th style="width:150px">AKUN</th><th style="width:52px">CARI</th><th style="min-width:220px">NAMA AKUN</th><th class="right" style="width:150px">DEBET (Rp)</th><th class="right" style="width:150px">KREDIT (Rp)</th><th></th></tr></thead><tbody id="linesBody"></tbody><tfoot><tr><td colspan="3"><button class="btn" type="button" id="addLine">+ Tambah baris</button><strong style="margin-left:12px">Total</strong></td><td class="right"><input id="totalDebit" class="total-input" value="0,00" readonly></td><td class="right"><input id="totalCredit" class="total-input" value="0,00" readonly></td><td></td></tr></tfoot></table></div>
                <button class="btn" type="submit" name="intent" value="draft">Simpan Draft</button>
                <button class="btn primary" type="submit" name="intent" value="post">Posting Jurnal</button>
            </form>
        </section>
        {{-- Riwayat dipindahkan ke view utama jurnal penyesuaian. --}}
        @if(false)<section class="panel">
            <h2>Riwayat jurnal penyesuaian</h2>
            <div style="overflow:auto"><table class="table"><thead><tr><th>TANGGAL</th><th>REF</th><th>KETERANGAN</th><th class="right">DEBIT</th><th class="right">KREDIT</th><th>AKSI</th></tr></thead><tbody>
                @forelse ($adjustments as $entry)
                <tr><td>{{ $entry->entry_date->format('d/m/Y') }}</td><td>{{ $entry->reference }}</td><td>{{ $entry->description }}<div class="sub">{{ $entry->lines->pluck('account.code')->implode(', ') }}</div></td><td class="right">Rp {{ number_format((float) $entry->lines->sum('debit'), 0, ',', '.') }}</td><td class="right">Rp {{ number_format((float) $entry->lines->sum('credit'), 0, ',', '.') }}</td><td><span class="btn" style="min-height:28px;padding:0 8px">{{ $entry->status === 'draft' ? 'Draft' : 'Posted' }}</span>@if($entry->status === 'draft')<a class="btn" style="min-height:28px;padding:0 8px" href="{{ route('accounting.adjustments.edit', $entry) }}" title="Edit">✎</a><form method="POST" action="{{ route('accounting.adjustments.post', $entry) }}" style="display:inline">@csrf<button class="btn primary" style="min-height:28px;padding:0 8px" title="Posting">✓</button></form><form method="POST" action="{{ route('accounting.adjustments.destroy', $entry) }}" style="display:inline">@csrf @method('DELETE')<button class="btn" style="min-height:28px;padding:0 8px" title="Hapus">×</button></form>@endif</td></tr>
                @empty<tr><td colspan="6">Belum ada jurnal penyesuaian.</td></tr>@endforelse
            </tbody></table></div>{{ $adjustments->links() }}
        </section>@endif
        @endif
    </main>
    <dialog id="coaDialog" aria-labelledby="coaDialogTitle" style="width:min(640px,95vw);border:1px solid #dfe6e0;border-radius:8px;padding:20px">
        <div class="head"><h2 id="coaDialogTitle">Cari COA</h2><button type="button" class="btn" id="closeCoa">Tutup</button></div>
        <div class="field"><label for="coaSearch">Kode atau nama akun</label><input id="coaSearch" type="search" autocomplete="off" placeholder="Cari kode / nama COA"></div>
        <p id="coaMessage" class="muted" role="status"></p>
        <div id="coaResults" style="max-height:50vh;overflow:auto;display:grid;gap:6px"></div>
    </dialog>
    <style>
        #coaDialog::backdrop{background:#17252288}
        .coa-entry{display:flex;gap:6px;align-items:center}.coa-code{min-width:0;width:100%;height:38px;border:1px solid #dfe6e0;border-radius:5px;padding:7px}.coa-search-button{width:38px;padding:0;font-size:20px}.account-name-cell{min-width:220px}.journal-number{background:#f5f7f3;color:#75817c}
        .coa-result{text-align:left;justify-content:flex-start;white-space:normal;padding:10px}
    </style>
    @php
        $accountPayload = $detailAccounts->map(fn ($account) => [
            'id' => $account->id,
            'code' => $account->code,
            'name' => $account->name,
        ])->values()->all();
        $editLinePayload = $editAdjustment
            ? $editAdjustment->lines->map(fn ($line) => [
                'account_id' => $line->account_id,
                'debit' => $line->debit,
                'credit' => $line->credit,
            ])->values()->all()
            : [];
        $linePayload = old('lines', $editLinePayload);
    @endphp
    <script>
        const accounts = @json($accountPayload);
        const oldLines = @json($linePayload);
        const linesBody = document.getElementById('linesBody');
        const fmt = (n) => new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(n || 0);
        function addLineRow(line) {
            line = line || {};
            const tr = document.createElement('tr');
            tr.innerHTML = '<td><input class="coa-code" aria-label="Kode COA" placeholder="Kode COA" autocomplete="off" required><input class="account-select" type="hidden"></td><td><button class="btn coa-search-button" type="button" data-search-coa aria-label="Cari COA" title="Cari COA">⌕</button></td><td class="account-name-cell"><div class="coa-name sub"></div></td><td class="right"><input class="debit-input" type="number" min="0" step="0.01" placeholder="0"></td><td class="right"><input class="credit-input" type="number" min="0" step="0.01" placeholder="0"></td><td><button class="btn" type="button" data-remove aria-label="Hapus baris" title="Hapus baris">×</button></td>';
            tr.querySelector('.debit-input').value = line.debit === '' || line.debit === null || line.debit === undefined ? '' : Number(line.debit).toFixed(2);
            tr.querySelector('.credit-input').value = line.credit === '' || line.credit === null || line.credit === undefined ? '' : Number(line.credit).toFixed(2);
            const account = accounts.find(a => String(a.id) === String(line.account_id));
            if (account) selectAccount(tr, account);
            linesBody.appendChild(tr);
            reindex();
            bindTotals();
        }
        function reindex() {
            [...linesBody.querySelectorAll('tr')].forEach((tr, i) => {
                tr.querySelector('.account-select').name = 'lines[' + i + '][account_id]';
                tr.querySelector('.debit-input').name = 'lines[' + i + '][debit]';
                tr.querySelector('.credit-input').name = 'lines[' + i + '][credit]';
            });
        }
        function bindTotals() {
            let d = 0, c = 0;
            linesBody.querySelectorAll('tr').forEach(tr => {
                d += parseFloat(tr.querySelector('.debit-input').value) || 0;
                c += parseFloat(tr.querySelector('.credit-input').value) || 0;
            });
            document.getElementById('totalDebit').value = fmt(d);
            document.getElementById('totalCredit').value = fmt(c);
        }
        const coaDialog = document.getElementById('coaDialog');
        const coaSearch = document.getElementById('coaSearch');
        const coaResults = document.getElementById('coaResults');
        let activeRow = null;
        function selectAccount(row, account) {
            row.querySelector('.coa-code').value = account.code;
            row.querySelector('.account-select').value = account.id;
            row.querySelector('.coa-name').textContent = account.name;
            row.querySelector('.coa-code').removeAttribute('aria-invalid');
        }
        function renderAccounts() {
            const query = coaSearch.value.trim().toLowerCase();
            coaResults.replaceChildren();
            const matches = accounts.filter(a => `${a.code} ${a.name}`.toLowerCase().includes(query));
            document.getElementById('coaMessage').textContent = matches.length
                ? `${matches.length} akun ditemukan. Pilih akun yang sesuai.`
                : 'COA tidak ditemukan. Ubah kata pencarian.';
            matches.forEach(account => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'btn coa-result';
                button.textContent = `${account.code} - ${account.name}`;
                button.addEventListener('click', () => {
                    if (!activeRow?.isConnected) return;
                    selectAccount(activeRow, account);
                    const row = activeRow;
                    coaDialog.close();
                    row.querySelector('.debit-input').focus();
                });
                coaResults.append(button);
            });
        }
        function openCoa(row) {
            activeRow = row;
            coaSearch.value = row.querySelector('.coa-code').value.trim();
            renderAccounts();
            if (!coaDialog.open) coaDialog.showModal();
            coaSearch.focus();
            coaSearch.select();
        }
        function resolveCode(row) {
            const input = row.querySelector('.coa-code');
            const account = accounts.find(a => String(a.code).toLowerCase() === input.value.trim().toLowerCase());
            if (account) { selectAccount(row, account); return true; }
            row.querySelector('.account-select').value = '';
            row.querySelector('.coa-name').textContent = '';
            input.setAttribute('aria-invalid', 'true');
            return false;
        }
        coaSearch.addEventListener('input', renderAccounts);
        document.getElementById('closeCoa').addEventListener('click', () => coaDialog.close());
        if (linesBody) {
        linesBody.addEventListener('input', event => {
            if (!event.target.matches('.coa-code')) return;
            const row = event.target.closest('tr');
            row.querySelector('.account-select').value = '';
            row.querySelector('.coa-name').textContent = '';
        });
        linesBody.addEventListener('keydown', event => {
            if (event.key !== 'Enter' || !event.target.matches('.coa-code')) return;
            event.preventDefault();
            event.stopPropagation();
            const row = event.target.closest('tr');
            if (resolveCode(row)) row.querySelector('.debit-input').focus();
            else openCoa(row);
        });
        linesBody.addEventListener('focusout', event => {
            if (!event.target.matches('.coa-code') || !event.target.value.trim() || coaDialog.open) return;
            const row = event.target.closest('tr');
            if (event.relatedTarget?.closest('[data-search-coa], [data-remove]')) return;
            if (!resolveCode(row)) openCoa(row);
        });
        linesBody.addEventListener('click', event => {
            const button = event.target.closest('[data-search-coa]');
            if (button) openCoa(button.closest('tr'));
        });
        linesBody.closest('form').addEventListener('submit', event => {
            const invalidRow = [...linesBody.querySelectorAll('tr')].find(row => !resolveCode(row));
            if (invalidRow) { event.preventDefault(); openCoa(invalidRow); }
        });
        document.getElementById('addLine').addEventListener('click', () => addLineRow());
        linesBody.closest('form').addEventListener('keydown', async (event) => {
            if (event.key !== 'Enter' || event.target.matches('textarea, button, [data-search-coa], .coa-code')) return;
            event.preventDefault();
            if (event.target.matches('.credit-input')) {
                const rows = [...linesBody.querySelectorAll('tr')];
                if (rows.at(-1) === event.target.closest('tr')) {
                    await saveDraftInPlace();
                    addLineRow();
                    linesBody.querySelector('tr:last-child .coa-code')?.focus();
                    return;
                }
            }
            const focusable = [...linesBody.closest('form').querySelectorAll('input:not([type="hidden"]), select')]
                .filter((element) => !element.disabled && element.tabIndex !== -1);
            const index = focusable.indexOf(event.target);
            focusable[index + 1]?.focus();
        });
        const journalForm = linesBody.closest('form');
        const csrf = journalForm.querySelector('input[name="_token"]').value;
        let draftSaving = false;
        async function saveDraftInPlace() {
            if (draftSaving) return;
            draftSaving = true;
            reindex();
            const submitData = new FormData(journalForm);
            submitData.set('intent', 'draft');
            const submitButtons = [...journalForm.querySelectorAll('button[type="submit"]')];
            submitButtons.forEach((button) => { button.disabled = true; });
            let notice = document.getElementById('draftNotice');
            if (!notice) {
                notice = document.createElement('div');
                notice.id = 'draftNotice';
                notice.className = 'notice';
                journalForm.prepend(notice);
            }
            notice.textContent = 'Menyimpan draft...';
            try {
                const response = await fetch(journalForm.action, {
                    method: 'POST',
                    body: submitData,
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf },
                });
                const data = await response.json();
                if (!response.ok) throw new Error(Object.values(data.errors || {}).flat().join(' ') || data.message || 'Draft gagal disimpan.');
                if (data.id && !journalForm.querySelector('input[name="adjustment_id"]')) {
                    const draftId = document.createElement('input');
                    draftId.type = 'hidden';
                    draftId.name = 'adjustment_id';
                    draftId.value = data.id;
                    journalForm.append(draftId);
                }
                notice.textContent = data.message || 'Draft jurnal tersimpan.';
                setTimeout(() => notice.remove(), 2500);
            } catch (error) {
                notice.className = 'notice bad';
                notice.textContent = error.message;
            } finally {
                submitButtons.forEach((button) => { button.disabled = false; });
                draftSaving = false;
            }
        }
        journalForm.addEventListener('submit', (event) => {
            if (event.submitter?.value !== 'draft') return;
            event.preventDefault();
            saveDraftInPlace();
        });
        linesBody.addEventListener('input', bindTotals);
        linesBody.addEventListener('blur', (event) => {
            if (!event.target.matches('.debit-input, .credit-input')) return;
            const value = Number.parseFloat(event.target.value);
            if (Number.isFinite(value)) event.target.value = value.toFixed(2);
            else if (event.target.value === '') event.target.value = '0.00';
            bindTotals();
        }, true);
        linesBody.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-remove]');
            if (btn) { btn.closest('tr').remove(); reindex(); bindTotals(); }
        });
        if (Array.isArray(oldLines) && oldLines.length) {
            oldLines.forEach(line => addLineRow(line));
        } else {
            addLineRow();
            addLineRow();
        }
        }
    </script>
@include('partials.tutorial-modal')
</body></html>

