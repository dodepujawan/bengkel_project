<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Koreksi Saldo Awal | FinLedger Workshop</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f5f7f3;color:#172522;font:15px Arial,sans-serif}.wrap{max-width:960px;margin:24px 0 0 220px;padding:20px}.panel{background:#fff;border:1px solid #e4e9e5;border-radius:8px;padding:20px;margin-bottom:15px}.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.field{display:grid;gap:6px}.field label{font-size:13px;font-weight:700}.field input,.field select,.field textarea{height:40px;padding:8px;border:1px solid #dfe6e0;border-radius:5px;font:inherit}.field textarea{height:auto}.table{width:100%;border-collapse:collapse}.table td,.table th{text-align:left;padding:9px;border-bottom:1px solid #edf0ed;font-size:13px}.table th{font-size:11px;color:#75817c}.btn{height:42px;border:0;border-radius:6px;padding:0 16px;background:#176d52;color:white;font-weight:700;cursor:pointer}.error{padding:10px;background:#fff0e5;color:#8f4e29;margin-bottom:12px;border-radius:5px}.help{color:#75817c;font-size:13px;line-height:1.55}.right{text-align:right}.small-help{font-size:12px;color:#75817c}.validation-error{display:block;color:#9b2c20;font-size:12px;margin-top:4px}a{color:#176d52}.picker-row{display:flex;gap:8px}.picker-row input{flex:1;background:#fafbf9}.batch-dialog{width:min(760px,calc(100% - 24px));border:1px solid #dfe6e0;border-radius:8px;padding:18px}.batch-dialog::backdrop{background:#17252288}.batch-filter{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:12px 0;font-size:13px}.batch-filter label{display:grid;gap:5px;font-weight:700}.batch-filter input{height:38px;padding:7px;border:1px solid #dfe6e0;border-radius:5px;font:inherit}.batch-actions{display:flex;justify-content:flex-end;margin-top:12px}.batch-dialog .btn{height:36px;font-size:13px}.batch-row[hidden]{display:none}.batch-dialog h2{margin:0 0 10px;font-size:17px}.current-info{margin-top:8px;padding:9px 11px;border:1px solid #dfe6e0;border-radius:5px;background:#fafbf9;font-size:12px;line-height:1.7;color:#4a5a53}.current-info strong{color:#172522}.current-info[hidden]{display:none}@media(max-width:780px){.wrap{margin:0;padding:12px}.grid{grid-template-columns:1fr}.batch-filter{grid-template-columns:1fr}}
    </style>
    <style>
        .accounting-sidebar{position:fixed;inset:0 auto 0 0;width:220px;padding:24px 16px;background:#172522;color:#e8eee8}.accounting-brand{display:flex;align-items:center;gap:10px;color:#fff;text-decoration:none}.accounting-brand-mark{width:36px;height:36px;display:grid;place-items:center;border-radius:9px;background:#d8f16a;color:#172522;font-weight:700}.accounting-brand strong,.accounting-brand small{display:block}.accounting-brand small{margin-top:3px;color:#a6b3ac;font-size:11px}.accounting-menu-label{margin:34px 10px 10px;color:#a6b3ac;font-size:11px;font-weight:700;letter-spacing:.08em}.accounting-sidebar nav{display:grid;gap:5px}.accounting-nav-link{display:block;padding:11px;border-radius:6px;color:#c3cec7;text-decoration:none;font-size:14px}.accounting-nav-link:hover,.accounting-nav-link.active{background:#2c4239;color:#fff}.accounting-content{max-width:960px;margin:24px 0 0 220px;padding:20px}@media(max-width:640px){.accounting-sidebar{position:static;width:auto;padding:12px 14px;display:flex;align-items:center;gap:20px}.accounting-menu-label{display:none}.accounting-sidebar nav{display:flex;flex-wrap:wrap;gap:4px}.accounting-nav-link{padding:9px}.accounting-content{max-width:none;margin:0;padding:12px}.accounting-brand small{display:none}.wrap{margin:0;padding:12px}.grid{grid-template-columns:1fr}}
    </style>
    <style>@media(min-width:781px){.accounting-sidebar{height:100vh;overflow-y:auto;overscroll-behavior:contain;scrollbar-width:thin;scrollbar-color:#50645b transparent}}</style>
</head>
<body>
    @include('partials.accounting-sidebar')
    <main class="wrap accounting-content">
    <h1>Koreksi Saldo Awal</h1>
    <p class="help">Halaman ini untuk memperbaiki batch stok awal yang <strong>sudah diproses dan sudah dipakai transaksi</strong>. Sesuai standar akuntansi, koreksi <strong>tidak pernah mengubah atau menghapus</strong> batch, jurnal, alokasi, maupun layer FIFO lama — selalu membuat <strong>baris baru</strong> (mutasi stok, layer FIFO baru, dan jurnal penyesuaian baru). Untuk batch yang belum dipakai transaksi, gunakan tombol <strong>Batalkan posting</strong> di <a href="{{ route('accounting.opening-stock') }}">Saldo awal barang</a>.</p>
    @if (session('success'))<div class="error" style="background:#edf8f1;color:#176d52">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="error" role="alert">{{ $errors->first() }}</div>@endif

    @if (! $startDate)
        <div class="error">Pembukuan belum aktif. Atur saldo awal terlebih dahulu di <a href="{{ route('accounting.setup') }}">Saldo awal kas</a>.</div>
    @else
    <section class="panel">
        <h2>Buat koreksi baru</h2>
        <form method="POST" action="{{ route('accounting.opening-corrections.store') }}">
            @csrf
            <div class="grid">
                <div class="field">
                    <label for="koreksi-batch-label">Batch posted asal</label>
                    <div class="picker-row">
                        <input id="koreksi-batch-label" type="text" readonly value="{{ old('batch_id') ? ($postedBatches->firstWhere('id', (int) old('batch_id'))?->transaction_number.' · '.$postedBatches->firstWhere('id', (int) old('batch_id'))?->posted_at?->format('d/m/Y H:i')) : '' }}" placeholder="Pilih batch terlebih dahulu">
                        <button class="btn" type="button" id="koreksi-batch-pick">Pilih batch</button>
                    </div>
                    <input type="hidden" id="koreksi-batch" name="batch_id" value="{{ old('batch_id') }}">
                    @error('batch_id')<small class="validation-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="koreksi-part">Barang pada batch</label>
                    <select id="koreksi-part" name="part_id" required>
                        <option value="">Pilih batch dulu</option>
                        @foreach ($postedParts as $part)
                            <option value="{{ $part->id }}" data-batch="{{ implode(',', array_keys(array_filter($batchParts, fn ($ids) => in_array($part->id, $ids, true)))) }}" @selected(old('part_id') == $part->id) hidden>{{ $part->sku }} · {{ $part->name }} (stok {{ $part->stock }})</option>
                        @endforeach
                    </select>
                    @error('part_id')<small class="validation-error">{{ $message }}</small>@enderror
                    <div id="koreksi-current-info" class="current-info" hidden></div>
                </div>
                <div class="field">
                    <label for="koreksi-type">Jenis koreksi</label>
                    <select id="koreksi-type" name="type" required>
                        <option value="qty_naik" @selected(old('type') === 'qty_naik')>Qty terlalu sedikit (tambah stok + layer baru)</option>
                        <option value="qty_turun" @selected(old('type') === 'qty_turun')>Qty terlalu banyak (kurangi sisa layer yang belum terpakai)</option>
                        <option value="harga_pokok" @selected(old('type') === 'harga_pokok')>Harga pokok salah (tutup sisa layer lama + layer baru)</option>
                    </select>
                    @error('type')<small class="validation-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="koreksi-quantity">Jumlah unit (untuk koreksi qty)</label>
                    <input id="koreksi-quantity" name="quantity" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="10" autocomplete="off" value="{{ old('quantity') }}">
                    <small id="koreksi-quantity-context" class="small-help">Jumlah yang dikoreksi, bukan jumlah stok akhir.</small>
                    @error('quantity')<small class="validation-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="koreksi-unit-cost">Harga pokok per unit baru (untuk koreksi harga pokok)</label>
                    <input id="koreksi-unit-cost" name="unit_cost" type="text" inputmode="decimal" pattern="[0-9]+([.,][0-9]{1,2})?" maxlength="15" autocomplete="off" value="{{ old('unit_cost') }}">
                    <small id="koreksi-unit-cost-context" class="small-help">Masukkan harga pengganti per unit.</small>
                    @error('unit_cost')<small class="validation-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="koreksi-date">Tanggal koreksi</label>
                    <input id="koreksi-date" name="correction_date" type="date" min="{{ $startDate }}" max="{{ now()->toDateString() }}" value="{{ old('correction_date', now()->toDateString()) }}" required>
                    @error('correction_date')<small class="validation-error">{{ $message }}</small>@enderror
                </div>
            </div>
            <div class="field" style="margin-top:12px">
                <label for="koreksi-reason">Alasan koreksi (wajib, untuk audit)</label>
                <textarea id="koreksi-reason" name="reason" maxlength="500" required placeholder="Contoh: Salah input qty saat saldo awal, seharusnya 8 unit">{{ old('reason') }}</textarea>
                @error('reason')<small class="validation-error">{{ $message }}</small>@enderror
            </div>
            <p class="small-help">Koreksi qty turun dibatasi sisa layer batch yang belum terpakai penjualan. Alokasi FIFO penjualan yang sudah ada tidak pernah diubah; bila sisa layer tidak mencukupi, koreksi ditolak.</p>
            <button class="btn" type="submit">Simpan koreksi</button>
        </form>
    </section>
    @endif

    <section class="panel">
        <h2>Riwayat koreksi saldo awal</h2>
        <div style="overflow:auto">
            <table class="table">
                <thead><tr><th>NOMOR</th><th>TANGGAL</th><th>BATCH</th><th>BARANG</th><th>JENIS</th><th class="right">PERUBAHAN</th><th>ALASAN</th><th>OLEH</th></tr></thead>
                <tbody>
                @forelse ($corrections as $correction)
                    <tr>
                        <td>{{ $correction->number }}</td>
                        <td>{{ $correction->correction_date?->format('d/m/Y') }}</td>
                        <td>{{ $correction->batch?->transaction_number ?? '-' }}</td>
                        <td>{{ $correction->part?->sku }} · {{ $correction->part?->name }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $correction->type)) }}</td>
                        <td class="right">
                            @if ($correction->type === 'harga_pokok')
                                Rp {{ number_format((float) $correction->old_value, 2, ',', '.') }} → Rp {{ number_format((float) $correction->new_value, 2, ',', '.') }}
                            @else
                                {{ $correction->delta_quantity }} unit · Rp {{ number_format((float) $correction->delta_amount, 2, ',', '.') }}
                            @endif
                        </td>
                        <td>{{ $correction->reason }}</td>
                        <td>{{ $correction->user?->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8">Belum ada koreksi saldo awal.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $corrections->links() }}
    </section>
    </main>

    <dialog id="batch-picker-dialog" class="batch-dialog">
        <h2>Pilih batch saldo awal</h2>
        <p class="small-help">Pilih nomor batch yang menjadi asal barang. Daftar barang di form akan otomatis dibatasi ke barang pada batch terpilih.</p>
        <div class="batch-filter">
            <label for="batch-filter-from">Tanggal posting dari
                <input id="batch-filter-from" type="date" value="{{ $startDate }}">
            </label>
            <label for="batch-filter-to">sampai
                <input id="batch-filter-to" type="date" value="{{ now()->toDateString() }}">
            </label>
        </div>
        <div style="overflow:auto">
            <table class="table">
                <thead><tr><th>NOMOR BATCH</th><th>TANGGAL POSTING</th><th class="right">BARIS</th><th class="right">NILAI</th><th></th></tr></thead>
                <tbody>
                @forelse ($postedBatches as $batch)
                    <tr class="batch-row" data-posted="{{ $batch->posted_at?->toDateString() }}">
                        <td>{{ $batch->transaction_number }}</td>
                        <td>{{ $batch->posted_at?->format('d/m/Y H:i') }}</td>
                        <td class="right">{{ $batch->item_count }}</td>
                        <td class="right">{{ $batch->opening_value_display }}</td>
                        <td class="right"><button class="btn" type="button" data-pick-batch="{{ $batch->id }}" data-pick-label="{{ $batch->transaction_number }} · {{ $batch->posted_at?->format('d/m/Y H:i') }}">Pilih</button></td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada batch posted.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="batch-actions"><button class="btn" type="button" id="batch-picker-close">Tutup</button></div>
    </dialog>

    <script>
        const batchDialog = document.getElementById('batch-picker-dialog');
        const batchInput = document.getElementById('koreksi-batch');
        const batchLabel = document.getElementById('koreksi-batch-label');
        const partSelect = document.getElementById('koreksi-part');
        const partOptions = Array.from(partSelect.querySelectorAll('option[data-batch]'));

        const batchLines = @json($batchLines);
        const remainingByPart = @json($remainingByPart->map(fn ($row) => ['remaining' => (int) $row->remaining, 'value_remaining' => (string) $row->value_remaining]));
        const currentInfo = document.getElementById('koreksi-current-info');
        const money = (value) => 'Rp ' + Number(value || 0).toLocaleString('id-ID', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        const quantityInput = document.getElementById('koreksi-quantity');
        const unitCostInput = document.getElementById('koreksi-unit-cost');
        const quantityContext = document.getElementById('koreksi-quantity-context');
        const unitCostContext = document.getElementById('koreksi-unit-cost-context');

        function bindNumericInput(input, normalize) {
            if (!input) return;
            input.addEventListener('input', () => {
                const cursor = input.selectionStart ?? input.value.length;
                const value = normalize(input.value);
                const nextCursor = normalize(input.value.slice(0, cursor)).length;
                input.value = value;
                input.setSelectionRange(nextCursor, nextCursor);
            });
        }

        bindNumericInput(quantityInput, (value) => value.replace(/\D/g, ''));
        bindNumericInput(unitCostInput, (value) => {
            const filtered = value.replace(/[^\d.,]/g, '');
            const separator = filtered.search(/[.,]/);
            if (separator < 0) return filtered;
            const integer = filtered.slice(0, separator).replace(/\D/g, '') || '0';
            const fraction = filtered.slice(separator + 1).replace(/\D/g, '').slice(0, 2);
            return `${integer}.${fraction}`;
        });
        unitCostInput?.addEventListener('blur', () => {
            if (unitCostInput.value.endsWith('.')) unitCostInput.value = unitCostInput.value.slice(0, -1);
        });

        function renderCurrentInfo() {
            const batchId = batchInput.value;
            const partId = partSelect.value;
            const line = batchLines[batchId]?.[partId];
            if (!line) {
                currentInfo.hidden = true;
                currentInfo.innerHTML = '';
                quantityInput.placeholder = '';
                unitCostInput.placeholder = '';
                quantityContext.textContent = 'Jumlah yang dikoreksi, bukan jumlah stok akhir.';
                unitCostContext.textContent = 'Masukkan harga pengganti per unit.';
                return;
            }
            const remaining = remainingByPart[partId];
            quantityInput.placeholder = `Stok awal ${line.quantity} unit`;
            unitCostInput.placeholder = money(line.unit_cost);
            quantityContext.innerHTML = 'Stok awal tercatat di batch: <strong>' + line.quantity + ' unit</strong>. Isi jumlah yang ditambah atau dikurangi, bukan stok akhir.';
            unitCostContext.innerHTML = 'Harga pokok awal di batch: <strong>' + money(line.unit_cost) + ' / unit</strong>. Isi harga pengganti per unit.';
            const rows = [];
            if (remaining) {
                rows.push('Sisa layer batch belum terpakai: <strong>' + remaining.remaining + ' unit</strong> (' + money(remaining.value_remaining) + ')');
            }
            currentInfo.innerHTML = rows.join('<br>');
            currentInfo.hidden = rows.length === 0;
        }

        function applyBatchSelection(id, label) {
            batchInput.value = id;
            batchLabel.value = label || '';
            let firstVisible = null;
            partOptions.forEach((option) => {
                const batches = (option.getAttribute('data-batch') || '').split(',').filter(Boolean);
                const show = id !== '' && batches.includes(id);
                option.hidden = !show;
                if (show && firstVisible === null) firstVisible = option;
            });
            if (partSelect.value && !partOptions.some((o) => o.value === partSelect.value && !o.hidden)) {
                partSelect.value = '';
            }
            if (firstVisible && !partSelect.value) {
                partSelect.value = firstVisible.value;
            }
            renderCurrentInfo();
        }

        partSelect.addEventListener('change', renderCurrentInfo);

        function applyDateFilter() {
            const from = document.getElementById('batch-filter-from').value;
            const to = document.getElementById('batch-filter-to').value;
            document.querySelectorAll('.batch-row').forEach((row) => {
                const date = row.getAttribute('data-posted') || '';
                row.hidden = (from && date < from) || (to && date > to);
            });
        }

        document.getElementById('koreksi-batch-pick').addEventListener('click', () => {
            applyDateFilter();
            batchDialog.showModal();
        });
        document.getElementById('batch-picker-close').addEventListener('click', () => batchDialog.close());
        document.getElementById('batch-filter-from').addEventListener('change', applyDateFilter);
        document.getElementById('batch-filter-to').addEventListener('change', applyDateFilter);
        batchDialog.querySelectorAll('[data-pick-batch]').forEach((button) => {
            button.addEventListener('click', () => {
                applyBatchSelection(button.getAttribute('data-pick-batch'), button.getAttribute('data-pick-label'));
                batchDialog.close();
            });
        });

        if (batchInput.value) {
            const chosen = batchDialog.querySelector('[data-pick-batch="' + batchInput.value + '"]');
            applyBatchSelection(batchInput.value, chosen ? chosen.getAttribute('data-pick-label') : '');
        }
    </script>
@include('partials.tutorial-modal')
</body></html>
