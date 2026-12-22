import assert from 'node:assert/strict';
import test from 'node:test';
import {
    SPRING_PRESETS,
    clamp,
    computeDwellProgress,
    computeScrollProgress,
    computeStaggerSchedule,
    computeTilt,
    computeWordOffsetEm,
    lerp,
    stepSpring,
    stepSpring2D,
} from '../../resources/js/motion/physics.js';

test('stepSpring converges smoothly to target across 60Hz, 120Hz, and 144Hz frame rates', () => {
    for (const hz of [60, 120, 144]) {
        const dt = 1 / hz;
        let state = { value: 0, velocity: 0, settled: false };

        for (let frame = 0; frame < hz * 2; frame += 1) {
            state = stepSpring(state, 12, SPRING_PRESETS.snappy, dt);
        }

        assert.equal(state.value, 12, `Expected convergence at ${hz}Hz`);
        assert.equal(state.velocity, 0, `Expected zero residual velocity at ${hz}Hz`);
        assert.equal(state.settled, true);
    }
});

test('stepSpring respects inertia and mass (heavier mass moves slower initially)', () => {
    const light = stepSpring({ value: 0, velocity: 0 }, 10, { stiffness: 200, damping: 20, mass: 0.5 }, 1 / 60);
    const heavy = stepSpring({ value: 0, velocity: 0 }, 10, { stiffness: 200, damping: 20, mass: 3.0 }, 1 / 60);

    assert.ok(light.value > heavy.value, 'Lighter mass should accelerate faster than heavier mass');
    assert.ok(light.velocity > heavy.velocity, 'Lighter mass should gain higher velocity in the same step');
});

test('stepSpring2D settles pointer displacement smoothly back to origin', () => {
    let state = { x: 18, y: -14, vx: 40, vy: -25, settled: false };
    const origin = { x: 0, y: 0 };

    for (let frame = 0; frame < 180; frame += 1) {
        state = stepSpring2D(state, origin, SPRING_PRESETS.gentle, 1 / 60);
    }

    assert.equal(state.x, 0);
    assert.equal(state.y, 0);
    assert.equal(state.settled, true);
});

test('computeDwellProgress produces deliberate dwell plateaus across multi-stage runways', () => {
    // 3 stages with dwellRatio = 0.65 -> ramp occupies [0, 0.35), dwell occupies [0.35, 1.0]
    const stage0Ramp = computeDwellProgress(0.05, 3, 0.65);
    assert.equal(stage0Ramp.activeIndex, 0);
    assert.equal(stage0Ramp.isDwelling, false);
    assert.ok(stage0Ramp.stageProgress > 0 && stage0Ramp.stageProgress < 1);

    const stage0DwellStart = computeDwellProgress(0.14, 3, 0.65);
    const stage0DwellEnd = computeDwellProgress(0.28, 3, 0.65);
    assert.equal(stage0DwellStart.activeIndex, 0);
    assert.equal(stage0DwellStart.isDwelling, true);
    assert.equal(stage0DwellStart.stageProgress, 1);
    assert.equal(stage0DwellEnd.isDwelling, true, 'Stage 0 should hold steady during its dwell window');
    assert.equal(stage0DwellEnd.stageProgress, 1);

    const stage1 = computeDwellProgress(0.45, 3, 0.65);
    assert.equal(stage1.activeIndex, 1);

    const stage2End = computeDwellProgress(1.0, 3, 0.65);
    assert.equal(stage2End.activeIndex, 2);
    assert.equal(stage2End.isDwelling, true);
    assert.equal(stage2End.stageProgress, 1);
});

test('computeStaggerSchedule sequences elements one by one and caps total delay', () => {
    const schedule = computeStaggerSchedule(10, 75, 420);

    assert.equal(schedule.length, 10);
    assert.deepEqual(schedule.slice(0, 6), [0, 75, 150, 225, 300, 375]);
    assert.equal(schedule[6], 420);
    assert.equal(schedule[9], 420);

    for (let i = 1; i < schedule.length; i += 1) {
        assert.ok(schedule[i] >= schedule[i - 1], 'Stagger schedule must be monotonically non-decreasing');
    }
});

test('clamp and lerp handle NaN and out-of-bounds inputs safely', () => {
    assert.equal(clamp(Number.NaN, 0, 1), 0);
    assert.equal(clamp(-4, 0, 1), 0);
    assert.equal(clamp(9, 0, 1), 1);
    assert.equal(lerp(10, 20, 0.25), 12.5);
});

test('computeWordOffsetEm advances one item height per word and never lands on the whole track', () => {
    // Track holds 3 words; offset for word 1 must be one item (1.22em), not 3 items.
    assert.equal(computeWordOffsetEm(0), -0);
    assert.equal(Number(computeWordOffsetEm(1).toFixed(2)), -1.22);
    assert.equal(Number(computeWordOffsetEm(2).toFixed(2)), -2.44);

    for (const bad of [Number.NaN, -3, undefined]) {
        assert.equal(computeWordOffsetEm(bad), -0, 'Invalid indices clamp to the first word');
    }
});

test('computeScrollProgress clamps to [0, 1] and handles short pages safely', () => {
    assert.equal(computeScrollProgress(0, 3000, 900), 0);
    assert.equal(computeScrollProgress(1050, 3000, 900), 0.5);
    assert.equal(computeScrollProgress(99999, 3000, 900), 1);
    assert.equal(computeScrollProgress(200, 500, 900), 0, 'page shorter than viewport has no scroll progress');
    assert.equal(computeScrollProgress(Number.NaN, 3000, 900), 0);
});

test('computeTilt maps pointer position to clamped 3D angles with opposing axes', () => {
    const centre = computeTilt(0, 0);
    assert.ok(Math.abs(centre.rx) < 1e-9);
    assert.ok(Math.abs(centre.ry) < 1e-9);

    const right = computeTilt(0.5, 0, 2.4);
    assert.ok(Math.abs(right.ry - 2.4) < 1e-9, 'pointer right rotates around Y');
    assert.ok(Math.abs(right.rx) < 1e-9);

    const bottom = computeTilt(0, 0.5, 2.4);
    assert.ok(Math.abs(bottom.rx + 2.4) < 1e-9, 'pointer below centre tilts the top edge back');

    const clamped = computeTilt(4, -4, 2.4);
    assert.ok(Math.abs(clamped.ry) <= 2.4 && Math.abs(clamped.rx) <= 2.4);
    assert.ok(Math.abs(computeTilt(0.5, 0, 99).ry) <= 6, 'maxDeg is capped at 6 degrees');
});
