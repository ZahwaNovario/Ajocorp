/**
 * Scroll-linked choreography (CSS + IntersectionObserver, zero rAF loops):
 * - reading progress bar in the fixed slot (grows with scroll, transform only)
 * - reveal: [data-reveal] glides up 26px and lands with the arrival curve
 * - stagger: [data-stagger] children arrive 90ms apart, capped at 800ms
 * - fold elements arrive on the next frame (or after the preloader lifts)
 * Everything is CSS-driven; reduced motion turns it all off.
 */
export function initScrollMotion(reducedMotion) {
    if (reducedMotion) {
        document.documentElement.classList.add('ajo-motion-static');
        document.querySelectorAll('[data-reveal], [data-stagger]').forEach((el) => el.classList.add('is-in'));
        return;
    }

    const progress = document.querySelector('[data-scroll-progress]');
    if (progress instanceof HTMLElement) {
        document.documentElement.classList.add('ajo-has-scroll-progress');
        const update = () => {
            const max = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
            const ratio = Math.min(1, Math.max(0, window.scrollY / max));
            progress.style.transform = `scaleX(${ratio.toFixed(4)})`;
        };
        window.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update, { passive: true });
        update();
    }

    // Stagger groups: children receive their index for the CSS delay.
    document.querySelectorAll('[data-stagger]').forEach((group) => {
        Array.from(group.children).forEach((child, index) => {
            if (child instanceof HTMLElement) {
                child.style.setProperty('--i', String(index));
            }
        });
    });

    const targets = Array.from(document.querySelectorAll('[data-reveal], [data-stagger]'));
    if (targets.length === 0) {
        return;
    }

    const reveal = (el) => el.classList.add('is-in');

    if (!('IntersectionObserver' in window)) {
        targets.forEach(reveal);
        return;
    }

    const viewport = window.innerHeight;
    const fold = [];
    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-in');
                    entry.target.classList.remove('is-out');
                } else if (entry.boundingClientRect.top < 0) {
                    // Left through the top: ease away, so scrolling back up brings it in again.
                    entry.target.classList.remove('is-in');
                    entry.target.classList.add('is-out');
                }
            });
        },
        { rootMargin: '0px 0px -10% 0px', threshold: 0.12 },
    );

    // One observer for every target: enters with stagger, exits through the top, re-enters on the way back.
    // Fold elements get an immediate reveal after the intro, but stay observed so they can exit.
    targets.forEach((el) => {
        const top = el.getBoundingClientRect().top;
        if (top < viewport * 0.9) {
            fold.push(el);
        }
        io.observe(el);
    });

    // Fold elements arrive when the preloader lifts, so the first view is choreographed, not mid-flight.
    const revealFold = () => window.requestAnimationFrame(() => fold.forEach(reveal));
    const preloader = document.querySelector('[data-ajo-preloader]');
    if (preloader instanceof HTMLElement) {
        document.addEventListener('ajo:intro-done', revealFold, { once: true });
        // Failsafe if the event never fires (preloader removed by another path).
        window.setTimeout(() => {
            if (document.querySelector('[data-ajo-preloader]') === null) revealFold();
        }, 2800);
    } else {
        revealFold();
    }
}
