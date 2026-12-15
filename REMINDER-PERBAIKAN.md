# 🔧 REMINDER PERBAIKAN — Fitur yang Setengah Jadi

> Dibuat: 15 Des 2026 · Setelah selesai belajar alur via `mapping-aplikasi.html`, kembali ke file ini.
> Konteks lengkap: buka `mapping-aplikasi.html` → **Bagian 3 (Inventori/Stok)** dan **Bagian 5 (Gotcha #1)**.

---

## ❗ Masalah Inti: 11 method controller HILANG

`routes/web.php` memanggil 11 method yang **tidak ada** di `app/Http/Controllers/InventoryController.php`
→ semua URL di bawah **error fatal** saat dibuka (diverifikasi via reflection, 12 Des 2026).

| # | Route (baris di `routes/web.php`) | Method yang harus dibuat | Nama route |
|---|---|---|---|
| 1 | `:61` `POST /parts/{sparePart}/units` | `storeUnit` | `inventory.units.store` |
| 2 | `:62` `DELETE /parts/{sparePart}/units/{unit}` | `destroyUnit` | `inventory.units.destroy` |
| 3 | `:64` `POST /inventory/opening-balances/{sparePart}` | `storeOpeningBalance` | `inventory.opening-balances.store` |
| 4 | `:65` `GET /stock-opname` | `opname` | `inventory.opname` |
| 5 | `:66` `POST /stock-opname` | `storeOpname` | `inventory.opname.store` |
| 6 | `:67` `POST /stock-opname-drafts/{draft}/process` | `processOpnameDraft` | `inventory.opname-drafts.process` |
| 7 | `:68` `DELETE /stock-opname-drafts/{draft}` | `destroyOpnameDraft` | `inventory.opname-drafts.destroy` |
| 8 | `:73` `POST /brands` | `storeBrand` | `brands.store` |
| 9 | `:74` `PUT /brands/{brand}` | `updateBrand` | `brands.update` |
| 10 | `:75` `DELETE /brands/{brand}` | `destroyBrand` | `brands.destroy` |
| 11 | `:76` `PUT /settings/hj-names` | `updateHjNames` | `settings.hj-names.update` |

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

- [ ] `php artisan test --filter=StockOpnameTest` → hijau semua
- [ ] `php artisan test` → tidak ada regresi
- [ ] Buka `/stock-opname` dan `/inventory/units` di browser → tidak ada error
- [ ] Halaman Stok Opname bisa: scan SKU → isi jumlah + harga pokok → simpan draft → process → layer muncul + jurnal `OPEN-*` tercatat
- [ ] Skenario Latihan 5 yang "penumpang gelap" (stok tanpa kartu modal) bisa diselesaikan lewat UI, bukan hanya lewat pembelian

## 🧭 Peta konsep yang wajib dipahami dulu (sudah dibahas di mapping)

- Dua kartu per barang: **fisik** (`spare_parts.stock`, `stock_movements`) vs **modal** (`inventory_cost_layers`, `sale_item_fifo_allocations`) — gotcha #3.
- Dua pintu lahirnya kartu modal: **saldo awal** (`opening`/`staged_opening`) dan **pembelian** (`purchase`).
- Fitur ini adalah pintu #1 yang tertinggal: tanpa dia, stok lama tanpa kartu = nota PENDING selamanya (dialami sendiri di Latihan 5).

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
