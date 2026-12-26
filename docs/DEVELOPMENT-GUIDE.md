# Ajocorp Development Guide

Panduan ini adalah sumber utama untuk developer atau agent yang baru clone/pull repo. Isinya merangkum state terbaru, aturan kerja, arsitektur catalog, cara menjalankan project, dan command production.

## 1. Status Terbaru

- Tanggal snapshot: 2026-12-26
- Branch: `main`
- Commit terakhir saat panduan dibuat: `830a8b9 feat: add catalog with migrated template previews`
- Working tree saat snapshot: bersih dan sinkron dengan `origin/main`
- Stack: Laravel 13, Filament 5, PHP 8.3+, Tailwind CSS v4, Vite 8, vanilla JS, GSAP, Lenis, Three.js, SQLite untuk lokal
- Verifikasi terakhir:
  - `npm run build`: sukses
  - `vendor/bin/phpunit`: 115 test, 510 assertion, semua lulus
  - `tests/Feature/CatalogTest.php`: 12 test, 129 assertion, semua lulus
  - Audit browser desktop dan mobile untuk 24 preview: status 200, tanpa error console, tanpa overflow halaman
  - Baseline JS 9/9 dan E2E 15/15 berasal dari Pass #4.10 sebelum catalog; jalankan ulang jika mengubah motion atau alur E2E

Catatan: `AGENTS.md` di root tidak ikut Git karena masuk `.gitignore`. Aturan yang perlu diketahui developer baru dipindahkan ke dokumen tracked ini dan `docs/PROTOCOL.md`.

## 2. Aturan Wajib

### Arsitektur dan kode

- Ikuti Clean Architecture yang ada:
  - `app/Domain/*` harus pure PHP, tanpa `Illuminate`, model, HTTP, atau Filament.
  - `app/Application/*` tidak boleh import `App\Http`, `App\Filament`, atau implementasi konkret `App\Infrastructure`.
  - Controller tidak boleh memanggil `Model::query()` langsung; delegasikan ke handler.
  - Semua query publik dengan relasi wajib eager-load untuk mencegah N+1.
- Gunakan `php artisan make:*` untuk file Laravel baru dan `--no-interaction`.
- Selalu gunakan curly braces untuk control structure, type hint, dan return type.
- Jangan membuat script verifikasi atau tinker jika sudah ada test yang membuktikan fitur tersebut.
- Setelah mengubah file PHP, jalankan `vendor/bin/pint --dirty --format agent`.
- Jangan menambah dependency baru tanpa persetujuan user.
- Jangan membuat file dokumentasi baru tanpa kebutuhan yang jelas. Panduan ini adalah dokumen bersama yang memang diminta untuk onboarding.

### Keamanan

- CSP production ketat:
  - Script hanya dari self dan nonce Vite.
  - Font hanya self-hosted lewat `laravel-vite-plugin` `bunny(...)`; jangan pakai Google Fonts CDN.
  - Jangan menambah CDN eksternal baru.
  - Preview template tidak boleh memakai iframe, termasuk iframe peta atau preview embed.
- Semua URL eksternal keluar wajib lewat `SafeUrl` atau validasi `http`/`https`.
- Form publik hanya menyimpan field yang tervalidasi. Jangan pernah render HTML mentah dari admin ke preview.
- Upload Filament hanya JPEG/PNG/WebP maksimal 2 MB ke disk `public`.
- Jangan commit `.env`, secret, `vendor`, `node_modules`, database SQLite, atau file log.
- Jangan melemahkan permission, approval, CSP, atau middleware keamanan.

### UI dan copy

- Situs publik saat ini memakai arah visual "Engineering Paper" di `resources/css/tokens.css`: paper/ink/obsidian dengan aksen teal `#1f7f93` dan emas `#9a7a40`.
- Admin memakai kit Filament gelap dan tetap mengikuti aturan kit di bawah.
- Catalog preview memiliki palet dan tipografi sendiri per template lewat CSS variable `--tmpl-*`.
- Jangan memakai em dash di UI copy. Gunakan hyphen, titik, atau kalimat terpisah.
- Jangan mengarang statistik, testimoni, klaim, atau portfolio palsu. Gunakan data nyata atau placeholder jujur.
- Setiap elemen interaktif harus punya perilaku nyata, focus state, dan kontras yang terbaca.
- Jangan menggunakan iframe untuk preview catalog. Preview dibuka sebagai halaman penuh lewat route preview.

