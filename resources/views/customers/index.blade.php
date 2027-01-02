<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Master customer | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--red:#b8453d;--shadow:0 12px 32px rgba(20,40,33,.12)}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}button,input{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}.sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5;overflow-y:auto}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}.brand-mark{width:37px;height:37px;background:var(--lime);color:var(--ink);display:grid;place-items:center;border-radius:10px}.brand strong{display:block;font:700 17px 'Space Grotesk',sans-serif}.brand small{display:block;color:#a6b3ac;font-size:11px;margin-top:3px}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;align-items:center;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-chevron{font-size:16px;transition:transform .15s}.nav-group-toggle[aria-expanded=true] .nav-chevron{transform:rotate(180deg)}.nav-submenu{padding-left:7px}.nav-link{height:38px;padding:0 11px;display:flex;align-items:center;color:#b8c5bd;border-radius:7px;margin-bottom:2px;font-size:14px}.nav-link.active,.nav-link:hover{background:#2c4239;color:#fff}.nav-submenu form{margin:0}.nav-submenu form button{width:100%;border:0;background:transparent;text-align:left}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px}.side-bottom strong{display:block;color:#ecf0ea;font-size:13px}.workspace{margin-left:238px;padding:0 38px 44px;max-width:1500px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:13px}.user{display:flex;align-items:center;gap:10px;font-size:13px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700}.page-head{display:flex;align-items:end;justify-content:space-between;padding:27px 0 20px}.eyebrow{font-size:11px;color:var(--green);font-weight:700;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:13px}.panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:16px}.panel-head{padding:16px 18px;border-bottom:1px solid var(--line);font:600 16px 'Space Grotesk',sans-serif}.panel-body{padding:18px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;max-width:700px}.form-field{display:flex;flex-direction:column;gap:6px}.form-field label{font-size:11px;color:#53625b;font-weight:700}.form-field input{width:100%;height:38px;border:1px solid var(--line);border-radius:5px;padding:8px 10px;outline:none;font-size:13px}.form-field input:focus{border-color:#5a9a7b;box-shadow:0 0 0 3px #176d5212}.form-field.full{grid-column:1/-1}.btn{border:1px solid var(--line);background:var(--white);color:var(--ink);height:36px;padding:0 12px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;gap:7px;font-size:12px;font-weight:600;white-space:nowrap}.btn-primary{background:var(--green);border-color:var(--green);color:white}.btn-danger{color:var(--red)}.form-actions{display:flex;justify-content:flex-end;gap:7px}.notice{padding:11px 14px;border-radius:6px;margin:0 0 15px;font-size:13px}.notice.success{background:var(--green-soft);color:#205d43}.notice.error{background:#fff0e5;color:#8f4e29}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:680px}th{text-align:left;color:#87928d;font-weight:600;font-size:11px;padding:11px 13px;background:#fbfcfa;border-bottom:1px solid var(--line);white-space:nowrap}td{padding:10px 13px;border-bottom:1px solid #edf0ed;font-size:12px;vertical-align:middle}tbody tr:last-child td{border-bottom:0}.row-form{display:grid;grid-template-columns:minmax(150px,1fr) minmax(140px,.7fr) auto;gap:8px;align-items:center}.row-form input{height:34px;border:1px solid var(--line);border-radius:5px;padding:7px 9px;font-size:12px;min-width:0}.row-actions{display:flex;gap:6px}.pagination{padding:12px 16px;border-top:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;color:var(--muted);font-size:12px}.pagination nav{display:flex;gap:4px}.pagination a,.pagination span{padding:6px 9px;border:1px solid var(--line);border-radius:4px}.empty{text-align:center;padding:30px;color:var(--muted)}@media(max-width:1000px){.workspace{margin-left:210px;padding:0 22px 34px}.sidebar{width:210px}}@media(max-width:720px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.topbar{height:58px}.page-head{padding:22px 0 16px;align-items:flex-start;flex-direction:column;gap:10px}.page-head h1{font-size:24px}.row-form{grid-template-columns:1fr 1fr}.row-actions{grid-column:1/-1;justify-content:flex-end}}
    </style>
    <style>
        .customer-dialog{width:min(720px,calc(100% - 28px));max-height:88vh;padding:0;border:1px solid var(--line);border-radius:10px;background:#fff;color:var(--ink);box-shadow:0 24px 70px #17252244}
        .customer-dialog::backdrop{background:#10211dcc}.customer-dialog form{padding:20px}.customer-dialog h2{margin:0;font:600 20px 'Space Grotesk',sans-serif}
        .customer-dialog-head,.customer-dialog-foot{display:flex;justify-content:space-between;align-items:center;gap:12px;padding-bottom:15px;border-bottom:1px solid var(--line)}
        .customer-dialog-body{display:grid;grid-template-columns:1fr 1fr;gap:12px;padding:17px 0}
        .customer-dialog-body .form-field{min-width:0}.customer-dialog-body textarea,.customer-dialog-body select{width:100%;min-height:38px;border:1px solid var(--line);border-radius:5px;padding:8px 10px;font:inherit;font-size:13px}
        .customer-dialog-body textarea{min-height:68px;resize:vertical}.customer-dialog-body .full{grid-column:1/-1}
        .customer-dialog-foot{justify-content:flex-end;padding:15px 0 0;border-top:1px solid var(--line);border-bottom:0}
        .customer-actions{display:flex;align-items:center;gap:7px}.customer-actions form{margin:0}
        .customer-actions form button{margin:0!important}.sub{margin-top:3px;color:var(--muted);font-size:11px}table{min-width:880px}
        .customer-search{display:flex;gap:9px;align-items:center;flex-wrap:wrap}.customer-search input{flex:1 1 260px;min-width:0;height:36px;border:1px solid var(--line);border-radius:5px;padding:6px 10px;font:inherit;font-size:13px}
        @media(max-width:720px){.customer-dialog-body{grid-template-columns:1fr}.customer-dialog-body .full{grid-column:auto}.customer-actions{align-items:flex-start;flex-direction:column}.customer-search input{flex-basis:100%}.customer-dialog form{padding:14px}.customer-dialog-body{gap:10px;padding:12px 0}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="workspace">
    <header class="topbar"><span class="crumb">Bengkel / Master / Customer</span><div class="user"><span>{{ now()->format('d/m/Y') }}</span><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div></header>
    <section class="page-head"><div><div class="eyebrow">Data master</div><h1>Customer</h1><p>Kelola data customer dan kendaraan untuk dipilih saat transaksi.</p></div><button class="btn btn-primary" type="button" data-open-customer>Tambah customer</button></section>
    <form class="panel customer-search" method="GET" action="{{ route('customers.index') }}" role="search"><input type="search" name="q" value="{{ $search }}" placeholder="Cari kode, nama, atau nomor HP customer..." aria-label="Cari customer"><button class="btn" type="submit">Cari</button>@if ($search !== '')<a class="btn" href="{{ route('customers.index') }}">Reset</a>@endif</form>
    @if (session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
    <dialog class="customer-dialog" id="customerDialog" aria-labelledby="customerDialogTitle">
        <form id="customerForm" method="POST" action="{{ route('customers.store') }}">
            @csrf
            <input id="customer-method" name="_method" type="hidden" value="PUT" disabled>
            <input id="customer-id" name="customer_id" type="hidden">
            <div class="customer-dialog-head"><div><h2 id="customerDialogTitle">Tambah customer</h2><p class="help">Kode otomatis dibuat bila kolom kode dikosongkan. Data kendaraan bersifat opsional.</p></div><button class="btn" type="button" data-close-customer>Tutup</button></div>
            <div class="customer-dialog-body">
                <div class="form-field"><label for="customer-code">Kode customer (opsional)</label><input id="customer-code" name="code" maxlength="24" value="{{ old('code') }}" placeholder="Otomatis jika kosong"></div>
                <div class="form-field"><label for="customer-name">Nama customer *</label><input id="customer-name" name="name" maxlength="160" value="{{ old('name') }}" required></div>
                <div class="form-field"><label for="customer-phone">Nomor HP</label><input id="customer-phone" name="phone" maxlength="40" value="{{ old('phone') }}"></div>
                <div class="form-field"><label for="customer-email">Email</label><input id="customer-email" name="email" type="email" maxlength="160" value="{{ old('email') }}"></div>
                <div class="form-field"><label for="customer-default-price-source">Harga default penjualan</label><select id="customer-default-price-source" name="default_price_source" required>@foreach ($hjNames as $source => $label)<option value="{{ $source }}" @selected(old('default_price_source', 'hj1') === $source)>{{ $label }}</option>@endforeach</select></div>
                <div class="form-field full"><label for="customer-address">Alamat</label><textarea id="customer-address" name="address" maxlength="1000">{{ old('address') }}</textarea></div>
                <div class="form-field"><label for="customer-vehicle-plate">Plat motor (opsional)</label><input id="customer-vehicle-plate" name="vehicle_plate" maxlength="24" value="{{ old('vehicle_plate') }}" placeholder="B 1234 XYZ"></div>
                <div class="form-field"><label for="customer-vehicle-color">Warna motor (opsional)</label><input id="customer-vehicle-color" name="vehicle_color" maxlength="40" value="{{ old('vehicle_color') }}"></div>
                <div class="form-field"><label for="customer-vehicle-year">Tahun motor (opsional)</label><input id="customer-vehicle-year" name="vehicle_year" type="number" min="1900" max="2100" value="{{ old('vehicle_year') }}"></div>
            </div>
            <div class="customer-dialog-foot"><button class="btn" type="button" data-close-customer>Batal</button><button class="btn btn-primary" id="customer-submit" type="submit">Simpan customer</button></div>
        </form>
    </dialog>
    <section class="panel">
        <div class="panel-head">Daftar customer <small style="font:400 12px 'DM Sans',sans-serif;color:var(--muted)">{{ $customers->total() }} data</small></div>
        <div class="table-wrap"><table><thead><tr><th>KODE</th><th>CUSTOMER</th><th>KONTAK</th><th>KENDARAAN</th><th>AKSI</th></tr></thead><tbody>
            @forelse ($customers as $customer)
                <tr>
                    <td><strong>{{ $customer->code ?: '—' }}</strong></td>
                    <td><strong>{{ $customer->name }}</strong><div class="sub">{{ $customer->address ?: 'Alamat belum diisi' }}</div></td>
                    <td>{{ $customer->phone ?: '—' }}<div class="sub">{{ $customer->email ?: 'Email belum diisi' }}</div></td>
                    <td>{{ $customer->vehicle_plate ?: '—' }}<div class="sub">{{ collect([$customer->vehicle_color, $customer->vehicle_year])->filter()->implode(' · ') ?: 'Tanpa data kendaraan' }}</div><div class="sub">Harga default: {{ $hjNames[$customer->default_price_source] ?? strtoupper($customer->default_price_source ?: 'hj1') }}</div></td>
                    <td><div class="customer-actions">
                        <button class="btn" type="button" data-edit-customer-id="{{ $customer->id }}" data-update-url="{{ route('customers.update', $customer) }}" data-code="{{ $customer->code }}" data-name="{{ $customer->name }}" data-address="{{ $customer->address }}" data-phone="{{ $customer->phone }}" data-email="{{ $customer->email }}" data-vehicle-plate="{{ $customer->vehicle_plate }}" data-vehicle-color="{{ $customer->vehicle_color }}" data-vehicle-year="{{ $customer->vehicle_year }}" data-default-price-source="{{ $customer->default_price_source ?: 'hj1' }}">Edit</button>
                        <form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Hapus customer {{ addslashes($customer->name) }}? Transaksi sebelumnya tetap menyimpan data customer.')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Hapus</button></form>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="5"><div class="empty">Belum ada customer. Gunakan tombol tambah customer.</div></td></tr>
            @endforelse
        </tbody></table></div>
        @if ($customers->hasPages())<div class="pagination"><span>Menampilkan {{ $customers->firstItem() }}–{{ $customers->lastItem() }} dari {{ $customers->total() }} customer</span>{{ $customers->links() }}</div>@endif
    </section>
</main>
<script>
    const customerDialog = document.getElementById('customerDialog');
    const customerForm = document.getElementById('customerForm');
    const customerMethod = document.getElementById('customer-method');
    const customerTitle = document.getElementById('customerDialogTitle');
    const customerSubmit = document.getElementById('customer-submit');
    const customerStoreUrl = @json(route('customers.store'));

    function openNewCustomer() {
        customerForm.reset();
        customerForm.action = customerStoreUrl;
        customerMethod.disabled = true;
        document.getElementById('customer-id').value = '';
        customerTitle.textContent = 'Tambah customer';
        customerSubmit.textContent = 'Simpan customer';
        customerDialog.showModal();
    }

    function openEditCustomer(button) {
        customerForm.action = button.dataset.updateUrl;
        customerMethod.disabled = false;
        document.getElementById('customer-id').value = button.dataset.editCustomerId;
        customerTitle.textContent = 'Edit customer';
        customerSubmit.textContent = 'Simpan perubahan';
        document.getElementById('customer-code').value = button.dataset.code || '';
        document.getElementById('customer-name').value = button.dataset.name || '';
        document.getElementById('customer-address').value = button.dataset.address || '';
        document.getElementById('customer-phone').value = button.dataset.phone || '';
        document.getElementById('customer-email').value = button.dataset.email || '';
        document.getElementById('customer-vehicle-plate').value = button.dataset.vehiclePlate || '';
        document.getElementById('customer-vehicle-color').value = button.dataset.vehicleColor || '';
        document.getElementById('customer-vehicle-year').value = button.dataset.vehicleYear || '';
        document.getElementById('customer-default-price-source').value = button.dataset.defaultPriceSource || 'hj1';
        customerDialog.showModal();
    }

    document.querySelector('[data-open-customer]').addEventListener('click', openNewCustomer);
    document.querySelectorAll('[data-edit-customer-id]').forEach((button) => {
        button.addEventListener('click', () => openEditCustomer(button));
    });
    document.querySelectorAll('[data-close-customer]').forEach((button) => {
        button.addEventListener('click', () => customerDialog.close());
    });
    document.querySelectorAll('.nav-group-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            document.getElementById(toggle.getAttribute('aria-controls')).hidden = expanded;
        });
    });
    @if ($errors->any())
        @if (old('customer_id'))
            const failedCustomerButton = document.querySelector('[data-edit-customer-id="{{ old('customer_id') }}"]');
            if (failedCustomerButton) {
                openEditCustomer(failedCustomerButton);
                document.getElementById('customer-code').value = @json(old('code', ''));
                document.getElementById('customer-name').value = @json(old('name', ''));
                document.getElementById('customer-address').value = @json(old('address', ''));
                document.getElementById('customer-phone').value = @json(old('phone', ''));
                document.getElementById('customer-email').value = @json(old('email', ''));
                document.getElementById('customer-vehicle-plate').value = @json(old('vehicle_plate', ''));
                document.getElementById('customer-vehicle-color').value = @json(old('vehicle_color', ''));
                document.getElementById('customer-vehicle-year').value = @json(old('vehicle_year', ''));
                document.getElementById('customer-default-price-source').value = @json(old('default_price_source', 'hj1'));
            } else {
                customerDialog.showModal();
            }
        @else
            customerDialog.showModal();
        @endif
    @endif
</script>
@include('partials.menu-icons')
@include('partials.tutorial-modal')
</body>
</html>
