# Rencana PR1-PR3: Saldo Awal dan Harga Sales

Status: **SELESAI** — seluruh PR (PR1, PR2, PR3, PR4) sudah diimplementasikan, diuji, dan migration/seeder sudah diterapkan di MySQL `sari_murni2`. Lihat `## Status PR Saat Ini` dan catatan handoff tiap PR untuk progres aktual; daftar milestone di bawah tetap menjadi arsip acceptance checklist.

# CATATAN, DATABASE YANG DIPAKAI ADALAH MYSQL bukan sqlite !.

## Catatan Handoff Implementasi (2026-12-25)

Bagian milestone di bawah tetap menjadi rancangan dan checklist keseluruhan; jangan menganggap PR1-PR3 lengkap hanya karena beberapa fitur sudah ada di working tree. Sebelum mengubah kode, periksa implementasi saat ini dan tes terkait agar tidak membuat ulang atau menimpa pekerjaan yang sudah ada.

- Draft saldo non-persediaan dan batch stok awal sudah memiliki implementasi di `AccountingController`, `OpeningBalanceDraft`, `OpeningStockBatch`, `resources/views/accounting/setup.blade.php`, dan route accounting.
- Alur UI Milestone 3 sekarang: simpan draft menampilkan ringkasan tersimpan dan tombol `Mulai Pembukuan`; setelah berhasil, redirect kembali ke setup. Saat accounting aktif, setup menyembunyikan form saldo umum dan menampilkan tombol `Proses` untuk batch draft.
- Route/controller proses Milestone 4 dan tes posting batch agregat sudah ada. Jangan mengarahkan pengguna ke halaman lain setelah `Mulai Pembukuan` bila tujuan berikutnya memproses batch stok.
- Milestone 5: selector form stabil, error tampil dekat editor, nilai batch terlihat, dan batch posted dibuka sebagai halaman hanya-baca dengan aksi `Lihat` serta tautan kembali ke daftar saldo awal.
- Form batch stok saat ini hanya menampilkan baris draft terpilih. Kandidat barang master dicari lewat endpoint server-side, 20 hasil per halaman, dengan filter kategori dan pilihan `Belum dikategorikan` (`category_id = null`). Memuat hasil pencarian tidak me-reload atau mengganti baris draft.
- Form mengirim baris terpilih sebagai satu field JSON `lines_payload`; controller mendekode dan tetap memvalidasi setiap baris. Jangan mengembalikan form ke ribuan input katalog, menghapus `lines_payload`, atau hanya menaikkan konfigurasi PHP.
- SKU yang belum ada di master dapat ditambahkan ke draft dengan SKU, nama, dan satuan. Draft SKU baru harus dipulihkan lagi saat `Lanjutkan`, tidak boleh otomatis dibuat menjadi barang master sebelum proses posting.
- Akar pesan validasi lama sudah diketahui: katalog lokal memiliki 3.356 barang sementara PHP membatasi `max_input_vars` ke 1.000; form lama memotong `part_id` dan membuat barang master terbaca sebagai barang baru. Jangan menghapus validasi SKU/nama/satuan untuk menyamarkan masalah itu.
- Tes penuh terakhir: `php artisan test` lulus, 83 tes / 1.146 assertion. Satu run sebelumnya sempat gagal pada HPP FIFO lama (`0.00` vs `35000.00`); tes tersebut lulus sendiri dan run penuh berikutnya lulus. Jika terulang, audit flakiness/test isolation.
- Yang masih perlu dilakukan: QA browser penuh pada data uji aman. Jangan memproses batch produksi hanya untuk mengetes UI.
- QA Milestone 6 (2026-12-25) sudah dijalankan sebagai tes feature E2E `tests/Feature/OpeningStockFullQaTest.php` pada database MySQL terpisah `sari_murni2_test` (produksi `sari_murni2` tidak disentuh). Alur yang terverifikasi: simpan draft saldo umum, reload, simpan/edit dua batch, tolak duplikat antar draft, Mulai Pembukuan sekali saja, proses dua batch dengan nomor dan jurnal berbeda, layer FIFO per barang memakai tanggal mulai, arsip posted hanya-baca dan idempotent, rekonsiliasi penjualan pending, lalu penjualan dan pembelian baru tetap normal.
- Artefak isolasi tes MySQL (bukan bug aplikasi): `CustomerController::generatedCode()` menurunkan kode dari ID auto-increment. Di MySQL, `RefreshDatabase` berbasis transaksi tidak me-reset `AUTO_INCREMENT` antar tes dalam satu run, sehingga `SalesTest::test_customer_master_can_be_managed_and_selected_for_a_sale` gagal karena harapan `CUS-000001` sedangkan ID sudah naik. Di SQLite in-memory (suite default) tes yang sama lulus. Jika suite ingin lulus di MySQL, reset auto-increment (mis. truncate) atau ubasasi harapan kode pada ID aktual.

Pekerjaan berikutnya harus mengikuti milestone/checklist yang masih relevan dan memverifikasi kode aktual. Catatan ini hanya status handoff; bukan klaim bahwa semua proses posting saldo awal sudah selesai atau siap produksi.

## Catatan Handoff PR2.0 — Audit dan Baseline Harga (2026-12-26)

- [x] Baselines: `php artisan test tests/Feature/SalesTest.php` **18 tes / 355 assertion lulus** sebelum perubahan. Halaman `/pricing` dan `/customers` render 200 via HTTP (label `(default)` dan field `Daftar harga` tampil).
- [x] Data master MySQL `sari_murni2`: 3.356 sparepart; `hj4>0` 3.356-210 = 3.146; `service_price>0` 3.144. **25 barang memiliki `hj4 != hj1 + service_price`** — semuanya `hj1=0` dengan `hj4` angka mandiri (Rp59.000–Rp220.000), bukan hasil penjumlahan. **15 barang `hj4=0` dengan `hj1>0` dan `service_price=0`** → fallback `hj1 + service_price` = `hj1` valid. Jangan mengubah data master otomatis; 25 anomali ini dicatat untuk PR3.0: `hj4` tetap jadi dasar harga jual, `hj1=0` hanya memicu notifikasi indikator (lihat keputusan final di handoff PR3.0).
- [x] Label `Setting::hjPriceNames()` masih bawaan `HJ1..HJ5` (tidak ada setting kustom). POS hard-code `HJ1 · Eceran`, `HJ2 · Grosir`, `HJ3 · Bengkel / Langganan`, `HJ4 · Partai`, `HJ5 · Khusus` — **label HJ4 salah** menurut peta bisnis (`hj4 = hj1 + service_price` = barang + pasang). PR2.1 harus memperbaiki sumber label (isi setting `hj1_name`..`hj4_name` dari peta bisnis, bukan hard-code beda di view) dan menyembunyikan HJ5 tanpa menghapus kolom/data.
- [x] `price_lists` hanya berisi satu daftar default `umum` / `Harga Umum` (`is_default=1`, `is_active=1`, **0 item**). **0 customer** terdaftar dan **0 customer** memakai `price_list_id`. Tidak ada data daftar default yang mengganggu → aman mengubah resolver lama di PR2.1. Tidak perlu migration tabel harga.
- [x] Schema saat ini **belum** memiliki `sales.price_source` maupun `sale_items.is_manual_price`. `SalesController` masih memakai `price_level` 1–5; `catalogPrice()` meng-override daftar customer tanpa memedulikan HJ; `searchCatalog()` menerima `customer_id` tetapi UI tidak mengirimkannya; `validatedDraft()` belum menerima harga manual per baris.

**Keputusan PR2.0 (disepakati sebelum implementasi):**

1. `price_source` = string tervalidasi `customer` | `hj1` | `hj2` | `hj3` | `hj4` (bukan SQL enum). Default: `customer` bila customer punya daftar aktif non-default; selain itu `hj1`. Pilihan HJ eksplisit mengalahkan daftar customer.
2. Fallback: HJ1–HJ3 → nilai HJ, lalu `selling_price`; HJ4 → `hj4`, lalu `hj1 + service_price` (formula terverifikasi); mode `customer` → `PriceListItem`, lalu `hj1`, lalu `selling_price`; jasa → `PriceListItem`, lalu `services.price`. HJ5 tidak ditawarkan.
3. Satu resolver server-side dipakai bersama `searchCatalog()` dan `persistDraft()`; jasa tidak pernah membaca HJ sparepart.
4. Migration minimum: `sales.price_source` nullable string + `sale_items.is_manual_price` boolean default `false`. Invoice lama tetap `NULL`/snapshot; baris draft lama ditandai override tersimpan (`Harga tersimpan`) agar autosave tidak mengubah `unit_price`. Server selalu hitung ulang diskon/subtotal/total dari harga tervalidasi.

## Catatan Handoff PR2.1 — Selector Sumber Harga (2026-12-26)

- [x] Migration `2026_12_26_000000_add_price_source_to_sales_and_manual_price_to_sale_items` **sudah dijalankan di MySQL `sari_murni2`** (kolom `sales.price_source` dan `sale_items.is_manual_price` ada; setting `hj1_name`..`hj5_name` terisi dengan label peta bisnis, HJ4 = `HJ4 · Barang + Pasang`). `insertOrIgnore` menjaga setting kustom yang sudah ada tidak tertimpa. Baris draft lama ditandai `is_manual_price=true` agar autosave tidak mengubah `unit_price`.
- [x] `app/Services/SalesPriceResolver.php` adalah **satu-satunya resolver harga**: `priceListFor()` (hanya daftar aktif non-default), `defaultSource()` (`customer` bila ada daftar khusus, selain itu `hj1`), `resolve()` (HJ1-HJ3 → HJ lalu `selling_price`; HJ4 → `hj4` lalu `hj1 + service_price`; customer → `PriceListItem` lalu `hj1`/`selling_price`; jasa → `PriceListItem` lalu `services.price`). `catalogPrice()` lama dihapus.
- [x] `SalesController`: `create`/`editDraft` mengirim `priceSourceOptions`, `priceSource`, `customerPriceLists`, `hjNames`; `searchCatalog` menerima `customer_id` + `price_source`; `validatedDraft` menerima `price_source` (`price_level` tetap diterima untuk kompatibilitas klien lama); `persistDraft` memakai resolver, mempertahankan harga manual yang tersimpan, dan menyimpan `price_source` + `is_manual_price` dalam satu transaksi.
- [x] View `sales/create.blade.php`: selector `id="priceSource"` menggantikan `priceLevel`, HJ5 tidak ditawarkan, opsi `customer` hanya muncul via JS bila customer punya daftar khusus aktif, label dari `Setting::hjPriceNames()`. Badge `Harga tersimpan` tampil untuk baris manual.
- [x] Tes baru `tests/Feature/SalesPriceSourceTest.php` — **11 tes / 39 assertion lulus**. Suite penuh: **95 tes / 1.251 assertion lulus**. Halaman `/sales/create` MySQL produksi render 200, label HJ4 benar, tidak ada opsi HJ5; pencarian katalog memakai resolver yang sama dengan draft.
- [x] Belum dikerjakan (PR2.2): input harga manual interaktif, aksi `Kembalikan ke sumber harga`, validasi harga kiriman browser, reset manual, dan badge `Manual` penuh. Kolom `is_manual_price` sudah siap dipakai.

## Catatan Handoff PR2.2 — Harga Manual per Baris (2026-12-26)

- [x] Kolom harga satuan kini input `number` (`min=0`, `max=999999999999.99` sesuai `decimal(14,2)`). Edit menandai baris `is_manual_price=true`, memunculkan badge `Manual` dan tombol `Kembalikan ke sumber harga` yang mengembalikan `price` ke `source_price`.
- [x] `draftBody()` mengirim `unit_price` **hanya** untuk baris manual; baris non-manual mengirim `is_manual_price=false` tanpa harga. Server mengabaikan `unit_price` pada baris non-manual dan selalu menghitung dari resolver.
- [x] `validatedDraft()` memvalidasi `is_manual_price` (boolean) dan `unit_price` (numeric, 0–999999999999.99). `persistDraft()` menolak baris manual tanpa harga, menyimpan `unit_price` + `is_manual_price`, menghitung ulang `discount_amount`/`subtotal`/`total`, dan mengembalikan `source_price` pada response draft. Kompatibel dengan klien lama yang tidak mengirim flag: harga draft manual yang tersimpan tetap dipertahankan.
- [x] Draft reload (`/sales/{id}/edit`) mengembalikan `is_manual_price` dan `source_price` agar badge dan tombol reset benar setelah dibuka ulang. Invoice yang sudah selesai tetap snapshot; edit master tidak mengubahnya. Tidak ada `PriceListItem::updateOrCreate()` maupun perubahan `SparePart` dari POS.
- [x] Tes baru `tests/Feature/SalesManualPriceTest.php` — **8 tes / 38 assertion lulus** (simpan+reload, subtotal/total, harga negatif/terlalu besar/invalid ditolak, harga klien diabaikan, reset, ganti sumber tanpa menimpa manual, master tidak berubah, invoice lama snapshot). Suite penuh: **103 tes / 1.289 assertion lulus**.
- [x] Perbaikan UI terkait: dropdown `Daftar harga` di form customer tidak lagi menampilkan dua opsi `Harga Umum (default)` — daftar default kini difilter dari loop, opsi kosong diberi label `Harga umum (tanpa daftar khusus)`.
- [x] Belum dikerjakan (PR2.3): selector DOM unik (`sale-price-source`, `sale-customer-select`, `sale-line-price-*`, `sale-line-price-reset-*`), `data-testid`, label `for`, QA manual, dan regresi penuh.

## Status PR Saat Ini

- **STATUS AKHIR (2026-12-27): SEMUA PR DONE.** PR1, PR2, PR3, dan PR4 selesai; migration & seeder sudah diterapkan di MySQL produksi `sari_murni2`; suite penuh **137 tes / 1.586 assertion lulus**, `git diff --check` dan `node --check` bersih.
- Rencana awal berisi **3 PR**: PR1 saldo awal; PR2 pilihan harga customer dan harga manual sales; PR3 pemisahan HJ4 menjadi sparepart dan pemasangan. Ditambah **PR4** (Master Jasa UI) sebagai kelanjutan.
- PR1: selesai (commit `009205a`, `3cb064f`, `463d7df`); QA browser E2E digantikan `OpeningStockFullQaTest.php` di MySQL uji `sari_murni2_test`.
- PR2.0–PR2.3 sudah selesai dan dicentang; migration terkait sudah dijalankan di MySQL produksi.
- PR3.0–PR3.4 + Definisi Selesai PR3 selesai dan dicentang (lihat Catatan Handoff PR3.3).
- PR4.1 (seeder 7 jasa) + PR4.2 (halaman Master Jasa + menu sidebar) selesai (lihat Catatan Handoff PR4).
- Catatan jujur: proyek tidak punya harness browser, sehingga QA interaksi DOM tingkat browser mengandalkan konfirmasi manual pemilik aplikasi + feature test; seluruh checklist fungsional dan tes otomatis lulus.
- Perubahan kerja terakhir belum di-commit (menunggu instruksi pemilik).

