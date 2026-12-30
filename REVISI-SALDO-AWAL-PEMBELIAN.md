# REVISI SALDO AWAL × PEMBELIAN (FIFO) — v5 (KEPUTUSAN FINAL)

Status: **SIAP DIEKSEKUSI**
Terakhir diperbarui: 2026-12-30
Eksekutor target: **GitHub Copilot Free** (kerjakan milestone berurutan, satu milestone = satu commit)

> Cara pakai file ini:
> - Semua keputusan lama (v1–v4: pending, bukti order, uang muka, `opening_status` 3-state, `received_at`) **DIBUANG**. File ini menggantikan semuanya.
> - Kerjakan **Milestone 1 → 6 berurutan**. Jangan melompat.
> - Jika ada bagian kode yang tidak cocok dengan nomor baris di dokumen ini, cari dengan kata kunci yang diberikan. Nomor baris hanya perkiraan.

---

## 0. Konteks singkat untuk eksekutor

Aplikasi: Laravel (bengkel), database SQLite di `database/database.sqlite`.
Persediaan memakai FIFO dengan tabel:

- `spare_parts` — master barang, kolom `stock`, kolom `fifo_opening_confirmed` (boolean).
- `inventory_cost_layers` — layer FIFO: `spare_part_id`, `source_type`, `quantity_received`, `quantity_remaining`, `value_remaining`, `effective_at`.
- `stock_movements` — riwayat masuk/keluar (`stock_before`, `stock_after`).
- `sales`, `sale_items` (`cost_total`), `sale_item_fifo_allocations`.
- `purchases`, `purchase_items`.
- `opening_stock_batches` — batch saldo awal (draft → posted), baris di kolom `lines` (JSON).

Layanan utama: `app/Services/FifoInventoryService.php` (`receive`, `consume`, `availableQuantity`).

Situasi client: ±6.000 SKU diimpor dengan stok 0 (belum dihitung). Pembelian supplier harus bisa dicatat tanpa menunggu saldo awal. Fitur sales `PENDING` tidak dipakai lagi.

---

## 1. Keputusan final (bisnis) — JANGAN diubah lagi

- **R1** Pembelian boleh diposting **sebelum** saldo awal barang. Layer pembelian = layer FIFO sah dan langsung dipakai sales.
- **R2** Saat mem-posting pembelian untuk SKU yang **belum pernah** diposting saldo awalnya, tampilkan peringatan **sekali per SKU** (daftar nama barang), isi: "belum diinput saldo awal; pembelian ini dianggap sebagai stok FIFO pertama". Peringatan **tidak menghalangi** posting. Pembelian berikutnya untuk SKU sama **tidak** menampilkan peringatan lagi.
- **R3** Saldo awal boleh diposting **belakangan** untuk SKU yang sudah pernah dibeli. Saldo awal menambah stok + layer sendiri (efektif = tanggal mulai pembukuan), tidak menggandakan layer pembelian, dan **tidak mengubah HPP** sales yang sudah `POSTED`.
- **R4** Sales **tanpa mode pending**. Jika stok dan layer FIFO cukup → nota langsung selesai dengan `stock_status = POSTED` (stok keluar + HPP + jurnal dalam satu transaksi). Jika tidak cukup → transaksi **tetap draft**, tidak ada pembayaran/jurnal, tampilkan pesan "Stok tidak mencukupi untuk {barang}. Tambah stok dulu melalui Pembelian atau Saldo Awal."
- **R5** Sales `PENDING` lama **diabaikan** (aplikasi belum produksi). Tidak ada migrasi data pending. Fitur pending (halaman, route, service) dihapus.
- **R6** Halaman `/accounting/setup`: SKU yang saldo awalnya **sudah diposting** ditandai "Sudah diposting" dan tombol Tambah **dinonaktifkan** (cegah input dua kali). Pembelian saja **tidak** membuat SKU dianggap sudah diposting saldo awal.
- **R7** Urutan FIFO: layer dengan `effective_at` paling lama dikonsumsi dulu. Layer saldo awal ber-`effective_at` = tanggal mulai pembukuan (jadi otomatis paling lama). Tidak perlu fitur tanggal terima pembelian.

---

## 2. Aturan teknis wajib

