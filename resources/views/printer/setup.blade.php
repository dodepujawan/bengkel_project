<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Setup &amp; Panduan Printer | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--red:#b8453d}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}button,input{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}.sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5;overflow:auto}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-submenu{padding-left:7px}.nav-link{height:38px;padding:0 11px;display:flex;align-items:center;gap:9px;color:#b8c5bd;border-radius:7px;margin-bottom:2px;font-size:14px}.nav-link.active,.nav-link:hover{background:#2c4239;color:#fff}.nav-submenu form{margin:0}.nav-submenu form button{width:100%;border:0;background:transparent;text-align:left}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px}.side-bottom strong{display:block;color:#ecf0ea;font-size:13px}.workspace{margin-left:238px;padding:0 38px 44px;max-width:1600px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:13px}.user{display:flex;align-items:center;gap:10px;font-size:13px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700;color:var(--ink)}.page-head{display:flex;align-items:flex-end;justify-content:space-between;padding:27px 0 23px}.eyebrow{font-size:11px;color:var(--green);font-weight:700;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:13px}.panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:16px}.panel-head{padding:16px 18px;border-bottom:1px solid var(--line);font:600 16px 'Space Grotesk',sans-serif;display:flex;justify-content:space-between;align-items:center;gap:10px}.panel-head small{color:var(--muted);font-weight:400;font-size:13px}.panel-body{padding:16px 18px}.btn{border:1px solid var(--line);background:var(--white);color:var(--ink);height:38px;padding:0 13px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;white-space:nowrap}.btn:hover{border-color:#9bb7aa;background:#f8fbf8}.btn-primary{background:var(--green);border-color:var(--green);color:#fff}.btn-primary:hover{background:#125b45}.notice{padding:11px 14px;border-radius:6px;margin:0 0 15px;font-size:13px}.notice.success{background:var(--green-soft);color:#205d43}.notice.error{background:#fff0e5;color:#8f4e29}.downloads{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}.download-card{border:1px solid var(--line);border-radius:7px;padding:16px;display:flex;flex-direction:column;gap:10px;background:#fbfcfa}.download-card h3{margin:0;font:600 15px 'Space Grotesk',sans-serif}.download-card p{margin:0;color:var(--muted);font-size:12px;line-height:1.55;flex:1}.download-card code{font-size:11px;background:#edf2ee;padding:1px 5px;border-radius:4px;color:var(--ink)}.download-card .btn{width:100%}.download-card .tag{font-size:11px;font-weight:700;color:var(--green)}.steps{list-style:none;margin:0;padding:0;counter-reset:step}.steps li{counter-increment:step;position:relative;padding:0 0 18px 42px;border-bottom:1px solid #edf0ed;margin-bottom:18px}.steps li:last-child{border-bottom:0;margin-bottom:0;padding-bottom:0}.steps li::before{content:counter(step);position:absolute;left:0;top:0;width:28px;height:28px;border-radius:50%;background:var(--green-soft);color:var(--green);font:700 13px 'Space Grotesk',sans-serif;display:grid;place-items:center}.steps strong{display:block;font-size:14px;margin-bottom:5px}.steps p{margin:0;color:#4f5e57;font-size:13px;line-height:1.65}.steps ul{margin:7px 0 0;padding-left:18px;color:#4f5e57;font-size:13px;line-height:1.65}.steps li li{padding:0;border:0;margin:0;counter-increment:none}.steps li li::before{display:none}.steps code{font-size:11px;background:#edf2ee;padding:1px 5px;border-radius:4px;color:var(--ink)}.path{display:inline-block;background:#172522;color:#d8f16a;padding:6px 10px;border-radius:5px;font:500 12px monospace;margin:6px 0}.callout{background:#f0f7f3;border:1px solid #cfe3d7;border-radius:6px;padding:12px 14px;font-size:12px;color:#36594a;line-height:1.6;margin-top:14px}@media(max-width:980px){.downloads{grid-template-columns:1fr}}@media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.page-head{align-items:flex-start;flex-direction:column;padding:22px 0 16px}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="workspace">
    <header class="topbar"><span class="crumb">Bengkel / Utility / Printer</span><div class="user"><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div></header>
    <section class="page-head"><div><div class="eyebrow">Utility printer</div><h1>Setup &amp; Panduan Printer</h1><p>Instal QZ Tray, daftarkan sertifikat/kunci di Site Manager, lalu cetak nota langsung dari halaman penjualan.</p></div></section>
    @if ($defaultPrinterName)<div class="notice success" role="status">Printer default akun Anda: <strong>{{ $defaultPrinterName }}</strong>.</div>@endif
    <section class="panel">
        <div class="panel-head">Unduh berkas yang dibutuhkan <small>Wajib untuk komputer kasir</small></div>
        <div class="panel-body">
            <div class="downloads">
                <div class="download-card">
                    <span class="tag">1 · Aplikasi</span>
                    <h3>QZ Tray</h3>
                    <p>Penghubung cetak langsung dari browser ke printer dot-matrix/thermal. Pilih installer sesuai sistem operasi (Windows / macOS / Linux), versi 2.3.x.</p>
                    <a class="btn btn-primary" href="{{ $qzDownloadUrl }}" target="_blank" rel="noopener" download>Unduh QZ Tray</a>
                </div>
                <div class="download-card">
                    <span class="tag">2 · Kunci privat</span>
                    <h3>private-key.pem</h3>
                    <p>Berkas <code>storage/app/qz/private-key.pem</code> untuk penandatanganan cetak. Simpan di folder <code>Downloads</code> atau folder yang mudah diingat.</p>
                    @if ($privateKeyAvailable)
                        <a class="btn" href="{{ route('printer.private-key') }}" download>Unduh private-key.pem</a>
                    @else
                        <span class="notice error" style="margin:0">Berkas belum tersedia di server.</span>
                    @endif
                </div>
                <div class="download-card">
                    <span class="tag">3 · Sertifikat</span>
                    <h3>digital-certificate.txt</h3>
                    <p>Berkas <code>storage/app/qz/digital-certificate.txt</code> yang dipilih saat <strong>Browse</strong> di Site Manager agar QZ Tray memercayai aplikasi ini.</p>
                    @if ($certificateAvailable)
                        <a class="btn" href="{{ route('printer.certificate') }}" download>Unduh digital-certificate.txt</a>
                    @else
                        <span class="notice error" style="margin:0">Berkas belum tersedia di server.</span>
                    @endif
                </div>
            </div>
            <div class="callout">Jangan membagikan <code>private-key.pem</code> ke pihak lain atau menyimpannya di folder publik. Berkas ini hanya untuk komputer kasir yang terhubung ke printer.</div>
        </div>
    </section>
    <section class="panel">
        <div class="panel-head">Langkah setup printer <small>Dilakukan sekali di PC kasir</small></div>
        <div class="panel-body">
            <ol class="steps">
                <li>
                    <strong>Unduh &amp; install QZ Tray</strong>
                    <p>Klik <strong>Unduh QZ Tray</strong> di atas, jalankan installer, lalu selesaikan instalasi. QZ Tray sudah membawa Java sendiri sehingga tidak perlu memasang Java terpisah. Setelah terpasang, ikon QZ Tray muncul di area notifikasi pojok kanan bawah dekat jam dan tetap berjalan.</p>
                </li>
                <li>
                    <strong>Unduh berkas kunci &amp; sertifikat</strong>
                    <p>Klik <strong>Unduh private-key.pem</strong> dan <strong>Unduh digital-certificate.txt</strong>, lalu simpan keduanya di folder yang mudah dicari, misalnya:</p>
                    <span class="path">C:\Users\NamaAnda\Downloads\</span>
                    <p>Tidak perlu mengganti nama atau mengekstrak berkas tersebut.</p>
                </li>
                <li>
                    <strong>Hubungkan printer</strong>
                    <p>Pasang printer dot-matrix / thermal (misalnya Epson LQ-310) ke komputer dan pastikan printer sudah terdeteksi serta driver terpasang di sistem operasi.</p>
                </li>
                <li>
                    <strong>Buka menu Advanced → Site Manager</strong>
                    <p>Klik ikon <strong>QZ Tray</strong> di menu bawah lambang printer pada system tray (pojok kanan bawah), lalu pilih <strong>Advanced</strong> → <strong>Site Manager</strong>.</p>
                </li>
                <li>
                    <strong>Tambah sertifikat lewat Browse</strong>
                    <p>Pada tab <strong>Allowed</strong>, tekan tombol tambah / <strong>Browse...</strong>, lalu arahkan ke berkas yang baru diunduh tadi di folder <code>Downloads</code> (<code>digital-certificate.txt</code> atau <code>private-key.pem</code>) dan klik <strong>Open</strong>.</p>
                    <ul>
                        <li>Centang <strong>Use strict certificate mode</strong> bila diminta, lalu tekan <strong>Close</strong>.</li>
                        <li>Pastikan entri muncul di daftar <strong>Allowed</strong> dengan status hijau <strong>Trusted</strong> / <strong>Verified by QZ Industries, LLC</strong> serta <strong>Valid From</strong> – <strong>Valid To</strong> masih berlaku.</li>
                    </ul>
                </li>
                <li>
                    <strong>Biarkan QZ Tray tetap berjalan</strong>
                    <p>Jangan menutup QZ Tray dari tray saat mencetak. Aplikasi akan menerima perintah cetak dari browser lewat koneksi lokal <code>localhost:8181</code>.</p>
                </li>
            </ol>
        </div>
    </section>
    <section class="panel">
        <div class="panel-head">Cara pakai printer <small>Contoh: halaman Transaksi baru (Sales Create)</small></div>
        <div class="panel-body">
            <ol class="steps">
                <li>
                    <strong>Buat transaksi di halaman Sales Create</strong>
                    <p>Buka <strong>Transaksi</strong> → <strong>Penjualan</strong> → <strong>Transaksi baru</strong>. Isi pelanggan &amp; kendaraan, tambahkan item jasa/spare part, atur qty, harga satuan, dan diskon, lalu tentukan metode &amp; jumlah bayar pada Ringkasan Pembayaran.</p>
                </li>
                <li>
                    <strong>Klik “Simpan &amp; Cetak Invoice”</strong>
                    <p>Nota diposting, stok dan piutang tercatat, lalu Anda diarahkan ke halaman detail invoice.</p>
                </li>
                <li>
                    <strong>Pilih printer</strong>
                    <p>Di halaman invoice klik <strong>Pilih/ganti printer</strong>. QZ Tray akan membaca daftar printer yang terdeteksi; pilih printer target (misalnya <code>EPSON LQ-310</code>) pada dropdown, lalu klik <strong>Simpan printer</strong>. Pilihan ini disimpan untuk akun yang sedang login.</p>
                </li>
                <li>
                    <strong>Cetak nota</strong>
                    <p>Klik <strong>Cetak Dot Matrix (QZ)</strong>. Status di samping tombol akan menampilkan proses hingga <strong>Berhasil dikirim ke antrean &lt;nama printer&gt;</strong>.</p>
                </li>
                <li>
                    <strong>Catatan</strong>
                    <p>Untuk cetak biasa/PDF tetap gunakan <strong>Cetak nota (PDF)</strong>, dan <strong>Simulasi 16 item</strong> dapat dipakai untuk memeriksa layout tanpa printer fisik. Jika muncul pesan “QZ Tray belum terdeteksi”, pastikan ikon QZ Tray masih aktif di system tray lalu muat ulang halaman.</p>
                </li>
            </ol>
        </div>
    </section>
</main>
<script>
    document.querySelectorAll('.nav-group-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            document.getElementById(toggle.getAttribute('aria-controls')).hidden = expanded;
        });
    });
</script>
@include('partials.menu-icons')
@include('partials.tutorial-modal')
</body>
</html>