### Filament admin

- File kit `resources/css/filament/admin/ajocorp.css` tidak boleh diubah.
- Perbaikan integrasi admin hanya di `resources/css/filament/admin/ajocorp-fixes.css`.
- Dashboard class/view mengikuti file kit; perubahan kompatibilitas kecil dipisahkan dan dicatat.
- Resource CRUD aplikasi boleh memakai ikon/table/form sendiri. Untuk resource baru Catalog, ikon dan policy mengikuti pola resource yang ada.

### Git

- Gunakan Conventional Commits dalam English tanpa scope dalam tanda kurung, contoh:
  - `feat: ...`
  - `fix: ...`
  - `docs: ...`
  - `chore: ...`
- Stage hanya file yang relevan. Cek `git diff --cached --name-only` sebelum commit.
- Push hanya setelah build/test relevan lulus.
- Jangan reset atau checkout paksa tanpa alasan kuat.

### Test dan verifikasi

- Jalankan test secara berurutan, jangan paralel dengan build atau test lain. Di environment ini pernah terjadi flaky saat test dijalankan bersamaan.
- Verifikasi minimum setelah perubahan:
  - PHP: `vendor/bin/phpunit` atau test spesifik
  - Frontend: `npm run build`
  - JS unit: `npm run test:js`
  - E2E jika mengubah alur halaman: `npm run test:e2e`
  - Visual: cek halaman di browser untuk desktop dan mobile, perhatikan overflow dan kontras.

## 3. Catalog yang Sudah Ada

Catalog adalah fitur baru yang terpisah dari Projects. Catalog berisi template atau starting point siap pakai, bukan studi kasus klien.

### Kategori dan template

8 kategori di `CatalogCategorySeeder`:

- SaaS: `saas-1`, `saas-2`, `saas-3`
- Restaurant: `restaurant-1`, `restaurant-2`, `restaurant-3`
- Event: `event-1`, `event-2`, `event-3`
- Membership: `membership-1`, `membership-2`, `membership-3`
- Portfolio: `portfolio-1`, `portfolio-2`, `portfolio-3`
- E-Commerce: `ecommerce-1`, `ecommerce-2`, `ecommerce-3`
- Wedding: `wedding-1`, `wedding-2`, `wedding-3`
- Architecture: `architecture-1`, `architecture-2`, `architecture-3`

24 template sumber awalnya berasal dari project Nuxt lama di `D:\Project\ajoclub\apps\web` (di luar repo ini), lalu di-port menjadi Blade, CSS, dan vanilla JS. Jangan menambahkan dependency Vue/Nuxt ke project ini.

### Struktur backend

- Migration:
  - `database/migrations/2026_12_26_091718_create_catalog_categories_table.php`
  - `database/migrations/2026_12_26_091719_create_catalog_items_table.php`
- Model: `app/Models/CatalogCategory.php`, `app/Models/CatalogItem.php`
- Domain:
  - `app/Domain/Enums/CatalogStatus.php` (`draft`, `published`, `coming_soon`)
  - `app/Domain/Specifications/CatalogVisibilitySpecification.php`
- Repository:
  - `app/Application/Contracts/CatalogCategoryRepository.php`
  - `app/Application/Contracts/CatalogItemRepository.php`
  - `app/Infrastructure/Persistence/CachingCatalogCategoryRepository.php`
  - `app/Infrastructure/Persistence/EloquentCatalogItemRepository.php`
- Handler/query:
  - `ListCatalogHandler`, `ShowCatalogHandler`, `ShowCatalogPreviewHandler`
  - `ListCatalogQuery`, `ShowCatalogQuery`
- Controller:
  - `CatalogController@index`, `CatalogController@show`
  - `CatalogPreviewController` (invokable)
- Policy:
  - `CatalogItemPolicy`, `CatalogCategoryPolicy`
  - Admin dan editor boleh view/create/edit; delete hanya admin.
- Filament:
  - `app/Filament/Resources/CatalogCategories`
  - `app/Filament/Resources/CatalogItems`
