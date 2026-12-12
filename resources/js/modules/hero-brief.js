import { Modal } from 'bootstrap';
import { afterPaint } from './motion';

// Homepage banner: focus the business-name field on desktop, then ask
// "new or existing business?" before opening the brief. Without JS the form simply submits.
export function initHeroBrief() {
    const form = document.querySelector('[data-hero-brief]');
    if (!form) return;
    const input = form.querySelector('input[name=name]');
    const stage = form.querySelector('input[name=stage]');
    const el = document.getElementById('stageModal');

    // Desktop only: on phones autofocus pops the keyboard over the page before people have read it.
    if (input && window.matchMedia('(min-width: 992px) and (pointer: fine)').matches && !location.hash) {
        afterPaint(() => { if (window.scrollY < 50) input.focus({ preventScroll: true }); });
    }

    if (!el || !stage) return;
    // The hero creates its own stacking context; a modal left inside it sits under Bootstrap's backdrop.
    document.body.appendChild(el);
    const modal = Modal.getOrCreateInstance(el);
    const nameOut = el.querySelector('[data-stage-name]');

    form.addEventListener('submit', (e) => {
        if (stage.value) return;
        if (!form.checkValidity()) return; // let the browser show "please fill this in"
        e.preventDefault();
        if (nameOut) nameOut.textContent = input.value.trim() || 'your business';
        modal.show();
    });

    el.addEventListener('shown.bs.modal', () => el.querySelector('[data-stage]')?.focus());
    el.querySelectorAll('[data-stage]').forEach((btn) => btn.addEventListener('click', () => {
        stage.value = btn.dataset.stage;
        btn.setAttribute('aria-busy', 'true');
        form.submit();
    }));
}
