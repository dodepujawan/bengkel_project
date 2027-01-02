<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Master Jasa | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--red:#b8453d}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}button,input,select,textarea{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}.sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5;overflow:auto}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-submenu{padding-left:7px}.nav-link{height:38px;padding:0 11px;display:flex;align-items:center;gap:9px;color:#b8c5bd;border-radius:7px;margin-bottom:2px;font-size:14px}.nav-link.active,.nav-link:hover{background:#2c4239;color:#fff}.nav-submenu form{margin:0}.nav-submenu form button{width:100%;border:0;background:transparent;text-align:left}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px}.side-bottom strong{display:block;color:#ecf0ea;font-size:13px}.workspace{margin-left:238px;padding:0 38px 44px;max-width:1600px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:13px}.user{display:flex;align-items:center;gap:10px;font-size:13px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700;color:var(--ink)}.page-head{display:flex;align-items:flex-end;justify-content:space-between;padding:27px 0 23px}.eyebrow{font-size:11px;color:var(--green);font-weight:700;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:13px}.panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:16px}.panel-head{padding:16px 18px;border-bottom:1px solid var(--line);font:600 16px 'Space Grotesk',sans-serif;display:flex;justify-content:space-between;align-items:center;gap:10px}.panel-head small{color:var(--muted);font-weight:400;font-size:13px}.panel-body{padding:16px 18px}.form-grid{display:grid;grid-template-columns:1.2fr 2fr 1fr 1fr auto;gap:12px;align-items:end}.form-field label{display:block;font-size:12px;font-weight:700;color:#52635b;margin-bottom:6px}.form-field input,.form-field select,.form-field textarea{width:100%;min-height:40px;border:1px solid var(--line);border-radius:6px;padding:8px 11px;background:#fff}.form-field textarea{min-height:64px;resize:vertical}.btn{border:1px solid var(--line);background:var(--white);color:var(--ink);height:40px;padding:0 14px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;white-space:nowrap}.btn-primary{background:var(--green);border-color:var(--green);color:#fff}.btn-danger{color:var(--red)}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:720px}th{text-align:left;color:#87928d;font-weight:600;font-size:10px;text-transform:uppercase;padding:10px 12px;background:#fbfcfa;border-bottom:1px solid var(--line);white-space:nowrap}td{padding:10px 12px;border-bottom:1px solid #edf0ed;font-size:13px;vertical-align:middle}.row{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.code{font-family:ui-monospace,monospace;font-size:12px;color:var(--green);font-weight:600}.sub{font-size:11px;color:var(--muted);margin-top:3px}.status{display:inline-block;padding:3px 7px;border-radius:4px;font-size:10px;font-weight:700}.status.active{background:var(--green-soft);color:#205d43}.status.inactive{background:#f0e8e6;color:#8f4e29}.notice{padding:11px 14px;border-radius:6px;margin:0 0 15px;font-size:13px}.notice.success{background:var(--green-soft);color:#205d43}.notice.error{background:#fff0e5;color:#8f4e29}.empty{padding:20px;text-align:center;color:var(--muted)}.pagination{margin-top:16px}.pagination svg{width:18px}dialog{border:0;border-radius:8px;padding:0;box-shadow:0 20px 60px rgba(20,40,33,.25);width:min(520px,calc(100% - 24px))}dialog::backdrop{background:rgba(23,37,34,.45)}.dialog-head{display:flex;justify-content:space-between;align-items:center;padding:16px 20px;border-bottom:1px solid var(--line);font:600 16px 'Space Grotesk',sans-serif}.dialog-body{padding:18px 20px;display:grid;gap:12px}.dialog-foot{display:flex;justify-content:flex-end;gap:8px;padding:14px 20px;border-top:1px solid var(--line)}.remove-btn{border:0;background:transparent;color:var(--muted);font-size:20px;line-height:1}@media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.page-head{align-items:flex-start;flex-direction:column;padding:22px 0 16px}.form-grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="workspace">
    <header class="topbar"><span class="crumb">Bengkel / Master / Jasa</span><div class="user"><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div></header>
    <section class="page-head"><div><div class="eyebrow">Master jasa</div><h1>Master Jasa</h1><p>Kelola daftar jasa bengkel yang dapat dipilih saat transaksi penjualan.</p></div></section>
    @if (session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif

    <section class="panel"><div class="panel-head">Tambah Jasa</div><div class="panel-body"><form class="form-grid" method="POST" action="{{ route('services.store') }}">@csrf
        <div class="form-field"><label for="serviceCode">Kode *</label><input id="serviceCode" name="code" maxlength="80" placeholder="JSA-GANTI-OLI" value="{{ old('code') }}" required></div>
        <div class="form-field"><label for="serviceName">Nama Jasa *</label><input id="serviceName" name="name" maxlength="160" placeholder="Ganti Oli Mesin" value="{{ old('name') }}" required></div>
        <div class="form-field"><label for="serviceDuration">Durasi (menit) *</label><input id="serviceDuration" name="duration_minutes" type="text" inputmode="numeric" autocomplete="off" placeholder="30" value="{{ old('duration_minutes', 0) }}" required></div>
        <div class="form-field"><label for="servicePrice">Harga (Rp) *</label><input id="servicePrice" name="price" type="text" inputmode="decimal" autocomplete="off" placeholder="15000" value="{{ old('price') }}" required></div>
        <div class="form-field" style="display:flex;align-items:flex-end"><button class="btn btn-primary" type="submit">Tambah</button></div>
        <div class="form-field" style="grid-column:1/-1"><label for="serviceDescription">Deskripsi</label><textarea id="serviceDescription" name="description" maxlength="1000" placeholder="Penjelasan singkat pekerjaan">{{ old('description') }}</textarea></div>
    </form></div></section>

     <section class="panel"><div class="panel-head">Daftar Jasa <small>{{ $services->total() }} jasa</small></div><div class="table-wrap"><table class="mobile-table-wide"><thead><tr><th>KODE</th><th>NAMA JASA</th><th class="right">DURASI</th><th class="right">HARGA</th><th>STATUS</th><th>AKSI</th></tr></thead><tbody>
        @forelse ($services as $service)
            <tr>
                <td><span class="code">{{ $service->code }}</span></td>
                <td>{{ $service->name }}@if ($service->description)<div class="sub">{{ $service->description }}</div>@endif</td>
                <td class="right">{{ $service->duration_minutes }} menit</td>
                <td class="right">Rp {{ number_format((float) $service->price, 0, ',', '.') }}</td>
                <td><span class="status {{ $service->is_active ? 'active' : 'inactive' }}">{{ $service->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td><div class="row">
                    <button type="button" class="btn" data-edit-service data-code="{{ $service->code }}" data-name="{{ $service->name }}" data-description="{{ $service->description }}" data-duration="{{ $service->duration_minutes }}" data-price="{{ $service->price }}" data-action="{{ route('services.update', $service) }}">Ubah</button>
                    <form method="POST" action="{{ route('services.destroy', $service) }}" onsubmit="return confirm('Hapus jasa {{ addslashes($service->name) }}?')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">{{ $service->is_active ? 'Hapus / Nonaktifkan' : 'Hapus' }}</button></form>
                </div></td>
            </tr>
        @empty
            <tr><td colspan="6"><div class="empty">Belum ada jasa. Tambahkan jasa pertama di atas.</div></td></tr>
        @endforelse
    </tbody></table></div>@if ($services->hasPages())<div class="pagination"><span>Menampilkan {{ $services->firstItem() }}–{{ $services->lastItem() }} dari {{ $services->total() }} jasa</span>{{ $services->links() }}</div>@endif</section>
</main>

<dialog id="editServiceDialog">
    <div class="dialog-head"><span>Ubah Jasa</span><button class="remove-btn" type="button" id="closeEditDialog" aria-label="Tutup">×</button></div>
    <form id="editServiceForm" method="POST" action="">
        @csrf @method('PUT')
        <div class="dialog-body">
            <div class="form-field"><label for="editCode">Kode *</label><input id="editCode" name="code" maxlength="80" required></div>
            <div class="form-field"><label for="editName">Nama Jasa *</label><input id="editName" name="name" maxlength="160" required></div>
            <div class="form-field"><label for="editDuration">Durasi (menit) *</label><input id="editDuration" name="duration_minutes" type="text" inputmode="numeric" autocomplete="off" required></div>
            <div class="form-field"><label for="editPrice">Harga (Rp) *</label><input id="editPrice" name="price" type="text" inputmode="decimal" autocomplete="off" required></div>
            <div class="form-field"><label for="editDescription">Deskripsi</label><textarea id="editDescription" name="description" maxlength="1000"></textarea></div>
        </div>
        <div class="dialog-foot"><button class="btn" type="button" id="cancelEditDialog">Batal</button><button class="btn btn-primary" type="submit">Simpan</button></div>
    </form>
</dialog>

<script>
    document.querySelectorAll('.nav-group-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            document.getElementById(toggle.getAttribute('aria-controls')).hidden = expanded;
        });
    });

    const editDialog = document.getElementById('editServiceDialog');
    const editForm = document.getElementById('editServiceForm');
    document.querySelectorAll('[data-edit-service]').forEach((button) => {
        button.addEventListener('click', () => {
            editForm.action = button.dataset.action;
            document.getElementById('editCode').value = button.dataset.code;
            document.getElementById('editName').value = button.dataset.name;
            document.getElementById('editDuration').value = button.dataset.duration;
            document.getElementById('editPrice').value = button.dataset.price;
            document.getElementById('editDescription').value = button.dataset.description || '';
            editDialog.showModal();
        });
    });
    document.getElementById('closeEditDialog').addEventListener('click', () => editDialog.close());
    document.getElementById('cancelEditDialog').addEventListener('click', () => editDialog.close());
</script>
@include('partials.menu-icons')
@include('partials.tutorial-modal')
</body>
</html>