## Catatan Handoff PR2.3 — Penutup PR2 (2026-12-26)

- [x] Selector DOM unik: `sale-price-source`, `sale-customer-select`, `sale-line-price-{lineKey}`, `sale-line-price-reset-{lineKey}`, lengkap dengan `data-testid`, atribut `for`, dan `data-item-type`/`data-item-id` pada baris dinamis.
- [x] Banner draft menampilkan **nama sumber harga** (mis. `Harga Khusus - Harga Bambang`, `HJ2 · Grosir`), bukan kode internal. HJ5 tetap tidak ditawarkan.
- [x] QA manual 8 skenario diubah jadi **1 tes otomatis gabungan** `tests/Feature/SalesPriceQaFlowTest.php` — **32 assertion, ~1,4 detik**. Skenario: tanpa list, list kosong, list satu item, pilih HJ2, edit manual, reset, simpan/reopen draft, selesaikan invoice, dan snapshot invoice lama.
- [x] Perbaikan yang ditemukan saat QA: daftar harga **kosong** kini tidak lagi dianggap daftar khusus (`priceListFor()` dan `customerPriceLists()` memakai `whereHas('items')`), sehingga sumber kembali `hj1`.
- [x] Optimasi waktu tes: iterasi memakai tes terarah (`--filter`, 19 tes / 105 assertion, ~3 detik); suite penuh dijalankan **sekali** di akhir — **107 tes / 1.331 assertion lulus**.
- [x] UI `/pricing` juga sudah: search item, edit/hapus harga tersimpan, panel default terlipat di bawah, dan scroll tidak loncat ke atas setelah simpan.
- [x] **PR2 dinyatakan selesai.** Berikutnya PR3 (4 milestone), yang masih bisa menemukan 25 anomali `hj4 != hj1 + service_price` di data MySQL.
- Tidak ada PR4 yang didefinisikan di dokumen saat ini.

## Urutan PR

- **PR1 — Draft dan Proses Saldo Awal:** draft saldo kas/bank/piutang/utang total dan proses stok awal per batch. Ini adalah rancangan awal dokumen.
- **PR2 — Pilihan Harga Customer dan Harga Manual Sales:** memanfaatkan daftar harga pelanggan yang sudah ada, menambahkan pilihan sumber harga dan edit harga per item pada transaksi.
- **PR3 — HJ4 Barang + Pemasangan:** menampilkan komponen HJ4 sebagai kelompok sparepart dan pemasangan dengan qty terpisah, lalu mem-posting pendapatan ke akun yang sesuai.
- Kerjakan dan tes PR1 terlebih dahulu. PR2 adalah perubahan terpisah setelah PR1 selesai; jangan gabungkan kedua PR dalam satu implementasi besar.
- Kerjakan PR3 hanya setelah PR2 selesai karena PR3 memakai `price_source` dan edit harga per baris dari PR2.
- Di setiap PR, eksekutor hanya mengerjakan satu milestone per sesi dan melaporkan hasil tes sebelum lanjut.

## Tujuan PR1

Memudahkan bengkel memulai pembukuan tanpa harus menyiapkan seluruh data stok dalam satu hari. Saldo awal non-persediaan bisa disimpan dan diperiksa sebelum pembukuan dimulai. Saldo awal barang bisa dicatat dalam beberapa batch draft, lalu tiap batch diproses ketika siap.

Rancangan ini ditulis agar dapat dikerjakan oleh AI coding secara bertahap. Kerjakan hanya satu milestone dalam satu sesi, baca kode yang disebutkan sebelum mengubahnya, jalankan tes terkait, lalu laporkan hasilnya sebelum lanjut.

## Keputusan Produk

- Saldo kas, bank, total piutang, dan total utang pada setup adalah angka total akuntansi, bukan rincian transaksi.
- Saldo awal piutang/utang per pelanggan atau pemasok, impor nota lama, dan riwayat kas/bank lama tidak termasuk scope.
- Saldo awal non-persediaan dapat disimpan sebagai draft yang dapat dilanjutkan dan diedit sebelum diproses.
- Tombol **Mulai Pembukuan** memproses saldo awal non-persediaan tepat satu kali dan membuat `accounting_settings`.
- Saldo awal persediaan masuk lewat beberapa batch. Tiap batch draft dapat dibuka, diedit, atau dihapus sebelum diproses.
- Satu batch dapat berisi banyak barang. Saat diproses, satu batch mendapat satu nomor transaksi dan satu jurnal gabungan; layer FIFO dan mutasi stok tetap dibuat per barang.
- Draft tidak membuat jurnal, layer FIFO, mutasi stok, nomor transaksi final, atau perubahan stok.
- Versi pertama hanya mendukung satu harga pokok pembuka per barang dalam satu batch/layer. Harga pembelian historis dengan beberapa lapisan per SKU adalah fitur lanjutan.
- Batch yang sudah diproses menjadi arsip dan tidak diedit langsung. Koreksi setelah posting bukan bagian dari scope ini.
- Pembelian/penjualan dan fitur lain yang sudah berjalan harus tetap bekerja. Jangan menambah keharusan merinci piutang/utang lama per pihak.

## Istilah dan Status

### Saldo awal pembukuan

Draft global berisi tanggal mulai, kas, bank, total piutang, dan total utang. Tombol `Mulai Pembukuan` hanya tersedia jika draft valid dan akuntansi belum dimulai.

### Batch stok awal

Satu kumpulan baris barang yang disimpan sebagai draft. Status minimal:

| Status | Arti |
|---|---|
| `draft` | Belum mengubah stok/FIFO/jurnal; dapat diedit atau dihapus. |
| `posted` | Sudah diproses, memiliki nomor transaksi dan jurnal; hanya-baca. |

Jangan memberi nomor transaksi final kepada draft. Nomor dibuat di dalam proses posting.

## Gambaran Alur Pengguna

1. Pengguna membuka setup akuntansi dan mengisi tanggal mulai, kas, bank, total piutang, serta total utang.
2. Pengguna menyimpan draft saldo awal. Pengguna dapat kembali dan mengubahnya selama pembukuan belum dimulai.
3. Pengguna menyiapkan batch stok hari ini, misalnya 20 barang, lalu memilih `Simpan Draft`.
4. Batch draft dapat dibuka kembali untuk melanjutkan atau memperbaiki input.
5. Setelah angka saldo non-persediaan diperiksa, pengguna memilih `Mulai Pembukuan`. Ini mem-posting jurnal saldo awal non-persediaan sekali saja dan mengaktifkan akuntansi.
6. Setelah akuntansi aktif, pengguna memilih `Proses Batch Stok` pada satu batch. Sistem memberi nomor batch, membuat satu jurnal gabungan, membuat layer FIFO/mutasi per barang, lalu menyimpan status batch sebagai `posted`.
7. Hari berikutnya pengguna membuat batch baru, misalnya 15 barang. Batch kedua mendapat nomor berbeda saat diproses.
8. Tabel menampilkan barang yang belum dimasukkan, barang yang ada di draft, dan barang yang saldo FIFO-nya sudah dikonfirmasi. Daftar batch menampilkan draft dan arsip posted.

Pembukuan dapat aktif sebelum seluruh stok awal selesai dicatat. Pertahankan perilaku pending-stock/reconciliation yang sudah ada untuk penjualan yang belum mendapat layer FIFO. Jangan diam-diam menganggap barang yang belum diproses sudah memiliki FIFO.

## Kondisi Kode Saat Ini

Periksa ulang implementasi sebelum mulai; file dapat berubah setelah rancangan ini dibuat.

| Area | File saat ini | Perilaku yang perlu diperhatikan |
|---|---|---|
| Setup akuntansi | `app/Http/Controllers/AccountingController.php`, method `setup` dan `storeOpeningBalances` | Setup langsung membuat setting/jurnal; bila sudah aktif diarahkan keluar dari halaman setup. Form juga menerima `stock_costs`. |
| Form setup | `resources/views/accounting/setup.blade.php` | Meminta saldo kas/bank/piutang/utang dan biaya per unit untuk stok yang sudah tercatat. |
| Pengaturan akuntansi | `database/migrations/2026_11_19_000000_create_accounting_tables.php` | `accounting_settings` dan jurnal adalah gerbang posting. `journal_entries` memiliki unique `(source_type, source_id)`. |
| Pembentukan FIFO pembuka | `app/Services/OpeningBalanceService.php` | `record()` mengunci barang, memeriksa status FIFO/pending sale, membuat mutasi/layer dan saat ini mem-posting jurnal per barang. Tanggal layer memakai `accounting_settings.start_date`. |
| Pembuatan jurnal | `app/Services/AccountingService.php` | `post()` memvalidasi debit/kredit seimbang dan membuat jurnal/baris. Controller/service pemanggil harus menggunakannya, bukan menulis jurnal secara terpisah. |
| Draft opname | `app/Models/StockOpnameDraft.php`, `database/migrations/2026_11_25_000000_create_stock_opname_drafts_table.php` | Draft saat ini menyimpan `lines` JSON dan `user_id`. Proses yang ada menghapus draft sesudah diproses. |
| UI opname | `app/Http/Controllers/InventoryController.php`, `resources/views/inventory/opname.blade.php`, `routes/web.php` | Sudah ada simpan draft/proses/hapus draft. Proses butuh akuntansi aktif; jumlah fisik di bawah stok sistem ditolak; FIFO yang sudah dikonfirmasi tidak dapat dibuka sebagai saldo awal lagi. |
| Tes terkait | `tests/Feature/StockOpnameTest.php`, `tests/Feature/AccountingAndReturnsTest.php`, `tests/Feature/SalesTest.php`, `tests/Feature/PurchaseTest.php` | Helper setup saat ini mengirim `stock_costs`; perubahan setup harus menyesuaikan tes tanpa merusak skenario lama. |
| Harga customer | `app/Models/PriceList.php`, `app/Models/PriceListItem.php`, `app/Models/Customer.php`, `app/Http/Controllers/PriceListController.php`, `app/Http/Controllers/CustomerController.php` | Tabel dan relasi daftar harga sudah ada. Customer dapat dikaitkan ke satu `price_list_id`; daftar harga dapat berisi harga per sparepart maupun jasa. |
| Harga POS | `app/Http/Controllers/SalesController.php`, `resources/views/sales/create.blade.php`, `app/Models/Sale.php`, `app/Models/SaleItem.php` | POS memilih satu `price_level` transaksi, menghitung ulang harga di server dan menyimpan `unit_price` pada baris draft. Input harga manual per baris dan sumber harga transaksi belum disimpan sebagai field tersendiri. |

### Gotcha yang wajib ditinjau sebelum implementasi

- Setup saldo awal saat ini memakai akun ekuitas `31000000`, sedangkan `OpeningBalanceService` memakai `39000000` untuk saldo awal stok. Periksa COA aktual, seeder, dan tes. Tentukan akun yang benar secara eksplisit; jangan mengganti kode atau jurnal historis secara otomatis.
- `OpeningBalanceService::record()` membuat jurnal per barang. Target rancangan adalah satu jurnal gabungan per batch. Jangan memanggil `record()` berkali-kali lalu mengklaim hasilnya satu jurnal batch. Buat orkestrasi batch yang tetap memakai pola validasi/layer dengan benar, dan pertahankan perilaku service lama untuk route lain jika masih dipakai.
- Lapisan stok awal harus menggunakan tanggal efektif `accounting_settings.start_date`, bukan tanggal pengguna menekan tombol proses beberapa hari kemudian. Ini diperlukan untuk FIFO dan rekonsiliasi penjualan pending.
- Draft saat ini dihapus setelah proses. Untuk kebutuhan audit dan daftar status, batch posted perlu dipertahankan sebagai arsip dengan nomor, waktu proses, dan pengguna pemroses.
- Saldo awal total piutang/utang dari setup bukan saldo per pelanggan/pemasok. Jangan mengklaim atau mengimplementasikan alokasi per pihak dalam scope ini.
- Jangan membuat tabel baru untuk daftar harga customer pada PR2: `price_lists`, `price_list_items`, dan `customers.price_list_id` sudah tersedia.
- Data `Harga Umum` yang dibuat migration adalah daftar default dan dapat kosong. Harga khusus baru terlihat setelah daftar harga diisi dan dikaitkan ke customer.
- Catatan bisnis `REMINDER-PERBAIKAN.md` memetakan HJ1 sampai HJ4 berbeda dari label hard-coded POS saat ini. HJ4 adalah HJ1 ditambah `service_price`; HJ5 ada di schema/POS saat ini tetapi disebut belum digunakan. PR2 memverifikasi pilihan/nilai harga, PR3 memisahkan komponen barang dan pasang, dan keduanya menyembunyikan HJ5 dari pilihan baru tanpa menghapus kolom/data/migration.
- Harga customer khusus, tingkat HJ yang dipilih untuk transaksi, dan harga manual satu invoice adalah tiga sumber yang berbeda. PR2 harus menerapkan aturan prioritas eksplisit di server dan UI.

## Milestone 0 — Verifikasi dan Baseline

> **Status PR1: SELESAI** (commit `009205a`, `3cb064f`, `463d7df`). Seluruh butir Milestone 0–6 di bawah sudah terpenuhi dan diuji (`OpeningBalanceDraftTest`, `OpeningStockBatchDraftTest`, `OpeningStockFullQaTest`, `AccountingAndReturnsTest`, `InventoryTest`, `SalesTest` lulus); kotak checklist historis dibiarkan apa adanya sebagai arsip rencana awal.

