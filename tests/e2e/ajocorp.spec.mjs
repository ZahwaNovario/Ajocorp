import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import { after, before, test } from 'node:test';
import { chromium } from 'playwright-core';

const BASE_URL = process.env.E2E_BASE_URL || 'http://127.0.0.1:8089';
const SCREENSHOT_DIR = path.resolve('storage/app/e2e-screenshots');

function resolveChromiumExecutable() {
    if (process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE && fs.existsSync(process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE)) {
        return process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE;
    }

    const localAppData = process.env.LOCALAPPDATA;
    if (localAppData) {
        const msDir = path.join(localAppData, 'ms-playwright');
        if (fs.existsSync(msDir)) {
            const dirs = fs
                .readdirSync(msDir)
                .filter((name) => /^chromium-\d+$/.test(name))
                .sort()
                .reverse();

            for (const dir of dirs) {
                for (const rel of ['chrome-win64/chrome.exe', 'chrome-win/chrome.exe', 'chrome-linux/chrome']) {
                    const candidate = path.join(msDir, dir, rel);
                    if (fs.existsSync(candidate)) {
                        return candidate;
                    }
                }
            }
        }
    }

    return undefined;
}

let browser;

before(async () => {
    fs.mkdirSync(SCREENSHOT_DIR, { recursive: true });
    browser = await chromium.launch({
        executablePath: resolveChromiumExecutable(),
        headless: true,
        args: ['--no-sandbox', '--disable-gpu'],
    });
});

after(async () => {
    if (browser) {
        await browser.close();
    }
});

test('home preloader completes, never traps content, and skips on second session visit', async () => {
    const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await context.newPage();

    const consoleErrors = [];
    const pageErrors = [];
    page.on('console', (msg) => {
        if (msg.type() === 'error') consoleErrors.push(msg.text());
    });
    page.on('pageerror', (err) => pageErrors.push(err.message));

    await page.goto(BASE_URL, { waitUntil: 'networkidle' });

    // Wait for preloader to auto-remove cleanly.
    await page.waitForFunction(() => !document.querySelector('[data-ajo-preloader]'), { timeout: 3500 });

    const headlineVisible = await page.locator('h1').isVisible();
    assert.equal(headlineVisible, true);

    await page.screenshot({ path: path.join(SCREENSHOT_DIR, 'home-desktop-hero.png') });

    // Second visit within the same session must not re-render preloader.
    await page.reload({ waitUntil: 'networkidle' });
    const preloaderCount = await page.locator('[data-ajo-preloader]').count();
    assert.equal(preloaderCount, 0, 'Preloader should not reappear in the same session');

    assert.deepEqual(consoleErrors, [], `Console errors found: ${consoleErrors.join('; ')}`);
    assert.deepEqual(pageErrors, [], `Page errors found: ${pageErrors.join('; ')}`);

    await context.close();
});

test('interactive pillar deck, dwell scroll runway, and relational project filter work cleanly', async () => {
    const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await context.newPage();

    await page.goto(BASE_URL, { waitUntil: 'networkidle' });
    await page.waitForFunction(() => !document.querySelector('[data-ajo-preloader]'), { timeout: 3500 });

    // 1. Interactive Capability Pillar Deck (300feetout + loudsrl)
    const tabs = page.locator('[data-pillar-tab]');
    const tabCount = await tabs.count();
    assert.ok(tabCount >= 2, `Expected >= 2 capability pillar tabs, found ${tabCount}`);

    await tabs.nth(1).click();
    assert.equal(await page.locator('[data-pillar-counter]').textContent(), `02 / 0${tabCount}`);

    await page.locator('[data-pillar-next]').click();
    assert.equal(await page.locator('[data-pillar-counter]').textContent(), `03 / 0${tabCount}`);

    // 2. Scroll-dwell workflow runway (every.com)
    await page.locator('#process').scrollIntoViewIfNeeded();
    await page.waitForTimeout(350);
    await page.screenshot({ path: path.join(SCREENSHOT_DIR, 'home-desktop-mid.png') });

    await page.evaluate(() => window.scrollBy(0, 950));
    await page.waitForTimeout(450);

    const readout = (await page.locator('[data-dwell-readout]').textContent())?.trim();
    assert.match(readout ?? '', /^0[1-3] \/ 03$/);

    // 3. Projects Index filter + Project Detail view (or graceful empty-state recovery when DB has no seeded projects)
    await page.goto(`${BASE_URL}/projects`, { waitUntil: 'networkidle' });
    await page.screenshot({ path: path.join(SCREENSHOT_DIR, 'projects-desktop.png') });

    const filterLinks = page.locator('nav[aria-label="Filter projects by service"] a');
    const filterCount = await filterLinks.count();
    const initialCardCount = await page.locator('article a').count();

    if (initialCardCount > 0) {
        if (filterCount > 1) {
            await filterLinks.nth(1).click();
            await page.waitForLoadState('networkidle');
            assert.match(page.url(), /\?service=/);
        }

        const filteredCardCount = await page.locator('article a').count();
        if (filteredCardCount > 0) {
            await page.locator('article a').first().click();
            await page.waitForURL(/\/projects\/[a-z0-9-]+$/, { timeout: 8000 });
            await page.waitForLoadState('networkidle');
            assert.match(page.url(), /\/projects\/[a-z0-9-]+$/);
            assert.equal(await page.locator('h1').isVisible(), true);
        }
    } else {
        await page.getByText('No public projects match this filter yet.').waitFor({ state: 'visible' });
        if (filterCount > 1) {
            await filterLinks.nth(1).click();
            await page.waitForLoadState('networkidle');
            assert.match(page.url(), /\?service=/);
            const resetLink = page.getByRole('link', { name: 'Show all projects' });
            await resetLink.waitFor({ state: 'visible' });
            await resetLink.click();
            await page.waitForLoadState('networkidle');
            assert.match(page.url(), /\/projects$/);
        }
    }

    await context.close();
});

