# Ajocorp Redesign & Architecture Handoff

> **Status**: Pass #5 complete (latest): Template Catalog added with 24 Blade previews migrated from the old Nuxt project, 8 categories, Filament resources/policies, seeders, thumbnails, visual/contrast fixes, and production deployment commands. Code commit `830a8b9` on `origin/main`; docs sync follows. Tests: PHPUnit 115/510, build green, browser audit 24 previews desktop/mobile clean. JS 9/9 and E2E 15/15 are Pass #4.10 baseline and were not rerun after catalog.
>
> **Protocol**: Read `docs/DEVELOPMENT-GUIDE.md` first, then `docs/PROTOCOL.md`, `docs/HANDOFF.md`, and `docs/TRACE-PASS3.md` before editing. Repo is on `origin/main` (`https://github.com/ZahwaNovario/Ajocorp`); worktree clean. `AGENTS.md` is git-ignored locally, so shared rules live in `docs/DEVELOPMENT-GUIDE.md` and `docs/PROTOCOL.md`. `.mimosa/` ignored.

## Pass #5 (2026-12-26) - Template Catalog + 24 migrated previews + docs sync

- **Catalog domain and data**
  - Added `catalog_categories` and `catalog_items` migrations; models `CatalogCategory`, `CatalogItem`; `CatalogStatus` (`draft`, `published`, `coming_soon`); `CatalogVisibilitySpecification`.
  - Added repositories (`CatalogCategoryRepository` cached + observer, `CatalogItemRepository`), queries, handlers (`ListCatalogHandler`, `ShowCatalogHandler`, `ShowCatalogPreviewHandler`), controllers (`CatalogController`, `CatalogPreviewController`), and service provider bindings.
  - Public routes: `GET /catalog`, `GET /catalog/{slug}`, `GET /catalog/{slug}/preview`. Draft returns 404; public statuses are `published` and `coming_soon`.
  - Added Filament resources `CatalogItems` and `CatalogCategories`; policies allow admin/editor manage and admin-only delete.
  - Replaced old sample catalog: `CatalogCategorySeeder` has 8 categories (SaaS, Restaurant, Event, Membership, Portfolio, E-Commerce, Wedding, Architecture) and deletes old sample categories; `CatalogItemSeeder` has 24 items (`saas-1` through `architecture-3`), deletes old `company-profile-starter`/`online-store-starter`, and fills `thumbnail_path`.
- **Template previews migrated from old Nuxt project**
  - Old source: `D:\Project\ajoclub\apps\web` (Nuxt 3/Vue 3 + @nuxt/ui + Three.js/GSAP). Ported to Laravel Blade + CSS + vanilla JS; no Vue/Nuxt runtime added.
  - 24 Blade files `resources/views/catalog/previews/{slug}.blade.php`, 24 CSS files `resources/css/catalog/previews/*.css`, 24 JS files `resources/js/catalog/previews/*.js`.
  - Shared preview runtime: `resources/views/layouts/preview.blade.php`, 12 Blade components under `resources/views/components/catalog/tmpl-*`, shared CSS `resources/css/catalog-preview.css`, shared JS `resources/js/catalog-preview.js` + modules in `resources/js/catalog/` (reveal, navbar, form, cart, lightbox, map, marquee, countdown, audio, FAB, Three.js canvas).
  - `config/catalog.php` registers 24 preview keys with labels and views. Preview views are full-page, have `data-preview-root`, use Back button fixed bottom-left, and do not use iframes. Detail page no longer embeds iframe (`embed` param removed); CSP `frame-src` stays Cloudflare-only.
  - Added self-hosted Bunny fonts for template typography in `vite.config.js`; Vite scans `resources/css/catalog/previews` and `resources/js/catalog/previews` automatically. `CatalogItem::thumbnailUrl()` works with `storage/app/public/catalog/thumbnails/{slug}.jpg`.
- **Thumbnails**
  - 24 JPG screenshots 1440x900 generated from real preview pages (Back hidden) in `storage/app/public/catalog/thumbnails/`.
  - Updated `storage/app/public/.gitignore` to allow only `catalog/thumbnails/*.jpg` so files are tracked in Git; `public/storage` symlink serves them.
- **Visual and contrast audit fixes**
  - Event-1: ticket prices were overflowing 4-column tier cards due `.tpl-h1` size; overridden inside `.devtalk-tier__price` with responsive clamp + nowrap.
  - SaaS-2: dark theme headings were nearly invisible because global `h1-h4 { color: var(--ink) }` overrode inheritance; added `[data-preview-root] :where(h1,h2,h3,h4) { color: inherit; }` in shared preview CSS. Also fixed accent foreground for light accents and mobile feature grid to single column.
  - Adjusted accent foreground contrast for SaaS-2, Event-2, Event-3, Membership-1/2, Portfolio-1; replaced hardcoded white text on accent backgrounds; fixed footer CTA/signoff/meta contrast; darkened Restaurant-2 gold links, Membership-3 butter eyebrow, Portfolio-1 case tag, Event-3 active pills/tabs; fixed E-Commerce-2 placeholder text, Architecture-3/Wedding/Portfolio-2 metadata, form note, disabled buttons.
  - Replaced Architecture-1 hero button color override; fixed Back button overlap by moving layout Back to bottom-left.
  - Regenerated all 24 thumbnails after visual fixes.
- **Verification**
  - `npm run build` green; `php artisan view:cache` green; PHPUnit 115 tests / 510 assertions passed (CatalogTest 12 / 129).
  - Browser audit desktop 1440 and mobile 390 for 24 previews: all 200, `data-preview-root` matches, zero console/page errors, zero page horizontal overflow. Remaining horizontal elements are intentional scroll containers (SaaS-2 dashboard table, Event-2 schedule). Contrast scan remaining flags are intentional decorative/placeholder opacity or disabled states.
