// Homepage hero background video: never on reduced motion; paused while the hero is off screen.
export function initHeroLive(reduced) {
    const video = document.querySelector('[data-hz-video]');
    if (!video) return;
    if (reduced) {
        video.pause();
        video.removeAttribute('autoplay');
        video.querySelectorAll('source').forEach((s) => s.remove());
        video.load();
        return;
    }
    video.muted = true;
    const play = () => video.play().catch(() => {});
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => (entry.isIntersecting ? play() : video.pause())).observe(video);
    } else {
        play();
    }
}
