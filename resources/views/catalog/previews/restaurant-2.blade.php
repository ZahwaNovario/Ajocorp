@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/restaurant-2.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/restaurant-2.js'])
@endpush

@section('content')
    @php
        $navLinks = [
            ['label' => 'Menu', 'href' => '#menu'],
            ['label' => 'Tentang', 'href' => '#tentang'],
            ['label' => 'Lokasi', 'href' => '#lokasi'],
            ['label' => 'Galeri', 'href' => '#galeri'],
            ['label' => 'Reservasi', 'href' => '#reservasi'],
        ];

        $menuItems = [
            ['id' => 1, 'name' => 'Kopi Susu', 'category' => 'Kopi', 'price' => 28000, 'description' => 'House blend, susu segar, gula aren.', 'tag' => 'best seller'],
            ['id' => 2, 'name' => 'Es Kopi Hitam', 'category' => 'Kopi', 'price' => 22000, 'description' => 'Tubruk dingin tanpa susu. Bersih, bold.', 'tag' => null],
            ['id' => 3, 'name' => 'Matcha Latte', 'category' => 'Kopi', 'price' => 35000, 'description' => 'Matcha Uji, susu oat, madu.', 'tag' => null],
            ['id' => 4, 'name' => 'Roti Panggang Mentega', 'category' => 'Roti', 'price' => 18000, 'description' => 'Sourdough panggang, mentega asin, garam laut.', 'tag' => null],
            ['id' => 5, 'name' => 'Croissant Cokelat', 'category' => 'Roti', 'price' => 25000, 'description' => '72 lapis butter, dark chocolate 64%.', 'tag' => 'fresh daily'],
            ['id' => 6, 'name' => 'Nasi Goreng Spesial', 'category' => 'Makanan', 'price' => 38000, 'description' => 'Kecap manis, ayam suwir, telur mata sapi.', 'tag' => null],
            ['id' => 7, 'name' => 'Pisang Goreng', 'category' => 'Roti', 'price' => 15000, 'description' => 'Pisang kepok renyah. Saus cokelat atau sambal.', 'tag' => null],
            ['id' => 8, 'name' => 'Teh Tarik', 'category' => 'Kopi', 'price' => 20000, 'description' => 'Teh pekat, susu kental manis, ditarik tinggi.', 'tag' => null],
        ];

        $categories = ['Semua', 'Kopi', 'Makanan', 'Roti'];

        $brews = [
            'Gayo Wine Process - Aceh - 1450m',
            'Toraja Sapan - Sulawesi - 1700m',
            'Mandailing Lintong - Sumatera - 1300m',
            'Kintamani Bali - 1200m',
            'Java Estate Blawan - 1500m',
            'Flores Bajawa - 1250m',
        ];
        $todayBrew = $brews[now()->dayOfWeek % count($brews)];

        $galeriItems = [
            ['label' => 'Suasana pagi', 'caption' => 'Sinar matahari dari jendela besar.'],
            ['label' => 'Kopi susu', 'caption' => 'Menu paling dicari. Gula aren.'],
            ['label' => 'Dapur kami', 'caption' => 'Roti fresh jam 5 pagi.'],
            ['label' => 'Barista at work', 'caption' => 'Latte art - seni yang bisa diminum.'],
            ['label' => 'Corner seat', 'caption' => 'Favorit untuk kerja atau baca.'],
            ['label' => 'Croissant', 'caption' => '72 lapis butter. Renyah, lembut.'],
        ];

        $resTimeSlots = ['08.00', '09.00', '10.00', '11.00', '12.00', '13.00', '14.00', '15.00', '16.00', '17.00', '18.00', '19.00', '20.00', '21.00'];

        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 600; line-height: 1; letter-spacing: -0.03em; font-style: normal;';
        $heroH1Style = 'font-family: var(--tmpl-font-display); font-size: clamp(3.5rem, 8vw, 7rem); font-weight: 600; line-height: 0.95; letter-spacing: -0.03em; font-style: normal;';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 600; line-height: 1.05; letter-spacing: -0.03em; font-style: normal;';
        $monoStyle = 'font-family: var(--tmpl-font-mono);';
    @endphp

    <div
        class="kopi"
        data-preview-root="restaurant-2"
        style="--tmpl-bg: oklch(96% 0.02 80); --tmpl-fg: oklch(20% 0.02 60); --tmpl-muted: oklch(40% 0.02 60); --tmpl-border: oklch(88% 0.04 80); --tmpl-surface: oklch(94% 0.02 80); --tmpl-surface-elevated: oklch(98% 0.02 80); --tmpl-accent: oklch(72% 0.16 80); --tmpl-accent-soft: oklch(92% 0.06 80); --tmpl-accent-fg: oklch(20% 0.02 60); --tmpl-bg-elevated: oklch(98% 0.02 80); --tmpl-font-display: 'Space Grotesk', 'Inter', sans-serif; --tmpl-font-body: 'Inter', system-ui, sans-serif; --tmpl-font-mono: 'JetBrains Mono', monospace; --tmpl-h1: clamp(3rem, 8vw, 7rem); --tmpl-h2: clamp(2.25rem, 4.5vw, 3.5rem); --tmpl-body-size: clamp(0.95rem, 1.05vw, 1rem); --tmpl-body-line-height: 1.55; background: var(--tmpl-bg); color: var(--tmpl-fg); font-family: var(--tmpl-font-body); font-size: var(--tmpl-body-size); line-height: var(--tmpl-body-line-height);"
    >
        <a class="skip-link" href="#hero">Lewat ke konten</a>

        <x-catalog.tmpl-navbar
            brand="kopi rumah."
            :links="$navLinks"
            accent="var(--tmpl-accent)"
            variant="glass"
            :show-theme-toggle="false"
            force-mode="light"
        >
            <div class="kopi-nav-right">
                <div class="kopi-nav-hours" style="{{ $monoStyle }}" data-hours-ticker>
                    <span class="kopi-nav-dot kopi-nav-dot--closed" data-hours-dot></span>
                    <span data-hours-label></span>
                </div>
                <button type="button" class="kopi-nav-cart" aria-label="Buka keranjang" data-cart-open>
                    <x-catalog.tmpl-icon name="i-lucide-shopping-bag" class="w-5 h-5" />
                    <span class="kopi-nav-cart__badge" data-cart-count hidden>0</span>
                </button>
            </div>
        </x-catalog.tmpl-navbar>

        <main id="main">
            <section id="hero" class="kopi-hero" style="view-transition-name: hero-restaurant-2;">
                <div class="kopi-ticker" style="{{ $monoStyle }}" data-brews="{{ json_encode($brews, JSON_UNESCAPED_UNICODE) }}">
                    <div class="kopi-ticker__track">
                        @for ($n = 1; $n <= 4; $n++)
                            <span class="kopi-ticker__item">
                                <span class="kopi-ticker__dot"></span>
                                Hari ini brew: <span data-today-brew>{{ $todayBrew }}</span> - Roasted fresh - Est. 2019
                            </span>
                        @endfor
                    </div>
                </div>
                <div class="kopi-hero__grid">
                    <div class="kopi-hero__content">
                        <h1 class="kopi-hero__h1" style="{{ $heroH1Style }}">
                            your daily cup,<br>treated like a<br>single-origin lot.
                        </h1>
                        <p class="kopi-hero__sub">
                            Kopi yang baik, dari biji yang baik. Specialty coffee, freshly roasted di Kemang.
                        </p>
                        <div class="kopi-hero__ctas">
                            <a href="#menu" class="kopi-btn kopi-btn--primary" data-scroll-link>Lihat Menu</a>
                            <a href="#reservasi" class="kopi-btn kopi-btn--ghost" data-scroll-link>Reservasi Kursi</a>
                        </div>
                        <div class="kopi-hero__meta" style="{{ $monoStyle }}">
                            Kemang, Jakarta - 07.00 - 22.00 - 4 lokasi
                        </div>
                    </div>
                    <div class="kopi-hero__cup-wrap">
                        <canvas class="kopi-hero__cup-canvas" aria-hidden="true"></canvas>
                        <p class="kopi-hero__cup-label" style="{{ $monoStyle }}">gerakkan mouse</p>
                    </div>
                </div>
            </section>

            <section id="menu" class="kopi-menu">
                <div class="kopi-section-head" data-reveal="fade-up">
                    <h2 style="{{ $h2Style }}">Menu.</h2>
                    <p class="kopi-section-sub" style="{{ $monoStyle }}">8 pilihan - Kopi - Makanan - Roti</p>
                </div>

                <div class="kopi-menu__filters">
                    @foreach ($categories as $cat)
                        <button
                            type="button"
                            class="kopi-pill {{ $cat === 'Semua' ? 'kopi-pill--active' : '' }}"
                            data-menu-filter="{{ $cat }}"
                            aria-pressed="{{ $cat === 'Semua' ? 'true' : 'false' }}"
                        >{{ $cat }}</button>
                    @endforeach
                </div>
                <p class="kopi-menu__count" style="{{ $monoStyle }}">Menampilkan <span data-menu-count>{{ count($menuItems) }}</span> dari 8</p>

                <div class="kopi-menu__grid">
                    @foreach ($menuItems as $item)
                        <div class="kopi-menu-card" data-menu-card data-category="{{ $item['category'] }}">
                            <div class="kopi-menu-card__head" data-reveal="fade-up" data-reveal-delay="0.1">
                                <span class="kopi-menu-card__cat" style="{{ $monoStyle }}">{{ strtoupper($item['category']) }}</span>
                                @if ($item['tag'])
                                    <span class="kopi-menu-card__tag">{{ $item['tag'] }}</span>
                                @endif
                            </div>
                            <h3 class="kopi-menu-card__name">{{ $item['name'] }}</h3>
                            <p class="kopi-menu-card__desc">{{ $item['description'] }}</p>
                            <div class="kopi-menu-card__foot" data-reveal="fade-up" data-reveal-delay="0.1">
                                <span class="kopi-menu-card__price">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                                <button
                                    type="button"
                                    class="kopi-menu-card__add"
                                    style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg);"
                                    data-cart-add="{{ json_encode(['id' => (string) $item['id'], 'name' => $item['name'], 'price' => $item['price']], JSON_UNESCAPED_UNICODE) }}"
                                    data-cart-no-open
                                >+ Tambah</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="kopi-menu__cart-bar" data-cart-bar hidden>
                    <span data-cart-bar-summary>0 item - Rp 0</span>
                    <button type="button" class="kopi-btn kopi-btn--primary kopi-btn--sm" data-cart-bar-checkout>
                        Pesan via WhatsApp
                    </button>
                </div>
            </section>

            <section id="tentang" class="kopi-tentang">
                <div class="kopi-section-head" data-reveal="fade-up">
                    <h2 style="{{ $h2Style }}">Cerita kami.</h2>
                    <p class="kopi-section-sub" style="{{ $monoStyle }}">Sejak 2019 - Kemang, Jakarta</p>
                </div>
                <div class="kopi-tentang__grid" data-reveal="stagger-children">
                    <div class="kopi-tentang__text">
                        <p class="kopi-tentang__lead">
                            Kopi yang baik, dari biji yang baik.
                        </p>
                        <p>
                            2019, dari garasi di Kemang. Dua mesin espresso, satu grinder, kopi Gayo dari petani langsung. Sekarang 4 kedai, 1 roastery. Biji dari Aceh, Toraja, Mandailing, Kintamani, Flores - sangrai sendiri setiap minggu.
                        </p>
                        <p>
                            Datang, duduk, pesan. Kursi pojok untuk kerja seharian selalu siap.
                        </p>
                    </div>
                    <aside class="kopi-tentang__facts" style="{{ $monoStyle }}">
                        <div class="kopi-fact">
                            <span class="kopi-fact__num">4</span>
                            <span class="kopi-fact__label">kedai di Jakarta</span>
                        </div>
                        <div class="kopi-fact">
                            <span class="kopi-fact__num">1</span>
                            <span class="kopi-fact__label">roastery di Kemang</span>
                        </div>
                        <div class="kopi-fact">
                            <span class="kopi-fact__num">6</span>
                            <span class="kopi-fact__label">asal biji Indonesia</span>
                        </div>
                        <div class="kopi-fact">
                            <span class="kopi-fact__num">2019</span>
                            <span class="kopi-fact__label">tahun berdiri</span>
                        </div>
                    </aside>
                </div>
            </section>

            <section id="lokasi" class="kopi-lokasi">
                <div class="kopi-section-head" data-reveal="fade-up">
                    <h2 style="{{ $h2Style }}">Datang ngopi.</h2>
                    <p class="kopi-section-sub" style="{{ $monoStyle }}">4 lokasi + 1 roastery</p>
                </div>
                <div class="kopi-lokasi__grid" data-reveal="stagger-children">
                    <x-catalog.tmpl-map
                        label="Kopi Rumah Kemang"
                        address="Jl. Kemang Selatan IX No. 42"
                        city="Jakarta Selatan 12730"
                        :lat="-6.2615"
                        :lng="106.8106"
                        accent="var(--tmpl-accent)"
                        google-maps-url="https://maps.google.com/?q=Kopi+Rumah+Kemang+Jakarta+Selatan"
                    />
                    <div class="kopi-lokasi__info">
                        <div class="kopi-lokasi__item">
                            <span class="kopi-lokasi__label" style="{{ $monoStyle }}">Alamat utama</span>
                            <p>Jl. Kemang Selatan IX No. 42, Jakarta Selatan 12730</p>
                        </div>
                        <div class="kopi-lokasi__item">
                            <span class="kopi-lokasi__label" style="{{ $monoStyle }}">Jam buka</span>
                            <p>Senin - Minggu - 07.00 - 22.00</p>
                            <p class="kopi-lokasi__hours-live" style="{{ $monoStyle }}" data-hours-ticker>
                                <span class="kopi-nav-dot kopi-nav-dot--closed" data-hours-dot></span>
                                <span data-hours-label></span>
                            </p>
                        </div>
                        <div class="kopi-lokasi__item">
                            <span class="kopi-lokasi__label" style="{{ $monoStyle }}">Kontak</span>
                            <p>
                                <a href="tel:+6281234567890" class="kopi-link">+62 812 3456 7890</a>
                            </p>
                            <p>
                                <a href="mailto:halo@kopirumah.id" class="kopi-link">halo@kopirumah.id</a>
                            </p>
                            <p>
                                <a href="https://instagram.com/kopirumah.id" target="_blank" rel="noopener" class="kopi-link">@kopirumah.id</a>
                            </p>
                        </div>
                        <div class="kopi-lokasi__item">
                            <span class="kopi-lokasi__label" style="{{ $monoStyle }}">WiFi</span>
                            <p>Gratis - password di struk.</p>
                        </div>
                        <div class="kopi-lokasi__item">
                            <span class="kopi-lokasi__label" style="{{ $monoStyle }}">Parkir</span>
                            <p>Motor dan mobil tersedia. Valet weekend.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="galeri" class="kopi-galeri">
                <div class="kopi-section-head" data-reveal="fade-up">
                    <h2 style="{{ $h2Style }}">Suasana.</h2>
                    <p class="kopi-section-sub" style="{{ $monoStyle }}">Foto dari kedai kami</p>
                </div>
                <div class="kopi-galeri__grid" data-reveal="stagger-children">
                    @foreach ($galeriItems as $g)
                        <div class="kopi-galeri__item">
                            <div class="kopi-galeri__img" style="background: var(--tmpl-surface);">
                                <span class="kopi-galeri__label" style="{{ $monoStyle }}">{{ $g['label'] }}</span>
                            </div>
                            <p class="kopi-galeri__caption">{{ $g['caption'] }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="kopi-galeri__cta">
                    <a href="https://instagram.com/kopirumah.id" target="_blank" rel="noopener" class="kopi-link">
                        Lihat lebih banyak di Instagram
                    </a>
                </div>
            </section>

            <section id="reservasi" class="kopi-reservasi">
                <div class="kopi-section-head" data-reveal="fade-up">
                    <h2 style="{{ $h2Style }}">Reservasi.</h2>
                    <p class="kopi-section-sub" style="{{ $monoStyle }}">1-20 orang - Kursi kerja &amp; meeting</p>
                </div>
                <div class="kopi-reservasi__grid" data-reveal="stagger-children">
                    <form class="kopi-form" novalidate data-reservation-form>
                        <div class="kopi-form__row">
                            <div class="kopi-form__field">
                                <label for="rv-nama" class="kopi-form__label" style="{{ $monoStyle }}">Nama *</label>
                                <input id="rv-nama" type="text" placeholder="Nama Anda" required class="kopi-form__input" data-res-field="nama">
                            </div>
                            <div class="kopi-form__field">
                                <label for="rv-phone" class="kopi-form__label" style="{{ $monoStyle }}">WhatsApp *</label>
                                <input id="rv-phone" type="tel" placeholder="+62 812 ..." required class="kopi-form__input" data-res-field="phone">
                            </div>
                        </div>
                        <div class="kopi-form__row">
                            <div class="kopi-form__field">
                                <label for="rv-tgl" class="kopi-form__label" style="{{ $monoStyle }}">Tanggal *</label>
                                <input id="rv-tgl" type="date" required class="kopi-form__input" data-res-field="tanggal">
                            </div>
                            <div class="kopi-form__field">
                                <span class="kopi-form__label" style="{{ $monoStyle }}">Jam *</span>
                                <div class="kopi-form__chips">
                                    @foreach ($resTimeSlots as $slot)
                                        <button
                                            type="button"
                                            class="kopi-chip"
                                            data-res-slot="{{ $slot }}"
                                            aria-pressed="false"
                                        >{{ $slot }}</button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="kopi-form__row">
                            <div class="kopi-form__field">
                                <span class="kopi-form__label" style="{{ $monoStyle }}">Jumlah orang</span>
                                <div class="kopi-form__stepper">
                                    <button type="button" class="kopi-stepper__btn" data-stepper="dec" aria-label="Kurangi jumlah orang">-</button>
                                    <span class="kopi-stepper__val" data-res-guests>2</span>
                                    <button type="button" class="kopi-stepper__btn" data-stepper="inc" aria-label="Tambah jumlah orang">+</button>
                                </div>
                            </div>
                            <div class="kopi-form__field">
                                <label for="rv-catatan" class="kopi-form__label" style="{{ $monoStyle }}">Catatan</label>
                                <textarea id="rv-catatan" rows="2" maxlength="280" placeholder="Colokan, proyektor, area merokok?" class="kopi-form__input kopi-form__input--textarea" data-res-field="catatan"></textarea>
                            </div>
                        </div>
                        <button type="submit" class="kopi-btn kopi-btn--primary kopi-btn--full" data-res-submit disabled>
                            <span data-res-submit-label>Kirim via WhatsApp</span>
                        </button>
                    </form>
                    <div class="kopi-reservasi__note">
                        <p>Reservasi untuk 4+ orang. 1-3 orang? Langsung datang.</p>
                        <p>Butuh ruangan privat? Sebutkan di catatan. 2 ruangan dengan proyektor.</p>
                        <p>Konfirmasi via WhatsApp dalam 1 jam.</p>
                    </div>
                </div>
            </section>

            <x-catalog.tmpl-footer
                data-reveal="fade-up"
                brand-name="kopi rumah."
                variant="signoff"
                signoff="Dari rumah kami, ke cangkir anda."
                signature="Dirancang di Jakarta, dibuat untuk UMKM Indonesia"
                accent="var(--tmpl-accent)"
            />
        </main>

        <x-catalog.tmpl-cart
            storage-key="tmpl-cart"
            currency="Rp "
            :shipping-flat="0"
            whatsapp-phone="6281234567890"
            whatsapp-message-prefix="Halo Kopi Rumah, saya mau pesan:"
            accent="var(--tmpl-accent)"
        />

        <x-catalog.tmpl-whatsapp-fab template-name="Kopi Rumah" template-category="restaurant" />
    </div>
@endsection
