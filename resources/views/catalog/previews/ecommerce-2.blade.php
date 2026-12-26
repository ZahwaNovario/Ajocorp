@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/ecommerce-2.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/ecommerce-2.js'])
@endpush

@section('content')
    @php
        $fmt = static fn (int $n): string => 'Rp ' . number_format($n, 0, ',', '.');
        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 400; line-height: 1.05; letter-spacing: -0.02em; font-style: italic; color: var(--tmpl-fg);';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 400; line-height: 1.05; letter-spacing: -0.02em; font-style: italic; color: var(--tmpl-fg);';

        $navLinks = [
            ['label' => 'Cerita', 'href' => '#cerita'],
            ['label' => 'Produk', 'href' => '#produk'],
            ['label' => 'Bahan', 'href' => '#bahan'],
            ['label' => 'Quiz', 'href' => '#quiz'],
            ['label' => 'Testimoni', 'href' => '#testimoni'],
            ['label' => 'FAQ', 'href' => '#faq'],
        ];

        $products = [
            [
                'id' => 'serum-vitamin-c',
                'name' => 'Serum Vitamin C 10%',
                'price' => 129000,
                'description' => 'L-Ascorbic Acid stabil untuk mencerahkan dan melindungi dari radikal bebas.',
                'keyIngredients' => ['L-Ascorbic Acid 10%', 'Ferulic Acid 0.5%', 'Vitamin E 1%'],
                'tags' => ['Bestseller', 'BPOM'],
                'volume' => '30ml',
            ],
            [
                'id' => 'moisturizer-barrier',
                'name' => 'Moisturizer Barrier Repair',
                'price' => 119000,
                'description' => 'Ceramide NP + Squalane untuk memperbaiki skin barrier. Ringan, cepat meresap.',
                'keyIngredients' => ['Ceramide NP 2%', 'Squalane 5%', 'Panthenol 2%'],
                'tags' => ['BPOM', 'Halal'],
                'volume' => '50ml',
            ],
            [
                'id' => 'sunscreen-spf50',
                'name' => 'Sunscreen SPF 50+ PA++++',
                'price' => 89000,
                'description' => 'Tabir surya hybrid ringan. Tanpa whitecast, cocok untuk kulit berminyak.',
                'keyIngredients' => ['Bis-Ethylhexyloxyphenol Methoxyphenyl Triazine', 'Niacinamide 2%', 'Centella Asiatica'],
                'tags' => ['Daily Use', 'BPOM', 'Halal'],
                'volume' => '50ml',
            ],
            [
                'id' => 'cleanser-gentle',
                'name' => 'Cleanser Gentle Foam',
                'price' => 79000,
                'description' => 'pH 5.5, tidak mengeringkan. Membersihkan tanpa merusak skin barrier.',
                'keyIngredients' => ['Cocamidopropyl Betaine', 'Sodium Hyaluronate', 'Allantoin'],
                'tags' => ['BPOM', 'Halal'],
                'volume' => '100ml',
            ],
            [
                'id' => 'toner-exfoliating',
                'name' => 'Toner Exfoliating AHA BHA',
                'price' => 99000,
                'description' => 'Eksfoliasi lembut untuk pergantian sel kulit. Menyamarkan noda hitam.',
                'keyIngredients' => ['Glycolic Acid 5%', 'Salicylic Acid 0.5%', 'Centella Asiatica'],
                'tags' => ['For Night Use', 'BPOM'],
                'volume' => '100ml',
            ],
            [
                'id' => 'eye-cream-caffeine',
                'name' => 'Eye Cream Caffeine + Peptide',
                'price' => 149000,
                'description' => 'Caffeine + Matrixyl untuk mengurangi lingkaran hitam dan garis halus.',
                'keyIngredients' => ['Caffeine 3%', 'Matrixyl 2%', 'Niacinamide 3%'],
                'tags' => ['BPOM', 'Halal'],
                'volume' => '15ml',
            ],
        ];

        $productsByName = [];
        foreach ($products as $product) {
            $productsByName[$product['name']] = $product;
        }

        $quizQuestions = [
            [
                'id' => 'concern',
                'text' => 'Apa masalah kulit utama yang ingin kamu atasi?',
                'options' => ['Jerawat & bruntusan', 'Kulit kusam & noda hitam', 'Kulit kering & dehidrasi', 'Garis halus & penuaan'],
            ],
            [
                'id' => 'age',
                'text' => 'Berapa rentang usia kamu?',
                'options' => ['18 - 24 tahun', '25 - 34 tahun', '35 - 44 tahun', '45 tahun ke atas'],
            ],
            [
                'id' => 'freq',
                'text' => 'Seberapa sering kamu pakai skincare saat ini?',
                'options' => ['Setiap hari, sudah punya rutinitas', 'Hampir setiap hari', 'Kadang-kadang, tidak rutin', 'Baru mulai, masih coba-coba'],
            ],
            [
                'id' => 'budget',
                'text' => 'Budget skincare per bulan?',
                'options' => ['Di bawah Rp 200.000', 'Rp 200.000 - Rp 500.000', 'Di atas Rp 500.000'],
            ],
        ];

        $quizResults = [
            'jerawat' => [
                'note' => 'Kombinasi pencerah + perlindungan harian untuk kulit berjerawat.',
                'names' => ['Serum Vitamin C 10%', 'Sunscreen SPF 50+ PA++++', 'Cleanser Gentle Foam'],
            ],
            'kusam' => [
                'note' => 'Eksfoliasi + pencerah untuk mengembalikan cahaya kulit.',
                'names' => ['Serum Vitamin C 10%', 'Toner Exfoliating AHA BHA', 'Moisturizer Barrier Repair'],
            ],
            'kering' => [
                'note' => 'Hidrasi intensif untuk kulit kering dan dehidrasi.',
                'names' => ['Moisturizer Barrier Repair', 'Eye Cream Caffeine + Peptide', 'Cleanser Gentle Foam'],
            ],
            'penuaan' => [
                'note' => 'Rutinitas anti-penuaan untuk kulit 35+.',
                'names' => ['Eye Cream Caffeine + Peptide', 'Serum Vitamin C 10%', 'Moisturizer Barrier Repair'],
            ],
        ];

        $ingredients = [
            ['name' => 'Niacinamide', 'inci' => 'Niacinamide', 'aka' => 'Vitamin B3', 'benefit' => 'Mencerahkan, mengontrol minyak, memperkuat skin barrier.', 'cocok' => 'Semua jenis kulit'],
            ['name' => 'Vitamin C', 'inci' => 'L-Ascorbic Acid', 'aka' => 'Askorbat', 'benefit' => 'Antioksidan kuat, mencerahkan noda hitam, merangsang kolagen.', 'cocok' => 'Kusam, noda hitam'],
            ['name' => 'Hyaluronic Acid', 'inci' => 'Sodium Hyaluronate', 'aka' => 'HA', 'benefit' => 'Menarik air ke kulit, hidrasi hingga lapisan dalam.', 'cocok' => 'Kering, dehidrasi'],
            ['name' => 'Retinol', 'inci' => 'Retinol', 'aka' => 'Vitamin A', 'benefit' => 'Mempercepat pergantian sel, mengurangi garis halus dan kerutan.', 'cocok' => 'Penuaan, tekstur tidak rata'],
            ['name' => 'Ceramide', 'inci' => 'Ceramide NP', 'aka' => 'Lipid alami', 'benefit' => 'Memperbaiki dan melindungi skin barrier dari iritasi.', 'cocok' => 'Sensitif, rusak barrier'],
            ['name' => 'AHA', 'inci' => 'Glycolic Acid', 'aka' => 'Alpha Hydroxy Acid', 'benefit' => 'Eksfoliasi permukaan kulit, menyamarkan noda dan bekas jerawat.', 'cocok' => 'Kusam, bekas jerawat'],
            ['name' => 'BHA', 'inci' => 'Salicylic Acid', 'aka' => 'Beta Hydroxy Acid', 'benefit' => 'Menembus pori-pori, membersihkan komedo dan mengontrol minyak.', 'cocok' => 'Berminyak, berjerawat'],
            ['name' => 'Centella Asiatica', 'inci' => 'Centella Asiatica Extract', 'aka' => 'Cica', 'benefit' => 'Menenangkan kulit iritasi, mempercepat penyembuhan luka.', 'cocok' => 'Sensitif, berjerawat'],
            ['name' => 'Squalane', 'inci' => 'Squalane', 'aka' => 'Emolien nabati', 'benefit' => 'Melembapkan tanpa menyumbat pori, meniru minyak alami kulit.', 'cocok' => 'Semua jenis kulit'],
            ['name' => 'Caffeine', 'inci' => 'Caffeine', 'aka' => 'Stimulan', 'benefit' => 'Mengurangi bengkak dan lingkaran hitam di area mata.', 'cocok' => 'Mata lelah, lingkaran hitam'],
            ['name' => 'Panthenol', 'inci' => 'D-Panthenol', 'aka' => 'Pro-Vitamin B5', 'benefit' => 'Menenangkan, melembapkan, dan mempercepat pemulihan kulit.', 'cocok' => 'Iritasi, kering'],
            ['name' => 'Peptide', 'inci' => 'Palmitoyl Pentapeptide-4', 'aka' => 'Matrixyl', 'benefit' => 'Merangsang produksi kolagen, mengurangi kedalaman kerutan.', 'cocok' => 'Penuaan, garis halus'],
        ];

        $testimonials = [
            ['name' => 'Siti Rahmawati', 'loc' => 'Jakarta - Pembeli Terverifikasi', 'text' => '"Kulit berubah setelah 2 minggu. Bruntusan hilang, warna kulit lebih rata. Harganya masuk akal."'],
            ['name' => 'Dinda Permata', 'loc' => 'Bandung - Pembeli Terverifikasi', 'text' => '"Harga terjangkau tapi kualitas nyata. Tekstur ringan, cepat meresap, tidak lengket."'],
            ['name' => 'Rina Wulandari', 'loc' => 'Surabaya - Pembeli Terverifikasi', 'text' => '"Tidak whitecast, tidak berminyak. Harganya bikin tidak sayang pakai setiap hari."'],
        ];

        $faqs = [
            ['q' => 'Apakah produk SOMETHINC sudah terdaftar BPOM?', 'a' => 'Semua produk SOMETHINC sudah terdaftar di BPOM dengan nomor registrasi yang bisa kamu cek langsung di situs resmi BPOM.'],
            ['q' => 'Apakah produk ini halal?', 'a' => 'Ya, semua produk SOMETHINC sudah bersertifikat Halal dari MUI. Kami tidak menggunakan bahan dari hewan yang dilarang.'],
            ['q' => 'Berapa lama pengiriman?', 'a' => 'Pengiriman 2-5 hari kerja ke seluruh Indonesia. Gratis ongkir untuk pembelian di atas Rp 150.000.'],
            ['q' => 'Bisa retur jika tidak cocok?', 'a' => 'Bisa. Kami menerima retur dalam 30 hari setelah pembelian jika produk tidak cocok untuk kulitmu. Hubungi kami via WhatsApp.'],
            ['q' => 'Bagaimana cara kerja langganan refill?', 'a' => 'Kamu akan menerima isi ulang setiap 60 hari. Botol kosong bisa ditukarkan dengan botol isi ulang baru, hemat 20%. Batalkan kapan saja via WhatsApp.'],
            ['q' => 'Apakah aman untuk ibu hamil?', 'a' => 'Beberapa produk aman untuk ibu hamil, namun kami sarankan konsultasi dengan dokter kandungan terlebih dahulu. Hindari produk dengan Retinol dan AHA/BHA tinggi.'],
        ];

        $productsJson = json_encode(
            array_map(static fn (array $p): array => ['id' => $p['id'], 'name' => $p['name'], 'price' => $p['price']], $products),
            JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );
    @endphp

    <div
        class="somethinc"
        data-preview-root="ecommerce-2"
        style="
            --tmpl-bg: oklch(97% 0.015 90);
            --tmpl-fg: oklch(20% 0.02 70);
            --tmpl-muted: oklch(45% 0.02 70);
            --tmpl-border: oklch(90% 0.02 90);
            --tmpl-surface: oklch(95% 0.015 90);
            --tmpl-surface-elevated: oklch(98% 0.015 90);
            --tmpl-accent: oklch(40% 0.10 145);
            --tmpl-accent-soft: oklch(92% 0.05 145);
            --tmpl-accent-fg: oklch(99% 0.01 90);
            --tmpl-bg-elevated: oklch(98% 0.015 90);
            --tmpl-font-display: 'Fraunces', 'Playfair Display', Georgia, serif;
            --tmpl-font-body: 'Inter', system-ui, sans-serif;
            --tmpl-font-mono: 'JetBrains Mono', monospace;
            --tmpl-h1: clamp(2.75rem, 6vw, 5.5rem);
            --tmpl-h2: clamp(2rem, 4vw, 3rem);
            --tmpl-body-size: clamp(0.95rem, 1vw, 1rem);
            --tmpl-body-line-height: 1.6;
            background: oklch(97% 0.015 90);
            color: oklch(20% 0.02 70);
            font-family: 'Inter', system-ui, sans-serif;
            font-size: clamp(0.95rem, 1vw, 1rem);
            line-height: 1.6;
        "
    >
        <x-catalog.tmpl-navbar
            brand="SOMETHINC"
            :links="$navLinks"
            accent="oklch(40% 0.10 145)"
            bg="oklch(98% 0.015 90)"
            text="oklch(20% 0.02 70)"
            variant="glass"
            :show-theme-toggle="false"
            force-mode="light"
        />

        <!-- SECTION 1: Hero + 3D Bottle -->
        <section id="top" class="relative min-h-[92vh] flex items-center justify-center overflow-hidden" style="view-transition-name: hero-ecommerce-2;">
            <div class="max-w-6xl mx-auto px-6 py-20 grid md:grid-cols-2 gap-12 items-center w-full" data-reveal="stagger-children">
                <div class="flex justify-center order-1 md:order-2">
                    <div class="relative w-[320px] h-[400px]">
                        <canvas data-bottle-canvas class="w-full h-full cursor-grab active:cursor-grabbing"></canvas>
                        <div
                            data-scene-loading
                            class="absolute inset-0 flex items-center justify-center"
                            style="background: var(--tmpl-surface);"
                        >
                            <span class="text-xs tracking-[0.18em] uppercase" style="color: var(--tmpl-muted);">Memuat...</span>
                        </div>
                    </div>
                </div>

                <div class="order-2 md:order-1 text-center md:text-left">
                    <p class="text-[11px] tracking-[0.18em] uppercase font-medium mb-5" style="color: var(--tmpl-accent);">
                        Skincare Indonesia - Sejak 2015
                    </p>
                    <h1 style="{{ $h1Style }}">
                        Bahan yang jujur.<br>
                        <span style="color: var(--tmpl-accent);">Harga yang jujur.</span>
                    </h1>
                    <p class="mt-5 text-base leading-relaxed max-w-sm mx-auto md:mx-0" style="color: var(--tmpl-muted);">
                        Bahan aktif yang bisa kamu baca sendiri. Tidak ada proprietary blend.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3 justify-center md:justify-start">
                        <a
                            href="#quiz"
                            class="inline-flex items-center h-11 px-6 rounded-full text-sm font-medium transition-all duration-200 hover:scale-[1.03]"
                            style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg);"
                        >Mulai Quiz Rutin</a>
                        <a
                            href="#produk"
                            class="inline-flex items-center h-11 px-6 rounded-full text-sm font-medium transition-all duration-200 border hover:scale-[1.03]"
                            style="border-color: var(--tmpl-border); color: var(--tmpl-fg);"
                        >Lihat Semua Produk</a>
                    </div>
                    <div class="mt-6 flex flex-wrap gap-5 justify-center md:justify-start text-[11px] tracking-wide" style="color: var(--tmpl-muted);">
                        <span>BPOM</span>
                        <span>Halal MUI</span>
                        <span>Refill -20%</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 2: Cerita (Brand Story) -->
        <section id="cerita" class="py-24 md:py-32 border-t" style="border-color: var(--tmpl-border);">
            <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-5 gap-12 items-start" data-reveal="stagger-children">
                <div class="md:col-span-2">
                    <p class="text-[11px] tracking-[0.18em] uppercase font-medium mb-5" style="color: var(--tmpl-accent);">Cerita Kami</p>
                    <h2 style="{{ $h2Style }}">Dari Laboratorium ke Tangan Kamu</h2>
                    <p class="mt-6 text-sm font-medium" style="color: var(--tmpl-fg);">- Anne Avianti, Founder</p>
                </div>
                <div class="md:col-span-3 space-y-5 leading-[1.7] text-base" style="color: var(--tmpl-muted);">
                    <p>SOMETHINC dimulai di Jakarta, 2015. Satu serum niacinamide - bahan yang bisa dibaca siapa pun, harga yang jujur.</p>
                    <p>Formula itu masih ada di lineup kami. Bukan nostalgia, tapi karena tetap bekerja.</p>
                    <p>Tidak ada proprietary blend. Setiap konsentrasi dicantumkan. Setiap bahan punya alasan.</p>
                    <p>Dua juta produk sudah terjual. Prinsipnya tetap sama: <strong style="color: var(--tmpl-fg);">bahan terbuka, harga jujur.</strong></p>
                </div>
            </div>
        </section>

        <!-- SECTION 3: Produk -->
        <section id="produk" class="py-24 md:py-32" style="background: var(--tmpl-surface);">
            <div class="max-w-6xl mx-auto px-6">
                <div class="text-center mb-12">
                    <p class="text-[11px] tracking-[0.18em] uppercase font-medium mb-4" style="color: var(--tmpl-accent);">Produk Kami</p>
                    <h2 style="{{ $h2Style }}">6 produk. Tidak perlu lebih.</h2>
                    <p class="mt-3 text-sm max-w-sm mx-auto" style="color: var(--tmpl-muted);">Satu fungsi spesifik per produk. Tidak ada filler.</p>
                </div>

                <!-- Refill subscription toggle -->
                <div
                    class="max-w-md mx-auto mb-10 p-5 rounded-lg border"
                    style="background: var(--tmpl-surface-elevated); border-color: var(--tmpl-border);"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold" style="color: var(--tmpl-fg);">Langganan Refill</p>
                            <p class="text-xs mt-0.5" style="color: var(--tmpl-muted);">Hemat 20%, pengiriman setiap 60 hari</p>
                        </div>
                        <button
                            type="button"
                            data-refill-toggle
                            class="relative w-12 h-7 rounded-full transition-colors duration-300"
                            style="background: var(--tmpl-border);"
                            role="switch"
                            aria-checked="false"
                            aria-label="Langganan Refill"
                        >
                            <span
                                data-refill-knob
                                class="absolute top-0.5 left-0.5 w-6 h-6 rounded-full bg-white shadow transition-transform duration-300"
                                style="transform: translateX(0);"
                            ></span>
                        </button>
                    </div>
                </div>

                <!-- Product grid -->
                <div class="grid md:grid-cols-3 gap-5" data-reveal="stagger-children">
                    @foreach ($products as $product)
                        <article
                            class="group rounded-lg border overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-lg"
                            style="background: var(--tmpl-surface-elevated); border-color: var(--tmpl-border);"
                            data-product-card
                            data-product-id="{{ $product['id'] }}"
                            data-product-price="{{ $product['price'] }}"
                        >
                            <div class="aspect-[4/3] relative" style="background: var(--tmpl-surface);">
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <span class="text-[10px] tracking-[0.14em] uppercase" style="color: oklch(55% 0.03 90);">Foto produk</span>
                                </div>
                                <div class="absolute top-3 left-3 flex gap-1.5">
                                    @foreach (array_slice($product['tags'], 0, 2) as $tag)
                                        <span
                                            class="px-2 py-0.5 rounded-full text-[10px] font-medium tracking-wide"
                                            style="background: {{ $tag === 'Bestseller' ? 'oklch(92% 0.05 75)' : 'var(--tmpl-accent-soft)' }}; color: {{ $tag === 'Bestseller' ? 'oklch(45% 0.12 75)' : 'var(--tmpl-accent)' }};"
                                        >{{ $tag }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="p-5">
                                <p class="text-[10px] tracking-[0.14em] uppercase mb-1" style="color: var(--tmpl-muted);">{{ $product['volume'] }}</p>
                                <h3 class="text-base font-semibold mb-1.5 leading-tight" style="font-family: var(--tmpl-font-display); color: var(--tmpl-fg);">{{ $product['name'] }}</h3>
                                <p class="text-sm leading-relaxed mb-3" style="color: var(--tmpl-muted);">{{ $product['description'] }}</p>

                                <div class="mb-3">
                                    <p class="text-[10px] tracking-[0.14em] uppercase mb-1.5" style="color: var(--tmpl-accent);">Bahan Utama</p>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($product['keyIngredients'] as $ing)
                                            <span
                                                class="px-2 py-0.5 rounded text-[11px]"
                                                style="font-family: var(--tmpl-font-mono); background: var(--tmpl-surface); color: var(--tmpl-muted);"
                                            >{{ $ing }}</span>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="flex items-center justify-between mt-4 pt-3 border-t" style="border-color: var(--tmpl-border);">
                                    <div>
                                        <p
                                            data-price-current
                                            class="text-lg font-semibold tabular-nums"
                                            style="color: var(--tmpl-fg); font-feature-settings: 'tnum' 1, 'ss02' 1;"
                                        >{{ $fmt($product['price']) }}</p>
                                        <p
                                            data-price-original
                                            class="text-[11px] line-through"
                                            style="color: var(--tmpl-muted);"
                                            hidden
                                        >{{ $fmt($product['price']) }}</p>
                                    </div>
                                    <button
                                        type="button"
                                        data-add-product="{{ $product['id'] }}"
                                        class="h-9 px-4 rounded-full text-xs font-medium transition-all duration-200 hover:scale-[1.04]"
                                        style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg);"
                                    >Tambah</button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 4: Bahan (Ingredient Glossary) -->
        <section id="bahan" class="py-24 md:py-32 border-t" style="border-color: var(--tmpl-border);">
            <div class="max-w-6xl mx-auto px-6">
                <div class="text-center mb-12">
                    <p class="text-[11px] tracking-[0.18em] uppercase font-medium mb-4" style="color: var(--tmpl-accent);">Bahan Aktif</p>
                    <h2 style="{{ $h2Style }}">12 bahan. Tidak lebih.</h2>
                    <p class="mt-3 text-sm max-w-md mx-auto" style="color: var(--tmpl-muted);">Tanpa wewangian sintetis, pewarna, atau filler.</p>
                </div>

                <div class="grid md:grid-cols-3 gap-4" data-reveal="stagger-children">
                    @foreach ($ingredients as $ing)
                        <div
                            class="p-5 rounded-lg border transition-all duration-200 hover:-translate-y-0.5"
                            style="background: var(--tmpl-surface-elevated); border-color: var(--tmpl-border);"
                        >
                            <div class="flex items-start justify-between mb-2">
                                <h3 class="text-sm font-semibold" style="color: var(--tmpl-fg);">{{ $ing['name'] }}</h3>
                                <span
                                    class="text-[10px] px-1.5 py-0.5 rounded"
                                    style="background: var(--tmpl-accent-soft); color: var(--tmpl-accent);"
                                >{{ $ing['cocok'] }}</span>
                            </div>
                            <p class="text-xs mb-2" style="font-family: var(--tmpl-font-mono); color: var(--tmpl-muted);">{{ $ing['inci'] }} - {{ $ing['aka'] }}</p>
                            <p class="text-sm leading-relaxed" style="color: var(--tmpl-muted);">{{ $ing['benefit'] }}</p>
                        </div>
                    @endforeach
                </div>

                <!-- BPOM / Halal trust badges -->
                <div class="mt-12 flex flex-wrap justify-center gap-6">
                    <div class="flex items-center gap-2 px-4 py-2 rounded-full border" style="border-color: var(--tmpl-border);">
                        <svg class="w-4 h-4" style="color: var(--tmpl-accent);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <span class="text-xs font-medium" style="color: var(--tmpl-fg);">BPOM Terdaftar</span>
                    </div>
                    <div class="flex items-center gap-2 px-4 py-2 rounded-full border" style="border-color: var(--tmpl-border);">
                        <svg class="w-4 h-4" style="color: var(--tmpl-accent);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.618 5.984A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016zM12 9v2m0 4h.01" />
                        </svg>
                        <span class="text-xs font-medium" style="color: var(--tmpl-fg);">Halal MUI</span>
                    </div>
                    <div class="flex items-center gap-2 px-4 py-2 rounded-full border" style="border-color: var(--tmpl-border);">
                        <svg class="w-4 h-4" style="color: var(--tmpl-accent);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span class="text-xs font-medium" style="color: var(--tmpl-fg);">Refill 20% off</span>
                    </div>
                    <div class="flex items-center gap-2 px-4 py-2 rounded-full border" style="border-color: var(--tmpl-border);">
                        <svg class="w-4 h-4" style="color: var(--tmpl-accent);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                        <span class="text-xs font-medium" style="color: var(--tmpl-fg);">30 Hari Retur</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 5: Routine Finder (Quiz) -->
        <section id="quiz" class="py-24 md:py-32" style="background: var(--tmpl-surface);">
            <div class="max-w-xl mx-auto px-6">
                <div class="text-center mb-10">
                    <p class="text-[11px] tracking-[0.18em] uppercase font-medium mb-4" style="color: var(--tmpl-accent);">Cari Rutin Kamu</p>
                    <h2 style="{{ $h2Style }}">Routine Finder</h2>
                    <p class="mt-3 text-sm" style="color: var(--tmpl-muted);">4 pertanyaan. Rekomendasi untuk kulitmu.</p>
                </div>

                <!-- Idle -->
                <div data-quiz-panel="idle" class="text-center">
                    <button
                        type="button"
                        data-quiz-start
                        class="h-12 px-8 rounded-full text-sm font-medium transition-all duration-200 hover:scale-[1.04]"
                        style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg);"
                    >Mulai Quiz</button>
                </div>

                <!-- Questions -->
                <div data-quiz-panel="questions" hidden>
                    <div class="mb-6 h-1 rounded-full overflow-hidden" style="background: var(--tmpl-border);">
                        <div data-quiz-progress class="h-full rounded-full transition-all duration-500" style="width: 25%; background: var(--tmpl-accent);"></div>
                    </div>

                    @foreach ($quizQuestions as $qIndex => $question)
                        <div data-quiz-step="q{{ $qIndex + 1 }}" @if ($qIndex !== 0) hidden @endif>
                            <div class="mb-4">
                                <p class="text-xs mb-1" style="color: var(--tmpl-muted);">Pertanyaan {{ $qIndex + 1 }} dari 4</p>
                                <h3 class="text-xl md:text-2xl leading-tight" style="font-family: var(--tmpl-font-display); color: var(--tmpl-fg);">
                                    {{ $question['text'] }}
                                </h3>
                            </div>
                            <div class="space-y-2.5">
                                @foreach ($question['options'] as $option)
                                    <button
                                        type="button"
                                        data-quiz-answer="{{ $option }}"
                                        class="w-full text-left px-5 py-3.5 rounded-lg border text-sm transition-all duration-200 hover:-translate-y-0.5"
                                        style="background: var(--tmpl-surface-elevated); border-color: var(--tmpl-border); color: var(--tmpl-fg);"
                                    >{{ $option }}</button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Result -->
                <div data-quiz-panel="result" hidden>
                    <div class="text-center">
                        <div class="mb-6 p-5 rounded-lg" style="background: var(--tmpl-accent-soft);">
                            <p class="text-sm font-medium mb-1" style="color: var(--tmpl-accent);">Rekomendasi untuk kamu</p>
                            @foreach ($quizResults as $key => $result)
                                <p data-quiz-note="{{ $key }}" class="text-sm" style="color: var(--tmpl-muted);" hidden>{{ $result['note'] }}</p>
                            @endforeach
                        </div>

                        <div class="space-y-3 mb-6">
                            @foreach ($quizResults as $key => $result)
                                <div data-quiz-result="{{ $key }}" class="space-y-3" @if ($key !== 'jerawat') hidden @endif>
                                    @foreach ($result['names'] as $productName)
                                        @php $recommended = $productsByName[$productName] ?? null; @endphp
                                        @if ($recommended)
                                            <div
                                                class="flex items-center gap-4 p-4 rounded-lg border text-left"
                                                style="background: var(--tmpl-surface-elevated); border-color: var(--tmpl-border);"
                                            >
                                                <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0" style="background: var(--tmpl-surface);">
                                                    <span class="text-[8px] uppercase" style="color: var(--tmpl-muted);">IMG</span>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-medium truncate" style="color: var(--tmpl-fg);">{{ $recommended['name'] }}</p>
                                                    <p class="text-xs" style="color: var(--tmpl-muted);">{{ $fmt($recommended['price']) }}</p>
                                                </div>
                                                <button
                                                    type="button"
                                                    data-add-product="{{ $recommended['id'] }}"
                                                    class="h-8 px-3 rounded-full text-xs font-medium transition-all hover:scale-[1.04]"
                                                    style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg);"
                                                >Tambah</button>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endforeach
                        </div>

                        <button type="button" data-quiz-reset class="text-xs underline" style="color: var(--tmpl-muted);">Ulangi quiz</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 6: Testimoni -->
        <section id="testimoni" class="py-24 md:py-32 border-t" style="border-color: var(--tmpl-border);">
            <div class="max-w-5xl mx-auto px-6">
                <div class="mb-12">
                    <p class="text-[11px] tracking-[0.18em] uppercase font-medium mb-4" style="color: var(--tmpl-accent);">Testimoni</p>
                    <h2 style="{{ $h2Style }}">Kata mereka yang sudah coba</h2>
                </div>
                <div class="grid md:grid-cols-3 gap-5" data-reveal="stagger-children">
                    @foreach ($testimonials as $review)
                        <div class="p-6 rounded-lg border" style="background: var(--tmpl-surface-elevated); border-color: var(--tmpl-border);">
                            <div class="flex gap-0.5 mb-3">
                                @for ($star = 0; $star < 5; $star++)
                                    <svg class="w-4 h-4" style="color: oklch(72% 0.15 75);" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                @endfor
                            </div>
                            <p class="text-sm leading-relaxed mb-4" style="color: var(--tmpl-muted);">{{ $review['text'] }}</p>
                            <div>
                                <p class="text-sm font-semibold" style="color: var(--tmpl-fg);">{{ $review['name'] }}</p>
                                <p class="text-xs" style="color: var(--tmpl-muted);">{{ $review['loc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 7: FAQ -->
        <section id="faq" class="py-24 md:py-32" style="background: var(--tmpl-surface);">
            <div class="max-w-2xl mx-auto px-6">
                <div class="text-center mb-10">
                    <p class="text-[11px] tracking-[0.18em] uppercase font-medium mb-4" style="color: var(--tmpl-accent);">Pertanyaan Umum</p>
                    <h2 style="{{ $h2Style }}">FAQ</h2>
                </div>
                <div class="space-y-3">
                    @foreach ($faqs as $faqIndex => $faq)
                        <div
                            class="rounded-lg border overflow-hidden"
                            style="border-color: var(--tmpl-border);"
                            data-faq-item="{{ $faqIndex }}"
                        >
                            <button
                                type="button"
                                data-faq-toggle
                                class="w-full flex items-center justify-between px-5 py-4 text-left text-sm font-medium"
                                style="background: var(--tmpl-surface-elevated); color: var(--tmpl-fg);"
                                aria-expanded="false"
                                aria-controls="somethinc-faq-{{ $faqIndex }}"
                            >
                                <span>{{ $faq['q'] }}</span>
                                <svg data-faq-icon class="w-4 h-4 flex-shrink-0 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div
                                id="somethinc-faq-{{ $faqIndex }}"
                                data-faq-answer
                                class="px-5 pb-4 text-sm leading-relaxed"
                                style="color: var(--tmpl-muted);"
                                hidden
                            >{{ $faq['a'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 8: Footer -->
        <x-catalog.tmpl-footer
            data-reveal="fade-up"
            brand-name="SOMETHINC"
            variant="columns"
            accent="oklch(40% 0.10 145)"
            bg="oklch(20% 0.02 70)"
            text="oklch(95% 0.015 90)"
            signature="Skincare Indonesia - Sejak 2015"
            :links="[
                ['label' => 'Produk', 'href' => '#produk'],
                ['label' => 'Bahan', 'href' => '#bahan'],
                ['label' => 'Quiz', 'href' => '#quiz'],
                ['label' => 'Testimoni', 'href' => '#testimoni'],
                ['label' => 'FAQ', 'href' => '#faq'],
            ]"
        />

        <!-- WhatsApp FAB -->
        <x-catalog.tmpl-whatsapp-fab
            template-name="SOMETHINC"
            template-category="e-commerce"
        />

        <!-- Cart drawer -->
        <x-catalog.tmpl-cart
            storage-key="somethinc-cart"
            currency="Rp "
            whatsapp-phone="6285188627365"
            whatsapp-message-prefix="Halo SOMETHINC, saya mau pesan:"
            accent="#A67150"
        />

        <!-- Cart FAB -->
        <button
            type="button"
            data-cart-fab
            class="fixed bottom-24 right-6 z-40 w-14 h-14 rounded-full shadow-lg flex items-center justify-center transition-all hover:scale-110"
            style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg);"
            aria-label="Buka keranjang"
            hidden
        >
            <x-catalog.tmpl-icon name="i-lucide-shopping-bag" class="w-5 h-5" />
            <span
                data-cart-count
                class="absolute -top-1 -right-1 w-5 h-5 rounded-full text-[10px] font-bold flex items-center justify-center bg-white"
                style="color: var(--tmpl-accent);"
            >0</span>
        </button>

        <!-- Toast -->
        <div
            data-toast
            class="fixed top-20 left-1/2 -translate-x-1/2 z-50 px-5 py-2.5 rounded-full text-sm font-medium shadow-lg"
            style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg);"
            role="status"
            aria-live="polite"
            hidden
        >
            <span aria-hidden="true">&#10003;</span>
            <span data-toast-text></span>
        </div>

        <script type="application/json" data-products-json>{!! $productsJson !!}</script>
    </div>
@endsection
