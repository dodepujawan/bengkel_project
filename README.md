# FinLedger Workshop

Aplikasi manajemen bengkel berbasis **Laravel 12** untuk mengelola persediaan spare part, penjualan, pembelian, hutang/piutang, dan pembukuan (akuntansi) dalam satu tempat.

## Daftar Isi

- [Fitur](#fitur)
- [Persyaratan](#persyaratan)
- [Instalasi](#instalasi)
- [Akun awal](#akun-awal)
- [Alur penggunaan](#alur-penggunaan)
- [Struktur proyek](#struktur-proyek)
- [Pengujian](#pengujian)
- [Lisensi](#lisensi)

## Fitur

### Inventori (Spare Part)

- Dashboard ringkasan: jumlah barang, total unit, nilai persediaan, dan peringatan stok minimum.
- CRUD spare part dengan SKU, kategori, merek, pemasok, kecocokan kendaraan, lokasi, harga beli & jual, serta gambar produk.
- Satuan penjualan tambahan per spare part dengan konversi isi (mis. 1 box = 12 pcs).
- Pencatatan barang masuk, barang keluar, dan penyesuaian stok (opname) beserta riwayat mutasi.
- Validasi agar stok tidak dapat menjadi negatif.
- Pencarian dan filter berdasarkan kategori atau stok menipis.
- Halaman **Stok Opname** yang ramah tablet/HP untuk input saldo awal bertahap sambil berkeliling gudang: scan/ketik SKU, tambah master baru + komponen (kategori, merek, satuan, pemasok) langsung dari halaman, lalu simpan sebagai saldo awal (FIFO + jurnal).

### Penjualan (POS)

- Nomor invoice urut tahunan dengan awalan `JL`.
- Transaksi gabungan jasa + spare part, draft otomatis, dan diskon per baris.
- Cetak nota langsung lewat QZ Tray pada halaman detail penjualan, selain cetak PDF/browser yang sudah tersedia.
- Pembayaran tunai/transfer/kredit; piutang dapat dibayar bertahap.
- Rekap dan kartu piutang per customer.
- Pemotongan stok berbasis FIFO; transaksi langsung selesai (`POSTED`) bila stok dan layer cukup, jika tidak tetap draft tanpa pembayaran/jurnal.
- Retur penjualan parsial dari invoice.

### Pembelian & Hutang

- Pembelian dari supplier dengan nomor urut tahunan, pencarian SKU/nama via modal, navigasi item dengan Enter, diskon per item, dan draft.
- Pembayaran tunai/transfer/kredit; stok diterima saat posting; invoice.
- Menu Hutang: rekap periode, kartu hutang per supplier, dan pembayaran hutang (draft, posting bukti, alokasi faktur, jurnal).
- Retur pembelian parsial.

### Akuntansi

- Chart of Account (COA) hierarkis: akun induk + akun detail dengan kode numerik 8 digit.
- Jurnal otomatis untuk penjualan, HPP FIFO, pembelian, hutang/piutang, PPN, dan retur.
- Laporan: neraca, laba-rugi, buku besar per akun, dan neraca saldo.
- Setup saldo awal (kas/bank/piutang/utang/HPP persediaan).

### Master Data Lainnya

- Kategori, merek, pemasok (supplier), customer, daftar harga (price list), dan jasa (service).
- Login pengguna untuk melindungi dashboard dan perubahan data.

## Persyaratan

- PHP 8.2+
- Composer
- Ekstensi SQLite untuk PHP (bawaan sebagian besar instalasi PHP)

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`. Data contoh dapat ditambahkan lagi secara aman dengan `php artisan db:seed`.

> Tips: untuk pengembangan, jalankan `composer dev` agar server, antrean, log, dan Vite berjalan bersamaan. Untuk produksi, bangun aset dengan `npm install && npm run build` (atau `composer setup`).

## Akun awal

Seeder membuat akun lokal berikut:

| Email                | Kata sandi |
|----------------------|------------|
| `admin@bengkel.test` | `password` |

Ubah kredensial ini sebelum aplikasi dipublikasikan. Anda dapat menimpa nilainya lewat `BENGKEL_ADMIN_EMAIL` dan `BENGKEL_ADMIN_PASSWORD` di `.env` sebelum menjalankan seeder.

## Alur penggunaan

1. **Login** menggunakan akun di atas.
2. **Atur saldo awal** — buka *Keuangan / COA → Atur saldo awal*. Masukkan tanggal mulai dan saldo kas/bank/piutang/utang. Saldo awal persediaan **hanya untuk stok lama sebelum tanggal mulai pembukuan**; kiriman supplier selalu dicatat lewat *Pembelian* (boleh diposting sebelum saldo awal, layer pembelian langsung dipakai sales). Transaksi sebelum tanggal mulai tidak dibuatkan jurnal otomatis; retur hanya tersedia untuk transaksi yang diposting setelah akuntansi dimulai.
3. **Input stok lama / stok opname** — gunakan *Keuangan / COA → Atur saldo awal* (batch) atau *Transaksi → Stok opname* untuk mencatat stok lama yang belum tercatat. Jika barang belum ada di master, tambahkan master + komponennya langsung dari halaman tersebut; nilai persediaan dijurnal ke debit 12000000 dan kredit 39000000. Barang yang sudah diposting saldo awalnya ditandai "Sudah diposting" dan tidak bisa ditambahkan lagi.
4. **Mulai transaksi** — catat penjualan, pembelian, mutasi stok, dan pembayaran. Stok kurang = sales tidak bisa diselesaikan (tetap draft); tambah stok dulu lewat Pembelian atau Saldo Awal.
5. **Pantau laporan** — buka menu *Akuntansi* untuk neraca, laba-rugi, buku besar, dan neraca saldo.

Menu laporan tetap dapat dibuka sebelum saldo awal diatur, tetapi akan menampilkan peringatan dan hanya memakai jurnal yang tersedia. Lengkapi setup saldo awal agar pencatatan transaksi aktif dan laporan mencerminkan saldo pembukuan.

## Struktur proyek

```
app/
  Http/Controllers/   # Kontroler tiap modul (Inventori, Penjualan, Pembelian, Akuntansi, ...)
  Models/             # Model Eloquent (SparePart, Sale, Purchase, JournalEntry, ...)
  Services/           # Logika bisnis (akuntansi, FIFO, saldo awal)
database/
  migrations/         # Skema database
  seeders/            # Data contoh & akun admin
resources/views/      # Tampilan Blade (inventory, sales, purchases, accounting, ...)
routes/web.php        # Seluruh rute aplikasi (dilindungi middleware auth)
tests/                # Pengujian fitur
```

## Pengujian

```bash
php artisan test
node --test tests/js/receipt-layout.test.js
```

## Cetak dot-matrix dengan QZ Tray

- Buka transaksi selesai lalu pilih **Cetak Dot Matrix (QZ)**. Tombol **Cetak nota (PDF)** tetap tersedia dan tidak diubah.
- Pasang dan jalankan QZ Tray pada komputer yang terhubung ke printer; dari dialog pemilihan printer pilih Epson LQ-310. Aplikasi dan browser harus dapat mengakses QZ Tray lokal.
- Pada cetak pertama, pilih printer yang terdeteksi lalu tekan **Simpan printer**. Pilihan disimpan per user; cetakan berikutnya langsung memakai printer tersebut. Tombol **Pilih/ganti printer** dapat dipakai untuk memperbarui pilihan. Jika printer tersimpan tidak terdeteksi, pilih printer pengganti dan simpan kembali.
- Preview tanpa printer dapat dibuka langsung dari `public/receipt-preview.html`. File ini memakai contoh 16 item dan tetap dapat menampilkan layout tanpa koneksi internet. Untuk fungsi tes QZ, aplikasi QZ Tray dan koneksi jaringan diperlukan.
- Layout mengirim 96 kolom, 33 baris per halaman, continuous form 9.5 × 5.5 inci, dengan asumsi 12 CPI/6 LPI. Nama item panjang dibungkus dan ikut dihitung sebagai baris. Generator yang sama dipakai untuk preview dan kiriman cetak.
- LQ-310 adalah printer dot-matrix. Jalur yang digunakan adalah raw Epson ESC/P (inisialisasi, 12 CPI, line spacing 1/6 inci, panjang halaman 33 baris, form feed), bukan perintah pemotong ESC/POS. Driver OS harus mengizinkan raw printing. QZ dapat meminta konfirmasi jika penandatanganan belum dipasang.

Untuk mengaktifkan signing QZ yang mengurangi prompt, siapkan sertifikat dan private key QZ yang tepercaya melalui alur resmi QZ Tray. Simpan keduanya di server, jangan di repository: default path adalah `storage/app/qz/digital-certificate.txt` dan `storage/app/qz/private-key.pem`. Alternatifnya isi `QZ_CERTIFICATE_PATH` dan `QZ_PRIVATE_KEY_PATH` di `.env`. Kedua file tersebut sudah dikecualikan dari Git. Endpoint signing hanya tersedia bagi pengguna yang sudah login dan private key tidak pernah dikirim ke browser. Jika file tidak ada, direct print tetap mencoba tanpa signing dan QZ Tray dapat menampilkan dialog izin.

Preview HTML dan tes layout bukan pengganti kalibrasi printer fisik. Sebelum nota dipakai, cetak beberapa kali di printer target untuk memastikan ukuran continuous form, feed/perforasi, margin kiri, kualitas rangkap, dan driver raw. Pengaturan form length dan feed dapat berbeda menurut driver/konfigurasi printer.

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
