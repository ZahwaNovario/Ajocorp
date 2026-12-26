(function () {
    'use strict';

    function init(root) {
        var skeleton = root.querySelector('[data-hero-skeleton]');
        var heroContent = root.querySelector('[data-hero-content]');
        if (skeleton && heroContent) {
            window.setTimeout(function () {
                skeleton.hidden = true;
                heroContent.hidden = false;
            }, 300);
        }

        var activeDay = 1;
        var activeTrack = 'semua';

        var dayControls = Array.prototype.slice.call(root.querySelectorAll('[data-day-pill], [data-day-tab]'));
        var trackControls = Array.prototype.slice.call(root.querySelectorAll('[data-track-pill]'));
        var dayLists = Array.prototype.slice.call(root.querySelectorAll('[data-day-list]'));
        var scheduleItems = Array.prototype.slice.call(root.querySelectorAll('[data-schedule-item]'));
        var speakerCards = Array.prototype.slice.call(root.querySelectorAll('[data-speaker]'));

        function applyFilter() {
            dayControls.forEach(function (control) {
                var value = 'dayPill' in control.dataset
                    ? Number(control.dataset.dayPill)
                    : Number(control.dataset.dayTab);
                control.dataset.active = value === activeDay ? 'true' : 'false';
            });

            trackControls.forEach(function (control) {
                control.dataset.active = control.dataset.trackPill === activeTrack ? 'true' : 'false';
            });

            dayLists.forEach(function (list) {
                list.hidden = Number(list.dataset.dayList) !== activeDay;
            });

            scheduleItems.forEach(function (item) {
                var visible = activeTrack === 'semua'
                    || item.dataset.track === 'semua'
                    || item.dataset.track === activeTrack;
                item.hidden = !visible;
            });

            var featuredAssigned = false;
            speakerCards.forEach(function (card) {
                var day = Number(card.dataset.day);
                var track = card.dataset.track;
                var visible = (activeDay === 0 || day === activeDay)
                    && (activeTrack === 'semua' || track === activeTrack);
                card.hidden = !visible;
                var featured = visible && !featuredAssigned;
                if (featured) {
                    featuredAssigned = true;
                }
                card.classList.toggle('forum-speaker--featured', featured);
            });
        }

        dayControls.forEach(function (control) {
            control.addEventListener('click', function () {
                activeDay = 'dayPill' in control.dataset
                    ? Number(control.dataset.dayPill)
                    : Number(control.dataset.dayTab);
                applyFilter();
            });
        });

        trackControls.forEach(function (control) {
            control.addEventListener('click', function () {
                activeTrack = control.dataset.trackPill;
                applyFilter();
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
        var root = document.querySelector('[data-preview-root="event-3"]');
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