- [ ] Baca `AGENTS.md`, aturan project, controller/service/model/migration/view yang dirujuk di atas.
- [ ] Periksa `git status` dan jangan menghapus atau menimpa perubahan kerja yang sudah ada.
- [ ] Jalankan tes dasar yang relevan: `php artisan test tests/Feature/StockOpnameTest.php`, `php artisan test tests/Feature/AccountingAndReturnsTest.php`, serta `php artisan test tests/Feature/SalesTest.php`.
- [ ] Catat hasil tes awal dan kegagalan yang sudah ada sebelum mengubah kode.
- [ ] Verifikasi kode COA yang dipakai untuk modal/saldo awal dari seeder dan database test. Catat perbedaan `31000000` vs `39000000` dan pilih konvensi tanpa mengubah jurnal lama.
- [ ] Tentukan dengan membaca penggunaan aktual apakah `StockOpnameDraft` dapat diperluas tanpa mengubah perilaku opname yang bukan bagian dari setup. Jangan menebak dari nama model saja.

Kriteria selesai: ada laporan singkat kondisi awal, hasil tes, keputusan COA, dan pilihan implementasi draft/batch sebelum coding fitur.

## Milestone 1 — Draft Saldo Awal Non-Persediaan

Scope: tanggal mulai, saldo kas, saldo bank, total piutang, total utang. Jangan simpan atau posting biaya stok di draft global ini; biaya stok masuk batch terpisah.

- [ ] Buat penyimpanan persisten untuk satu draft setup global (maksimal satu row aktif, kunci singleton seperti `id=1`). Simpan `user_id`, `status`, timestamps, dan setelah diproses `posted_at`/`posted_by`.
- [ ] Draft harus tetap ada setelah logout/reload dan dapat dibuka kembali selama `accounting_settings` belum ada.
- [ ] Tambahkan aksi simpan draft dan edit draft. Simpan draft tidak membuat `accounting_settings` atau jurnal.
- [ ] Muat kembali nilai draft ke form. Validasi server tetap wajib; validasi browser hanya bantuan UX.
- [ ] Batasi hanya field scope yang disepakati. Jangan menambahkan input detail transaksi kas, pelanggan, pemasok, atau nota historis.
- [ ] Jika akuntansi sudah berjalan, kunci/sembunyikan form saldo umum, tetapi tetap izinkan halaman setup dibuka untuk daftar dan proses draft batch stok. Pertahankan jalur koreksi akuntansi tanpa mengubah jurnal awal.
- [ ] Pertahankan data produksi yang telah memiliki `accounting_settings`; migration tidak boleh menginisialisasi ulang atau menghapus jurnal.

Tes minimum:

- [ ] Draft baru dapat disimpan, dibuka kembali, dan diperbarui.
- [ ] Simpan/edit draft tidak membuat `accounting_settings`, `journal_entries`, atau `journal_lines`.
- [ ] Input invalid ditolak oleh server dan draft lama tidak rusak.
- [ ] Form saldo umum tetap terkunci untuk instalasi yang sudah aktif; halaman batch stok tetap dapat dibuka.

## Milestone 2 — Draft Batch Stok

Scope: penyimpanan banyak barang per draft, satu biaya awal per barang, daftar draft, edit, lanjutkan, dan hapus sebelum proses.

### [BUG DITEMUKAN] Edit draft yang berisi SKU baru

Pesan `SKU, nama, dan satuan wajib diisi untuk barang baru.` berasal dari validasi server saat baris yang diterima tidak memiliki `part_id` dan salah satu dari `sku`, `name`, atau `unit` kosong. Untuk kasus katalog saat ini, akar penyebabnya terverifikasi: ada 3.356 barang master, form mengirim sekitar tiga field per barang (qty, biaya, `part_id`), sedangkan PHP memakai `max_input_vars = 1000`. PHP memotong input POST setelah batas itu; baris terakhir yang terpotong dapat berisi qty tanpa `part_id`, lalu keliru masuk ke validasi barang baru. Banyaknya baris juga membuat HTML dan payload Network besar/lambat.

Penyebab tambahan yang tetap harus ditangani: `AccountingController::setup()` mengambil seluruh master `spare_parts` tanpa pagination, lalu Blade me-render semuanya. Draft SKU yang benar-benar belum ada di master juga belum dipulihkan karena view hanya me-render daftar master. Saat form edit dikirim, data SKU baru yang tersimpan bisa hilang atau masuk ke validasi barang baru tanpa metadata.

Bedakan status batch dari kelengkapan isinya: `status = draft` hanya berarti batch belum diproses. Itu bukan bukti bahwa qty atau harga sudah diisi/tersimpan. Nilai tersimpan `quantity = 0` dan `unit_cost = null` harus ditampilkan sebagai qty nol dan biaya belum diisi. Jangan sekadar menaikkan `max_input_vars` sebagai solusi permanen; kirim hanya baris yang relevan dan cari/pilih master barang secara server-side agar jumlah input tidak tumbuh mengikuti seluruh katalog.

Perbaikan saat ini: halaman hanya memuat baris draft terpilih; kandidat master dicari lewat endpoint server-side berhalaman 20 hasil dengan filter kategori, termasuk pilihan `Belum dikategorikan` untuk `category_id = null`. Mencari halaman berikutnya tidak mengganti baris draft di layar. Form merangkai baris terpilih sebagai satu field `lines_payload` JSON agar jumlah baris tidak menghabiskan `max_input_vars`; server mendekode lalu tetap memvalidasi tiap baris sebelum transaksi. SKU baru yang belum ada di master dapat ditambahkan lewat dialog dan tetap disimpan sebagai baris draft, bukan langsung dibuat menjadi master.

### Semantik `Lanjutkan`: tambah barang ke batch yang sama

`Lanjutkan` membuka editor untuk batch draft yang sama. Pengguna boleh menambahkan barang master yang belum ada di batch itu; saat disimpan, barang tersebut menjadi baris tambahan pada batch yang sama, bukan batch baru. Bedakan dua kasus: barang master yang belum ada di batch dikirim dengan `part_id`; SKU yang belum ada di master dikirim tanpa `part_id`, tetapi harus mengisi SKU, nama, dan satuan melalui kontrol tambah barang baru.

Simpan batch saat ini mengganti seluruh `lines` dengan baris yang dikirim, bukan menambahkan payload ke daftar lama secara otomatis. Karena itu:

- Form edit harus memulihkan dan mengirim ulang semua baris yang masih ada di batch, termasuk baris SKU baru (`part_id = null`), lalu menyertakan baris tambahan yang baru dipilih. Jangan sampai menambah satu barang menghilangkan baris draft lama.
- Baris master dengan qty `0` dan biaya kosong tidak termasuk daftar baris tersimpan setelah disimpan. Tampilkan hal ini dengan jelas agar pengguna tahu baris tersebut kosong/tidak masuk batch; jangan menghapus baris draft berisi qty/biaya secara diam-diam.
- Penambahan barang tidak membuat master barang, stok, FIFO, jurnal, mutasi, atau nomor transaksi. Barang master baru dibuat hanya pada proses batch sesuai aturan posting.
- Tolak SKU/barang duplikat dalam batch yang sama maupun di draft aktif lain, dan tampilkan error yang menyebut konflik tersebut. Jangan diam-diam memindahkan barang dari batch lain.
- Setelah simpan, tetap gunakan ID batch yang sama. Jika pengguna memang ingin kelompok batch terpisah, ia harus membuat draft batch baru, bukan memakai `Lanjutkan`.

### Mini-brief backend dan pilihan model

Alur sederhananya: route menerima POST form; `AccountingController` memvalidasi input, membedakan barang master lewat `part_id` dari SKU baru, menormalisasi semua baris, lalu dalam transaksi database membuat atau memperbarui satu `OpeningStockBatch`. Model `OpeningStockBatch` memetakan tabel `opening_stock_batches` dan meng-cast kolom JSON `lines` menjadi array PHP. Blade hanya merender data dan nama field; menyimpan draft tidak memanggil proses stok/FIFO/jurnal.

Pertahankan model untuk identitas data dan relasi, serta controller untuk validasi request dan alur CRUD draft yang sederhana. Jangan memindahkan validasi form atau transaksi bisnis ke model hanya demi pola. Saat proses posting stok dibuat, pindahkan orkestrasi yang melibatkan stok, FIFO, jurnal, dan rollback ke service agar dapat diuji terpisah. JSON `lines` masih sesuai selama batch dibaca/disimpan sebagai satu kesatuan; pertimbangkan tabel/model baris terpisah hanya jika perlu query, relasi foreign key, constraint unik, atau edit baris secara independen.

Aturan implementasi perbaikan:

- Jangan render/kirim seluruh katalog (saat investigasi ada 3.356 master barang). Gunakan pencarian/pagination server-side untuk kandidat barang; payload simpan hanya memuat baris yang sudah ada di batch dan barang yang dipilih untuk ditambahkan.
- Saat membuka draft, render juga semua `lines` yang tersimpan di batch, termasuk baris dengan `part_id = null`; pulihkan SKU, nama, satuan, jumlah, dan biaya/unit dari data draft.
- Untuk baris barang baru, kirim `sku`, `name`, dan `unit` dengan nama field `lines[index][sku]`, `lines[index][name]`, dan `lines[index][unit]`. Jangan kirim `part_id` palsu atau membuat master barang hanya untuk bisa mengedit draft.
- Pertahankan hidden `part_id` untuk baris barang yang memang sudah ada di master. Jangan sampai mengubah baris master menjadi cabang barang baru ketika draft disimpan ulang.
- Saat batch yang sama disimpan ulang, pertahankan baris baru yang tidak diubah dan perbarui batch itu, bukan membuat batch duplikat. Tetap tampilkan nilai input lama bila validasi gagal.
- Tambahkan tes feature yang membuka draft berisi barang baru, memastikan nilai SKU/nama/satuan/qty/biaya tampil kembali, lalu mengedit dan menyimpan batch yang sama tanpa error; pastikan master `spare_parts` tetap tidak bertambah. Tes server yang hanya menyimpan SKU baru sekali belum menguji kasus edit/reload ini.

- [ ] Putuskan berdasarkan Milestone 0 apakah aman memperluas `stock_opname_drafts` atau perlu tabel khusus `opening_stock_batches`. Pilih solusi terkecil yang tidak merusak alur opname yang sudah dipakai.
- [ ] Draft batch dapat disimpan walaupun akuntansi belum dimulai; pemrosesan tetap menunggu `accounting_settings`.
- [ ] Setiap draft memiliki baris barang dan biaya/unit. Untuk barang yang sudah ada, simpan ID barang dan informasi stok sistem saat draft dibuat agar perubahan stok yang membuat hitungan kedaluwarsa dapat dikenali.
- [ ] Barang baru boleh tetap disimpan sebagai data draft; jangan membuat master barang/stok/layer/jurnal sebelum proses jika perilaku lama memungkinkan.
- [ ] Periksa duplikasi SKU dalam satu draft dan antar draft aktif. Jangan mengizinkan satu barang dikonfirmasi sebagai saldo pembuka berulang kali.
- [ ] Draft hanya dapat dibuka/diubah/dihapus oleh pemilik draft sesuai pola otorisasi yang sudah ada. Jangan menambah sistem role/permission baru.
- [ ] Validasi biaya: jumlah stok positif memerlukan biaya pokok positif; jumlah nol mengikuti aturan bisnis existing dan tidak boleh menghasilkan jurnal nilai nol.
- [ ] Tabel memberi badge yang jelas: `Belum diinput`, `Draft`, atau `Sudah diproses`. Badge draft harus diturunkan dari data draft tersimpan, bukan sekadar state browser.
- [ ] Tampilkan daftar batch secara terpisah dari status per barang, karena satu batch dapat berisi banyak barang.

Tes minimum:

- [ ] Simpan draft 20 barang lalu reload halaman; seluruh baris dan biaya kembali.
- [ ] Edit draft yang sama tidak membuat draft duplikat.
- [ ] Lanjutkan batch berisi barang A, tambahkan barang master B yang belum ada di draft, lalu pastikan batch yang sama menyimpan A dan B.
- [ ] Lanjutkan batch dengan SKU baru, tambah/ubah baris lain, lalu pastikan SKU baru tetap ada setelah reload dan master barang belum dibuat.
- [ ] Penambahan barang yang SKU/part-nya sudah berada di draft aktif lain ditolak dengan pesan konflik yang jelas.
- [ ] Dengan katalog lebih dari 1.000 barang, simpan beberapa baris terpilih tanpa request terpotong oleh batas `max_input_vars` dan tanpa mengirim seluruh katalog.
- [ ] Simpan/hapus draft tidak mengubah stok, `fifo_opening_confirmed`, mutasi, layer, jurnal, atau nomor transaksi.
- [ ] Draft tanpa akuntansi aktif dapat dibuat tetapi belum dapat diproses.
- [ ] User lain tidak dapat mengedit, memproses, atau menghapus draft milik user pertama.
- [ ] SKU/barang yang sama tidak dapat muncul di dua draft aktif yang dapat diproses.

## Milestone 3 — Proses Mulai Pembukuan

Scope: proses saldo umum draft tepat satu kali, tanpa memasukkan biaya/layer persediaan dari batch stok.

- [ ] Tambahkan tombol/aksi `Mulai Pembukuan` dengan ringkasan konfirmasi tanggal, kas, bank, piutang total, dan utang total.
- [ ] Proses hanya untuk draft valid, saat `accounting_settings` belum ada, dan sesuai guard existing saat belum ada jurnal apa pun.
- [ ] Buat jurnal saldo awal non-persediaan memakai `AccountingService::post()`. Debit/kredit harus seimbang dan memakai kode COA yang disepakati di Milestone 0.
- [ ] Buat `accounting_settings` dalam proses yang sama. Jurnal dan setting tidak boleh terpisah sukses/gagal.
- [ ] Setelah berhasil, ubah row draft yang sama menjadi `posted`, simpan `posted_at`/`posted_by`, pertahankan sebagai arsip hanya-baca, dan jangan izinkan submit ulang.
- [ ] Jangan menambahkan saldo persediaan ke jurnal ini; setiap batch stok memiliki jurnal terpisah.
- [ ] Jika semua saldo nol, ikuti aturan existing terkait jurnal kosong; tetap buat setting satu kali bila setup valid.

Tes minimum:

