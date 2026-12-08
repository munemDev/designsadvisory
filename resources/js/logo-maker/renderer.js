/**
 * Browser mirror of app/Services/LogoMaker/LogoRenderer.php — keep the two in sync.
 * Produces the same SVG markup from the same normalized config, using the same measured
 * glyph advances, so what the customer edits is exactly what the server renders and exports.
 */
export const W = 600;
export const H = 400;
export const PAD = 36;
export const SYMBOL_BASE = 120;

const esc = (s) => String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&apos;');

/** Same number formatting as LogoRenderer::r(). */
export function r(v, p = 2) {
    const s = (Math.round(v * 10 ** p) / 10 ** p).toFixed(p);
    return s.includes('.') ? s.replace(/0+$/, '').replace(/\.$/, '') : s;
}

export function initials(name) {
    const words = String(name).trim().split(/[\s\-&]+/u).filter(Boolean);
    return (words.length ? words : ['X']).slice(0, 2).map((w) => [...w][0].toUpperCase()).join('');
}

export function applyCase(t, c) {
    if (c === 'upper') return t.toUpperCase();
    if (c === 'lower') return t.toLowerCase();
    if (c === 'title') return t.toLowerCase().replace(/(^|[\s\-])(\p{L})/gu, (m, a, b) => a + b.toUpperCase());
    return t;
}

export class LogoRenderer {
    constructor(engine) {
        this.symbols = Object.fromEntries(engine.symbols.map((s) => [s.slug, s]));
        this.fonts = Object.fromEntries(engine.fonts.map((f) => [f.slug, f]));
        this.firstFont = engine.fonts[0];
    }

    font(slug) {
        return this.fonts[slug] || this.firstFont || { metrics: { adv: {}, cap: 700, avg: 550 } };
    }

    textWidth(text, fontSlug, size, tracking) {
        const m = this.font(fontSlug).metrics || {};
        const adv = m.adv || {};
        const avg = m.avg ?? 550;
        let sum = 0;
        let n = 0;
        for (const ch of text) {
            sum += adv[ch] ?? avg;
            n++;
        }
        return (sum / 1000) * size + (Math.max(0, n - 1) * tracking / 1000) * size;
    }

    capHeight(fontSlug, size) {
        return ((this.font(fontSlug).metrics?.cap ?? 700) / 1000) * size;
    }

    render(cfg) {
        const body = this.compose(cfg);
        const bg = cfg.transparent ? '' : `<rect width="${W}" height="${H}" fill="${cfg.bg}"/>`;
        return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${W} ${H}" role="img" aria-label="${esc(cfg.name.text + ' logo')}">${bg}${body}</svg>`;
    }