1. Cek kecukupan sales (per SKU, dijumlahkan dari semua baris nota):
   - `spare_parts.stock >= qty` **dan**
   - `SUM(inventory_cost_layers.quantity_remaining) >= qty` (boleh lewat `FifoInventoryService::availableQuantity($partId, now())`).
   Jangan memakai `spare_parts.stock` saja — stok lama yang belum berlayer tidak boleh terjual tanpa HPP.
2. HPP = hasil `FifoInventoryService::consume(...)` (terlama dulu). Isi `sale_items.cost_total`, buat `sale_item_fifo_allocations`, `stock_movements` type `keluar`, kurangi `spare_parts.stock`, lalu jurnal HPP via `AccountingService::recordSaleCost`.
3. Seluruh proses `finish` tetap di dalam `DB::transaction`. Validasi gagal → lempar `ValidationException` SEBELUM ada penulisan pembayaran/jurnal, supaya semuanya rollback.
4. Posting pembelian: `stock_before + qty` (jangan menimpa), buat layer `source_type = purchase` dan jurnal seperti sekarang. Pembelian **tidak boleh** mengubah `fifo_opening_confirmed`.
5. Posting batch saldo awal: baris `qty > 0` → tambah `opening_qty` ke `spare_parts.stock` (`stock_before + qty`), buat movement `masuk` dengan referensi nomor batch, buat layer `source_type = staged_opening_batch` dengan `effective_at` = tanggal mulai pembukuan, jurnal hanya jika total nilai > 0. Baris `qty == 0` → **jangan di-skip**: cukup set `fifo_opening_confirmed = true`, tanpa layer, tanpa movement, tanpa jurnal. Semua baris yang diproses diset `fifo_opening_confirmed = true`.
6. Hapus validasi "jumlah fisik tidak boleh kurang dari stok sistem" di proses batch saldo awal. Arti kolom diganti: **"Stok lama (sebelum tanggal mulai pembukuan)"** — bukan jumlah fisik toko saat ini.
7. Invariant yang diuji: setelah semua transaksi berlayer, `SUM(quantity_remaining)` semua layer == `spare_parts.stock`.

---

## 3. Milestone

### Milestone 1 — Persiapan (wajib pertama)
- [x] Jalankan `php artisan test`, catat hasilnya sebagai baseline. (144 tes / 1.686 assertion, 14,11 detik)
- [x] Backup: `cp database/database.sqlite database/database.sqlite.backup-$(date +%d%m%Y)`. (`database/database.sqlite.backup-30122026`)
- [x] Buat branch: `git checkout -b fix/purchase-opening-fifo`.
- Acceptance: baseline tercatat, branch aktif.
- Commit: `chore: baseline sebelum revisi fifo`

### Milestone 2 — Peringatan pembelian sekali per SKU
File: migration baru, `app/Http/Controllers/PurchaseController.php`, `app/Models/SparePart.php`
- [x] Migration: tambah kolom `opening_notice_sent_at` (timestamp, nullable) ke `spare_parts`. Jalankan `php artisan migrate`. (`2026_12_30_000000_add_opening_notice_sent_at_to_spare_parts`, sudah dijalankan di MySQL `sari_murni2`)
- [x] Tambah `$casts` untuk `opening_notice_sent_at` di model `SparePart`.
- [x] Di `PurchaseController::post()`, SETELAH transaksi berhasil (di luar `DB::transaction`, sebelum redirect):
      1. Ambil ID unik `spare_part_id` dari item pembelian.
      2. Query `SparePart` whereIn id tsb, `where('fifo_opening_confirmed', false)`, `whereNull('opening_notice_sent_at')`.
      3. Jika ada: simpan nama-namanya, update `opening_notice_sent_at = now()` untuk id tsb.
      4. Tambahkan flash kedua pada redirect: `->with('warning', 'Perhatian: '.implode(', ', $nama). ' belum diinput saldo awal. Pembelian ini dianggap sebagai stok FIFO pertama.')` (hanya jika ada yang perlu diingatkan). (+ tampilkan `session('warning')` di `purchases/show.blade.php`)
- Acceptance (`php artisan test --filter=PurchaseNoticeTest`): ✅ 2 tes / 19 assertion lulus
  - T2a: posting pembelian SKU tanpa saldo awal → redirect berisi `warning`, kolom terisi.
  - T2b: posting pembelian kedua SKU sama → **tanpa** `warning`.
  - T2c: SKU dengan `fifo_opening_confirmed = true` → tidak pernah ada `warning`.
