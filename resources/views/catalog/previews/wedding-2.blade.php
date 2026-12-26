@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/wedding-2.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/wedding-2.js'])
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

        $ceritaKami = [
            ['year' => '2018', 'text' => 'Ketemu di kampus. Kursi kosong tinggal satu.'],
            ['year' => '2020', 'text' => 'Lulus bareng di tengah pandemi. Wisuda online.'],
            ['year' => '2023', 'text' => 'Pindah ke Jakarta. Makan siang selalu bareng.'],
            ['year' => '2025', 'text' => 'Dia melamar di Danau Toba, pagi hari. Tanpa cincin. Hanya iya.'],
        ];

        $acara = [
            ['time' => '09:00', 'label' => 'Akad Nikah', 'location' => 'Masjid Raya Al-Azhar, Jakarta Selatan'],
            ['time' => '12:00', 'label' => 'Resepsi', 'location' => 'Ballroom Hotel Mulia Senayan, Jakarta'],
            ['time' => '19:00', 'label' => 'Makan Malam', 'location' => 'SKYE Bar & Restaurant, BCA Tower, Jakarta'],
        ];

        $galleryImages = [
            ['src' => '', 'alt' => 'Foto prewedding di Danau Toba', 'caption' => 'Danau Toba, pagi hari, 2025'],
            ['src' => '', 'alt' => 'Foto prewedding di Kota Tua Jakarta', 'caption' => 'Kota Tua, sore hari, 2025'],
            ['src' => '', 'alt' => 'Foto prewedding di Kebun Raya Bogor', 'caption' => 'Kebun Raya Bogor, musim hujan, 2024'],
            ['src' => '', 'alt' => 'Foto lamaran di Danau Toba', 'caption' => 'Momen lamaran, Danau Toba, 2025'],
            ['src' => '', 'alt' => 'Foto pertama kali ketemu', 'caption' => 'Kelas statistik, 2018'],
            ['src' => '', 'alt' => 'Foto wisuda online', 'caption' => 'Wisuda online, 2020'],
            ['src' => '', 'alt' => 'Foto makan siang bareng', 'caption' => 'Makan siang di Senayan, 2024'],
            ['src' => '', 'alt' => 'Foto liburan Bali', 'caption' => 'Liburan pertama ke Bali, 2023'],
        ];

        $banks = [
            ['id' => 'bni', 'name' => 'BNI', 'number' => '012-345-6789', 'holder' => 'Dita A. Putri'],
            ['id' => 'bca', 'name' => 'BCA', 'number' => '987-654-3210', 'holder' => 'Budi S. Prasetyo'],
            ['id' => 'mandiri', 'name' => 'Mandiri', 'number' => '555-666-7778', 'holder' => 'Dita & Budi'],
        ];

        $rsvpFields = [
            ['key' => 'name', 'label' => 'Nama lengkap', 'type' => 'text', 'placeholder' => 'Misal: Sari', 'required' => true],
            ['key' => 'party', 'label' => 'Jumlah tamu', 'type' => 'select', 'required' => true, 'options' => ['1 orang', '2 orang', '3 orang', '4 orang', '5+ orang']],
            ['key' => 'attendance', 'label' => 'Kehadiran', 'type' => 'select', 'required' => true, 'options' => ['Insha Allah hadir', 'Maaf, tidak bisa hadir']],
            ['key' => 'ucapan', 'label' => 'Ucapan untuk kedua mempelai', 'type' => 'textarea', 'placeholder' => 'Doa dan ucapanmu untuk kami'],
        ];

        $marqueeItems = ['Dita & Budi', '20.06.2026', 'Jakarta', '20.06.2026', 'Sabtu', '20.06.2026', 'Jakarta, Indonesia', '20.06.2026'];

        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 300; line-height: 1; letter-spacing: -0.02em; font-style: italic;';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 300; line-height: 1.05; letter-spacing: -0.02em; font-style: italic;';
        $monoStyle = 'font-family: var(--tmpl-font-mono);';
    @endphp

    <div
        class="db"
        data-preview-root="wedding-2"
        style="--tmpl-bg: oklch(99% 0.005 250); --tmpl-fg: oklch(15% 0.02 250); --tmpl-muted: oklch(45% 0.01 250); --tmpl-border: oklch(92% 0.005 250); --tmpl-surface: oklch(98% 0.005 250); --tmpl-surface-elevated: oklch(99% 0.005 250); --tmpl-accent: oklch(45% 0.10 250); --tmpl-accent-soft: oklch(92% 0.04 250); --tmpl-accent-fg: oklch(99% 0.005 250); --tmpl-bg-elevated: oklch(99% 0.005 250); --tmpl-font-display: 'Fraunces', 'Playfair Display', Georgia, serif; --tmpl-font-body: 'Inter', system-ui, sans-serif; --tmpl-font-mono: 'JetBrains Mono', monospace; --tmpl-h1: clamp(3rem, 7.5vw, 6.5rem); --tmpl-h2: clamp(2.25rem, 4.5vw, 3.5rem); --tmpl-body-size: clamp(0.95rem, 1vw, 1rem); --tmpl-body-line-height: 1.7; background: var(--tmpl-bg); color: var(--tmpl-fg); font-family: var(--tmpl-font-body); font-size: var(--tmpl-body-size); line-height: var(--tmpl-body-line-height);"
    >
        <a class="skip-link" href="#main">Lewat ke konten</a>

        <x-catalog.tmpl-navbar
            brand="Dita & Budi"
            wordmark="D & B"
            :links="$links"
            accent="var(--tmpl-accent)"
            variant="glass"
            :show-theme-toggle="false"
        />

        <x-catalog.tmpl-audio-toggle
            src="https://cdn.pixabay.com/audio/2022/05/27/audio_1808fbf07a.mp3"
            storage-key="wedding-2-audio"
            :volume="0.4"
            accent="#0A0A0A"
        />

        <div id="main">
            <section class="db-hero" style="min-height: 100dvh; view-transition-name: hero-wedding-2;">
                <canvas class="db-hero__torus" aria-hidden="true"></canvas>
                <div class="db-hero__content">
                    <p class="db-hero__opening" style="{{ $monoStyle }}">Bismillahirrahmanirrahim &middot; Assalamualaikum Warahmatullahi Wabarakatuh</p>
                    <h1 class="db-hero__names text-balance" style="{{ $h1Style }}">
                        <span class="db-hero__name">Dita</span>
                        <span class="db-hero__amp">&amp;</span>
                        <span class="db-hero__name">Budi</span>
                    </h1>
                    <p class="db-hero__date" style="{{ $monoStyle }}">Sabtu &middot; 20 &middot; Juni &middot; 2026</p>
                    <p class="db-hero__city" style="{{ $monoStyle }}">Jakarta, Indonesia</p>
                    <div class="db-hero__countdown">
                        <x-catalog.tmpl-countdown target="2026-06-20T09:00:00+07:00" variant="blocks" label="Pintu akad dibuka dalam" />
                    </div>
                </div>
            </section>

            <section id="cerita" class="db-cerita">
                <p class="db-eyebrow db-eyebrow--left" style="{{ $monoStyle }}">Tentang</p>
                <h2 class="db-cerita__title text-balance" style="{{ $h1Style }}">Tempat kami mulai.</h2>
                <ol class="db-cerita__list">
                    @foreach ($ceritaKami as $item)
                        <li class="db-cerita__item">
                            <span class="db-cerita__year" style="{{ $monoStyle }}">{{ $item['year'] }}</span>
                            <p class="db-cerita__text" style="{{ $monoStyle }}">{{ $item['text'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>

            <section id="acara" class="db-acara">
                <p class="db-eyebrow db-eyebrow--left" style="{{ $monoStyle }}">Acara</p>
                <h2 class="db-acara__title text-balance" style="{{ $h1Style }}">Sabtu, 20 Juni 2026.</h2>
                <div class="db-acara__list">
                    @foreach ($acara as $i => $event)
                        <article class="db-acara__item">
                            <p class="db-acara__time" style="{{ $monoStyle }}">{{ $event['time'] }}</p>
                            <h3 class="db-acara__label" style="{{ $h1Style }}">{{ $event['label'] }}</h3>
                            <p class="db-acara__location">{{ $event['location'] }}</p>
                            <span class="db-acara__num" style="{{ $monoStyle }}">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        </article>
                    @endforeach
                </div>
            </section>

            <section id="galeri" class="db-galeri">
                <p class="db-eyebrow" style="{{ $monoStyle }}">Galeri</p>
                <h2 class="db-galeri__title text-balance" style="{{ $h1Style }}">Momen kami.</h2>
                <div class="db-galeri__grid" data-reveal="stagger-children">
                    @foreach ($galleryImages as $i => $image)
                        <button
                            type="button"
                            class="db-galeri__item"
                            aria-label="{{ $image['alt'] }}"
                            data-lightbox-index="{{ $i }}"
                        >
                            <span class="db-galeri__photo" aria-hidden="true">
                                <span class="db-galeri__photo-label" style="{{ $monoStyle }}">Foto {{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            </span>
                            <p class="db-galeri__caption" style="{{ $h2Style }}">{{ $image['caption'] }}</p>
                        </button>
                    @endforeach
                </div>
            </section>

            <section id="rsvp" class="db-rsvp">
                <p class="db-eyebrow" style="{{ $monoStyle }}">Konfirmasi</p>
                <h2 class="db-rsvp__title text-balance" style="{{ $h1Style }}">Bisa hadir?</h2>
                <p class="db-rsvp__sub">Mohon konfirmasi sebelum 6 Juni 2026.</p>
                <x-catalog.tmpl-form
                    :fields="$rsvpFields"
                    submit-label="Kirim Konfirmasi"
                    whatsapp-message-prefix="Halo, saya ingin konfirmasi kehadiran di pernikahan Dita & Budi."
                    accent="#0A0A0A"
                    class="db-rsvp__form"
                />
            </section>

            <section id="amplop" class="db-amplop">
                <p class="db-eyebrow" style="{{ $monoStyle }}">Amplop</p>
                <h2 class="db-amplop__title text-balance" style="{{ $h1Style }}">Kehadiran Anda sudah lebih dari cukup.</h2>
                <p class="db-amplop__sub">Jika ingin mengirim kado, kami menyediakan rekening berikut.</p>
                <ul class="db-amplop__banks">
                    @foreach ($banks as $bank)
                        <li
                            class="db-bank"
                            data-bank-id="{{ $bank['id'] }}"
                            data-bank-name="{{ $bank['name'] }}"
                            data-bank-number="{{ $bank['number'] }}"
                            data-bank-holder="{{ $bank['holder'] }}"
                        >
                            <header class="db-bank__head">
                                <p class="db-bank__name" style="{{ $monoStyle }}">{{ $bank['name'] }}</p>
                                <button
                                    type="button"
                                    class="db-bank__copy"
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
                            <p class="db-bank__number" style="{{ $h1Style }}">{{ $bank['number'] }}</p>
                            <p class="db-bank__holder" style="{{ $monoStyle }}">a.n. {{ $bank['holder'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="db-actions">
                <div class="db-actions__grid" data-reveal="stagger-children">
                    <div class="db-action">
                        <p class="db-eyebrow" style="{{ $monoStyle }}">Kalender</p>
                        <p class="db-action__sub">Simpan tanggal acaranya.</p>
                        <button type="button" class="db-action__btn" data-download-ics>
                            <x-catalog.tmpl-icon name="i-lucide-calendar-plus" class="w-4 h-4" />
                            Download .ics
                        </button>
                    </div>
                    <div class="db-action">
                        <p class="db-eyebrow" style="{{ $monoStyle }}">Siaran langsung</p>
                        <p class="db-action__sub">Akad dan resepsi via YouTube. Link dikirim H-1.</p>
                        <button type="button" class="db-action__btn" data-open-live-stream>
                            <x-catalog.tmpl-icon name="i-lucide-video" class="w-4 h-4" />
                            Buka link
                        </button>
                    </div>
                </div>
            </section>

            <section class="db-signoff">
                <p class="db-signoff__text text-balance" style="{{ $h1Style }}">
                    &ldquo;Sampai jumpa di hari yang kami tunggu.&rdquo;
                </p>
                <p class="db-signoff__byline" style="{{ $monoStyle }}">Dengan cinta &middot; Dita &amp; Budi</p>
            </section>
        </div>

        <x-catalog.tmpl-footer
            data-reveal="fade-up"
            brand-name="Dita & Budi"
            :links="$links"
            variant="marquee"
            :marquee-items="$marqueeItems"
            signoff="Atas kehadiran dan doa restu Anda, kami ucapkan terima kasih."
            accent="#0A0A0A"
        />

        <x-catalog.tmpl-whatsapp-fab template-name="Dita & Budi" template-category="wedding undangan" />

        <x-catalog.tmpl-lightbox :images="$galleryImages" title="Dita & Budi" />
    </div>
@endsection
