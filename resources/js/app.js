import { initAmbientField } from './motion/ambient-field.js';
import { initMicroInteractions } from './motion/micro-interactions.js';
import { initNavigation } from './motion/navigation.js';
import { initPreloader } from './motion/preloader.js';
import { initScrollChoreography } from './motion/scroll-choreography.js';
import { initScrollMotion } from './motion/scroll-motion.js';
import { initSubTabs } from './motion/sub-tabs.js';

function initHeroTitle() {
    const title = document.querySelector('[data-hero-title]');
    if (!title) return;

    const text = title.textContent.trim();
    if (!text) return;

    const words = text.split(/\s+/);
    const fragment = document.createDocumentFragment();
    title.setAttribute('aria-label', text);
    title.textContent = '';
    title.classList.add('ajo-hero-words');
    words.forEach((word, index) => {
        const span = document.createElement('span');
        span.className = 'ajo-word-rise';
        span.style.setProperty('--w', String(index));
        span.setAttribute('aria-hidden', 'true');
        span.textContent = word;
        fragment.append(span);
        if (index < words.length - 1) {
            fragment.append(document.createTextNode(' '));
        }
    });
    title.append(fragment);
}

function boot() {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    initHeroTitle();
    if (!document.querySelector('[data-ajo-preloader]')) {
        document.documentElement.classList.add('ajo-intro-ready');
    }
    initPreloader(reducedMotion);
    initNavigation(reducedMotion);
    initAmbientField(reducedMotion);
    initScrollChoreography(reducedMotion);
    initScrollMotion(reducedMotion);
    initSubTabs(reducedMotion);
    initMicroInteractions(reducedMotion);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
    boot();
}