    compose(cfg) {
        const els = [];
        const sym = cfg.symbol;
        const symbolDef = sym.id ? this.symbols[sym.id] : null;
        const hasSymbol = cfg.layout !== 'wordmark' && !!symbolDef;
        let S = SYMBOL_BASE * sym.scale;

        const n = cfg.name;
        const nameText = applyCase(n.text, n.case);
        const nameW = this.textWidth(nameText, n.font, n.size, n.tracking);
        const nameCap = this.capHeight(n.font, n.size);
        const lines = [{ text: nameText, w: nameW, cap: nameCap, style: n }];
        let blockW = nameW;
        let blockH = nameCap;
        const sl = cfg.slogan;
        if (sl.text !== '') {
            const slText = applyCase(sl.text, sl.case);
            const slW = this.textWidth(slText, sl.font, sl.size, sl.tracking);
            const slCap = this.capHeight(sl.font, sl.size);
            const gapLine = n.size * 0.34;
            lines.push({ text: slText, w: slW, cap: slCap, style: sl, gap: gapLine });
            blockW = Math.max(blockW, slW);
            blockH += gapLine + slCap;
        }
        const accentH = cfg.layout === 'wordmark' && cfg.accent ? Math.max(4, n.size * 0.07) : 0;
        const layout = hasSymbol ? cfg.layout : 'wordmark';
        const gap = cfg.gap;

        const lineX = (bx, bw, lw, align) => (align === 'left' ? bx : align === 'right' ? bx + bw - lw : bx + (bw - lw) / 2);
        const placeText = (bx, by, align) => {
            let y = by;
            lines.forEach((l, i) => {
                if (i > 0) y += l.gap;
                y += l.cap;
                els.push({ t: 'text', x: lineX(bx, blockW, l.w, align), y, text: l.text, s: l.style });
                if (i === 0 && accentH > 0) {
                    const aw = Math.max(24, l.w * 0.28);
                    const ay = y + n.size * 0.16;
                    els.push({ t: 'rect', x: lineX(bx, blockW, aw, align), y: ay, w: aw, h: accentH, fill: sym.color2 });
                    y = ay + accentH;
                }
            });
            return y;
        };

        if (layout === 'wordmark') {
            placeText(0, 0, cfg.align);
        } else if (layout === 'inline') {
            const textTop = (S - blockH) / 2;
            els.push({ t: 'symbol', x: sym.dx, y: sym.dy, size: S });
            placeText(S + gap, textTop, 'left');
        } else if (layout === 'badge') {
            S = Math.max(SYMBOL_BASE, blockW * 0.42) * sym.scale;
            const innerW = Math.max(S, blockW);
            const sx = (innerW - S) / 2;
            els.push({ t: 'symbol', x: sx + sym.dx, y: sym.dy, size: S });
            placeText((innerW - blockW) / 2, S + gap, 'center');
            const innerH = S + gap + blockH;
            const D = Math.sqrt(innerW ** 2 + innerH ** 2) * 1.1;
            els.unshift({ t: 'badge', x: innerW / 2 - D / 2, y: innerH / 2 - D / 2, size: D });
        } else {
            const innerW = Math.max(S, blockW);
            const sx = cfg.align === 'left' ? 0 : cfg.align === 'right' ? innerW - S : (innerW - S) / 2;
            els.push({ t: 'symbol', x: sx + sym.dx, y: sym.dy, size: S });
            const bx = cfg.align === 'left' ? 0 : cfg.align === 'right' ? innerW - blockW : (innerW - blockW) / 2;
            placeText(bx, S + gap, cfg.align);
        }

        let minX = Infinity, minY = Infinity, maxX = -Infinity, maxY = -Infinity;
        for (const e of els) {
            let b;
            if (e.t === 'text') b = [e.x, e.y - this.capHeight(e.s.font, e.s.size), e.x + this.textWidth(e.text, e.s.font, e.s.size, e.s.tracking), e.y];
            else if (e.t === 'rect') b = [e.x, e.y, e.x + e.w, e.y + e.h];
            else b = [e.x, e.y, e.x + e.size, e.y + e.size];
            minX = Math.min(minX, b[0]); minY = Math.min(minY, b[1]); maxX = Math.max(maxX, b[2]); maxY = Math.max(maxY, b[3]);
        }
        const bw = Math.max(1, maxX - minX);
        const bh = Math.max(1, maxY - minY);
        const scale = Math.min(1, (W - 2 * PAD) / bw, (H - 2 * PAD) / bh);
        const tx = (W - bw * scale) / 2 - minX * scale;
        const ty = (H - bh * scale) / 2 - minY * scale;

        let out = `<g transform="translate(${r(tx)} ${r(ty)}) scale(${r(scale, 4)})">`;
        for (const e of els) {
            if (e.t === 'text') out += this.textEl(e.x, e.y, e.text, e.s);
            else if (e.t === 'rect') out += `<rect x="${r(e.x)}" y="${r(e.y)}" width="${r(e.w)}" height="${r(e.h)}" rx="${r(e.h / 2)}" fill="${e.fill}"/>`;
            else if (e.t === 'symbol') out += this.symbolEl(e.x, e.y, e.size, cfg);
            else out += this.badgeEl(e.x, e.y, e.size, cfg);
        }
        return out + '</g>';
    }

    textEl(x, y, text, s) {
        const ls = s.tracking !== 0 ? ` letter-spacing="${r((s.tracking / 1000) * s.size)}"` : '';
        return `<text x="${r(x)}" y="${r(y)}" font-family="'LF-${s.font}'" font-size="${r(s.size)}"${ls} fill="${s.color}" style="font-kerning:none" xml:space="preserve">${esc(text)}</text>`;
    }

    symbolSvg(def, c1, c2) {
        return def.svg.replaceAll('{c1}', c1).replaceAll('{c2}', c2);
    }

    symbolEl(x, y, size, cfg) {
        const sym = cfg.symbol;
        const def = this.symbols[sym.id];
        let out = `<g transform="translate(${r(x)} ${r(y)}) scale(${r(size / 100, 4)})">${this.symbolSvg(def, sym.color, sym.color2)}`;
        if (def.kind === 'container') {
            const m = sym.mono;
            const text = m.text !== '' ? m.text : initials(cfg.name.text);
            const fs = 100 * m.size;
            const w = this.textWidth(text, m.font, fs, 0);
            const cap = this.capHeight(m.font, fs);
            out += `<text x="${r(50 - w / 2)}" y="${r(50 + cap / 2)}" font-family="'LF-${m.font}'" font-size="${r(fs)}" fill="${m.color}" style="font-kerning:none">${esc(text)}</text>`;
        }
        return out + '</g>';
    }

    badgeEl(x, y, size, cfg) {
        const def = this.symbols[cfg.badge.shape] || this.symbols['ct-ring'];
        const c = cfg.badge.color;
        return `<g transform="translate(${r(x)} ${r(y)}) scale(${r(size / 100, 4)})">${def ? this.symbolSvg(def, c, c) : ''}</g>`;
    }

    /** Small standalone preview of one symbol (icon pickers). */
    symbolThumb(slug, c1 = '#14110F', c2 = '#8A8178') {
        const def = this.symbols[slug];
        return def ? `<svg viewBox="0 0 100 100" aria-hidden="true">${this.symbolSvg(def, c1, c2)}</svg>` : '';
    }
}
