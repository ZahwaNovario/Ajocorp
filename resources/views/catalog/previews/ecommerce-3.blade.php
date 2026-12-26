@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/ecommerce-3.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/ecommerce-3.js'])
@endpush

@section('content')
    @php
        $fmt = static fn (int $n): string => 'Rp ' . number_format($n, 0, ',', '.');
        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 500; line-height: 1.05; letter-spacing: -0.02em; font-style: italic; color: var(--tmpl-fg);';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 500; line-height: 1.05; letter-spacing: -0.02em; font-style: italic; color: var(--tmpl-fg);';

        $navLinks = [
            ['label' => 'Kategori', 'href' => '#kategori'],
            ['label' => 'Produk', 'href' => '#produk'],
            ['label' => 'Penjual', 'href' => '#penjual'],
            ['label' => 'Promo', 'href' => '#promo'],
            ['label' => 'FAQ', 'href' => '#faq'],
        ];

        $categories = [
            ['id' => 'pakaian', 'name' => 'Pakaian', 'icon' => 'shopping-bag', 'count' => 312, 'color' => 'terracotta'],
            ['id' => 'tas', 'name' => 'Tas', 'icon' => 'store', 'count' => 198, 'color' => 'mustard'],
            ['id' => 'aksesori', 'name' => 'Aksesori', 'icon' => 'star', 'count' => 245, 'color' => 'sage'],
            ['id' => 'rumah', 'name' => 'Rumah', 'icon' => 'bed', 'count' => 487, 'color' => 'clay'],
            ['id' => 'elektronik', 'name' => 'Elektronik', 'icon' => 'plug', 'count' => 134, 'color' => 'terracotta'],
            ['id' => 'makanan', 'name' => 'Makanan', 'icon' => 'leaf', 'count' => 276, 'color' => 'mustard'],
        ];

        $categoryIcons = [];
        foreach ($categories as $category) {
            $categoryIcons[$category['id']] = $category['icon'];
        }

        $products = [
            ['id' => 'p1', 'name' => 'Batik Tulis Madura - Motif Parang', 'seller' => 'Kain Warisan', 'sellerId' => 'kain-warisan', 'price' => 385000, 'rating' => 4.9, 'reviewCount' => 124, 'sold' => 487, 'category' => 'pakaian', 'freeShipping' => true, 'badge' => 'Terlaris', 'gradient' => 'linear-gradient(145deg, #E8D5C0 0%, #D4B896 50%, #C09A6B 100%)'],
            ['id' => 'p2', 'name' => 'Tas Rajut Tali Kur - Cokelat Tanah', 'seller' => 'Rajut Nusantara', 'sellerId' => 'rajut-nusantara', 'price' => 165000, 'rating' => 4.8, 'reviewCount' => 89, 'sold' => 312, 'category' => 'tas', 'freeShipping' => true, 'badge' => null, 'gradient' => 'linear-gradient(145deg, #D4C4A8 0%, #B8A88C 50%, #9C8C70 100%)'],
            ['id' => 'p3', 'name' => 'Kalung Perak Bali - Ukiran Naga', 'seller' => 'Perak Celuk', 'sellerId' => 'perak-celuk', 'price' => 425000, 'rating' => 5.0, 'reviewCount' => 56, 'sold' => 178, 'category' => 'aksesori', 'freeShipping' => false, 'badge' => 'Verified', 'gradient' => 'linear-gradient(145deg, #C8C8C8 0%, #A8A8A8 50%, #888888 100%)'],
            ['id' => 'p4', 'name' => 'Mangkuk Keramik Tangan - Biru Indigo', 'seller' => 'Tanah Liat Studio', 'sellerId' => 'tanah-liat-studio', 'price' => 85000, 'rating' => 4.9, 'reviewCount' => 87, 'sold' => 312, 'category' => 'rumah', 'freeShipping' => true, 'badge' => 'Bisa Custom', 'gradient' => 'linear-gradient(145deg, #B8C8D8 0%, #8CA0B8 50%, #607898 100%)'],
            ['id' => 'p5', 'name' => 'Speaker Bluetooth Kayu Jati', 'seller' => 'Audio Kayu', 'sellerId' => 'audio-kayu', 'price' => 275000, 'rating' => 4.7, 'reviewCount' => 43, 'sold' => 156, 'category' => 'elektronik', 'freeShipping' => true, 'badge' => null, 'gradient' => 'linear-gradient(145deg, #C8B090 0%, #A88860 50%, #886840 100%)'],
            ['id' => 'p6', 'name' => 'Kopi Gayo Arabika - Roasted Bean 250g', 'seller' => 'Kopi Gayo Asli', 'sellerId' => 'kopi-gayo', 'price' => 95000, 'rating' => 4.8, 'reviewCount' => 201, 'sold' => 834, 'category' => 'makanan', 'freeShipping' => true, 'badge' => 'Terlaris', 'gradient' => 'linear-gradient(145deg, #6B4226 0%, #4A2E1A 50%, #2D1B0E 100%)'],
            ['id' => 'p7', 'name' => 'Kemeja Linen - Warna Tanah Liat', 'seller' => 'Linen Archipelago', 'sellerId' => 'linen-archipelago', 'price' => 320000, 'rating' => 4.6, 'reviewCount' => 67, 'sold' => 203, 'category' => 'pakaian', 'freeShipping' => false, 'badge' => null, 'gradient' => 'linear-gradient(145deg, #D4C0A8 0%, #B8A080 50%, #9C8060 100%)'],
            ['id' => 'p8', 'name' => 'Dompet Kulit Sapi - Cokelat Natural', 'seller' => 'Kulit Garut', 'sellerId' => 'kulit-garut', 'price' => 185000, 'rating' => 4.9, 'reviewCount' => 112, 'sold' => 445, 'category' => 'aksesori', 'freeShipping' => true, 'badge' => null, 'gradient' => 'linear-gradient(145deg, #A07848 0%, #806030 50%, #604820 100%)'],
            ['id' => 'p9', 'name' => 'Lilin Soya Aroma Kopi', 'seller' => 'Api Kecil', 'sellerId' => 'api-kecil', 'price' => 65000, 'rating' => 4.8, 'reviewCount' => 134, 'sold' => 478, 'category' => 'rumah', 'freeShipping' => true, 'badge' => null, 'gradient' => 'linear-gradient(145deg, #F0E0C8 0%, #E0C8A0 50%, #D0B080 100%)'],
            ['id' => 'p10', 'name' => 'Charger USB-C Kayu - 20W Fast', 'seller' => 'Tech Lokal', 'sellerId' => 'tech-lokal', 'price' => 145000, 'rating' => 4.5, 'reviewCount' => 38, 'sold' => 124, 'category' => 'elektronik', 'freeShipping' => false, 'badge' => null, 'gradient' => 'linear-gradient(145deg, #A89070 0%, #887050 50%, #685030 100%)'],
            ['id' => 'p11', 'name' => 'Sambal Roa Manado - Botol 200ml', 'seller' => 'Rasa Manado', 'sellerId' => 'rasa-manado', 'price' => 48000, 'rating' => 4.9, 'reviewCount' => 178, 'sold' => 623, 'category' => 'makanan', 'freeShipping' => true, 'badge' => 'Terlaris', 'gradient' => 'linear-gradient(145deg, #C83030 0%, #A02020 50%, #781818 100%)'],
            ['id' => 'p12', 'name' => 'Tas Tote - Canvas Polos', 'seller' => 'Kain & Co', 'sellerId' => 'kain-co', 'price' => 55000, 'rating' => 5.0, 'reviewCount' => 203, 'sold' => 712, 'category' => 'tas', 'freeShipping' => true, 'badge' => null, 'gradient' => 'linear-gradient(145deg, #E8E0D0 0%, #D0C8B0 50%, #B8B098 100%)'],
        ];

        $sellers = [
            ['id' => 'kain-warisan', 'name' => 'Kain Warisan', 'location' => 'Solo, Jawa Tengah', 'productCount' => 45, 'rating' => 4.9, 'since' => 2018, 'verified' => true, 'description' => 'Batik tulis asli Solo. Dikerjakan tangan oleh pengrajin generasi ketiga.', 'gradient' => 'linear-gradient(135deg, #E8D5C0 0%, #C09A6B 100%)'],
            ['id' => 'rajut-nusantara', 'name' => 'Rajut Nusantara', 'location' => 'Bandung, Jawa Barat', 'productCount' => 32, 'rating' => 4.8, 'since' => 2020, 'verified' => true, 'description' => 'Tas rajut handmade dari tali kur dan benang katun lokal.', 'gradient' => 'linear-gradient(135deg, #D4C4A8 0%, #9C8C70 100%)'],
            ['id' => 'tanah-liat-studio', 'name' => 'Tanah Liat Studio', 'location' => 'Cirebon, Jawa Barat', 'productCount' => 34, 'rating' => 4.9, 'since' => 2019, 'verified' => true, 'description' => 'Keramik fungsional buatan tangan di roda tradisional.', 'gradient' => 'linear-gradient(135deg, #B8C8D8 0%, #607898 100%)'],
            ['id' => 'kopi-gayo', 'name' => 'Kopi Gayo Asli', 'location' => 'Aceh Tengah, Aceh', 'productCount' => 18, 'rating' => 4.8, 'since' => 2017, 'verified' => true, 'description' => 'Kopi arabika Gayo langsung dari kebun petani. Roasted fresh setiap minggu.', 'gradient' => 'linear-gradient(135deg, #6B4226 0%, #2D1B0E 100%)'],
        ];

        $flashDeals = [
            ['id' => 'fd1', 'name' => 'Sabun Kopi & Susu - Set 3 Batang', 'seller' => 'Sabun Desa', 'originalPrice' => 75000, 'dealPrice' => 45000, 'discount' => 40, 'sold' => 89, 'stock' => 30, 'gradient' => 'linear-gradient(145deg, #D4C4A8 0%, #A88860 100%)'],
            ['id' => 'fd2', 'name' => 'Notebook Kulit - 100 Halaman', 'seller' => 'Buku Tangan', 'originalPrice' => 120000, 'dealPrice' => 72000, 'discount' => 40, 'sold' => 56, 'stock' => 18, 'gradient' => 'linear-gradient(145deg, #A07848 0%, #604820 100%)'],
            ['id' => 'fd3', 'name' => 'Gantungan Kunci Tembaga - Custom Nama', 'seller' => 'Logam Studio', 'originalPrice' => 55000, 'dealPrice' => 35000, 'discount' => 36, 'sold' => 134, 'stock' => 45, 'gradient' => 'linear-gradient(145deg, #C8A878 0%, #886840 100%)'],
        ];

        $testimonials = [
            ['name' => 'Rina S.', 'location' => 'Jakarta', 'text' => 'Batik tulis online pertama. Kualitas lebih bagus dari foto - kain tebal, warna tajam.', 'rating' => 5, 'product' => 'Batik Tulis Madura'],
            ['name' => 'Dimas P.', 'location' => 'Bandung', 'text' => 'Keramik jadi hadiah ulang tahun istri. Packaging aman, sampai utuh.', 'rating' => 5, 'product' => 'Mangkuk Keramik Tangan'],
            ['name' => 'Sari W.', 'location' => 'Yogyakarta', 'text' => 'Sambal roa bikin nagih. Sudah 3 kali repeat order. Pengiriman cepat.', 'rating' => 5, 'product' => 'Sambal Roa Manado'],
        ];

        $faqs = [
            ['q' => 'Bagaimana beli dari beberapa penjual?', 'a' => 'Tambah ke keranjang. Checkout otomatis terpisah per penjual. Chat penjual via WhatsApp untuk konfirmasi.'],
            ['q' => 'Apakah semua produk handmade?', 'a' => 'Sebagian besar dibuat tangan oleh pengrajin lokal. Produk non-handmade sudah diverifikasi kualitasnya.'],
            ['q' => 'Produk yang diterima rusak?', 'a' => 'Hubungi penjual via WhatsApp dalam 3 hari. Penjual wajib ganti atau refund. Bazaar bantu mediasi.'],
            ['q' => 'Bisa custom order?', 'a' => 'Banyak penjual menerima custom. Cari badge "Bisa Custom" atau chat penjual langsung.'],
        ];

        $productsJson = json_encode(
            array_map(static fn (array $p): array => [
                'id' => $p['id'],
                'name' => $p['name'],
                'seller' => $p['seller'],
                'price' => $p['price'],
                'category' => $p['category'],
                'gradient' => $p['gradient'],
            ], $products),
            JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );
    @endphp

    <div
        class="bazaar min-h-screen antialiased"
        data-preview-root="ecommerce-3"
        style="
            --tmpl-bg: oklch(99% 0.005 60);
            --tmpl-fg: oklch(15% 0.02 30);
            --tmpl-muted: oklch(45% 0.02 30);
            --tmpl-border: oklch(90% 0.005 60);
            --tmpl-surface: oklch(96% 0.005 60);
            --tmpl-surface-elevated: oklch(99% 0.005 60);
            --tmpl-accent: oklch(58% 0.18 35);
            --tmpl-accent-soft: oklch(92% 0.06 35);
            --tmpl-accent-fg: oklch(99% 0.005 60);
            --tmpl-bg-elevated: oklch(99% 0.005 60);
            --tmpl-font-display: 'Newsreader', 'Playfair Display', Georgia, serif;
            --tmpl-font-body: 'Inter', system-ui, sans-serif;
            --tmpl-font-mono: 'JetBrains Mono', monospace;
            --tmpl-h1: clamp(2.75rem, 6vw, 5.5rem);
            --tmpl-h2: clamp(2rem, 4vw, 3rem);
            --tmpl-body-size: clamp(0.95rem, 1vw, 1rem);
            --tmpl-body-line-height: 1.55;
            background: oklch(99% 0.005 60);
            color: oklch(15% 0.02 30);
            font-family: 'Inter', system-ui, sans-serif;
            font-size: clamp(0.95rem, 1vw, 1rem);
            line-height: 1.55;
        "
    >
        <x-catalog.tmpl-navbar
            brand="Bazaar"
            :links="$navLinks"
            accent="oklch(58% 0.18 35)"
            bg="oklch(99% 0.005 60)"
            text="oklch(15% 0.02 30)"
            variant="glass"
            :show-theme-toggle="false"
            force-mode="light"
        />

        <!-- TOAST -->
        <div
            data-toast
            class="fixed top-20 left-1/2 -translate-x-1/2 z-50 px-5 py-3 rounded-lg text-sm font-medium shadow-lg border"
            style="background: var(--tmpl-surface-elevated); border-color: var(--tmpl-border); color: var(--tmpl-fg);"
            role="status"
            aria-live="polite"
            hidden
        >
            <span class="mr-2" style="color: var(--tmpl-accent);" aria-hidden="true">&#10003;</span><span data-toast-text></span>
        </div>

        <!-- HERO + 3D SPHERE -->
        <section class="pt-24 pb-20 md:pt-32 md:pb-28" style="view-transition-name: hero-ecommerce-3;">
            <div class="max-w-7xl mx-auto px-5 md:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-5 gap-12 items-center" data-reveal="stagger-children">
                    <div class="lg:col-span-3">
                        <p class="text-[11px] tracking-[0.14em] uppercase font-medium mb-4" style="color: var(--tmpl-accent);">Temukan kerajinan dari 38 kota</p>
                        <h1 style="{{ $h1Style }}" class="mb-5">
                            Semua ada. Dari semua penjual.
                        </h1>
                        <p class="text-base md:text-lg max-w-xl mb-8" style="color: var(--tmpl-muted); line-height: 1.6;">
                            2.400+ produk dari penjual independen Indonesia. Setiap item punya cerita, punya pembuat.
                        </p>

                        <!-- Search -->
                        <div class="relative max-w-lg" data-search-root>
                            <div
                                data-search-box
                                class="flex items-center rounded-lg border px-4 py-3 gap-3 transition-all"
                                style="background: var(--tmpl-surface); border-color: var(--tmpl-border);"
                            >
                                <span class="w-5 h-5 flex-shrink-0 inline-flex" style="color: var(--tmpl-muted);">
                                    <x-catalog.tmpl-icon name="i-lucide-search" class="w-5 h-5" />
                                </span>
                                <input
                                    data-search-input
                                    type="text"
                                    placeholder="Cari produk, penjual, atau kategori..."
                                    aria-label="Cari produk, penjual, atau kategori"
                                    class="flex-1 bg-transparent outline-none text-sm"
                                    style="color: var(--tmpl-fg);"
                                    autocomplete="off"
                                >
                            </div>
                            <div
                                data-search-dropdown
                                class="absolute top-full left-0 right-0 mt-2 rounded-lg border shadow-xl z-30 overflow-hidden"
                                style="background: var(--tmpl-surface-elevated); border-color: var(--tmpl-border);"
                                hidden
                            ></div>
                            <template data-search-result-template>
                                <button type="button" class="flex items-center gap-3 w-full px-4 py-3 text-left hover:bg-black/5 transition-colors">
                                    <div class="w-10 h-10 rounded-lg flex-shrink-0" data-result-thumb></div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium truncate" style="color: var(--tmpl-fg);" data-result-name></p>
                                        <p class="text-xs" style="color: var(--tmpl-muted);" data-result-meta></p>
                                    </div>
                                </button>
                            </template>
                        </div>

                        <!-- Stats -->
                        <div class="flex gap-8 mt-8">
                            <div>
                                <p class="text-2xl font-bold" style="color: var(--tmpl-fg);">2.400+</p>
                                <p class="text-xs" style="color: var(--tmpl-muted);">Produk aktif</p>
                            </div>
                            <div>
                                <p class="text-2xl font-bold" style="color: var(--tmpl-fg);">340</p>
                                <p class="text-xs" style="color: var(--tmpl-muted);">Penjual terverifikasi</p>
                            </div>
                            <div>
                                <p class="text-2xl font-bold" style="color: var(--tmpl-fg);">38</p>
                                <p class="text-xs" style="color: var(--tmpl-muted);">Kota di Indonesia</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right: 3D Sphere -->
                    <div class="hidden lg:flex lg:col-span-2 items-center justify-center">
                        <div class="relative w-[400px] h-[400px]">
                            <canvas data-sphere-canvas class="w-full h-full"></canvas>
                            <div data-sphere-loading class="absolute inset-0 flex items-center justify-center">
                                <div class="w-16 h-16 rounded-full animate-pulse" style="background: var(--tmpl-accent-soft);"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- KATEGORI -->
        <section id="kategori" class="py-20 md:py-28 border-t" style="border-color: var(--tmpl-border);">
            <div class="max-w-7xl mx-auto px-5 md:px-8">
                <div class="flex items-end justify-between mb-10">
                    <div>
                        <p class="text-[11px] tracking-[0.14em] uppercase font-medium mb-2" style="color: var(--tmpl-accent);">Jelajahi</p>
                        <h2 style="{{ $h2Style }}">Kategori</h2>
                    </div>
                    <button
                        type="button"
                        data-category-reset
                        class="text-xs font-medium underline underline-offset-4"
                        style="color: var(--tmpl-muted);"
                        hidden
                    >
                        Lihat semua
                    </button>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4" data-reveal="stagger-children">
                    @foreach ($categories as $category)
                        <button
                            type="button"
                            data-category="{{ $category['id'] }}"
                            data-category-color="{{ $category['color'] }}"
                            aria-pressed="false"
                            class="bazaar-cat group flex flex-col items-center gap-3 p-6 rounded-lg border transition-all cursor-pointer"
                        >
                            <span class="inline-flex" style="color: var(--tmpl-accent);">
                                <x-catalog.tmpl-icon :name="'i-lucide-'.$category['icon']" class="w-8 h-8" />
                            </span>
                            <span class="text-sm font-semibold" style="color: var(--tmpl-fg);">{{ $category['name'] }}</span>
                            <span class="text-[11px]" style="color: var(--tmpl-muted);">{{ $category['count'] }} produk</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- PRODUK TERBARU -->
        <section id="produk" class="py-20 md:py-28 border-t" style="border-color: var(--tmpl-border); background: var(--tmpl-surface);">
            <div class="max-w-7xl mx-auto px-5 md:px-8">
                <div class="flex items-end justify-between mb-10">
                    <div>
                        <p class="text-[11px] tracking-[0.14em] uppercase font-medium mb-2" style="color: var(--tmpl-accent);">Katalog</p>
                        <h2 style="{{ $h2Style }}">Produk Terbaru</h2>
                    </div>
                    <p class="text-sm" style="color: var(--tmpl-muted);"><span data-product-count>{{ count($products) }}</span> produk</p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 md:gap-6" data-reveal="stagger-children">
                    @foreach ($products as $i => $product)
                        <article
                            class="bazaar-product group cursor-pointer {{ $i === 0 ? 'lg:col-span-2 lg:row-span-2' : '' }}"
                            data-product-id="{{ $product['id'] }}"
                            data-category="{{ $product['category'] }}"
                            data-product-index="{{ $i }}"
                        >
                            <div class="relative aspect-[3/4] rounded-lg mb-3 overflow-hidden" style="background: {{ $product['gradient'] }};">
                                <div class="absolute inset-0 flex items-center justify-center opacity-20 select-none" style="color: var(--tmpl-fg);">
                                    <x-catalog.tmpl-icon :name="'i-lucide-'.($categoryIcons[$product['category']] ?? 'store')" class="w-20 h-20" />
                                </div>
                                <div class="absolute top-3 left-3 flex flex-col gap-1.5">
                                    @if ($product['badge'])
                                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wide text-white" style="background: var(--tmpl-accent);">{{ $product['badge'] }}</span>
                                    @endif
                                    @if ($product['freeShipping'])
                                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wide" style="background: var(--tmpl-accent-soft); color: var(--tmpl-accent);">Gratis Ongkir</span>
                                    @endif
                                </div>
                                <button
                                    type="button"
                                    class="absolute top-3 right-3 w-8 h-8 rounded-lg flex items-center justify-center bg-white/80 backdrop-blur-sm opacity-0 group-hover:opacity-100 transition-opacity"
                                    aria-label="Tambahkan ke wishlist"
                                >
                                    <x-catalog.tmpl-icon name="i-lucide-heart" class="w-4 h-4" style="color: var(--tmpl-fg);" />
                                </button>
                                <button
                                    type="button"
                                    data-add-product="{{ $product['id'] }}"
                                    class="absolute bottom-3 left-3 right-3 py-2.5 rounded-lg text-xs font-semibold text-white opacity-0 group-hover:opacity-100 transition-all translate-y-2 group-hover:translate-y-0"
                                    style="background: var(--tmpl-accent);"
                                >
                                    Tambah ke Keranjang
                                </button>
                            </div>
                            <p class="text-xs font-medium mb-1 italic" style="color: var(--tmpl-muted);">{{ $product['seller'] }}</p>
                            <h3 class="text-sm font-semibold mb-1 leading-tight group-hover:underline underline-offset-2" style="color: var(--tmpl-fg);">{{ $product['name'] }}</h3>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-sm font-bold" style="color: var(--tmpl-fg);">{{ $fmt($product['price']) }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="flex items-center gap-0.5 text-xs" style="color: var(--tmpl-muted);">
                                    <svg class="w-3 h-3" style="color: var(--tmpl-accent);" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    {{ $product['rating'] }}
                                </span>
                                <span class="text-xs" style="color: var(--tmpl-muted);">&middot;</span>
                                <span class="text-xs" style="color: var(--tmpl-muted);">Terjual {{ $product['sold'] }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- PENJUAL TERATAS -->
        <section id="penjual" class="py-20 md:py-28 border-t" style="border-color: var(--tmpl-border);">
            <div class="max-w-7xl mx-auto px-5 md:px-8">
                <div class="mb-10">
                    <p class="text-[11px] tracking-[0.14em] uppercase font-medium mb-2" style="color: var(--tmpl-accent);">Komunitas</p>
                    <h2 style="{{ $h2Style }}">Penjual Teratas</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-reveal="stagger-children">
                    @foreach ($sellers as $seller)
                        <article class="group rounded-lg border overflow-hidden transition-all hover:shadow-lg cursor-pointer" style="border-color: var(--tmpl-border);">
                            <div class="h-28 relative" style="background: {{ $seller['gradient'] }};">
                                <div
                                    class="absolute -bottom-8 left-5 w-16 h-16 rounded-lg border-4 flex items-center justify-center text-2xl"
                                    style="background: var(--tmpl-surface-elevated); border-color: var(--tmpl-surface-elevated);"
                                >
                                    {{ mb_substr($seller['name'], 0, 1) }}
                                </div>
                            </div>
                            <div class="pt-10 px-5 pb-5">
                                <div class="flex items-center gap-2 mb-1">
                                    <h3 class="text-base font-bold" style="color: var(--tmpl-fg);">{{ $seller['name'] }}</h3>
                                    @if ($seller['verified'])
                                        <x-catalog.tmpl-icon name="i-lucide-shield-check" class="w-4 h-4 flex-shrink-0" style="color: var(--tmpl-accent);" />
                                    @endif
                                </div>
                                <p class="text-xs mb-3" style="color: var(--tmpl-muted);">{{ $seller['location'] }}</p>
                                <p class="text-xs mb-4 leading-relaxed" style="color: var(--tmpl-muted);">{{ $seller['description'] }}</p>
                                <div class="flex items-center gap-4 text-xs" style="color: var(--tmpl-muted);">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3 h-3" style="color: var(--tmpl-accent);" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                        {{ $seller['rating'] }}
                                    </span>
                                    <span>{{ $seller['productCount'] }} produk</span>
                                    <span>Sejak {{ $seller['since'] }}</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- PROMO -->
        <section id="promo" class="py-20 md:py-28 border-t" style="border-color: var(--tmpl-border); background: var(--tmpl-surface);">
            <div class="max-w-7xl mx-auto px-5 md:px-8">
                <div class="flex items-end justify-between mb-10">
                    <div>
                        <p class="text-[11px] tracking-[0.14em] uppercase font-medium mb-2" style="color: var(--tmpl-accent);">Flash Sale</p>
                        <h2 style="{{ $h2Style }}">Promo Hari Ini</h2>
                    </div>
                    <x-catalog.tmpl-countdown
                        target="2026-06-15T23:59:59"
                        variant="inline"
                        label=""
                        expired-message="Promo berakhir"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5" data-reveal="stagger-children">
                    @foreach ($flashDeals as $deal)
                        @php
                            $totalStock = max(1, $deal['sold'] + $deal['stock']);
                            $progress = round(($deal['sold'] / $totalStock) * 100, 1);
                        @endphp
                        <article class="group rounded-lg border overflow-hidden cursor-pointer transition-all hover:shadow-lg" style="border-color: var(--tmpl-border);">
                            <div class="aspect-[16/9] relative" style="background: {{ $deal['gradient'] }};">
                                <div class="absolute top-3 left-3 px-2.5 py-1 rounded-lg text-[10px] font-bold text-white" style="background: var(--tmpl-accent);">-{{ $deal['discount'] }}%</div>
                                <div class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg text-[10px] font-medium backdrop-blur-sm bg-white/80" style="color: var(--tmpl-fg);">Sisa {{ $deal['stock'] }}</div>
                            </div>
                            <div class="p-4">
                                <h3 class="text-sm font-semibold mb-1 leading-tight" style="color: var(--tmpl-fg);">{{ $deal['name'] }}</h3>
                                <p class="text-xs italic mb-2" style="color: var(--tmpl-muted);">{{ $deal['seller'] }}</p>
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="text-base font-bold" style="color: var(--tmpl-accent);">{{ $fmt($deal['dealPrice']) }}</span>
                                    <span class="text-xs line-through" style="color: var(--tmpl-muted);">{{ $fmt($deal['originalPrice']) }}</span>
                                </div>
                                <div class="h-1.5 rounded-lg overflow-hidden mb-2" style="background: var(--tmpl-border);">
                                    <div class="h-full rounded-lg" style="width: {{ $progress }}%; background: var(--tmpl-accent);"></div>
                                </div>
                                <p class="text-[11px]" style="color: var(--tmpl-muted);">{{ $deal['sold'] }} terjual</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- TESTIMONI -->
        <section class="py-20 md:py-28 border-t" style="border-color: var(--tmpl-border);">
            <div class="max-w-7xl mx-auto px-5 md:px-8">
                <div class="mb-10">
                    <p class="text-[11px] tracking-[0.14em] uppercase font-medium mb-2" style="color: var(--tmpl-accent);">Ulasan</p>
                    <h2 style="{{ $h2Style }}">Kata Pembeli</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-5 gap-5" data-reveal="stagger-children">
                    @foreach ($testimonials as $i => $testimonial)
                        <article
                            class="rounded-lg border p-6 {{ $i === 0 ? 'md:col-span-3' : ($i === 1 ? 'md:col-span-2' : 'md:col-span-5 md:grid md:grid-cols-2 md:gap-5') }}"
                            style="border-color: var(--tmpl-border); background: var(--tmpl-surface);"
                        >
                            <div class="flex gap-0.5 mb-4">
                                @for ($star = 0; $star < $testimonial['rating']; $star++)
                                    <svg class="w-4 h-4" style="color: var(--tmpl-accent);" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <p class="text-sm leading-relaxed mb-4" style="color: var(--tmpl-fg);">"{{ $testimonial['text'] }}"</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold" style="color: var(--tmpl-fg);">{{ $testimonial['name'] }}</p>
                                    <p class="text-xs" style="color: var(--tmpl-muted);">{{ $testimonial['location'] }}</p>
                                </div>
                                <p class="text-[10px] tracking-wider uppercase" style="color: var(--tmpl-muted);">{{ $testimonial['product'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- FAQ -->
        <section id="faq" class="py-20 md:py-28 border-t" style="border-color: var(--tmpl-border); background: var(--tmpl-surface);">
            <div class="max-w-3xl mx-auto px-5 md:px-8">
                <div class="mb-10 text-center">
                    <p class="text-[11px] tracking-[0.14em] uppercase font-medium mb-2" style="color: var(--tmpl-accent);">Bantuan</p>
                    <h2 style="{{ $h2Style }}">Pertanyaan Umum</h2>
                </div>

                <div class="space-y-3">
                    @foreach ($faqs as $i => $faq)
                        <div class="rounded-lg border overflow-hidden" style="border-color: var(--tmpl-border);" data-faq-item="{{ $i }}">
                            <button
                                type="button"
                                data-faq-toggle
                                class="flex items-center justify-between w-full px-5 py-4 text-left"
                                aria-expanded="false"
                                aria-controls="bazaar-faq-{{ $i }}"
                            >
                                <span class="text-sm font-semibold pr-4" style="color: var(--tmpl-fg);">{{ $faq['q'] }}</span>
                                <span data-faq-icon class="w-5 h-5 flex-shrink-0 transition-transform inline-flex" style="color: var(--tmpl-muted);">
                                    <x-catalog.tmpl-icon name="i-lucide-chevron-down" class="w-5 h-5" />
                                </span>
                            </button>
                            <div id="bazaar-faq-{{ $i }}" data-faq-answer class="px-5 pb-4" hidden>
                                <p class="text-sm leading-relaxed" style="color: var(--tmpl-muted);">{{ $faq['a'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <x-catalog.tmpl-footer
            data-reveal="fade-up"
            brand-name="Bazaar"
            variant="columns"
            accent="oklch(58% 0.18 35)"
            bg="oklch(15% 0.02 30)"
            text="oklch(99% 0.005 60)"
            signature="Marketplace kerajinan Indonesia"
            :links="[
                ['label' => 'Kategori', 'href' => '#kategori'],
                ['label' => 'Produk', 'href' => '#produk'],
                ['label' => 'Penjual', 'href' => '#penjual'],
                ['label' => 'Promo', 'href' => '#promo'],
                ['label' => 'FAQ', 'href' => '#faq'],
            ]"
        />

        <!-- CART DRAWER -->
        <x-catalog.tmpl-cart
            storage-key="bazaar-cart"
            currency="Rp "
            whatsapp-phone="6285188627365"
            whatsapp-message-prefix="Halo, saya mau pesan:"
            accent="oklch(58% 0.18 35)"
        />

        <!-- Cart FAB (mobile) -->
        <button
            type="button"
            data-cart-fab-mobile
            class="fixed bottom-24 right-5 z-40 w-14 h-14 rounded-lg shadow-xl flex items-center justify-center transition-transform hover:scale-105 lg:hidden"
            style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg);"
            aria-label="Buka keranjang"
            hidden
        >
            <x-catalog.tmpl-icon name="i-lucide-shopping-bag" class="w-6 h-6" />
            <span
                data-cart-count
                class="absolute -top-1 -right-1 w-5 h-5 rounded-lg text-[10px] font-bold flex items-center justify-center"
                style="background: var(--tmpl-accent-fg); color: var(--tmpl-accent);"
            >0</span>
        </button>

        <!-- Desktop cart button -->
        <button
            type="button"
            data-cart-fab-desktop
            class="hidden lg:flex fixed bottom-24 right-5 z-40 items-center gap-3 px-5 py-3 rounded-lg shadow-xl transition-transform hover:scale-105"
            style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg);"
            hidden
        >
            <x-catalog.tmpl-icon name="i-lucide-shopping-bag" class="w-5 h-5" />
            <span class="text-sm font-semibold">Keranjang (<span data-cart-count>0</span>)</span>
        </button>

        <!-- WhatsApp FAB -->
        <x-catalog.tmpl-whatsapp-fab
            template-name="Bazaar"
            template-category="e-commerce"
        />

        <script type="application/json" data-products-json>{!! $productsJson !!}</script>
    </div>
@endsection
