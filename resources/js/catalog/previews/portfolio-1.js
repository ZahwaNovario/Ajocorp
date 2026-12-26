(function () {
    'use strict';

    function init() {
        const root = document.querySelector('[data-preview-root="portfolio-1"]');
        if (!root) {
            return;
        }

        initCaseFilter(root);
        initCounters(root);
        initHeroScrollCue(root);
    }

    function initCaseFilter(root) {
        const buttons = Array.from(root.querySelectorAll('[data-case-filter]'));
        const cards = Array.from(root.querySelectorAll('[data-case-tag]'));
        const count = root.querySelector('[data-case-count]');

        if (!buttons.length || !cards.length) {
            return;
        }

        function applyFilter(tag) {
            let shown = 0;

            for (const card of cards) {
                const matches = tag === 'Semua' || card.dataset.caseTag === tag;
                card.hidden = !matches;
                if (matches) {
                    shown++;
                }
            }

            for (const button of buttons) {
                const active = button.dataset.caseFilter === tag;
                button.classList.toggle('gp-filter--active', active);
                button.setAttribute('aria-pressed', active ? 'true' : 'false');
            }

            if (count) {
                count.textContent = 'Menampilkan ' + shown + ' dari ' + cards.length;
            }
        }

        for (const button of buttons) {
            button.addEventListener('click', function () {
                applyFilter(button.dataset.caseFilter || 'Semua');
            });
        }
    }

    function initCounters(root) {
        const statsSection = root.querySelector('[data-stats]');
        const counters = Array.from(root.querySelectorAll('[data-counter]'));

        if (!statsSection || !counters.length) {
            return;
        }

        let animated = false;
        let observer = null;

        function renderFinal() {
            for (const counter of counters) {
                counter.textContent = String(Number(counter.dataset.count) || 0);
            }
        }

        function animate() {
            if (animated) {
                return;
            }
            animated = true;

            if (observer) {
                observer.disconnect();
                observer = null;
            }

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                renderFinal();
                return;
            }

            const duration = 1800;
            const start = performance.now();

            function tick(now) {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);

                for (const counter of counters) {
                    const target = Number(counter.dataset.count) || 0;
                    counter.textContent = String(Math.round(target * eased));
                }

                if (progress < 1) {
                    requestAnimationFrame(tick);
                } else {
                    renderFinal();
                }
            }

            requestAnimationFrame(tick);
        }

        if (!('IntersectionObserver' in window)) {
            animate();
            return;
        }

        observer = new IntersectionObserver(function (entries) {
            for (const entry of entries) {
                if (entry.isIntersecting) {
                    animate();
                }
            }
        }, { threshold: 0.3 });

        observer.observe(statsSection);
    }

    function initHeroScrollCue(root) {
        const hero = root.querySelector('[data-hero]');
        const cue = root.querySelector('[data-hero-scroll]');

        if (!hero || !cue || !('IntersectionObserver' in window)) {
            return;
        }

        const observer = new IntersectionObserver(function (entries) {
            const entry = entries[0];
            cue.hidden = !(entry && entry.isIntersecting);
        }, { threshold: 0.1 });

        observer.observe(hero);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