- Commit: `feat: peringatan sekali per sku saat pembelian tanpa saldo awal`

### Milestone 3 — Sales: validasi ketat, langsung POSTED, tanpa pending
File: `app/Http/Controllers/SalesController.php` (metode `finish`, sekitar baris 1018–1095)
- [x] Di dalam `DB::transaction` pada `finish()`, setelah validasi pembayaran yang ada dan SEBELUM `$sale->update([...])`:
      1. Kumpulkan baris part (`$sale->items->where('item_type', 'part')`), jumlahkan qty per `spare_part_id`.
      2. `SparePart::whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get()`. Jika jumlah part kurang dari id yang diminta → lempar `ValidationException`.
      3. Untuk tiap SKU: jika `$part->stock < $qty` → lempar `ValidationException` dengan pesan `"Stok tidak mencukupi untuk {$part->name}. Tambah stok dulu melalui Pembelian atau Saldo Awal."`.
      4. Jika `$fifo->availableQuantity($part->id, now()) < $qty` → lempar `ValidationException` `"Layer FIFO tidak mencukupi untuk {$part->name}. Periksa saldo awal atau pembelian barang ini."`.
- [x] Ganti `'stock_status' => 'PENDING'` menjadi `'stock_status' => 'POSTED'` pada `$sale->update(...)`.
- [x] Setelah `recordSale(...)`: untuk tiap baris part panggil `$fifo->consume($partId, $qty, $saleItemId, now())`, isi `cost_total`, kumpulkan total biaya; kurangi stok (`stock_before - qty`), buat movement `keluar` dengan reference `$sale->number` dan notes `"Penjualan ".$sale->number`; lalu panggil `AccountingService::recordSaleCost($sale, $userId, $totalCostCents)`.
      (Salin logika konsumsi dari `app/Services/PendingSaleReconciliationService.php` baris 59–92, lalu service itu dihapus di Milestone 4.)
- [x] Hapus pemanggilan `app(PendingSaleReconciliationService::class)->reconcile($sale, ...)` di `finish()`.
- [x] Sederhanakan pesan sukses di akhir `finish()` menjadi satu: `"Transaksi selesai, stok dan HPP FIFO tercatat, dan nota siap dicetak."`
- Acceptance (`php artisan test --filter=SalesTest`): ✅ 18 tes / 342 assertion lulus (3 test lama yang mengasumsikan pending ditulis ulang di sini; suite penuh 146 tes / 1.692 assertion lulus)
  - [x] T3a: sales dengan stok + layer cukup (dari pembelian) → selesai, `stock_status = POSTED`, stok berkurang, `cost_total` terisi, ada movement `keluar` dan jurnal HPP.
  - [x] T3b: sales dengan stok 0 → gagal validasi, nota **tetap draft**, tidak ada `sale_payments`, tidak ada jurnal.
  - [x] T3c: sales dengan stok cukup tetapi layer kurang → gagal validasi, pesan layer FIFO.
  - [x] T3d: dua SKU dalam satu nota, salah satu kurang → seluruh transaksi gagal (rollback), tidak ada posting parsial.
- Commit: `feat: sales posting langsung tanpa pending`

### Milestone 4 — Hapus fitur pending
File: `routes/web.php`, `app/Http/Controllers/SalesController.php`, `app/Http/Controllers/PurchaseController.php`, view terkait, `app/Services/PendingSaleReconciliationService.php`
- [x] `routes/web.php`: hapus route `sales/pending-stock` dan route rekonsiliasi (`reconcileStock`).
- [x] `SalesController.php`: hapus metode `pendingStock()` dan `reconcileStock()` (termasuk `pendingStockCount`).
- [x] `PurchaseController::post()`: hapus loop `reconcilePendingForPart` (sekitar baris 211–213) beserta `use App\Services\PendingSaleReconciliationService;`. (Juga pemanggilan sama di `AccountingController` & `InventoryController` agar service bisa dihapus)
- [x] Hapus file `app/Services/PendingSaleReconciliationService.php` (dan view `sales/pending_stock.blade.php`).
- [x] `resources/views/sales/show.blade.php`: hapus tombol "Stok menunggu rekonsiliasi", banner `"Invoice sah; stok dan HPP FIFO belum diposting..."`, dan teks "Stok/HPP menunggu rekonsiliasi". Cari kata `pending` / `rekonsiliasi`. (+ tombol "Pending stok" di `sales/index.blade.php`, teks di `sales/create.blade.php`)
- [x] Cek sidebar/menu: tidak ada lagi tautan pending stok.
- [x] Verifikasi dengan `grep -rn "pending-stock\|PendingSaleReconciliation\|reconcilePendingForPart" app resources routes tests` → hasil kosong (kecuali sejarah di dokumen .md).
- [x] Data lama: tidak perlu migrasi. Jika DB dev masih punya sales `finished` + `stock_status = PENDING`, biarkan; fiturnya saja yang hilang.
- Acceptance: ✅ `php artisan test` hijau (146 tes / 1.692 assertion), semua route pending 404/hilang.
- Commit: `refactor: hapus fitur sales pending`

