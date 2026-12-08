/** Live total preview only — the server recalculates every amount on submit. */
export default function initCheckout(form) {
    const fmt = new Intl.NumberFormat(undefined, { style: 'currency', currency: form.dataset.currency || 'USD' });
    const base = Number(form.dataset.base);
    const bps = Number(form.dataset.taxBps || 0);
    const lines = form.querySelector('[data-addon-lines]');
    const update = () => {
        const picked = [...form.querySelectorAll('input[name="addons[]"]:checked')];
        const sub = base + picked.reduce((s, i) => s + Number(i.dataset.price), 0);
        const tax = Math.round((sub * bps) / 10000);
        if (lines) {
            lines.innerHTML = picked.map((i) => `<div class="summary__line"><span>${i.dataset.name.replace(/</g, '&lt;')}</span><span>${fmt.format(Number(i.dataset.price) / 100)}</span></div>`).join('');
        }
        const t = form.querySelector('[data-tax]');
        if (t) t.textContent = fmt.format(tax / 100);
        form.querySelector('[data-total]').textContent = fmt.format((sub + tax) / 100);
    };
    form.addEventListener('change', (e) => { if (e.target.name === 'addons[]') update(); });
}
