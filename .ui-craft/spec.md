# UI Craft Surface Specifications — Ajocorp

## Surface: Home (`pages/home.blade.php`)

### 1. Content Inventory
1. **Two-Stage Session Preloader** (`heydaysss.com` mechanic): Obsidian intro lockup with `AJOCORP` wordmark + live progress readout (`00 → 100`) + vertical obsidian-to-spectral curtain wipe (`<= 1.05s`, once per session via `sessionStorage`, skipped on `prefers-reduced-motion`).
2. **Floating Fluid Island Navigation**: Compact obsidian glass pill (`rounded-full`), brand wordmark, 4 concise anchors (`Capabilities`, `Process`, `Work`, `Team`), magnetic primary CTA (`Start a Project`), and accessible mobile menu toggle with slide-down panel.
3. **Hero Stage + Ambient Obsidian Light-Field**: Fixed subtle light-field canvas (`loudsrl.com` mechanic), mono eyebrow (`SiteSetting: hero_eyebrow`), upright roman display headline (`SiteSetting: hero_headline`) paired with a kinetic vertical capability cycler (`Web Applications / Platform Hubs / Security Audits`), concise subheadline (`SiteSetting: hero_subheadline`), dual CTAs (magnetic primary `Start a Project` + secondary `View Selected Work`), and compact studio metadata strip (Surabaya base, direct engineer access, clean handover).
4. **Interactive Capability Pillar Deck (`01 ← / 0N →`)** (`300feetout.com` + `loudsrl.com`): Sticky editorial left narrative paired with interactive service pillar switcher on the right; selecting or hovering a pillar updates active index, deliverables list, and direct inquiry deep-link (`/inquiries?service={slug}`).
5. **Pinned Scroll-Dwell Workflow Runway (`240vh` Sticky Stage)** (`every.com` mechanic): 3 architectural stages (`01 Scope & Architecture`, `02 Iterative Build`, `03 Verification & Handover`) with deliberate dwell plateaus ("efek jeda") where the active stage holds steady and illuminates its deliverable checklist before transitioning smoothly to the next stage. Stacks cleanly on mobile and under `prefers-reduced-motion`.
6. **Selected Work Showcase**: Double-bezel featured project cards showing actual `thumbnail_path` (with bespoke geometric architectural canvas fallback when absent), status badge (`Completed` / `In Progress`), linked service tags, tech stack chips, and `300feetout`-inspired `→ →` dual-arrow hover cue.
7. **Studio Collective (Team)**: Compact asymmetric cards showing actual `avatar_path` (with monochrome monogram emblem fallback), role, and concrete engineering focus.
8. **Scoped Inquiry CTA Band + `100svh` Curtain Footer** (`300feetout.com` mechanic): Clean conversion panel leading into `/inquiries/create`, followed by a layered curtain-reveal footer with `AJOCORP` architectural display wordmark, direct email, WhatsApp link (`WhatsAppNumber` formatted), Surabaya location, and navigation links.

### 2. State Lattice
- **Interactive Elements**: All links/buttons support `default`, `hover`, `focus-visible`, `active`, and `disabled`/`loading` (submit button on inquiry form).
- **Empty States**: Graceful fallbacks when `featuredProjects`, `services`, or `teamMembers` are empty (never broken grids or blank sections).
- **Media Fallbacks**: `thumbnail_path` and `avatar_path` render via `Storage::url()` when present and clean geometric SVG architectural plates when null.

### 3. Acceptance Bar
- Zero horizontal overflow at `320px`, `375px`, `414px`, `768px`, `1280px`, `1440px`.
- Zero inline scripts or `onclick` attributes (strict CSP compliant).
- Zero banned AI buzzwords or em-dash crutches.
- All 3 workflow stages visible and legible both during scroll dwell and in static/reduced-motion mode.

---

## Surface: Projects Index (`pages/projects/index.blade.php`)
- Header band with total public project count and interactive service filter pills (keyboard + pointer accessible, parameter-bound server filtering via `?service={slug}`).
- Responsive `minmax(0, 1fr)` grid of double-bezel project cards showing thumbnail/fallback, linked services, team contributor count/avatars, summary, and `→ →` dual-arrow cue.
- Clean empty state when a filter has no matching projects, with one-click reset to `/projects`.