test('inquiry form pre-selects service from query param and submits with single-flight POST (no duplicate API calls)', async () => {
    const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await context.newPage();

    let postInquiriesCount = 0;
    page.on('request', (req) => {
        if (req.method() === 'POST' && req.url().includes('/inquiries')) {
            postInquiriesCount += 1;
        }
    });

    await page.goto(`${BASE_URL}/inquiries?service=custom-web-applications`, { waitUntil: 'networkidle' });

    const selectedValue = await page.locator('#service_id').inputValue();
    assert.notEqual(selectedValue, '', 'Expected active service to be pre-selected from ?service= query param');

    await page.fill('#name', 'Nadia Kusuma');
    await page.fill('#email', 'nadia@example.com');
    await page.fill('#contact_info', '081299998888');
    await page.fill('#budget_range', '20-35 million IDR');
    await page.fill('#project_brief', 'We need a structured member directory and internal operations portal built on Laravel.');

    await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        page.locator('form[data-single-flight-form] button[type="submit"]').click(),
    ]);

    assert.equal(postInquiriesCount, 1, `Expected exactly 1 inquiry POST request, saw ${postInquiriesCount}`);
    const statusText = await page.locator('[role="status"]').textContent();
    assert.match(statusText ?? '', /Inquiry submitted/i);

    await context.close();
});

test('reduced motion bypasses preloader and keeps all reveal elements immediately visible', async () => {
    const context = await browser.newContext({
        viewport: { width: 1440, height: 900 },
        reducedMotion: 'reduce',
    });
    const page = await context.newPage();

    await page.goto(BASE_URL, { waitUntil: 'networkidle' });

    const preloaderCount = await page.locator('[data-ajo-preloader]').count();
    assert.equal(preloaderCount, 0, 'Preloader must be bypassed under prefers-reduced-motion');

    const opacities = await page.locator('[data-reveal]').evaluateAll((els) =>
        els.map((el) => Number.parseFloat(getComputedStyle(el).opacity)),
    );
    assert.ok(opacities.length > 0);
    for (const op of opacities) {
        assert.equal(op, 1, 'Every reveal block must have opacity 1 under reduced motion');
    }

    await context.close();
});

test('zero horizontal overflow across 320, 375, 414, 768, and 1440px viewports plus accessible mobile menu', async () => {
    const routes = ['/', '/projects', '/inquiries'];
    const widths = [320, 375, 414, 768, 1440];

    const context = await browser.newContext({
        viewport: { width: 375, height: 812 },
        reducedMotion: 'reduce',
    });
    const page = await context.newPage();

    for (const width of widths) {
        await page.setViewportSize({ width, height: 812 });

        for (const route of routes) {
            await page.goto(`${BASE_URL}${route}`, { waitUntil: 'networkidle' });
            const overflow = await page.evaluate(() => ({
                scrollWidth: document.documentElement.scrollWidth,
                clientWidth: document.documentElement.clientWidth,
            }));

            assert.ok(
                overflow.scrollWidth <= overflow.clientWidth,
                `Horizontal overflow on ${route} at ${width}px: scrollWidth=${overflow.scrollWidth} > clientWidth=${overflow.clientWidth}`,
            );
        }
    }

    // Verify mobile menu open & Escape close at 375px
    await page.setViewportSize({ width: 375, height: 812 });
    await page.goto(BASE_URL, { waitUntil: 'networkidle' });

    const toggle = page.locator('[data-mobile-nav-toggle]');
    const panel = page.locator('[data-mobile-nav-panel]');

    await toggle.click();
    assert.equal(await toggle.getAttribute('aria-expanded'), 'true');
    assert.equal(await panel.getAttribute('aria-hidden'), 'false');
    await page.waitForTimeout(120);
    assert.equal(await panel.isVisible(), true);
    await page.waitForTimeout(650);
    await page.screenshot({ path: path.join(SCREENSHOT_DIR, 'home-mobile-menu.png') });

    await page.keyboard.press('Escape');
    assert.equal(await toggle.getAttribute('aria-expanded'), 'false');
    await page.waitForTimeout(700);
    assert.equal(await panel.getAttribute('aria-hidden'), 'true');

    await context.close();
});
