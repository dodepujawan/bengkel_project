<style>
    .accounting-sidebar{width:238px;padding:26px 18px}
    .accounting-sidebar .accounting-brand{padding:3px 9px 35px}
    .accounting-content{margin-left:238px}
    .accounting-sidebar .accounting-nav-link{display:flex;align-items:center;gap:9px}
    .accounting-sidebar .accounting-menu-group{display:grid;gap:2px}
    .accounting-sidebar .accounting-menu-toggle{width:100%;display:flex;align-items:center;justify-content:space-between;padding:10px 11px;border:0;border-radius:6px;background:transparent;color:#9eaca5;text-align:left;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.04em;cursor:pointer}
    .accounting-sidebar .accounting-menu-toggle:hover,.accounting-sidebar .accounting-menu-toggle[aria-expanded="true"]{background:#22362e;color:#eef3ed}
    .accounting-sidebar .accounting-menu-chevron{font-size:16px;transition:transform .15s}
    .accounting-sidebar .accounting-menu-toggle[aria-expanded="true"] .accounting-menu-chevron{transform:rotate(180deg)}
    .accounting-sidebar .accounting-menu-submenu{padding-left:7px}
    .accounting-sidebar .accounting-menu-submenu[hidden]{display:none}
    .accounting-sidebar .accounting-logout{width:100%;border:0;background:transparent;text-align:left;font:inherit;cursor:pointer}
    @media(max-width:780px){
        .accounting-sidebar{align-items:stretch;flex-direction:column}
        .accounting-sidebar nav{display:grid;grid-template-columns:1fr;gap:4px}
    }
</style>
<aside class="accounting-sidebar" id="appSidebar">
    <a class="accounting-brand" href="{{ route('inventory.index') }}" aria-label="FinLedger Workshop - halaman utama">@include('partials.workshop-logo', ['width' => '100%'])</a>
    @php
        $openingStockNavigation = request()->routeIs('accounting.opening-stock', 'accounting.opening-corrections.*');
        $accountingNavigation = request()->routeIs('accounting.*') && ! $openingStockNavigation;
    @endphp
    <nav class="sidebar-menus" aria-label="Navigasi utama">
        <section class="accounting-menu-group">
            <button class="accounting-menu-toggle" type="button" aria-expanded="false" aria-controls="accounting-menu-master"><span>Master</span><span class="accounting-menu-chevron" aria-hidden="true">⌄</span></button>
            <div class="accounting-menu-submenu" id="accounting-menu-master" hidden>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('inventory.index') ? 'active' : '' }}" href="{{ route('inventory.index') }}">Persediaan</a>
                <a class="nav-link accounting-nav-link" href="{{ route('categories.index') }}">Kategori</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">Pemasok</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">Customer</a>
            </div>
        </section>
        <section class="accounting-menu-group">
            <button class="accounting-menu-toggle" type="button" aria-expanded="{{ $openingStockNavigation ? 'true' : 'false' }}" aria-controls="accounting-menu-transaksi"><span>Transaksi</span><span class="accounting-menu-chevron" aria-hidden="true">⌄</span></button>
            <div class="accounting-menu-submenu" id="accounting-menu-transaksi" @unless ($openingStockNavigation) hidden @endunless>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}" href="{{ route('purchases.index') }}">Pembelian</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('returns.purchases.*') ? 'active' : '' }}" href="{{ route('returns.purchases.index') }}">Retur beli</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('debts.*') ? 'active' : '' }}" href="{{ route('debts.index') }}">Hutang</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('receivables.*') ? 'active' : '' }}" href="{{ route('receivables.index') }}">Piutang</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}" href="{{ route('sales.index') }}">Penjualan</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('returns.sales.*') ? 'active' : '' }}" href="{{ route('returns.sales.index') }}">Retur jual</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('inventory.opname') ? 'active' : '' }}" href="{{ route('inventory.opname') }}">Stok opname</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('accounting.opening-stock') ? 'active' : '' }}" href="{{ route('accounting.opening-stock') }}">Saldo awal barang</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('accounting.opening-corrections.*') ? 'active' : '' }}" href="{{ route('accounting.opening-corrections.index') }}">Koreksi saldo awal barang</a>
            </div>
        </section>
        <section class="accounting-menu-group">
            <button class="accounting-menu-toggle" type="button" aria-expanded="{{ $accountingNavigation ? 'true' : 'false' }}" aria-controls="accounting-menu-akuntansi"><span>Akuntansi</span><span class="accounting-menu-chevron" aria-hidden="true">⌄</span></button>
            <div class="accounting-menu-submenu" id="accounting-menu-akuntansi" @unless ($accountingNavigation) hidden @endunless>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('accounting.index') ? 'active' : '' }}" href="{{ route('accounting.index') }}">Master COA</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('accounting.expenses') ? 'active' : '' }}" href="{{ route('accounting.expenses') }}">Biaya operasional</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('accounting.adjustments') ? 'active' : '' }}" href="{{ route('accounting.adjustments') }}">Jurnal penyesuaian</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('accounting.reports', 'accounting.profit-loss', 'accounting.balance-sheet', 'accounting.ledger', 'accounting.trial-balance') ? 'active' : '' }}" href="{{ route('accounting.reports') }}">Laporan keuangan</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('accounting.profit-loss') ? 'active' : '' }}" href="{{ route('accounting.profit-loss') }}">Laba rugi</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('accounting.balance-sheet') ? 'active' : '' }}" href="{{ route('accounting.balance-sheet') }}">Neraca</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('accounting.ledger') ? 'active' : '' }}" href="{{ route('accounting.ledger') }}">Buku besar</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('accounting.trial-balance') ? 'active' : '' }}" href="{{ route('accounting.trial-balance') }}">Neraca saldo</a>
                <a class="nav-link accounting-nav-link {{ request()->routeIs('accounting.setup') ? 'active' : '' }}" href="{{ route('accounting.setup') }}">Saldo awal kas</a>
            </div>
        </section>
        <section class="accounting-menu-group">
            <button class="accounting-menu-toggle" type="button" aria-expanded="false" aria-controls="accounting-menu-laporan"><span>Laporan</span><span class="accounting-menu-chevron" aria-hidden="true">⌄</span></button>
            <div class="accounting-menu-submenu" id="accounting-menu-laporan" hidden>
                <a class="nav-link accounting-nav-link" href="{{ route('debts.index') }}#laporan-hutang">Laporan hutang</a>
                <a class="nav-link accounting-nav-link" href="{{ route('sales.index') }}#riwayat-transaksi">Riwayat penjualan</a>
                <a class="nav-link accounting-nav-link" href="{{ route('sales.index') }}#riwayat-transaksi">Penjualan kredit</a>
            </div>
        </section>
        <section class="accounting-menu-group">
            <button class="accounting-menu-toggle" type="button" aria-expanded="false" aria-controls="accounting-menu-utility"><span>Utility</span><span class="accounting-menu-chevron" aria-hidden="true">⌄</span></button>
            <div class="accounting-menu-submenu" id="accounting-menu-utility" hidden>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-link accounting-nav-link accounting-logout" type="submit">Keluar</button></form>
            </div>
        </section>
    </nav>
</aside>
<script>
    (() => {
        const sidebar = document.querySelector('.accounting-sidebar');
        const nav = sidebar?.querySelector('nav');
        if (!sidebar || !nav) return;

        const menuToggles = [...nav.querySelectorAll('.accounting-menu-toggle')];
        menuToggles.forEach((toggle) => {
            toggle.addEventListener('click', () => {
                const shouldExpand = toggle.getAttribute('aria-expanded') !== 'true';
                menuToggles.forEach((menuToggle) => {
                    const expanded = menuToggle === toggle && shouldExpand;
                    menuToggle.setAttribute('aria-expanded', String(expanded));
                    const submenu = document.getElementById(menuToggle.getAttribute('aria-controls'));
                    if (submenu) submenu.hidden = !expanded;
                });
            });
        });
    })();
</script>
<style>
    @media(max-width:720px){
        .accounting-sidebar{position:static;width:auto;height:auto;padding:12px 14px;display:flex;align-items:center;gap:20px}
        .accounting-content{margin:0}
    }
</style>
@include('partials.menu-icons')
