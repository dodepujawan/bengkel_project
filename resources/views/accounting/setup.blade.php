<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Saldo awal | FinLedger Workshop</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f5f7f3;color:#172522;font:15px Arial,sans-serif}.wrap{max-width:960px;margin:24px auto;padding:20px}.panel{background:#fff;border:1px solid #e4e9e5;border-radius:8px;padding:20px;margin-bottom:15px}.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.field{display:grid;gap:6px}.field label{font-size:13px;font-weight:700}.field input{height:40px;padding:8px;border:1px solid #dfe6e0;border-radius:5px}.table{width:100%;border-collapse:collapse}.table td,.table th{text-align:left;padding:9px;border-bottom:1px solid #edf0ed;font-size:13px}.table th{font-size:11px;color:#75817c}.cost{width:150px;height:36px;border:1px solid #dfe6e0;border-radius:5px;padding:6px}.btn{height:42px;border:0;border-radius:6px;padding:0 16px;background:#176d52;color:white;font-weight:700;cursor:pointer}.error{padding:10px;background:#fff0e5;color:#8f4e29;margin-bottom:12px;border-radius:5px}.help{color:#75817c;font-size:13px;line-height:1.55}.right{text-align:right}@media(max-width:640px){.wrap{margin:0;padding:12px}.grid{grid-template-columns:1fr}.cost{width:100px}}
    </style>
    <style>
        .accounting-sidebar{position:fixed;inset:0 auto 0 0;width:220px;padding:24px 16px;background:#172522;color:#e8eee8}.accounting-brand{display:flex;align-items:center;gap:10px;color:#fff;text-decoration:none}.accounting-brand-mark{width:36px;height:36px;display:grid;place-items:center;border-radius:9px;background:#d8f16a;color:#172522;font-weight:700}.accounting-brand strong,.accounting-brand small{display:block}.accounting-brand small{margin-top:3px;color:#a6b3ac;font-size:11px}.accounting-menu-label{margin:34px 10px 10px;color:#a6b3ac;font-size:11px;font-weight:700;letter-spacing:.08em}.accounting-sidebar nav{display:grid;gap:5px}.accounting-nav-link{display:block;padding:11px;border-radius:6px;color:#c3cec7;text-decoration:none;font-size:14px}.accounting-nav-link:hover,.accounting-nav-link.active{background:#2c4239;color:#fff}.accounting-content{max-width:960px;margin:24px 0 0 220px;padding:20px}@media(max-width:640px){.accounting-sidebar{position:static;width:auto;padding:12px 14px;display:flex;align-items:center;gap:20px}.accounting-menu-label{display:none}.accounting-sidebar nav{display:flex;flex-wrap:wrap;gap:4px}.accounting-nav-link{padding:9px}.accounting-content{max-width:none;margin:0;padding:12px}.accounting-brand small{display:none}}
    </style>
    <style>@media(min-width:781px){.accounting-sidebar{height:100vh;overflow-y:auto;overscroll-behavior:contain;scrollbar-width:thin;scrollbar-color:#50645b transparent}}</style>
    <style>
        .stock-search{display:grid;gap:8px;margin:14px 0}.stock-search input,.stock-search select,.new-sku-fields input{height:38px;padding:7px;border:1px solid #dfe6e0;border-radius:5px}.stock-search-filters{display:grid;grid-template-columns:minmax(180px,.7fr) minmax(240px,1.3fr);gap:8px}.stock-search-results{display:grid;gap:6px}.stock-search-result{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:9px;border:1px solid #e4e9e5;border-radius:5px}.stock-search-result button,.remove-line{border:1px solid #dfe6e0;background:#fff;border-radius:5px;padding:6px 9px;cursor:pointer}.stock-search-result button:disabled{color:#75817c}.new-sku-dialog{width:min(460px,calc(100% - 24px));border:1px solid #dfe6e0;border-radius:8px;padding:18px}.new-sku-dialog::backdrop{background:#17252288}.new-sku-fields{display:grid;gap:10px;margin:14px 0}.new-sku-actions{display:flex;justify-content:flex-end;gap:8px}.line-fields{display:grid;grid-template-columns:repeat(3,minmax(90px,1fr));gap:5px}.line-fields input{width:100%;height:34px;padding:5px;border:1px solid #dfe6e0;border-radius:4px}.line-actions{display:flex;align-items:center;gap:6px}.small-help{font-size:12px;color:#75817c}.validation-error{display:block;color:#9b2c20;font-size:12px;margin-top:4px}.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
        @media(max-width:640px){.line-fields,.stock-search-filters{grid-template-columns:1fr}.stock-search-result{align-items:flex-start;flex-direction:column}.new-sku-dialog{max-height:90vh;overflow:auto}}
    </style>
</head>
<body>
    @include('partials.accounting-sidebar')
    <main class="wrap accounting-content">
    <h1>Saldo awal pembukuan</h1>
    <p class="help"><a href="{{ route('accounting.opening-corrections.index') }}">Buka Koreksi Saldo Awal →</a> untuk memperbaiki batch yang sudah diproses setelah ada transaksi.</p>
    @if ($accountingEnabled)
        <p class="help">Pembukuan sudah aktif. Pilih <strong>Proses</strong> pada batch draft di bawah untuk mencatat stok awal, FIFO, dan jurnal persediaan.</p>
    @else
        <p class="help">Simpan draft saldo kas, bank, piutang, dan utang untuk dilanjutkan nanti. Draft belum memulai pembukuan atau membuat jurnal.</p>
    @endif
    @if (session('success'))<div class="error" style="background:#edf8f1;color:#176d52">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="error" role="alert">{{ $errors->first() }}</div>@endif
    @unless ($accountingEnabled)
        <form id="opening-balances-form" method="POST" action="{{ route('accounting.opening-draft.store') }}">
            @csrf
            <section class="panel"><h2>Tanggal &amp; saldo awal</h2><div class="grid">
                <div class="field">
                    <label for="opening-start-date">Mulai pembukuan</label>
                    <input id="opening-start-date" name="start_date" type="date" value="{{ old('start_date', optional($openingDraft?->start_date)->toDateString() ?: now()->toDateString()) }}" required>
                </div>
                <div class="field">
                    <label for="opening-cash">Saldo kas (Rp)</label>
                    <input id="opening-cash" name="cash" type="number" min="0" step="0.01" value="{{ old('cash', $openingDraft->cash ?? 0) }}" required>
                </div>
                <div class="field">
                    <label for="opening-bank">Saldo bank (Rp)</label>
                    <input id="opening-bank" name="bank" type="number" min="0" step="0.01" value="{{ old('bank', $openingDraft->bank ?? 0) }}" required>
                </div>
                <div class="field">
                    <label for="opening-receivables">Piutang pelanggan (Rp)</label>
                    <input id="opening-receivables" name="receivables" type="number" min="0" step="0.01" value="{{ old('receivables', $openingDraft->receivables ?? 0) }}" required>
                </div>
                <div class="field">
                    <label for="opening-payables">Utang supplier (Rp)</label>
                    <input id="opening-payables" name="payables" type="number" min="0" step="0.01" value="{{ old('payables', $openingDraft->payables ?? 0) }}" required>
                </div>
            </div></section>
            <button id="opening-save-draft" class="btn" type="submit">Simpan draft saldo awal</button>
        </form>
        @if ($openingDraft && $openingDraft->status === 'draft')
            <form id="opening-start-form" method="POST" action="{{ route('accounting.opening.start') }}" onsubmit="return confirm('Mulai pembukuan menggunakan nilai draft tersimpan ini? Setelah dimulai, saldo umum tidak dapat diubah.')">
                @csrf
                <section class="panel">
                    <h2>Mulai pembukuan</h2>
                    <p class="help">Proses memakai nilai draft yang sudah tersimpan. Jika baru mengubah angka di atas, tekan <strong>Simpan draft saldo awal</strong> terlebih dahulu.</p>
                    <p>Tanggal: <strong>{{ $openingDraft->start_date?->format('d/m/Y') }}</strong> · Kas: <strong>Rp {{ number_format((float) $openingDraft->cash, 2, ',', '.') }}</strong> · Bank: <strong>Rp {{ number_format((float) $openingDraft->bank, 2, ',', '.') }}</strong></p>
                    <p>Piutang: <strong>Rp {{ number_format((float) $openingDraft->receivables, 2, ',', '.') }}</strong> · Utang: <strong>Rp {{ number_format((float) $openingDraft->payables, 2, ',', '.') }}</strong></p>
                    <button id="opening-start-accounting" class="btn" type="submit">Mulai Pembukuan</button>
                </section>
            </form>
        @endif
    @endunless

    <section class="panel">
        <h2>Batch stok awal</h2>
        @if ($readOnlyStockBatch)
            <p><a id="stock-batch-back" class="btn" href="{{ route('accounting.setup') }}">Kembali ke Saldo Awal</a></p>
        @endif
        <p class="help">Simpan satu atau beberapa batch barang. Draft tidak mengubah stok, FIFO, jurnal, atau nomor transaksi. Cari master hanya memuat hasil bertahap; baris draft tetap berada di tabel saat hasil pencarian berubah.</p>
        @if ($selectedStockBatch)<p class="help"><strong>{{ $readOnlyStockBatch ? 'Melihat arsip batch #' : 'Melanjutkan batch #' }}{{ $selectedStockBatch->id }}.</strong> {{ $readOnlyStockBatch ? 'Batch sudah diproses dan hanya dapat dilihat.' : 'Perubahan baru disimpan saat tombol simpan ditekan.' }}</p>@endif
        @if (! $readOnlyStockBatch)
            <form id="opening-stock-batch-form" method="POST" action="{{ route('accounting.opening-stock-batches.store') }}">
                @csrf
                @if ($selectedStockBatch)<input type="hidden" name="batch_id" value="{{ $selectedStockBatch->id }}">@endif
                <input id="stock-lines-payload" type="hidden" name="lines_payload" value="">
                <div class="field" style="margin-bottom:12px"><label for="stock-batch-notes">Catatan batch</label><input id="stock-batch-notes" name="notes" value="{{ old('notes', $selectedStockBatch->notes ?? '') }}" maxlength="255"></div>
                <div class="stock-search" id="stock-catalog" data-search-url="{{ route('accounting.opening-stock-batches.catalog') }}">
                <strong>Tambah barang dari master</strong>
                <div class="stock-search-filters">
                    <label class="field" for="stock-catalog-category">Kategori
                        <select id="stock-catalog-category">
                            <option value="all">Semua kategori</option>
                            <option value="uncategorized">Belum dikategorikan / non kategori</option>
                            @foreach ($stockCategories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="field" for="stock-catalog-query">SKU / nama barang
                        <input id="stock-catalog-query" type="search" autocomplete="off" placeholder="Cari SKU atau nama (minimal 2 karakter)">
                    </label>
                </div>
                <div id="stock-catalog-results" class="stock-search-results" aria-live="polite"></div>
                <button id="stock-catalog-more" class="btn" type="button" hidden>Muat 20 hasil berikutnya</button>
                <span id="stock-catalog-status" class="small-help" role="status">Ketik SKU atau nama untuk mencari barang.</span>
                </div>
                <button id="stock-add-new-sku" class="remove-line" type="button">Tambah SKU yang belum ada di master</button>
        @endif
            <p class="help">Isi hanya stok lama yang belum tercatat. Barang yang datang lewat Pembelian JANGAN diisi di sini.</p>
            <div style="overflow:auto">
                <table class="table">
                    <thead><tr><th>SKU / BARANG</th><th class="right">STOK SISTEM</th><th class="right">STOK LAMA (SEBELUM {{ $startDate?->format('d/m/Y') ?? 'TANGGAL MULAI' }})</th><th class="right">HARGA POKOK / UNIT</th><th>STATUS</th><th></th></tr></thead>
                    <tbody id="opening-stock-lines">
                    @forelse ($draftLines as $index => $line)
                        @php
                            $part = !empty($line['part_id']) ? $draftParts->get($line['part_id']) : null;
                            $sku = $part?->sku ?? ($line['sku'] ?? '');
                            $name = $part?->name ?? ($line['name'] ?? '');
                            $unit = $part?->unit ?? ($line['unit'] ?? '');
                            $lineKey = $part ? (string) $part->id : 'new-'.$index;
                        @endphp
                        <tr data-draft-line data-line-key="{{ $part ? 'part-'.$part->id : $lineKey }}" data-part-id="{{ $part?->id ?? '' }}" data-sku="{{ mb_strtolower($sku) }}">
                            <td>
                                @if ($part)
                                    {{ $sku }} · {{ $name }}
                                    <input type="hidden" data-line-field="part_id" value="{{ $part->id }}">
                                @elseif ($readOnlyStockBatch)
                                    {{ $sku }} · {{ $name }} <span class="small-help">({{ $unit }})</span>
                                @else
                                    <div class="line-fields">
                                        <label class="sr-only" for="stock-sku-{{ $lineKey }}">SKU barang baru</label><input id="stock-sku-{{ $lineKey }}" data-line-field="sku" value="{{ old('lines.'.$index.'.sku', $sku) }}" placeholder="SKU" maxlength="80">
                                        <label class="sr-only" for="stock-name-{{ $lineKey }}">Nama barang baru</label><input id="stock-name-{{ $lineKey }}" data-line-field="name" value="{{ old('lines.'.$index.'.name', $name) }}" placeholder="Nama barang" maxlength="160">
                                        <label class="sr-only" for="stock-unit-{{ $lineKey }}">Satuan barang baru</label><input id="stock-unit-{{ $lineKey }}" data-line-field="unit" value="{{ old('lines.'.$index.'.unit', $unit) }}" placeholder="Satuan" maxlength="24">
                                        @error('lines.'.$index.'.sku')<small class="validation-error">{{ $message }}</small>@enderror
                                        @error('lines.'.$index.'.name')<small class="validation-error">{{ $message }}</small>@enderror
                                        @error('lines.'.$index.'.unit')<small class="validation-error">{{ $message }}</small>@enderror
                                    </div>
                                @endif
                            </td>
                            <td class="right">{{ $part?->stock ?? ($line['system_stock_snapshot'] ?? 0) }}</td>
                            <td class="right">
                                @if ($readOnlyStockBatch)
                                    {{ $line['quantity'] ?? 0 }}
                                @else
                                    <label class="sr-only" for="stock-quantity-{{ $lineKey }}">Stok lama {{ $sku }} {{ $name }}</label>
                                    <input id="stock-quantity-{{ $lineKey }}" data-line-field="quantity" @if($part) data-part-id="{{ $part->id }}" @else required pattern="[0-9]*[1-9][0-9]*" title="Stok awal SKU baru harus lebih dari nol." @endif type="text" inputmode="numeric" value="{{ old('lines.'.$index.'.quantity', $line['quantity'] ?? 0) }}" autocomplete="off">
                                    @error('lines.'.$index.'.quantity')<small class="validation-error">{{ $message }}</small>@enderror
                                @endif
                            </td>
                            <td class="right">
                                @if ($readOnlyStockBatch)
                                    {{ isset($line['unit_cost']) ? 'Rp '.number_format((float) $line['unit_cost'], 2, ',', '.') : '—' }}
                                @else
                                    <label class="sr-only" for="stock-cost-{{ $lineKey }}">Harga pokok per unit {{ $sku }} {{ $name }}</label>
                                    <input id="stock-cost-{{ $lineKey }}" data-line-field="unit_cost" class="cost" @if($part) data-part-id="{{ $part->id }}" @endif type="text" inputmode="decimal" value="{{ old('lines.'.$index.'.unit_cost', $line['unit_cost'] ?? '') }}" autocomplete="off">
                                    @error('lines.'.$index.'.unit_cost')<small class="validation-error">{{ $message }}</small>@enderror
                                @endif
                            </td>
                            <td>{{ $readOnlyStockBatch ? 'Sudah diproses' : ($part?->fifo_opening_confirmed ? 'Sudah diproses' : 'Draft') }}</td>
                            <td>@unless($readOnlyStockBatch)<button class="remove-line" type="button" data-remove-line data-testid="stock-line-remove-{{ $lineKey }}">Hapus</button>@endunless</td>
                        </tr>
                    @empty
                        <tr data-empty-lines><td colspan="6">Belum ada barang di batch ini. Cari dan tambahkan barang di atas.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if ($errors->has('lines'))<p class="validation-error" role="alert">{{ $errors->first('lines') }}</p>@endif
        @if (! $readOnlyStockBatch)
                <button id="stock-batch-save-draft" class="btn" type="submit">Simpan draft batch</button>
            </form>
        @endif
    </section>

    @unless ($readOnlyStockBatch)
    <dialog id="new-stock-sku-dialog" class="new-sku-dialog">
        <h2>Tambah SKU baru ke draft</h2>
        <p class="help">SKU ini disimpan di draft saja; belum membuat master barang atau mengubah stok.</p>
        <div class="new-sku-fields">
            <label class="field" for="new-stock-sku">SKU<input id="new-stock-sku" maxlength="80" required></label>
            <label class="field" for="new-stock-name">Nama barang<input id="new-stock-name" maxlength="160" required></label>
            <label class="field" for="new-stock-unit">Satuan<input id="new-stock-unit" maxlength="24" required></label>
        </div>
        <div class="new-sku-actions"><button class="remove-line" id="cancel-new-stock-sku" type="button">Batal</button><button class="btn" id="confirm-new-stock-sku" type="button">Tambahkan ke tabel</button></div>
    </dialog>
    @endunless

    <section class="panel">
        <h2>Daftar batch stok</h2>
        <div style="overflow:auto">
            <table class="table">
                <thead><tr><th>NOMOR</th><th>STATUS</th><th>BARIS</th><th>NILAI BATCH</th><th>WAKTU DIPROSES</th><th>DIPROSES OLEH</th><th>AKSI</th></tr></thead>
                <tbody>
                @forelse ($stockBatches as $batch)
                    <tr>
                        <td>{{ $batch->transaction_number ?? 'Belum ada nomor' }}</td>
                        <td>{{ $batch->status === 'posted' ? 'Posted' : 'Draft' }}</td>
                        <td>{{ count($batch->lines ?? []) }}</td>
                        <td>{{ $batch->opening_value_display ?? '—' }}</td>
                        <td>{{ $batch->posted_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td>{{ $batch->poster?->name ?? '-' }}</td>
                        <td>
                            @if ($batch->status === 'draft')
                                <a href="{{ route('accounting.setup', ['batch' => $batch->id]) }}">Lanjutkan</a>
                                @if ($accountingEnabled)
                                    <form method="POST" action="{{ route('accounting.opening-stock-batches.process', $batch) }}" style="display:inline" data-confirm="{{ $batch->process_confirm }}" onsubmit="return confirm(this.dataset.confirm)">
                                        @csrf
                                        <button id="stock-batch-process-{{ $batch->id }}" type="submit">Proses</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('accounting.opening-stock-batches.destroy', $batch) }}" style="display:inline" onsubmit="return confirm('Hapus draft batch ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit">Hapus</button>
                                </form>
                            @else
                                <a href="{{ route('accounting.setup', ['batch' => $batch->id]) }}">Lihat</a>
                                <form method="POST" action="{{ route('accounting.opening-stock-batches.unpost', $batch) }}" style="display:inline" onsubmit="return confirm('Batalkan posting batch ini? Batch kembali menjadi draft agar qty, harga pokok, atau barang dapat diperbaiki. Hanya diizinkan bila belum ada transaksi yang memakai barang pada batch ini.')">
                                    @csrf
                                    <button type="submit">Batalkan posting</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">Belum ada batch stok.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
@unless ($readOnlyStockBatch)
<script>
    const batchForm = document.getElementById('opening-stock-batch-form');
    const linesBody = document.getElementById('opening-stock-lines');
    const catalog = document.getElementById('stock-catalog');
    const catalogQuery = document.getElementById('stock-catalog-query');
    const catalogCategory = document.getElementById('stock-catalog-category');
    const catalogResults = document.getElementById('stock-catalog-results');
    const catalogStatus = document.getElementById('stock-catalog-status');
    const catalogMore = document.getElementById('stock-catalog-more');
    const skuDialog = document.getElementById('new-stock-sku-dialog');
    let searchTimer;
    let searchController;
    let searchPage = 1;
    let lastSearchPage = 1;
    let clientLineSequence = 0;

    function renumberLines() {
        const rows = [...linesBody.querySelectorAll('[data-draft-line]')];
        const empty = linesBody.querySelector('[data-empty-lines]');
        if (empty) empty.hidden = rows.length > 0;
    }

    function hasPart(id) {
        return [...linesBody.querySelectorAll('[data-draft-line]')].some((row) => row.dataset.partId === String(id));
    }

    function appendLine(item, isNewSku = false) {
        const row = document.createElement('tr');
        const lineKey = isNewSku ? `new-client-${++clientLineSequence}` : `part-${item.id}`;
        row.dataset.draftLine = '';
        row.dataset.lineKey = lineKey;
        row.dataset.partId = isNewSku ? '' : String(item.id);
        row.dataset.sku = String(item.sku).trim().toLocaleLowerCase();

        const detailsCell = document.createElement('td');
        if (isNewSku) {
            const fields = document.createElement('div');
            fields.className = 'line-fields';
            [['sku', item.sku, 'SKU barang baru'], ['name', item.name, 'Nama barang baru'], ['unit', item.unit, 'Satuan barang baru']].forEach(([key, value, label]) => {
                const fieldId = `stock-${key}-${lineKey}`;
                const fieldLabel = document.createElement('label');
                fieldLabel.className = 'sr-only';
                fieldLabel.htmlFor = fieldId;
                fieldLabel.textContent = label;
                const field = document.createElement('input');
                field.id = fieldId;
                field.dataset.lineField = key;
                field.value = value;
                field.maxLength = key === 'sku' ? 80 : key === 'name' ? 160 : 24;
                field.placeholder = label;
                fields.append(fieldLabel, field);
            });
            detailsCell.append(fields);
        } else {
            detailsCell.textContent = `${item.sku} · ${item.name}`;
            const partId = document.createElement('input');
            partId.type = 'hidden';
            partId.dataset.lineField = 'part_id';
            partId.value = item.id;
            detailsCell.append(partId);
        }

        const stockCell = document.createElement('td');
        stockCell.className = 'right';
        stockCell.textContent = isNewSku ? '0' : String(item.stock);

        const quantityCell = document.createElement('td');
        quantityCell.className = 'right';
        const quantityId = `stock-quantity-${isNewSku ? lineKey : item.id}`;
        const quantityLabel = document.createElement('label');
        quantityLabel.className = 'sr-only';
        quantityLabel.htmlFor = quantityId;
        quantityLabel.textContent = `Stok lama ${item.sku} ${item.name}`;
        const quantity = document.createElement('input');
        quantity.id = quantityId;
        quantity.dataset.lineField = 'quantity';
        if (!isNewSku) quantity.dataset.partId = String(item.id);
        quantity.type = 'text';
        quantity.inputMode = 'numeric';
        quantity.value = isNewSku ? '' : '0';
        quantity.autocomplete = 'off';
        if (isNewSku) {
            quantity.required = true;
            quantity.pattern = '[0-9]*[1-9][0-9]*';
            quantity.title = 'Stok awal SKU baru harus lebih dari nol.';
        }
        quantityCell.append(quantityLabel, quantity);

        const costCell = document.createElement('td');
        costCell.className = 'right';
        const costId = `stock-cost-${isNewSku ? lineKey : item.id}`;
        const costLabel = document.createElement('label');
        costLabel.className = 'sr-only';
        costLabel.htmlFor = costId;
        costLabel.textContent = `Harga pokok per unit ${item.sku} ${item.name}`;
        const cost = document.createElement('input');
        cost.id = costId;
        cost.dataset.lineField = 'unit_cost';
        if (!isNewSku) cost.dataset.partId = String(item.id);
        cost.className = 'cost';
        cost.type = 'text';
        cost.inputMode = 'decimal';
        cost.autocomplete = 'off';
        costCell.append(costLabel, cost);

        const statusCell = document.createElement('td');
        statusCell.textContent = 'Belum disimpan';
        const actionsCell = document.createElement('td');
        const remove = document.createElement('button');
        remove.className = 'remove-line';
        remove.type = 'button';
        remove.dataset.removeLine = '';
        remove.dataset.testid = `stock-line-remove-${lineKey}`;
        remove.textContent = 'Hapus';
        actionsCell.append(remove);

        row.append(detailsCell, stockCell, quantityCell, costCell, statusCell, actionsCell);
        linesBody.append(row);
        renumberLines();
    }

    function renderCatalogItems(items, append) {
        if (!append) catalogResults.replaceChildren();
        items.forEach((item) => {
            const result = document.createElement('div');
            result.className = 'stock-search-result';
            const label = document.createElement('span');
            label.textContent = `${item.sku} · ${item.name} · ${item.category || 'Belum dikategorikan'} · Stok ${item.stock} ${item.unit}`;
            if (item.fifo_opening_confirmed) {
                const badge = document.createElement('span');
                badge.className = 'small-help';
                badge.style.marginLeft = '8px';
                badge.textContent = 'Sudah diposting';
                label.append(badge);
            }
            const add = document.createElement('button');
            add.type = 'button';
            add.textContent = item.fifo_opening_confirmed ? 'Sudah diposting' : (hasPart(item.id) ? 'Sudah di batch' : 'Tambah');
            add.disabled = item.fifo_opening_confirmed || hasPart(item.id);
            add.addEventListener('click', () => {
                if (hasPart(item.id)) return;
                appendLine(item);
                add.textContent = 'Sudah di batch';
                add.disabled = true;
                catalogStatus.textContent = `${item.sku} ditambahkan ke tabel; tekan Simpan draft batch untuk menyimpan.`;
            });
            result.append(label, add);
            catalogResults.append(result);
        });
    }

    async function searchCatalog(page = 1, append = false) {
        const term = catalogQuery.value.trim();
        const category = catalogCategory.value;
        if (term.length < 2 && category === 'all') {
            catalogResults.replaceChildren();
            catalogMore.hidden = true;
            catalogStatus.textContent = 'Pilih kategori atau ketik minimal 2 karakter untuk mencari barang.';
            return;
        }

        searchController?.abort();
        searchController = new AbortController();
        catalogStatus.textContent = 'Mencari barang...';
        const url = new URL(catalog.dataset.searchUrl, window.location.origin);
        url.searchParams.set('q', term);
        url.searchParams.set('category', category);
        url.searchParams.set('page', String(page));

        try {
            const response = await fetch(url, { headers: { Accept: 'application/json' }, signal: searchController.signal });
            if (!response.ok) throw new Error('Pencarian barang gagal. Coba ulangi.');
            const data = await response.json();
            if (catalogQuery.value.trim() !== term) return;
            renderCatalogItems(data.data, append);
            searchPage = data.current_page;
            lastSearchPage = data.last_page;
            catalogMore.hidden = searchPage >= lastSearchPage;
            catalogStatus.textContent = data.data.length ? `${data.data.length} hasil · halaman ${searchPage} dari ${lastSearchPage}. Baris draft tetap tersimpan di tabel.` : 'Barang tidak ditemukan di filter ini.';
        } catch (error) {
            if (error.name !== 'AbortError') catalogStatus.textContent = error.message;
        }
    }

    function queueCatalogSearch() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => searchCatalog(1), 250);
    }
    catalogQuery.addEventListener('input', queueCatalogSearch);
    catalogCategory.addEventListener('change', () => searchCatalog(1));
    catalogQuery.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            clearTimeout(searchTimer);
            searchCatalog(1);
        }
    });
    catalogMore.addEventListener('click', () => searchCatalog(searchPage + 1, true));
    linesBody.addEventListener('click', (event) => {
        if (event.target.closest('[data-remove-line]')) {
            event.target.closest('[data-draft-line]').remove();
            renumberLines();
        }
    });
    batchForm.addEventListener('submit', renumberLines);
    batchForm.addEventListener('submit', () => {
        const lines = [...linesBody.querySelectorAll('[data-draft-line]')].map((row) => {
            const line = {};
            row.querySelectorAll('[data-line-field]').forEach((field) => {
                line[field.dataset.lineField] = field.value;
            });
            return line;
        });
        document.getElementById('stock-lines-payload').value = JSON.stringify(lines);
    });

    document.getElementById('stock-add-new-sku').addEventListener('click', () => skuDialog.showModal());
    document.getElementById('cancel-new-stock-sku').addEventListener('click', () => skuDialog.close());
    document.getElementById('confirm-new-stock-sku').addEventListener('click', () => {
        const sku = document.getElementById('new-stock-sku').value.trim();
        const name = document.getElementById('new-stock-name').value.trim();
        const unit = document.getElementById('new-stock-unit').value.trim();
        if (!sku || !name || !unit) {
            catalogStatus.textContent = 'SKU, nama, dan satuan wajib diisi untuk barang baru.';
            return;
        }
        const duplicate = [...linesBody.querySelectorAll('[data-draft-line]')].some((row) => row.dataset.sku === sku.toLocaleLowerCase());
        if (duplicate) {
            catalogStatus.textContent = 'SKU tersebut sudah ada di tabel batch ini.';
            return;
        }
        appendLine({ sku, name, unit }, true);
        skuDialog.close();
        document.getElementById('new-stock-sku').value = '';
        document.getElementById('new-stock-name').value = '';
        document.getElementById('new-stock-unit').value = '';
        catalogStatus.textContent = `${sku} ditambahkan ke tabel; tekan Simpan draft batch untuk menyimpan.`;
    });

    renumberLines();
</script>
@endunless
</body></html>
