@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/saas-2.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/saas-2.js'])
@endpush

@section('content')
    @php
        $accentColor = 'oklch(72% 0.18 235)';
        $whatsappPhone = '6285188627365';
        $waUrl = fn (string $message): string => 'https://wa.me/'.$whatsappPhone.'?text='.rawurlencode($message);
        $waDemoUrl = $waUrl('Halo, saya mau lihat demo Kas.');
        $waFaqUrl = $waUrl('Halo, saya punya pertanyaan tentang Kas.');
        $waCtaUrl = $waUrl('Halo, saya mau tanya soal Kas.');

        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 700; line-height: 1.02; letter-spacing: -0.03em; font-style: normal;';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 700; line-height: 1.05; letter-spacing: -0.03em; font-style: normal;';
        $monoStyle = 'font-family: var(--tmpl-font-mono);';

        $kpiMap = [
            'hari' => [
                'pendapatan' => 4825000, 'pendapatanDelta' => '+12,5%',
                'faktur' => 1250000, 'fakturCount' => 2, 'fakturDelta' => '-1',
                'proyek' => 5, 'proyekSub' => '2 deadline hari ini',
                'klien' => 1, 'klienSub' => 'dari Jakarta',
            ],
            'minggu' => [
                'pendapatan' => 28450000, 'pendapatanDelta' => '+9,8%',
                'faktur' => 8200000, 'fakturCount' => 4, 'fakturDelta' => '-2',
                'proyek' => 9, 'proyekSub' => '4 deadline minggu ini',
                'klien' => 3, 'klienSub' => 'dari 3 kota',
            ],
            'bulan' => [
                'pendapatan' => 247500000, 'pendapatanDelta' => '+18,2%',
                'faktur' => 38200000, 'fakturCount' => 12, 'fakturDelta' => '-3',
                'proyek' => 12, 'proyekSub' => '3 deadline minggu ini',
                'klien' => 8, 'klienSub' => 'dari 4 kota',
            ],
            'custom' => [
                'pendapatan' => 182300000, 'pendapatanDelta' => '+14,1%',
                'faktur' => 22800000, 'fakturCount' => 8, 'fakturDelta' => '-1',
                'proyek' => 10, 'proyekSub' => '5 deadline dekat',
                'klien' => 6, 'klienSub' => 'dari 3 kota',
            ],
        ];

        $tableHari = [
            ['proyek' => 'Desain Menu Baru', 'sub' => 'Desain grafis', 'klien' => 'Kedai Kopi Tjap', 'nilai' => 2500000, 'status' => 'BERJALAN', 'deadline' => 'Hari ini', 'kota' => 'Surabaya'],
            ['proyek' => 'Laporan Pajak Bulanan', 'sub' => 'Konsultasi', 'klien' => 'PT Surya Abadi', 'nilai' => 1500000, 'status' => 'REVIEW', 'deadline' => 'Hari ini', 'kota' => 'Jakarta'],
            ['proyek' => 'Update Stok Gudang', 'sub' => 'Inventori', 'klien' => 'Garuda Digital Printing', 'nilai' => 850000, 'status' => 'BERJALAN', 'deadline' => 'Besok', 'kota' => 'Medan'],
            ['proyek' => 'Kirim Invoice INV-092', 'sub' => 'Faktur', 'klien' => 'Bilik Kreasi', 'nilai' => 4500000, 'status' => 'MULAI', 'deadline' => 'Hari ini', 'kota' => 'Yogyakarta'],
            ['proyek' => 'Follow-up Pembayaran', 'sub' => 'Tagihan', 'klien' => 'FintechCo Indonesia', 'nilai' => 12500000, 'status' => 'REVIEW', 'deadline' => 'Besok', 'kota' => 'Bandung'],
        ];

        $tableMinggu = [
            ['proyek' => 'Website Korporat PT Surya', 'sub' => 'Web development', 'klien' => 'PT Surya Abadi', 'nilai' => 45000000, 'status' => 'BERJALAN', 'deadline' => '28 Jun 2026', 'kota' => 'Jakarta'],
            ['proyek' => 'Branding Kedai Tjap', 'sub' => 'Branding', 'klien' => 'Kedai Kopi Tjap', 'nilai' => 18500000, 'status' => 'REVIEW', 'deadline' => '5 Jul 2026', 'kota' => 'Surabaya'],
            ['proyek' => 'Company Profile Video', 'sub' => 'Video produksi', 'klien' => 'Bilik Kreasi', 'nilai' => 12500000, 'status' => 'MULAI', 'deadline' => '22 Jul 2026', 'kota' => 'Yogyakarta'],
            ['proyek' => 'Audit Keuangan Q2', 'sub' => 'Konsultansi', 'klien' => 'Bank Mitra Jaya', 'nilai' => 34500000, 'status' => 'REVIEW', 'deadline' => '18 Jul 2026', 'kota' => 'Surabaya'],
            ['proyek' => 'Event Bazaar Jakarta', 'sub' => 'Event management', 'klien' => 'Komunitas Kreatif Jakarta', 'nilai' => 8200000, 'status' => 'MULAI', 'deadline' => '1 Agt 2026', 'kota' => 'Jakarta'],
            ['proyek' => 'Maintenance Website', 'sub' => 'Web maintenance', 'klien' => 'Lumina Works', 'nilai' => 3500000, 'status' => 'BERJALAN', 'deadline' => '30 Jun 2026', 'kota' => 'Surabaya'],
            ['proyek' => 'Desain Kemasan Produk', 'sub' => 'Desain grafis', 'klien' => 'Rumah Reka', 'nilai' => 7800000, 'status' => 'BERJALAN', 'deadline' => '10 Jul 2026', 'kota' => 'Surabaya'],
            ['proyek' => 'Social Media Setup', 'sub' => 'Digital marketing', 'klien' => 'Aksara Co.', 'nilai' => 5200000, 'status' => 'MULAI', 'deadline' => '8 Jul 2026', 'kota' => 'Jakarta'],
        ];

        $tableBulan = [
            ['proyek' => 'Website Korporat PT Surya', 'sub' => 'Web development', 'klien' => 'PT Surya Abadi', 'nilai' => 45000000, 'status' => 'BERJALAN', 'deadline' => '28 Jun 2026', 'kota' => 'Jakarta'],
            ['proyek' => 'Branding Kedai Tjap', 'sub' => 'Branding', 'klien' => 'Kedai Kopi Tjap', 'nilai' => 18500000, 'status' => 'REVIEW', 'deadline' => '5 Jul 2026', 'kota' => 'Surabaya'],
            ['proyek' => 'Kampanye Ramadan 2026', 'sub' => 'Campaign', 'klien' => 'PT XYZ Indonesia', 'nilai' => 125000000, 'status' => 'LUNAS', 'deadline' => 'Selesai', 'kota' => 'Jakarta'],
            ['proyek' => 'Mobile App Dashboard', 'sub' => 'App development', 'klien' => 'FintechCo Indonesia', 'nilai' => 89000000, 'status' => 'BERJALAN', 'deadline' => '15 Jul 2026', 'kota' => 'Bandung'],
            ['proyek' => 'Company Profile Video', 'sub' => 'Video produksi', 'klien' => 'Bilik Kreasi', 'nilai' => 12500000, 'status' => 'MULAI', 'deadline' => '22 Jul 2026', 'kota' => 'Yogyakarta'],
            ['proyek' => 'Company Profile Garuda', 'sub' => 'Web development', 'klien' => 'Garuda Digital Printing', 'nilai' => 67000000, 'status' => 'BERJALAN', 'deadline' => '30 Jun 2026', 'kota' => 'Medan'],
            ['proyek' => 'Event Bazaar Jakarta 2026', 'sub' => 'Event management', 'klien' => 'Komunitas Kreatif Jakarta', 'nilai' => 8200000, 'status' => 'MULAI', 'deadline' => '1 Agt 2026', 'kota' => 'Jakarta'],
            ['proyek' => 'Audit Keuangan Q2', 'sub' => 'Konsultansi', 'klien' => 'Bank Mitra Jaya', 'nilai' => 34500000, 'status' => 'REVIEW', 'deadline' => '18 Jul 2026', 'kota' => 'Surabaya'],
        ];

        $tableCustom = [
            ['proyek' => 'Rebranding Sasana Visual', 'sub' => 'Branding', 'klien' => 'Sasana Visual', 'nilai' => 22000000, 'status' => 'BERJALAN', 'deadline' => '20 Jul 2026', 'kota' => 'Bandung'],
            ['proyek' => 'Aplikasi POS Warung', 'sub' => 'App development', 'klien' => 'Kedai Kopi Tjap', 'nilai' => 15000000, 'status' => 'MULAI', 'deadline' => '25 Jul 2026', 'kota' => 'Surabaya'],
            ['proyek' => 'Video Profil Garuda', 'sub' => 'Video produksi', 'klien' => 'Garuda Digital Printing', 'nilai' => 18000000, 'status' => 'REVIEW', 'deadline' => '12 Jul 2026', 'kota' => 'Medan'],
            ['proyek' => 'Laporan Q1 FintechCo', 'sub' => 'Konsultansi', 'klien' => 'FintechCo Indonesia', 'nilai' => 9500000, 'status' => 'LUNAS', 'deadline' => 'Selesai', 'kota' => 'Bandung'],
            ['proyek' => 'Desain Booth Pameran', 'sub' => 'Desain interior', 'klien' => 'Komunitas Kreatif Jakarta', 'nilai' => 28000000, 'status' => 'BERJALAN', 'deadline' => '5 Agt 2026', 'kota' => 'Jakarta'],
            ['proyek' => 'Foto Produk Katalog', 'sub' => 'Fotografi', 'klien' => 'Rumah Reka', 'nilai' => 6500000, 'status' => 'MULAI', 'deadline' => '18 Jul 2026', 'kota' => 'Surabaya'],
        ];

        $tables = [
            'hari' => $tableHari,
            'minggu' => $tableMinggu,
            'bulan' => $tableBulan,
            'custom' => $tableCustom,
        ];

        $kpi = $kpiMap['bulan'];
        $rows = $tableBulan;
        $tiles = [
            ['label' => 'PENDAPATAN BULAN INI', 'value' => $kpi['pendapatan'], 'abbr' => true, 'deltaKey' => 'pendapatan', 'delta' => $kpi['pendapatanDelta'], 'deltaUp' => true, 'subKey' => '', 'sub' => ''],
            ['label' => 'FAKTUR BELUM DIBAYAR', 'value' => $kpi['faktur'], 'abbr' => true, 'deltaKey' => 'faktur', 'delta' => $kpi['fakturDelta'], 'deltaUp' => false, 'subKey' => 'faktur', 'sub' => $kpi['fakturCount'].' faktur'],
            ['label' => 'PROYEK AKTIF', 'value' => $kpi['proyek'], 'abbr' => false, 'deltaKey' => '', 'delta' => '', 'deltaUp' => false, 'subKey' => 'proyek', 'sub' => $kpi['proyekSub']],
            ['label' => 'KLIEN BARU (30 HARI)', 'value' => $kpi['klien'], 'abbr' => false, 'deltaKey' => '', 'delta' => '', 'deltaUp' => false, 'subKey' => 'klien', 'sub' => $kpi['klienSub']],
        ];

        $fmtRp = fn (int $n): string => 'Rp '.number_format($n, 0, ',', '.');
        $fmtRpAbbr = function (int $n): string {
            if ($n >= 1000000000) {
                return 'Rp '.number_format($n / 1000000000, 1, ',', '.').'M';
            }
            if ($n >= 1000000) {
                return 'Rp '.number_format($n / 1000000, $n >= 10000000 ? 0 : 1, ',', '.').'jt';
            }

            return 'Rp '.number_format($n, 0, ',', '.');
        };

        $tabs = [
            ['key' => 'hari', 'label' => 'Hari ini'],
            ['key' => 'minggu', 'label' => 'Minggu ini'],
            ['key' => 'bulan', 'label' => 'Bulan ini'],
            ['key' => 'custom', 'label' => 'Custom'],
        ];

        $sidebarItems = [
            ['key' => 'beranda', 'label' => 'Beranda', 'icon' => 'i-lucide-layout-dashboard', 'count' => 0],
            ['key' => 'transaksi', 'label' => 'Transaksi', 'icon' => 'i-lucide-arrow-left-right', 'count' => 89],
            ['key' => 'klien', 'label' => 'Klien', 'icon' => 'i-lucide-users', 'count' => 47],
            ['key' => 'laporan', 'label' => 'Laporan', 'icon' => 'i-lucide-bar-chart-3', 'count' => 0],
            ['key' => 'tim', 'label' => 'Tim', 'icon' => 'i-lucide-user-cog', 'count' => 5],
            ['key' => 'pengaturan', 'label' => 'Pengaturan', 'icon' => 'i-lucide-settings', 'count' => 0],
        ];

        $tableColumns = [
            ['key' => 'proyek', 'label' => 'Proyek'],
            ['key' => 'klien', 'label' => 'Klien'],
            ['key' => 'nilai', 'label' => 'Nilai'],
            ['key' => 'status', 'label' => 'Status'],
            ['key' => 'deadline', 'label' => 'Deadline'],
        ];

        $notifications = [
            ['color' => 'var(--kas-success)', 'text' => 'Faktur INV-2026-089 sudah dibayar', 'meta' => 'PT Surya Abadi - Rp 45.000.000 - 2 menit lalu'],
            ['color' => 'var(--kas-danger)', 'text' => 'Faktur INV-2026-085 overdue (15 hari)', 'meta' => 'Kedai Kopi Tjap - Rp 8.500.000 - 1 jam lalu'],
            ['color' => 'var(--kas-accent)', 'text' => 'Klien baru terdaftar: Garuda Digital Printing', 'meta' => 'Medan - 3 jam lalu'],
        ];

        $cmdItems = [
            ['section' => 'AKSI CEPAT', 'items' => [
                ['label' => 'Tambah Proyek Baru', 'shortcut' => 'P', 'icon' => 'i-lucide-plus'],
                ['label' => 'Buat Faktur Baru', 'shortcut' => 'F', 'icon' => 'i-lucide-file-text'],
                ['label' => 'Undang Anggota Tim', 'shortcut' => 'T', 'icon' => 'i-lucide-user-plus'],
                ['label' => 'Buka Laporan Bulanan', 'shortcut' => 'L', 'icon' => 'i-lucide-bar-chart-3'],
            ]],
            ['section' => 'HALAMAN', 'items' => [
                ['label' => 'Beranda', 'shortcut' => '', 'icon' => 'i-lucide-layout-dashboard'],
                ['label' => 'Transaksi', 'shortcut' => '', 'icon' => 'i-lucide-arrow-left-right'],
                ['label' => 'Klien', 'shortcut' => '', 'icon' => 'i-lucide-users'],
            ]],
            ['section' => 'TERAKHIR', 'items' => [
                ['label' => 'Mobile App Dashboard - FintechCo', 'shortcut' => '', 'icon' => 'i-lucide-folder'],
                ['label' => 'INV-2026-089 - PT Surya Abadi', 'shortcut' => '', 'icon' => 'i-lucide-receipt'],
            ]],
        ];

        $pricingTiers = [
            [
                'key' => 'pemula', 'name' => 'Pemula', 'price' => 0, 'suffix' => '/bulan',
                'desc' => 'Untuk freelancer & UMKM 1 orang', 'recommended' => false,
                'features' => ['1 pengguna', '100 transaksi/bulan', 'QRIS', 'Dashboard dasar', 'Laporan bulanan', 'Email support'],
                'cta' => 'Mulai Gratis', 'ctaStyle' => 'ghost',
            ],
            [
                'key' => 'berkembang', 'name' => 'Berkembang', 'price' => 149000, 'suffix' => '/bulan',
                'desc' => 'Untuk studio 3-15 orang', 'recommended' => true,
                'features' => ['5 pengguna', 'Transaksi tak terbatas', 'QRIS + BI-FAST', 'Multi-cabang (2)', 'Laporan custom', 'WhatsApp support', '2 integrasi custom'],
                'cta' => 'Mulai 14 Hari', 'ctaStyle' => 'primary',
            ],
            [
                'key' => 'skala', 'name' => 'Skala', 'price' => 449000, 'suffix' => '/bulan',
                'desc' => 'Untuk agensi 15+ orang', 'recommended' => false,
                'features' => ['Unlimited user', 'Multi-cabang unlimited', 'Custom domain', 'API + webhook', 'SSO', 'Account manager', 'SLA 99,9%', 'Semua integrasi'],
                'cta' => 'Hubungi Kami', 'ctaStyle' => 'ghost',
            ],
        ];

        $qrisRects = [
            [0, 0, 3, 3], [6, 0, 1, 1], [8, 0, 1, 1], [10, 0, 1, 1], [12, 0, 1, 1], [14, 0, 1, 1], [16, 0, 1, 1], [18, 0, 3, 3],
            [0, 6, 1, 1], [3, 6, 1, 1], [5, 6, 1, 1], [8, 6, 1, 1], [11, 6, 1, 1], [14, 6, 1, 1], [17, 6, 1, 1], [20, 6, 1, 1],
            [0, 8, 1, 1], [2, 8, 1, 1], [5, 8, 1, 1], [7, 8, 1, 1], [9, 8, 1, 1], [12, 8, 1, 1], [15, 8, 1, 1], [18, 8, 1, 1],
            [0, 10, 1, 1], [3, 10, 1, 1], [6, 10, 1, 1], [9, 10, 1, 1], [12, 10, 1, 1], [15, 10, 1, 1], [18, 10, 3, 3],
            [0, 12, 1, 1], [2, 12, 1, 1], [4, 12, 1, 1], [7, 12, 1, 1], [10, 12, 1, 1], [13, 12, 1, 1], [16, 12, 1, 1],
            [0, 14, 1, 1], [3, 14, 1, 1], [6, 14, 1, 1], [8, 14, 1, 1], [11, 14, 1, 1], [14, 14, 1, 1], [17, 14, 1, 1],
            [0, 16, 1, 1], [2, 16, 1, 1], [5, 16, 1, 1], [8, 16, 1, 1], [11, 16, 1, 1], [14, 16, 1, 1], [16, 16, 1, 1],
            [0, 18, 3, 3], [6, 18, 1, 1], [8, 18, 1, 1], [10, 18, 1, 1], [12, 18, 1, 1], [14, 18, 1, 1], [18, 18, 3, 3],
        ];

        $integrationStates = [
            'QRIS' => true, 'BI-FAST' => true, 'BCA' => true, 'Mandiri' => true,
            'GoPay' => true, 'OVO' => true, 'DANA' => false, 'ShopeePay' => true,
            'Tokopedia' => true, 'Shopee' => false, 'WhatsApp' => true, 'Google Sheets' => true,
        ];

        $integrations = ['QRIS', 'BI-FAST', 'BCA', 'Mandiri', 'BRI', 'GoPay', 'OVO', 'DANA', 'ShopeePay', 'Tokopedia', 'Shopee', 'WhatsApp'];

        $faqs = [
            ['q' => 'Apa itu Kas?', 'a' => 'Aplikasi kasir, faktur, inventori, dan laporan untuk UMKM Indonesia. Bahasa Indonesia penuh, support lokal 7 hari.'],
            ['q' => 'Berapa harganya?', 'a' => 'Pemula Rp 0. Berkembang Rp 149.000/bulan. Skala Rp 449.000/bulan. Tidak ada tier tersembunyi.'],
            ['q' => 'Bisa coba gratis?', 'a' => 'Ya. Semua paket 14 hari gratis, tanpa kartu kredit.'],
            ['q' => 'Bagaimana dengan data saya?', 'a' => 'Server Jakarta. TLS 1.3. Backup harian. Tidak dijual, tidak dipakai training AI.'],
            ['q' => 'Bisa integrasi dengan Tokopedia/Shopee?', 'a' => 'Ya. Berkembang: 2 integrasi marketplace. Skala: unlimited.'],
            ['q' => 'Kalau saya non-teknis?', 'a' => 'Setup 7 menit via WhatsApp. Atau telepon - manusia, bukan chatbot.'],
        ];

        $testimonials = [
            ['name' => 'Aditya Pratama', 'role' => 'Owner', 'company' => 'Kreasiku Studio, Jakarta', 'quote' => 'Dulu pakai 4 aplikasi untuk invoicing, inventori, laporan, dan chat klien. Sekarang semua di Kas. Tim hemat 6 jam per minggu.', 'stars' => 5],
            ['name' => 'Sari Wijaya', 'role' => 'Pemilik', 'company' => 'Kedai Kopi Tjap, Surabaya', 'quote' => 'Laporan bulanan dulu butuh 2 hari, sekarang 10 menit. Klien lebih cepat bayar karena invoice langsung masuk ke WhatsApp mereka.', 'stars' => 5],
            ['name' => 'Bayu Hartono', 'role' => 'Direktur', 'company' => 'Garuda Digital Printing, Medan', 'quote' => 'Cabang Surabaya dan Bandung terhubung real-time. Tidak perlu telepon setiap sore untuk rekonsiliasi. Cash flow naik 22% di Q1.', 'stars' => 5],
        ];

        $cities = ['Jakarta', 'Surabaya', 'Bandung', 'Yogyakarta'];
    @endphp

    <div
        class="kas"
        data-preview-root="saas-2"
        style="--tmpl-bg: oklch(15% 0.02 250); --tmpl-fg: oklch(98% 0.005 250); --tmpl-muted: oklch(70% 0.01 250); --tmpl-border: oklch(28% 0.015 250); --tmpl-surface: oklch(20% 0.02 250); --tmpl-surface-elevated: oklch(25% 0.02 250); --tmpl-accent: oklch(72% 0.18 235); --tmpl-accent-soft: oklch(35% 0.10 235); --tmpl-accent-fg: oklch(12% 0.02 250); --tmpl-bg-elevated: oklch(25% 0.02 250); --tmpl-font-display: 'Inter', system-ui, sans-serif; --tmpl-font-body: 'Inter', system-ui, sans-serif; --tmpl-font-mono: 'JetBrains Mono', monospace; --tmpl-h1: clamp(2.75rem, 6vw, 5.5rem); --tmpl-h2: clamp(1.85rem, 3.5vw, 2.75rem); --tmpl-body-size: clamp(0.95rem, 1.05vw, 1rem); --tmpl-body-line-height: 1.55; background: oklch(15% 0.02 250); color: oklch(98% 0.005 250); font-family: 'Inter', system-ui, sans-serif; font-size: clamp(0.95rem, 1.05vw, 1rem); line-height: 1.55;"
    >
        <a class="kas-skip" href="#kas-main">Lewat ke dashboard</a>

        <!-- SECTION 1 - HERO (Dashboard) -->
        <section class="kas-hero" id="top">
            <div class="kas-hero__3d" aria-hidden="true">
                <x-catalog.tmpl-experience-canvas
                    preset="particle-morph"
                    :accent="$accentColor"
                    intensity="immersive"
                    label="Partikel 3D Kas"
                    class="h-full w-full"
                />
            </div>

            <div class="kas-hero__text">
                <p class="kas-eyebrow" style="{{ $monoStyle }}">v3.2 - QRIS &amp; BI-FAST READY</p>
                <h1 style="{{ $h1Style }}" class="kas-h1">
                    Kelola bisnis tanpa spreadsheet.<br>
                    <span class="kas-h1__accent">5 menit setup.</span>
                </h1>
                <p class="kas-hero__sub">Kasir, faktur, inventori, laporan - semua terhubung.</p>
                <div class="kas-hero__ctas">
                    <a href="#kas-pricing" class="kas-btn kas-btn--primary">Buka Dashboard</a>
                    <a href="{{ $waDemoUrl }}" target="_blank" rel="noopener" class="kas-btn kas-btn--ghost">
                        Lihat Harga
                    </a>
                </div>
            </div>

            <!-- Dashboard Panel -->
            <div class="kas-dash" id="kas-main">
                <!-- Top bar -->
                <div class="kas-dash__topbar">
                    <div class="kas-dash__logo">
                        <span class="kas-dash__logo-dot"></span>
                        <span>Kas.</span>
                    </div>
                    <button class="kas-dash__search" type="button" data-kas-open-cmd>
                        <x-catalog.tmpl-icon name="i-lucide-search" class="w-3.5 h-3.5" />
                        <span>Cari transaksi, klien, laporan...</span>
                        <kbd class="kas-dash__kbd" style="{{ $monoStyle }}">&#8984;K</kbd>
                    </button>
                    <div class="kas-dash__topbar-right">
                        <button class="kas-dash__icon-btn" type="button" data-kas-toggle-notif aria-label="Notifikasi" aria-expanded="false">
                            <x-catalog.tmpl-icon name="i-lucide-bell" class="w-4 h-4" />
                            <span class="kas-dash__badge">3</span>
                        </button>
                        <button class="kas-dash__avatar" type="button" data-kas-toggle-profile aria-label="Profil" aria-expanded="false">
                            <span>AP</span>
                        </button>
                    </div>

                    <!-- Notification dropdown -->
                    <div class="kas-dash__notif-panel" data-kas-notif-panel hidden>
                        <p class="kas-dash__notif-title" style="{{ $monoStyle }}">NOTIFIKASI</p>
                        @foreach ($notifications as $n)
                            <div class="kas-dash__notif-item">
                                <span class="kas-dash__notif-dot" style="background: {{ $n['color'] }};"></span>
                                <div>
                                    <p class="kas-dash__notif-text">{{ $n['text'] }}</p>
                                    <p class="kas-dash__notif-meta">{{ $n['meta'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Profile dropdown -->
                    <div class="kas-dash__profile-panel" data-kas-profile-panel hidden>
                        <div class="kas-dash__profile-header">
                            <span class="kas-dash__avatar kas-dash__avatar--sm">AP</span>
                            <div>
                                <p class="kas-dash__profile-name">Aditya Pratama</p>
                                <p class="kas-dash__profile-email">aditya&#64;kreasiku.id</p>
                            </div>
                        </div>
                        <div class="kas-dash__profile-divider"></div>
                        <button class="kas-dash__profile-item" type="button">Profil Saya</button>
                        <button class="kas-dash__profile-item" type="button">Pengaturan</button>
                        <button class="kas-dash__profile-item kas-dash__profile-item--muted" type="button">Tema: Gelap</button>
                        <div class="kas-dash__profile-divider"></div>
                        <button class="kas-dash__profile-item kas-dash__profile-item--danger" type="button">Keluar</button>
                    </div>
                </div>

                <!-- Body: sidebar + content -->
                <div class="kas-dash__body">
                    <!-- Sidebar -->
                    <aside class="kas-dash__sidebar">
                        @foreach ($sidebarItems as $navItem)
                            <div
                                class="kas-dash__sidebar-item{{ $loop->first ? ' kas-dash__sidebar-item--active' : '' }}"
                                role="button"
                                tabindex="0"
                                data-kas-sidebar="{{ $navItem['key'] }}"
                            >
                                <x-catalog.tmpl-icon :name="$navItem['icon']" class="w-4 h-4" />
                                <span>{{ $navItem['label'] }}</span>
                                @if ($navItem['count'] > 0)
                                    <span class="kas-dash__sidebar-count" style="{{ $monoStyle }}">{{ $navItem['count'] }}</span>
                                @endif
                            </div>
                        @endforeach
                    </aside>

                    <!-- Main content -->
                    <div class="kas-dash__content">
                        <!-- Time range tabs -->
                        <div class="kas-dash__tabs">
                            @foreach ($tabs as $tab)
                                <button
                                    type="button"
                                    class="kas-dash__tab{{ $tab['key'] === 'bulan' ? ' kas-dash__tab--active' : '' }}"
                                    data-kas-tab="{{ $tab['key'] }}"
                                >
                                    {{ $tab['label'] }}
                                </button>
                            @endforeach
                            <span class="kas-dash__tab-hint" style="{{ $monoStyle }}">Tab &#8633;</span>
                        </div>

                        <!-- KPI tiles -->
                        <div class="kas-dash__kpis">
                            @foreach ($tiles as $i => $tile)
                                <div class="kas-dash__kpi" data-kas-kpi="{{ $i }}" data-kas-kpi-abbr="{{ $tile['abbr'] ? '1' : '0' }}">
                                    <p class="kas-dash__kpi-label" style="{{ $monoStyle }}">{{ $tile['label'] }}</p>
                                    <p class="kas-dash__kpi-value">{{ $tile['abbr'] ? $fmtRpAbbr($tile['value']) : $tile['value'] }}</p>
                                    <div class="kas-dash__kpi-meta">
                                        @if ($tile['delta'] !== '')
                                            <span class="kas-dash__kpi-delta{{ $tile['deltaUp'] ? ' kas-dash__kpi-delta--up' : '' }}" data-kas-delta="{{ $tile['deltaKey'] }}">
                                                @if ($tile['deltaUp'])
                                                    <x-catalog.tmpl-icon name="i-lucide-trending-up" class="w-3 h-3" />
                                                @else
                                                    <x-catalog.tmpl-icon name="i-lucide-trending-down" class="w-3 h-3" />
                                                @endif
                                                <span data-kas-delta-text>{{ $tile['delta'] }}</span>
                                            </span>
                                        @endif
                                        @if ($tile['sub'] !== '')
                                            <span class="kas-dash__kpi-sub" data-kas-sub="{{ $tile['subKey'] }}">{{ $tile['sub'] }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Table -->
                        <div class="kas-dash__table-wrap">
                            <div class="kas-dash__table-toolbar">
                                <div class="kas-dash__table-filter">
                                    <x-catalog.tmpl-icon name="i-lucide-search" class="w-3.5 h-3.5" />
                                    <span>Filter...</span>
                                </div>
                                <div class="kas-dash__table-actions">
                                    <button class="kas-dash__table-action" type="button" aria-label="Filter">
                                        <x-catalog.tmpl-icon name="i-lucide-sliders-horizontal" class="w-3.5 h-3.5" />
                                    </button>
                                    <button class="kas-dash__table-action" type="button" aria-label="Sort">
                                        <x-catalog.tmpl-icon name="i-lucide-arrow-up-down" class="w-3.5 h-3.5" />
                                    </button>
                                    <button class="kas-dash__table-action" type="button" aria-label="Kolom">
                                        <x-catalog.tmpl-icon name="i-lucide-columns-3" class="w-3.5 h-3.5" />
                                    </button>
                                    <button class="kas-dash__table-action" type="button" aria-label="Export" data-kas-export>
                                        <x-catalog.tmpl-icon name="i-lucide-download" class="w-3.5 h-3.5" />
                                    </button>
                                </div>
                            </div>
                            <table class="kas-dash__table">
                                <thead>
                                    <tr>
                                        @foreach ($tableColumns as $col)
                                            <th
                                                class="kas-dash__th{{ $col['key'] === 'deadline' ? ' kas-dash__th--active' : '' }}"
                                                data-kas-sort="{{ $col['key'] }}"
                                                aria-sort="{{ $col['key'] === 'deadline' ? 'ascending' : 'none' }}"
                                            >
                                                <span style="{{ $monoStyle }}">{{ $col['label'] }}</span>
                                                <span class="kas-dash__sort-arrow" data-kas-sort-arrow @if ($col['key'] !== 'deadline') hidden @endif>{{ $col['key'] === 'deadline' ? '&#9650;' : '' }}</span>
                                            </th>
                                        @endforeach
                                        <th class="kas-dash__th">
                                            <span style="{{ $monoStyle }}">Aksi</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody data-kas-tbody>
                                    @foreach ($rows as $row)
                                        <tr class="kas-dash__tr">
                                            <td class="kas-dash__td">
                                                <p class="kas-dash__td-title">{{ $row['proyek'] }}</p>
                                                <p class="kas-dash__td-sub">{{ $row['sub'] }}</p>
                                            </td>
                                            <td class="kas-dash__td kas-dash__td--secondary">{{ $row['klien'] }}</td>
                                            <td class="kas-dash__td kas-dash__td--mono">{{ $fmtRp($row['nilai']) }}</td>
                                            <td class="kas-dash__td">
                                                <span class="kas-dash__status kas-dash__status--{{ strtolower($row['status']) }}">
                                                    <span class="kas-dash__status-dot"></span>
                                                    {{ $row['status'] }}
                                                </span>
                                            </td>
                                            <td class="kas-dash__td kas-dash__td--secondary">{{ $row['deadline'] }}</td>
                                            <td class="kas-dash__td kas-dash__td--action">
                                                <button class="kas-dash__row-action" type="button" aria-label="Aksi">
                                                    <x-catalog.tmpl-icon name="i-lucide-more-horizontal" class="w-4 h-4" />
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="kas-dash__table-footer">
                                <span data-kas-table-count>Menampilkan 1-{{ count($rows) }} dari {{ count($rows) }} proyek</span>
                                <div class="kas-dash__pagination">
                                    <button class="kas-dash__page-btn" type="button" disabled>&#9664;</button>
                                    <button class="kas-dash__page-btn kas-dash__page-btn--active" type="button">1</button>
                                    <button class="kas-dash__page-btn" type="button">2</button>
                                    <button class="kas-dash__page-btn" type="button">&#9654;</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 2 - PRICING -->
        <section id="kas-pricing" class="kas-section">
            <div class="kas-section__inner">
                <p class="kas-eyebrow" style="{{ $monoStyle }}">HARGA</p>
                <h2 style="{{ $h2Style }}" class="kas-section__h2">Tiga paket. Tanpa biaya tersembunyi.</h2>
                <p class="kas-section__sub">Bayar per bulan, batal kapan saja.</p>
                <div class="kas-pricing">
                    @foreach ($pricingTiers as $tier)
                        <div
                            class="kas-pricing__card{{ $tier['recommended'] ? ' kas-pricing__card--recommended' : '' }}{{ $tier['key'] === 'berkembang' ? ' kas-pricing__card--selected' : '' }}"
                            data-kas-tier="{{ $tier['key'] }}"
                        >
                            @if ($tier['recommended'])
                                <span class="kas-pricing__ribbon" style="{{ $monoStyle }}">&#9733; Direkomendasikan</span>
                            @endif
                            <p class="kas-pricing__name" style="{{ $monoStyle }}">{{ strtoupper($tier['name']) }}</p>
                            <div class="kas-pricing__price">
                                <span class="kas-pricing__currency">Rp</span>
                                <span class="kas-pricing__amount">{{ $tier['price'] === 0 ? '0' : number_format($tier['price'], 0, ',', '.') }}</span>
                                <span class="kas-pricing__period">{{ $tier['suffix'] }}</span>
                            </div>
                            <p class="kas-pricing__desc">{{ $tier['desc'] }}</p>
                            <ul class="kas-pricing__features">
                                @foreach ($tier['features'] as $feature)
                                    <li>
                                        <x-catalog.tmpl-icon name="i-lucide-check" class="w-3.5 h-3.5 kas-pricing__check" />
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                            <button class="kas-btn {{ $tier['ctaStyle'] === 'primary' ? 'kas-btn--primary' : 'kas-btn--ghost' }}" type="button">
                                {{ $tier['cta'] }}
                                <x-catalog.tmpl-icon name="i-lucide-arrow-right" class="w-3.5 h-3.5" />
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 3 - FEATURES -->
        <section class="kas-section" data-reveal="fade-up">
            <div class="kas-section__inner">
                <p class="kas-eyebrow" style="{{ $monoStyle }}">FITUR</p>
                <h2 style="{{ $h2Style }}" class="kas-section__h2">Real product, not a marketing page.</h2>
                <p class="kas-section__sub">You can click around the dashboard right now. Everything below is live.</p>
                <div class="kas-features">
                    <!-- Feature 1: Calculator -->
                    <div class="kas-feature">
                        <div class="kas-feature__icon">
                            <x-catalog.tmpl-icon name="i-lucide-calculator" class="w-5 h-5" />
                        </div>
                        <h3 class="kas-feature__title">Kalkulator Harga</h3>
                        <p class="kas-feature__desc">Berapa biaya untuk tim Anda?</p>
                        <div class="kas-feature__calc">
                            <label class="kas-feature__calc-label">
                                <span style="{{ $monoStyle }}">Jumlah pengguna: <strong data-kas-calc-users>5</strong></span>
                                <input type="range" min="1" max="50" step="1" value="5" class="kas-feature__slider" data-kas-calc-users-input>
                            </label>
                            <label class="kas-feature__calc-label">
                                <span style="{{ $monoStyle }}">Transaksi/bulan: <strong data-kas-calc-tx>1.200</strong></span>
                                <input type="range" min="10" max="10000" step="10" value="1200" class="kas-feature__slider" data-kas-calc-tx-input>
                            </label>
                            <div class="kas-feature__calc-result">
                                <p class="kas-feature__calc-price" data-kas-calc-price>Rp 149.000</p>
                                <p class="kas-feature__calc-tier" style="{{ $monoStyle }}" data-kas-calc-tier>Paket Berkembang</p>
                            </div>
                        </div>
                    </div>

                    <!-- Feature 2: QRIS Generator -->
                    <div class="kas-feature">
                        <div class="kas-feature__icon">
                            <x-catalog.tmpl-icon name="i-lucide-qr-code" class="w-5 h-5" />
                        </div>
                        <h3 class="kas-feature__title">QRIS Generator</h3>
                        <p class="kas-feature__desc">Terima pembayaran via QRIS</p>
                        <div class="kas-feature__qris">
                            <div class="kas-feature__qris-qr" data-kas-qris>
                                <svg viewBox="0 0 21 21" width="120" height="120" aria-hidden="true">
                                    <g data-kas-qris-rects fill="currentColor">
                                        @foreach ($qrisRects as $rect)
                                            <rect x="{{ $rect[0] }}" y="{{ $rect[1] }}" width="{{ $rect[2] }}" height="{{ $rect[3] }}" />
                                        @endforeach
                                    </g>
                                </svg>
                            </div>
                            <div class="kas-feature__qris-info">
                                <button class="kas-feature__qris-toggle kas-feature__qris-toggle--on" data-kas-qris-toggle type="button" aria-pressed="true">
                                    <span class="kas-feature__qris-toggle-dot"></span>
                                    <span data-kas-qris-label>AKTIF</span>
                                </button>
                                <p class="kas-feature__qris-detail" style="{{ $monoStyle }}">Nominal: Rp 250.000</p>
                                <p class="kas-feature__qris-detail" style="{{ $monoStyle }}">Ref: INV-2026-089</p>
                                <p class="kas-feature__qris-hint">Klien tinggal scan, otomatis masuk ke Kas</p>
                            </div>
                        </div>
                    </div>

                    <!-- Feature 3: Integrations -->
                    <div class="kas-feature">
                        <div class="kas-feature__icon">
                            <x-catalog.tmpl-icon name="i-lucide-plug" class="w-5 h-5" />
                        </div>
                        <h3 class="kas-feature__title">Integrasi</h3>
                        <p class="kas-feature__desc">Terhubung dengan yang Anda sudah pakai</p>
                        <div class="kas-feature__integrations">
                            @foreach ($integrationStates as $name => $active)
                                <button
                                    class="kas-feature__integ-tile{{ $active ? ' kas-feature__integ-tile--on' : '' }}"
                                    data-kas-integ="{{ $name }}"
                                    type="button"
                                    aria-pressed="{{ $active ? 'true' : 'false' }}"
                                >
                                    <span class="kas-feature__integ-name">{{ $name }}</span>
                                    <span class="kas-feature__integ-dot"></span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Feature 4: Laporan Real-Time -->
                    <div class="kas-feature">
                        <div class="kas-feature__icon">
                            <x-catalog.tmpl-icon name="i-lucide-bar-chart-3" class="w-5 h-5" />
                        </div>
                        <h3 class="kas-feature__title">Laporan Real-Time</h3>
                        <p class="kas-feature__desc">Transaksi masuk, laporan berubah. Tanpa ekspor, tanpa sync manual.</p>
                        <div class="kas-feature__chart">
                            <svg viewBox="0 0 240 80" width="100%" height="80" preserveAspectRatio="none" aria-hidden="true">
                                <defs>
                                    <linearGradient id="kas-chart-fill" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="var(--kas-accent)" stop-opacity="0.3" />
                                        <stop offset="100%" stop-color="var(--kas-accent)" stop-opacity="0" />
                                    </linearGradient>
                                </defs>
                                <path d="M0,60 L30,50 L60,55 L90,35 L120,40 L150,25 L180,30 L210,15 L240,20 L240,80 L0,80 Z" fill="url(#kas-chart-fill)" />
                                <polyline points="0,60 30,50 60,55 90,35 120,40 150,25 180,30 210,15 240,20" fill="none" stroke="var(--kas-accent)" stroke-width="2" />
                            </svg>
                        </div>
                    </div>

                    <!-- Feature 5: Multi-Cabang -->
                    <div class="kas-feature">
                        <div class="kas-feature__icon">
                            <x-catalog.tmpl-icon name="i-lucide-map-pin" class="w-5 h-5" />
                        </div>
                        <h3 class="kas-feature__title">Multi-Cabang</h3>
                        <p class="kas-feature__desc">Semua cabang, satu dashboard. Performa per kota, transfer stok, laporan gabungan.</p>
                        <div class="kas-feature__cities">
                            @foreach ($cities as $city)
                                <span class="kas-feature__city">
                                    <span class="kas-feature__city-dot"></span>
                                    {{ $city }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Feature 6: Keamanan -->
                    <div class="kas-feature">
                        <div class="kas-feature__icon">
                            <x-catalog.tmpl-icon name="i-lucide-shield-check" class="w-5 h-5" />
                        </div>
                        <h3 class="kas-feature__title">Keamanan</h3>
                        <p class="kas-feature__desc">Server Jakarta. TLS 1.3. Backup harian. Tidak dijual, tidak dipakai training AI.</p>
                        <span class="kas-feature__badge" style="{{ $monoStyle }}">GDPR-aligned</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 4 - KENAPA KAS -->
        <section class="kas-section" data-reveal="fade-up">
            <div class="kas-section__inner">
                <p class="kas-eyebrow" style="{{ $monoStyle }}">KENAPA KAS</p>
                <h2 style="{{ $h2Style }}" class="kas-section__h2">Dari warung kopi sampai agency Jakarta.</h2>
                <div class="kas-testimonials">
                    @foreach ($testimonials as $t)
                        <div class="kas-testimonial">
                            <div class="kas-testimonial__stars">
                                @for ($s = 0; $s < $t['stars']; $s++)
                                    <x-catalog.tmpl-icon name="i-lucide-star" class="w-3.5 h-3.5 kas-testimonial__star" />
                                @endfor
                            </div>
                            <blockquote class="kas-testimonial__quote">&ldquo;{{ $t['quote'] }}&rdquo;</blockquote>
                            <div class="kas-testimonial__author">
                                <span class="kas-testimonial__avatar">
                                    {{ implode('', array_map(fn ($word) => mb_substr($word, 0, 1), explode(' ', $t['name']))) }}
                                </span>
                                <div>
                                    <p class="kas-testimonial__name">{{ $t['name'] }}</p>
                                    <p class="kas-testimonial__meta">{{ $t['role'] }} - {{ $t['company'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 5 - INTEGRATIONS -->
        <section class="kas-section" data-reveal="fade-up">
            <div class="kas-section__inner">
                <p class="kas-eyebrow" style="{{ $monoStyle }}">INTEGRASI</p>
                <h2 style="{{ $h2Style }}" class="kas-section__h2">Terhubung dengan yang Anda sudah pakai.</h2>
                <p class="kas-section__sub">QRIS, BI-FAST, marketplace, payment gateway - otomatis.</p>
                <div class="kas-integrations">
                    @foreach ($integrations as $integ)
                        <div class="kas-integrations__tile">
                            <span class="kas-integrations__name">{{ $integ }}</span>
                            <span class="kas-integrations__dot kas-integrations__dot--on"></span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 6 - FAQ -->
        <section class="kas-section" data-reveal="fade-up">
            <div class="kas-section__inner">
                <p class="kas-eyebrow" style="{{ $monoStyle }}">FAQ</p>
                <h2 style="{{ $h2Style }}" class="kas-section__h2">Pertanyaan yang sering ditanya.</h2>
                <ul class="kas-faq">
                    @foreach ($faqs as $i => $faq)
                        <li class="kas-faq__item{{ $i === 0 ? ' kas-faq__item--open' : '' }}" data-kas-faq-item>
                            <h3 class="kas-faq__h">
                                <button
                                    type="button"
                                    class="kas-faq__btn"
                                    aria-expanded="{{ $i === 0 ? 'true' : 'false' }}"
                                    aria-controls="faq-{{ $i }}"
                                    data-kas-faq-btn
                                >
                                    <span class="kas-faq__q">{{ $faq['q'] }}</span>
                                    <x-catalog.tmpl-icon name="i-lucide-minus" class="kas-faq__icon kas-faq__icon-minus w-4 h-4" />
                                    <x-catalog.tmpl-icon name="i-lucide-plus" class="kas-faq__icon kas-faq__icon-plus w-4 h-4" />
                                </button>
                            </h3>
                            <p id="faq-{{ $i }}" class="kas-faq__a" @if ($i !== 0) hidden @endif>{{ $faq['a'] }}</p>
                        </li>
                    @endforeach
                </ul>
                <p class="kas-faq__closing">
                    Tidak menemukan jawaban Anda?
                    <a href="{{ $waFaqUrl }}" target="_blank" rel="noopener" class="kas-faq__wa-link">Chat via WhatsApp</a>
                    - 7 hari - Bahasa Indonesia.
                </p>
            </div>
        </section>

        <!-- SECTION 7 - FINAL CTA -->
        <section class="kas-cta-section" data-reveal="scale">
            <div class="kas-cta-section__inner">
                <h2 style="{{ $h1Style }}" class="kas-cta-section__h2">Cukup lihat. Coba langsung.</h2>
                <p class="kas-cta-section__sub">Tanpa kartu kredit. Setup 7 menit.</p>
                <div class="kas-cta-section__btns">
                    <a href="#top" class="kas-btn kas-btn--primary kas-btn--lg">Buka Dashboard Anda</a>
                    <a href="{{ $waCtaUrl }}" target="_blank" rel="noopener" class="kas-btn kas-btn--ghost kas-btn--lg">
                        Atau chat via WhatsApp
                    </a>
                </div>
            </div>
        </section>

        <!-- SECTION 8 - FOOTER -->
        <x-catalog.tmpl-footer
            data-reveal="fade-up"
            brand-name="Kas"
            variant="columns"
            :accent="$accentColor"
            bg="var(--kas-surface)"
            text="var(--kas-fg)"
            signature="Dirancang di Jakarta, dibuat untuk UMKM Indonesia"
            :links="[
                ['label' => 'Fitur', 'href' => '#kas-pricing'],
                ['label' => 'Harga', 'href' => '#kas-pricing'],
                ['label' => 'FAQ', 'href' => '#faq-0'],
                ['label' => 'Privasi', 'href' => '#'],
                ['label' => 'Ketentuan', 'href' => '#'],
                ['label' => 'Kontak', 'href' => '#'],
            ]"
        />

        <!-- COMMAND K MODAL -->
        <div class="kas-cmd-backdrop" data-kas-cmd-backdrop hidden></div>
        <div class="kas-cmd" role="dialog" aria-modal="true" aria-label="Command palette" data-kas-cmd hidden>
            <div class="kas-cmd__input-wrap">
                <x-catalog.tmpl-icon name="i-lucide-search" class="w-4 h-4 kas-cmd__search-icon" />
                <input id="kas-cmd-input" class="kas-cmd__input" placeholder="Cari aksi, halaman, proyek..." autocomplete="off" spellcheck="false" data-kas-cmd-input>
            </div>
            <div class="kas-cmd__results">
                @foreach ($cmdItems as $group)
                    <div data-kas-cmd-group>
                        <p class="kas-cmd__section" style="{{ $monoStyle }}">{{ $group['section'] }}</p>
                        @foreach ($group['items'] as $cmdItem)
                            <button type="button" class="kas-cmd__item" data-kas-cmd-item data-label="{{ $cmdItem['label'] }}">
                                <x-catalog.tmpl-icon :name="$cmdItem['icon']" class="w-4 h-4 kas-cmd__item-icon" />
                                <span>{{ $cmdItem['label'] }}</span>
                                @if ($cmdItem['shortcut'] !== '')
                                    <kbd class="kas-cmd__shortcut" style="{{ $monoStyle }}">&#8984;{{ $cmdItem['shortcut'] }}</kbd>
                                @endif
                            </button>
                        @endforeach
                    </div>
                @endforeach
                <p class="kas-cmd__empty" data-kas-cmd-empty hidden></p>
            </div>
        </div>

        <!-- TOAST -->
        <div class="kas-toast" style="{{ $monoStyle }}" data-kas-toast role="status" aria-live="polite" hidden></div>

        <!-- Row template for client-side table rendering -->
        <template data-kas-row-template>
            <tr class="kas-dash__tr">
                <td class="kas-dash__td">
                    <p class="kas-dash__td-title" data-cell="proyek"></p>
                    <p class="kas-dash__td-sub" data-cell="sub"></p>
                </td>
                <td class="kas-dash__td kas-dash__td--secondary" data-cell="klien"></td>
                <td class="kas-dash__td kas-dash__td--mono" data-cell="nilai"></td>
                <td class="kas-dash__td">
                    <span class="kas-dash__status" data-cell="status-wrap">
                        <span class="kas-dash__status-dot"></span>
                        <span data-cell="status"></span>
                    </span>
                </td>
                <td class="kas-dash__td kas-dash__td--secondary" data-cell="deadline"></td>
                <td class="kas-dash__td kas-dash__td--action">
                    <button class="kas-dash__row-action" type="button" aria-label="Aksi">
                        <x-catalog.tmpl-icon name="i-lucide-more-horizontal" class="w-4 h-4" />
                    </button>
                </td>
            </tr>
        </template>

        <script type="application/json" data-kas-kpi>{!! json_encode($kpiMap, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
        <script type="application/json" data-kas-tables>{!! json_encode($tables, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

        <!-- WHATSAPP FAB -->
        <x-catalog.tmpl-whatsapp-fab template-name="Kas" template-category="SaaS" />
    </div>
@endsection
