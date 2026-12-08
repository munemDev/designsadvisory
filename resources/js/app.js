import { Collapse, Dropdown, Modal, Offcanvas, Tab } from 'bootstrap';
import { initNav } from './modules/nav';
import { initReveal } from './modules/reveal';
import { initForms } from './modules/forms';
import { initPortfolio } from './modules/portfolio';
import { initPricing } from './modules/pricing';
import { initVideoModal } from './modules/video-modal';
import { initHeroLive } from './modules/hero-live';
import { initReviews } from './modules/reviews';
import { initQuickBrief } from './modules/quick-brief';
import { initHeroBrief } from './modules/hero-brief';
import { initBusinessModal } from './modules/business-modal';

window.bootstrap = { Collapse, Dropdown, Modal, Offcanvas, Tab };
document.documentElement.classList.remove('no-js');
const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
if (reduced) document.documentElement.classList.add('reduced-motion');

initNav();
initForms();
initPortfolio();
initPricing();
initVideoModal();
initHeroLive(reduced);
initReviews(reduced);
initQuickBrief();
initHeroBrief();
initReveal(reduced);
initBusinessModal();

// Page-specific modules are code-split and only loaded where needed.
const lazy = {
    'maker-concepts': () => import('./logo-maker/concepts.js'),
    'maker-editor': () => import('./logo-maker/editor.js'),
    'maker-preferences': () => import('./logo-maker/preferences.js'),
    brief: () => import('./modules/brief.js'),
    checkout: () => import('./modules/checkout.js'),
};
document.querySelectorAll('[data-module]').forEach((el) => {
    const loader = lazy[el.dataset.module];
    if (loader) loader().then((m) => m.default(el));
});