- Seeder:
  - `CatalogCategorySeeder`: upsert 8 kategori dan hapus kategori contoh lama
  - `CatalogItemSeeder`: upsert 24 item, isi `thumbnail_path`, hapus item contoh lama
  - Dipanggil dari `DatabaseSeeder`

### Route publik

- `GET /catalog` -> daftar template dengan filter kategori
- `GET /catalog/{slug}` -> detail template, tombol `Open live preview`, tech stack, fitur, related items
- `GET /catalog/{slug}/preview` -> halaman preview full-page tanpa navbar/footer situs, dengan tombol Back kiri bawah
- Status publik yang tampil adalah `published` dan `coming_soon`; `draft` mengembalikan 404 dan tidak tampil di daftar. Cek `CatalogStatus` dan `CatalogItem::PUBLIC_STATUSES` sebelum mengubah aturan.

### Thumbnail catalog

- File JPG 16:10 ada di `storage/app/public/catalog/thumbnails/{slug}.jpg`
- Path database: `catalog/thumbnails/{slug}.jpg`
- Akses publik lewat symlink `public/storage` ke `storage/app/public`
- `storage/app/public/.gitignore` sudah diubah untuk mengizinkan `catalog/thumbnails/*.jpg` ikut Git.
- Jika menambah template baru, generate screenshot 1440x900 tanpa tombol Back dan simpan di folder yang sama, lalu isi `thumbnail_path` di seeder.

### Preview runtime

- Layout: `resources/views/layouts/preview.blade.php`
- Shared component Blade: `resources/views/components/catalog/tmpl-*.blade.php`
  - `tmpl-navbar`, `tmpl-footer`, `tmpl-form`, `tmpl-cart`, `tmpl-whatsapp-fab`, `tmpl-lightbox`, `tmpl-map`, `tmpl-marquee`, `tmpl-countdown`, `tmpl-audio-toggle`, `tmpl-experience-canvas`, `tmpl-icon`
- Shared CSS: `resources/css/catalog-preview.css`
- Shared JS: `resources/js/catalog-preview.js` dengan modul di `resources/js/catalog/`
- Preview per template:
  - Blade: `resources/views/catalog/previews/{slug}.blade.php`
  - CSS: `resources/css/catalog/previews/{slug}.css`
  - JS: `resources/js/catalog/previews/{slug}.js`
- `vite.config.js` otomatis memindai file CSS/JS di folder `previews` dan memasukkannya ke input Vite.
- Setiap root preview wajib:
  - `extends('layouts.preview')`
  - push `@vite` CSS dan JS template
  - punya `data-preview-root="{slug}"`
  - menaruh CSS variable `--tmpl-*` inline di root atau elemen wrapper
- Shared JS menyediakan:
  - reveal GSAP untuk `[data-reveal]`
  - navbar mobile
  - form validasi dan WhatsApp submit
  - cart drawer via `window.AjoTemplateCart`
  - lightbox event `preview:lightbox-open`
  - countdown, audio toggle, WhatsApp FAB, canvas three.js
- Preview tidak boleh memakai iframe. Detail page tidak lagi embed iframe.

## 4. Menambah Preview Template Baru

1. Buat view Blade di `resources/views/catalog/previews/{slug}.blade.php`.
2. Buat CSS di `resources/css/catalog/previews/{slug}.css`.
3. Buat JS interaksi di `resources/js/catalog/previews/{slug}.js` jika perlu.
4. Daftarkan key di `config/catalog.php`:
   ```php
   '{slug}' => [
       'label' => 'Nama Template',
       'view' => 'catalog.previews.{slug}',
   ],
   ```
5. Tambah item di `CatalogItemSeeder` dengan `slug`, `preview_key`, kategori, ringkasan, fitur, tech stack, dan thumbnail.
6. Jalankan:
   ```bash
   php artisan db:seed --class='Database\Seeders\CatalogCategorySeeder' --force --no-interaction
   php artisan db:seed --class='Database\Seeders\CatalogItemSeeder' --force --no-interaction
   npm run build
   ```
7. Cek di `/catalog/{slug}` dan `/catalog/{slug}/preview` desktop serta mobile.

Aturan preview:

