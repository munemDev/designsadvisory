const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || '';

export default function initConcepts(root) {
    const grid = root.querySelector('[data-concepts]');
    const more = root.querySelector('[data-load-more]');
    const status = root.querySelector('[data-load-status]');
    const filterForm = root.querySelector('[data-filter-form]');
    const favCount = document.querySelector('[data-fav-count]');
    const favList = document.querySelector('[data-fav-list]');
    const favEmpty = document.querySelector('[data-fav-empty]');

    // Filters apply on change (the Apply button remains as the no-JS fallback).
    filterForm?.querySelectorAll('select').forEach((s) => s.addEventListener('change', () => filterForm.requestSubmit()));
    filterForm?.querySelector('[data-filter-submit]')?.classList.add('visually-hidden');

    // ---- Load more
    more?.addEventListener('click', async () => {
        const page = Number(more.dataset.next);
        const params = new URLSearchParams(new FormData(filterForm));
        params.set('page', String(page));
        more.disabled = true;
        more.setAttribute('aria-busy', 'true');
        const skeletons = Array.from({ length: 4 }, () => Object.assign(document.createElement('div'), { className: 'concept-skeleton' }));
        grid.append(...skeletons);
        status.textContent = 'Generating more concepts…';
        try {
            const res = await fetch(`${root.dataset.feed}?${params}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
            if (!res.ok) throw new Error(String(res.status));
            const data = await res.json();
            skeletons.forEach((s) => s.remove());
            const before = grid.children.length;
            grid.insertAdjacentHTML('beforeend', data.html);
            const added = grid.children.length - before;
            status.textContent = `${added} more concepts added.`;
            grid.children[before]?.querySelector('button')?.focus({ preventScroll: true });
            if (data.next === null) {
                more.hidden = true;
                status.textContent += ' That is everything for these preferences — try changing the filters or preferences for new ideas.';
            } else {
                more.dataset.next = String(data.next);
            }
        } catch {
            skeletons.forEach((s) => s.remove());
            status.textContent = 'Could not load more concepts. Please try again.';
        } finally {
            more.disabled = false;
            more.removeAttribute('aria-busy');
        }
    });

    // ---- Favourites (event delegation covers concepts added by "Load more")
    grid.addEventListener('click', async (e) => {
        const btn = e.target.closest('[data-fav]');
        if (!btn) return;
        const card = btn.closest('.concept');
        const config = card.querySelector('[data-config]')?.textContent;
        btn.disabled = true;
        try {
            const res = await fetch(root.dataset.favUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf() },
                body: JSON.stringify({ key: btn.dataset.key, config }),
                credentials: 'same-origin',
            });
            if (!res.ok) throw new Error(String(res.status));
            const { favorited } = await res.json();
            btn.setAttribute('aria-pressed', String(favorited));
            syncFavPanel(card, favorited);
        } catch {
            status.textContent = 'Could not update favourites. Please try again.';
        } finally {
            btn.disabled = false;
        }
    });

    function syncFavPanel(card, favorited) {
        if (!favList) return;
        const key = card.dataset.key;
        favList.querySelector(`[data-key="${key}"]`)?.remove();
        if (favorited) {
            const copy = card.cloneNode(true);
            copy.querySelector('[data-fav]')?.remove();
            favList.prepend(copy);
        }
        const n = favList.children.length;
        if (favCount) favCount.textContent = String(n);
        if (favEmpty) favEmpty.hidden = n > 0;
    }

    // Prevent double submissions when customising a concept.
    root.addEventListener('submit', (e) => {
        if (e.target.matches('[data-save-form]')) e.target.querySelector('button')?.setAttribute('disabled', 'disabled');
    });
}
