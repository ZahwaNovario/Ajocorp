# Pass #3 — Research, Direction & Task Plan

Status: in progress. This file is the single source of truth for Pass #3.

## 1. What the research concluded

### Benchmark sites (captured 2026-12-21, 1440x900, 5 scroll positions each)

| Site | Measured signals | What we take |
| --- | --- | --- |
| 300feetout.com | Lenis; Aeonik; h1 100px/700, tracking -2.2px; reveal `transform, opacity 0.7s cubic-bezier(0.19,1,0.22,1)`; background-position 0.95s; flat yellow band `#ffc400`; inline image inside headline; pill ticker with dual arrows | Color-block banding, display-scale headline, ticker strip, dual-arrow affordance, inline media inside type |
| every.com | Inter; light `#f3f3f3` paper, `#2b2b2b` ink; Lenis + GSAP + Swiper; 0.25s UI transitions; giant editorial headline split around a hero photo; right-hand list rows with hairline dividers | Paper-first editorial surface, split hero, hairline list rows instead of card grids, deliberate dwell on scroll |
| heydaysss.com | futurst; GSAP + Swiper; single-screen tile board; `finishBox` and `waveText` keyframes; flat mint/yellow tiles, numbered project cells, outlined special cells | Tile-grid preloader / single-screen energy, numbered cells, outlined feature cells |
| curious.co | AveriaLight serif on black; multiple full-bleed canvases (1440x900, 500x500); gold-on-black cinematic collage; frame border; display serif headline | Dark atmospheric contrast band, framed stage, serif display accent, canvas lighting |
| loudsrl.com | DM Sans on black; full-screen WebGL canvas; centered statement; left pillar list; `rotate-blobs`; rounded-full pill CTA | Atmospheric lighting band, centered statement, expressive pillar list |

### Feasibility (all verified against current stack)

- Lenis + GSAP ScrollTrigger are already installed and working.
- Custom preloader, kinetic cycler, physics springs, magnetic buttons, cursor spotlight, pillar deck, pinned dwell, curtain footer: already proven in this codebase.
- WebGL accent (curious/loudsrl): feasible as a small, capped-DPR canvas with reduced-motion fallback. No new dependency needed.
- **Hard constraints that change how effects are built:** strict CSP (no inline scripts, no CDN), zero inline handlers, mobile 320-1440 no overflow, reduced-motion parity, public query budgets, SafeUrl SSRF, single-flight submit.

### Why Pass #2 still read as AI slop

Checked against Hallmark + ui-craft anti-slop rules:

1. Every section is a dark rounded card grid; identical 3-up card grids for Capabilities, Process, Work and Team (immediate AI tell).
2. Uppercase mono eyebrows `01 / CAPABILITIES`, `02 / DELIVERY PROCESS`, `03 / SELECTED WORK`, `04 / STUDIO COLLECTIVE` above every section (template grammar; banned unless genuinely ordinal).
3. Glassmorphism on dark + neon cyan→lime gradient (explicit critical tell).
4. Soft blurry gradient blobs as the only lighting.
5. Div-built "product mockup" (system stage) reads as a fake screenshot.
6. Gradient text on hero/word cycler.
7. Uniform radius everywhere.
8. Copy is abstract ("structured backends, clear interfaces") instead of concrete.

### Direction for Pass #3 — "Engineering Paper"

- **Paper-first canvas** (`#f2efe8` warm paper, `#12100c` ink) with a single signal accent (vermilion `#ff4a1c`) and one **dark obsidian band** for the process/atmosphere section. This breaks the dark-template read immediately while keeping a controlled contrast moment.
- **Type**: Syne display (roman, tight tracking) + Instrument Sans body + JetBrains Mono strictly for data/code. Three roles, no fourth.
- **Layout**: asymmetric editorial rows and hairlines, not card grids. Numbered cells only where order is real (process phases).
- **Artifacts**: real, legible technical content (schema rows, route handlers, real project data). No fake browser chrome, no div "screenshot".
- **Motion grammar**:
  - entrance: line-mask heading reveal (`clip` + translateY 110% -> 0) with `expo.out`; stagger 60-90ms per element, per-row batching.
  - transitions/state: `cubic-bezier(0.32, 0, 0.67, 0)` in, `cubic-bezier(0.16, 1, 0.3, 1)` out.
  - physics: spring step (mass/damping) for magnetic pills, cursor spotlight and tilt.
  - dwell: pinned stage on desktop only, progress-driven, always full of content (no empty void).
  - reduced motion: no preloader, no pinning, all content visible.
