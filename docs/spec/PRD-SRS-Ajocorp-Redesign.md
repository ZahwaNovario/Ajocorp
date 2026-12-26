# PRD & SRS — Ajocorp Platform Redesign

- **Document ID**: `SPEC-AJO-PRD-SRS-001`
- **Version**: `2.0.0`
- **Status**: Approved for Implementation
- **Date**: 2026-12-20
- **Scale Profile**: Small Engineering Team / Production Studio Web Application (Laravel 13 + Filament 5 + Tailwind CSS v4 + Vite 8)
- **Guiding Standards**: Hallmark v1.1.0 Anti-Slop Design, No-AI-Slop Editorial Rules, OWASP Top 10:2025 Web, Clean Architecture + DDD + SDD

---

## 1. Executive Summary & Problem Statement

Ajocorp is a focused web engineering studio in Surabaya, Indonesia building structured Laravel applications, internal operational platforms, and hardened company/community web hubs. The existing codebase already enforces strong security headers, CSRF, Turnstile verification, rate limiting, policy authorization, and Filament 5 CMS management, but suffers from five structural gaps:

1. **Flat Presentation Layer**: Controllers directly query Eloquent models and assemble arrays without an Application/Domain boundary; `SiteSetting::query()` runs on every request without caching; `Project` has no relational foreign key to `Service` or `TeamMember`.
2. **Under-Expressed Frontend Craft**: The UI lacks a cohesive token system (`tokens.css`), physics-grounded motion grammar, deliberate scroll choreography, tactile micro-interactions, and a reusable Blade component kit. Project cards ignore `thumbnail_path`; team cards ignore `avatar_path`.
3. **Relational & Query-Hygiene Gaps**: `inquiries.service_id` has no SQL foreign key constraint; `projects` are not linked relationally to `services` or `team_members`; several filter/sort queries lack composite indexes.
4. **Test Depth Gaps**: Only baseline example unit tests (`assertTrue(true)`) and security feature tests exist. There are no domain unit tests, no JS motion/physics unit tests, no SQL query-budget / N+1 assertions, no architecture boundary tests, and no end-to-end browser tests.
5. **Admin CMS Polish Gaps**: `AdminPanelProvider` lacks `->strictAuthorization()`; `ProjectForm` omits `draft` status and relational selects; `InquiriesTable` defaults to unsorted order and lacks inline brief inspection; Filament Turnstile widget does not reset on validation error or token expiry.

---

## 2. Reference-Driven Feasibility Matrix

Every design and motion pattern is extracted from five audited production sites and filtered through strict performance, CSP-nonce, accessibility (`prefers-reduced-motion`), and anti-slop feasibility gates:

| Reference Site | Audited Signature Mechanic | Feasibility in Laravel + Vite 8 + Strict CSP | Adopted Ajocorp Implementation |
| :--- | :--- | :--- | :--- |
| `300feetout.com` | Vertical slot-machine word-cycling headline, `200vh` sticky narrative, `01 ← / 04 →` capability deck, `→ →` dual-arrow hover, `100svh` curtain footer | **High** — Pure CSS transforms + GSAP timelines + semantic Blade markup, zero video bloat | Kinetic hero capability cycler, interactive `01 / 04` service pillar deck, `→ →` dual-arrow featured project rows, layered `100svh` curtain footer |
| `every.com` | Lenis inertia scroll + GSAP ScrollTrigger pinned runways with deliberate **dwell plateaus ("efek jeda")** and triple directional shadows | **High** — `lenis` + `gsap` installed via npm, synced via `lenis.on('scroll', ScrollTrigger.update)` | Sticky `240vh` workflow architecture runway with explicit 3-plateau dwell pauses (`01 Scope`, `02 Build`, `03 Verify`) + directional elevation shadows |
| `heydaysss.com` | Two-stage preloader (intro counter/wordmark → vertical curtain wipe → staggered display reveal) | **High** — First-visit-per-session (`sessionStorage`), instant bypass under `prefers-reduced-motion` | Obsidian-to-spectral two-stage curtain preloader (<1.1s total, non-blocking fallback, `sessionStorage` guard) |
| `curious.co` | Tactile studio interactivity: `EdgeButton` magnetic pill CTAs, radial pointer spotlight borders, spring physics | **High** — Pure 2D damped harmonic oscillator (`springStep`) with `stiffness`, `damping`, `mass`, pointer-only (`@media (hover: hover)`) | Reusable `<x-ajocorp.island-button>` magnetic CTA, radial cursor-lit double-bezel cards, real 2D spring inertia |
| `loudsrl.com` | Fixed obsidian liquid WebGL lighting canvas + interactive industry/capability switcher | **High (Optimized)** — Lightweight throttled HTML5 2D ambient light-field canvas (DPR-capped at 1.5, paused when hidden/reduced-motion) | Fixed obsidian spectral light-field behind hero/runway reacting with damped inertia to pointer & scroll velocity |