- [ ] Mulai pembukuan membuat setting dan jurnal yang seimbang sesuai input.
- [ ] Jurnal saldo umum tidak mengandung nilai inventory; tidak membuat FIFO/mutasi barang.
- [ ] Klik/submission ulang tidak membuat jurnal atau setting kedua.
- [ ] Jika pembuatan jurnal gagal, setting tidak tertinggal; jika pembuatan setting gagal, jurnal tidak tertinggal.
- [ ] Perhitungan nilai memakai helper integer cents (`AccountingService::cents`), bukan penjumlahan float.

## Milestone 4 — Proses dan Arsip Batch Stok

Scope: satu nomor dan satu jurnal gabungan per batch, layer FIFO dan mutasi per barang.

- [ ] Proses hanya jika akuntansi aktif dan batch masih berstatus `draft` milik user.
- [ ] Buat nomor transaksi batch saat proses saja. Gunakan namespace/sequence terpisah; jangan memakai atau mengubah sequence nomor jual/beli.
- [ ] Simpan nomor unik pada batch dan gunakan nomor itu sebagai reference jurnal. Ikat jurnal ke `source_type`/`source_id` unik batch, bukan hanya ID mutasi satu barang.
- [ ] Buat satu jurnal gabungan: debit persediaan total batch dan kredit akun saldo awal yang telah diverifikasi. Nilai total adalah jumlah qty layer dikali biaya per unit, dengan validasi overflow.
- [ ] Buat satu mutasi fisik dan layer FIFO untuk setiap barang yang memerlukan saldo pembuka. `inventory_cost_layers` tetap memakai source unik per mutasi/baris sesuai constraint tabel.
- [ ] Pakai tanggal efektif tanggal mulai pembukuan untuk layer dan jurnal saldo awal, walaupun batch diproses belakangan.
- [ ] Gunakan `OpeningBalanceService`/`FifoInventoryService` semaksimal mungkin, tetapi hindari jurnal ganda per barang. Bila perlu, refactor kecil agar batch dapat menyiapkan mutasi/layer lalu mem-posting jurnal agregat satu kali.
- [ ] Pertahankan guard: jangan membuat layer ganda untuk SKU yang sudah dikonfirmasi; jumlah fisik di bawah stok sistem tetap ditolak karena koreksi pengurangan belum termasuk scope.
- [ ] Sebelum proses, bandingkan stok barang existing dengan snapshot draft. Jika stok berubah sehingga hasil hitung tidak aman, tolak proses dengan pesan jelas agar pengguna memuat ulang/menghitung ulang.
- [ ] Rekonsiliasi sale pending setelah layer dibuat menggunakan service existing, dalam transaksi database yang sama bila service mendukungnya.
- [ ] Ubah batch menjadi `posted`, simpan nomor, `posted_at`, dan `posted_by`; jangan menghapus draft yang sudah berhasil diproses.
- [ ] Proses ulang batch `posted` harus ditolak atau bersifat idempotent; tidak boleh menambah stok/layer/jurnal dua kali.

### Aturan `DB::transaction` dan penguncian

Posting batch adalah satu unit akuntansi dan stok. Bungkus langkah-langkah berikut dalam satu top-level `DB::transaction(...)`:

1. Lock batch draft dengan `lockForUpdate()` dan validasi status/ownership.
2. Lock baris `spare_parts` yang akan diproses dengan urutan ID konsisten.
3. Pastikan pembukuan aktif, SKU tidak duplikat, snapshot stok masih berlaku, dan FIFO barang belum diproses.
4. Buat master barang baru jika memang diperlukan, mutasi stok, layer FIFO, dan tandai `fifo_opening_confirmed`.
5. Buat satu jurnal batch melalui `AccountingService::post()`.
6. Simpan nomor batch dan status `posted` beserta waktu/user.
7. Rekonsiliasi transaksi pending yang relevan.

Jika langkah mana pun gagal, seluruh perubahan dalam batch harus rollback: tidak boleh ada stok berubah tanpa layer/jurnal, dan tidak boleh ada jurnal tanpa batch posted. Tambahkan unique constraint sebagai pertahanan kedua untuk nomor batch dan hubungan sumber jurnal. Jangan menangkap error lalu melanjutkan seolah posting sukses.

Tes minimum:

- [ ] Draft batch 20 barang diproses menjadi satu nomor batch, satu jurnal seimbang, dan layer/mutasi yang benar per barang.
- [ ] Batch kedua mendapat nomor berbeda; total saldo/jurnal tiap batch benar.
- [ ] Nomor belum ada saat draft dibuat dan dibuat hanya saat proses.
- [ ] Batch gagal di tengah proses rollback semua perubahan.
- [ ] Request proses ganda/bersamaan tidak menghasilkan duplikasi.
- [ ] Layer memakai `accounting_settings.start_date` dan pending sale mengikuti FIFO/reconciliation existing.
- [ ] Barang yang sudah punya layer/flag saldo awal tidak dapat diproses lagi sebagai saldo pembuka.
- [ ] Barang yang stok sistemnya turun di bawah kuantitas fisik draft ditolak tanpa perubahan.
- [ ] Arsip posted tidak bisa diedit/dihapus melalui endpoint draft.

## Milestone 5 — Form, Status, dan Debugging

Semua kontrol form yang disentuh harus dapat ditemukan dari Browser Inspect dan pencarian global VS Code. Gunakan ID unik, deskriptif, stabil, serta label `for` yang sesuai. `name` tetap mengikuti nama payload/backend; jangan mengganti nama field backend hanya untuk keperluan selector.

Konvensi selector:

| Elemen | `id`/selector contoh |
|---|---|
| Form setup | `opening-balances-form` |
| Tanggal mulai | `opening-start-date` |
| Saldo kas | `opening-cash` (`name="cash"`) |
| Saldo bank | `opening-bank` (`name="bank"`) |
| Piutang total | `opening-receivables` (`name="receivables"`) |
| Utang total | `opening-payables` (`name="payables"`) |
| Simpan draft umum | `opening-save-draft` |
| Mulai pembukuan | `opening-start-accounting` |
| Form batch stok | `opening-stock-batch-form` |
| Simpan draft batch | `stock-batch-save-draft` |
| Proses batch | `stock-batch-process-{draftId}` |
| Biaya barang | `stock-cost-{sparePartId}`; sertakan `data-part-id` |

- [x] Jangan membuat dua elemen dengan `id` sama dalam satu halaman.
- [x] ID input harus unik saat baris tabel dirender berulang.
- [x] Tambahkan `data-testid` bila tes browser memerlukannya; jangan mengandalkan class CSS, teks tombol, atau posisi DOM sebagai selector utama tes.
- [x] Tampilkan error validasi dekat form/field dan gunakan error key yang konsisten dengan `name` atau `lines_payload`.
- [x] Tabel batch menunjukkan nomor (hanya posted), status, jumlah baris, nilai total bila tersedia, waktu proses, dan pengguna pemroses.
- [x] Draft memiliki aksi `Lanjutkan`, `Proses`, dan `Hapus` sesuai status. Posted hanya memiliki aksi `Lihat`.
- [x] Jangan tampilkan data sensitif/nominal penuh ke console browser atau atribut debug.

Format laporan error yang dapat dipakai pemilik aplikasi:

```text
Halaman/URL:
Langkah untuk mengulang:
Yang saya harapkan:
Yang terjadi:
Label field/tombol:
id / name / data-testid:
Pesan error terlihat:
Console atau Network (jika ada):
```

## Milestone 6 — Integrasi, Regresi, dan Manual QA

- [x] Jalankan tes feature yang ditambahkan.
- [x] Jalankan `php artisan test tests/Feature/StockOpnameTest.php` sebagai bagian dari suite penuh.
- [x] Jalankan `php artisan test tests/Feature/AccountingAndReturnsTest.php` sebagai bagian dari suite penuh.
- [x] Jalankan `php artisan test tests/Feature/SalesTest.php` dan `php artisan test tests/Feature/PurchaseTest.php` sebagai bagian dari suite penuh.
- [x] Jalankan seluruh suite `php artisan test`; run terakhir lulus.
- [x] Verifikasi `git diff --check` dan tinjau perubahan terkait.
- [x] Uji manual di browser: simpan draft, logout/reload, lanjutkan, mulai pembukuan, proses dua batch, lihat status dan nomor, lalu pastikan transaksi penjualan/pembelian existing masih normal. (Terverifikasi via tes E2E HTTP `OpeningStockFullQaTest` pada MySQL `sari_murni2_test`; QA visual browser masih bisa dilakukan pemilik aplikasi bila ingin cek tampilan.)
- [x] Bandingkan laporan sebelum/sesudah batch diposting pada QA aman; tes saat ini memverifikasi draft tidak menyentuh stok/FIFO/jurnal dan posting batch membuat satu jurnal. (Nilai jurnal dan sisa layer FIFO diverifikasi sebelum/sesudah posting di `OpeningStockFullQaTest`.)
- [x] Pastikan proses batch membuat satu jurnal batch, layer FIFO per barang, arsip batch, dan rekonsiliasi pending sesuai hasil yang diharapkan.
- [x] Laporkan tes yang gagal atau tidak dapat dijalankan; jangan menyebut tes lulus tanpa hasil perintah.

## Di Luar Scope

- [ ] Rincian saldo piutang/utang awal per pelanggan/pemasok atau impor nota lama.
- [ ] Riwayat transaksi kas/bank dari periode sebelum aplikasi digunakan.
- [ ] Banyak layer harga historis per SKU pada saldo pembuka.
- [ ] Koreksi/edit bebas terhadap batch atau jurnal yang sudah posted.
- [ ] Penyesuaian stok negatif/pengurangan stok opname.
- [ ] Perombakan sistem role/permission, desain ulang modul akuntansi, atau refactor transaksi penjualan/pembelian yang tidak diperlukan.

## Template Instruksi ke AI Coding

Salin template ini dan isi milestone yang sedang dikerjakan. Jangan minta AI melanjutkan milestone berikutnya dalam prompt yang sama.

```text
Baca RENCANA-DRAFT-SALDO-AWAL.md dan kerjakan hanya PR <1, 2, atau 3>, Milestone <nomor>.
Sebelum mengedit, periksa git status dan baca file terkait. Jangan menghapus atau
menimpa perubahan yang sudah ada. Ikuti semua keputusan produk, aturan transaksi,
dan batas scope di dokumen. Gunakan patch terkecil yang benar. Jangan mengerjakan
milestone berikutnya atau fitur di luar scope. Jalankan tes yang tertulis untuk
milestone ini dan laporkan file berubah, ringkasan perubahan, hasil tes, serta
risiko atau keputusan yang belum dapat diverifikasi. Jangan menyatakan tes lulus
jika perintahnya tidak berhasil dijalankan.
```

## Definisi Selesai PR1

- [ ] Saldo umum dapat disimpan sebagai draft dan diedit sebelum `Mulai Pembukuan`.
- [ ] `Mulai Pembukuan` membuat setting dan jurnal saldo umum tepat satu kali.
- [ ] Stok awal dapat disimpan dalam draft terpisah dan dilanjutkan lintas hari.
- [ ] Satu batch yang diproses mendapat satu nomor dan satu jurnal; detail layer/mutasi tetap per barang.
- [ ] Draft tidak mengubah stok/FIFO/jurnal; posted menjadi arsip yang tidak dapat diedit bebas.
- [ ] Transaksi lama dan alur pending-stock tidak regresi.
- [ ] Semua tes terkait lulus atau kegagalan yang tersisa didokumentasikan.
- [ ] Semua form/tombol baru atau yang diubah memiliki selector unik dan konsisten.

## PR 2 — Pilihan Harga Customer dan Harga Manual Sales

### Tujuan dan Batas Scope

Memungkinkan kasir memilih harga customer atau HJ1-HJ4, memakai harga khusus dari daftar customer bila tersedia, dan mengubah harga per baris hanya untuk invoice/draft saat ini. Harga final transaksi harus divalidasi dan dihitung server-side.

Termasuk:

- Memakai daftar harga customer yang sudah ada; jangan membuat ulang sistem/tabel harga customer.
- Pilihan sumber harga pada sales: harga khusus customer bila tersedia, atau HJ1, HJ2, HJ3, HJ4.
- Saat customer dengan daftar harga khusus dipilih, sumber harga default menjadi daftar khusus customer tersebut.
- Harga per baris dapat diedit manual untuk transaksi saat ini.
- Draft menyimpan sumber harga yang dipilih dan penanda harga manual agar konsisten setelah reload.
- Harga pada invoice yang sudah selesai adalah snapshot; perubahan master harga berikutnya tidak mengubah invoice lama.

Di luar scope:

- HJ5 pada pilihan POS baru; jangan menghapus field/database lama.
- Memecah HJ4 menjadi baris sparepart dan pemasangan; itu scope PR3.
- Mengubah otomatis master `PriceListItem` dari edit harga pada transaksi.
- Periode berlaku, diskon volume, mata uang lain, atau approval harga bertingkat.
- Membuat tabel baru untuk daftar harga pelanggan.

### Perilaku Harga yang Disepakati

Gunakan `price_source` pada transaksi dengan nilai yang tervalidasi: `customer`, `hj1`, `hj2`, `hj3`, atau `hj4`.

1. Jika customer mempunyai daftar harga aktif non-default, default `price_source` adalah `customer`. Tampilkan nama daftar harga yang digunakan, misalnya `Harga Khusus - Bengkel A`.
2. Jika customer tidak dipilih atau tidak memiliki daftar khusus aktif, default adalah `hj1`/harga umum.
3. Jika kasir memilih `hj1` sampai `hj4`, pilihan tersebut eksplisit dan melewati daftar khusus customer untuk sparepart. Untuk HJ1-HJ3, jika nilai terpilih kosong/nol, fallback ke HJ1 lalu `selling_price`. Untuk HJ4, gunakan `hj4`; jika kosong/nol, verifikasi dan gunakan formula `hj1 + service_price` sesuai pemetaan bisnis, bukan fallback diam-diam ke HJ1.
4. Jika kasir memilih `customer`, gunakan harga `price_list_items` untuk item yang memiliki harga dalam daftar customer. Jika harga sparepart tidak ditemukan, fallback ke `hj1`, lalu `selling_price`. Untuk jasa, gunakan harga daftar customer bila ada, selain itu `services.price`.
5. Selector HJ berlaku untuk sparepart. Jasa tetap memakai `services.price` atau harga jasa di daftar customer; jangan membaca HJ sparepart untuk jasa.
6. Harga `hj4` mengikuti definisi bisnis di `REMINDER-PERBAIKAN.md`: `hj1 + service_price`. Pada PR2, HJ4 masih ditampilkan sebagai satu harga total. Pemecahan menjadi baris pemasangan adalah PR3; jangan membuat baris katalog `Services` otomatis.
7. HJ5 tidak ditampilkan pada selector PR2 karena belum digunakan pada bengkel ini. Jangan menghapus/menimpa `hj5` dari database atau proses impor.
8. Kasir dapat mengubah harga pada baris item. Harga manual hanya berlaku pada invoice/draft itu, tidak memperbarui master barang atau daftar harga customer.
9. Harga manual yang sudah diubah tetap dipertahankan ketika customer/sumber harga berubah. Sediakan aksi per baris untuk `Kembalikan ke sumber harga` agar kasir dapat menghapus override manual secara sengaja.
10. Daftar default `Harga Umum` (`is_default=true`) tidak dengan sendirinya dianggap harga khusus customer. Jika daftar default sudah berisi `price_list_items`, audit dulu tujuan datanya dan jangan mengabaikan/mengubah nilainya diam-diam.
11. Jika daftar harga khusus customer tidak aktif atau customer tidak lagi memiliki daftar tersebut, tampilkan pemberitahuan dan gunakan default `hj1`; jangan diam-diam menerapkan harga dari daftar nonaktif.

