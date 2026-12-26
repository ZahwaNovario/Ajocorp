@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/restaurant-1.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/restaurant-1.js'])
@endpush

@section('content')
    @php
        $navLinks = [
            ['label' => 'Cerita', 'href' => '#cerita'],
            ['label' => 'Hidangan', 'href' => '#menu'],
            ['label' => 'Cadangan', 'href' => '#reservasi'],
            ['label' => 'Acara', 'href' => '#acara'],
            ['label' => 'Lokasi', 'href' => '#lokasi'],
        ];

        $dishes = [
            ['id' => 1, 'name' => 'Gohu Ikan Maluku', 'category' => 'Pembuka', 'price' => 'Rp 180.000', 'description' => 'Tuna Ambon, kecombrang, jeruk limau, asap singkong.'],
            ['id' => 2, 'name' => 'Sambal Matah Bali', 'category' => 'Pembuka', 'price' => 'Rp 95.000', 'description' => 'Bawang merah, cabai rawit, serai, terasi. Ikan bilis goreng.'],
            ['id' => 3, 'name' => 'Rendang Sapi Batipu', 'category' => 'Utama', 'price' => 'Rp 380.000', 'description' => 'Sapi lokal, delapan jam, empat belas rempah.'],
            ['id' => 4, 'name' => 'Ikan Bakar Jimbaran', 'category' => 'Utama', 'price' => 'Rp 320.000', 'description' => 'Kakap utuh, arang kelapa, sambal matah, nasi kuning.'],
            ['id' => 5, 'name' => 'Sate Lilit Klungkung', 'category' => 'Utama', 'price' => 'Rp 220.000', 'description' => 'Ayam cincang, daun sereh, kelapa parut. Delapan tusuk.'],
            ['id' => 6, 'name' => 'Bubur Manado', 'category' => 'Penutup', 'price' => 'Rp 85.000', 'description' => 'Bubur nasi, ikan asin, kemangi, santan.'],
            ['id' => 7, 'name' => 'Pisang Goreng Madu', 'category' => 'Penutup', 'price' => 'Rp 75.000', 'description' => 'Pisang kepok, madu Flores, es krim vanilla.'],
            ['id' => 8, 'name' => 'Wedang Jahe Rempah', 'category' => 'Minuman', 'price' => 'Rp 45.000', 'description' => 'Jahe merah, sereh, kayu manis, cengkeh.'],
        ];

        $categories = ['Semua', 'Pembuka', 'Utama', 'Penutup', 'Minuman'];

        $events = [
            ['id' => 1, 'name' => 'Wine Pairing Dinner', 'format' => '4 jam - 8 sajian - dari Rp 18.000.000 / grup', 'description' => 'Sommelier memandu anggur natural Indonesia dan import dari kebun kecil. Kamis atau Jumat malam.'],
            ['id' => 2, 'name' => "Chef's Table di Dapur", 'format' => '4 jam - 8 sajian - dari Rp 12.000.000 / grup', 'description' => 'Empat kursi di tengah dapur. Aria menjelaskan setiap sajian: ritme, suhu, kenapa rempah ini.'],
            ['id' => 3, 'name' => 'Garden Brunch Ahad', 'format' => '4 jam - 5 sajian - dari Rp 8.500.000 / grup', 'description' => 'Minggu pertama bulan. Taman belakang, 12 kursi, cahaya pagi tanpa filter.'],
        ];

        $pressItems = [
            'FWA Of The Day 2023',
            'Awwwards SOTD 2024',
            'Harpers Bazaar Indonesia 2023',
            'DestinAsian Indonesia 2022',
            'Jurnal Gourmet 2023',
            'Tatler Indonesia 2024',
            'The Jakarta Post 2024',
            'Monocle 2023',
        ];

        $timeSlots = ['18.00', '18.45', '19.30', '20.15', '21.00'];
        $occasionOptions = ['Makan malam', 'Ulang tahun', 'Anniversary', 'Makan bisnis', 'Lainnya'];

        $codeChars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $reservationCode = 'SAS-';
        for ($i = 0; $i < 4; $i++) {
            $reservationCode .= $codeChars[random_int(0, strlen($codeChars) - 1)];
        }

        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 400; line-height: 1; letter-spacing: -0.015em; font-style: italic;';
        $heroH1Style = 'font-family: var(--tmpl-font-display); font-size: clamp(4.5rem, 11vw, 11rem); font-weight: 400; line-height: 0.92; letter-spacing: -0.025em; font-style: italic;';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 400; line-height: 1.05; letter-spacing: -0.015em; font-style: italic;';
        $monoStyle = 'font-family: var(--tmpl-font-mono);';
    @endphp

    <div
        class="sasana"
        data-preview-root="restaurant-1"
        style="--tmpl-bg: oklch(99% 0.005 100); --tmpl-fg: oklch(20% 0.02 130); --tmpl-muted: oklch(45% 0.02 130); --tmpl-border: oklch(92% 0.01 100); --tmpl-surface: oklch(98% 0.005 100); --tmpl-surface-elevated: oklch(99% 0.005 100); --tmpl-accent: oklch(35% 0.06 145); --tmpl-accent-soft: oklch(92% 0.04 145); --tmpl-accent-fg: oklch(99% 0.005 100); --tmpl-bg-elevated: oklch(99% 0.005 100); --tmpl-font-display: 'Cormorant Garamond', 'Playfair Display', Georgia, serif; --tmpl-font-body: 'Inter', system-ui, sans-serif; --tmpl-font-mono: 'JetBrains Mono', monospace; --tmpl-h1: clamp(3rem, 7vw, 6rem); --tmpl-h2: clamp(2rem, 4vw, 3rem); --tmpl-body-size: clamp(0.95rem, 1vw, 1rem); --tmpl-body-line-height: 1.6; background: var(--tmpl-bg); color: var(--tmpl-fg); font-family: var(--tmpl-font-body); font-size: var(--tmpl-body-size); line-height: var(--tmpl-body-line-height);"
    >
        <a class="skip-link" href="#hero">Lewat ke konten</a>

        <x-catalog.tmpl-navbar
            brand="Sasana"
            :links="$navLinks"
            accent="var(--tmpl-accent)"
            variant="glass"
            :show-theme-toggle="false"
            force-mode="light"
        >
            <div class="sasana-nav-hours" style="{{ $monoStyle }}" data-hours-ticker>
                <span class="sasana-nav-dot sasana-nav-dot--closed" data-hours-dot></span>
                <span data-hours-label></span>
            </div>
        </x-catalog.tmpl-navbar>

        <main id="main">
            <section id="hero" class="sasana-hero" style="view-transition-name: hero-restaurant-1;">
                <canvas class="sasana-hero__particles" aria-hidden="true"></canvas>
                <div class="sasana-hero__content">
                    <p class="sasana-hero__eyebrow" style="{{ $monoStyle }}">Musim 12 - Jakarta - 2026</p>
                    <h1 class="sasana-hero__h1" style="{{ $heroH1Style }}">
                        Tujuh kursi.<br>Satu chef.
                    </h1>
                    <p class="sasana-hero__sub">
                        Satu filosofi: bahan lokal, musiman, tidak dilebih-lebihkan.
                    </p>
                    <div class="sasana-hero__ctas">
                        <a href="#menu" class="sasana-btn sasana-btn--ghost" data-scroll-link>Lihat Menu</a>
                        <a href="#reservasi" class="sasana-btn sasana-btn--primary" data-scroll-link>Cadangan &rarr;</a>
                    </div>
                    <div class="sasana-hero__meta" style="{{ $monoStyle }}">
                        7 kursi - 8 sajian - Reservasi H-7
                    </div>
                </div>
                <div class="sasana-hero__index" style="{{ $monoStyle }}">01 / 08</div>
            </section>

            <section id="cerita" class="sasana-cerita">
                <div class="sasana-section-head" data-reveal="fade-up">
                    <h2 style="{{ $h2Style }}">Surat dari dapur.</h2>
                    <p class="sasana-section-sub" style="{{ $monoStyle }}">oleh Aria Pratama - Kepala Dapur</p>
                </div>
                <div class="sasana-cerita__grid" data-reveal="stagger-children">
                    <div class="sasana-cerita__letter">
                        <p class="sasana-cerita__dropcap">
                            Dapur ini lahir dari makan siang di rumah nenek di Bukittinggi - sayur baru dipetik, ikan baru ditangkap. Tidak istimewa, selalu cukup. Itu yang ingin saya bawa ke Sasana.
                        </p>
                        <p>
                            Saya tidak mengejar teknik. Saya mengejar rasa yang jujur. Setiap piring melewati pasar pagi, tangan supplier yang sama selama belasan tahun, kompor yang tidak tidur sebelum sebelas malam.
                        </p>
                        <p>
                            Pulang dari Kopenhagen dengan satu keyakinan: Indonesia tidak butuh meniru siapa pun. Kita punya apa yang mereka cari.
                        </p>
                        <p class="sasana-cerita__sig">
                            Aria Pratama, Kepala Dapur
                        </p>
                    </div>
                    <aside class="sasana-cerita__meta" style="{{ $monoStyle }}">
                        <p>Bali - 2018-2020</p>
                        <p>Singapura - 2021-2022</p>
                        <p>Kopenhagen - 2023</p>
                        <p>Jakarta - 2024-sekarang</p>
                    </aside>
                </div>
            </section>

            <section id="menu" class="sasana-menu">
                <div class="sasana-section-head" data-reveal="fade-up">
                    <h2 style="{{ $h2Style }}">Hidangan.</h2>
                    <p class="sasana-section-sub" style="{{ $monoStyle }}">8 sajian - musiman</p>
                </div>

                <div class="sasana-menu__filters">
                    @foreach ($categories as $cat)
                        <button
                            type="button"
                            class="sasana-pill {{ $cat === 'Semua' ? 'sasana-pill--active' : '' }}"
                            data-menu-filter="{{ $cat }}"
                            aria-pressed="{{ $cat === 'Semua' ? 'true' : 'false' }}"
                        >{{ $cat }}</button>
                    @endforeach
                </div>
                <p class="sasana-menu__count" style="{{ $monoStyle }}">Menampilkan <span data-menu-count>{{ count($dishes) }}</span> dari 8</p>

                <div class="sasana-menu__grid">
                    @foreach ($dishes as $dish)
                        <div class="sasana-dish" data-dish-category="{{ $dish['category'] }}">
                            <div class="sasana-dish__head" data-reveal="fade-up" data-reveal-delay="0.1">
                                <span class="sasana-dish__num" style="{{ $monoStyle }}">{{ str_pad((string) $dish['id'], 2, '0', STR_PAD_LEFT) }} - {{ strtoupper($dish['category']) }}</span>
                                <span class="sasana-dish__price">{{ $dish['price'] }}</span>
                            </div>
                            <h3 class="sasana-dish__name">{{ $dish['name'] }}</h3>
                            <p class="sasana-dish__desc">{{ $dish['description'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="sasana-menu__footer">
                    <p style="{{ $monoStyle }}">Berubah setiap 6 minggu.</p>
                    <a href="https://instagram.com/sasana.jkt" target="_blank" rel="noopener" class="sasana-link">Lihat menu lengkap di Instagram &rarr;</a>
                </div>
            </section>

            <section id="reservasi" class="sasana-reservasi">
                <div class="sasana-section-head" data-reveal="fade-up">
                    <h2 style="{{ $h2Style }}">Cadangan.</h2>
                    <p class="sasana-section-sub" style="{{ $monoStyle }}">2-12 orang - H-7</p>
                </div>
                <div class="sasana-reservasi__grid" data-reveal="stagger-children">
                    <form class="sasana-form" novalidate data-reservation-form>
                        <div class="sasana-form__field">
                            <label for="r-tanggal" class="sasana-form__label" style="{{ $monoStyle }}">Tanggal *</label>
                            <input id="r-tanggal" type="date" required class="sasana-form__input" data-res-field="tanggal">
                            <p class="sasana-form__error" data-sunday-error hidden>Sasana tutup setiap Minggu.</p>
                        </div>
                        <div class="sasana-form__field">
                            <span class="sasana-form__label" style="{{ $monoStyle }}">Slot waktu *</span>
                            <div class="sasana-form__chips">
                                @foreach ($timeSlots as $slot)
                                    <button
                                        type="button"
                                        class="sasana-chip"
                                        data-res-slot="{{ $slot }}"
                                        aria-pressed="false"
                                    >{{ $slot }}</button>
                                @endforeach
                            </div>
                        </div>
                        <div class="sasana-form__field">
                            <span class="sasana-form__label" style="{{ $monoStyle }}">Jumlah tamu</span>
                            <div class="sasana-form__stepper">
                                <button type="button" class="sasana-stepper__btn" data-stepper="dec" aria-label="Kurangi jumlah tamu" disabled>-</button>
                                <span class="sasana-stepper__val" data-res-guests>2</span>
                                <button type="button" class="sasana-stepper__btn" data-stepper="inc" aria-label="Tambah jumlah tamu">+</button>
                            </div>
                        </div>
                        <div class="sasana-form__field">
                            <label for="r-acara" class="sasana-form__label" style="{{ $monoStyle }}">Acara</label>
                            <select id="r-acara" class="sasana-form__input" data-res-field="acara">
                                <option value="">Pilih acara</option>
                                @foreach ($occasionOptions as $opt)
                                    <option value="{{ $opt }}">{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sasana-form__field">
                            <label for="r-nama" class="sasana-form__label" style="{{ $monoStyle }}">Nama lengkap *</label>
                            <input id="r-nama" type="text" placeholder="Nama Anda" required class="sasana-form__input" data-res-field="nama">
                        </div>
                        <div class="sasana-form__field">
                            <label for="r-phone" class="sasana-form__label" style="{{ $monoStyle }}">Nomor WhatsApp *</label>
                            <input id="r-phone" type="tel" placeholder="+62 812 ..." required class="sasana-form__input" data-res-field="phone">
                        </div>
                        <div class="sasana-form__field">
                            <label for="r-catatan" class="sasana-form__label" style="{{ $monoStyle }}">Catatan untuk dapur</label>
                            <textarea id="r-catatan" rows="3" maxlength="280" placeholder="Alergi, permintaan khusus" class="sasana-form__input sasana-form__input--textarea" data-res-field="catatan" data-char-input></textarea>
                            <span class="sasana-form__counter" style="{{ $monoStyle }}"><span data-char-count>0</span>/280</span>
                        </div>
                        <div class="sasana-form__field">
                            <span class="sasana-form__label" style="{{ $monoStyle }}">Kode Reservasi</span>
                            <span class="sasana-form__code" style="{{ $monoStyle }}" data-res-code>{{ $reservationCode }}</span>
                        </div>
                        <button type="submit" class="sasana-btn sasana-btn--primary sasana-btn--full" data-res-submit disabled>
                            <span data-res-submit-label>Kirim permintaan &rarr;</span>
                        </button>
                        <p class="sasana-form__disclaimer" style="{{ $monoStyle }}">DP 10% via QRIS - tidak refund dalam 48 jam</p>
                    </form>

                    <div class="sasana-reservasi__essay">
                        <p>Dua belas kursi. Tasting menu 8 sajian, tanpa a la carte. Menu dirancang sebagai satu arc - kami tidak masak untuk permintaan khusus di luar alergi.</p>
                        <p>Konfirmasi H-1 via WhatsApp. DP 10% via QRIS. Lebih dari 15 menit dari slot, kami tidak bisa jamin suhu makanan Anda.</p>
                    </div>
                </div>
            </section>

            <section id="acara" class="sasana-acara">
                <div class="sasana-section-head" data-reveal="fade-up">
                    <h2 style="{{ $h2Style }}">Acara.</h2>
                    <p class="sasana-section-sub" style="{{ $monoStyle }}">6-24 orang - Selasa - Sabtu</p>
                </div>
                <div class="sasana-acara__grid" data-reveal="stagger-children">
                    @foreach ($events as $i => $event)
                        <div class="sasana-event-card">
                            <span class="sasana-event-card__tag" style="{{ $monoStyle }}">ACARA 0{{ $i + 1 }} - 03</span>
                            <h3 class="sasana-event-card__name">{{ $event['name'] }}</h3>
                            <p class="sasana-event-card__format" style="{{ $monoStyle }}">{{ $event['format'] }}</p>
                            <p class="sasana-event-card__desc">{{ $event['description'] }}</p>
                            <button type="button" class="sasana-link" data-event-name="{{ $event['name'] }}">Tanya ketersediaan &rarr;</button>
                        </div>
                    @endforeach
                </div>
            </section>

            <section id="lokasi" class="sasana-lokasi">
                <div class="sasana-section-head" data-reveal="fade-up">
                    <h2 style="{{ $h2Style }}">Lokasi.</h2>
                    <p class="sasana-section-sub" style="{{ $monoStyle }}">Tebet, Jakarta Selatan - since 2024</p>
                </div>
                <div class="sasana-lokasi__grid" data-reveal="stagger-children">
                    <x-catalog.tmpl-map
                        label="Sasana"
                        address="Jl. Tebet Barat Dalam IV No. 17"
                        city="Jakarta Selatan 12820"
                        :lat="-6.2297"
                        :lng="106.8567"
                        accent="var(--tmpl-accent)"
                        google-maps-url="https://maps.google.com/?q=Sasana+Jl+Tebet+Barat+Dalam+IV+No+17+Jakarta+Selatan"
                    />
                    <div class="sasana-lokasi__info">
                        <div class="sasana-lokasi__item">
                            <span class="sasana-lokasi__label" style="{{ $monoStyle }}">Alamat</span>
                            <p>Jl. Tebet Barat Dalam IV No. 17, Jakarta Selatan 12820</p>
                        </div>
                        <div class="sasana-lokasi__item">
                            <span class="sasana-lokasi__label" style="{{ $monoStyle }}">Jam buka</span>
                            <p>Selasa - Sabtu - 18.00 - 22.30 - Last seating 21.00</p>
                        </div>
                        <div class="sasana-lokasi__item">
                            <span class="sasana-lokasi__label" style="{{ $monoStyle }}">Kontak</span>
                            <p>
                                <a href="tel:+622183594421" class="sasana-link">+62 21 8359 4421</a> - <a href="mailto:halo@sasana.id" class="sasana-link">halo@sasana.id</a>
                            </p>
                            <p>
                                <a href="https://instagram.com/sasana.jkt" target="_blank" rel="noopener" class="sasana-link">@sasana.jkt</a>
                            </p>
                        </div>
                        <div class="sasana-lokasi__item">
                            <span class="sasana-lokasi__label" style="{{ $monoStyle }}">Parkir &amp; Akses</span>
                            <p>4 mobil - valet gratis - MRT Tebet 8 mnt - TransJakarta 3 mnt</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="press" class="sasana-press">
                <div class="sasana-section-head" data-reveal="fade-up">
                    <h2 style="{{ $h2Style }}">Disebut di.</h2>
                    <p class="sasana-section-sub" style="{{ $monoStyle }}">Liputan editorial - 2022-2024</p>
                </div>
                <x-catalog.tmpl-marquee
                    :items="$pressItems"
                    separator="-"
                    speed="slow"
                    accent="var(--tmpl-accent)"
                />
                <p class="sasana-press__footnote" style="{{ $monoStyle }}">2026 - Daftar lengkap menyusul.</p>
            </section>

            <x-catalog.tmpl-footer
                data-reveal="fade-up"
                brand-name="Sasana"
                variant="signoff"
                signoff="Bahan lokal. Musiman. Tidak dilebih-lebihkan."
                signature="Dirancang di Jakarta, dibuat untuk UMKM Indonesia"
                accent="var(--tmpl-accent)"
            />
        </main>

        <x-catalog.tmpl-whatsapp-fab template-name="Sasana" template-category="restaurant" />
    </div>
@endsection
