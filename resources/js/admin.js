import * as THREE from 'three';

/**
 * Ajocorp admin scene — ported from the studio kit's inline scene hook so it
 * ships from the Vite bundle under `script-src 'self'` (the kit loaded Three.js
 * from cdnjs and used an inline <script>, both blocked by the panel CSP).
 */
(() => {
    const RM = matchMedia('(prefers-reduced-motion:reduce)').matches;
    const isDark = () => document.documentElement.classList.contains('dark');
    const login = () => !!document.querySelector('.ajo-login');

    window.ajoTheme = (t) => {
        localStorage.setItem('theme', t);
        document.documentElement.classList.toggle('dark', t === 'dark');
        window.dispatchEvent(new CustomEvent('theme-changed', { detail: t }));
    };

    window.ajoDive = () => {
        try {
            sessionStorage.setItem('ajoDive', '1');
        } catch (e) {
            /* ignore */
        }
        if (GL) GL.mode('dive');
    };

    window.ajoCount = () =>
        document.querySelectorAll('[data-n]').forEach((el, k) => {
            const t = +el.dataset.n;
            const pre = el.dataset.p || '';
            const compact = el.hasAttribute('data-compact');
            const fmt = (v) => {
                const n = Math.round(v);
                if (!compact) return n.toLocaleString('en-US');
                if (n >= 1_000_000_000) return (n / 1_000_000_000).toFixed(1).replace(/\.0$/, '') + 'B';
                if (n >= 1_000_000) return (n / 1_000_000).toFixed(1).replace(/\.0$/, '') + 'M';
                if (n >= 1_000) return (n / 1_000).toFixed(0) + 'K';
                return String(n);
            };
            const s0 = performance.now() + 300 + k * 90;
            const f = (n) => {
                const p = Math.max(0, Math.min((n - s0) / 1200, 1));
                el.textContent = pre + fmt(t * (1 - Math.pow(1 - p, 4)));
                if (p < 1) requestAnimationFrame(f);
            };
            requestAnimationFrame(f);
        });

    const cv = document.getElementById('ajo-gl');
    const GL = (() => {
        if (!cv || !window.WebGLRenderingContext || RM) return null;
        let rd;
        try {
            rd = new THREE.WebGLRenderer({ canvas: cv, alpha: true, antialias: true, powerPreference: 'low-power' });
        } catch (e) {
            return null;
        }
        rd.setPixelRatio(Math.min(devicePixelRatio || 1, innerWidth < 720 ? 1 : 1.5));
        const sc = new THREE.Scene();
        const cam = new THREE.PerspectiveCamera(48, 1, 0.1, 100);
        const N = innerWidth < 720 ? 280 : 760;
        const pos = new Float32Array(N * 3);
        for (let i = 0; i < N; i++) {
            const r = 3.5 + Math.random() * 9;
            const a = Math.random() * 6.283;
            const b = Math.acos(2 * Math.random() - 1);
            pos[i * 3] = r * Math.sin(b) * Math.cos(a);
            pos[i * 3 + 1] = r * Math.sin(b) * Math.sin(a) * 0.7;
            pos[i * 3 + 2] = r * Math.cos(b) - 2;
        }
        const g = new THREE.BufferGeometry();
        g.setAttribute('position', new THREE.BufferAttribute(pos, 3));
        const pm = new THREE.PointsMaterial({ size: 0.055, transparent: true, opacity: 0.7, depthWrite: false, blending: THREE.AdditiveBlending, color: 0xa8d6df });
        const pts = new THREE.Points(g, pm);
        const mk = (geo, c, o) => new THREE.Mesh(geo, new THREE.MeshBasicMaterial({ wireframe: true, transparent: true, opacity: o, color: c, depthWrite: false }));
        const knot = mk(new THREE.TorusKnotGeometry(1.1, 0.3, 200, 26), 0x6fb8c6, 0.42);
        const ico = mk(new THREE.IcosahedronGeometry(2.2, 1), 0x4a8fa3, 0.14);
        const ring = new THREE.Mesh(new THREE.TorusGeometry(2.9, 0.01, 8, 180), new THREE.MeshBasicMaterial({ transparent: true, opacity: 0.55, color: 0xd8c394 }));
        const ring2 = new THREE.Mesh(ring.geometry, ring.material);
        ring.rotation.x = 1.25;
        ring2.rotation.set(0.4, 0.9, 0);
        ring2.scale.setScalar(1.18);
        const hero = new THREE.Group();
        hero.add(knot, ico, ring, ring2);
        sc.add(pts, hero);
        const Sp = (c) => ({
            c,
            v: 0,
            t: c,
            step() {
                this.v = (this.v + (this.t - this.c) * 0.055) * 0.82;
                this.c += this.v;
            },
        });
        const X = Sp(0), Y = Sp(0), S = Sp(1.5), Z = Sp(7), O = Sp(1), PX = Sp(0), PY = Sp(0);
        const M = { login: [0, 0, 1.5, 7, 1], app: [3.9, 1.8, 0.45, 8.5, 0.38], dive: [0, 0, 7, 3.2, 0.25] };
        let tm = 0, kb = 0.42, rb = 0.55;
        const size = () => {
            rd.setSize(innerWidth, innerHeight, false);
            cam.aspect = innerWidth / innerHeight;
            cam.updateProjectionMatrix();
        };
        size();
        addEventListener('resize', size);
        addEventListener('pointermove', (e) => {
            PX.t = (e.clientX / innerWidth - 0.5) * 1.4;
            PY.t = -(e.clientY / innerHeight - 0.5) * 0.9;
        });
        const mode = (m) => {
            const a = M[m];
            X.t = a[0]; Y.t = a[1]; S.t = a[2]; Z.t = a[3]; O.t = a[4];
        };
        const theme = (l) => {
            const c = l ? 0x1b6f80 : 0x6fb8c6;
            const c2 = l ? 0x2d7f94 : 0x4a8fa3;
            const cg = l ? 0x8a6d38 : 0xd8c394;
            pm.color.setHex(l ? 0x1b6f80 : 0xa8d6df);
            pm.blending = l ? THREE.NormalBlending : THREE.AdditiveBlending;
            pm.opacity = l ? 0.6 : 0.7;
            pm.needsUpdate = true;
            knot.material.color.setHex(c);
            ico.material.color.setHex(c2);
            ring.material.color.setHex(cg);
            kb = l ? 0.3 : 0.42;
            rb = l ? 0.16 : 0.55;
        };
        const loop = () => {
            requestAnimationFrame(loop);
            if (document.hidden) return;
            tm += 0.01;
            [X, Y, S, Z, O, PX, PY].forEach((s) => s.step());
            hero.position.set(X.c, Y.c, 0);
            hero.scale.setScalar(S.c);
            knot.rotation.x = tm * 0.5;
            knot.rotation.y = tm * 0.8;
            ico.rotation.y = -tm * 0.3;
            ico.rotation.x = tm * 0.2;
            ring.rotation.z = tm * 0.4;
            ring2.rotation.y = tm * 0.3;
            knot.material.opacity = kb * O.c;
            ico.material.opacity = kb * 0.33 * O.c;
            ring.material.opacity = rb * O.c;
            pts.rotation.y = tm * 0.06 + scrollY * 0.0005;
            pts.rotation.x = PY.c * 0.1;
            cam.position.set(PX.c, PY.c, Z.c);
            cam.lookAt(0, 0, 0);
            rd.render(sc, cam);
        };
        const start = login() ? 'login' : 'app';
        if (start === 'app') {
            let fromLogin = false;
            try {
                fromLogin = sessionStorage.getItem('ajoDive') === '1';
                sessionStorage.removeItem('ajoDive');
            } catch (e) {
                /* ignore */
            }
            if (fromLogin) {
                const a = M.dive;
                X.c = a[0]; Y.c = a[1]; S.c = a[2]; Z.c = a[3]; O.c = a[4];
            }
        }
        mode(start);
        theme(!isDark());
        loop();
        new MutationObserver(() => theme(!isDark())).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
        document.addEventListener('livewire:navigated', () => mode(login() ? 'login' : 'app'));
        return { mode };
    })();

    /* Spotlight, 3D spring tilt, magnetic buttons */
    const TS = new WeakMap();
    let lastT = null;
    let lastM = null;
    const tiltTo = (el, tx, ty) => {
        let s = TS.get(el);
        if (!s) {
            s = { x: 0, y: 0, tx: 0, ty: 0, vx: 0, vy: 0, raf: 0 };
            TS.set(el, s);
        }
        s.tx = tx;
        s.ty = ty;
        if (s.raf) return;
        const f = () => {
            s.vx = (s.vx + (s.tx - s.x) * 0.09) * 0.84;
            s.vy = (s.vy + (s.ty - s.y) * 0.09) * 0.84;
            s.x += s.vx;
            s.y += s.vy;
            el.style.transform = `perspective(900px) rotateX(${s.x}deg) rotateY(${s.y}deg)`;
            if (Math.abs(s.vx) + Math.abs(s.vy) + Math.abs(s.tx - s.x) + Math.abs(s.ty - s.y) > 0.015) s.raf = requestAnimationFrame(f);
            else {
                s.raf = 0;
                if (!s.tx && !s.ty) el.style.transform = '';
            }
        };
        s.raf = requestAnimationFrame(f);
    };

    document.addEventListener('pointermove', (e) => {
        if (e.pointerType === 'touch' || !e.target.closest) return;
        const t = e.target.closest('.t3');
        const fx = e.target.closest('.fx,.fi-section,.fi-ta-ctn');
        const m = e.target.closest('.mag,.fi-header-actions-ctn .fi-btn');
        if (fx) {
            const r = fx.getBoundingClientRect();
            fx.style.setProperty('--mx', e.clientX - r.left + 'px');
            fx.style.setProperty('--my', e.clientY - r.top + 'px');
        }
        if (RM) return;
        if (lastT && lastT !== t) tiltTo(lastT, 0, 0);
        lastT = t;
        if (t) {
            const r = t.getBoundingClientRect();
            tiltTo(t, ((e.clientY - r.top) / r.height - 0.5) * -12, ((e.clientX - r.left) / r.width - 0.5) * 12);
        }
        if (lastM && lastM !== m) lastM.style.translate = '';
        lastM = m;
        if (m) {
            const r = m.getBoundingClientRect();
            m.style.translate = `${(e.clientX - r.left - r.width / 2) * 0.2}px ${(e.clientY - r.top - r.height / 2) * 0.3}px`;
        }
    });

    document.addEventListener('click', (e) => {
        const dive = e.target.closest?.('[data-ajo-dive]');
        if (dive) window.ajoDive();
    });

    document.addEventListener('DOMContentLoaded', window.ajoCount);
    document.addEventListener('livewire:navigated', window.ajoCount);
})();
