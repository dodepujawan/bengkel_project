<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $showStockPage ? 'Saldo awal barang' : 'Saldo awal kas' }} | FinLedger Workshop</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f5f7f3;color:#172522;font:15px Arial,sans-serif}.wrap{max-width:960px;margin:24px auto;padding:20px}.panel{background:#fff;border:1px solid #e4e9e5;border-radius:8px;padding:20px;margin-bottom:15px}.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.field{display:grid;gap:6px}.field label{font-size:13px;font-weight:700}.field input{height:40px;padding:8px;border:1px solid #dfe6e0;border-radius:5px}.table{width:100%;border-collapse:collapse}.table td,.table th{text-align:left;padding:9px;border-bottom:1px solid #edf0ed;font-size:13px}.table th{font-size:11px;color:#75817c}.cost{width:150px;height:36px;border:1px solid #dfe6e0;border-radius:5px;padding:6px}.btn{height:42px;border:0;border-radius:6px;padding:0 16px;background:#176d52;color:white;font-weight:700;cursor:pointer}.error{padding:10px;background:#fff0e5;color:#8f4e29;margin-bottom:12px;border-radius:5px}.help{color:#75817c;font-size:13px;line-height:1.55}.right{text-align:right}@media(max-width:640px){.wrap{margin:0;padding:12px}.grid{grid-template-columns:1fr}.cost{width:100px}}
    </style>
    <style>
        .accounting-sidebar{position:fixed;inset:0 auto 0 0;width:220px;padding:24px 16px;background:#172522;color:#e8eee8}.accounting-brand{display:flex;align-items:center;gap:10px;color:#fff;text-decoration:none}.accounting-brand-mark{width:36px;height:36px;display:grid;place-items:center;border-radius:9px;background:#d8f16a;color:#172522;font-weight:700}.accounting-brand strong,.accounting-brand small{display:block}.accounting-brand small{margin-top:3px;color:#a6b3ac;font-size:11px}.accounting-menu-label{margin:34px 10px 10px;color:#a6b3ac;font-size:11px;font-weight:700;letter-spacing:.08em}.accounting-sidebar nav{display:grid;gap:5px}.accounting-nav-link{display:block;padding:11px;border-radius:6px;color:#c3cec7;text-decoration:none;font-size:14px}.accounting-nav-link:hover,.accounting-nav-link.active{background:#2c4239;color:#fff}.accounting-content{max-width:960px;margin:24px 0 0 220px;padding:20px}@media(max-width:640px){.accounting-sidebar{position:static;width:auto;padding:12px 14px;display:flex;align-items:center;gap:20px}.accounting-menu-label{display:none}.accounting-sidebar nav{display:flex;flex-wrap:wrap;gap:4px}.accounting-nav-link{padding:9px}.accounting-content{max-width:none;margin:0;padding:12px}.accounting-brand small{display:none}}
    </style>
    <style>@media(min-width:781px){.accounting-sidebar{height:100vh;overflow-y:auto;overscroll-behavior:contain;scrollbar-width:thin;scrollbar-color:#50645b transparent}}</style>
    <style>
        .stock-search{display:grid;gap:10px;margin:14px 0}.stock-search input,.stock-search select,.new-sku-fields input{height:38px;padding:7px;border:1px solid #dfe6e0;border-radius:5px}.stock-search-filters{display:grid;grid-template-columns:minmax(180px,.7fr) minmax(240px,1.3fr);gap:8px}.stock-search-results{display:grid;gap:6px;margin-top:12px}.stock-search-result{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:9px;border:1px solid #e4e9e5;border-radius:5px}.stock-search-result button,.remove-line{border:1px solid #dfe6e0;background:#fff;border-radius:5px;padding:6px 9px;cursor:pointer}.stock-search-result button:disabled{color:#75817c}.catalog-dialog,.new-sku-dialog{width:min(700px,calc(100% - 24px));max-height:90vh;overflow:auto;border:1px solid #dfe6e0;border-radius:8px;padding:18px}.catalog-dialog::backdrop,.new-sku-dialog::backdrop{background:#17252288}.dialog-head{display:flex;align-items:center;justify-content:space-between;gap:12px}.new-sku-dialog{width:min(460px,calc(100% - 24px))}.new-sku-fields{display:grid;gap:10px;margin:14px 0}.new-sku-actions{display:flex;justify-content:flex-end;gap:8px}.line-fields{display:grid;grid-template-columns:repeat(3,minmax(90px,1fr));gap:5px}.line-fields input{width:100%;height:34px;padding:5px;border:1px solid #dfe6e0;border-radius:4px}.small-help{font-size:12px;color:#75817c}.validation-error{display:block;color:#9b2c20;font-size:12px;margin-top:4px}.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
        #stock-catalog-dialog[open]{display:flex;flex-direction:column;height:min(90vh,900px);max-height:90vh;overflow:hidden}#stock-catalog-dialog .dialog-head{position:sticky;top:0;z-index:2;flex:none;padding-bottom:12px;background:#fff}#stock-catalog-dialog .stock-search{flex:1;min-height:0;overflow-y:auto;margin:0;padding-top:4px}
        @media(max-width:640px){.line-fields,.stock-search-filters{grid-template-columns:1fr}.stock-search-result{align-items:flex-start;flex-direction:column}.catalog-dialog,.new-sku-dialog{max-height:90vh;overflow:auto}}
    </style>
    <style>
        .batch-filters{display:grid;grid-template-columns:minmax(145px,.7fr) minmax(175px,1fr) minmax(175px,1fr) auto auto;align-items:end;gap:10px;margin:0 0 12px;padding:14px;background:#f7f9f6;border:1px solid #e4e9e5;border-radius:8px}
        .batch-filters label{display:grid;gap:5px;color:#52615a;font-size:12px;font-weight:700}
        .batch-filters select,.batch-filters input{width:100%;height:38px;padding:7px 9px;border:1px solid #d5ded7;border-radius:6px;background:#fff;color:#172522;font:inherit}
        .batch-filter-submit,.batch-filter-reset,.batch-action-link,.batch-list-actions button{display:inline-flex;align-items:center;justify-content:center;min-height:36px;padding:0 12px;border:1px solid #176d52;border-radius:6px;background:#176d52;color:#fff;font:inherit;font-size:13px;font-weight:700;text-decoration:none;white-space:nowrap;cursor:pointer;transition:background-color .15s ease,border-color .15s ease,color .15s ease}
        .batch-filter-submit:hover,.batch-action-link:hover,.batch-list-actions button:hover{border-color:#10563f;background:#10563f;color:#fff}
        .batch-filter-reset{border-color:#d5ded7;background:#fff;color:#52615a}
        .batch-filter-reset:hover{background:#eef2ee;color:#172522}
        .batch-action-link{min-height:32px;padding:0 10px;background:#edf8f1;color:#176d52}
        .batch-list-actions{display:flex;align-items:center;flex-wrap:wrap;gap:6px;min-width:190px}
        .batch-list-actions form{display:inline-flex;margin:0}
        .batch-list-actions button{min-height:32px;padding:0 10px}
        .batch-list-actions .batch-danger{border-color:#ead0cb;background:#fff6f4;color:#9b392d}
        .batch-list-actions .batch-danger:hover{border-color:#9b392d;background:#9b392d;color:#fff}
        @media(max-width:760px){.batch-filters{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}.batch-filters label{min-width:0}.batch-filter-submit,.batch-filter-reset{width:100%}.batch-list-actions{min-width:170px}}
        @media(max-width:480px){.batch-filters{grid-template-columns:1fr;padding:11px}.batch-filters label,.batch-filters select,.batch-filters input{width:100%}.batch-list-actions{min-width:155px}}
    </style>
</head>
<body>
    @include('partials.accounting-sidebar')
    <main class="wrap accounting-content">
    <h1>{{ $showStockPage ? 'Saldo awal barang' : 'Saldo awal kas dan saldo umum' }}</h1>
    @if (! $showStockPage)
        <p class="help">Atur tanggal mulai, kas, bank, piutang, dan utang di halaman ini. Saldo awal barang dikelola terpisah.</p>
    @else
        <p class="help"><a href="{{ route('accounting.setup') }}">Kembali ke saldo awal kas</a> · <a href="{{ route('accounting.opening-corrections.index') }}">Koreksi batch stok yang sudah diproses</a></p>
        @if ($accountingEnabled)
            <p class="help">Pembukuan sudah aktif. Pilih <strong>Proses</strong> pada batch draft untuk mencatat stok awal, FIFO, dan jurnal persediaan.</p>
        @else
            <p class="help">Simpan satu atau beberapa draft batch stok. Draft tidak mengubah stok, FIFO, jurnal, atau nomor transaksi.</p>
        @endif
    @endif
    @if (session('success'))<div class="error" style="background:#edf8f1;color:#176d52">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="error" role="alert">{{ $errors->first() }}</div>@endif
    @if (! $showStockPage && ! $accountingEnabled)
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
    @elseif (! $showStockPage && $accountingEnabled)
        <section class="panel" aria-labelledby="opening-summary-title">
            <h2 id="opening-summary-title">Saldo awal yang sudah diproses</h2>
            @if ($openingSummaryAvailable)
                <p class="help">Pembukuan dimulai {{ $startDate?->format('d/m/Y') ?? 'dengan tanggal yang tercatat' }}. Rincian ini hanya-baca; koreksi dicatat sebagai jurnal baru.</p>
                <div class="grid">
                    <p>Kas<br><strong>Rp {{ number_format($openingSummary['cash'], 2, ',', '.') }}</strong></p>
                    <p>Bank<br><strong>Rp {{ number_format($openingSummary['bank'], 2, ',', '.') }}</strong></p>
                    <p>Piutang pelanggan<br><strong>Rp {{ number_format($openingSummary['receivables'], 2, ',', '.') }}</strong></p>
                    <p>Utang supplier<br><strong>Rp {{ number_format($openingSummary['payables'], 2, ',', '.') }}</strong></p>
                </div>
            @else
                <p class="help">Pembukuan sudah aktif, tetapi rincian saldo awal lama tidak tersedia untuk ditampilkan.</p>
            @endif
            <p class="help">Jika perlu koreksi atau rekonsiliasi, buat jurnal penyesuaian. Saldo awal yang sudah diproses tidak diedit dari sini.</p>
            <a class="btn" href="{{ route('accounting.adjustments.create') }}">Buat jurnal penyesuaian</a>
        </section>
    @endif
    @if (! $showStockPage)
        <section class="panel">
            <h2>Saldo awal barang</h2>
            <p class="help">Input stok lama, simpan draft batch, lalu proses dan lihat riwayatnya di halaman terpisah.</p>
            <a class="btn" href="{{ route('accounting.opening-stock') }}">Buka saldo awal barang</a>
        </section>
    @endif

    @if ($showStockPage)
    <section class="panel">
        <h2>Batch stok awal</h2>
        @if ($readOnlyStockBatch)
            <p><a id="stock-batch-back" class="btn" href="{{ route('accounting.opening-stock') }}">Kembali ke daftar batch</a></p>
        @endif
        <p class="help">Isi stok lama yang belum tercatat. Barang yang datang lewat Pembelian jangan dimasukkan di sini. Daftar barang dicari bertahap di server, bukan dimuat seluruhnya.</p>
        @if ($selectedStockBatch)<p class="help"><strong>{{ $readOnlyStockBatch ? 'Melihat arsip batch #' : 'Melanjutkan batch #' }}{{ $selectedStockBatch->id }}.</strong> {{ $readOnlyStockBatch ? 'Batch sudah diproses dan hanya dapat dilihat.' : 'Perubahan tersimpan otomatis dalam draft batch ini.' }}</p>@endif
        @if (! $readOnlyStockBatch)
            <form id="opening-stock-batch-form" method="POST" action="{{ route('accounting.opening-stock-batches.store') }}">
                @csrf
                @if ($selectedStockBatch)<input type="hidden" name="batch_id" value="{{ $selectedStockBatch->id }}">@endif
                <input id="stock-lines-payload" type="hidden" name="lines_payload" value="">
                <div class="field" style="margin-bottom:12px"><label for="stock-batch-notes">Catatan batch</label><input id="stock-batch-notes" name="notes" value="{{ old('notes', $selectedStockBatch->notes ?? '') }}" maxlength="255"></div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin:14px 0">
                    <button id="stock-add-line" class="btn" type="button">+ Tambah baris</button>
                    <button id="stock-add-new-sku" class="remove-line" type="button">Tambah SKU yang belum ada di master</button>
                </div>
                <p id="stock-action-status" class="small-help" role="status" aria-live="polite">Perubahan tersimpan otomatis dalam satu draft batch.</p>
        @endif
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
                            $unitCostValue = old('lines.'.$index.'.unit_cost', $line['unit_cost'] ?? $part?->purchase_price ?? '');
                            $unitCostDisplay = $unitCostValue === null || $unitCostValue === ''
                                ? ''
                                : rtrim(rtrim(number_format((float) $unitCostValue, 2, '.', ''), '0'), '.');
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
                                    <input id="stock-cost-{{ $lineKey }}" data-line-field="unit_cost" class="cost" @if($part) data-part-id="{{ $part->id }}" @endif type="text" inputmode="decimal" value="{{ $unitCostDisplay }}" autocomplete="off">
                                    @if ($part && $part->purchase_price !== null && (float) $part->purchase_price > 0)
                                        <small class="small-help">Harga beli master: Rp {{ number_format((float) $part->purchase_price, 2, ',', '.') }}</small>
                                    @endif
                                    @error('lines.'.$index.'.unit_cost')<small class="validation-error">{{ $message }}</small>@enderror
                                @endif
                            </td>
                            <td>{{ $readOnlyStockBatch ? 'Sudah diproses' : ($part?->fifo_opening_confirmed ? 'Sudah diproses' : 'Draft') }}</td>
                            <td>@unless($readOnlyStockBatch)<button class="remove-line" type="button" data-remove-line data-testid="stock-line-remove-{{ $lineKey }}">Hapus</button>@endunless</td>
                        </tr>
                    @empty
                        <tr data-empty-lines><td colspan="6">Belum ada barang di batch ini. Tekan Tambah baris untuk memilih barang.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if ($errors->has('lines'))<p class="validation-error" role="alert">{{ $errors->first('lines') }}</p>@endif
        @if (! $readOnlyStockBatch)
                <button id="stock-batch-save-draft" class="btn" type="submit" hidden>Simpan sekarang</button>
            </form>
        @endif
    </section>
    @endif

    @if ($showStockPage && ! $readOnlyStockBatch)
    <dialog id="stock-catalog-dialog" class="catalog-dialog" aria-labelledby="stock-catalog-title" data-search-url="{{ route('accounting.opening-stock-batches.catalog') }}">
        <div class="dialog-head"><h2 id="stock-catalog-title">Cari / pilih barang</h2><button class="remove-line" id="close-stock-catalog" type="button">Tutup</button></div>
        <div class="stock-search" id="stock-catalog">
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
            <span id="stock-catalog-status" class="small-help" role="status">Pilih kategori atau ketik minimal 2 karakter.</span>
            <div id="stock-catalog-results" class="stock-search-results" aria-live="polite"></div>
            <button id="stock-catalog-more" class="remove-line" type="button" hidden>Muat 20 hasil berikutnya</button>
        </div>
    </dialog>
    @endif

    @if ($showStockPage && ! $readOnlyStockBatch)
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
    @endif

    @if ($showStockPage)
    <section class="panel">
        <h2>Daftar batch stok</h2>
        <form class="batch-filters" method="GET" action="{{ route('accounting.opening-stock') }}">
            <label for="batch-status-filter">Status batch
                <select id="batch-status-filter" name="batch_status">
                    <option value="">Semua status</option>
                    <option value="draft" @selected($batchStatusFilter === 'draft')>Draft</option>
                    <option value="posted" @selected($batchStatusFilter === 'posted')>Posted</option>
                </select>
            </label>
            <label for="batch-date-from">Dari tanggal
                <input id="batch-date-from" name="batch_date_from" type="date" value="{{ $batchDateFrom ?? '' }}">
            </label>
            <label for="batch-date-to">Sampai tanggal
                <input id="batch-date-to" name="batch_date_to" type="date" value="{{ $batchDateTo ?? '' }}">
            </label>
            <button class="batch-filter-submit" type="submit">Terapkan filter</button>
            @if ($batchStatusFilter !== '' || $batchDateFrom || $batchDateTo)
                <a class="batch-filter-reset" href="{{ route('accounting.opening-stock') }}">Reset filter</a>
            @endif
        </form>
        <p class="small-help">Rentang tanggal memakai tanggal dibuat untuk draft dan tanggal diproses untuk posted.</p>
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
                        <td><div class="batch-list-actions">
                            @if ($batch->status === 'draft')
                                <a class="batch-action-link" href="{{ route('accounting.opening-stock', ['batch' => $batch->id]) }}">Lanjutkan</a>
                                @if ($accountingEnabled)
                                    <form method="POST" action="{{ route('accounting.opening-stock-batches.process', $batch) }}" data-confirm="{{ $batch->process_confirm }}" onsubmit="return confirm(this.dataset.confirm)">
                                        @csrf
                                        <button class="batch-process" id="stock-batch-process-{{ $batch->id }}" type="submit">Proses</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('accounting.opening-stock-batches.destroy', $batch) }}" onsubmit="return confirm('Hapus draft batch ini?')">
                                    @csrf @method('DELETE')
                                    <button class="batch-danger" type="submit">Hapus</button>
                                </form>
                            @else
                                <a class="batch-action-link" href="{{ route('accounting.opening-stock', ['batch' => $batch->id]) }}">Lihat</a>
                                <form method="POST" action="{{ route('accounting.opening-stock-batches.unpost', $batch) }}" onsubmit="return confirm('Batalkan posting batch ini? Batch kembali menjadi draft agar qty, harga pokok, atau barang dapat diperbaiki. Hanya diizinkan bila belum ada transaksi yang memakai barang pada batch ini.')">
                                    @csrf
                                    <button class="batch-danger" type="submit">Batalkan posting</button>
                                </form>
                            @endif
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="7">Belum ada batch stok.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($stockBatches->hasPages())
            <nav aria-label="Halaman daftar batch" style="display:flex;justify-content:space-between;gap:12px;margin-top:12px">
                @if ($stockBatches->onFirstPage())<span class="small-help">Halaman sebelumnya</span>@else<a href="{{ $stockBatches->previousPageUrl() }}">← Sebelumnya</a>@endif
                <span class="small-help">Halaman {{ $stockBatches->currentPage() }} · maksimal 20 batch per halaman</span>
                @if ($stockBatches->hasMorePages())<a href="{{ $stockBatches->nextPageUrl() }}">Berikutnya →</a>@else<span class="small-help">Halaman berikutnya</span>@endif
            </nav>
        @endif
    </section>
    @endif
</main>
    @if ($showStockPage && ! $readOnlyStockBatch)
<script>
    const batchForm = document.getElementById('opening-stock-batch-form');
    const linesBody = document.getElementById('opening-stock-lines');
    const catalogDialog = document.getElementById('stock-catalog-dialog');
    const catalog = catalogDialog;
    const catalogQuery = document.getElementById('stock-catalog-query');
    const catalogCategory = document.getElementById('stock-catalog-category');
    const catalogResults = document.getElementById('stock-catalog-results');
    const catalogStatus = document.getElementById('stock-catalog-status');
    const catalogMore = document.getElementById('stock-catalog-more');
    const actionStatus = document.getElementById('stock-action-status');
    const skuDialog = document.getElementById('new-stock-sku-dialog');
    let searchTimer;
    let searchController;
    let nextCursor = null;
    let clientLineSequence = 0;
    let activeLine = null;
    let saveTimer;
    let saveRequested = false;
    let savePromise = null;
    let draftRevision = 0;

    function renumberLines() {
        const rows = [...linesBody.querySelectorAll('[data-draft-line]')];
        const empty = linesBody.querySelector('[data-empty-lines]');
        if (empty) empty.hidden = rows.length > 0;
    }

    function hasPart(id, except = null) {
        return [...linesBody.querySelectorAll('[data-draft-line]')]
            .some((row) => row !== except && row.dataset.partId === String(id));
    }

    function hasSku(sku, except = null) {
        const normalizedSku = String(sku).trim().toLocaleLowerCase();
        return [...linesBody.querySelectorAll('[data-draft-line]')]
            .some((row) => row !== except && row.dataset.sku === normalizedSku);
    }

    function appendEmptyLine() {
        const row = document.createElement('tr');
        const lineKey = `select-${++clientLineSequence}`;
        row.dataset.draftLine = '';
        row.dataset.lineKey = lineKey;
        row.dataset.partId = '';
        row.dataset.sku = '';
        row.dataset.unselectedLine = '';

        const details = document.createElement('td');
        const choose = document.createElement('button');
        choose.type = 'button';
        choose.className = 'remove-line';
        choose.dataset.choosePart = '';
        choose.textContent = 'Cari / pilih barang';
        details.append(choose);

        const stock = document.createElement('td');
        stock.className = 'right';
        stock.textContent = '—';

        const quantityCell = document.createElement('td');
        quantityCell.className = 'right';
        const quantity = document.createElement('input');
        quantity.id = `stock-quantity-${lineKey}`;
        quantity.dataset.lineField = 'quantity';
        quantity.setAttribute('aria-label', 'Stok lama');
        quantity.type = 'text';
        quantity.inputMode = 'numeric';
        quantity.autocomplete = 'off';
        quantityCell.append(quantity);

        const costCell = document.createElement('td');
        costCell.className = 'right';
        const cost = document.createElement('input');
        cost.id = `stock-cost-${lineKey}`;
        cost.dataset.lineField = 'unit_cost';
        cost.setAttribute('aria-label', 'Harga pokok per unit');
        cost.className = 'cost';
        cost.type = 'text';
        cost.inputMode = 'decimal';
        cost.autocomplete = 'off';
        costCell.append(cost);

        const status = document.createElement('td');
        status.textContent = 'Pilih barang';
        const actions = document.createElement('td');
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'remove-line';
        remove.dataset.removeLine = '';
        remove.textContent = 'Hapus';
        actions.append(remove);
        row.append(details, stock, quantityCell, costCell, status, actions);
        linesBody.append(row);
        renumberLines();
        return row;
    }

    function appendLine(item, isNewSku = false, replaceRow = null) {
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
            const label = document.createElement('span');
            label.textContent = `${item.sku} · ${item.name}`;
            const partId = document.createElement('input');
            partId.type = 'hidden';
            partId.dataset.lineField = 'part_id';
            partId.value = item.id;
            const change = document.createElement('button');
            change.type = 'button';
            change.className = 'remove-line';
            change.dataset.choosePart = '';
            change.textContent = 'Ganti';
            detailsCell.append(label, partId, change);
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
        quantity.value = isNewSku ? '' : (item.quantity ?? '0');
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
        cost.value = isNewSku ? '' : String(item.purchase_price ?? '').replace(/(\.\d*?[1-9])0+$|\.0+$/, '$1');
        costCell.append(costLabel, cost);
        if (!isNewSku && Number(item.purchase_price) > 0) {
            const hint = document.createElement('small');
            hint.className = 'small-help';
            hint.textContent = `Harga beli master: Rp ${new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(Number(item.purchase_price))}`;
            costCell.append(hint);
        }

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
        if (replaceRow) replaceRow.replaceWith(row);
        else linesBody.append(row);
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
            add.textContent = item.fifo_opening_confirmed ? 'Sudah diposting' : (hasPart(item.id, activeLine) ? 'Sudah di batch' : 'Pilih');
            add.disabled = item.fifo_opening_confirmed || hasPart(item.id, activeLine);
            add.addEventListener('click', () => {
                if (!activeLine || hasPart(item.id, activeLine)) return;
                appendLine(item, false, activeLine);
                activeLine = null;
                catalogDialog.close();
                linesBody.querySelector(`#stock-quantity-${item.id}`)?.focus();
                actionStatus.textContent = `${item.sku} dipilih. Harga beli master terisi dan bisa diubah; draft tersimpan otomatis.`;
                markDraftChanged();
            });
            result.append(label, add);
            catalogResults.append(result);
        });
    }

    async function searchCatalog(cursor = null, append = false) {
        const term = catalogQuery.value.trim();
        const category = catalogCategory.value;
        if (term.length < 2 && category === 'all') {
            searchController?.abort();
            catalogResults.replaceChildren();
            catalogMore.hidden = true;
            nextCursor = null;
            catalogStatus.textContent = 'Pilih kategori atau ketik minimal 2 karakter untuk mencari barang.';
            return;
        }

        searchController?.abort();
        const controller = new AbortController();
        searchController = controller;
        catalogStatus.textContent = 'Mencari barang...';
        const url = new URL(catalog.dataset.searchUrl, window.location.origin);
        url.searchParams.set('q', term);
        url.searchParams.set('category', category);
        if (cursor) url.searchParams.set('cursor', cursor);

        try {
            const response = await fetch(url, { headers: { Accept: 'application/json' }, signal: controller.signal });
            if (!response.ok) throw new Error('Pencarian barang gagal. Coba ulangi.');
            const data = await response.json();
            if (controller.signal.aborted || catalogQuery.value.trim() !== term || catalogCategory.value !== category) return;
            renderCatalogItems(data.data, append);
            nextCursor = data.next_cursor;
            catalogMore.hidden = !data.has_more;
            catalogStatus.textContent = data.data.length ? `${data.data.length} hasil ditampilkan${data.has_more ? '; muat hasil berikutnya untuk melanjutkan' : ''}. Baris draft tetap tersimpan di tabel.` : 'Barang tidak ditemukan di filter ini.';
        } catch (error) {
            if (error.name !== 'AbortError') catalogStatus.textContent = error.message;
        }
    }

    function queueCatalogSearch() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => searchCatalog(), 250);
    }

    function openCatalog(row) {
        activeLine = row;
        catalogDialog.showModal();
        searchCatalog();
        catalogQuery.focus();
    }

    function collectDraftLines() {
        const rows = [...linesBody.querySelectorAll('[data-draft-line]')]
            .filter((row) => !row.hasAttribute('data-unselected-line'));
        const lines = [];
        for (const row of rows) {
            const line = {};
            row.querySelectorAll('[data-line-field]').forEach((field) => {
                line[field.dataset.lineField] = field.value.trim();
            });
            if (!/^\d+$/.test(line.quantity ?? '')) {
                actionStatus.textContent = 'Isi stok lama dengan bilangan bulat sebelum draft disimpan.';
                return null;
            }
            if (line.part_id) {
                if (Number(line.quantity) > 0 && (!line.unit_cost || !Number.isFinite(Number(line.unit_cost)) || Number(line.unit_cost) <= 0)) {
                    actionStatus.textContent = 'Harga pokok harus lebih dari nol untuk stok yang jumlahnya positif.';
                    return null;
                }
                if (line.unit_cost !== '' && (!Number.isFinite(Number(line.unit_cost)) || Number(line.unit_cost) < 0)) {
                    actionStatus.textContent = 'Harga pokok harus berupa angka nol atau lebih.';
                    return null;
                }
            } else {
                if (!line.sku || !line.name || !line.unit) {
                    actionStatus.textContent = 'Lengkapi SKU, nama, dan satuan barang baru sebelum draft disimpan.';
                    return null;
                }
                if (Number(line.quantity) < 1 || !line.unit_cost || !Number.isFinite(Number(line.unit_cost)) || Number(line.unit_cost) <= 0) {
                    actionStatus.textContent = 'Barang baru perlu stok dan harga pokok lebih dari nol.';
                    return null;
                }
            }
            lines.push(line);
        }
        return lines;
    }

    async function persistDraftOnce() {
        const lines = collectDraftLines();
        const batchId = batchForm.querySelector('[name="batch_id"]')?.value;
        if (lines === null) return false;
        if (lines.length === 0 && !batchId) {
            actionStatus.textContent = 'Pilih dan isi minimal satu barang untuk mulai membuat draft.';
            return false;
        }

        const payload = new URLSearchParams(new FormData(batchForm));
        payload.set('lines_payload', JSON.stringify(lines));
        actionStatus.textContent = 'Menyimpan draft...';
        try {
            const response = await fetch(batchForm.action, {
                method: 'POST',
                headers: { Accept: 'application/json', 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8' },
                body: payload,
                credentials: 'same-origin',
            });
            const result = await response.json();
            if (!response.ok) {
                throw new Error(result.errors?.lines?.[0] || result.message || 'Draft gagal disimpan. Periksa kembali isian barang.');
            }
            let batchField = batchForm.querySelector('[name="batch_id"]');
            if (!batchField) {
                batchField = document.createElement('input');
                batchField.type = 'hidden';
                batchField.name = 'batch_id';
                batchForm.append(batchField);
            }
            batchField.value = result.batch_id;
            linesBody.querySelectorAll('[data-draft-line]').forEach((row) => {
                if (!row.hasAttribute('data-unselected-line')) row.cells[4].textContent = 'Draft tersimpan';
            });
            actionStatus.textContent = `Draft batch #${result.batch_id} tersimpan otomatis (${result.saved_lines} baris).`;
            return true;
        } catch (error) {
            actionStatus.textContent = error.message;
            return false;
        }
    }

    function requestDraftSave() {
        saveRequested = true;
        if (savePromise) return savePromise;
        savePromise = (async () => {
            let saved = true;
            while (saveRequested) {
                saveRequested = false;
                const revision = draftRevision;
                saved = await persistDraftOnce();
                if (!saved) break;
                if (revision !== draftRevision) saveRequested = true;
            }
            savePromise = null;
            if (saveRequested) return requestDraftSave();
            return saved;
        })();
        return savePromise;
    }

    function markDraftChanged(delay = 500) {
        draftRevision++;
        clearTimeout(saveTimer);
        actionStatus.textContent = 'Perubahan belum tersimpan...';
        saveTimer = setTimeout(() => requestDraftSave(), delay);
    }

    document.getElementById('stock-add-line').addEventListener('click', () => openCatalog(appendEmptyLine()));
    document.getElementById('close-stock-catalog').addEventListener('click', () => {
        catalogDialog.close();
        if (activeLine?.dataset.unselectedLine !== undefined) activeLine.remove();
        activeLine = null;
        renumberLines();
    });
    catalogDialog.addEventListener('close', () => {
        clearTimeout(searchTimer);
        searchController?.abort();
        if (activeLine?.dataset.unselectedLine !== undefined) activeLine.remove();
        activeLine = null;
        renumberLines();
    });
    catalogQuery.addEventListener('input', queueCatalogSearch);
    catalogCategory.addEventListener('change', () => searchCatalog());
    catalogQuery.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            clearTimeout(searchTimer);
            searchCatalog();
        }
    });
    catalogMore.addEventListener('click', () => {
        if (nextCursor) searchCatalog(nextCursor, true);
    });
    linesBody.addEventListener('click', (event) => {
        const choose = event.target.closest('[data-choose-part]');
        if (choose) {
            openCatalog(choose.closest('[data-draft-line]'));
            return;
        }
        if (event.target.closest('[data-remove-line]')) {
            event.target.closest('[data-draft-line]').remove();
            if (activeLine && !activeLine.isConnected) activeLine = null;
            renumberLines();
            markDraftChanged();
        }
    });
    linesBody.addEventListener('input', (event) => {
        if (event.target.matches('[data-line-field]')) markDraftChanged();
    });
    linesBody.addEventListener('focusin', (event) => {
        if (event.target.matches('[data-line-field="quantity"], [data-line-field="unit_cost"]')) event.target.select();
    });
    document.getElementById('stock-batch-notes').addEventListener('input', () => markDraftChanged());
    linesBody.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter') return;
        const field = event.target.closest('[data-line-field]');
        if (field?.dataset.lineField === 'quantity') {
            event.preventDefault();
            field.closest('[data-draft-line]')?.querySelector('[data-line-field="unit_cost"]')?.focus();
        } else if (field?.dataset.lineField === 'unit_cost') {
            event.preventDefault();
            clearTimeout(saveTimer);
            requestDraftSave().then((saved) => {
                if (!saved) return;
                openCatalog(appendEmptyLine());
            });
        }
    });
    batchForm.addEventListener('submit', (event) => {
        event.preventDefault();
        clearTimeout(saveTimer);
        requestDraftSave();
    });

    document.getElementById('stock-add-new-sku').addEventListener('click', () => skuDialog.showModal());
    document.getElementById('cancel-new-stock-sku').addEventListener('click', () => skuDialog.close());
    document.getElementById('confirm-new-stock-sku').addEventListener('click', () => {
        const sku = document.getElementById('new-stock-sku').value.trim();
        const name = document.getElementById('new-stock-name').value.trim();
        const unit = document.getElementById('new-stock-unit').value.trim();
        if (!sku || !name || !unit) {
            actionStatus.textContent = 'SKU, nama, dan satuan wajib diisi untuk barang baru.';
            return;
        }
        if (hasSku(sku)) {
            actionStatus.textContent = 'SKU tersebut sudah ada di tabel batch ini.';
            return;
        }
        appendLine({ sku, name, unit }, true);
        skuDialog.close();
        document.getElementById('new-stock-sku').value = '';
        document.getElementById('new-stock-name').value = '';
        document.getElementById('new-stock-unit').value = '';
        linesBody.querySelector(`[data-draft-line]:last-child [data-line-field="quantity"]`)?.focus();
        actionStatus.textContent = `${sku} ditambahkan. Lengkapi stok dan harga pokok; draft akan tersimpan otomatis.`;
        markDraftChanged();
    });

    renumberLines();
</script>
@endif
@include('partials.tutorial-modal')
</body></html>
