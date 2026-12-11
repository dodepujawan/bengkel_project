<style>
    [data-save-status] {
        position: fixed;
        bottom: 24px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 1090;
        width: max-content;
        max-width: calc(100% - 32px);
        margin: 0;
        padding: 12px 18px;
        border-radius: 6px;
        background: #176d52;
        color: #fff;
        box-shadow: 0 4px 16px #17252226;
        pointer-events: none;
    }
    [data-save-status][data-state="error"] { background: #a53630; }
    [data-save-status][hidden] { display: none; }
</style>
<script>
(() => {
    const pending = new WeakSet();
    const noticeTimers = new WeakMap();
    document.addEventListener('submit', async (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        const url = new URL(form.action, location.href);
        if (url.origin !== location.origin || !/\/parts\/\d+\/?$/.test(url.pathname)) return;
        if (form.querySelector('[name="_method"]')?.value.toUpperCase() !== 'PUT'
            || !form.querySelector('[name="hj1"]')) return;

        // Keep the existing editor mounted rather than redirecting and reopening it.
        event.preventDefault();
        event.stopImmediatePropagation();
        if (pending.has(form)) return;
        pending.add(form);
        const body = new FormData(form);
        let notice = form.querySelector('[data-save-status]');
        if (!notice) {
            notice = document.createElement('p');
            notice.dataset.saveStatus = '';
            notice.setAttribute('role', 'status');
            form.append(notice);
        }
        clearTimeout(noticeTimers.get(form));
        notice.hidden = false;
        notice.dataset.state = 'saving';
        notice.textContent = 'Menyimpan...';
        const buttons = [...form.querySelectorAll('button[type="submit"], input[type="submit"]')];
        const disabledStates = buttons.map(button => button.disabled);
        buttons.forEach(button => { button.disabled = true; });
        try {
            const response = await fetch(url, {
                method: 'POST', body,
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!(response.headers.get('content-type') || '').includes('application/json')) {
                throw new Error('Respons simpan tidak valid. Periksa sesi login; isian tetap dipertahankan.');
            }
            const data = await response.json();
            if (!response.ok) {
                throw new Error(Object.values(data.errors || {}).flat().join(' ') || data.message || 'Gagal menyimpan.');
            }
            // Apply only server-calculated prices; do not rebuild or reset the form.
            const part = data.part;
            if (part) {
                const sku = form.querySelector('[name="sku"]');
                if (sku) sku.value = part.sku;
                const unitNames = [...form.querySelectorAll('[name^="units["][name$="[name]"]')];
                unitNames.forEach((nameInput, index) => {
                    const unit = part.units?.[index];
                    if (!unit) return;
                    const prefix = nameInput.name.slice(0, -'[name]'.length);
                    for (let tier = 1; tier <= 5; tier++) {
                        const price = form.elements.namedItem(`${prefix}[hj${tier}]`);
                        if (price && (!price.value || Number(price.value) === 0)) {
                            price.value = Number(unit[`hj${tier}`]);
                        }
                    }
                });
            }
            notice.dataset.state = 'success';
            notice.textContent = data.message || 'Data berhasil disimpan.';
            noticeTimers.set(form, setTimeout(() => {
                notice.hidden = true;
                notice.textContent = '';
            }, 2500));
        } catch (error) {
            notice.dataset.state = 'error';
            notice.textContent = error.message || 'Gagal menyimpan. Coba lagi.';
        } finally {
            buttons.forEach((button, index) => { button.disabled = disabledStates[index]; });
            pending.delete(form);
        }
    }, true);
})();
</script>
