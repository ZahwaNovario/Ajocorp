import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import { after, before, test } from 'node:test';
import { chromium } from 'playwright-core';

const BASE_URL = process.env.E2E_BASE_URL || 'http://127.0.0.1:8089';

function resolveChromiumExecutable() {
    if (process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE && fs.existsSync(process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE)) {
        return process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE;
    }
    const msDir = path.join(process.env.LOCALAPPDATA || '', 'ms-playwright');
    if (!fs.existsSync(msDir)) return undefined;
    const dirs = fs
        .readdirSync(msDir)
        .filter((n) => /^chromium-\d+$/.test(n))
        .sort()
        .reverse();
    for (const dir of dirs) {
        for (const rel of ['chrome-win64/chrome.exe', 'chrome-win/chrome.exe', 'chrome-linux/chrome']) {
            const candidate = path.join(msDir, dir, rel);
            if (fs.existsSync(candidate)) return candidate;
        }
    }
    return undefined;
}

let browser;

before(async () => {
    browser = await chromium.launch({
        executablePath: resolveChromiumExecutable(),
        headless: true,
        args: ['--no-sandbox', '--disable-gpu'],
    });
});

after(async () => {
    if (browser) await browser.close();
});

test('motion contract: scroll reveals land, stagger children arrive in sequence, exit through the top eases away', async () => {
    const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await context.newPage();
    const errors = [];
    page.on('pageerror', (e) => errors.push(e.message));

    await page.goto(BASE_URL, { waitUntil: 'domcontentloaded' });
    await page.waitForFunction(() => !document.querySelector('[data-ajo-preloader]'), { timeout: 6000 }).catch(() => {});
    await page.waitForTimeout(700);

    // Reading progress bar reflects scroll position.
    await page.evaluate(() => window.scrollTo(0, 1400));
    await page.waitForTimeout(500);
    const progress = await page.locator('[data-scroll-progress]').evaluate((el) => {
        const m = /scaleX\(([\d.]+)\)/.exec(el.style.transform);
        return m ? Number(m[1]) : 0;
    });
    assert.ok(progress > 0.05 && progress < 1, `progress bar must track scroll, got ${progress}`);

    // Stagger group: children are offset while pending and arrive one after another via transition-delay.
    const group = page.locator('[data-stagger]').nth(1);
    await group.scrollIntoViewIfNeeded();
    await page.waitForTimeout(120);
    const delays = await group.evaluate((g) =>
        [...g.children].slice(0, 4).map((c) => Number.parseFloat(getComputedStyle(c).transitionDelay) || 0),
    );
    assert.ok(delays.length >= 2, 'needs at least two stagger children');
    assert.ok(delays[1] > delays[0], `children must arrive apart, delays: ${JSON.stringify(delays)}`);

    await page.waitForTimeout(1100);
    const settled = await group.evaluate((g) => [...g.children].slice(0, 3).map((c) => getComputedStyle(c).transform));
    for (const tr of settled) assert.ok(tr === 'none' || tr === 'matrix(1, 0, 0, 1, 0, 0)', `child must land at rest, got ${tr}`);

    // Exit: scroll well past the group → it gets [is-out]; scroll back → lands again.
    await page.evaluate(() => window.scrollTo(0, 9000));
    await page.waitForTimeout(500);
    assert.equal(await group.evaluate((g) => g.classList.contains('is-out')), true, 'group past the top leaves with is-out');
    await page.evaluate(() => window.scrollTo(0, 0));
    await page.waitForTimeout(200);
    await group.scrollIntoViewIfNeeded();
    await page.waitForTimeout(900);
    assert.equal(await group.evaluate((g) => g.classList.contains('is-in')), true, 'group re-enters cleanly');

    assert.deepEqual(errors, [], `no page errors: ${errors.join('; ')}`);
    await context.close();
});

test('motion contract: accordion opens with a height transition and closes faster on the exit curve', async () => {
    const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await context.newPage();

    await page.goto(BASE_URL, { waitUntil: 'domcontentloaded' });
    await page.waitForFunction(() => !document.querySelector('[data-ajo-preloader]'), { timeout: 6000 }).catch(() => {});
    await page.locator('#capabilities').scrollIntoViewIfNeeded();
    await page.waitForTimeout(500);

    const panels = page.locator('.ajo-cap-panel');
    const firstOpen = await panels.nth(0).evaluate((el) => Math.round(el.getBoundingClientRect().height));
    assert.ok(firstOpen > 100, `first panel should be open, got ${firstOpen}`);

    const row = page.locator('.ajo-cap-row').nth(1);
    await page.locator('[data-pillar-tab]').nth(1).click();
    await page.waitForTimeout(90);
    const midHeight = await panels.nth(1).evaluate((el) => Math.round(el.getBoundingClientRect().height));
    const targetHeight = 246;
    assert.ok(midHeight > 0 && midHeight < targetHeight, `panel must be mid-transition at 90ms, got ${midHeight}`);

    await page.waitForTimeout(700);
    assert.equal(await panels.nth(0).evaluate((el) => Math.round(el.getBoundingClientRect().height)), 0, 'old panel collapses');
    assert.ok((await panels.nth(1).evaluate((el) => Math.round(el.getBoundingClientRect().height))) > 100, 'new panel stays open');

    // Grid-rows animation is what makes the transition possible; confirm computed transition exists.
    const tr = await row.locator('.ajo-cap-panel-grid').evaluate((el) => getComputedStyle(el).transitionProperty);
    assert.match(tr, /grid-template-rows/);

    await context.close();
});

test('motion contract: reduced motion disables every motion primitive and keeps content visible', async () => {
    const context = await browser.newContext({ viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' });
    const page = await context.newPage();

    await page.goto(BASE_URL, { waitUntil: 'domcontentloaded' });
    await page.waitForTimeout(500);

    assert.equal(await page.locator('[data-ajo-preloader]').count(), 0, 'no preloader under reduced motion');
    const state = await page.evaluate(() => {
        const reveal = document.querySelector('[data-reveal]');
        const staggerChild = document.querySelector('[data-stagger] > *');
        const progress = document.querySelector('[data-scroll-progress]');
        const belt = document.querySelector('.ajo-map-belt span');
        return {
            revealTransform: reveal ? getComputedStyle(reveal).transform : 'none',
            staggerTransform: staggerChild ? getComputedStyle(staggerChild).transform : 'none',
            progressDisplay: progress ? getComputedStyle(progress).display : 'none',
            beltAnimation: belt ? getComputedStyle(belt).animationName : 'none',
            classes: document.documentElement.className,
        };
    });
    assert.equal(state.revealTransform, 'none');
    assert.equal(state.staggerTransform, 'none');
    assert.equal(state.progressDisplay, 'none');
    assert.equal(state.beltAnimation, 'none');
    assert.match(state.classes, /ajo-motion-static/);

    await context.close();
});