---

## 3. Target Users & Jobs-to-be-Done

1. **Prospective Client / Founder / Community Organizer**
   - *Goal*: Assess Ajocorp's engineering discipline, inspect shipped case studies and service deliverables, and submit a scoped project inquiry in under 2 minutes.
   - *Success Signal*: Clear path from hero → capability deck → shipped work → scoped inquiry form with zero visual friction or confusing copy.
2. **Technical Reviewer / Engineering Partner**
   - *Goal*: Verify architecture quality, relational modeling, security posture, performance discipline, and clean repository structure.
   - *Success Signal*: Zero N+1 queries, strict CSP compliance, semantic HTML, predictable Clean Architecture + DDD boundaries, comprehensive automated test suite.
3. **Ajocorp Studio Admin (Filament CMS)**
   - *Goal*: Manage services, projects (with relational service & team links), team profiles, site settings, and incoming inquiries safely.
   - *Success Signal*: Immediate cache invalidation on save, strict policy enforcement, clear status workflow (`new → reviewed → contacted → closed`), safe Turnstile reset.

---

## 4. Functional Requirements (FR)

- **FR-01 (Home Showcase)**: Render dynamic hero content from cached `SiteSetting` values, kinetic capability cycler, interactive `01–0N` service pillar deck, pinned 3-stage workflow dwell runway, featured public projects (`completed` and `coming_soon` only; `draft` strictly excluded), studio team grid with avatar fallback, and curtain footer with direct WhatsApp/email actions.
- **FR-02 (Projects Archive & Detail)**: List publicly visible projects with relational services and team contributors eager-loaded; filter by service slug safely using parameter-bound queries; show full case study with deliverables, tech stack, linked services, credited team members, and safe external URL links (`http`/`https` validated).
- **FR-03 (Scoped Project Inquiry)**: Validate guest input strictly (`StoreInquiryRequest`), strip HTML tags, enforce active-service foreign key checks, rate-limit to 5 requests/minute, verify Cloudflare Turnstile via SSRF-hardened verifier when configured, prevent duplicate submissions via client-side single-flight guard, and persist with initial `InquiryStatus::New`.
- **FR-04 (Relational Domain Management)**: Enforce foreign key integrity between `inquiries.service_id -> services.id`, `project_service` pivot (`projects <-> services`), and `project_team_member` pivot (`projects <-> team_members`).
- **FR-05 (Zero-Redundancy Read Caching)**: Cache `SiteSetting` map and active navigation/service metadata with deterministic invalidation triggered automatically by Eloquent model lifecycle events (`saved`, `deleted`).
- **FR-06 (Admin CMS Integrity)**: Enforce `strictAuthorization()` in Filament; enable relational multi-selects for `services` and `teamMembers` on `ProjectResource`; enable `InquiryStatus` transition guard in domain/application layer and inline preview/sorting in `InquiryResource`.

---

## 5. Non-Functional Requirements (NFR) & Security (OWASP Top 10:2025)

### 5.1 Performance & Query Budget
- **NFR-PERF-01**: Cold home page load executes **≤ 5 SQL queries** total (no N+1).
- **NFR-PERF-02**: Warm home page load (cached settings + active services) executes **≤ 3 SQL queries** total.
- **NFR-PERF-03**: Projects index with 20+ projects and eager-loaded `services` + `teamMembers` executes **≤ 4 SQL queries** (constant regardless of row count).
- **NFR-PERF-04**: Zero duplicate outbound API/HTTP calls per action (Turnstile verification performs at most 1 outbound HTTP request per submission).
- **NFR-PERF-05**: All motion animations animate exclusively `transform`, `opacity`, and `clip-path` (GPU-composited; zero layout thrash). Canvas ambient light-field pauses when `document.hidden === true` or `prefers-reduced-motion: reduce`.

