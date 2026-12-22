/**
 * Pure deterministic physics & motion choreography primitives for Ajocorp.
 * Zero DOM dependencies so Node's native test runner verifies every invariant directly.
 */

export const SPRING_PRESETS = Object.freeze({
    snappy: Object.freeze({ stiffness: 320, damping: 28, mass: 1.0 }),
    gentle: Object.freeze({ stiffness: 180, damping: 26, mass: 1.1 }),
    ambient: Object.freeze({ stiffness: 42, damping: 18, mass: 1.45 }),
});

export function clamp(value, min, max) {
    if (!Number.isFinite(value)) return min;
    return Math.min(max, Math.max(min, value));
}

export function lerp(start, end, alpha) {
    return start + (end - start) * clamp(alpha, 0, 1);
}

/**
 * Advance a 1D damped harmonic oscillator by dt seconds using semi-implicit Euler sub-steps.
 * Models real-world inertia, mass, stiffness, and viscous damping stably across 60-144Hz frames.
 */
export function stepSpring(state, target, config = SPRING_PRESETS.gentle, dt = 1 / 60) {
    const stiffness = config.stiffness ?? 180;
    const damping = config.damping ?? 26;
    const mass = Math.max(0.1, config.mass ?? 1.0);
    const safeDt = clamp(dt, 1 / 240, 1 / 20);
    const maxSubStep = 1 / 120;
    const steps = Math.max(1, Math.ceil(safeDt / maxSubStep));
    const h = safeDt / steps;

    let value = state.value;
    let velocity = state.velocity;

    for (let i = 0; i < steps; i += 1) {
        const springForce = -stiffness * (value - target);
        const dampingForce = -damping * velocity;
        const acceleration = (springForce + dampingForce) / mass;

        velocity += acceleration * h;
        value += velocity * h;
    }

    const settled = Math.abs(target - value) < 0.001 && Math.abs(velocity) < 0.002;

    return {
        value: settled ? target : value,
        velocity: settled ? 0 : velocity,
        settled,
    };
}

/**
 * Advance a 2D vector spring (e.g., pointer inertia, magnetic button pull, ambient light-field).
 */
export function stepSpring2D(state, target, config = SPRING_PRESETS.ambient, dt = 1 / 60) {
    const nextX = stepSpring({ value: state.x, velocity: state.vx }, target.x, config, dt);
    const nextY = stepSpring({ value: state.y, velocity: state.vy }, target.y, config, dt);

    return {
        x: nextX.value,
        y: nextY.value,
        vx: nextX.velocity,
        vy: nextY.velocity,
        settled: nextX.settled && nextY.settled,
    };
}

/**
 * Maps continuous scroll progress p in [0, 1] across N stages into deliberate dwell plateaus
 * ("efek jeda", inspired by every.com).
 *
 * Each stage consists of:
 *  - a brisk transition ramp (first 35% of the stage slot)
 *  - a calm dwell plateau (remaining 65% of the stage slot) where localProgress holds at 1.0
 *    so the reader can absorb the architectural step before the next stage glides in.
 */
export function computeDwellProgress(rawProgress, stageCount, dwellRatio = 0.65) {
    const count = Math.max(1, Math.floor(stageCount));
    const p = clamp(rawProgress, 0, 1);
    const safeDwell = clamp(dwellRatio, 0.2, 0.85);
    const rampRatio = 1 - safeDwell;

    if (count === 1) {
        return {
            activeIndex: 0,
            stageProgress: 1,
            isDwelling: p > rampRatio,
            overallProgress: p,
        };
    }

    const scaled = p * count;
    const activeIndex = Math.min(count - 1, Math.floor(scaled));
    const withinStage = p >= 1 ? 1 : scaled - activeIndex;

    const isDwelling = p >= 1 || withinStage >= rampRatio;
    const stageProgress = isDwelling ? 1 : clamp(withinStage / rampRatio, 0, 1);

    return {
        activeIndex,
        stageProgress,
        isDwelling,
        overallProgress: p,
    };
}

/**
 * Builds a sequential stagger reveal schedule so items arrive one by one (never simultaneously),
 * while bounding maximum total delay so long lists remain responsive.
 */
/**
 * Vertical offset (in em) for the kinetic word cycler. Each word occupies one
 * viewport height, so a percentage of the whole track would scroll every word
 * out of view after the first tick.
 */
export function computeWordOffsetEm(index, itemHeightEm = 1.22) {
    const safeIndex = Math.max(0, Math.floor(Number.isFinite(index) ? index : 0));
    return -safeIndex * itemHeightEm;
}

export function computeStaggerSchedule(itemCount, stepMs = 75, maxTotalDelayMs = 420) {
    const count = Math.max(0, Math.floor(itemCount));
    const safeStep = Math.max(0, stepMs);
    const safeMax = Math.max(0, maxTotalDelayMs);

    const schedule = [];

    for (let i = 0; i < count; i += 1) {
        schedule.push(Math.min(i * safeStep, safeMax));
    }

    return schedule;
}

/**
 * Reading progress in [0, 1] for a scroll container. Guards zero-height pages
 * (short pages) and out-of-range scroll offsets.
 */
export function computeScrollProgress(scrollY, scrollHeight, viewportHeight) {
    const max = Math.max(0, scrollHeight - viewportHeight);
    if (max === 0) {
        return 0;
    }

    return clamp(scrollY / max, 0, 1);
}

/**
 * Maps normalised pointer position (nx, ny in [-0.5, 0.5] around a surface
 * centre) to subtle 3D tilt angles. Pointer right turns the card's right edge
 * back; pointer up leans the top edge back. Clamped so the card never reads as
 * a gimmick.
 */
export function computeTilt(nx, ny, maxDeg = 2.4) {
    const safeMax = clamp(maxDeg, 0, 6);
    const x = clamp(nx, -0.5, 0.5) * 2;
    const y = clamp(ny, -0.5, 0.5) * 2;

    return {
        rx: -y * safeMax,
        ry: x * safeMax,
    };
}
