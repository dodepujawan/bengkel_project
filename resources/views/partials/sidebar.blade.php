<style>
    .nav-submenu .nav-sub-toggle{width:100%;display:flex;justify-content:space-between;align-items:center;padding:8px 11px;border:0;border-radius:6px;background:transparent;color:#b8c5bd;text-align:left;font-size:14px;font-weight:600;letter-spacing:0;text-transform:none;margin-bottom:2px;cursor:pointer}
    .nav-submenu .nav-sub-toggle:hover,.nav-submenu .nav-sub-toggle[aria-expanded=true]{background:#2c4239;color:#fff}
    .nav-subsubmenu{padding-left:14px;margin-bottom:2px}
</style>
<aside class="sidebar" id="appSidebar">
    <a class="brand" style="padding-left:3.5px;padding-right:3.5px" href="{{ route('inventory.index') }}" aria-label="FinLedger Workshop - halaman utama">@include('partials.workshop-logo', ['width' => '100%'])</a>
    @php
        $openingStockNavigation = request()->routeIs('accounting.opening-stock', 'accounting.opening-corrections.*');
        $transactionNavigation = request()->routeIs('purchases.*', 'debts.*', 'receivables.*', 'sales.*', 'returns.sales.*', 'returns.purchases.*', 'inventory.opname') || $openingStockNavigation;
        $accountingNavigation = request()->routeIs('accounting.*') && ! $openingStockNavigation;
    @endphp
    <nav class="sidebar-menus" aria-label="Navigasi utama">
        <section>
            <button class="nav-group-toggle" type="button" aria-expanded="{{ request()->routeIs('inventory.index', 'inventory.units', 'categories.*', 'suppliers.*', 'customers.*', 'services.*') ? 'true' : 'false' }}" aria-controls="menu-master"><span>Master</span><span>⌄</span></button>
            <div class="nav-submenu" id="menu-master" @unless (request()->routeIs('inventory.index', 'inventory.units', 'categories.*', 'suppliers.*', 'customers.*', 'services.*')) hidden @endunless>
                <a class="nav-link {{ request()->routeIs('inventory.index') ? 'active' : '' }}" href="{{ route('inventory.index') }}">Persediaan</a>
                <a class="nav-link {{ request()->routeIs('inventory.units') ? 'active' : '' }}" href="{{ route('inventory.units') }}">Satuan</a>
                <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Kategori</a>
                <a class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">Pemasok</a>
                <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">Customer</a>
                <a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">Jasa</a>
            </div>
        </section>
        <section>
            <button class="nav-group-toggle" type="button" aria-expanded="{{ $transactionNavigation ? 'true' : 'false' }}" aria-controls="menu-transaksi"><span>Transaksi</span><span>⌄</span></button>
            <div class="nav-submenu" id="menu-transaksi" @unless ($transactionNavigation) hidden @endunless>
                <button class="nav-group-toggle nav-sub-toggle" type="button" aria-expanded="{{ request()->routeIs('purchases.*', 'returns.purchases.*') ? 'true' : 'false' }}" aria-controls="menu-pembelian-sub"><span>Pembelian</span><span>⌄</span></button>
                <div class="nav-submenu nav-subsubmenu" id="menu-pembelian-sub" @unless (request()->routeIs('purchases.*', 'returns.purchases.*')) hidden @endunless>
                    <a class="nav-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}" href="{{ route('purchases.index') }}">Data Pembelian</a>
                    <a class="nav-link {{ request()->routeIs('returns.purchases.*') ? 'active' : '' }}" href="{{ route('returns.purchases.index') }}">Retur beli</a>
                </div>
                <button class="nav-group-toggle nav-sub-toggle" type="button" aria-expanded="{{ request()->routeIs('debts.*') ? 'true' : 'false' }}" aria-controls="menu-hutang-sub"><span>Hutang</span><span>⌄</span></button>
                <div class="nav-submenu nav-subsubmenu" id="menu-hutang-sub" @unless (request()->routeIs('debts.*')) hidden @endunless>
                    <a class="nav-link {{ request()->routeIs('debts.index', 'debts.suppliers.*') ? 'active' : '' }}" href="{{ route('debts.index') }}">Data Hutang</a>
                    <a class="nav-link {{ request()->routeIs('debts.receipts.*', 'debts.create', 'debts.edit') ? 'active' : '' }}" href="{{ route('debts.receipts.index') }}">Pembayaran Hutang</a>
                </div>
                <button class="nav-group-toggle nav-sub-toggle" type="button" aria-expanded="{{ request()->routeIs('receivables.*') ? 'true' : 'false' }}" aria-controls="menu-piutang-sub"><span>Piutang</span><span>⌄</span></button>
                <div class="nav-submenu nav-subsubmenu" id="menu-piutang-sub" @unless (request()->routeIs('receivables.*')) hidden @endunless>
                    <a class="nav-link {{ request()->routeIs('receivables.index', 'receivables.customers.*') ? 'active' : '' }}" href="{{ route('receivables.index') }}">Data Piutang</a>
                    <a class="nav-link {{ request()->routeIs('receivables.receipts.*', 'receivables.create', 'receivables.edit') ? 'active' : '' }}" href="{{ route('receivables.receipts.index') }}">Pembayaran Piutang</a>
                </div>
                <button class="nav-group-toggle nav-sub-toggle" type="button" aria-expanded="{{ request()->routeIs('sales.*', 'returns.sales.*') ? 'true' : 'false' }}" aria-controls="menu-penjualan-sub"><span>Penjualan</span><span>⌄</span></button>
                <div class="nav-submenu nav-subsubmenu" id="menu-penjualan-sub" @unless (request()->routeIs('sales.*', 'returns.sales.*')) hidden @endunless>
                    <a class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}" href="{{ route('sales.index') }}">Data Penjualan</a>
                    <a class="nav-link {{ request()->routeIs('returns.sales.*') ? 'active' : '' }}" href="{{ route('returns.sales.index') }}">Retur jual</a>
                </div>
                <a class="nav-link {{ request()->routeIs('inventory.opname') ? 'active' : '' }}" href="{{ route('inventory.opname') }}">Stok opname</a>
                <a class="nav-link {{ request()->routeIs('accounting.opening-stock') ? 'active' : '' }}" href="{{ route('accounting.opening-stock') }}">Saldo awal barang</a>
                <a class="nav-link {{ request()->routeIs('accounting.opening-corrections.*') ? 'active' : '' }}" href="{{ route('accounting.opening-corrections.index') }}">Koreksi saldo awal barang</a>
            </div>
        </section>
        <section>
            <button class="nav-group-toggle" type="button" aria-expanded="{{ $accountingNavigation ? 'true' : 'false' }}" aria-controls="menu-akuntansi"><span>Akuntansi</span><span>⌄</span></button>
            <div class="nav-submenu" id="menu-akuntansi" @unless ($accountingNavigation) hidden @endunless>
                <a class="nav-link {{ request()->routeIs('accounting.index') ? 'active' : '' }}" href="{{ route('accounting.index') }}">Master COA</a>
                <a class="nav-link {{ request()->routeIs('accounting.adjustments') ? 'active' : '' }}" href="{{ route('accounting.adjustments') }}">Jurnal penyesuaian</a>
                <a class="nav-link {{ request()->routeIs('accounting.reports', 'accounting.profit-loss', 'accounting.balance-sheet', 'accounting.ledger', 'accounting.trial-balance') ? 'active' : '' }}" href="{{ route('accounting.reports') }}">Laporan keuangan</a>
                <a class="nav-link {{ request()->routeIs('accounting.profit-loss') ? 'active' : '' }}" href="{{ route('accounting.profit-loss') }}">Laba rugi</a>
                <a class="nav-link {{ request()->routeIs('accounting.balance-sheet') ? 'active' : '' }}" href="{{ route('accounting.balance-sheet') }}">Neraca</a>
                <a class="nav-link {{ request()->routeIs('accounting.ledger') ? 'active' : '' }}" href="{{ route('accounting.ledger') }}">Buku besar</a>
                <a class="nav-link {{ request()->routeIs('accounting.trial-balance') ? 'active' : '' }}" href="{{ route('accounting.trial-balance') }}">Neraca saldo</a>
                <a class="nav-link {{ request()->routeIs('accounting.setup') ? 'active' : '' }}" href="{{ route('accounting.setup') }}">Saldo awal kas</a>
            </div>
        </section>
        <section>
            <button class="nav-group-toggle" type="button" aria-expanded="false" aria-controls="menu-laporan"><span>Laporan</span><span>⌄</span></button>
            <div class="nav-submenu" id="menu-laporan" hidden>
                <a class="nav-link" href="{{ route('debts.index') }}#laporan-hutang">Laporan hutang</a>
                <a class="nav-link" href="{{ route('sales.index') }}#riwayat-transaksi">Riwayat penjualan</a>
                <a class="nav-link" href="{{ route('sales.index') }}#riwayat-transaksi">Penjualan kredit</a>
            </div>
        </section>
        <section>
            <button class="nav-group-toggle" type="button" aria-expanded="{{ request()->routeIs('printer.setup') ? 'true' : 'false' }}" aria-controls="menu-utility"><span>Utility</span><span>⌄</span></button>
            <div class="nav-submenu" id="menu-utility" @unless (request()->routeIs('printer.setup')) hidden @endunless>
                <a class="nav-link {{ request()->routeIs('printer.setup') ? 'active' : '' }}" href="{{ route('printer.setup') }}">Printer</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-link" type="submit">Keluar</button></form>
            </div>
        </section>
    </nav>
    <div class="side-bottom"><strong>{{ auth()->user()->name }}</strong>FinLedger Workshop</div>
</aside>
