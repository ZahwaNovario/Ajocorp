# HLD, TDD & ADR — Ajocorp Platform Architecture

- **Document ID**: `SPEC-AJO-HLD-TDD-002`
- **Version**: `2.0.0`
- **Date**: 2026-12-20
- **Architecture Style**: Pragmatic Clean Architecture + Domain-Driven Design (DDD) on Laravel 13 / Filament 5

---

## 1. Architectural Principles & Dependency Rule

Ajocorp follows a pragmatic 4-layer Clean Architecture tailored to a focused studio Laravel codebase (avoiding empty ceremonial indirection while enforcing strict inward dependencies):

```text
┌─────────────────────────────────────────────────────────────────────────┐
│  Presentation / Interfaces Layer                                        │
│  app/Http/Controllers (thin) · app/Http/Requests · app/Filament         │
│  resources/views (Blade + Ajocorp UI Kit) · resources/js (Motion/Physics│
├─────────────────────────────────────────────────────────────────────────┤
│  Application Layer (Use Cases / CQRS-Lite)                              │
│  app/Application/Queries · app/Application/Commands · app/Application/DTO│
├─────────────────────────────────────────────────────────────────────────┤
│  Infrastructure Layer (Laravel / Eloquent / Cache / HTTP)               │
│  app/Infrastructure/Persistence · app/Infrastructure/Cache              │
│  app/Infrastructure/External · app/Models                               │
├─────────────────────────────────────────────────────────────────────────┤
│  Domain Layer (Pure PHP — ZERO Illuminate/HTTP/Eloquent Dependencies)   │
│  app/Domain/ValueObjects · app/Domain/Enums · app/Domain/Specifications │
│  app/Domain/Contracts · app/Domain/Exceptions · app/Domain/StateMachines│
└─────────────────────────────────────────────────────────────────────────┘
```

### Enforced Dependency Invariants (Verified by `tests/Architecture/CleanArchitectureTest.php`)
1. `App\Domain\*` MUST NOT import `Illuminate\*`, `App\Models\*`, `App\Filament\*`, or `App\Http\*`.
2. `App\Application\*` MUST NOT import `App\Http\*`, `App\Filament\*`, or concrete `App\Infrastructure\*` classes (only `App\Domain\*` contracts and read/write models/DTOs).
3. `App\Http\Controllers\*` MUST NOT call `App\Models\*::query()` directly; controllers delegate exclusively to Application Query/Command Handlers.
4. Every public-facing query with relations MUST eager-load relations to guarantee constant SQL query counts (zero N+1).

---

## 2. DDD Bounded Contexts & Ubiquitous Language

| Bounded Context | Core Concepts | Key Invariants |
| :--- | :--- | :--- |
| **Showcase Catalog** (`Showcase`) | `Project`, `Service`, `TeamMember`, `Slug`, `SortOrder`, `ProjectStatus`, `ProjectVisibilitySpecification` | Only `ProjectStatus::Completed` and `ProjectStatus::ComingSoon` are publicly visible; `Draft` is never exposed on public routes. Slugs are lowercase kebab-case (`^[a-z0-9]+(?:-[a-z0-9]+)*$`). |
| **Client Intake** (`Inquiry`) | `Inquiry`, `InquiryStatus`, `InquiryStatusTransition`, `WhatsAppNumber`, `SafeUrl` | New guest inquiries always enter as `InquiryStatus::New`. Status transitions follow a directed workflow (`new -> reviewed -> contacted -> closed`, with controlled reopen `closed -> reviewed`). Outbound URLs reject non-HTTP(S) and private/local hosts. |
| **Studio Identity** (`Studio`) | `SiteSetting`, `SettingGroup`, `SiteSettingsSnapshot` | Settings belong to canonical groups (`identity`, `hero`, `about`, `workflow`, `contact`, `general`). Cached read-through snapshot invalidates atomically on write/delete. |

---

## 3. Relational Database Design (ERD & Indexes)

### 3.1 Entity Relationship Diagram

```text
services (1) ◄────── (0..*) inquiries
   ▲  ▲
   │  │ (M:N via project_service)
   │  └──────────────────────► projects (1) ◄───────► (M:N via project_team_member) team_members
```

