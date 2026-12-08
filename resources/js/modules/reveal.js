import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

export function initReveal(reduced) {
    const items = document.querySelectorAll('.reveal');
    if (reduced) {
        items.forEach((el) => (el.style.opacity = 1));
        return;
    }
    gsap.registerPlugin(ScrollTrigger);

    // Hero entrance
    const heroLines = document.querySelectorAll('.hero h1 .line > span');
    if (heroLines.length) {
        const tl = gsap.timeline({ defaults: { ease: 'expo.out' } });
        const has = (sel) => document.querySelector(sel);
        if (has('.hz__pill')) tl.from('.hz__pill', { y: 14, opacity: 0, duration: 0.7 }, 0);
        tl.from(heroLines, { yPercent: 110, duration: 1.1, stagger: 0.08 }, 0.05)
            .from('.hero__lead, .hero__form, .hero__trust, .hero__alt', { y: 20, opacity: 0, duration: 0.8, stagger: 0.08 }, '-=0.7');
        if (has('.hero-card')) {
            tl.from('.hero-card', { y: 60, opacity: 0, rotate: 0, duration: 1.2, stagger: 0.1 }, '-=1');
            // Floating composition — gentle parallax, never on reduced motion.
            document.querySelectorAll('.hero-card').forEach((card, i) => {
                gsap.to(card, { y: i % 2 ? -14 : 12, duration: 3.5 + i * 0.4, repeat: -1, yoyo: true, ease: 'sine.inOut', delay: 1.4 });
            });
        }
        if (has('.hero-tag')) tl.from('.hero-tag', { scale: 0.6, opacity: 0, duration: 0.6, stagger: 0.1, ease: 'back.out(2)' }, '-=0.6');
        if (has('.hero-stage')) gsap.to('.hero-stage', { yPercent: -6, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
    }

    items.forEach((el) => {
        gsap.to(el, {
            opacity: 1, y: 0, duration: 0.9, ease: 'expo.out',
            delay: parseFloat(el.dataset.delay || 0),
            scrollTrigger: { trigger: el, start: 'top 88%', once: true },
        });
    });

    document.querySelectorAll('[data-stagger]').forEach((group) => {
        gsap.from(group.children, {
            y: 30, opacity: 0, duration: 0.8, ease: 'expo.out', stagger: 0.07,
            scrollTrigger: { trigger: group, start: 'top 85%', once: true },
        });
    });

    // Process steps light up as you scroll through them.
    const steps = document.querySelectorAll('.process__step');
    steps.forEach((s) => ScrollTrigger.create({ trigger: s, start: 'top 70%', onEnter: () => s.classList.add('is-active') }));
}
