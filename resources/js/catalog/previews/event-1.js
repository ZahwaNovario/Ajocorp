(function () {
    'use strict';

    function init(root) {
        var heroContent = root.querySelector('[data-hero-content]');
        if (heroContent) {
            window.setTimeout(function () {
                heroContent.classList.add('devtalk-hero__content--loaded');
            }, 100);
        }

        var dayTabs = Array.prototype.slice.call(root.querySelectorAll('[data-day-tab]'));
        var dayGrids = Array.prototype.slice.call(root.querySelectorAll('[data-schedule-day]'));
        var dayThemeLine = root.querySelector('[data-day-theme-line]');

        function setDay(index) {
            dayTabs.forEach(function (tab) {
                var active = Number(tab.dataset.dayTab) === index;
                tab.classList.toggle('devtalk-day-tab--active', active);
                tab.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            dayGrids.forEach(function (grid) {
                grid.hidden = Number(grid.dataset.scheduleDay) !== index;
            });
            var activeTab = dayTabs.find(function (tab) {
                return Number(tab.dataset.dayTab) === index;
            });
            if (activeTab && dayThemeLine) {
                dayThemeLine.textContent =
                    activeTab.dataset.dayLabel + '. ' +
                    activeTab.dataset.dayTheme + '. ' +
                    activeTab.dataset.dayDate + '.';
            }
        }

        dayTabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                setDay(Number(tab.dataset.dayTab));
            });
        });

        var detailPanel = root.querySelector('[data-detail-panel]');
        var detailInners = Array.prototype.slice.call(root.querySelectorAll('[data-detail-id]'));
        var scheduleCells = Array.prototype.slice.call(root.querySelectorAll('[data-speaker-id]'));
        var selectedTalk = null;

        function renderTalk(speakerId) {
            selectedTalk = speakerId;
            scheduleCells.forEach(function (cell) {
                var active = speakerId !== null && Number(cell.dataset.speakerId) === speakerId;
                cell.classList.toggle('devtalk-schedule-cell--selected', active);
                cell.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            if (!detailPanel) {
                return;
            }
            detailPanel.hidden = speakerId === null;
            detailInners.forEach(function (inner) {
                inner.hidden = Number(inner.dataset.detailId) !== speakerId;
            });
        }

        scheduleCells.forEach(function (cell) {
            cell.addEventListener('click', function () {
                var id = Number(cell.dataset.speakerId);
                renderTalk(selectedTalk === id ? null : id);
            });
        });

        detailInners.forEach(function (inner) {
            var close = inner.querySelector('[data-detail-close]');
            if (close) {
                close.addEventListener('click', function () {
                    renderTalk(null);
                });
            }
        });

        var tiers = Array.prototype.slice.call(root.querySelectorAll('[data-tier]'));
        var ticketCta = root.querySelector('[data-ticket-cta]');
        var ticketCtaLabel = root.querySelector('[data-ticket-cta-label]');

        function buildWaUrl(name, price) {
            var message = 'Halo, saya mau beli tiket DevTalk 2026 tier ' + name + ' (' + price + '). Apakah masih tersedia?';
            return 'https://wa.me/6285188627365?text=' + encodeURIComponent(message);
        }

        function selectTier(key) {
            tiers.forEach(function (tier) {
                var active = tier.dataset.tier === key;
                tier.classList.toggle('devtalk-tier--selected', active);
                tier.setAttribute('aria-checked', active ? 'true' : 'false');
                var cta = tier.querySelector('[data-tier-cta]');
                if (cta) {
                    cta.classList.toggle('devtalk-tier__cta--active', active);
                    cta.textContent = active ? 'Dipilih' : 'Pilih';
                }
            });
            var activeTier = tiers.find(function (tier) {
                return tier.dataset.tier === key;
            });
            if (!activeTier) {
                return;
            }
            var name = activeTier.dataset.tierName || '';
            var price = activeTier.dataset.tierPrice || '';
            if (ticketCta) {
                ticketCta.setAttribute('href', buildWaUrl(name, price));
            }
            if (ticketCtaLabel) {
                ticketCtaLabel.textContent = 'Beli tiket ' + name + ' via WhatsApp';
            }
        }

        tiers.forEach(function (tier) {
            tier.addEventListener('click', function () {
                selectTier(tier.dataset.tier);
            });
            tier.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    selectTier(tier.dataset.tier);
                }
            });
            var cta = tier.querySelector('[data-tier-cta]');
            if (cta) {
                cta.addEventListener('click', function (event) {
                    event.stopPropagation();
                    selectTier(tier.dataset.tier);
                });
            }
        });

        var spotsEl = root.querySelector('[data-spots]');
        var spotsCount = root.querySelector('[data-spots-count]');
        var spotsFrame = 0;
        var spotsAnimating = false;

        function animateSpots() {
            if (!spotsCount || spotsAnimating) {
                return;
            }
            spotsAnimating = true;
            var start = 200;
            var end = 47;
            var duration = 3000;
            var startTime = performance.now();

            function tick(now) {
                var progress = Math.min((now - startTime) / duration, 1);
                var eased = 1 - Math.pow(1 - progress, 3);
                spotsCount.textContent = String(Math.round(start + (end - start) * eased));
                if (progress < 1) {
                    spotsFrame = window.requestAnimationFrame(tick);
                }
            }

            spotsFrame = window.requestAnimationFrame(tick);
        }

        function resetSpots() {
            if (spotsFrame) {
                window.cancelAnimationFrame(spotsFrame);
            }
            spotsFrame = 0;
            spotsAnimating = false;
            if (spotsCount) {
                spotsCount.textContent = '200';
            }
        }

        if (spotsEl) {
            spotsEl.addEventListener('mouseenter', animateSpots);
            spotsEl.addEventListener('mouseleave', resetSpots);
        }

        var icsButton = root.querySelector('[data-ics-download]');
        if (icsButton) {
            icsButton.addEventListener('click', function () {
                var lines = [
                    'BEGIN:VCALENDAR',
                    'VERSION:2.0',
                    'PRODID:-//DevTalk 2026//ID',
                    'CALSCALE:GREGORIAN',
                    'METHOD:PUBLISH',
                    'X-WR-CALNAME:DevTalk 2026',
                    'X-WR-TIMEZONE:Asia/Jakarta',
                ];
                var days = [
                    { start: '20260917T090000', end: '20260917T180000', summary: 'DevTalk 2026 Hari 1: Backend & Frontend' },
                    { start: '20260918T090000', end: '20260918T180000', summary: 'DevTalk 2026 Hari 2: AI, ML, & DevOps' },
                    { start: '20260919T090000', end: '20260919T180000', summary: 'DevTalk 2026 Hari 3: Mobile, Security, & Product' },
                ];
                days.forEach(function (day, index) {
                    lines.push(
                        'BEGIN:VEVENT',
                        'DTSTART;TZID=Asia/Jakarta:' + day.start,
                        'DTEND;TZID=Asia/Jakarta:' + day.end,
                        'SUMMARY:' + day.summary,
                        'LOCATION:JIExpo Kemayoran\\, Jakarta',
                        'UID:devtalk-2026-day' + (index + 1) + '@ajoclub.id',
                        'END:VEVENT'
                    );
                });
                lines.push('END:VCALENDAR');

                var blob = new Blob([lines.join('\r\n')], { type: 'text/calendar;charset=utf-8' });
                var url = URL.createObjectURL(blob);
                var link = document.createElement('a');
                link.href = url;
                link.download = 'devtalk-2026.ics';
                link.click();
                URL.revokeObjectURL(url);
            });
        }
    }

    function boot() {
        var root = document.querySelector('[data-preview-root="event-1"]');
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
