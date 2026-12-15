# 📖 Kitab Urutan Membangun — Aplikasi Kasir + Akuntansi Bengkel

> Untuk pemula. Ini "resep masak"-nya: **apa yang disiapkan dulu, lalu apa** — sampai aplikasinya jadi utuh.
> Contoh nyata setiap langkah mengacu ke aplikasi temanmu (FinLedger Workshop) — jadi kamu bisa melihat "versi jadi"-nya sambil membaca resep.
> Baca berpasangan dengan `mapping-aplikasi.html` (peta aplikasi) dan `REMINDER-PERBAIKAN.md` (daftar perbaikan).

---

## Aturan Emas dulu (yang berlaku di SEMUA langkah)

1. **Master dulu → transaksi kemudian → koreksi → laporan terakhir.**
   Laporan itu cuma *pembaca* jurnal — jadi dia selalu paling akhir dibuat, tidak pernah duluan.
2. **Satu transaksi jual = minimal 3 tabel**: tabel **induk** (nota), tabel **anak** (baris barang), tabel **pembayaran**. Pola ini berulang untuk beli, jual, retur — hafalkan sekali, pakai selamanya.
3. **Dua kartu per barang sejak hari pertama**: kartu **fisik** (berapa pcs) dan kartu **modal** (harganya berapa). Menyatukan mereka = dosa desain yang mahal (dibuktikan di Latihan 5).
4. **Draft dulu, posting kemudian.** Draft = keranjang (aman diutak-atik); posting = momen stok & jurnal bergerak.
5. **Jurnal cuma lewat SATU pintu** (satu class service). Semua controller menyuruh service itu menulis — jangan pernah tiap controller menulis jurnal sendiri-sendiri.
6. **Uang dihitung dalam sen (integer)**, bukan pecahan desimal. `round(x * 100)`.

---

## FASE 0 — Fondasi (yang lain bergantung padanya)

### 0.1 Login / User
| Siapkan | Kolom inti |
|---|---|
| `users` | id, name, email, password |

**Kenapa duluan:** hampir semua tabel transaksi punya `user_id` ("siapa yang mencatat") — tanpa user, transaksi tak bisa dibuat.

### 0.2 Master referensi (tabel "kamus")
| Siapkan | Kolom inti |
|---|---|
| `categories` | id, name (unik) |
| `suppliers` | id, name, phone, email, address |
| `customers` | id, code, name, phone, vehicle_plate…, price_list_id |
| `master_units`, `brands` | id, name |

**Kenapa duluan:** barang butuh kategori/supplier/satuan; nota butuh customer. Ini tabel "kamus" — tidak ada logika rumit, CRUD biasa.
> 🔎 Di aplikasi temanmu: `CategoryController`, `SupplierController`, `CustomerController`, `PriceListController`.

### 0.3 Master barang & jasa
| Siapkan | Kolom inti |
|---|---|
| `spare_parts` | id, **sku (unik)**, name, unit, `stock`, minimum_stock, purchase_price, selling_price, hj1–hj5, category_id, supplier_id, brand_id |
| `services` | id, **code (unik)**, name, price, is_active |

**Catatan pemula:** `stock` di sini baru "angka". Belum ada kartu riwayat, belum ada modal — itu Fase 1 & 3.
> 🔎 Di aplikasi temanmu: `InventoryController@store`, `SalesController@storeService`.

---

## FASE 1 — Kartu Fisik Stok (belum uang dulu)

### 1.1 Kartu mutasi
| Siapkan | Kolom inti |
|---|---|
| `stock_movements` | id, spare_part_id, **type** (masuk/keluar/opname), quantity, **stock_before, stock_after**, reference, notes |

**Kenapa:** kalau stok cuma angka di `spare_parts.stock`, tidak ada yang bisa ditanyakan "kenapa berubah?". Kartu mutasi = CCTV gudang. Tiap perubahan stok WAJIB menulis baris di sini.
**Jebakan yang harus kamu hindari sejak sekarang:** mutasi manual yang cuma mengubah angka tanpa kartu modal akan bikin dua catatan tidak seirama (kasus busi di Latihan 5).
> 🔎 `InventoryController@storeMovement` — perhatikan dia menulis `stock_before/after` dengan `lockForUpdate`.

---

## FASE 2 — Kerangka Uang (buku yang masih kosong)

### 2.1 Kamis: Chart of Accounts (daftar kantong)
| Siapkan | Kolom inti |
|---|---|
| `chart_of_accounts` | id, **code (unik)**, name, type (asset/liability/equity/revenue/expense), **normal_balance**, is_group, is_active, parent_id |

**Tips:** mulai dari ±15 kantong sistem yang sudah terbukti (lihat tabel COA di mapping Bagian 2) — jangan berimprovisasi kode.

