@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/architecture-3.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/architecture-3.js'])
@endpush

@section('content')
    @php
        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 400; line-height: 1.05; letter-spacing: -0.02em; font-style: italic;';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 400; line-height: 1.05; letter-spacing: -0.02em; font-style: italic;';
        $monoStyle = 'font-family: var(--tmpl-font-mono);';

        $navLinks = [
            ['label' => 'Layanan', 'href' => '#layanan'],
            ['label' => 'Proyek', 'href' => '#proyek'],
            ['label' => 'Material', 'href' => '#material'],
            ['label' => 'Kuis', 'href' => '#kuis'],
            ['label' => 'Galeri', 'href' => '#galeri'],
            ['label' => 'Kontak', 'href' => '#kontak'],
        ];

        $footerLinks = [
            ['label' => 'Layanan', 'href' => '#layanan'],
            ['label' => 'Proyek', 'href' => '#proyek'],
            ['label' => 'Material', 'href' => '#material'],
            ['label' => 'Kuis Gaya', 'href' => '#kuis'],
            ['label' => 'Galeri', 'href' => '#galeri'],
            ['label' => 'Kontak', 'href' => '#kontak'],
        ];

        $layanan = [
            ['icon' => 'i-lucide-pen-tool', 'title' => 'Desain Interior', 'desc' => 'Konsep hingga penataan akhir. Moodboard, denah, dan rencana pencahayaan.'],
            ['icon' => 'i-lucide-message-circle', 'title' => 'Konsultasi', 'desc' => 'Sesi 60 menit. Analisis ruangan, rekomendasi gaya, estimasi anggaran.'],
            ['icon' => 'i-lucide-paintbrush', 'title' => 'Styling', 'desc' => 'Aksesori, tanaman, tekstil. Ruangan langsung siap ditempati.'],
            ['icon' => 'i-lucide-cube', 'title' => 'Visualisasi', 'desc' => 'Render 3D fotorealistik sebelum eksekusi. Lihat sebelum belanja.'],
        ];

        $proyek = [
            ['name' => 'Ruang Kerja Minimalis', 'style' => 'Minimalis', 'location' => 'Jakarta Selatan', 'year' => '2025', 'desc' => 'Kantor 18 m² dengan meja jati custom dan rak tersembunyi. Cahaya alami penuh tanpa lampu siang hari.'],
            ['name' => 'Apartemen Studio', 'style' => 'Skandinavia', 'location' => 'Bandung', 'year' => '2024', 'desc' => 'Unit 28 m² yang terasa lapang berkat palet terang dan furnitur multifungsi. Dapur terbuka menyatu.'],
            ['name' => 'Rumah Keluarga', 'style' => 'Klasik', 'location' => 'BSD City', 'year' => '2024', 'desc' => 'Tiga kamar dengan ruang bermain anak terintegrasi. Material lokal: batu palimanan dan kayu jati.'],
            ['name' => 'Kafe Industrial', 'style' => 'Industrial', 'location' => 'Bandung', 'year' => '2023', 'desc' => 'Kafe 85 m² dengan bata ekspos, besi tempa, dan lampu Edison. Hangat meski industrial.'],
            ['name' => 'Butik Fashion', 'style' => 'Boho', 'location' => 'Kemang, Jakarta', 'year' => '2023', 'desc' => 'Butik 45 m² dengan rotan anyaman, cermin lengkung, dan lantai teraso. Setiap sudut spot foto.'],
            ['name' => 'Villa Pantai', 'style' => 'Boho', 'location' => 'Canggu, Bali', 'year' => '2025', 'desc' => 'Pintu geser kaca membuka ke taman tropis. Kayu kelapa, linen putih, anyaman bambu lokal.'],
        ];

        $materials = [
            ['name' => 'Jati Jepara', 'origin' => 'Jepara, Jawa Tengah', 'desc' => 'Kayu jati reclaimed dari perahu nelayan. Serat unik, tahan rayap, makin indah seiring waktu.', 'color' => '#8B6914', 'category' => 'Kayu'],
            ['name' => 'Linen', 'origin' => 'Eropa (via Jakarta)', 'desc' => 'Kain natural untuk tirai dan tekstil. Lembut, bernapas, makin lentur setelah dicuci.', 'color' => '#D4C5A9', 'category' => 'Tekstil'],
            ['name' => 'Palimanan', 'origin' => 'Cirebon, Jawa Barat', 'desc' => 'Batu kapur krem kekuningan. Cocok untuk dinding aksen dan lantai teras. Terjangkau.', 'color' => '#E8D5B7', 'category' => 'Batu'],
            ['name' => 'Kuningan', 'origin' => 'Yogyakarta', 'desc' => 'Logam paten alami untuk pegangan pintu dan lampu gantung. Berubah emas ke cokelat gelap.', 'color' => '#B8860B', 'category' => 'Logam'],
            ['name' => 'Keramik', 'origin' => 'Plered, Jawa Barat', 'desc' => 'Keramik tangan dengan glazur tak rata. Setiap keping unik, hidupkan dinding dapur.', 'color' => '#C4A882', 'category' => 'Keramik'],
            ['name' => 'Batu Alam', 'origin' => 'Bali & Lombok', 'desc' => 'Batu kali dan paras untuk taman dan kamar mandi. Tahan cuaca, tekstur alami.', 'color' => '#9B8B7A', 'category' => 'Batu'],
        ];

        $quizQuestions = [
            ['q' => 'Perasaan pertama saat masuk ruangan ideal?', 'options' => ['Tenang dan rapi', 'Hangat dan penuh karakter', 'Megah dan elegan', 'Bebas dan penuh warna']],
            ['q' => 'Warna yang paling membuat nyaman?', 'options' => ['Putih, krem, abu terang', 'Cokelat kayu, hijau zaitun', 'Hitam, emas, marmer gelap', 'Terracotta, mustard, sage']],
            ['q' => 'Material yang disentuh duluan di toko furnitur?', 'options' => ['Kayu berwarna terang', 'Kayu jati tua atau batu alam', 'Marmer atau logam mengkilap', 'Rotan, linen, anyaman']],
            ['q' => 'Suasana saat pulang kerja?', 'options' => ['Hotel yang rapi dan tenang', 'Rumah nenek yang hangat', 'Lobi hotel bintang lima', 'Kafe di Bali yang santai']],
            ['q' => 'Anggaran untuk satu ruangan?', 'options' => ['Di bawah Rp 50 juta', 'Rp 50 - 150 juta', 'Rp 150 - 300 juta', 'Di atas Rp 300 juta']],
        ];

        $quizStyles = ['Minimalis', 'Klasik', 'Industrial', 'Boho'];
        $quizStyleDescriptions = [
            'Minimalis' => 'Bersih, fungsional, tidak berlebihan. Sedikit elemen, dampak besar.',
            'Klasik' => 'Kemewahan yang tidak mencolok. Material pilihan, detail halus.',
            'Industrial' => 'Kejujuran material. Bata ekspos, besi tempa, beton polos.',
            'Boho' => 'Tekstur, pola, dan tanaman. Ruangan hidup dan personal.',
        ];

        $galeri = [
            ['label' => 'Ruang Tamu', 'angle' => 15],
            ['label' => 'Dapur', 'angle' => 45],
            ['label' => 'Kamar Tidur', 'angle' => 75],
            ['label' => 'Kamar Mandi', 'angle' => 105],
            ['label' => 'Ruang Kerja', 'angle' => 135],
            ['label' => 'Teras', 'angle' => 165],
            ['label' => 'Ruang Makan', 'angle' => 195],
            ['label' => 'Taman Dalam', 'angle' => 225],
        ];

        $lightboxImages = array_map(
            static fn (array $item): array => ['src' => '', 'alt' => $item['label'], 'caption' => $item['label']],
            $galeri,
        );

        $contactFields = [
            ['key' => 'nama', 'label' => 'Nama', 'type' => 'text', 'placeholder' => 'Nama lengkap', 'required' => true],
            ['key' => 'email', 'label' => 'Email', 'type' => 'email', 'placeholder' => 'email@contoh.com', 'required' => true],
            ['key' => 'wa', 'label' => 'WhatsApp', 'type' => 'tel', 'placeholder' => '+62 8xx-xxxx-xxxx', 'required' => true],
            ['key' => 'tipe', 'label' => 'Tipe Ruangan', 'type' => 'select', 'options' => ['Apartemen', 'Rumah', 'Kantor', 'Kafe / Restoran', 'Lainnya'], 'required' => true],
            ['key' => 'luas', 'label' => 'Luas (m²)', 'type' => 'text', 'placeholder' => 'contoh: 45'],
            ['key' => 'lokasi', 'label' => 'Lokasi', 'type' => 'text', 'placeholder' => 'contoh: Kemang, Jakarta Selatan'],
            ['key' => 'gaya', 'label' => 'Gaya yang Diminati', 'type' => 'select', 'options' => ['Minimalis', 'Skandinavia', 'Industrial', 'Boho', 'Klasik', 'Belum tahu']],
            ['key' => 'pesan', 'label' => 'Pesan', 'type' => 'textarea', 'placeholder' => 'Ceritakan ruangan Anda...'],
        ];

        $waMessage = 'Halo Ruang Studio, saya tertarik untuk memulai proyek interior. Bisa diskusi?';
        $waUrl = 'https://wa.me/6285188627365?text=' . rawurlencode($waMessage);
    @endphp

    <div
        class="ruang"
        data-preview-root="architecture-3"
        style="--tmpl-bg: oklch(96% 0.02 50); --tmpl-fg: oklch(20% 0.04 30); --tmpl-muted: oklch(45% 0.03 30); --tmpl-border: oklch(88% 0.03 50); --tmpl-surface: oklch(94% 0.02 50); --tmpl-surface-elevated: oklch(98% 0.02 50); --tmpl-accent: oklch(50% 0.12 30); --tmpl-accent-soft: oklch(92% 0.05 30); --tmpl-accent-fg: oklch(99% 0.01 50); --tmpl-bg-elevated: oklch(98% 0.02 50); --tmpl-font-display: 'Fraunces', 'Playfair Display', Georgia, serif; --tmpl-font-body: 'Inter', system-ui, sans-serif; --tmpl-font-mono: 'JetBrains Mono', monospace; --tmpl-h1: clamp(2.75rem, 6vw, 5.5rem); --tmpl-h2: clamp(2rem, 4vw, 3rem); --tmpl-body-size: clamp(0.95rem, 1vw, 1rem); --tmpl-body-line-height: 1.6; --ruang-accent: oklch(50% 0.12 30); --ruang-accent-soft: oklch(92% 0.05 30); --ruang-accent-fg: oklch(99% 0.01 50); background: oklch(96% 0.02 50); color: oklch(20% 0.04 30); font-family: 'Inter', system-ui, sans-serif; font-size: clamp(0.95rem, 1vw, 1rem); line-height: 1.6;"
    >
        <x-catalog.tmpl-navbar
            brand="Ruang Studio"
            :links="$navLinks"
            accent="var(--tmpl-accent)"
            bg="var(--tmpl-surface-elevated)"
            text="var(--tmpl-fg)"
            variant="glass"
            :show-theme-toggle="false"
            :show-whatsapp-cta="true"
            whatsapp-message="Halo Ruang Studio, saya mau tanya soal desain interior."
            force-mode="light"
        />

        <!-- SECTION 1: HERO + 3D -->
        <section id="hero" class="ruang-hero" data-section style="view-transition-name: hero-architecture-3">
            <div class="ruang-hero__inner">
                <div class="ruang-hero__text">
                    <div data-hero-reveal>
                        <p class="ruang-hero__label" style="{{ $monoStyle }}">Studio Desain Interior &middot; Jakarta &amp; Bandung</p>
                        <h1 class="ruang-hero__title" style="{{ $h1Style }}">Ruang yang<br>bercerita.</h1>
                        <p class="ruang-hero__sub">Interior untuk apartemen, rumah, dan ruang kerja. 6 gaya, 1 filosofi: ruangan yang terasa personal.</p>
                        <div class="ruang-hero__ctas">
                            <a href="#kuis" class="ruang-btn ruang-btn--primary" style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg)">Temukan Gaya Anda</a>
                            <a href="#proyek" class="ruang-btn ruang-btn--ghost" style="border-color: var(--tmpl-accent); color: var(--tmpl-accent)">Lihat Proyek</a>
                        </div>
                    </div>
                </div>

                <!-- 3D Material Sphere placeholder -->
                <div class="ruang-hero__sphere-wrap">
                    <div class="ruang-hero__sphere">
                        @foreach ($materials as $i => $material)
                            <div
                                class="ruang-hero__sphere-petal"
                                style="background: {{ $material['color'] }}; transform: rotate({{ $i * 60 }}deg) translateY(-100px); animation-delay: {{ $i * 0.2 }}s"
                            ></div>
                        @endforeach
                        <span class="ruang-hero__sphere-label" style="{{ $monoStyle }}">Material Sphere</span>
                    </div>
                </div>
            </div>
            <div class="ruang-hero__scroll" style="{{ $monoStyle }}">Scroll</div>
        </section>

        <!-- SECTION 2: LAYANAN -->
        <section id="layanan" class="ruang-section" data-section>
            <div class="ruang-container">
                <p class="ruang-label" style="{{ $monoStyle }}">Layanan</p>
                <h2 class="ruang-h2" style="{{ $h2Style }}">Empat cara kami membantu.</h2>
                <div class="ruang-layanan-grid" data-reveal="stagger-children">
                    @foreach ($layanan as $i => $service)
                        <article class="ruang-layanan-card" style="border-color: var(--tmpl-border)">
                            <div class="ruang-layanan-icon" style="background: var(--tmpl-accent-soft); color: var(--tmpl-accent)">
                                <x-catalog.tmpl-icon :name="$service['icon']" class="w-5 h-5" />
                            </div>
                            <span class="ruang-layanan-num" style="{{ $monoStyle }}">0{{ $i + 1 }}</span>
                            <h3 class="ruang-layanan-title">{{ $service['title'] }}</h3>
                            <p class="ruang-layanan-desc">{{ $service['desc'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 3: PROYEK -->
        <section id="proyek" class="ruang-section ruang-section--alt" style="background: var(--tmpl-surface)" data-section>
            <div class="ruang-container">
                <p class="ruang-label" style="{{ $monoStyle }}">Proyek</p>
                <h2 class="ruang-h2" style="{{ $h2Style }}">Enam ruangan, enam cerita.</h2>
                <div class="ruang-proyek-grid" data-reveal="stagger-children">
                    @foreach ($proyek as $i => $project)
                        <article class="ruang-proyek-card">
                            <div class="ruang-proyek-img" style="background: linear-gradient({{ 135 + $i * 30 }}deg, var(--tmpl-accent-soft), var(--tmpl-muted))">
                                <span class="ruang-proyek-img-label" style="{{ $monoStyle }}">Foto interior</span>
                            </div>
                            <div class="ruang-proyek-info">
                                <div class="ruang-proyek-meta">
                                    <span class="ruang-proyek-tag" style="background: var(--tmpl-accent-soft); color: var(--tmpl-accent)">{{ $project['style'] }}</span>
                                    <span class="ruang-proyek-loc" style="{{ $monoStyle }}">{{ $project['location'] }}</span>
                                </div>
                                <h3 class="ruang-proyek-name">{{ $project['name'] }}</h3>
                                <p class="ruang-proyek-desc">{{ $project['desc'] }}</p>
                                <span class="ruang-proyek-year" style="{{ $monoStyle }}">{{ $project['year'] }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 4: MATERIAL -->
        <section id="material" class="ruang-section" data-section>
            <div class="ruang-container">
                <p class="ruang-label" style="{{ $monoStyle }}">Material</p>
                <h2 class="ruang-h2" style="{{ $h2Style }}">Material Indonesia yang kami pakai.</h2>
                <p class="ruang-section-sub">Radius 300 km dari lokasi proyek. Tahan lama, mudah dirawat.</p>
                <div class="ruang-material-grid" data-reveal="stagger-children">
                    @foreach ($materials as $material)
                        <article class="ruang-material-card" style="border-color: var(--tmpl-border)">
                            <div class="ruang-material-swatch" style="background: {{ $material['color'] }}"></div>
                            <div class="ruang-material-info">
                                <span class="ruang-material-cat" style="{{ $monoStyle }}">{{ $material['category'] }}</span>
                                <h3 class="ruang-material-name">{{ $material['name'] }}</h3>
                                <p class="ruang-material-origin" style="{{ $monoStyle }}">{{ $material['origin'] }}</p>
                                <p class="ruang-material-desc">{{ $material['desc'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Sample Box -->
                <div class="ruang-sample-box" style="background: var(--tmpl-surface-elevated); border-color: var(--tmpl-border)">
                    <div>
                        <h3 class="ruang-sample-title">Pesan Kotak Sampel</h3>
                        <p class="ruang-sample-desc">6 sampel material (5 &times; 5 cm) langsung ke alamat. Pegang dan rasakan sebelum memutuskan.</p>
                    </div>
                    <button
                        type="button"
                        class="ruang-btn ruang-btn--primary"
                        style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg)"
                        data-sample-toggle
                        aria-expanded="false"
                        aria-controls="ruang-sample-detail"
                    >Pesan Sampel</button>
                </div>
                <div
                    id="ruang-sample-detail"
                    class="ruang-sample-detail"
                    style="background: var(--tmpl-surface); border-color: var(--tmpl-border)"
                    data-sample-detail
                    hidden
                >
                    <p class="ruang-sample-detail-text">Dikirim 3-5 hari. Isi: Jati Jepara, Linen, Palimanan, Kuningan, Keramik, Batu Alam. Gratis ongkir Jabodetabek.</p>
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="ruang-btn ruang-btn--primary" style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg)">Pesan via WhatsApp</a>
                </div>
            </div>
        </section>

        <!-- SECTION 5: QUIZ -->
        <section id="kuis" class="ruang-section ruang-section--alt" style="background: var(--tmpl-surface)" data-section>
            <div class="ruang-container ruang-container--narrow">
                <p class="ruang-label" style="{{ $monoStyle }}">Kuis Gaya</p>
                <h2 class="ruang-h2" style="{{ $h2Style }}">Belum tahu gaya Anda?</h2>
                <p class="ruang-section-sub">Jawab 5 pertanyaan. Kami beri tahu gaya yang cocok.</p>

                <div
                    data-quiz
                    data-quiz-styles="{{ json_encode($quizStyles, JSON_UNESCAPED_UNICODE) }}"
                    data-quiz-descriptions="{{ json_encode($quizStyleDescriptions, JSON_UNESCAPED_UNICODE) }}"
                >
                    <div data-quiz-questionnaire>
                        <!-- Progress -->
                        <div class="ruang-quiz-progress">
                            <div class="ruang-quiz-progress-bar" data-quiz-progress style="width: 20%; background: var(--tmpl-accent)"></div>
                        </div>

                        <!-- Questions -->
                        @foreach ($quizQuestions as $qi => $question)
                            <div class="ruang-quiz-q" data-quiz-question="{{ $qi }}" @if ($qi !== 0) hidden @endif>
                                <p class="ruang-quiz-step" style="{{ $monoStyle }}">Pertanyaan {{ $qi + 1 }} dari {{ count($quizQuestions) }}</p>
                                <h3 class="ruang-quiz-question">{{ $question['q'] }}</h3>
                                <div class="ruang-quiz-options">
                                    @foreach ($question['options'] as $oi => $option)
                                        <button
                                            type="button"
                                            class="ruang-quiz-opt"
                                            style="border-color: var(--tmpl-border)"
                                            data-quiz-option="{{ $oi }}"
                                        >
                                            <span class="ruang-quiz-opt-letter" style="{{ $monoStyle }}">{{ chr(65 + $oi) }}</span>
                                            {{ $option }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Result -->
                    <div class="ruang-quiz-result" data-quiz-result hidden>
                        <p class="ruang-quiz-result-label" style="{{ $monoStyle }}">Gaya Anda</p>
                        <h3 class="ruang-quiz-result-style" data-quiz-result-style style="color: var(--tmpl-accent)"></h3>
                        <p class="ruang-quiz-result-desc" data-quiz-result-desc></p>
                        <div class="ruang-quiz-result-actions">
                            <a href="#proyek" class="ruang-btn ruang-btn--primary" data-quiz-result-link style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg)">Lihat Proyek</a>
                            <button type="button" class="ruang-btn ruang-btn--ghost" style="border-color: var(--tmpl-accent); color: var(--tmpl-accent)" data-quiz-reset>Ulangi Kuis</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 6: GALERI -->
        <section id="galeri" class="ruang-section" data-section>
            <div class="ruang-container">
                <p class="ruang-label" style="{{ $monoStyle }}">Galeri</p>
                <h2 class="ruang-h2" style="{{ $h2Style }}">Potongan dari ruangan yang sudah hidup.</h2>
                <div class="ruang-galeri-grid" data-reveal="stagger-children">
                    @foreach ($galeri as $i => $galleryItem)
                        <button type="button" class="ruang-galeri-item" data-gallery-item="{{ $i }}">
                            <div
                                class="ruang-galeri-img"
                                style="background: linear-gradient({{ $galleryItem['angle'] }}deg, var(--tmpl-accent-soft), var(--tmpl-muted), var(--tmpl-surface))"
                            >
                                <span class="ruang-galeri-img-label" style="{{ $monoStyle }}">{{ $galleryItem['label'] }}</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Lightbox -->
        <x-catalog.tmpl-lightbox :images="$lightboxImages" />

        <!-- SECTION 7: KONTAK -->
        <section id="kontak" class="ruang-section ruang-section--alt" style="background: var(--tmpl-surface)" data-section>
            <div class="ruang-container">
                <div class="ruang-kontak-grid" data-reveal="stagger-children">
                    <div class="ruang-kontak-info">
                        <p class="ruang-label" style="{{ $monoStyle }}">Kontak</p>
                        <h2 class="ruang-h2" style="{{ $h2Style }}">Mulai proyek Anda.</h2>
                        <p class="ruang-kontak-sub">Balas dalam 48 jam. Konsultasi pertama 60 menit, gratis.</p>
                        <div class="ruang-kontak-detail">
                            <div>
                                <span class="ruang-kontak-detail-label" style="{{ $monoStyle }}">Studio</span>
                                <p>Jl. Cipete Raya No. 88, Jakarta Selatan 12410</p>
                                <p>Buka dengan janji temu &middot; Senin-Sabtu 10.00-19.00</p>
                            </div>
                            <div>
                                <span class="ruang-kontak-detail-label" style="{{ $monoStyle }}">WhatsApp</span>
                                <p>+62 851-8862-7365</p>
                            </div>
                            <div>
                                <span class="ruang-kontak-detail-label" style="{{ $monoStyle }}">Email</span>
                                <p>halo@ruangstudio.id</p>
                            </div>
                        </div>
                        <a
                            href="{{ $waUrl }}"
                            target="_blank"
                            rel="noopener"
                            class="ruang-btn ruang-btn--primary ruang-kontak-wa"
                            style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg)"
                        >
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.521.149-.174.198-.298.298-.497.099-.198.05-.372-.025-.521-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.626.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            Chat WhatsApp
                        </a>
                    </div>

                    <div class="ruang-kontak-form-wrap" style="background: var(--tmpl-surface-elevated); border-color: var(--tmpl-border)">
                        <x-catalog.tmpl-form
                            :fields="$contactFields"
                            submit-label="Kirim Pesan"
                            whatsapp-phone="6285188627365"
                            whatsapp-message-prefix="Halo Ruang Studio, saya ingin konsultasi desain interior."
                            accent="var(--tmpl-accent)"
                        />
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 8: FOOTER -->
        <x-catalog.tmpl-footer
            data-reveal="fade-up"
            brand-name="Ruang Studio"
            variant="columns"
            accent="var(--tmpl-accent)"
            bg="var(--tmpl-fg)"
            text="var(--tmpl-bg)"
            signature="Ruang yang bercerita. Interior untuk apartemen, rumah, dan ruang kerja."
            :links="$footerLinks"
        />

        <!-- WHATSAPP FAB -->
        <x-catalog.tmpl-whatsapp-fab
            template-name="Ruang Studio"
            template-category="architecture"
        />
    </div>
@endsection
