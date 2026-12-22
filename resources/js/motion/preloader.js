import { gsap } from 'gsap';

const STORAGE_KEY = 'ajocorp_intro_seen';

/**
 * Tile-grid curtain preloader (heydaysss mechanic): 24 paper tiles assemble in a
 * staggered wave behind the wordmark and counter, then the whole board lifts.
 * Skipped after the first visit in a session and under prefers-reduced-motion.
 */
export function initPreloader(reducedMotion) {
    const preloader = document.querySelector('[data-ajo-preloader]');

    if (!preloader) {
        return;
    }

    const alreadySeen = (() => {
        try {
            return window.sessionStorage.getItem(STORAGE_KEY) === '1';
        } catch {
            return false;
        }
    })();

    if (reducedMotion || alreadySeen) {
        preloader.remove();
        document.documentElement.classList.add('ajo-intro-ready');
        document.dispatchEvent(new CustomEvent('ajo:intro-done'));
        return;
    }

    try {
        window.sessionStorage.setItem(STORAGE_KEY, '1');
    } catch {
        // Ignore storage failures in strict privacy modes.
    }

    const tiles = Array.from(preloader.querySelectorAll('[data-preloader-tile]'));
    const counterEl = preloader.querySelector('[data-preloader-counter]');
    const coreEl = preloader.querySelector('[data-preloader-core]');

    const counterState = { value: 0 };

    const failsafe = window.setTimeout(() => {
        preloader.remove();
        document.documentElement.classList.add('ajo-intro-ready');
        document.dispatchEvent(new CustomEvent('ajo:intro-done'));
    }, 2600);

    const timeline = gsap.timeline({
        onComplete: () => {
            window.clearTimeout(failsafe);
            preloader.setAttribute('data-state', 'done');
            preloader.remove();
            document.documentElement.classList.add('ajo-intro-ready');
            document.dispatchEvent(new CustomEvent('ajo:intro-done'));
        },
    });

    timeline
        // Tiles fall in under gravity: short ease-in drop, then a soft squash landing.
        .fromTo(
            tiles,
            { yPercent: -38, scaleY: 1.12, scaleX: 0.94, opacity: 0 },
            {
                yPercent: 0,
                scaleY: 1,
                scaleX: 1,
                opacity: 1,
                duration: 0.58,
                ease: 'power3.out',
                stagger: { each: 0.011, from: 'center', grid: [4, 6] },
            },
            0,
        )
        .to(
            counterState,
            {
                value: 100,
                duration: 0.82,
                ease: 'power2.inOut',
                onUpdate: () => {
                    if (counterEl) {
                        counterEl.textContent = String(Math.round(counterState.value)).padStart(2, '0');
                    }
                },
            },
            0.08,
        )
        .to(
            coreEl,
            {
                y: -22,
                opacity: 0,
                duration: 0.34,
                ease: 'power3.in',
            },
            0.86,
        )
        .to(
            tiles,
            {
                scaleY: 0.001,
                duration: 0.7,
                ease: 'expo.inOut',
                stagger: { each: 0.014, from: 'edges' },
            },
            0.96,
        )
        .to(
            preloader,
            {
                yPercent: -100,
                duration: 0.52,
                ease: 'expo.inOut',
            },
            1.18,
        );
}