---

## Surface: Project Detail (`pages/projects/show.blade.php`)
- Back navigation to `/projects`, status badge, client name, upright roman project title, summary, safe external `Live URL` and `Repository URL` buttons (validated via `SafeUrl`).
- High-clarity showcase visual (`thumbnail_path` or architectural blueprint frame) + structured case-study brief.
- Relational **Services Applied** chips (linking back to `/inquiries/create?service={slug}`) + **Tech Stack** specification matrix + **Contributors** list (`teamMembers` with avatar/monogram + `role_on_project`).

---

## Surface: Scoped Inquiry (`pages/inquiries/create.blade.php`)
- Two-column desktop layout (`minmax(0, 1.15fr) minmax(0, 0.85fr)`), single-column mobile.
- Pre-selects `service_id` when arriving from `?service={slug}` query param (validated against active services only).
- Clear 8-state form inputs with inline validation messages, `old()` repopulation, optional Cloudflare Turnstile widget (external script only when keys configured), and JS single-flight submit lock with loading state indicator (`Sending brief...`) to eliminate duplicate POSTs.
- Right rail shows direct contact channels (Email, WhatsApp, Location), what happens next (3 concrete engineering intake steps), and a compact studio facts card (base / stack / working model) so the rail never ends in dead space.

---

## Pass #2 amendments (supersedes the sections above where they conflict)

This file described Pass #1. The following decisions replaced parts of it and should be treated as current.

### Hero is a split with a live system stage, not a headline + spec card
- Left column: eyebrow, headline capped at `20ch` and `clamp(2.05rem, 3.1vw, 3.15rem)` (3-4 lines, never 6), word cycler, subheadline, CTAs, and a 3-cell metadata strip pinned to the column base.
- Right column: `x-ajocorp.system-stage` — tabs `01 Relational schema / 02 Application service / 03 Interface` over three stacked layers. Inactive layers keep their header and summary and collapse their body (`grid-template-rows: 0fr → 1fr`), so all three layers stay legible and the stage never outgrows the column. Layers respond to click, `ArrowLeft/ArrowRight`, and pointer entry.

### Reveals may never hide content
- `[data-reveal]` starts at `opacity: 1` and only translates 26px. A reveal that begins at `opacity: 0` turns every tall section into a black void on a full-page capture; this is now forbidden.
- `ScrollTrigger.batch` staggers items per row (max 3, 120ms apart) rather than per section group.

### Process is a sticky blueprint, not a pinned runway
- `#process` no longer pins or reserves 240vh. A sticky SVG blueprint (three nodes, animated connectors) sits beside the phase list and highlights the phase currently in view; the readout and progress bar stay.
- Inactive phases dim to `0.62`, never below, and are forced to full opacity under `prefers-reduced-motion`.

### Every card needs an artifact
- `x-ajocorp.project-card` renders an `ajo-plate`: hairline grid, spectral scan line on hover, Data/Service/Interface bands, slug, and a per-project hue derived from `crc32(slug)` within `hue 130-230`. Status badge sits top-right.
- Project detail uses a 21:9 plate with the same bands plus a shipped-tech ledger.
- Team members without an avatar use `ajo-monogram` (grid + spectral corner glow + initials). The team grid is 3-up.

### Preloader and navigation
- Preloader is two stages: lockup + counter to 100, then three panels lift with a 90ms stagger. 2400ms failsafe.
- The sticky header carries `.ajo-nav-scrim` so page content cannot show through the gutters around the floating pill.

### Admin panel
- `resources/css/filament/admin/theme.css` (dark, obsidian canvas, spectral accents) is wired through `->viteTheme()`. `->defaultThemeMode(ThemeMode::Dark)`.
- Dashboard widgets: `InquiryPipeline` (six operational stats) and `RecentInquiries` (table with a `Mark reviewed` quick action through `TransitionInquiryStatusHandler`). No `AccountWidget`, no `FilamentInfoWidget`.
