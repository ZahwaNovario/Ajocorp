import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import { computeDwellProgress } from './physics.js';

gsap.registerPlugin(ScrollTrigger);

/**
 * Lenis inertia scroll, masthead state, and the pinned dark dwell stage
 * ("efek jeda", every.com). Reveals, reading progress and stagger are owned
 * by scroll-motion.js (CSS-driven, no ScrollTrigger.batch).
 */
export function initScrollChoreography(reducedMotion) {
    const masthead = document.querySelector('[data-ajo-masthead]');
    if (masthead) {
        const onScroll = () => masthead.classList.toggle('is-scrolled', window.scrollY > 24);
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    let lenis = null;

    if (!reducedMotion && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        lenis = new Lenis({
            duration: 1.15,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true,
            wheelMultiplier: 0.95,
        });

        lenis.on('scroll', ScrollTrigger.update);

        gsap.ticker.add((time) => {
            lenis.raf(time * 1000);
        });
        gsap.ticker.lagSmoothing(0);
    }

    initDwell();

    const refresh = () => ScrollTrigger.refresh();

    if (document.fonts) {
        document.fonts.ready.then(refresh).catch(() => {});
    }

    window.addEventListener('load', refresh, { once: true });
    document.addEventListener('ajo:intro-done', refresh);

    if ('ResizeObserver' in window) {
        let refreshTimer = null;
        const observer = new ResizeObserver(() => {
            window.clearTimeout(refreshTimer);
            refreshTimer = window.setTimeout(refresh, 150);
        });

        observer.observe(document.body);
    }

    return lenis;
}

function initDwell() {
    const viewport = document.querySelector('[data-dwell-viewport]');

    if (!viewport) {
        return;
    }

    const panels = Array.from(viewport.querySelectorAll('[data-dwell-panel]'));
    const nodes = Array.from(document.querySelectorAll('[data-blueprint-node]'));
    const paths = Array.from(document.querySelectorAll('[data-blueprint-path]'));
    const readout = document.querySelector('[data-dwell-readout]');
    const progressBar = document.querySelector('[data-dwell-progress]');

    if (panels.length === 0) {
        return;
    }

    const total = panels.length;

    const setActive = (index) => {
        const clamped = Math.min(total - 1, Math.max(0, index));

        panels.forEach((panel, idx) => {
            panel.setAttribute('data-active', idx === clamped ? 'true' : 'false');
        });
        nodes.forEach((node, idx) => node.setAttribute('data-active', idx === clamped ? 'true' : 'false'));
        paths.forEach((path, idx) => path.setAttribute('data-active', idx === clamped - 1 ? 'true' : 'false'));
        if (readout) {
            readout.textContent = `${String(clamped + 1).padStart(2, '0')} / ${String(total).padStart(2, '0')}`;
        }
    };

    const mm = gsap.matchMedia();

    mm.add('(min-width: 1024px) and (prefers-reduced-motion: no-preference)', () => {
        viewport.setAttribute('data-dwell-mode', 'pinned');

        panels.forEach((panel, idx) => {
            gsap.set(panel, { y: idx === 0 ? 0 : 48, opacity: idx === 0 ? 1 : 0 });
        });

        const timeline = gsap.timeline({
            defaults: { ease: 'power2.inOut' },
            scrollTrigger: {
                trigger: viewport,
                start: 'top top',
                end: '+=220%',
                pin: true,
                scrub: 0.55,
                anticipatePin: 1,
                invalidateOnRefresh: true,
                onUpdate: (self) => {
                    const state = computeDwellProgress(self.progress, total, 0.7);
                    setActive(state.activeIndex);
                    if (progressBar) {
                        progressBar.style.transform = `scaleX(${Math.max(0.04, self.progress)})`;
                    }
                },
            },
        });

        // Hold · transition · hold · transition · hold. The plateaus are the
        // dwell the reader gets to absorb each phase before the next arrives.
        for (let i = 0; i < total - 1; i += 1) {
            const at = 0.82 + i * 1.02;
            timeline
                .to(panels[i], { y: -44, opacity: 0, duration: 0.38 }, at)
                .fromTo(panels[i + 1], { y: 48, opacity: 0 }, { y: 0, opacity: 1, duration: 0.46 }, at + 0.04);
        }
        timeline.set({}, {}, 3);

        setActive(0);

        return () => {
            viewport.removeAttribute('data-dwell-mode');
            panels.forEach((panel) => gsap.set(panel, { clearProps: 'all' }));
        };
    });

    mm.add('(max-width: 1023px), (prefers-reduced-motion: reduce)', () => {
        viewport.removeAttribute('data-dwell-mode');
        panels.forEach((panel) => {
            panel.setAttribute('data-active', 'true');
        });
        nodes.forEach((node) => node.setAttribute('data-active', 'true'));
        if (progressBar) {
            progressBar.style.transform = 'scaleX(1)';
        }
    });
}
