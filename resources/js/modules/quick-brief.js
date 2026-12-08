// 3-minute countdown shown in the top bar. Kept in sessionStorage so a reload
// (e.g. after a validation error) carries on instead of restarting. It never blocks submitting.
function startTimer(root) {
    const out = root.querySelector('[data-qb-timer]');
    if (!out) return;
    const LIMIT = 180;
    const KEY = 'qb-timer-start';
    let start = parseInt(sessionStorage.getItem(KEY), 10);
    if (!start || (Date.now() - start) / 1000 > LIMIT + 600) {
        start = Date.now();
        sessionStorage.setItem(KEY, String(start));
    }
    const pill = out.closest('.qb__timer');
    const tick = () => {
        const left = Math.max(0, LIMIT - Math.floor((Date.now() - start) / 1000));
        out.textContent = `${String(Math.floor(left / 60)).padStart(2, '0')}:${String(left % 60).padStart(2, '0')}`;
        pill.classList.toggle('is-low', left <= 30);
        pill.setAttribute('aria-label', `Time left: ${Math.floor(left / 60)} minutes ${left % 60} seconds`);
        if (left === 0) clearInterval(id);
    };
    const id = setInterval(tick, 1000);
    tick();
}

// Quick brief wizard: one question per screen, arrows / Enter to move, submit on the last step.
// Without JS every step is shown as one plain form.
export function initQuickBrief() {
    const root = document.querySelector('[data-qb]');
    if (!root) return;
    const form = root.querySelector('[data-qb-form]');
    const steps = [...form.querySelectorAll('.qb__step')];
    const prev = form.querySelector('[data-qb-prev]');
    const next = form.querySelector('[data-qb-next]');
    const count = root.querySelector('[data-qb-count]');
    const bar = root.querySelector('[data-qb-bar]');
    const total = steps.length;
    let i = Math.min(Math.max(parseInt(root.dataset.start, 10) || 1, 1), total) - 1;

    form.classList.add('is-js');

    const show = (n, focus = true) => {
        i = Math.min(Math.max(n, 0), total - 1);
        steps.forEach((s, k) => s.classList.toggle('is-active', k === i));
        prev.hidden = i === 0;
        next.hidden = i === total - 1;
        count.textContent = `Step ${i + 1} of ${total}`;
        bar.style.width = `${Math.round(((i + 1) / total) * 100)}%`;
        if (focus) focusStep(steps[i]);
    };

    // Every step puts the cursor in its field (the invalid one first), caret after any text.
    const focusStep = (step) => {
        const el = step.querySelector('.is-invalid') || step.querySelector('input:not([type=hidden]), select');
        if (!el) return;
        requestAnimationFrame(() => {
            el.focus({ preventScroll: true });
            if (el.tagName === 'INPUT' && el.type !== 'email' && el.value) el.setSelectionRange(el.value.length, el.value.length);
        });
    };

    // Required fields on the current step must be valid before moving on.
    const valid = () => {
        for (const el of steps[i].querySelectorAll('input, select')) {
            if (el.name === 'email' && el.value.trim() === '') {
                el.setCustomValidity('Please enter your email address so we can send your concepts.');
            } else {
                el.setCustomValidity('');
            }
            if (!el.checkValidity()) {
                el.classList.add('is-invalid');
                el.reportValidity();
                return false;
            }
            el.classList.remove('is-invalid');
        }
        return true;
    };

    const forward = () => { if (valid()) show(i + 1); };

    next.addEventListener('click', forward);
    prev.addEventListener('click', () => show(i - 1));
    form.addEventListener('keydown', (e) => {
        if (e.key !== 'Enter' || e.target.tagName === 'BUTTON') return;
        if (i < total - 1) { e.preventDefault(); forward(); }
    });
    form.addEventListener('input', (e) => e.target.classList.remove('is-invalid'));
    form.addEventListener('submit', (e) => {
        // Re-check every required field; jump to the first step that still needs an answer.
        for (let k = 0; k < total; k++) {
            const bad = [...steps[k].querySelectorAll('input, select')].find((el) => !el.checkValidity());
            if (bad) { e.preventDefault(); show(k); bad.classList.add('is-invalid'); bad.reportValidity(); return; }
        }
        form.querySelector('.qb__submit')?.setAttribute('disabled', '');
    });

    show(i);
    startTimer(root);
}
