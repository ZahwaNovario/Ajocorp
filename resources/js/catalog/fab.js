export function initFabs() {
    const fabs = document.querySelectorAll('[data-tmpl-fab]');

    for (const fab of fabs) {
        if (fab.dataset.tmplFabReady === '1') {
            continue;
        }
        fab.dataset.tmplFabReady = '1';

        const trigger = fab.querySelector('[data-fab-trigger]');
        const menu = fab.querySelector('[data-fab-menu]');
        const iconOpen = fab.querySelector('[data-fab-icon-open]');
        const iconClose = fab.querySelector('[data-fab-icon-close]');
        const pulse = fab.querySelector('[data-fab-pulse]');
        const delay = Math.max(0, Number(fab.dataset.fabDelay || 0) || 0);

        fab.dataset.fabState = 'pending';
        window.setTimeout(() => {
            fab.dataset.fabState = 'visible';
        }, delay);

        const setOpen = (open) => {
            if (!trigger || !menu) {
                return;
            }

            menu.hidden = !open;
            trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            trigger.setAttribute('aria-label', open ? 'Tutup pilihan chat' : 'Buka pilihan chat WhatsApp');

            if (iconOpen) {
                iconOpen.hidden = open;
            }
            if (iconClose) {
                iconClose.hidden = !open;
            }
            if (pulse) {
                pulse.hidden = open;
            }
        };

        if (!trigger || !menu) {
            continue;
        }

        trigger.addEventListener('click', () => setOpen(menu.hidden));

        menu.querySelectorAll('[data-fab-item]').forEach((item) => {
            item.addEventListener('click', () => setOpen(false));
        });

        document.addEventListener('click', (event) => {
            if (!menu.hidden && !fab.contains(event.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !menu.hidden) {
                setOpen(false);
                trigger.focus();
            }
        });
    }
}
