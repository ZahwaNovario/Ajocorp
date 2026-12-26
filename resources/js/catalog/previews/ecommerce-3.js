(function () {
    'use strict';

    var CATEGORY_COLORS = {
        terracotta: '#C0704A',
        mustard: '#C8A24A',
        sage: '#9CAF88',
        clay: '#B87A5A',
    };

    function init(root) {
        var reducedMotion = typeof window.matchMedia === 'function'
            && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        var products = [];
        var productsScript = root.querySelector('[data-products-json]');

        if (productsScript) {
            try {
                var parsed = JSON.parse(productsScript.textContent || '[]');
                if (Array.isArray(parsed)) {
                    products = parsed;
                }
            } catch {
                products = [];
            }
        }

        var productsById = {};
        products.forEach(function (product) {
            productsById[product.id] = product;
        });

        function getCart() {
            return window.AjoTemplateCart || null;
        }

        function formatRp(value) {
            return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
        }

        /* Toast */
        var toast = root.querySelector('[data-toast]');
        var toastText = root.querySelector('[data-toast-text]');
        var toastTimer = 0;

        function showToast(message) {
            if (!toast || !toastText) {
                return;
            }

            toastText.textContent = message;
            toast.hidden = false;
            window.clearTimeout(toastTimer);
            toastTimer = window.setTimeout(function () {
                toast.hidden = true;
            }, 2500);
        }

        /* Cart FABs + badge */
        var cartFabMobile = root.querySelector('[data-cart-fab-mobile]');
        var cartFabDesktop = root.querySelector('[data-cart-fab-desktop]');
        var cartCountElements = Array.prototype.slice.call(root.querySelectorAll('[data-cart-count]'));
        var cartItemCount = 0;

        function renderCart() {
            cartCountElements.forEach(function (element) {
                element.textContent = String(cartItemCount);
            });

            var show = cartItemCount > 0;

            if (cartFabMobile) {
                cartFabMobile.hidden = !show;
            }
            if (cartFabDesktop) {
                cartFabDesktop.hidden = !show;
            }
        }

        var initialCart = getCart();
        if (initialCart) {
            cartItemCount = Number(initialCart.count ? initialCart.count() : 0) || 0;
        }
        renderCart();

        document.addEventListener('preview:cart-change', function (event) {
            var detail = event.detail || {};
            if (detail.storageKey && detail.storageKey !== 'bazaar-cart') {
                return;
            }
            cartItemCount = Number(detail.count || 0) || 0;
            renderCart();
        });

        [cartFabMobile, cartFabDesktop].forEach(function (button) {
            if (!button) {
                return;
            }

            button.addEventListener('click', function () {
                var cart = getCart();
                if (cart) {
                    cart.open();
                }
            });
        });

        /* Add to cart */
        Array.prototype.forEach.call(root.querySelectorAll('[data-add-product]'), function (button) {
            button.addEventListener('click', function (event) {
                event.stopPropagation();

                var product = productsById[button.dataset.addProduct];

                if (!product) {
                    return;
                }

                var cart = getCart();
                if (!cart) {
                    showToast('Keranjang belum siap.');
                    return;
                }

                cart.add(
                    {
                        id: product.id,
                        name: product.name,
                        price: product.price,
                        qty: 1,
                        variant: product.seller,
                    },
                    { open: false }
                );

                showToast(product.name + ' ditambahkan ke keranjang');
            });
        });

        /* Category filter */
        var categoryButtons = Array.prototype.slice.call(root.querySelectorAll('[data-category]'));
        var categoryReset = root.querySelector('[data-category-reset]');
        var productCards = Array.prototype.slice.call(root.querySelectorAll('.bazaar-product'));
        var productCount = root.querySelector('[data-product-count]');
        var activeCategory = null;

        function applyFilter() {
            categoryButtons.forEach(function (button) {
                var active = activeCategory !== null && button.dataset.category === activeCategory;
                button.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            if (categoryReset) {
                categoryReset.hidden = activeCategory === null;
            }

            var visible = [];
            productCards.forEach(function (card) {
                var show = activeCategory === null || card.dataset.category === activeCategory;
                card.hidden = !show;
                card.classList.remove('lg:col-span-2');
                card.classList.remove('lg:row-span-2');

                if (show) {
                    visible.push(card);
                }
            });

            if (visible.length) {
                visible[0].classList.add('lg:col-span-2');
                visible[0].classList.add('lg:row-span-2');
            }

            if (productCount) {
                productCount.textContent = String(visible.length);
            }
        }

        categoryButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                var category = button.dataset.category || '';
                activeCategory = activeCategory === category ? null : category;
                applyFilter();
            });
        });

        if (categoryReset) {
            categoryReset.addEventListener('click', function () {
                activeCategory = null;
                applyFilter();
            });
        }

        /* Search */
        var searchBox = root.querySelector('[data-search-box]');
        var searchInput = root.querySelector('[data-search-input]');
        var searchDropdown = root.querySelector('[data-search-dropdown]');
        var searchTemplate = root.querySelector('[data-search-result-template]');
        var searchFocused = false;
        var blurTimer = 0;

        function renderSearch() {
            if (!searchDropdown) {
                return;
            }

            var query = searchInput ? searchInput.value.trim() : '';
            searchDropdown.textContent = '';

            if (!searchFocused || query.length < 2) {
                searchDropdown.hidden = true;
                return;
            }

            var lower = query.toLowerCase();
            var results = products.filter(function (product) {
                return product.name.toLowerCase().indexOf(lower) !== -1
                    || product.seller.toLowerCase().indexOf(lower) !== -1;
            }).slice(0, 5);

            if (!results.length) {
                searchDropdown.hidden = true;
                return;
            }

            results.forEach(function (product) {
                var node = null;

                if (searchTemplate && searchTemplate.content && searchTemplate.content.firstElementChild) {
                    node = searchTemplate.content.firstElementChild.cloneNode(true);
                } else {
                    node = document.createElement('button');
                    node.type = 'button';
                }

                var thumb = node.querySelector('[data-result-thumb]');
                var name = node.querySelector('[data-result-name]');
                var meta = node.querySelector('[data-result-meta]');

                if (thumb) {
                    thumb.style.background = product.gradient;
                }
                if (name) {
                    name.textContent = product.name;
                }
                if (meta) {
                    meta.textContent = product.seller + ' \u00b7 ' + formatRp(product.price);
                }

                node.addEventListener('click', function () {
                    activeCategory = product.category;
                    if (searchInput) {
                        searchInput.value = '';
                    }
                    searchDropdown.hidden = true;
                    searchDropdown.textContent = '';
                    applyFilter();
                });

                searchDropdown.appendChild(node);
            });

            searchDropdown.hidden = false;
        }

        if (searchInput) {
            searchInput.addEventListener('input', renderSearch);

            searchInput.addEventListener('focus', function () {
                searchFocused = true;
                window.clearTimeout(blurTimer);
                if (searchBox) {
                    searchBox.style.borderColor = 'var(--tmpl-accent)';
                }
                renderSearch();
            });

            searchInput.addEventListener('blur', function () {
                window.clearTimeout(blurTimer);
                blurTimer = window.setTimeout(function () {
                    searchFocused = false;
                    if (searchBox) {
                        searchBox.style.borderColor = 'var(--tmpl-border)';
                    }
                    if (searchDropdown) {
                        searchDropdown.hidden = true;
                    }
                }, 200);
            });
        }

        /* FAQ */
        var faqItems = Array.prototype.slice.call(root.querySelectorAll('[data-faq-item]'));
        var openFaq = null;

        function renderFaq() {
            faqItems.forEach(function (item) {
                var index = Number(item.dataset.faqItem);
                var open = openFaq === index;
                var toggle = item.querySelector('[data-faq-toggle]');
                var answer = item.querySelector('[data-faq-answer]');
                var icon = item.querySelector('[data-faq-icon]');

                if (toggle) {
                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                }
                if (answer) {
                    answer.hidden = !open;
                }
                if (icon) {
                    icon.style.transform = open ? 'rotate(180deg)' : 'rotate(0deg)';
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

        /* 3D sphere canvas */
        var canvas = root.querySelector('[data-sphere-canvas]');
        var loading = root.querySelector('[data-sphere-loading]');
        var frame = 0;

        if (canvas) {
            var ctx = canvas.getContext('2d');

            if (ctx) {
                var dpr = window.devicePixelRatio || 1;
                var w = 400;
                var h = 400;
                canvas.width = w * dpr;
                canvas.height = h * dpr;
                ctx.scale(dpr, dpr);

                var dots = [];

                categoryButtons.forEach(function (button) {
                    var color = CATEGORY_COLORS[button.dataset.categoryColor] || '#C0704A';

                    for (var index = 0; index < 10; index += 1) {
                        dots.push({
                            color: color,
                            angle: Math.random() * Math.PI * 2,
                            phi: Math.acos(2 * Math.random() - 1),
                            radius: 140,
                            size: 16 + Math.random() * 8,
                        });
                    }
                });

                var rotY = 0;

                function draw() {
                    ctx.clearRect(0, 0, w, h);
                    ctx.save();
                    ctx.translate(w / 2, h / 2);

                    dots.forEach(function (dot) {
                        var x = dot.radius * Math.sin(dot.phi) * Math.cos(dot.angle + rotY);
                        var y = dot.radius * Math.cos(dot.phi);
                        var z = dot.radius * Math.sin(dot.phi) * Math.sin(dot.angle + rotY);
                        var scale = (z + dot.radius) / (dot.radius * 2);
                        var alpha = 0.3 + scale * 0.7;
                        var radius = Math.max(1.5, dot.size * scale * 0.28);

                        ctx.globalAlpha = alpha;
                        ctx.fillStyle = dot.color;
                        ctx.beginPath();
                        ctx.arc(x, y, radius, 0, Math.PI * 2);
                        ctx.fill();
                    });

                    ctx.globalAlpha = 1;
                    ctx.restore();

                    rotY += 0.003;

                    if (!reducedMotion) {
                        frame = window.requestAnimationFrame(draw);
                    }
                }

                draw();

                if (loading) {
                    loading.hidden = true;
                }

                window.addEventListener('pagehide', function () {
                    if (frame) {
                        window.cancelAnimationFrame(frame);
                    }
                });
            }
        }
    }

    function boot() {
        var root = document.querySelector('[data-preview-root="ecommerce-3"]');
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
