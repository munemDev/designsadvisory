import { afterPaint } from './motion';

export function initNav() {
    const header = document.querySelector('.site-header');
    if (header) {
        const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
        afterPaint(onScroll);
        window.addEventListener('scroll', onScroll, { passive: true });
    }
    // Close the offcanvas menu when an in-page link is followed.
    document.querySelectorAll('.offcanvas a[href^="#"], .offcanvas a[href*="#"]').forEach((a) =>
        a.addEventListener('click', () => {
            const oc = a.closest('.offcanvas');
            if (oc) window.bootstrap.Offcanvas.getOrCreateInstance(oc).hide();
        }),
    );
}
