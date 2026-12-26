(function () {
    'use strict';

    function init(root) {
        // Hero reveal
        var hero = root.querySelector('.archiry-hero');
        if (hero) {
            window.setTimeout(function () {
                hero.classList.add('is-loaded');
            }, 120);
        }

        // Scrollspy: tracks the section currently crossing the viewport
        if ('IntersectionObserver' in window) {
            var spy = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        var id = entry.target.id || 'hero';
                        root.setAttribute('data-active-section', id);
                    }
                });
            }, { rootMargin: '-30% 0px -60% 0px', threshold: 0 });

            Array.prototype.slice.call(root.querySelectorAll('[data-section]')).forEach(function (section) {
                spy.observe(section);
            });
        }

        // Projects: 3-axis filter
        var state = { year: [], type: [], status: [] };
        var chips = Array.prototype.slice.call(root.querySelectorAll('[data-filter-group][data-filter-value]'));
        var cards = Array.prototype.slice.call(root.querySelectorAll('[data-project-card]'));
        var grid = root.querySelector('[data-project-grid]');
        var empty = root.querySelector('[data-filter-empty]');
        var counter = root.querySelector('[data-filter-counter]');
        var meta = root.querySelector('[data-filter-meta]');
        var metaText = root.querySelector('[data-filter-meta-text]');
        var clearButtons = Array.prototype.slice.call(root.querySelectorAll('[data-filter-clear]'));

        function syncChips() {
            chips.forEach(function (chip) {
                var group = chip.dataset.filterGroup;
                var active = state[group] && state[group].indexOf(chip.dataset.filterValue) !== -1;
                chip.classList.toggle('archiry-chip--active', active);
                chip.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
        }

        function applyFilters() {
            var activeCount = state.year.length + state.type.length + state.status.length;
            var visible = 0;

            cards.forEach(function (card) {
                var matches = (!state.year.length || state.year.indexOf(card.dataset.year) !== -1)
                    && (!state.type.length || state.type.indexOf(card.dataset.type) !== -1)
                    && (!state.status.length || state.status.indexOf(card.dataset.status) !== -1);
                card.hidden = !matches;
                if (matches) {
                    visible += 1;
                }
            });

            if (grid) {
                grid.hidden = visible === 0;
            }
            if (empty) {
                empty.hidden = visible > 0;
            }
            if (counter) {
                counter.textContent = 'Menampilkan ' + visible + ' dari ' + cards.length + ' proyek';
            }
            if (meta) {
                meta.hidden = activeCount === 0;
                if (metaText) {
                    metaText.textContent = activeCount + ' filter aktif · ' + visible + ' proyek cocok';
                }
            }
        }

        function toggleFilter(group, value) {
            if (!state[group]) {
                return;
            }
            var index = state[group].indexOf(value);
            if (index >= 0) {
                state[group].splice(index, 1);
            } else {
                state[group].push(value);
            }
            syncChips();
            applyFilters();
        }

        function clearAllFilters() {
            state.year = [];
            state.type = [];
            state.status = [];
            syncChips();
            applyFilters();
        }

        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                toggleFilter(chip.dataset.filterGroup, chip.dataset.filterValue);
            });
        });

        clearButtons.forEach(function (button) {
            button.addEventListener('click', clearAllFilters);
        });

        syncChips();
        applyFilters();

        // Project card hover -> reveals CTA
        cards.forEach(function (card) {
            var cta = card.querySelector('[data-project-cta]');
            card.addEventListener('mouseenter', function () {
                card.classList.add('archiry-project-card--hovered');
                if (cta) {
                    cta.hidden = false;
                }
            });
            card.addEventListener('mouseleave', function () {
                card.classList.remove('archiry-project-card--hovered');
                if (cta) {
                    cta.hidden = true;
                }
            });
        });

        // Process stage hover -> reveals deliverables
        Array.prototype.slice.call(root.querySelectorAll('[data-process-stage]')).forEach(function (stage) {
            var deliverables = stage.querySelector('[data-process-deliverables]');
            stage.addEventListener('mouseenter', function () {
                stage.classList.add('archiry-process-stage--hovered');
                if (deliverables) {
                    deliverables.hidden = false;
                }
            });
            stage.addEventListener('mouseleave', function () {
                stage.classList.remove('archiry-process-stage--hovered');
                if (deliverables) {
                    deliverables.hidden = true;
                }
            });
        });

        // Team card hover -> reveals bio
        Array.prototype.slice.call(root.querySelectorAll('[data-team-card]')).forEach(function (card) {
            var bio = card.querySelector('[data-team-bio]');
            card.addEventListener('mouseenter', function () {
                card.classList.add('archiry-team-card--hovered');
                if (bio) {
                    bio.hidden = false;
                }
            });
            card.addEventListener('mouseleave', function () {
                card.classList.remove('archiry-team-card--hovered');
                if (bio) {
                    bio.hidden = true;
                }
            });
        });

        // Recognition tile hover
        Array.prototype.slice.call(root.querySelectorAll('[data-recog-tile]')).forEach(function (tile) {
            tile.addEventListener('mouseenter', function () {
                tile.classList.add('archiry-recog-tile--hovered');
            });
            tile.addEventListener('mouseleave', function () {
                tile.classList.remove('archiry-recog-tile--hovered');
            });
        });

        // Budget chips (single select, outside the shared form)
        var selectedBudget = '';
        var budgetButtons = Array.prototype.slice.call(root.querySelectorAll('[data-budget-option]'));
        budgetButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                budgetButtons.forEach(function (other) {
                    other.classList.remove('archiry-chip--active');
                    other.setAttribute('aria-pressed', 'false');
                });
                button.classList.add('archiry-chip--active');
                button.setAttribute('aria-pressed', 'true');
                selectedBudget = button.textContent.trim();
            });
        });

        // Contact form: append the selected budget to the WhatsApp message
        document.addEventListener('preview:form-submit', function (event) {
            var detail = (event && event.detail) || {};
            var form = detail.form;
            if (!form || !form.hasAttribute('data-archiry-form') || !root.contains(form)) {
                return;
            }
            var values = detail.values || {};
            var lines = [
                'Halo Archiry, saya ingin memulai proyek.',
                '',
                'Nama: ' + (values.name || ''),
                'Email: ' + (values.email || ''),
                'Lokasi: ' + (values.location || ''),
                'Anggaran: ' + (selectedBudget || 'Belum ditentukan'),
                '',
                'Cerita: ' + (values.story || '')
            ];
            var message = lines.join('\n');
            event.preventDefault();
            window.open('https://wa.me/62227204518?text=' + encodeURIComponent(message), '_blank', 'noopener,noreferrer');
        });
    }

    function boot() {
        var root = document.querySelector('[data-preview-root="architecture-1"]');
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
