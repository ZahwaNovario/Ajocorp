@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/saas-3.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/saas-3.js'])
@endpush

@section('content')
    @php
        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 600; line-height: 1; letter-spacing: -0.03em; font-style: italic;';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 600; line-height: 1.05; letter-spacing: -0.03em; font-style: italic;';
        $monoStyle = 'font-family: var(--tmpl-font-mono);';

        $washes = [
            'hero' => 'oklch(0.95 0.04 300)',
            'marquee' => 'oklch(0.97 0.03 80)',
            'features' => 'oklch(0.95 0.03 180)',
            'pricing' => 'oklch(0.95 0.04 140)',
            'testimonials' => 'oklch(0.96 0.03 15)',
            'faq' => 'oklch(0.96 0.01 250)',
            'cta' => 'oklch(0.98 0.008 85)',
        ];

        $klien = [
            'Kopi Tanpa Nama', 'Sasana Visual', 'Bilik Kreasi', 'Lumina Works',
            'Arsitek Lokal', 'Aksara Co.', 'Kolektif Dua', 'Rumah Reka',
            'Studio Patah', 'Tiga Bingkai', 'Ruang Cerita', 'Titik Koma',
        ];

        $features = [
            ['icon' => 'i-lucide-zap', 'name' => 'Alur Otomatis', 'desc' => 'Trigger dan aksi jalan sendiri.'],
            ['icon' => 'i-lucide-database', 'name' => 'Data Terhubung', 'desc' => 'Semua data di satu tempat, selalu sinkron.'],
            ['icon' => 'i-lucide-bar-chart-3', 'name' => 'Laporan Instan', 'desc' => 'Satu klik, laporan siap.'],
            ['icon' => 'i-lucide-users', 'name' => 'Tim & Akses', 'desc' => 'Atur siapa bisa lihat apa.'],
            ['icon' => 'i-lucide-credit-card', 'name' => 'Integrasi Lokal', 'desc' => 'QRIS, GoPay, OVO, BCA, Mandiri.'],
            ['icon' => 'i-lucide-bell', 'name' => 'Notifikasi Cerdas', 'desc' => 'Stok rendah, tagihan jatuh tempo, promo.'],
        ];

        $pricing = [
            'pemula' => ['base' => 99000, 'label' => 'Pemula', 'users' => '1 pengguna', 'tx' => '500 transaksi/bulan', 'support' => 'Email support'],
            'tim' => ['base' => 299000, 'label' => 'Tim', 'users' => '5 pengguna', 'tx' => 'Transaksi tanpa batas', 'support' => 'WhatsApp support'],
            'perusahaan' => ['base' => 599000, 'label' => 'Perusahaan', 'users' => 'Tanpa batas', 'tx' => 'API & SSO', 'support' => 'Manajer akun'],
        ];

        $testimonials = [
            ['name' => 'Dewi Anggraeni', 'role' => 'Pemilik, Kopi Tanpa Nama', 'quote' => 'Pindah dari 3 aplikasi ke Lintas. Tim saya hemat 2 jam sehari.'],
            ['name' => 'Raka Firmansyah', 'role' => 'Manajer Keuangan, Sasana Visual', 'quote' => 'Laporan keuangan yang dulu butuh 3 hari, sekarang 10 menit.'],
            ['name' => 'Siti Nurhaliza', 'role' => 'Owner, Bilik Kreasi', 'quote' => 'Setup-nya 15 menit. Tidak perlu training. Langsung jalan.'],
        ];

        $faqs = [
            ['q' => 'Apa itu Lintas?', 'a' => 'Aplikasi operasional untuk UMKM Indonesia. Data, laporan, otomatisasi dalam satu tempat.'],
            ['q' => 'Berapa harganya?', 'a' => 'Mulai Rp 99.000/bulan. Trial 14 hari gratis, tanpa kartu kredit.'],
            ['q' => 'Bisa integrasi dengan apa?', 'a' => 'QRIS, GoPay, OVO, BCA, Mandiri. Paket Perusahaan punya API untuk integrasi custom.'],
            ['q' => 'Data saya aman?', 'a' => 'Server Jakarta, enkripsi TLS 1.3, backup harian. Tidak dijual ke pihak ketiga.'],
            ['q' => 'Kalau saya non-teknis?', 'a' => 'Setup 15 menit. Antarmuka Bahasa Indonesia. Dirancang untuk yang tidak sabar dengan software.'],
            ['q' => 'Bisa coba dulu?', 'a' => 'Ya. 14 hari gratis, tanpa kartu kredit. Daftar dan langsung pakai.'],
        ];
    @endphp

    <div
        class="lintas"
        data-preview-root="saas-3"
        style="--tmpl-bg: oklch(99% 0.005 80); --tmpl-fg: oklch(15% 0.02 250); --tmpl-muted: oklch(45% 0.01 250); --tmpl-border: oklch(90% 0.005 80); --tmpl-surface: oklch(96% 0.005 80); --tmpl-surface-elevated: oklch(99% 0.005 80); --tmpl-accent: oklch(55% 0.20 270); --tmpl-accent-soft: oklch(92% 0.05 270); --tmpl-accent-fg: oklch(99% 0.005 80); --tmpl-bg-elevated: oklch(99% 0.005 80); --tmpl-font-display: 'Fraunces', 'Playfair Display', Georgia, serif; --tmpl-font-body: 'Inter', system-ui, sans-serif; --tmpl-font-mono: 'JetBrains Mono', monospace; --tmpl-h1: clamp(3rem, 8vw, 7rem); --tmpl-h2: clamp(2.25rem, 4.5vw, 3.5rem); --tmpl-body-size: clamp(1rem, 1.1vw, 1.1rem); --tmpl-body-line-height: 1.6; background: oklch(99% 0.005 80); color: oklch(15% 0.02 250); font-family: 'Inter', system-ui, sans-serif; font-size: clamp(1rem, 1.1vw, 1.1rem); line-height: 1.6;"
    >
        <a class="skip-link" href="#main">Lewat ke konten</a>

        <x-catalog.tmpl-navbar
            brand="Lintas"
            :links="[
                ['label' => 'Fitur', 'href' => '#fitur'],
                ['label' => 'Harga', 'href' => '#harga'],
                ['label' => 'Testimoni', 'href' => '#testimoni'],
                ['label' => 'FAQ', 'href' => '#faq'],
            ]"
            accent="var(--tmpl-accent)"
            variant="glass"
            :show-theme-toggle="false"
            force-mode="light"
        />

        <main id="main">
            <!-- 1. HERO + GLSL BLOB -->
            <section class="lintas-hero" style="--section-bg: {{ $washes['hero'] }}; background: {{ $washes['hero'] }};">
                <canvas class="lintas-hero__blob" data-lintas-blob aria-hidden="true"></canvas>
                <div class="lintas-hero__content">
                    <p class="lintas-label" style="{{ $monoStyle }}">UNTUK UMKM INDONESIA</p>

                    <h1 style="{{ $h1Style }}" class="lintas-h1 text-balance">
                        <span>Alur kerja</span>
                        <span>yang bekerja sendiri.</span>
                    </h1>

                    <p class="lintas-lede">
                        Data terhubung, proses otomatis. Tanpa spreadsheet.
                    </p>

                    <div class="lintas-cta-row">
                        <a href="#harga" class="lintas-btn lintas-btn--primary">
                            Mulai gratis 14 hari
                            <x-catalog.tmpl-icon name="i-lucide-arrow-right" class="w-4 h-4" />
                        </a>
                        <a href="#fitur" class="lintas-btn lintas-btn--ghost">
                            Lihat demo
                        </a>
                    </div>
                </div>
            </section>

            <!-- 2. MARQUEE -->
            <section class="lintas-marquee-section" data-reveal="fade-up" style="--section-bg: {{ $washes['marquee'] }}; background: {{ $washes['marquee'] }};">
                <p class="lintas-label lintas-label--center" style="{{ $monoStyle }}">DIPERCAYA OLEH</p>
                <x-catalog.tmpl-marquee
                    :items="$klien"
                    separator="·"
                    speed="slow"
                    accent="var(--tmpl-accent)"
                />
            </section>

            <!-- 3. FEATURES (6 CARDS) -->
            <section id="fitur" class="lintas-features" style="--section-bg: {{ $washes['features'] }}; background: {{ $washes['features'] }};">
                <div class="lintas-section-head" data-reveal="fade-up">
                    <p class="lintas-label" style="{{ $monoStyle }}">FITUR</p>
                    <h2 style="{{ $h2Style }}" class="text-balance">
                        Enam hal yang membuat tim Anda pulang lebih awal.
                    </h2>
                </div>

                <div class="lintas-features__grid" data-reveal="stagger-children">
                    @foreach ($features as $feature)
                        <div class="lintas-feature-card">
                            <span class="lintas-feature-card__icon">
                                <x-catalog.tmpl-icon :name="$feature['icon']" class="w-5 h-5" />
                            </span>
                            <h3 class="lintas-feature-card__name">{{ $feature['name'] }}</h3>
                            <p class="lintas-feature-card__desc">{{ $feature['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- 4. PRICING (3 TIERS) -->
            <section id="harga" class="lintas-pricing" style="--section-bg: {{ $washes['pricing'] }}; background: {{ $washes['pricing'] }};">
                <div class="lintas-section-head" data-reveal="fade-up">
                    <p class="lintas-label" style="{{ $monoStyle }}">HARGA</p>
                    <h2 style="{{ $h2Style }}" class="text-balance">
                        Harga yang jujur. Tanpa kejutan.
                    </h2>
                    <p class="lintas-section-sub">
                        Trial 14 hari. Tanpa kartu kredit.
                    </p>
                </div>

                <!-- Billing toggle -->
                <div class="lintas-billing">
                    <button type="button" class="active" data-lintas-billing="monthly">
                        Bulanan
                    </button>
                    <button type="button" data-lintas-billing="yearly">
                        Tahunan
                        <span class="lintas-billing__save" style="{{ $monoStyle }}">hemat 17%</span>
                    </button>
                </div>

                <!-- Tier cards -->
                <div class="lintas-tiers">
                    @foreach ($pricing as $key => $plan)
                        <div class="lintas-tier{{ $key === 'tim' ? ' lintas-tier--featured' : '' }}">
                            @if ($key === 'tim')
                                <span class="lintas-tier__ribbon" style="{{ $monoStyle }}">PALING DIPILIH</span>
                            @endif
                            <p class="lintas-tier__name" style="{{ $monoStyle }}">{{ $plan['label'] }}</p>
                            <p class="lintas-tier__price">
                                <span class="lintas-tier__price-value" data-lintas-price data-base="{{ $plan['base'] }}">Rp {{ number_format($plan['base'], 0, ',', '.') }}</span>
                                <span class="lintas-tier__price-period" style="{{ $monoStyle }}">/bulan</span>
                            </p>
                            <ul class="lintas-tier__features">
                                <li>
                                    <x-catalog.tmpl-icon name="i-lucide-check" class="w-3.5 h-3.5" />
                                    {{ $plan['users'] }}
                                </li>
                                <li>
                                    <x-catalog.tmpl-icon name="i-lucide-check" class="w-3.5 h-3.5" />
                                    {{ $plan['tx'] }}
                                </li>
                                <li>
                                    <x-catalog.tmpl-icon name="i-lucide-check" class="w-3.5 h-3.5" />
                                    {{ $plan['support'] }}
                                </li>
                                @if ($key === 'tim')
                                    <li>
                                        <x-catalog.tmpl-icon name="i-lucide-check" class="w-3.5 h-3.5" />
                                        Portal klien
                                    </li>
                                @endif
                                @if ($key === 'perusahaan')
                                    <li>
                                        <x-catalog.tmpl-icon name="i-lucide-check" class="w-3.5 h-3.5" />
                                        SSO &amp; manajer akun
                                    </li>
                                @endif
                            </ul>
                            <a href="#" class="lintas-tier__cta{{ $key === 'tim' ? ' lintas-tier__cta--primary' : '' }}">
                                Mulai dengan {{ $plan['label'] }}
                                <x-catalog.tmpl-icon name="i-lucide-arrow-right" class="w-3.5 h-3.5" />
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- 5. TESTIMONIALS (3) -->
            <section id="testimoni" class="lintas-testimonials" style="--section-bg: {{ $washes['testimonials'] }}; background: {{ $washes['testimonials'] }};">
                <div class="lintas-section-head" data-reveal="fade-up">
                    <p class="lintas-label" style="{{ $monoStyle }}">TESTIMONI</p>
                    <h2 style="{{ $h2Style }}" class="text-balance">
                        Tim yang sudah pindah ke Lintas.
                    </h2>
                </div>

                <div class="lintas-testimonials__grid" data-reveal="stagger-children">
                    @foreach ($testimonials as $t)
                        <blockquote class="lintas-testimonial">
                            <p class="lintas-testimonial__quote">"{{ $t['quote'] }}"</p>
                            <footer class="lintas-testimonial__footer" data-reveal="fade-up">
                                <p class="lintas-testimonial__name">{{ $t['name'] }}</p>
                                <p class="lintas-testimonial__role" style="{{ $monoStyle }}">{{ $t['role'] }}</p>
                            </footer>
                        </blockquote>
                    @endforeach
                </div>
            </section>

            <!-- 6. FAQ (6 ACCORDION) -->
            <section id="faq" class="lintas-faq-section" style="--section-bg: {{ $washes['faq'] }}; background: {{ $washes['faq'] }};">
                <div class="lintas-section-head" data-reveal="fade-up">
                    <p class="lintas-label" style="{{ $monoStyle }}">FAQ</p>
                    <h2 style="{{ $h2Style }}" class="text-balance">
                        Pertanyaan yang sering ditanya.
                    </h2>
                </div>

                <ul class="lintas-faq">
                    @foreach ($faqs as $i => $faq)
                        <li class="lintas-faq__item{{ $i === 0 ? ' lintas-faq__item--open' : '' }}" data-lintas-faq-item>
                            <h3 class="lintas-faq__h">
                                <button
                                    type="button"
                                    class="lintas-faq__btn"
                                    aria-expanded="{{ $i === 0 ? 'true' : 'false' }}"
                                    aria-controls="faq-{{ $i }}"
                                    data-lintas-faq-btn
                                >
                                    <span class="lintas-faq__num" style="{{ $monoStyle }}">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="lintas-faq__q">{{ $faq['q'] }}</span>
                                    <x-catalog.tmpl-icon name="i-lucide-minus" class="lintas-faq__icon lintas-faq__icon-minus w-4 h-4" />
                                    <x-catalog.tmpl-icon name="i-lucide-plus" class="lintas-faq__icon lintas-faq__icon-plus w-4 h-4" />
                                </button>
                            </h3>
                            <p id="faq-{{ $i }}" class="lintas-faq__a" @if ($i !== 0) hidden @endif>
                                {{ $faq['a'] }}
                            </p>
                        </li>
                    @endforeach
                </ul>
            </section>

            <!-- 7. CTA -->
            <section class="lintas-cta-section" data-reveal="scale" style="--section-bg: {{ $washes['cta'] }}; background: {{ $washes['cta'] }};">
                <h2 style="{{ $h1Style }}" class="lintas-cta__h1 text-balance">
                    Mulai malam ini.
                </h2>
                <p class="lintas-cta__sub">
                    14 hari gratis. Tanpa kartu kredit.
                </p>
                <div class="lintas-cta-row">
                    <a href="#" class="lintas-btn lintas-btn--primary">
                        Mulai gratis 14 hari
                        <x-catalog.tmpl-icon name="i-lucide-arrow-right" class="w-4 h-4" />
                    </a>
                    <a href="#" class="lintas-btn lintas-btn--ghost">
                        Lihat demo
                    </a>
                </div>
            </section>

            <!-- 8. FOOTER -->
            <x-catalog.tmpl-footer
                data-reveal="fade-up"
                brand-name="Lintas"
                variant="columns"
                accent="var(--tmpl-accent)"
                :links="[
                    ['label' => 'Fitur', 'href' => '#fitur'],
                    ['label' => 'Harga', 'href' => '#harga'],
                    ['label' => 'Testimoni', 'href' => '#testimoni'],
                    ['label' => 'FAQ', 'href' => '#faq'],
                ]"
                signature="Dibuat di Jakarta, untuk UMKM Indonesia"
            />
        </main>

        <x-catalog.tmpl-whatsapp-fab template-name="Lintas" template-category="SaaS" />
    </div>
@endsection
