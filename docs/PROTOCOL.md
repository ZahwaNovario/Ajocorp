# Ajocorp - Mandatory Handoff & Memory Protocol

> Protokol ini wajib untuk setiap sesi yang mengubah kode, aset, atau dokumen. Tujuan: sesi berikutnya dan developer baru bisa melanjutkan tanpa membaca ulang seluruh riwayat.

## Kapan protokol dijalankan

- Setiap sesi yang mengubah kode, aset, atau dokumen, sebelum sesi berakhir atau sebelum compact.
- Sesi read-only atau pertanyaan singkat: cukup laporkan, tidak perlu menulis memori.

## Langkah 0 - orientasi awal

1. Baca `docs/DEVELOPMENT-GUIDE.md` untuk aturan kerja, arsitektur catalog, setup lokal, dan command production terbaru.
2. Baca bagian teratas `docs/HANDOFF.md` dan bagian terbaru `docs/TRACE-PASS3.md`.
3. Jalankan `git status --short` dan `git log --oneline -3` untuk cek state nyata.
4. Jika butuh konteks keputusan lama, baca `docs/TRACE-PASS3.md` dan `docs/HANDOFF.md` sebelum mencari file lain.
5. `AGENTS.md` lokal tidak ikut Git. Aturan bersama yang wajib diikuti ada di `docs/DEVELOPMENT-GUIDE.md` dan dokumen ini.

## Langkah 1 - kerja

- Baca file sebelum mengedit.
- Ikuti guardrail arsitektur, keamanan, copy, dan admin di `docs/DEVELOPMENT-GUIDE.md`.
- Gunakan skill yang relevan untuk tugas UI, keamanan, database, atau testing.
- Jangan menambah dependency atau membuat script verifikasi baru tanpa kebutuhan jelas.

## Langkah 2 - jejak wajib sebelum selesai

| Artefak | Lokasi | Isi |
|---|---|---|
| Handoff | `docs/HANDOFF.md` | State terkini: selesai, file kunci, guardrail, verifikasi, risiko. Tambah bagian pass baru di atas; jangan hapus sejarah. |
| Trace | `docs/TRACE-PASS3.md` | Kronologis: input, keputusan desain, bug dan akar masalah, angka verifikasi, open risks. |
| Panduan bersama | `docs/DEVELOPMENT-GUIDE.md` | Update jika aturan, arsitektur, setup, atau command production berubah. |
| Rencana | `docs/PLAN-PASS3.md` | Checklist lama Pass #3; tidak wajib diubah untuk pass baru. |

Opsional jika environment mendukung Memorix: simpan fakta durable yang tidak terbaca dari kode. Jangan simpan secret, output rutin, atau isi file.

## Langkah 3 - verifikasi wajib

Jalankan test secara berurutan, jangan paralel dengan build atau test lain. Urutan yang disarankan:

```bash
npm run build
npm run test:js
vendor/bin/phpunit
E2E_BASE_URL=http://127.0.0.1:8000 npm run test:e2e
node scripts/visual-audit.mjs http://127.0.0.1:8000
```

Command PHPUnit yang benar di lokal tanpa Docker adalah `vendor/bin/phpunit` atau `php artisan test --compact`. Untuk test catalog spesifik:

```bash
php artisan test --compact tests/Feature/CatalogTest.php
```

Baseline terakhir (2026-12-26, setelah catalog):

- `npm run build` hijau
- PHPUnit 115 test / 510 assertion lulus
- `CatalogTest` 12 test / 129 assertion lulus
- Audit browser 24 preview desktop dan mobile: 200, tanpa error console, tanpa overflow halaman
- Baseline JS 9/9 dan E2E 15/15 berasal dari Pass #4.10 dan perlu dijalankan ulang jika mengubah motion atau alur E2E

Catatan flaky: pernah terjadi PHPUnit 1 failure dan E2E 2 failure saat test dijalankan bersamaan dengan build/test lain. Jalankan berurutan.

## Langkah 4 - laporan akhir

- Apa yang berubah dan file kunci.
- Hasil verifikasi nyata.
- Risiko, limitasi, dan hal yang sengaja dilewati.
- Status commit/push.

## Fakta penting proyek (jangan dilanggar)

- **Catalog**: lihat `docs/DEVELOPMENT-GUIDE.md` bagian 3 dan 4. Preview adalah Blade curated, bukan upload HTML admin, tanpa iframe, tanpa CDN eksternal. Key preview wajib terdaftar di `config/catalog.php`.
- **Admin**: kit `resources/css/filament/admin/ajocorp.css` tidak boleh diubah. Perbaikan integrasi hanya di `ajocorp-fixes.css`. Dashboard class/view mengikuti kit. Resource CRUD aplikasi termasuk Catalog Items dan Catalog Categories dikelola lewat policy.
- **Publik**: arah visual aktual memakai `resources/css/tokens.css` (Engineering Paper: paper/ink/obsidian, teal `#1f7f93`, emas `#9a7a40`). Catalog preview memakai palet per template lewat `--tmpl-*`. Jangan memakai em dash di UI copy.
- **Keamanan**: CSP strict dengan nonce Vite, font self-hosted via Vite/Bunny, tanpa Google Fonts atau CDN, URL eksternal wajib http/https lewat `SafeUrl`, inquiry hardening tetap berlaku.
- **Testing**: `phpunit.xml` override `<server>` jangan dihapus. Jalankan `vendor/bin/pint --dirty --format agent` setelah mengubah PHP.
- **Build**: `public/build` di-commit kecuali file font `.woff`/`.woff2` yang di-ignore. Jalankan `npm run build` sebelum push; production perlu build di server atau upload folder build lengkap.
- **Thumbnail**: file ada di `storage/app/public/catalog/thumbnails/` dan diizinkan di `storage/app/public/.gitignore`. Jangan hapus folder ini saat deploy.
- **Git**: repo `https://github.com/ZahwaNovario/Ajocorp`, branch `main`. Commit memakai Conventional Commits tanpa scope. Jangan reset/checkout paksa.
