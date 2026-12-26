@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/restaurant-3.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/restaurant-3.js'])
@endpush

@section('content')
    @php
        $accent = 'oklch(55% 0.20 35)';

        $navLinks = [
            ['label' => 'Menu', 'href' => '#menu'],
            ['label' => 'Tentang', 'href' => '#tentang'],
            ['label' => 'Lokasi', 'href' => '#lokasi'],
            ['label' => 'Galeri', 'href' => '#galeri'],
            ['label' => 'Pesan', 'href' => '#pesan'],
        ];

        $categories = ['Semua', 'Sate', 'Nasi & Mie', 'Minuman'];

        $menuItems = [
            ['name' => 'Sate Ayam', 'desc' => '10 tusuk. Bumbu kacang khas Madura.', 'price' => 'Rp 25.000', 'priceNum' => 25000, 'category' => 'Sate'],
            ['name' => 'Sate Kambing', 'desc' => '10 tusuk. Bumbu kecap pedas.', 'price' => 'Rp 30.000', 'priceNum' => 30000, 'category' => 'Sate'],
            ['name' => 'Nasi Goreng Spesial', 'desc' => 'Telur, ayam suwir, kerupuk.', 'price' => 'Rp 22.000', 'priceNum' => 22000, 'category' => 'Nasi & Mie'],
            ['name' => 'Mie Ayam', 'desc' => 'Ayam cincang, pangsit goreng.', 'price' => 'Rp 20.000', 'priceNum' => 20000, 'category' => 'Nasi & Mie'],
            ['name' => 'Es Teh Manis', 'desc' => 'Teh poci dingin. Gula asli.', 'price' => 'Rp 5.000', 'priceNum' => 5000, 'category' => 'Minuman'],
            ['name' => 'Es Jeruk', 'desc' => 'Jeruk peras segar.', 'price' => 'Rp 7.000', 'priceNum' => 7000, 'category' => 'Minuman'],
            ['name' => 'Bakso Spesial', 'desc' => '4 butir bakso sapi. Kuah kaldu.', 'price' => 'Rp 18.000', 'priceNum' => 18000, 'category' => 'Nasi & Mie'],
            ['name' => 'Lontong Sayur', 'desc' => 'Labu, telur, sambal goreng.', 'price' => 'Rp 15.000', 'priceNum' => 15000, 'category' => 'Nasi & Mie'],
        ];

        $orderFormFields = [
            ['key' => 'nama', 'label' => 'Nama', 'type' => 'text', 'placeholder' => 'Nama kamu', 'required' => true],
            ['key' => 'hp', 'label' => 'No. WhatsApp', 'type' => 'tel', 'placeholder' => '08xxxxxxxxxx', 'required' => true],
            ['key' => 'alamat', 'label' => 'Alamat antar / ambil di cabang', 'type' => 'text', 'placeholder' => 'Jl. Senopati / Tebet / BSD', 'required' => true],
            ['key' => 'catatan', 'label' => 'Catatan', 'type' => 'textarea', 'placeholder' => 'Extra sambal, tanpa bawang, dll.'],
        ];

        $galleryPhotos = [
            ['alt' => 'Sate ayam dibakar di arang', 'aspect' => 'aspect-square'],
            ['alt' => 'Bumbu kacang khas Madura', 'aspect' => 'aspect-square'],
            ['alt' => 'Suasana warung malam hari', 'aspect' => 'aspect-[4/5]'],
            ['alt' => 'Lontong sayur dan sambal', 'aspect' => 'aspect-square'],
            ['alt' => 'Es teh manis dan kerupuk', 'aspect' => 'aspect-[4/5]'],
            ['alt' => 'Pak Karto lagi bakar sate', 'aspect' => 'aspect-square'],
            ['alt' => 'Nasi goreng spesial porsi besar', 'aspect' => 'aspect-square'],
            ['alt' => 'Bakso sapi kuah kaldu', 'aspect' => 'aspect-[4/5]'],
            ['alt' => 'Antrian warung jam makan siang', 'aspect' => 'aspect-square'],
        ];

        $branches = [
            ['name' => 'Senopati', 'address' => 'Jl. Senopati No. 45, Kebayoran Baru', 'hours' => '10:00 - 22:00', 'phone' => '0812-3456-7890'],
            ['name' => 'Tebet', 'address' => 'Jl. Tebet Raya No. 12, Tebet', 'hours' => '10:00 - 22:00', 'phone' => '0812-3456-7891'],
            ['name' => 'Bendungan Hilir', 'address' => 'Jl. Benhil Raya No. 88, Tanah Abang', 'hours' => '10:00 - 21:00', 'phone' => '0812-3456-7892'],
            ['name' => 'BSD', 'address' => 'Jl. Pahlawan Seribu No. 7, BSD City', 'hours' => '10:00 - 22:00', 'phone' => '0812-3456-7893'],
        ];

        $hour = (int) now()->format('G');
        $isOpen = $hour >= 10 && $hour < 22;

        $heroWaUrl = 'https://wa.me/6285188627365?text=' . rawurlencode('Halo, saya mau pesan sate.');

        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 400; line-height: 1.05; letter-spacing: 0.02em; font-style: normal;';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 400; line-height: 1.05; letter-spacing: 0.02em; font-style: normal;';
    @endphp

    <div
        class="sate-page"
        data-preview-root="restaurant-3"
        style="--tmpl-bg: oklch(96% 0.02 60); --tmpl-fg: oklch(18% 0.02 40); --tmpl-muted: oklch(40% 0.02 40); --tmpl-border: oklch(88% 0.04 60); --tmpl-surface: oklch(94% 0.02 60); --tmpl-surface-elevated: oklch(98% 0.02 60); --tmpl-accent: oklch(55% 0.20 35); --tmpl-accent-soft: oklch(92% 0.06 35); --tmpl-accent-fg: oklch(99% 0.005 60); --tmpl-bg-elevated: oklch(98% 0.02 60); --tmpl-font-display: 'Bebas Neue', 'Anton', system-ui, sans-serif; --tmpl-font-body: 'Inter', system-ui, sans-serif; --tmpl-font-mono: 'JetBrains Mono', monospace; --tmpl-h1: clamp(2.5rem, 7vw, 6rem); --tmpl-h2: clamp(2rem, 4vw, 3rem); --tmpl-body-size: clamp(0.95rem, 1vw, 1rem); --tmpl-body-line-height: 1.55; background: var(--tmpl-bg); color: var(--tmpl-fg); font-family: var(--tmpl-font-body); font-size: var(--tmpl-body-size); line-height: var(--tmpl-body-line-height);"
    >
        <x-catalog.tmpl-navbar
            brand="Pak Karto"
            :links="$navLinks"
            :accent="$accent"
            variant="transparent"
            :show-theme-toggle="false"
            :show-whatsapp-cta="true"
            whatsapp-message="Halo Sate Madura Pak Karto, saya mau tanya menu."
            force-mode="light"
        />

        <section id="top" class="sate-hero" style="view-transition-name: hero-restaurant-3;">
            <div class="sate-hero__bg">
                <div class="sate-hero__photo" aria-hidden="true">
                    <div class="sate-hero__photo-inner"></div>
                </div>
                <div class="sate-hero__overlay"></div>
                <div class="sate-hero__canvas-wrap">
                    <x-catalog.tmpl-experience-canvas
                        preset="cinematic-scroll"
                        :accent="$accent"
                        intensity="calm"
                        label="Asap sate dari bara arang"
                    />
                </div>
            </div>
            <div class="sate-hero__content">
                <div class="sate-hero__badge">
                    <span class="sate-hero__dot {{ $isOpen ? 'sate-hero__dot--open' : 'sate-hero__dot--closed' }}" data-open-dot></span>
                    <span class="sate-hero__badge-text" data-open-text>{{ $isOpen ? 'Sedang bakar' : 'Tutup, buka besok 10:00' }}</span>
                </div>
                <h1 style="{{ $h1Style }}" class="sate-hero__title">
                    Sate Madura Pak Karto
                </h1>
                <p class="sate-hero__sub">
                    Sate ayam bumbu kacang khas Madura. Dibakar pakai arang batok kelapa. Sejak 1998, dari Bangkalan untuk Jakarta.
                </p>
                <div class="sate-hero__cta-row">
                    <a
                        href="{{ $heroWaUrl }}"
                        target="_blank"
                        rel="noopener"
                        class="sate-btn sate-btn--primary"
                    >
                        Pesan via WhatsApp
                    </a>
                    <a href="#menu" class="sate-btn sate-btn--ghost">Lihat Menu</a>
                </div>
            </div>
        </section>

        <section id="menu" class="sate-section">
            <div class="sate-container">
                <p class="sate-label">Menu</p>
                <h2 style="{{ $h2Style }}" class="sate-h2">Mau makan apa?</h2>
                <div class="sate-filter-row">
                    @foreach ($categories as $cat)
                        <button
                            type="button"
                            class="sate-filter-pill {{ $cat === 'Semua' ? 'sate-filter-pill--active' : '' }}"
                            data-filter="{{ $cat }}"
                            aria-pressed="{{ $cat === 'Semua' ? 'true' : 'false' }}"
                        >{{ $cat }}</button>
                    @endforeach
                </div>
                <div class="sate-menu-grid" data-reveal="stagger-children">
                    @foreach ($menuItems as $item)
                        <div
                            class="sate-menu-card"
                            data-menu-card
                            data-category="{{ $item['category'] }}"
                            data-item-name="{{ $item['name'] }}"
                            data-item-price="{{ $item['priceNum'] }}"
                        >
                            <div class="sate-menu-card__body" data-reveal="fade-up" data-reveal-delay="0.1">
                                <h3 class="sate-menu-card__name">{{ $item['name'] }}</h3>
                                <p class="sate-menu-card__desc">{{ $item['desc'] }}</p>
                                <div class="sate-menu-card__bottom" data-reveal="fade-up" data-reveal-delay="0.1">
                                    <span class="sate-menu-card__price">{{ $item['price'] }}</span>
                                    <div class="sate-menu-card__actions" data-reveal="fade-up" data-reveal-delay="0.1">
                                        <button
                                            type="button"
                                            class="sate-cart-btn"
                                            data-item-remove="{{ $item['name'] }}"
                                            aria-label="Kurangi {{ $item['name'] }}"
                                            hidden
                                        >-</button>
                                        <span class="sate-cart-qty" data-item-qty="{{ $item['name'] }}" hidden>0</span>
                                        <button
                                            type="button"
                                            class="sate-cart-btn sate-cart-btn--add"
                                            data-item-add="{{ $item['name'] }}"
                                            aria-label="Tambah {{ $item['name'] }}"
                                        >+</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="sate-cart-bar" data-cart-bar hidden>
                    <div class="sate-cart-bar__info">
                        <span class="sate-cart-bar__count"><span data-cart-count>0</span> item</span>
                        <span class="sate-cart-bar__total">Rp <span data-cart-total>0</span></span>
                    </div>
                    <a
                        href="#"
                        target="_blank"
                        rel="noopener"
                        class="sate-btn sate-btn--primary sate-btn--sm"
                        data-cart-order
                    >
                        Pesan Sekarang
                    </a>
                </div>
            </div>
        </section>

        <section id="tentang" class="sate-section sate-section--alt">
            <div class="sate-container sate-container--narrow">
                <p class="sate-label">Tentang</p>
                <h2 style="{{ $h2Style }}" class="sate-h2">Dari gerobak ke 4 cabang.</h2>
                <div class="sate-story">
                    <p>
                        Pak Karto mulai jualan sate tahun 1998 di Bangkalan. Resep bumbu kacang turun-temurun dari almarhum bapaknya. Sekarang ada 4 cabang dan 1 dapur pusat di Ciputat - semua masih dibakar pakai arang batok kelapa.
                    </p>
                    <p>
                        Bumbu kacang diulek manual setiap pagi. Kecap racikan sendiri. Lontong daun pisang. Kalau habis, ya habis. Besok bakar lagi.
                    </p>
                </div>
            </div>
        </section>

        <section class="sate-section" data-reveal="fade-up">
            <div class="sate-container">
                <p class="sate-label">Jam Buka</p>
                <h2 style="{{ $h2Style }}" class="sate-h2">Buka setiap hari.</h2>
                <div class="sate-hours-grid" data-reveal="stagger-children">
                    <div class="sate-hours-card">
                        <span class="sate-hours-card__day">Senin - Jumat</span>
                        <span class="sate-hours-card__time">10:00 - 22:00</span>
                        <span class="sate-hours-card__note">Dapur pusat mulai bakar jam 09:00</span>
                    </div>
                    <div class="sate-hours-card">
                        <span class="sate-hours-card__day">Sabtu - Minggu</span>
                        <span class="sate-hours-card__time">10:00 - 22:00</span>
                        <span class="sate-hours-card__note">Kalau habis lebih awal, tutup</span>
                    </div>
                    <div class="sate-hours-card">
                        <span class="sate-hours-card__day">Hari Libur Nasional</span>
                        <span class="sate-hours-card__time">10:00 - 21:00</span>
                        <span class="sate-hours-card__note">Libur Idul Fitri tutup 3 hari</span>
                    </div>
                </div>
            </div>
        </section>

        <section id="lokasi" class="sate-section sate-section--alt">
            <div class="sate-container">
                <p class="sate-label">Lokasi</p>
                <h2 style="{{ $h2Style }}" class="sate-h2">4 cabang di Jakarta.</h2>
                <div class="sate-branch-tabs">
                    @foreach ($branches as $i => $branch)
                        <button
                            type="button"
                            class="sate-branch-tab {{ $i === 0 ? 'sate-branch-tab--active' : '' }}"
                            data-branch-tab="{{ $i }}"
                            aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                        >{{ $branch['name'] }}</button>
                    @endforeach
                </div>
                <div class="sate-branch-panels" data-reveal="fade-up">
                    @foreach ($branches as $i => $branch)
                        <div class="sate-branch-detail" data-branch-panel="{{ $i }}" @if ($i !== 0) hidden @endif>
                            <div class="sate-branch-info">
                                <h3 class="sate-branch-info__name">{{ $branch['name'] }}</h3>
                                <p class="sate-branch-info__addr">{{ $branch['address'] }}</p>
                                <p class="sate-branch-info__hours">Buka: {{ $branch['hours'] }}</p>
                                <div class="sate-branch-info__actions">
                                    <a
                                        href="tel:{{ preg_replace('/\D+/', '', $branch['phone']) }}"
                                        class="sate-btn sate-btn--outline sate-btn--sm"
                                    >{{ $branch['phone'] }}</a>
                                    <a
                                        href="https://maps.google.com/?q={{ rawurlencode($branch['address']) }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="sate-btn sate-btn--outline sate-btn--sm"
                                    >Buka Maps</a>
                                </div>
                            </div>
                            <div class="sate-branch-map">
                                <x-catalog.tmpl-map
                                    :label="'Pak Karto ' . $branch['name']"
                                    :address="$branch['address']"
                                    city="Jakarta"
                                    :accent="$accent"
                                />
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="galeri" class="sate-section">
            <div class="sate-container">
                <p class="sate-label">Galeri</p>
                <h2 style="{{ $h2Style }}" class="sate-h2">Foto dari dapur dan warung.</h2>
                <div class="sate-gallery">
                    @foreach ($galleryPhotos as $photo)
                        <div class="sate-gallery__item {{ $photo['aspect'] }}">
                            <div class="sate-gallery__ph" aria-label="{{ $photo['alt'] }}">
                                <span class="sate-gallery__ph-text">{{ $photo['alt'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <p class="sate-gallery-follow">
                    Ikuti kami di
                    <a href="https://instagram.com/satekartoid" target="_blank" rel="noopener" class="sate-link">@satekartoid</a>
                </p>
            </div>
        </section>

        <section id="pesan" class="sate-section sate-section--alt">
            <div class="sate-container sate-container--narrow">
                <p class="sate-label">Pesan</p>
                <h2 style="{{ $h2Style }}" class="sate-h2">Langsung ke dapur.</h2>
                <p class="sate-pesan-sub">Isi form, langsung buka WhatsApp.</p>
                <x-catalog.tmpl-form
                    :fields="$orderFormFields"
                    submit-label="Kirim Pesan via WhatsApp"
                    whatsapp-phone="6281234567890"
                    whatsapp-message-prefix="Halo Sate Madura Pak Karto, saya mau pesan:"
                    :accent="$accent"
                />
            </div>
        </section>

        <x-catalog.tmpl-footer
            data-reveal="fade-up"
            brand-name="Sate Madura Pak Karto"
            variant="columns"
            :accent="$accent"
            :links="$navLinks"
            signature="Sejak 1998. Dari Bangkalan, untuk Jakarta."
        />

        <x-catalog.tmpl-whatsapp-fab template-name="Sate Madura Pak Karto" template-category="restaurant" />
    </div>
@endsection