### 3.2 New Migration: `2026_12_20_000001_add_relational_integrity_and_indexes.php`
1. **Pivot Table `project_service`**:
   - `id` primary key
   - `project_id` FK → `projects.id` (`cascadeOnDelete`)
   - `service_id` FK → `services.id` (`cascadeOnDelete`)
   - `sort_order` unsignedSmallInteger default `0`
   - `timestamps`
   - `UNIQUE (project_id, service_id)` + `INDEX (service_id, project_id)`
2. **Pivot Table `project_team_member`**:
   - `id` primary key
   - `project_id` FK → `projects.id` (`cascadeOnDelete`)
   - `team_member_id` FK → `team_members.id` (`cascadeOnDelete`)
   - `role_on_project` nullable string(80)
   - `sort_order` unsignedSmallInteger default `0`
   - `timestamps`
   - `UNIQUE (project_id, team_member_id)` + `INDEX (team_member_id, project_id)`
3. **Foreign Key Hardening on `inquiries`**:
   - Replaces loose unsignedBigInteger `service_id` with explicit FK `inquiries_service_id_foreign` referencing `services.id` (`nullOnDelete`), preserving existing SQLite/MySQL compatibility cleanly via schema rebuild on SQLite if needed.
4. **Composite Query Indexes**:
   - `projects`: `INDEX projects_public_catalog_idx (status, is_featured, sort_order)`
   - `services`: `INDEX services_active_order_idx (is_active, sort_order)`
   - `inquiries`: `INDEX inquiries_status_created_idx (status, created_at)`
   - `team_members`: `INDEX team_members_order_idx (sort_order, id)`

---

## 4. Query Budget, Caching & Zero Redundant Calls

### 4.1 Read-Through Caching (`CachingSiteSettingRepository`)
- **Cache Key**: `ajocorp.site_settings.all` (TTL: 3600s)
- **Cache Key**: `ajocorp.services.active` (TTL: 3600s)
- **Automatic Invalidation**: `SiteSettingObserver` (`saved`, `deleted`) and `ServiceObserver` (`saved`, `deleted`) flush their respective cache keys immediately, plus `SiteSetting::flushCache()` / `Service::flushCache()` static helpers for explicit resets in tests or bulk operations.
- **Single-Flight Request Guard**: `TurnstileVerifier` validates endpoint host via `SafeUrl::assertSafeExternalUrl()` before issuing exactly ONE HTTP `POST` with explicit connect timeout (3s) and request timeout (5s), zero retries on 4xx client errors, preventing duplicate outbound API calls.

### 4.2 Query Count Targets
- `GET /`: Cold ≤ 5 queries; Warm ≤ 3 queries.
- `GET /projects`: ≤ 4 queries regardless of project count (eager-loads `services`, `teamMembers`).
- `GET /projects/{slug}`: ≤ 4 queries.
- `GET /inquiries/create`: Warm ≤ 1 query (cached active services + cached settings).
- `POST /inquiries`: ≤ 4 queries (active service existence check + single `INSERT`).

---

## 5. Frontend Motion, Physics & Material Architecture

### 5.1 Motion & Physics Math (`resources/js/motion/physics.js`)
Pure, deterministic, unit-testable functions (zero DOM dependency so `node --test` verifies physics directly):

1. **Damped Harmonic Spring (`stepSpring`)**:
   - Semi-implicit Euler integration with sub-stepping (`dt <= 1/120s` cap) for numerical stability across 60Hz, 120Hz, and 144Hz monitors:
     $$a = \frac{-k(x - x_{\text{target}}) - c v}{m}$$
   - Default tactile profiles:
     - `snappy` (buttons, cursor pills): `stiffness: 320, damping: 28, mass: 1.0`
     - `ambient` (light-field & pointer inertia): `stiffness: 45, damping: 18, mass: 1.4`
     - `gentle` (card tilt/magnetic settle): `stiffness: 180, damping: 26, mass: 1.1`
2. **Dwell Plateau Progress Curve (`computeDwellProgress`)** — inspired by `every.com`:
   - Maps raw scroll progress $p \in [0, 1]$ across $N$ narrative stages into explicit **transition ramps** and **dwell plateaus ("efek jeda")**, returning `{ activeIndex, localProgress, plateauProgress, isDwelling }`.
   - Each stage holds steadily during its dwell window (e.g., 42% of its segment) so the visitor can read architectural steps comfortably without abrupt scroll-jacking.