- **Docs/protocol sync**
  - Added `docs/DEVELOPMENT-GUIDE.md` (shared tracked onboarding: state, rules, catalog architecture, adding previews, local setup, production deploy commands, key files).
  - Updated `docs/PROTOCOL.md`, `README.md`, `docs/HANDOFF.md`, `docs/TRACE-PASS3.md`, and added catalog sections to `docs/spec/HLD-TDD-Architecture.md` / `docs/spec/PRD-SRS-Ajocorp-Redesign.md`.
  - Code push: `830a8b9 feat: add catalog with migrated template previews` to `origin/main`.

## Pass #4.10 (2026-12-26) - public frontend audit fixes
- Fixed ScrollTrigger dwell pin misalignment on the home page: the pinned process band started ~900px late (stale start after font/layout changes), causing the section to scroll away, leave a large blank dark gap, and snap back. Now refreshes after `document.fonts.ready`, `window.load`, `ajo:intro-done`, and a debounced `ResizeObserver` on `body`; pin starts at the section top and cycles 01 / 02 / 03 correctly.
- Fixed reduced-motion dwell parity: `initDwell()` now runs even when reduced motion is enabled, so all three process panels are active and visible instead of panels 2 and 3 stuck at `data-active="false"`. Added `.ajo-dwell-stack` gap (`clamp(2rem, 4vw, 3.25rem)`, reset to 0 when pinned) so the stacked static layout on mobile and reduced-motion desktop does not look cramped or overlapping.
- Fixed `/projects` heading hierarchy: `section-header` accepts `heading-tag` and the projects page renders its top heading as `h1`; layout now yields per-page `title` sections and projects/inquiries have explicit titles.
- Fixed oversized footer wordmark clipping on the right at narrow desktop widths and mobile: `.ajo-footer-word` now sizes with `clamp(2rem, 11vw, 9.5rem)` so `AJOCLUB` fits the footer container at 320 through 1920px widths.
- Fixed services sub-tabs hover state: hovering an inactive tab turned its text pale while the dark thumb stayed on the selected tab, making the label disappear. The spring thumb now previews the hovered/focused tab (`is-under-thumb` controls text color) and returns to the selected tab on pointer leave / focus out; clicking still commits selection.
- Improved `scripts/visual-audit.mjs`: waits for hero word-rise animation before screenshots and captures `desktop-full.png` under reduced motion so the pinned dwell section does not appear as a blank gap in full-page screenshots.
- Verified: desktop scroll states pin correctly and advance 01 / 02 / 03; reduced motion shows all panels at opacity 1; route titles update; `/projects` has one `h1`; `npm run build` green; JS 9/9; PHPUnit 103 tests / 369 assertions; visual-audit screenshots regenerated.

## Pass #4.9 - rail matches reference screenshot (2026-12-25)
- Reference screenshot recovered from session (114x544): rail 56x477, 44px circles; theme sun (teal active) over moon; divider; grid (active teal circle), envelope, layers (square-3-stack-3d), document, sun-like settings, users; divider; question mark; sign-out; pitch 44px, dividers 26px wide.
- Implemented: Dashboard nav icon OutlinedSquares2x2; Inquiries OutlinedEnvelope; Projects OutlinedSquare3Stack3d; Services OutlinedDocumentText; SiteSettings OutlinedSun (matches reference glyph); Team OutlinedUsers. AjocorpTheme: theme-seg at SIDEBAR_START + new SIDEBAR_FOOTER hook (sidebar-foot.blade.php: help mailto, sign-out POST). CSS in ajocorp-fixes.css: 44px circular buttons (active teal gradient circle), transparent top toggle, ::after divider, footer divider+buttons, hover expand rows with labels; mobile drawer with top toggle row and footer row.
- Verified: rail crop storage/app/refrail/rail.png (44px circles, 44 pitch, dividers), hover2.png, mobile-drawer.png; all 6 nav clicks route; build/JS 9/PHPUnit 103-369/E2E 15; audit consoleErrors []; DB 16/16.

## Pass #4.8 - rail theme toggle fits 56px (2026-12-25)
- User screenshot: kit's bottom theme toggle clipped inside the collapsed 56px rail (active sun white oval + moon in a sliced pill).
- Fix (ajocorp-fixes.css, desktop collapsed only): `.ajo-tseg` transparent, column, gap 6; buttons 40x40 circle; active (`.on`) teal gradient circle with onacc icon; hover keeps kit's original horizontal soft-pill toggle.
- Verified crop: storage/app/kitrail/kit-rail2.png (seg 40x86, buttons 40x40, no clip), hover: kit-hover2.png; build/JS 9/PHPUnit 103-369/E2E 15; audit consoleErrors []; DB 16/16.

## Pass #4.7 - kit files verbatim; custom rail reverted (2026-12-25)
- User: "tinggal pakai dari ini loh C:\Users\warma\Downloads\ajocorp-admin". Reverted commit 30311c6 custom rail (AjocorpTheme hooks, theme-seg wrapper, circular/rail CSS, Dashboard icon override, resource icon swaps, sidebar-foot hook removed).
- Copied from kit verbatim: app/Support/AjocorpTheme.php, resources/views/filament/hooks/theme-seg.blade.php, app/Observers/InquiryObserver.php. Verified hash parity: 11/15 kit files SAME (Login.php, AvatarColumn, routes/ajocorp.php, hooks tabs/theme-seg/scene?, dashboard pages?, etc. — see list); 5 diffs remain for runtime only: Dashboard.php (DashboardData Rp math), dashboard.blade.php (Rp prefix + status labels), AuthFlowController.php (QR approve array-union bug), scene.blade.php (Vite port for strict CSP), login.blade.php (data-ajo-dive instead of inline onclick for CSP). Kit ajocorp.css untouched.
- kit verbatim files also still byte-identical: tabs, theme-seg, AvatarColumn, routes, login.php class, qr-approve, Manage*.php modal pages.
- Verification: build ok, JS 9/9, PHPUnit 103/369, E2E 15/15, admin-audit consoleErrors[], DB 16/16.

