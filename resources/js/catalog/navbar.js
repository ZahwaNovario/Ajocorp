import { prefersReducedMotion } from './dom.js';

export function initNavbars() {
    const navbars = document.querySelectorAll('[data-tmpl-navbar]');

    for (const nav of navbars) {
        if (nav.dataset.tmplNavReady === '1') {
            continue;
        }
        nav.dataset.tmplNavReady = '1';

        const toggle = nav.querySelector('[data-tmpl-nav-toggle]');
        const mobile = nav.querySelector('[data-tmpl-nav-mobile]');
        const iconOpen = nav.querySelector('[data-tmpl-nav-icon-open]');
        const iconClose = nav.querySelector('[data-tmpl-nav-icon-close]');

        const setOpen = (open) => {
            if (!toggle || !mobile) {
                return;
            }

            mobile.hidden = !open;
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');

            if (iconOpen) {
                iconOpen.hidden = open;
            }
            if (iconClose) {
                iconClose.hidden = !open;
            }
        };

        if (toggle && mobile) {
            toggle.addEventListener('click', () => setOpen(mobile.hidden));

            document.addEventListener('click', (event) => {
                if (!mobile.hidden && !nav.contains(event.target)) {
                    setOpen(false);
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !mobile.hidden) {
                    setOpen(false);
                    toggle.focus();
                }
            });
        }

        let scrollTicking = false;

        const updateScrollState = () => {
            scrollTicking = false;
            nav.classList.toggle('tmpl-nav--scrolled', window.scrollY > 30);
        };

        window.addEventListener('scroll', () => {
            if (!scrollTicking) {
                scrollTicking = true;
                window.requestAnimationFrame(updateScrollState);
            }
        }, { passive: true });

        updateScrollState();

        const links = nav.querySelectorAll('[data-tmpl-nav-link]');

        for (const link of links) {
            link.addEventListener('click', (event) => {
                const href = link.getAttribute('href') || '';

                if (!href.startsWith('#') || href === '#') {
                    return;
                }

                let target = null;

                if (href !== '#top') {
                    try {
                        target = document.querySelector(href);
                    } catch {
                        target = null;
                    }

                    if (!target) {
                        return;
                    }
                }

                event.preventDefault();

                if (mobile) {
                    setOpen(false);
                }

                const behavior = prefersReducedMotion() ? 'auto' : 'smooth';

                if (!target) {
                    window.scrollTo({ top: 0, behavior });
                    return;
                }

                const top = target.getBoundingClientRect().top + window.scrollY - 80;
                window.scrollTo({ top, behavior });
            });
        }
    }
}
