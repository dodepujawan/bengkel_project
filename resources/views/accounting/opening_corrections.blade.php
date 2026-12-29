<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Koreksi Saldo Awal | FinLedger Workshop</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f5f7f3;color:#172522;font:15px Arial,sans-serif}.wrap{max-width:960px;margin:24px 0 0 220px;padding:20px}.panel{background:#fff;border:1px solid #e4e9e5;border-radius:8px;padding:20px;margin-bottom:15px}.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.field{display:grid;gap:6px}.field label{font-size:13px;font-weight:700}.field input,.field select,.field textarea{height:40px;padding:8px;border:1px solid #dfe6e0;border-radius:5px;font:inherit}.field textarea{height:auto}.table{width:100%;border-collapse:collapse}.table td,.table th{text-align:left;padding:9px;border-bottom:1px solid #edf0ed;font-size:13px}.table th{font-size:11px;color:#75817c}.btn{height:42px;border:0;border-radius:6px;padding:0 16px;background:#176d52;color:white;font-weight:700;cursor:pointer}.error{padding:10px;background:#fff0e5;color:#8f4e29;margin-bottom:12px;border-radius:5px}.help{color:#75817c;font-size:13px;line-height:1.55}.right{text-align:right}.small-help{font-size:12px;color:#75817c}.validation-error{display:block;color:#9b2c20;font-size:12px;margin-top:4px}a{color:#176d52}@media(max-width:780px){.wrap{margin:0;padding:12px}.grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
    @include('partials.accounting-sidebar')
    <main class="wrap">
    <h1>Koreksi Saldo Awal</h1>
    <p class="help">Halaman ini untuk memperbaiki batch stok awal yang <strong>sudah diproses dan sudah dipakai transaksi</strong>. Sesuai standar akuntansi, koreksi <strong>tidak pernah mengubah atau menghapus</strong> batch, jurnal, alokasi, maupun layer FIFO lama — selalu membuat <strong>baris baru</strong> (mutasi stok, layer FIFO baru, dan jurnal penyesuaian baru). Untuk batch yang belum dipakai transaksi, gunakan tombol <strong>Batalkan posting</strong> di <a href="{{ route('accounting.setup') }}">Saldo Awal</a>.</p>
    @if (session('success'))<div class="error" style="background:#edf8f1;color:#176d52">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="error" role="alert">{{ $errors->first() }}</div>@endif

    @if (! $startDate)
        <div class="error">Pembukuan belum aktif. Atur saldo awal terlebih dahulu di <a href="{{ route('accounting.setup') }}">Saldo Awal</a>.</div>
    @else
    <section class="panel">
        <h2>Buat koreksi baru</h2>
        <form method="POST" action="{{ route('accounting.opening-corrections.store') }}">
            @csrf
            <div class="grid">
                <div class="field">
                    <label for="koreksi-batch">Batch posted asal</label>
                    <select id="koreksi-batch" name="batch_id" required>
                        <option value="">Pilih batch</option>
                        @foreach ($postedBatches as $batch)
                            <option value="{{ $batch->id }}" @selected(old('batch_id') == $batch->id)>{{ $batch->transaction_number }} · {{ $batch->posted_at?->format('d/m/Y H:i') }}</option>
                        @endforeach
                    </select>
                    @error('batch_id')<small class="validation-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="koreksi-part">Barang pada batch</label>
                    <select id="koreksi-part" name="part_id" required>
                        <option value="">Pilih barang</option>
                        @foreach ($postedParts as $part)
                            <option value="{{ $part->id }}" @selected(old('part_id') == $part->id)>{{ $part->sku }} · {{ $part->name }} (stok {{ $part->stock }})</option>
                        @endforeach
                    </select>
                    @error('part_id')<small class="validation-error">{{ $message }}</small>@enderror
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
                    <input id="koreksi-quantity" name="quantity" type="number" min="1" step="1" value="{{ old('quantity') }}">
                    @error('quantity')<small class="validation-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="koreksi-unit-cost">Harga pokok per unit baru (untuk koreksi harga pokok)</label>
                    <input id="koreksi-unit-cost" name="unit_cost" type="number" min="0.01" step="0.01" value="{{ old('unit_cost') }}">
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
</body></html>
