/**
 * Admin visual capture: signs in with the local admin credentials from .env
 * and screenshots the Filament login, dashboard and resources.
 * Usage: node scripts/admin-audit.mjs [baseUrl] [outDir]
 */
import fs from 'node:fs';
import path from 'node:path';
import { chromium } from 'playwright-core';

const BASE_URL = process.argv[2] || 'http://localhost:8000';
const OUT_DIR = path.resolve(process.argv[3] || 'storage/app/visual-audit');

function env(key) {
    if (process.env[key]) return process.env[key];
    const raw = fs.readFileSync('.env', 'utf8');
    const line = raw.split(/\r?\n/).find((l) => l.startsWith(`${key}=`));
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

fs.mkdirSync(OUT_DIR, { recursive: true });

const browser = await chromium.launch({
    executablePath: resolveChromiumExecutable(),
    headless: true,
    args: ['--no-sandbox', '--disable-gpu'],
});

try {
    const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await context.newPage();
    const consoleErrors = [];
    page.on('console', (msg) => {
        if (msg.type() === 'error') consoleErrors.push(msg.text().slice(0, 200));
    });
    page.on('pageerror', (err) => consoleErrors.push('pageerror: ' + err.message.slice(0, 200)));

    await page.goto(`${BASE_URL}/admin/login`, { waitUntil: 'domcontentloaded' });
    await page.waitForTimeout(2500);
    await page.screenshot({ path: path.join(OUT_DIR, 'admin-login.png') });
    await page.screenshot({ path: path.join(OUT_DIR, 'admin-login-full.png'), fullPage: true });

    const identity = page.locator('input[wire\\:model="identity"]');
    await identity.fill(env('ADMIN_EMAIL') || 'admin@ajocorp.id');
    await page.locator('input[type="password"]').fill(env('ADMIN_PASSWORD') || '');
    await page.waitForTimeout(200);
    await page.locator('button[type="submit"]').first().click();
    await page.waitForTimeout(6000);

    if (/\/admin\/login/.test(page.url())) {
        await page.screenshot({ path: path.join(OUT_DIR, 'admin-login-failed.png') });
        throw new Error(`Admin login failed, still on ${page.url()}`);
    }

    await page.goto(`${BASE_URL}/admin`, { waitUntil: 'domcontentloaded' });
    await page.waitForTimeout(2600);
    await page.screenshot({ path: path.join(OUT_DIR, 'admin-dashboard.png') });
    await page.screenshot({ path: path.join(OUT_DIR, 'admin-dashboard-full.png'), fullPage: true });

    for (const [name, slug] of [
        ['inquiries', 'inquiries'],
        ['projects', 'projects'],
        ['services', 'services'],
        ['team', 'team-members'],
    ]) {
        await page.goto(`${BASE_URL}/admin/${slug}`, { waitUntil: 'domcontentloaded' });
        await page.waitForTimeout(1400);
        await page.screenshot({ path: path.join(OUT_DIR, `admin-${name}.png`) });
    }

    const mobile = await browser.newContext({ viewport: { width: 375, height: 812 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2 });
    const mpage = await mobile.newPage();
    await mpage.goto(`${BASE_URL}/admin`, { waitUntil: 'domcontentloaded' });
    await mpage.waitForTimeout(1800);
    if (/\/admin\/login/.test(mpage.url())) {
        await mpage.waitForSelector('input[wire\\:model="identity"]', { timeout: 15000 });
        await mpage.fill('input[wire\\:model="identity"]', env('ADMIN_EMAIL') || 'admin@ajocorp.id');
        await mpage.fill('input[type="password"]', env('ADMIN_PASSWORD') || '');
        await mpage.locator('button[type="submit"]').first().click();
        await mpage.waitForTimeout(4500);
        await mpage.goto(`${BASE_URL}/admin`, { waitUntil: 'domcontentloaded' });
        await mpage.waitForTimeout(1800);
    }
    await mpage.screenshot({ path: path.join(OUT_DIR, 'admin-mobile-dashboard.png') });
    await mobile.close();

    console.log(JSON.stringify({ outDir: OUT_DIR, consoleErrors }, null, 2));
} finally {
    await browser.close();
}
