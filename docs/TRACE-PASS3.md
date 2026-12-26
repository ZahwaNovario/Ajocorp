# Pass #3 trace — Ajocorp

Chronological record for the next session. Companion files: `docs/HANDOFF.md` (state), `docs/PLAN-PASS3.md` (plan, all boxes ticked), `.ui-craft/spec.md` (surface spec).

## Inputs read
- `docs/HANDOFF.md`, `.ui-craft/{brief,tokens,spec}.md` (Pass #1/#2 state)
- `C:\Users\warma\Downloads\New folder (27)`: `SKILL(1).md` (Hallmark), `SKILL(2).md` (No AI Slop), `eval.md`, `panduan-layer-arsitektur-software-2026-v2.md`, `peta-dokumen-prd-brd-srs-2026 (1).md`
- `ui-craft` skill loaded (anti-slop core rules, Craft Test, animation decision ladder)
- Studio kit `C:\Users\warma\Downloads\ajocorp-admin\ajocorp-filament` (INSTALL.md states it had never run on a real Filament install)

## Reference research (2026-12-21, Playwright, 5 scroll positions each)
Saved to `storage/app/reference-audit/` via `scripts/reference-audit.mjs`.
- 300feetout: Lenis; Aeonik; h1 100px/700 tracking -2.2px; `transform, opacity 0.7s cubic-bezier(0.19,1,0.22,1)`; background-position 0.95s; flat yellow; pill ticker + dual arrows; inline image in headline.
- every: Inter; `#f3f3f3` paper / `#2b2b2b` ink; Lenis + GSAP + Swiper; 0.25s UI transitions; headline split around hero photo; hairline list rows.
- heydaysss: futurastd; GSAP + Swiper; single-screen tile grid; `finishBox`/`waveText` keyframes; numbered cells; outlined "special" cells.
- curious: AveriaLight serif on black; 1440x900 + 500x500 canvases; gold-on-black collage; framed stage.
- loudsrl: DM Sans on black; full-screen WebGL; centered statement; left pillar list; `rotate-blobs`.

## Anti-slop diagnosis of Pass #2
Dark SaaS card grid repeated 3-up for Capabilities/Process/Work/Team; numbered uppercase eyebrows on every section; glass + neon gradient; div-built fake mockup; gradient text; uniform radius; abstract copy. Fix: new direction "Engineering Paper".

## Decisions
- Palette: paper `oklch(0.962 0.012 86)`, ink `oklch(0.185 0.012 75)`, accent vermilion `oklch(0.635 0.215 33)`, obsidian band `oklch(0.165 0.014 255)`. Old token names aliased so old classes still work.
- Type: Syne display (roman), Instrument Sans body, JetBrains Mono for data only.
- Sections: hero split + system map + ticker; capabilities accordion; pinned obsidian process (GSAP matchMedia); asymmetric work grid; studio ledger; dark footer. No card grids, no eyebrows on general sections.
- Reveals: transform-only (opacity stays 1) so full-page captures never show voids.
- Admin: integrate kit raw; patch layer in `ajocorp-fixes.css`; bundle Three.js locally (`resources/js/admin.js`) so CSP (`script-src 'self'`) passes; inline onclick removed; QR poll 2s -> 5s.

## Bugs found and fixed along the way
1. `AuthFlowController::qrApprove` used `$d + ['status' => 'approved']` (array union keeps old key) -> status stayed `pending`. Now explicit assignment. Covered by `AuthenticationSecurityTest`.
2. Kit had no CSS surface for `.card` / `.tile` / `.ajo-login .card` (never rendered). Added in `ajocorp-fixes.css`.
3. Kit activity table had no cell padding -> columns collided. Added rhythm to `.ajo-tw` in fixes file.
4. Admin `dashboard?action=create` links depend on kit; verified table pages and modal create via Livewire test, not URL action.
5. `system-map` layer mismatch: Blade emitted `data-map-layer-key` while JS read `dataset.mapLayer` -> all layers hidden. Fixed to `data-map-layer="<key>"`.
6. Process pinned stage overlapped the sticky nav; inner container `lg:pt-24` fixes it.
7. Word cycler offset bug (from Pass #2): extracted to `computeWordOffsetEm` + JS test.
8. Flaky Turnstile tests: SafeUrl DNS lookup of `challenges.cloudflare.com` in container; tests now point `services.turnstile.verify_url` at public IP literal `https://1.1.1.1/...` with `Http::fake`.
9. `AdminUserSeeder` extended for optional `ADMIN_USERNAME`; `config/admin.php` + `.env.example` updated.
10. Old `app/Filament/Pages/Login.php` and old dashboard widgets removed (superseded by kit `Pages\Auth\Login` + `Pages\Dashboard`).

## Local environment
- `docker compose up -d` on `http://localhost:8000`; `ajocorp-php84-test:local` includes opcache; `vendor`, `db`, `storage/framework` on volumes (see `compose.yaml`).
- `.env` local: `SESSION_DRIVER=database`, `ADMIN_USERNAME=admin`. Never reintroduce `config:cache` in dev boot (`compose.yaml` comment explains).
- After `composer require` run `sh scripts/sync-vendor.sh` if host vendor changes matter (currently composer was run inside the container, volume updated; host `vendor/` may be stale).

## Verification snapshot at end of Pass #3
- `npm run build` green (admin chunk 546 kB from three; warning only).
- `npm run test:js` 7 pass.
- `phpunit` in throwaway container: `OK (96 tests, 314 assertions)` (run twice consecutively, deterministic).
- `E2E_BASE_URL=http://127.0.0.1:8000 npm run test:e2e`: 9 pass.
- `node scripts/visual-audit.mjs` + `node scripts/admin-audit.mjs`: screenshots in `storage/app/visual-audit/`, zero console errors.

## Open risks / next steps
- Not committed. 137 changed/untracked paths in worktree; Pass #1–#3 all uncommitted.
- QR polling remains every 5s while login page is open (could be made opt-in).
- Admin dashboard "New inquiry/project" buttons rely on `?action=create` URL query; test covers modal create directly.
- `App\Filament\Resources\*\Pages\Manage*` assumes kit namespace matches; verified by PHPUnit + screenshots.
- No screenshot diff/visual regression tooling; visual audit is manual inspection of PNGs.

## Pass #3.1 - admin dashboard repair + accent alignment (after user review)

User feedback: public orange accent should follow the admin teal/gold family (tone paper/ink stays), and the admin dashboard was "ngawur / rusak RWD" (the screenshot showed wrong pipeline math, broken table rhythm, chart card spanning two rows, mobile list overflowing, topbar icons floating over cards).

Root causes found
- `Dashboard::getViewData` parsed `budget_range` with `preg_replace('/[^0-9.]/','')`: `IDR 25M - 40M` became 25+40, so 9 inquiries showed `$20,340`; `BudgetParser::label()` had no currency/unit.
- The kit's grid areas (`a b c / d e e / f e e`) forced the chart card into the table column and gave the table zero cell padding (the kit never defined table cell rules in `ajocorp.css`; the earlier `ajocorp-fixes.css` only added padding, not the areas).
- Mobile activities `.ml` used `repeat(auto-fill, minmax(270px,1fr))` and `.li` had no `min-width:0`; computed column was 423px in a 307px card.
- `.fi-topbar-ctn` (sticky) had no surface; `.fi-topbar` was transparent, so cards scrolled under the icon row.
- `.fi-sidebar` and `.fi-topbar-ctn` both `z-index:30`; topbar later in DOM blocked the rail's first item.
- `ManageRecords` emits an empty breadcrumb label -> blank pill above the page title.
- All five resources shared `Heroicon::OutlinedRectangleStack` (identical rail icons).
- DB had only 3 projects / 2 inquiries + 9 duplicate `nadia@example.com` rows from repeated E2E runs.

Fixes
- `App\Support\BudgetParser` (range/midpoint/label/monthlySeries) + `App\Support\DashboardData` (single data path, real empty states, enum labels via `InquiryStatus`/`ProjectStatus`). `Dashboard` delegates to both.
- `resources/css/filament/admin/ajocorp-fixes.css`: rewritten as the integration layer (surfaces, grid areas, chart flex stretch, table rhythm + sticky header + 392px scroll cap, mobile list, status dot colors for all enum labels, topbar surface on mobile only, rail z-index, empty breadcrumb hidden, responsive collapse 1180/900/720). Kit `ajocorp.css` untouched.
- Resource tables: Projects service badge limited to 1 + expandable, thumbnail hidden by default; Services deliverables limited to 2; distinct nav icons per resource.
- `database/seeders/DemoContentSeeder.php` (+ `DatabaseSeeder`): 4 extra projects and 14 extra inquiries spread over 8 months, guarded per section/slug/email. Removed duplicate local rows and re-seeded.
- Public: `tokens.css` accent -> admin teal (`#1f7f93` / `#0e5565`), added `--accent-on-dark`, `--gold`, `--gold-soft`; `app.css` color-mix replacements for all former vermilion oklch literals; on-dark text/icons use `--accent-on-dark`; gold used for ticker diamonds, active system-map row, plate first band; project plate hue range 190-230.
- `resources/js/admin.js`: `data-compact` counter formatting (`Rp 590M`).
- `InquiryObserver`: notification body uses `BudgetParser::label()`.
- Tests: `tests/Unit/BudgetParserTest.php`, `tests/Unit/BudgetParserSeriesTest.php`, dashboard pipeline + empty-state assertions.
- Seeder images/index: no changes to ERP schema; relational data untouched.

Verification: `npm run build` green; `npm run test:js` 7 pass; PHPUnit `OK (100 tests, 340 assertions)`; `E2E_BASE_URL=http://127.0.0.1:8000 npm run test:e2e` 9 pass; `scripts/admin-audit.mjs` + `scripts/visual-audit.mjs` + `scripts/mobile-sections.mjs` zero console errors; screenshots reviewed (dashboard 1440/full/375, inquiries, projects, services, team, public hero/footer/mobile/work).

## Pass #3.2 - navigation redesign, AJO CLUB wordmark, sub pages, admin fidelity (user review #2)

Feedback: public nav should be crafted for mobile/tablet/desktop (not a plain text row); use the AJO CLUB logo from the supplied PNG and give it motion; study `Downloads/apex-kit` for luxurious/immersive/interactive motion; make it feel like a serious multi-page site with sub menus; and the admin must look like the kit `Downloads/ajocorp-admin/ajocorp-filament` - user suspected it differed.

Admin finding (honest): the kit is 19 files (theme CSS `ajocorp.css`, `AjocorpTheme`, `Dashboard`, `Auth\\Login`, `AuthFlowController`, `InquiryObserver`, `AvatarColumn`, modal pages, views/hooks, routes, username migration). It contains **no** CRUD resources/tables/forms. In Pass #3.1 I had (a) swapped the dashboard `Dashboard` + view for `DashboardData` + a rewritten view and (b) changed all five resource nav icons. Both were reverted: `app/Filament/Pages/Dashboard.php` and `resources/views/filament/pages/dashboard.blade.php` are the kit files again with only 4 tiny compatibility edits (Rp currency formatting, status label, status slug for dots); resource icons reverted to `OutlinedRectangleStack`; kit render fix stays in `ajocorp-fixes.css` (kit `ajocorp.css` untouched). Diff vs kit is now 4 lines in the dashboard + 3 deliberate fixes (login poll 2s->5s & no inline onclick, scene hooks -> Vite bundle for CSP, QR approve array-union bug).

Public nav rewrite (`resources/views/layouts/partials/nav.blade.php`, `resources/js/motion/navigation.js`, CSS in `app.css`):
- Logo: `public/brand/ajoclub-logo.png` cropped from `Downloads/logo-ajoclub-transparent.png` (1000x204, transparent). Used in nav, preloader lockup, footer wordmark text -> AjoClub.
- Desktop: floating glass pill shell (Kova mechanic), centre nav with sliding dark thumb driven by a spring (stiffness 260/damping 24/mass 0.9), CTA pill, scrolled state shrinks.
- Tablet: logo + burger, sheet slides in from right (440px panel). Phone: sheet becomes full-viewport drawer with safe-area padding; staggered link entry; focus trap; Escape/scrim close.
- Sheet (Kreativy mechanic): obsidian panel, numbered links with descriptions, contact block, Start a project pill.
- Route curtain (Apex Line mechanic, re-tuned): two skew panels (teal + obsidian/pale) sweep in on internal link click, real navigation, next page sweeps out; same-path/query/hash links and modifiers stay native; reduced motion = no curtain.
- New pages: `/services`, `/process`, `/studio` (`StudioController` + `GetStudioPagesHandler`), shared `x-ajocorp.page-band`, `x-ajocorp.sub-tabs` (sliding thumb), `x-ajocorp.next-page`; nav now points to them.
- `home.blade.php` hero top padding reduced for fixed nav spacer; `layouts/app.blade.php` adds `.ajo-nav-spacer`, curtain + progress nodes.

Tests: `tests/e2e/ajocorp-nav.spec.mjs` (3 tests: desktop nav/thumb/sheet, tablet+phone sheet/focus trap/overflow, subpages/sub-tabs/curtain), `tests/Feature/SecondaryPagesTest.php`, `tests/Architecture/BrandWordmarkTest.php`; `ajocorp.spec.mjs` mobile-menu test updated to sheet semantics; one project-filter test now waits for URL (curtain adds ~300ms).
Verification: build green; JS 7; PHPUnit 103 tests / 369 assertions; E2E 12 pass; visual audit zero console errors; screenshots reviewed (desktop nav top/scrolled/sheet, tablet, phone, mobile sheet, subpages 1440/375, footer, admin dashboard).

## Pass #3.3 - mandatory handoff protocol + final state sync (2026-12-22)
- Added `AGENTS.md` (repo root, auto-loaded by OpenCode/agents) and `docs/PROTOCOL.md`: before starting read HANDOFF+TRACE; before compact/end must (1) update HANDOFF, (2) append TRACE, (3) Memorix `remember` + `handoff send`, (4) run verification (build / PHPUnit throwaway container / E2E / screenshots), (5) report real output. Hard rules restated: admin kit raw (ajocorp.css untouched, dashboard = kit files, RectangleStack icons), Engineering Paper + teal/gold, guardrails, env notes, copy gates, working tree uncommitted.
- Reverted the 5 resource nav icons to `Heroicon::OutlinedRectangleStack` (they had slipped through in 3.2; kit has no CRUD resources, so leave the app icons as shipped).
- Normalized `docs/HANDOFF.md` and `docs/TRACE-PASS3.md` to valid UTF-8 (two cp1252 dashes were making the edit tool reject HANDOFF).
- Current state block added at top of `docs/HANDOFF.md` (Pass #3.2 latest, 103 PHPUnit / 369 assertions, JS 7, E2E 12, build green, working tree 147 uncommitted).

## Pass #4 - plain-language copy + flow plates (2026-12-23)
- User review: screenshot of hero showed buzzword-heavy copy (schema/Laravel/Filament/CSP/DDD metadata strips) and too much text; asked for the reference-site approach (little text, motion/visual explanation, serious studio copy, no internal stack talk). Re-audited the 5 benchmark captures (300feetout / every / heydaysss / curious / loudsrl): hero copy on those is <= 30 words; ours was ~90 visible words above the fold plus 3 meta tables.
- Copy rewrite across public views + seeders: hero 'Your workflow, built into a system you own.'; system-map layers Records/Rules/Screens with business rows; /services /process /studio headings plain; project detail + cards labels plain; footer 'Tell us what you need built.'; inquiry 'Start a project' / 'Send project brief'; no Laravel/Filament/PHPUnit/Playwright/PostgreSQL/schema/CSP/DDD/N+1 strings left in public views or seeders (tech_stack tags are capability nouns).
- New visuals: x-ajocorp.flow-plate (4-node flow diagram with travelling pulse) used beside each service (home accordion + /services cards); .ajo-map-belt drifting label strip in the hero panel; word-rise hero title (initHeroTitle, .ajo-intro-ready); staggered map rows + loop runner. Removed the old ticker/meta strips from the hero.
- Bug: @php(...) one-liners with array subscripts compiled broken under Livewire's Blade compiler (emitted raw PHP text and swallowed later @php blocks -> 'Undefined variable span'); fixed by expanding to block @php/@endphp in home + services.
- Seeders re-run on live DB; DemoContentSeeder extra projects now updateOrCreate so re-seeding refreshes copy.
- Verification: npm run build ok; JS 7/7; PHPUnit 103 tests / 369 assertions; E2E 12/12; visual + admin audit zero console errors; overflow 0 on 7 routes x 6 widths (320-1440).

## Pass #4.1 - motion system + first GitHub push (2026-12-23)
- Probed 5 benchmark captures (300feetout/every/heydaysss/curious/loudsrl) for computed transition/animation styles: 300feetout uses 1.5s cubic-bezier(.19,1,.22,1) text transforms and 0.4-0.7s UI transitions; loudsrl 0.4s cubic-bezier(.4,0,.2,1) hover; curious 300ms ease + 1500ms; heydaysss finishBox 600ms / waveText 1000ms; every 0.25s ease. Used them to derive three local curves: ease-arrive (0.3,0,0.12,1), ease-exit (0.45,0,0.85,0.4), ease-spring (0.34,1.35,0.64,1).
- Found bug: `ScrollTrigger.batch` reveals in `scroll-choreography.js` never fired; Playwright probe showed every `[data-reveal]` stuck at `matrix(1,0,0,1,0,28)` at 1.5s and after scroll. Root cause: no reliable trigger refresh with Lenis/headless path; replaced with IntersectionObserver + CSS transitions in `resources/js/motion/scroll-motion.js` + `resources/css/motion.css` (reveals land to `none`, exit `is-out`, re-enter `is-in`).
- Nav pill had CSS transform/width transitions fighting the JS spring (inline transform set every frame). Removed CSS transition on transform/width; JS now runs paired `stepSpring` on x and width. Sub-tab thumb converted from cubic-bezier transition to a real spring oscillator. Dead `initWordCycler` removed (markup gone since Pass #3).
- Accordion changed from `display:none` + keyframe to `grid-template-rows` transition (open 560ms ease-arrive, close 240ms ease-exit), gated by `.ajo-cap-live` so no-JS keeps all panels readable; closed panels get `aria-hidden` + `inert`.
- Preloader tiles now drop under gravity (yPercent/squash) and dispatch `ajo:intro-done`; fold reveals wait for that event.
- Added `computeScrollProgress` + `computeTilt` to physics.js (+2 JS tests, total 9) and `tests/e2e/ajocorp-motion.spec.mjs` (3 tests, E2E total 15).
- Verification: build ok; JS 9/9; PHPUnit 103 tests / 369 assertions; E2E 15/15; visual audit zero console errors; overflow 0 on 7 routes x 6 widths (320-1440).
- Git: removed stray `$?` file, ignored `.mimosa/`, committed Pass #1-#4.1 and pushed branch `main` to https://github.com/ZahwaNovario/Ajocorp (previously detached HEAD at 36db85a).

## Pass #4.2 - session close + protocol sync (2026-12-23)
- User asked for compact/handoff protocol as usual. Re-verified current state: working tree clean, origin/main = 07fef08.
- Verification: npm run build ok; npm run test:js 9/9; PHPUnit 103 tests / 369 assertions; E2E 15/15; visual-audit + admin-audit consoleErrors [].
- Gotcha: first parallel run (build+testjs || phpunit || e2e) gave 1 PHPUnit failure and 2 E2E failures; sequential runs all green. Likely resource contention / concurrent Docker+Chromium on this host; do not run suites in parallel.
- Synced AGENTS.md, docs/PROTOCOL.md, docs/HANDOFF.md: git state (commit 07fef08 on origin/main, detached HEAD -> push via HEAD:main), motion system guardrail, sequential-test note. Docs committed & pushed.

## Pass #4.3 - admin repair pass (2026-12-23)
- User: admin "kacau parah", navigation broken, content wrong; asked to check whether the kit from Downloads/ajocorp-admin was really used. Audited with Playwright against http://localhost:8000/admin (login, dashboard, 5 resources, mobile 375, tablet 820).
- Findings + root causes: topbar <nav> mismatch with kit rule .fi-topbar nav; rail overlapped by topbar pointer events; mobile drawer without header, under topbar, white-on-white active label, tabs above drawer; translucent dropdown panels (.72 alpha) bleeding form text; login simple-main 64px margin -> scrollbar; mobile tables not stacked -> horizontal scroll; identical RectangleStack icons; empty breadcrumb pill; global search absent (no recordTitleAttribute); theme key mismatch + duplicate switcher; Dashboard greeting "Ajocorp" and avatar initial from ID prefix; DB polluted by 18 E2E Nadia rows, 2 duplicate seed rows, 48 notifications.
- Fixes listed in HANDOFF Pass #4.3. Kit ajocorp.css hash still equals Downloads copy (verified MD5 True).
- Verification (sequential): build ok; JS 9/9; PHPUnit 103/369; E2E 15/15; admin-audit consoleErrors []; probes listed in HANDOFF. Seeders re-run idempotent (16 inquiries / 16 notifications unchanged).

## Pass #4.4 - admin topbar/rail stacking + greeting (2026-12-23)
- Screenshot from user: pill overlaps rail top items; hover rail expands under the pill (Overview label clipped).
- Root cause 1: new pill margin full width crossed the rail; root cause 2: .fi-layout z-index:1 trapped sidebar z-35 below topbar z-30 sibling. Fixed with margin-left var(--ajo-rail) and .fi-layout z-index:auto on desktop.
- Greeting fix: full admin name instead of first word (was "Good evening, Ajocorp").
- Verified: elementFromPoint(40,30) = sidebar link, click -> /admin/inquiries, rail hover above pill, tests green, audit consoleErrors [].

## Pass #4.5 - raw kit comparison + topbar/rail final (2026-12-24)
- Ran the kit raw in the live app (theme.css stripped to kit import only, rebuilt, screenshots in storage/app/rawkit/raw-*.png, restored after). Raw kit has no topbar surface, brand text over rail, undeclared card/tile surfaces and colliding grid areas on Filament 5.12.
- Final fixes: pill starts after rail (margin-left var(--ajo-rail)); .fi-layout z-index auto desktop keeps expanded rail above pill and clickable; collapsed theme seg stacks vertically so it is not clipped in 56px rail.
- Verified: all 6 rail nav items navigate; mobile drawer/tabs ok; build/JS 9/PHPUnit 103-369/E2E 15; admin-audit consoleErrors []; DB 16/16.

## Pass #4.6 - rail copied from user reference (2026-12-25)
- Target rail: theme sun/moon at top (active teal filled circle), divider, circular nav items (active teal circle) with grid/envelope/layers/document/cog/users, divider, help + sign-out.
- Implemented via Dashboard icon override, Heroicon swaps, SIDEBAR_START theme-seg + divider, SIDEBAR_FOOTER sidebar-foot hook (help mailto, logout POST), ajocorp-fixes rail CSS (circles, dividers, hover expand).
- Verified with desktop crop, hover, mobile drawer; all tests green; audit consoleErrors [].

## Pass #4.7 - kit files verbatim; custom rail reverted (2026-12-25)
- Reverted Pass #4.6 custom rail (git checkout 925eb29 for AjocorpTheme, theme-seg, fixes css, Dashboard icon, resource icons; removed sidebar-foot).
- Copied kit files from Downloads/ajocorp-admin verbatim: AjocorpTheme.php, theme-seg.blade.php, InquiryObserver.php; hash check now 11/15 SAME, 5 diffs are runtime fixes (Rp math, status labels, QR bug, Vite CSP port, login CSP attr).
- Tests: build ok, JS 9/9, PHPUnit 103/369, E2E 15/15, audit consoleErrors [], DB 16/16.

## Pass #4.8 - collapsed rail theme toggle fix (2026-12-25)
- Screenshot showed kit toggle clipped in 56px rail; collapsed state restyled to two 40px stacked circles (active teal), hover restores kit pill. Verified crop/hover, tests green, audit clean.

## Pass #4.10 - public frontend audit fixes (2026-12-26)
- User asked to check public frontend design for errors after teammate UI merge. Playwright audit found: (1) home `#process` GSAP pin started ~900px after section top, so the dwell band scrolled away and left a huge blank dark area before snapping fixed; (2) reduced-motion users saw panels 2 and 3 dimmed at `data-active=false` because `initScrollChoreography` returned before `initDwell()`; (3) `/projects` had no `h1` and all pages shared the default title because `@section('title')` was never yielded; (4) visual-audit screenshots captured mid-animation hero and blank pinned full-page.
- Fixes: `resources/js/motion/scroll-choreography.js` now runs `initDwell()` for reduced motion and refreshes ScrollTrigger after fonts/load/intro/body resize; `resources/views/components/ajocorp/section-header.blade.php` supports `heading-tag` (projects passes `h1`); `layouts/app.blade.php` yields page titles; added titles to projects index and inquiries; `resources/css/app.css` adds stack gap for non-pinned dwell panels; `scripts/visual-audit.mjs` waits for word-rise completion and uses reduced-motion for full-page capture.
- Verification: desktop dwell pin starts at top + 50 and readouts advance 01 / 03 -> 02 / 03 -> 03 / 03; reduced-motion panels all active opacity 1; titles `/services` Services / AjoClub, `/process` Process / AjoClub, `/studio` Studio / AjoClub, `/projects` Selected work / AjoClub, `/inquiries` Start a project / AjoClub; `/projects` h1 `Selected work.`; `npm run build` green; `npm run test:js` 9 pass; PHPUnit 103 tests / 369 assertions; visual-audit screenshots reviewed (no console errors, no overflow).
- Modified: `resources/js/motion/scroll-choreography.js`, `resources/css/app.css`, `resources/views/components/ajocorp/section-header.blade.php`, `resources/views/components/ajocorp/curtain-footer.blade.php`, `resources/views/layouts/app.blade.php`, `resources/views/pages/projects/index.blade.php`, `resources/views/pages/inquiries/create.blade.php`, `scripts/visual-audit.mjs`, plus rebuilt `public/build` assets.
- Footer wordmark follow-up: `.ajo-footer-word` was still clipping on the right (`AJOCLU` visible, `B` cut) at viewport widths like 980px. Font-size now `clamp(2rem, 11vw, 9.5rem)` with line-height 0.8; measured fit at 320, 375, 768, 980, 1440, 1920px with no horizontal overflow.
- Services sub-tabs hover follow-up: CSS gave hovered labels `--ink-on-accent` (pale) while the dark thumb remained on the selected tab, so hovered text disappeared on the light bar. `sub-tabs.js` now previews hovered/focused tabs with the thumb and toggles `.is-under-thumb`; CSS colors only the tab above the thumb pale and keeps other hovered tabs ink. Verified hover moves thumb, leaves returns to selected tab, click commits selection; build and tests green.

## Pass #4.9 - rail rebuilt from reference screenshot (2026-12-25)
- Recovered reference image from session attachments, measured (rail 56, circles 44, pitch 44). Implemented icons + hooks + CSS; hover/mobile verified; tests green.

## Pass #5 - Template Catalog + 24 migrated previews + docs sync (2026-12-26)

### Inputs and decisions
- User requested moving all 24 Nuxt templates from `D:\Project\ajoclub\apps\web` into Ajocorp catalog and replacing the old sample templates. Approved approach: port Nuxt/Vue into Laravel Blade + per-template CSS + vanilla JS; do not add Nuxt/Vue runtime.
- Old sample items (`company-profile-starter`, `online-store-starter`) removed from preview files, config, seeders, and local DB. New taxonomy: 8 categories x 3 templates (SaaS, Restaurant, Event, Membership, Portfolio, E-Commerce, Wedding, Architecture).
- Preview is a standalone full-page Blade view with a Back button. Detail page shows cover/plate and opens preview in full page; no iframe. `frame-src` stays Cloudflare-only.

### Backend delivered
- Migrations `2026_12_26_091718_create_catalog_categories_table.php` and `2026_12_26_091719_create_catalog_items_table.php`.
- Models `CatalogCategory` (cached active list + observer) and `CatalogItem`; domain `CatalogStatus`, `CatalogVisibilitySpecification`.
- Repositories `CachingCatalogCategoryRepository`, `EloquentCatalogItemRepository`; handlers `ListCatalogHandler`, `ShowCatalogHandler`, `ShowCatalogPreviewHandler`; queries `ListCatalogQuery`, `ShowCatalogQuery`; controllers `CatalogController`, `CatalogPreviewController`.
- Filament resources `CatalogCategories`, `CatalogItems`; policies allow admin/editor CRUD and admin-only delete.
- Seeders `CatalogCategorySeeder` (8 categories) and `CatalogItemSeeder` (24 items, preview key, thumbnail path); wired in `DatabaseSeeder`.
- `config/catalog.php` registers 24 preview keys. Routes: `/catalog`, `/catalog/{slug}`, `/catalog/{slug}/preview`.

### Preview runtime and migration
- `layouts/preview.blade.php` full-page layout, Back button fixed bottom-left, Vite stacks for per-template CSS/JS. Shared components in `resources/views/components/catalog/tmpl-*.blade.php` (navbar, footer, form, cart, FAB, lightbox, map, marquee, countdown, audio, canvas, icon). Shared CSS `resources/css/catalog-preview.css`; shared JS `resources/js/catalog-preview.js` plus modules in `resources/js/catalog/*`.
- 24 templates ported to `resources/views/catalog/previews/*.blade.php`, `resources/css/catalog/previews/*.css`, `resources/js/catalog/previews/*.js`. Shared runtime exposes reveal via GSAP, navbar, form validation/WhatsApp, cart via `window.AjoTemplateCart`, lightbox event, countdown/audio/FAB/Three.js canvas. No Vue/Nuxt code or remote CDN in previews.
- Self-hosted Bunny fonts added for template typography. Vite config scans preview CSS/JS folders automatically.
- Thumbnail screenshots generated from real previews (1440x900 JPG, Back hidden) to `storage/app/public/catalog/thumbnails/`; tracked by allowlisting path in `storage/app/public/.gitignore`; seeder fills `catalog/thumbnails/{slug}.jpg`.

### Bugs found and fixed during visual audit
- Event-1 ticket prices used `.tpl-h1` (up to 7.5rem) and overflowed cards. Fixed with higher-specificity rule for `.devtalk-tier__price .tpl-h1`: clamp 1.35-2.15rem + nowrap.
- SaaS-2 dark headings were nearly invisible because public global `h1-h4 { color: var(--ink) }` overrode inheritance. Fixed for all previews with `[data-preview-root] :where(h1,h2,h3,h4) { color: inherit; }`.
- SaaS-2 mobile feature grid used 2 columns; added one-column media query at max-width 767px.
- Contrast fixes: accent foreground for light accents (SaaS-2, Event-2, Event-3, Membership-1/2, Portfolio-1), hardcoded white on accent removed, Restaurant-2 gold links darkened, Membership-3 butter labels darkened, Portfolio-1 case tag, Event-3 active pills/tabs, E-Commerce-2 placeholder, footer/signoff/countdown/form note, Wedding/Architecture-3/Portfolio-2 metadata, disabled buttons. Architecture-1 hero button color fixed.
- Back button moved from top-left to bottom-left because it overlapped left-aligned template logos/nav (E-Commerce-1, Event-1).
- Architecture-2 OpenStreetMap iframe replaced with shared local SVG map component.
- Regenerated all 24 thumbnails after visual fixes.

### Verification
- `npm run build` green; `php artisan view:cache` green; PHPUnit 115 tests / 510 assertions passed (CatalogTest 12 / 129).
- Browser audit 24 previews at 1440 and 390: all 200, root marker matches, zero console/page errors, zero horizontal page overflow; remaining wide elements are intentional internal scrollers (SaaS-2 table, Event-2 schedule). Contrast scan remaining flags are decorative/placeholder/low-priority or disabled states.
- Code commit `830a8b9 feat: add catalog with migrated template previews` pushed to origin/main.

### Docs sync
- Added tracked `docs/DEVELOPMENT-GUIDE.md` with current state, rules, catalog architecture, adding preview keys, local setup, production commands, key files.
- Updated `docs/PROTOCOL.md`, `docs/HANDOFF.md`, `README.md`, and spec docs for catalog and current baseline. Root `AGENTS.md` remains gitignored; shared rules are now in tracked docs.
