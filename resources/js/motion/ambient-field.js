import { SPRING_PRESETS, stepSpring2D } from './physics.js';

/**
 * Obsidian spectral ambient light-field (inspired by loudsrl.com).
 * Uses DPR-capped 2D canvas + damped 2D spring inertia instead of heavy WebGL shaders.
 * Pauses automatically when hidden or when prefers-reduced-motion is enabled.
 */
export function initAmbientField(reducedMotion) {
    const canvas = document.querySelector('[data-ajo-ambient]');

    if (!(canvas instanceof HTMLCanvasElement)) {
        return;
    }

    const ctx = canvas.getContext('2d', { alpha: true });

    if (!ctx) {
        return;
    }

    let width = window.innerWidth;
    let height = window.innerHeight;
    let dpr = Math.min(window.devicePixelRatio || 1, 1.5);

    const resize = () => {
        width = window.innerWidth;
        height = window.innerHeight;
        dpr = Math.min(window.devicePixelRatio || 1, 1.5);
        canvas.width = Math.max(1, Math.floor(width * dpr));
        canvas.height = Math.max(1, Math.floor(height * dpr));
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    };

    resize();
    window.addEventListener('resize', resize, { passive: true });

    const pointerTarget = { x: 0.5, y: 0.3 };
    const pointerSpring = { x: 0.5, y: 0.3, vx: 0, vy: 0, settled: false };

    if (reducedMotion) {
        drawFrame(ctx, width, height, 0.5, 0.28, 0);
        return;
    }

    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        window.addEventListener(
            'pointermove',
            (event) => {
                pointerTarget.x = event.clientX / Math.max(1, width);
                pointerTarget.y = event.clientY / Math.max(1, height);
            },
            { passive: true },
        );
    }

    let rafId = 0;
    let lastTime = performance.now();

    const tick = (now) => {
        if (document.hidden) {
            lastTime = now;
            rafId = window.requestAnimationFrame(tick);
            return;
        }

        const dt = (now - lastTime) / 1000;
        lastTime = now;

        const next = stepSpring2D(pointerSpring, pointerTarget, SPRING_PRESETS.ambient, dt);
        pointerSpring.x = next.x;
        pointerSpring.y = next.y;
        pointerSpring.vx = next.vx;
        pointerSpring.vy = next.vy;

        const scrollRatio = window.scrollY / Math.max(1, document.documentElement.scrollHeight - height);
        drawFrame(ctx, width, height, pointerSpring.x, pointerSpring.y, scrollRatio);

        rafId = window.requestAnimationFrame(tick);
    };

    rafId = window.requestAnimationFrame(tick);

    window.addEventListener('beforeunload', () => {
        if (rafId) {
            window.cancelAnimationFrame(rafId);
        }
    });
}

function drawFrame(ctx, width, height, px, py, scrollRatio) {
    ctx.clearRect(0, 0, width, height);

    const t = performance.now() * 0.00028;
    const cx1 = width * (0.22 + (px - 0.5) * 0.24 + Math.sin(t) * 0.03);
    const cy1 = height * (0.20 + (py - 0.5) * 0.18 + scrollRatio * 0.16);

    const cx2 = width * (0.78 - (px - 0.5) * 0.20 + Math.cos(t * 0.9) * 0.04);
    const cy2 = height * (0.58 + scrollRatio * 0.22);

    const maxR = Math.max(width, height) * 0.52;

    const g1 = ctx.createRadialGradient(cx1, cy1, 0, cx1, cy1, maxR);
    g1.addColorStop(0, 'rgba(0, 180, 240, 0.20)');
    g1.addColorStop(0.45, 'rgba(99, 212, 113, 0.085)');
    g1.addColorStop(1, 'rgba(7, 12, 22, 0)');
    ctx.fillStyle = g1;
    ctx.fillRect(0, 0, width, height);

    const g2 = ctx.createRadialGradient(cx2, cy2, 0, cx2, cy2, maxR * 0.85);
    g2.addColorStop(0, 'rgba(212, 225, 52, 0.13)');
    g2.addColorStop(0.42, 'rgba(0, 180, 240, 0.06)');
    g2.addColorStop(1, 'rgba(7, 12, 22, 0)');
    ctx.fillStyle = g2;
    ctx.fillRect(0, 0, width, height);
}
