(function () {
    'use strict';

    const ACCENT = '#FF0000';

    function init() {
        const root = document.querySelector('[data-preview-root="portfolio-3"]');
        if (!root) {
            return;
        }

        initLoader(root);
        initSmoothScroll(root);
        initCaseFilter(root);
        initGlitch(root);
        initTetrahedron(root);
    }

    function initLoader(root) {
        const skeleton = root.querySelector('[data-idx-skeleton]');
        const content = root.querySelector('[data-idx-content]');

        if (!skeleton || !content) {
            return;
        }

        window.setTimeout(function () {
            skeleton.hidden = true;
            content.hidden = false;
        }, 300);
    }

    function initSmoothScroll(root) {
        const links = Array.from(root.querySelectorAll('[data-scroll-to]'));

        for (const link of links) {
            link.addEventListener('click', function (event) {
                const selector = link.dataset.scrollTo;
                if (!selector) {
                    return;
                }

                const target = root.querySelector(selector) || document.querySelector(selector);
                if (!target) {
                    return;
                }

                event.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            });
        }
    }

    function initCaseFilter(root) {
        const buttons = Array.from(root.querySelectorAll('[data-idx-filter]'));
        const cards = Array.from(root.querySelectorAll('[data-idx-case]'));

        if (!buttons.length || !cards.length) {
            return;
        }

        function applyFilter(tag) {
            for (const card of cards) {
                const tags = (card.dataset.idxTags || '').split(',');
                const matches = tag === 'Semua' || tags.includes(tag);
                card.hidden = !matches;
            }

            for (const button of buttons) {
                const active = button.dataset.idxFilter === tag;
                button.setAttribute('aria-pressed', active ? 'true' : 'false');
                button.style.cssText =
                    'font-family: var(--idx-mono); font-size: 11px; letter-spacing: 0.15em; text-transform: uppercase; ' +
                    'padding: 0.4rem 0.8rem; cursor: pointer; transition: all 150ms ease; ' +
                    'border: ' + (active ? '2px solid var(--idx-accent)' : '1px solid var(--idx-border)') + '; ' +
                    'background: ' + (active ? 'var(--idx-accent)' : 'transparent') + '; ' +
                    'color: ' + (active ? '#fff' : 'var(--idx-muted)') + ';';
            }
        }

        for (const button of buttons) {
            button.addEventListener('click', function () {
                applyFilter(button.dataset.idxFilter || 'Semua');
            });
        }
    }

    function initGlitch(root) {
        const cards = Array.from(root.querySelectorAll('[data-glitch-card]'));
        if (!cards.length) {
            return;
        }

        let activeOverlay = null;
        let timeout = null;

        function startGlitch(overlay) {
            if (activeOverlay && activeOverlay !== overlay) {
                activeOverlay.hidden = true;
            }
            activeOverlay = overlay;

            overlay.hidden = false;
            overlay.style.animation = 'none';
            void overlay.offsetWidth;
            overlay.style.animation = '';

            window.clearTimeout(timeout);
            timeout = window.setTimeout(function () {
                if (activeOverlay) {
                    activeOverlay.hidden = true;
                    activeOverlay = null;
                }
            }, 300);
        }

        for (const card of cards) {
            const overlay = card.querySelector('[data-glitch-overlay]');
            if (!overlay) {
                continue;
            }

            card.addEventListener('mouseenter', function () {
                startGlitch(overlay);
            });
        }
    }

    function initTetrahedron(root) {
        const host = root.querySelector('[data-idx-canvas]');
        if (!host) {
            return;
        }

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        let renderer = null;
        let scene = null;
        let camera = null;
        let tetra = null;
        let wireOuter = null;
        let frame = 0;
        let pointer = { x: 0, y: 0 };
        let canvasVisible = true;
        let observer = null;
        let pointerHandler = null;

        function buildScene(THREE) {
            const rect = host.getBoundingClientRect();
            const w = rect.width || window.innerWidth;
            const h = rect.height || window.innerHeight;

            scene = new THREE.Scene();
            camera = new THREE.PerspectiveCamera(40, w / h, 0.1, 100);
            camera.position.set(0, 0, 8);

            renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true, powerPreference: 'high-performance' });
            renderer.setClearColor(0x000000, 0);
            renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.5));
            renderer.setSize(w, h);
            host.appendChild(renderer.domElement);

            const accent = new THREE.Color(ACCENT);

            const geo = new THREE.TetrahedronGeometry(2.2, 0);
            const mat = new THREE.MeshStandardMaterial({
                color: accent,
                metalness: 0.3,
                roughness: 0.5,
                emissive: accent,
                emissiveIntensity: 0.15,
            });
            tetra = new THREE.Mesh(geo, mat);
            scene.add(tetra);

            const wireGeo = new THREE.IcosahedronGeometry(3.2, 1);
            const wireMat = new THREE.MeshBasicMaterial({
                color: 0x000000,
                wireframe: true,
                transparent: true,
                opacity: 0.08,
            });
            wireOuter = new THREE.Mesh(wireGeo, wireMat);
            scene.add(wireOuter);

            scene.add(new THREE.AmbientLight(0xffffff, 0.6));

            const key = new THREE.PointLight(accent, 25, 20);
            key.position.set(4, 4, 6);
            scene.add(key);

            const rim = new THREE.PointLight(0x000000, 8, 16);
            rim.position.set(-4, -2, 4);
            scene.add(rim);

            animateTetra();
        }

        function animateTetra() {
            if (!renderer || !scene || !camera || !tetra) {
                return;
            }
            if (!canvasVisible) {
                frame = requestAnimationFrame(animateTetra);
                return;
            }

            frame = requestAnimationFrame(animateTetra);

            const t = performance.now() * 0.001;

            tetra.rotation.x += ((pointer.y * 0.3) - tetra.rotation.x) * 0.03;
            tetra.rotation.y += ((pointer.x * 0.4) - tetra.rotation.y) * 0.03;
            tetra.rotation.z = Math.sin(t * 0.5) * 0.1;

            if (wireOuter) {
                wireOuter.rotation.x -= 0.002;
                wireOuter.rotation.y += 0.003;
            }

            camera.lookAt(0, 0, 0);

            try {
                renderer.render(scene, camera);
            } catch (error) {
                // silently fail
            }
        }

        function destroy() {
            if (frame) {
                cancelAnimationFrame(frame);
            }
            frame = 0;

            if (observer) {
                observer.disconnect();
                observer = null;
            }

            if (pointerHandler) {
                window.removeEventListener('pointermove', pointerHandler);
                pointerHandler = null;
            }

            if (renderer) {
                if (renderer.domElement && renderer.domElement.parentNode) {
                    renderer.domElement.parentNode.removeChild(renderer.domElement);
                }
                renderer.dispose();
            }

            renderer = null;
            scene = null;
            camera = null;
            tetra = null;
            wireOuter = null;
        }

        import('three')
            .then(function (THREE) {
                requestAnimationFrame(function () {
                    if (!host.isConnected) {
                        return;
                    }

                    try {
                        buildScene(THREE);
                    } catch (error) {
                        destroy();
                        return;
                    }

                    pointerHandler = function (event) {
                        pointer = {
                            x: (event.clientX / window.innerWidth) * 2 - 1,
                            y: -((event.clientY / window.innerHeight) * 2 - 1),
                        };
                    };
                    window.addEventListener('pointermove', pointerHandler, { passive: true });

                    if ('IntersectionObserver' in window) {
                        observer = new IntersectionObserver(function (entries) {
                            const entry = entries[0];
                            canvasVisible = entry ? entry.isIntersecting : true;
                        }, { rootMargin: '50px' });
                        observer.observe(host);
                    }
                });
            })
            .catch(function () {
                // Three.js unavailable: leave the hero without the canvas.
            });

        window.addEventListener('pagehide', destroy);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