### 2.2 Jurnal (mesin pencatat)
| Siapkan | Kolom inti |
|---|---|
| `journal_entries` | id, entry_date, reference, **source_type + source_id (UNIQUE berpasangan)**, status, user_id |
| `journal_lines` | id, journal_entry_id, account_id, **debit**, **credit** |

**Aturan yang dijaga service:** tiap jurnal ≥ 2 baris, total debit = total kredit, hanya akun detail yang aktif.
**Kenapa satu pintu:** nanti ada belasan jenis kejadian yang menulis jurnal — kalau masing-masing menulis sendiri, "genap" dijamin rusak.
> 🔎 `AccountingService::post()` — baca 40 baris ini berkali-kali sampai hafal, itu jantung semuanya.

### 2.3 Gerbang: accounting_settings (singleton)
| Siapkan | Kolom inti |
|---|---|
| `accounting_settings` | id=1, start_date, initialized_at, user_id |

**Kenapa:** tanggal "hari nol" pembukuan. Semua posting ditolak sebelum baris ini ada — dan hanya boleh dibuat sekali.

### 2.4 Setup saldo awal (potret hari nol)
**Isi:** kas, bank, piutang, utang, dan **nilai stok yang sudah ada di rak** (stok × harga modal) → jurnal `SALDO-AWAL`, + lahirkan layer FIFO pembuka.
**Jangan lewatkan stok!** (kasus busi = pelajaran Latihan 5.)
> 🔎 `AccountingController@storeOpeningBalances` + `AccountingService` + layer `opening`.

---

## FASE 3 — Transaksi pertama: PEMBELIAN (bukan penjualan!)

**Kenapa beli dulu?** Karena barang yang ada di rak harus punya **sumber dana** sebelum boleh keluar. Beli = pintu yang sekaligus mengisi kartu fisik DAN kartu modal. Penjualan tanpa pembelian/saldo awal = barang tanpa asal-usul = langsung tersandung PENDING.

### 3.1 Nota pembelian (draft)
| Siapkan | Kolom inti |
|---|---|
| `purchases` | id, **number** (PB·seq), status draft, supplier_id, tax_mode/rate/amount, subtotal, total, paid, posted_at, user_id |
| `purchase_items` | id, purchase_id, spare_part_id, sku, name (salinan!), quantity, **unit_cost**, discount_percent/amount, subtotal |
| `purchase_number_sequences` | year, last_number |

### 3.2 Posting pembelian — saat semua bergerak
| Kejadian | Menulis ke |
|---|---|
| Faktur jadi `posted` | `purchases.status/posted_at` |
| Barang masuk + kartu modal lahir | `inventory_cost_layers` (`source_type='purchase'`, sisa qty & nilai) + `spare_parts.stock` += + `stock_movements 'masuk'` |
| Bayar | `purchase_payments` (method, amount, paid_at) |
| Jurnal | D 12000000 (+D 13000000 PPN) \| K Kas/Bank/Utang |

**Ini pola "beli": satu aksi = 6 tabel.** Hafalkan daftarnya — versi lengkap ada di mapping Bagian 7 kartu 🛒.
> 🔎 `PurchaseController@post` — controller terpadat kedua setelah Sales.

---

## FASE 4 — PENJUALAN (POS)

### 4.1 Nota penjualan (draft + autosave)
| Siapkan | Kolom inti |
|---|---|
| `sales` | id, **number** (JL·seq), status, payment_status, **stock_status**, customer_id/customer_name, payment_method, total/paid/change, finished_at |
| `sale_items` | id, sale_id, **item_type** (part/service), service_id/spare_part_id, code, name, quantity, unit_price, discount_percent/amount, subtotal, **cost_total** |
| `sales_number_sequences` | year, last_number |

**Pola penting:** harga TIDAK dikirim dari browser — server menghitung (tingkat HJ → price list → default). Draft di-autosave (debounce), belum menyentuh stok/jurnal.
> 🔎 `SalesController@storeDraft/updateDraft` + `sales/create.blade.php` ( Vanilla JS + fetch).

### 4.2 Finish (jualan jadi)
| Kejadian | Menulis ke |
|---|---|
| Validasi bayar (tunai ≥ total; non-tunai == total; kredit ≤ total) | `sales.status='finished'`, `payment_status`, `stock_status='PENDING'` dulu! |
| Pembayaran | `sale_payments` |
| Pendapatan | jurnal `sale`: D Kas/Bank (+D 11200000 bila kredit) \| K 41000000 + K 41100000 |

### 4.3 Rekonsiliasi stok & HPP (FIFO)
| Kejadian | Menulis ke |
|---|---|
| Ambil layer tertua (yang lahir sebelum tanggal nota!) | `inventory_cost_layers` berkurang, `sale_item_fifo_allocations` (siapa makan batch mana), `sale_items.cost_total`, `spare_parts.stock` −=, `stock_movements 'keluar'` |
| HPP | jurnal `sale_cogs`: D 51000000 \| K 12000000 |
| Kalau layer tidak cukup / barang tak terdaftar | nota tetap PENDING → antrean `/sales/pending-stock` |

