// Review slider: native scroll-snap track, prev/next buttons, dots and a gentle autoplay
// that pauses on hover, focus, touch and when the slider is off-screen.
export function initReviews(reduced) {
    document.querySelectorAll('[data-rv]').forEach((root) => {
        const track = root.querySelector('[data-rv-track]');
        const prev = root.querySelector('[data-rv-prev]');
        const next = root.querySelector('[data-rv-next]');
        const dotsBox = root.querySelector('[data-rv-dots]');
        const cards = [...track.children];
        if (!cards.length) return;

        const step = () => cards[0].getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap || 0);
        const perView = () => Math.max(1, Math.round(track.clientWidth / step()));
        const pages = () => Math.max(1, cards.length - perView() + 1);
        const index = () => Math.round(track.scrollLeft / step());
        const go = (i) => {
            const n = pages();
            const to = ((i % n) + n) % n;
            track.scrollTo({ left: to * step(), behavior: reduced ? 'auto' : 'smooth' });
        };

        const renderDots = () => {
            dotsBox.innerHTML = '';
            const n = pages();
            root.classList.toggle('rv--static', n <= 1);
            for (let i = 0; i < n; i++) dotsBox.appendChild(document.createElement('i'));
            sync();
        };
        const sync = () => {
            const i = index();
            [...dotsBox.children].forEach((d, k) => d.classList.toggle('on', k === i));
        };

        prev.addEventListener('click', () => { go(index() - 1); restart(); });
        next.addEventListener('click', () => { go(index() + 1); restart(); });
        track.addEventListener('scroll', () => requestAnimationFrame(sync), { passive: true });
        track.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') { e.preventDefault(); go(index() + 1); }
            if (e.key === 'ArrowLeft') { e.preventDefault(); go(index() - 1); }
        });

        let timer = null, paused = false, visible = false;
        const stop = () => { clearInterval(timer); timer = null; };
        const start = () => {
            stop();
            if (reduced || paused || !visible || pages() <= 1) return;
            timer = setInterval(() => go(index() + 1), 5000);
        };
        const restart = () => start();
        const pause = (v) => { paused = v; start(); };
        root.addEventListener('mouseenter', () => pause(true));
        root.addEventListener('mouseleave', () => pause(false));
        root.addEventListener('focusin', () => pause(true));
        root.addEventListener('focusout', () => pause(false));
        track.addEventListener('touchstart', () => pause(true), { passive: true });
        new IntersectionObserver(([e]) => { visible = e.isIntersecting; start(); }, { threshold: .3 }).observe(root);

        let rt;
        window.addEventListener('resize', () => { clearTimeout(rt); rt = setTimeout(renderDots, 150); });
        // Measuring the cards is only worth it once the slider is about to be seen.
        const near = new IntersectionObserver(([e]) => {
            if (!e.isIntersecting) return;
            near.disconnect();
            renderDots();
        }, { rootMargin: '300px 0px' });
        near.observe(root);
    });
}
