/**
 * Visual audit capture: hero, every scroll section, mobile, and admin dashboard.
 * Usage: node scripts/visual-audit.mjs [baseUrl] [outDir]
 */
import fs from 'node:fs';
import path from 'node:path';
import { chromium } from 'playwright-core';

const BASE_URL = process.argv[2] || process.env.E2E_BASE_URL || 'http://localhost:8000';
const OUT_DIR = path.resolve(process.argv[3] || 'storage/app/visual-audit');

function resolveChromiumExecutable() {
    if (process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE && fs.existsSync(process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE)) {
        return process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE;
    }
    const localAppData = process.env.LOCALAPPDATA;
    if (!localAppData) return undefined;
    const msDir = path.join(localAppData, 'ms-playwright');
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

const SECTIONS = [
    ['hero', null],
    ['capabilities', '#capabilities'],
    ['process', '#process'],
    ['work', '#work'],
    ['studio', '#studio'],
    ['footer', 'footer'],
];

const shots = [];

async function settle(page) {
    await page.evaluate(() => document.fonts?.ready);
    await page
        .waitForFunction(
            () => {
                const words = Array.from(document.querySelectorAll('.ajo-word-rise'));
                return words.length === 0 || words.every((word) => Number(getComputedStyle(word).opacity) >= 0.99);
            },
            { timeout: 2500 },
        )
        .catch(() => {});
    await page.waitForTimeout(220);
}

async function capture(page, name) {
    const file = path.join(OUT_DIR, `${name}.png`);
    await page.screenshot({ path: file });
    shots.push(file);
}

const browser = await chromium.launch({
    executablePath: resolveChromiumExecutable(),
    headless: true,
    args: ['--no-sandbox', '--disable-gpu'],
});

fs.mkdirSync(OUT_DIR, { recursive: true });

try {
    // Desktop section-by-section
    const desktop = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await desktop.newPage();
    await page.goto(BASE_URL, { waitUntil: 'domcontentloaded' });
    await page.waitForFunction(() => !document.querySelector('[data-ajo-preloader]'), { timeout: 6000 }).catch(() => {});
    await settle(page);

    for (const [name, selector] of SECTIONS) {
        if (selector) {
            await page.locator(selector).scrollIntoViewIfNeeded();
            await page.waitForTimeout(520);
        }
        await capture(page, `desktop-${name}`);
    }

    await page.emulateMedia({ reducedMotion: 'reduce' });
    await page.goto(BASE_URL, { waitUntil: 'domcontentloaded' });
    await settle(page);
    await page.screenshot({ path: path.join(OUT_DIR, 'desktop-full.png'), fullPage: true });
    shots.push(path.join(OUT_DIR, 'desktop-full.png'));
    await page.emulateMedia({ reducedMotion: null });

    await page.goto(`${BASE_URL}/projects`, { waitUntil: 'domcontentloaded' });
    await settle(page);
    await capture(page, 'desktop-projects');

    const firstProject = await page.locator('article a').first().getAttribute('href').catch(() => null);
    if (firstProject) {
        await page.goto(`${BASE_URL}${firstProject.startsWith('http') ? new URL(firstProject).pathname : firstProject}`, { waitUntil: 'domcontentloaded' });
        await settle(page);
        await capture(page, 'desktop-project-detail');
    }

    await page.goto(`${BASE_URL}/inquiries`, { waitUntil: 'domcontentloaded' });
    await settle(page);
    await capture(page, 'desktop-inquiries');

    await desktop.close();

    // Mobile 375
    const mobile = await browser.newContext({ viewport: { width: 375, height: 812 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2 });
    const mpage = await mobile.newPage();
    await mpage.goto(BASE_URL, { waitUntil: 'domcontentloaded' });
    await mpage.waitForFunction(() => !document.querySelector('[data-ajo-preloader]'), { timeout: 6000 }).catch(() => {});
    await settle(mpage);
    await capture(mpage, 'mobile-hero');
    await mpage.screenshot({ path: path.join(OUT_DIR, 'mobile-full.png'), fullPage: true });
    shots.push(path.join(OUT_DIR, 'mobile-full.png'));
    await mobile.close();

    console.log(JSON.stringify({ baseUrl: BASE_URL, outDir: OUT_DIR, shots }, null, 2));
} finally {
    await browser.close();
}
