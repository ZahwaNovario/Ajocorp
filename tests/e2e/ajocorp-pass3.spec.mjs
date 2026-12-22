import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import { after, before, test } from 'node:test';
import { chromium } from 'playwright-core';

const BASE_URL = process.env.E2E_BASE_URL || 'http://127.0.0.1:8089';

function env(key) {
    if (process.env[key]) return process.env[key];
    const file = path.resolve('.env');
    if (!fs.existsSync(file)) return undefined;
    const line = fs.readFileSync(file, 'utf8').split(/\r?\n/).find((l) => l.startsWith(`${key}=`));
    return line ? line.slice(key.length + 1).replace(/^"|"$/g, '') : undefined;
}

function resolveChromiumExecutable() {
    if (process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE && fs.existsSync(process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE)) {
        return process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE;
    }
    const msDir = path.join(process.env.LOCALAPPDATA || '', 'ms-playwright');
    if (!fs.existsSync(msDir)) return undefined;
    const dirs = fs.readdirSync(msDir).filter((n) => /^chromium-\d+$/.test(n)).sort().reverse();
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

test('hero system map switches layers and keeps all three readable', async () => {
    const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await context.newPage();

    await page.goto(BASE_URL, { waitUntil: 'domcontentloaded' });
    await page.waitForFunction(() => !document.querySelector('[data-ajo-preloader]'), { timeout: 6000 }).catch(() => {});

    const layer = (key) => page.locator(`[data-map-layer="${key}"]`);
    assert.equal(await layer('records').isVisible(), true);
    assert.equal(await layer('rules').isVisible(), false);

    await page.locator('[data-map-tab][data-map-target="rules"]').click();
    assert.equal(await layer('rules').isVisible(), true);
    assert.equal(await layer('records').isVisible(), false);
    assert.match(await layer('rules').innerText(), /Who sees what/);

    await page.locator('[data-map-tab][data-map-target="screens"]').click();
    assert.equal(await layer('screens').isVisible(), true);
    assert.match(await layer('screens').innerText(), /Client portal/i);

    await context.close();
});

test('capability accordion opens one discipline at a time and updates the counter', async () => {
    const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await context.newPage();

    await page.goto(BASE_URL, { waitUntil: 'domcontentloaded' });
    await page.waitForFunction(() => !document.querySelector('[data-ajo-preloader]'), { timeout: 6000 }).catch(() => {});

    const triggers = page.locator('[data-pillar-tab]');
    const count = await triggers.count();
    assert.ok(count >= 2, `Expected at least 2 capability rows, got ${count}`);

    assert.equal(await triggers.nth(0).getAttribute('aria-expanded'), 'true');
    await triggers.nth(1).click();

    assert.equal(await triggers.nth(1).getAttribute('aria-expanded'), 'true');
    assert.equal(await triggers.nth(0).getAttribute('aria-expanded'), 'false');
    assert.equal((await page.locator('[data-pillar-counter]').textContent())?.trim(), `02 / 0${count}`);

    // Prev/next buttons cycle the same accordion.
    await page.locator('[data-pillar-next]').click();
    assert.equal((await page.locator('[data-pillar-counter]').textContent())?.trim(), `03 / 0${count}`);

    await context.close();
});

test('dark process band pins on desktop and advances the dwell readout while scrolling', async () => {
    const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await context.newPage();

    await page.goto(BASE_URL, { waitUntil: 'domcontentloaded' });
    await page.waitForFunction(() => !document.querySelector('[data-ajo-preloader]'), { timeout: 6000 }).catch(() => {});

    const viewport = page.locator('[data-dwell-viewport]');
    assert.equal(await viewport.getAttribute('data-dwell-mode'), 'pinned');

    const readout = page.locator('[data-dwell-readout]');
    const startTop = await viewport.evaluate((el) => el.getBoundingClientRect().top + window.scrollY);

    await page.evaluate((y) => window.scrollTo(0, y), startTop + 10);
    await page.waitForTimeout(600);
    assert.match((await readout.textContent())?.trim() ?? '', /^01 \/ 03$/);

    const viewportHeight = 900;
    await page.evaluate((y) => window.scrollTo(0, y), startTop + viewportHeight * 2.2);
    await page.waitForTimeout(700);
    assert.match((await readout.textContent())?.trim() ?? '', /^0[2-3] \/ 03$/);

    // The viewport stays pinned: its top is still at the viewport top.
    const pinned = await viewport.evaluate((el) => Math.round(el.getBoundingClientRect().top));
    assert.ok(pinned <= 1 && pinned >= -1, `Expected pinned viewport at top, got ${pinned}`);

    await context.close();
});

test('admin signs in with email and password, then sees the operational dashboard', async () => {
    const email = env('ADMIN_EMAIL');
    const password = env('ADMIN_PASSWORD');

    if (!email || !password) {
        throw new Error('Set ADMIN_EMAIL and ADMIN_PASSWORD in .env or the environment to run the admin E2E.');
    }

    const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await context.newPage();

    await page.goto(`${BASE_URL}/admin/login`, { waitUntil: 'domcontentloaded' });
    await page.waitForSelector('input[wire\\:model="identity"]', { timeout: 15000 });
    await page.fill('input[wire\\:model="identity"]', email);
    await page.fill('input[type="password"]', password);
    await page.locator('button[type="submit"]').first().click();
    await page.waitForTimeout(5000);

    await page.goto(`${BASE_URL}/admin`, { waitUntil: 'domcontentloaded' });
    await page.waitForSelector('.ajo-dash', { timeout: 15000 });

    const dash = await page.locator('.ajo-dash').innerText();
    assert.match(dash, /Pipeline value/i);
    assert.match(dash, /Total inquiries/i);
    assert.match(dash, /Recent activities/i);

    // Quick navigation to a resource table.
    await page.goto(`${BASE_URL}/admin/inquiries`, { waitUntil: 'domcontentloaded' });
    await page.waitForSelector('.fi-ta-ctn, .fi-ta-table, table', { timeout: 15000 });
    assert.match(await page.content(), /Inquiries/);

    await context.close();
});
