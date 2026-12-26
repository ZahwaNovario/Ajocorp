(function () {
    'use strict';

    function init(root) {
        var reducedMotion = typeof window.matchMedia === 'function'
            && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        var products = {};
        var productsScript = root.querySelector('[data-products-json]');

        if (productsScript) {
            try {
                var parsed = JSON.parse(productsScript.textContent || '[]');
                if (Array.isArray(parsed)) {
                    parsed.forEach(function (product) {
                        products[product.id] = product;
                    });
                }
            } catch {
                products = {};
            }
        }

        function getCart() {
            return window.AjoTemplateCart || null;
        }

        function formatRp(value) {
            return 'Rp ' + Number(value || 0).toLocaleString('id-ID').replace(/,/g, '.');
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
            }, 3000);
        }

        /* Refill pricing toggle */
        var refillActive = false;
        var refillToggle = root.querySelector('[data-refill-toggle]');
        var refillKnob = root.querySelector('[data-refill-knob]');
        var productCards = Array.prototype.slice.call(root.querySelectorAll('[data-product-card]'));

        function renderRefill() {
            if (refillToggle) {
                refillToggle.setAttribute('aria-checked', refillActive ? 'true' : 'false');
                refillToggle.style.background = refillActive ? 'var(--tmpl-accent)' : 'var(--tmpl-border)';
            }

            if (refillKnob) {
                refillKnob.style.transform = refillActive ? 'translateX(20px)' : 'translateX(0)';
            }

            productCards.forEach(function (card) {
                var price = Number(card.dataset.productPrice || 0);
                var current = card.querySelector('[data-price-current]');
                var original = card.querySelector('[data-price-original]');

                if (current) {
                    current.textContent = formatRp(refillActive ? Math.round(price * 0.8) : price);
                }

                if (original) {
                    original.hidden = !refillActive;
                    original.textContent = formatRp(price);
                }
            });
        }

        if (refillToggle) {
            refillToggle.addEventListener('click', function () {
                refillActive = !refillActive;
                renderRefill();
            });
        }

        /* Add to cart */
        Array.prototype.forEach.call(root.querySelectorAll('[data-add-product]'), function (button) {
            button.addEventListener('click', function () {
                var product = products[button.dataset.addProduct];

                if (!product) {
                    return;
                }

                var cart = getCart();
                if (!cart) {
                    showToast('Keranjang belum siap.');
                    return;
                }

                var price = refillActive ? Math.round(product.price * 0.8) : product.price;
                cart.add(
                    {
                        id: product.id,
                        name: product.name,
                        price: price,
                        qty: 1,
                    },
                    { open: false }
                );

                showToast(product.name + ' ditambahkan ke keranjang');
            });
        });

        /* Cart FAB + badge */
        var cartFab = root.querySelector('[data-cart-fab]');
        var cartCount = root.querySelector('[data-cart-count]');
        var cartOpen = false;
        var cartItemCount = 0;

        function renderCart() {
            if (cartCount) {
                cartCount.textContent = String(cartItemCount);
            }

            if (cartFab) {
                cartFab.hidden = cartItemCount === 0 || cartOpen;
            }
        }

        var initialCart = getCart();
        if (initialCart) {
            cartItemCount = Number(initialCart.count ? initialCart.count() : 0) || 0;
        }
        renderCart();

        document.addEventListener('preview:cart-change', function (event) {
            var detail = event.detail || {};
            if (detail.storageKey && detail.storageKey !== 'somethinc-cart') {
                return;
            }
            cartItemCount = Number(detail.count || 0) || 0;
            renderCart();
        });

        document.addEventListener('preview:cart-opened', function () {
            cartOpen = true;
            renderCart();
        });

        document.addEventListener('preview:cart-closed', function () {
            cartOpen = false;
            renderCart();
        });

        if (cartFab) {
            cartFab.addEventListener('click', function () {
                var cart = getCart();
                if (cart) {
                    cart.open();
                }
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

        /* Quiz */
        var quizIdle = root.querySelector('[data-quiz-panel="idle"]');
        var quizQuestions = root.querySelector('[data-quiz-panel="questions"]');
        var quizResult = root.querySelector('[data-quiz-panel="result"]');
        var quizSteps = Array.prototype.slice.call(root.querySelectorAll('[data-quiz-step]'));
        var quizProgress = root.querySelector('[data-quiz-progress]');
        var quizNotes = Array.prototype.slice.call(root.querySelectorAll('[data-quiz-note]'));
        var quizResultPanels = Array.prototype.slice.call(root.querySelectorAll('[data-quiz-result]'));
        var quizStart = root.querySelector('[data-quiz-start]');
        var quizReset = root.querySelector('[data-quiz-reset]');
        var quizStep = 'idle';
        var quizAnswers = [];

        function showQuizStep(step) {
            quizStep = step;

            if (quizIdle) {
                quizIdle.hidden = step !== 'idle';
            }
            if (quizQuestions) {
                quizQuestions.hidden = ['q1', 'q2', 'q3', 'q4'].indexOf(step) === -1;
            }
            if (quizResult) {
                quizResult.hidden = step !== 'result';
            }

            quizSteps.forEach(function (block) {
                block.hidden = block.dataset.quizStep !== step;
            });

            var widths = { q1: 25, q2: 50, q3: 75, q4: 100 };
            if (quizProgress && widths[step]) {
                quizProgress.style.width = widths[step] + '%';
            }
        }

        function showQuizResult() {
            var concern = quizAnswers[0] || '';
            var key = 'penuaan';

            if (concern.indexOf('Jerawat') !== -1) {
                key = 'jerawat';
            } else if (concern.indexOf('kusam') !== -1) {
                key = 'kusam';
            } else if (concern.indexOf('kering') !== -1) {
                key = 'kering';
            }

            quizResultPanels.forEach(function (panel) {
                panel.hidden = panel.dataset.quizResult !== key;
            });
            quizNotes.forEach(function (note) {
                note.hidden = note.dataset.quizNote !== key;
            });

            showQuizStep('result');
        }

        if (quizStart) {
            quizStart.addEventListener('click', function () {
                quizAnswers = [];
                showQuizStep('q1');
            });
        }

        if (quizReset) {
            quizReset.addEventListener('click', function () {
                quizAnswers = [];
                showQuizStep('idle');
            });
        }

        Array.prototype.forEach.call(root.querySelectorAll('[data-quiz-answer]'), function (button) {
            button.addEventListener('click', function () {
                quizAnswers.push(button.dataset.quizAnswer || '');

                var flow = ['q1', 'q2', 'q3', 'q4'];
                var current = flow.indexOf(quizStep);

                if (current >= 0 && current < flow.length - 1) {
                    showQuizStep(flow[current + 1]);
                } else {
                    showQuizResult();
                }
            });
        });

        /* 3D bottle canvas */
        var canvas = root.querySelector('[data-bottle-canvas]');
        var loading = root.querySelector('[data-scene-loading]');
        var animFrame = 0;

        function initBottleScene() {
            if (!canvas) {
                return;
            }

            var ctx = canvas.getContext('2d');
            if (!ctx) {
                return;
            }

            var dpr = Math.min(window.devicePixelRatio || 1, 2);
            var w = 320;
            var h = 400;
            canvas.width = w * dpr;
            canvas.height = h * dpr;
            canvas.style.width = w + 'px';
            canvas.style.height = h + 'px';
            ctx.scale(dpr, dpr);

            var time = 0;
            var animate = !reducedMotion;

            function draw() {
                time += 0.02;
                ctx.clearRect(0, 0, w, h);

                var bx = w / 2;
                var by = h * 0.48;
                var bw = 80;
                var bh = 180;

                ctx.beginPath();
                ctx.moveTo(bx - bw * 0.35, by - bh * 0.5);
                ctx.quadraticCurveTo(bx - bw * 0.35, by - bh * 0.55, bx - bw * 0.25, by - bh * 0.58);
                ctx.lineTo(bx - bw * 0.15, by - bh * 0.7);
                ctx.quadraticCurveTo(bx - bw * 0.12, by - bh * 0.75, bx - bw * 0.12, by - bh * 0.82);
                ctx.lineTo(bx + bw * 0.12, by - bh * 0.82);
                ctx.quadraticCurveTo(bx + bw * 0.12, by - bh * 0.75, bx + bw * 0.15, by - bh * 0.7);
                ctx.lineTo(bx + bw * 0.25, by - bh * 0.58);
                ctx.quadraticCurveTo(bx + bw * 0.35, by - bh * 0.55, bx + bw * 0.35, by - bh * 0.5);
                ctx.lineTo(bx + bw * 0.38, by + bh * 0.45);
                ctx.quadraticCurveTo(bx + bw * 0.38, by + bh * 0.5, bx + bw * 0.3, by + bh * 0.5);
                ctx.lineTo(bx - bw * 0.3, by + bh * 0.5);
                ctx.quadraticCurveTo(bx - bw * 0.38, by + bh * 0.5, bx - bw * 0.38, by + bh * 0.45);
                ctx.closePath();
                ctx.fillStyle = 'rgba(255,255,255,0.12)';
                ctx.fill();
                ctx.strokeStyle = 'rgba(255,255,255,0.25)';
                ctx.lineWidth = 1.5;
                ctx.stroke();

                ctx.beginPath();
                if (typeof ctx.roundRect === 'function') {
                    ctx.roundRect(bx - 14, by - bh * 0.85, 28, 18, 8);
                } else {
                    ctx.rect(bx - 14, by - bh * 0.85, 28, 18);
                }
                ctx.fillStyle = '#b8944a';
                ctx.fill();

                ctx.save();
                ctx.beginPath();
                ctx.moveTo(bx - bw * 0.32, by + bh * 0.15);
                ctx.quadraticCurveTo(bx, by + bh * 0.15 + Math.sin(time * 1.8) * 6, bx + bw * 0.32, by + bh * 0.15);
                ctx.lineTo(bx + bw * 0.36, by + bh * 0.44);
                ctx.quadraticCurveTo(bx + bw * 0.36, by + bh * 0.48, bx + bw * 0.28, by + bh * 0.48);
                ctx.lineTo(bx - bw * 0.28, by + bh * 0.48);
                ctx.quadraticCurveTo(bx - bw * 0.36, by + bh * 0.48, bx - bw * 0.36, by + bh * 0.44);
                ctx.closePath();
                var liquidGradient = ctx.createLinearGradient(bx - 40, by + bh * 0.15, bx + 40, by + bh * 0.48);
                liquidGradient.addColorStop(0, 'rgba(180,140,60,0.55)');
                liquidGradient.addColorStop(1, 'rgba(200,165,80,0.4)');
                ctx.fillStyle = liquidGradient;
                ctx.fill();
                ctx.restore();

                ctx.beginPath();
                ctx.moveTo(bx - bw * 0.2, by - bh * 0.45);
                ctx.lineTo(bx - bw * 0.25, by + bh * 0.2);
                ctx.strokeStyle = 'rgba(255,255,255,0.18)';
                ctx.lineWidth = 3;
                ctx.stroke();

                ctx.fillStyle = 'rgba(255,255,255,0.7)';
                ctx.font = '500 10px Inter, sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText('SOMETHINC', bx, by + 20);
                ctx.font = '400 8px Inter, sans-serif';
                ctx.fillText('Vitamin C 10%', bx, by + 34);

                ctx.beginPath();
                ctx.ellipse(bx, by + bh * 0.55, bw * 0.35, 8, 0, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(0,0,0,0.06)';
                ctx.fill();

                if (animate) {
                    animFrame = window.requestAnimationFrame(draw);
                }
            }

            draw();

            if (loading) {
                loading.hidden = true;
            }
        }

        if (canvas) {
            window.setTimeout(initBottleScene, 200);
        }

        window.addEventListener('pagehide', function () {
            if (animFrame) {
                window.cancelAnimationFrame(animFrame);
            }
        });
    }

    function boot() {
        var root = document.querySelector('[data-preview-root="ecommerce-2"]');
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