### 5.2 Security & OWASP Top 10:2025 Mapping
- **A01 Broken Access Control**: `ProjectVisibilitySpecification` enforces public status filtering (`completed`, `coming_soon`) at domain + repository layers; Filament enforces `strictTypography` / `strictAuthorization()` and Policies on every resource.
- **A02 Security Misconfiguration**: `SecurityHeaders` middleware enforces strict CSP with per-request nonce (`Vite::cspNonce()`), `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `Permissions-Policy`, `Cross-Origin-Opener-Policy`, and `ForceHttps` in production. Credentials are read exclusively from environment variables (`config/services.php`), never hardcoded.
- **A05 Injection**: All SQL queries use Eloquent parameter binding / Query Builder bindings — zero string concatenation or `DB::raw` with user input.
- **A07 / A10 SSRF & External Calls**: `TurnstileVerifier` validates outbound endpoint URLs through `SafeUrl` before sending HTTP requests — permitting only `http`/`https` schemes and explicitly rejecting `localhost`, loopback (`127.0.0.0/8`, `::1`), private (`10.0.0.0/8`, `172.16.0.0/12`, `192.168.0.0/16`, `fc00::/7`), link-local (`169.254.0.0/16`, `fe80::/10`), and reserved IP ranges (including DNS-resolved IPs).
- **A04 / Rate Limiting**: Inquiry submissions throttled to 5 req/min per IP+session; client JS enforces single-flight submission lock to prevent accidental double POSTs.

### 5.3 Accessibility, Responsiveness & Anti-Slop
- **NFR-A11Y-01**: WCAG 2.2 AA contrast (≥ 4.5:1 body text, ≥ 3:1 large text & UI controls), visible `:focus-visible` ring on every interactive control, skip-to-content link, keyboard-accessible pillar deck and mobile navigation drawer.
- **NFR-A11Y-02**: Full `prefers-reduced-motion: reduce` support — preloader bypassed, Lenis smooth-scroll disabled, scroll dwell switches to static stacked layout, ambient canvas renders single calm static frame.
- **NFR-RESP-01**: Verified zero horizontal overflow (`scrollWidth <= clientWidth`) at `320px`, `375px`, `414px`, `768px`, `1280px`, and `1440px` viewports using `overflow-x: clip` and `minmax(0, 1fr)` grid tracks.
- **NFR-COPY-01**: Zero banned AI buzzwords (`SKILL(2).md` / `eval.md`), zero em-dash crutches, zero fabricated client/metric claims, upright roman display headlines (no italicized display headings), eyebrow budget ≤ 1 per section.

---

## 6. Definition of Ready (DoR) & Definition of Done (DoD)

### Definition of Ready
- Every feature traces to an FR ID and a `.ui-craft/spec.md` surface block.
- Domain invariants, SQL relations, indexes, and query budgets are specified in `docs/spec/HLD-TDD-Architecture.md`.
- Design tokens are locked in `.ui-craft/tokens.md` and `resources/css/tokens.css`.

### Definition of Done
- All Unit Tests (PHP Domain + Application, JS Motion/Physics) pass with meaningful behavioral assertions (zero getter/setter filler).
- All Integration / Feature Tests (Security, Relational Integrity, Query Budget, Cache Invalidation, SSRF Protection) pass.
- All Architecture & Anti-Slop Automated Gate Tests pass.
- Playwright E2E tests pass across desktop (`1440×900`) and mobile (`320`, `375`, `414`, `768`) with zero console errors and zero failed network requests.
- Production Vite bundle (`npm run build`) builds cleanly and `public/build` stays synced.
- Self-audit passes `ponytail-review` and Hallmark v1.1.0 slop gates.

## 7. Template Catalog Addendum (Pass #5)

- **FR-07 (Catalog Archive & Filters)**: `/catalog` lists publicly visible catalog items (`published`, `coming_soon`) with category filter by active category slug; drafts are excluded. Card shows thumbnail/cover, category, title, summary, features, and status.
- **FR-08 (Catalog Detail)**: `/catalog/{slug}` shows category, status, summary, description, features, starting price (optional), related service, tech stack, cover/plate, related items, and a link to open the full-page live preview. Draft returns 404.
- **FR-09 (Full-page Preview)**: `/catalog/{slug}/preview` renders a curated Blade template preview registered in `config/catalog.php`. Preview is full-page, standalone, `noindex`, has a Back button, and never embeds iframe or raw admin HTML. Draft or missing preview returns 404.
- **FR-10 (Catalog Admin)**: Filament resources manage categories and items with role policies (admin/editor manage, admin-only delete). Preview template selection is restricted to registered config keys.
- **FR-11 (Catalog Media)**: Thumbnail uploads accept JPEG/PNG/WebP max 2 MB on public disk; seeded templates ship 16:10 JPG thumbnails in `storage/app/public/catalog/thumbnails/`.
- **FR-12 (Catalog Seed Data)**: Seeder provides 8 categories and 24 migrated templates (`saas-1` to `architecture-3`) and removes legacy sample entries idempotently.
- **NFR-CAT-01**: All 24 previews must load at desktop and mobile widths with zero page overflow, zero console errors, readable contrast, and reduced-motion fallback.
- **NFR-CAT-02**: Preview assets are self-hosted; no external CDN/Google Fonts and no iframe.
