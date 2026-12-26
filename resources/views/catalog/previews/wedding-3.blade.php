@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/wedding-3.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/wedding-3.js'])
@endpush

@section('content')
    @php
        $links = [
            ['label' => 'Cerita', 'href' => '#cerita'],
            ['label' => 'Acara', 'href' => '#acara'],
            ['label' => 'Travel', 'href' => '#travel'],
            ['label' => 'Galeri', 'href' => '#galeri'],
            ['label' => 'RSVP', 'href' => '#rsvp'],
            ['label' => 'Amplop', 'href' => '#amplop'],
        ];

        $ceritaKami = [
            ['year' => '2020', 'location' => 'Yogyakarta', 'text' => 'Kedai kopi dekat Malioboro. Satu rekomendasi gudeg, satu jalan kaki ke Taman Sari. Ternyata satu penerbangan besok.'],
            ['year' => '2022', 'location' => 'Raja Ampat', 'text' => 'Snorkeling di Wayag, hujan deras di tengah laut. Pulang-pulang sudah tidak bisa kembali ke status teman.'],
            ['year' => '2024', 'location' => 'Labuan Bajo', 'text' => 'Sunrise di Pulau Padar. Dia bawa cincin yang sudah disimpan sejak Jakarta. Cuma satu pertanyaan.'],
            ['year' => '2026', 'location' => 'Bali', 'text' => 'Kami ingin kalian di sini. Di pantai yang sama, di bawah langit yang sama. Hari baik dengan orang-orang penting.'],
        ];

        $acara = [
            ['time' => '08:00', 'label' => 'Akad Nikah', 'location' => 'Pantai Melasti, Ungasan', 'note' => 'Di tepi pantai. Formal tapi santai.'],
            ['time' => '14:00', 'label' => 'Resepsi', 'location' => 'Villa Infinity, Uluwatu', 'note' => 'Makan siang, musik live.'],
            ['time' => '19:00', 'label' => 'Makan Malam', 'location' => 'Sundara Beach Club, Jimbaran', 'note' => 'Sunset dinner. Dress code: resort elegant.'],
        ];

        $travel = [
            ['icon' => 'i-lucide-plane', 'label' => 'Penerbangan', 'value' => 'Bali (DPS). Bandara ke hotel 25 menit.'],
            ['icon' => 'i-lucide-hotel', 'label' => 'Hotel', 'value' => 'The Edge Bali, Uluwatu. Kamar ditanggung.'],
            ['icon' => 'i-lucide-car', 'label' => 'Transportasi', 'value' => 'Shuttle bandara disediakan. Mobil operasional 3 hari.'],
            ['icon' => 'i-lucide-calendar', 'label' => 'Tanggal', 'value' => 'Check-in 13 Maret, check-out 16 Maret 2026.'],
        ];

        $galleryImages = [
            ['src' => '', 'alt' => 'Pantai Melasti dari atas tebing', 'caption' => 'Pantai Melasti, tempat akad'],
            ['src' => '', 'alt' => 'Sunrise di Pulau Padar, Labuan Bajo', 'caption' => 'Pulau Padar, 2024'],
            ['src' => '', 'alt' => 'Snorkeling di Wayag, Raja Ampat', 'caption' => 'Wayag, Raja Ampat, 2022'],
            ['src' => '', 'alt' => 'Jalan kaki di Taman Sari Yogyakarta', 'caption' => 'Taman Sari, Yogyakarta, 2020'],
            ['src' => '', 'alt' => 'Villa Infinity Uluwatu dari kolam', 'caption' => 'Villa Infinity, resepsi'],
            ['src' => '', 'alt' => 'Sunset di Sundara Beach Club', 'caption' => 'Sundara, makan malam'],
            ['src' => '', 'alt' => 'Kedai kopi tempat pertama ketemu', 'caption' => 'Kedai kopi, Malioboro'],
            ['src' => '', 'alt' => 'Cincin di atas pasir Labuan Bajo', 'caption' => 'Labuan Bajo, momen lamaran'],
        ];

        $banks = [
            ['id' => 'bca', 'name' => 'BCA', 'number' => '882-0456-789', 'holder' => 'Sarah Wijaya'],
            ['id' => 'mandiri', 'name' => 'Mandiri', 'number' => '123-0067-890-123', 'holder' => 'Kevin Hartono'],
            ['id' => 'bni', 'name' => 'BNI', 'number' => '034-567-8901', 'holder' => 'Sarah & Kevin'],
        ];

        $rsvpFields = [
            ['key' => 'name', 'label' => 'Nama lengkap', 'type' => 'text', 'placeholder' => 'Misal: Rina', 'required' => true],
            ['key' => 'party', 'label' => 'Jumlah tamu', 'type' => 'select', 'required' => true, 'options' => ['1 orang', '2 orang', '3 orang', '4+ orang']],
            ['key' => 'attendance', 'label' => 'Kehadiran', 'type' => 'select', 'required' => true, 'options' => ['Hadir di Bali', 'Hadir via live stream', 'Maaf, tidak bisa']],
            ['key' => 'message', 'label' => 'Pesan untuk kami', 'type' => 'textarea', 'placeholder' => 'Doa atau ucapan'],
        ];

        $weather = [
            'location' => 'Bali, Maret 2026',
            'temp' => '28-32°C',
            'condition' => 'Cerah berawan',
            'humidity' => '75-85%',
            'wind' => '10-15 km/jam',
        ];

        $marqueeItems = ['Sarah & Kevin', '14.03.2026', 'Bali', '14.03.2026', 'Pantai Melasti', '14.03.2026', 'Uluwatu, Bali', '14.03.2026'];

        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 400; line-height: 1.05; letter-spacing: -0.015em; font-style: italic;';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 400; line-height: 1.05; letter-spacing: -0.015em; font-style: italic;';
        $monoStyle = 'font-family: var(--tmpl-font-mono);';
    @endphp

    <div
        class="sk"
        data-preview-root="wedding-3"
        style="--tmpl-bg: oklch(96% 0.02 70); --tmpl-fg: oklch(22% 0.04 40); --tmpl-muted: oklch(45% 0.03 40); --tmpl-border: oklch(88% 0.03 70); --tmpl-surface: oklch(94% 0.02 70); --tmpl-surface-elevated: oklch(98% 0.02 70); --tmpl-accent: oklch(50% 0.14 40); --tmpl-accent-soft: oklch(92% 0.05 40); --tmpl-accent-fg: oklch(99% 0.01 70); --tmpl-bg-elevated: oklch(98% 0.02 70); --tmpl-font-display: 'Fraunces', 'Playfair Display', Georgia, serif; --tmpl-font-body: 'Inter', system-ui, sans-serif; --tmpl-font-mono: 'JetBrains Mono', monospace; --tmpl-h1: clamp(3rem, 7vw, 6.5rem); --tmpl-h2: clamp(2.25rem, 4.5vw, 3.5rem); --tmpl-body-size: clamp(0.95rem, 1vw, 1rem); --tmpl-body-line-height: 1.65; background: var(--tmpl-bg); color: var(--tmpl-fg); font-family: var(--tmpl-font-body); font-size: var(--tmpl-body-size); line-height: var(--tmpl-body-line-height);"
    >
        <a class="skip-link" href="#main">Lewat ke konten</a>

        <x-catalog.tmpl-navbar
            brand="Sarah & Kevin"
            wordmark="S & K"
            :links="$links"
            accent="var(--tmpl-accent)"
            variant="glass"
            :show-theme-toggle="false"
        />

        <x-catalog.tmpl-audio-toggle
            src="https://cdn.pixabay.com/audio/2022/05/27/audio_1808fbf07a.mp3"
            storage-key="wedding-3-audio"
            :volume="0.4"
            accent="#C4622A"
        />

        <div id="main">
            <section class="sk-hero" style="min-height: 100dvh; view-transition-name: hero-wedding-3;">
                <canvas class="sk-hero__wave" aria-hidden="true"></canvas>
                <div class="sk-hero__content">
                    <p class="sk-hero__opening" style="{{ $monoStyle }}">Bismillahirrahmanirrahim</p>
                    <p class="sk-hero__opening" style="{{ $monoStyle }}">Dengan izin Allah SWT</p>
                </div>
            </section>

            <section class="sk-names">
                <p class="sk-names__eyebrow" style="{{ $monoStyle }}">Insya Allah menikah</p>
                <h1 class="sk-names__h1 text-balance" style="{{ $h1Style }}">
                    <span class="sk-names__name">Sarah</span>
                    <span class="sk-names__amp">&amp;</span>
                    <span class="sk-names__name">Kevin</span>
                </h1>
                <p class="sk-names__date" style="{{ $monoStyle }}">Sabtu &middot; 14 &middot; Maret &middot; 2026</p>
                <p class="sk-names__loc" style="{{ $monoStyle }}">Bali, Indonesia</p>
            </section>

            <section class="sk-countdown">
                <x-catalog.tmpl-countdown target="2026-03-14T08:00:00+08:00" variant="blocks" label="Hari baik akan tiba dalam" />
            </section>

            <section id="cerita" class="sk-cerita">
                <p class="sk-eyebrow" style="{{ $monoStyle }}">Perjalanan Kami</p>
                <h2 class="sk-cerita__title text-balance" style="{{ $h2Style }}">Dari kedai kopi sampai sini</h2>
                <ol class="sk-cerita__list">
                    @foreach ($ceritaKami as $item)
                        <li class="sk-cerita__item">
                            <div class="sk-cerita__head">
                                <span class="sk-cerita__year" style="{{ $monoStyle }}">{{ $item['year'] }}</span>
                                <span class="sk-cerita__loc" style="{{ $monoStyle }}">{{ $item['location'] }}</span>
                            </div>
                            <p class="sk-cerita__text">{{ $item['text'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>

            <section id="acara" class="sk-acara">
                <p class="sk-eyebrow" style="{{ $monoStyle }}">Detail Acara</p>
                <h2 class="sk-acara__title text-balance" style="{{ $h2Style }}">Sabtu, 14 Maret 2026.</h2>
                <div class="sk-acara__list">
                    @foreach ($acara as $i => $event)
                        <article class="sk-acara__item">
                            <div class="sk-acara__time-block">
                                <p class="sk-acara__time" style="{{ $monoStyle }}">{{ $event['time'] }}</p>
                                <span class="sk-acara__num" style="{{ $monoStyle }}">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="sk-acara__info">
                                <h3 class="sk-acara__label" style="{{ $h2Style }}">{{ $event['label'] }}</h3>
                                <p class="sk-acara__location">{{ $event['location'] }}</p>
                                <p class="sk-acara__note">{{ $event['note'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <section id="travel" class="sk-travel">
                <p class="sk-eyebrow" style="{{ $monoStyle }}">Info Perjalanan</p>
                <h2 class="sk-travel__title text-balance" style="{{ $h2Style }}">Sebelum berangkat.</h2>

                <div class="sk-weather">
                    <div class="sk-weather__icon">
                        <x-catalog.tmpl-icon name="i-lucide-sun" class="sk-weather__sun" />
                        <x-catalog.tmpl-icon name="i-lucide-cloud" class="sk-weather__cloud" />
                    </div>
                    <div class="sk-weather__info">
                        <p class="sk-weather__loc" style="{{ $monoStyle }}">{{ $weather['location'] }}</p>
                        <p class="sk-weather__temp">{{ $weather['temp'] }}</p>
                        <p class="sk-weather__desc">{{ $weather['condition'] }}</p>
                        <p class="sk-weather__meta" style="{{ $monoStyle }}">Kelembapan {{ $weather['humidity'] }} &middot; Angin {{ $weather['wind'] }}</p>
                    </div>
                </div>

                <div class="sk-travel__grid" data-reveal="stagger-children">
                    @foreach ($travel as $item)
                        <article class="sk-travel__card">
                            <span class="sk-travel__icon">
                                <x-catalog.tmpl-icon :name="$item['icon']" class="w-5 h-5" />
                            </span>
                            <div>
                                <p class="sk-travel__label" style="{{ $monoStyle }}">{{ $item['label'] }}</p>
                                <p class="sk-travel__value">{{ $item['value'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <section id="galeri" class="sk-galeri">
                <p class="sk-eyebrow" style="{{ $monoStyle }}">Galeri</p>
                <h2 class="sk-galeri__title text-balance" style="{{ $h2Style }}">Tempat yang membawa kami ke sini.</h2>
                <div class="sk-galeri__grid" data-reveal="stagger-children">
                    @foreach ($galleryImages as $i => $image)
                        <button
                            type="button"
                            class="sk-galeri__item"
                            aria-label="{{ $image['alt'] }}"
                            data-lightbox-index="{{ $i }}"
                        >
                            <span class="sk-galeri__photo" aria-hidden="true">
                                <span class="sk-galeri__photo-label" style="{{ $monoStyle }}">Foto {{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            </span>
                            <p class="sk-galeri__caption">{{ $image['caption'] }}</p>
                        </button>
                    @endforeach
                </div>
            </section>

            <section id="rsvp" class="sk-rsvp">
                <p class="sk-eyebrow" style="{{ $monoStyle }}">Konfirmasi</p>
                <h2 class="sk-rsvp__title text-balance" style="{{ $h2Style }}">Bisa hadir di Bali?</h2>
                <p class="sk-rsvp__sub">Konfirmasi sebelum 1 Februari 2026.</p>
                <x-catalog.tmpl-form
                    :fields="$rsvpFields"
                    submit-label="Kirim Konfirmasi"
                    whatsapp-message-prefix="Halo Sarah & Kevin, saya konfirmasi kehadiran di Bali."
                    accent="#C4622A"
                    class="sk-rsvp__form"
                />
            </section>

            <section id="amplop" class="sk-amplop">
                <p class="sk-eyebrow" style="{{ $monoStyle }}">Amplop</p>
                <h2 class="sk-amplop__title text-balance" style="{{ $h2Style }}">Kehadiranmu sudah cukup.</h2>
                <p class="sk-amplop__sub">Kalau ingin mengirim kado, rekening berikut tersedia.</p>
                <ul class="sk-amplop__banks">
                    @foreach ($banks as $bank)
                        <li
                            class="sk-bank"
                            data-bank-id="{{ $bank['id'] }}"
                            data-bank-name="{{ $bank['name'] }}"
                            data-bank-number="{{ $bank['number'] }}"
                            data-bank-holder="{{ $bank['holder'] }}"
                        >
                            <header class="sk-bank__head">
                                <p class="sk-bank__name" style="{{ $monoStyle }}">{{ $bank['name'] }}</p>
                                <button
                                    type="button"
                                    class="sk-bank__copy"
                                    aria-label="Salin rekening {{ $bank['name'] }}"
                                    data-copy-bank
                                >
                                    <span data-bank-icon="copy" style="display: inline-flex;">
                                        <x-catalog.tmpl-icon name="i-lucide-copy" class="w-4 h-4" />
                                    </span>
                                    <span data-bank-icon="check" style="display: none;">
                                        <x-catalog.tmpl-icon name="i-lucide-check" class="w-4 h-4" />
                                    </span>
                                    <span data-bank-label style="{{ $monoStyle }}">Salin</span>
                                </button>
                            </header>
                            <p class="sk-bank__number" style="{{ $h1Style }}">{{ $bank['number'] }}</p>
                            <p class="sk-bank__holder" style="{{ $monoStyle }}">a.n. {{ $bank['holder'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="sk-actions">
                <div class="sk-actions__grid" data-reveal="stagger-children">
                    <div class="sk-action">
                        <p class="sk-eyebrow" style="{{ $monoStyle }}">Tambah ke kalender</p>
                        <p class="sk-action__sub">Simpan tanggalnya.</p>
                        <button type="button" class="sk-action__btn" data-download-ics>
                            <x-catalog.tmpl-icon name="i-lucide-calendar-plus" class="w-4 h-4" />
                            Download .ics
                        </button>
                    </div>
                    <div class="sk-action">
                        <p class="sk-eyebrow" style="{{ $monoStyle }}">Siaran langsung</p>
                        <p class="sk-action__sub">Tidak bisa ke Bali? Tonton dari mana saja.</p>
                        <button type="button" class="sk-action__btn" data-open-live-stream>
                            <x-catalog.tmpl-icon name="i-lucide-video" class="w-4 h-4" />
                            Minta link
                        </button>
                    </div>
                </div>
            </section>

            <section class="sk-signoff">
                <p class="sk-signoff__text text-balance" style="{{ $h1Style }}">
                    Bali. Pantai. Sunset.
                </p>
                <p class="sk-signoff__byline" style="{{ $monoStyle }}">Sarah &amp; Kevin &middot; 14.03.2026</p>
            </section>
        </div>

        <x-catalog.tmpl-footer
            data-reveal="fade-up"
            brand-name="Sarah & Kevin"
            :links="$links"
            variant="marquee"
            :marquee-items="$marqueeItems"
            signoff="Bali. Pantai. Sunset."
            accent="#C4622A"
        />

        <x-catalog.tmpl-whatsapp-fab template-name="Sarah & Kevin" template-category="wedding undangan" />

        <x-catalog.tmpl-lightbox :images="$galleryImages" title="Sarah & Kevin" />
    </div>
@endsection
