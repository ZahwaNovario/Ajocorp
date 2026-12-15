# Ajocorp Agent Guidelines

## Antislop & Visual Direction

- **Antislop Mode:** `during` (session override) â€” apply antislop rules continuously while planning and writing code.
- **Design Read:** Reading this as: Homebase and portfolio web application for the small web development team Ajocorp and prospective clients, in a dark technical-editorial visual language derived from the Ajocorp brand mark, dial `ENERGY 2 / RHYTHM 2 / MOTION 1`.
- **Palette & Theme:** Dark ground (`#070c16` / deep navy-charcoal) with a single horizontal brand gradient across the `Ajocorp` mark and primary emphasis (`#00b4f0` cyan -> `#63d471` mint-green -> `#d4e134` lime-yellow), paired with neutral light/muted text and crisp hairline borders. Keep the gradient intentional for brand identity and hierarchy (R-01, R-29) rather than flooding every card or background.
- **Identity Motifs & Restraint:** Draw character from the `Ajocorp` geometric wordmark (`</>` code brackets inside `A`, pixel squares rising from `O`, code-line bars inside `B`), while strictly respecting antislop rules:
  - No generic AI slop filler, buzzwords, or banned clichÃ©s (R-16, anti-ai-slop).
  - No em dashes (`â€”`) in UI copy or agent prose (R-02).
  - No fabricated statistics, fake testimonials, or unverified claims (R-17, R-18, R-36, R-38); use honest placeholders (`[REAL DATA]` or "Coming soon") when real portfolio items, team bios, or assets are not yet supplied (R-23).
  - Every interactive element must have real behavior, clear focus states, keyboard support, and WCAG AA contrast (R-25, R-26, R-32, R-39).
  - Every UI section and component must serve content needs (`C-3`), include empty/loading/error states where data is rendered (`R-27`), and have a one-line design rationale (`R-31`).

## planned Website Scope (Ajocorp Homebase & Portfolio)

- **Home & Identity:** Landing view introducing Ajocorp as a small web development team with clear value proposition and navigation to core sections.
- **Services & Workflow:** Web development services offered by Ajocorp and a transparent step-by-step delivery workflow from discovery to deployment.
- **Portfolio Showcase:** List of projects built or in progress by Ajocorp, including stack, role, and outcomes or honest placeholders (`[REAL DATA]` / "Coming soon") where final details or assets are pending.
- **About Ajocorp & Team:** Background of the small Ajocorp team, core technical capabilities, and collaborative working style without fabricated bios or metrics.
- **Contact & Inquiries:** Clear contact channels and inquiry flow for prospective clients seeking web development work.

## Engineering & Workflow Rules

- **Scope & Stack:** Build in Laravel (`app/`, `resources/views/`, `routes/`, `database/`, `tests/`) with Tailwind CSS v4 and Vite (`package.json`). Keep changes minimal, clean, and idiomatic (YAGNI, DRY, no file/CSS patch scripts per R-33).
- **Verification:** Run relevant tests and build checks before finishing, and verify interactive elements and mobile/desktop states (R-03, R-35).
