// Homepage hero background video. The poster shows first; the video is only fetched once the page
// has finished loading, so it never competes with the content. Skipped on reduced motion / data saver.
export function initHeroLive(reduced) {
    const video = document.querySelector('[data-hz-video]');
    if (!video || reduced || navigator.connection?.saveData) return;
    video.muted = true;

    const start = () => {
        video.querySelectorAll('source[data-src]').forEach((s) => { s.src = s.dataset.src; });
        video.load();
        const play = () => video.play().catch(() => {});
        if ('IntersectionObserver' in window) {
            // Paused while the hero is off screen.
            new IntersectionObserver(([entry]) => (entry.isIntersecting ? play() : video.pause())).observe(video);
        } else {
            play();
        }
    };
    const whenIdle = () => ('requestIdleCallback' in window ? requestIdleCallback(start, { timeout: 2000 }) : setTimeout(start, 300));
    if (document.readyState === 'complete') whenIdle();
    else window.addEventListener('load', whenIdle, { once: true });
}
