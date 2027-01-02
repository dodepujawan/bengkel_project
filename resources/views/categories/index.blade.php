<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Master kategori | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--red:#b8453d}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}button,input{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}.sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5;overflow:auto}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-submenu{padding-left:7px}.nav-link{height:38px;padding:0 11px;display:flex;align-items:center;gap:9px;color:#b8c5bd;border-radius:7px;margin-bottom:2px;font-size:14px}.nav-link.active,.nav-link:hover{background:#2c4239;color:#fff}.nav-submenu form{margin:0}.nav-submenu form button{width:100%;border:0;background:transparent;text-align:left}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px}.side-bottom strong{display:block;color:#ecf0ea;font-size:13px}.workspace{margin-left:238px;padding:0 38px 44px;max-width:1600px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:13px}.user{display:flex;align-items:center;gap:10px;font-size:13px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700;color:var(--ink)}.page-head{display:flex;align-items:flex-end;justify-content:space-between;padding:27px 0 23px}.eyebrow{font-size:11px;color:var(--green);font-weight:700;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:13px}.panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:16px}.panel-head{padding:16px 18px;border-bottom:1px solid var(--line);font:600 16px 'Space Grotesk',sans-serif;display:flex;justify-content:space-between;align-items:center;gap:10px}.panel-head small{color:var(--muted);font-weight:400;font-size:13px}.panel-body{padding:16px 18px}.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.form-field label{display:block;font-size:12px;font-weight:700;color:#52635b;margin-bottom:6px}.form-field input{width:100%;min-height:40px;border:1px solid var(--line);border-radius:6px;padding:8px 11px;background:#fff}.form-actions{grid-column:1/-1;display:flex;justify-content:flex-end}.btn{border:1px solid var(--line);background:var(--white);color:var(--ink);height:38px;padding:0 13px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;white-space:nowrap}.btn-primary{background:var(--green);border-color:var(--green);color:#fff}.btn-danger{color:var(--red)}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:600px}th{text-align:left;color:#87928d;font-weight:600;font-size:10px;text-transform:uppercase;padding:10px 12px;background:#fbfcfa;border-bottom:1px solid var(--line);white-space:nowrap}td{padding:10px 12px;border-bottom:1px solid #edf0ed;font-size:13px;vertical-align:middle}.row{display:flex;align-items:center;gap:10px;flex-wrap:wrap}.row input{flex:1}.notice{padding:11px 14px;border-radius:6px;margin:0 0 15px;font-size:13px}.notice.success{background:var(--green-soft);color:#205d43}.notice.error{background:#fff0e5;color:#8f4e29}.empty{padding:20px;text-align:center;color:var(--muted)}.pagination{margin-top:16px}.pagination svg{width:18px}@media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.page-head{align-items:flex-start;flex-direction:column;padding:22px 0 16px}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="workspace">
    <header class="topbar"><span class="crumb">Bengkel / Master / Kategori</span><div class="user"><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div></header>
    <section class="page-head"><div><div class="eyebrow">Master kategori</div><h1>Master Kategori</h1><p>Kelola kategori barang; menghapus kategori tidak menghapus barang yang memakainya.</p></div></section>
    @if (session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
    <section class="panel"><div class="panel-head">Tambah kategori baru</div><div class="panel-body"><form method="POST" action="{{ route('categories.store') }}">@csrf
        <div class="form-grid"><div class="form-field"><label for="category-name">Nama kategori *</label><input id="category-name" name="name" value="{{ old('_method') ? '' : old('name') }}" maxlength="100" required placeholder="Contoh: Sistem pengereman"></div><div class="form-field" style="display:flex;align-items:flex-end"><button class="btn btn-primary" type="submit">Tambah kategori</button></div></div>
    </form></div></section>
     <section class="panel"><div class="panel-head">Daftar kategori <small>{{ $categories->total() }} kategori</small></div><div class="table-wrap"><table class="mobile-table-medium"><thead><tr><th>NAMA KATEGORI</th><th>JUMLAH BARANG</th><th>AKSI</th></tr></thead><tbody>
        @forelse ($categories as $category)
            <tr>
                <td><form id="category-{{ $category->id }}" method="POST" action="{{ route('categories.update', $category) }}">@csrf @method('PUT')<input name="name" aria-label="Nama kategori {{ $category->name }}" value="{{ (string) old('category_id') === (string) $category->id ? old('name') : $category->name }}" required maxlength="100" style="min-height:40px;border:1px solid var(--line);border-radius:6px;padding:8px 11px;width:100%;max-width:340px"></form></td>
                <td>{{ $category->spare_parts_count }}</td>
                <td><div class="row"><button class="btn" type="submit" form="category-{{ $category->id }}">Simpan</button><form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini? Barang tetap tersimpan tanpa kategori ini.')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Hapus</button></form></div></td>
            </tr>
        @empty
            <tr><td colspan="3"><div class="empty">Belum ada kategori. Tambahkan melalui form di atas.</div></td></tr>
        @endforelse
    </tbody></table></div>@if ($categories->hasPages())<div class="pagination"><span>Menampilkan {{ $categories->firstItem() }}–{{ $categories->lastItem() }} dari {{ $categories->total() }} kategori</span>{{ $categories->links() }}</div>@endif</section>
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
