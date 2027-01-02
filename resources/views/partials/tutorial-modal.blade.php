@php
    $tutorialMap = [
        'sales.index' => [
            'title' => 'Transaksi penjualan',
            'subtitle' => 'Catat penjualan jasa servis dan spare part dalam satu nota.',
            'target' => '.page-head > .actions',
            'steps' => [
                'Klik "Transaksi baru" untuk membuat nota, lalu isi pelanggan, kendaraan, dan tambahkan item jasa atau spare part.',
                'Nota tersimpan otomatis sebagai Draft. Klik "Posting" pada baris draft setelah pembayaran selesai agar stok dan piutang tercatat.',
                'Gunakan "Lihat invoice" untuk mencetak nota, atau "Edit" / "Delete" untuk mengubah dan membuang draft.',
            ],
        ],
        'sales.create' => [
            'title' => 'Transaksi baru (kasir)',
            'subtitle' => 'Susun nota jasa dan spare part, lalu posting setelah dibayar.',
            'target' => '.topbar-right',
            'steps' => [
                'Isi data pelanggan & kendaraan (opsional) dan pilih sumber harga default (HJ1–HJ5 / harga umum) sesuai customer.',
                'Ketik kode, SKU, atau nama di kolom pencarian item lalu tekan Enter, atau klik "Cari master" untuk memilih jasa dan spare part.',
                'Atur qty, harga satuan, dan diskon per baris. Draft tersimpan otomatis sejak item pertama ditambahkan.',
                'Pada Ringkasan Pembayaran pilih metode bayar dan jumlah bayar, lalu klik "Simpan & Cetak Invoice" untuk memposting nota dan memotong stok.',
            ],
        ],
        'purchases.index' => [
            'title' => 'Data pembelian',
            'subtitle' => 'Kelola pembelian spare part, penerimaan stok, dan tagihan supplier.',
            'target' => '.page-head > .actions',
            'steps' => [
                'Klik "+ Pembelian baru" untuk membuat nota, lalu pilih supplier dan isi nomor faktur supplier.',
                'Tambahkan barang, qty, dan harga beli. Simpan sebagai Draft bila belum selesai, lalu klik "Posting" setelah pembayaran ditentukan.',
                'Stok bertambah dan utang supplier tercatat saat diposting. Gunakan "Lihat invoice" untuk mencetak nota, atau "Edit" / "Delete" pada draft.',
            ],
        ],
        'purchases.create' => [
            'title' => 'Pembelian baru',
            'subtitle' => 'Pilih supplier dan barang; stok bertambah setelah diposting.',
            'target' => '.topbar .user',
            'steps' => [
                'Pilih Supplier (wajib) dan isi nomor faktur supplier serta catatan bila perlu.',
                'Klik "+ Tambah baris" atau tombol cari barang di tiap baris untuk memilih spare part, lalu atur qty, diskon, dan harga beli per unit.',
                'Atur Perlakuan PPN (Exclude / Include / Non PPN) di Ringkasan pembelian; tarif PPN 11%.',
                'Klik "Simpan Draft" untuk menyimpan sementara, atau "Posting / Proses Pembayaran" lalu pilih metode bayar. Sisa kredit menjadi utang supplier dan stok bertambah.',
            ],
        ],
        'debts.index' => [
            'title' => 'Data hutang',
            'subtitle' => 'Rekap saldo hutang supplier dalam periode terpilih.',
            'target' => '.page-head',
            'mode' => 'append',
            'steps' => [
                'Atur "Dari tanggal" dan "Sampai tanggal", lalu klik "Tampilkan rekap" atau "Bulan ini" untuk memilih periode.',
                'Tabel "Rekap hutang supplier" menampilkan saldo awal, pembelian, bayar, retur, dan saldo akhir tiap supplier.',
                'Klik nama supplier atau "Detail / Kartu Hutang" untuk melihat rincian transaksi hutang supplier tersebut.',
            ],
        ],
        'debts.receipts.index' => [
            'title' => 'Pembayaran hutang',
            'subtitle' => 'Kelola draft dan bukti pembayaran hutang yang sudah diposting.',
            'target' => '.page-head > .btn',
            'mode' => 'before',
            'steps' => [
                'Klik "Tambah transaksi pembayaran" untuk membuat bukti pembayaran baru (BH).',
                'Gunakan "Edit" untuk mengubah bukti berstatus Draft, atau "Delete" untuk menghapus; menghapus bukti Posted akan membatalkan alokasi dan jurnalnya.',
                'Bukti berstatus Draft belum mengubah saldo hutang sampai diposting.',
            ],
        ],
        'debts.create' => [
            'title' => 'Tambah pembayaran hutang',
            'subtitle' => 'Pilih faktur dan alokasi pembayaran; draft belum mengubah saldo hutang.',
            'target' => '.page-head > .btn',
            'mode' => 'before',
            'steps' => [
                'Pilih supplier bersaldo lalu klik "Tampilkan faktur" untuk menampilkan daftar faktur yang belum lunas.',
                'Isi tanggal bayar, jenis bayar (cash / transfer), akun bank bila transfer, dan catatan.',
                'Masukkan "Nilai bayar" pada faktur yang dibayar; kosongkan bila tidak dibayar. Total pembayaran terhitung otomatis.',
                'Klik "Simpan Draft" untuk menyimpan sementara, atau "Posting Langsung" untuk mengurangi saldo hutang dan mencatat jurnal.',
            ],
        ],
        'debts.edit' => [
            'title' => 'Edit pembayaran hutang',
            'subtitle' => 'Ubah alokasi bukti hutang; draft belum mengubah saldo hutang.',
            'target' => '.page-head > .btn',
            'mode' => 'before',
            'steps' => [
                'Ubah tanggal bayar, jenis bayar, akun bank bila transfer, dan catatan bila perlu.',
                'Sesuaikan "Nilai bayar" per faktur; kosongkan bila tidak dibayar. Total pembayaran terhitung otomatis.',
                'Klik "Simpan Draft" untuk draft, atau "Simpan dan Posting" / "Posting Bukti Hutang" untuk menerapkan perubahan ke saldo hutang dan jurnal.',
            ],
        ],
        'receivables.index' => [
            'title' => 'Data piutang',
            'subtitle' => 'Rekap saldo piutang customer dalam periode terpilih.',
            'target' => '.page-head',
            'mode' => 'append',
            'steps' => [
                'Atur "Dari tanggal" dan "Sampai tanggal", lalu klik "Tampilkan rekap" atau "Bulan ini" untuk memilih periode.',
                'Tabel "Rekap piutang customer" menampilkan saldo awal, piutang, bayar, retur, dan saldo akhir tiap customer.',
                'Klik nama customer atau "Detail / Kartu Piutang" untuk melihat rincian transaksi piutang customer tersebut.',
            ],
        ],
        'receivables.receipts.index' => [
            'title' => 'Pembayaran piutang',
            'subtitle' => 'Kelola draft dan bukti pembayaran piutang yang sudah diposting.',
            'target' => '.page-head > .btn',
            'mode' => 'before',
            'steps' => [
                'Klik "Tambah transaksi pembayaran" untuk membuat bukti pembayaran baru (AR).',
                'Gunakan "Edit" untuk mengubah bukti berstatus Draft, atau "Delete" untuk menghapus; menghapus bukti Posted akan membatalkan alokasi dan jurnalnya.',
                'Bukti berstatus Draft belum mengubah saldo piutang sampai diposting.',
            ],
        ],
        'receivables.create' => [
            'title' => 'Tambah pembayaran piutang',
            'subtitle' => 'Pilih nota dan alokasi pembayaran; draft belum mengubah saldo piutang.',
            'target' => '.page-head > .btn',
            'mode' => 'before',
            'steps' => [
                'Pilih customer bersaldo lalu klik "Tampilkan nota" untuk menampilkan daftar nota kredit yang belum lunas.',
                'Isi tanggal bayar, jenis bayar (cash / transfer), akun bank bila transfer, dan catatan.',
                'Masukkan "Nilai bayar" pada nota yang dibayar; kosongkan bila tidak dibayar. Total pembayaran terhitung otomatis.',
                'Klik "Simpan Draft" untuk menyimpan sementara, atau "Posting Langsung" untuk mengurangi saldo piutang dan mencatat jurnal.',
            ],
        ],
        'receivables.edit' => [
            'title' => 'Edit pembayaran piutang',
            'subtitle' => 'Ubah alokasi bukti AR; draft belum mengubah saldo piutang.',
            'target' => '.page-head > .btn',
            'mode' => 'before',
            'steps' => [
                'Ubah tanggal bayar, jenis bayar, akun bank bila transfer, dan catatan bila perlu.',
                'Sesuaikan "Nilai bayar" per nota; kosongkan bila tidak dibayar. Total pembayaran terhitung otomatis.',
                'Klik "Simpan Draft" untuk draft, atau "Simpan dan Posting" / "Posting Bukti AR" untuk menerapkan perubahan ke saldo piutang dan jurnal.',
            ],
        ],
        'returns.sales.index' => [
            'title' => 'Retur penjualan',
            'subtitle' => 'Pilih nota penjualan yang sudah selesai sebagai sumber retur.',
            'target' => '.page-head',
            'mode' => 'append',
            'steps' => [
                'Pilih nota penjualan yang sudah diposting dari tabel, lalu klik "Buat retur".',
                'Retur hanya bisa dibuat dari nota yang sudah selesai dan diposting; retur akan mengembalikan barang ke stok FIFO.',
            ],
        ],
        'returns.sales.create' => [
            'title' => 'Buat retur penjualan',
            'subtitle' => 'Isi qty retur per item dan pilih penyelesaian nilai retur.',
            'target' => '.page-head',
            'mode' => 'append',
            'steps' => [
                'Isi "Qty RETUR" pada barang atau jasa yang dikembalikan; jumlah tidak boleh melebihi sisa pada nota.',
                'Atur tanggal retur dan "Penyelesaian nilai retur": refund dari kas atau kurangi piutang pelanggan, lalu tambahkan catatan bila perlu.',
                'Klik "Simpan retur penjualan" untuk menyimpan; barang dikembalikan ke lapisan stok FIFO.',
            ],
        ],
        'returns.purchases.index' => [
            'title' => 'Retur pembelian',
            'subtitle' => 'Pilih invoice pembelian yang sudah diposting sebagai sumber retur.',
            'target' => '.page-head',
            'mode' => 'append',
            'steps' => [
                'Pilih invoice pembelian yang sudah diposting dari tabel, lalu klik "Buat retur".',
                'Retur dibatasi pada barang dari pembelian ini yang masih tersisa di lapisan FIFO.',
            ],
        ],
        'returns.purchases.create' => [
            'title' => 'Buat retur pembelian',
            'subtitle' => 'Isi qty retur per barang dan pilih penyelesaian dengan supplier.',
            'target' => '.page-head',
            'mode' => 'append',
            'steps' => [
                'Isi "Qty RETUR" pada barang yang dikembalikan; maksimal sesuai "STOK RETUR TERSEDIA" dari lapisan FIFO.',
                'Atur tanggal retur dan "Penyelesaian": kurangi utang supplier atau piutang pengembalian dari supplier, lalu isi catatan bila perlu.',
                'Klik "Simpan retur pembelian" untuk menyimpan; nilai FIFO dikurangi dan saldo supplier disesuaikan.',
            ],
        ],
        'inventory.index' => [
            'title' => 'Persediaan spare part',
            'subtitle' => 'Pantau ketersediaan, nilai stok, dan master barang bengkel.',
            'target' => '.page-head > .actions',
            'steps' => [
                'Klik "Tambah spare part" untuk menambah barang baru, lengkapi SKU, kategori, merek, satuan, dan harga jual (HJ1–HJ5).',
                'Gunakan tombol "Kelola kategori", "Kelola merek", "Kelola satuan", atau "Nama harga jual" untuk mengatur master pendukung.',
                'Gunakan "Catat mutasi" untuk mencatat keluar/masuk stok, dan periksa peringatan stok menipis di bagian atas tabel.',
            ],
        ],
        'inventory.units' => [
            'title' => 'Master satuan',
            'subtitle' => 'Kelola nama satuan yang dipakai pada master barang.',
            'target' => '.page-head',
            'mode' => 'append',
            'steps' => [
                'Isi nama satuan pada formulir lalu klik "Simpan" untuk menambah satuan baru.',
                'Gunakan tombol pada tiap baris tabel untuk mengubah atau menghapus satuan yang tidak lagi dipakai.',
            ],
        ],
        'categories.index' => [
            'title' => 'Master kategori',
            'subtitle' => 'Kelola kategori barang; menghapus kategori tidak menghapus barang yang memakainya.',
            'target' => '.page-head',
            'mode' => 'append',
            'steps' => [
                'Isi nama kategori pada formulir lalu klik "Simpan" untuk menambah kategori baru.',
                'Gunakan tombol pada tiap baris untuk mengubah nama atau menghapus kategori; barang yang memakainya tetap aman.',
            ],
        ],
        'suppliers.index' => [
            'title' => 'Master pemasok',
            'subtitle' => 'Tambah dan perbarui data pemasok untuk transaksi pembelian.',
            'target' => '.page-head',
            'mode' => 'append',
            'steps' => [
                'Isi data pemasok (nama, telepon, alamat/catatan) pada formulir lalu klik "Simpan".',
                'Gunakan tombol pada tiap baris tabel untuk mengubah atau menghapus data pemasok.',
            ],
        ],
        'customers.index' => [
            'title' => 'Customer',
            'subtitle' => 'Kelola data customer dan kendaraan untuk dipilih saat transaksi.',
            'target' => '.page-head > .btn',
            'mode' => 'before',
            'steps' => [
                'Klik "Tambah customer" untuk mengisi nama, kode, telepon, dan kendaraan lalu simpan.',
                'Gunakan tombol pada tiap baris untuk mengubah data customer atau mengatur daftar harga (HJ1–HJ5) per customer.',
                'Data customer ini dapat dipilih langsung saat membuat transaksi penjualan.',
            ],
        ],
        'services.index' => [
            'title' => 'Master jasa',
            'subtitle' => 'Kelola daftar jasa bengkel yang dipilih saat transaksi penjualan.',
            'target' => '.page-head',
            'mode' => 'append',
            'steps' => [
                'Isi kode, nama jasa, harga, dan status aktif pada formulir lalu klik "Simpan".',
                'Gunakan tombol pada tiap baris untuk mengubah atau menonaktifkan jasa tanpa menghapus riwayat transaksi.',
            ],
        ],
        'inventory.opname' => [
            'title' => 'Stok opname',
            'subtitle' => 'Masukkan stok fisik; sistem menghitung selisih dari stok komputer.',
            'target' => '.page-head > .actions',
            'steps' => [
                'Cari barang pada kolom pencarian, lalu isi "Stok fisik" sesuai hasil hitung lapangan.',
                'Sistem menampilkan selisih terhadap stok komputer; klik "Simpan opname" untuk merekonsiliasi lapisan FIFO dan jurnal.',
                'Draft opname belum mengubah stok sampai disimpan.',
            ],
        ],
        'accounting.opening-stock' => [
            'title' => 'Saldo awal barang',
            'subtitle' => 'Siapkan batch stok awal sebelum pembukuan aktif.',
            'target' => '.accounting-content > h1',
            'mode' => 'heading',
            'steps' => [
                'Cari barang lalu tambahkan ke batch dengan qty, nilai persediaan, dan biaya FIFO; simpan sebagai draft bila belum siap.',
                'Draft batch belum mengubah stok, FIFO, jurnal, atau nomor transaksi.',
                'Setelah pembukuan aktif, klik "Proses" pada batch draft untuk mencatat stok awal, lapisan FIFO, dan jurnal persediaan.',
            ],
        ],
        'accounting.opening-corrections.index' => [
            'title' => 'Koreksi saldo awal barang',
            'subtitle' => 'Perbaiki batch stok awal yang sudah diproses.',
            'target' => '.accounting-content h1',
            'mode' => 'heading',
            'steps' => [
                'Pilih batch stok yang sudah diproses lalu buat koreksi untuk menyesuaikan qty atau nilai FIFO.',
                'Periksa ringkasan perubahan sebelum menyimpan agar jurnal dan lapisan stok tetap seimbang.',
                'Gunakan tombol batal/unpost bila perlu mengembalikan batch ke draft.',
            ],
        ],
        'accounting.index' => [
            'title' => 'Bagan akun (COA)',
            'subtitle' => 'Kelola akun induk dan akun detail dalam struktur bertingkat.',
            'target' => '.accounting-content h1',
            'mode' => 'heading',
            'steps' => [
                'Klik tombol "+" untuk menambah akun induk atau akun detail; pilih jenis akun induk dan saldo normal yang sesuai.',
                'Gunakan "Ubah" pada tiap akun untuk mengganti nama, induk, atau saldo normal; akun sistem hanya bisa diubah induknya bila belum punya jurnal.',
                'Akun detail otomatis mengikuti jenis akun induknya dan dipakai saat mencatat transaksi.',
            ],
        ],
        'accounting.expenses' => [
            'title' => 'Biaya operasional',
            'subtitle' => 'Catat pengeluaran rutin bengkel: listrik, gaji, sewa, dan lainnya.',
            'target' => '.accounting-content h1',
            'mode' => 'heading',
            'steps' => [
                'Isi tanggal, jumlah (Rp), pilih akun beban, dan sumber pembayaran (kas / bank), lalu klik "Simpan biaya".',
                'Biaya tercatat di jurnal dan langsung memengaruhi Laporan Laba Rugi.',
            ],
        ],
        'accounting.adjustments' => [
            'title' => 'Jurnal penyesuaian',
            'subtitle' => 'Daftar bukti jurnal penyesuaian dan status posting.',
            'target' => '.accounting-content h1',
            'mode' => 'heading',
            'steps' => [
                'Klik "+ Tambah jurnal" untuk membuat bukti penyesuaian baru (akrual, koreksi, penyusutan, dll).',
                'Bukti berstatus Draft belum memengaruhi saldo akun sampai diposting; gunakan "Posting" pada baris draft.',
                'Gunakan "Edit" atau "Hapus" untuk mengubah atau membuang bukti yang belum diposting.',
            ],
        ],
        'accounting.adjustments.create' => [
            'title' => 'Tambah jurnal penyesuaian',
            'subtitle' => 'Buat jurnal manual dengan debit dan kredit yang seimbang.',
            'target' => '.accounting-content h1',
            'mode' => 'heading',
            'steps' => [
                'Isi tanggal, nomor/keterangan, lalu tambahkan baris akun dengan nilai debit atau kredit.',
                'Pastikan total debit sama dengan total kredit sebelum menyimpan.',
                'Pilih "Simpan Draft" bila belum siap, atau "Posting" untuk langsung menerapkan ke buku besar.',
            ],
        ],
        'accounting.adjustments.edit' => [
            'title' => 'Edit jurnal penyesuaian',
            'subtitle' => 'Perbarui bukti jurnal penyesuaian yang belum diposting.',
            'target' => '.accounting-content h1',
            'mode' => 'heading',
            'steps' => [
                'Ubah tanggal, keterangan, atau baris debit/kredit sesuai kebutuhan.',
                'Pastikan total debit dan kredit seimbang sebelum menyimpan.',
                'Pilih "Simpan Draft" atau "Posting" untuk menerapkan perubahan.',
            ],
        ],
        'accounting.profit-loss' => [
            'title' => 'Laporan Laba Rugi',
            'subtitle' => 'Ringkasan pendapatan, beban, dan laba/rugi pada periode terpilih.',
            'target' => '.accounting-content h1',
            'mode' => 'heading',
            'steps' => [
                'Atur rentang tanggal lalu klik "Tampilkan" untuk memperbarui laporan.',
                'Periksa bagian pendapatan, beban, hingga laba/rugi bersih yang dihitung dari jurnal posting.',
            ],
        ],
        'accounting.balance-sheet' => [
            'title' => 'Neraca',
            'subtitle' => 'Posisi aset, liabilitas, dan ekuitas per tanggal tertentu.',
            'target' => '.accounting-content h1',
            'mode' => 'heading',
            'steps' => [
                'Pilih tanggal lalu klik "Tampilkan" untuk melihat posisi saldo akun pada tanggal tersebut.',
                'Pastikan total aset seimbang dengan total liabilitas ditambah ekuitas; laba/rugi berjalan ikut diperhitungkan.',
            ],
        ],
        'accounting.ledger' => [
            'title' => 'Buku besar',
            'subtitle' => 'Mutasi debit, kredit, dan saldo berjalan per akun.',
            'target' => '.accounting-content h1',
            'mode' => 'heading',
            'steps' => [
                'Pilih akun dan rentang tanggal lalu klik "Tampilkan" untuk melihat mutasi akun.',
                'Saldo berjalan dihitung dari saldo awal ditambah mutasi debit/kredit dalam periode terpilih.',
            ],
        ],
        'accounting.trial-balance' => [
            'title' => 'Neraca saldo',
            'subtitle' => 'Saldo awal, mutasi, dan saldo akhir tiap akun detail.',
            'target' => '.accounting-content h1',
            'mode' => 'heading',
            'steps' => [
                'Atur rentang tanggal lalu klik "Tampilkan" untuk menampilkan saldo awal, mutasi, dan saldo akhir akun.',
                'Periksa total debit dan kredit di baris TOTAL; keduanya harus seimbang.',
            ],
        ],
        'accounting.setup' => [
            'title' => 'Saldo awal kas dan saldo umum',
            'subtitle' => 'Atur tanggal mulai, kas, bank, piutang, dan utang sebelum pembukuan aktif.',
            'target' => '.accounting-content h1',
            'mode' => 'heading',
            'steps' => [
                'Isi tanggal mulai pembukuan dan saldo awal kas, bank, piutang, serta utang pada formulir.',
                'Simpan draft bila belum siap; draft belum mengaktifkan pembukuan.',
                'Klik "Aktifkan pembukuan" / "Simpan saldo awal" untuk memulai akuntansi; saldo awal barang dikelola terpisah.',
            ],
        ],
        'sales.show' => [
            'title' => 'Invoice penjualan',
            'subtitle' => 'Detail nota penjualan, pembayaran, dan riwayat retur.',
            'target' => '.actions',
            'steps' => [
                'Periksa rincian item, total, pembayaran, kembalian atau sisa piutang, serta riwayat retur pada nota ini.',
                'Gunakan "Cetak nota (PDF)" untuk cetak biasa, atau "Cetak Dot Matrix (QZ)" untuk printer thermal/dot matrix; atur printer default lewat "Pilih/ganti printer".',
                'Klik "Retur penjualan" bila tersedia untuk mengembalikan barang dari nota yang sudah diposting.',
            ],
        ],
        'purchases.show' => [
            'title' => 'Invoice pembelian',
            'subtitle' => 'Detail pembelian, pembayaran, dan koreksi.',
            'target' => '.actions',
            'steps' => [
                'Periksa rincian barang, total, metode pembayaran, serta peringatan koreksi atau piutang pengembalian supplier bila ada.',
                'Gunakan "Cetak invoice" untuk mencetak bukti pembelian.',
                'Klik "Koreksi pembelian" atau "Retur pembelian" bila tersedia untuk menyesuaikan invoice yang sudah diposting.',
            ],
        ],
        'purchases.corrections.create' => [
            'title' => 'Koreksi pembelian',
            'subtitle' => 'Sesuaikan qty atau harga beli invoice yang sudah diposting.',
            'target' => '.head',
            'mode' => 'append',
            'steps' => [
                'Ubah qty atau harga beli pada barang yang dikoreksi; sistem menghitung selisih nilai dan pengaruh PPN otomatis.',
                'Periksa dampaknya terhadap lapisan FIFO, stok, dan saldo utang supplier sebelum menyimpan.',
                'Klik "Simpan koreksi" untuk menerapkan; koreksi tidak tersedia bila lapisan FIFO sudah terpakai oleh penjualan atau retur.',
            ],
        ],
        'debts.suppliers.show' => [
            'title' => 'Kartu hutang supplier',
            'subtitle' => 'Riwayat pembelian, pembayaran, dan retur per supplier.',
            'target' => '.page-head > .actions',
            'steps' => [
                'Lihat saldo awal, pembelian, bayar, retur, dan saldo akhir supplier pada periode terpilih.',
                'Gunakan "Cetak Kartu Hutang" untuk mencetak rekap, atau "Kembali" untuk memilih supplier lain.',
            ],
        ],
        'receivables.customers.show' => [
            'title' => 'Kartu piutang customer',
            'subtitle' => 'Riwayat nota, pembayaran, dan retur per customer.',
            'target' => '.page-head > .actions',
            'steps' => [
                'Lihat saldo awal, piutang, bayar, retur, dan saldo akhir customer pada periode terpilih.',
                'Gunakan "Cetak Kartu Piutang" untuk mencetak rekap, atau "Kembali" untuk memilih customer lain.',
            ],
        ],
        'printer.setup' => [
            'title' => 'Setup & panduan printer',
            'subtitle' => 'Pasang QZ Tray, daftarkan sertifikat, lalu cetak nota dot-matrix.',
            'target' => '.page-head',
            'mode' => 'append',
            'steps' => [
                'Unduh dan install QZ Tray, lalu unduh private-key.pem dan digital-certificate.txt ke folder Downloads.',
                'Klik ikon QZ Tray di system tray → Advanced → Site Manager → Allowed → Browse... lalu pilih berkas yang diunduh tadi dan tekan Close.',
                'Di halaman Transaksi baru klik "Simpan & Cetak Invoice", lalu di halaman invoice pilih "Pilih/ganti printer", simpan printer, dan klik "Cetak Dot Matrix (QZ)".',
            ],
        ],
    ];

    $tutorialRoute = request()->route()?->getName();
    $tutorial = $tutorialMap[$tutorialRoute] ?? null;