## Pass #4.6 - rail copied from user reference (2026-12-25)
- User compared my rail against their reference: target = vertical capsule with sun (active, filled teal circle) / moon at top, divider, circular icon buttons (active = filled teal circle), divider, help (?) + sign-out icons at the bottom. Icons in order: grid, envelope, layers, document, cog, users.
- Implemented: Dashboard nav icon -> Heroicon::OutlinedSquares2x2; Inquiries -> OutlinedEnvelope; Projects -> OutlinedRectangleStack; Services -> OutlinedDocumentText; Site Settings -> OutlinedCog6Tooth; Team Members -> OutlinedUsers. Theme toggle moved from SIDEBAR_NAV_END to SIDEBAR_START (top) with divider (`resources/views/filament/hooks/theme-seg.blade.php`); new `sidebar-foot.blade.php` on SIDEBAR_FOOTER with help mailto + sign-out POST form (route filament.admin.auth.logout, CSRF). `AjocorpTheme` registers the new hooks. CSS in ajocorp-fixes.css: 40px circular theme toggle (active gradient teal circle), 44px circular nav buttons with active gradient, section dividers, footer buttons; hover/focus expands to rows with labels (44 -> auto width, pill radius 22); mobile drawer keeps rows with top theme row and footer row.
- Verified: desktop rail crop matches reference (storage/app/rail/rail-crop.png), hover expands with labels, mobile drawer 320px y=64 with all 6 items + footer, build ok, JS 9/9, PHPUnit 103/369, E2E 15/15, admin-audit consoleErrors[], DB 16/16.

## Pass #4.5 - raw kit comparison + topbar/rail final (2026-12-24)
- User sent a dark-mode screenshot showing the full-width pill behind the rail, rail icons only, clipped theme toggle; asked to actually run the kit file and compare.
- Experiment: temporarily replaced `resources/css/filament/admin/theme.css` with only the kit import (no `ajocorp-fixes.css`), rebuilt, captured login/dashboard/projects/mobile to `storage/app/rawkit/raw-*.png`, then restored theme.css and rebuilt. Findings: raw kit never ran on Filament 5 (per INSTALL.md) and in the live app it shows: "Ajocorp" text stranded on top of the rail, no topbar surface (kit's `.fi-topbar nav` selector doesn't match because `.fi-topbar` IS the nav), `.card/.tile` glass surfaces undeclared (dashboard tiles render as bare text), kit grid areas collide. Fixed build captures: `storage/app/rawkit/fix2-*.png`.
- Changes: topbar pill `margin: 12px 16px 0 var(--ajo-rail)` (starts after rail, no overlap; earlier full-width pill behind rail looked like a broken empty bar), kept `.fi-layout{z-index:auto}` desktop so hover-expanded rail paints above the pill and stays clickable; collapsed rail theme toggle stacks vertically (34x30 each) so the kit's 76px seg no longer clips in the 56px rail; collapsed rail button padding 12px.
- Verified live: pill x=88 y=12 w=1512 h=52 at 1616x765; rail 56px collapsed, 230px on hover; nav clicks all 6 items route correctly (Overview/Inquiries/Projects/Services/Site Settings/Team Members); mobile drawer y=64 w=320 h=748, bottom tabs hidden while drawer open; admin-audit consoleErrors[]; DB cleaned back to 16 inquiries / 16 notifications after E2E.
- Note: kit views/classes kept; remaining diffs vs Downloads copy are runtime adaptations (DashboardData Rp math, status labels, Vite scene port, QR JSON union fix, budget label observer, login poll 5s/data-ajo-dive) — all required for Filament 5.12/CSP/PHP 8.4.

## Pass #4.4 - admin topbar/rail + greeting polish (2026-12-23)
- User screenshot: topbar pill overlapped the rail's top items and the rail expanded UNDER the pill (labels clipped). Root causes: (1) our new desktop pill rule used `margin: 12px 16px 0` full width, crossing the 88px rail; (2) the kit's `.fi-layout{z-index:1}` creates a stacking context that traps the fixed sidebar (z-35) inside it while the sticky topbar (z-30) is an earlier sibling -> topbar always painted above the expanded rail (also blocked clicks on the upper rail items).
- Fix (`ajocorp-fixes.css`): pill `margin-left: var(--ajo-rail)`; `@media(min-width:1024px){.fi-layout{z-index:auto !important}}` so the sidebar participates in the root stacking order. Verified: elementFromPoint(40,30) -> A.fi-sidebar-item-btn, click 40,100 -> /admin/inquiries, pill x=88 vs sidebar right=72 (no overlap).
- Greeting: `DashboardData` back to full admin name ("Ajocorp Admin") instead of first word ("Ajocorp" looked like a brand greeting).
- Verification: build ok, JS 9/9, PHPUnit 103/369, E2E 15/15, admin-audit consoleErrors[], DB re-cleaned to 16 inquiries / 16 notifications after E2E run.

