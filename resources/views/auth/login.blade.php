<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--green:#176d52;--lime:#d8f16a;--muted:#75817c;--line:#e4e9e5}*{box-sizing:border-box}body{margin:0;min-height:100vh;background:#f2f5ef;color:var(--ink);font:15px 'DM Sans',sans-serif;display:grid;grid-template-columns:1.04fr .96fr}.visual{position:relative;overflow:hidden;background:#172522;color:#f2f6ef;padding:40px 7vw;display:flex;flex-direction:column;justify-content:space-between}.visual:before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 18% 72%,#355949 0,transparent 38%),linear-gradient(145deg,transparent 53%,#263b32 53%,#263b32 53.2%,transparent 53.2%);opacity:.85}.visual>*{position:relative}.brand{display:flex;align-items:center;gap:12px}.brand-mark{width:39px;height:39px;background:var(--lime);color:var(--ink);border-radius:10px;display:grid;place-items:center}.brand strong{font:700 17px 'Space Grotesk',sans-serif}.brand small{display:block;color:#a6b3ac;font-size:11px;margin-top:3px}.visual-copy{max-width:540px;padding:70px 0}.eyebrow{color:var(--lime);font-size:11px;font-weight:700;letter-spacing:0;text-transform:uppercase}.visual h1{font:600 clamp(38px,5vw,68px)/1.02 'Space Grotesk',sans-serif;letter-spacing:0;margin:15px 0}.visual p{max-width:390px;color:#b8c5bd;font-size:15px;line-height:1.8}.visual-foot{font-size:12px;color:#9eaca4}.login-side{display:grid;place-items:center;padding:35px}.login-box{width:min(390px,100%)}.mobile-brand{display:none}.login-box h2{font:600 27px 'Space Grotesk',sans-serif;letter-spacing:0;margin:0 0 7px}.sub{color:var(--muted);font-size:13px;margin:0 0 28px}.field{display:flex;flex-direction:column;gap:7px;margin:15px 0}.field label{font-size:12px;font-weight:700;color:#526158}.field input{height:43px;border:1px solid var(--line);border-radius:6px;padding:0 12px;font:14px 'DM Sans',sans-serif;outline:none;background:white}.field input:focus{border-color:#5a9a7b;box-shadow:0 0 0 3px #176d5212}.error{color:#a64038;font-size:12px;margin-top:5px}.remember{display:flex;align-items:center;gap:7px;font-size:12px;color:var(--muted);margin:14px 0 19px}.remember input{accent-color:var(--green)}button{width:100%;height:43px;background:var(--green);border:0;border-radius:6px;color:white;font:600 13px 'DM Sans',sans-serif;cursor:pointer}button:hover{background:#10573f}.hint{border-top:1px solid var(--line);margin-top:24px;padding-top:17px;font-size:11px;line-height:1.7;color:var(--muted)}@media(max-width:760px){body{grid-template-columns:1fr}.visual{display:none}.login-side{padding:24px;min-height:100vh}.mobile-brand{display:flex;margin-bottom:42px}.login-box h2{font-size:25px}}
    </style>
</head>
<body>
    <section class="visual">
        <div class="brand">@include('partials.workshop-logo', ['width' => '220px'])</div>
        <div class="visual-copy"><div class="eyebrow">Operasional lebih tertata</div><h1>Semua spare part, satu kendali.</h1><p>Persediaan bengkel yang rapi dimulai dari data yang tepat. Masuk untuk mengelola katalog, memantau stok, dan mencatat setiap pergerakan barang.</p></div>
        <div class="visual-foot">FinLedger Workshop · Sistem persediaan spare part</div>
    </section>
    <main class="login-side"><div class="login-box">
        <div class="brand mobile-brand">@include('partials.workshop-logo', ['width' => '180px'])</div><h2>Selamat datang</h2><p class="sub">Masuk untuk membuka dashboard bengkel.</p>
        <form method="POST" action="{{ route('login.store') }}">@csrf
            <div class="field"><label for="email">Alamat email</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>@error('email')<span class="error">{{ $message }}</span>@enderror</div>
            <div class="field"><label for="password">Kata sandi</label><input id="password" name="password" type="password" autocomplete="current-password" required>@error('password')<span class="error">{{ $message }}</span>@enderror</div>
            <label class="remember"><input type="checkbox" name="remember" value="1">Ingat saya di perangkat ini</label>
            <button type="submit">Masuk ke dashboard</button>
        </form>
        <div class="hint">Akses hanya untuk pengguna bengkel yang terdaftar. Hubungi administrator jika Anda membutuhkan akun.</div>
    </div></main>
</body>
</html>