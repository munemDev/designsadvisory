import { LogoRenderer } from './renderer';

const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || '';
const clone = (o) => JSON.parse(JSON.stringify(o));
const get = (o, path) => path.split('.').reduce((a, k) => (a == null ? a : a[k]), o);
const set = (o, path, v) => {
    const keys = path.split('.');
    const last = keys.pop();
    keys.reduce((a, k) => a[k], o)[last] = v;
};

export default function initEditor(root) {
    const engine = JSON.parse(root.querySelector('[data-engine]').textContent);
    const renderer = new LogoRenderer(engine);
    const saved = JSON.parse(root.querySelector('[data-design]').textContent);
    const canEdit = root.dataset.canEdit === '1';
    let cfg = clone(saved);
    const undo = [];
    const redo = [];
    let committed = JSON.stringify(cfg);
    let dirty = false;
    let saveTimer = null;
    let saving = null;
    let zoom = 1;

    const $ = (s) => root.querySelector(s);
    const $$ = (s) => [...root.querySelectorAll(s)];
    const canvas = $('[data-canvas]');
    const stateEl = $('[data-save-state]');

    // ---------------------------------------------------------------- render
    function paint() {
        canvas.innerHTML = renderer.render(cfg);
        canvas.setAttribute('aria-label', `Logo preview: ${cfg.name.text}`);
        const light = $('[data-mini="light"]');
        const dark = $('[data-mini="dark"]');
        if (light) light.innerHTML = renderer.render({ ...cfg, transparent: true });
        if (dark) dark.innerHTML = renderer.render({ ...cfg, transparent: true });
        syncControls();
    }

    function syncControls() {
        $$('[data-bind]').forEach((el) => {
            if (el === document.activeElement && el.type !== 'range') return;
            const v = get(cfg, el.dataset.bind);
            if (el.type === 'checkbox') el.checked = !!v;
            else el.value = v ?? '';
        });
        $$('[data-out]').forEach((o) => {
            const v = get(cfg, o.dataset.out);
            o.textContent = typeof v === 'number' ? (Number.isInteger(v) ? v : v.toFixed(2)) : v;
        });
        $$('[data-seg]').forEach((b) => b.setAttribute('aria-pressed', String(get(cfg, b.dataset.seg) === b.dataset.value)));
        $$('[data-font-list] button').forEach((b) => b.setAttribute('aria-pressed', String(get(cfg, b.closest('[data-font-list]').dataset.fontList) === b.dataset.font)));
        $$('[data-symbol-grid] button').forEach((b) => b.setAttribute('aria-pressed', String(cfg.symbol.id === b.dataset.symbol && cfg.layout !== 'wordmark')));
        $$('[data-badge-grid] button').forEach((b) => b.setAttribute('aria-pressed', String(cfg.badge.shape === b.dataset.shape)));
        const isContainer = renderer.symbols[cfg.symbol.id]?.kind === 'container';
        const mono = $('[data-mono-group]');
        if (mono) mono.hidden = !isContainer;
        $('[data-action="undo"]').disabled = !undo.length || !canEdit;
        $('[data-action="redo"]').disabled = !redo.length || !canEdit;
    }

    // ---------------------------------------------------------------- history + autosave
    function commit() {
        const now = JSON.stringify(cfg);
        if (now === committed) return;
        undo.push(committed);
        if (undo.length > 100) undo.shift();
        redo.length = 0;
        committed = now;
        scheduleSave();
        syncControls();
    }

    let liveTimer = null;
    function change(mutator, { live = false } = {}) {
        if (!canEdit) return;
        mutator(cfg);
        paint();
        clearTimeout(liveTimer);
        // Live edits (typing, dragging sliders) are grouped into one undo step after a short pause.
        if (live) liveTimer = setTimeout(commit, 500);
        else commit();
    }

    function restore(json) {
        cfg = JSON.parse(json);
        committed = json;
        paint();
        scheduleSave();
    }

    function setState(state, text) {
        stateEl.dataset.state = state;
        stateEl.textContent = text;
    }

    function scheduleSave() {
        if (!canEdit) return;
        dirty = true;
        setState('saving', 'Saving…');
        clearTimeout(saveTimer);
        saveTimer = setTimeout(save, 900);
    }

    async function save() {
        clearTimeout(saveTimer);
        if (!dirty) return true;
        dirty = false;
        const body = JSON.stringify({ config: JSON.stringify(cfg) });
        saving = fetch(root.dataset.updateUrl, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest' },
            body,
            credentials: 'same-origin',
        }).then((res) => {
            if (!res.ok) throw new Error(String(res.status));
            setState('saved', 'All changes saved');
            return true;
        }).catch(() => {
            dirty = true;
            setState('error', 'Not saved — check your connection');
            return false;
        });
        return saving;
    }

    // ---------------------------------------------------------------- generic bindings
    $$('[data-bind]').forEach((el) => {
        const path = el.dataset.bind;
        const read = () => (el.dataset.type === 'number' ? parseFloat(el.value) : el.dataset.type === 'bool' ? el.checked : el.value);
        const live = el.type === 'range' || el.type === 'text' || el.type === 'color' || el.tagName === 'INPUT' && !el.type;
        el.addEventListener('input', () => change((c) => set(c, path, read()), { live }));
        el.addEventListener('change', () => change((c) => set(c, path, read())));
        if (!canEdit) el.disabled = true;
    });
    // Free-text fields need a non-empty name; fall back like the server does.
    $('[data-bind="name.text"]')?.addEventListener('blur', (e) => {
        if (!e.target.value.trim()) change((c) => { c.name.text = 'Your Brand'; });
    });

    root.addEventListener('click', (e) => {
        const seg = e.target.closest('[data-seg]');
        if (seg) {
            change((c) => {
                set(c, seg.dataset.seg, seg.dataset.value);
                if (seg.dataset.seg === 'layout' && seg.dataset.value !== 'wordmark' && !c.symbol.id) {
                    c.symbol.id = engine.symbols.find((s) => s.kind === 'icon')?.slug || null;
                }
            });
        }
        const tt = e.target.closest('[data-target-text]');
        if (tt) {
            $$('[data-target-text]').forEach((b) => b.setAttribute('aria-pressed', String(b === tt)));
            $$('[data-text-group]').forEach((g) => { g.hidden = g.dataset.textGroup !== tt.dataset.targetText; });
        }
        const font = e.target.closest('[data-font]');
        if (font) change((c) => set(c, font.closest('[data-font-list]').dataset.fontList, font.dataset.font));
        const symbol = e.target.closest('[data-symbol]');
        if (symbol) {
            change((c) => {
                c.symbol.id = symbol.dataset.symbol;
                if (c.layout === 'wordmark') c.layout = 'stacked';
            });
        }
        const shape = e.target.closest('[data-shape]');
        if (shape) change((c) => { c.badge.shape = shape.dataset.shape; c.layout = 'badge'; });
        const pal = e.target.closest('[data-palette]');
        if (pal) {
            const p = engine.palettes.find((x) => x.slug === pal.dataset.palette);
            if (p) {
                change((c) => {
                    const k = p.colors;
                    c.bg = k.background; c.name.color = k.text; c.slogan.color = k.muted || k.secondary;
                    c.symbol.color = k.primary; c.symbol.color2 = k.secondary; c.badge.color = k.primary; c.symbol.mono.color = '#FFFFFF';
                });
            }
        }
        const action = e.target.closest('[data-action]')?.dataset.action;
        if (action === 'undo' && undo.length) { redo.push(committed); restore(undo.pop()); }
        if (action === 'redo' && redo.length) { undo.push(committed); restore(redo.pop()); }
        if (action === 'reset') change((c) => Object.assign(c, clone(saved)));
        if (action === 'remove-symbol') change((c) => { c.symbol.id = null; c.layout = 'wordmark'; });

        const z = e.target.closest('[data-zoom]');
        if (z) {
            const d = Number(z.dataset.zoom);
            zoom = d === 0 ? 1 : Math.min(2, Math.max(0.5, Math.round((zoom + d * 0.25) * 100) / 100));
            canvas.style.transform = `scale(${zoom})`;
            $('[data-zoom-label]').textContent = `${Math.round(zoom * 100)}%`;
        }
    });

    // ---------------------------------------------------------------- pickers
    function buildFonts() {
        $$('[data-font-list]').forEach((list) => {
            list.innerHTML = engine.fonts.map((f) => `<button type="button" data-font="${f.slug}" aria-pressed="false" style="font-family:'LF-${f.slug}'">${f.name}</button>`).join('');
        });
    }

    function buildSymbols(q = '') {
        const grid = $('[data-symbol-grid]');
        const term = q.trim().toLowerCase();
        const list = engine.symbols.filter((s) => !term || s.name.toLowerCase().includes(term) || (s.tags || []).some((t) => t.includes(term)));
        grid.innerHTML = list.length
            ? list.map((s) => `<button type="button" data-symbol="${s.slug}" aria-pressed="false" aria-label="${s.name}${s.kind === 'container' ? ' (monogram)' : ''}" title="${s.name}">${renderer.symbolThumb(s.slug)}</button>`).join('')
            : '<p class="small text-muted" style="grid-column:1/-1">No icons match that search.</p>';
    }

    function buildBadges() {
        $('[data-badge-grid]').innerHTML = engine.symbols.filter((s) => s.kind === 'container')
            .map((s) => `<button type="button" data-shape="${s.slug}" aria-pressed="false" aria-label="${s.name}">${renderer.symbolThumb(s.slug, '#14110F', '#14110F')}</button>`).join('');
    }

    function buildPalettes() {
        $('[data-palettes]').innerHTML = engine.palettes.map((p) => {
            const k = p.colors;
            return `<button type="button" class="btn btn-light text-start p-2" data-palette="${p.slug}"><span class="swatch-row mb-1" aria-hidden="true"><span style="background:${k.primary}"></span><span style="background:${k.secondary}"></span><span style="background:${k.text}"></span><span style="background:${k.background};box-shadow:inset 0 0 0 1px #0001"></span></span><small class="fw-bold">${p.name}</small></button>`;
        }).join('');
    }

    let searchTimer;
    $('[data-symbol-search]')?.addEventListener('input', (e) => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => { buildSymbols(e.target.value); syncControls(); }, 150);
    });

    // ---------------------------------------------------------------- tabs (WAI-ARIA, roving tabindex)
    const tabs = $$('[data-tab]');
    function selectTab(tab, focus = false) {
        tabs.forEach((t) => {
            const on = t === tab;
            t.setAttribute('aria-selected', String(on));
            t.tabIndex = on ? 0 : -1;
            $(`[data-panel="${t.dataset.tab}"]`).hidden = !on;
        });
        if (focus) tab.focus();
    }
    tabs.forEach((t, i) => {
        t.addEventListener('click', () => selectTab(t));
        t.addEventListener('keydown', (e) => {
            const d = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
            if (d) { e.preventDefault(); selectTab(tabs[(i + d + tabs.length) % tabs.length], true); }
            if (e.key === 'Home') { e.preventDefault(); selectTab(tabs[0], true); }
            if (e.key === 'End') { e.preventDefault(); selectTab(tabs[tabs.length - 1], true); }
        });
    });

    // ---------------------------------------------------------------- keyboard + navigation
    document.addEventListener('keydown', (e) => {
        if (!(e.ctrlKey || e.metaKey) || ['INPUT', 'TEXTAREA'].includes(document.activeElement?.tagName) && document.activeElement.type !== 'range') return;
        const k = e.key.toLowerCase();
        if (k === 'z' && !e.shiftKey) { e.preventDefault(); $('[data-action="undo"]').click(); }
        if ((k === 'z' && e.shiftKey) || k === 'y') { e.preventDefault(); $('[data-action="redo"]').click(); }
        if (k === 's') { e.preventDefault(); save(); }
    });

    $$('[data-nav-save]').forEach((a) => a.addEventListener('click', async (e) => {
        if (!dirty && !saving) return;
        e.preventDefault();
        setState('saving', 'Saving…');
        const ok = await save();
        if (ok !== false) window.location.href = a.href;
    }));

    window.addEventListener('beforeunload', (e) => {
        if (dirty) { e.preventDefault(); e.returnValue = ''; }
    });

    buildFonts();
    buildSymbols();
    buildBadges();
    buildPalettes();
    // Wait for the logo fonts so the first paint uses the right glyphs.
    (document.fonts?.ready || Promise.resolve()).then(paint);
    paint();
}