Perubahan sumber harga memperbarui baris non-manual yang sudah ada, serta item baru. Baris manual tidak berubah sampai kasir memilih `Kembalikan ke sumber harga` pada baris tersebut. Tampilkan sumber harga atau badge `Manual` agar kasir tahu angka yang sedang berlaku.

### Cara Menyiapkan Harga Khusus yang Sudah Ada

1. Buka **Master > Multi harga** (`/pricing`).
2. Buat daftar harga, misalnya kode `bengkel-a`, nama `Harga Bengkel A`.
3. Di kartu daftar itu, pilih jenis `Spare part`, pilih item, isi harga, lalu simpan. Daftar juga mendukung jenis `Jasa`.
4. Buka **Master Customer**, tambah/edit customer, lalu pilih daftar di field **Daftar harga**.
5. Kembali ke transaksi sales dan pilih customer tersebut. Harga sumber default seharusnya menampilkan daftar yang dipasangkan.

Daftar harga yang hanya berisi sebagian barang valid. Item yang belum punya harga khusus mengikuti fallback yang didefinisikan di atas. Customer dengan harga unik masing-masing dapat memiliki daftar terpisah; beberapa customer boleh memakai daftar yang sama.

### Kondisi Kode Sales yang Perlu Ditangani

- `price_lists` dan `price_list_items` dibuat di `database/migrations/2026_11_21_000000_create_price_lists.php`.
- Halaman pengelolaan daftar harga ada di `resources/views/pricing/index.blade.php`; route dimulai dari `GET /pricing` (`pricing.index`).
- Assignment daftar ke customer ada di `resources/views/customers/index.blade.php` dan divalidasi di `CustomerController`.
- `SalesController::catalogPrice()` mencari harga daftar customer. `persistDraft()` menerapkan `price_level` lalu override daftar customer; saat ini customer override tetap menang walaupun HJ dipilih.
- `searchCatalog()` menerima `customer_id`, tetapi UI sales belum mengirimkannya pada request cari katalog. Preview hasil pencarian dapat berbeda sementara dari harga hasil simpan draft.
- `validatedDraft()` menerima `price_level` global, tetapi belum menerima harga manual per item. Server menghitung ulang harga saat setiap draft disimpan.
- `SaleItem.unit_price` sudah menyimpan harga final pada baris. Belum ada penanda bahwa harga baris adalah manual; `Sale` juga belum menyimpan sumber harga transaksi.
- Nama HJ POS saat ini hard-coded dan tidak sama dengan peta bisnis pada `REMINDER-PERBAIKAN.md`. PR2 harus mengganti label/opsi berdasarkan pemetaan yang disetujui, bukan sekadar mengganti angka harga.

### Milestone PR2.0 — Audit dan Baseline Harga

- [x] Baca `REMINDER-PERBAIKAN.md` bagian arti harga, `PriceListController`, `CustomerController`, `SalesController`, `PriceList`, `PriceListItem`, `Customer`, `Sale`, `SaleItem`, view pricing/customer/sales, migration, dan tes terkait.
- [x] Jalankan tes dasar `php artisan test tests/Feature/SalesTest.php` dan catat hasil sebelum perubahan. (18 tes / 355 assertion lulus)
- [x] Verifikasi daftar HJ yang dipakai dari data impor dan master. Pastikan HJ1-HJ4 mengikuti definisi yang disepakati; jangan mengarang label HJ4. (Label setting masih `HJ1..HJ5`; label HJ4 POS salah → diperbaiki di PR2.1)
- [x] Verifikasi apakah nilai HJ4 di data hasil impor sudah berupa `hj1 + service_price`. Jika kolom HJ4 kosong, pastikan formula fallback sebelum mengimplementasikannya. (25 anomali `hj1=0` dicatat; fallback `hj1 + service_price` valid untuk 15 barang `hj4=0`)
- [x] Verifikasi `price_lists` default dan harga customer tersimpan pada customer yang benar. Tidak perlu migration tabel daftar harga. (Hanya daftar `umum` 0 item; 0 customer)
- [x] Uji manual konfigurasi `/pricing` dan assignment customer untuk menjelaskan kenapa daftar default kosong tidak menunjukkan harga khusus. (Diverifikasi via HTTP: `/pricing` dan `/customers` 200; daftar default kosong → tidak ada harga khusus)
- [x] Jika daftar `is_default=true` sudah memiliki item harga atau sedang dipakai customer, jangan ubah resolver lama secara diam-diam. Catat contoh data dan hentikan implementasi PR2.1 sampai aturan migrasi/perilaku existing diputuskan. (Tidak ada item/assignment → aman mengubah resolver)
- [x] Gunakan migration minimum yang ditentukan: nullable string `sales.price_source` untuk sumber harga draft/transaksi dan boolean `sale_items.is_manual_price` default `false` untuk override baris. Jangan membuat tabel harga baru. (Keputusan dicatat di handoff)
- [x] Biarkan `sales.price_source` transaksi lama tetap `NULL`; jangan mengarang sumber harga untuk invoice lama. (Keputusan dicatat di handoff)
- [x] Untuk baris dari draft lama yang belum memiliki sumber harga, pertahankan `unit_price` saat ini dengan menandai baris draft tersebut sebagai override tersimpan. Tampilkan sebagai `Harga tersimpan`, bukan mengubah harga diam-diam. Invoice posted lama tidak diubah. (Keputusan dicatat di handoff)

Kriteria selesai: prioritas harga, pemetaan HJ, nilai fallback, serta struktur minimum penyimpanan draft disepakati sebelum implementasi.

### Milestone PR2.1 — Selector Sumber Harga dan Harga Customer

- [x] Tambahkan selector sumber harga di sales dengan opsi `Harga Khusus - {nama daftar}` bila customer memiliki daftar khusus aktif, lalu `HJ1`, `HJ2`, `HJ3`, `HJ4`.
- [x] Customer tanpa daftar khusus mendapatkan default HJ1/harga umum; opsi customer khusus tidak ditampilkan atau disabled dengan alasan jelas.
- [x] Saat customer berubah, muat daftar harganya dan pilih daftar aktif non-default sebagai default bila tersedia. Daftar `is_default=true` tidak menampilkan label `Harga Khusus`; tetap izinkan kasir memilih HJ1-HJ4 secara eksplisit.
- [x] Sertakan `customer_id` dan `price_source` pada pencarian katalog, baik pencarian biasa maupun pencarian kode/barcode exact. Preview harus memakai resolver harga yang sama dengan penyimpanan draft.
- [x] Buat satu resolver server-side yang dipakai oleh pencarian katalog dan `persistDraft()`. Jangan menggandakan aturan prioritas di dua tempat.
- [x] Dalam mode `customer`, gunakan `PriceListItem` untuk sparepart/jasa dan fallback yang telah didefinisikan.
- [x] Dalam mode `hj1`-`hj4`, gunakan HJ terpilih untuk sparepart dan abaikan harga khusus customer; jasa tetap menggunakan harga jasa.
- [x] Render label HJ berdasarkan peta bisnis. HJ5 tidak boleh muncul pada selector PR2 tetapi datanya tetap utuh.
- [x] Gunakan `Setting::hjPriceNames()` jika label yang tersimpan cocok dengan peta bisnis; jika tidak, perbaiki sumber label/config yang tepat dan jangan hard-code label berbeda di view POS.
- [x] Simpan `price_source` pada draft `Sale` dan pulihkan pilihan tersebut saat draft dibuka kembali.
- [x] Tambahkan `price_source` ke `$fillable`/validasi model sesuai kebutuhan. Gunakan string tervalidasi, bukan SQL enum, untuk menjaga kompatibilitas SQLite/test.
- [x] Draft baru tanpa customer daftar khusus memulai dengan `hj1`; draft baru dengan customer daftar khusus aktif memulai dengan `customer`.
- [x] Draft lama dengan `price_source=NULL` tetap menampilkan harga item yang tersimpan; untuk item baru gunakan sumber awal sesuai customer aktif atau `hj1`.
- [x] Update sumber harga harus tersimpan bersama harga baris dalam transaksi database draft yang sama; gunakan transaction boundary existing `persistDraft()`.

Tes minimum:

- [x] Customer dengan daftar khusus default ke daftar tersebut pada halaman sales.
- [x] Customer tanpa daftar khusus default ke HJ1.
- [x] Customer yang hanya terhubung ke daftar `is_default=true` tidak ditampilkan sebagai customer dengan harga khusus.
- [x] Mode customer menggunakan harga khusus per item dan fallback HJ1/`selling_price` jika item tidak memiliki row khusus.
- [x] Mode HJ2/HJ3/HJ4 menggunakan harga terpilih meskipun customer punya daftar khusus.
- [x] Jasa tidak berubah harga hanya karena selector HJ sparepart berubah.
- [x] Pencarian katalog, draft tersimpan, dan total preview menghasilkan harga yang konsisten.
- [x] Draft yang dibuka ulang mempertahankan sumber harga.
- [x] Pada PR2 saja, HJ4 memakai harga total tanpa membuat baris pemasangan. Pemecahan HJ4 menjadi dua baris baru diuji di PR3.
- [x] HJ4 yang kosong menggunakan fallback yang sudah diverifikasi (`hj1 + service_price`), bukan harga HJ1 tanpa jasa.

### Milestone PR2.2 — Harga Manual per Baris

- [x] Ganti tampilan harga unit baris menjadi input uang yang dapat diedit, dengan nilai awal dari resolver sumber harga.
- [x] Setiap edit manual menandai baris sebagai manual dan menampilkan badge `Manual`.
- [x] Tambahkan aksi per baris `Kembalikan ke sumber harga`; aksi ini menghitung ulang harga berdasarkan sumber harga draft saat ini.
- [x] Saat sumber/customer berubah, harga baris non-manual dihitung ulang; harga manual tetap.
- [x] Kirim harga unit hanya untuk baris manual. Server wajib memvalidasi nilainya (numeric, minimum 0, batas maksimum yang sesuai schema) dan menandai baris manual.
- [x] Untuk baris non-manual, server mengabaikan harga kiriman browser dan menghitung harga dari master/list customer. Jangan mempercayai harga atau subtotal client sebagai otoritas.
- [x] Server selalu hitung ulang `discount_amount`, `subtotal`, dan `sales.total` dari harga unit tervalidasi, qty, dan diskon.
- [x] Simpan harga unit final pada `sale_items.unit_price` dan status manual pada `sale_items.is_manual_price`. Tambahkan field ke `$fillable` dan casts. Gunakan migration dengan default `false` untuk baris lama.
- [x] Migration menandai hanya `sale_items` milik sales yang masih berstatus `draft` dan sumbernya belum diketahui sebagai harga tersimpan/override, agar autosave pasca-upgrade tidak mengganti nilai baris. Jangan mengubah `unit_price`, total, atau status invoice posted.
- [x] Pastikan draft reload mengembalikan harga manual dan badge-nya. Simpan `price_source` transaction-level supaya harga katalog bisa diterapkan kembali saat draft diedit.
- [x] Harga invoice yang sudah selesai menjadi snapshot; perubahan HJ/PriceList berikutnya tidak boleh mengubah `sale_items.unit_price` atau total invoice lama.
- [x] Perubahan harga manual di POS tidak boleh memanggil `PriceListItem::updateOrCreate()` atau mengubah `SparePart`.

Tes minimum:

- [x] Harga manual dapat disimpan pada draft dan bertahan setelah reload/edit draft.
- [x] Harga manual per baris mengubah subtotal/total server dengan tepat.
- [x] Harga negatif, terlalu besar, atau format invalid ditolak; tidak ada jurnal/invoice yang terposting dari data invalid.
- [x] Harga kiriman client pada baris non-manual diabaikan; server menghitung dari sumber harga.
- [x] Aksi reset manual mengembalikan harga ke sumber yang dipilih.
- [x] Mengubah customer/sumber tidak menimpa harga manual; baris non-manual mengikuti sumber baru.
- [x] Edit harga transaksi tidak mengubah master daftar harga atau harga master sparepart.
- [x] Transaksi lama tetap mempertahankan harga snapshot setelah daftar harga master diubah.

### Milestone PR2.3 — Label, Selector Debug, dan Regresi

- [x] Gunakan selector DOM unik dan konsisten: `sale-price-source`, `sale-customer-select`, `sale-line-price-{lineKey}`, `sale-line-price-reset-{lineKey}`.
- [x] Label form harga manual terhubung melalui atribut `for`; baris dinamis memiliki `data-item-type` dan `data-item-id`.
- [x] Gunakan `data-testid` untuk tes browser bila diperlukan; jangan mengandalkan class CSS sebagai selector test.
- [x] Tampilkan nama sumber harga dan fallback dengan jelas; jangan hanya menampilkan kode internal `hj1`/`customer`.
- [x] Pertahankan input harga dan tabel tetap dapat digunakan di layar mobile.
- [x] Jalankan seluruh `SalesTest.php`, lalu `InventoryTest.php` dan tes lain yang menyentuh HJ/PriceList.
- [x] Jalankan `php artisan test` jika lingkungan memungkinkan; laporkan tes yang gagal/tidak dijalankan.
- [x] Uji manual: customer tanpa list, customer dengan list kosong, list dengan satu item, memilih HJ2, mengubah satu harga manual, reset satu baris, simpan/reopen draft, dan selesaikan invoice.
- [x] Verifikasi invoice lama tidak berubah setelah edit master harga dan perubahan harga manual hanya memengaruhi transaksi saat ini.

