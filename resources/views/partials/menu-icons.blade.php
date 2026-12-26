<style>
    .sidebar-menus .nav-link{gap:9px}
    .sidebar-menus .nav-icon{width:27px;height:27px;display:grid;place-items:center;flex:none;border-radius:7px;color:#f8fafc;transition:filter .15s}
    .sidebar-menus .nav-icon svg{width:15px;height:15px;fill:currentColor}
    .sidebar-menus .nav-link.active .nav-icon,.sidebar-menus .nav-link:hover .nav-icon{filter:brightness(1.2)}
    .sidebar-menus .nav-icon-inventory{background:#14532d;color:#dcfce7}
    .sidebar-menus .nav-icon-category{background:#4c1d95;color:#ede9fe}
    .sidebar-menus .nav-icon-supplier{background:#7c2d12;color:#ffedd5}
    .sidebar-menus .nav-icon-customer{background:#1e3a8a;color:#dbeafe}
    .sidebar-menus .nav-icon-purchase{background:#854d0e;color:#fef9c3}
    .sidebar-menus .nav-icon-debt{background:#881337;color:#ffe4e6}
    .sidebar-menus .nav-icon-receivable{background:#075985;color:#e0f2fe}
    .sidebar-menus .nav-icon-sales{background:#134e4a;color:#ccfbf1}
    .sidebar-menus .nav-icon-report{background:#312e81;color:#e0e7ff}
    .sidebar-menus .nav-icon-accounting{background:#334155;color:#e2e8f0}
    .sidebar-menus .nav-icon-history{background:#581c87;color:#f3e8ff}
    .sidebar-menus .nav-icon-opname{background:#0e7490;color:#cffafe}
    .sidebar-menus .nav-icon-return{background:#9a3412;color:#ffedd5}
    .sidebar-menus .nav-icon-logout{background:#3f3f46;color:#f4f4f5}
</style>
<script>
    (() => {
        const categoryUrl = @json(route('categories.index'));
        document.querySelectorAll('a[href$="#kategori"]').forEach((link) => {
            link.href = categoryUrl;
        });
        // Keep legacy category buttons from opening the inventory modal.
        document.addEventListener('click', (event) => {
            const button = event.target.closest('[data-open="categoryDialog"]');
            if (!button) return;
            event.preventDefault();
            event.stopImmediatePropagation();
            window.location.assign(categoryUrl);
        }, true);
        if (window.location.hash === '#kategori') {
            window.location.replace(categoryUrl);
        }

        const icons = {
            inventory: '<path d="M3 7 12 2l9 5v10l-9 5-9-5V7Zm9-2.7L6.2 7 12 10.1 17.8 7 12 4.3ZM5 9v6.8l6 3.3v-6.8L5 9Zm8 10.1 6-3.3V9l-6 3.3v6.8Z"/>',
            category: '<rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="8" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/><rect x="13" y="13" width="8" height="8" rx="1.5"/>',
            supplier: '<path d="M3 5h11v11H3V5Zm11 4h4l3 3v4h-7V9Zm-7 6.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5Zm11 0a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5Z"/>',
            customer: '<path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm0 2c-5.2 0-8 2.7-8 6v1h16v-1c0-3.3-2.8-6-8-6Z"/>',
            purchase: '<path d="M5 3h14l1 18H4L5 3Zm4 4v2a3 3 0 0 0 6 0V7h-2v2a1 1 0 0 1-2 0V7H9Z"/>',
            debt: '<path d="M4 4h16a2 2 0 0 1 2 2v2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Zm-2 6h20v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-8Zm13 3a1.5 1.5 0 1 0 0 3h4v-3h-4Z"/>',
            receivable: '<path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm1 15v1h-2v-1.2a5.4 5.4 0 0 1-3-1.5l1.4-1.4a3.7 3.7 0 0 0 2.7 1.1c1.2 0 1.9-.5 1.9-1.3 0-.7-.5-1.1-2.2-1.5-2.2-.5-3.4-1.3-3.4-3 0-1.5 1.1-2.6 2.7-2.9V6h2v1.2a4.7 4.7 0 0 1 2.5 1.2l-1.3 1.5a3.4 3.4 0 0 0-2.3-.9c-1 0-1.7.5-1.7 1.2 0 .7.5 1 2.2 1.4 2.3.5 3.4 1.4 3.4 3.1 0 1.6-1.1 2.8-2.9 3.1Z"/>',
            sales: '<path d="M5 2h14v20l-3.5-2-3.5 2-3.5-2L5 22V2Zm3 5v2h8V7H8Zm0 4v2h8v-2H8Zm0 4v2h5v-2H8Z"/>',
            report: '<path d="M3 3h18v18H3V3Zm3 11v4h3v-4H6Zm5-5v9h3V9h-3Zm5-3v12h3V6h-3Z"/>',
            accounting: '<path d="M3 3h18v18H3V3Zm3 12h3v3H6v-3Zm0-5h3v3H6v-3Zm5 3h3v5h-3v-5Zm0-7h3v5h-3V6Zm5 9h3v3h-3v-3Zm0-5h3v3h-3v-3Z"/>',
            history: '<path d="M12 3a9 9 0 1 1-8.5 12h3A6 6 0 1 0 7 9L10 12H2V4l2.8 2.8A8.9 8.9 0 0 1 12 3Zm-1 4h2v5l3 2-1 1.7-4-2.7V7Z"/>',
            opname: '<path d="M9 3h6a1 1 0 0 1 1 1v1h2a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h2V4a1 1 0 0 1 1-1Zm-1 8 2.2 2.2L14 9.5l1.2 1.2-4.2 4.3L6.8 12 8 11Z"/>',
            return: '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/>',
            logout: '<path d="M4 3h9a2 2 0 0 1 2 2v4h-2V5H4v14h9v-4h2v4a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm12 5 5 4-5 4v-3H9v-2h7V8Z"/>',
        };
        const iconFor = (link) => {
            const href = link.getAttribute('href') || '';
            const label = link.textContent.trim().toLocaleLowerCase();
            if (label.includes('keluar')) return 'logout';
            if (href.includes('/accounting')) return 'accounting';
            if (href.includes('#kategori') || href.includes('/categories')) return 'category';
            if (href.includes('#pemasok')) return 'supplier';
            if (href.includes('#laporan-hutang')) return 'report';
            if (href.includes('#riwayat')) return 'history';
            if (href.includes('#riwayat-transaksi')) return 'report';
            if (href.includes('/customers')) return 'customer';
            if (href.includes('/suppliers')) return 'supplier';
            if (href.includes('/returns/')) return 'return';
            if (href.includes('/purchases')) return 'purchase';
            if (href.includes('/debts')) return 'debt';
            if (href.includes('/receivables')) return 'receivable';
            if (href.includes('/pricing')) return 'report';
            if (href.includes('/sales')) return 'sales';
            if (href.includes('/stock-opname')) return 'opname';
            return 'inventory';
        };

        document.querySelectorAll('.sidebar-menus .nav-link').forEach((link) => {
            link.querySelector(':scope > svg')?.remove();
            const iconName = iconFor(link);
            const icon = document.createElement('span');
            icon.className = 'nav-icon';
            icon.classList.add('nav-icon-' + iconName);
            icon.setAttribute('aria-hidden', 'true');
            const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.setAttribute('viewBox', '0 0 24 24');
            svg.innerHTML = icons[iconName];
            icon.append(svg);
            link.prepend(icon);
        });
    })();
</script>
