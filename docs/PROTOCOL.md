# Ajocorp — Mandatory Handoff & Memory Protocol

> Protokol ini wajib untuk setiap sesi. Versi ringkas ada di `AGENTS.md`. Tujuan: sesi berikutnya bisa melanjutkan tanpa membaca ulang seluruh riwayat, dan tidak ada keputusan yang hilang saat compact.

## Kapan protokol dijalankan
- **Setiap sesi yang mengubah kode/aset/dokumen**, sebelum sesi berakhir atau sebelum compact.
- Sesi read-only/pertanyaan singkat: cukup laporkan, tidak perlu menulis memori.

## Langkah 0 — orientasi (awal sesi)
1. Baca `docs/HANDOFF.md` (bagian teratas = state terbaru) dan `docs/TRACE-PASS3.md` (bagian teratas = pass terbaru).
2. `git status --short` → cek perubahan lokal. Repo sudah di-commit & di-push ke `origin/main` (commit terakhir `07fef08`, 2026-12-23); jangan pernah reset/checkout paksa. Worktree detached HEAD: push dengan `git push origin HEAD:main`.
3. Bila butuh konteks keputusan lama: `memorix search "ajocorp <topik>"` atau `memorix recent --limit 20`.

## Langkah 1 — kerja
- Ikuti `AGENTS.md` (guardrail). Baca file sebelum mengedit. Gunakan skill yang cocok bila tugas menyentuh UI/QA.
- Setelah perubahan: verifikasi dengan perintah nyata (lihat Langkah 3).

## Langkah 2 — jejak (wajib sebelum selesai)
| Artefak | Lokasi | Isi |
|---|---|---|
| Handoff | `docs/HANDOFF.md` | State terkini: selesai, file kunci, guardrail, verifikasi, risiko. Tambah bagian pass baru di atas `# (Pass #1/#2 history...)`; jangan hapus sejarah. |
| Trace | `docs/TRACE-PASS3.md` (atau `TRACE-PASS4.md` untuk pass baru) | Kronologis: input yang dibaca, keputusan desain, bug + akar masalah, angka verifikasi, open risks. |
| Rencana | `docs/PLAN-PASS3.md` | Checklist; centang item saat selesai. |
| Memori | Memorix (`memorix remember` / `memorix handoff send`) | Fakta durable yang tidak terbaca dari kode: worktree, keputusan desain, gotcha environment, preferensi user. |

### Format memori Memorix
- `memorix remember "<fakta singkat, spesifik, sebut path>"` — satu fakta per panggilan.
- Simpan hanya: keputusan arsitektur/desain, bug fix non-obvious, gotcha environment, preferensi user, status yang tidak terlihat di kode.
- Jangan simpan: output perintah rutin, isi file, secret, log mentah.
- Akhiri dengan `memorix handoff send --fromAgentId <id> --summary "..." --context "..." --filesModified "a,b,c" --concepts "ajocorp,..."`.

## Langkah 3 — verifikasi (wajib, tempel output nyata)
```powershell
npm run build
npm run test:js
docker run --rm -v "C:\Users\warma\.zcode\worktrees\cded\Ajocorp:/app" -v ajocorp_vendor:/app/vendor -w /app ajocorp-php84-test:local ./vendor/bin/phpunit
$env:E2E_BASE_URL="http://127.0.0.1:8000"; npm run test:e2e
node scripts/visual-audit.mjs http://localhost:8000    # screenshot ke storage/app/visual-audit/
node scripts/admin-audit.mjs http://localhost:8000
```
Baseline terakhir (2026-12-23): build hijau; JS 9; PHPUnit 103 test / 369 assertion; E2E 15 pass (termasuk tests/e2e/ajocorp-motion.spec.mjs). Jalankan test berurutan, jangan paralel dengan build/test lain (Pernah flaky: PHPUnit 1 failure + E2E 2 failure saat jalan bareng; run tunggal hijau).

## Langkah 4 — laporan akhir
- Apa yang berubah (file kunci), hasil verifikasi (angka), risiko/limit, apa yang sengaja dilewati, dan status commit.
- Jangan mengklaim selesai tanpa output perintah yang mendukung.

## Fakta penting proyek (jangan dilanggar)
- **Admin**: kit `C:\Users\warma\Downloads\ajocorp-admin\ajocorp-filament` dipakai mentah. `ajocorp.css` tidak diubah. Perbaikan integrasi hanya di `resources/css/filament/admin/ajocorp-fixes.css`. Dashboard class/view = file kit (diff kompatibilitas kecil: Rp, status label/slug). Kit tidak punya resource CRUD — ikon/table/form adalah milik app, biarkan `OutlinedRectangleStack`.
- **Publik**: "Engineering Paper" — paper/ink/obsidian + aksen teal `#1f7f93` / emas `#9a7a40`. Logo `public/brand/ajoclub-logo.png`. Nav: `resources/views/layouts/partials/nav.blade.php`, `resources/js/motion/navigation.js`, `sub-tabs.js`; halaman `/services`, `/process`, `/studio`.
- **Environment**: Docker `ajocorp-local` (`http://localhost:8000`); jangan `config:cache` di dev; `phpunit.xml` override `<server>` jangan dihapus; setelah composer update jalankan `sh scripts/sync-vendor.sh`.
- **Status git**: Pass #1-#4.2 di-commit dan di-push ke origin/main (`https://github.com/ZahwaNovario/Ajocorp`, commit `07fef08` + commit docs). `AGENTS.md` ada di `.gitignore` (tidak ikut repo). `.mimosa/` di-ignore. Jangan reset paksa.
