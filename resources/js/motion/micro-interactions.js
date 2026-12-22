import { SPRING_PRESETS, stepSpring2D, computeTilt } from './physics.js';

/**
 * Tactile studio micro-interactions:
 * - magnetic pill CTA with damped spring physics
 * - pointer spotlight on surfaces marked [data-spotlight]
 * - capability accordion deck (single open row, prev/next, keyboard)
 * - hero system-map layer switcher
 * - accessible mobile navigation drawer
 * - single-flight inquiry submit lock
 */
export function initMicroInteractions(reducedMotion) {
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    // Layer reveal only works once the accordion can animate; before JS the panels stay open.
    const deck = document.querySelector('[data-cap-deck]');
    if (deck) deck.classList.add('ajo-cap-live');

    if (finePointer && !reducedMotion) {
        initMagneticButtons();
        initSpotlightSurfaces();
        initTiltSurfaces();
    }

    initCapabilityDeck();
    initSystemMap();
    initSingleFlightForms();
}

function initMagneticButtons() {
    const buttons = document.querySelectorAll('[data-magnetic]');

    buttons.forEach((button) => {
        if (!(button instanceof HTMLElement)) return;

        const state = { x: 0, y: 0, vx: 0, vy: 0, settled: true };
        const target = { x: 0, y: 0 };
        let rafId = 0;
        let lastTime = 0;
        const maxPull = Number.parseFloat(button.dataset.magneticStrength || '8');

        const tick = (now) => {
            const dt = (now - lastTime) / 1000;
            lastTime = now;

            const next = stepSpring2D(state, target, SPRING_PRESETS.snappy, dt);
            state.x = next.x;
            state.y = next.y;
            state.settled = next.settled;

            button.style.transform = `translate3d(${state.x.toFixed(2)}px, ${state.y.toFixed(2)}px, 0)`;

            if (!state.settled) {
                rafId = window.requestAnimationFrame(tick);
            } else {
                rafId = 0;
                if (target.x === 0 && target.y === 0) {
                    button.style.transform = '';
                }
            }
        };

        const ensureRunning = () => {
            if (!rafId) {
                lastTime = performance.now();
                rafId = window.requestAnimationFrame(tick);
            }
        };

        button.addEventListener('pointermove', (event) => {
            const rect = button.getBoundingClientRect();
            const relX = (event.clientX - rect.left) / Math.max(1, rect.width) - 0.5;
            const relY = (event.clientY - rect.top) / Math.max(1, rect.height) - 0.5;

            target.x = relX * 2 * maxPull;
            target.y = relY * 2 * maxPull;
            ensureRunning();
        });

        button.addEventListener('pointerleave', () => {
            target.x = 0;
            target.y = 0;
            ensureRunning();
        });
    });
}

function initTiltSurfaces() {
    const surfaces = document.querySelectorAll('[data-tilt]');
    if (surfaces.length === 0) return;

    surfaces.forEach((surface) => {
        if (!(surface instanceof HTMLElement)) return;

        let raf = 0;
        const target = { rx: 0, ry: 0 };
        const state = { rx: 0, ry: 0 };
        let last = 0;

        const apply = () => {
            surface.style.setProperty('--tilt-rx', state.rx.toFixed(2) + 'deg');
            surface.style.setProperty('--tilt-ry', state.ry.toFixed(2) + 'deg');
        };

        const settle = (now) => {
            const dt = Math.min(0.032, Math.max(0.001, (now - last) / 1000));
            last = now;
            state.rx += (target.rx - state.rx) * Math.min(1, dt * 16);
            state.ry += (target.ry - state.ry) * Math.min(1, dt * 16);
            apply();

            if (Math.abs(target.rx - state.rx) > 0.01 || Math.abs(target.ry - state.ry) > 0.01) {
                raf = window.requestAnimationFrame(settle);
            } else {
                raf = 0;
            }
        };

        const kick = () => {
            if (!raf) {
                last = performance.now();
                raf = window.requestAnimationFrame(settle);
            }
        };

        surface.addEventListener('pointermove', (event) => {
            const rect = surface.getBoundingClientRect();
            const nx = (event.clientX - rect.left) / Math.max(1, rect.width) - 0.5;
            const ny = (event.clientY - rect.top) / Math.max(1, rect.height) - 0.5;
            const angles = computeTilt(nx, ny, 2.2);
            target.rx = angles.rx;
            target.ry = angles.ry;
            kick();
        });

        surface.addEventListener('pointerleave', () => {
            target.rx = 0;
            target.ry = 0;
            kick();
        });
    });
}

function initSpotlightSurfaces() {
    document.querySelectorAll('[data-spotlight="true"]').forEach((surface) => {
        if (!(surface instanceof HTMLElement)) return;

        surface.addEventListener('pointermove', (event) => {
            const rect = surface.getBoundingClientRect();
            surface.style.setProperty('--spotlight-x', `${event.clientX - rect.left}px`);
            surface.style.setProperty('--spotlight-y', `${event.clientY - rect.top}px`);
            surface.style.setProperty('--spotlight-opacity', '1');
        });

        surface.addEventListener('pointerleave', () => {
            surface.style.setProperty('--spotlight-opacity', '0');
        });
    });
}

