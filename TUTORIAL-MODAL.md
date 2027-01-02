# Tutorial Modal — Progress

Ide: setiap halaman punya tombol ikon tutorial biru dengan border biru (standout) di area aksi header (tidak mengganggu konten). Saat diklik, muncul modal berisi penjelasan singkat tapi jelas dan responsif di mobile.

Infrastruktur: `resources/views/partials/tutorial-modal.blade.php` (daftar konten & target per route name). Dipasang manual per halaman dengan `@include('partials.tutorial-modal')` sebelum `</body>`.

## Sudah dikerjakan
- [x] **Penjualan — Riwayat transaksi** (`sales.index`) → tombol di `.page-head > .actions`
- [x] **Penjualan — Transaksi baru / Kasir** (`sales.create`) → tombol di `.topbar-right`
- [x] **Pembelian — Data pembelian** (`purchases.index`) → tombol di `.page-head > .actions`
- [x] **Pembelian — Pembelian baru** (`purchases.create`) → tombol di `.topbar .user`
- [x] **Hutang — Data Hutang** (`debts.index`, `purchases/debt-summary.blade.php`) → tombol di `.page-head` (append)
- [x] **Hutang — Pembayaran Hutang** (`debts.receipts.index`, `purchases/payable-receipts.blade.php`) → tombol sebelum `.page-head > .btn`
- [x] **Hutang — Tambah Pembayaran** (`debts.create`) → tombol sebelum `.page-head > .btn`
- [x] **Hutang — Edit Pembayaran** (`debts.edit`) → tombol sebelum `.page-head > .btn`
- [x] **Piutang — Data Piutang** (`receivables.index`, `sales/receivable-summary.blade.php`) → tombol di `.page-head` (append)
- [x] **Piutang — Pembayaran Piutang** (`receivables.receipts.index`, `sales/receivables.blade.php`) → tombol sebelum `.page-head > .btn`
- [x] **Piutang — Tambah Pembayaran** (`receivables.create`) → tombol sebelum `.page-head > .btn`
- [x] **Piutang — Edit Pembayaran** (`receivables.edit`) → tombol sebelum `.page-head > .btn`
- [x] **Retur jual — Daftar** (`returns.sales.index`) → tombol di `.page-head` (append)
- [x] **Retur jual — Buat retur** (`returns.sales.create`) → tombol di `.page-head` (append)
- [x] **Retur beli — Daftar** (`returns.purchases.index`) → tombol di `.page-head` (append)
- [x] **Retur beli — Buat retur** (`returns.purchases.create`) → tombol di `.page-head` (append)
- [x] **Master — Persediaan** (`inventory.index`) → tombol di `.page-head > .actions`
- [x] **Master — Satuan** (`inventory.units`) → tombol di `.page-head` (append)
- [x] **Master — Kategori** (`categories.index`) → tombol di `.page-head` (append)
- [x] **Master — Pemasok** (`suppliers.index`) → tombol di `.page-head` (append)
- [x] **Master — Customer** (`customers.index`) → tombol sebelum `.page-head > .btn`
- [x] **Master — Jasa** (`services.index`) → tombol di `.page-head` (append)
- [x] **Stok opname** (`inventory.opname`) → tombol di `.page-head > .actions`
- [x] **Saldo awal barang** (`accounting.opening-stock`) → tombol di samping `<h1>` (`.accounting-content > h1`)
- [x] **Koreksi saldo awal barang** (`accounting.opening-corrections.index`) → tombol di samping `<h1>`

- [x] **Akuntansi — Master COA** (`accounting.index`) → tombol di samping `<h1>`
- [x] **Akuntansi — Biaya operasional** (`accounting.expenses`) → tombol di samping `<h1>`
- [x] **Akuntansi — Jurnal penyesuaian daftar** (`accounting.adjustments`) → tombol di samping `<h1>`
- [x] **Akuntansi — Jurnal penyesuaian tambah/edit** (`accounting.adjustments.create`, `accounting.adjustments.edit`) → tombol di samping `<h1>`
- [x] **Akuntansi — Laba rugi** (`accounting.profit-loss`) → tombol di samping `<h1>`
- [x] **Akuntansi — Neraca** (`accounting.balance-sheet`) → tombol di samping `<h1>`
- [x] **Akuntansi — Buku besar** (`accounting.ledger`) → tombol di samping `<h1>`
- [x] **Akuntansi — Neraca saldo** (`accounting.trial-balance`) → tombol di samping `<h1>`
- [x] **Akuntansi — Saldo awal kas** (`accounting.setup`) → tombol di samping `<h1>`
- [x] **Detail — Invoice penjualan** (`sales.show`) → tombol di `.actions`
- [x] **Detail — Invoice pembelian** (`purchases.show`) → tombol di `.actions`
- [x] **Detail — Koreksi pembelian** (`purchases.corrections.create`) → tombol di `.head`
- [x] **Detail — Kartu hutang supplier** (`debts.suppliers.show`) → tombol di `.page-head > .actions`
- [x] **Detail — Kartu piutang customer** (`receivables.customers.show`) → tombol di `.page-head > .actions`

## Berikutnya (belum)
- Tidak ada — semua halaman selesai.