3. **Sequential Stagger Schedule (`computeStaggerSchedule`)**:
   - Generates bounded incremental reveal offsets (`baseDelay + index * step`, capped at `maxTotalDelay`) so elements arrive sequentially like a choreographed sequence rather than popping in simultaneously like a slideshow.
4. **Ease Grammar**:
   - Entrance (`--ease-out-expo`, `--ease-out-quint`): smooth start, gentle decelerating landing ("ease in halus, ease out mendarat pelan").
   - Exit (`--ease-in-cubic`): quick crisp departure without lingering.

### 5.2 Surface, Material & Lighting System (`resources/css/tokens.css` + `app.css`)
- **Locked OKLCH Obsidian + Spectral Palette**:
  - `--surface-void`: `oklch(0.145 0.018 256)` (`#070c16`)
  - `--surface-base`: `oklch(0.178 0.020 256)`
  - `--surface-raised`: `oklch(0.218 0.022 256)`
  - `--surface-elevated`: `oklch(0.262 0.024 256)`
  - `--ink-primary`: `oklch(0.965 0.008 248)` (contrast > 15:1)
  - `--ink-secondary`: `oklch(0.775 0.018 248)` (contrast > 8.5:1)
  - `--ink-muted`: `oklch(0.620 0.020 248)` (contrast > 5.0:1 on `--surface-void`)
  - `--accent-cyan`: `oklch(0.755 0.145 225)` (`#00b4f0` anchor)
  - `--accent-emerald`: `oklch(0.795 0.165 145)` (`#63d471` anchor)
  - `--accent-lime`: `oklch(0.855 0.175 108)` (`#d4e134` anchor)
- **Double-Bezel Material Architecture**: Outer shell (`1px` subtle translucent ring, `p-1.5`, `rounded-3xl`) cradling an inner core (`inset 0 1px 0 oklch(1 0 0 / 0.08)`, directional triple-layer elevation shadow inspired by `every.com`).
- **Typography**:
  - Display: `Syne` (weights 600, 700, 800 — upright roman ONLY, zero italicized headlines)
  - Body: `Instrument Sans` (weights 400, 500, 600)
  - Mono / Technical indices: `JetBrains Mono` (weights 400, 500)
  - Self-hosted via `laravel-vite-plugin` `bunny(...)` — zero Google Fonts CDN dependency, zero Inter/Roboto/Arial/Space Grotesk.

---

## 6. Architectural Decision Records (ADRs)

### ADR-001: Pragmatic Clean Architecture + DDD inside Laravel
- **Decision**: Keep Eloquent models in `app/Models/` for Filament 5 native compatibility, isolate pure business rules (Value Objects, Enums, Specifications, State Transitions, Contracts) in `app/Domain/`, orchestrate use cases in `app/Application/`, and place Eloquent/Cached/HTTP implementations in `app/Infrastructure/`.
- **Rationale**: Delivers genuine DDD invariants and testable pure-PHP domain logic without fighting Filament's Eloquent integration or creating bloated duplicate entity-mapper boilerplate (`ponytail` lean discipline).

### ADR-002: GSAP + Lenis + Pure JS Spring Engine over Heavy 3D Frameworks
- **Decision**: Use `gsap` + `ScrollTrigger` + `lenis` + custom pure-JS spring physics (`resources/js/motion/physics.js`) and throttled 2D canvas light-field rather than bundling Three.js (600KB+).
- **Rationale**: Achieves the tactile lighting, scroll-pause choreography, preloader curtain, and magnetic spring feel of `300feetout`, `every`, `heydaysss`, `curious`, and `loudsrl` while staying under ~45KB gzipped JS total and maintaining 60fps on mobile devices.

### ADR-003: Reusable Blade UI Kit (`resources/views/components/ajocorp/`)
- **Decision**: Build cohesive anonymous Blade components (`island-button`, `section-header`, `bezel-card`, `project-card`, `pillar-deck`, `curtain-footer`, `status-badge`) paired with `@phosphor-icons/core` thin SVG icons.
- **Rationale**: Zero runtime JS framework overhead, full SEO/SSR, strict CSP compatibility, consistent 8-state interactive grammar, and easy maintenance.