function initCapabilityDeck() {
    const deck = document.querySelector('[data-cap-deck]');
    if (!(deck instanceof HTMLElement)) return;

    const rows = Array.from(deck.querySelectorAll('[data-pillar-tab]'));
    const counter = deck.querySelector('[data-pillar-counter]');
    const prevBtn = deck.querySelector('[data-pillar-prev]');
    const nextBtn = deck.querySelector('[data-pillar-next]');

    if (rows.length === 0) return;

    let active = Math.max(0, rows.findIndex((row) => row.closest('[data-cap-row]')?.getAttribute('data-open') === 'true'));

    const setOpen = (nextIndex, focus = false) => {
        const total = rows.length;
        active = ((nextIndex % total) + total) % total;

        rows.forEach((row, i) => {
            const holder = row.closest('[data-cap-row]');
            const open = i === active;
            row.setAttribute('aria-expanded', open ? 'true' : 'false');
            holder?.setAttribute('data-open', open ? 'true' : 'false');
            const panel = holder?.querySelector('[data-pillar-panel]');
            if (panel) {
                panel.toggleAttribute('inert', !open);
                panel.setAttribute('aria-hidden', open ? 'false' : 'true');
            }
        });

        if (counter) {
            counter.textContent = `${String(active + 1).padStart(2, '0')} / ${String(total).padStart(2, '0')}`;
        }

        if (focus) {
            rows[active]?.focus();
        }
    };

    rows.forEach((row, index) => {
        row.addEventListener('click', () => setOpen(index));
        row.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown' || event.key === 'ArrowRight') {
                event.preventDefault();
                setOpen(index + 1, true);
            } else if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') {
                event.preventDefault();
                setOpen(index - 1, true);
            } else if (event.key === 'Home') {
                event.preventDefault();
                setOpen(0, true);
            } else if (event.key === 'End') {
                event.preventDefault();
                setOpen(rows.length - 1, true);
            }
        });
    });

    prevBtn?.addEventListener('click', () => setOpen(active - 1));
    nextBtn?.addEventListener('click', () => setOpen(active + 1));

    setOpen(active);
}

function initSystemMap() {
    const map = document.querySelector('[data-system-map]');
    if (!(map instanceof HTMLElement)) return;

    const tabs = Array.from(map.querySelectorAll('[data-map-tab]'));
    const layers = Array.from(map.querySelectorAll('[data-map-layer]'));

    if (tabs.length === 0 || layers.length === 0) return;

    const select = (key, focus = false) => {
        tabs.forEach((tab) => {
            const selected = tab.dataset.mapTarget === key;
            tab.setAttribute('aria-selected', selected ? 'true' : 'false');
            tab.setAttribute('tabindex', selected ? '0' : '-1');
            if (selected && focus) tab.focus();
        });

        layers.forEach((layer) => {
            layer.setAttribute('data-active', layer.dataset.mapLayer === key ? 'true' : 'false');
        });
    };

    tabs.forEach((tab, index) => {
        const key = tab.dataset.mapTarget;
        tab.addEventListener('click', () => select(key));
        tab.addEventListener('keydown', (event) => {
            if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') return;
            event.preventDefault();
            const next = event.key === 'ArrowRight' ? (index + 1) % tabs.length : (index - 1 + tabs.length) % tabs.length;
            select(tabs[next].dataset.mapTarget, true);
        });
    });

    select(tabs.find((tab) => tab.getAttribute('aria-selected') === 'true')?.dataset.mapTarget ?? tabs[0].dataset.mapTarget);
}

function initSingleFlightForms() {
    const forms = document.querySelectorAll('[data-single-flight-form]');

    forms.forEach((form) => {
        if (!(form instanceof HTMLFormElement)) return;

        let submitting = false;
        const submitBtn = form.querySelector('button[type="submit"]');
        const labelEl = submitBtn?.querySelector('[data-submit-label]');
        const loadingEl = submitBtn?.querySelector('[data-submit-loading]');

        form.addEventListener('submit', (event) => {
            if (submitting) {
                event.preventDefault();
                return;
            }

            submitting = true;

            if (submitBtn instanceof HTMLButtonElement) {
                submitBtn.setAttribute('aria-busy', 'true');
                window.queueMicrotask(() => {
                    submitBtn.disabled = true;
                });
            }

            labelEl?.classList.add('hidden');
            loadingEl?.classList.remove('hidden');
        });

        window.addEventListener('pageshow', () => {
            submitting = false;
            if (submitBtn instanceof HTMLButtonElement) {
                submitBtn.disabled = false;
                submitBtn.removeAttribute('aria-busy');
            }
            labelEl?.classList.remove('hidden');
            loadingEl?.classList.add('hidden');
        });
    });
}