**Dua guard yang bikin PENDING** (pelajaran Latihan 5): `fifo_opening_confirmed` harus true, dan layer harus lahir SEBELUM tanggal nota.

### 4.4 Piutang
| Siapkan | Kolom inti |
|---|---|
| `receivable_receipts` + `_items` | number (AR·seq), method, status, bank_account_code, total, paid_at |
| `sale_payments.receivable_receipt_id` | mengikat pembayaran ke bukti |

> 🔎 `SalesController@storeReceivableReceipt` + `receivables` pages.

---

## FASE 5 — Koreksi (retur & penyesuaian)

### 5.1 Retur penjualan — butuh WARISAN dari 4.3
| Siapkan | Kolom inti |
|---|---|
| `sales_returns` | number (RJ·seq), sale_id, return_date, settlement_method (cash/receivable), total |
| `sales_return_items` | sales_return_id, sale_item_id, quantity, amount, **cost_total (modal asli!)** |
| `sales_return_fifo_allocations` | salinan alokasi asli yang dibalik |

**Kenapa butuh alokasi:** retur harus tahu modal asli unit yang kembali — hanya `allocations` yang mencatatnya. Karena itu alokasi dibuat sejak fase 4.3, bukan setelah retur.
**Jurnal:** D 41900000 \| K Kas/Piutang + D 12000000 \| K 51000000 (empat baris, cermin dari penjualan).

### 5.2 Retur pembelian
Sama polanya terbalik: `purchase_returns` + `_items`, layer pembelian sumber berkurang, jurnal D 21000000/11300000 \| K 12000000 (+13000000).

### 5.3 Biaya operasional & jurnal penyesuaian
`operating_expenses` (→ jurnal `expense`), `journal_entries source_type='adjustment'` (draft → posted).

---

## FASE 6 — LAPORAN (terakhir, karena cuma membaca)

| Laporan | Sumber datanya |
|---|---|
| Buku besar / Neraca saldo | `journal_lines` (posted) + `chart_of_accounts.normal_balance` — tiga kolom = tiga filter tanggal |
| Laba rugi | pendapatan − retur − HPP − beban |
| Neraca | Aset = Utang + Modal awal + Laba berjalan |

**Tidak ada satu pun angka yang diketik manual untuk laporan.** Kalau kamu menemukan perlu mengetik angka ke laporan, berarti desainnya keliru.
> 🔎 `AccountingController@trialBalance` — satu query CASE WHEN, hasil = neraca saldo.

---

## Ringkasan urutan ngoding (checklist)

- [ ] 1. Login/user
- [ ] 2. Master: kategori, supplier, customer, satuan, merek
- [ ] 3. Master barang + jasa
- [ ] 4. `stock_movements` (kartu fisik) + mutasi manual
- [ ] 5. COA + `journal_entries/lines` + `AccountingService::post` + `accounting_settings`
- [ ] 6. Setup saldo awal (jangan lewatkan stok!)
- [ ] 7. Pembelian: draft → post (layer + stok + jurnal)
- [ ] 8. Penjualan: draft → finish (jurnal pendapatan) → rekonsiliasi FIFO (HPP + stok)
- [ ] 9. Piutang: bukti AR + pelunasan
- [ ] 10. Retur jual & beli (butuh alokasi FIFO dari langkah 8)
- [ ] 11. BOP + jurnal penyesuaian
- [ ] 12. Laporan: buku besar → neraca saldo → laba rugi → neraca
- [ ] 13. Hutang: bukti BH + pelunasan (bisa digabung ke langkah 9)

## Tabel "jebakan pemula" (yang kupelajari cara halusnya)

| Jebakan | Obatnya |
|---|---|
| Stok ada tapi tanpa kartu modal → nota PENDING selamanya | Setiap stok WAJIB lahir lewat saldo awal ATAU pembelian |
| Mutasi manual tanpa kartu modal | Larang, atau buat ia juga melahirkan layer |
| Menulis jurnal langsung di controller | Satu pintu: service `post()` yang memvalidasi |
| Harga dihitung di browser | Selalu hitung ulang di server |
| Angka pakai desimal/float | Integer sen + helper `cents()/money()` |
| Hapus data yang sudah bersejarah | Guard: blokir hapus, sediakan retur/nonaktifkan |
| Laporan dibuat duluan | Terakhir — dia hanya pembaca jurnal |

---

*Penutup: aplikasi temanmu = resep di atas yang sudah jadi. Urutan bacamu kini lengkap: `URUTAN-MEMBANGUN.md` (resep) → praktik via mapping Bagian 6 → `mapping-aplikasi.html` (peta kode aslinya) → `REMINDER-PERBAIKAN.md` (pekerjaan menunggu).*
