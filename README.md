# AjoClub / Ajocorp

Website studio web Ajocorp dan catalog template siap pakai. Aplikasi ini dibangun dengan Laravel 13, Filament 5, Tailwind CSS v4, Vite, dan vanilla JavaScript.

## Dokumentasi Penting

Baca dokumen ini sebelum mulai coding:

- [docs/DEVELOPMENT-GUIDE.md](docs/DEVELOPMENT-GUIDE.md) - state terbaru, aturan kerja, arsitektur catalog, cara menambah preview, setup lokal, dan command production.
- [docs/PROTOCOL.md](docs/PROTOCOL.md) - protokol handoff, verifikasi, dan aturan wajib.
- [docs/HANDOFF.md](docs/HANDOFF.md) - state terkini dan riwayat pass.
- [docs/TRACE-PASS3.md](docs/TRACE-PASS3.md) - kronologis keputusan dan bug fix.
- [docs/spec/HLD-TDD-Architecture.md](docs/spec/HLD-TDD-Architecture.md) - arsitektur dan ADR.
- [docs/spec/PRD-SRS-Ajocorp-Redesign.md](docs/spec/PRD-SRS-Ajocorp-Redesign.md) - kebutuhan produk.

## Ringkasan Fitur

- Public site: Home, Work/Projects, Services, Process, Studio, Inquiries.
- Catalog: `/catalog`, `/catalog/{slug}`, `/catalog/{slug}/preview`.
- 24 template preview full-page hasil migrasi Nuxt ke Blade + CSS + vanilla JS.
- Admin panel Filament untuk Projects, Services, Team Members, Site Settings, Inquiries, Catalog Items, dan Catalog Categories.
- Inquiry form dengan validasi, rate limit, Turnstile opsional, dan penyimpanan server-side.

## Menjalankan Lokal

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

## Production

Command deploy lengkap ada di [docs/DEVELOPMENT-GUIDE.md](docs/DEVELOPMENT-GUIDE.md) bagian 6. Ringkasnya:

```bash
cd ~/ajocorp.com
git pull origin main
composer install --no-dev --optimize-autoloader --no-interaction
php artisan optimize:clear
php artisan migrate --force --no-interaction
php artisan db:seed --class='Database\Seeders\CatalogCategorySeeder' --force --no-interaction
php artisan db:seed --class='Database\Seeders\CatalogItemSeeder' --force --no-interaction
npm ci --include=dev --no-audit --no-fund
npm run build
rm -rf ~/public_html/build
cp -a ~/ajocorp.com/public/build ~/public_html/build
[ -e ~/public_html/storage ] || ln -s ../ajocorp.com/storage/app/public ~/public_html/storage
php artisan optimize
```

Catatan: file font `.woff`/`.woff2` tidak dilacak Git, jadi build harus dijalankan di server atau upload folder `public/build` lengkap.
