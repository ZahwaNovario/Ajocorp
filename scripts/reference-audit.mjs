/**
 * Deep reference dissection for Pass #3.
 * For each benchmark site: multi-scroll screenshots + computed style, motion
 * and structure signals. Usage: node scripts/reference-audit.mjs
 */
import fs from 'node:fs';
import path from 'node:path';
import { chromium } from 'playwright-core';

const SITES = [
    ['300feetout', 'https://www.300feetout.com/'],
    ['every', 'https://every.com/'],
    ['heydaysss', 'https://www.heydaysss.com/'],
    ['curious', 'https://curious.co/'],
    ['loudsrl', 'https://loudsrl.com/'],
];

const OUT = path.resolve('storage/app/reference-audit');

function resolveChromiumExecutable() {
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

fs.mkdirSync(OUT, { recursive: true });

const browser = await chromium.launch({
    executablePath: resolveChromiumExecutable(),
    headless: true,
    args: ['--no-sandbox', '--disable-gpu'],
});

const report = {};

for (const [name, url] of SITES) {
    const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await context.newPage();
    try {
        await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 60000 });
        await page.waitForTimeout(5000);

        // Scroll to top, capture hero.
        await page.evaluate(() => window.scrollTo(0, 0));
        await page.waitForTimeout(1200);
        await page.screenshot({ path: path.join(OUT, `${name}-01-hero.png`) });

        const height = await page.evaluate(() => document.documentElement.scrollHeight);
        const viewport = 900;
        const scrollPositions = [0.25, 0.5, 0.75, 1];

        for (let i = 0; i < scrollPositions.length; i++) {
            const p = scrollPositions[i];
            await page.evaluate((y) => window.scrollTo({ top: y, behavior: 'instant' }), Math.floor((height - viewport) * p));
            await page.waitForTimeout(1600);
            await page.screenshot({ path: path.join(OUT, `${name}-0${i + 2}-scroll-${Math.round(p * 100)}.png`) });
        }

        report[name] = await page.evaluate(() => {
            const styles = (el, props) => {
                if (!el) return null;
                const cs = getComputedStyle(el);
                return Object.fromEntries(props.map((p) => [p, cs.getPropertyValue(p)]));
            };

            const h1 = document.querySelector('h1');
            const headings = [...document.querySelectorAll('h1,h2,h3')].slice(0, 14).map((el) => {
                const t = el.textContent.replace(/\s+/g, ' ').trim();
                return { tag: el.tagName, text: t.slice(0, 70), ...styles(el, ['font-family', 'font-size', 'font-weight', 'letter-spacing', 'text-transform']) };
            });

            // Collect keyframe names actually used in computed animations.
            const keyframes = new Set();
            document.querySelectorAll('*').forEach((el) => {
                const cs = getComputedStyle(el);
                const anim = cs.animationName;
                if (anim && anim !== 'none') anim.split(',').map((s) => s.trim()).forEach((k) => keyframes.add(k));
            });

            // Transition grammar sample.
            const transitions = new Set();
            document.querySelectorAll('button, a, section, [class*="card"], [class*="pill"]').forEach((el) => {
                const cs = getComputedStyle(el);
                if (cs.transitionDuration && cs.transitionDuration !== '0s') {
                    transitions.add(`${cs.transitionProperty} | ${cs.transitionDuration} | ${cs.transitionTimingFunction}`);
                }
            });

            const bodyStyle = styles(document.body, ['font-family', 'background-color', 'color', 'font-size']);
            const rootStyle = styles(document.documentElement, ['--font-display', '--font-body', 'font-family']);

            const canvases = [...document.querySelectorAll('canvas')].map((c) => ({ id: c.id, w: c.clientWidth, h: c.clientHeight, cls: c.className }));

            const cursorElements = [...document.querySelectorAll('[class*="cursor"]')].slice(0, 6).map((el) => el.className && String(el.className).slice(0, 90));

            return {
                title: document.title,
                scrollHeight: document.documentElement.scrollHeight,
                bodyStyle,
                rootStyle,
                h1: h1 ? styles(h1, ['font-family', 'font-size', 'font-weight', 'line-height', 'letter-spacing', 'text-transform', 'max-width']) : null,
                headings,
                keyframes: [...keyframes].slice(0, 24),
                transitions: [...transitions].slice(0, 14),
                canvases,
                cursorElements,
                libs: {
                    lenis: !!window.Lenis || document.documentElement.classList.contains('lenis'),
                    gsap: !!window.gsap,
                    scrollTrigger: !!window.ScrollTrigger,
                    three: !!window.THREE,
                    swiper: !!window.Swiper,
                    splide: !!window.Splide,
                },
                sections: [...document.querySelectorAll('main > *, body > div > section, section')].slice(0, 16).map((s) => (s.className || s.tagName).toString().slice(0, 80)),
            };
        });

        console.log(`captured ${name}`);
    } catch (error) {
        report[name] = { error: String(error).slice(0, 300) };
        console.log(`failed ${name}: ${String(error).slice(0, 120)}`);
    } finally {
        await context.close();
    }
}

fs.writeFileSync(path.join(OUT, 'signals.json'), JSON.stringify(report, null, 2));
await browser.close();
console.log('done');