- Hanya Blade yang dikurasi developer. Admin tidak boleh upload HTML mentah.
- Jangan memakai script eksternal, CDN, atau Google Fonts.
- Form demo tidak boleh menyimpan data ke server.
- Tidak boleh ada iframe.
- Harus responsif dan menghormati `prefers-reduced-motion`.
- Kontras teks dan overflow harus dicek.

## 5. Menjalankan Project di Lokal

Dari root repo:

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

Catatan: nilai di atas contoh lokal. Jangan pakai password tersebut di production.

Jalankan server dan Vite:

```bash
php artisan serve --host=127.0.0.1 --port=8000
npm run dev
```

Atau jalankan test/build:

```bash
vendor/bin/phpunit
php artisan test --compact tests/Feature/CatalogTest.php
npm run build
npm run test:js
```

URL lokal penting:

- Public home: `http://127.0.0.1:8000`
- Catalog: `http://127.0.0.1:8000/catalog`
- Contoh preview: `http://127.0.0.1:8000/catalog/saas-1/preview`
- Admin: `http://127.0.0.1:8000/admin/login`

Akun admin lokal dibuat dari `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env` lewat `AdminUserSeeder`.

## 6. Production Deploy

Struktur hosting:

- Project Laravel: `~/ajocorp.com`
- Document root: `~/public_html`
- Symlink storage: `~/public_html/storage -> ../ajocorp.com/storage/app/public`
- `php artisan storage:link` tidak bisa dipakai karena `exec()` dinonaktifkan di hosting; gunakan `ln -s` manual jika symlink belum ada.

Urutan command production:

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
rm -f ~/ajocorp.com/public/hot ~/public_html/hot

[ -e ~/public_html/storage ] || ln -s ../ajocorp.com/storage/app/public ~/public_html/storage

php artisan optimize
```

Catatan: file font `.woff` dan `.woff2` di `public/build/assets` tidak dilacak Git. Karena itu build harus dijalankan di server, atau folder `public/build` lengkap dari lokal di-upload ke server.

Verifikasi production:

```bash
php artisan migrate:status
php artisan tinker --execute='echo App\Models\CatalogCategory::count()." categories, ".App\Models\CatalogItem::count()." items";'
curl -I https://ajocorp.com/catalog
curl -I https://ajocorp.com/catalog/saas-1/preview
curl -I https://ajocorp.com/storage/catalog/thumbnails/saas-1.jpg
```

## 7. Peta File Penting

- Public layout: `resources/views/layouts/app.blade.php`
- Public nav/footer: `resources/views/layouts/partials/nav.blade.php`, `resources/views/components/ajocorp/curtain-footer.blade.php`
- Catalog pages: `resources/views/pages/catalog/`
- Catalog cards: `resources/views/components/ajocorp/catalog-card.blade.php`
- Shared preview layout: `resources/views/layouts/preview.blade.php`
- Shared preview components: `resources/views/components/catalog/`
- Public motion JS: `resources/js/motion/`
- Shared preview JS: `resources/js/catalog-preview.js`, `resources/js/catalog/`
- Shared tokens/style: `resources/css/tokens.css`, `resources/css/app.css`, `resources/css/catalog-preview.css`
- Filament theme: `resources/css/filament/admin/theme.css`, `resources/css/filament/admin/ajocorp-fixes.css`
- Public tests: `tests/Feature/CatalogTest.php`, `tests/Feature/SecondaryPagesTest.php`, `tests/Feature/Security/*`
- Architecture tests: `tests/Architecture/*`
- Handoff: `docs/HANDOFF.md`
- Trace: `docs/TRACE-PASS3.md`
- Protocol: `docs/PROTOCOL.md`
- Spec arsitektur: `docs/spec/HLD-TDD-Architecture.md`

## 8. Setelah Selesai Mengubah Kode

1. Jalankan build/test yang relevan secara berurutan.
2. Update `docs/HANDOFF.md` dan `docs/TRACE-PASS3.md` jika ada perubahan state atau keputusan penting.
3. Commit dengan Conventional Commit tanpa scope.
4. Push ke `origin/main` setelah yakin tidak ada secret atau file di luar scope.
5. Jangan lupa deploy production jika perubahan sudah harus live.