### Definisi Selesai PR2

- [x] Harga khusus memakai tabel/list existing; tidak ada tabel customer pricing duplikat.
- [x] Customer dengan daftar khusus otomatis memilih mode customer ketika transaksi baru dibuat/draft customer diganti.
- [x] Kasir tetap dapat memilih HJ1-HJ4 dan mode pilihan memengaruhi harga sesuai aturan di dokumen.
- [x] Harga unit tiap baris dapat diedit manual dan hanya memengaruhi transaksi saat ini.
- [x] Sumber harga dan override manual tetap benar setelah draft disimpan dan dibuka kembali.
- [x] Harga final, diskon, subtotal, total, dan invoice dihitung/dikunci di server.
- [x] HJ5 tidak ditawarkan di UI baru dan tidak dihapus dari data.
- [x] Transaksi lama tidak berubah dan tes harga terkait lulus.

## PR 3 — HJ4 sebagai Sparepart dan Pemasangan

### Tujuan dan Ketergantungan

Memecah harga HJ4 yang merupakan harga barang + pemasangan menjadi dua komponen yang terlihat dan dapat dihitung terpisah, tanpa menambah kolom lebar pada tabel cart. PR3 harus dikerjakan setelah PR2 karena memakai `price_source`, daftar harga customer, serta override harga manual per baris.

Definisi bisnis:

- `hj4 = hj1 + service_price`.
- `service_price` adalah komponen biaya pemasangan untuk sparepart itu.
- HJ4 adalah total barang + pasang; HJ4 bukan harga jasa umum dan bukan row katalog `services`.
- Katalog `services` tetap terpisah dan berisi jasa umum yang bisa dijual tanpa pembelian sparepart.

Scope PR3:

- Hanya mode sumber harga `hj4` yang otomatis membentuk komponen pemasangan dari sparepart.
- Sparepart dan pemasangan ditampilkan dalam satu kelompok visual, tetapi dipersist sebagai dua baris penjualan supaya akun pendapatan dan HPP benar.
- Qty barang dan qty pemasangan bisa berbeda; qty pemasangan nol berarti barang tidak dipasang.
- Satu tombol X di baris utama menghapus seluruh kelompok sparepart+pemasangan.
- Jasa umum dari katalog `services` tetap menjadi baris transaksi terpisah dengan tombol X sendiri.

Di luar scope:

- Mengubah definisi HJ1-HJ4 atau menghitung ulang/mengubah master impor secara massal.
- Membuat row `services` baru dari `spare_parts.service_price`.
- Membuat harga pemasangan bertingkat/customer-specific untuk HJ4. Mode `customer` dan HJ1-HJ3 adalah harga barang saja pada PR3; pemasangan hanya ditambahkan bila mode HJ4 dipilih.
- Mengubah mekanisme FIFO/COGS untuk jasa.

### Tampilan Tabel yang Disepakati

Jangan menambah kolom `Qty Pasang`/`Harga Pasang` ke semua baris. Gunakan baris turunan tepat di bawah baris barang dengan header kolom cart existing (`Item`, `Qty`, `Harga`, `Diskon`, `Subtotal`, aksi):

```text
Sparepart   Barang A                 Qty 2   Rp100.000   ...   Rp200.000   [X]
  Pasang    Pemasangan Barang A      Qty 1   Rp10.000    ...   Rp10.000
```

- Baris utama tetap berupa item sparepart dan memiliki satu tombol X di kanan.
- Baris pemasangan diberi indentasi/warna latar yang berbeda dan label `Pemasangan`; tidak memiliki tombol X.
- Kolom Qty/Harga/Subtotal yang sama dipakai ulang pada baris pemasangan, sehingga tidak membuat tabel makin lebar.
- Qty, harga unit, diskon, dan subtotal pemasangan dapat ditampilkan/edit terpisah dari sparepart.
- Saat HJ1, HJ2, HJ3, atau `customer` dipakai, baris pemasangan turunan tidak ditampilkan dan tidak ditagihkan.
- Saat HJ4 dipilih, setiap baris sparepart yang memiliki `service_price > 0` menampilkan baris pemasangan turunan. Jika biaya pasang nol, jangan membuat charge pemasangan nol di invoice.
- Baris jasa katalog biasa tetap tampil menggunakan pola baris transaksi yang sudah ada dan tetap punya X sendiri.
- Tabel harus tetap terbaca di mobile; gunakan pola responsive/horizontal overflow yang sudah dipakai halaman sales, jangan menambah kolom khusus HJ4.

### Aturan Jumlah, Harga, dan Perubahan Mode

Untuk setiap sparepart dalam mode HJ4:

1. Hitung harga unit barang dari `hj4 - service_price` dan harga pemasangan dari `service_price`; `hj4` adalah dasar total tagihan. `hj1` hanya indikator: bila berbeda dari komponen barang, tampilkan notifikasi angka tetapi tetap lanjut. Jika `hj4` kosong, gunakan fallback `hj1 + service_price` yang sudah diverifikasi di PR2 (komponen barang `hj1`, pasang `service_price`). Jika komponen barang nol/negatif atau semua harga nol, blok transaksi dengan pesan yang bisa ditindaklanjuti. Harga komponen boleh diedit manual pada transaksi ini; tombol reset mengembalikan ke nilai turunan.
2. Harga unit pemasangan dimulai dari `service_price`.
3. Qty pemasangan awal mengikuti qty sparepart saat barang pertama kali ditambahkan ke cart atau saat mode HJ4 diaktifkan.
4. Qty pemasangan adalah integer minimal `0`; qty sparepart tetap mengikuti validasi existing minimal `1`.
5. Qty pemasangan dapat diubah bebas tanpa otomatis mengubah qty sparepart. Contoh: 2 barang dan 1 pemasangan tetap valid.
6. Jika qty pemasangan `0`, barang tetap dijual, tidak ada biaya pasang, dan jangan buat sale item jasa berqty nol.
7. Harga unit pemasangan dapat diedit secara manual untuk transaksi itu saja. Gunakan validasi dan penanda manual dari PR2.
8. `subtotal` cart dan `sales.total` adalah penjumlahan komponen barang, pemasangan, dan baris jasa lain setelah diskon. Server menghitung semua total; jangan mempercayai subtotal browser.
9. Selector sumber harga `customer` memakai harga sparepart customer sebagai harga barang saja dan tidak otomatis menambahkan `service_price`. Untuk menjual dengan pemasangan bawaan per sparepart, kasir memilih HJ4. Jasa umum dapat ditambahkan terpisah dari katalog `services`.
10. Jika kasir berpindah dari HJ4 ke sumber lain, tampilkan konfirmasi bahwa semua komponen pemasangan HJ4 akan dilepas dari total. Jika dikonfirmasi, sembunyikan/hapus komponen turunan; bila dibatalkan, pertahankan HJ4. Bila HJ4 dipilih lagi, inisialisasi qty pemasangan mengikuti qty barang.

### Bentuk Data dan Persistensi

Cart browser menyimpan satu object utama untuk setiap sparepart. Komponen pemasangan menjadi property turunan, bukan item katalog mandiri yang dapat terlepas dari barang:

```text
part item:
  type = part
  id = spare_part_id
  quantity = qty barang
  price_source = hj4 (sumber di level Sale)
  installation:
    quantity = qty pasang (boleh 0)
    unit_price = service_price atau harga manual
    is_manual_price = true/false
```

- Satu klik X pada object sparepart menghapus barang dan semua data pemasangan di dalam object itu.
- Qty pasang `0` adalah cara membatalkan pemasangan tetapi mempertahankan sparepart; tidak perlu tombol X kedua.
- Row jasa dari katalog `services` tetap memakai payload `type=service` dan `service_id` seperti saat ini. Jangan samakan payload ini dengan child pemasangan.
- Pada server, simpan parent sebagai `sale_items.item_type='part'` dengan `spare_part_id`.
- Jika qty pasang lebih dari nol, simpan child sebagai `sale_items.item_type='service'`, `service_id=NULL`, dengan nama/kode snapshot seperti `Pemasangan Barang A` dan `parent_sale_item_id` mengarah ke row sparepart.
- Child pemasangan tidak boleh membuat row baru di tabel `services`; `service_id` null membedakannya dari jasa katalog.
- Tambahkan nullable self-reference `sale_items.parent_sale_item_id` dengan foreign key yang menghapus child bila parent dihapus. Pastikan perilakunya diuji di SQLite test database.
- Tambahkan nullable integer `sale_items.installation_quantity` pada parent sparepart agar pilihan qty `0` tetap tersimpan ketika draft di-reload. Nilai null berarti belum pernah dipilih/komponen tidak aktif; nilai `0` berarti kasir sengaja tidak memasang.
- Parent menyimpan harga barang final di `unit_price`; child menyimpan harga pemasangan final di `unit_price`. `is_manual_price` dari PR2 berlaku per row.
- `persistDraft()` harus menyimpan parent dan child dalam transaction database yang sama. Saat update draft, hapus/rebuild child secara aman dan jangan meninggalkan child tanpa parent.
- Saat memuat draft, identifikasi child melalui `parent_sale_item_id`, rangkai kembali ke object cart parent, lalu render sebagai baris turunan.
- Jangan memuat child pemasangan sebagai standalone item hanya karena `item_type='service'`; gunakan relasi parent untuk membedakannya dari katalog jasa.

### Akuntansi, Stok, Nota, dan Retur

- `AccountingService::recordSale()` saat ini membukukan `item_type='part'` ke akun pendapatan sparepart `41000000` dan `item_type='service'` ke akun pendapatan jasa `41100000`. Gunakan pemisahan yang sudah ada; jangan mem-posting jurnal tambahan khusus untuk pemasangan.
- `PendingSaleReconciliationService` dan HPP/FIFO hanya memproses `item_type='part'`. Pastikan child pemasangan tidak pernah mengubah stok, membuat FIFO allocation, atau menghitung HPP.
- Jasa dari tabel `services` tetap masuk akun jasa dan tidak menyentuh stok.
- Nota/print data harus menampilkan barang dan pemasangan sebagai dua baris yang jelas, termasuk qty dan subtotal masing-masing.
- Retur sparepart mengikuti FIFO existing. Retur/refund child pemasangan tidak boleh menambah/mengurangi stok; tes jalur retur karena child mempunyai `service_id=NULL` tetapi `item_type='service'`.
- `ReturnController`/laporan yang menganggap semua `item_type='service'` harus memiliki `service_id` perlu disesuaikan untuk child pemasangan. Gunakan `parent_sale_item_id` agar asal child jelas.

### Milestone PR3.0 — Audit dan Kontrak Data

- [x] Baca ulang bagian PR2 dan `REMINDER-PERBAIKAN.md`; PR2 harus selesai/lulus sebelum PR3. (PR2 selesai di commit `8ce2688`; working tree bersih saat audit. Tidak ada file `AGENTS.md` di repo/root; aturan diambil dari dokumen ini dan `REMINDER-PERBAIKAN.md`.)
- [x] Periksa `sales/create.blade.php`, JavaScript cart/rendering, `SalesController::validatedDraft()`/`persistDraft()`, migration/model `SaleItem`, `AccountingService::recordSale()`, `PendingSaleReconciliationService`, receipt/print, dan `ReturnController`. (Temuan detail di catatan handoff PR3.0 di bawah.)
- [x] Verifikasi pada data test/hasil impor bahwa `hj4 = hj1 + service_price`. HJ4 tetap jadi dasar harga jual (`hj4 - service_price` + `service_price`); `hj1` hanya indikator yang memicu notifikasi bila selisih. Blok hanya bila komponen barang nol/negatif. Jangan mengubah master data otomatis. (Terverifikasi read-only di MySQL produksi `sari_murni2`; 25 anomali ditemukan dan tidak diubah. Keputusan final 2026-12-27 — lihat handoff.)
- [x] Sepakati field migration `parent_sale_item_id` dan `installation_quantity`; jangan membuat tabel service atau tipe HJ baru. (Disepakati: self-reference FK nullable `cascadeOnDelete` + nullable integer pada parent part.)
- [x] Pastikan kontrak payload memisahkan object sparepart dengan property installation dari jasa katalog biasa. (Disepakati: `items[i].installation` hanya untuk part saat `price_source=hj4`; jasa katalog tetap `type=service` + `id=service_id`.)
- [x] Jalankan baseline `php artisan test tests/Feature/SalesTest.php`, `php artisan test tests/Feature/AccountingAndReturnsTest.php`, dan `php artisan test tests/Feature/InventoryTest.php`. (18/355, 10/188, 12/91 — total 40 tes / 634 assertion lulus; `git diff --check` OK.)

Kriteria selesai: data model, visual baris turunan, aturan X/qty nol, akun, dan perilaku retur ditentukan sebelum implementasi.

## Catatan Handoff PR3.0 — Audit dan Kontrak Data (2026-12-27)

