// "New or existing business?" popup shown when a visitor opens the site.
// Appears once per browser session, and never on top of another open modal.
import { afterPaint } from './motion';

const KEY = 'da-business-modal-seen';

export function initBusinessModal() {
    const el = document.querySelector('[data-business-modal]');
    if (!el || !window.bootstrap?.Modal) return;

    let seen = false;
    try { seen = sessionStorage.getItem(KEY) === '1'; } catch { /* storage blocked */ }
    if (seen || document.body.dataset.openModal) return;

    // The popup can only be dismissed by choosing an option, so that is the
    // only moment we remember it as answered.
    el.querySelectorAll('[data-business-choice]').forEach((btn) => btn.addEventListener('click', () => {
        try { sessionStorage.setItem(KEY, '1'); } catch { /* ignore */ }
    }));

    // Once it closes, put the cursor in the hero's business-name field (home page).
    el.addEventListener('hidden.bs.modal', () => {
        const field = document.getElementById('hero-name');
        if (field) field.focus({ preventScroll: true });
    });

    const show = () => {
        if (document.querySelector('.modal.show')) return;
        window.bootstrap.Modal.getOrCreateInstance(el).show();
    };
    if (document.readyState === 'complete') afterPaint(show);
    else window.addEventListener('load', () => afterPaint(show), { once: true });
}
