import { initAudioToggles } from './catalog/audio.js';
import { initCart } from './catalog/cart.js';
import { initCountdowns } from './catalog/countdown.js';
import { initExperienceCanvases } from './catalog/experience-canvas.js';
import { initFabs } from './catalog/fab.js';
import { initForms } from './catalog/form.js';
import { initLightboxes } from './catalog/lightbox.js';
import { initNavbars } from './catalog/navbar.js';
import { initReveal } from './catalog/reveal.js';

function safe(label, callback) {
    try {
        callback();
    } catch (error) {
        console.error(`[catalog-preview] ${label} failed:`, error);
    }
}

function boot() {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    safe('navbar', () => initNavbars());
    safe('form', () => initForms());
    safe('cart', () => initCart());
    safe('fab', () => initFabs());
    safe('lightbox', () => initLightboxes());
    safe('countdown', () => initCountdowns());
    safe('audio', () => initAudioToggles());
    safe('experience canvas', () => initExperienceCanvases());
    safe('reveal', () => initReveal(reducedMotion));
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
    boot();
}
