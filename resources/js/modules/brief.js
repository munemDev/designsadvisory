/** Brief wizard: conditional fields (show_if / required_if), "up to N" limits, colour pickers, error focus. */
export default function initBrief(form) {
    const valueOf = (name) => {
        const els = [...form.querySelectorAll(`[name="${name}"], [name="${name}[]"]`)];
        if (!els.length) return null;
        if (els[0].type === 'radio') return els.find((e) => e.checked)?.value ?? null;
        if (els.some((e) => e.type === 'checkbox')) {
            const boxes = els.filter((e) => e.type === 'checkbox');
            return boxes.length === 1 && !boxes[0].name.endsWith('[]') ? (boxes[0].checked ? '1' : null) : boxes.filter((b) => b.checked).map((b) => b.value);
        }
        return els[0].value || null;
    };
    const matches = (cond) => Object.entries(cond).every(([field, expected]) => {
        const actual = valueOf(field);
        return [].concat(expected).some((e) => (e === null || e === false || e === '0' || e === '') ? !actual || actual === '0' : String(e) === String(actual));
    });
    const sync = () => {
        form.querySelectorAll('[data-show-if]').forEach((block) => {
            const show = matches(JSON.parse(block.dataset.showIf));
            block.hidden = !show;
            block.querySelectorAll('input, select, textarea').forEach((i) => { i.disabled = !show; });
        });
    };
    form.addEventListener('change', sync);
    sync();

    form.querySelectorAll('[data-max]').forEach((group) => {
        const max = Number(group.dataset.max);
        const boxes = [...group.querySelectorAll('input[type=checkbox]')];
        if (!boxes.length) return;
        const limit = () => {
            const n = boxes.filter((b) => b.checked).length;
            boxes.forEach((b) => { if (!b.checked) b.disabled = n >= max; b.closest('label')?.classList.toggle('opacity-50', !b.checked && n >= max); });
        };
        group.addEventListener('change', limit);
        limit();
    });

    form.addEventListener('click', (e) => {
        const add = e.target.closest('[data-add-color]');
        if (add) {
            const wrap = add.closest('[data-color-inputs]');
            if (wrap.querySelectorAll('input[type=color]').length >= Number(wrap.dataset.max)) return;
            const span = document.createElement('span');
            span.className = 'd-inline-flex align-items-center gap-1';
            span.innerHTML = `<input type="color" name="${add.dataset.name}" value="#1f4fff" aria-label="Colour"><button type="button" class="btn btn-sm btn-link" data-remove-color aria-label="Remove colour">×</button>`;
            wrap.insertBefore(span, add);
            span.querySelector('input').focus();
        }
        const rm = e.target.closest('[data-remove-color]');
        if (rm) rm.parentElement.remove();
    });

    // Disabled checkboxes are not submitted; re-enable before "back"/"draft" so nothing is lost.
    form.addEventListener('submit', () => form.querySelectorAll('[data-max] input:disabled').forEach((i) => { if (!i.closest('[hidden]')) i.disabled = false; }));
    form.querySelector('[data-error-summary]')?.focus();
}
