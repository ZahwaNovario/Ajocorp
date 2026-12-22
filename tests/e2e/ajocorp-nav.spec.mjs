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
    for (const dir of fs.readdirSync(msDir).filter((n) => /^chromium-\d+$/.test(n)).sort().reverse()) {
        for (const rel of ['chrome-win64/chrome.exe', 'chrome-win/chrome.exe', 'chrome-linux/chrome']) {
            const candidate = path.join(msDir, dir, rel);
            if (fs.existsSync(candidate)) return candidate;
        }
    }
    return undefined;
}

let browser;

before(async () => {
    browser = await chromium.launch({ executablePath: resolveChromiumExecutable(), headless: true, args: ['--no-sandbox', '--disable-gpu'] });
});

after(async () => {
    if (browser) await browser.close();
});

test('desktop nav: AJO CLUB wordmark, pill indicator follows the active route, sheet opens with staggered links', async () => {
    const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await context.newPage();
    const errors = [];
    page.on('pageerror', (e) => errors.push(e.message));
    page.on('console', (m) => m.type() === 'error' && errors.push(m.text()));

    await page.goto(`${BASE_URL}/services`, { waitUntil: 'domcontentloaded' });
    await page.waitForFunction(() => !document.querySelector('[data-ajo-preloader]'), { timeout: 6000 }).catch(() => {});
    await page.waitForTimeout(500);

    // Wordmark image present and loaded, no letter badge.
    const logo = page.locator('.ajo-nav-logo');
    assert.equal(await logo.count(), 1);
    assert.match(await logo.getAttribute('src'), /brand\/ajoclub-logo\.png$/);
    assert.ok((await logo.evaluate((el) => el.naturalWidth)) > 200, 'wordmark should load');
    assert.equal(await page.locator('.ajo-brand-square').count(), 0);

    // Desktop pill nav: 5 items, active one matches the route, thumb is on it.
    const items = page.locator('[data-nav-item]');
    assert.equal(await items.count(), 5);
    assert.equal(await page.locator('[data-nav-item].is-active').innerText(), 'Services');
    const pill = page.locator('[data-nav-pill]');
    assert.equal(await pill.evaluate((el) => getComputedStyle(el).display), 'block');
    await page.waitForTimeout(700);
    const pillBox = await pill.boundingBox();
    const activeBox = await page.locator('[data-nav-item].is-active').boundingBox();
    assert.ok(pillBox && activeBox && Math.abs(pillBox.x - activeBox.x) < 2, 'thumb should sit on the active item');

    // Hover moves the thumb without changing the active item.
    await items.nth(0).hover();
    await page.waitForTimeout(700);
    const hoverBox = await items.nth(0).boundingBox();
    const movedPill = await pill.boundingBox();
    assert.ok(hoverBox && movedPill && Math.abs(movedPill.x - hoverBox.x) < 2, 'thumb follows hover');
    assert.equal(await page.locator('[data-nav-item].is-active').innerText(), 'Services');

    // Menu sheet opens, links stagger in, close button + Escape work.
    await page.locator('[data-mobile-nav-toggle]').evaluate((el) => el.click());
    await page.waitForTimeout(900);
    const sheet = page.locator('#ajo-nav-sheet');
    assert.equal(await sheet.getAttribute('aria-hidden'), 'false');
    assert.equal(await sheet.evaluate((el) => el.classList.contains('is-open')), true);
    const linkOpacity = await sheet.locator('[data-nav-sheet-link]').first().evaluate((el) => Number(getComputedStyle(el).opacity));
    assert.equal(linkOpacity, 1, 'sheet links must be fully visible after the stagger');
    await page.keyboard.press('Escape');
    await page.waitForTimeout(700);
    assert.equal(await page.locator('[data-mobile-nav-toggle]').getAttribute('aria-expanded'), 'false');

    assert.deepEqual(errors, [], `no console errors: ${errors.join('; ')}`);
    await context.close();
});

