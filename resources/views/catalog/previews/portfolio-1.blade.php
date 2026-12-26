@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/portfolio-1.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/portfolio-1.js'])
@endpush

@section('content')
    @php
        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 800; line-height: 0.98; letter-spacing: -0.035em; font-style: normal;';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 800; line-height: 1.05; letter-spacing: -0.035em; font-style: normal;';
        $monoStyle = 'font-family: var(--tmpl-font-mono);';

        $navLinks = [
            ['label' => 'Karya', 'href' => '#karya'],
            ['label' => 'Layanan', 'href' => '#layanan'],
            ['label' => 'Proses', 'href' => '#proses'],
            ['label' => 'Tim', 'href' => '#tim'],
            ['label' => 'Kontak', 'href' => '#kontak'],
        ];

        $contactFields = [
            ['key' => 'name', 'label' => 'Nama lengkap', 'type' => 'text', 'placeholder' => 'Misal: Putri', 'required' => true],
            ['key' => 'company', 'label' => 'Perusahaan / brand', 'type' => 'text', 'placeholder' => 'Misal: Fore Coffee'],
            ['key' => 'email', 'label' => 'Email', 'type' => 'email', 'placeholder' => 'kamu@perusahaan.com', 'required' => true],
            ['key' => 'project', 'label' => 'Apa yang kamu butuhin?', 'type' => 'textarea', 'placeholder' => 'Ceritain proyeknya, target user, dan kira-kira timeline.', 'required' => true],
            ['key' => 'budget', 'label' => 'Kira-kira budget?', 'type' => 'select', 'options' => ['< Rp 50 juta', 'Rp 50-200 juta', 'Rp 200 juta+', 'Belum tahu']],
        ];

        $cases = [
            ['slug' => 'fore-coffee', 'name' => 'Fore Coffee', 'year' => 2024, 'discipline' => 'Produk', 'tag' => 'Produk', 'color' => 'var(--t-brand)', 'desc' => 'Redesign app mobile ordering-250+ outlet.', 'outcome' => '+24% repeat order dalam 3 bulan.'],
            ['slug' => 'erigo', 'name' => 'Erigo', 'year' => 2024, 'discipline' => 'Brand', 'tag' => 'Brand', 'color' => 'var(--t-brand)', 'desc' => 'Refresh logo dan visual system-apparel lokal Bandung.', 'outcome' => '18 social mentions dalam minggu pertama.'],
            ['slug' => 'janji-jiwa', 'name' => 'Janji Jiwa', 'year' => 2023, 'discipline' => 'Brand', 'tag' => 'Brand', 'color' => 'var(--t-brand)', 'desc' => 'Packaging refresh-50 SKU kopi kemasan.', 'outcome' => 'Distribusi ke 200+ retail.'],
            ['slug' => 'cottonink', 'name' => 'Cottonink', 'year' => 2023, 'discipline' => 'Web', 'tag' => 'Web', 'color' => 'var(--t-web)', 'desc' => 'E-commerce redesign-fashion modest wear.', 'outcome' => '-38% cart abandonment.'],
            ['slug' => 'xendit', 'name' => 'Xendit', 'year' => 2023, 'discipline' => 'UX', 'tag' => 'UX', 'color' => 'var(--t-dash)', 'desc' => 'Dashboard redesign-developer portal payment gateway.', 'outcome' => '-22% support tickets.'],
            ['slug' => 'brodo', 'name' => 'Brodo', 'year' => 2022, 'discipline' => 'Brand', 'tag' => 'Brand', 'color' => 'var(--t-brand)', 'desc' => 'Naming dan identity-sepatu lokal Bandung.', 'outcome' => 'Diliput 6 media dalam sebulan.'],
            ['slug' => 'sasc', 'name' => 'SASC', 'year' => 2022, 'discipline' => 'Produk', 'tag' => 'Produk', 'color' => 'var(--t-brand)', 'desc' => 'App tracking logistik-brand beauty.', 'outcome' => 'Dipakai 15 cabang.'],
            ['slug' => 'privy', 'name' => 'Privy', 'year' => 2022, 'discipline' => 'UX', 'tag' => 'UX', 'color' => 'var(--t-dash)', 'desc' => 'Redesign flow e-signature-startup B2B.', 'outcome' => 'Completion rate 71% menjadi 89%.'],
        ];

        $filterTags = ['Semua', 'UX', 'Brand', 'Produk', 'Web'];

        $services = [
            ['num' => '01', 'title' => 'Riset Pengguna', 'desc' => 'Wawancara, journey mapping, usability testing.', 'cta' => 'Lihat 3 riset →'],
            ['num' => '02', 'title' => 'Desain Produk', 'desc' => 'UX, UI, prototyping, design system.', 'cta' => 'Lihat 5 produk →'],
            ['num' => '03', 'title' => 'Desain Merek', 'desc' => 'Logo, typography, color, guidelines.', 'cta' => 'Lihat 4 rebrand →'],
            ['num' => '04', 'title' => 'Pengembangan Web', 'desc' => 'Nuxt, Next, Astro, SvelteKit.', 'cta' => 'Lihat 6 web →'],
            ['num' => '05', 'title' => 'Pengembangan Mobile', 'desc' => 'React Native, native iOS dan Android.', 'cta' => 'Lihat 3 app →'],
            ['num' => '06', 'title' => 'Konsultan', 'desc' => 'Audit, strategi, mentoring tim internal.', 'cta' => 'Lihat 2 audit →'],
        ];

        $processSteps = [
            ['step' => '01', 'title' => 'Riset', 'weeks' => '3 minggu', 'desc' => 'Wawancara user, journey mapping, competitive audit.'],
            ['step' => '02', 'title' => 'Eksplorasi', 'weeks' => '2 minggu', 'desc' => 'Sketch, wireframe, eksplorasi visual.'],
            ['step' => '03', 'title' => 'Desain & uji', 'weeks' => '6 minggu', 'desc' => 'Hi-fi, prototype, usability test 3 putaran.'],
            ['step' => '04', 'title' => 'Peluncuran', 'weeks' => '4 minggu', 'desc' => 'Engineer handoff, monitoring 30 hari.'],
        ];

        $klienRow1 = ['Fore Coffee', 'Erigo', 'Xendit', 'Brodo', 'Bittersweet by Najla', 'Privy', 'Hijack', 'SASC'];
        $klienRow2 = ['Janji Jiwa', 'Cottonink', 'Mekari', 'Kaum', 'Otten', 'AMUZ', 'BukuKas', 'Spike'];

        $founders = [
            ['name' => 'Maya Kusuma', 'role' => 'Founder, design lead', 'bio' => 'Ex Tokopedia.', 'handle' => '@mayakusuma', 'gradient' => 'linear-gradient(135deg, #4A8CFF 0%, #2563EB 100%)'],
            ['name' => 'Andika Wirajaya', 'role' => 'Founder, engineering', 'bio' => 'Ex Gojek.', 'handle' => '@andikaw', 'gradient' => 'linear-gradient(135deg, #06B6D4 0%, #0284C7 100%)'],
            ['name' => 'Ratna Halim', 'role' => 'Co-founder, brand', 'bio' => 'Ex Ogilvy.', 'handle' => '@ratnahalim', 'gradient' => 'linear-gradient(135deg, #8B5CF6 0%, #6D28D9 100%)'],
            ['name' => 'Bayu Pratama', 'role' => 'Co-founder, ops', 'bio' => 'Ex Dentsu.', 'handle' => '@bayup', 'gradient' => 'linear-gradient(135deg, #F59E0B 0%, #D97706 100%)'],
        ];

        $awards = [
            ['pub' => 'Awwwards', 'award' => 'SOTD', 'year' => 2024, 'project' => 'Fore Coffee'],
            ['pub' => 'Awwwards', 'award' => 'HM', 'year' => 2024, 'project' => 'Erigo'],
            ['pub' => 'FWA', 'award' => 'Of The Day', 'year' => 2023, 'project' => 'Janji Jiwa'],
            ['pub' => 'Behance', 'award' => 'Featured', 'year' => 2023, 'project' => 'Xendit'],
            ['pub' => 'Awwwards', 'award' => 'SOTD', 'year' => 2022, 'project' => 'Brodo'],
            ['pub' => 'CSS Design Awards', 'award' => 'SOTD', 'year' => 2023, 'project' => 'Cottonink'],
            ['pub' => 'FWA', 'award' => 'Of The Day', 'year' => 2022, 'project' => 'SASC'],
            ['pub' => 'Awwwards', 'award' => 'SOTD', 'year' => 2021, 'project' => 'Internal'],
            ['pub' => 'Behance', 'award' => 'Featured', 'year' => 2022, 'project' => 'Studio'],
            ['pub' => 'Type Directors Club', 'award' => 'Award', 'year' => 2023, 'project' => 'Typography'],
            ['pub' => 'Awwwards', 'award' => 'HM', 'year' => 2020, 'project' => 'Early Work'],
            ['pub' => 'Indigo Design', 'award' => 'Award', 'year' => 2021, 'project' => 'Brand'],
        ];

        $stats = [
            ['label' => 'Tahun', 'value' => 5, 'suffix' => ''],
            ['label' => 'Proyek', 'value' => 47, 'suffix' => ''],
            ['label' => 'Klien', 'value' => 38, 'suffix' => ''],
            ['label' => 'Industri', 'value' => 6, 'suffix' => ''],
        ];
    @endphp

    <div
        class="grapiku"
        data-preview-root="portfolio-1"
        style="--tmpl-bg: oklch(12% 0.02 250); --tmpl-fg: oklch(98% 0.005 250); --tmpl-muted: oklch(70% 0.01 250); --tmpl-border: oklch(22% 0.02 250); --tmpl-surface: oklch(16% 0.02 250); --tmpl-surface-elevated: oklch(20% 0.02 250); --tmpl-accent: oklch(72% 0.18 250); --tmpl-accent-soft: oklch(30% 0.12 250); --tmpl-accent-fg: oklch(10% 0.02 250); --tmpl-bg-elevated: oklch(20% 0.02 250); --tmpl-font-display: 'Inter', system-ui, sans-serif; --tmpl-font-body: 'Inter', system-ui, sans-serif; --tmpl-font-mono: 'JetBrains Mono', monospace; --tmpl-h1: clamp(3rem, 8vw, 7.5rem); --tmpl-h2: clamp(2rem, 4vw, 3rem); --tmpl-body-size: clamp(0.95rem, 1vw, 1rem); --tmpl-body-line-height: 1.55; background: oklch(12% 0.02 250); color: oklch(98% 0.005 250); font-family: 'Inter', system-ui, sans-serif; font-size: clamp(0.95rem, 1vw, 1rem); line-height: 1.55;"
    >
        <a class="skip-link" href="#main">Lewat ke konten</a>

        <x-catalog.tmpl-navbar
            brand="Grapiku"
            :links="$navLinks"
            accent="var(--tmpl-accent)"
            variant="glass"
            :show-theme-toggle="false"
        />

        <main id="main">
            <!-- 1. HERO - Particle-morph 3D -->
            <section id="grapiku-hero" class="gp-hero" data-hero style="view-transition-name: hero-portfolio-1;">
                <x-catalog.tmpl-experience-canvas
                    preset="particle-morph"
                    accent="#4A8CFF"
                    intensity="immersive"
                    label="Grapiku"
                    class="gp-hero__canvas"
                />
                <div class="gp-hero__gradient" aria-hidden="true"></div>
                <div class="gp-hero__content">
                    <p class="gp-meta" style="{{ $monoStyle }}">Studio desain - Bandung - 2021-</p>
                    <h1 style="{{ $h1Style }}" class="gp-h1 text-balance">
                        Bikin brand<br>yang jalan.
                    </h1>
                    <p class="gp-hero__sub">
                        4 orang. Brand, web, dashboard.
                    </p>
                    <p class="gp-hero__badge" style="{{ $monoStyle }}">47 proyek - 38 klien - 6 industri - 5 tahun</p>
                    <div class="gp-hero__ctas">
                        <a href="#karya" class="gp-btn gp-btn--primary">Lihat studi kasus</a>
                        <a href="#kontak" class="gp-btn gp-btn--ghost">Bicara langsung</a>
                    </div>
                </div>
                <div class="gp-hero__scroll" data-hero-scroll style="{{ $monoStyle }}">
                    <span class="gp-hero__scroll-line"></span>
                    Scroll
                </div>
            </section>

            <!-- 2. STATS - Counter animation -->
            <section id="grapiku-stats" class="gp-stats" data-stats>
                @foreach ($stats as $s)
                    <div class="gp-stat">
                        <span class="gp-stat__value" style="{{ $h1Style }}" data-counter data-count="{{ $s['value'] }}">0</span>
                        <span class="gp-stat__label" style="{{ $monoStyle }}">{{ $s['label'] }}</span>
                    </div>
                @endforeach
            </section>

            <!-- 3. STUDI KASUS - 8 cards -->
            <section id="karya" class="gp-section">
                <div class="gp-section__head">
                    <p class="gp-meta" style="{{ $monoStyle }}">Studi kasus</p>
                    <h2 style="{{ $h2Style }}" class="text-balance">
                        08 proyek pilihan.
                    </h2>
                </div>

                <div class="gp-filters">
                    @foreach ($filterTags as $tag)
                        <button
                            type="button"
                            class="gp-filter{{ $tag === 'Semua' ? ' gp-filter--active' : '' }}"
                            data-case-filter="{{ $tag }}"
                            aria-pressed="{{ $tag === 'Semua' ? 'true' : 'false' }}"
                        >{{ $tag }}</button>
                    @endforeach
                    <span class="gp-filter__count" style="{{ $monoStyle }}" data-case-count>Menampilkan {{ count($cases) }} dari {{ count($cases) }}</span>
                </div>

                <div class="gp-cases">
                    @foreach ($cases as $c)
                        <article class="gp-case" data-case-tag="{{ $c['tag'] }}">
                            <div class="gp-case__cover" style="background: linear-gradient(135deg, {{ $c['color'] }} 0%, var(--tmpl-bg) 100%);">
                                <span class="gp-case__tag" style="{{ $monoStyle }}">{{ $c['discipline'] }}</span>
                            </div>
                            <div class="gp-case__info">
                                <div class="gp-case__head">
                                    <h3 class="gp-case__name">{{ $c['name'] }}</h3>
                                    <span class="gp-case__year" style="{{ $monoStyle }}">{{ $c['year'] }}</span>
                                </div>
                                <p class="gp-case__desc">{{ $c['desc'] }}</p>
                                <p class="gp-case__outcome">{{ $c['outcome'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <!-- 4. LAYANAN - 6 cards -->
            <section id="layanan" class="gp-section gp-section--alt">
                <div class="gp-section__head">
                    <p class="gp-meta" style="{{ $monoStyle }}">Layanan</p>
                    <h2 style="{{ $h2Style }}" class="text-balance">Layanan.</h2>
                </div>
                <div class="gp-services">
                    @foreach ($services as $s)
                        <article class="gp-service">
                            <span class="gp-service__num" style="{{ $monoStyle }}">{{ $s['num'] }}</span>
                            <h3 class="gp-service__title">{{ $s['title'] }}</h3>
                            <p class="gp-service__desc">{{ $s['desc'] }}</p>
                            <span class="gp-service__cta" style="{{ $monoStyle }}">{{ $s['cta'] }}</span>
                        </article>
                    @endforeach
                </div>
            </section>

            <!-- 5. CARA KERJA - 4 steps -->
            <section id="proses" class="gp-section">
                <div class="gp-section__head">
                    <p class="gp-meta" style="{{ $monoStyle }}">Cara kerja</p>
                    <h2 style="{{ $h2Style }}" class="text-balance">Empat langkah. Tanpa drama.</h2>
                </div>
                <div class="gp-process">
                    @foreach ($processSteps as $step)
                        <article class="gp-step">
                            <span class="gp-step__num" style="{{ $h1Style }}">{{ $step['step'] }}</span>
                            <h3 class="gp-step__title">{{ $step['title'] }}</h3>
                            <p class="gp-step__desc">{{ $step['desc'] }}</p>
                            <span class="gp-step__weeks" style="{{ $monoStyle }}">{{ $step['weeks'] }}</span>
                        </article>
                    @endforeach
                </div>
            </section>

            <!-- 6. KLIEN MARQUEE - 16 names -->
            <section class="gp-section gp-klien" data-reveal="fade-up">
                <div class="gp-section__head">
                    <p class="gp-meta" style="{{ $monoStyle }}">Klien</p>
                    <h2 style="{{ $h2Style }}" class="text-balance">
                        Klien kami.
                    </h2>
                </div>
                <div class="gp-marquee-wrap" data-reveal="fade-up">
                    <x-catalog.tmpl-marquee
                        :items="$klienRow1"
                        separator="-"
                        direction="left"
                        speed="slow"
                        accent="var(--tmpl-accent)"
                    />
                    <div class="gp-marquee-gap" data-reveal="fade-up"></div>
                    <x-catalog.tmpl-marquee
                        :items="$klienRow2"
                        separator="-"
                        direction="right"
                        speed="slow"
                        accent="var(--tmpl-accent)"
                    />
                </div>
            </section>

            <!-- 7. TIM - 4 founders -->
            <section id="tim" class="gp-section gp-section--alt">
                <div class="gp-section__head">
                    <p class="gp-meta" style="{{ $monoStyle }}">Tim</p>
                    <h2 style="{{ $h2Style }}" class="text-balance">
                        4 orang. Bandung.
                    </h2>
                    <p class="gp-section__sub">Dengerin, mikir, ship.</p>
                </div>
                <div class="gp-team">
                    @foreach ($founders as $f)
                        <article class="gp-founder">
                            <div class="gp-founder__avatar" style="background: {{ $f['gradient'] }};"></div>
                            <h3 class="gp-founder__name">{{ $f['name'] }}</h3>
                            <p class="gp-founder__role" style="{{ $monoStyle }}">{{ $f['role'] }}</p>
                            <p class="gp-founder__bio">{{ $f['bio'] }}</p>
                            <a
                                class="gp-founder__handle"
                                style="{{ $monoStyle }}"
                                href="https://instagram.com/{{ ltrim($f['handle'], '@') }}"
                                target="_blank"
                                rel="noopener"
                            >{{ $f['handle'] }}</a>
                        </article>
                    @endforeach
                </div>
            </section>

            <!-- 8. PENGHARGAAN - 12 grid -->
            <section class="gp-section" data-reveal="fade-up">
                <div class="gp-section__head">
                    <p class="gp-meta" style="{{ $monoStyle }}">Penghargaan</p>
                    <h2 style="{{ $h2Style }}" class="text-balance">
                        Diakui publikasi global.
                    </h2>
                </div>
                <div class="gp-awards">
                    @foreach ($awards as $a)
                        <article class="gp-award">
                            <span class="gp-award__pub" style="{{ $monoStyle }}">{{ $a['pub'] }}</span>
                            <span class="gp-award__name">{{ $a['award'] }}</span>
                            <span class="gp-award__year" style="{{ $monoStyle }}">{{ $a['year'] }}</span>
                            <span class="gp-award__project">{{ $a['project'] }}</span>
                        </article>
                    @endforeach
                </div>
            </section>

            <!-- 9. TULIS KE KAMI - Contact -->
            <section id="kontak" class="gp-section gp-section--alt gp-contact">
                <div class="gp-contact__grid" data-reveal="stagger-children">
                    <div class="gp-contact__form-side">
                        <p class="gp-meta" style="{{ $monoStyle }}">Tulis ke kami</p>
                        <h2 style="{{ $h2Style }}" class="text-balance">Mau mulai?</h2>
                        <p class="gp-contact__sub">
                            Balas 24 jam. Konsultasi gratis.
                        </p>
                        <x-catalog.tmpl-form
                            :fields="$contactFields"
                            submit-label="Kirim brief →"
                            whatsapp-message-prefix="Halo Grapiku, saya ingin ngobrol soal proyek:"
                            accent="#2563EB"
                        />
                    </div>
                    <div class="gp-contact__info-side">
                        <div class="gp-contact__info-block">
                            <span class="gp-contact__info-label" style="{{ $monoStyle }}">WhatsApp</span>
                            <a class="gp-contact__info-value" href="https://wa.me/6285188627365" target="_blank" rel="noopener">+62 851-8862-7365</a>
                        </div>
                        <div class="gp-contact__info-block">
                            <span class="gp-contact__info-label" style="{{ $monoStyle }}">Email</span>
                            <a class="gp-contact__info-value" href="mailto:hello@grapiku.id">hello@grapiku.id</a>
                        </div>
                        <div class="gp-contact__info-block">
                            <span class="gp-contact__info-label" style="{{ $monoStyle }}">Lokasi</span>
                            <p class="gp-contact__info-value">Bandung, Senin-Jumat 09-18 WIB</p>
                        </div>
                        <div class="gp-contact__info-block">
                            <span class="gp-contact__info-label" style="{{ $monoStyle }}">Sosial</span>
                            <div class="gp-contact__socials">
                                <a href="https://instagram.com/grapiku" target="_blank" rel="noopener">Instagram</a>
                                <a href="https://behance.net/grapiku" target="_blank" rel="noopener">Behance</a>
                                <a href="https://are.na/grapiku" target="_blank" rel="noopener">Are.na</a>
                                <a href="https://x.com/grapiku" target="_blank" rel="noopener">X</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <x-catalog.tmpl-footer
            data-reveal="fade-up"
            brand-name="Grapiku"
            variant="columns"
            :links="$navLinks"
            :marquee-items="['Grapiku', 'Bandung', '2021', 'Brand', 'Web', 'Dashboard', 'Mobile', '3D']"
            signature="© 2021-2026 Grapiku Studio. Buat orang yang serius sama brand-nya."
            accent="#2563EB"
        />

        <x-catalog.tmpl-whatsapp-fab
            template-name="Grapiku"
            template-category="portfolio"
        />
    </div>
@endsection
