@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/architecture-2.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/architecture-2.js'])
@endpush

@section('content')
    @php
        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 800; line-height: 1; letter-spacing: -0.035em; font-style: normal;';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 800; line-height: 1.05; letter-spacing: -0.035em; font-style: normal;';

        $navLinks = [
            ['label' => 'Proyek', 'href' => '#proyek'],
            ['label' => 'Unit', 'href' => '#unit'],
            ['label' => 'KPR', 'href' => '#kpr'],
            ['label' => 'Fasilitas', 'href' => '#fasilitas'],
            ['label' => 'Lokasi', 'href' => '#lokasi'],
            ['label' => 'Kontak', 'href' => '#kontak'],
        ];

        $projects = [
            [
                'id' => 0, 'name' => 'Bukit Hijau BSD', 'location' => 'BSD City, Tangerang Selatan',
                'type' => 'Rumah', 'price' => 1850000000, 'priceLabel' => 'Rp 1,85 Miliar',
                'sqm' => 108, 'bedrooms' => 3, 'bathrooms' => 2,
                'status' => 'Tersedia', 'statusClass' => 'bh-status--available',
                'desc' => 'Cluster BSD City. 8 menit ke AEON Mall, 12 menit ke Stasiun KRL. SHM lengkap.',
                'units' => 48, 'unitsLeft' => 12,
            ],
            [
                'id' => 1, 'name' => 'Bukit Hijau Alam Sutera', 'location' => 'Alam Sutera, Tangerang',
                'type' => 'Rumah', 'price' => 2400000000, 'priceLabel' => 'Rp 2,4 Miliar',
                'sqm' => 140, 'bedrooms' => 4, 'bathrooms' => 3,
                'status' => 'Tersedia', 'statusClass' => 'bh-status--available',
                'desc' => 'Townhouse 2 lantai. 5 menit ke IKEA, akses langsung Tol Jakarta-Serpong.',
                'units' => 32, 'unitsLeft' => 8,
            ],
            [
                'id' => 2, 'name' => 'Bukit Hijau PIK 2', 'location' => 'Pantai Indah Kapuk 2, Jakarta Utara',
                'type' => 'Apartemen', 'price' => 650000000, 'priceLabel' => 'Rp 650 Juta',
                'sqm' => 45, 'bedrooms' => 1, 'bathrooms' => 1,
                'status' => 'Sisa 5 Unit', 'statusClass' => 'bh-status--selling',
                'desc' => 'Studio dan 1BR view laut. Infinity pool, gym, coworking. 10 menit ke Bandara.',
                'units' => 120, 'unitsLeft' => 5,
            ],
            [
                'id' => 3, 'name' => 'Bukit Hijau Sentul', 'location' => 'Sentul City, Bogor',
                'type' => 'Rumah', 'price' => 1200000000, 'priceLabel' => 'Rp 1,2 Miliar',
                'sqm' => 90, 'bedrooms' => 3, 'bathrooms' => 2,
                'status' => 'Tersedia', 'statusClass' => 'bh-status--available',
                'desc' => 'Rumah tapak kaki Gunung Pancar. Udara sejuk, view pegunungan. 15 menit ke tol.',
                'units' => 60, 'unitsLeft' => 22,
            ],
            [
                'id' => 4, 'name' => 'Bukit Hijau Cibubur', 'location' => 'Cibubur, Jakarta Timur',
                'type' => 'Rumah', 'price' => 980000000, 'priceLabel' => 'Rp 980 Juta',
                'sqm' => 72, 'bedrooms' => 3, 'bathrooms' => 2,
                'status' => 'Tersedia', 'statusClass' => 'bh-status--available',
                'desc' => 'Cluster keluarga muda. 5 menit ke tol Jagorawi, 10 menit ke Mall Ciputra. Smart home.',
                'units' => 80, 'unitsLeft' => 35,
            ],
            [
                'id' => 5, 'name' => 'Bukit Hijau Lembang', 'location' => 'Lembang, Bandung',
                'type' => 'Rumah', 'price' => 3200000000, 'priceLabel' => 'Rp 3,2 Miliar',
                'sqm' => 180, 'bedrooms' => 4, 'bathrooms' => 3,
                'status' => 'Pre-Launch', 'statusClass' => 'bh-status--coming',
                'desc' => 'Villa retreat 1.300 mdpl. Kayu jati, batu alam, kolam renang pribadi.',
                'units' => 24, 'unitsLeft' => 24,
            ],
        ];

        $unitTypes = [
            ['id' => 0, 'name' => 'Tipe 36/72', 'building' => 36, 'land' => 72, 'bedrooms' => 2, 'bathrooms' => 1, 'price' => 'Rp 480 Jt', 'priceNum' => 480000000, 'carport' => 1, 'cluster' => 'Cibubur'],
            ['id' => 1, 'name' => 'Tipe 45/84', 'building' => 45, 'land' => 84, 'bedrooms' => 2, 'bathrooms' => 1, 'price' => 'Rp 650 Jt', 'priceNum' => 650000000, 'carport' => 1, 'cluster' => 'Cibubur, Sentul'],
            ['id' => 2, 'name' => 'Tipe 60/108', 'building' => 60, 'land' => 108, 'bedrooms' => 3, 'bathrooms' => 2, 'price' => 'Rp 1,2 M', 'priceNum' => 1200000000, 'carport' => 1, 'cluster' => 'BSD, Sentul'],
            ['id' => 3, 'name' => 'Tipe 70/140', 'building' => 70, 'land' => 140, 'bedrooms' => 3, 'bathrooms' => 2, 'price' => 'Rp 1,85 M', 'priceNum' => 1850000000, 'carport' => 2, 'cluster' => 'BSD, Alam Sutera'],
            ['id' => 4, 'name' => 'Tipe 90/180', 'building' => 90, 'land' => 180, 'bedrooms' => 4, 'bathrooms' => 3, 'price' => 'Rp 2,4 M', 'priceNum' => 2400000000, 'carport' => 2, 'cluster' => 'Alam Sutera'],
            ['id' => 5, 'name' => 'Tipe 120/200', 'building' => 120, 'land' => 200, 'bedrooms' => 4, 'bathrooms' => 3, 'price' => 'Rp 3,2 M', 'priceNum' => 3200000000, 'carport' => 2, 'cluster' => 'Lembang'],
        ];

        $ratePresets = [
            ['key' => 'floating', 'label' => 'Floating 8,5%', 'rate' => 8.5, 'desc' => 'BCA, Mandiri, BNI, BRI'],
            ['key' => 'fix2', 'label' => 'Fix 2 thn 1,88%', 'rate' => 1.88, 'desc' => 'Sinarmas Land, min 10 thn'],
            ['key' => 'fix3', 'label' => 'Fix 3 thn 3,23%', 'rate' => 3.23, 'desc' => 'Sinarmas Land, min 10 thn'],
            ['key' => 'fix3alt', 'label' => 'Fix 3 thn 4,35%', 'rate' => 4.35, 'desc' => 'Sinarmas Land, tenor panjang'],
        ];

        $amenities = [
            ['icon' => 'i-lucide-waves', 'name' => 'Kolam Renang', 'desc' => 'Dewasa dan anak, 06-21'],
            ['icon' => 'i-lucide-dumbbell', 'name' => 'Gym & Fitness', 'desc' => 'Technogym, 24 jam'],
            ['icon' => 'i-lucide-trees', 'name' => 'Taman Tematik', 'desc' => 'Playground dan jogging 1,2 km'],
            ['icon' => 'i-lucide-baby', 'name' => 'Playground', 'desc' => 'Lantai karet aman'],
            ['icon' => 'i-lucide-book-open', 'name' => 'Perpustakaan', 'desc' => '2.000 koleksi'],
            ['icon' => 'i-lucide-shield-check', 'name' => 'Keamanan 24 Jam', 'desc' => 'CCTV, one-gate system'],
            ['icon' => 'i-lucide-heart', 'name' => 'Mushola', 'desc' => 'Kapasitas 80 jamaah'],
            ['icon' => 'i-lucide-cross', 'name' => 'Klinik', 'desc' => 'Senin-Sabtu 08-20'],
            ['icon' => 'i-lucide-store', 'name' => 'Minimarket', 'desc' => 'Indomaret dan Alfamart'],
            ['icon' => 'i-lucide-bus', 'name' => 'Shuttle Bus', 'desc' => 'Stasiun KRL dan mall'],
            ['icon' => 'i-lucide-zap', 'name' => 'Smart Home', 'desc' => 'Smart lock, lighting, AC'],
            ['icon' => 'i-lucide-leaf', 'name' => 'Area Hijau', 'desc' => '30% ruang terbuka hijau'],
        ];

        $visitSlots = ['09.00', '11.00', '14.00', '16.00'];
        $tenorOptions = [15, 20, 25, 30];

        $waMessage = 'Halo Bukit Hijau, saya tertarik dengan properti Anda. Bisa info lebih lanjut?';
        $waUrl = 'https://wa.me/6285188627365?text=' . rawurlencode($waMessage);
    @endphp

    <div
        class="bh"
        data-preview-root="architecture-2"
        data-wa-url="{{ $waUrl }}"
        data-units="{{ json_encode($unitTypes, JSON_UNESCAPED_UNICODE) }}"
        style="--tmpl-bg: oklch(99% 0.005 145); --tmpl-fg: oklch(15% 0.02 250); --tmpl-muted: oklch(40% 0.02 250); --tmpl-border: oklch(90% 0.005 145); --tmpl-surface: oklch(97% 0.005 145); --tmpl-surface-elevated: oklch(99% 0.005 145); --tmpl-accent: oklch(45% 0.16 145); --tmpl-accent-soft: oklch(92% 0.06 145); --tmpl-accent-fg: oklch(99% 0.005 145); --tmpl-bg-elevated: oklch(99% 0.005 145); --tmpl-font-display: 'Inter', system-ui, sans-serif; --tmpl-font-body: 'Inter', system-ui, sans-serif; --tmpl-font-mono: 'JetBrains Mono', monospace; --tmpl-font-heading: 'Inter', system-ui, sans-serif; --tmpl-h1: clamp(2.75rem, 6.5vw, 6rem); --tmpl-h2: clamp(2rem, 4vw, 3rem); --tmpl-body-size: clamp(0.95rem, 1vw, 1rem); --tmpl-body-line-height: 1.5; background: oklch(99% 0.005 145); color: oklch(15% 0.02 250); font-family: 'Inter', system-ui, sans-serif; font-size: clamp(0.95rem, 1vw, 1rem); line-height: 1.5;"
    >
        <x-catalog.tmpl-navbar
            brand="Bukit Hijau"
            :links="$navLinks"
            accent="var(--tmpl-accent)"
            bg="var(--tmpl-surface-elevated)"
            text="var(--tmpl-fg)"
            variant="transparent"
            :show-theme-toggle="false"
            :show-whatsapp-cta="true"
            force-mode="light"
        />

        <!-- SECTION 1: HERO + 3D -->
        <section id="hero" data-section class="bh-hero" style="view-transition-name: hero-architecture-2">
            <div class="bh-hero__3d">
                <x-catalog.tmpl-experience-canvas
                    preset="orbit-product"
                    accent="#0050FF"
                    intensity="balanced"
                    label="Bukit Hijau cluster flyover"
                />
            </div>
            <div class="bh-hero__overlay"></div>
            <div class="bh-hero__content">
                <div data-hero-reveal>
                    <p class="bh-mono-label">Developer Properti Sejak 1989</p>
                    <h1 class="bh-h1" style="{{ $h1Style }}">Properti yang layak dihuni.</h1>
                    <p class="bh-hero__sub">6 cluster di Jabodetabek dan Bandung. Mulai Rp 480 Juta, KPR mulai Rp 3,8 juta/bulan.</p>
                    <div class="bh-hero__cta">
                        <a href="#proyek" class="bh-btn bh-btn--primary">Lihat Proyek</a>
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="bh-btn bh-btn--ghost">Konsultasi WhatsApp</a>
                    </div>
                    <div class="bh-hero__stats">
                        <span>6 Cluster</span>
                        <span>444 Unit</span>
                        <span>35 Tahun</span>
                        <span>SHM Lengkap</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 2: PROYEK (6 projects) -->
        <section id="proyek" data-section class="bh-section">
            <div class="bh-container">
                <p class="bh-mono-label">Proyek Kami</p>
                <h2 class="bh-h2" style="{{ $h2Style }}">6 Cluster, 6 Lokasi</h2>
                <p class="bh-section__desc">Legalitas jelas, akses tol dekat, fasilitas lengkap.</p>
                <div class="bh-project-grid" data-reveal="stagger-children">
                    @foreach ($projects as $project)
                        <article class="bh-card" data-project-card>
                            <div class="bh-card__img">
                                <span class="bh-card__img-label">{{ $project['name'] }}</span>
                            </div>
                            <div class="bh-card__body">
                                <div class="bh-card__meta">
                                    <span class="bh-status {{ $project['statusClass'] }}">{{ $project['status'] }}</span>
                                    <span class="bh-card__type">{{ $project['type'] }}</span>
                                </div>
                                <h3 class="bh-card__title">
                                    <button type="button" class="bh-card__toggle" data-project-toggle aria-expanded="false">{{ $project['name'] }}</button>
                                </h3>
                                <p class="bh-card__loc">{{ $project['location'] }}</p>
                                <p class="bh-card__price">{{ $project['priceLabel'] }}</p>
                                <div class="bh-card__specs">
                                    <span>{{ $project['sqm'] }} m&sup2;</span>
                                    <span>{{ $project['bedrooms'] }} KT</span>
                                    <span>{{ $project['bathrooms'] }} KM</span>
                                </div>
                                <div class="bh-card__expand" data-project-expand hidden>
                                    <p class="bh-card__desc">{{ $project['desc'] }}</p>
                                    <div class="bh-card__actions">
                                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="bh-btn bh-btn--primary bh-btn--sm">Chat Marketing</a>
                                    </div>
                                </div>
                                <p class="bh-card__stock">{{ $project['unitsLeft'] }} dari {{ $project['units'] }} unit tersisa</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 3: UNIT GRID + FLOOR PLAN -->
        <section id="unit" data-section class="bh-section bh-section--alt">
            <div class="bh-container">
                <div class="bh-section__header">
                    <div>
                        <p class="bh-mono-label">Tipe Unit</p>
                        <h2 class="bh-h2" style="{{ $h2Style }}">Pilih Sesuai Kebutuhan</h2>
                    </div>
                    <p class="bh-section__hint">Klik unit untuk pilih. Pilih hingga 3 unit untuk dibandingkan.</p>
                </div>
                <div class="bh-unit-grid" data-reveal="stagger-children">
                    @foreach ($unitTypes as $unit)
                        <div class="bh-unit-card" data-unit-card data-unit-id="{{ $unit['id'] }}" role="button" tabindex="0" aria-pressed="false">
                            <div class="bh-unit-card__plan">
                                <svg viewBox="0 0 200 150" class="bh-floor-svg" aria-hidden="true">
                                    <rect x="20" y="15" width="160" height="120" fill="none" stroke="var(--tmpl-accent)" stroke-width="2" />
                                    <rect x="20" y="15" width="80" height="70" fill="none" stroke="var(--tmpl-border)" stroke-width="1" stroke-dasharray="4,2" />
                                    <text x="60" y="55" text-anchor="middle" font-size="7" fill="var(--tmpl-muted)">R. Tamu</text>
                                    <rect x="100" y="15" width="80" height="45" fill="none" stroke="var(--tmpl-border)" stroke-width="1" stroke-dasharray="4,2" />
                                    <text x="140" y="42" text-anchor="middle" font-size="7" fill="var(--tmpl-muted)">Dapur</text>
                                    <rect x="20" y="85" width="60" height="50" fill="none" stroke="var(--tmpl-border)" stroke-width="1" stroke-dasharray="4,2" />
                                    <text x="50" y="115" text-anchor="middle" font-size="7" fill="var(--tmpl-muted)">KT 1</text>
                                    <rect x="80" y="85" width="60" height="50" fill="none" stroke="var(--tmpl-border)" stroke-width="1" stroke-dasharray="4,2" />
                                    <text x="110" y="115" text-anchor="middle" font-size="7" fill="var(--tmpl-muted)">KT 2</text>
                                    <rect x="140" y="85" width="40" height="50" fill="none" stroke="var(--tmpl-border)" stroke-width="1" stroke-dasharray="4,2" />
                                    <text x="160" y="115" text-anchor="middle" font-size="7" fill="var(--tmpl-muted)">KM</text>
                                    <line x1="55" y1="85" x2="65" y2="85" stroke="var(--tmpl-accent)" stroke-width="2" />
                                    <line x1="95" y1="85" x2="105" y2="85" stroke="var(--tmpl-accent)" stroke-width="2" />
                                </svg>
                                <div class="bh-unit-card__badge" data-unit-badge hidden></div>
                            </div>
                            <h3 class="bh-unit-card__name">{{ $unit['name'] }}</h3>
                            <p class="bh-unit-card__cluster">{{ $unit['cluster'] }}</p>
                            <div class="bh-unit-card__info">
                                <div class="bh-unit-card__specs">
                                    <div>Luas: {{ $unit['building'] }} m&sup2; / {{ $unit['land'] }} m&sup2;</div>
                                    <div>{{ $unit['bedrooms'] }} KT &middot; {{ $unit['bathrooms'] }} KM &middot; {{ $unit['carport'] }} Carport</div>
                                </div>
                                <p class="bh-unit-card__price">{{ $unit['price'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Unit Comparison -->
                <div class="bh-compare" data-compare hidden>
                    <p class="bh-mono-label">Perbandingan Unit</p>
                    <div class="bh-compare__table-wrap">
                        <table class="bh-compare__table">
                            <thead>
                                <tr>
                                    <th>Spesifikasi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <div class="bh-compare__actions">
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="bh-btn bh-btn--primary bh-btn--sm">Minta Rekomendasi via WhatsApp</a>
                        <button type="button" class="bh-btn bh-btn--ghost bh-btn--sm" data-compare-reset>Reset</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 4: KPR CALCULATOR -->
        <section id="kpr" data-section class="bh-section">
            <div class="bh-container">
                <p class="bh-mono-label">Simulasi KPR</p>
                <h2 class="bh-h2" style="{{ $h2Style }}">Hitung Cicilan Anda</h2>
                <p class="bh-section__desc">Masukkan harga, pilih DP dan tenor. Hasil langsung berubah.</p>
                <div class="bh-kpr">
                    <!-- Input -->
                    <div class="bh-kpr__input">
                        <div class="bh-kpr__field">
                            <label class="bh-kpr__label" for="bh-kpr-price">Harga Unit</label>
                            <div class="bh-kpr__slider-row">
                                <input
                                    id="bh-kpr-price"
                                    type="range"
                                    min="300000000"
                                    max="8000000000"
                                    step="50000000"
                                    value="1850000000"
                                    class="bh-range"
                                    data-kpr-price
                                />
                                <span class="bh-kpr__value" data-kpr-price-label>Rp 1,9 Miliar</span>
                            </div>
                        </div>
                        <div class="bh-kpr__field">
                            <label class="bh-kpr__label" for="bh-kpr-dp">Down Payment (DP)</label>
                            <div class="bh-kpr__slider-row">
                                <input
                                    id="bh-kpr-dp"
                                    type="range"
                                    min="5"
                                    max="50"
                                    step="5"
                                    value="20"
                                    class="bh-range"
                                    data-kpr-dp
                                />
                                <span class="bh-kpr__value" data-kpr-dp-label>20%</span>
                            </div>
                            <p class="bh-kpr__hint" data-kpr-dp-hint>DP: Rp 370 Juta</p>
                        </div>
                        <div class="bh-kpr__field">
                            <span class="bh-kpr__label" id="bh-kpr-tenor-label">Tenor</span>
                            <div class="bh-kpr__chips" role="group" aria-labelledby="bh-kpr-tenor-label">
                                @foreach ($tenorOptions as $tenor)
                                    <button
                                        type="button"
                                        class="bh-chip {{ $tenor === 20 ? 'bh-chip--active' : '' }}"
                                        data-kpr-tenor="{{ $tenor }}"
                                        aria-pressed="{{ $tenor === 20 ? 'true' : 'false' }}"
                                    >{{ $tenor }} tahun</button>
                                @endforeach
                            </div>
                        </div>
                        <div class="bh-kpr__field">
                            <span class="bh-kpr__label" id="bh-kpr-rate-label">Suku Bunga</span>
                            <div class="bh-kpr__rates" role="group" aria-labelledby="bh-kpr-rate-label">
                                @foreach ($ratePresets as $preset)
                                    <button
                                        type="button"
                                        class="bh-rate-btn {{ $preset['key'] === 'floating' ? 'bh-rate-btn--active' : '' }}"
                                        data-kpr-rate="{{ $preset['key'] }}"
                                        data-rate="{{ $preset['rate'] }}"
                                        aria-pressed="{{ $preset['key'] === 'floating' ? 'true' : 'false' }}"
                                    >
                                        <span class="bh-rate-btn__label">{{ $preset['label'] }}</span>
                                        <span class="bh-rate-btn__desc">{{ $preset['desc'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Result -->
                    <div class="bh-kpr__result">
                        <p class="bh-mono-label">Hasil Simulasi</p>
                        <div class="bh-kpr__rows">
                            <div class="bh-kpr__row">
                                <span>Pokok Pinjaman</span>
                                <span class="bh-kpr__row-val" data-kpr-pokok></span>
                            </div>
                            <div class="bh-kpr__row">
                                <span>Total Bunga</span>
                                <span class="bh-kpr__row-val" data-kpr-bunga></span>
                            </div>
                        </div>
                        <div class="bh-kpr__big">
                            <p class="bh-kpr__big-label">Cicilan per Bulan</p>
                            <p class="bh-kpr__big-num" data-kpr-cicilan></p>
                            <p class="bh-kpr__big-sub" data-kpr-sub></p>
                        </div>
                        <div class="bh-kpr__row">
                            <span>Total Bayar</span>
                            <span class="bh-kpr__row-val bh-kpr__row-val--lg" data-kpr-total></span>
                        </div>
                        <a
                            href="https://wa.me/6285188627365"
                            target="_blank"
                            rel="noopener"
                            class="bh-btn bh-btn--primary bh-kpr__cta"
                            data-kpr-cta
                        >Hubungi Marketing untuk Penawaran</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 5: FASILITAS (12 amenities) -->
        <section id="fasilitas" data-section class="bh-section bh-section--alt">
            <div class="bh-container">
                <p class="bh-mono-label">Fasilitas Cluster</p>
                <h2 class="bh-h2" style="{{ $h2Style }}">Lengkap untuk Keluarga</h2>
                <p class="bh-section__desc">Fasilitas untuk kenyamanan penghuni sehari-hari.</p>
                <div class="bh-amenity-grid" data-reveal="stagger-children">
                    @foreach ($amenities as $amenity)
                        <div class="bh-amenity">
                            <x-catalog.tmpl-icon :name="$amenity['icon']" class="bh-amenity__icon" />
                            <h4 class="bh-amenity__name">{{ $amenity['name'] }}</h4>
                            <p class="bh-amenity__desc">{{ $amenity['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 6: LOKASI + MAP -->
        <section id="lokasi" data-section class="bh-section">
            <div class="bh-container">
                <p class="bh-mono-label">Lokasi</p>
                <h2 class="bh-h2" style="{{ $h2Style }}">Akses Mudah ke Mana-mana</h2>
                <p class="bh-section__desc">Dekat tol, KRL, sekolah internasional, dan rumah sakit.</p>
                <div class="bh-location">
                    <div class="bh-location__map">
                        <x-catalog.tmpl-map
                            label="Bukit Hijau"
                            address="Jakarta Selatan"
                            city="DKI Jakarta"
                            :lat="-6.2297"
                            :lng="106.8567"
                            accent="var(--tmpl-accent)"
                            google-maps-url="https://maps.google.com/?q=Bukit+Hijau+Jakarta+Selatan"
                        />
                    </div>
                    <div class="bh-location__list">
                        @foreach ($projects as $project)
                            <div class="bh-location__item">
                                <x-catalog.tmpl-icon name="i-lucide-map-pin" class="bh-location__pin" />
                                <div>
                                    <p class="bh-location__name">{{ $project['name'] }}</p>
                                    <p class="bh-location__addr">{{ $project['location'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 7: KONTAK + SITE VISIT -->
        <section id="kontak" data-section class="bh-section bh-section--alt">
            <div class="bh-container">
                <div class="bh-contact">
                    <!-- Register interest -->
                    <div>
                        <p class="bh-mono-label">Daftar Minat</p>
                        <h2 class="bh-h2" style="{{ $h2Style }}">Dapatkan Price List Terbaru</h2>
                        <p class="bh-section__desc">Isi formulir. Marketing menghubungi dalam 1x24 jam.</p>
                        <form class="bh-form" data-lead-form data-wa-url="{{ $waUrl }}">
                            <div class="bh-form__field">
                                <label class="bh-form__label" for="bh-lead-name">Nama Lengkap</label>
                                <input id="bh-lead-name" name="name" type="text" required class="bh-form__input" placeholder="Nama Anda" />
                            </div>
                            <div class="bh-form__field">
                                <label class="bh-form__label" for="bh-lead-phone">WhatsApp</label>
                                <input id="bh-lead-phone" name="phone" type="tel" required class="bh-form__input" placeholder="+62 812-xxxx-xxxx" />
                            </div>
                            <div class="bh-form__field">
                                <label class="bh-form__label" for="bh-lead-cluster">Cluster yang Diminati</label>
                                <select id="bh-lead-cluster" name="cluster" class="bh-form__input">
                                    <option value="">Pilih cluster</option>
                                    @foreach ($projects as $project)
                                        <option value="{{ $project['name'] }}">{{ $project['name'] }} - {{ $project['location'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="bh-btn bh-btn--primary bh-form__submit">Kirim via WhatsApp</button>
                        </form>
                    </div>

                    <!-- Site visit booking -->
                    <div>
                        <p class="bh-mono-label">Jadwalkan Kunjungan</p>
                        <h2 class="bh-h2" style="{{ $h2Style }}">Lihat Langsung di Lokasi</h2>
                        <p class="bh-section__desc">Marketing mendampingi. Antar-jemput gratis dari luar kota.</p>
                        <form class="bh-form" data-visit-form>
                            <div class="bh-form__field">
                                <label class="bh-form__label" for="bh-visit-name">Nama</label>
                                <input id="bh-visit-name" name="name" type="text" required class="bh-form__input" placeholder="Nama Anda" />
                            </div>
                            <div class="bh-form__field">
                                <label class="bh-form__label" for="bh-visit-phone">Telepon</label>
                                <input id="bh-visit-phone" name="phone" type="tel" required class="bh-form__input" placeholder="+62 812-xxxx-xxxx" />
                            </div>
                            <div class="bh-form__field">
                                <label class="bh-form__label" for="bh-visit-cluster">Cluster</label>
                                <select id="bh-visit-cluster" name="cluster" required class="bh-form__input">
                                    <option value="">Pilih cluster</option>
                                    @foreach ($projects as $project)
                                        <option value="{{ $project['name'] }}">{{ $project['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="bh-form__row">
                                <div class="bh-form__field">
                                    <label class="bh-form__label" for="bh-visit-date">Tanggal</label>
                                    <input id="bh-visit-date" name="date" type="date" required class="bh-form__input" />
                                </div>
                                <div class="bh-form__field">
                                    <label class="bh-form__label" for="bh-visit-time">Jam</label>
                                    <select id="bh-visit-time" name="time" required class="bh-form__input">
                                        <option value="">Pilih jam</option>
                                        @foreach ($visitSlots as $slot)
                                            <option value="{{ $slot }}">{{ $slot }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="bh-btn bh-btn--outline bh-form__submit">Jadwalkan Kunjungan</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 8: FOOTER -->
        <footer class="bh-footer" data-reveal="fade-up">
            <div class="bh-container">
                <div class="bh-footer__grid" data-reveal="stagger-children">
                    <div>
                        <p class="bh-footer__brand">Bukit Hijau</p>
                        <p class="bh-footer__about">Developer properti sejak 1989. 12.000+ unit di 15 kota. Legalitas jelas, after-sales terjamin.</p>
                        <p class="bh-footer__legal">PT Bukit Hijau Development Indonesia<br>NPWP 01.234.567.8-901.000</p>
                    </div>
                    <div>
                        <p class="bh-footer__title">Cluster</p>
                        <ul class="bh-footer__list">
                            @foreach ($projects as $project)
                                <li><a href="#proyek">{{ $project['name'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <p class="bh-footer__title">Menu</p>
                        <ul class="bh-footer__list">
                            @foreach ($navLinks as $link)
                                <li><a href="{{ $link['href'] }}">{{ $link['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <p class="bh-footer__title">Hubungi</p>
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="bh-footer__wa">
                            <svg class="bh-footer__wa-icon" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.521.149-.174.198-.298.298-.497.099-.198.05-.372-.025-.521-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.626.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            Chat WhatsApp
                        </a>
                        <p class="bh-footer__hours">Senin-Sabtu 09.00-18.00 WIB</p>
                    </div>
                </div>
                <div class="bh-footer__bottom">
                    <p>&copy; {{ date('Y') }} Bukit Hijau. PT Bukit Hijau Development Indonesia. Izin DPMPTSP No. XXX.</p>
                    <p>Dibuat dengan AjoClub</p>
                </div>
            </div>
        </footer>

        <x-catalog.tmpl-whatsapp-fab
            template-name="Bukit Hijau"
            template-category="architecture"
        />
    </div>
@endsection
