@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/wedding-1.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/wedding-1.js'])
@endpush

@section('content')
    @php
        $links = [
            ['label' => 'Cerita', 'href' => '#cerita'],
            ['label' => 'Acara', 'href' => '#acara'],
            ['label' => 'Galeri', 'href' => '#galeri'],
            ['label' => 'RSVP', 'href' => '#rsvp'],
            ['label' => 'Amplop', 'href' => '#amplop'],
        ];

        $loveStory = [
            ['year' => '2019', 'text' => 'Bertemu di pernikahan teman. Saling tidak kenal. Tapi kopi yang sama.'],
            ['year' => '2021', 'text' => 'Pindah ke Bandung. Ngekos di Cihampelas, nasi goreng tiap malam.'],
            ['year' => '2024', 'text' => 'Lamaran di Pantai Pandawa, Bali. Matahari terbenam. Hanya iya.'],
            ['year' => '2026', 'text' => 'Akad nikah. Resepsi. Dan seterusnya.'],
        ];

        $acara = [
            ['time' => '08:00', 'label' => 'Akad Nikah', 'location' => 'Masjid Al-Ikhlas, Bandung'],
            ['time' => '11:00', 'label' => 'Resepsi', 'location' => 'Gedung Sasana Budaya Ganesha, Bandung'],
            ['time' => '18:00', 'label' => 'Makan Malam', 'location' => 'Restoran Sunda Asri, Lembang'],
        ];

        $galleryImages = [
            ['src' => '', 'alt' => 'Foto prewedding di Kebon Raya Bogor', 'caption' => 'Prewedding di Kebon Raya Bogor, April 2025'],
            ['src' => '', 'alt' => 'Foto prewedding di Kawah Putih', 'caption' => 'Prewedding di Kawah Putih, Mei 2025'],
            ['src' => '', 'alt' => 'Foto prewedding di Kota Tua', 'caption' => 'Prewedding sore di Kota Tua, Juni 2025'],
            ['src' => '', 'alt' => 'Foto saat lamaran', 'caption' => 'Momen lamaran, Bali, Oktober 2024'],
            ['src' => '', 'alt' => 'Foto kopi pertama', 'caption' => 'Kopi pertama bersama, 2019'],
            ['src' => '', 'alt' => 'Foto ngekos Cihampelas', 'caption' => 'Ngekos Cihampelas, 2021'],
            ['src' => '', 'alt' => 'Foto ultah bersama', 'caption' => 'Ultah Anindya yang ke-25, 2023'],
            ['src' => '', 'alt' => 'Foto liburan Lembang', 'caption' => 'Liburan singkat ke Lembang, 2024'],
            ['src' => '', 'alt' => 'Foto family gathering', 'caption' => 'Family gathering, Surabaya, 2025'],
            ['src' => '', 'alt' => 'Foto terakhir sebelum hari H', 'caption' => 'Satu foto terakhir sebelum hari H'],
        ];

        $banks = [
            ['id' => 'bca', 'name' => 'BCA', 'number' => '123-456-7890', 'holder' => 'Anindya P. Sari'],
            ['id' => 'mandiri', 'name' => 'Mandiri', 'number' => '098-765-4321', 'holder' => 'Rama W. Pratama'],
            ['id' => 'bri', 'name' => 'BRI', 'number' => '456-789-0123', 'holder' => 'Anindya & Rama'],
        ];

        $rsvpFields = [
            ['key' => 'name', 'label' => 'Nama lengkap', 'type' => 'text', 'placeholder' => 'Misal: Putri', 'required' => true],
            ['key' => 'party', 'label' => 'Jumlah tamu', 'type' => 'select', 'required' => true, 'options' => ['1 orang', '2 orang', '3 orang', '4 orang', '5+ orang']],
            ['key' => 'attendance', 'label' => 'Kehadiran', 'type' => 'select', 'required' => true, 'options' => ['Insha Allah hadir', 'Maaf, tidak bisa hadir']],
            ['key' => 'ucapan', 'label' => 'Ucapan untuk kedua mempelai', 'type' => 'textarea', 'placeholder' => 'Doa dan ucapanmu untuk kami'],
        ];

        $marqueeItems = ['Anindya & Rama', '14.03.2026', 'Bandung', '14.03.2026', 'Sabtu', '14.03.2026', 'Bandung, Indonesia', '14.03.2026'];

        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 300; line-height: 1; letter-spacing: -0.01em; font-style: italic;';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 300; line-height: 1.05; letter-spacing: -0.01em; font-style: italic;';
        $monoStyle = 'font-family: var(--tmpl-font-mono);';
    @endphp

    <div
        class="ar"
        data-preview-root="wedding-1"
        style="--tmpl-bg: oklch(98% 0.01 50); --tmpl-fg: oklch(25% 0.04 30); --tmpl-muted: oklch(50% 0.03 30); --tmpl-border: oklch(90% 0.02 50); --tmpl-surface: oklch(96% 0.01 50); --tmpl-surface-elevated: oklch(99% 0.01 50); --tmpl-accent: oklch(45% 0.10 30); --tmpl-accent-soft: oklch(92% 0.05 30); --tmpl-accent-fg: oklch(99% 0.01 50); --tmpl-bg-elevated: oklch(99% 0.01 50); --tmpl-font-display: 'Cormorant Garamond', 'Playfair Display', Georgia, serif; --tmpl-font-body: 'Inter', system-ui, sans-serif; --tmpl-font-mono: 'JetBrains Mono', monospace; --tmpl-h1: clamp(3.5rem, 9vw, 8rem); --tmpl-h2: clamp(2.25rem, 4.5vw, 3.5rem); --tmpl-body-size: clamp(0.95rem, 1vw, 1rem); --tmpl-body-line-height: 1.7; background: var(--tmpl-bg); color: var(--tmpl-fg); font-family: var(--tmpl-font-body); font-size: var(--tmpl-body-size); line-height: var(--tmpl-body-line-height);"
    >
        <a class="skip-link" href="#main">Lewat ke konten</a>

        <x-catalog.tmpl-navbar
            brand="Anindya & Rama"
            wordmark="A & R"
            :links="$links"
            accent="var(--tmpl-accent)"
            variant="glass"
            :show-theme-toggle="false"
        />

        <x-catalog.tmpl-audio-toggle
            src="https://cdn.pixabay.com/audio/2022/05/27/audio_1808fbf07a.mp3"
            storage-key="wedding-1-audio"
            :volume="0.4"
            accent="#8B7355"
        />

        <div id="main">
            <section class="ar-hero" style="min-height: 100dvh; view-transition-name: hero-wedding-1;">
                <canvas class="ar-hero__dust" aria-hidden="true"></canvas>
                <div class="ar-hero__content">
                    <p class="ar-hero__opening" style="{{ $monoStyle }}">Bismillahirrahmanirrahim</p>
                    <h1 class="ar-hero__names text-balance" style="{{ $h1Style }}">
                        <span class="ar-hero__name">Anindya</span>
                        <span class="ar-hero__amp">&amp;</span>
                        <span class="ar-hero__name">Rama</span>
                    </h1>
                    <p class="ar-hero__date" style="{{ $monoStyle }}">Sabtu &middot; 14 Maret 2026 &middot; Bandung</p>
                    <div class="ar-hero__countdown">
                        <x-catalog.tmpl-countdown target="2026-03-14T08:00:00+07:00" variant="blocks" label="Pintu akad dibuka dalam" />
                    </div>
                </div>
            </section>

            <section id="cerita" class="ar-cerita">
                <p class="ar-eyebrow" style="{{ $monoStyle }}">Cerita Kami</p>
                <h2 class="ar-cerita__title text-balance" style="{{ $h1Style }}">Dari mana kami mulai.</h2>
                <ol class="ar-cerita__list">
                    @foreach ($loveStory as $item)
                        <li class="ar-cerita__item">
                            <span class="ar-cerita__year" style="{{ $monoStyle }}">{{ $item['year'] }}</span>
                            <p class="ar-cerita__text" style="{{ $h2Style }}">{{ $item['text'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>

            <section id="acara" class="ar-acara">
                <p class="ar-eyebrow" style="{{ $monoStyle }}">Detail Acara</p>
                <h2 class="ar-acara__title text-balance" style="{{ $h1Style }}">Sabtu, 14 Maret 2026.</h2>
                <div class="ar-acara__list">
                    @foreach ($acara as $i => $event)
                        <article class="ar-acara__item">
                            <p class="ar-acara__time" style="{{ $monoStyle }}">{{ $event['time'] }}</p>
                            <h3 class="ar-acara__label" style="{{ $h1Style }}">{{ $event['label'] }}</h3>
                            <p class="ar-acara__location">{{ $event['location'] }}</p>
                            <span class="ar-acara__num" style="{{ $monoStyle }}">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        </article>
                    @endforeach
                </div>
            </section>

            <section id="galeri" class="ar-galeri">
                <p class="ar-eyebrow" style="{{ $monoStyle }}">Galeri</p>
                <h2 class="ar-galeri__title text-balance" style="{{ $h1Style }}">Momen yang ingin kami ingat.</h2>
                <div class="ar-galeri__grid" data-reveal="stagger-children">
                    @foreach ($galleryImages as $i => $image)
                        <button
                            type="button"
                            class="ar-galeri__item"
                            aria-label="{{ $image['alt'] }}"
                            data-lightbox-index="{{ $i }}"
                        >
                            <span class="ar-galeri__photo" aria-hidden="true">
                                <span class="ar-galeri__photo-label" style="{{ $monoStyle }}">Foto {{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            </span>
                            <p class="ar-galeri__caption" style="{{ $h2Style }}">{{ $image['caption'] }}</p>
                        </button>
                    @endforeach
                </div>
            </section>

            <section id="rsvp" class="ar-rsvp">
                <p class="ar-eyebrow" style="{{ $monoStyle }}">Konfirmasi</p>
                <h2 class="ar-rsvp__title text-balance" style="{{ $h1Style }}">Bisa hadir?</h2>
                <p class="ar-rsvp__sub">Konfirmasi sebelum 28 Februari 2026.</p>
                <x-catalog.tmpl-form
                    :fields="$rsvpFields"
                    submit-label="Kirim Konfirmasi"
                    whatsapp-message-prefix="Halo, saya ingin konfirmasi kehadiran di pernikahan Anindya & Rama."
                    accent="#8B7355"
                    class="ar-rsvp__form"
                />
            </section>

            <section id="amplop" class="ar-amplop">
                <p class="ar-eyebrow" style="{{ $monoStyle }}">Amplop</p>
                <h2 class="ar-amplop__title text-balance" style="{{ $h1Style }}">Amplop Digital</h2>
                <p class="ar-amplop__sub">Jika ingin mengirim kado.</p>
                <ul class="ar-amplop__banks">
                    @foreach ($banks as $bank)
                        <li
                            class="ar-bank"
                            data-bank-id="{{ $bank['id'] }}"
                            data-bank-name="{{ $bank['name'] }}"
                            data-bank-number="{{ $bank['number'] }}"
                            data-bank-holder="{{ $bank['holder'] }}"
                        >
                            <header class="ar-bank__head">
                                <p class="ar-bank__name" style="{{ $monoStyle }}">{{ $bank['name'] }}</p>
                                <button
                                    type="button"
                                    class="ar-bank__copy"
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
                            <p class="ar-bank__number" style="{{ $h1Style }}">{{ $bank['number'] }}</p>
                            <p class="ar-bank__holder" style="{{ $monoStyle }}">a.n. {{ $bank['holder'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="ar-actions">
                <div class="ar-actions__grid" data-reveal="stagger-children">
                    <div class="ar-action">
                        <p class="ar-eyebrow" style="{{ $monoStyle }}">Kalender</p>
                        <button type="button" class="ar-action__btn" data-download-ics>
                            <x-catalog.tmpl-icon name="i-lucide-calendar-plus" class="w-4 h-4" />
                            Download .ics
                        </button>
                    </div>
                    <div class="ar-action">
                        <p class="ar-eyebrow" style="{{ $monoStyle }}">Siaran Langsung</p>
                        <button type="button" class="ar-action__btn" data-open-live-stream>
                            <x-catalog.tmpl-icon name="i-lucide-video" class="w-4 h-4" />
                            Buka link
                        </button>
                    </div>
                </div>
            </section>

            <section class="ar-signoff">
                <p class="ar-signoff__text text-balance" style="{{ $h1Style }}">
                    &ldquo;Sampai jumpa di hari kami.&rdquo;
                </p>
                <p class="ar-signoff__byline" style="{{ $monoStyle }}">Dengan cinta &middot; Anindya &amp; Rama</p>
            </section>
        </div>

        <x-catalog.tmpl-footer
            data-reveal="fade-up"
            brand-name="Anindya & Rama"
            :links="$links"
            variant="marquee"
            :marquee-items="$marqueeItems"
            signoff="Atas kehadiran dan doa restu Anda, kami ucapkan terima kasih."
            accent="#8B7355"
        />

        <x-catalog.tmpl-whatsapp-fab template-name="Anindya & Rama" template-category="wedding undangan" />

        <x-catalog.tmpl-lightbox :images="$galleryImages" title="Anindya & Rama" />
    </div>
@endsection
