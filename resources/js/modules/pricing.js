import { gsap } from 'gsap';

export function initPricing() {
    document.querySelectorAll('[data-price-tabs]').forEach((tabs) => {
        tabs.querySelectorAll('[data-bs-toggle="tab"]').forEach((t) =>
            t.addEventListener('shown.bs.tab', () => {
                const pane = document.querySelector(t.dataset.bsTarget);
                if (pane && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    gsap.from(pane.querySelectorAll('.price-card'), { y: 18, opacity: 0, duration: 0.5, stagger: 0.05, ease: 'expo.out' });
                }
                if (tabs.dataset.priceTabs === 'hash') history.replaceState(null, '', '#' + t.dataset.bsTarget.slice(1));
            }),
        );
        // Open the tab named in the URL hash (e.g. /pricing#website-packages).
        if (tabs.dataset.priceTabs === 'hash' && location.hash) {
            const t = tabs.querySelector(`[data-bs-target="${CSS.escape(location.hash)}"]`);
            if (t) window.bootstrap.Tab.getOrCreateInstance(t).show();
        }
    });
    document.addEventListener('click', (e) => {
        const b = e.target.closest('[data-features-toggle]');
        if (!b) return;
        const list = document.getElementById(b.getAttribute('aria-controls'));
        const open = b.getAttribute('aria-expanded') === 'true';
        b.setAttribute('aria-expanded', String(!open));
        list.classList.toggle('show', !open);
        b.textContent = open ? b.dataset.more : 'Show fewer features';
    });
}
