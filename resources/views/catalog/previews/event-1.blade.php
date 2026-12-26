@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/event-1.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/event-1.js'])
@endpush

@section('content')
    @php
        $speakers = [
            ['id' => 1, 'name' => 'Tilyanawaty Sari', 'role' => 'Backend Lead', 'company' => 'GoTo', 'talk' => 'Scaling Postgres ke 10TB tanpa down 1 menit pun', 'track' => 'Backend', 'day' => 0, 'slot' => 0, 'time' => '09:30', 'bio' => 'Postgres replication, logical decoding, dan zero-downtime migration. 12 tahun di GoTo.'],
            ['id' => 2, 'name' => 'Adi Harun', 'role' => 'Frontend Engineer', 'company' => 'Tokopedia', 'talk' => 'Kenapa kami rewrite dari React ke Svelte (lagi)', 'track' => 'Frontend', 'day' => 0, 'slot' => 1, 'time' => '11:00', 'bio' => 'Lead rewrite Tokopedia checkout dari React ke Svelte. Bundle size turun 40%.'],
            ['id' => 3, 'name' => 'Pandu Patil', 'role' => 'ML Engineer', 'company' => 'Nodeflux', 'talk' => 'Vector database: kapan tidak perlu, kapan wajib', 'track' => 'AI/ML', 'day' => 1, 'slot' => 0, 'time' => '09:30', 'bio' => 'Membangun pipeline visi komputer untuk kota Jakarta. 40 simpul edge.'],
            ['id' => 4, 'name' => 'Hilman Ramdan', 'role' => 'DevOps Lead', 'company' => 'Mekari', 'talk' => 'TypeScript 6: apa yang berubah, apa yang tidak', 'track' => 'DevOps', 'day' => 1, 'slot' => 1, 'time' => '11:00', 'bio' => 'Mengelola infrastruktur untuk 10.000 pelanggan SaaS di Mekari.'],
            ['id' => 5, 'name' => 'Aditya W. Wibowo', 'role' => 'Product Engineer', 'company' => 'Xendit', 'talk' => 'Membaca kode 5 tahun lalu: pelajaran dari technical debt', 'track' => 'Backend', 'day' => 0, 'slot' => 2, 'time' => '14:00', 'bio' => 'Refaktor payment API Xendit yang melayani 300.000+ merchant.'],
            ['id' => 6, 'name' => 'Putri Sari', 'role' => 'Design Systems', 'company' => 'DANA', 'talk' => 'Membuat design system yang dipakai 40 engineer', 'track' => 'Frontend', 'day' => 0, 'slot' => 3, 'time' => '15:30', 'bio' => 'Membangun dan memelihara komponen UI untuk aplikasi DANA.'],
            ['id' => 7, 'name' => 'Reza M. Pratama', 'role' => 'API Architect', 'company' => 'Bukalapak', 'talk' => 'Membangun API yang bisa survive 10x traffic', 'track' => 'Backend', 'day' => 1, 'slot' => 2, 'time' => '14:00', 'bio' => 'Arsitektur API gateway Bukalapak untuk 100 juta pengguna.'],
            ['id' => 8, 'name' => 'Nadia P. Sari', 'role' => 'Data Engineer', 'company' => 'Traveloka', 'talk' => 'Memilih database: case study dari 3 kegagalan kami', 'track' => 'Data', 'day' => 1, 'slot' => 3, 'time' => '15:30', 'bio' => 'Pipeline data real-time untuk inventaris hotel dan pesawat.'],
            ['id' => 9, 'name' => 'Bayu A. Nugroho', 'role' => 'Security', 'company' => 'Bank Jago', 'talk' => 'Deobfuscating mobile app untuk menemukan bug security', 'track' => 'Security', 'day' => 2, 'slot' => 0, 'time' => '09:30', 'bio' => 'Penetration testing dan security audit aplikasi mobile banking.'],
            ['id' => 10, 'name' => 'Laksmi D. Cahyani', 'role' => 'Product Manager', 'company' => 'Shopee ID', 'talk' => 'Real-time collaboration: CRDT vs OT, mana yang benar', 'track' => 'Product', 'day' => 2, 'slot' => 1, 'time' => '11:00', 'bio' => 'Membangun fitur kolaborasi real-time untuk 800 juta pengguna.'],
            ['id' => 11, 'name' => 'Reza W. Pratama', 'role' => 'Mobile Lead', 'company' => 'Glints', 'talk' => 'Telegram Mini Apps: membangun untuk 800 juta user', 'track' => 'Mobile', 'day' => 2, 'slot' => 2, 'time' => '14:00', 'bio' => 'Membangun Glints career platform di dalam Telegram ecosystem.'],
            ['id' => 12, 'name' => 'Indah Permatasari', 'role' => 'Platform', 'company' => 'Privy', 'talk' => 'Mengelola 1.000 microservice tanpa gila', 'track' => 'Backend', 'day' => 2, 'slot' => 3, 'time' => '15:30', 'bio' => 'Platform engineering untuk e-KYC dan tanda tangan digital.'],
        ];

        $dayThemes = [
            ['label' => 'Hari 1', 'theme' => 'Backend & Frontend', 'date' => 'Sabtu, 17 September'],
            ['label' => 'Hari 2', 'theme' => 'AI, ML, & DevOps', 'date' => 'Minggu, 18 September'],
            ['label' => 'Hari 3', 'theme' => 'Mobile, Security, & Product', 'date' => 'Senin, 19 September'],
        ];

        $timeSlots = ['09:30', '11:00', '14:00', '15:30'];
        $trackNames = ['Panggung Utama', 'Track A', 'Track B'];

        $scheduleByDay = [];
        foreach ($dayThemes as $di => $day) {
            $daySpeakers = array_values(array_filter($speakers, static fn (array $s): bool => $s['day'] === $di));
            $rows = [];
            foreach ($timeSlots as $slotIdx => $time) {
                $slotSpeakers = array_values(array_filter($daySpeakers, static fn (array $s): bool => $s['slot'] === $slotIdx));
                $cells = [];
                foreach (array_keys($trackNames) as $trackIdx) {
                    $cells[] = $slotSpeakers[$trackIdx] ?? null;
                }
                $rows[] = ['time' => $time, 'cells' => $cells];
            }
            $scheduleByDay[$di] = $rows;
        }

        $tiers = [
            [
                'key' => 'earlybird', 'name' => 'Early Bird', 'priceLabel' => 'Rp 500.000',
                'desc' => '200 pendaftar pertama',
                'features' => ['Akses 3 hari', 'Makan siang + coffee break', 'T-shirt', 'Akses rekaman', 'Grup Telegram'],
            ],
            [
                'key' => 'regular', 'name' => 'Regular', 'priceLabel' => 'Rp 1.500.000',
                'desc' => 'Mulai 1 Agustus',
                'features' => ['Semua Early Bird', 'Dinner networking hari 1', 'Sticker pack', 'Diskon 20% tiket tahun depan'],
            ],
            [
                'key' => 'vip', 'name' => 'VIP', 'priceLabel' => 'Rp 5.000.000',
                'desc' => '50 kursi',
                'features' => ['Semua Regular', 'Kursi depan (baris 1-3)', '1-on-1 mentoring (2 pembicara)', 'Dinner eksklusif hari 2', 'Goodie bag sponsor'],
            ],
            [
                'key' => 'student', 'name' => 'Student', 'priceLabel' => 'Rp 250.000',
                'desc' => 'Perlu KTM',
                'features' => ['Akses 3 hari', 'Makan siang', 'Grup mahasiswa', 'Workshop laptop-friendly'],
            ],
        ];

        $sponsorTiers = [
            [
                'tier' => 'Platinum',
                'sponsors' => [
                    ['name' => 'GoTo', 'desc' => 'Gojek + Tokopedia'],
                    ['name' => 'Tokopedia', 'desc' => '12 juta merchant'],
                    ['name' => 'Bank Mandiri', 'desc' => 'Bank BUMN terbesar'],
                ],
            ],
            [
                'tier' => 'Gold',
                'sponsors' => [
                    ['name' => 'Bukalapak', 'desc' => 'E-commerce UMKM'],
                    ['name' => 'DANA', 'desc' => '130 juta pengguna'],
                    ['name' => 'Traveloka', 'desc' => 'Travel & lifestyle'],
                    ['name' => 'Mekari', 'desc' => 'SaaS HR & payroll'],
                    ['name' => 'Xendit', 'desc' => '300K+ merchant'],
                ],
            ],
            [
                'tier' => 'Silver',
                'sponsors' => [
                    ['name' => 'Shopee ID', 'desc' => 'Gratis ongkir'],
                    ['name' => 'Privy', 'desc' => 'e-KYC & digital signature'],
                    ['name' => 'Nodeflux', 'desc' => 'AI vision'],
                    ['name' => 'Glints', 'desc' => 'Rekrutmen tech'],
                    ['name' => 'Akulaku', 'desc' => 'Fintech lending'],
                    ['name' => 'Bibit', 'desc' => 'Robo-advisor reksa dana'],
                    ['name' => 'Modalku', 'desc' => 'P2P lending UMKM'],
                    ['name' => 'KoinWorks', 'desc' => 'Fintech pinjaman'],
                ],
            ],
            [
                'tier' => 'Bronze',
                'sponsors' => [
                    ['name' => 'Jenius', 'desc' => 'Bank digital BTPN'],
                    ['name' => 'Blu', 'desc' => 'Bank digital BCA'],
                    ['name' => 'Jago', 'desc' => 'Bank digital'],
                    ['name' => 'Flip', 'desc' => 'Transfer gratis'],
                    ['name' => 'Dana', 'desc' => 'Dompet digital'],
                    ['name' => 'BibitPlus', 'desc' => 'Investasi pemula'],
                    ['name' => 'RuangGuru', 'desc' => 'Edukasi online'],
                    ['name' => 'Sekolah.mu', 'desc' => 'Belajar online'],
                    ['name' => 'CoLearn', 'desc' => 'Bimbel masuk PTN'],
                    ['name' => 'Pahamify', 'desc' => 'Belajar SMA'],
                    ['name' => 'Kalananti', 'desc' => 'Coding untuk anak'],
                    ['name' => 'Cakap', 'desc' => 'Bahasa asing online'],
                ],
            ],
            [
                'tier' => 'Media Partner',
                'sponsors' => [
                    ['name' => 'DailySocial.id', 'desc' => 'Tech & startup'],
                    ['name' => 'Tech in Asia ID', 'desc' => 'Media tech Asia'],
                    ['name' => 'Tek.id', 'desc' => 'Berita teknologi'],
                    ['name' => 'Dailytek.id', 'desc' => 'Gadget & review'],
                    ['name' => 'kumparanTECH', 'desc' => 'Teknologi kumparan'],
                    ['name' => 'IDN Times Tech', 'desc' => 'Tech Gen Z'],
                    ['name' => 'Vice ID', 'desc' => 'Budaya & tech'],
                    ['name' => 'Hyperlink ID', 'desc' => 'Podcast tech'],
                ],
            ],
        ];

        $waMessage = 'Halo, saya mau beli tiket DevTalk 2026 tier Early Bird (Rp 500.000). Apakah masih tersedia?';
        $ticketWaUrl = 'https://wa.me/6285188627365?text=' . rawurlencode($waMessage);

        $googleCalUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE'
            . '&text=' . rawurlencode('DevTalk 2026: Konferensi Developer Indonesia')
            . '&dates=20260917T020000Z/20260919T110000Z'
            . '&location=' . rawurlencode('JIExpo Kemayoran, Jakarta')
            . '&details=' . rawurlencode('Konferensi developer independen, tiga hari, satu ruangan. 14 pembicara, 8 track, 3.000 peserta.');

        $navLinks = [
            ['label' => 'Tiket', 'href' => '#tiket'],
            ['label' => 'Pembicara', 'href' => '#pembicara'],
            ['label' => 'Jadwal', 'href' => '#jadwal'],
            ['label' => 'Lokasi', 'href' => '#lokasi'],
        ];

        $footerLinks = [
            ['label' => 'Tentang', 'href' => '#hero'],
            ['label' => 'Kontak', 'href' => '#lokasi'],
            ['label' => 'Press kit', 'href' => '#'],
            ['label' => 'Privasi', 'href' => '#'],
            ['label' => 'Syarat', 'href' => '#'],
            ['label' => 'Kode Etik', 'href' => '#'],
        ];
    @endphp

    <div
        class="devtalk"
        data-preview-root="event-1"
        style="--tmpl-bg: oklch(8% 0.005 140); --tmpl-fg: oklch(98% 0.005 140); --tmpl-muted: oklch(70% 0.01 140); --tmpl-border: oklch(20% 0.02 140); --tmpl-surface: oklch(14% 0.02 140); --tmpl-surface-elevated: oklch(18% 0.02 140); --tmpl-accent: oklch(85% 0.22 130); --tmpl-accent-soft: oklch(35% 0.15 130); --tmpl-accent-fg: oklch(8% 0.005 140); --tmpl-bg-elevated: oklch(18% 0.02 140); --tmpl-font-display: 'PP Editorial New', 'Playfair Display', Georgia, serif; --tmpl-font-body: 'Inter', system-ui, sans-serif; --tmpl-font-mono: 'JetBrains Mono', monospace; --tmpl-h1: clamp(3rem, 8vw, 7.5rem); --tmpl-h2: clamp(2rem, 4vw, 3.25rem); --tmpl-body-size: clamp(0.95rem, 1vw, 1rem); --tmpl-body-line-height: 1.55; --tmpl-h1-weight: 500; background: oklch(8% 0.005 140); color: oklch(98% 0.005 140); font-family: 'Inter', system-ui, sans-serif; font-size: clamp(0.95rem, 1vw, 1rem); line-height: 1.55;"
    >
        <a class="devtalk-skip-link" href="#main">Lewat ke konten</a>

        <x-catalog.tmpl-navbar
            brand="DevTalk 2026"
            :links="$navLinks"
            accent="var(--tmpl-accent)"
            variant="glass"
        />

        <div id="main">
            <!-- 1. HERO + 3D + MARQUEE -->
            <section class="devtalk-hero" id="hero">
                <div class="devtalk-hero__3d">
                    <x-catalog.tmpl-experience-canvas
                        preset="particle-morph"
                        accent="#A4DD00"
                        intensity="balanced"
                    />
                </div>
                <div class="devtalk-hero__content" data-hero-content>
                    <p class="devtalk-hero__eyebrow tpl-mono">17-19 SEPTEMBER 2026 &middot; JIEXPO KEMAYORAN, JAKARTA</p>
                    <h1 class="devtalk-hero__h1 tpl-h1 text-balance">DevTalk</h1>
                    <p class="devtalk-hero__subtitle">
                        Konferensi developer independen, tiga hari, satu ruangan. 14 pembicara, 8 track, 3.000 peserta.
                    </p>
                    <div class="devtalk-hero__cta">
                        <a href="#tiket" class="devtalk-btn devtalk-btn--primary">
                            Beli tiket
                            <x-catalog.tmpl-icon name="i-lucide-arrow-down" class="w-4 h-4" />
                        </a>
                        <a href="#pembicara" class="devtalk-btn devtalk-btn--ghost">Lihat lineup</a>
                    </div>
                </div>
                <x-catalog.tmpl-marquee
                    :items="['TIKET', 'LINEUP', 'DAFTAR', 'TIKET', 'LINEUP', 'DAFTAR', 'TIKET', 'LINEUP']"
                    accent="var(--tmpl-accent)"
                    speed="fast"
                    class="devtalk-hero__marquee"
                />
            </section>

            <!-- 2. COUNTDOWN -->
            <section class="devtalk-countdown-section" data-reveal="fade-up">
                <x-catalog.tmpl-countdown
                    target="2026-09-17T09:00:00+07:00"
                    label="Pintu dibuka dalam"
                    expired-message="Sedang berlangsung"
                    variant="blocks"
                />
            </section>

            <!-- 3. PEMBICARA -->
            <section id="pembicara" class="devtalk-section devtalk-speakers-section">
                <div class="devtalk-section__head">
                    <p class="devtalk-eyebrow tpl-mono">PEMBICARA</p>
                    <h2 class="tpl-h2 text-balance">Dua belas pembicara. Semua menulis kode untuk hidup.</h2>
                    <p class="devtalk-section__sub">Tidak ada keynote dari orang yang tidak pernah push ke production.</p>
                </div>
                <div class="devtalk-speakers-grid" data-reveal="stagger-children">
                    @foreach ($speakers as $sp)
                        <div class="devtalk-speaker-card">
                            <div class="devtalk-speaker-card__avatar">
                                <span class="devtalk-speaker-card__initial">{{ mb_substr($sp['name'], 0, 1) }}</span>
                            </div>
                            <div class="devtalk-speaker-card__info">
                                <p class="devtalk-speaker-card__name">{{ $sp['name'] }}</p>
                                <p class="devtalk-speaker-card__role tpl-mono">{{ $sp['role'] }} &#64; {{ $sp['company'] }}</p>
                                <p class="devtalk-speaker-card__talk">{{ $sp['talk'] }}</p>
                                <p class="devtalk-speaker-card__time tpl-mono">{{ $sp['time'] }} WIB &middot; {{ $sp['track'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- 4-6. DAY TABS + SCHEDULE -->
            <section id="jadwal" class="devtalk-section devtalk-schedule-section">
                <div class="devtalk-section__head">
                    <p class="devtalk-eyebrow tpl-mono">JADWAL</p>
                    <h2 class="tpl-h2 text-balance">Tiga hari, empat slot, satu panggung utama.</h2>
                    <p class="devtalk-section__sub">Klik sel untuk melihat detail talk.</p>
                </div>

                <div class="devtalk-day-tabs" role="tablist">
                    @foreach ($dayThemes as $i => $day)
                        <button
                            type="button"
                            role="tab"
                            aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                            class="devtalk-day-tab {{ $i === 0 ? 'devtalk-day-tab--active' : '' }}"
                            data-day-tab="{{ $i }}"
                            data-day-label="{{ $day['label'] }}"
                            data-day-theme="{{ $day['theme'] }}"
                            data-day-date="{{ $day['date'] }}"
                        >
                            <span class="devtalk-day-tab__label tpl-mono">{{ $day['label'] }}</span>
                            <span class="devtalk-day-tab__theme">{{ $day['theme'] }}</span>
                            <span class="devtalk-day-tab__date tpl-mono">{{ $day['date'] }}</span>
                        </button>
                    @endforeach
                </div>

                <p class="devtalk-schedule-theme tpl-mono" data-day-theme-line>
                    {{ $dayThemes[0]['label'] }}. {{ $dayThemes[0]['theme'] }}. {{ $dayThemes[0]['date'] }}.
                </p>

                <div data-reveal="stagger-children">
                    @foreach ($scheduleByDay as $di => $rows)
                        <div class="devtalk-schedule-grid" data-schedule-day="{{ $di }}" @if ($di !== 0) hidden @endif>
                            <div class="devtalk-schedule-header tpl-mono">
                                <span class="devtalk-schedule-time-label">Waktu</span>
                                @foreach ($trackNames as $track)
                                    <span class="devtalk-schedule-track-label">{{ $track }}</span>
                                @endforeach
                            </div>
                            @foreach ($rows as $row)
                                <div class="devtalk-schedule-row">
                                    <span class="devtalk-schedule-time tpl-mono">{{ $row['time'] }} WIB</span>
                                    @foreach ($row['cells'] as $cell)
                                        @if ($cell)
                                            <button
                                                type="button"
                                                class="devtalk-schedule-cell"
                                                data-speaker-id="{{ $cell['id'] }}"
                                                aria-pressed="false"
                                            >
                                                <p class="devtalk-schedule-cell__title">{{ $cell['talk'] }}</p>
                                                <p class="devtalk-schedule-cell__speaker tpl-mono">{{ $cell['name'] }}</p>
                                                <p class="devtalk-schedule-cell__company tpl-mono">{{ $cell['company'] }}</p>
                                            </button>
                                        @else
                                            <button type="button" class="devtalk-schedule-cell devtalk-schedule-cell--empty" disabled>
                                                <span class="devtalk-schedule-cell__empty-label tpl-mono">-</span>
                                            </button>
                                        @endif
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                <div class="devtalk-detail-panel" data-detail-panel hidden>
                    @foreach ($speakers as $sp)
                        <div class="devtalk-detail-panel__inner" data-detail-id="{{ $sp['id'] }}" hidden>
                            <button type="button" class="devtalk-detail-panel__close" data-detail-close aria-label="Tutup">
                                <x-catalog.tmpl-icon name="i-lucide-x" class="w-4 h-4" />
                            </button>
                            <p class="devtalk-detail-panel__time tpl-mono">{{ $sp['time'] }} WIB &middot; {{ $dayThemes[$sp['day']]['label'] }} &middot; {{ $sp['track'] }}</p>
                            <h3 class="devtalk-detail-panel__title tpl-h2">{{ $sp['talk'] }}</h3>
                            <p class="devtalk-detail-panel__speaker">{{ $sp['name'] }}, {{ $sp['role'] }} di {{ $sp['company'] }}</p>
                            <p class="devtalk-detail-panel__bio">{{ $sp['bio'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- 7. TICKET TIERS -->
            <section id="tiket" class="devtalk-section devtalk-tickets-section">
                <div class="devtalk-section__head">
                    <p class="devtalk-eyebrow tpl-mono">TIKET</p>
                    <h2 class="tpl-h2 text-balance">Empat tingkatan, satu untuk setiap situasi.</h2>
                </div>
                <div class="devtalk-tiers">
                    @foreach ($tiers as $tier)
                        <div
                            class="devtalk-tier {{ $tier['key'] === 'earlybird' ? 'devtalk-tier--selected' : '' }} {{ $tier['key'] === 'vip' ? 'devtalk-tier--vip' : '' }}"
                            role="radio"
                            aria-checked="{{ $tier['key'] === 'earlybird' ? 'true' : 'false' }}"
                            tabindex="0"
                            data-tier="{{ $tier['key'] }}"
                            data-tier-name="{{ $tier['name'] }}"
                            data-tier-price="{{ $tier['priceLabel'] }}"
                        >
                            @if ($tier['key'] === 'vip')
                                <span class="devtalk-tier__ribbon tpl-mono">TERBATAS</span>
                            @endif
                            <p class="devtalk-tier__name tpl-mono">{{ mb_strtoupper($tier['name']) }}</p>
                            <p class="devtalk-tier__price">
                                <span class="tpl-h1">{{ $tier['priceLabel'] }}</span>
                            </p>
                            <p class="devtalk-tier__desc">{{ $tier['desc'] }}</p>
                            <ul class="devtalk-tier__features">
                                @foreach ($tier['features'] as $feature)
                                    <li>
                                        <x-catalog.tmpl-icon name="i-lucide-check" class="w-3 h-3 devtalk-tier__check" />
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                            @if ($tier['key'] === 'earlybird')
                                <div class="devtalk-tier__spots tpl-mono" data-spots>
                                    Sisa <span data-spots-count>200</span> tiket
                                </div>
                            @endif
                            <button
                                type="button"
                                class="devtalk-tier__cta {{ $tier['key'] === 'earlybird' ? 'devtalk-tier__cta--active' : '' }}"
                                data-tier-cta
                            >
                                {{ $tier['key'] === 'earlybird' ? 'Dipilih' : 'Pilih' }}
                            </button>
                        </div>
                    @endforeach
                </div>
                <div class="devtalk-tickets-cta">
                    <a
                        href="{{ $ticketWaUrl }}"
                        target="_blank"
                        rel="noopener"
                        class="devtalk-btn devtalk-btn--primary devtalk-btn--lg"
                        data-ticket-cta
                    >
                        <span data-ticket-cta-label>Beli tiket Early Bird via WhatsApp</span>
                        <x-catalog.tmpl-icon name="i-lucide-arrow-up-right" class="w-4 h-4" />
                    </a>
                </div>
            </section>

            <!-- 8. ADD TO CALENDAR -->
            <section class="devtalk-section devtalk-calendar-section" data-reveal="fade-up">
                <div class="devtalk-calendar">
                    <p class="devtalk-eyebrow tpl-mono">TAMBAH KE KALENDER</p>
                    <p class="devtalk-calendar__dates tpl-mono">2026-09-17 &rarr; 2026-09-19, WIB</p>
                    <div class="devtalk-calendar__actions">
                        <button type="button" class="devtalk-btn devtalk-btn--primary" data-ics-download>
                            <x-catalog.tmpl-icon name="i-lucide-download" class="w-4 h-4" />
                            .ics
                        </button>
                        <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener" class="devtalk-btn devtalk-btn--ghost">
                            <x-catalog.tmpl-icon name="i-lucide-calendar" class="w-4 h-4" />
                            Google Calendar
                        </a>
                    </div>
                </div>
            </section>

            <!-- 9. SPONSORS -->
            <section class="devtalk-section devtalk-sponsors-section" data-reveal="fade-up">
                <div class="devtalk-section__head">
                    <p class="devtalk-eyebrow tpl-mono">MITRA</p>
                    <h2 class="tpl-h2 text-balance">Terima kasih kepada mitra DevTalk 2026.</h2>
                </div>
                <div class="devtalk-sponsor-tiers">
                    @foreach ($sponsorTiers as $group)
                        <div class="devtalk-sponsor-group">
                            <p class="devtalk-sponsor-group__label tpl-mono">{{ $group['tier'] }}</p>
                            <div class="devtalk-sponsor-group__logos">
                                @foreach ($group['sponsors'] as $sponsor)
                                    <div class="devtalk-sponsor-logo">
                                        <span class="devtalk-sponsor-logo__name">{{ $sponsor['name'] }}</span>
                                        <span class="devtalk-sponsor-logo__desc">{{ $sponsor['desc'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- 10. LOKASI -->
            <section id="lokasi" class="devtalk-section devtalk-location-section">
                <div class="devtalk-section__head">
                    <p class="devtalk-eyebrow tpl-mono">LOKASI</p>
                    <h2 class="tpl-h2 text-balance">JIExpo Kemayoran, Jakarta.</h2>
                </div>
                <div class="devtalk-location-grid" data-reveal="stagger-children">
                    <x-catalog.tmpl-map
                        label="JIExpo Kemayoran"
                        address="Jl. Benyamin Suaeb, Kemayoran"
                        city="Jakarta Pusat 10620"
                        :lat="-6.1577"
                        :lng="106.8444"
                        accent="#A4DD00"
                        google-maps-url="https://maps.google.com/?q=JIExpo+Kemayoran+Jakarta"
                    />
                    <div class="devtalk-location-info">
                        <p class="devtalk-location-info__venue">JIExpo Kemayoran</p>
                        <address class="devtalk-location-info__addr">
                            Jl. Benyamin Suaeb, Kemayoran,<br>Jakarta Pusat 10620
                        </address>
                        <p class="devtalk-location-info__transit">
                            Transit: KRL Stasiun Kemayoran (5 menit jalan kaki), TransJakarta Halte JIExpo.
                        </p>
                        <a href="https://maps.google.com/?q=JIExpo+Kemayoran+Jakarta" target="_blank" rel="noopener" class="devtalk-btn devtalk-btn--ghost devtalk-btn--sm">
                            Buka di Maps
                            <x-catalog.tmpl-icon name="i-lucide-arrow-up-right" class="w-3.5 h-3.5" />
                        </a>
                    </div>
                </div>

                <!-- Sponsor CTA -->
                <div class="devtalk-sponsor-cta">
                    <h3 class="tpl-h2">Ingin jadi sponsor?</h3>
                    <p>Hubungi kami untuk paket sponsorship.</p>
                    <x-catalog.tmpl-form
                        :fields="[
                            ['key' => 'company', 'label' => 'Nama perusahaan', 'type' => 'text', 'required' => true],
                            ['key' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
                            ['key' => 'message', 'label' => 'Pesan', 'type' => 'textarea', 'placeholder' => 'Tier yang diminati, pertanyaan, dll.'],
                        ]"
                        submit-label="Kirim ke WhatsApp"
                        whatsapp-phone="6285188627365"
                        whatsapp-message-prefix="Halo, saya ingin bertanya tentang sponsorship DevTalk 2026:"
                        accent="#A4DD00"
                    />
                </div>
            </section>
        </div>

        <x-catalog.tmpl-footer
            data-reveal="fade-up"
            brand-name="DevTalk 2026"
            variant="columns"
            accent="#A4DD00"
            :links="$footerLinks"
            signature="Dibuat oleh AjoClub. Dibuat di Jakarta, di-deploy di Singapura."
        />

        <x-catalog.tmpl-whatsapp-fab
            template-name="DevTalk 2026"
            template-category="event"
        />
    </div>
@endsection
