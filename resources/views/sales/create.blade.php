<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Transaksi baru | FinLedger Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#172522;--muted:#75817c;--line:#e4e9e5;--paper:#f5f7f3;--white:#fff;--green:#176d52;--green-soft:#e4f2e9;--lime:#d8f16a;--red:#b8453d;--orange:#c46c37;--shadow:0 12px 32px rgba(20,40,33,.12)}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px 'DM Sans',sans-serif}button,input,select,textarea{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}.sidebar{position:fixed;inset:0 auto 0 0;width:238px;background:#172522;color:#e8eee8;padding:26px 18px;display:flex;flex-direction:column;z-index:5}.brand{display:flex;align-items:center;gap:11px;padding:3px 9px 35px}.brand-mark{width:37px;height:37px;background:var(--lime);color:var(--ink);display:grid;place-items:center;border-radius:10px}.brand strong{display:block;font:700 17px 'Space Grotesk',sans-serif;letter-spacing:0}.brand small{display:block;color:#a6b3ac;font-size:11px;letter-spacing:0;margin-top:3px}.nav-label{padding:0 10px 10px;color:#889890;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:0}.nav-link{height:42px;padding:0 11px;display:flex;align-items:center;gap:12px;color:#b8c5bd;border-radius:7px;margin-bottom:4px;font-size:14px}.nav-link.active{background:#2c4239;color:#fff}.nav-link svg{width:17px;height:17px}.side-bottom{margin-top:auto;border-top:1px solid #33443d;padding:17px 9px 0;color:#a7b3ac;font-size:12px;line-height:1.6}.side-bottom strong{display:block;color:#ecf0ea;font-size:13px}.workspace{margin-left:238px;padding:0 38px 44px;max-width:1800px}.topbar{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}.crumb{color:var(--muted);font-size:13px}.user{display:flex;align-items:center;gap:10px;font-size:13px}.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--lime);font-weight:700;color:var(--ink)}.btn{border:1px solid var(--line);background:var(--white);color:var(--ink);height:38px;padding:0 13px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-size:13px;font-weight:600;white-space:nowrap}.btn:hover{border-color:#9caca3}.btn-primary{background:var(--green);border-color:var(--green);color:white}.btn-primary:hover{background:#10573f}.btn svg{width:15px;height:15px}.page-head{display:flex;align-items:end;justify-content:space-between;padding:27px 0 20px}.eyebrow{font-size:11px;color:var(--green);font-weight:700;letter-spacing:0;text-transform:uppercase;margin-bottom:6px}.page-head h1{font:600 27px 'Space Grotesk',sans-serif;letter-spacing:0;margin:0}.page-head p{margin:6px 0 0;color:var(--muted);font-size:13px}.layout{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(310px,.75fr);gap:16px;align-items:start}.panel{background:var(--white);border:1px solid var(--line);border-radius:7px;margin-bottom:15px}.panel-head{padding:15px 17px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:10px}.panel-title{font:600 15px 'Space Grotesk',sans-serif;letter-spacing:0}.panel-body{padding:17px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}.form-field{display:flex;flex-direction:column;gap:6px;min-width:0}.form-field.full{grid-column:1/-1}.form-field label{font-size:11px;color:#53625b;font-weight:700}.form-field input,.form-field select,.form-field textarea{width:100%;min-height:37px;border:1px solid var(--line);border-radius:5px;padding:8px 10px;outline:none;color:var(--ink);background:#fff;font-size:13px}.form-field input:focus,.form-field select:focus,.form-field textarea:focus{border-color:#5a9a7b;box-shadow:0 0 0 3px #176d5212}.form-field textarea{min-height:68px;resize:vertical}.field-hint{font-size:11px;color:var(--muted)}.search-wrap{position:relative}.search-box{display:flex;gap:8px}.search-box input{height:42px;padding-left:36px;font-size:13px}.search-icon{position:absolute;left:12px;top:13px;width:16px;height:16px;color:#87928d}.results{position:absolute;top:calc(100% + 5px);left:0;right:0;background:white;border:1px solid var(--line);border-radius:6px;box-shadow:var(--shadow);z-index:4;max-height:310px;overflow:auto}.result{width:100%;display:grid;grid-template-columns:minmax(0,1fr) auto;gap:10px;text-align:left;padding:10px 12px;border:0;border-bottom:1px solid #edf0ed;background:white;color:var(--ink)}.result:last-child{border-bottom:0}.result:hover:not(:disabled){background:#f4f8f2}.result:disabled{opacity:.55;cursor:not-allowed}.result-name{font-size:13px;font-weight:700}.result-code{font-size:11px;color:var(--green);font-weight:700;margin-bottom:3px}.result-meta{font-size:11px;color:var(--muted);margin-top:3px}.result-price{text-align:right;font-size:12px;font-weight:700;white-space:nowrap}.result-type{display:inline-block;margin-left:6px;padding:3px 5px;border-radius:3px;font-size:8px;text-transform:uppercase;letter-spacing:0;background:#e8eff8;color:#42648f}.result-type.part{background:var(--green-soft);color:#206344}.no-results{padding:14px;color:var(--muted);font-size:12px}.empty-lines{padding:25px 12px;text-align:center;color:var(--muted);font-size:12px}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:550px}th{text-align:left;color:#87928d;font-weight:600;font-size:9px;padding:10px 11px;background:#fbfcfa;border-bottom:1px solid var(--line);white-space:nowrap}td{padding:10px 11px;border-bottom:1px solid #edf0ed;font-size:12px;vertical-align:middle}tbody tr:last-child td{border-bottom:0}.line-code{font-size:9px;color:var(--green);font-weight:700}.line-name{font-size:12px;font-weight:600;margin-top:2px}.line-kind{display:inline-block;padding:3px 5px;border-radius:3px;background:#e8eff8;color:#42648f;font-size:8px;text-transform:uppercase}.line-kind.part{background:var(--green-soft);color:#206344}.qty-input{width:62px;height:30px;border:1px solid var(--line);border-radius:4px;padding:4px 6px;font-size:12px}.money{white-space:nowrap;font-weight:600}.remove-btn{border:0;background:transparent;color:#a17b74;width:27px;height:27px;border-radius:4px;font-size:17px}.remove-btn:hover{background:#fce9e8;color:var(--red)}.summary{padding:15px 17px}.summary-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;color:var(--muted);font-size:12px}.summary-row.total{border-top:1px solid var(--line);padding-top:13px;margin-top:13px;color:var(--ink);font-size:13px;font-weight:700}.summary-row.total strong{font:600 22px 'Space Grotesk',sans-serif}.pay-fields{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:17px}.change-box{background:var(--green-soft);border-radius:5px;padding:10px 11px;margin-top:10px;display:flex;justify-content:space-between;color:#205d43;font-size:12px}.submit-row{display:flex;gap:8px;margin-top:14px}.submit-row .btn-primary{flex:1}.notice{padding:11px 14px;border-radius:6px;margin:0 0 15px;font-size:13px}.notice.error{background:#fff0e5;color:#8f4e29}.customer-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:11px}.customer-grid .full{grid-column:1/-1}.errors{font-size:11px;color:var(--red);margin-top:3px}.search-hint{font-size:11px;color:var(--muted);margin-top:7px}.kbd{display:inline-block;border:1px solid var(--line);border-radius:3px;padding:1px 5px;background:#fbfcfa;font:11px monospace}.mobile-menu{display:none}@media(max-width:1050px){.workspace{margin-left:210px;padding:0 22px 34px}.sidebar{width:210px}.layout{grid-template-columns:minmax(0,1.3fr) minmax(280px,.8fr)}}@media(max-width:780px){.layout{grid-template-columns:1fr}.form-grid{grid-template-columns:1fr 1fr}.workspace{margin-left:210px;padding:0 16px 28px}}@media(max-width:650px){.sidebar{display:none}.workspace{margin:0;padding:0 14px 28px}.topbar{height:58px}.topbar-left{display:flex;align-items:center;gap:9px}.mobile-menu{display:grid;place-items:center;width:34px;height:34px;border:1px solid var(--line);background:white;border-radius:5px}.crumb{font-size:12px}.page-head{padding:21px 0 16px}.page-head h1{font-size:24px}.page-head p{font-size:12px}.panel-body{padding:13px}.panel-head{padding:13px}.user>span:first-child{display:none}}@media(max-width:390px){.form-grid,.customer-grid,.pay-fields{grid-template-columns:1fr}.form-field.full,.customer-grid .full{grid-column:auto}.page-head{align-items:flex-start;gap:10px;flex-direction:column}.page-head .btn{width:100%}}
    </style>
    <style>
        .search-box input.form-field{display:block;width:100%;height:42px;flex:1;border:1px solid var(--line);border-radius:5px;padding:8px 10px 8px 36px;outline:none;background:#fff;color:var(--ink);font-size:13px}
        .search-box input.form-field:focus{border-color:#5a9a7b;box-shadow:0 0 0 3px #176d5212}
        .draft-banner{display:flex;align-items:center;gap:11px;padding:11px 14px;margin:0 0 15px;border:1px solid var(--line);border-radius:6px;background:#fff}.draft-dot{width:9px;height:9px;border-radius:50%;background:#a7b3ac;flex:none}.draft-banner[data-state=saving] .draft-dot{background:#d39231}.draft-banner[data-state=saved] .draft-dot{background:var(--green)}.draft-banner[data-state=error] .draft-dot{background:var(--red)}.draft-banner>div{flex:1;min-width:0}.draft-banner strong{display:block;font-size:12px}.draft-banner span:not(.draft-dot):not(.draft-badge){display:block;color:var(--muted);font-size:11px;margin-top:3px;overflow-wrap:anywhere}.draft-badge{padding:4px 7px;border-radius:4px;background:#fff0d6;color:#966218;font-size:9px;font-weight:700;letter-spacing:0}.draft-banner[data-state=saved] .draft-badge{background:var(--green-soft);color:#205d43}.discount-input{width:66px;height:30px;border:1px solid var(--line);border-radius:4px;padding:4px 6px;font-size:11px}.discount-cell{white-space:nowrap}.discount-cell small{color:var(--muted);font-size:9px}.draft-error{padding:10px 12px;border-radius:5px;background:#fff0e5;color:#8f4e29;font-size:12px;margin:0 0 12px}#finishSale:disabled{opacity:.5;cursor:not-allowed}
        .payment-dialog{width:min(440px,calc(100% - 28px));padding:0;border:0;border-radius:9px;box-shadow:var(--shadow)}.payment-dialog::backdrop{background:#12221db8;backdrop-filter:blur(2px)}.payment-dialog form{margin:0}.payment-dialog .panel-head{padding:17px;border-bottom:1px solid var(--line)}.payment-dialog .panel-body{padding:17px}.payment-summary{display:flex;justify-content:space-between;padding:11px 12px;margin-bottom:15px;background:#f5f7f3;border-radius:5px;font-size:13px}.payment-summary strong{font:600 17px 'Space Grotesk',sans-serif}.payment-dialog .modal-foot{display:flex;justify-content:flex-end;gap:8px;padding:13px 17px;border-top:1px solid var(--line)}.payment-dialog .error{color:var(--red);font-size:12px;margin-top:9px}
        .catalog-dialog{width:min(700px,calc(100% - 28px));height:min(88vh,820px);max-height:88vh;overflow:hidden;padding:0;border:0;border-radius:9px;box-shadow:var(--shadow)}.catalog-dialog[open]{display:flex;flex-direction:column}.catalog-dialog::backdrop{background:#12221db8;backdrop-filter:blur(2px)}.catalog-dialog>.panel-head{position:sticky;top:0;z-index:2;flex:none;padding:17px;border-bottom:1px solid var(--line);background:var(--white)}.catalog-dialog>.panel-body{flex:1;min-height:0;max-height:none;overflow-y:auto}.catalog-dialog .results{position:static;max-height:none;overflow:visible;box-shadow:none;margin-top:12px}.catalog-dialog .catalog-filters{display:grid;grid-template-columns:150px 1fr;gap:10px}.catalog-dialog .modal-foot{position:sticky;bottom:0;z-index:2;display:flex;justify-content:center;gap:8px;flex:none;padding:13px 17px;border-top:1px solid var(--line);background:var(--white)}.catalog-dialog .catalog-page-controls{display:flex;align-items:center;justify-content:center;gap:10px}.catalog-dialog .catalog-page-status{min-width:72px;color:var(--muted);font-size:12px;text-align:center}.code-entry{display:flex;gap:8px}.code-entry input{flex:1;min-width:0}
        .price-input{width:110px;height:30px;border:1px solid var(--line);border-radius:4px;padding:4px 6px;font-size:12px;text-align:right}.price-input:focus{border-color:#5a9a7b;box-shadow:0 0 0 2px #176d5212}.line-manual-badge{display:inline-block;margin-top:3px;padding:2px 5px;border-radius:3px;background:#fff0d6;color:#966218;font-size:9px;font-weight:700}.price-reset{display:block;margin-top:3px;padding:0;border:0;background:none;color:var(--green);font-size:9px;text-decoration:underline}
        .install-row td{background:#f1f7f2}.install-row .line-name{padding-left:14px}.install-label{display:inline-block;padding:2px 5px;border-radius:3px;background:var(--green-soft);color:#205d43;font-size:9px;font-weight:700}.install-muted{opacity:.5}
        .line-source-select{display:block;margin-top:5px;max-width:190px;height:26px;border:1px solid var(--line);border-radius:4px;padding:0 6px;background:#fff;color:var(--green);font-size:11px;font-weight:600}.line-source-select:focus{border-color:#5a9a7b;box-shadow:0 0 0 2px #176d5212}.price-source-note{display:block;max-width:230px;margin-top:4px;color:#966218;font-size:10px;font-weight:500;line-height:1.35}.catalog-pagination{display:flex;align-items:center;justify-content:center;gap:12px;margin-top:12px}.catalog-pagination[hidden]{display:none}.catalog-page-status{min-width:90px;color:var(--muted);font-size:12px;text-align:center}.money-input-error{display:block;color:var(--red);font-size:10px;margin-top:3px}
    </style>
    <style>
        .sidebar{overflow-y:auto}.sidebar-menus{display:grid;gap:8px}.nav-group-toggle{width:100%;display:flex;align-items:center;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em}.nav-group-toggle:hover,.nav-group-toggle[aria-expanded=true]{background:#22362e;color:#eef3ed}.nav-chevron{font-size:16px;transition:transform .15s}.nav-group-toggle[aria-expanded=true] .nav-chevron{transform:rotate(180deg)}.nav-submenu{padding-left:7px}.nav-submenu .nav-link{width:100%;height:38px;margin-bottom:2px}.nav-submenu .nav-link:hover{background:#22362e;color:#fff}.nav-submenu form{margin:0}.nav-submenu form .nav-link{border:0;background:transparent;text-align:left}
    </style>
    <style>
        .sidebar{display:none}.workspace{max-width:1600px;margin:0 auto;padding:0 24px 40px}.topbar{height:66px}.topbar-left,.topbar-right{display:flex;align-items:center;gap:14px}.topbar-right{font-size:14px}.pos-brand{font:700 19px 'Space Grotesk',sans-serif;white-space:nowrap}.header-invoice{font-weight:700;color:var(--ink)}.header-date{padding:7px 10px;border-radius:5px;background:#f4f6f8;white-space:nowrap}.header-user{display:flex;align-items:center;gap:8px;white-space:nowrap}.mobile-menu{display:grid;place-items:center;width:34px;height:34px;border:1px solid var(--line);background:white;border-radius:5px}.draft-banner{margin:8px 0 12px;padding:7px 10px}.draft-banner strong{font-size:13px}.draft-banner span:not(.draft-dot):not(.draft-badge){font-size:12px}.draft-badge{font-size:11px}.layout{grid-template-columns:minmax(0,1.7fr) minmax(340px,.8fr);gap:18px}.panel{margin-bottom:12px;box-shadow:0 4px 14px rgba(20,40,33,.06)}.panel-head{padding:13px 16px}.panel-title{font-size:17px}.panel-body{padding:16px}.sale-items-head{align-items:center}.code-entry{width:min(450px,58%)}.sale-lines-wrap{max-height:min(45vh,360px);overflow:auto;overscroll-behavior:contain}.sale-lines-wrap thead th{position:sticky;top:0;z-index:2}.sale-lines-wrap th{font-size:12px}.sale-lines-wrap td{font-size:14px}.form-field label{font-size:13px}.form-field input,.form-field select,.form-field textarea{font-size:15px;min-height:40px}.field-hint{font-size:12px}.search-hint{font-size:13px}.result-name{font-size:15px}.result-code,.result-meta{font-size:12px}.result-type{font-size:9px}.result-price{font-size:14px}.no-results,.empty-lines{font-size:13px}.line-code{font-size:12px}.line-name{font-size:14px}.line-kind{font-size:9px}.qty-input{font-size:13px}.discount-input{font-size:12px}.discount-cell small{font-size:11px}.summary-row{font-size:14px}.summary-row.total{font-size:15px}.btn{font-size:14px}
        .customer-grid{align-items:start}.customer-lookup-field{grid-column:span 2;min-width:0}.customer-price-source-field{grid-column:span 2;display:grid;grid-template-columns:minmax(170px,.9fr) minmax(0,1.1fr);column-gap:12px;align-items:center;min-width:0}.customer-price-source-field label{grid-column:1;grid-row:1}.customer-price-source-field select{grid-column:1;grid-row:2;width:100%}.customer-price-source-field .field-hint{grid-column:2;grid-row:1 / span 2}.customer-notes-field{grid-column:span 2;min-width:0}.customer-notes-field textarea{height:64px;min-height:64px;resize:vertical}
        @media(max-width:1100px){.customer-grid{grid-template-columns:1fr 1fr}.customer-lookup-field{grid-column:span 1}.customer-price-source-field,.customer-notes-field{grid-column:span 2}}
        @media(max-width:900px){.layout{grid-template-columns:1fr}.code-entry{width:min(500px,60%)}}
        @media(max-width:650px){.workspace{padding:0 14px 28px}.topbar{height:58px}.topbar-left,.topbar-right{gap:8px}.topbar-right{font-size:12px}.pos-brand{font-size:17px}.header-user>span:last-child,.header-date{display:none}.draft-banner{margin:7px 0 10px}.layout{grid-template-columns:1fr}.panel-head{padding:11px 12px}.panel-body{padding:12px}.sale-items-head{align-items:stretch;flex-direction:column}.code-entry{width:100%}.customer-grid{grid-template-columns:1fr}.customer-lookup-field,.customer-price-source-field,.customer-notes-field{grid-column:1/-1}.customer-price-source-field{display:block}.customer-price-source-field label,.customer-price-source-field select,.customer-price-source-field .field-hint{grid-column:auto;grid-row:auto}.form-grid{grid-template-columns:1fr}.form-field.full{grid-column:auto}.catalog-dialog .catalog-filters{grid-template-columns:1fr}}
        .pos-brand{display:flex;align-items:center;gap:9px}.pos-brand-mark{width:34px;height:34px;border-radius:8px;display:grid;place-items:center;background:var(--green);color:white;font-weight:700}.pos-badge{padding:5px 8px;border-radius:5px;background:var(--green-soft);color:#205d43;font-size:12px;font-weight:600}.layout aside{position:sticky;top:12px}.payment-field{margin-top:16px}.payment-field select,.payment-field input{min-height:42px}.payment-actions{display:grid;grid-template-columns:1fr;gap:8px;margin-top:16px}.payment-actions .btn{width:100%;height:auto;min-height:42px;padding:8px;white-space:normal}.autosave-toast{position:fixed;right:22px;bottom:22px;z-index:20;background:var(--green);color:#fff;padding:10px 14px;border-radius:6px;font-size:12px;font-weight:600;box-shadow:0 10px 28px rgba(20,40,33,.2);opacity:0;transform:translateY(8px);transition:opacity .2s,transform .2s;pointer-events:none}.autosave-toast.show{opacity:1;transform:translateY(0)}.payment-error{color:var(--red);font-size:12px;margin-top:9px}.qty-control{display:flex;align-items:center;justify-content:center;gap:7px}.qty-step{width:31px;height:31px;border:1px solid var(--line);border-radius:6px;background:#fff;color:var(--ink);font-size:18px;line-height:1}.qty-step:hover:not(:disabled){border-color:var(--green);color:var(--green)}.qty-step:disabled{opacity:.45;cursor:not-allowed}.qty-value{min-width:16px;text-align:center;font-size:14px}.discount-input{width:58px}.change-box[data-kind=due]{background:#fff0d6;color:#8b5a15}.layout aside .panel{box-shadow:0 4px 14px rgba(20,40,33,.08)}
        @media(max-width:900px){.layout aside{position:static}}.sale-lines-wrap th:nth-child(3),.sale-lines-wrap td:nth-child(3){min-width:140px}.qty-control{min-width:120px;gap:8px}.qty-step{width:34px;height:34px;flex:0 0 34px}.qty-value{min-width:24px}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="workspace">
    <header class="topbar"><div class="topbar-left"><button class="mobile-menu" type="button" aria-label="Kembali ke transaksi" onclick="window.location='{{ route('sales.index') }}'"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg></button><a class="pos-brand" href="{{ route('inventory.index') }}" aria-label="FinLedger Workshop - halaman utama">@include('partials.workshop-logo', ['width' => '110px'])</a><span class="pos-badge">Kasir / POS</span></div><div class="topbar-right"><a href="{{ route('accounting.index') }}" style="font-size:12px;color:var(--green);font-weight:700">COA</a><span class="header-invoice" id="headerInvoice">{{ $draft?->number ?? 'Transaksi baru' }}</span><span class="header-date">{{ now()->format('d M Y') }}</span><span class="header-user"><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><span>{{ auth()->user()->name }}</span></span></div></header>
    @if ($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
    @unless ($accountingEnabled)<div class="notice error" role="status">Atur saldo awal dan biaya FIFO persediaan sebelum posting transaksi. <a href="{{ route('accounting.setup') }}">Siapkan sekarang</a>.</div>@endunless
    <div class="draft-banner" id="draftBanner" data-state="{{ $draft ? 'saved' : 'new' }}"><span class="draft-dot"></span><div><strong id="draftState">{{ $draft ? 'Draft tersimpan' : 'Draft belum dibuat' }}</strong><span id="draftNumber">{{ $draft?->number ?? 'Draft tersimpan otomatis saat item pertama ditambahkan.' }}</span><span id="draftPriceSource">Sumber harga default: {{ $priceSourceOptions ? collect($priceSourceOptions)->firstWhere('value', $priceSource)['label'] : '-' }}</span></div><span class="draft-badge" id="draftBadge">{{ $draft ? 'DRAFT' : 'BARU' }}</span></div>
    <div class="autosave-toast" id="autosaveToast" role="status" aria-live="polite">Draft tersimpan otomatis</div>
    <div id="saleForm" data-draft-id="{{ $draft?->id ?? '' }}" data-create-url="{{ route('sales.drafts.store') }}" data-draft-base="{{ url('/sales/drafts') }}">
        <div class="layout">
            <div>
                <section class="panel"><div class="panel-head"><div class="panel-title">Data pelanggan dan kendaraan <span class="field-hint">Opsional</span></div><a class="btn" href="{{ route('customers.index') }}" target="_blank">Kelola customer</a></div><div class="panel-body"><div class="customer-grid">
                    <div class="form-field"><label for="vehiclePlate">Nomor polisi</label><input id="vehiclePlate" name="vehicle_plate" maxlength="24" value="{{ old('vehicle_plate', $draft?->vehicle_plate) }}" placeholder="B 1234 XYZ"></div>
                    <div class="form-field"><label for="customerName">Nama pelanggan</label><input id="customerName" name="customer_name" maxlength="160" value="{{ old('customer_name', $draft?->customer_name) }}" placeholder="Pelanggan umum"></div>
                    <div class="form-field"><label for="vehicleModel">Tipe kendaraan</label><input id="vehicleModel" name="vehicle_model" maxlength="120" value="{{ old('vehicle_model', $draft?->vehicle_model) }}" placeholder="Honda Vario 160"></div>
                    <div class="form-field"><label for="customerPhone">Nomor telepon</label><input id="customerPhone" name="customer_phone" maxlength="40" value="{{ old('customer_phone', $draft?->customer_phone) }}" placeholder="08xx-xxxx-xxxx"></div>
                    <div class="form-field customer-lookup-field"><label for="customerSearch">Cari customer (kode / nama / HP)</label><input id="customerSearch" type="search" placeholder="Ketik kode, nama, atau nomor HP customer..." autocomplete="off"></div>
                    <div class="form-field customer-lookup-field"><label for="sale-customer-select">Pilih dari master customer</label><select id="sale-customer-select" name="customer_id" data-testid="sale-customer-select"><option value="">Customer umum / isi manual</option>@foreach ($customers as $customer)<option value="{{ $customer->id }}" data-name="{{ $customer->name }}" data-phone="{{ $customer->phone }}" data-vehicle-plate="{{ $customer->vehicle_plate }}" data-default-price-source="{{ $customer->default_price_source ?: 'hj1' }}" data-search="{{ strtolower(($customer->code ?? '').' '.($customer->name ?? '').' '.($customer->phone ?? '')) }}" @selected((string) old('customer_id', $draft?->customer_id) === (string) $customer->id)>{{ $customer->code ? $customer->code.' · ' : '' }}{{ $customer->name }}{{ $customer->phone ? ' · '.$customer->phone : '' }}</option>@endforeach</select></div>
                    <div class="form-field customer-price-source-field"><label for="sale-price-source">Harga default barang baru</label><select id="sale-price-source" name="price_source" data-testid="sale-price-source">@foreach ($priceSourceOptions as $option)<option value="{{ $option['value'] }}" @selected($option['value'] === $priceSource)>{{ $option['label'] }}</option>@endforeach</select><span class="field-hint" id="sale-price-source-hint">HJ bernilai 0 memakai harga umum; bisa diubah per barang.</span></div>
                    <div class="form-field customer-notes-field"><label for="saleNotes">Catatan transaksi</label><textarea id="saleNotes" name="notes" rows="2" maxlength="1000" placeholder="Keluhan, pekerjaan, atau catatan tambahan">{{ old('notes', $draft?->notes) }}</textarea></div>
                </div></div></section>
                <section class="panel"><div class="panel-head sale-items-head"><div class="panel-title">Rincian Jasa &amp; Sparepart <span id="itemCount" class="field-hint">{{ $draft?->items->count() ?? 0 }} item</span></div><div class="code-entry"><input id="itemCode" type="text" autocomplete="off" aria-label="Cari nama, SKU, atau kode jasa" placeholder="Cari nama jasa, sparepart, atau scan barcode..."><button class="btn btn-primary" id="findItem" type="button">Cari master</button></div></div><div class="panel-body">
                    <div class="search-hint" id="itemCodeMessage" role="status">Ketik kode lalu tekan Enter, atau cari barang dan jasa di master.</div>
                    <div id="hj4Notice" class="notice" role="status" hidden></div>
                    <div class="table-wrap sale-lines-wrap"><table><thead><tr><th>KATEGORI</th><th>NAMA ITEM</th><th>QTY</th><th>HARGA SATUAN</th><th>DISKON</th><th>SUBTOTAL</th><th></th></tr></thead><tbody id="saleLines"><tr><td colspan="7"><div class="empty-lines">Cari dan pilih jasa atau spare part untuk menambahkannya ke transaksi.</div></td></tr></tbody></table></div>
                </div></section>
            </div>
            <aside>
                <form id="paymentForm">
                    <section class="panel"><div class="panel-head"><div class="panel-title">Ringkasan Pembayaran</div></div><div class="summary">
                        <div class="summary-row"><span>Subtotal jasa</span><strong id="serviceSubtotalLabel">Rp 0</strong></div>
                        <div class="summary-row"><span>Subtotal pemasangan</span><strong id="installationSubtotalLabel">Rp 0</strong></div>
                        <div class="summary-row"><span>Subtotal sparepart</span><strong id="partSubtotalLabel">Rp 0</strong></div>
                        <div class="summary-row"><span>Diskon item</span><strong id="discountLabel">Rp 0</strong></div>
                        <div class="summary-row total"><span>Total akhir</span><strong id="totalLabel">Rp {{ number_format((float) ($draft?->total ?? 0), 0, ',', '.') }}</strong></div>
                        <div class="form-field payment-field"><label for="paymentMethod">Metode pembayaran</label><select id="paymentMethod" name="payment_method" required><option value="cash">Tunai</option><option value="qris">QRIS</option><option value="transfer">Transfer</option><option value="gojek">Gojek</option><option value="debit">Kartu debit</option><option value="ovo">OVO</option><option value="dana">DANA</option><option value="other">Lainnya</option><option value="credit">Kredit / Piutang</option></select></div>
                        <div class="form-field payment-field"><label for="amountPaid">Jumlah bayar (Rp)</label><input id="amountPaid" name="paid" type="text" inputmode="decimal" autocomplete="off" value="0" required></div>
                        <div class="change-box" id="paymentDifference"><span id="paymentDifferenceTitle">Kembalian</span><strong id="changeLabel">Rp 0</strong></div>
                        <div class="payment-error" id="paymentError" role="alert" hidden></div>
                        <div class="payment-actions"><button class="btn btn-primary" id="finishSale" type="submit" @disabled(!$draft || !$draft->items->count())>Simpan &amp; Cetak Invoice</button></div>
                    </div></section>
                </form>
                <div class="field-hint">Draft tersimpan otomatis. Stok spare part baru dipotong setelah transaksi di-Finish.</div>
            </aside>
        </div>
    </div>
</main>
<dialog class="catalog-dialog" id="catalogDialog">
    <div class="panel-head"><div class="panel-title">Cari / pilih barang atau jasa</div><button class="btn" id="closeCatalog" type="button" aria-label="Tutup">Tutup</button></div>
    <div class="panel-body">
        <div class="catalog-filters">
            <div class="form-field"><label for="catalogType">Jenis item</label><select id="catalogType"><option value="all">Semua</option><option value="service">Jasa</option><option value="part">Spare part</option></select></div>
            <div class="form-field"><label for="catalogSearch">Kode / SKU / nama</label><input id="catalogSearch" type="search" autocomplete="off" placeholder="Ketik kode, SKU, atau nama"></div>
        </div>
        <div class="results" id="searchResults" role="listbox"></div>
    </div>
    <div class="modal-foot"><div class="catalog-page-controls"><button class="btn" id="catalogPrevious" type="button" disabled>Sebelumnya</button><span class="catalog-page-status" id="catalogPageStatus" role="status">Halaman 1</span><button class="btn" id="catalogNext" type="button" disabled>Berikutnya</button></div></div>
</dialog>
<script>
    document.querySelectorAll('.nav-group-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            document.getElementById(toggle.getAttribute('aria-controls')).hidden = expanded;
        });
    });
    const searchInput = document.getElementById('catalogSearch');
    const catalogType = document.getElementById('catalogType');
    const results = document.getElementById('searchResults');
    const catalogPrevious = document.getElementById('catalogPrevious');
    const catalogNext = document.getElementById('catalogNext');
    const catalogPageStatus = document.getElementById('catalogPageStatus');
    const catalogDialog = document.getElementById('catalogDialog');
    const itemCodeInput = document.getElementById('itemCode');
    const itemCodeMessage = document.getElementById('itemCodeMessage');
    const findItemButton = document.getElementById('findItem');
    const linesBody = document.getElementById('saleLines');
    const form = document.getElementById('saleForm');
    const items = @json($initialItems);
    const customerSelect = document.getElementById('sale-customer-select');
    const customerSearch = document.getElementById('customerSearch');
    customerSearch.addEventListener('input', () => {
        const term = customerSearch.value.trim().toLowerCase();
        let firstMatch = '';
        [...customerSelect.options].forEach((option) => {
            if (! option.value) return;
            const visible = ! term || (option.dataset.search || '').includes(term);
            option.hidden = ! visible;
            if (visible && ! firstMatch) firstMatch = option.value;
        });
        if (term && ! customerSelect.selectedOptions[0]?.dataset.search?.includes(term)) {
            customerSelect.value = firstMatch;
            customerSelect.dispatchEvent(new Event('change'));
        }
    });
    const priceSourceSelect = document.getElementById('sale-price-source');
    let previousPriceSource = priceSourceSelect.value;
    const hjLabels = @json($hjNames);
    let searchTimer;
    let requestController;
    let catalogPage = 1;
    let catalogHasMore = false;
    let draftId = document.getElementById('saleForm').dataset.draftId || null;
    let saveTimer;
    let saving = false;
    let saveQueued = false;
    let savePromise = Promise.resolve();
    let draftNumber = document.getElementById('draftNumber').textContent;
    const searchUrl = @json(route('sales.catalog.search'));
    const money = (value) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value);
    const parseDecimal = (raw) => {
        const text = String(raw ?? '').trim().replace(/\s/g, '').replace(',', '.');
        if (! /^\d+(\.\d{0,2})?$/.test(text)) return null;
        const value = Number.parseFloat(text);
        return Number.isFinite(value) ? value : null;
    };
    const formatMoneyInput = (value) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(Number(value) || 0);
    const parseMoneyInput = (raw) => {
        let text = String(raw ?? '').trim().replace(/\s/g, '');
        if (! text) return null;
        if (text.includes(',')) {
            const parts = text.split(',');
            if (parts.length !== 2) return null;
            const whole = parts[0].replace(/\./g, '');
            const frac = parts[1];
            if (! /^\d+$/.test(whole) || ! /^\d{1,2}$/.test(frac)) return null;
            text = `${whole}.${frac}`;
        } else if (text.includes('.')) {
            if (/^\d{1,3}(\.\d{3})+$/.test(text)) {
                text = text.replace(/\./g, '');
            } else if (! /^\d+(\.\d{1,2})?$/.test(text)) {
                return null;
            }
        } else if (! /^\d+$/.test(text)) {
            return null;
        }
        const value = Number.parseFloat(text);
        if (! Number.isFinite(value) || value < 0 || value > 999999999999.99) return null;
        return Math.round(value * 100) / 100;
    };
    const showMoneyError = (cell, message) => {
        cell.querySelector('.money-input-error')?.remove();
        if (! message) return;
        const error = document.createElement('small');
        error.className = 'money-input-error';
        error.textContent = message;
        cell.append(error);
    };
    const priceSourceLabels = () => {
        const options = [];
        ['hj1', 'hj2', 'hj3', 'hj4', 'hj5'].forEach((key) => options.push({ value: key, label: hjLabels[key] || key.toUpperCase() }));
        return options;
    };
    function priceFallbackNote(item) {
        const source = item.price_source;
        if (item.type !== 'part' || item.configured_prices?.[source] !== false) return '';
        if (source === 'hj4') return 'HJ4 belum diisi (0); POS memakai HJ1 + biaya pasang.';
        return `${hjLabels[source] || source.toUpperCase()} belum diisi (0); POS memakai harga jual umum.`;
    }
    const displayPrice = (item) => item.type === 'part' && item.price_source === 'hj4'
        ? Number(item.price) + Number(item.installation_unit_price || 0)
        : Number(item.price);
    const totalsLines = () => items.flatMap((item) => {
        const install = item.type === 'part' && item.price_source === 'hj4' ? item.installation : null;
        return install
            ? [item, { type: 'service', is_installation: true, price: install.unit_price, quantity: install.quantity, discount_percent: install.discount_percent ?? 0 }]
            : [item];
    });
    const grossCents = () => totalsLines().reduce((sum, item) => sum + Math.round(item.price * 100) * item.quantity, 0);
    const discountCents = () => totalsLines().reduce((sum, item) => sum + Math.round(Math.round(item.price * 100) * item.quantity * Number(item.discount_percent || 0) / 100), 0);
    const totalCents = () => grossCents() - discountCents();
    const serviceGrossCents = () => totalsLines().filter((item) => item.type === 'service' && ! item.is_installation).reduce((sum, item) => sum + Math.round(item.price * 100) * item.quantity, 0);
    const installationGrossCents = () => totalsLines().filter((item) => item.is_installation).reduce((sum, item) => sum + Math.round(item.price * 100) * item.quantity, 0);
    const partGrossCents = () => totalsLines().filter((item) => item.type === 'part').reduce((sum, item) => sum + Math.round(item.price * 100) * item.quantity, 0);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const draftBanner = document.getElementById('draftBanner');
    const finishButton = document.getElementById('finishSale');
    const paymentForm = document.getElementById('paymentForm');
    const paymentMethod = document.getElementById('paymentMethod');
    const amountPaid = document.getElementById('amountPaid');
    const paymentError = document.getElementById('paymentError');
    let paidManuallyEdited = false;
    let autosaveToastTimer = null;

    function showAutosaveToast() {
        const toast = document.getElementById('autosaveToast');
        toast.classList.add('show');
        clearTimeout(autosaveToastTimer);
        autosaveToastTimer = setTimeout(() => toast.classList.remove('show'), 2000);
    }

    function setDraftState(state, message, number = null) {
        draftBanner.dataset.state = state;
        document.getElementById('draftState').textContent = message;
        if (number) {
            draftNumber = `Nomor transaksi ${number}`;
            document.getElementById('headerInvoice').textContent = number;
        }
        document.getElementById('draftNumber').textContent = draftNumber;
        document.getElementById('draftBadge').textContent = state === 'saved' ? 'DRAFT' : state === 'saving' ? 'MENYIMPAN' : state === 'error' ? 'PERIKSA' : 'BARU';
    }

    function renderResults(matches) {
        results.replaceChildren();
        if (!matches.length) {
            const empty = document.createElement('div');
            empty.className = 'no-results';
            empty.textContent = 'Kode atau nama tidak ditemukan di katalog aktif.';
            results.append(empty);
        } else {
            matches.forEach((item) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'result';
                const details = document.createElement('span');
                const code = document.createElement('span');
                code.className = 'result-code';
                code.textContent = item.code;
                const type = document.createElement('span');
                type.className = `result-type ${item.type}`;
                type.textContent = item.type === 'part' ? 'Spare part' : 'Jasa';
                code.append(type);
                const name = document.createElement('span');
                name.className = 'result-name';
                name.textContent = item.name;
                const meta = document.createElement('span');
                meta.className = 'result-meta';
                meta.textContent = item.type === 'part' ? `Stok sistem: ${item.stock} ${item.unit} · stok & layer FIFO harus cukup saat transaksi selesai` : 'Layanan bengkel';
                const fallbackNote = priceFallbackNote(item);
                if (fallbackNote) meta.textContent += ` · ${fallbackNote}`;
                details.append(code, document.createElement('br'), name, document.createElement('br'), meta);
                const price = document.createElement('span');
                price.className = 'result-price';
                price.textContent = `Rp ${money(displayPrice(item))}`;
                button.append(details, price);
                button.addEventListener('click', () => {
                    if (addItem(item)) {
                        itemCodeInput.value = '';
                        itemCodeMessage.textContent = `${item.name} ditambahkan · Rp ${money(displayPrice(item))}.`;
                        catalogDialog.close();
                    } else {
                        itemCodeMessage.textContent = `Stok ${item.name} tidak mencukupi.`;
                    }
                });
                results.append(button);
            });
        }
    }

    async function searchCatalogItems(page = catalogPage) {
        const previousPage = catalogPage;
        catalogPage = page;
        if (requestController) requestController.abort();
        requestController = new AbortController();
        catalogPrevious.disabled = true;
        catalogNext.disabled = true;
        results.replaceChildren();
        const query = searchInput.value.trim();
        const params = new URLSearchParams({ type: catalogType.value, price_source: priceSourceSelect.value });
        params.set('page', String(catalogPage));
        if (customerSelect.value) params.set('customer_id', customerSelect.value);
        if (query) params.set('q', query);
        results.replaceChildren();
        const loading = document.createElement('div');
        loading.className = 'no-results';
        loading.textContent = 'Memuat katalog...';
        results.append(loading);

        try {
            const response = await fetch(`${searchUrl}?${params}`, {
                headers: { Accept: 'application/json' },
                signal: requestController.signal,
            });
            if (!response.ok) throw new Error('Pencarian katalog gagal.');
            const matches = await response.json();
            catalogHasMore = response.headers.get('X-Has-More') === '1';
            catalogPrevious.disabled = catalogPage <= 1;
            catalogNext.disabled = !catalogHasMore;
            catalogPageStatus.textContent = `Halaman ${catalogPage}`;
            renderResults(matches);
        } catch (error) {
            if (error.name !== 'AbortError') {
                catalogPage = previousPage;
                catalogPrevious.disabled = catalogPage <= 1;
                catalogNext.disabled = !catalogHasMore;
                catalogPageStatus.textContent = `Halaman ${catalogPage}`;
                results.replaceChildren();
                const message = document.createElement('div');
                message.className = 'no-results';
                message.textContent = 'Tidak dapat memuat katalog. Coba lagi.';
                results.append(message);
            }
        }
    }

    function openCatalog(type) {
        catalogPage = 1;
        catalogHasMore = false;
        catalogPrevious.disabled = true;
        catalogNext.disabled = true;
        catalogPageStatus.textContent = 'Halaman 1';
        catalogType.value = type;
        searchInput.value = itemCodeInput.value.trim();
        catalogDialog.showModal();
        searchCatalogItems(1);
        searchInput.focus();
    }

    searchInput.addEventListener('input', () => {
        catalogPage = 1;
        catalogHasMore = false;
        catalogPrevious.disabled = true;
        catalogNext.disabled = true;
        catalogPageStatus.textContent = 'Halaman 1';
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => searchCatalogItems(1), 220);
    });
    catalogType.addEventListener('change', () => {
        catalogPage = 1;
        catalogHasMore = false;
        catalogPrevious.disabled = true;
        catalogNext.disabled = true;
        catalogPageStatus.textContent = 'Halaman 1';
        searchCatalogItems(1);
    });
    catalogNext.addEventListener('click', () => {
        if (catalogHasMore) {
            searchCatalogItems(catalogPage + 1);
        }
    });
    catalogPrevious.addEventListener('click', () => {
        if (catalogPage > 1) searchCatalogItems(catalogPage - 1);
    });
    async function lookupItemByCode() {
        const code = itemCodeInput.value.trim();
        if (!code || findItemButton.disabled) {
            if (!code) itemCodeMessage.textContent = 'Masukkan kode barang atau jasa, atau buka pencarian master.';
            return;
        }

        findItemButton.disabled = true;
        itemCodeMessage.textContent = `Mencari kode ${code} di master...`;
        try {
            const params = new URLSearchParams({ q: code, type: 'all', exact: '1', price_source: priceSourceSelect.value });
            if (customerSelect.value) params.set('customer_id', customerSelect.value);
            const response = await fetch(`${searchUrl}?${params}`, {
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) throw new Error('Pencarian kode gagal.');
            const matches = await response.json();

            if (matches.length === 1) {
                const item = matches[0];
                if (addItem(item)) {
                    itemCodeInput.value = '';
                    itemCodeMessage.textContent = `${item.name} ditambahkan · Rp ${money(item.price)}.`;
                    return;
                }
            }

            itemCodeMessage.textContent = matches.length
                ? 'Kode ditemukan lebih dari satu kali. Pilih barang atau jasa melalui master.'
                : 'Kode tidak ditemukan. Cari nama atau kode barang/jasa di master.';
            openCatalog('all');
        } catch (error) {
            itemCodeMessage.textContent = `${error.message} Anda dapat mencari item melalui master.`;
        } finally {
            findItemButton.disabled = false;
        }
    }

    findItemButton.addEventListener('click', () => openCatalog('all'));
    itemCodeInput.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            lookupItemByCode();
        }
    });
    itemCodeInput.addEventListener('input', () => {
        itemCodeMessage.textContent = 'Tekan Enter untuk mencari kode, atau gunakan Cari master.';
    });
    document.getElementById('closeCatalog').addEventListener('click', () => catalogDialog.close());
    catalogDialog.addEventListener('close', () => {
        clearTimeout(searchTimer);
        if (requestController) requestController.abort();
    });

    function applyPriceSource(item, source) {
        item.price_source = source;
        const sourcePrice = Number(item.prices?.[source] ?? item.price);
        item.source_price = sourcePrice;
        if (! item.is_manual_price) item.price = sourcePrice;
        if (item.type === 'part' && source === 'hj4' && Number(item.installation_unit_price || 0) > 0) {
            const installPrice = Number(item.installation_unit_price);
            item.installation = item.installation || {
                quantity: item.quantity,
                unit_price: installPrice,
                source_price: installPrice,
                is_manual_price: false,
                discount_percent: 0,
            };
            item.installation.source_price = installPrice;
        } else {
            delete item.installation;
        }
    }

    function addItem(item) {
        const existing = items.find((line) => line.type === item.type && line.id === item.id);
        if (existing) {
            existing.quantity += 1;
        } else {
            const line = { ...item, quantity: 1, discount_percent: 0, source_price: item.price, is_manual_price: false };
            applyPriceSource(line, priceSourceSelect.value);
            items.push(line);
        }
        renderLines();
        return true;
    }

    function updateHj4Notice() {
        const notice = document.getElementById('hj4Notice');
        const hj4Parts = items.filter((item) => item.type === 'part' && item.price_source === 'hj4');
        if (! hj4Parts.length) {
            notice.hidden = true;
            return;
        }
        const invalid = hj4Parts.find((item) => Number(item.price) <= 0);
        if (invalid) {
            notice.hidden = false;
            notice.textContent = `Harga komponen barang ${invalid.name} tidak valid (0). Pilih sumber harga lain atau perbaiki master.`;
            finishButton.disabled = true;
            return;
        }
        const mismatches = hj4Parts.filter((item) => item.installation && item.indicator_mismatch);
        notice.hidden = mismatches.length === 0;
        notice.textContent = mismatches.map((item) => `${item.name}: HJ1 ${money(Number(item.hj1 || 0))} berbeda dengan komponen barang ${money(Number(item.price))} (HJ4 ${money(Number(item.hj4 || 0))} − pasang ${money(Number(item.installation.source_price || 0))}). Total tetap mengikuti HJ4.`).join(' ');
    }

    function renderInstallRow(item, index, lineKey) {
        const install = item.installation;
        const row = document.createElement('tr');
        row.className = 'install-row';
        row.classList.toggle('install-muted', install.quantity === 0);
        row.dataset.itemType = 'service';
        row.dataset.itemId = String(item.id);
        row.dataset.parentLineKey = lineKey;

        const kind = document.createElement('td');
        const label = document.createElement('span');
        label.className = 'install-label';
        label.textContent = 'Pemasangan';
        kind.append(label);

        const identity = document.createElement('td');
        const name = document.createElement('div');
        name.className = 'line-name';
        name.textContent = `Pemasangan ${item.name}`;
        identity.append(name);

        const quantityCell = document.createElement('td');
        const controls = document.createElement('div');
        controls.className = 'qty-control';
        controls.id = `sale-install-quantity-${lineKey}`;
        controls.dataset.testid = `sale-install-quantity-${lineKey}`;
        const decrease = document.createElement('button');
        decrease.type = 'button';
        decrease.className = 'qty-step';
        decrease.textContent = '−';
        decrease.setAttribute('aria-label', `Kurangi jumlah pemasangan ${item.name}`);
        decrease.disabled = install.quantity <= 0;
        decrease.addEventListener('click', () => {
            install.quantity = Math.max(0, install.quantity - 1);
            renderLines();
        });
        const quantity = document.createElement('span');
        quantity.className = 'qty-value';
        quantity.textContent = String(install.quantity);
        const increase = document.createElement('button');
        increase.type = 'button';
        increase.className = 'qty-step';
        increase.textContent = '+';
        increase.setAttribute('aria-label', `Tambah jumlah pemasangan ${item.name}`);
        increase.disabled = install.quantity >= 9999;
        increase.addEventListener('click', () => {
            install.quantity = Math.min(9999, install.quantity + 1);
            renderLines();
        });
        controls.append(decrease, quantity, increase);
        quantityCell.append(controls);
        const match = document.createElement('button');
        match.type = 'button';
        match.className = 'price-reset';
        match.id = `sale-install-match-${lineKey}`;
        match.dataset.testid = `sale-install-match-${lineKey}`;
        match.textContent = 'Samakan qty barang';
        match.addEventListener('click', () => {
            install.quantity = item.quantity;
            renderLines();
        });
        quantityCell.append(match);

        const unitPrice = document.createElement('td');
        const priceInput = document.createElement('input');
        priceInput.type = 'text';
        priceInput.inputMode = 'decimal';
        priceInput.autocomplete = 'off';
        priceInput.id = `sale-install-price-${lineKey}`;
        priceInput.dataset.testid = `sale-install-price-${lineKey}`;
        priceInput.className = 'price-input';
        priceInput.value = formatMoneyInput(install.unit_price);
        priceInput.setAttribute('aria-label', `Harga pemasangan ${item.name}`);
        priceInput.addEventListener('change', () => {
            const value = parseMoneyInput(priceInput.value);
            if (value === null) {
                priceInput.value = formatMoneyInput(install.unit_price);
                showMoneyError(unitPrice, 'Harga harus berupa angka 0 s.d. 999999999999.99');
                return;
            }
            showMoneyError(unitPrice, null);
            install.unit_price = value;
            install.is_manual_price = true;
            renderLines();
        });
        unitPrice.append(priceInput);
        if (install.is_manual_price) {
            const badge = document.createElement('small');
            badge.className = 'line-manual-badge';
            badge.textContent = 'Manual';
            unitPrice.append(badge);
            const reset = document.createElement('button');
            reset.type = 'button';
            reset.id = `sale-install-price-reset-${lineKey}`;
            reset.dataset.testid = `sale-install-price-reset-${lineKey}`;
            reset.className = 'price-reset';
            reset.textContent = 'Kembalikan ke sumber harga';
            reset.addEventListener('click', () => {
                install.unit_price = Number(install.source_price ?? install.unit_price);
                install.is_manual_price = false;
                renderLines();
            });
            unitPrice.append(reset);
        }

        const discountCell = document.createElement('td');
        const discount = document.createElement('input');
        discount.className = 'discount-input';
        discount.type = 'text';
        discount.inputMode = 'decimal';
        discount.autocomplete = 'off';
        discount.value = String(install.discount_percent ?? 0);
        discount.setAttribute('aria-label', `Diskon pemasangan ${item.name}`);
        discount.addEventListener('change', () => {
            const value = parseDecimal(discount.value);
            if (value === null || value > 100) {
                discount.value = String(install.discount_percent ?? 0);
                showMoneyError(discountCell, 'Diskon harus berupa angka 0 s.d. 100');
                return;
            }
            showMoneyError(discountCell, null);
            install.discount_percent = value;
            renderLines();
        });
        discountCell.append(discount, document.createTextNode(' '), Object.assign(document.createElement('small'), { textContent: '%' }));

        const subtotal = document.createElement('td');
        subtotal.className = 'money';
        const gross = Math.round(install.unit_price * 100) * install.quantity;
        const discountCentsValue = Math.round(gross * Number(install.discount_percent || 0) / 100);
        subtotal.textContent = `Rp ${money((gross - discountCentsValue) / 100)}`;

        row.append(kind, identity, quantityCell, unitPrice, discountCell, subtotal, document.createElement('td'));

        const quantityInput = document.createElement('input');
        quantityInput.type = 'hidden';
        quantityInput.name = `items[${index}][installation][quantity]`;
        quantityInput.value = String(install.quantity);
        const priceHidden = document.createElement('input');
        priceHidden.type = 'hidden';
        priceHidden.name = `items[${index}][installation][unit_price]`;
        priceHidden.value = String(install.unit_price);
        const discountHidden = document.createElement('input');
        discountHidden.type = 'hidden';
        discountHidden.name = `items[${index}][installation][discount_percent]`;
        discountHidden.value = String(install.discount_percent ?? 0);
        const manualHidden = document.createElement('input');
        manualHidden.type = 'hidden';
        manualHidden.name = `items[${index}][installation][is_manual_price]`;
        manualHidden.value = String(Boolean(install.is_manual_price));
        row.append(quantityInput, priceHidden, discountHidden, manualHidden);

        return row;
    }

    function renderLines(shouldSave = true) {
        linesBody.replaceChildren();
        if (!items.length) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 7;
            cell.className = 'empty-lines';
            cell.textContent = 'Cari dan pilih jasa atau spare part untuk menambahkannya ke transaksi.';
            row.append(cell);
            linesBody.append(row);
        }

        items.forEach((item, index) => {
            const row = document.createElement('tr');
            row.dataset.itemType = item.type;
            row.dataset.itemId = String(item.id);
            const identity = document.createElement('td');
            const code = document.createElement('div');
            code.className = 'line-code';
            code.textContent = item.code;
            const name = document.createElement('div');
            name.className = 'line-name';
            name.textContent = item.name;
            identity.append(code, name);
            const lineKey = `${item.type}-${item.id}`;
            if (item.type === 'part') {
                const sourceSelect = document.createElement('select');
                sourceSelect.className = 'line-source-select';
                sourceSelect.id = `sale-line-price-source-${lineKey}`;
                sourceSelect.dataset.testid = `sale-line-price-source-${lineKey}`;
                sourceSelect.setAttribute('aria-label', `Sumber harga ${item.name}`);
                priceSourceLabels().forEach((option) => {
                    const el = document.createElement('option');
                    el.value = option.value;
                    el.textContent = option.label;
                    sourceSelect.append(el);
                });
                if (! [...sourceSelect.options].some((option) => option.value === item.price_source)) {
                    const fallback = document.createElement('option');
                    fallback.value = item.price_source;
                    fallback.textContent = item.price_source.toUpperCase();
                    sourceSelect.prepend(fallback);
                }
                sourceSelect.value = item.price_source || priceSourceSelect.value;
                sourceSelect.addEventListener('change', () => {
                    applyPriceSource(item, sourceSelect.value);
                    renderLines();
                });
                identity.append(sourceSelect);
                const fallbackNote = priceFallbackNote(item);
                if (fallbackNote) {
                    const note = document.createElement('small');
                    note.className = 'price-source-note';
                    note.textContent = fallbackNote;
                    identity.append(note);
                }
            }
            const typeCell = document.createElement('td');
            const type = document.createElement('span');
            type.className = `line-kind ${item.type}`;
            type.textContent = item.type === 'part' ? 'Spare part' : 'Jasa';
            typeCell.append(type);
            const quantityCell = document.createElement('td');
            const quantityControls = document.createElement('div');
            quantityControls.className = 'qty-control';
            const decrease = document.createElement('button');
            decrease.type = 'button';
            decrease.className = 'qty-step';
            decrease.textContent = '−';
            decrease.setAttribute('aria-label', `Kurangi jumlah ${item.name}`);
            decrease.disabled = item.quantity <= 1;
            decrease.addEventListener('click', () => {
                item.quantity -= 1;
                renderLines();
            });
            const quantity = document.createElement('span');
            quantity.className = 'qty-value';
            quantity.textContent = String(item.quantity);
            const increase = document.createElement('button');
            increase.type = 'button';
            increase.className = 'qty-step';
            increase.textContent = '+';
            increase.setAttribute('aria-label', `Tambah jumlah ${item.name}`);
            increase.disabled = item.quantity >= 9999;
            increase.addEventListener('click', () => {
                item.quantity += 1;
                renderLines();
            });
            quantityControls.append(decrease, quantity, increase);
            quantityCell.append(quantityControls);
            const unitPrice = document.createElement('td');
            const priceInput = document.createElement('input');
            priceInput.type = 'text';
            priceInput.inputMode = 'decimal';
            priceInput.autocomplete = 'off';
            priceInput.id = `sale-line-price-${lineKey}`;
            priceInput.dataset.testid = `sale-line-price-${lineKey}`;
            priceInput.dataset.itemType = item.type;
            priceInput.dataset.itemId = String(item.id);
            priceInput.className = 'price-input';
            priceInput.value = formatMoneyInput(item.price);
            priceInput.setAttribute('aria-label', `Harga satuan ${item.name}`);
            priceInput.addEventListener('change', () => {
                const value = parseMoneyInput(priceInput.value);
                if (value === null) {
                    priceInput.value = formatMoneyInput(item.price);
                    showMoneyError(unitPrice, 'Harga harus berupa angka 0 s.d. 999999999999.99');
                    return;
                }
                showMoneyError(unitPrice, null);
                item.price = value;
                item.is_manual_price = true;
                renderLines();
            });
            unitPrice.append(priceInput);
            if (item.is_manual_price) {
                const badge = document.createElement('small');
                badge.className = 'line-manual-badge';
                badge.textContent = 'Manual';
                unitPrice.append(badge);
                const reset = document.createElement('button');
                reset.type = 'button';
                reset.id = `sale-line-price-reset-${lineKey}`;
                reset.dataset.testid = `sale-line-price-reset-${lineKey}`;
                reset.className = 'price-reset';
                reset.textContent = 'Kembalikan ke sumber harga';
                reset.title = `Harga sumber: Rp ${money(item.source_price ?? item.price)}`;
                reset.addEventListener('click', () => {
                    item.price = Number(item.source_price ?? item.price);
                    item.is_manual_price = false;
                    renderLines();
                });
                unitPrice.append(reset);
            }
            const discountCell = document.createElement('td');
            discountCell.className = 'discount-cell';
            const discount = document.createElement('input');
            discount.className = 'discount-input';
            discount.type = 'text';
            discount.inputMode = 'decimal';
            discount.autocomplete = 'off';
            discount.value = String(item.discount_percent ?? 0);
            discount.setAttribute('aria-label', `Diskon persen ${item.name}`);
            discount.addEventListener('change', () => {
                const value = parseDecimal(discount.value);
                if (value === null || value > 100) {
                    discount.value = String(item.discount_percent ?? 0);
                    showMoneyError(discountCell, 'Diskon harus berupa angka 0 s.d. 100');
                    return;
                }
                showMoneyError(discountCell, null);
                item.discount_percent = value;
                renderLines();
            });
            discountCell.append(discount, document.createTextNode(' '));
            const percent = document.createElement('small');
            percent.textContent = '%';
            discountCell.append(percent);
            const subtotal = document.createElement('td');
            subtotal.className = 'money';
            const lineGrossCents = Math.round(item.price * 100) * item.quantity;
            const lineDiscountCents = Math.round(lineGrossCents * Number(item.discount_percent || 0) / 100);
            subtotal.textContent = `Rp ${money((lineGrossCents - lineDiscountCents) / 100)}`;
            const removeCell = document.createElement('td');
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'remove-btn';
            remove.id = `sale-line-remove-${lineKey}`;
            remove.dataset.testid = `sale-line-remove-${lineKey}`;
            remove.setAttribute('aria-label', `Hapus ${item.name}`);
            remove.textContent = '×';
            remove.addEventListener('click', () => {
                items.splice(index, 1);
                renderLines();
            });
            removeCell.append(remove);
            row.append(typeCell, identity, quantityCell, unitPrice, discountCell, subtotal, removeCell);
            const typeInput = document.createElement('input');
            typeInput.type = 'hidden';
            typeInput.name = `items[${index}][type]`;
            typeInput.value = item.type;
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = `items[${index}][id]`;
            idInput.value = String(item.id);
            const quantityInput = document.createElement('input');
            quantityInput.type = 'hidden';
            quantityInput.name = `items[${index}][quantity]`;
            quantityInput.value = String(item.quantity);
            const discountInput = document.createElement('input');
            discountInput.type = 'hidden';
            discountInput.name = `items[${index}][discount_percent]`;
            discountInput.value = String(item.discount_percent ?? 0);
            row.append(typeInput, idInput, quantityInput, discountInput);
            linesBody.append(row);
            if (item.type === 'part' && item.price_source === 'hj4' && item.installation) {
                linesBody.append(renderInstallRow(item, index, lineKey));
            }
        });

        updateHj4Notice();
        document.getElementById('itemCount').textContent = `${items.length} item`;
        document.getElementById('serviceSubtotalLabel').textContent = `Rp ${money(serviceGrossCents() / 100)}`;
        document.getElementById('installationSubtotalLabel').textContent = `Rp ${money(installationGrossCents() / 100)}`;
        document.getElementById('partSubtotalLabel').textContent = `Rp ${money(partGrossCents() / 100)}`;
        document.getElementById('discountLabel').textContent = `Rp ${money(discountCents() / 100)}`;
        document.getElementById('totalLabel').textContent = `Rp ${money(totalCents() / 100)}`;
        finishButton.disabled = !draftId || items.length === 0;
        if (!paidManuallyEdited) amountPaid.value = formatMoneyInput(paymentMethod.value === 'credit' ? 0 : totalCents() / 100);
        updatePaymentSummary();
        if (shouldSave) scheduleDraftSave();
    }

    function updatePaymentSummary() {
        const paid = Math.round((parseMoneyInput(amountPaid.value) ?? 0) * 100);
        const total = totalCents();
        const method = paymentMethod.value;
        const credit = method === 'credit';
        const difference = document.getElementById('paymentDifference');
        document.getElementById('paymentDifferenceTitle').textContent = credit ? 'Sisa piutang' : 'Kembalian';
        difference.dataset.kind = credit ? 'due' : 'change';
        document.getElementById('changeLabel').textContent = `Rp ${money((credit ? Math.max(0, total - paid) : Math.max(0, paid - total)) / 100)}`;
    }

    function draftBody() {
        return {
            customer_id: customerSelect.value || null,
            customer_name: document.getElementById('customerName').value,
            customer_phone: document.getElementById('customerPhone').value,
            vehicle_plate: document.getElementById('vehiclePlate').value,
            vehicle_model: document.getElementById('vehicleModel').value,
            notes: document.getElementById('saleNotes').value,
            price_source: priceSourceSelect.value,
            items: items.map((item) => {
                const line = {
                    type: item.type,
                    id: item.id,
                    quantity: item.quantity,
                    discount_percent: item.discount_percent ?? 0,
                    is_manual_price: Boolean(item.is_manual_price),
                };
                if (item.type === 'part') line.price_source = item.price_source || priceSourceSelect.value;
                if (item.is_manual_price) line.unit_price = item.price;
                if (item.type === 'part' && item.price_source === 'hj4' && item.installation) {
                    line.installation = {
                        quantity: item.installation.quantity,
                        discount_percent: item.installation.discount_percent ?? 0,
                        is_manual_price: Boolean(item.installation.is_manual_price),
                    };
                    if (item.installation.is_manual_price) line.installation.unit_price = item.installation.unit_price;
                }
                return line;
            }),
        };
    }

    function scheduleDraftSave() {
        if (!draftId && !items.length) return;
        clearTimeout(saveTimer);
        saveTimer = setTimeout(() => {
            saveQueued = true;
            saveDraft();
        }, 450);
    }

    async function saveDraft() {
        clearTimeout(saveTimer);
        if (saving) {
            saveQueued = true;
            return savePromise;
        }
        if (!draftId && !items.length) return false;

        saving = true;
        savePromise = (async () => {
            do {
                saveQueued = false;
                setDraftState('saving', 'Menyimpan Draft...');
                const url = draftId ? `${form.dataset.draftBase}/${draftId}` : form.dataset.createUrl;
                const response = await fetch(url, {
                    method: draftId ? 'PUT' : 'POST',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify(draftBody()),
                });
                const data = await response.json();
                if (!response.ok) {
                    const firstError = Object.values(data.errors || {})[0]?.[0];
                    throw new Error(firstError || data.message || 'Draft gagal disimpan.');
                }

                draftId = String(data.id);
                form.dataset.draftId = draftId;
                setDraftState('saved', 'Draft tersimpan otomatis', data.number);
                showAutosaveToast();
                let catalogChanged = false;
                data.items.forEach((saved) => {
                    const current = items.find((item) => item.type === saved.type && Number(item.id) === Number(saved.id));
                    if (current) {
                        catalogChanged ||= current.price !== saved.price || Boolean(current.is_manual_price) !== Boolean(saved.is_manual_price);
                        current.price = saved.price;
                        current.source_price = saved.source_price;
                        current.stock = saved.stock;
                        current.unit = saved.unit;
                        current.is_manual_price = saved.is_manual_price;
                        if (saved.prices !== undefined && JSON.stringify(current.prices) !== JSON.stringify(saved.prices)) {
                            current.prices = saved.prices;
                            catalogChanged = true;
                        }
                        if (saved.service_price !== undefined) {
                            current.hj1 = saved.hj1;
                            current.hj4 = saved.hj4;
                            current.service_price = saved.service_price;
                            current.goods_unit_price = saved.goods_unit_price;
                            current.installation_unit_price = saved.installation_unit_price;
                            current.indicator_mismatch = saved.indicator_mismatch;
                            const install = saved.installation
                                ? {
                                    ...(current.installation || {}),
                                    ...saved.installation,
                                    quantity: current.installation?.quantity ?? saved.installation.quantity,
                                    unit_price: current.installation?.unit_price ?? saved.installation.unit_price,
                                    is_manual_price: current.installation?.is_manual_price ?? saved.installation.is_manual_price,
                                }
                                : null;
                            catalogChanged ||= JSON.stringify(install) !== JSON.stringify(current.installation);
                            current.installation = install;
                        }
                    }
                });
                if (catalogChanged) renderLines(false);
                finishButton.disabled = items.length === 0;
            } while (saveQueued);

            return true;
        })().catch((error) => {
            setDraftState('error', error.message);
            return false;
        }).finally(() => {
            saving = false;
        });

        return savePromise;
    }

    amountPaid.addEventListener('input', () => {
        paidManuallyEdited = true;
        paymentError.hidden = true;
        updatePaymentSummary();
    });
    paymentMethod.addEventListener('change', () => {
        paidManuallyEdited = false;
        amountPaid.value = formatMoneyInput(paymentMethod.value === 'credit' ? 0 : totalCents() / 100);
        paymentError.hidden = true;
        updatePaymentSummary();
    });
    paymentForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!items.length) return;
        finishButton.disabled = true;
        paymentError.hidden = true;
        try {
            const saved = await saveDraft();
            if (!saved || !draftId) {
                throw new Error('Draft belum berhasil disimpan. Periksa status Draft lalu coba lagi.');
            }
            const response = await fetch(`${form.dataset.draftBase}/${draftId}/finish`, {
                method: 'POST',
                headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ payment_method: paymentMethod.value, paid: parseMoneyInput(amountPaid.value) ?? 0 }),
            });
            const data = await response.json();
            if (!response.ok) {
                const firstError = Object.values(data.errors || {})[0]?.[0];
                throw new Error(firstError || data.message || 'Transaksi belum dapat diselesaikan.');
            }
            window.location.assign(data.redirect);
        } catch (error) {
            paymentError.textContent = error.message;
            paymentError.hidden = false;
        } finally {
            finishButton.disabled = !draftId || items.length === 0;
        }
    });
    function syncPriceSourceOptions() {
        priceSourceSelect.replaceChildren();
        ['hj1', 'hj2', 'hj3', 'hj4', 'hj5'].forEach((key) => {
            const option = document.createElement('option');
            option.value = key;
            option.textContent = hjLabels[key] || key.toUpperCase();
            priceSourceSelect.append(option);
        });
        const target = customerSelect.value
            ? (customerSelect.selectedOptions[0]?.dataset.defaultPriceSource || 'hj1')
            : 'hj1';
        const available = [...priceSourceSelect.options].some((option) => option.value === target);
        priceSourceSelect.value = available ? target : 'hj1';
        document.getElementById('sale-price-source-hint').textContent = 'HJ bernilai 0 memakai harga jual umum; harga per barang tetap bisa diubah.';
        document.getElementById('draftPriceSource').textContent = `Sumber harga default: ${priceSourceSelect.selectedOptions[0]?.textContent || '-'}`;
        previousPriceSource = priceSourceSelect.value;
    }

    customerSelect.addEventListener('change', () => {
        const selected = customerSelect.selectedOptions[0];
        if (customerSelect.value) {
            document.getElementById('customerName').value = selected.dataset.name;
            document.getElementById('customerPhone').value = selected.dataset.phone || '';
            document.getElementById('vehiclePlate').value = selected.dataset.vehiclePlate || '';
        }
        syncPriceSourceOptions();
        renderLines();
        scheduleDraftSave();
    });
    priceSourceSelect.addEventListener('change', () => {
        const next = priceSourceSelect.value;
        previousPriceSource = next;
        document.getElementById('sale-price-source-hint').textContent = 'HJ bernilai 0 memakai harga jual umum; harga per barang tetap bisa diubah.';
        document.getElementById('draftPriceSource').textContent = `Sumber harga default: ${priceSourceSelect.selectedOptions[0]?.textContent || '-'}`;
        scheduleDraftSave();
    });
    ['customerName', 'customerPhone'].forEach((id) => {
        document.getElementById(id).addEventListener('input', () => {
            const hadMasterCustomer = Boolean(customerSelect.value);
            customerSelect.value = '';
            if (hadMasterCustomer) syncPriceSourceOptions();
            scheduleDraftSave();
        });
    });
    ['vehiclePlate', 'vehicleModel', 'saleNotes'].forEach((id) => {
        document.getElementById(id).addEventListener('input', scheduleDraftSave);
    });
    if (draftId) setDraftState('saved', 'Draft tersimpan otomatis', draftNumber.replace('Nomor transaksi ', ''));
    renderLines(false);
    updatePaymentSummary();
    if (new URLSearchParams(window.location.search).get('action') === 'payment' && draftId && items.length) {
        finishButton.click();
    }
</script>
@include('partials.menu-icons')
@include('partials.tutorial-modal')
</body>
</html>
