(function () {
    'use strict';

    function init(root) {
        var skeleton = root.querySelector('[data-hero-skeleton]');
        var heroContent = root.querySelector('[data-hero-content]');
        if (skeleton && heroContent) {
            window.setTimeout(function () {
                skeleton.hidden = true;
                heroContent.hidden = false;
            }, 120);
        }

        var target = new Date('2026-08-07T16:00:00+08:00').getTime();
        var cd = {
            d: root.querySelector('[data-cd="d"]'),
            h: root.querySelector('[data-cd="h"]'),
            m: root.querySelector('[data-cd="m"]'),
            s: root.querySelector('[data-cd="s"]'),
        };

        function pad(value) {
            return String(value).padStart(2, '0');
        }

        function paintCountdown() {
            var diff = Math.max(0, target - Date.now());
            var days = Math.floor(diff / (1000 * 60 * 60 * 24));
            var hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
            var minutes = Math.floor((diff / (1000 * 60)) % 60);
            var seconds = Math.floor((diff / 1000) % 60);
            if (cd.d) cd.d.textContent = pad(days);
            if (cd.h) cd.h.textContent = pad(hours);
            if (cd.m) cd.m.textContent = pad(minutes);
            if (cd.s) cd.s.textContent = pad(seconds);
        }

        if (cd.d || cd.h || cd.m || cd.s) {
            paintCountdown();
            window.setInterval(paintCountdown, 1000);
        }

        var nightTabs = Array.prototype.slice.call(root.querySelectorAll('[data-night-tab]'));
        var nightLists = Array.prototype.slice.call(root.querySelectorAll('[data-night-list]'));
        var nightRows = Array.prototype.slice.call(root.querySelectorAll('[data-night-rows]'));

        function setNight(index) {
            nightTabs.forEach(function (tab) {
                tab.setAttribute('aria-pressed', Number(tab.dataset.nightTab) === index ? 'true' : 'false');
            });
            nightLists.forEach(function (list) {
                list.hidden = Number(list.dataset.nightList) !== index;
            });
            nightRows.forEach(function (rows) {
                rows.hidden = Number(rows.dataset.nightRows) !== index;
            });
        }

        nightTabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                setNight(Number(tab.dataset.nightTab));
            });
        });

        var tiers = Array.prototype.slice.call(root.querySelectorAll('[data-tier]'));

        function selectTier(id) {
            tiers.forEach(function (tier) {
                var active = tier.dataset.tier === id;
                tier.dataset.selected = active ? 'true' : 'false';
                tier.setAttribute('aria-checked', active ? 'true' : 'false');
            });
        }

        tiers.forEach(function (tier) {
            tier.addEventListener('click', function (event) {
                if (event.target.closest('[data-tier-cta]')) {
                    event.preventDefault();
                }
                selectTier(tier.dataset.tier);
            });
            tier.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    selectTier(tier.dataset.tier);
                }
            });
        });

        var faqItems = Array.prototype.slice.call(root.querySelectorAll('[data-faq]'));
        var openFaq = null;

        function setFaq(index) {
            openFaq = index;
            faqItems.forEach(function (item) {
                var active = Number(item.dataset.faq) === index;
                item.dataset.open = active ? 'true' : 'false';
                var toggle = item.querySelector('[data-faq-toggle]');
                var panel = item.querySelector('[data-faq-panel]');
                if (toggle) {
                    toggle.setAttribute('aria-expanded', active ? 'true' : 'false');
                }
                if (panel) {
                    panel.hidden = !active;
                }
            });
        }

        faqItems.forEach(function (item) {
            var toggle = item.querySelector('[data-faq-toggle]');
            if (!toggle) {
                return;
            }
            toggle.addEventListener('click', function () {
                var index = Number(item.dataset.faq);
                setFaq(openFaq === index ? null : index);
            });
        });
    }

    function boot() {
        var root = document.querySelector('[data-preview-root="event-2"]');
        if (root) {
            init(root);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
