<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Sesi Berakhir | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--green:#176d52;--lime:#d8f16a;--muted:#75817c;--line:#e4e9e5}*{box-sizing:border-box}body{margin:0;min-height:100vh;background:#f2f5ef;color:var(--ink);font:15px 'DM Sans',sans-serif;display:grid;grid-template-columns:1.04fr .96fr}.visual{position:relative;overflow:hidden;background:#172522;color:#f2f6ef;padding:40px 7vw;display:flex;flex-direction:column;justify-content:space-between}.visual:before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 18% 72%,#355949 0,transparent 38%),linear-gradient(145deg,transparent 53%,#263b32 53%,#263b32 53.2%,transparent 53.2%);opacity:.85}.visual>*{position:relative}.visual-copy{max-width:540px;padding:70px 0}.eyebrow{color:var(--lime);font-size:11px;font-weight:700;letter-spacing:1.4px;text-transform:uppercase}.visual h1{font:600 clamp(38px,5vw,68px)/1.02 'Space Grotesk',sans-serif;margin:15px 0}.visual p{max-width:390px;color:#b8c5bd;font-size:15px;line-height:1.8}.visual-foot{font-size:12px;color:#9eaca4}.panel-side{display:grid;place-items:center;padding:35px}.panel{width:min(430px,100%);background:#fff;border:1px solid var(--line);border-radius:14px;padding:34px;box-shadow:0 18px 50px rgba(23,37,34,.06)}.badge{display:inline-flex;align-items:center;gap:8px;background:#f4f8e4;color:#5c6b22;border:1px solid #e2edb8;border-radius:999px;padding:5px 11px;font-size:11px;font-weight:700;letter-spacing:.4px;text-transform:uppercase}.badge:before{content:'';width:7px;height:7px;border-radius:50%;background:var(--green)}.panel h2{font:600 28px 'Space Grotesk',sans-serif;margin:18px 0 8px}.sub{color:var(--muted);font-size:13px;line-height:1.7;margin:0 0 22px}.notice{background:#f7f9f4;border-left:3px solid var(--green);border-radius:0 8px 8px 0;padding:13px 15px;color:#58655e;font-size:12px;line-height:1.65;margin-bottom:24px}.notice strong{color:var(--ink)}.actions{display:grid;gap:10px}button{font:700 13px 'DM Sans',sans-serif;border-radius:7px;padding:12px 16px;cursor:pointer;text-align:center;width:100%}.primary{background:var(--green);color:#fff;border:1px solid var(--green)}.primary:hover{background:#125c45}.secondary{background:#fff;color:var(--ink);border:1px solid var(--line);font:700 13px 'DM Sans',sans-serif;padding:11px 16px;border-radius:7px;text-align:center;text-decoration:none}.secondary:hover{background:var(--paper)}.hint{border-top:1px dashed var(--line);margin-top:22px;padding-top:16px;color:#8b968f;font-size:11px;line-height:1.6}.mobile-brand{display:none;margin-bottom:24px}@media (max-width:860px){body{grid-template-columns:1fr}.visual{display:none}.panel-side{padding:24px}.mobile-brand{display:block}.panel{padding:26px}}
    </style>
</head>
<body>
    <section class="visual">
        <div>@include('partials.workshop-logo', ['width' => '220px'])</div>
        <div class="visual-copy"><div class="eyebrow">Sesi tidak aktif</div><h1>Waktunya segarkan halaman.</h1><p>Demi keamanan, setiap formulir memiliki batas waktu. Ambil token baru dengan memuat ulang halaman, lalu lanjutkan pekerjaan Anda.</p></div>
        <div class="visual-foot">FinLedger Workshop · Sistem persediaan spare part</div>
    </section>

    <main class="panel-side">
        <div class="panel">
            <div class="mobile-brand">@include('partials.workshop-logo', ['width' => '180px'])</div>
            <span class="badge">Kode 419 · Kedaluwarsa</span>
            <h2>Sesi sudah berakhir</h2>
            <p class="sub">Formulir yang Anda buka sudah tidak berlaku, jadi pengisiannya belum tersimpan. Muat ulang halaman untuk mendapatkan sesi baru.</p>
            <div class="notice"><strong>Yang bisa Anda lakukan:</strong> salin dulu data yang sedang diisi jika perlu, lalu muat ulang halaman dan ulangi aksi terakhir Anda.</div>
            <div class="actions">
                <button type="button" class="primary" data-reload>Muat ulang halaman</button>
                <a class="secondary" href="{{ route('inventory.index') }}">Kembali ke beranda</a>
            </div>
            <div class="hint">Jika Anda masih melihat halaman ini setelah memuat ulang, silakan masuk kembali atau hubungi administrator.</div>
        </div>
    </main>

    <script>
        document.querySelector('[data-reload]')?.addEventListener('click', () => window.location.reload());
    </script>
</body>
</html>
