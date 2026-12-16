# Ajocorp Agent Guidelines

## Antislop & Visual Direction

- **Antislop Mode:** `during` (session override) - apply antislop rules continuously while planning and writing code.
- **Design Read:** Reading this as: Homebase and portfolio web application for the small web development team Ajocorp and prospective clients, in a dark technical-editorial visual language derived from the Ajocorp brand mark, dial `ENERGY 2 / RHYTHM 2 / MOTION 1`.
- **Palette & Theme:** Dark ground (`#070c16` / deep navy-charcoal) with a single horizontal brand gradient across the `Ajocorp` mark and primary emphasis (`#00b4f0` cyan -> `#63d471` mint-green -> `#d4e134` lime-yellow), paired with neutral light/muted text and crisp hairline borders. Keep the gradient intentional for brand identity and hierarchy (R-01, R-29) rather than flooding every card or background.
- **Identity Motifs & Restraint:** Draw character from the `Ajocorp` geometric wordmark (`</>` code brackets inside `A`, pixel squares rising from `O`, code-line bars inside `B`), while strictly respecting antislop rules:
  - No generic AI slop filler, buzzwords, or banned cliches (R-16, anti-ai-slop).
  - No em dashes in UI copy or agent prose (R-02).
  - No fabricated statistics, fake testimonials, or unverified claims (R-17, R-18, R-36, R-38); use honest placeholders (`[REAL DATA]` or "Coming soon") when real portfolio items, team bios, or assets are not yet supplied (R-23).
  - Every interactive element must have real behavior, clear focus states, keyboard support, and WCAG AA contrast (R-25, R-26, R-32, R-39).
  - Every UI section and component must serve content needs (`C-3`), include empty/loading/error states where data is rendered (`R-27`), and have a one-line design rationale (`R-31`).

## Planned Website Scope (Ajocorp Homebase & Portfolio)

- **Home & Identity:** Landing view introducing Ajocorp as a small web development team with clear value proposition and navigation to core sections.
- **Services & Workflow:** Web development services offered by Ajocorp and a transparent step-by-step delivery workflow from discovery to deployment.
- **Portfolio Showcase:** List of projects built or in progress by Ajocorp, including stack, role, and outcomes or honest placeholders (`[REAL DATA]` / "Coming soon") where final details or assets are pending.
- **About Ajocorp & Team:** Background of the small Ajocorp team, core technical capabilities, and collaborative working style without fabricated bios or metrics.
- **Contact & Inquiries:** Clear contact channels and inquiry flow for prospective clients seeking web development work.

## Progress Tracker

### Done

- Initialized `AGENTS.md` with Ajocorp branding rules, antislop (`during` mode), and planned website scope.
- Designed database schema for `site_settings`, `services`, `projects`, `team_members`, and `inquiries` (with `site_settings` storing narrative copy and site configuration).
- Generated all 5 timestamped migration files via `php artisan make:migration` and wrote their schema definitions.
- Generated all 5 Eloquent model files (`SiteSetting`, `Service`, `Project`, `TeamMember`, `Inquiry`) via `php artisan make:model`.
- Completed `$fillable`, `$casts`, relationships, query scopes, and `SiteSetting` helper methods across all 5 Eloquent models.
- Refactored `DatabaseSeeder` into dedicated per-table seeders (`SiteSettingSeeder`, `ServiceSeeder`, `ProjectSeeder`, `TeamMemberSeeder`), called centrally via `$this->call([...])` in `DatabaseSeeder`, and verified via `php artisan migrate:fresh --seed`.
- Switched database connection to SQLite and verified `php artisan migrate:fresh --seed` against `database/database.sqlite`.
- Built routes (`routes/web.php`), `StoreInquiryRequest`, controllers (`HomeController`, `ProjectController`, `InquiryController`), and dark technical-editorial Blade views (`layouts.app`, `pages.home`, `pages.projects.index`, `pages.projects.show`, `pages.inquiries.create`).
- Added `role` column (default `'member'`) and initial seed/upsert users (`admin@ajocorp.local` as `admin`, `editor@ajocorp.local` as `editor`, hashed with `Hash::make(...)`) in `database/migrations/2026_12_15_141545_add_role_to_users_table.php`, updated `User` model with role constants, `FilamentUser` panel access (`admin` and `editor`), and role helpers, then verified via `php artisan migrate:fresh --seed`.
- Updated `Create*.php` pages across `Projects`, `Inquiries`, `Services`, `SiteSettings`, and `TeamMembers` to redirect to `index` after saving (`getRedirectUrl()`), while keeping default edit page redirect behavior on `Edit*.php` pages.
- Configured resource-level role restrictions on Filament resources (`SiteSettingResource` and `TeamMemberResource` restricted to `admin` only; `ProjectResource`, `ServiceResource`, and `InquiryResource` restrict `canDelete`/`canDeleteAny` to `admin` while allowing `editor` to view, create, and edit).

### Upcoming

- None at this stage.

## Engineering & Workflow Rules

- **Scope & Stack:** Build in Laravel (`app/`, `resources/views/`, `routes/`, `database/`, `tests/`) with Tailwind CSS v4 and Vite (`package.json`). Keep changes minimal, clean, and idiomatic (YAGNI, DRY, no file/CSS patch scripts per R-33).
- **Verification:** Run relevant tests and build checks before finishing, and verify interactive elements and mobile/desktop states (R-03, R-35).

## Git Commit Rules

Gunakan format Conventional Commits (`type: deskripsi singkat`) tanpa scope kurung saat melakukan commit:

| Type | Penggunaan |
| --- | --- |
| `feat` | Fitur baru |
| `fix` | Memperbaiki bug |
| `refactor` | Merapikan atau mengubah kode tanpa mengubah fitur |
| `docs` | Dokumentasi |
| `style` | Format kode, spasi, dll. |
| `chore` | Konfigurasi dan maintenance |
| `test` | Menambah atau memperbaiki testing |
| `perf` | Optimasi performa |

- Stage hanya file yang relevan dengan perubahan terkait dan pastikan tidak ada file rahasia atau perubahan di luar cakupan yang ikut ter-commit atau ter-push.
- Lakukan commit dan push ke remote branch terkait hanya setelah perubahan terverifikasi dan diminta atau sesuai alur kerja yang disepakati.