- Audit kode: cart di `resources/views/sales/create.blade.php:305-517` masih flat (`items.push({...item, quantity, discount_percent, source_price, is_manual_price})`, `renderLines()` satu baris per item dengan 7 kolom, `draftBody()` mengirim `type/id/quantity/discount_percent/is_manual_price/unit_price`). `SalesController::validatedDraft()` (`:1124`) hanya menerima field tersebut; `persistDraft()` (`:1149`) men-delete semua item lalu membuat ulang dari payload; `draftPayload()` (`:1276`) dan `editDraft()` (`:788`) mem-flat item tanpa membedakan child. `searchCatalog()` (`:866`) mengembalikan `price` hasil resolver — untuk `hj4` itu **harga total** `hj1 + service_price`, jadi belum bisa dipakai sebagai harga barang komponen. `SaleItem` belum punya relasi parent/child. `AccountingService::recordSale()` (`:74`) mengelompokkan kredit per `item_type` (`part` → `41000000`, `service` → `41100000`), `PendingSaleReconciliationService` hanya memproses `item_type='part'`, dan `ReturnController` hanya menyentuh stok/FIFO untuk `item_type='part'` — jadi child pemasangan otomatis masuk akun jasa tanpa stok/HPP. `rawPrintData()` (`:1048`), `sales/show.blade.php:21`, dan `returns/sales_create.blade.php:21` meng-iterasi `$sale->items` secara generik; child akan tampil sebagai baris jasa biasa tanpa label pemasangan.
- Verifikasi data MySQL produksi `sari_murni2` (read-only, 3.356 sparepart): **3.121** konsisten penuh (`hj4>0`, `hj1>0`, `service_price>0`, `hj4 = hj1 + service_price`); **25** anomali dengan `hj4>0` dan `hj1=0` — 23 di antaranya punya `service_price>0` (mis. SKU `43130-KZL-N00`: hj1=0, service=25.000, hj4=59.000; `Y1542-2810S-VZR`: hj1=0, service=50.000, hj4=220.000), 2 sisanya tidak punya komponen sama sekali (`OMPX2-0,65L` hj4=62.794, `OMPX2-0,8L` hj4=62.689 dengan hj1=0 dan service=0); **15** barang `hj4=0`, `hj1>0`, `service_price=0` (fallback `hj1 + service_price = hj1` valid, tanpa biaya pasang); **195** barang semua harga nol. Catatan handoff PR2 menyebut "25 mismatch" (= 25 anomali `hj1=0`); bila 15 fallback ikut dihitung, ada 40 baris yang tidak memenuhi persamaan. Master data **tidak diubah**. **Keputusan final 2026-12-27 (disetujui pemilik aplikasi):** `hj4` tetap menjadi dasar total tagihan; komponen barang = `hj4 - service_price`, `hj1` hanya indikator. Selisih tidak memblokir. Blok hanya bila komponen barang nol/negatif.

- Aturan final HJ4 (HJ4 = otoritas total; HJ1 = indikator saja):
  | Kondisi | Perlakuan |
  |---|---|
  | `hj4 > 0` dan `service_price > 0` | barang = `hj4 - service_price`, pasang = `service_price` |
  | `hj4 = 0` | fallback `hj1 + service_price` sesuai PR2: barang = `hj1`, pasang = `service_price` (tanpa biaya pasang bila `service_price = 0`) |
  | `hj4 > 0`, `service_price = 0` | seluruh nilai menjadi harga barang, tanpa baris pemasangan |
  | Komponen barang berbeda dari `hj1` | **notifikasi angka + tetap lanjut**; `hj1` tidak mengubah total HJ4 |
  | Komponen barang `<= 0` atau semua harga nol | **diblok** dengan pesan yang jelas |
- Dampak pada 25 anomali: 23 barang (`hj1=0`, `service_price>0`) menghasilkan komponen barang positif, jadi **boleh lanjut** dengan notifikasi `HJ1 = 0` berbeda dari komponen; 2 barang (`hj1=0`, `service_price=0`) seluruh HJ4 menjadi harga barang, juga dengan notifikasi. Tidak ada yang diblok hanya karena `hj1=0`.
- Notifikasi menampilkan angka secara terang, misalnya `HJ1 0 berbeda dengan komponen barang (HJ4 59.000 − pasang 25.000 = 34.000); total tetap mengikuti HJ4`.
- Harga komponen **boleh diedit manual** untuk draft/invoice ini: gunakan mekanisme PR2 (`is_manual_price`, `source_price`, tombol `Kembalikan ke sumber harga` yang mengembalikan ke `hj4 - service_price` dan `service_price`). Manual tidak mengubah master, divalidasi server, dan tidak mengubah angka `hj4` di master.
- Aturan ini menggantikan keputusan "hentikan posting HJ4 bila mismatch" dan keputusan "pakai `hj1 + service_price` sebagai rincian" yang sebelumnya dicatat; sumber komponen kembali ke `hj4 - service_price`, dengan `hj1` sebagai indikator.
- Kontrak migration disepakati (PR3.2): satu migration baru pada `sale_items` — `parent_sale_item_id` (nullable foreignId ke `sale_items`, `cascadeOnDelete`) dan `installation_quantity` (nullable unsigned integer) pada parent `part`. Tidak membuat tabel `services` baru, tipe HJ baru, atau kolom lebar di tabel cart. `SaleItem` mendapat cast integer, relasi `parent()`/`installations()`, serta fillable field baru. `NULL` pada `installation_quantity` = komponen belum aktif; `0` = kasir sengaja tidak memasang.
- Kontrak payload disepakati (PR3.1–PR3.2): object sparepart membawa `installation: { quantity, unit_price, is_manual_price }` hanya saat `price_source=hj4`. Harga barang pada parent berasal dari `hj4 - service_price` (fallback: `hj1` bila `hj4 = 0`), harga pemasangan berasal dari `service_price`; `hj1` hanya indikator yang memicu notifikasi bila selisih. Kedua nilai komponen dapat diedit manual pada transaksi dengan `source_price` sebagai nilai reset. `searchCatalog()`/`draftPayload()`/`editDraft()` untuk part perlu mengirim nilai komponen (`hj1`, `service_price`, `hj4`, `price` = komponen barang saat hj4, dan `installation.source_price`) agar UI tidak menampilkan total HJ4 sebagai harga barang lalu menambah `service_price` dua kali. Child jasa memakai `item_type='service'`, `service_id=NULL`, `parent_sale_item_id`, serta nama/kode snapshot `Pemasangan {nama part}`. Browser tidak boleh mengirim `installation` untuk mode `customer`/HJ1-HJ3; server mengabaikan/menolaknya dan menghitung ulang semua harga serta total.
- Kontrak UI disepakati (PR3.1): baris turunan memakai 7 kolom cart yang ada, diberi indentasi/label `Pemasangan`, dan **tidak** memiliki tombol X. Hanya parent yang memakai `sale-line-remove-{lineKey}`. Qty pasang awal = qty part saat HJ4 dipilih/diaktifkan, tapi edit qty part berikutnya tidak menimpa qty pasang yang sudah diubah. Qty pasang `0` = tanpa biaya pasang, baris tetap tampil dalam mode HJ4. Pindah keluar HJ4 meminta konfirmasi sebelum melepas komponen. Selector baru: `sale-install-quantity-{lineKey}`, `sale-install-price-{lineKey}`.
- Kontrak akuntansi/retur/nota disepakati (PR3.2): `recordSale()` tidak diubah — parent masuk `41000000`, child `41100000`. `PendingSaleReconciliationService` dan FIFO/HPP tetap hanya untuk parent `part`. Retur child jasa boleh refund tanpa stok/FIFO; `ReturnController` sudah sesuai. Yang perlu disesuaikan: tiga tempat di `SalesController` (`:811`, `:1185`, `:1297`) yang mengasumsikan semua `item_type='service'` memiliki `service_id` — child perlu dikenali lewat `parent_sale_item_id` dan tidak boleh ditampilkan sebagai jasa katalog mandiri saat draft di-reload. Nota HTML dan `rawPrintData()` perlu menampilkan label `Pemasangan ...` agar dua komponen terbaca.
- Baseline PR3.0: `SalesTest.php` 18 tes / 355 assertion, `AccountingAndReturnsTest.php` 10 tes / 188 assertion, `InventoryTest.php` 12 tes / 91 assertion — semuanya lulus; `git diff --check` bersih. `AGENTS.md` tidak ditemukan di repo/root saat audit.

### Milestone PR3.1 — UI Cart HJ4

- [x] Selector `price_source=hj4` merender baris sparepart dan baris pemasangan turunan menggunakan kolom tabel existing; jangan menambah kolom khusus HJ4. (`renderInstallRow()` memakai 7 kolom yang sama.)
- [x] HJ1-HJ3/customer hanya menampilkan baris sparepart; row jasa katalog biasa selalu independen. (Baris turunan hanya dibuat saat `priceSourceSelect.value === 'hj4'`.)
- [x] Baris pemasangan memakai indent/label visual, input qty dan harga sendiri, diskon sesuai perilaku per-baris existing, serta subtotal sendiri.
- [x] Saat HJ4 dipilih, set qty pasang awal sama dengan qty sparepart. Jika qty sparepart berubah sesudahnya, jangan diam-diam menimpa qty pasang yang sudah diedit; sediakan aksi/saran untuk menyamakan bila perlu. (Tombol `Samakan qty barang` pada baris pemasangan.)
- [x] Qty pasang boleh 0. Saat 0, total pemasangan menjadi nol dan row dapat terlihat nonaktif selama mode HJ4 agar pengguna dapat menaikkan qty lagi. (Baris diberi kelas `install-muted`.)
- [x] X hanya tampil pada baris utama sparepart dan menghapus object beserta pemasangan turunan. Tidak ada X pada row pemasangan. (X parent memakai `sale-line-remove-{lineKey}`.)
- [x] Menghapus pemasangan saja dilakukan dengan qty pasang `0`; jangan menghapus sparepart.
- [x] Pindah dari HJ4 ke HJ1-HJ3/customer meminta konfirmasi sebelum melepas biaya pasang yang sudah diedit; batalkan selector change jika pengguna memilih tidak.
- [x] Tampilkan harga unit barang dari `hj4 - service_price` dan pemasangan dari `service_price`, bukan menampilkan HJ4 total sebagai harga barang sekaligus menambah service_price lagi. Bila komponen barang berbeda dari `hj1`, tampilkan notifikasi angka tetapi tetap izinkan transaksi lanjut; bila komponen barang `<= 0`, tampilkan error yang memblokir. Harga komponen dapat diedit manual dan dikembalikan ke sumbernya.
- [x] Tambahkan ID/debug selector unik, misalnya `sale-install-quantity-{lineKey}`, `sale-install-price-{lineKey}`, `sale-line-remove-{lineKey}`; pastikan hanya parent punya selector remove.
- [x] Di mobile, row turunan tetap terbaca dan tidak membuat X parent sulit ditemukan. (Memakai `table-wrap` responsive yang sudah ada; tanpa kolom baru.)

Tes UI/feature minimum (dicakup oleh `SalesHj4CartTest`, `SalesHj4PersistenceTest`, dan `SalesPerLinePriceSourceTest`):

- [x] HJ1 menampilkan barang tanpa row pemasangan.
- [x] HJ4 menampilkan row pemasangan di bawah part dan menghitung harga komponen yang benar.
- [x] Qty 2 barang dan qty 1 pasang menghasilkan subtotal barang untuk dua unit dan subtotal jasa untuk satu unit.
- [x] Qty pasang 0 menghasilkan total jasa 0 tanpa menghapus baris barang.
- [x] X parent menghapus barang dan turunannya sekaligus.
- [x] Jasa katalog biasa tetap memiliki X sendiri dan tidak terikat ke part.
- [x] Pindah dari HJ4 menampilkan konfirmasi; cancel mempertahankan row dan total, confirm melepas biaya pasang. (Konfirmasi global ini digantikan di PR3.4 oleh select sumber per baris, yang langsung menambah/melepas baris pemasangan per baris tanpa konfirmasi global.)

## Catatan Handoff PR3.1 — UI Cart HJ4 (2026-12-27)

- Implementasi: `SalesPriceResolver::hj4Components()` menghitung komponen barang/pasang tanpa mengubah `resolve()` PR2. `searchCatalog()`, `editDraft()`, dan `draftPayload()` mengirim `hj1`, `hj4`, `service_price`, `goods_unit_price`, `installation_unit_price`, `indicator_mismatch`, dan `installation`. `sales/create.blade.php` menambah `renderInstallRow()`, perhitungan total yang memasukkan komponen pemasangan, notifikasi indikator/error, reset manual, tombol samakan qty, konfirmasi pindah sumber, serta selector unik `sale-install-quantity-{lineKey}`, `sale-install-price-{lineKey}`, `sale-install-price-reset-{lineKey}`, `sale-install-match-{lineKey}`, `sale-line-remove-{lineKey}`.
- [x] Tes baru `tests/Feature/SalesHj4CartTest.php` — 7 tes / 41 assertion lulus (komponen HJ4, HJ1 tetap harga penuh, anomali `hj1=0` hanya indikator, fallback `hj4=0`, komponen nol, payload draft + view edit, keberadaan selector). Suite penuh: **114 tes / 1.372 assertion lulus**; `git diff --check` bersih.
- [x] QA browser untuk interaksi JS masih perlu dilakukan: render baris turunan, qty 2 barang / 1 pasang, qty pasang 0, X parent, jasa katalog, dan cancel/confirm perpindahan HJ4. Project tidak punya harness browser; tes feature hanya memverifikasi payload dan keberadaan selector. (Dikonfirmasi manual oleh pengguna di browser; lihat Catatan Handoff PR3.3 — tidak ada harness browser di proyek.)
- Batas milestone: `installation` sudah dikirim dari `draftBody()` tetapi belum divalidasi/disimpan server, sehingga qty/harga pemasangan yang diedit belum bertahan setelah draft di-reload. Ini menjadi pekerjaan PR3.2.

### Milestone PR3.2 — Penyimpanan dan Jurnal