### Milestone 5 — Halaman setup & batch saldo awal aman setelah pembelian
File: `app/Http/Controllers/AccountingController.php`, `resources/views/accounting/setup.blade.php`, `app/Services/OpeningBalanceService.php`
- [x] `searchOpeningStockParts()` (sekitar baris 331–338): sertakan `fifo_opening_confirmed` dalam hasil JSON.
- [x] `setup.blade.php` (hasil pencarian):
      - Jika `fifo_opening_confirmed = true` → badge `"Sudah diposting"`, tombol "Tambah" dinonaktifkan (`disabled`), baris tidak bisa ditambahkan lagi.
      - Ganti label kolom `"Jumlah Fisik"` menjadi `"Stok lama (sebelum {tanggal mulai pembukuan})"` + teks bantuan: `"Isi hanya stok lama yang belum tercatat. Barang yang datang lewat Pembelian JANGAN diisi di sini."`
- [x] Proses batch (`processOpeningStockBatch`, sekitar baris 1142–1290):
      1. Hapus perhitungan `availableQuantity($part->id, $setting->start_date)` sebagai dasar qty, dan hapus validasi yang menolak karena "kurang dari stok sistem". (Juga hapus snapshot guard; nomor batch dibuat sebelum loop untuk reference movement; `OpeningStockCorrectionService` disesuaikan mengenali reference `OSB*`)
      2. Baris `qty == 0`: set `fifo_opening_confirmed = true` saja (tanpa layer/movement/jurnal), lalu lanjut ke baris berikutnya.
      3. Baris `qty > 0`: tambah stok (`stock_before + qty`), buat movement `masuk` (reference = nomor batch), buat layer `staged_opening_batch` dengan qty = nilai baris dan `effective_at` = tanggal mulai pembukuan (pertahankan perilaku existing untuk `effective_at`), nilai = qty × harga pokok baris.
      4. Set `fifo_opening_confirmed = true` untuk semua baris yang diproses.
      5. Jurnal persediaan tetap hanya jika total nilai batch > 0.
- [x] `OpeningBalanceService::record()` (baris 43–45): izinkan `additional_quantity = 0` tanpa pesan error — cukup set `fifo_opening_confirmed = true` (tanpa layer/jurnal). Service ini masih dipakai alur stok opname; jangan ubah perilaku lainnya.
- Acceptance (`php artisan test --filter=OpeningStock`): ✅ 26 tes / 352 assertion lulus (termasuk `OpeningAfterPurchaseTest` T5a–T5c); suite penuh 149 tes / 1.723 assertion lulus
  - [x] T5a: posting pembelian 10 unit, lalu batch saldo awal 5 unit @20.000 untuk SKU sama → sukses, **tidak ada** pesan "kurang dari stok". Stok akhir 15; layer: purchase 10 + opening 5; `SUM(quantity_remaining) == 15`; jurnal opening dan purchase masing-masing sekali.
  - [x] T5b: baris qty 0 → `fifo_opening_confirmed = true`, tanpa layer baru, tanpa jurnal.
  - [x] T5c: SKU dengan badge "Sudah diposting" tidak bisa ditambahkan lagi dari halaman setup.
- Commit: `feat: saldo awal aman setelah pembelian + badge sudah diposting`

### Milestone 6 — Rapikan test & QA akhir
- [x] Tulis ulang test lama yang masih mengasumsikan pending (`tests/Feature/SalesTest.php`, `tests/Feature/OpeningStockBatchDraftTest.php`):
      - Kasus "finish dengan stok kurang" kini mengharapkan gagal validasi + nota tetap draft.
      - Assertion qty-0 mengikuti aturan Milestone 5.
