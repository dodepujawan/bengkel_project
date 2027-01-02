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
    .sidebar-menus .nav-icon-printer{background:#0f766e;color:#ccfbf1}
    .sidebar-menus .nav-icon-coa{background:#1e3a8a;color:#dbeafe}
    .sidebar-menus .nav-icon-expense{background:#9f1239;color:#ffe4e6}
    .sidebar-menus .nav-icon-journal{background:#6b21a8;color:#f3e8ff}
    .sidebar-menus .nav-icon-profit{background:#166534;color:#dcfce7}
    .sidebar-menus .nav-icon-balance{background:#0f766e;color:#ccfbf1}
    .sidebar-menus .nav-icon-ledger{background:#334155;color:#e2e8f0}
    .sidebar-menus .nav-icon-trial{background:#0369a1;color:#e0f2fe}
    .sidebar-menus .nav-icon-opening{background:#854d0e;color:#fef3c7}
    .sidebar-menus .nav-icon-opening-cash{background:#0e7490;color:#cffafe}
    .sidebar-menus .nav-icon-opening-stock{background:#854d0e;color:#fef3c7}
    .sidebar-menus .nav-icon-correction{background:#c2410c;color:#ffedd5}
    .sidebar-mobile-trigger{display:none}
    .sidebar-mobile-close{display:none}
    .sidebar-backdrop[hidden]{display:none!important}
    .table-wrap{max-width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch;overscroll-behavior-inline:contain}
    @media screen and (max-width:780px){
        body.sidebar-open{overflow:hidden}
        .workspace,.accounting-content{margin-left:0!important}
        .workspace{padding:0 clamp(12px,4vw,18px) 28px}
        .accounting-content{padding:14px}
        .layout{grid-template-columns:minmax(0,1fr)}
        .form-grid{grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr))}
        .workspace .grid{grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr))}
        .workspace .row{flex-wrap:wrap}
        .supplier-form{display:grid;grid-template-columns:repeat(2,minmax(140px,1fr));gap:8px;align-items:start}
        .supplier-form input,.supplier-form textarea{width:100%;min-width:0}
        .supplier-form textarea,.supplier-form button{grid-column:1/-1}
        .sidebar-mobile-trigger{display:inline-flex;align-items:center;justify-content:center;flex:none;width:42px;height:42px;margin-right:10px;padding:0;border:1px solid #dfe6e0;border-radius:7px;background:#fff;color:#172522;cursor:pointer}
        .sidebar-mobile-trigger svg{width:19px;height:19px}
        .topbar>.sidebar-mobile-trigger+.crumb{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .topbar{height:auto;min-height:58px;gap:8px;padding-block:8px}
        .topbar .user{flex-wrap:wrap;justify-content:flex-end;min-width:0}
        .page-head{align-items:flex-start;flex-direction:column;gap:12px;padding-block:20px 16px}
        .page-head h1{overflow-wrap:anywhere}
        .page-head>.actions{width:100%;flex-wrap:wrap}
        .page-head>.actions>.btn{flex:1 1 150px;min-height:42px;white-space:normal;text-align:center}
        .panel{min-width:0}
        .panel-head{flex-wrap:wrap;min-width:0}
        .stats,.metrics{grid-template-columns:repeat(auto-fit,minmax(min(100%,135px),1fr))}
        .filters,.filter{align-items:stretch;gap:9px}
        .filters>.field,.filter>.field{min-width:0;flex:1 1 180px}
        .table-wrap{max-width:100%;overflow-x:auto;overscroll-behavior-inline:contain;-webkit-overflow-scrolling:touch}
        .mobile-table-medium{min-width:600px}
        .mobile-table-wide{min-width:760px}
        .mobile-table-xwide{min-width:960px}
        .workspace .btn,.accounting-content .btn{min-height:40px}
        .accounting-content .head{align-items:flex-start;flex-direction:column}
        .accounting-content .row{flex-wrap:wrap}
        .accounting-content .row>.field{flex:1 1 180px}
        #appSidebar .sidebar-mobile-close{position:absolute;top:calc(16px + env(safe-area-inset-top));right:18px;z-index:1;display:inline-flex;align-items:center;justify-content:center;width:44px;height:44px;padding:0;border:1px solid #44574d;border-radius:7px;background:#22362e;color:#fff;cursor:pointer}
        #appSidebar .sidebar-mobile-close svg{width:19px;height:19px}
        .sidebar-backdrop{position:fixed;inset:0;z-index:1199;border:0;background:rgba(13,24,20,.58);opacity:0;transition:opacity .2s}
        #appSidebar,.sidebar#appSidebar,.accounting-sidebar#appSidebar{position:fixed!important;inset:0!important;width:100vw!important;height:100vh!important;height:100dvh!important;max-height:none!important;display:flex!important;flex-direction:column!important;align-items:stretch!important;gap:0!important;overflow:hidden!important;padding:calc(18px + env(safe-area-inset-top)) 18px calc(18px + env(safe-area-inset-bottom))!important;z-index:1200!important;transform:translateX(-101%);visibility:hidden;transition:transform .24s ease,visibility .24s}
        #appSidebar.sidebar-open{transform:translateX(0);visibility:visible}
        .sidebar-open~.sidebar-backdrop{opacity:1}
        #appSidebar .brand,#appSidebar .accounting-brand{flex:none;padding:4px 4px 20px!important}
        #appSidebar .brand small,#appSidebar .accounting-brand small{display:block}
        #appSidebar nav,#appSidebar .sidebar-menus{display:grid!important;grid-template-columns:1fr!important;align-content:start;flex:1;min-height:0;gap:7px!important;overflow-x:hidden!important;overflow-y:auto!important;overscroll-behavior:contain;padding:0 2px 16px 0}
        #appSidebar .nav-group-toggle,#appSidebar .accounting-menu-toggle{min-height:44px;padding:11px 12px}
        #appSidebar .nav-link,#appSidebar .accounting-nav-link{min-height:44px;height:auto;padding:10px 12px;margin-bottom:2px}
        #appSidebar .nav-submenu,#appSidebar .accounting-menu-submenu{padding-left:9px}
        #appSidebar .side-bottom{flex:none;margin-top:8px;padding-top:13px}
        #appSidebar .nav-group-toggle[aria-expanded="true"]>span:last-child,#appSidebar .accounting-menu-toggle[aria-expanded="true"]>span:last-child{transform:rotate(180deg)}
        #appSidebar .nav-group-toggle>span:last-child,#appSidebar .accounting-menu-toggle>span:last-child{transition:transform .15s}
        .accounting-content>.sidebar-mobile-trigger{margin:0 0 12px}
    }
    @media screen and (max-width:560px){
        .form-grid,.workspace .grid,.accounting-content .grid{grid-template-columns:minmax(0,1fr)}
        .form-grid .form-field.full{grid-column:auto}
        .accounting-content .row>.field{flex-basis:100%}
        .panel-body{padding:14px}
    }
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
            report: '<g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V5M4 20h17"/><path d="M8 17v-5m5 5V8m5 9v-8"/></g>',
            accounting: '<g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h4"/></g>',
            coa: '<g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="5" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="8.5" y="16" width="7" height="5" rx="1"/><path d="M6.5 8v4h11V8m-5.5 4v4"/></g>',
            expense: '<g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h14v18l-3.5-2-3.5 2-3.5-2L5 21V3Z"/><path d="M8 8h8M8 12h8M8 16h3"/></g>',
            journal: '<g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h9l4 4v14H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path d="M14 3v5h5M8 12h8m-8 4h5"/></g>',
            profit: '<g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5M4 19h17"/><path d="m7 15 4-4 3 2 5-6m-4 0h4v4"/></g>',
            balance: '<g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v17m-6 1h12M5 7h14M7 7l-4 7h8L7 7Zm10 0-4 7h8l-4-7Z"/></g>',
            ledger: '<g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h12a3 3 0 0 1 3 3v13H7a3 3 0 0 1-3-3V4Z"/><path d="M7 4v16m4-12h5m-5 4h5"/></g>',
            trial: '<g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4h14v17H5zM9 8h6m-6 4h6m-6 4h6"/><path d="m7 8 1 1 2-2m-3 6 1 1 2-2"/></g>',
            opening: '<g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h16v12H4zM3 8l2-4h14l2 4"/><path d="M12 15V9m-3 3 3-3 3 3"/></g>',
            'opening-cash': '<g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10h18M5 10v9m4-9v9m6-9v9m4-9v9M3 20h18M12 3 3 8h18l-9-5Z"/><path d="M12 12v4m-2-2h4"/></g>',
            'opening-stock': '<g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5M12 13v8"/></g>',
            correction: '<g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.5 9a7 7 0 0 1 11.8-2L20 12M4 12l2.7 5a7 7 0 0 0 11.8-2"/></g>',
            history: '<path d="M12 3a9 9 0 1 1-8.5 12h3A6 6 0 1 0 7 9L10 12H2V4l2.8 2.8A8.9 8.9 0 0 1 12 3Zm-1 4h2v5l3 2-1 1.7-4-2.7V7Z"/>',
            opname: '<path d="M9 3h6a1 1 0 0 1 1 1v1h2a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h2V4a1 1 0 0 1 1-1Zm-1 8 2.2 2.2L14 9.5l1.2 1.2-4.2 4.3L6.8 12 8 11Z"/>',
            return: '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/>',
            logout: '<path d="M4 3h9a2 2 0 0 1 2 2v4h-2V5H4v14h9v-4h2v4a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm12 5 5 4-5 4v-3H9v-2h7V8Z"/>',
            printer: '<g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v7H6zM18 12h.01"/></g>',
        };
        const iconFor = (link) => {
            const href = link.getAttribute('href') || '';
            const label = link.textContent.trim().toLocaleLowerCase();
            if (label.includes('keluar')) return 'logout';
            if (label.includes('printer') || href.includes('/printer')) return 'printer';
            if (label.includes('master coa')) return 'coa';
            if (label.includes('biaya operasional')) return 'expense';
            if (label.includes('jurnal penyesuaian')) return 'journal';
            if (label.includes('koreksi saldo awal')) return 'correction';
            if (label.includes('saldo awal kas')) return 'opening-cash';
            if (label.includes('saldo awal barang')) return 'opening-stock';
            if (label.includes('saldo awal')) return 'opening';
            if (label.includes('neraca saldo')) return 'trial';
            if (label.includes('neraca')) return 'balance';
            if (label.includes('buku besar')) return 'ledger';
            if (label.includes('laba rugi')) return 'profit';
            if (label.includes('laporan keuangan')) return 'report';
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
<script>
    (() => {
        const initialize = () => {
            const sidebar = document.getElementById('appSidebar');
            if (!sidebar) return;

            const trigger = document.querySelector('[data-sidebar-toggle]') || (() => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'sidebar-mobile-trigger';
                button.setAttribute('data-sidebar-toggle', '');
                button.setAttribute('aria-label', 'Buka navigasi');
                button.setAttribute('aria-controls', sidebar.id);
                button.setAttribute('aria-expanded', 'false');
                button.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>';
                const host = document.querySelector('.topbar-left, .topbar, .accounting-content, main');
                if (host) host.prepend(button);
                return button;
            })();
            trigger.classList.add('sidebar-mobile-trigger');
            trigger.setAttribute('data-sidebar-toggle', '');
            trigger.setAttribute('aria-controls', sidebar.id);

            const closeButton = document.createElement('button');
            closeButton.type = 'button';
            closeButton.className = 'sidebar-mobile-close';
            closeButton.setAttribute('data-sidebar-close', '');
            closeButton.setAttribute('aria-label', 'Tutup navigasi');
            closeButton.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>';
            sidebar.append(closeButton);

            const backdrop = document.createElement('button');
            backdrop.type = 'button';
            backdrop.className = 'sidebar-backdrop';
            backdrop.setAttribute('aria-label', 'Tutup navigasi');
            backdrop.hidden = true;
            sidebar.after(backdrop);

            const setOpen = (open) => {
                sidebar.classList.toggle('sidebar-open', open);
                document.body.classList.toggle('sidebar-open', open);
                backdrop.hidden = !open;
                trigger.setAttribute('aria-expanded', String(open));
                trigger.setAttribute('aria-label', open ? 'Tutup navigasi' : 'Buka navigasi');
                if (open) focusableItems()[0]?.focus();
                else trigger.focus({ preventScroll: true });
            };

            const focusableItems = () => [...sidebar.querySelectorAll('a[href], button:not(:disabled), input:not(:disabled), select:not(:disabled), textarea:not(:disabled), [tabindex]:not([tabindex="-1"])')]
                .filter((item) => item.getClientRects().length > 0);

            document.addEventListener('click', (event) => {
                const toggle = event.target.closest('.nav-group-toggle, .accounting-menu-toggle');
                if (toggle && sidebar.contains(toggle)) {
                    const menu = document.getElementById(toggle.getAttribute('aria-controls'));
                    if (!menu) return;
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    const expanded = toggle.getAttribute('aria-expanded') !== 'true';
                    const nav = toggle.closest('nav');
                    const siblingToggles = toggle.classList.contains('nav-sub-toggle')
                        ? [...toggle.parentElement.querySelectorAll(':scope > .nav-sub-toggle')]
                        : [...nav.querySelectorAll(':scope > section > .nav-group-toggle, :scope > section > .accounting-menu-toggle')];
                    siblingToggles.forEach((sibling) => {
                        const siblingMenu = document.getElementById(sibling.getAttribute('aria-controls'));
                        const isExpanded = sibling === toggle && expanded;
                        sibling.setAttribute('aria-expanded', String(isExpanded));
                        if (siblingMenu) siblingMenu.hidden = !isExpanded;
                    });
                    return;
                }

                if (event.target.closest('[data-sidebar-toggle]')) {
                    event.preventDefault();
                    setOpen(!sidebar.classList.contains('sidebar-open'));
                    return;
                }

                if (event.target.closest('[data-sidebar-close]')) {
                    setOpen(false);
                    return;
                }

                if (event.target === backdrop) {
                    setOpen(false);
                    return;
                }

                if (sidebar.classList.contains('sidebar-open') && event.target.closest('#appSidebar a[href], #appSidebar button[type="submit"]')) {
                    setOpen(false);
                }
            }, true);

            document.addEventListener('keydown', (event) => {
                if (!sidebar.classList.contains('sidebar-open')) return;
                if (event.key === 'Escape') {
                    setOpen(false);
                    return;
                }
                if (event.key !== 'Tab') return;
                const items = focusableItems();
                if (!items.length) return;
                const first = items[0];
                const last = items[items.length - 1];
                if (event.shiftKey && (document.activeElement === first || !sidebar.contains(document.activeElement))) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && (document.activeElement === last || !sidebar.contains(document.activeElement))) {
                    event.preventDefault();
                    first.focus();
                }
            });

            window.matchMedia('(min-width: 781px)').addEventListener('change', (event) => {
                if (event.matches && sidebar.classList.contains('sidebar-open')) setOpen(false);
            });
        };

        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialize, { once: true });
        else initialize();
    })();
</script>
