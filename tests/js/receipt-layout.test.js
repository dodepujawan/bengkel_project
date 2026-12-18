import test from 'node:test';
import assert from 'node:assert/strict';
import '../../public/js/receipt-layout.js';

const layout = globalThis.ReceiptLayout;
const data = (items) => ({
    number: 'JL-TEST', customer: 'Pelanggan Uji', subtotal: 100000, discount: 0,
    total: 100000, paid: 100000, change: 0, remaining: 0, items,
});

test('16 items paginate into pages of exactly 33 rows and 96 columns', () => {
    const pages = layout.buildPages(data(Array.from({ length: 16 }, (_, index) => ({
        name: `Item ${index + 1}`, quantity: 1, unit_price: 6250, subtotal: 6250,
    }))));

    assert.equal(pages.length, 2);
    assert.deepEqual(pages.map((page) => page.rows.length), [33, 33]);
    assert.ok(pages.every((page) => page.rows.every((row) => row.length === 96)));
    assert.equal(pages[0].isLast, false);
    assert.equal(pages[1].isLast, true);
    assert.match(pages[1].rows.join('\n'), /TOTAL/);
    assert.doesNotMatch(pages[0].rows.join('\n'), /TOTAL/);
});

test('long item names wrap into additional physical rows without truncation', () => {
    const longName = 'Nama spare part yang cukup panjang untuk menguji pembungkusan teks pada printer continuous form dua rangkap';
    const pages = layout.buildPages(data([{ name: longName, quantity: 1, unit_price: 100000, subtotal: 100000 }]));
    const output = pages[0].rows.join('\n');

    assert.ok(output.includes('Nama spare part yang cukup panjang'));
    assert.ok(output.includes('printer continuous form dua'));
    assert.ok(output.includes('rangkap'));
    assert.equal(pages[0].rows.length, 33);
});

test('pagination rejects an item that would leave no room for totals', () => {
    assert.throws(() => layout.buildPages(data([{
        name: 'kata '.repeat(260), quantity: 1, unit_price: 100000, subtotal: 100000,
    }])), /terlalu panjang/);
});

test('ESC/P output ends each page with form feed and does not send ESC/POS cutter commands', () => {
    const pages = layout.buildPages(data([{ name: 'Uji cetak', quantity: 1, unit_price: 100000, subtotal: 100000 }]));
    const bytes = layout.toEscp(pages);

    assert.ok(bytes.startsWith('\x1B@'));
    assert.ok(bytes.endsWith('\f'));
    assert.equal((bytes.match(/\f/g) || []).length, pages.length);
    assert.equal(bytes.includes('\x1Di'), false);
});
