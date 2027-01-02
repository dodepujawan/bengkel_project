<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akuntansi | FinLedger Workshop</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f5f7f3;color:#172522;font:15px Arial,sans-serif}.wrap{max-width:1180px;margin:0 auto;padding:24px}.head,.actions{display:flex;justify-content:space-between;align-items:center;gap:12px}.head h1{margin:0;font-size:26px}.muted{color:#75817c;margin:5px 0 0}.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:18px}.panel{background:#fff;border:1px solid #e4e9e5;border-radius:8px;padding:18px;margin-bottom:16px}.panel h2{margin:0;font-size:17px}.panel-head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:15px}.btn{display:inline-flex;align-items:center;justify-content:center;min-height:38px;padding:0 13px;border:1px solid #dfe6e0;border-radius:6px;background:#fff;color:#172522;text-decoration:none;font-weight:600;cursor:pointer;white-space:nowrap}.primary{background:#176d52;border-color:#176d52;color:#fff}.row{display:flex;gap:10px;margin-bottom:11px}.field{display:grid;gap:5px;flex:1;min-width:0}.field label{font-size:13px;font-weight:700}.field input,.field select{width:100%;height:38px;border:1px solid #dfe6e0;border-radius:5px;padding:7px;background:#fff}.notice{padding:10px 12px;border-radius:5px;margin:12px 0;background:#e4f2e9;color:#205d43}.bad{background:#fff0e5;color:#8f4e29}.tree{display:grid;gap:11px}.account-group{border:1px solid #e4e9e5;border-radius:7px;overflow:hidden}.account-row{display:flex;justify-content:space-between;align-items:center;gap:15px;padding:11px 13px}.group-row{background:#f1f5ef;border-bottom:1px solid #e4e9e5}.account-info{display:flex;align-items:center;gap:10px;min-width:0}.account-code{min-width:54px;color:#176d52;font:700 13px monospace}.account-name{font-weight:700}.account-meta{color:#75817c;font-size:12px}.badge{display:inline-flex;padding:3px 7px;border-radius:20px;background:#e4f2e9;color:#205d43;font-size:11px;font-weight:700}.account-children{padding:3px 0 3px 23px}.child-row{border-bottom:1px solid #edf0ed}.child-row:last-child{border-bottom:0}.branch{color:#a7b3ac;font-size:17px}.edit{position:relative;flex:none}.edit summary{cursor:pointer;color:#176d52;font-size:13px;font-weight:700;list-style:none}.edit summary::-webkit-details-marker{display:none}.edit-form{position:absolute;z-index:2;right:0;top:24px;width:min(340px,calc(100vw - 48px));padding:14px;background:#fff;border:1px solid #dfe6e0;border-radius:7px;box-shadow:0 12px 30px #17252220}.edit-form .field{margin-bottom:10px}.edit-form .field input:disabled{background:#f1f3f0;color:#75817c}.help{font-size:12px;color:#75817c;line-height:1.5}.table{width:100%;border-collapse:collapse}.table th,.table td{text-align:left;padding:9px 8px;border-bottom:1px solid #edf0ed;font-size:13px}.table th{font-size:11px;color:#75817c}.right{text-align:right!important}.coa-dialog{width:min(520px,calc(100% - 28px));max-height:85vh;padding:0;border:1px solid #dfe6e0;border-radius:10px;background:#fff;color:#172522;box-shadow:0 24px 70px #17252230}.coa-dialog::backdrop{background:#17252270}.coa-dialog form{margin:0}.coa-modal-head,.coa-modal-foot{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:16px 18px}.coa-modal-head{border-bottom:1px solid #edf0ed}.coa-modal-head h2{margin:0;font-size:17px}.coa-modal-body{display:grid;gap:12px;padding:18px}.coa-modal-foot{justify-content:flex-end;border-top:1px solid #edf0ed}.coa-modal-body[hidden]{display:none}.accounting-sidebar{position:fixed;inset:0 auto 0 0;width:220px;padding:24px 16px;background:#172522;color:#e8eee8;z-index:5}.accounting-brand{display:flex;align-items:center;gap:10px;color:#fff;text-decoration:none}.accounting-brand-mark{width:36px;height:36px;display:grid;place-items:center;border-radius:9px;background:#d8f16a;color:#172522;font-weight:700}.accounting-brand strong,.accounting-brand small{display:block}.accounting-brand small{margin-top:3px;color:#a6b3ac;font-size:11px}.accounting-menu-label{margin:34px 10px 10px;color:#a6b3ac;font-size:11px;font-weight:700;letter-spacing:.08em}.accounting-sidebar nav{display:grid;gap:5px}.accounting-nav-link{display:block;padding:11px;border-radius:6px;color:#c3cec7;text-decoration:none;font-size:14px}.accounting-nav-link:hover,.accounting-nav-link.active{background:#2c4239;color:#fff}.accounting-content{margin:0 0 0 220px;max-width:1180px}.accounts-system-help{margin-top:9px}@media(max-width:780px){.wrap{padding:14px}.grid{grid-template-columns:1fr}.head{align-items:flex-start;flex-direction:column}.row{flex-direction:column}.account-row{align-items:flex-start}.account-info{flex-wrap:wrap}.account-children{padding-left:12px}.panel-head{align-items:flex-start;flex-direction:column}.accounting-sidebar{position:static;width:auto;padding:12px 14px;display:flex;align-items:center;gap:20px}.accounting-menu-label{display:none}.accounting-sidebar nav{display:flex;flex-wrap:wrap;gap:4px}.accounting-nav-link{padding:9px}.accounting-content{margin:0;max-width:none;padding:14px}.accounting-brand small{display:none}}
    </style>
    <style>
        .tree-toggle{display:flex;align-items:center;gap:10px;flex:1;min-width:0;padding:0;border:0;background:transparent;color:inherit;text-align:left;cursor:pointer}
        .tree-toggle:focus-visible{outline:2px solid #176d52;outline-offset:3px;border-radius:3px}
        .tree-chevron{width:13px;color:#176d52;font-size:18px;line-height:1;transition:transform .15s ease}
        .tree-toggle[aria-expanded="true"] .tree-chevron{transform:rotate(90deg)}
        .group-row .account-name{text-transform:uppercase;letter-spacing:.035em;font-size:14px}
        .group-row .account-info{flex:1}
        .account-children{margin-left:20px;padding:3px 0 3px 15px;border-left:1px solid #dfe6e0}
        .account-children[hidden]{display:none}
        .child-row{padding:8px 10px}
        .child-row .account-info{gap:8px}
        .child-row .account-code{min-width:50px;font-size:12px}
        .child-row .account-name{font-size:13px}
        .child-row .account-meta{font-size:11px}
        .branch{width:6px;height:6px;flex:none;border-radius:50%;background:#a7b3ac}
        .coa-icon-button{width:36px;height:36px;display:grid;place-items:center;flex:none;border:1px solid #176d52;border-radius:7px;background:#176d52;color:#fff;cursor:pointer}
        .coa-icon-button:hover{background:#10573f;border-color:#10573f}
        .coa-icon-button:focus-visible{outline:2px solid #176d52;outline-offset:2px}
        .coa-icon-button svg{width:16px;height:16px;fill:currentColor}
        .edit-field[hidden]{display:none}
        .account-row.updated-account{background:#e4f2e9!important;box-shadow:inset 4px 0 #176d52}
        @media(max-width:780px){.account-children{margin-left:10px;padding-left:9px}.tree-toggle{gap:7px}.tree-toggle .account-info{gap:6px}}
    </style>
    <style>
        @media(max-width:560px){
            .account-row{align-items:flex-start;gap:8px;padding:10px}
            .account-info{flex-wrap:wrap;gap:6px;min-width:0}
            .account-name{flex:1 1 120px;min-width:0;overflow-wrap:anywhere}
            .account-meta{flex-basis:100%;overflow-wrap:anywhere}
            .tree-actions{flex-wrap:wrap}
        }
    </style>
    <style>@media(min-width:781px){.accounting-sidebar{height:100vh;overflow-y:auto;overscroll-behavior:contain;scrollbar-width:thin;scrollbar-color:#50645b transparent}}</style>
</head>
<body>
    @include('partials.accounting-sidebar')
    <main class="wrap accounting-content">
    <header class="head">
        <div><p class="muted">Bengkel / Akuntansi</p><h1>Bagan akun (COA)</h1><p class="muted">Kelola akun induk dan akun detail dalam struktur bertingkat.</p></div>
        <div class="actions"><button class="btn primary" type="button" data-open-coa>Tambah COA</button></div>
    </header>
    @if (session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="notice bad" role="alert">{{ $errors->first() }}</div>@endif
    @unless ($initialized)<div class="notice bad">Sebelum transaksi diposting, atur saldo awal dan biaya FIFO persediaan yang sudah ada.</div>@endunless
    <section class="panel">
        <div class="panel-head"><div><h2>Daftar COA</h2><p class="help">Akun induk digunakan untuk pengelompokan; jurnal hanya memakai akun detail.</p></div><div class="tree-actions"><button class="btn" type="button" data-expand-all>Expand all</button><button class="btn" type="button" data-collapse-all>Collapse all</button></div></div>
        <div class="tree">
            @forelse ($accountGroups as $group)
                <section class="account-group">
                    <div class="account-row group-row {{ (int) session('updatedAccountId') === $group->id ? 'updated-account' : '' }}" id="account-row-{{ $group->id }}">
                        <button class="tree-toggle" type="button" aria-expanded="true" aria-controls="account-children-{{ $group->id }}">
                            <span class="tree-chevron" aria-hidden="true">›</span>
                            <span class="account-code">{{ $group->code }}</span>
                            <span class="account-name">{{ $group->name }}</span>
                            <span class="badge">Akun induk</span>
                            <span class="account-meta">{{ $accountTypes[$group->type] }} · {{ $group->children->count() }} akun</span>
                        </button>
                        <button class="coa-icon-button" type="button" data-edit-account-id="{{ $group->id }}" data-update-url="{{ route('accounting.accounts.update', $group) }}" data-code="{{ $group->code }}" data-name="{{ $group->name }}" data-type="{{ $group->type }}" data-normal-balance="{{ $group->normal_balance }}" data-is-group="1" data-is-system="{{ $group->is_system ? '1' : '0' }}" aria-label="Edit akun induk {{ $group->name }}" title="Edit akun induk">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25Zm17.71-10.04a1 1 0 0 0 0-1.42l-2.5-2.5a1 1 0 0 0-1.42 0l-1.83 1.83 3.75 3.75 2-1.66Z"/></svg>
                        </button>
                    </div>
                    <div class="account-children" id="account-children-{{ $group->id }}">
                        @forelse ($group->children as $account)
                            <div class="account-row child-row {{ (int) session('updatedAccountId') === $account->id ? 'updated-account' : '' }}" id="account-row-{{ $account->id }}">
                                <div class="account-info"><span class="branch" aria-hidden="true"></span><span class="account-code">{{ $account->code }}</span><span class="account-name">{{ $account->name }}</span><span class="account-meta">{{ $accountTypes[$account->type] }} · {{ $account->lines_count }} jurnal</span></div>
                                <button class="coa-icon-button" type="button" data-edit-account-id="{{ $account->id }}" data-update-url="{{ route('accounting.accounts.update', $account) }}" data-code="{{ $account->code }}" data-name="{{ $account->name }}" data-parent-id="{{ $account->parent_id }}" data-type="{{ $account->type }}" data-has-journal-lines="{{ $account->lines_count > 0 ? '1' : '0' }}" data-normal-balance="{{ $account->normal_balance }}" data-is-group="0" data-is-system="{{ $account->is_system ? '1' : '0' }}" aria-label="Edit akun {{ $account->name }}" title="Edit akun">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25Zm17.71-10.04a1 1 0 0 0 0-1.42l-2.5-2.5a1 1 0 0 0-1.42 0l-1.83 1.83 3.75 3.75 2-1.66Z"/></svg>
                                </button>
                            </div>
                        @empty
                            <p class="help">Belum ada akun detail di bawah akun induk ini.</p>
                        @endforelse
                    </div>
                </section>
            @empty
                <p class="help">Belum ada akun COA.</p>
            @endforelse
        </div>
    </section>
    <dialog class="coa-dialog" id="coaDialog" aria-labelledby="coaDialogTitle">
        <form method="POST" action="{{ route('accounting.accounts.store') }}">
            @csrf
            <div class="coa-modal-head"><div><h2 id="coaDialogTitle">Tambah COA</h2><p class="help">Akun detail mengikuti jenis akun induknya; saldo normal dipilih terpisah.</p></div><button class="btn" type="button" data-close-coa aria-label="Tutup">Tutup</button></div>
            <div class="coa-modal-body">
                <div class="field"><label for="coa-kind">Jenis penambahan</label><select id="coa-kind" name="kind" required><option value="account" @selected(old('kind', 'account') === 'account')>Akun detail</option><option value="group" @selected(old('kind') === 'group')>Akun induk</option></select></div>
                <div class="row"><div class="field"><label for="coa-code">Kode akun (8 digit)</label><input id="coa-code" name="code" maxlength="8" inputmode="numeric" pattern="[0-9]{8}" value="{{ old('code') }}" required></div><div class="field"><label for="coa-name">Nama akun</label><input id="coa-name" name="name" maxlength="120" value="{{ old('name') }}" required></div></div>
                <div class="field"><label for="coa-normal-balance">Saldo normal</label><select id="coa-normal-balance" name="normal_balance" required><option value="debit" @selected(old('normal_balance', 'debit') === 'debit')>Debit</option><option value="credit" @selected(old('normal_balance') === 'credit')>Kredit</option></select></div>
                <div class="coa-modal-body" id="coa-group-fields" @if (old('kind', 'account') !== 'group') hidden @endif>
                    <div class="field"><label for="coa-type">Jenis akun induk</label><select id="coa-type" name="type" @disabled(old('kind', 'account') !== 'group')>@foreach ($accountTypes as $type => $label)<option value="{{ $type }}" @selected(old('type') === $type)>{{ $label }}</option>@endforeach</select></div>
                    <p class="help">Akun induk hanya untuk pengelompokan dan tidak digunakan langsung dalam jurnal.</p>
                </div>
                <div class="coa-modal-body" id="coa-account-fields" @if (old('kind') === 'group') hidden @endif>
                    <div class="field"><label for="coa-parent">Akun induk</label><select id="coa-parent" name="parent_id" @disabled(old('kind') === 'group')><option value="">Pilih akun induk</option>@foreach ($accountGroups as $group)<option value="{{ $group->id }}" @selected((string) old('parent_id') === (string) $group->id)>{{ $group->code }} · {{ $group->name }} ({{ $accountTypes[$group->type] }})</option>@endforeach</select></div>
                </div>
            </div>
            <div class="coa-modal-foot"><button class="btn" type="button" data-close-coa>Batal</button><button class="btn primary" type="submit">Simpan COA</button></div>
        </form>
    </dialog>
    <dialog class="coa-dialog" id="editCoaDialog" aria-labelledby="editCoaDialogTitle">
        <form id="editCoaForm" method="POST" action="">
            @csrf @method('PUT')
            <input id="edit-account-id" name="account_id" type="hidden">
            <div class="coa-modal-head"><div><h2 id="editCoaDialogTitle">Edit COA</h2><p class="help">Perbarui nama, induk, atau saldo normal akun sesuai jenis akunnya.</p></div><button class="btn" type="button" data-close-edit-coa aria-label="Tutup">Tutup</button></div>
            <div class="coa-modal-body">
                <div class="field"><label for="edit-coa-code">Kode akun (8 digit)</label><input id="edit-coa-code" name="code" maxlength="8" inputmode="numeric" pattern="[0-9]{8}" required></div>
                <div class="field"><label for="edit-coa-name">Nama akun</label><input id="edit-coa-name" name="name" maxlength="120" required></div>
                <div class="field edit-field" id="edit-parent-field"><label for="edit-coa-parent">Ubah akun induk</label><select id="edit-coa-parent" name="parent_id">@foreach ($accountGroups as $group)<option value="{{ $group->id }}" data-type="{{ $group->type }}">{{ $group->code }} · {{ $group->name }}</option>@endforeach</select><p class="help" id="edit-parent-help" hidden>Akun dengan jurnal tidak dapat dipindah ke induk lain.</p></div>
                <div class="field edit-field" id="edit-type-field"><label for="edit-coa-type">Jenis akun induk</label><select id="edit-coa-type" name="type">@foreach ($accountTypes as $type => $label)<option value="{{ $type }}">{{ $label }}</option>@endforeach</select></div>
                <div class="field edit-field" id="edit-normal-balance-field"><label for="edit-coa-normal-balance">Saldo normal</label><select id="edit-coa-normal-balance" name="normal_balance"><option value="debit">Debit</option><option value="credit">Kredit</option></select></div>
            </div>
            <div class="coa-modal-foot"><button class="btn" type="button" data-close-edit-coa>Batal</button><button class="btn primary" type="submit">Simpan perubahan</button></div>
        </form>
    </dialog>
</main>
<script>
    const coaDialog = document.getElementById('coaDialog');
    const coaKind = document.getElementById('coa-kind');
    const groupFields = document.getElementById('coa-group-fields');
    const accountFields = document.getElementById('coa-account-fields');
    const editCoaDialog = document.getElementById('editCoaDialog');
    const editCoaForm = document.getElementById('editCoaForm');
    const editCoaCode = document.getElementById('edit-coa-code');
    const editCoaName = document.getElementById('edit-coa-name');
    const editCoaParent = document.getElementById('edit-coa-parent');
    const editCoaType = document.getElementById('edit-coa-type');
    const editCoaNormalBalance = document.getElementById('edit-coa-normal-balance');

    function syncCoaFields() {
        const isGroup = coaKind.value === 'group';
        groupFields.hidden = !isGroup;
        accountFields.hidden = isGroup;
        groupFields.querySelectorAll('input, select').forEach((field) => {
            field.disabled = !isGroup;
            field.required = isGroup;
        });
        accountFields.querySelectorAll('input, select').forEach((field) => {
            field.disabled = isGroup;
            field.required = !isGroup;
        });
    }

    document.querySelector('[data-open-coa]').addEventListener('click', () => coaDialog.showModal());
    document.querySelectorAll('[data-close-coa]').forEach((button) => {
        button.addEventListener('click', () => coaDialog.close());
    });
    function openEditCoa(button) {
        const isGroup = button.dataset.isGroup === '1';
        const isSystem = button.dataset.isSystem === '1';
        const hasJournalLines = button.dataset.hasJournalLines === '1';
        editCoaForm.action = button.dataset.updateUrl;
        document.getElementById('edit-account-id').value = button.dataset.editAccountId;
        editCoaCode.value = button.dataset.code;
        editCoaCode.disabled = isSystem;
        editCoaName.value = button.dataset.name;
        document.getElementById('edit-parent-field').hidden = isGroup;
        editCoaParent.disabled = isGroup || (isSystem && hasJournalLines);
        editCoaParent.required = !isGroup && !(isSystem && hasJournalLines);
        document.getElementById('edit-parent-help').hidden = !isSystem || !hasJournalLines;
        editCoaParent.querySelectorAll('option').forEach((option) => {
            option.disabled = isSystem && option.dataset.type !== button.dataset.type;
        });
        editCoaParent.value = button.dataset.parentId || '';
        document.getElementById('edit-type-field').hidden = !isGroup || isSystem;
        editCoaType.disabled = !isGroup || isSystem;
        editCoaType.required = isGroup && !isSystem;
        editCoaType.value = button.dataset.type || '';
        document.getElementById('edit-normal-balance-field').hidden = false;
        editCoaNormalBalance.disabled = false;
        editCoaNormalBalance.required = true;
        editCoaNormalBalance.value = button.dataset.normalBalance || 'debit';
        editCoaDialog.showModal();
    }
    document.querySelectorAll('[data-edit-account-id]').forEach((button) => {
        button.addEventListener('click', () => openEditCoa(button));
    });
    document.querySelectorAll('[data-close-edit-coa]').forEach((button) => {
        button.addEventListener('click', () => editCoaDialog.close());
    });
    const treeToggles = [...document.querySelectorAll('.tree-toggle')];
    function setTreeGroupExpanded(toggle, expanded) {
        toggle.setAttribute('aria-expanded', String(expanded));
        document.getElementById(toggle.getAttribute('aria-controls')).hidden = !expanded;
    }

    treeToggles.forEach((toggle) => {
        toggle.addEventListener('click', () => {
            setTreeGroupExpanded(toggle, toggle.getAttribute('aria-expanded') !== 'true');
        });
    });
    document.querySelector('[data-expand-all]').addEventListener('click', () => {
        treeToggles.forEach((toggle) => setTreeGroupExpanded(toggle, true));
    });
    document.querySelector('[data-collapse-all]').addEventListener('click', () => {
        treeToggles.forEach((toggle) => setTreeGroupExpanded(toggle, false));
    });
    coaKind.addEventListener('change', syncCoaFields);
    syncCoaFields();
    @if ($errors->any() && old('kind'))
        coaDialog.showModal();
    @endif
    @if ($errors->any() && old('account_id'))
        const failedEditButton = document.querySelector('[data-edit-account-id="{{ old('account_id') }}"]');
        if (failedEditButton) {
            openEditCoa(failedEditButton);
            editCoaName.value = @json(old('name', ''));
            if (@json(old('code')) !== null) editCoaCode.value = @json(old('code'));
            if (@json(old('parent_id')) !== null) editCoaParent.value = @json((string) old('parent_id'));
            if (@json(old('type')) !== null) editCoaType.value = @json(old('type'));
            if (@json(old('normal_balance')) !== null) editCoaNormalBalance.value = @json(old('normal_balance'));
        }
    @endif
    @if (session('updatedAccountId'))
        document.getElementById('account-row-{{ session('updatedAccountId') }}')?.scrollIntoView({behavior: 'smooth', block: 'center'});
    @endif
</script>
@include('partials.tutorial-modal')
</body></html>
