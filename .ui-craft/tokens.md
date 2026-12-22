# UI Craft Token Spine — Ajocorp

All tokens are locked in `resources/css/tokens.css` and bridged into Tailwind CSS v4 via `@theme` in `resources/css/app.css`. No ad-hoc hex colors or arbitrary font families in templates.

## 1. Color Palette (OKLCH Locked)
- `--color-canvas-void`: `oklch(0.145 0.018 256)` — primary page obsidian background
- `--color-canvas-base`: `oklch(0.178 0.020 256)` — primary section band
- `--color-canvas-raised`: `oklch(0.218 0.022 256)` — inner double-bezel card core
- `--color-canvas-elevated`: `oklch(0.262 0.024 256)` — hover / elevated surface
- `--color-ink-primary`: `oklch(0.965 0.008 248)` — primary headings & copy (>15:1)
- `--color-ink-secondary`: `oklch(0.785 0.018 248)` — secondary body copy (>8.5:1)
- `--color-ink-muted`: `oklch(0.635 0.020 248)` — metadata & technical labels (>5.1:1)
- `--color-border-subtle`: `oklch(1 0 0 / 0.09)` — hairline dividers & outer rings
- `--color-border-strong`: `oklch(1 0 0 / 0.18)` — focus/hover borders
- `--color-accent-cyan`: `oklch(0.755 0.145 225)` — spectral start (`#00b4f0`)
- `--color-accent-emerald`: `oklch(0.795 0.165 145)` — spectral mid (`#63d471`)
- `--color-accent-lime`: `oklch(0.855 0.175 108)` — spectral peak (`#d4e134`)
- `--color-danger`: `oklch(0.680 0.195 24)` — validation errors
- `--color-warning`: `oklch(0.800 0.155 80)` — `coming_soon` status
- `--color-success`: `oklch(0.795 0.165 145)` — confirmation / completed status

## 2. Typography
- `--font-display`: `'Syne', sans-serif` (weights `600, 700, 800`, roman only, `letter-spacing: -0.03em`)
- `--font-sans`: `'Instrument Sans', sans-serif` (weights `400, 500, 600`)
- `--font-mono`: `'JetBrains Mono', monospace` (weights `400, 500`)
- Fluid scale: `display-xl: clamp(2.35rem, 5.4vw, 5.25rem)`, `display-lg: clamp(1.85rem, 3.6vw, 3.5rem)`, `heading-md: clamp(1.35rem, 2.2vw, 2rem)`, `body-lg: clamp(1.05rem, 1.3vw, 1.2rem)`, `body: 1rem`, `meta: 0.78rem`.

## 3. Spacing & Layout (4pt Grid)
- `4px` (`0.25rem`), `8px`, `12px`, `16px`, `24px`, `32px`, `48px`, `64px`, `96px`, `128px`.
- Section vertical rhythm: `clamp(4.5rem, 9vw, 8.5rem)`.
- Container max width: `82rem` (`1312px`) with responsive gutters `clamp(1rem, 4vw, 3rem)`.

## 4. Radius Hierarchy
- `--radius-xs`: `6px` (tags, inline code)
- `--radius-sm`: `10px` (inputs, compact chips)
- `--radius-md`: `16px` (inner bezel core)
- `--radius-lg`: `24px` (outer double-bezel shell)
- `--radius-pill`: `9999px` (Fluid Island nav, magnetic CTAs)

## 5. Lighting, Edges & Elevation
- `--edge-specular`: `inset 0 1px 0 oklch(1 0 0 / 0.10)`
- `--shadow-directional-sm`: `0 1px 2px oklch(0 0 0 / 0.35), 0 4px 12px oklch(0 0 0 / 0.25)`
- `--shadow-directional-md`: `0 2px 6px oklch(0 0 0 / 0.40), 0 12px 28px -8px oklch(0 0 0 / 0.45), 0 28px 56px -18px oklch(0.05 0.03 256 / 0.60)`
- `--shadow-spectral-glow`: `0 0 0 1px oklch(0.755 0.145 225 / 0.25), 0 18px 44px -14px oklch(0.755 0.145 225 / 0.22)`

## 6. Motion & Physics Grammar
- `--ease-in-smooth`: `cubic-bezier(0.32, 0.0, 0.67, 0.0)`
- `--ease-out-land`: `cubic-bezier(0.16, 1.0, 0.30, 1.0)` (gentle landing deceleration)
- `--ease-in-out-dwell`: `cubic-bezier(0.65, 0.0, 0.35, 1.0)`
- `--duration-micro`: `180ms`
- `--duration-ui`: `320ms`
- `--duration-reveal`: `720ms`
- `--duration-curtain`: `960ms`
