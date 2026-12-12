// Small fade-up helper on the native Web Animations API (no animation library needed).
const EASE = 'cubic-bezier(.16, 1, .3, 1)';

export const prefersReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// `translate` is animated rather than `transform` so elements keep their own rotation/scale.
export function fadeUp(els, { y = 24, duration = 600, stagger = 40, delay = 0 } = {}) {
    [...els].forEach((el, i) => {
        el.animate?.([{ opacity: 0, translate: `0 ${y}px` }, {}], { duration, delay: delay + i * stagger, easing: EASE, fill: 'backwards' });
    });
}

// Reading scroll/size values during start-up forces the browser to lay out the whole page
// synchronously. Waiting for the first frame makes the same read free.
export const afterPaint = (fn) => requestAnimationFrame(() => setTimeout(fn));
