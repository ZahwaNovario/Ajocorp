@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/ecommerce-1.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/ecommerce-1.js'])
@endpush

@section('content')
    @php
        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 400; line-height: 1.0; letter-spacing: -0.02em; font-style: italic;';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 400; line-height: 1.05; letter-spacing: -0.02em; font-style: italic;';
        $monoStyle = 'font-family: var(--tmpl-font-mono);';

        $products = [
            [
                'id' => 'kaos-oversize',
                'name' => 'Kaos Oversize Heavyweight',
                'category' => 'Pakaian',
                'categoryTag' => 'PAKAIAN',
                'price' => 285000,
                'colors' => [
                    ['name' => 'Cream', 'hex' => '#F5F0E8'],
                    ['name' => 'Slate', 'hex' => '#6B7280'],
                    ['name' => 'Sage', 'hex' => '#9CAF88'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'description' => 'Katun 24s, potongan oversize. Jahitan rantai di keliman.',
                'gradient' => 'linear-gradient(145deg, #F5F0E8 0%, #E8E0D0 40%, #D4C9B5 100%)',
            ],
            [
                'id' => 'hoodie-terry',
                'name' => 'Hoodie Loop Terry',
                'category' => 'Pakaian',
                'categoryTag' => 'PAKAIAN',
                'price' => 480000,
                'colors' => [
                    ['name' => 'Natural', 'hex' => '#F0EBE0'],
                    ['name' => 'Coal', 'hex' => '#3A3A3A'],
                    ['name' => 'Olive', 'hex' => '#6B7B4A'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'description' => 'Loop terry katun 460gsm. Kantong kanguru, tali katun tebal.',
                'gradient' => 'linear-gradient(145deg, #F0EBE0 0%, #D9D0C0 40%, #C4BAA8 100%)',
            ],
            [
                'id' => 'tote-kanvas',
                'name' => 'Tote Kanvas 16oz',
                'category' => 'Tas',
                'categoryTag' => 'TAS',
                'price' => 350000,
                'colors' => [
                    ['name' => 'Natural', 'hex' => '#EDE8DC'],
                    ['name' => 'Hitam', 'hex' => '#1A1A1A'],
                    ['name' => 'Sage', 'hex' => '#9CAF88'],
                ],
                'sizes' => ['One Size'],
                'description' => 'Kanvas lokal 16oz. Jahitan ganda, kantong laptop 14".',
                'gradient' => 'linear-gradient(145deg, #EDE8DC 0%, #D8D0BE 40%, #C2B8A4 100%)',
            ],
            [
                'id' => 'selempang-kulit',
                'name' => 'Selempang Kulit Sapi',
                'category' => 'Tas',
                'categoryTag' => 'TAS',
                'price' => 920000,
                'colors' => [
                    ['name' => 'Tan', 'hex' => '#C4956A'],
                    ['name' => 'Cokelat', 'hex' => '#6B4226'],
                    ['name' => 'Hitam', 'hex' => '#1A1A1A'],
                ],
                'sizes' => ['One Size'],
                'description' => 'Kulit sapi lokal. Hardware kuningan, tali 90-130cm.',
                'gradient' => 'linear-gradient(145deg, #C4956A 0%, #A87D58 40%, #8C6540 100%)',
            ],
            [
                'id' => 'topi-barelang',
                'name' => 'Topi Barelang 5-Panel',
                'category' => 'Aksesori',
                'categoryTag' => 'AKSESORI',
                'price' => 195000,
                'colors' => [
                    ['name' => 'Natural', 'hex' => '#F0EBE0'],
                    ['name' => 'Olive', 'hex' => '#6B7B4A'],
                    ['name' => 'Navy', 'hex' => '#1E2A3A'],
                ],
                'sizes' => ['One Size'],
                'description' => 'Katun twill 5-panel. Bordir Erigo, strap adjustable.',
                'gradient' => 'linear-gradient(145deg, #F0EBE0 0%, #DED5C4 40%, #CCBFA8 100%)',
            ],
            [
                'id' => 'syal-wol',
                'name' => 'Syal Wol Lambung',
                'category' => 'Aksesori',
                'categoryTag' => 'AKSESORI',
                'price' => 425000,
                'colors' => [
                    ['name' => 'Cream', 'hex' => '#F5F0E8'],
                    ['name' => 'Charcoal', 'hex' => '#4A4A4A'],
                    ['name' => 'Terracotta', 'hex' => '#C0704A'],
                ],
                'sizes' => ['One Size'],
                'description' => 'Wol 100% dari Biak. Tenunan tangan 4 minggu per piece.',
                'gradient' => 'linear-gradient(145deg, #F5F0E8 0%, #E0D5C5 40%, #CBBAA5 100%)',
            ],
        ];

        $testimonials = [
            [
                'name' => 'Putri Larasati',
                'loc' => 'Jakarta',
                'text' => '"Tote kanvas dan selempang kulit, sampai sebelum puasa. Jahitan bagus, strap tidak tipis. Pakai tiap hari ke kantor."',
            ],
            [
                'name' => 'Bima A. Wicaksono',
                'loc' => 'Bandung',
                'text' => '"Hoodie tebal tapi breathable. Beli tiga warna setelah coba satu."',
            ],
            [
                'name' => 'Ratna Kusuma',
                'loc' => 'Yogyakarta',
                'text' => "Detail kecil yang terasa 'dirancang', bukan 'dibuat'. Klaim 'made in Indonesia' sering dilebih-lebihkan, tapi Erigo bener-bener.",
            ],
        ];

        $faqs = [
            ['q' => 'Berapa lama pengiriman?', 'a' => '3-5 hari kerja (Jawa), 5-7 hari (luar Jawa). Dikirim dari Bandung.'],
            ['q' => 'Bisa tukar ukuran?', 'a' => 'Bisa, 7 hari setelah terima. Belum dicuci, tag terpasang. Ongkir tukar ditanggung pembeli.'],
            ['q' => 'Bahan dan perawatan?', 'a' => 'Semua bahan lokal. Cuci air dingin, jangan pengering. Setrika suhu rendah.'],
            ['q' => 'Ada toko fisik?', 'a' => 'Belum. Langsung dari workshop Bandung. Bisa janjian ke workshop untuk lihat langsung.'],
            ['q' => 'Cara pesan custom order?', 'a' => 'Hubungi WhatsApp. Tim desainer merespons 1-2 hari kerja.'],
        ];

        $marqueeItems = [
            'Dibuat di Bandung',
            'Katun Lokal',
            'Jahitan Rantai',
            'Dikirim 3-5 Hari',
            'Tukar dalam 7 Hari',
            'Dibuat di Bandung',
            'Katun Lokal',
            'Jahitan Rantai',
            'Dikirim 3-5 Hari',
            'Tukar dalam 7 Hari',
        ];
    @endphp

    <div
        class="erigo"
        data-preview-root="ecommerce-1"
        style="
            --tmpl-bg: oklch(99% 0.005 250);
            --tmpl-fg: oklch(15% 0.02 250);
            --tmpl-muted: oklch(40% 0.02 250);
            --tmpl-border: oklch(92% 0.005 250);
            --tmpl-surface: oklch(97% 0.005 250);
            --tmpl-surface-elevated: oklch(99% 0.005 250);
            --tmpl-accent: oklch(45% 0.18 280);
            --tmpl-accent-soft: oklch(92% 0.04 280);
            --tmpl-accent-fg: oklch(99% 0.005 250);
            --tmpl-bg-elevated: oklch(99% 0.005 250);
            --tmpl-font-display: 'Instrument Serif', 'Playfair Display', Georgia, serif;
            --tmpl-font-body: 'Inter', system-ui, sans-serif;
            --tmpl-font-mono: 'JetBrains Mono', monospace;
            --tmpl-h1: clamp(2.75rem, 6.5vw, 5.5rem);
            --tmpl-h2: clamp(2rem, 4vw, 3rem);
            --tmpl-body-size: clamp(0.95rem, 1vw, 1rem);
            --tmpl-body-line-height: 1.55;
            background: oklch(99% 0.005 250);
            color: oklch(15% 0.02 250);
            font-family: 'Inter', system-ui, sans-serif;
            font-size: clamp(0.95rem, 1vw, 1rem);
            line-height: 1.55;
        "
    >
        <a class="skip-link" href="#main">Lewat ke konten</a>

        <x-catalog.tmpl-navbar
            brand="Erigo Goods"
            :links="[
                ['label' => 'Produk', 'href' => '#produk'],
                ['label' => 'Kategori', 'href' => '#kategori'],
                ['label' => 'Testimoni', 'href' => '#testimoni'],
                ['label' => 'FAQ', 'href' => '#faq'],
            ]"
            accent="var(--tmpl-accent)"
            variant="glass"
        />

        <main id="main">
            <!-- 1. HERO -->
            <section class="erigo-hero" style="min-height: 100dvh; view-transition-name: hero-ecommerce-1;">
                <div class="erigo-hero__3d">
                    <x-catalog.tmpl-experience-canvas
                        preset="orbit-product"
                        accent="#0071E3"
                        intensity="balanced"
                    />
                </div>
                <div class="erigo-hero__content" data-hero-content>
                    <p class="erigo-eyebrow" style="{{ $monoStyle }}">DIRANCANG, BUKAN DIBUAT</p>
                    <h1 style="{{ $h1Style }}" class="erigo-h1 text-balance">
                        <span class="erigo-h1__line">Erigo Goods.</span>
                        <span class="erigo-h1__line erigo-h1__line--sub">Objek yang tenang.</span>
                    </h1>
                    <p class="erigo-lede">Katun lokal, jahitan dipikirkan, harga masuk akal.</p>
                    <div class="erigo-cta">
                        <a href="#produk" class="erigo-btn erigo-btn--primary">
                            Lihat semua
                            <x-catalog.tmpl-icon name="i-lucide-arrow-down" class="w-4 h-4" />
                        </a>
                        <button type="button" class="erigo-btn erigo-btn--ghost" data-consult-open>Konsultasi</button>
                    </div>
                </div>
            </section>

            <!-- 2. MARQUEE -->
            <x-catalog.tmpl-marquee
                :items="$marqueeItems"
                accent="var(--tmpl-accent)"
            />

            <!-- 3. KATEGORI -->
            <section id="kategori" class="erigo-section erigo-categories">
                <div class="erigo-section-head" data-reveal="fade-up">
                    <p class="erigo-eyebrow" style="{{ $monoStyle }}">01 / KATEGORI</p>
                    <h2 style="{{ $h2Style }}" class="text-balance">Tiga kategori.</h2>
                </div>
                <div class="erigo-chips">
                    <button
                        type="button"
                        class="erigo-chip erigo-chip--active"
                        data-category-chip="all"
                        aria-pressed="true"
                    >
                        Semua
                    </button>
                    @foreach (['Pakaian', 'Tas', 'Aksesori'] as $cat)
                        <button
                            type="button"
                            class="erigo-chip"
                            data-category-chip="{{ $cat }}"
                            aria-pressed="false"
                        >
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>
            </section>

            <!-- 4. PRODUK -->
            <section id="produk" class="erigo-section erigo-products">
                <div class="erigo-section-head" data-reveal="fade-up">
                    <p class="erigo-eyebrow" style="{{ $monoStyle }}">02 / PRODUK</p>
                    <h2 style="{{ $h2Style }}" class="text-balance">Yang kami <em>pakai.</em></h2>
                </div>
                <div class="erigo-product-grid" data-reveal="stagger-children">
                    @foreach ($products as $product)
                        <article
                            class="erigo-product-card"
                            data-product-id="{{ $product['id'] }}"
                            data-product-name="{{ $product['name'] }}"
                            data-product-price="{{ $product['price'] }}"
                            data-category="{{ $product['category'] }}"
                        >
                            <div
                                class="erigo-product-card__img"
                                data-reveal="fade-up"
                                data-reveal-delay="0.1"
                                style="background: {{ $product['gradient'] }};"
                            >
                                <span class="erigo-product-card__tag" style="{{ $monoStyle }}">{{ $product['categoryTag'] }}</span>
                            </div>
                            <div class="erigo-product-card__body" data-reveal="fade-up" data-reveal-delay="0.1">
                                <p class="erigo-product-card__name">{{ $product['name'] }}</p>
                                <p class="erigo-product-card__price" style="{{ $monoStyle }}">Rp {{ number_format($product['price'], 0, ',', '.') }}</p>
                            </div>

                            <div class="erigo-product-detail" data-product-detail hidden>
                                <p class="erigo-product-detail__desc">{{ $product['description'] }}</p>

                                <div class="erigo-detail-row">
                                    <span class="erigo-detail-label" style="{{ $monoStyle }}">Warna</span>
                                    <div class="erigo-color-picker">
                                        @foreach ($product['colors'] as $ci => $color)
                                            <button
                                                type="button"
                                                class="erigo-color-swatch {{ $ci === 0 ? 'erigo-color-swatch--active' : '' }}"
                                                style="--swatch-bg: {{ $color['hex'] }};"
                                                data-color-btn="{{ $color['name'] }}"
                                                aria-label="{{ $color['name'] }}"
                                                title="{{ $color['name'] }}"
                                                aria-pressed="{{ $ci === 0 ? 'true' : 'false' }}"
                                            >
                                                <span class="erigo-color-swatch__check" data-color-check @if ($ci !== 0) hidden @endif>
                                                    <x-catalog.tmpl-icon name="i-lucide-check" class="w-3 h-3" />
                                                </span>
                                            </button>
                                        @endforeach
                                    </div>
                                    <span class="erigo-color-name" style="{{ $monoStyle }}" data-color-name>{{ $product['colors'][0]['name'] }}</span>
                                </div>

                                @if (count($product['sizes']) > 1)
                                    <div class="erigo-detail-row">
                                        <span class="erigo-detail-label" style="{{ $monoStyle }}">Ukuran</span>
                                        <div class="erigo-size-picker">
                                            @foreach ($product['sizes'] as $si => $size)
                                                <button
                                                    type="button"
                                                    class="erigo-size-btn {{ $si === 0 ? 'erigo-size-btn--active' : '' }}"
                                                    data-size-btn="{{ $size }}"
                                                    aria-pressed="{{ $si === 0 ? 'true' : 'false' }}"
                                                >
                                                    {{ $size }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <button type="button" class="erigo-add-btn" data-add-to-cart>
                                    Tambah ke keranjang
                                    <x-catalog.tmpl-icon name="i-lucide-shopping-bag" class="w-4 h-4" />
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <!-- 5. TESTIMONI -->
            <section id="testimoni" class="erigo-section erigo-testimonials">
                <div class="erigo-section-head" data-reveal="fade-up">
                    <p class="erigo-eyebrow" style="{{ $monoStyle }}">03 / DARI PEMBELI</p>
                    <h2 style="{{ $h2Style }}" class="text-balance">Yang mereka <em>rasakan.</em></h2>
                </div>
                <div class="erigo-testimonial-grid" data-reveal="stagger-children">
                    @foreach ($testimonials as $testimonial)
                        <blockquote class="erigo-testimonial">
                            <p class="erigo-testimonial__text">{{ $testimonial['text'] }}</p>
                            <footer class="erigo-testimonial__footer" data-reveal="fade-up">
                                <div>
                                    <cite class="erigo-testimonial__name">{{ $testimonial['name'] }}</cite>
                                    <p class="erigo-testimonial__loc" style="{{ $monoStyle }}">{{ $testimonial['loc'] }}</p>
                                </div>
                            </footer>
                        </blockquote>
                    @endforeach
                </div>
            </section>

            <!-- 6. FAQ -->
            <section id="faq" class="erigo-section erigo-faq-section">
                <div class="erigo-section-head" data-reveal="fade-up">
                    <p class="erigo-eyebrow" style="{{ $monoStyle }}">04 / PERTANYAAN</p>
                    <h2 style="{{ $h2Style }}" class="text-balance">Yang sering <em>ditanya.</em></h2>
                </div>
                <ul class="erigo-faq">
                    @foreach ($faqs as $i => $item)
                        <li class="erigo-faq__item {{ $i === 0 ? 'erigo-faq__item--open' : '' }}" data-faq-item="{{ $i }}">
                            <h3 class="erigo-faq__h">
                                <button
                                    type="button"
                                    class="erigo-faq__btn"
                                    aria-expanded="{{ $i === 0 ? 'true' : 'false' }}"
                                    aria-controls="faq-{{ $i }}"
                                    data-faq-toggle
                                >
                                    <span class="erigo-faq__q">{{ $item['q'] }}</span>
                                    <x-catalog.tmpl-icon
                                        name="i-lucide-minus"
                                        class="erigo-faq__icon w-4 h-4"
                                        data-faq-icon-minus
                                    />
                                    <x-catalog.tmpl-icon
                                        name="i-lucide-plus"
                                        class="erigo-faq__icon w-4 h-4"
                                        data-faq-icon-plus
                                    />
                                </button>
                            </h3>
                            <p id="faq-{{ $i }}" class="erigo-faq__a" data-faq-answer @if ($i !== 0) hidden @endif>
                                {{ $item['a'] }}
                            </p>
                        </li>
                    @endforeach
                </ul>
            </section>

            <!-- 7. FOOTER -->
            <x-catalog.tmpl-footer
                data-reveal="fade-up"
                brand-name="Erigo Goods"
                variant="signoff"
                signoff="Objek yang tenang, dari Bandung."
                signature="Dibuat di Bandung"
                accent="var(--tmpl-accent)"
                bg="var(--tmpl-bg)"
                text="var(--tmpl-fg)"
            />
        </main>

        <!-- CART DRAWER -->
        <x-catalog.tmpl-cart
            storage-key="erigo-cart"
            currency="Rp "
            whatsapp-phone="6285188627365"
            whatsapp-message-prefix="Halo Erigo, saya mau pesan:"
            accent="#0071E3"
        />

        <!-- CONSULT FORM MODAL -->
        <div class="erigo-modal-backdrop" data-consult-backdrop hidden></div>
        <div class="erigo-modal" data-consult-modal role="dialog" aria-modal="true" aria-label="Konsultasi desainer" hidden>
            <button type="button" class="erigo-modal__close" data-consult-close aria-label="Tutup">
                <x-catalog.tmpl-icon name="i-lucide-x" class="w-4 h-4" />
            </button>
            <h3 style="{{ $h2Style }}" class="erigo-modal__title">Konsultasi</h3>
            <p class="erigo-modal__sub">Kebutuhan custom order, respons 1-2 hari kerja.</p>
            <x-catalog.tmpl-form
                :fields="[
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text', 'placeholder' => 'Nama kamu', 'required' => true],
                    ['key' => 'city', 'label' => 'Kota', 'type' => 'text', 'placeholder' => 'Misal: Jakarta'],
                    ['key' => 'message', 'label' => 'Kebutuhan', 'type' => 'textarea', 'placeholder' => 'Ceritakan apa yang kamu butuhkan...', 'required' => true],
                ]"
                submit-label="Kirim via WhatsApp"
                whatsapp-phone="6285188627365"
                whatsapp-message-prefix="Halo Erigo, saya mau konsultasi custom order:"
                accent="#0071E3"
            />
        </div>

        <!-- TOAST -->
        <div class="erigo-toast" data-toast style="{{ $monoStyle }}" hidden></div>

        <!-- WHATSAPP FAB -->
        <x-catalog.tmpl-whatsapp-fab
            template-name="Erigo"
            template-category="e-commerce"
        />
    </div>
@endsection
