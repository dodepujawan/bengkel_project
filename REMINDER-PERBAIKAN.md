# 🔧 REMINDER PERBAIKAN — Fitur yang Setengah Jadi

> Dibuat: 15 Des 2026 · Setelah selesai belajar alur via `mapping-aplikasi.html`, kembali ke file ini.
> Konteks lengkap: buka `mapping-aplikasi.html` → **Bagian 3 (Inventori/Stok)** dan **Bagian 5 (Gotcha #1)**.

## ⚠️ Catatan migrasi data desktop — arti kolom harga sparepart

Data sparepart dari aplikasi desktop akan diimpor dari database lokal. Perlakukan kolom harga berikut sesuai arti bisnisnya; jangan menganggap semua HJ sebagai harga yang interchangeable:

| Kolom | Arti |
|---|---|
| `purchase_price` | Harga beli / modal barang. |
| `selling_price` | Harga jual utama; nilainya sama dengan `hj1`. |
| `service_price` | Harga jasa untuk barang tersebut. Ini bukan harga beli atau harga jual sparepart. |
| `hj1` | Harga ecer. |
| `hj2` | Harga ecer tertinggi. |
| `hj3` | Harga grosir. |
| `hj4` | Harga ecer (`hj1`) ditambah harga jasa (`service_price`): `hj4 = hj1 + service_price`. |

Saat mengerjakan impor, form, perhitungan harga, atau laporan, pertahankan pemetaan ini. `hj4` mewakili total ecer + jasa, sedangkan `service_price` tetap nilai jasa tersendiri. Jangan mengubah data lokal atau menggabungkan service menjadi baris sparepart baru tanpa konfirmasi; di aplikasi desktop service memang berada di tabel sparepart. Pastikan juga nilai `selling_price` tetap sinkron dengan `hj1`.

**Data tabel `services` dari aplikasi lama juga harus dipertahankan dan diimpor.** Tabel service tetap dibutuhkan untuk transaksi jasa tanpa pembelian barang, misalnya customer hanya minta servis ringan atau membawa sparepart sendiri untuk dipasangkan di bengkel. Bedakan dengan `hj4`: `hj4` adalah harga barang + jasa pemasangan ketika customer membeli sparepart di bengkel; jika tidak membeli barang, gunakan service dari tabel `services` untuk menagihkan jasa saja. Jangan menghapus tabel/data service atau menganggap `service_price`/`hj4` menggantikan katalog service.

---

## ✅ 11 method controller yang sebelumnya hilang — sudah dilengkapi

Semua route di bawah sekarang memiliki method terkait di `app/Http/Controllers/InventoryController.php`. Tabel dipertahankan sebagai daftar perubahan dan referensi nama route.

| # | Route (baris di `routes/web.php`) | Method yang harus dibuat | Nama route |
|---|---|---|---|
| 1 | `:61` `POST /parts/{sparePart}/units` | `storeUnit` ✅ Tahap 2 | `inventory.units.store` |
| 2 | `:62` `DELETE /parts/{sparePart}/units/{unit}` | `destroyUnit` ✅ Tahap 2 | `inventory.units.destroy` |
| 3 | `:64` `POST /inventory/opening-balances/{sparePart}` | `storeOpeningBalance` ✅ Tahap 1 | `inventory.opening-balances.store` |
| 4 | `:65` `GET /stock-opname` | `opname` ✅ Tahap 1 | `inventory.opname` |
| 5 | `:66` `POST /stock-opname` | `storeOpname` ✅ Tahap 1 | `inventory.opname.store` |
| 6 | `:67` `POST /stock-opname-drafts/{draft}/process` | `processOpnameDraft` ✅ Tahap 1 | `inventory.opname-drafts.process` |
| 7 | `:68` `DELETE /stock-opname-drafts/{draft}` | `destroyOpnameDraft` ✅ Tahap 1 | `inventory.opname-drafts.destroy` |
| 8 | `:73` `POST /brands` | `storeBrand` ✅ Tahap 2 | `brands.store` |
| 9 | `:74` `PUT /brands/{brand}` | `updateBrand` ✅ Tahap 2 | `brands.update` |
| 10 | `:75` `DELETE /brands/{brand}` | `destroyBrand` ✅ Tahap 2 | `brands.destroy` |
| 11 | `:76` `PUT /settings/hj-names` | `updateHjNames` ✅ Tahap 2 | `settings.hj-names.update` |

### Progres pengerjaan bertahap

- [x] **Tahap 1 — saldo awal & stok opname (#3–#7):** halaman opname, input master barang baru/yang sudah ada, draft, proses/hapus draft, pembentukan saldo FIFO + jurnal lewat `OpeningBalanceService`, dan pemeriksaan ulang invoice pending.
- [x] `php artisan test tests/Feature/StockOpnameTest.php` — 8 tes lulus (60 assertions).
- [x] Skenario rekonsiliasi saldo awal bertahap — lulus (16 assertions).
- [!] Hitungan opname diperlakukan sebagai **jumlah fisik**; stok yang lebih rendah dari angka sistem ditolak tanpa perubahan karena jurnal/koreksi pengurangan persediaan belum tersedia.
- [x] **Tahap 2 — CRUD master pendukung (#1–#2, #8–#11):** CRUD merek, satuan per barang, penyimpanan satuan/HJ tambahan saat membuat barang, serta pengaturan nama label HJ.
- [x] `php artisan test tests/Feature/InventoryTest.php` — 12 tes lulus (91 assertions).
- [x] `php artisan test --compact` — seluruh 59 tes lulus (904 assertions).
- [ ] Validasi manual di browser belum dilakukan.
- [x] Perbarui `mapping-aplikasi.html`: hapus keterangan 11 method hilang dan sinkronkan tabel routing serta penjelasan alur.

## 🚨 Temuan Tambahan (15 Des) — prioritas fitur ini NAIK

Saat praktik Latihan 5 ditemukan: **pembelian TIDAK bisa menyelamatkan nota PENDING** untuk barang yang tidak pernah didaftarkan (`fifo_opening_confirmed = false`). Dua penolak di `PendingSaleReconciliationService::reconcile()`:

1. **Baris 62**: `! $part->fifo_opening_confirmed` → tolak. Flag ini HANYA disetel oleh setup saldo awal (`AccountingController:262`) dan `OpeningBalanceService:84` — `PurchaseController@post` **tidak** menyetelnya.
2. **Baris 64 + `consume($id,$qty,$itemId,$sale->finished_at)`**: layer difilter `effective_at <= finished_at` — batch yang lahir SETELAH nota selesai tak terlihat (larangan "makan waktu ke belakang").

Konsekuensi: di database latihan, **semua penjualan busi PENDING selamanya** (24 stok fisik tanpa kartu modal tidak tertolong lewat pembelian). Fitur saldo awal/opname yang hilang ini bukan kosmetik — dia satu-satunya pintu registrasi stok lama. **Utamakan mengerjakan method #3–#7 (opname & opening balance) sebelum brand/unit.**

## ✅ Yang SUDAH ada (tinggal disambungkan — mayoritas hanya "pembungkus tipis")

- **Service jantungnya**: `app/Services/OpeningBalanceService.php` — `record(SparePart $part, int $additionalQuantity, string|float $unitCost, int $userId)`
  → mencari stok tanpa layer, melahirkan layer `staged_opening`, set `fifo_opening_confirmed`, posting jurnal `OPEN-{sku}` (D 12000000 / K 39000000).
- **Model**: `StockOpnameDraft`, `Brand`, `SparePartUnit`, `MasterUnit` (semua ada di `app/Models/`).
- **View**: `resources/views/inventory/opname.blade.php` (halaman opname ramah tablet; referensi route di dalamnya = daftar di atas).
- **Migrasi**: `stock_opname_drafts` (kolom `status` + `lines` JSON), `brands`, `spare_part_units` (hj1–hj5 per satuan).
- **Test yang menunggu hijau**: `tests/Feature/StockOpnameTest.php` — jalankan `php artisan test --filter=StockOpnameTest` untuk lihat ekspektasi perilakunya.

## 📝 Pola penulisan (ikuti gaya project)

- Bungkus penulisan data dalam `DB::transaction(...)` + `lockForUpdate()` (lihat contoh: `InventoryController@store`, `ReturnController@storeSale`).
- Validasi pakai `$request->validate([...])` gaya project, error Indonesia via `ValidationException::withMessages`.
- Pembuatan layer STOK LAMA **jangan tulis manual** — panggil `app(OpeningBalanceService::class)->record(...)` (sudah menangani layer + jurnal + guard).
- Nomor/master baru (`brands`, `units`) cukup CRUD biasa mengikuti pola `CategoryController`.
- Setelah selesai: **hapus 11 baris gotcha #1 di `mapping-aplikasi.html`** (Bagian 3 & 5) dan update tabel routing-nya.

## 🎯 Definisi SELESAI

- [x] `php artisan test --filter=StockOpnameTest` → hijau semua
- [x] `php artisan test` → tidak ada regresi
- [ ] Buka `/stock-opname` dan `/inventory/units` di browser → tidak ada error
- [ ] Halaman Stok Opname bisa: scan SKU → isi jumlah + harga pokok → simpan draft → process → layer muncul + jurnal `OPEN-*` tercatat
- [ ] Skenario Latihan 5 yang "penumpang gelap" (stok tanpa kartu modal) bisa diselesaikan lewat UI, bukan hanya lewat pembelian

## 🧭 Peta konsep yang wajib dipahami dulu (sudah dibahas di mapping)

- Dua kartu per barang: **fisik** (`spare_parts.stock`, `stock_movements`) vs **modal** (`inventory_cost_layers`, `sale_item_fifo_allocations`) — gotcha #3.
- Dua pintu lahirnya kartu modal: **saldo awal** (`opening`/`staged_opening`) dan **pembelian** (`purchase`).
- Fitur ini adalah pintu #1 yang tertinggal: tanpa dia, stok lama tanpa kartu = nota PENDING selamanya (dialami sendiri di Latihan 5).

---

## 🚀 MILESTONE BERIKUTNYA: Direct Print QZ Tray (raw ESC/POS) — nota penjualan

> **STATUS 20 Des:** langkah 2–5 & 7 sudah DIBANGUN (routes `/qz/certificate`, `/qz/signature`,
> `/sales/{sale}/print-data` + tombol "Cetak Dot Matrix (QZ)" di `sales/show`). Pasangan sertifikat
> sendiri sudah digenerate (`storage/app/qz/`, CN "FinLedger Workshop", fingerprint SHA1
> `CE:6B:5E:34:43:55:92:C3:CE:7F:B3:3C:77:E4:A5:70:65:C0:0F:E9`) — key demo publik sudah
> DIGANTI, dan private key dipindah dari `public/qztray/` (dulu bisa diunduh siapa saja!)
> ke `storage/app/qz/`. Yang tersisa: langkah 6 (vendor qz-tray.js lokal), 8 (dialog trust
> pertama di PC kasir → Allow), dan 9 (uji cetak).

> Kerjakan SETELAH daftar perbaikan di atas selesai. Struk = teks mentah + kode kontrol
> ESC/POS dikirim via aplikasi QZ Tray yang terpasang di PC kasir (WebSocket localhost:8181).
> Bukan HTML/PDF — thermal printer mencetak presisi 58/80mm dan bisa kick laci.

### Checklist implementasi

- [ ] **1. QZ Tray di PC kasir** — install (bawa JRE sendiri, tidak perlu install Java terpisah), printer thermal tersambung & terdeteksi di daftar printer QZ
- [ ] **2. Jalur BER-KEY (profesional, gratis)** — buat pasangan kunci sendiri:
  ```bash
  openssl req -x509 -newkey rsa:2048 -sha256 -nodes -days 3650 \
    -keyout storage/app/qz/qz-private-key.pem -out storage/app/qz/qz-certificate.pem \
    -subj "/CN=FinLedger Workshop/O=Bengkel"
  ```
  Tambahkan `storage/app/qz/*.pem` ke `.gitignore` (private key TIDAK BOLEH ke repository).
- [ ] **3. Dua endpoint keamanan** di `routes/web.php` (grup auth):
  - `GET /qz/cert` → kembalikan isi `qz-certificate.pem` (text/plain)
  - `POST /qz/sign` → `openssl_sign($request->getContent(), $sig, $key, OPENSSL_ALGO_SHA256)` → return `base64_encode($sig)`
- [ ] **4. Endpoint payload struk**: `GET /sales/{sale}/print-raw` → `SalesController@printRaw`
  → `response(view('sales.print-raw', [...]), 200, ['Content-Type' => 'text/plain'])`
  Data: $sale + items + payments + user (kasir). Nota PENDING tetap boleh dicetak.
- [ ] **5. View payload** `resources/views/sales/print-raw.blade.php` — **murni teks, tanpa layout HTML**:
  - Lebar 32 karakter (58mm) / 42 (80mm), nominal `number_format($x, 0, ',', '.')`, `str_pad` rata kanan
  - ESC/POS minimal: `\x1B\x40` init · `\x1B\x21\x30` header besar+bold · `\x1B\x21\x00` normal · `\x1D\x56\x42\x00` potong · opsional `\x1B\x70\x00\x19\xFA` buka laci
  - Isi: nama bengkel (header), no JL, tanggal, customer, per item (nama wrap 2 baris bila panjang, qty×harga, diskon, subtotal), TOTAL, metode, dibayar, kembalian/sisa piutang, kasir, footer
- [ ] **6. Skrip QZ vendor lokal** — unduh `qz-tray.min.js` ke `public/js/` (BUKAN CDN: kasir harus tetap bisa mencetak saat internet mati). Views project ini tidak pakai Vite.
- [ ] **7. Tombol + JS** di `resources/views/sales/show.blade.php` (bar `.actions`, samping "Cetak nota"):
  ```js
  qz.security.setCertificatePromise((res, rej) => fetch('/qz/cert').then(r => r.text()).then(res, rej));
  qz.security.setSignaturePromise((toSign) => (res, rej) =>
    fetch('/qz/sign', { method: 'POST', body: toSign }).then(r => r.text()).then(res, rej));
  await qz.websocket.connect();
  const config = qz.configs.create(namaPrinter);          // dari dropdown, disimpan localStorage
  const payload = await fetch('/sales/{id}/print-raw').then(r => r.text());
  await qz.print(config, [{ type: 'raw', format: 'command', data: payload }]);
  ```
  + dropdown `qz.printers.find()` → pilih printer sekali → `localStorage`.
- [ ] **8. Pertemuan pertama** — saat connect pertama, QZ Tray menampilkan dialog percayai sertifikat → Allow (sekali, centang remember).
- [ ] **9. Uji**: printer 58mm → 80mm; struk panjang (multi item + diskon); nota PENDING; posisi kertas terpotong rapi.

### Catatan desain yang sudah diputuskan

- Mode: **raw**, bukan HTML/PDF. Isi struk dibentuk **di server** (payload text/plain), JS hanya meneruskan.
- Keamanan: jalur **ber-key** sejak awal (self-signed, gratis — bukan beli CA). Dialog "Allow" pertama = momen import sertifikat.
- Gaya kode: view standalone + Vanilla JS + fetch (tanpa Vite/Alpine), konsisten dengan codebase.
- ⚠️ **VERSI HARUS SAMA**: qz-tray.js (halaman) dan aplikasi QZ Tray (Windows) wajib versi sama. Kasus nyata 20 Des: QZ Tray **2.3.0** terpasang, halaman memuat qz-tray.js **2.2.5** (CDN) → Java menghitung ulang hash dengan cara 2.3.0, JS menandatangani cara 2.2.5 → **"Invalid Signature" di setiap request** walau sertifikat sudah trusted. Fix: vendor `public/js/qz-tray.js` = versi 2.3.0 (sudah dilakukan) — saat upgrade QZ Tray, selalu ganti qz-tray.js dari release yang sama.

---

## 🗒️ Lampiran: jebakan lain yang perlu diwaspadai saat memperbaiki

Ringkas dari `mapping-aplikasi.html` Bagian 5 (baca detailnya di sana):

1. Kode COA 8-digit hardcoded di banyak tempat — jangan ganti kode di DB tanpa menyentuh kode PHP.
2. `selling_price` selalu ditimpa `hj1` saat simpan part.
3. Stok vs layer FIFO bisa divergen → invoice PENDING (`/sales/pending-stock`).
4. PPN 11% konstanta `PPN_RATE` di `PurchaseController`.
5. Edit draft = hapus & buat ulang item (ID `sale_items` berubah).
6. Jurnal UNIQUE(`source_type`,`source_id`); hapus bukti AR/BH = hapus jurnal + payment.
7. `sale_payments` tunai = total (kembalian tidak dicatat).
8. `accounting_settings` singleton — gate semua posting.
9. Tidak ada role/permission.
10. View pakai CSS inline + Vanilla JS `fetch()` — build Vite/Tailwind tidak dipakai views.
11. DB aktif = MySQL `sari_murni` (bukan sqlite).
12. Nomor dokumen (JL/PB/RJ/RB/AR/BH) dari tabel sequence — tidak dipakai ulang walau draft dihapus.
