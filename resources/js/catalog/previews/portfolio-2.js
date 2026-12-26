(function () {
    'use strict';

    const ACCENT_HEX = '#C4234B';

    function init() {
        const root = document.querySelector('[data-preview-root="portfolio-2"]');
        if (!root) {
            return;
        }

        initHeroLoader(root);
        initCaseFilter(root);
        initFaq(root);
        initFab(root);
    }

    function initHeroLoader(root) {
        const skeleton = root.querySelector('[data-daida-skeleton]');
        const content = root.querySelector('[data-daida-hero-content]');

        if (!skeleton || !content) {
            return;
        }

        window.setTimeout(function () {
            skeleton.hidden = true;
            content.hidden = false;
        }, 400);
    }

    function initCaseFilter(root) {
        const buttons = Array.from(root.querySelectorAll('[data-daida-filter]'));
        const cards = Array.from(root.querySelectorAll('[data-daida-case]'));
        const moreWrap = root.querySelector('[data-daida-more]');
        const moreButton = root.querySelector('[data-daida-more-btn]');

        if (!buttons.length || !cards.length) {
            return;
        }

        const tagsById = new Map();
        for (const card of cards) {
            let tags = [];
            try {
                tags = JSON.parse(card.dataset.tags || '[]');
            } catch (error) {
                tags = [];
            }
            tagsById.set(card, Array.isArray(tags) ? tags : []);
        }

        let activeFilter = 'Semua';
        let visibleCount = 6;

        function matchesFilter(card) {
            if (activeFilter === 'Semua') {
                return true;
            }
            return tagsById.get(card).includes(activeFilter);
        }

        function render() {
            const matching = cards.filter(matchesFilter);
            const visible = matching.slice(0, visibleCount);
            const visibleSet = new Set(visible);

            for (const card of cards) {
                card.hidden = !visibleSet.has(card);
            }

            visible.forEach(function (card, index) {
                const image = card.querySelector('[data-daida-card-img]');
                if (!image) {
                    return;
                }
                image.style.background = index % 3 === 0
                    ? '#F3E8FF'
                    : index % 3 === 1
                        ? '#E8EEF5'
                        : '#F5EDE4';
            });

            for (const button of buttons) {
                const active = button.dataset.daidaFilter === activeFilter;
                button.classList.toggle('daida-filter__btn--active', active);
                button.setAttribute('aria-pressed', active ? 'true' : 'false');

                if (active) {
                    button.style.background = ACCENT_HEX;
                    button.style.color = '#fff';
                    button.style.borderColor = ACCENT_HEX;
                } else {
                    button.style.background = '';
                    button.style.color = '';
                    button.style.borderColor = '';
                }
            }

            if (moreWrap) {
                moreWrap.hidden = !(visible.length >= visibleCount);
            }
        }

        for (const button of buttons) {
            button.addEventListener('click', function () {
                activeFilter = button.dataset.daidaFilter || 'Semua';
                visibleCount = 6;
                render();
            });
        }

        if (moreButton) {
            moreButton.addEventListener('click', function () {
                visibleCount += 6;
                render();
            });
        }

        render();
    }

    function initFaq(root) {
        const items = Array.from(root.querySelectorAll('[data-faq-item]'));
        if (!items.length) {
            return;
        }

        let openIndex = null;

        function setOpen(index) {
            openIndex = index;

            items.forEach(function (item, i) {
                const toggle = item.querySelector('[data-faq-toggle]');
                const icon = item.querySelector('[data-faq-icon]');
                const answer = item.querySelector('[data-faq-answer]');
                const isOpen = i === openIndex;

                if (toggle) {
                    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                }
                if (icon) {
                    icon.classList.toggle('daida-faq-item__icon--open', isOpen);
                }
                if (answer) {
                    answer.hidden = !isOpen;
                }
            });
        }

        items.forEach(function (item, i) {
            const toggle = item.querySelector('[data-faq-toggle]');
            if (!toggle) {
                return;
            }

            toggle.addEventListener('click', function () {
                setOpen(openIndex === i ? null : i);
            });
        });
    }

    function initFab(root) {
        const button = root.querySelector('[data-daida-fab-btn]');
        const popup = root.querySelector('[data-daida-fab-popup]');

        if (!button || !popup) {
            return;
        }

        function setOpen(open) {
            popup.hidden = !open;
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        button.addEventListener('click', function (event) {
            event.stopPropagation();
            setOpen(popup.hidden);
        });

        document.addEventListener('click', function (event) {
            if (popup.hidden) {
                return;
            }
            if (!popup.contains(event.target) && !button.contains(event.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !popup.hidden) {
                setOpen(false);
                button.focus();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
