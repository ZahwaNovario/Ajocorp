@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/membership-1.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/membership-1.js'])
@endpush

@section('content')
    @php
        $categories = ['Semua', 'Esai', 'Catatan', 'Wawancara', 'Daftar bacaan'];

        $articles = [
            [
                'title' => 'Tentang Orang-Orang yang Menulis di Kertas',
                'date' => '14 APR 2026',
                'readTime' => '12 MIN',
                'category' => 'Esai',
                'slug' => 'tentang-orang-yang-menulis-di-kertas',
                'excerpt' => 'Saya menemukan tulisan tangan ayah di laci ketiga. Bukan catatan penting, hanya daftar belanja. Hurufnya miring ke kanan.',
            ],
            [
                'title' => 'Catatan dari Kedai Kopi Dekat Pasar Minggu',
                'date' => '28 MAR 2026',
                'readTime' => '6 MIN',
                'category' => 'Catatan',
                'slug' => 'catatan-dari-kedai-kopi-dekat-pasar-minggu',
                'excerpt' => 'Saya pergi ke kedai ini setiap Kamis selama dua tahun sebelum menyadari pelayan tetapnya tidak pernah mengingat wajah saya.',
            ],
            [
                'title' => 'Wawancara: Seorang Pustakawan Tua di Yogyakarta',
                'date' => '09 MAR 2026',
                'readTime' => '22 MIN',
                'category' => 'Wawancara',
                'slug' => 'wawancara-seorang-pustakawan-tua-di-yogyakarta',
                'excerpt' => 'Pak Hadi sudah menjaga Perpustakaan Kota Yogyakarta selama tiga puluh dua tahun. Wawancara ini berlangsung empat jam dengan dua cangkir teh.',
            ],
            [
                'title' => 'Daftar Bacaan November 2026',
                'date' => '03 NOV 2026',
                'readTime' => '4 MIN',
                'category' => 'Daftar bacaan',
                'slug' => 'daftar-bacaan-november-2026',
                'excerpt' => 'Bulan ini saya lebih banyak membaca esai panjang tentang kesunyian dan satu novel terjemahan dari Korea. Bukan rekomendasi, hanya inventarisasi apa yang sempat membuat saya berhenti menandai halaman.',
            ],
            [
                'title' => 'Mengapa Saya Berhenti Membaca Twitter Pagi Hari',
                'date' => '17 FEB 2026',
                'readTime' => '9 MIN',
                'category' => 'Esai',
                'slug' => 'mengapa-saya-berhenti-membaca-twitter-pagi-hari',
                'excerpt' => 'Selama tiga tahun saya membuka Twitter sebelum mandi. Tahun lalu saya berhenti. Tidak ada yang dramatis, hanya rasa lelah yang menumpuk.',
            ],
            [
                'title' => 'Surat Pendek untuk Teman yang Pindah ke Luar Negeri',
                'date' => '22 JAN 2026',
                'readTime' => '5 MIN',
                'category' => 'Catatan',
                'slug' => 'surat-pendek-untuk-teman-yang-pindah-ke-luar-negeri',
                'excerpt' => 'Dear Tama, kamu sudah enam bulan di Amsterdam. Saya hanya ingin bilang, kita tidak perlu sering-sering bicara. Tapi tolong kirim satu foto langit dari jendelamu.',
            ],
            [
                'title' => 'Percakapan dengan Penulis yang Tidak Lagi Menulis',
                'date' => '11 DES 2025',
                'readTime' => '18 MIN',
                'category' => 'Wawancara',
                'slug' => 'percakapan-dengan-penulis-yang-tidak-lagi-menulis',
                'excerpt' => 'Dia berhenti menulis di usia empat puluh tiga. Tidak ada skandal, hanya keputusan pelan bahwa dia sudah selesai.',
            ],
        ];

        $archiveArticles = array_merge($articles, [
            [
                'title' => 'Kota yang Tidak Pernah Tidur Tapi Penduduknya Ngantuk',
                'date' => '15 DES 2025',
                'readTime' => '7 MIN',
                'category' => 'Esai',
                'slug' => 'kota-yang-tidak-pernah-tidur',
                'excerpt' => 'Jakarta bukan kota yang tidak pernah tidur. Jakarta adalah kota yang dipaksa tidak tidur.',
            ],
            [
                'title' => 'Resep Sambal dari Nenek yang Tidak Pernah Ditulis',
                'date' => '01 NOV 2025',
                'readTime' => '3 MIN',
                'category' => 'Catatan',
                'slug' => 'resep-sambal-dari-nenek',
                'excerpt' => 'Nenek tidak pernah menulis resepnya. Semuanya di tangan. Saya mencoba mengingatnya setiap kali memasak.',
            ],
            [
                'title' => 'Tentang Kenapa Kita Berhenti Membaca Buku Fisik',
                'date' => '20 OKT 2025',
                'readTime' => '11 MIN',
                'category' => 'Esai',
                'slug' => 'tentang-kenapa-kita-berhenti-membaca-buku-fisik',
                'excerpt' => 'Bukan karena tidak suka. Mungkin karena kita sudah terlalu terbiasa membaca sesuatu yang bisa di-scroll.',
            ],
        ]);

        $archiveByYear = [];
        foreach ($archiveArticles as $article) {
            $parts = explode(' ', $article['date']);
            $year = end($parts);
            $archiveByYear[$year][] = $article;
        }
        krsort($archiveByYear, SORT_NUMERIC);

        $testimonials = [
            [
                'quote' => 'Tulisan Rara selalu selesai dengan satu kalimat yang membuat saya diam selama beberapa menit. Sekarang saya tidak lagi menganggap esai pendek mudah.',
                'name' => 'Andri Setiawan',
                'role' => 'penulis Kopi Pagi',
            ],
            [
                'quote' => 'Saya membaca Catatan Harian di kereta setiap pagi. Tidak pernah lebih dari tiga menit. Tapi setelah membaca satu, saya selalu menulis catatan kecil di notes HP.',
                'name' => 'Mira Lestari',
                'role' => 'desainer grafis di Bandung',
            ],
            [
                'quote' => 'Rara hanya menulis apa yang ia perhatikan. Setelah dua tahun membaca Catatan Harian, saya rasa saya menjadi lebih sabar, bukan lebih pintar.',
                'name' => 'Hasan Albanna',
                'role' => 'guru SMA di Makassar',
            ],
        ];

        $faqs = [
            [
                'q' => 'Berapa lama Catatan Harian terbit?',
                'a' => 'Setiap Kamis pagi, tanpa kecuali. Kalau Rara sakit, tulisannya lebih pendek, tapi tetap terbit.',
            ],
            [
                'q' => 'Apakah ini newsletter gratis atau berbayar?',
                'a' => 'Gratis. Selamanya. Tidak ada tier berbayar, tidak ada paywall.',
            ],
            [
                'q' => 'Bisa saya menerima edisi sebelumnya?',
                'a' => 'Arsip di situs ini memuat semua edisi sejak November 2024. Gulir ke bagian Arsip.',
            ],
            [
                'q' => 'Boleh saya mengirim tulisan balasan untuk Rara?',
                'a' => 'Boleh. Balas saja ke email newsletter ini. Rara membaca semua surat dan biasanya membalas dalam tiga hari.',
            ],
            [
                'q' => 'Apakah data saya aman?',
                'a' => 'Email anda tidak disimpan di server mana pun. Subscribe via WhatsApp, bukan database.',
            ],
        ];

        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 500; line-height: 1.05; letter-spacing: -0.02em; font-style: normal;';
        $monoStyle = 'font-family: var(--tmpl-font-mono);';
        $totalPosts = count($archiveArticles);
    @endphp

    <div
        class="catatan"
        data-preview-root="membership-1"
        style="
            --tmpl-bg: oklch(98% 0.01 60);
            --tmpl-fg: oklch(20% 0.02 40);
            --tmpl-muted: oklch(45% 0.02 40);
            --tmpl-border: oklch(90% 0.02 60);
            --tmpl-surface: oklch(96% 0.01 60);
            --tmpl-surface-elevated: oklch(99% 0.01 60);
            --tmpl-accent: oklch(60% 0.16 40);
            --tmpl-accent-soft: oklch(92% 0.05 40);
            --tmpl-accent-fg: oklch(15% 0.02 40);
            --tmpl-bg-elevated: oklch(99% 0.01 60);
            --tmpl-font-display: 'Lora', 'Charter', Georgia, serif;
            --tmpl-font-body: 'Inter', system-ui, sans-serif;
            --tmpl-font-mono: 'JetBrains Mono', monospace;
            --tmpl-h1: clamp(2.75rem, 6.5vw, 5.5rem);
            --tmpl-h2: clamp(2rem, 4vw, 3rem);
            --tmpl-body-size: clamp(1rem, 1.1vw, 1.1rem);
            --tmpl-body-line-height: 1.65;
            background: oklch(98% 0.01 60);
            color: oklch(20% 0.02 40);
            font-family: 'Inter', system-ui, sans-serif;
            font-size: clamp(1rem, 1.1vw, 1.1rem);
            line-height: 1.65;
        "
    >
        <!-- 3D AMBIENT: Paper-grain shader (fullscreen) -->
        <div class="catatan__ambient" aria-hidden="true">
            <x-catalog.tmpl-experience-canvas
                preset="cinematic-scroll"
                accent="#FF6719"
                intensity="calm"
            />
        </div>

        <!-- SECTION 1: HERO (80vh) -->
        <section id="hero" class="catatan__hero" style="view-transition-name: hero-membership-1;">
            <div class="catatan__hero-inner">
                <p class="catatan__issue" style="{{ $monoStyle }}">EDISI KE-23, 13 JUNI 2026</p>
                <h1 class="catatan__h1">
                    Catatan Harian
                </h1>
                <p class="catatan__tagline">
                    Tulisan yang layak dibaca.
                </p>
                <div class="catatan__hero-cta">
                    <button type="button" class="catatan__btn catatan__btn--primary" data-scroll-to="berlangganan">
                        Berlangganan
                    </button>
                    <button type="button" class="catatan__btn catatan__btn--ghost" data-scroll-to="tulisan">
                        Baca dulu
                    </button>
                </div>
                <!-- Scroll cue -->
                <button type="button" class="catatan__scroll-cue" data-scroll-to="tentang">
                    <span class="catatan__scroll-line" aria-hidden="true"></span>
                    <span class="catatan__scroll-label" style="{{ $monoStyle }}">Gulir untuk membaca</span>
                </button>
            </div>
        </section>

        <!-- Sticky subscribe line (appears after hero) -->
        <div class="catatan__sticky-line">
            <button type="button" class="catatan__sticky-btn" style="{{ $monoStyle }}" data-scroll-to="berlangganan">
                BERLANGGANAN
            </button>
        </div>

        <!-- Marquee: what people say -->
        <div class="catatan__marquee-top" data-reveal="fade-up">
            <x-catalog.tmpl-marquee
                :items="[
                    '2.400 pembaca setiap Kamis',
                    'Tidak ada iklan',
                    'Tidak ada pelacakan',
                    'Balas semua surat',
                    'Terbit sejak November 2024',
                    'Dari Jakarta, dengan kopi',
                ]"
                separator="·"
                speed="slow"
                accent="var(--tmpl-accent)"
            />
        </div>

        <main>
            <!-- SECTION 2: TENTANG PENULIS -->
            <section id="tentang" class="catatan__section">
                <div class="catatan__section-inner" data-reveal="fade-up">
                    <p class="catatan__eyebrow" style="{{ $monoStyle }}">TENTANG PENULIS</p>
                    <h2 style="{{ $h2Style }}" class="catatan__section-title">Tentang Rara</h2>
                    <div class="catatan__bio">
                        <div class="catatan__bio-photo">
                            <div class="catatan__bio-img">
                                <span class="catatan__bio-placeholder">Foto Rara</span>
                            </div>
                            <div class="catatan__bio-name">
                                <p class="catatan__bio-nama">Rara Adiswara</p>
                                <p class="catatan__bio-role">Penulis Catatan Harian</p>
                                <p class="catatan__bio-loc" style="{{ $monoStyle }}">Jakarta, Indonesia</p>
                            </div>
                        </div>
                        <div class="catatan__bio-text">
                            <p>
                                Rara Adiswara menulis catatan sejak 2017. Sebelumnya ia editor di jurnal sastra kecil di Yogyakarta selama enam tahun. Ia lahir di Padang, pindah ke Jakarta pada usia dua puluh tiga.
                            </p>
                            <p>
                                Tulisannya kebanyakan esai pendek tentang membaca, kesepian kota, dan memori yang tidak berguna. Ia memulai Catatan Harian November 2024 karena tulisan yang tidak dibaca orang lain terasa berat. Sekarang ada sekitar 2.400 orang yang membacanya setiap Kamis.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 3: TULISAN TERBARU (7 articles) -->
            <section id="tulisan" class="catatan__section">
                <div class="catatan__section-inner catatan__section-inner--wide" data-reveal="fade-up">
                    <p class="catatan__eyebrow" style="{{ $monoStyle }}">TULISAN TERBARU</p>
                    <h2 style="{{ $h2Style }}" class="catatan__section-title">Yang sudah terbit</h2>
                    <!-- Post counter -->
                    <p class="catatan__counter">
                        <span class="catatan__counter-num" data-post-count style="{{ $monoStyle }}">{{ $totalPosts }}</span>
                        <span class="catatan__counter-label">tulisan sejak November 2024</span>
                    </p>
                    <div class="catatan__posts">
                        @foreach ($articles as $article)
                            <article class="catatan__post">
                                <div class="catatan__post-meta">
                                    <time class="catatan__post-date" style="{{ $monoStyle }}">{{ $article['date'] }}</time>
                                    <span class="catatan__post-cat">{{ $article['category'] }}</span>
                                    <span class="catatan__post-read" style="{{ $monoStyle }}">{{ $article['readTime'] }}</span>
                                </div>
                                <h3 class="catatan__post-title">
                                    <a href="#" class="catatan__post-link">
                                        {{ $article['title'] }}
                                    </a>
                                </h3>
                                <p class="catatan__post-excerpt">{{ $article['excerpt'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- SECTION 4: ARSIP (filtered list) -->
            <section id="arsip" class="catatan__section catatan__section--warm">
                <div class="catatan__section-inner catatan__section-inner--wide" data-reveal="fade-up">
                    <p class="catatan__eyebrow" style="{{ $monoStyle }}">ARSIP</p>
                    <h2 style="{{ $h2Style }}" class="catatan__section-title">Semua tulisan</h2>
                    <!-- Category filter pills -->
                    <div class="catatan__filters" role="tablist" aria-label="Filter kategori">
                        @foreach ($categories as $cat)
                            <button
                                type="button"
                                role="tab"
                                aria-pressed="{{ $cat === 'Semua' ? 'true' : 'false' }}"
                                class="catatan__filter-pill{{ $cat === 'Semua' ? ' catatan__filter-pill--active' : '' }}"
                                data-filter="{{ $cat }}"
                            >
                                {{ $cat }}
                            </button>
                        @endforeach
                    </div>
                    <!-- Archive list grouped by year -->
                    <div class="catatan__archive" role="tabpanel">
                        @foreach ($archiveByYear as $year => $yearArticles)
                            <p class="catatan__archive-year" data-archive-year="{{ $year }}" style="{{ $monoStyle }}">{{ $year }}</p>
                            @foreach ($yearArticles as $article)
                                <article class="catatan__archive-item" data-archive-item data-category="{{ $article['category'] }}" data-year="{{ $year }}">
                                    <time class="catatan__archive-date" style="{{ $monoStyle }}">{{ $article['date'] }}</time>
                                    <a href="#" class="catatan__archive-title">{{ $article['title'] }}</a>
                                    <span class="catatan__archive-cat">{{ $article['category'] }}</span>
                                    <span class="catatan__archive-read" style="{{ $monoStyle }}">{{ $article['readTime'] }}</span>
                                </article>
                            @endforeach
                        @endforeach
                        <p class="catatan__archive-empty" data-archive-empty hidden>
                            Belum ada tulisan di kategori ini. Coba kategori lain, atau lihat semua tulisan.
                        </p>
                    </div>
                </div>
            </section>

            <!-- SECTION 5: BERLANGGANAN (subscribe form) -->
            <section id="berlangganan" class="catatan__section catatan__section--subscribe">
                <div class="catatan__section-inner catatan__section-inner--narrow" data-reveal="fade-up">
                    <p class="catatan__eyebrow" style="{{ $monoStyle }}">BERLANGGANAN</p>
                    <h2 style="{{ $h2Style }}" class="catatan__section-title">Tetap terhubung</h2>
                    <p class="catatan__subscribe-intro">
                        Terbit setiap Kamis. Tanpa iklan, tanpa pelacakan.
                    </p>
                    <x-catalog.tmpl-form
                        :fields="[
                            ['key' => 'nama', 'label' => 'Nama', 'type' => 'text', 'placeholder' => 'Nama anda', 'required' => true],
                            ['key' => 'email', 'label' => 'Email', 'type' => 'email', 'placeholder' => 'Email anda', 'required' => true],
                        ]"
                        submit-label="Kirim ke WhatsApp Rara"
                        whatsapp-phone="62812XXXXXXX"
                        whatsapp-message-prefix="Halo Rara, saya ingin berlangganan Catatan Harian."
                        :accent="'#FF6719'"
                    />
                    <p class="catatan__subscribe-note">
                        Email tidak disimpan. Pesan langsung ke WhatsApp Rara.
                    </p>
                </div>
            </section>

            <!-- SECTION 6: TESTIMONI (3 cards) -->
            <section id="testimoni" class="catatan__section">
                <div class="catatan__section-inner catatan__section-inner--narrow" data-reveal="fade-up">
                    <p class="catatan__eyebrow" style="{{ $monoStyle }}">APA KATA MEREKA</p>
                    <h2 style="{{ $h2Style }}" class="catatan__section-title">Tentang Catatan Harian</h2>
                    <div class="catatan__testimoni-list">
                        @foreach ($testimonials as $i => $testimonial)
                            <figure data-testimonial="{{ $i }}" class="catatan__testimoni">
                                <div class="catatan__testimoni-quote" aria-hidden="true">&ldquo;</div>
                                <blockquote class="catatan__testimoni-text">
                                    {{ $testimonial['quote'] }}
                                </blockquote>
                                <figcaption class="catatan__testimoni-attr" style="{{ $monoStyle }}">
                                    {{ $testimonial['name'] }}, {{ $testimonial['role'] }}
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- SECTION 7: PERTANYAAN (FAQ) -->
            <section id="pertanyaan" class="catatan__section">
                <div class="catatan__section-inner catatan__section-inner--narrow" data-reveal="fade-up">
                    <p class="catatan__eyebrow" style="{{ $monoStyle }}">PERTANYAAN</p>
                    <h2 style="{{ $h2Style }}" class="catatan__section-title">Yang sering ditanyakan</h2>
                    <div class="catatan__faq">
                        @foreach ($faqs as $faq)
                            <details class="catatan__faq-item">
                                <summary class="catatan__faq-q">
                                    {{ $faq['q'] }}
                                </summary>
                                <p class="catatan__faq-a">
                                    {{ $faq['a'] }}
                                </p>
                            </details>
                        @endforeach
                    </div>
                </div>
            </section>
        </main>

        <!-- SECTION 8: FOOTER -->
        <x-catalog.tmpl-footer
            data-reveal="fade-up"
            brand-name="Catatan Harian"
            variant="signoff"
            signoff="Oleh Rara Adiswara. Dari Jakarta, dengan kopi."
            accent="#FF6719"
            signature="© 2024 sampai 2026 Rara Adiswara. Hak cipta dilindungi."
            :links="[
                ['label' => 'Tentang Rara', 'href' => '#tentang'],
                ['label' => 'Arsip', 'href' => '#arsip'],
                ['label' => 'Berlangganan', 'href' => '#berlangganan'],
            ]"
        />

        <!-- Footer bottom links -->
        <div class="catatan__footer-bottom">
            <button type="button" class="catatan__footer-link" data-scroll-top>
                Balik ke atas
            </button>
            <a href="#" class="catatan__footer-link">Berhenti berlangganan</a>
            <a href="#" class="catatan__footer-link">RSS (akan datang)</a>
        </div>

        <!-- WhatsApp FAB -->
        <x-catalog.tmpl-whatsapp-fab
            template-name="Catatan Harian"
            template-category="membership"
        />
    </div>
@endsection