### ADR-004: Automated Architecture, Query-Budget & Anti-Slop Gates in CI/PHPUnit
- **Decision**: Encode Clean Architecture rules, SQL query budgets, SSRF protections, and editorial anti-slop rules as executable PHPUnit tests (`tests/Architecture/` and `tests/Feature/`).
- **Rationale**: Prevents regressions automatically rather than relying on manual review memory.

## 7. Template Catalog (Pass #5)

The Template Catalog is separate from the client Projects showcase. It manages ready-made website templates and full-page live previews.

### Bounded context

| Context | Models / Concepts | Invariants |
| :--- | :--- | :--- |
| **Template Catalog** (`Catalog`) | `CatalogCategory`, `CatalogItem`, `CatalogStatus`, `CatalogVisibilitySpecification`, `preview_key` | Public statuses are `published` and `coming_soon`; `draft` returns 404. Preview view comes from `config/catalog.php` and must exist on disk. No raw HTML upload from admin. |

### Schema

- `catalog_categories`: `id`, `name`, `slug` unique, `description` nullable, `sort_order`, `is_active`, timestamps; index `(is_active, sort_order)`.
- `catalog_items`: `id`, `catalog_category_id` nullable FK (`nullOnDelete`), `service_id` nullable FK (`nullOnDelete`), `title`, `slug` unique, `summary`, `description` nullable, `features` JSON, `tech_stack` JSON, `starting_price` nullable, `demo_url` nullable, `thumbnail_path` nullable, `preview_key` nullable, `status` default `draft`, `is_featured`, `sort_order`, timestamps; indexes on public category/featured queries.

### Application flow

- `CatalogController@index` uses `ListCatalogHandler`: cached active categories + public items, optional validated category slug.
- `CatalogController@show` uses `ShowCatalogHandler`: checks visibility, eager-loads category/service, returns related public items.
- `CatalogPreviewController` uses `ShowCatalogPreviewHandler`: checks visibility and registered view, renders standalone `catalog.previews.{key}` Blade with `X-Robots-Tag: noindex, nofollow`.
- `CatalogCategoryRepository` is cached and invalidated by `CatalogCategoryObserver`; `CatalogItemRepository` uses eager-loading and public scopes.

### Preview architecture

- Layout: `resources/views/layouts/preview.blade.php` loads shared preview CSS/JS, yields per-template Vite stacks, and renders a fixed bottom-left Back button.
- Shared components: `resources/views/components/catalog/tmpl-*.blade.php`.
- Shared runtime: `resources/css/catalog-preview.css`, `resources/js/catalog-preview.js`, modules under `resources/js/catalog/`. Uses GSAP ScrollTrigger reveals, Three.js canvas presets, cart/localStorage API, lightbox, form validation, countdown, audio toggle, WhatsApp FAB.
- Per template: `resources/views/catalog/previews/{slug}.blade.php`, `resources/css/catalog/previews/{slug}.css`, `resources/js/catalog/previews/{slug}.js`.
- Vite config scans preview folders; fonts are self-hosted via `laravel-vite-plugin` Bunny provider. No remote CDN, no iframe, CSP nonce preserved.
- Thumbnails: `storage/app/public/catalog/thumbnails/{slug}.jpg`; tracked with explicit allowlist in `storage/app/public/.gitignore`; served through `public/storage` symlink.

### ADR-005: Curated Blade Previews over Admin HTML Upload or Iframe

- **Decision**: Each catalog preview is a developer-authored Blade view with its own CSS/JS bundled by Vite. Admin selects a registered `preview_key` from a validated dropdown; the preview opens as a full page.
- **Rationale**: Keeps strict CSP, removes same-origin iframe risk, avoids stored-XSS from raw admin HTML, and keeps previews reviewable/rollbackable through Git.
- **Consequence**: New templates require code deployment plus one preview key registration. Raw HTML/JS upload is intentionally unsupported.

### ADR-006: Three.js Used Only for Catalog Preview Canvas

- **Decision**: The public site shell uses the lightweight GSAP/Lenis/canvas motion system; the 12 catalog previews that need 3D use the existing `three` dependency through the shared preview canvas component. Three.js is lazy-loaded only on preview pages.
- **Rationale**: Preserves template fidelity without increasing the public site's initial JS payload.
