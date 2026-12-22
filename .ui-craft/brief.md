# UI Craft Brief — Ajocorp Studio Platform

## 1. Surface Kind & Core Intent
- **Surface Kind**: Engineering Studio Homebase & Case Study Portfolio (`Home`, `Projects Index`, `Project Detail`, `Scoped Inquiry`).
- **Audience**: Startup founders, operations leads, community organizers, and technical partners evaluating Ajocorp for custom Laravel applications, company/community platforms, and legacy PHP hardening.
- **One-Sentence Promise**: Ajocorp designs and engineers structured web software from relational schema to production deployment, without agency bloat.

## 2. Visual Direction & Signature Bet
- **Theme Anchor**: Obsidian Dark Studio (`#070c16` / `oklch(0.145 0.018 256)`) anchored by Ajocorp's calibrated Spectral Teal-Emerald-Lime signal gradient (`#00b4f0 → #63d471 → #d4e134`), never neon rainbow or purple AI clichés.
- **Signature Bet**: **Choreographed Architectural Calm** — combining a session-first two-stage obsidian curtain reveal (`heydaysss.com`), a Lenis + GSAP ScrollTrigger pinned workflow runway with deliberate reading pauses ("efek jeda", `every.com`), a kinetic vertical capability cycler and `01 / 04` interactive pillar deck (`300feetout.com`), tactile magnetic pill buttons and cursor-lit double-bezel surfaces (`curious.co`), and a calm damped-inertia ambient light-field (`loudsrl.com`).

## 3. Grammar & Editorial Rules (Anti-Slop)
- Active voice, concrete engineering nouns (schema, migrations, queries, response time, deployment, handover).
- Strictly banned: AI filler words (`delve`, `foster`, `leverage`, `utilize`, `facilitate`, `empower`, `streamline`, `robust`, `cutting-edge`, `paradigm shift`, `game changer`, `tapestry`, `realm`, `beacon`, `multifaceted`, `meticulous`, `intricate`, `paramount`, `transformative`, `elevate`, `embark`, `supercharge`, `harness`, `ever-evolving`).
- Zero em-dash crutches (`—`), zero fabricated statistics or fake client testimonials, zero fake browser/IDE window chrome.
- Display headlines are upright roman (`font-style: normal`), tight tracking (`-0.03em`), paired with readable `Instrument Sans` body copy (max `65ch`).

## 4. Design Variance & Craft Commitment
- `DESIGN_VARIANCE`: **7/10** — editorial asymmetric grids, deliberate negative space, sculptural double-bezel surfaces, purposeful motion that serves comprehension rather than spectacle.
- **Eyebrow Budget**: Maximum 1 short mono eyebrow per major section (`01 / CAPABILITIES`, `02 / SELECTED WORK`, etc.), never stacked badges above every card.

## 5. Accessibility & Correctness Floor
- Every interactive control implements all 8 states (`default`, `hover`, `focus-visible`, `active`, `disabled`, `loading`, `error`, `success`) where applicable.
- Minimum 44×44px touch targets on mobile controls; full keyboard support for pillar switcher, project filters, mobile menu, and inquiry form.
- Complete `prefers-reduced-motion: reduce` parity (static calm lighting, instant content visibility, no preloader lock).

## 6. Learned Constraints (Highest Precedence)
1. Strict CSP nonce (`Vite::cspNonce()`) is active on all pages — zero inline `<script>` or inline `onclick="..."` event handlers anywhere in Blade templates.
2. All public copy and CMS fields come from `SiteSetting`, `Service`, `Project`, and `TeamMember` models via single-query cached repositories; `draft` projects must never render publicly.
3. Mobile viewports `320px`, `375px`, `414px`, and `768px` must render with `scrollWidth <= clientWidth` (`overflow-x: clip` on `html, body` and `minmax(0, 1fr)` tracks).
4. Zero N+1 queries; zero duplicate outbound HTTP/API requests per action.
5. Every server-side outbound URL must pass `SafeUrl` SSRF validation (HTTP/HTTPS only; reject localhost, loopback, private, link-local, and reserved hosts/IPs).