test('tablet + phone: sheet is a full drawer on phones, side panel on tablet, no overflow', async () => {
    for (const [width, height, mobile] of [[820, 1180, false], [375, 812, true], [320, 700, true]]) {
        const context = await browser.newContext({ viewport: { width, height }, isMobile: mobile, hasTouch: mobile });
        const page = await context.newPage();
        await page.goto(`${BASE_URL}/`, { waitUntil: 'domcontentloaded' });
        await page.waitForFunction(() => !document.querySelector('[data-ajo-preloader]'), { timeout: 6000 }).catch(() => {});
        await page.waitForTimeout(400);

        assert.equal(await page.locator('[data-nav-item]').count() > 0 && await page.locator('.ajo-nav-desk').evaluate((el) => getComputedStyle(el).display), width >= 1024 ? 'flex' : 'none');

        const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
        assert.ok(overflow <= 0, `no horizontal overflow at ${width}px`);

        const toggle = page.locator('[data-mobile-nav-toggle]');
        if (width < 1024) {
            assert.equal(await toggle.isVisible(), true);
            await toggle.click();
            await page.waitForTimeout(800);
            const rect = await page.locator('#ajo-nav-sheet').boundingBox();
            assert.ok(rect, 'sheet visible');
            if (width < 640) {
                assert.ok(Math.abs(rect.width - width) <= 1 && Math.abs(rect.height - height) <= 1, `phone sheet fills viewport (${rect.width}x${rect.height})`);
            } else {
                assert.ok(rect.width <= 460 && rect.width >= 300, `tablet sheet is a side panel (${rect.width})`);
            }
            // Focus trap: tabbing stays inside the sheet.
            for (let i = 0; i < 9; i += 1) await page.keyboard.press('Tab');
            const inside = await page.evaluate(() => document.querySelector('#ajo-nav-sheet').contains(document.activeElement));
            assert.equal(inside, true, 'focus must stay inside the open sheet');
            await page.keyboard.press('Escape');
        } else {
            assert.equal(await toggle.isVisible(), false, 'burger hidden on desktop');
        }
        await context.close();
    }
});

test('sub pages render with band, sub tabs and next-page lane; curtain links navigate internally', async () => {
    const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await context.newPage();
    const errors = [];
    page.on('pageerror', (e) => errors.push(e.message));

    for (const [route, heading] of [['/services', /What we build/], ['/process', /Three phases, start to handover/], ['/studio', /people you talk to/]]) {
        const res = await page.goto(`${BASE_URL}${route}`, { waitUntil: 'domcontentloaded' });
        assert.equal(res.status(), 200);
        assert.match(await page.locator('h1').innerText(), heading);
        assert.equal(await page.locator('.ajo-page-band').count(), 1);
        assert.equal(await page.locator('.ajo-next-page, .ajo-nextpage').count() >= 1, true);
        const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
        assert.ok(overflow <= 0);
    }

    // Services sub tabs: thumb starts on the first tab, moves on click.
    await page.goto(`${BASE_URL}/services`, { waitUntil: 'domcontentloaded' });
    await page.waitForTimeout(500);
    const tabs = page.locator('.ajo-subtab');
    assert.equal(await tabs.count(), 4);
    const thumbBefore = await page.locator('[data-subtab-thumb]').boundingBox();
    await tabs.nth(1).click();
    await page.waitForTimeout(700);
    const thumbAfter = await page.locator('[data-subtab-thumb]').boundingBox();
    assert.ok(thumbBefore && thumbAfter && thumbAfter.x > thumbBefore.x + 50, 'thumb moves to the clicked service');
    assert.equal(await tabs.nth(1).getAttribute('aria-selected'), 'true');

    // Curtained internal navigation from the next-page link (flag → sweep in → real navigation).
    await page.goto(`${BASE_URL}/services`, { waitUntil: 'domcontentloaded' });
    await page.waitForTimeout(400);
    await page.locator('.ajo-nextpage').click();
    await page.waitForURL(/\/process$/, { timeout: 8000 });
    assert.match(await page.locator('h1').innerText(), /Three phases/);

    // Same-document hash links stay native (no curtain flag set).
    assert.deepEqual(errors, [], `no page errors: ${errors.join('; ')}`);
    await context.close();
});