@endphp

@if ($tutorial)
    <style>
        .tutorial-trigger{width:38px;height:38px;flex:none;padding:0;border:1px solid #1d4ed8;border-radius:6px;background:#2563eb;color:#fff;display:inline-grid;place-items:center;box-shadow:0 2px 8px rgba(37,99,235,.22);cursor:pointer;transition:background .15s,border-color .15s,transform .15s}
        .tutorial-trigger:hover{background:#1d4ed8;border-color:#1e40af;transform:translateY(-1px)}
        .tutorial-trigger:focus-visible{outline:3px solid #bfdbfe;outline-offset:2px}
        .tutorial-trigger svg{width:18px;height:18px}
        .tutorial-trigger--floating{position:fixed;right:22px;bottom:22px;z-index:900;width:46px;height:46px;border-radius:50%;box-shadow:0 10px 26px rgba(37,99,235,.32)}
        .tutorial-trigger--floating:hover{transform:translateY(-2px)}
        .tutorial-heading{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
        .tutorial-dialog,.tutorial-dialog *{box-sizing:border-box}
        .tutorial-dialog{padding:0;border:0;border-radius:12px;width:min(460px,calc(100vw - 32px));max-height:calc(100dvh - 48px);overflow:auto;overscroll-behavior:contain;background:#fff;color:var(--ink,#172522);box-shadow:0 24px 60px rgba(20,40,33,.28);font:15px 'DM Sans',sans-serif}
        .tutorial-dialog::backdrop{background:rgba(18,34,29,.55);backdrop-filter:blur(2px)}
        .tutorial-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:20px 22px 16px;border-bottom:1px solid var(--line,#e4e9e5)}
        .tutorial-eyebrow{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:var(--green,#176d52);margin-bottom:5px}
        .tutorial-head h2{font:600 20px 'Space Grotesk',sans-serif;margin:0}
        .tutorial-head p{color:var(--muted,#75817c);font-size:13px;margin:5px 0 0;line-height:1.5}
        .tutorial-close{width:32px;height:32px;flex:none;padding:0;border:1px solid var(--line,#e4e9e5);border-radius:6px;background:#fff;color:var(--ink,#172522);display:grid;place-items:center;cursor:pointer}
        .tutorial-close:hover{background:#f5f7f3}
        .tutorial-close svg{width:16px;height:16px}
        .tutorial-body{padding:18px 22px}
        .tutorial-steps{margin:0;padding-left:20px;display:grid;gap:12px}
        .tutorial-steps li{font-size:14px;line-height:1.6;color:var(--ink,#172522)}
        .tutorial-steps li::marker{color:var(--green,#176d52);font-weight:700}
        .tutorial-foot{display:flex;justify-content:flex-end;padding:14px 22px;border-top:1px solid var(--line,#e4e9e5)}
        .tutorial-ok{height:36px;padding:0 18px;border:0;border-radius:6px;background:var(--green,#176d52);color:#fff;font-weight:600;cursor:pointer}
        .tutorial-ok:hover{background:#125840}
        @media(max-width:780px){
            .tutorial-trigger{width:40px;height:40px;min-height:40px}
            .tutorial-trigger svg{width:19px;height:19px}
            .tutorial-trigger--floating{right:14px;bottom:14px;width:44px;height:44px}
            .tutorial-head,.tutorial-body,.tutorial-foot{padding-left:16px;padding-right:16px}
            .tutorial-head h2{font-size:18px}
            .tutorial-steps li{font-size:13px}
        }
    </style>

    <button type="button" class="tutorial-trigger" id="tutorialTrigger" aria-label="Tutorial halaman ini" aria-haspopup="dialog" aria-controls="tutorialDialog" title="Tutorial halaman ini">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 1 1 4 2c-.9.7-1.5 1.2-1.5 2.2"/><path d="M12 17h.01"/></svg>
    </button>

    <dialog class="tutorial-dialog" id="tutorialDialog" aria-labelledby="tutorialTitle">
        <div class="tutorial-head">
            <div>
                <div class="tutorial-eyebrow">Panduan singkat</div>
                <h2 id="tutorialTitle">{{ $tutorial['title'] }}</h2>
                <p>{{ $tutorial['subtitle'] }}</p>
            </div>
            <button type="button" class="tutorial-close" data-tutorial-close aria-label="Tutup tutorial">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <div class="tutorial-body">
            <ol class="tutorial-steps">
                @foreach ($tutorial['steps'] as $step)
                    <li>{{ $step }}</li>
                @endforeach
            </ol>
        </div>
        <div class="tutorial-foot">
            <button type="button" class="tutorial-ok" data-tutorial-close>Mengerti</button>
        </div>
    </dialog>

    <script>
        (() => {
            const trigger = document.getElementById('tutorialTrigger');
            const dialog = document.getElementById('tutorialDialog');
            if (!trigger || !dialog) return;

            const target = document.querySelector(@json($tutorial['target'] ?? ''));
            const mode = @json($tutorial['mode'] ?? 'prepend');
            if (target) {
                if (mode === 'before') target.before(trigger);
                else if (mode === 'append') target.append(trigger);
                else if (mode === 'heading') {
                    const heading = document.createElement('div');
                    heading.className = 'tutorial-heading';
                    target.replaceWith(heading);
                    heading.append(target, trigger);
                } else target.prepend(trigger);
            } else {
                trigger.classList.add('tutorial-trigger--floating');
            }

            trigger.addEventListener('click', () => dialog.showModal());
            dialog.querySelectorAll('[data-tutorial-close]').forEach((button) => {
                button.addEventListener('click', () => dialog.close());
            });
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) dialog.close();
            });
        })();
    </script>
@endif
