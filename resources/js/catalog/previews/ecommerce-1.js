(function () {
    'use strict';

    function init(root) {
        var productCards = Array.prototype.slice.call(root.querySelectorAll('.erigo-product-card'));
        var heroContent = root.querySelector('[data-hero-content]');

        if (heroContent) {
            window.setTimeout(function () {
                heroContent.classList.add('erigo-hero__content--loaded');
            }, 100);
        }

        function getCart() {
            return window.AjoTemplateCart || null;
        }

        var toast = root.querySelector('[data-toast]');
        var toastTimer = 0;

        function showToast(message) {
            if (!toast) {
                return;
            }

            toast.textContent = message;
            toast.hidden = false;
            window.clearTimeout(toastTimer);
            toastTimer = window.setTimeout(function () {
                toast.hidden = true;
                toast.textContent = '';
            }, 1800);
        }

        var selectedColor = {};
        var selectedSize = {};

        productCards.forEach(function (card) {
            var id = card.dataset.productId;
            var firstColor = card.querySelector('[data-color-btn]');
            var firstSize = card.querySelector('[data-size-btn]');

            selectedColor[id] = firstColor ? firstColor.dataset.colorBtn : '';
            selectedSize[id] = firstSize ? firstSize.dataset.sizeBtn : 'One Size';
        });

        var selectedProductId = null;

        function setSelectedProduct(id) {
            selectedProductId = selectedProductId === id ? null : id;

            productCards.forEach(function (card) {
                var detail = card.querySelector('[data-product-detail]');
                if (detail) {
                    detail.hidden = card.dataset.productId !== selectedProductId;
                }
            });
        }

        productCards.forEach(function (card) {
            var id = card.dataset.productId;

            card.addEventListener('click', function (event) {
                if (event.target.closest('[data-product-detail]')) {
                    return;
                }
                setSelectedProduct(id);
            });

            var colorButtons = Array.prototype.slice.call(card.querySelectorAll('[data-color-btn]'));
            colorButtons.forEach(function (button) {
                button.addEventListener('click', function (event) {
                    event.stopPropagation();
                    selectedColor[id] = button.dataset.colorBtn;

                    colorButtons.forEach(function (other) {
                        var active = other === button;
                        other.classList.toggle('erigo-color-swatch--active', active);
                        other.setAttribute('aria-pressed', active ? 'true' : 'false');
                        var check = other.querySelector('[data-color-check]');
                        if (check) {
                            check.hidden = !active;
                        }
                    });

                    var name = card.querySelector('[data-color-name]');
                    if (name) {
                        name.textContent = selectedColor[id];
                    }
                });
            });

            var sizeButtons = Array.prototype.slice.call(card.querySelectorAll('[data-size-btn]'));
            sizeButtons.forEach(function (button) {
                button.addEventListener('click', function (event) {
                    event.stopPropagation();
                    selectedSize[id] = button.dataset.sizeBtn;

                    sizeButtons.forEach(function (other) {
                        var active = other === button;
                        other.classList.toggle('erigo-size-btn--active', active);
                        other.setAttribute('aria-pressed', active ? 'true' : 'false');
                    });
                });
            });

            var addButton = card.querySelector('[data-add-to-cart]');
            if (addButton) {
                addButton.addEventListener('click', function (event) {
                    event.stopPropagation();

                    var color = selectedColor[id] || '';
                    var size = selectedSize[id] || 'One Size';
                    var variant = size === 'One Size' ? color : color + ' / ' + size;
                    var cartId = id + '-' + color + '-' + size;
                    var cart = getCart();

                    if (!cart) {
                        showToast('Keranjang belum siap.');
                        return;
                    }

                    cart.add(
                        {
                            id: cartId,
                            name: card.dataset.productName || '',
                            price: Number(card.dataset.productPrice || 0),
                            qty: 1,
                            variant: variant,
                        },
                        { open: true }
                    );
                });
            }
        });

        /* Category filter */
        var chips = Array.prototype.slice.call(root.querySelectorAll('[data-category-chip]'));
        var activeCategory = null;

        function applyCategory() {
            chips.forEach(function (chip) {
                var value = chip.dataset.categoryChip;
                var active = value === 'all' ? activeCategory === null : activeCategory === value;
                chip.classList.toggle('erigo-chip--active', active);
                chip.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            productCards.forEach(function (card) {
                var show = activeCategory === null || card.dataset.category === activeCategory;
                card.hidden = !show;
            });
        }

        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                var value = chip.dataset.categoryChip;
                if (value === 'all') {
                    activeCategory = null;
                } else {
                    activeCategory = activeCategory === value ? null : value;
                }
                applyCategory();
            });
        });

        /* FAQ accordion */
        var faqItems = Array.prototype.slice.call(root.querySelectorAll('[data-faq-item]'));
        var openFaq = faqItems.length ? 0 : null;

        function renderFaq() {
            faqItems.forEach(function (item) {
                var index = Number(item.dataset.faqItem);
                var open = openFaq === index;
                item.classList.toggle('erigo-faq__item--open', open);

                var toggle = item.querySelector('[data-faq-toggle]');
                if (toggle) {
                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                }

                var answer = item.querySelector('[data-faq-answer]');
                if (answer) {
                    answer.hidden = !open;
                }

                var minus = item.querySelector('[data-faq-icon-minus]');
                if (minus) {
                    minus.hidden = !open;
                }

                var plus = item.querySelector('[data-faq-icon-plus]');
                if (plus) {
                    plus.hidden = open;
                }
            });
        }

        faqItems.forEach(function (item) {
            var toggle = item.querySelector('[data-faq-toggle]');
            if (!toggle) {
                return;
            }

            toggle.addEventListener('click', function () {
                var index = Number(item.dataset.faqItem);
                openFaq = openFaq === index ? null : index;
                renderFaq();
            });
        });

        renderFaq();

        /* Consult modal */
        var modalBackdrop = root.querySelector('[data-consult-backdrop]');
        var modal = root.querySelector('[data-consult-modal]');
        var lastFocus = null;

        function openModal() {
            if (!modal) {
                return;
            }

            lastFocus = document.activeElement instanceof HTMLElement ? document.activeElement : null;
            if (modalBackdrop) {
                modalBackdrop.hidden = false;
            }
            modal.hidden = false;

            var focusTarget = modal.querySelector('[data-tmpl-form-input], [data-consult-close]');
            if (focusTarget) {
                focusTarget.focus();
            }
        }

        function closeModal() {
            if (!modal || modal.hidden) {
                return;
            }

            if (modalBackdrop) {
                modalBackdrop.hidden = true;
            }
            modal.hidden = true;

            if (lastFocus && document.contains(lastFocus)) {
                lastFocus.focus();
            }
            lastFocus = null;
        }

        Array.prototype.forEach.call(root.querySelectorAll('[data-consult-open]'), function (button) {
            button.addEventListener('click', openModal);
        });

        if (modalBackdrop) {
            modalBackdrop.addEventListener('click', closeModal);
        }

        if (modal) {
            var closeButton = modal.querySelector('[data-consult-close]');
            if (closeButton) {
                closeButton.addEventListener('click', closeModal);
            }
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal && !modal.hidden) {
                closeModal();
            }
        });

        document.addEventListener('preview:form-success', function (event) {
            var form = event.detail && event.detail.form;
            if (form && modal && modal.contains(form)) {
                closeModal();
                showToast('Pesan WhatsApp dibuka.');
            }
        });
    }

    function boot() {
        var root = document.querySelector('[data-preview-root="ecommerce-1"]');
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