## Pass #4.3 - admin repair pass (2026-12-23)
- User report: admin "kacau parah" - navigation broken, content wrong. Audit via Playwright probes: (1) topbar nav is the <nav> in Filament v5, so kit rule `.fi-topbar nav{}` never matched -> topbar had no surface and covered the rail; (2) rail was under the only 64px-high bar but the topbar HTML element intercepted pointer events when the sidebar was a 56px rail; (3) mobile drawer had no header, sidebar top at 0 under the topbar, active label text white on white, tabs drawn over it; (4) dropdown panels translucent (card alpha .72) -> form text bled through options; (5) login `.fi-simple-main` inherited 64px vertical margins -> 1028px scroll on 900px viewport; (6) mobile resource tables scrolled horizontally 375-1440 (not stacked); (7) all five resource icons identical RectangleStack; (8) empty breadcrumb pill visible; (9) global search hidden (no recordTitleAttribute); (10) theme seg stored 'theme' key while Filament reads 'filament:theme:mode' -> choice lost on reload and duplicated switcher in user menu; (11) Dashboard greeting took first word of admin name ("Ajocorp" instead of "Admin"), avatar initials showed record type letter (I/S/P) instead of name initial; (12) live DB had 18 Nadia Kusuma inquiries injected by the E2E inquiry test + duplicate seeded rows 48/49 + 48 notifications (16 became 16 after dedupe).
- Fixes (kit ajocorp.css untouched): `resources/css/filament/admin/ajocorp-fixes.css` (topbar pill opaque, topbar covers full rail width, mobile drawer geometry below lg, active item contrast, hide tabs while drawer open, opaque dropdown panels, simple-main margin 0, stacked-on-mobile tables, breadcrumb hide :not(:has(a)), theme switcher hidden from user menu); 5 resources: distinct Heroicons (Inbox/Briefcase/Squares2x2/Cog6Tooth/Users) + `$recordTitleAttribute`; all 5 tables `->stackedOnMobile()`; Inquiries table shows Brief + Budget range by default; demo seeders keyed by email and `saveQuietly` (idempotent, no notification spam); DashboardData name + dashboard avatar initial from title; live DB cleaned (16 inquiries, 16 notifications).
- Verification: build ok, JS 9/9, PHPUnit 103/369, E2E 15/15, admin-audit consoleErrors[], probes: hover-rail click -> /admin/services, mobile drawer x=0 y=64 w=320 tabsDisplay none, select panel bg rgb(252,251,248), login scrollH == innerH 900, breadcrumb display none, icons 6 distinct SVGs, Ctrl+K -> "Karya Operations Portal", theme persists dark after reload, user menu only Sign out.
- Gotcha for next pass: E2E inquiry test still posts a real row to the live DB on every run (`nadia@example.com`); clean it after e2e or point E2E at a throwaway DB.

## Pass #4.2 - session close: protocol sync (2026-12-23)
- No code changes this session. Re-ran full verification: build ok, JS 9/9, PHPUnit 103 tests / 369 assertions, E2E 15/15, visual + admin audit zero console errors.
- Gotcha recorded: running PHPUnit/E2E in parallel with build/test-js caused transient failures (PHPUnit 1 failure, E2E 2 failures); sequential rerun is green. Run tests one after another.
- Docs synced: AGENTS.md + PROTOCOL.md no longer say "working tree belum di-commit"; recorded git state (origin/main 07fef08, detached HEAD push via HEAD:main), motion system files, and parallel-test gotcha.
- Commit + push this docs sync to origin/main.

