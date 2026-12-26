# AjoClub by Ajocorp

AjoClub adalah website resmi studio pengembangan web **Ajocorp** sekaligus **catalog template website siap pakai**. Website ini menampilkan profil studio, layanan, alur kerja, studi kasus project klien, informasi tim, alur inquiry, serta galeri template yang bisa dijadikan starting point project baru.

Project ini dibuat untuk kebutuhan bisnis nyata Ajocorp: menjelaskan layanan dengan bahasa yang jelas, mengumpulkan inquiry calon klien, dan menunjukkan kualitas template yang bisa dipakai ulang.

## Apa yang Ada di Dalam Project Ini

### Website publik

- **Home** (`/`): pengenalan studio, layanan, alur kerja, dan project unggulan.
- **Work / Projects** (`/projects`): daftar studi kasus project klien dengan filter layanan.
- **Project detail** (`/projects/{slug}`): penjelasan masalah, solusi, tech stack, tim, dan link project.
- **Services** (`/services`): layanan pengembangan web yang ditawarkan Ajocorp.
- **Process** (`/process`): tahapan kerja dari scope sampai handover.
- **Studio** (`/studio`): profil dan pembagian peran tim.
- **Inquiries** (`/inquiries`): form brief project dengan validasi, rate limit, dan dukungan Cloudflare Turnstile.
- **Catalog** (`/catalog`): galeri template siap pakai dengan filter kategori.
- **Catalog detail** (`/catalog/{slug}`): detail template, fitur, tech stack, harga awal opsional, dan tombol preview.
- **Live preview** (`/catalog/{slug}/preview`): halaman penuh template preview di dalam situs.

### Catalog template

Catalog berisi **24 template** dalam **8 kategori**:

- SaaS
- Restaurant
- Event
- Membership
- Portfolio
- E-Commerce
- Wedding
- Architecture

Setiap template punya preview full-page berbasis Blade dengan CSS dan vanilla JavaScript sendiri. Preview awalnya dimigrasikan dari project Nuxt lama Ajocorp, lalu di-port ke stack Laravel tanpa menambahkan runtime Vue/Nuxt.

Template preview dilengkapi interaksi demo seperti filter, form WhatsApp, cart, countdown, lightbox, audio toggle, dan canvas 3D, tergantung jenis template. Semua data demo bersifat lokal dan tidak menyimpan data ke server.

### Admin panel

Panel admin menggunakan **Filament 5** untuk mengelola:

- Projects
- Services
- Team Members
- Site Settings
- Inquiries
- Catalog Items
- Catalog Categories

Admin dan editor bisa mengelola konten sesuai policy. Hapus data dibatasi untuk admin. Form inquiry juga terhubung ke notifikasi panel admin.

## Stack Teknologi

- **Backend:** Laravel 13, PHP 8.3+
- **Admin panel:** Filament 5
- **Frontend:** Blade, Tailwind CSS v4, Vite 8, vanilla JavaScript
- **Motion:** GSAP, Lenis, Three.js
- **Database:** SQLite untuk lokal, migrasi kompatibel dengan database server
- **Testing:** PHPUnit, Node test runner, Playwright untuk audit visual lokal
- **Fonts:** self-hosted via Vite/Bunny, tanpa Google Fonts CDN

## Arsitektur Singkat

Project memakai pragmatik Clean Architecture:

```text
app/
├── Domain/          enum, value object, specification, state machine
├── Application/     command, query, handler, contract, DTO
├── Infrastructure/  repository Eloquent/cache, observer, gateway
├── Http/            controller dan request validation
├── Filament/        resource dan page admin panel
├── Models/          model Eloquent
├── Policies/        aturan akses per resource
└── Support/         helper presentasi/admin
```

Aturan utama:

- Domain pure PHP tanpa dependency Laravel.
- Controller tidak mengakses Eloquent langsung, tetapi lewat handler.
- Query publik dengan relasi wajib eager-load.
- Preview template adalah Blade curated dari developer, bukan upload HTML mentah dari admin.
- CSP production ketat dan semua font/aset di-host sendiri.

## Struktur Singkat

```text
app/                                   kode aplikasi Laravel
config/catalog.php                     registry preview template catalog
database/migrations/                   skema database
database/seeders/                      data awal services, projects, team, catalog
resources/views/pages/                 halaman publik
resources/views/catalog/previews/      24 preview template Blade
resources/views/components/catalog/    komponen preview bersama
resources/css/catalog/previews/        CSS per template preview
resources/js/catalog/previews/         JS interaksi per template preview
resources/js/motion/                   motion situs publik
storage/app/public/catalog/thumbnails/ thumbnail 24 template
tests/                                 PHPUnit, architecture, security tests
docs/                                  panduan, handoff, spec, dan trace
```

## Dokumentasi

Baca dokumen berikut sebelum mulai coding:

- [docs/DEVELOPMENT-GUIDE.md](docs/DEVELOPMENT-GUIDE.md): state terbaru, rules, arsitektur catalog, cara menambah preview, setup lokal, dan command production.
- [docs/PROTOCOL.md](docs/PROTOCOL.md): aturan wajib sesi, verifikasi, dan handoff.
- [docs/HANDOFF.md](docs/HANDOFF.md): ringkasan state dan riwayat perubahan.
- [docs/TRACE-PASS3.md](docs/TRACE-PASS3.md): kronologis keputusan dan bug fix.
- [docs/spec/HLD-TDD-Architecture.md](docs/spec/HLD-TDD-Architecture.md): arsitektur, bounded context, dan ADR.
- [docs/spec/PRD-SRS-Ajocorp-Redesign.md](docs/spec/PRD-SRS-Ajocorp-Redesign.md): requirement produk.

## Menjalankan di Lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
php artisan storage:link
```

Isi `.env` lokal minimal:

```env
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
ADMIN_EMAIL=admin@ajocorp.local
ADMIN_PASSWORD=password
```

Jalankan:

```bash
php artisan serve --host=127.0.0.1 --port=8000
npm run dev
```

URL lokal:

- Home: http://127.0.0.1:8000
- Catalog: http://127.0.0.1:8000/catalog
- Admin: http://127.0.0.1:8000/admin/login

## Verifikasi

```bash
npm run build
npm run test:js
vendor/bin/phpunit
php artisan test --compact tests/Feature/CatalogTest.php
```

Jalankan test secara berurutan, jangan paralel dengan build atau test lain.

Command production tidak ditulis di README ini. Lihat [docs/DEVELOPMENT-GUIDE.md](docs/DEVELOPMENT-GUIDE.md) bagian 6.
