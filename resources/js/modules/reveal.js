import { fadeUp } from './motion';

// Scroll-in animations. The hero entrance is pure CSS (see _landing.scss) so it never waits for JS.
export function initReveal(reduced) {
    const items = document.querySelectorAll('.reveal');
    const show = (el) => { el.style.opacity = 1; el.style.transform = 'none'; };
    if (reduced || !('IntersectionObserver' in window)) {
        items.forEach(show);
        return;
    }

    // Runs `fn` once, when the element's top passes `line` (% of the viewport height).
    const onEnter = (els, line, fn) => {
        const io = new IntersectionObserver((entries) => entries.forEach((e) => {
            // Already scrolled past counts as entered, e.g. after jumping to an anchor.
            const { top, height } = e.boundingClientRect;
            if (!e.isIntersecting && (top > 0 || !height)) return;
            io.unobserve(e.target);
            fn(e.target);
        }), { rootMargin: `0px 0px -${100 - line}% 0px` });
        els.forEach((el) => io.observe(el));
    };

    onEnter(items, 88, (el) => {
        show(el);
        fadeUp([el], { duration: 900, delay: parseFloat(el.dataset.delay || 0) * 1000 });
    });

    const groups = document.querySelectorAll('[data-stagger]');
    groups.forEach((group) => [...group.children].forEach((c) => { c.style.opacity = 0; }));
    onEnter(groups, 85, (group) => {
        [...group.children].forEach((c) => { c.style.opacity = ''; });
        fadeUp(group.children, { y: 30, duration: 800, stagger: 70 });
    });

    // Process steps light up as you scroll through them.
    onEnter(document.querySelectorAll('.process__step'), 70, (s) => s.classList.add('is-active'));
}