## Pass #4.1 - motion system (2026-12-23)
- **Tokens** (`resources/css/tokens.css`): `--ease-arrive: cubic-bezier(0.3, 0, 0.12, 1)` (slow take-off, long soft landing), `--ease-exit: cubic-bezier(0.45, 0, 0.85, 0.4)` (slow start, accelerates away, exit ~75% of enter), `--ease-spring: cubic-bezier(0.34, 1.35, 0.64, 1)`.
- **`resources/css/motion.css`** (imported first in `app.css`): reading progress bar (`.ajo-scroll-progress` in `layouts/app.blade.php`), `[data-reveal]` 26px rise + landing, `[data-stagger] > *` 90ms apart (cap 800ms), `is-out` exit through top, spotlight surface, `.ajo-sheen` hairline, `.ajo-plate-light` light sweep on hover, press states, accordion `.ajo-cap-panel-grid` `grid-template-rows` open 560ms / close 240ms gated by `.ajo-cap-live` (no-JS keeps panels readable), `.ajo-tilt` (max 2.2deg), footer wordmark rise, broad `prefers-reduced-motion` block.
- **`resources/js/motion/scroll-motion.js`**: IntersectionObserver for reveal/stagger entry, exit through top and re-entry; reading progress; fold elements reveal on `ajo:intro-done` (or next frame without preloader); reduced motion adds `ajo-motion-static` and reveals all.
- **Physics** (`physics.js` + `tests/js/motion-physics.test.mjs`, now 9 tests): added `computeScrollProgress` and `computeTilt`; `stepSpring` drives nav pill (paired x + width springs, `{ stiffness: 320, damping: 30, mass: 1 }`) and sub-tab thumb (`sub-tabs.js` rewritten as spring oscillator, `initSubTabs(reducedMotion)`).
- **Interactions**: `micro-interactions.js` adds pointer tilt (`data-tilt` on project cards + `/services` cards) and `aria-hidden`/`inert` on closed accordion panels; `navigation.js` pill now uses `stepSpring` on x + width, sheet close adds `.ajo-nav-sheet-leave` stagger; `preloader.js` tiles drop under gravity (`yPercent -38`, squash) and dispatches `ajo:intro-done`.
- **Dead code removed**: `scroll-choreography.js` dropped `initWordCycler` (markup gone since Pass #3) and the never-firing `ScrollTrigger.batch` reveal (reveals were stuck at `translateY(28)` — observed via Playwright probe); `app.js` calls `initHeroTitle`, `initScrollMotion`, `initSubTabs(reducedMotion)`.
- **Tests added**: `tests/e2e/ajocorp-motion.spec.mjs` (3): reveal/stagger/exit/progress, accordion mid-transition height + collapse, reduced-motion parity. `tests/js` 7 -> 9; E2E 12 -> 15.
- **Known**: no-JS page shows reveal elements offset 26px (opacity 1); CSS motion is not class-gated (only reduced motion is skipped via JS). Not a blocker.

## Pass #4 - plain-language copy + visual flow plates (2026-12-23)
- **Copy direction** (after user review: too many buzzwords, text-heavy, internal stack jargon): public copy now talks about the client's work ("internal tools, company sites, member platforms", "spreadsheets", "approvals", "handover"), not our stack. No Laravel/Filament/schema/CSP/DDD/PHPUnit/PostgreSQL/N+1 words in public views or seeders.
- **Hero** (`pages/home.blade.php`): eyebrow `Web studio · Surabaya`; H1 `Your workflow, built into a system you own.` (word-by-word rise via `initHeroTitle` + `.ajo-hero-words`/`.ajo-word-rise`, driven by `ajo-intro-ready` on `<html>`); sub `We design and build internal tools, company sites, and member platforms. You work with the people building it.`; CTAs `Start a project` / `See our work`; stat strip removed; services index bar added under the hero.
- **System map** (`components/ajocorp/system-map.blade.php`): layers renamed `Records / Rules / Screens` with business rows (Orders, Stock, Invoices / Who sees what, Approval limits, Deadlines / Admin dashboard, Reports, Client portal), staggered row-in animation, note, loop runner, and a `.ajo-map-belt` drifting label strip at the panel foot.
- **Flow plate** (`components/ajocorp/flow-plate.blade.php` + `.ajo-flow*` CSS): 4-node working-system diagram with a travelling pulse; used on `/services` cards (`compact`) and in the home capability accordion, per service slot map (`custom-web-applications` Request→Approval→Ledger→Reports, `company-community-platforms` Pages→Directory→Search→Inquiry, `refactoring-security-hardening` Audit→Rebuild→Migrate→Handover).
- **Pages**: `/process` phases `Scope & plan / Build & review / Test & handover`; handover tiles plain (`Code and data`, `Team walkthrough`, `Written runbook`, `Handover checklist`); `/studio` team bios plain, H1 `The people you talk to.`; project detail (`pages/projects/show.blade.php`) redesigned: plain labels `The problem` / `What we built` / `Stack` / `People on this project`, `Visit live site`, next-page strip; project card plate labels `Intake / Process / Report`; footer H2 `Tell us what you need built.`, pages list, no stack line; inquiry page copy `Start a project`, `Send project brief`, `Reply within 1 business day`.
- **Seeders**: `ServiceSeeder` (plain service names/summaries/deliverables), `SiteSettingSeeder` (brand_name `AjoClub`, plain hero/workflow copy), `PortfolioDemoSeeder` + `DemoContentSeeder` (project summaries/challenges/solutions and team bios plain; `tech_stack` tags are capability nouns; `DemoContentSeeder` now `updateOrCreate`s extra projects so re-runs refresh copy). Live DB re-seeded for services, site settings, portfolio, demo.
- **Pages word count**: home ~866 words (was ~708 in visible text + 5 heavy meta blocks; sections now ask one question each).
- **Tests updated**: `SecondaryPagesTest` (new headings), `tests/e2e/ajocorp-nav.spec.mjs` (new h1 regexes), `tests/e2e/ajocorp-pass3.spec.mjs` (system map keys `records/rules/screens`). No test deleted; count unchanged.

## Pass #3.2 - navigation redesign, sub pages, admin fidelity
- **Nav**: `resources/views/layouts/partials/nav.blade.php` + `resources/js/motion/navigation.js` + CSS in `app.css`. Logo `public/brand/ajoclub-logo.png` (cropped from `Downloads/logo-ajoclub-transparent.png`, 1000x204). Desktop floating glass shell with sliding spring thumb; tablet side sheet (max 440px); phone full-viewport sheet (staggered links, focus trap, Esc/scrim); route curtain on internal links (real navigation; same-path/hash/modifier/reduced-motion stay native).
- **Sub pages**: `/services`, `/process`, `/studio` - `StudioController`, `GetStudioPagesHandler`, components `page-band`, `sub-tabs`, `next-page`; nav + footer index point to them.
- **Admin fidelity**: `app/Filament/Pages/Dashboard.php` + `resources/views/filament/pages/dashboard.blade.php` = kit files again (diff: `Rp` compact counter, `status_label`, status slug; `App\Support\DashboardData`/`BudgetParser` feed the kit view). Resource icons reverted to `OutlinedRectangleStack`. Kit `ajocorp.css` untouched. Remaining kit-file diffs are deliberate runtime/CSP fixes: login `wire:poll.5s` + `data-ajo-dive` (no inline onclick), `scene.blade.php` -> Vite bundle (`resources/js/admin.js`), `AuthFlowController::qrApprove` array-union bug, `InquiryObserver` uses `BudgetParser::label`.
- **Tests added**: `tests/e2e/ajocorp-nav.spec.mjs` (3), `tests/Feature/SecondaryPagesTest.php`, `tests/Architecture/BrandWordmarkTest.php`; older E2E updated for sheet semantics + curtain timing.
- **Docs**: `AGENTS.md` (protocol quick ref), `docs/PROTOCOL.md` (full), this file, `docs/TRACE-PASS3.md`.

## Pass #3.1 - admin dashboard repair + accent alignment
- Public accent changed to admin teal/gold: `--accent oklch(0.552 0.089 215.4)` (#1f7f93), `--accent-deep` #0e5565, `--accent-on-dark` #7cc3d0, `--gold` #9a7a40, `--gold-soft` #d8c394; plate hue 190-230.
- `App\Support\BudgetParser` (parses `IDR 25M - 40M`, `20-35 million IDR`, `juta`, `billion`, `k`) + `App\Support\DashboardData`; pipeline now `Rp ...M` not `$25+40`.
- `resources/css/filament/admin/ajocorp-fixes.css` carries all integration fixes (grid areas `a b c / d f c / e e e`, table rhythm + sticky header + scroll cap, mobile list, topbar surface on mobile only, rail z-index, empty breadcrumb hidden, chart flex).
- `database/seeders/DemoContentSeeder.php` (4 projects + 14 inquiries over 8 months; guarded) + `DatabaseSeeder`; duplicate `nadia@example.com` rows removed.
- Tests: `tests/Unit/BudgetParserTest.php`, `tests/Unit/BudgetParserSeriesTest.php`, dashboard assertions in `AdminPanelIntegrationTest.php`.

## Pass #3 summary

### Public site — "Engineering Paper"
- Tokens: `resources/css/tokens.css` (paper/ink/accent/obsidian, 4pt spacing, varied radii, easings). Old variable names remain as aliases so untouched views still compile.
- Layout: light sticky masthead, tile-grid preloader (`preloader.js`), marquee ticker strip, dark process band with pinned dwell (`scroll-choreography.js` + GSAP matchMedia), asymmetric work grid, studio ledger, dark curtain footer.
- Hero: editorial split with `x-ajocorp.system-map` (schema / service / interface layers, keyboard + click switching) and runtime meta grid.
- Capabilities: numbered accordion rows (`[data-cap-deck]`, `data-pillar-tab`, `data-pillar-panel`, `data-pillar-counter`, prev/next).
- Motion: Lenis inertia, `expo/power3` landing eases, transform-only reveals (no opacity-0 voids), spring magnetic pills, spotlight surfaces, dual-arrow hovers, reduced-motion parity.
- Copy: rewritten to concrete studio language (see `SiteSettingSeeder`); no em dashes in pages/components/seeders.

### Filament admin — studio kit integration
- Files copied from the kit: `AjocorpTheme`, `Pages\Dashboard`, `Pages\Auth\Login`, `AuthFlowController`, `InquiryObserver`, `AvatarColumn`, `qr-approve`, `filament/hooks/*`, `filament/pages/*`, `filament/columns/avatar`, `ajocorp.css`, `routes/ajocorp.php`, username migration.
- `AdminPanelProvider` wraps the panel with `AjocorpTheme::apply()`, keeps `strictAuthorization`, self-hosted fonts (`LocalFontProvider` + `Vite::fonts()`), CSP `Vite::cspNonce`.
- New deps: `bacon/bacon-qr-code` (composer), `three` (npm). Notifications table + `username` column added.
- Kit fixes layered in `resources/css/filament/admin/ajocorp-fixes.css` (glass card/tile surfaces, activity table cell rhythm, topbar logo hidden beside the rail). Kit file left untouched.
- Kit JS: inline `<script>` + cdnjs Three.js moved to `resources/js/admin.js` (bundled via Vite, injected from `filament/hooks/scene.blade.php`); inline `onclick` replaced by `[data-ajo-dive]` listener; QR polling reduced from 2s to 5s.
- Bug fixed in kit `AuthFlowController::qrApprove`: `$d + [...]` union kept `status=pending`; now sets `status` and `user` explicitly.
- Resources converted to modal `Manage*` pages (old List/Create/Edit pages removed), DeleteAction added, `AvatarColumn` used in Inquiries and Team Members.
- `AdminUserSeeder` reads optional `ADMIN_USERNAME` (`config/admin.php` + `.env.example`).

### Tests added
- `tests/Feature/AdminPanelIntegrationTest.php` — guest redirect, dashboard operational counts, resource pages render, modal create, inquiry notification.
- `tests/Feature/Security/AuthenticationSecurityTest.php` — email/username login, wrong password, magic-link signature + single use, QR approval by authenticated operator.
- `tests/Architecture/AntiSlopCopyTest.php` — added no-third-party-CDN scan for views + js.
- `tests/js/motion-physics.test.mjs` — added `computeWordOffsetEm` invariant (7 JS tests).
- `tests/e2e/ajocorp-pass3.spec.mjs` — system map tabs, capability accordion, pinned dwell readout, admin login + dashboard.

Verification: PHPUnit 96 passed / 314 assertions; JS 7 passed; E2E 9 passed; build green.

### Files added or replaced in Pass #3 (map for the next session)
- Frontend: `resources/css/tokens.css`, `resources/css/app.css`, `resources/js/motion/{preloader,scroll-choreography,micro-interactions,physics}.js`, `resources/views/layouts/app.blade.php`, `resources/views/pages/home.blade.php`, `resources/views/pages/projects/{index,show}.blade.php`, `resources/views/pages/inquiries/create.blade.php`, `resources/views/components/ajocorp/{system-map,project-card,curtain-footer,section-header,status-badge}.blade.php`.
- Admin: `app/Support/AjocorpTheme.php`, `app/Filament/Pages/Dashboard.php`, `app/Filament/Pages/Auth/Login.php`, `app/Filament/Columns/AvatarColumn.php`, `app/Http/Controllers/AuthFlowController.php`, `app/Observers/InquiryObserver.php`, `app/Filament/Resources/*/Pages/Manage*.php`, `resources/css/filament/admin/{theme.css,ajocorp.css,ajocorp-fixes.css}`, `resources/js/admin.js`, `resources/views/filament/**`, `resources/views/qr-approve.blade.php`, `routes/ajocorp.php`, migrations `2026_12_21_113440_create_notifications_table.php` and `2026_12_22_000000_add_username_to_users_table.php`.
- Tests: `tests/Feature/AdminPanelIntegrationTest.php`, `tests/Feature/Security/AuthenticationSecurityTest.php`, `tests/Architecture/AntiSlopCopyTest.php` (CDN scan), `tests/e2e/ajocorp-pass3.spec.mjs`, `tests/js/motion-physics.test.mjs`.
- Scripts: `scripts/{visual-audit,mobile-sections,admin-audit,reference-audit}.mjs`, `scripts/sync-vendor.sh`.

### Existing environment notes (from Pass #2, still true)
- `compose.yaml`: `ajocorp_vendor`, `ajocorp_db`, `ajocorp_storage` volumes; config intentionally not cached in dev; `sh scripts/sync-vendor.sh` after composer updates.
- PHPUnit must run from a throwaway container (or with config cleared) so it uses `:memory:`; `phpunit.xml` now forces `APP_ENV`/`DB_*` on both `<env>` and `<server>`.

### Pass #3.1 — admin dashboard repair + public accent alignment (after user review)

The user rejected the first Pass #3 dashboard as "isinya ngawur atau rusak rwd" and asked the public orange accent to follow the admin accent instead (paper/ink tone unchanged).

**Public site**
- Tokens: `--accent` now admin teal `oklch(0.552 0.089 215.4)` (= `#1f7f93`), `--accent-deep` `#0e5565`, `--accent-on-dark` `#7cc3d0` for text/icons on obsidian + footer, `--gold` `#9a7a40`, `--gold-soft` `#d8c394`. Paper/ink/obsidian untouched.
- Gold (brass) is the second accent from the dashboard: ticker diamonds, system-map active row, plate first-band emphasis; on-dark strings use `--accent-on-dark` (contrast).
- Project plate hue range moved from vermilion 15-65 to teal 190-230 (`project-card`, `projects/show`).

**Admin dashboard (why it was broken)**
- `BudgetParser` sums free text: old code stripped letters, so `IDR 25M - 40M` counted as 25+40 and the pipeline showed `$20,340`; label had no currency/unit. Now parses `M`/`million`/`juta`/`billion`/`k`, sums midpoints, renders `Rp 590M`; activity rows show `IDR 20M - 35M`.
- `DashboardData` moved out of the page class (single data path, real empty states); `InquiryStatus`/`ProjectStatus` labels used instead of raw `in_progress`; rows with no value show `-`.
- `DemoContentSeeder` (DB was only 3 projects + 2 inquiries from `PortfolioDemoSeeder`; 7 duplicates from E2E runs were removed): adds 4 projects (completed/in_progress/coming_soon/draft + 1 featured) and 14 inquiries spread over 8 months with 5 statuses. Guarded per-section and per-slug/email so re-seeding does not overwrite edits. Wired into `DatabaseSeeder`.
- Layout: kit grid areas put the 3rd card (chart) across two rows beside the table (517px tall) and the table had zero cell padding. `ajocorp-fixes.css` now: 3-col areas `a b c / d f c / e e e`, chart stretches its column, table cells `12px 14px`, sticky header, table scrolls inside a 392px cap, single-line titles, mobile list (`<=900px`) stacking fixed (grid column was 423px inside a 307px card), status dot colors for every enum label, sticky topbar gets a paper surface on mobile (cards were visible through the icons) while desktop topbar stays transparent, rail `z-index: 35` so the topbar strip no longer blocks the Home button, empty breadcrumb pill hidden.
- Resource pages: Projects `services.title` limited to 1 badge + "Show 1 more", Services `deliverables` limited to 2, Projects thumbnail column hidden by default. No horizontal overflow at 1440 or 375 (table scrolls inside its own container). Nav icons were briefly changed to Inbox/Briefcase/Squares2x2/Cog6Tooth/Users but reverted in 3.2 back to `OutlinedRectangleStack` (kit ships no CRUD resources; keep app icons as shipped).
- `window.ajoCount` supports `data-compact` rupiah counters.

**Tests added**: `tests/Unit/BudgetParserTest.php`, `tests/Unit/BudgetParserSeriesTest.php`, dashboard pipeline assertion + empty-state test in `AdminPanelIntegrationTest`.
**Verification**: PHPUnit 100 tests / 340 assertions; JS 7; E2E 9; build green; screenshots re-inspected (dashboard, full, mobile, inquiries, projects, login, public hero/footer/mobile).

---

# (Pass #1/#2 history retained below)

> **Status**: Pass #2 complete. Backend architecture (DDD + Clean Architecture), relational SQL, security hardening, seeders, Docker localhost, and the test suites are intact and green. The public visual layer and the Filament panel were rebuilt on top of them.

---

## 1. What Pass #2 changed

### Frontend (`/`, `/projects`, `/projects/{slug}`, `/inquiries`)

1. **Hero rebuilt as an editorial split with a live artifact.** The 5-6 line headline slab and the small floating spec card are gone. The left column carries the headline, the word cycler, the CTAs and a metadata strip that anchors the column base. The right column is a `x-ajocorp.system-stage` component: three stacked, collapsible layers (relational schema → application service → interface) with real table, route and layout content. Selecting a layer lifts it; the active layer is the only expanded one, so the stage stays one coherent height.
2. **No more below-the-fold voids.** `[data-reveal]` no longer starts at `opacity: 0`; it starts visible and only slides 26px into place. The 240vh pinned `#process` runway (the main source of the giant black gap) was replaced by a sticky delivery blueprint beside a phase list. The process panels dim to 0.62 instead of 0.36 and stay fully visible under `prefers-reduced-motion`.
3. **Cards carry artifacts.** Project cards render a generated `ajo-plate`: a per-project hue (crc32 of the slug) over a hairline grid, with Data / Service / Interface bands and a hover scan line, plus the status badge top-right. Project detail gets a 21:9 plate with the same bands plus a shipped-tech ledger. Team cards use an `ajo-monogram` plate (grid + spectral corner glow) instead of a flat initial box, and the grid is 3-up so a 3-member team never leaves a hole.
4. **Capabilities has weight.** The pillar tabs show service names (numbers only below `sm`), and the sticky left column gained an "Every engagement includes" baseline list.
5. **Preloader is a real two-stage curtain.** Lockup + counter, then three obsidian panels lift in sequence (90ms stagger). Failsafe at 2400ms; skipped on repeat visits and reduced motion.
6. **Lighting and micro-interactions.** Ambient canvas intensity raised, a `ajo-grain` overlay dithers away the diagonal banding the previous gradients produced, and the island nav gained a scrim so page text no longer bleeds through the gutter around the pill.
7. **Word cycler bug fixed.** It translated by `-index * 100%` of the whole track, so the second word scrolled entirely out of view; it now offsets by one item height (1.22em).

### Filament `/admin`

- Custom theme (`resources/css/filament/admin/theme.css`, registered via `->viteTheme()`), dark by default, same obsidian canvas and spectral accents as the site, Syne headings, styled sidebar/topbar/login.
- `AccountWidget` and `FilamentInfoWidget` removed. `app/Filament/Widgets/InquiryPipeline.php` shows six operational stats (new, in review, contacted, active projects, services, team) and `RecentInquiries.php` shows a Recent Inquiries table with a **Mark reviewed** quick action routed through the domain `TransitionInquiryStatusHandler`, plus an Open action.
- `->font('Instrument Sans')` + a `PanelsRenderHook::HEAD_END` hook writes `Vite::fonts()` so the panel uses the same self-hosted typefaces.

### Local environment (why requests were 6-16s)

Measured problems and fixes, all in `compose.yaml`:

| Problem | Effect | Fix |
|---|---|---|
| `vendor/` on the Windows bind mount (17,858 files) | 4-11s per request; admin login timed out | `ajocorp_vendor` volume, populated by `scripts/sync-vendor.sh` |
| SQLite file on the bind mount + `SESSION_DRIVER=database` | every request wrote a session through 9p | `ajocorp_db` volume + `DB_DATABASE=/var/lib/ajocorp/database.sqlite` |
| `storage/framework` on the bind mount | slow view/session/cache writes | `ajocorp_storage` volume |
| No opcache in the image | full recompile per request | `php84-opcache` baked into `ajocorp-php84-test:local` |

Result: `/` 6s → ~0.5s, `/admin/login` 16s → ~0.3s.

---

## 2. A real test-isolation bug that was fixed

`phpunit.xml` set `APP_ENV=testing` and `DB_DATABASE=:memory:` via `<env>`, but PHPUnit writes `$_ENV`/`putenv` while **Laravel resolves `env()` through `$_SERVER` first**. Inside the container the application therefore booted as `local`:

- `runningUnitTests()` was false, so CSRF was enforced and every POST test got 419 (8 failures).
- `RefreshDatabase` ran against the **real** SQLite file and wiped the local dev data.

Fix: `phpunit.xml` now sets every critical key in both `<env>` and `<server>` with `force="true"`. Verified: suite green, and `projects` count is unchanged before/after a full run.

Do not remove those `<server>` lines.

---

## 3. Guardrails still in force

1. **SSRF**: every server-side outbound URL goes through `SafeUrl` (http/https only; rejects localhost, loopback, private, link-local, CGNAT, metadata, obfuscated IPv4/IPv6).
2. **SQL binding**: no raw concatenation; the architecture test scans for `DB::raw`/`whereRaw`/`orWhereRaw`/`selectRaw`/`havingRaw` with interpolated input.
3. **Credentials**: admin identity and local demo login come from `.env` only (`config/admin.php`, `AdminUserSeeder`). No usable literal in source, docs, or tests.
4. **Strict CSP**: `Vite::cspNonce()`, `Vite::fonts()`, zero inline handlers, zero unguarded `innerHTML`.
5. **Query budget / no N+1**: unchanged; cached repositories still back the home and projects pages. Single-flight inquiry submit untouched.
6. **Clean Architecture**: `app/Domain` remains pure PHP; controllers still call no `::query()`.

---

## 4. Verification (current baselines)

```sh
# Local server (Docker PHP 8.4, port 8000)
sh scripts/sync-vendor.sh          # once, after a fresh clone or composer update
docker compose up -d               # config is intentionally not cached in dev

# Frontend
npm run build                      # green
npm run test:js                    # 6 passed
npm run test:e2e                   # 5 passed (E2E_BASE_URL=http://127.0.0.1:8000)

# PHP (run from a throwaway container so PHPUnit never inherits compose vars)
docker run --rm -v "$(pwd):/app" -v ajocorp_vendor:/app/vendor -w /app \
  ajocorp-php84-test:local ./vendor/bin/phpunit          # 88 passed (270 assertions)
```

If a run ever reports `Database file at path [/var/lib/ajocorp/database.sqlite] does not exist`, a cached config is being used: run `docker exec ajocorp-local php artisan config:clear` first.

Visual verification is scripted, not eyeballed from memory:

```sh
node scripts/visual-audit.mjs http://localhost:8000   # hero + every section + mobile + subpages
node scripts/admin-audit.mjs  http://localhost:8000   # login + dashboard + resources
node scripts/reference-audit.mjs                      # benchmark-site signal extraction
```

Shots land in `storage/app/visual-audit/`.

---

## 5. Known risks / next steps

- `SESSION_DRIVER=database` in the local `.env` differs from `.env.example` (`file`). Keep it that way locally: file sessions race across `PHP_CLI_SERVER_WORKERS`.
- Cache invalidation for services/team/settings depends on the model observers. If the database is emptied outside the app (as happened during a test run), the cached active-service list can stay empty until `php artisan cache:clear`.
- The project plate fallback is generated, not photographic. If real thumbnails are uploaded, the `thumbnailUrl()` branch wins automatically and the plate disappears for that project.
- `storage/app/visual-audit/` and `storage/app/reference-audit/` are scratch output; they are not part of the app.

## Pass #3.2 - nav design, sub pages, brand (after user review #2)
- Public nav rewritten: floating glass nav shell, desktop centre pill with spring sliding thumb, Kreativy-style obsidian menu sheet (side panel tablet, full drawer phone, staggered links, focus trap), Apex-style two-panel route curtain on internal links (real navigation, reduced-motion native).
- Brand: `public/brand/ajoclub-logo.png` (cropped from `Downloads/logo-ajoclub-transparent.png`); nav + preloader use the image; footer wordmark and copy say AjoClub; `Ajocorp` site setting treated as alias in views.
- New pages: `/services`, `/process`, `/studio` (StudioController, GetStudioPagesHandler, components page-band/sub-tabs/next-page); nav and footer index point to them.
- Admin fidelity: reverted Dashboard class/view to the kit files (4-line diff: Rp formatting, status label, status slug, feature status_label) and resource icons back to RectangleStack; kit `ajocorp.css` untouched; `ajocorp-fixes.css` keeps only integration fixes.
- Tests: `ajocorp-nav.spec.mjs`, `SecondaryPagesTest`, `BrandWordmarkTest`; E2E 12, PHPUnit 103/369, JS 7.
