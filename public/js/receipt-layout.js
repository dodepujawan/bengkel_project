(function (root) {
    'use strict';

    const PAGE_LINES = 33;
    const COLUMNS = 96;
    const MAX_ITEMS_PER_PAGE = 10;
    const NAME_WIDTH = 52;
    const QTY_WIDTH = 7;
    const PRICE_WIDTH = 17;
    const TOTAL_WIDTH = COLUMNS - NAME_WIDTH - QTY_WIDTH - PRICE_WIDTH;

    function ascii(value) {
        return String(value ?? '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[—–−]/g, '-')
            .replace(/[“”]/g, '"')
            .replace(/[‘’]/g, "'")
            .replace(/[^\x20-\x7E]/g, '?');
    }

    function fit(value, width, alignRight) {
        const text = ascii(value).slice(0, width);
        return alignRight ? text.padStart(width, ' ') : text.padEnd(width, ' ');
    }

    function center(value) {
        const text = ascii(value).slice(0, COLUMNS);
        const left = Math.floor((COLUMNS - text.length) / 2);
        return text.padStart(left + text.length, ' ').padEnd(COLUMNS, ' ');
    }

    function money(value) {
        const amount = Math.round(Number(value) || 0);
        return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(amount);
    }

    function wrap(value, width) {
        const words = ascii(value).trim().split(/\s+/).filter(Boolean);
        const lines = [];
        let line = '';
        words.forEach((word) => {
            while (word.length > width) {
                if (line) { lines.push(line); line = ''; }
                lines.push(word.slice(0, width));
                word = word.slice(width);
            }
            if (!word) return;
            if (line && (line.length + word.length + 1) > width) {
                lines.push(line);
                line = word;
            } else {
                line += (line ? ' ' : '') + word;
            }
        });
        if (line || lines.length === 0) lines.push(line);
        return lines;
    }

    function itemRows(item) {
        const names = wrap(item.name || 'Item', NAME_WIDTH);
        const first = names.shift() || '';
        const qty = String(item.quantity ?? 0);
        const price = money(item.unit_price);
        const subtotal = money(item.subtotal);
        const rows = [fit(first, NAME_WIDTH) + fit(qty, QTY_WIDTH, true) + fit(price, PRICE_WIDTH, true) + fit(subtotal, TOTAL_WIDTH, true)];
        names.forEach((name) => rows.push(fit('  ' + name, COLUMNS)));
        return rows;
    }

    function header(data, page) {
        const rows = [];
        if (page === 1) {
            rows.push(center('NOTA PENJUALAN'));
            rows.push(center(data.workshop || 'FINLEDGER WORKSHOP'));
            rows.push(fit('No: ' + (data.number || '-'), COLUMNS));
            rows.push(fit('Tanggal: ' + (data.date || '-'), COLUMNS));
            rows.push(fit('Pelanggan: ' + (data.customer || 'Pelanggan umum'), COLUMNS));
            rows.push(fit('Kendaraan: ' + [data.vehicle_model, data.vehicle_plate].filter(Boolean).join(' / '), COLUMNS));
            rows.push(fit('Kasir: ' + (data.cashier || '-') + '   Pembayaran: ' + (data.payment_label || '-'), COLUMNS));
        } else {
            rows.push(center('NOTA PENJUALAN - SAMBUNGAN HALAMAN ' + page));
            rows.push(fit('No: ' + (data.number || '-') + '   Pelanggan: ' + (data.customer || 'Pelanggan umum'), COLUMNS));
        }
        rows.push('-'.repeat(COLUMNS));
        rows.push(fit('ITEM', NAME_WIDTH) + fit('QTY', QTY_WIDTH, true) + fit('HARGA', PRICE_WIDTH, true) + fit('JUMLAH', TOTAL_WIDTH, true));
        rows.push('-'.repeat(COLUMNS));
        return rows;
    }

    function footer(data) {
        const rows = ['-'.repeat(COLUMNS)];
        rows.push(fit('Subtotal', NAME_WIDTH + QTY_WIDTH + PRICE_WIDTH) + fit(money(data.subtotal), TOTAL_WIDTH, true));
        rows.push(fit('Diskon', NAME_WIDTH + QTY_WIDTH + PRICE_WIDTH) + fit(money(data.discount), TOTAL_WIDTH, true));
        rows.push(fit('TOTAL', NAME_WIDTH + QTY_WIDTH + PRICE_WIDTH) + fit(money(data.total), TOTAL_WIDTH, true));
        rows.push(fit('Dibayar', NAME_WIDTH + QTY_WIDTH + PRICE_WIDTH) + fit(money(data.paid), TOTAL_WIDTH, true));
        if (Number(data.remaining) > 0) {
            rows.push(fit('Sisa piutang', NAME_WIDTH + QTY_WIDTH + PRICE_WIDTH) + fit(money(data.remaining), TOTAL_WIDTH, true));
        } else if (Number(data.change) > 0) {
            rows.push(fit('Kembalian', NAME_WIDTH + QTY_WIDTH + PRICE_WIDTH) + fit(money(data.change), TOTAL_WIDTH, true));
        }
        rows.push('');
        rows.push(fit('Pelanggan,', 48) + fit('Kasir,', 48));
        rows.push('');
        rows.push('');
        rows.push(fit('(________________________)', 48) + fit('(________________________)', 48));
        rows.push(center('Terima kasih telah mempercayakan kendaraan Anda kepada kami.'));
        return rows;
    }

    function buildPages(data) {
        const items = (data.items || []).map(itemRows);
        const pages = [];
        let index = 0;

        while (index < items.length || pages.length === 0) {
            const pageNumber = pages.length + 1;
            const head = header(data, pageNumber);
            const remaining = items.length - index;
            const finalFooter = footer(data);
            const finalCapacity = PAGE_LINES - head.length - finalFooter.length;
            let finalCount = 0;
            let finalRows = 0;
            for (let offset = 0; offset < remaining && offset < MAX_ITEMS_PER_PAGE; offset++) {
                const nextRows = items[index + offset].length;
                if (finalRows + nextRows > finalCapacity) break;
                finalRows += nextRows;
                finalCount++;
            }

            const isLast = finalCount === remaining;
            const selectedCount = isLast ? finalCount : (() => {
                const available = PAGE_LINES - head.length;
                let count = 0;
                let used = 0;
                for (let offset = 0; offset < remaining && offset < MAX_ITEMS_PER_PAGE; offset++) {
                    const nextRows = items[index + offset].length;
                    if (used + nextRows > available) break;
                    used += nextRows;
                    count++;
                }
                // Keep at least one item for a final page when totals/signatures need extra room.
                if (count === remaining) count = remaining > 1 ? count - 1 : 0;
                return count;
            })();

            if (selectedCount < 1 && remaining > 0) {
                throw new Error('Nama item terlalu panjang untuk dimuat pada halaman 33 baris.');
            }

            const rows = head.slice();
            for (let offset = 0; offset < selectedCount; offset++) rows.push(...items[index + offset]);
            index += selectedCount;
            if (isLast) rows.push(...finalFooter);
            if (rows.length > PAGE_LINES) throw new Error('Isi halaman melebihi batas 33 baris.');
            while (rows.length < PAGE_LINES) rows.push(' '.repeat(COLUMNS));
            pages.push({ number: pageNumber, rows: rows.map((row) => ascii(row).slice(0, COLUMNS).padEnd(COLUMNS, ' ')), isLast });
        }

        return pages;
    }

    function toEscp(pages) {
        // Epson ESC/P: initialize, 12 CPI, 1/6-inch line spacing, 33-line form length.
        const ESC = '\x1B';
        let output = ESC + '@' + ESC + 'M' + ESC + '3' + String.fromCharCode(36) + ESC + 'C' + String.fromCharCode(PAGE_LINES);
        pages.forEach((page) => {
            output += page.rows.map((row) => ascii(row).slice(0, COLUMNS).padEnd(COLUMNS, ' ')).join('\r\n');
            output += '\f';
        });
        return output;
    }

    root.ReceiptLayout = { PAGE_LINES, COLUMNS, MAX_ITEMS_PER_PAGE, buildPages, toEscp, money };
})(typeof window !== 'undefined' ? window : globalThis);