- **Copy**: concrete nouns, active verbs, no banned words, no invented metrics, no em-dash crutches.

### Admin

User-built kit in `C:\Users\warma\Downloads\ajocorp-admin\ajocorp-filament` replaces the Filament skin wholesale: theme CSS, login (password / username, magic link, QR), dashboard, modal resources, notifications, avatar column, theme toggle, 3D scene.
Integration constraints found during review:
- kit's scene pulls Three.js from cdnjs and uses an inline `<script>` -> must be bundled locally and injected through Vite so the CSP still passes
- login blade has an inline `onclick` -> must be replaced with a data-attribute listener
- login polls QR every 2s -> reduce polling so the endpoint is not hammered
- kit expects `username` column, notifications table, `bacon/bacon-qr-code`, `Manage*` modal pages
- dashboard reads `is_featured`, `is_active`, `sort_order`, `deliverables`, `tech_stack` — matches current models

---

## 2. Task list

### Phase A — Admin kit integration
- [x] A1 Install `bacon/bacon-qr-code` in Docker (PHP 8.4), add username migration + notifications table
- [x] A2 Copy kit: AjocorpTheme, Dashboard, Auth\Login, AuthFlowController, InquiryObserver, AvatarColumn, views, hooks, ajocorp.css, routes/ajocorp.php
- [x] A3 Panel provider: wrap with `AjocorpTheme::apply`, remove old Login/Dashboard/widgets, keep `strictAuthorization`, CSP fonts hook
- [x] A4 Convert all 5 resources to `Manage*` modal pages, add Edit/Delete actions, AvatarColumn; remove old List/Create/Edit pages and my old dashboard widgets
- [x] A5 Move kit JS (scene, counters, tilt, magnetic, theme) into `resources/js/admin.js` with `three` from npm; CSP-safe Vite injection; remove inline handlers; reduce QR polling
- [x] A6 Update User model (`username` fillable), register InquiryObserver, wire routes
- [x] A7 Verify admin: login (password + username), dashboard, resources, modal create/edit, notifications; screenshots desktop + mobile

### Phase B — Public frontend redesign
- [x] B1 Tokens: new paper/ink/accent palette + dark band tokens, type roles, spacing, easing; keep Tailwind mapping intact
- [x] B2 Layout shell: masthead nav, ticker strip, footer curtain (light direction), preloader tile grid
- [x] B3 Home hero: asymmetric editorial + real system map artifact + kinetic word; no fake chrome
- [x] B4 Capabilities: numbered editorial rows with expanding detail + deliverables (no card grid)
- [x] B5 Process: dark pinned dwell band with blueprint + animated connectors, full content at every scroll point
- [x] B6 Selected work: editorial case rows with generated plates; dual-arrow hover
- [x] B7 Studio collective: ledger rows; inquiry band; footer
- [x] B8 Projects index + detail + inquiry page: same system, no orphan cards/voids
- [x] B9 Motion pass: Lenis, easing tokens, line-mask reveals, stagger, magnetic pills, cursor spotlight, spring tilt, ambient canvas; reduced-motion parity
- [x] B10 Copy pass: concrete, active, anti-slop (checklist from eval.md)

### Phase C — Tests
- [x] C1 Unit: JS physics helpers (dwell, stagger, spring), new math
- [x] C2 Unit PHP: domain + application remain green; add tests for any new domain/application code
- [x] C3 Integration: admin login flows (username, magic link signature/one-time, QR), dashboard data, modal CRUD pages, notifications, CSP header on admin; public query budgets
- [x] C4 Architecture: no inline handlers, no CDN script refs, domain purity, no raw SQL, no hardcoded credentials
- [x] C5 E2E: public interactions, admin login/dashboard, reduced motion, overflow at 320/375/414/768/1440, console/page errors
- [x] C6 Visual audit: multi-section desktop, mobile, subpages, admin; inspect screenshots

### Verification baseline to keep green at the end
- `npm run build`
- `npm run test:js`
- `./vendor/bin/phpunit` inside PHP 8.4 container
- `npm run test:e2e` against local server
- Screenshots in `storage/app/visual-audit/`

