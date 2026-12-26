@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/membership-3.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/membership-3.js'])
@endpush

@section('content')
    @php
        $selectedTip = 25000;
        $selectedTier = 'kopi';

        $tipAmounts = [
            ['value' => 10000, 'label' => 'Rp 10rb'],
            ['value' => 25000, 'label' => 'Rp 25rb'],
            ['value' => 50000, 'label' => 'Rp 50rb'],
            ['value' => 100000, 'label' => 'Rp 100rb'],
        ];

        $tiers = [
            [
                'id' => 'kopi',
                'name' => 'Kopi',
                'price' => 'Rp 25rb',
                'period' => 'sekali',
                'description' => 'Traktir satu kopi.',
                'popular' => false,
                'perks' => [
                    'Ucapan terima kasih lewat email',
                    'Nama di halaman pendukung',
                    'Esai eksklusif bulanan',
                ],
            ],
            [
                'id' => 'bulanan',
                'name' => 'Bulanan',
                'price' => 'Rp 50rb',
                'period' => 'per bulan',
                'description' => 'Dukungan rutin, konsistensi nulis.',
                'popular' => true,
                'perks' => [
                    'Semua di tier Kopi',
                    'Akses awal esai baru',
                    'Obrolan bulanan via video call',
                ],
            ],
            [
                'id' => 'tahunan',
                'name' => 'Tahunan',
                'price' => 'Rp 500rb',
                'period' => 'per tahun',
                'description' => 'Hemat dua bulan, dampak lebih besar.',
                'popular' => false,
                'perks' => [
                    'Semua di tier Bulanan',
                    'Buku fisik pertama saat terbit',
                    'Konsultasi 1-on-1 per kuartal',
                ],
            ],
        ];

        $milestones = [
            ['target' => 100, 'current' => 87, 'label' => '100 pendukung', 'description' => 'Raka bisa fokus nulis full-time tanpa freelance.'],
            ['target' => 500, 'current' => 87, 'label' => '500 pendukung', 'description' => 'Raka bisa hire editor tetap untuk setiap esai.'],
            ['target' => 1000, 'current' => 87, 'label' => '1.000 pendukung', 'description' => 'Raka bisa terbitin buku pertama secara indie.'],
            ['target' => 1, 'current' => 0, 'label' => 'Buku pertama', 'description' => 'Kumpulan esai terbaik, cetak fisik, dikirim ke pendukung.'],
        ];

        $posts = [
            ['title' => 'Bahasa yang Hilang di Pinggir Jalan', 'date' => '12 JUN 2026', 'read' => '8 menit', 'excerpt' => 'Papan nama warung yang semakin mirip satu sama lain.'],
            ['title' => 'Trotoar Bukan Hiasan', 'date' => '5 JUN 2026', 'read' => '11 menit', 'excerpt' => 'Hak pejalan kaki di kota yang dibangun untuk mobil.'],
            ['title' => 'Mengapa Saya Tidak Punya Podcast', 'date' => '29 MEI 2026', 'read' => '6 menit', 'excerpt' => 'Kenapa menulis tetap lebih jujur daripada bicara.'],
            ['title' => 'Surat untuk Tetangga yang Pindah', 'date' => '22 MEI 2026', 'read' => '5 menit', 'excerpt' => 'Kenapa kita tidak pernah bilang selamat tinggal dengan benar.'],
            ['title' => 'Kota Kecil yang Tidak Ingin Dikenal', 'date' => '15 MEI 2026', 'read' => '9 menit', 'excerpt' => 'Kabupaten yang tidak ada di Google Maps.'],
            ['title' => 'Daftar Bacaan Mei 2026', 'date' => '8 MEI 2026', 'read' => '4 menit', 'excerpt' => 'Buku dan esai yang membuat saya berhenti scroll.'],
        ];

        $testimonials = [
            [
                'quote' => 'Setiap Jumat pagi, sebelum kopi habis, esai Raka sudah selesai saya baca. Rasanya seperti punya teman yang memperhatikan dunia.',
                'name' => 'Sinta Wulandari',
                'role' => 'guru bahasa, Yogyakarta',
            ],
            [
                'quote' => 'Raka menulis tentang hal yang saya tahu tapi tidak bisa ungkapkan. Setelah baca, saya jadi lebih memperhatikan tempat tinggal saya sendiri.',
                'name' => 'Budi Santoso',
                'role' => 'arsitek, Bandung',
            ],
            [
                'quote' => 'Saya traktir kopi karena tulisan yang bagus butuh waktu, dan waktu butuh uang. Investasi kecil untuk hidup yang sedikit lebih bermakna.',
                'name' => 'Dita Kusuma',
                'role' => 'desainer grafis, Jakarta',
            ],
        ];

        $faqs = [
            ['q' => 'Kenapa harus bayar?', 'a' => 'Tulisan tetap gratis. Dukunganmu membayar waktu riset, menulis, dan mengedit. Tanpa itu, Raka harus cari kerja lain.'],
            ['q' => 'Uangnya dipakai untuk apa?', 'a' => 'Biaya hidup, langganan riset, editor freelance, dan ongkos cetak buku. Laporan keuangan dipublikasi setiap kuartal.'],
            ['q' => 'Bisa berhenti kapan saja?', 'a' => 'Bisa, tanpa penalti. Akses tetap aktif sampai periode berakhir.'],
            ['q' => 'Saya di luar Indonesia, bisa?', 'a' => 'Bisa. Kartu kredit internasional atau transfer bank. Harga bisa disesuaikan.'],
            ['q' => 'Apa bedanya dengan Patreon?', 'a' => 'Raka punya kendali penuh atas data pendukung. Plus, semua tulisan bisa dibaca tanpa login.'],
        ];

        $supporters = [
            'Sinta W. - Rp 50rb',
            'Budi P. - Rp 25rb',
            'Ayu N. - Rp 100rb',
            'Dita K. - Rp 50rb',
            'Fajar R. - Rp 25rb',
        ];

        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 400; line-height: 1.05; letter-spacing: -0.015em; font-style: italic;';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 400; line-height: 1.05; letter-spacing: -0.015em; font-style: italic;';
        $monoStyle = 'font-family: var(--tmpl-font-mono);';
    @endphp

    <div
        class="raka"
        data-preview-root="membership-3"
        style="
            --tmpl-bg: oklch(97% 0.015 70);
            --tmpl-fg: oklch(20% 0.02 50);
            --tmpl-muted: oklch(45% 0.02 50);
            --tmpl-border: oklch(90% 0.02 70);
            --tmpl-surface: oklch(95% 0.015 70);
            --tmpl-surface-elevated: oklch(98% 0.015 70);
            --tmpl-accent: oklch(78% 0.15 80);
            --tmpl-accent-soft: oklch(94% 0.06 80);
            --tmpl-accent-fg: oklch(20% 0.02 50);
            --tmpl-bg-elevated: oklch(98% 0.015 70);
            --tmpl-font-display: 'Cardo', 'Playfair Display', Georgia, serif;
            --tmpl-font-body: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
            --tmpl-font-mono: 'JetBrains Mono', monospace;
            --tmpl-h1: clamp(3rem, 7vw, 6rem);
            --tmpl-h2: clamp(2.25rem, 4.5vw, 3.5rem);
            --tmpl-body-size: clamp(0.95rem, 1vw, 1rem);
            --tmpl-body-line-height: 1.6;
            background: oklch(97% 0.015 70);
            color: oklch(20% 0.02 50);
            font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
            font-size: clamp(0.95rem, 1vw, 1rem);
            line-height: 1.6;
        "
    >
        <!-- 3D: Coffee cup + steam (cinematic-scroll) -->
        <div class="raka__ambient" aria-hidden="true">
            <x-catalog.tmpl-experience-canvas
                preset="cinematic-scroll"
                accent="#D4A843"
                intensity="calm"
                label="Secangkir kopi dengan uap dan koin melayang"
            />
        </div>

        <!-- SECTION 1: HERO + 3D -->
        <section id="hero" class="raka__hero" style="view-transition-name: hero-membership-3;">
            <div class="raka__hero-inner">
                <!-- Creator photo placeholder -->
                <div class="raka__photo">
                    <div class="raka__photo-img">
                        <span class="raka__photo-label">Foto Raka</span>
                    </div>
                </div>
                <h1 class="raka__h1" style="{{ $h1Style }}">
                    Halo, saya Raka.
                </h1>
                <p class="raka__tagline">
                    Esai panjang setiap Jumat tentang desain, urbanisme, dan bahasa Indonesia. Tanpa iklan, tanpa SEO. Kalau suka, traktir kopi.
                </p>
                <!-- Tip selector -->
                <div class="raka__tip-group">
                    <button
                        type="button"
                        class="raka__cta"
                        data-scroll-to="dukungan"
                    >
                        <span class="raka__cta-icon" aria-hidden="true">&#9749;</span>
                        <span data-tip-label>Traktir Kopi - Rp 25.000</span>
                    </button>
                    <div class="raka__tip-chips">
                        @foreach ($tipAmounts as $tip)
                            <button
                                type="button"
                                class="raka__tip-chip{{ $tip['value'] === $selectedTip ? ' raka__tip-chip--active' : '' }}"
                                data-tip-value="{{ $tip['value'] }}"
                                aria-pressed="{{ $tip['value'] === $selectedTip ? 'true' : 'false' }}"
                            >
                                {{ $tip['label'] }}
                            </button>
                        @endforeach
                    </div>
                </div>
                <!-- Stats -->
                <div class="raka__stats">
                    <span>218 pendukung tetap</span>
                    <span class="raka__stats-dot">&middot;</span>
                    <span>1.847 kopi diberikan tahun ini</span>
                    <span class="raka__stats-dot">&middot;</span>
                    <span>Sejak Januari 2025</span>
                </div>
                <!-- Scroll cue -->
                <button type="button" class="raka__scroll-cue" data-scroll-to="tentang">
                    <span class="raka__scroll-line" aria-hidden="true"></span>
                    <span class="raka__scroll-label" style="{{ $monoStyle }}">Gulir untuk membaca</span>
                </button>
            </div>
        </section>

        <!-- SECTION 2: TENTANG (creator bio) -->
        <section id="tentang" class="raka__section">
            <div class="raka__section-inner" data-reveal="fade-up">
                <p class="raka__eyebrow" style="{{ $monoStyle }}">TENTANG PENULIS</p>
                <h2 style="{{ $h2Style }}" class="raka__section-title">Siapa itu Raka</h2>
                <div class="raka__bio">
                    <div class="raka__bio-text">
                        <p>
                            Raka Pratama menulis esai sejak 2019. Dulu jurnalis lepas di Jakarta, sekarang menetap di Bandung. Tulisannya tentang kota, bahasa, dan cara orang Indonesia hidup di ruang yang tidak dirancang untuk mereka.
                        </p>
                        <p>
                            Ia memulai Raka Writes pada Januari 2025. Alasannya sederhana: menulis esai panjang butuh waktu, dan waktu butuh uang. 218 pendukung rutin menerima satu esai baru setiap Jumat pagi.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 3: DUKUNGAN (3 tier cards) -->
        <section id="dukungan" class="raka__section raka__section--warm">
            <div class="raka__section-inner" data-reveal="fade-up">
                <p class="raka__eyebrow" style="{{ $monoStyle }}">DUKUNG KARYA RAKA</p>
                <h2 style="{{ $h2Style }}" class="raka__section-title">Pilih cara mendukung</h2>
                <p class="raka__section-desc">
                    Dukung tulisan yang kamu suka. Baca dulu, kalau cocok, traktir kopi.
                </p>
                <div class="raka__tiers">
                    @foreach ($tiers as $tier)
                        <div
                            class="raka__tier{{ $tier['popular'] ? ' raka__tier--popular' : '' }}{{ $tier['id'] === $selectedTier ? ' raka__tier--selected' : '' }}"
                            data-tier-id="{{ $tier['id'] }}"
                        >
                            @if ($tier['popular'])
                                <div class="raka__tier-badge">
                                    Paling populer
                                </div>
                            @endif
                            <h3 class="raka__tier-name" style="font-family: var(--tmpl-font-display);">
                                {{ $tier['name'] }}
                            </h3>
                            <div class="raka__tier-price">
                                <span class="raka__tier-amount">{{ $tier['price'] }}</span>
                                <span class="raka__tier-period">{{ $tier['period'] }}</span>
                            </div>
                            <p class="raka__tier-desc">{{ $tier['description'] }}</p>
                            <ul class="raka__tier-perks">
                                @foreach ($tier['perks'] as $perk)
                                    <li class="raka__tier-perk">
                                        <span class="raka__tier-check" aria-hidden="true">&#10003;</span>
                                        {{ $perk }}
                                    </li>
                                @endforeach
                            </ul>
                            <button
                                type="button"
                                class="raka__tier-btn{{ $tier['popular'] ? ' raka__tier-btn--primary' : '' }}"
                            >
                                Pilih paket ini
                            </button>
                        </div>
                    @endforeach
                </div>
                <!-- Recent supporters -->
                <div class="raka__supporters-recent">
                    <p class="raka__supporters-label" style="{{ $monoStyle }}">Dukungan terbaru</p>
                    <div class="raka__supporters-ticker">
                        @foreach ($supporters as $supporter)
                            <span class="raka__supporter-chip">{{ $supporter }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 4: MILESTONES (4 goals + progress) -->
        <section id="milestones" class="raka__section">
            <div class="raka__section-inner" data-reveal="fade-up">
                <p class="raka__eyebrow" style="{{ $monoStyle }}">TARGET BERSAMA</p>
                <h2 style="{{ $h2Style }}" class="raka__section-title">Ke mana dukunganmu pergi</h2>
                <p class="raka__section-desc">
                    Setiap kopi membawa kita satu langkah lebih dekat ke target bersama.
                </p>
                <div class="raka__milestones">
                    @foreach ($milestones as $i => $milestone)
                        @php
                            $milestonePercent = min(($milestone['current'] / $milestone['target']) * 100, 100);
                        @endphp
                        <div
                            data-milestone="{{ $i }}"
                            class="raka__milestone"
                        >
                            <div class="raka__milestone-header">
                                <span class="raka__milestone-icon" aria-hidden="true">&#127919;</span>
                                <span class="raka__milestone-label">{{ $milestone['label'] }}</span>
                            </div>
                            <div class="raka__milestone-bar">
                                <div
                                    class="raka__milestone-fill"
                                    data-milestone-fill
                                    data-width="{{ round($milestonePercent, 2) }}%"
                                    style="width: 0%;"
                                ></div>
                            </div>
                            <p class="raka__milestone-desc">{{ $milestone['description'] }}</p>
                            <p class="raka__milestone-progress" style="{{ $monoStyle }}">
                                @if ($i < 3)
                                    {{ $milestone['current'] }} dari {{ $milestone['target'] }} pendukung
                                @else
                                    Dalam perencanaan
                                @endif
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 5: TULISAN TERBARU (6 posts) -->
        <section id="tulisan" class="raka__section raka__section--warm">
            <div class="raka__section-inner raka__section-inner--wide" data-reveal="fade-up">
                <p class="raka__eyebrow" style="{{ $monoStyle }}">TULISAN TERBARU</p>
                <h2 style="{{ $h2Style }}" class="raka__section-title">Yang sudah terbit</h2>
                <div class="raka__posts">
                    @foreach ($posts as $post)
                        <article class="raka__post">
                            <div class="raka__post-meta">
                                <time class="raka__post-date" style="{{ $monoStyle }}">{{ $post['date'] }}</time>
                                <span class="raka__post-read" style="{{ $monoStyle }}">{{ $post['read'] }}</span>
                            </div>
                            <h3 class="raka__post-title">{{ $post['title'] }}</h3>
                            <p class="raka__post-excerpt">{{ $post['excerpt'] }}</p>
                        </article>
                    @endforeach
                </div>
                <button type="button" class="raka__posts-more" data-scroll-to="tulisan">
                    Lihat semua tulisan
                </button>
            </div>
        </section>

        <!-- SECTION 6: TESTIMONI (3 supporters) -->
        <section id="testimoni" class="raka__section">
            <div class="raka__section-inner" data-reveal="fade-up">
                <p class="raka__eyebrow" style="{{ $monoStyle }}">KATA MEREKA</p>
                <h2 style="{{ $h2Style }}" class="raka__section-title">Kenapa mereka dukung Raka</h2>
                <div class="raka__testimoni-list">
                    @foreach ($testimonials as $testimonial)
                        <figure class="raka__testimoni">
                            <div class="raka__testimoni-quote" aria-hidden="true">&ldquo;</div>
                            <blockquote class="raka__testimoni-text">
                                {{ $testimonial['quote'] }}
                            </blockquote>
                            <figcaption class="raka__testimoni-attr" style="{{ $monoStyle }}">
                                {{ $testimonial['name'] }}, {{ $testimonial['role'] }}
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 7: FAQ -->
        <section id="faq" class="raka__section raka__section--warm">
            <div class="raka__section-inner" data-reveal="fade-up">
                <p class="raka__eyebrow" style="{{ $monoStyle }}">PERTANYAAN</p>
                <h2 style="{{ $h2Style }}" class="raka__section-title">Yang sering ditanyakan</h2>
                <div class="raka__faq">
                    @foreach ($faqs as $i => $faq)
                        <div
                            class="raka__faq-item"
                            data-faq-item
                        >
                            <button
                                type="button"
                                class="raka__faq-q"
                                data-faq-toggle
                                aria-expanded="false"
                                aria-controls="membership-3-faq-{{ $i }}"
                            >
                                <span>{{ $faq['q'] }}</span>
                                <span class="raka__faq-toggle" data-faq-toggle-icon aria-hidden="true">+</span>
                            </button>
                            <div id="membership-3-faq-{{ $i }}" class="raka__faq-a" data-faq-answer hidden>
                                <p>{{ $faq['a'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 8: FOOTER -->
        <x-catalog.tmpl-footer
            data-reveal="fade-up"
            brand-name="Raka Writes"
            variant="signoff"
            signoff="Dari Bandung, dengan kopi, setiap Jumat."
            accent="#D4A843"
            signature="© 2025 sampai 2026 Raka Pratama. Hak cipta dilindungi."
            :links="[
                ['label' => 'Tentang Raka', 'href' => '#tentang'],
                ['label' => 'Dukung', 'href' => '#dukungan'],
                ['label' => 'Tulisan', 'href' => '#tulisan'],
                ['label' => 'FAQ', 'href' => '#faq'],
            ]"
        />

        <!-- WhatsApp FAB -->
        <x-catalog.tmpl-whatsapp-fab
            template-name="Raka Writes"
            template-category="membership"
        />
    </div>
@endsection
