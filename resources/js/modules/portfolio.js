import { gsap } from 'gsap';

export function initPortfolio() {
    const root = document.querySelector('[data-portfolio]');
    if (root) setupGrid(root);
    setupWorkFilter();
    setupLightbox();
}

function setupGrid(root) {
    const grid = root.querySelector('[data-portfolio-grid]');
    const buttons = root.querySelectorAll('[data-filter]');
    const industry = root.querySelector('[data-industry]');
    const more = root.querySelector('[data-load-more]');
    const status = root.querySelector('[data-portfolio-status]');
    const feedUrl = root.dataset.feed;
    let page = 1;
    let category = root.dataset.initial || '';

    async function load(reset) {
        if (reset) page = 1;
        const params = new URLSearchParams({ page, category, industry: industry ? industry.value : '' });
        grid.setAttribute('aria-busy', 'true');
        try {
            const res = await fetch(`${feedUrl}?${params}`, { headers: { Accept: 'application/json' } });
            if (!res.ok) throw new Error(res.status);
            const data = await res.json();
            const tpl = document.createElement('template');
            tpl.innerHTML = data.html;
            const nodes = [...tpl.content.children];
            if (reset) grid.innerHTML = '';
            grid.append(...nodes);
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                gsap.from(nodes, { y: 24, opacity: 0, duration: 0.6, stagger: 0.04, ease: 'expo.out' });
            }
            more.hidden = !data.has_more;
            status.textContent = data.total ? `Showing ${grid.children.length} of ${data.total}` : 'No work in this category yet.';
            const url = new URL(location.href);
            category ? url.searchParams.set('category', category) : url.searchParams.delete('category');
            history.replaceState(null, '', url);
        } catch {
            status.textContent = 'Could not load more work. Please try again.';
        } finally {
            grid.removeAttribute('aria-busy');
        }
    }

    buttons.forEach((b) =>
        b.addEventListener('click', () => {
            buttons.forEach((x) => x.setAttribute('aria-pressed', 'false'));
            b.setAttribute('aria-pressed', 'true');
            category = b.dataset.filter;
            load(true);
        }),
    );
    industry?.addEventListener('change', () => load(true));
    more?.addEventListener('click', () => { page++; load(false); });
}

function setupLightbox() {
    const modalEl = document.getElementById('lightbox');
    if (!modalEl) return;
    const body = modalEl.querySelector('[data-lightbox-body]');
    const caption = modalEl.querySelector('[data-lightbox-caption]');
    const link = modalEl.querySelector('[data-lightbox-link]');
    const modal = window.bootstrap.Modal.getOrCreateInstance(modalEl);
    document.addEventListener('click', (e) => {
        const t = e.target.closest('[data-lightbox]');
        if (!t) return;
        e.preventDefault();
        const { type, src, title, href } = t.dataset;
        body.innerHTML = '';
        if (type === 'youtube') {
            const f = document.createElement('iframe');
            f.src = `https://www.youtube-nocookie.com/embed/${src}?autoplay=1&rel=0`;
            f.allow = 'autoplay; encrypted-media; picture-in-picture';
            f.allowFullscreen = true;
            f.title = title || 'Video';
            body.append(f);
        } else if (type === 'video') {
            const v = document.createElement('video');
            v.src = src; v.controls = true; v.autoplay = true; v.playsInline = true;
            body.append(v);
        } else if (type === 'page') {
            // Full-page website screenshot: scroll it inside the frame.
            const wrap = document.createElement('div');
            wrap.className = 'lightbox__page';
            const img = new Image();
            img.src = src; img.alt = title || '';
            wrap.append(img);
            body.append(wrap);
        } else {
            const img = new Image();
            img.src = src; img.alt = title || '';
            body.append(img);
        }
        caption.textContent = title || '';
        if (link) { link.hidden = !href; if (href) link.href = href; }
        modal.show();
    });
    // Stop any playing media when the modal closes.
    modalEl.addEventListener('hidden.bs.modal', () => (body.innerHTML = ''));
}

// Homepage portfolio tabs: "All work" shows the curated mix, a category shows all of its items.
function setupWorkFilter() {
    const root = document.querySelector('[data-work]');
    if (!root) return;
    const cards = [...root.querySelectorAll('[data-work-grid] > [data-cat]')];
    const buttons = root.querySelectorAll('[data-work-filter]');
    const count = root.querySelector('[data-work-count]');
    buttons.forEach((btn) => btn.addEventListener('click', () => {
        const f = btn.dataset.workFilter;
        buttons.forEach((b) => { const on = b === btn; b.classList.toggle('is-on', on); b.setAttribute('aria-pressed', on); });
        const shown = cards.filter((c) => {
            const show = f === 'all' ? c.hasAttribute('data-all') : c.dataset.cat === f;
            c.hidden = !show;
            return show;
        });
        if (count) count.textContent = `Showing ${shown.length} of ${cards.length} projects`;
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            gsap.fromTo(shown, { opacity: 0, y: 24 }, { opacity: 1, y: 0, duration: 0.6, stagger: 0.04, ease: 'expo.out' });
        }
    }));
}
