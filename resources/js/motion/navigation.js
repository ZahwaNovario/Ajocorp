import { stepSpring } from './physics.js';

/**
 * Navigation choreography:
 * - floating glass shell state on scroll
 * - desktop pill nav with a spring-damped sliding thumb (Kova mechanic)
 * - editorial menu sheet on tablet/phone (Kreativy mechanic) with focus trap
 * - route curtain + progress bar (Apex Line mechanic) on internal navigation:
 *   the curtain sweeps in, the browser navigates, and the next page sweeps it out.
 */
export function initNavigation(reducedMotion) {
    const wrap = document.querySelector('[data-ajo-masthead]');
    const sheet = document.querySelector('#ajo-nav-sheet');
    const scrim = document.querySelector('[data-nav-scrim]');
    const toggle = document.querySelector('[data-mobile-nav-toggle]');
    const closeBtn = document.querySelector('[data-nav-close]');

    if (!(wrap instanceof HTMLElement) || !(sheet instanceof HTMLElement)) {
        return;
    }

    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    /* ---------- scrolled state ---------- */
    const updateScrolled = () => {
        wrap.classList.toggle('is-scrolled', window.scrollY > 20);
    };
    window.addEventListener('scroll', updateScrolled, { passive: true });
    updateScrolled();

    /* ---------- desktop pill indicator ---------- */
    const desk = wrap.querySelector('.ajo-nav-desk');
    const pill = wrap.querySelector('[data-nav-pill]');
    const items = Array.from(wrap.querySelectorAll('[data-nav-item]'));

    if (desk instanceof HTMLElement && pill instanceof HTMLElement && items.length > 0) {
        // Two paired damped springs: x and width travel together so the pill feels weighted.
        const spring = { stiffness: 320, damping: 30, mass: 1 };
        const state = { x: 0, w: 0, vx: 0, vw: 0 };
        const target = { x: 0, w: 0 };
        let raf = 0;
        let last = 0;
        let activeItem = null;

        const setUnderThumb = (item) => {
            items.forEach((el) => el.classList.toggle('is-under-thumb', el === item));
        };

        const paint = () => {
            pill.style.width = `${state.w.toFixed(2)}px`;
            pill.style.transform = `translate3d(${state.x.toFixed(2)}px, 0, 0)`;
        };

        const tick = (now) => {
            const dt = Math.min(0.032, Math.max(0.001, (now - last) / 1000));
            last = now;

            const nx = stepSpring({ value: state.x, velocity: state.vx }, target.x, spring, dt);
            const nw = stepSpring({ value: state.w, velocity: state.vw }, target.w, spring, dt);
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

        const moveTo = (item, instant = false) => {
            if (!item) {
                pill.classList.remove('is-on');
                setUnderThumb(null);
                activeItem = null;
                return;
            }
            const deskRect = desk.getBoundingClientRect();
            const r = item.getBoundingClientRect();
            const x = r.left - deskRect.left + desk.scrollLeft;
            activeItem = item;
            pill.classList.add('is-on');
            setUnderThumb(item);
            target.x = x;
            target.w = r.width;

            if (instant || reducedMotion || !finePointer) {
                cancelAnimationFrame(raf);
                raf = 0;
                state.x = x;
                state.w = r.width;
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

        const activeInitial = items.find((el) => el.classList.contains('is-active')) ?? null;
        activeItem = activeInitial;
        moveTo(activeInitial, true);

        items.forEach((item) => {
            item.addEventListener('pointerenter', () => moveTo(item));
            item.addEventListener('focus', () => moveTo(item));
        });

        desk.addEventListener('pointerleave', () => moveTo(activeItem));

        let resizeTimer = 0;
        window.addEventListener('resize', () => {
            window.clearTimeout(resizeTimer);
            resizeTimer = window.setTimeout(() => moveTo(activeItem, true), 120);
        });
    }

    /* ---------- editorial sheet ---------- */
    const setOpen = (open) => {
        if (!(toggle instanceof HTMLButtonElement)) return;

        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
        sheet.classList.toggle('is-open', open);
        sheet.classList.toggle('ajo-nav-sheet-leave', !open);
        if (open) sheet.classList.remove('ajo-nav-sheet-leave');
        if (!open) {
            window.setTimeout(() => sheet.classList.remove('ajo-nav-sheet-leave'), 320);
        }
        sheet.setAttribute('aria-hidden', open ? 'false' : 'true');
        if (open) sheet.removeAttribute('inert');
        else sheet.setAttribute('inert', '');

        if (scrim instanceof HTMLElement) {
            scrim.hidden = !open;
            requestAnimationFrame(() => scrim.classList.toggle('is-open', open));
        }

        document.documentElement.classList.toggle('ajo-nav-locked', open);

        if (open) {
            const first = sheet.querySelector('[data-nav-sheet-link]');
            window.setTimeout(() => first?.focus({ preventScroll: true }), 180);
        } else {
            closeBtn?.blur();
        }
    };

    toggle?.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
    closeBtn?.addEventListener('click', () => setOpen(false));
    scrim?.addEventListener('click', () => setOpen(false));

    sheet.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle?.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            toggle.focus();
            return;
        }

        // Focus trap while the sheet is open.
        if (event.key === 'Tab' && sheet.classList.contains('is-open')) {
            const focusables = Array.from(sheet.querySelectorAll('a[href], button:not([disabled])')).filter(
                (el) => el instanceof HTMLElement && el.offsetParent !== null,
            );
            if (focusables.length === 0) return;
            const first = focusables[0];
            const last = focusables[focusables.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });

    initRouteCurtain(reducedMotion);
}

/**
 * Two-panel skew curtain (Apex Line mechanic) re-tuned to paper palette.
 * Sweeps in, performs a real navigation, and the next page sweeps it out.
 * Same-page anchors, modifiers and external links stay native. If anything
 * throws, the browser performs a normal navigation — the user can never get
 * stuck behind the curtain.
 */
function initRouteCurtain(reducedMotion) {
    const curtain = document.querySelector('[data-route-curtain]');
    const progress = document.querySelector('[data-route-progress]');
    if (!(curtain instanceof HTMLElement)) return;

    const panels = Array.from(curtain.querySelectorAll('i'));
    const bar = progress?.querySelector('i');
    const easeOut = 'cubic-bezier(0.16, 1, 0.3, 1)';
    const easeIn = 'cubic-bezier(0.7, 0, 0.84, 0)';
    const FLAG = 'ajo:curtain-out';

    // Sweep out when we arrive from a curtained navigation.
    if (!reducedMotion) {
        let arrived = false;
        try {
            arrived = window.sessionStorage.getItem(FLAG) === '1';
            window.sessionStorage.removeItem(FLAG);
        } catch {
            arrived = false;
        }

        if (arrived) {
            curtain.style.visibility = 'visible';
            panels.forEach((p) => {
                p.style.transform = 'translate3d(0,0,0) skewX(-12deg)';
            });
            if (progress instanceof HTMLElement) progress.classList.add('is-active');
            window.requestAnimationFrame(() => {
                const out = { duration: 680, easing: easeOut, fill: 'forwards' };
                const last = panels[panels.length - 1].animate(
                    [{ transform: 'translate3d(0,0,0) skewX(-12deg)' }, { transform: 'translate3d(112%,0,0) skewX(-12deg)' }],
                    out,
                );
                panels.slice(0, -1).forEach((p, i) => {
                    p.animate(
                        [{ transform: 'translate3d(0,0,0) skewX(-12deg)' }, { transform: 'translate3d(112%,0,0) skewX(-12deg)' }],
                        { ...out, delay: 70 + i * 30 },
                    );
                });
                last.onfinish = () => {
                    curtain.style.visibility = 'hidden';
                    panels.forEach((p) => {
                        p.style.transform = '';
                        p.getAnimations().forEach((anim) => anim.cancel());
                    });
                    if (progress instanceof HTMLElement) progress.classList.remove('is-active');
                };
            });
        }
    }

    const sameOrigin = (href) => {
        try {
            return new URL(href, window.location.href).origin === window.location.origin;
        } catch {
            return false;
        }
    };

    const shouldSkip = (a, event) => {
        if (!(a instanceof HTMLAnchorElement)) return true;
        if (event.defaultPrevented) return true;
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return true;
        if (a.target && a.target !== '_self') return true;
        if (a.hasAttribute('download')) return true;
        const href = a.getAttribute('href') || '';
        if (href === '' || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) return true;
        if (!sameOrigin(a.href)) return true;
        const url = new URL(a.href, window.location.href);
        // Hash links and query-only changes on this same page stay native.
        if (url.pathname === window.location.pathname) return true;
        if (url.pathname.startsWith('/admin') || url.pathname.startsWith('/auth')) return true;
        return false;
    };

    let busy = false;

    document.addEventListener('click', (event) => {
        const a = event.target instanceof Element ? event.target.closest('a') : null;
        if (shouldSkip(a, event) || busy) return;

        if (reducedMotion) {
            return; // native navigation, no curtain
        }

        event.preventDefault();
        busy = true;
        const url = new URL(a.href, window.location.href);

        try {
            window.sessionStorage.setItem(FLAG, '1');
        } catch {
            // Navigation still works without the flag.
        }

        curtain.style.visibility = 'visible';
        if (progress instanceof HTMLElement) progress.classList.add('is-active');
        if (bar instanceof HTMLElement) {
            bar.style.transition = 'none';
            bar.style.transform = 'scaleX(0)';
            void bar.offsetWidth;
            bar.style.transition = 'transform 620ms cubic-bezier(0.16, 1, 0.3, 1)';
            bar.style.transform = 'scaleX(0.8)';
        }

        const timings = { duration: 300, easing: easeIn, fill: 'forwards' };
        const lastIn = panels[panels.length - 1].animate(
            [{ transform: 'translate3d(-112%,0,0) skewX(-12deg)' }, { transform: 'translate3d(0,0,0) skewX(-12deg)' }],
            timings,
        );
        panels.slice(0, -1).forEach((p, i) => {
            p.animate(
                [{ transform: 'translate3d(-112%,0,0) skewX(-12deg)' }, { transform: 'translate3d(0,0,0) skewX(-12deg)' }],
                { ...timings, delay: 60 + i * 25 },
            );
        });

        const go = () => {
            window.location.href = url.pathname + url.search + url.hash;
        };
        lastIn.onfinish = go;
        // Failsafe: if the animation never fires (hidden tab, etc.), navigate anyway.
        window.setTimeout(() => {
            if (busy) go();
        }, 900);
    });
}
