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

## Berikutnya (belum)
### Transaksi lain
- [ ] Stok opname (`inventory.opname`)
- [ ] Saldo awal barang (`accounting.opening-stock`)
- [ ] Koreksi saldo awal barang (`accounting.opening-corrections.index`)

### Akuntansi
- [ ] Master COA (`accounting.index`)
- [ ] Biaya operasional (`accounting.expenses`)
- [ ] Jurnal penyesuaian — daftar (`accounting.adjustments`)
- [ ] Jurnal penyesuaian — tambah/edit (`accounting.adjustments.create`, `accounting.adjustments.edit`)
- [ ] Laba rugi (`accounting.profit-loss`)
- [ ] Neraca (`accounting.balance-sheet`)
- [ ] Buku besar (`accounting.ledger`)
- [ ] Neraca saldo (`accounting.trial-balance`)
- [ ] Saldo awal kas (`accounting.setup`)

### Halaman detail
- [ ] Invoice penjualan (`sales.show`)
- [ ] Invoice pembelian (`purchases.show`)
- [ ] Koreksi pembelian (`purchases.corrections.create`)
- [ ] Kartu hutang supplier (`debts.suppliers.show`)
- [ ] Kartu piutang customer (`receivables.customers.show`)