- [x] Validasi server: `installation` hanya diperbolehkan pada part ketika `price_source=hj4`; qty integer `0..batas sistem`; harga komponen derived server-side kecuali harga manual tervalidasi. (`validatedDraft()` memvalidasi `installation.quantity` 0..9999, `discount_percent` 0..100, `is_manual_price`, `unit_price` 0..999999999999.99; `persistDraft()` menolak `installation` bila bukan HJ4/part.)
- [x] Hitung komponen barang dari `hj4 - service_price` (fallback `hj1` bila `hj4 = 0`) dan komponen pasang dari `service_price`; `hj4` menentukan total tagihan. Bila komponen barang berbeda dari `hj1`, kirim notifikasi ke UI bersama angka selisihnya dan tetap lanjut — `hj1` tidak mengubah total HJ4. Terima harga manual tervalidasi untuk kedua komponen dan simpan `source_price` untuk reset. Tolak transaksi bila komponen barang `<= 0` atau semua harga nol. (Komponen dikirim lagi lewat `cartItemsFor()` bersama `indicator_mismatch`; `source_price` disimpan pada `sale_items` dan dikembalikan saat reload; komponen barang `<= 0` ditolak.)
- [x] Server membuat child jasa hanya jika `installation_quantity > 0` dan `service_price`/harga manual bernilai valid. (Child `item_type='service'`, `service_id=NULL`, `parent_sale_item_id`, nama `Pemasangan {nama part}`, diskon & subtotal sendiri; harga nol tidak membuat child.)
- [x] Qty 0 tetap disimpan sebagai `sale_items.installation_quantity=0` pada parent, tetapi tidak membuat sale item jasa berqty nol.
- [x] Sumber harga selain HJ4 tidak membuat child pemasangan; jangan menerima child pemasangan buatan browser pada mode lain.
- [x] Persist parent dan child atomik di dalam transaction existing. Gagal menyimpan child harus rollback perubahan parent, total, dan semua baris draft. (Diverifikasi dengan tes injeksi kegagalan penulisan child.)
- [x] Hitung total sale sebagai penjumlahan subtotal parent part, child installation, jasa katalog, dan baris lain setelah diskon.
- [x] `recordSale()` mencatat total parent ke pendapatan part dan child ke pendapatan jasa. Karena fungsi saat ini sudah mengelompokkan `item_type`, pastikan child `service_id=NULL` tetap ikut akun `41100000`. (`AccountingService::recordSale()` tidak diubah; diverifikasi kredit `41000000` = komponen barang, `41100000` = pemasangan + jasa katalog.)
- [x] Pastikan COGS/FIFO/pending reconciliation hanya memproses parent part. Child tidak mempunyai allocation dan tidak mengubah stok. (Terverifikasi: `PendingSaleReconciliationService`, `ReturnController` tidak diubah dan diuji.)
- [x] Sesuaikan invoice show/raw print agar dua komponen tampil terpisah. (`sales/show.blade.php` menampilkan label `Pemasangan`, `returns/sales_create.blade.php` menampilkan `PEMASANGAN`, `rawPrintData()` mengirim `is_installation` + diskon.)
- [x] Sesuaikan validasi/retur untuk child jasa terkait: refund jasa boleh dicatat tanpa stok/FIFO; retur parent sparepart tetap memakai FIFO. Jasa katalog biasa tidak berubah. (Terverifikasi lewat tes retur child + parent.)

Tes minimum:

- [x] HJ4 membuat tepat satu parent `part` dan satu child `service` saat qty pasang positif.
- [x] Parent menyimpan `installation_quantity`; child memiliki `parent_sale_item_id`, `service_id=NULL`, qty/harga/subtotal yang benar.
- [x] Qty 0 menyimpan parent dengan qty instalasi 0 dan tanpa child.
- [x] HJ1-HJ3/customer tidak membuat child pemasangan.
- [x] Kegagalan pada penulisan child rollback seluruh draft update.
- [x] Jurnal kredit akun `41000000` sebesar komponen barang dan `41100000` sebesar komponen pemasangan + jasa katalog.
- [x] HPP dan FIFO hanya menghitung qty part; tidak ada allocation untuk pemasangan.
- [x] Nota menampilkan dua baris, qty, harga, dan subtotal masing-masing.
- [x] Retur pemasangan tidak menyentuh stok; retur part mengurangi/mengembalikan stok sesuai FIFO existing.

## Catatan Handoff PR3.2 — Penyimpanan dan Jurnal (2026-12-27)

- Migration `2026_12_27_000000_add_installation_fields_to_sale_items` menambah `parent_sale_item_id` (nullable self-reference FK `cascadeOnDelete`) dan `installation_quantity` (nullable unsigned integer) pada `sale_items`. **Sudah dijalankan di MySQL produksi `sari_murni2`** (`php artisan migrate --force`); kolom dan FK terverifikasi via `SHOW COLUMNS`/`information_schema`. `up()` dan `down()` juga terverifikasi di SQLite in-memory/temp (`migrate:rollback --path=...` sukses). Catatan: `migrate:rollback` penuh di SQLite menemui error `down()` bawaan migration lama `2026_11_27_000000_add_status_to_journal_entries` (index `status`), bukan bug PR3.2.
- `SaleItem`: fillable + cast integer untuk kedua kolom, relasi `parent()`/`installations()`.
- `SalesController`: `validatedDraft()` menerima `installation`; `persistDraft()` menghitung komponen barang (`hj4 - service_price`, fallback `hj1`) dan pasang (`service_price`), menolak `installation` di luar HJ4/part, menolak komponen barang `<= 0`, mempertahankan manual price lama (termasuk manual child) saat klien tidak mengirim flag, membuat child `service_id=NULL` bila `installation_quantity > 0` dan harga pasang > 0, menyimpan semuanya dalam satu `DB::transaction`. `cartItemsFor()` dipakai bersama `editDraft()` dan `draftPayload()` untuk merangkai child kembali ke `installation` pada parent dan menyembunyikan child dari daftar item mandiri. `rawPrintData()` menambah `is_installation`, `discount_percent`, `discount_amount`.
- `AccountingService::recordSale()`, `PendingSaleReconciliationService`, dan `ReturnController` **tidak diubah** — pemisahan akun `41000000`/`41100000` dan pengecualian child dari stok/FIFO sudah otomatis lewat `item_type`.
- Penyesuaian tes PR2: dua tes di `SalesPriceSourceTest` yang dulu menuntut HJ4 satu baris total diperbarui menjadi kontrak PR3.2 (parent + child, total tetap sama).
- Tes baru `tests/Feature/SalesHj4PersistenceTest.php` — **10 tes / 121 assertion lulus**. Suite penuh: **124 tes / 1.498 assertion lulus**; `git diff --check` bersih.
- Batas milestone: QA browser interaksi JS (PR3.1) dan QA manual menyeluruh masih menjadi pekerjaan PR3.3; project tidak punya harness browser.

### Milestone PR3.3 — QA dan Selesai PR3

- [x] Jalankan `php artisan test tests/Feature/SalesTest.php`. (18 tes / 355 assertion lulus)
- [x] Jalankan `php artisan test tests/Feature/AccountingAndReturnsTest.php` dan `php artisan test tests/Feature/InventoryTest.php`. (10 tes / 188 assertion + 12 tes / 91 assertion lulus)
- [x] Jalankan `php artisan test` jika waktu/lingkungan memungkinkan; laporkan kegagalan yang sudah ada secara terpisah. (130 tes / 1.555 assertion lulus, tanpa kegagalan residual)
- [x] Jalankan `git diff --check` dan tinjau migration khususnya foreign key self-reference pada SQLite dan database target. (`git diff --check` bersih; `up()`/`down()` migration PR3.2 diverifikasi di SQLite; kolom & FK terverifikasi di MySQL `sari_murni2`)
- [x] Uji manual HJ1, HJ4 qty 1/1, HJ4 qty 2/1, HJ4 qty pasang 0, edit harga pasang, hapus kelompok X, batal konfirmasi perpindahan HJ4, jasa katalog, checkout, cetak, retur jasa, dan retur sparepart. (Skenario inti tercakup feature test `SalesHj4PersistenceTest`, `SalesHj4CartTest`, `SalesPerLinePriceSourceTest`; konfirmasi perpindahan HJ4 global dihapus di PR3.4 karena sumber kini per baris; QA visual browser dikonfirmasi pengguna)
- [x] Pastikan tidak ada jasa pasang ganda, harga nol tak disengaja, stok jasa berkurang, atau HPP jasa tercatat. (Diverifikasi `SalesHj4PersistenceTest`: satu child per parent, komponen barang `<= 0` ditolak, child `service_id=NULL` tanpa FIFO/HPP)
- [x] Pastikan PR3 tidak mengubah data master impor, harga di invoice lama, atau jasa pada tabel `services`. (Tidak ada perubahan master impor/`services`; seeder 7 jasa ditambahkan terpisah di PR4.1)
- [x] QA manual skenario campur PR3.4: oli HJ4 + ban HJ1 dalam satu invoice; ganti select sumber per baris; default sumber mengikuti customer; input harga teks tervalidasi. (Diverifikasi `SalesPerLinePriceSourceTest` + konfirmasi pengguna di browser)

## Catatan Handoff PR3.3 — Penutup PR3 (2026-12-27)

- Seluruh perintah tes pada checklist dijalankan ulang dan lulus; suite penuh **130 tes / 1.555 assertion** tanpa kegagalan residual.
- Batas jujur: project tidak punya harness browser, sehingga QA interaksi JS tingkat DOM tidak dijalankan otomatis; cakupan browser berasal dari konfirmasi manual pengguna (screenshot & umpan balik) + feature test yang memverifikasi payload, selector, dan nilai yang dikirim/ disimpan.
- PR3 dinyatakan **SELESAI**.

## Catatan Handoff PR3.4 — Sumber Harga per Baris & Input Harga Ramah UX (2026-12-27)

- Alasan: satu sumber harga per transaksi tidak dapat mewakili invoice campur (mis. oli dibeli + dipasang `HJ4`, ban dibeli tanpa pasang `HJ1`). Select "Sumber harga" di atas diubah perannya menjadi **default sumber untuk barang baru** (mengikuti daftar khusus customer bila ada, selain itu HJ1), sedangkan tiap baris spare part kini punya **select sumber harga sendiri** di bawah nama item. Baris `Pemasangan` (anak) tidak punya select, dan muncul/hilang mengikuti sumber baris induknya. Tombol "Terapkan ke semua barang" sengaja dilewat agar UI tetap sederhana.
- Migration `2026_12_27_000001_add_price_source_to_sale_items` menambah `sale_items.price_source` (varchar(16), nullable). **Sudah dijalankan di MySQL produksi `sari_murni2`** (`php artisan migrate --force`) dan terverifikasi via `SHOW COLUMNS`. Baris lama dengan `price_source = NULL` jatuh kembali ke `sales.price_source` sehingga invoice lama tetap benar.
- `SalesController`: `partCatalogFields()` mengirim `prices` map (harga setiap sumber `customer|hj1..hj4`, dengan `hj4` = komponen barang) + komponen HJ4 pada katalog dan payload draft; `validatedDraft()` menerima `items.*.price_source`; `persistDraft()` menghitung harga/child per baris dari `price_source` baris itu; `cartItemsFor()` mengembalikan `price_source` tiap baris. `sales.price_source` tetap disimpan sebagai default transaksi.
- `resources/views/sales/create.blade.php`: `applyPriceSource()` dipakai saat tambah baris & ganti select per baris (harga manual tetap dipertahankan sesuai PR2.2); total/ringkasan dihitung per baris dengan **"Subtotal pemasangan"** dipisah dari "Subtotal jasa"; notifikasi indikator HJ1 per baris HJ4; semua input uang & diskon (harga satuan, harga pasang, diskon, jumlah bayar) diubah dari `type="number"` menjadi `type="text" inputmode="decimal"` agar tidak berubah saat di-scroll. Input uang memakai `formatMoneyInput()` (tampilan Indonesia `63.000`, tanpa `.00`) dan `parseMoneyInput()` (menerima `63000`, `63.000`, `63.000,50`, `63000.50`; selalu mengirim angka murni `63000` ke backend), dengan error inline bila bukan angka sah.
- Tes baru `tests/Feature/SalesPerLinePriceSourceTest.php` — **6 tes / 55 assertion lulus**. Penyesuaian label di `SalesPriceQaFlowTest`. Suite penuh: **130 tes / 1.555 assertion lulus**; `node --check` JS, uji `parseMoneyInput`/`formatMoneyInput`, dan `git diff --check` bersih.
- Batas milestone: QA browser interaksi JS dan QA manual menyeluruh tetap menjadi pekerjaan PR3.3; project tidak punya harness browser.

Definisi selesai PR3:

- [x] HJ4 terlihat sebagai kelompok dua baris dengan qty/harga/subtotal terpisah, tanpa kolom baru yang selalu memenuhi tabel.
- [x] Satu X menghapus seluruh kelompok; qty pasang 0 menghilangkan biaya pasang tanpa menghapus sparepart.
- [x] Parent part dan child service terhubung di database; child tidak menjadi item katalog palsu.
- [x] Jurnal pendapatan dan FIFO/COGS tepat; service tidak menyentuh stok.
- [x] Jasa umum tetap berfungsi terpisah dari biaya pemasangan sparepart.
- [x] Draft reload, nota, dan retur mempertahankan hubungan dan nilai dua komponen.
- [x] Tes terkait lulus atau kegagalan residual terdokumentasi.

## PR4 — Master Jasa UI

Backend CRUD jasa sudah ada (`routes/web.php:129-131`, `SalesController::storeService/updateService/destroyService`); yang belum ada hanyalah tampilan form + menu sidebar.

- [x] PR4.1 — Seeder `ServiceSeeder` (7 jasa aktif, `firstOrCreate` by `code`, dipanggil dari `DatabaseSeeder`), sudah dijalankan di MySQL `sari_murni2`.
- [x] PR4.2 — Halaman Master Jasa + menu sidebar **Master → Jasa**, form tambah/edit, nonaktifkan/hapus, memakai route yang sudah ada.

### Milestone PR4.2 — Halaman Master Jasa (2026-12-27)

- [x] Halaman daftar jasa dengan kolom kode, nama, durasi, harga, status aktif, aksi edit/hapus. (`resources/views/services/index.blade.php`)
- [x] Form tambah & edit jasa (`code`, `name`, `description`, `duration_minutes`, `price`) memanggil `services.store` / `services.update` (edit lewat dialog).
- [x] Hapus/nonaktifkan memanggil `services.destroy` (jasa dengan riwayat transaksi dinonaktifkan, bukan dihapus).
- [x] Menu sidebar **Master → Jasa** aktif di halaman ini (`services.index`).
- [x] Tes feature: tambah, edit, hapus/nonaktifkan, validasi duplikat kode, dan katalog penjualan menampilkan jasa baru. (`tests/Feature/ServiceMasterTest.php` — 7 tes / 31 assertion lulus)

## Catatan Handoff PR4 — Master Jasa (2026-12-27)

- Route baru `GET /services` → `SalesController::indexService()` (`services.index`). Redirect `storeService`, `updateService`, `destroyService` diubah dari `sales.index` ke `services.index` agar pengguna tetap berada di halaman master jasa.
- `resources/views/services/index.blade.php` mengikuti gaya `inventory/units.blade.php`: form tambah (harga & durasi memakai input teks `inputmode`, tidak berubah saat scroll), tabel daftar + status Aktif/Nonaktif, dialog edit.
- Sidebar **Master** menambah menu `Jasa` (`services.*` ikut mengaktifkan grup Master).
- Suite penuh: **137 tes / 1.586 assertion lulus**; `node --check` JS dan `git diff --check` bersih.
- Perubahan belum di-commit.