- [x] Tambah test baru sesuai daftar di bagian 4 (`OpeningAfterPurchaseTest`, `FifoNoPendingRegressionTest`).
- [x] Jalankan `php artisan test` sampai hijau semua (153 tes / 1.775 assertion, ~17 dtk).
- [x] `grep -rn "PENDING" app resources routes | grep -v vendor` — pastikan tidak ada alur yang masih mengandalkan `stock_status = PENDING` (kolom dan nilai lama di DB tidak perlu dihapus). (Bersih; sisa `pendingSalesCount` & `$hasPendingSale` juga dibersihkan)
- [x] QA manual mengikuti checklist di bagian 6 (diverifikasi lewat feature test E2E; project tidak punya harness browser).
- Commit: `test: sesuaikan test fifo tanpa pending`

---

## 4. Skenario test baru

- [x] T1  Pembelian diposting sebelum saldo awal → sales setelahnya langsung `POSTED`, HPP = harga beli pembelian.
- [x] T2a–T2c Peringatan pembelian sekali per SKU (lihat Milestone 2).
- [x] T3a–T3d Sales cukup/kekurangan stok/layer, rollback penuh saat gagal (lihat Milestone 3).
- [x] T5a Saldo awal 5 unit diposting SETELAH pembelian 10 unit → stok 15, layer purchase 10 + opening 5, tanpa duplikasi, FIFO mengambil layer paling lama dulu.
- [x] T5b Qty 0 = konfirmasi tanpa layer/jurnal.
- [x] T5c Badge "Sudah diposting" + tombol Tambah nonaktif.
- [x] T6  Sales yang sudah `POSTED` tidak berubah HPP meski saldo awal diposting belakangan; layer opening dipakai sales BERIKUTNYA.
- [x] T7  Retur jual tetap hanya untuk sales `POSTED`; retur beli tetap memotong layer pembelian (regresi).
- [x] T8  Tidak ada jalur `POSTED` tanpa layer valid (tidak ada tombol paksa).
- [x] T9  Dua transaksi bersamaan pada stok terakhir: hanya satu yang lolos validasi (lock `spare_parts`).

---

## 5. Yang TIDAK dilakukan

- [ ] Tidak menambah halaman baru; tidak menambah status sales baru; tidak memakai `received_at`.
- [ ] Tidak mengubah `fifo_opening_confirmed` manual lewat database.
- [ ] Tidak ada tombol "paksa POSTED".
- [ ] Pembelian **tidak** mengubah `fifo_opening_confirmed` (pembelian bukan saldo awal).
- [ ] Tidak menghapus kolom `sales.stock_status` (biarkan terisi `POSTED`).
- [ ] Tidak menyentuh alur retur, opname, dan jurnal yang tidak disebut di dokumen ini.

---

## 6. Definisi Selesai (DoD)

- [x] `php artisan test` hijau semua (153 tes / 1.775 assertion, termasuk test lama yang disesuaikan).
- [x] QA manual (terverifikasi lewat feature test E2E; project tidak punya harness browser):
      1. Impor master stok 0 → posting pembelian 10 → sales 1 → nota langsung `POSTED`, tanpa menyentuh `/accounting/setup`. (T1)
      2. Saat pembelian pertama SKU tersebut muncul peringatan sekali; pembelian berikutnya tidak lagi. (T2a–T2c)
      3. Posting saldo awal 5 unit untuk SKU sama → stok 15, tanpa duplikat layer/jurnal; sales berikutnya memakai layer opening lebih dulu. (T5a, T6)
      4. Sales dengan stok kurang → tetap draft + pesan "Stok tidak mencukupi..."; setelah stok ditambah, sales bisa selesai. (T3b, T9)
      5. Halaman setup: SKU yang sudah diposting bertanda "Sudah diposting" dan tidak bisa ditambah lagi. (T5c)
- [x] Tidak ada lagi halaman/route/service pending di kode.
- [x] Catatan client diperbarui di `README.md`: "Saldo awal hanya untuk stok lama sebelum tanggal mulai; kiriman supplier selalu lewat Pembelian; stok kurang = sales tidak bisa diselesaikan."
