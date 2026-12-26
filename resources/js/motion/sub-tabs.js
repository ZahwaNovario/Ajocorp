import { stepSpring } from './physics.js';

/**
 * Sub-tab bars with a sliding thumb (Apex Line "stk" mechanic). The thumb is
 * driven by a damped spring so it carries weight, overshoots slightly and
 * settles — the same physics as the desktop nav pill.
 */
export function initSubTabs(reducedMotion = false) {
    const bars = Array.from(document.querySelectorAll('[data-subtabs]'));

    bars.forEach((bar) => {
        const tabs = Array.from(bar.querySelectorAll('.ajo-subtab'));
        const thumb = bar.querySelector('[data-subtab-thumb]');
        if (tabs.length === 0 || !(thumb instanceof HTMLElement)) return;

        const metrics = () => {
            const barRect = bar.getBoundingClientRect();
            return (tab) => {
                const r = tab.getBoundingClientRect();
                return { x: r.left - barRect.left + bar.scrollLeft, w: r.width };
            };
        };

        // Thumb position/width springs (px). Two independent oscillators, same config.
        const springCfg = { stiffness: 320, damping: 30, mass: 1 };
        const state = { x: 0, w: 0, vx: 0, vw: 0 };
        let target = { x: 0, w: 0 };
        let raf = 0;
        let last = 0;

        const paint = () => {
            thumb.style.width = `${state.w.toFixed(2)}px`;
            thumb.style.transform = `translate3d(${state.x.toFixed(2)}px, 0, 0)`;
        };

        const tick = (now) => {
            const dt = Math.min(0.032, Math.max(0.001, (now - last) / 1000));
            last = now;

            const nx = stepSpring({ value: state.x, velocity: state.vx }, target.x, springCfg, dt);
            const nw = stepSpring({ value: state.w, velocity: state.vw }, target.w, springCfg, dt);
            state.x = nx.value;
            state.vx = nx.velocity;
            state.w = nw.value;
            state.vw = nw.velocity;
            paint();

            if (!nx.settled || !nw.settled) {
                raf = requestAnimationFrame(tick);
            } else {
                raf = 0;
            }
        };

        const place = (tab, instant = false) => {
            if (!tab) return;
            const m = metrics()(tab);
            target = { x: m.x, w: m.w };

            if (instant || reducedMotion) {
                cancelAnimationFrame(raf);
                raf = 0;
                state.x = m.x;
                state.w = m.w;
                state.vx = 0;
                state.vw = 0;
                paint();
                return;
            }

            if (!raf) {
                last = performance.now();
                raf = requestAnimationFrame(tick);
            }
        };

        let activeTab = null;

        const setUnderThumb = (tab) => {
            tabs.forEach((t) => t.classList.toggle('is-under-thumb', t === tab));
        };

        const select = (tab, instant = false) => {
            activeTab = tab;
            tabs.forEach((t) => {
                const on = t === tab;
                t.setAttribute('aria-selected', on ? 'true' : 'false');
                if (on) t.setAttribute('aria-current', 'true');
                else t.removeAttribute('aria-current');
            });
            setUnderThumb(tab);
            place(tab, instant);
        };

        const preview = (tab) => {
            if (!tab) {
                setUnderThumb(activeTab);
                place(activeTab);
                return;
            }
            setUnderThumb(tab);
            place(tab);
        };

        const initial = tabs.find((t) => t.getAttribute('aria-selected') === 'true') ?? tabs[0];
        activeTab = initial;
        requestAnimationFrame(() => select(initial, true));

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => select(tab));
            tab.addEventListener('pointerenter', () => preview(tab));
            tab.addEventListener('focus', () => {
                preview(tab);
                justifyActive(tab);
            });
        });

        bar.addEventListener('pointerleave', () => preview(null));
        bar.addEventListener('focusout', (event) => {
            if (!bar.contains(event.relatedTarget)) {
                preview(null);
            }
        });

        const justifyActive = (tab) => {
            if (!tab) return;
            const targetX = tab.offsetLeft - 24;
            if (targetX > 0 && tab.parentElement.scrollWidth > tab.parentElement.clientWidth) {
                tab.parentElement.scrollTo({ left: targetX, behavior: reducedMotion ? 'auto' : 'smooth' });
            }
        };

        let resizeTimer = 0;
        window.addEventListener('resize', () => {
            window.clearTimeout(resizeTimer);
            resizeTimer = window.setTimeout(() => {
                place(activeTab ?? tabs.find((t) => t.getAttribute('aria-selected') === 'true') ?? tabs[0], true);
            }, 120);
        });
    });
}
