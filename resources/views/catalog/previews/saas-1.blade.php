@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/saas-1.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/saas-1.js'])
@endpush

@section('content')
    @php
        $pricing = [
            'studio' => ['base' => 99000, 'perSeat' => 0, 'label' => 'Atur Studio', 'audience' => 'Untuk: studio 1-3 orang', 'option' => 'Atur Studio - 1-3 orang'],
            'agensi' => ['base' => 249000, 'perSeat' => 25000, 'label' => 'Atur Agensi', 'audience' => 'Untuk: agensi 4-15 orang', 'option' => 'Atur Agensi - 4-15 orang'],
            'studio-pro' => ['base' => 499000, 'perSeat' => 40000, 'label' => 'Atur Studio Pro', 'audience' => 'Untuk: studio 15+ orang', 'option' => 'Atur Studio Pro - 15+ orang'],
        ];

        $tierFeatures = [
            'studio' => [
                '1 akun admin',
                '5 GB simpan',
                'Brief + timeline tanpa batas',
                'Invoice otomatis ke WhatsApp',
                'Dukungan email (Senin-Jumat)',
            ],
            'agensi' => [
                'Semua fitur Studio',
                '5 akun (tambah Rp 25.000/orang/bln)',
                '50 GB simpan',
                'Portal klien (mereka lihat progres)',
                'Multi-mata uang (Rp, USD, SGD)',
                'Faktur berulang otomatis',
                'Dukungan WhatsApp (Senin-Sabtu)',
            ],
            'studio-pro' => [
                'Semua fitur Agensi',
                'Akun tanpa batas',
                '500 GB simpan',
                'API & webhook',
                'SSO (Single Sign-On)',
                'e-Faktur (pajak Indonesia)',
                'Manajer akun khusus',
            ],
        ];

        $faqs = [
            ['q' => 'Apa Atur itu?', 'a' => 'SaaS yang membantu tim kecil mengelola proyek, faktur, dan klien dalam satu tempat. Seperti majalah, bukan dashboard.'],
            ['q' => 'Untuk siapa?', 'a' => 'Studio kreatif dan agensi kecil di Indonesia, 1 sampai 15 orang.'],
            ['q' => 'Harga berapa?', 'a' => 'Mulai Rp 99.000/bulan. Agensi Rp 249.000. Studio Pro Rp 499.000. Trial 14 hari, tanpa kartu kredit.'],
            ['q' => 'Bisa integrasi dengan apa?', 'a' => 'WhatsApp, Google Calendar, QRIS, BI-FAST, dan bank lokal. Paket Studio Pro punya API dan webhook.'],
            ['q' => 'Data aman?', 'a' => 'Server di Jakarta, enkripsi TLS 1.3, backup harian. Tidak dijual atau dipakai training AI.'],
            ['q' => 'Kalau saya non-teknis?', 'a' => 'Setup 7 menit, antarmuka Bahasa Indonesia, dukungan WhatsApp hari kerja.'],
        ];

        $toc = [
            ['num' => '01', 'code' => 'SAMBUNG', 'title' => 'Brief, faktur, dan klien dalam satu tempat.', 'product' => 'Atur Workspace'],
            ['num' => '02', 'code' => 'HITUNG', 'title' => 'Jam kerja, tagihan, dan invoice otomatis ke WhatsApp.', 'product' => 'Atur Waktu'],
            ['num' => '03', 'code' => 'KIRIM', 'title' => 'Proposal dan kontrak tanpa bolak-balik email.', 'product' => 'Atur Proposal'],
            ['num' => '04', 'code' => 'BAYAR', 'title' => 'Terima pembayaran via QRIS, BI-FAST, atau transfer bank.', 'product' => 'Atur Pembayaran'],
            ['num' => '05', 'code' => 'LAPOR', 'title' => 'Laporan keuangan studio tanpa bertanya ke akuntan.', 'product' => 'Atur Laporan'],
            ['num' => '06', 'code' => 'BICARA', 'title' => 'Chat tim, langsung di samping setiap proyek.', 'product' => 'Atur Pesan'],
        ];

        $klien = [
            ['name' => 'Studio Tujuh', 'city' => 'Jakarta', 'note' => 'brief + faktur + portal klien'],
            ['name' => 'Sasana Visual', 'city' => 'Bandung', 'note' => '12 proyek aktif'],
            ['name' => 'Bilik Kreasi', 'city' => 'Yogyakarta', 'note' => 'full-cycle production studio'],
            ['name' => 'Lumina Works', 'city' => 'Surabaya', 'note' => 'desain + interior'],
            ['name' => 'Arsitek Lokal', 'city' => 'Bandung', 'note' => 'arsitektur + interior'],
            ['name' => 'Aksara Co.', 'city' => 'Jakarta', 'note' => 'penerbitan + jurnal'],
            ['name' => 'Kolektif Dua', 'city' => 'Yogyakarta', 'note' => 'branding studio'],
            ['name' => 'Rumah Reka', 'city' => 'Surabaya', 'note' => 'desain produk'],
            ['name' => 'Studio Patah', 'city' => 'Jakarta', 'note' => 'film pendek'],
            ['name' => 'Tiga Bingkai', 'city' => 'Bandung', 'note' => 'video + motion'],
        ];

        $minDate = now()->toDateString();
        $initialPlan = 'agensi';
        $initialSeats = 5;
        $initialTotal = $pricing[$initialPlan]['base'] + $pricing[$initialPlan]['perSeat'] * ($initialSeats - 1);

        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 400; line-height: 0.98; letter-spacing: -0.025em; font-style: italic;';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 400; line-height: 1.05; letter-spacing: -0.025em; font-style: italic;';
        $monoStyle = 'font-family: var(--tmpl-font-mono);';
    @endphp

    <div
        class="atur"
        data-preview-root="saas-1"
        style="--tmpl-bg: oklch(98% 0.005 90); --tmpl-fg: oklch(15% 0.02 280); --tmpl-muted: oklch(50% 0.01 280); --tmpl-border: oklch(90% 0.005 90); --tmpl-surface: oklch(96% 0.005 90); --tmpl-surface-elevated: oklch(99% 0.005 90); --tmpl-accent: oklch(45% 0.16 305); --tmpl-accent-soft: oklch(92% 0.04 305); --tmpl-accent-fg: oklch(99% 0.005 90); --tmpl-bg-elevated: oklch(99% 0.005 90); --tmpl-font-display: 'Instrument Serif', 'Playfair Display', Georgia, serif; --tmpl-font-body: 'Inter', system-ui, sans-serif; --tmpl-font-mono: 'JetBrains Mono', monospace; --tmpl-h1: clamp(3rem, 7vw, 6.5rem); --tmpl-h2: clamp(2rem, 4vw, 3.25rem); --tmpl-body-size: clamp(0.95rem, 1.1vw, 1.05rem); --tmpl-body-line-height: 1.55; background: oklch(98% 0.005 90); color: oklch(15% 0.02 280); font-family: 'Inter', system-ui, sans-serif; font-size: clamp(0.95rem, 1.1vw, 1.05rem); line-height: 1.55;"
    >
        <a class="skip-link" href="#main">Lewat ke konten</a>

        <x-catalog.tmpl-navbar
            brand="Atur"
            :links="[
                ['label' => '01 / Sampul', 'href' => '#sampul'],
                ['label' => '02 / Daftar Isi', 'href' => '#daftar-isi'],
                ['label' => '03 / Kolom', 'href' => '#kolom'],
                ['label' => '04 / Ilustrasi', 'href' => '#ilustrasi'],
                ['label' => '05 / Kolofon', 'href' => '#kolofon'],
            ]"
            accent="var(--tmpl-accent)"
            variant="glass"
            :show-theme-toggle="true"
        >
            <button type="button" class="tmpl-nav__theme" data-theme-toggle aria-label="Ganti tema">
                <x-catalog.tmpl-icon name="i-lucide-sun" class="atur-theme-icon atur-theme-icon-sun w-4 h-4" />
                <x-catalog.tmpl-icon name="i-lucide-moon" class="atur-theme-icon atur-theme-icon-moon w-4 h-4" />
            </button>
        </x-catalog.tmpl-navbar>

        <main id="main">
            <!-- SPREAD 1 - SAMPUL (Cover) -->
            <section id="sampul" class="atur-sampul" data-spread="1" style="min-height: 100dvh;">
                <div class="atur-sampul__grid" data-reveal="stagger-children">
                    <div class="atur-sampul__main">
                        <p class="atur-eyebrow" style="{{ $monoStyle }}">UNTUK STUDIO &amp; AGENSI KREATIF</p>
                        <h1 style="{{ $h1Style }}" class="atur-h1 text-balance">
                            <span class="atur-h1__line atur-h1__line--italic">Atur setiap proyek,</span>
                            <span class="atur-h1__line atur-h1__line--regular" style="color: var(--atur-terracotta, #B86438);">dari ide sampai akhir.</span>
                            <span class="atur-h1__line atur-h1__line--italic">Tanpa spreadsheet.</span>
                        </h1>
                        <p class="atur-lede">
                            SaaS untuk tim kecil yang muak dengan spreadsheet. Setup 7 menit. Bahasa Indonesia. Dukungan WhatsApp.
                        </p>
                        <div class="atur-cta">
                            <a href="#kolom" class="atur-btn atur-btn--primary">
                                Lihat cara kerjanya
                                <x-catalog.tmpl-icon name="i-lucide-arrow-down" class="w-4 h-4" />
                            </a>
                            <button type="button" class="atur-btn atur-btn--ghost" data-atur-open-demo>
                                Jadwalkan via WhatsApp
                            </button>
                        </div>
                        <p class="atur-byline" style="{{ $monoStyle }}">
                            14 JUNI 2026 &nbsp;&middot;&nbsp; ATUR STUDIO &nbsp;&middot;&nbsp; 5 MENIT BACA
                        </p>
                    </div>

                    <aside class="atur-sampul__margin" style="{{ $monoStyle }}">
                        <span class="atur-sampul__page">01 / SAMPUL</span>
                        <canvas class="atur-sampul__line" data-atur-line aria-hidden="true"></canvas>
                        <span class="atur-sampul__meta">Ciptaan tim Atur Studio, Jakarta</span>
                    </aside>
                </div>
            </section>

            <!-- SPREAD 2 - LEDE -->
            <section class="atur-lede-section" data-reveal="fade-up" data-spread="2">
                <div class="atur-lede-wrap">
                    <p class="atur-lede-large">
                        Kami membuat Atur karena kami juga bagian dari tim kecil - dan muak dengan software korporasi 500 orang. Trial 14 hari, tanpa kartu kredit.
                    </p>
                </div>
            </section>

            <!-- SPREAD 3 - PULL-QUOTE -->
            <section class="atur-pullquote-section" data-reveal="fade-up" data-spread="3">
                <blockquote class="atur-pullquote" style="{{ $h1Style }}">
                    &ldquo;Aplikasi yang baik adalah aplikasi yang tidak kamu sadari sedang kamu pakai.&rdquo;
                </blockquote>
                <p class="atur-pullquote-attr" style="{{ $monoStyle }}">
                    - ATUR STUDIO, PANDANGAN REDAKSI
                </p>
            </section>

            <!-- SPREAD 4 - DAFTAR ISI (TOC) -->
            <section id="daftar-isi" class="atur-toc-section" data-spread="4">
                <div class="atur-section-head" data-reveal="fade-up">
                    <p class="atur-eyebrow" style="{{ $monoStyle }}">04 / DAFTAR ISI</p>
                    <h2 style="{{ $h2Style }}" class="text-balance">
                        Apa yang ada di Atur: <em>enam modul</em>, satu aplikasi.
                    </h2>
                    <p class="atur-section-sub">
                        Enam modul berdiri sendiri. Beli satu, tambah yang lain saat tim tumbuh.
                    </p>
                </div>
                <ol class="atur-toc">
                    @foreach ($toc as $entry)
                        <li class="atur-toc__item">
                            <span class="atur-toc__num" style="{{ $monoStyle }}">{{ $entry['num'] }}</span>
                            <div class="atur-toc__body">
                                <p class="atur-toc__code" style="{{ $monoStyle }}">{{ $entry['code'] }} &middot; {{ $entry['product'] }}</p>
                                <p class="atur-toc__title">{{ $entry['title'] }}</p>
                            </div>
                            <span class="atur-toc__arrow" aria-hidden="true">&rarr;</span>
                        </li>
                    @endforeach
                </ol>
            </section>

            <!-- SPREAD 5 - KOLOM (Pricing) -->
            <section id="kolom" class="atur-kolom-section" data-spread="5">
                <div class="atur-section-head" data-reveal="fade-up">
                    <p class="atur-eyebrow" style="{{ $monoStyle }}">05 / KOLOM &middot; HARGA</p>
                    <h2 style="{{ $h2Style }}" class="text-balance">
                        Tiga paket, <em>tanpa tier gratis</em>. Gratis bukan strategi.
                    </h2>
                    <p class="atur-section-sub">
                        Trial 14 hari. Geser slider untuk hitung harga tim kamu.
                    </p>
                </div>

                <!-- Calculator -->
                <div class="atur-calc" data-atur-calc>
                    <div class="atur-calc__row">
                        <label class="atur-calc__label">
                            <span style="{{ $monoStyle }}">Paket</span>
                            <select class="atur-calc__select" data-atur-plan>
                                @foreach ($pricing as $key => $plan)
                                    <option value="{{ $key }}" @selected($key === $initialPlan)>{{ $plan['option'] }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="atur-calc__label">
                            <span style="{{ $monoStyle }}">Jumlah orang &nbsp; <strong data-atur-seats>{{ $initialSeats }}</strong></span>
                            <input type="range" min="1" max="50" step="1" value="{{ $initialSeats }}" class="atur-calc__slider" data-atur-seats-input>
                        </label>
                        <div class="atur-calc__label">
                            <span style="{{ $monoStyle }}">Tagihan</span>
                            <div class="atur-calc__billing">
                                <button type="button" class="active" data-atur-billing="monthly">Bulanan</button>
                                <button type="button" data-atur-billing="yearly">
                                    Tahunan <span class="atur-calc__save" style="{{ $monoStyle }}">hemat 17%</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="atur-calc__total">
                        <p class="atur-calc__total-label" style="{{ $monoStyle }}">Total per <span data-atur-billing-label>bulan</span></p>
                        <p class="atur-calc__total-value" style="{{ $h1Style }}" data-atur-total>Rp {{ number_format($initialTotal, 0, ',', '.') }}</p>
                        <p class="atur-calc__total-note">
                            <span data-atur-plan-label>{{ $pricing[$initialPlan]['label'] }}</span> &middot; <span data-atur-plan-audience>{{ $pricing[$initialPlan]['audience'] }}</span>
                        </p>
                    </div>
                </div>

                <!-- Tier cards -->
                <ul class="atur-tiers">
                    @foreach ($pricing as $key => $plan)
                        <li
                            class="atur-tier{{ $key === 'agensi' ? ' atur-tier--featured' : '' }}{{ $key === $initialPlan ? ' atur-tier--active' : '' }}"
                            data-atur-tier="{{ $key }}"
                        >
                            @if ($key === 'agensi')
                                <span class="atur-tier__ribbon" style="{{ $monoStyle }}">PALING DIPILIH</span>
                            @endif
                            <p class="atur-tier__name" style="{{ $monoStyle }}">{{ strtoupper($key) }}</p>
                            <p class="atur-tier__price">
                                <span style="{{ $h1Style }}">Rp {{ number_format($plan['base'], 0, ',', '.') }}</span>
                                <span style="{{ $monoStyle }}">/bulan</span>
                            </p>
                            <p class="atur-tier__audience">{{ $plan['audience'] }}</p>
                            <ul class="atur-tier__features">
                                @foreach ($tierFeatures[$key] as $feature)
                                    <li>
                                        <x-catalog.tmpl-icon name="i-lucide-check" class="w-3 h-3" />
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                            <button type="button" class="atur-tier__cta{{ $key === 'agensi' ? ' atur-tier__cta--primary' : '' }}">
                                Mulai dengan {{ $plan['label'] }}
                                <x-catalog.tmpl-icon name="i-lucide-arrow-right" class="w-3.5 h-3.5" />
                            </button>
                        </li>
                    @endforeach
                </ul>
            </section>

            <!-- SPREAD 6 - ILUSTRASI (3D cloud) -->
            <section id="ilustrasi" class="atur-ilustrasi-section" data-spread="6">
                <div class="atur-ilustrasi__inner">
                    <p class="atur-eyebrow atur-eyebrow--light" style="{{ $monoStyle }}">06 / ILUSTRASI</p>
                    <p class="atur-ilustrasi__caption" style="{{ $h2Style }}">
                        &ldquo;Kalau brief klien, faktur, dan chat bisa diakses dalam satu layar,<br>mengapa aplikasi <em>lain</em> tidak begitu?&rdquo;
                    </p>
                    <canvas class="atur-ilustrasi__cloud" data-atur-cloud aria-hidden="true"></canvas>
                    <p class="atur-ilustrasi__meta" style="{{ $monoStyle }}">
                        600 partikel. Setiap satu adalah data, bergerak pelan, mengikuti mouse.
                    </p>
                </div>
            </section>

            <!-- SPREAD 7 - KOLOFON (FAQ + colophon) -->
            <section id="kolofon" class="atur-kolofon-section" data-spread="7">
                <div class="atur-section-head" data-reveal="fade-up">
                    <p class="atur-eyebrow" style="{{ $monoStyle }}">07 / KOLOFON</p>
                    <h2 style="{{ $h2Style }}" class="text-balance">
                        Pertanyaan sebelum <em>daftar</em>.
                    </h2>
                </div>

                <ul class="atur-faq">
                    @foreach ($faqs as $i => $faq)
                        <li class="atur-faq__item{{ $i === 0 ? ' atur-faq__item--open' : '' }}" data-atur-faq-item>
                            <h3 class="atur-faq__h">
                                <button
                                    type="button"
                                    class="atur-faq__btn"
                                    aria-expanded="{{ $i === 0 ? 'true' : 'false' }}"
                                    aria-controls="faq-{{ $i }}"
                                    data-atur-faq-btn
                                >
                                    <span class="atur-faq__num" style="{{ $monoStyle }}">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="atur-faq__q">{{ $faq['q'] }}</span>
                                    <x-catalog.tmpl-icon name="i-lucide-minus" class="atur-faq__icon atur-faq__icon-minus w-4 h-4" />
                                    <x-catalog.tmpl-icon name="i-lucide-plus" class="atur-faq__icon atur-faq__icon-plus w-4 h-4" />
                                </button>
                            </h3>
                            <p id="faq-{{ $i }}" class="atur-faq__a" style="{{ $h2Style }}" @if ($i !== 0) hidden @endif>
                                {{ $faq['a'] }}
                            </p>
                        </li>
                    @endforeach
                </ul>

                <!-- About / philosophy -->
                <div class="atur-about">
                    <p class="atur-about__text" style="{{ $h2Style }}">
                        Atur Studio, Jakarta. Tim kecil yang membuat SaaS untuk tim kecil. Trial 14 hari - kalau kamu muak dengan spreadsheet, <em>Atur untuk kamu.</em>
                    </p>
                </div>

                <!-- Klien marquee -->
                <div class="atur-marquee-section" data-reveal="fade-up">
                    <p class="atur-eyebrow atur-eyebrow--center" style="{{ $monoStyle }}">Dipakai oleh</p>
                    <div class="atur-marquee" data-reveal="fade-up">
                        <div class="atur-marquee__track" data-reveal="fade-up">
                            @foreach (array_merge($klien, $klien) as $k)
                                <div class="atur-marquee__item">
                                    <p class="atur-marquee__name">{{ $k['name'] }}</p>
                                    <p class="atur-marquee__city" style="{{ $monoStyle }}">{{ $k['city'] }}</p>
                                    <p class="atur-marquee__note">{{ $k['note'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Referral -->
                <div class="atur-referral">
                    <p class="atur-referral__text">
                        Sudah pakai Atur? Ajak teman, dapat satu bulan gratis.
                    </p>
                    <button type="button" class="atur-referral__code" style="{{ $monoStyle }}" data-atur-copy>
                        ATUR-X7K2
                        <x-catalog.tmpl-icon name="i-lucide-copy" class="w-4 h-4" />
                    </button>
                </div>

                <!-- Colophon footer (editorial signature) -->
                <footer class="atur-colophon" data-reveal="fade-up">
                    <p style="{{ $monoStyle }}">
                        &copy; 2026 &nbsp;&middot;&nbsp; ATUR STUDIO &nbsp;&middot;&nbsp; DIBUAT DI JAKARTA, UNTUK UMKM INDONESIA &nbsp;&middot;&nbsp; VERSI 0.4.2
                    </p>
                    <p style="{{ $monoStyle }}" class="atur-colophon__cookie">
                        Cookie: satu untuk menyimpan preferensi tema. Tidak ada tracking. Tidak dijual.
                    </p>
                </footer>
            </section>
        </main>

        <!-- Demo modal (WhatsApp) -->
        <div class="atur-modal-backdrop" data-atur-modal-backdrop hidden></div>
        <div class="atur-modal" role="dialog" aria-modal="true" aria-label="Jadwalkan demo Atur" data-atur-modal hidden>
            <button type="button" class="atur-modal__close" data-atur-modal-close aria-label="Tutup">
                <x-catalog.tmpl-icon name="i-lucide-x" class="w-4 h-4" />
            </button>
            <h3 style="{{ $h2Style }}">Jadwalkan demo 30 menit</h3>
            <p class="atur-modal__sub">Lewat Zoom, pakai data bisnis kamu. Tidak perlu install.</p>
            <form class="atur-modal__form" data-atur-demo-form>
                <label>
                    <span style="{{ $monoStyle }}">Tanggal</span>
                    <input type="date" name="demo_date" min="{{ $minDate }}" required data-atur-demo-date>
                </label>
                <label>
                    <span style="{{ $monoStyle }}">Jam (WIB)</span>
                    <select name="demo_time" data-atur-demo-time>
                        <option value="10:00">10:00</option>
                        <option value="14:00" selected>14:00</option>
                        <option value="16:00">16:00</option>
                    </select>
                </label>
                <label>
                    <span style="{{ $monoStyle }}">Nama kamu</span>
                    <input type="text" name="demo_name" placeholder="Misal: Putri" required data-atur-demo-name>
                </label>
                <label>
                    <span style="{{ $monoStyle }}">Studio / agensi</span>
                    <input type="text" name="demo_studio" placeholder="Misal: Sasana Visual, Bandung" data-atur-demo-studio>
                </label>
                <button type="submit" class="atur-modal__submit">
                    Buka WhatsApp dengan pesan
                    <x-catalog.tmpl-icon name="i-lucide-arrow-up-right" class="w-4 h-4" />
                </button>
            </form>
        </div>

        <!-- Toast -->
        <div class="atur-toast" style="{{ $monoStyle }}" data-atur-toast role="status" aria-live="polite" hidden></div>

        <x-catalog.tmpl-whatsapp-fab template-name="Atur" template-category="SaaS" />
    </div>
@endsection
