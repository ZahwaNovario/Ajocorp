@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/event-2.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/event-2.js'])
@endpush

@section('content')
    @php
        $nights = [
            ['label' => 'Jumat', 'date' => '7 Agustus', 'short' => 'Jumat 7/8'],
            ['label' => 'Sabtu', 'date' => '8 Agustus', 'short' => 'Sabtu 8/8'],
            ['label' => 'Minggu', 'date' => '9 Agustus', 'short' => 'Minggu 9/8'],
        ];

        $stages = ['Panggung Utama', 'Panggung Kecil', 'DJ Booth', 'Akustik'];

        $stageShort = [
            'Panggung Utama' => 'PU',
            'Panggung Kecil' => 'PK',
            'DJ Booth' => 'DJ',
            'Akustik' => 'AK',
        ];

        $stageDesc = [
            'Panggung Utama' => '4.500 kapasitas. Headliner.',
            'Panggung Kecil' => '2.000 kapasitas. Indie & emerging.',
            'DJ Booth' => '1.200 kapasitas. Electronic & dance.',
            'Akustik' => '800 kapasitas. Intimate & akustik.',
        ];

        $acts = [
            ['id' => 1, 'name' => 'Sal Priadi', 'genre' => 'Singer-songwriter', 'stage' => 'Panggung Utama', 'stageShort' => 'PU', 'night' => 0, 'time' => '21:30', 'isHeadliner' => true],
            ['id' => 2, 'name' => '.Feast', 'genre' => 'Post-punk / Rock', 'stage' => 'Panggung Utama', 'stageShort' => 'PU', 'night' => 1, 'time' => '22:00', 'isHeadliner' => true],
            ['id' => 3, 'name' => 'Hindia', 'genre' => 'Indie pop / R&B', 'stage' => 'Panggung Utama', 'stageShort' => 'PU', 'night' => 2, 'time' => '21:00', 'isHeadliner' => true],
            ['id' => 4, 'name' => 'Nadin Amizah', 'genre' => 'Indie folk', 'stage' => 'Panggung Kecil', 'stageShort' => 'PK', 'night' => 0, 'time' => '19:30', 'isHeadliner' => false],
            ['id' => 5, 'name' => 'Barasuara', 'genre' => 'Post-rock / Math rock', 'stage' => 'Panggung Utama', 'stageShort' => 'PU', 'night' => 0, 'time' => '19:00', 'isHeadliner' => false],
            ['id' => 6, 'name' => 'Pamungkas', 'genre' => 'Indie pop', 'stage' => 'Panggung Kecil', 'stageShort' => 'PK', 'night' => 1, 'time' => '20:00', 'isHeadliner' => false],
            ['id' => 7, 'name' => 'Fourtwnty', 'genre' => 'Folk / Reggae', 'stage' => 'Panggung Utama', 'stageShort' => 'PU', 'night' => 1, 'time' => '19:00', 'isHeadliner' => false],
            ['id' => 8, 'name' => 'Tulus', 'genre' => 'Pop / Jazz', 'stage' => 'Panggung Utama', 'stageShort' => 'PU', 'night' => 2, 'time' => '22:30', 'isHeadliner' => true],
            ['id' => 9, 'name' => 'Reality Club', 'genre' => 'Indie rock', 'stage' => 'Panggung Kecil', 'stageShort' => 'PK', 'night' => 0, 'time' => '20:30', 'isHeadliner' => false],
            ['id' => 10, 'name' => 'Danilla', 'genre' => 'Jazz / Pop', 'stage' => 'Akustik', 'stageShort' => 'AK', 'night' => 1, 'time' => '18:30', 'isHeadliner' => false],
            ['id' => 11, 'name' => 'Burgerkill', 'genre' => 'Metalcore', 'stage' => 'Panggung Utama', 'stageShort' => 'PU', 'night' => 2, 'time' => '19:30', 'isHeadliner' => false],
            ['id' => 12, 'name' => 'Ardhito Pramono', 'genre' => 'Jazz / Pop', 'stage' => 'Akustik', 'stageShort' => 'AK', 'night' => 0, 'time' => '18:00', 'isHeadliner' => false],
            ['id' => 13, 'name' => 'Diskoria', 'genre' => 'Disco / Funk', 'stage' => 'DJ Booth', 'stageShort' => 'DJ', 'night' => 1, 'time' => '23:00', 'isHeadliner' => false],
            ['id' => 14, 'name' => 'HMGNC', 'genre' => 'Synthpop / Electronic', 'stage' => 'DJ Booth', 'stageShort' => 'DJ', 'night' => 0, 'time' => '23:30', 'isHeadliner' => false],
            ['id' => 15, 'name' => 'Nosstress', 'genre' => 'Folk / Comedy', 'stage' => 'Akustik', 'stageShort' => 'AK', 'night' => 2, 'time' => '18:00', 'isHeadliner' => false],
            ['id' => 16, 'name' => 'Stand Here Alone', 'genre' => 'Pop punk', 'stage' => 'Panggung Kecil', 'stageShort' => 'PK', 'night' => 2, 'time' => '20:00', 'isHeadliner' => false],
        ];

        $lineupByNight = [];
        foreach ($nights as $ni => $night) {
            $list = array_values(array_filter($acts, static fn (array $a): bool => $a['night'] === $ni));
            usort($list, static function (array $a, array $b): int {
                if ($a['isHeadliner'] !== $b['isHeadliner']) {
                    return $a['isHeadliner'] ? -1 : 1;
                }

                return strcmp($a['time'], $b['time']);
            });
            $lineupByNight[$ni] = $list;
        }

        $timeSlots = ['18:00', '19:30', '21:00', '22:30'];
        $scheduleByNight = [];
        foreach ($nights as $ni => $night) {
            $rows = [];
            foreach ($timeSlots as $time) {
                $cells = [];
                foreach ($stages as $stage) {
                    $act = null;
                    foreach ($acts as $candidate) {
                        if ($candidate['night'] === $ni && $candidate['stage'] === $stage && $candidate['time'] === $time) {
                            $act = $candidate;
                            break;
                        }
                    }
                    $cells[] = $act;
                }
                $rows[] = ['time' => $time, 'cells' => $cells];
            }
            $scheduleByNight[$ni] = $rows;
        }

        $tiers = [
            [
                'id' => 'earlybird', 'name' => 'Early Bird', 'price' => 'Rp 350.000',
                'desc' => 'Akses 1 hari.',
                'perks' => ['1 hari semua panggung', 'Gelang festival', 'Peta digital'],
                'remaining' => 420, 'tag' => 'Hampir habis',
            ],
            [
                'id' => 'regular', 'name' => 'Regular', 'price' => 'Rp 750.000',
                'desc' => 'Pass 3 hari. Semua panggung.',
                'perks' => ['3 hari semua panggung', 'Gelang festival', 'Peta digital', 'Food court'],
                'remaining' => 1800, 'tag' => null,
            ],
            [
                'id' => 'vip', 'name' => 'VIP', 'price' => 'Rp 2.500.000',
                'desc' => 'Area depan panggung + fast-track.',
                'perks' => ['Semua Regular', 'VIP viewing area', 'Fast-track entry', 'Merch eksklusif', 'Lounge ber-AC'],
                'remaining' => 340, 'tag' => 'Favorit',
            ],
            [
                'id' => 'backstage', 'name' => 'Backstage', 'price' => 'Rp 5.000.000',
                'desc' => 'Meet & greet. Tur backstage.',
                'perks' => ['Semua VIP', 'Meet & greet artis', 'Tur backstage', 'F&B sepuasnya', 'Poster signed'],
                'remaining' => 50, 'tag' => 'Sangat terbatas',
            ],
        ];

        $faqs = [
            ['q' => 'Tiket bisa dipindahtangankan?', 'a' => 'Bisa. Transfer via dashboard pembelian maksimal 3 hari sebelum acara. Nama harus sesuai KTP.'],
            ['q' => 'Anak di bawah umur?', 'a' => 'Di bawah 12 tahun wajib didampingi orang tua. Di bawah 5 tahun gratis. 12-17 tahun wajib tiket + surat izin.'],
            ['q' => 'Parkir?', 'a' => 'Motor Rp 15.000, mobil Rp 30.000/hari. Shuttle tersedia dari Kuta & Seminyak.'],
            ['q' => 'Boleh bawa kamera?', 'a' => 'Pocket & HP boleh. DSLR/mirrorless butuh akreditasi media. GoPro boleh.'],
            ['q' => 'Kalau hujan?', 'a' => 'Tetap jalan. Semua panggung beratap. Jas hujan boleh, payung dilarang.'],
            ['q' => 'Makanan halal?', 'a' => 'Semua vendor wajib halal atau non-babi. Ada area vegetarian & vegan.'],
        ];

        $sponsors = [
            'platinum' => ['Bintang', 'Gojek'],
            'gold' => ['Tokopedia', 'Wardah', 'Dunlop Audio'],
            'silver' => ['Shopee', 'DANA', 'Pioneer DJ'],
        ];

        $waUrl = 'https://wa.me/6285188627365?text=' . rawurlencode('Halo, saya mau tanya soal NadaFest 2026.');

        $navLinks = [
            ['label' => 'Lineup', 'href' => '#lineup'],
            ['label' => 'Jadwal', 'href' => '#jadwal'],
            ['label' => 'Tiket', 'href' => '#tiket'],
            ['label' => 'Venue', 'href' => '#venue'],
            ['label' => 'FAQ', 'href' => '#faq'],
        ];
    @endphp

    <div
        class="min-h-screen antialiased selection:bg-[var(--tmpl-accent)] selection:text-white"
        data-preview-root="event-2"
        style="--tmpl-bg: oklch(8% 0.01 320); --tmpl-fg: oklch(98% 0.005 320); --tmpl-muted: oklch(70% 0.01 320); --tmpl-border: oklch(20% 0.02 320); --tmpl-surface: oklch(14% 0.02 320); --tmpl-surface-elevated: oklch(18% 0.02 320); --tmpl-accent: oklch(68% 0.28 350); --tmpl-accent-soft: oklch(30% 0.18 350); --tmpl-accent-fg: oklch(10% 0.01 320); --tmpl-bg-elevated: oklch(18% 0.02 320); --tmpl-font-display: 'Anton', 'Bebas Neue', system-ui, sans-serif; --tmpl-font-body: 'Inter', system-ui, sans-serif; --tmpl-font-mono: 'Space Mono', monospace; --tmpl-h1: clamp(3.5rem, 10vw, 8.5rem); --tmpl-h2: clamp(2.5rem, 5vw, 4rem); --tmpl-body-size: clamp(0.95rem, 1.05vw, 1rem); --tmpl-body-line-height: 1.5; background: oklch(8% 0.01 320); color: oklch(98% 0.005 320); font-family: 'Inter', system-ui, sans-serif; font-size: clamp(0.95rem, 1.05vw, 1rem); line-height: 1.5;"
    >
        <x-catalog.tmpl-navbar
            brand="NadaFest"
            :links="$navLinks"
            accent="#FF3E66"
            variant="glass"
            force-mode="dark"
            :show-whatsapp-cta="true"
            whatsapp-message="Halo, saya mau tanya soal NadaFest 2026."
        />

        <!-- SECTION 1 - HERO + 3D -->
        <section id="top" class="relative min-h-[100dvh] flex items-center overflow-hidden">
            <x-catalog.tmpl-experience-canvas
                preset="shader-portal"
                accent="#FF3E66"
                intensity="immersive"
                label="NadaFest audio-reactive icosahedron"
                class="absolute inset-0 z-0 opacity-40"
            />
            <div class="absolute inset-0 z-[1] pointer-events-none" style="background: linear-gradient(to bottom, transparent 30%, var(--tmpl-bg) 95%);" />

            <div class="relative z-10 w-full max-w-6xl mx-auto px-6 py-28 text-center">
                <!-- Skeleton -->
                <div data-hero-skeleton>
                    <div class="h-4 w-56 bg-white/10 rounded mb-6 mx-auto animate-pulse"></div>
                    <div class="h-24 w-full bg-white/10 rounded mb-8 animate-pulse"></div>
                    <div class="h-5 w-2/3 bg-white/10 rounded mb-10 mx-auto animate-pulse"></div>
                    <div class="h-14 w-56 bg-white/10 rounded-full mx-auto animate-pulse"></div>
                </div>

                <div data-hero-content hidden>
                    <p class="text-[11px] tracking-[0.35em] uppercase mb-6" style="color: var(--tmpl-muted); font-family: var(--tmpl-font-mono);">
                        GWK Cultural Park, Bali &middot; 7&ndash;9 Agustus 2026
                    </p>

                    <h1 class="nad-h1 mb-4">
                        <span style="background: linear-gradient(135deg, oklch(70% 0.25 25), oklch(68% 0.28 350), oklch(60% 0.30 305)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                            NadaFest
                        </span>
                    </h1>
                    <p class="text-xl md:text-2xl font-light tracking-tight mb-2" style="color: var(--tmpl-fg); font-family: var(--tmpl-font-display);">
                        The Sound of the Archipelago
                    </p>
                    <p class="text-sm mb-10 max-w-md mx-auto leading-relaxed italic" style="color: var(--tmpl-muted);">
                        Musik yang tidak bisa dideskripsikan.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-10">
                        <a
                            href="#tiket"
                            class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full text-sm font-semibold text-white transition-all hover:scale-[1.03] active:scale-[0.98]"
                            style="background: var(--tmpl-accent);"
                        >
                            Beli Tiket - Rp 750.000
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                        </a>
                        <a
                            href="#lineup"
                            class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full text-sm font-medium border transition-colors"
                            style="border-color: color-mix(in srgb, currentColor 20%, transparent); color: var(--tmpl-fg);"
                        >
                            Lihat Lineup
                        </a>
                    </div>

                    <div class="flex items-end justify-center gap-3" style="font-family: var(--tmpl-font-mono);">
                        <div class="flex flex-col items-center min-w-[3.5rem] px-3 py-2 rounded-lg" style="background: color-mix(in srgb, var(--tmpl-fg) 6%, transparent); border: 1px solid color-mix(in srgb, var(--tmpl-fg) 10%, transparent);">
                            <span class="text-2xl font-bold tabular-nums" style="color: var(--tmpl-fg);" data-cd="d">00</span>
                            <span class="text-[9px] tracking-[0.2em] uppercase mt-0.5" style="color: var(--tmpl-muted);">hari</span>
                        </div>
                        <span class="text-xl font-bold mb-2 opacity-30">:</span>
                        <div class="flex flex-col items-center min-w-[3.5rem] px-3 py-2 rounded-lg" style="background: color-mix(in srgb, var(--tmpl-fg) 6%, transparent); border: 1px solid color-mix(in srgb, var(--tmpl-fg) 10%, transparent);">
                            <span class="text-2xl font-bold tabular-nums" style="color: var(--tmpl-fg);" data-cd="h">00</span>
                            <span class="text-[9px] tracking-[0.2em] uppercase mt-0.5" style="color: var(--tmpl-muted);">jam</span>
                        </div>
                        <span class="text-xl font-bold mb-2 opacity-30">:</span>
                        <div class="flex flex-col items-center min-w-[3.5rem] px-3 py-2 rounded-lg" style="background: color-mix(in srgb, var(--tmpl-fg) 6%, transparent); border: 1px solid color-mix(in srgb, var(--tmpl-fg) 10%, transparent);">
                            <span class="text-2xl font-bold tabular-nums" style="color: var(--tmpl-fg);" data-cd="m">00</span>
                            <span class="text-[9px] tracking-[0.2em] uppercase mt-0.5" style="color: var(--tmpl-muted);">menit</span>
                        </div>
                        <span class="text-xl font-bold mb-2 opacity-30">:</span>
                        <div class="flex flex-col items-center min-w-[3.5rem] px-3 py-2 rounded-lg" style="background: color-mix(in srgb, var(--tmpl-fg) 6%, transparent); border: 1px solid color-mix(in srgb, var(--tmpl-fg) 10%, transparent);">
                            <span class="text-2xl font-bold tabular-nums" style="color: var(--tmpl-fg);" data-cd="s">00</span>
                            <span class="text-[9px] tracking-[0.2em] uppercase mt-0.5" style="color: var(--tmpl-muted);">detik</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Marquee band -->
        <x-catalog.tmpl-marquee
            :items="['NadaFest 2026', 'GWK Cultural Park', 'Bali', '7-9 Agustus', '4 Panggung', '16 Artis', '3 Malam']"
            separator="•"
            speed="slow"
            accent="#FF3E66"
            class="py-4 border-y"
            style="border-color: color-mix(in srgb, var(--tmpl-fg) 8%, transparent);"
        />

        <!-- SECTION 2 - LINEUP -->
        <section id="lineup" class="py-24 md:py-32 border-t" style="border-color: color-mix(in srgb, var(--tmpl-fg) 8%, transparent);">
            <div class="max-w-6xl mx-auto px-6">
                <p class="text-[11px] tracking-[0.35em] uppercase mb-3" style="color: var(--tmpl-muted); font-family: var(--tmpl-font-mono);">Lineup</p>
                <h2 class="nad-h2 mb-4">Siapa yang main.</h2>
                <p class="text-sm mb-10 max-w-md" style="color: var(--tmpl-muted);">
                    16 artis. Folk ke metalcore. Singer-songwriter ke DJ.
                </p>

                <div class="flex gap-2 mb-10">
                    @foreach ($nights as $i => $night)
                        <button
                            type="button"
                            class="nad-night-pill px-5 py-2.5 rounded-full text-sm font-semibold transition-all"
                            data-night-tab="{{ $i }}"
                            aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                        >
                            {{ $night['label'] }} {{ $night['date'] }}
                        </button>
                    @endforeach
                </div>

                <div class="border-t" style="border-color: color-mix(in srgb, var(--tmpl-fg) 10%, transparent);">
                    @foreach ($lineupByNight as $ni => $lineup)
                        <div data-night-list="{{ $ni }}" @if ($ni !== 0) hidden @endif>
                            @foreach ($lineup as $act)
                                <div
                                    class="nad-act group grid grid-cols-[1fr_auto_auto] md:grid-cols-[1fr_140px_80px_80px] gap-4 md:gap-6 items-center py-5 border-b transition-colors cursor-pointer -mx-2 px-2 rounded-lg"
                                    style="border-color: color-mix(in srgb, var(--tmpl-fg) 8%, transparent);"
                                >
                                    <div>
                                        <p
                                            class="text-lg md:text-xl font-bold transition-colors group-hover:text-[var(--tmpl-accent)]"
                                            style="color: {{ $act['isHeadliner'] ? 'var(--tmpl-accent)' : 'var(--tmpl-fg)' }};"
                                        >
                                            {{ $act['name'] }}
                                            @if ($act['isHeadliner'])
                                                <span class="ml-2 text-[10px] tracking-[0.15em] uppercase px-2 py-0.5 rounded-full font-semibold" style="background: var(--tmpl-accent); color: #fff;">Headliner</span>
                                            @endif
                                        </p>
                                        <p class="text-xs mt-0.5" style="color: var(--tmpl-muted);">{{ $act['genre'] }}</p>
                                    </div>
                                    <p class="hidden md:block text-[11px] tracking-[0.15em] uppercase text-right" style="color: var(--tmpl-muted); font-family: var(--tmpl-font-mono);">
                                        {{ $act['stage'] }}
                                    </p>
                                    <p class="text-[11px] tracking-[0.1em] uppercase text-right" style="color: var(--tmpl-muted); font-family: var(--tmpl-font-mono);">
                                        {{ $act['time'] }}
                                    </p>
                                    <div class="hidden md:flex items-center justify-end">
                                        <span class="text-[10px] tracking-wider uppercase opacity-0 group-hover:opacity-60 transition-opacity" style="font-family: var(--tmpl-font-mono);">
                                            &#9835; preview
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 3 - JADWAL -->
        <section id="jadwal" class="py-24 md:py-32 border-t" style="border-color: color-mix(in srgb, var(--tmpl-fg) 8%, transparent); background: var(--tmpl-surface);">
            <div class="max-w-6xl mx-auto px-6">
                <p class="text-[11px] tracking-[0.35em] uppercase mb-3" style="color: var(--tmpl-muted); font-family: var(--tmpl-font-mono);">Jadwal</p>
                <h2 class="nad-h2 mb-4">Tiga malam, empat panggung.</h2>
                <p class="text-sm mb-10 max-w-lg" style="color: var(--tmpl-muted);">
                    Pilih malam. Gerbang buka 16.00 WITA.
                </p>

                <div class="flex gap-2 mb-8">
                    @foreach ($nights as $i => $night)
                        <button
                            type="button"
                            class="nad-night-short px-4 py-2 rounded-lg text-sm font-semibold transition-all"
                            data-night-tab="{{ $i }}"
                            aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                        >
                            {{ $night['short'] }}
                        </button>
                    @endforeach
                </div>

                <div class="overflow-x-auto -mx-6 px-6">
                    <div class="min-w-[640px]">
                        <div class="grid gap-2 mb-2" data-reveal="stagger-children" style="grid-template-columns: 72px repeat(4, 1fr);">
                            <div></div>
                            @foreach ($stages as $stage)
                                <div
                                    class="text-[10px] tracking-[0.2em] uppercase text-center py-2 rounded-t-lg font-semibold"
                                    style="color: var(--tmpl-muted); font-family: var(--tmpl-font-mono); background: color-mix(in srgb, var(--tmpl-fg) 4%, transparent);"
                                >
                                    {{ $stageShort[$stage] }}
                                </div>
                            @endforeach
                        </div>

                        @foreach ($scheduleByNight as $ni => $rows)
                            <div data-night-rows="{{ $ni }}" @if ($ni !== 0) hidden @endif>
                                @foreach ($rows as $row)
                                    <div class="grid gap-2 mb-2" style="grid-template-columns: 72px repeat(4, 1fr);">
                                        <div
                                            class="flex items-center justify-center text-xs font-semibold rounded-lg"
                                            style="color: var(--tmpl-muted); font-family: var(--tmpl-font-mono); background: color-mix(in srgb, var(--tmpl-fg) 4%, transparent);"
                                        >
                                            {{ $row['time'] }}
                                        </div>
                                        @foreach ($row['cells'] as $cell)
                                            @if ($cell)
                                                <div class="nad-slot {{ $cell['isHeadliner'] ? 'nad-slot--headliner' : 'nad-slot--act' }} rounded-lg px-3 py-3 text-center transition-colors cursor-default">
                                                    <p class="nad-slot__name {{ $cell['isHeadliner'] ? 'nad-slot__name--headliner' : '' }} text-sm font-semibold">
                                                        {{ $cell['name'] }}
                                                    </p>
                                                    <p class="text-[10px] mt-0.5" style="color: var(--tmpl-muted);">{{ $cell['genre'] }}</p>
                                                </div>
                                            @else
                                                <div class="nad-slot rounded-lg px-3 py-3 text-center transition-colors cursor-default">
                                                    <p class="text-xs opacity-30">-</p>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 4 - TIKET -->
        <section id="tiket" class="py-24 md:py-32 border-t" style="border-color: color-mix(in srgb, var(--tmpl-fg) 8%, transparent);">
            <div class="max-w-6xl mx-auto px-6">
                <p class="text-[11px] tracking-[0.35em] uppercase mb-3" style="color: var(--tmpl-muted); font-family: var(--tmpl-font-mono);">Tiket</p>
                <h2 class="nad-h2 mb-4">Pilih tier kamu.</h2>
                <p class="text-sm mb-10 max-w-lg" style="color: var(--tmpl-muted);">
                    Semua tier akses semua panggung. Yang beda pengalamannya.
                </p>

                <div class="grid md:grid-cols-2 gap-4" data-reveal="stagger-children">
                    @foreach ($tiers as $tier)
                        <div
                            class="nad-tier relative rounded-lg p-6 md:p-8 cursor-pointer transition-all"
                            role="radio"
                            tabindex="0"
                            aria-checked="{{ $tier['id'] === 'regular' ? 'true' : 'false' }}"
                            data-tier="{{ $tier['id'] }}"
                            data-selected="{{ $tier['id'] === 'regular' ? 'true' : 'false' }}"
                        >
                            @if ($tier['tag'])
                                <span class="absolute top-4 right-4 text-[10px] tracking-[0.1em] uppercase px-2.5 py-1 rounded-full font-semibold" style="background: var(--tmpl-accent); color: #fff;">
                                    {{ $tier['tag'] }}
                                </span>
                            @endif
                            <p class="nad-tier__name text-sm font-semibold mb-1">{{ $tier['name'] }}</p>
                            <p class="text-3xl md:text-4xl font-bold mb-2" style="font-family: var(--tmpl-font-display); font-weight: 400; letter-spacing: -0.02em; font-size: clamp(1.75rem, 4vw, 2.5rem); line-height: 1.1; color: var(--tmpl-fg);">
                                {{ $tier['price'] }}
                            </p>
                            <p class="text-sm mb-5" style="color: var(--tmpl-muted);">{{ $tier['desc'] }}</p>

                            <ul class="space-y-2 mb-6">
                                @foreach ($tier['perks'] as $perk)
                                    <li class="flex items-start gap-2 text-sm" style="color: var(--tmpl-fg);">
                                        <svg class="w-4 h-4 mt-0.5 shrink-0" style="color: var(--tmpl-accent);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                        {{ $perk }}
                                    </li>
                                @endforeach
                            </ul>

                            <p class="text-[11px] font-mono tracking-wider" style="color: var(--tmpl-muted);">
                                Sisa {{ number_format($tier['remaining'], 0, ',', '.') }} tiket
                            </p>

                            <a
                                href="#"
                                class="nad-tier__cta inline-flex items-center gap-2 mt-5 px-6 py-3 rounded-full text-sm font-semibold transition-all hover:scale-[1.03] active:scale-[0.98]"
                                data-tier-cta
                            >
                                Beli {{ $tier['name'] }}
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 5 - VENUE + MAP -->
        <section id="venue" class="py-24 md:py-32 border-t" style="border-color: color-mix(in srgb, var(--tmpl-fg) 8%, transparent); background: var(--tmpl-surface);">
            <div class="max-w-6xl mx-auto px-6">
                <p class="text-[11px] tracking-[0.35em] uppercase mb-3" style="color: var(--tmpl-muted); font-family: var(--tmpl-font-mono);">Venue</p>
                <h2 class="nad-h2 mb-4">GWK Cultural Park, Bali.</h2>
                <p class="text-sm mb-10 max-w-xl" style="color: var(--tmpl-muted);">
                    60 hektar di Jimbaran. 4 panggung terbuka dengan patung GWK setinggi 121m.
                </p>

                <div class="grid md:grid-cols-[3fr_2fr] gap-8" data-reveal="stagger-children">
                    <!-- Map placeholder -->
                    <div class="aspect-[4/3] rounded-lg overflow-hidden" style="background: color-mix(in srgb, var(--tmpl-fg) 5%, transparent); border: 1px solid color-mix(in srgb, var(--tmpl-fg) 10%, transparent);">
                        <div class="w-full h-full flex items-center justify-center">
                            <div class="text-center">
                                <svg class="w-12 h-12 mx-auto mb-3 opacity-20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                                <p class="text-xs" style="color: var(--tmpl-muted); font-family: var(--tmpl-font-mono);">-8.8106, 115.1674</p>
                                <p class="text-[10px] mt-1 opacity-50">GWK Cultural Park, Jimbaran</p>
                            </div>
                        </div>
                    </div>

                    <!-- Stage breakdown -->
                    <div class="space-y-4">
                        @foreach ($stages as $stage)
                            <div class="flex items-start gap-4 p-4 rounded-lg" style="background: color-mix(in srgb, var(--tmpl-fg) 4%, transparent); border: 1px solid color-mix(in srgb, var(--tmpl-fg) 8%, transparent);">
                                <div class="w-10 h-10 rounded-lg flex items-center justify-center text-xs font-bold shrink-0" style="background: color-mix(in srgb, var(--tmpl-accent) 15%, transparent); color: var(--tmpl-accent); font-family: var(--tmpl-font-mono);">
                                    {{ $stageShort[$stage] }}
                                </div>
                                <div>
                                    <p class="text-sm font-semibold" style="color: var(--tmpl-fg);">{{ $stage }}</p>
                                    <p class="text-xs mt-0.5" style="color: var(--tmpl-muted);">{{ $stageDesc[$stage] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-12" data-reveal="stagger-children">
                    <div class="p-4 rounded-lg text-center" style="background: color-mix(in srgb, var(--tmpl-fg) 4%, transparent); border: 1px solid color-mix(in srgb, var(--tmpl-fg) 8%, transparent);">
                        <p class="text-2xl font-bold" style="color: var(--tmpl-accent); font-family: var(--tmpl-font-mono);">16.00</p>
                        <p class="text-[10px] tracking-[0.15em] uppercase mt-1" style="color: var(--tmpl-muted);">Gates buka (WITA)</p>
                    </div>
                    <div class="p-4 rounded-lg text-center" style="background: color-mix(in srgb, var(--tmpl-fg) 4%, transparent); border: 1px solid color-mix(in srgb, var(--tmpl-fg) 8%, transparent);">
                        <p class="text-2xl font-bold" style="color: var(--tmpl-accent); font-family: var(--tmpl-font-mono);">02.00</p>
                        <p class="text-[10px] tracking-[0.15em] uppercase mt-1" style="color: var(--tmpl-muted);">Gates tutup (WITA)</p>
                    </div>
                    <div class="p-4 rounded-lg text-center" style="background: color-mix(in srgb, var(--tmpl-fg) 4%, transparent); border: 1px solid color-mix(in srgb, var(--tmpl-fg) 8%, transparent);">
                        <p class="text-2xl font-bold" style="color: var(--tmpl-accent); font-family: var(--tmpl-font-mono);">8.500</p>
                        <p class="text-[10px] tracking-[0.15em] uppercase mt-1" style="color: var(--tmpl-muted);">Kapasitas per malam</p>
                    </div>
                    <div class="p-4 rounded-lg text-center" style="background: color-mix(in srgb, var(--tmpl-fg) 4%, transparent); border: 1px solid color-mix(in srgb, var(--tmpl-fg) 8%, transparent);">
                        <p class="text-2xl font-bold" style="color: var(--tmpl-accent); font-family: var(--tmpl-font-mono);">25.500</p>
                        <p class="text-[10px] tracking-[0.15em] uppercase mt-1" style="color: var(--tmpl-muted);">Total 3 hari</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 6 - SPONSOR GRID -->
        <section class="py-24 md:py-32 border-t" style="border-color: color-mix(in srgb, var(--tmpl-fg) 8%, transparent);">
            <div class="max-w-6xl mx-auto px-6 text-center">
                <p class="text-[11px] tracking-[0.35em] uppercase mb-3" style="color: var(--tmpl-muted); font-family: var(--tmpl-font-mono);">Didukung oleh</p>
                <h2 class="nad-h2 mb-10">Partner kami.</h2>

                <p class="text-[10px] tracking-[0.25em] uppercase mb-4 font-semibold" style="color: var(--tmpl-accent);">Platinum</p>
                <div class="flex flex-wrap items-center justify-center gap-6 mb-10">
                    @foreach ($sponsors['platinum'] as $sponsor)
                        <div class="px-8 py-4 rounded-lg text-lg font-bold tracking-tight transition-all hover:scale-105" style="background: color-mix(in srgb, var(--tmpl-fg) 6%, transparent); border: 1px solid color-mix(in srgb, var(--tmpl-fg) 10%, transparent); color: var(--tmpl-fg);">
                            {{ $sponsor }}
                        </div>
                    @endforeach
                </div>

                <p class="text-[10px] tracking-[0.25em] uppercase mb-4 font-semibold" style="color: var(--tmpl-muted);">Gold</p>
                <div class="flex flex-wrap items-center justify-center gap-4 mb-10">
                    @foreach ($sponsors['gold'] as $sponsor)
                        <div class="px-6 py-3 rounded-lg text-sm font-semibold transition-all hover:scale-105" style="background: color-mix(in srgb, var(--tmpl-fg) 4%, transparent); border: 1px solid color-mix(in srgb, var(--tmpl-fg) 8%, transparent); color: var(--tmpl-muted);">
                            {{ $sponsor }}
                        </div>
                    @endforeach
                </div>

                <p class="text-[10px] tracking-[0.25em] uppercase mb-4 font-semibold" style="color: var(--tmpl-muted);">Silver</p>
                <div class="flex flex-wrap items-center justify-center gap-3">
                    @foreach ($sponsors['silver'] as $sponsor)
                        <div class="px-5 py-2.5 rounded-lg text-xs font-medium transition-all hover:scale-105" style="background: color-mix(in srgb, var(--tmpl-fg) 3%, transparent); border: 1px solid color-mix(in srgb, var(--tmpl-fg) 6%, transparent); color: var(--tmpl-muted);">
                            {{ $sponsor }}
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 7 - FAQ -->
        <section id="faq" class="py-24 md:py-32 border-t" style="border-color: color-mix(in srgb, var(--tmpl-fg) 8%, transparent); background: var(--tmpl-surface);">
            <div class="max-w-3xl mx-auto px-6">
                <p class="text-[11px] tracking-[0.35em] uppercase mb-3" style="color: var(--tmpl-muted); font-family: var(--tmpl-font-mono);">FAQ</p>
                <h2 class="nad-h2 mb-10">Pertanyaan umum.</h2>

                <div class="space-y-2">
                    @foreach ($faqs as $i => $faq)
                        <div class="nad-faq rounded-lg overflow-hidden transition-colors" data-faq="{{ $i }}" data-open="false" style="border: 1px solid color-mix(in srgb, var(--tmpl-fg) 8%, transparent);">
                            <button
                                type="button"
                                class="w-full flex items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold"
                                style="color: var(--tmpl-fg);"
                                aria-expanded="false"
                                data-faq-toggle
                            >
                                <span>{{ $faq['q'] }}</span>
                                <svg class="nad-faq__chev w-4 h-4 shrink-0 transition-transform" style="color: var(--tmpl-muted);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div class="overflow-hidden" data-faq-panel hidden>
                                <p class="px-5 pb-4 text-sm leading-relaxed" style="color: var(--tmpl-muted);">
                                    {{ $faq['a'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 8 - FOOTER -->
        <footer class="py-16 border-t" data-reveal="fade-up" style="border-color: color-mix(in srgb, var(--tmpl-fg) 8%, transparent);">
            <div class="max-w-6xl mx-auto px-6">
                <div class="grid md:grid-cols-3 gap-10 mb-12" data-reveal="stagger-children">
                    <div>
                        <p class="text-2xl font-bold mb-3" style="font-family: var(--tmpl-font-display); color: var(--tmpl-fg);">NadaFest</p>
                        <p class="text-sm leading-relaxed" style="color: var(--tmpl-muted);">
                            Musik yang tidak bisa dideskripsikan. GWK Cultural Park, Bali.
                        </p>
                    </div>
                    <div>
                        <p class="text-[10px] tracking-[0.25em] uppercase font-semibold mb-4" style="color: var(--tmpl-muted);">Navigasi</p>
                        <div class="space-y-2">
                            <a href="#lineup" class="block text-sm transition-colors hover:text-[var(--tmpl-accent)]" style="color: var(--tmpl-fg);">Lineup</a>
                            <a href="#jadwal" class="block text-sm transition-colors hover:text-[var(--tmpl-accent)]" style="color: var(--tmpl-fg);">Jadwal</a>
                            <a href="#tiket" class="block text-sm transition-colors hover:text-[var(--tmpl-accent)]" style="color: var(--tmpl-fg);">Tiket</a>
                            <a href="#venue" class="block text-sm transition-colors hover:text-[var(--tmpl-accent)]" style="color: var(--tmpl-fg);">Venue</a>
                            <a href="#faq" class="block text-sm transition-colors hover:text-[var(--tmpl-accent)]" style="color: var(--tmpl-fg);">FAQ</a>
                        </div>
                    </div>
                    <div>
                        <p class="text-[10px] tracking-[0.25em] uppercase font-semibold mb-4" style="color: var(--tmpl-muted);">Hubungi kami</p>
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 text-sm font-medium transition-colors hover:text-[var(--tmpl-accent)]" style="color: var(--tmpl-fg);">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.521.149-.174.198-.298.298-.497.099-.198.05-.372-.025-.521-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.626.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            Chat WhatsApp
                        </a>
                        <p class="text-xs mt-4" style="color: var(--tmpl-muted);">
                            <a href="mailto:info@nadafest.id" class="hover:text-[var(--tmpl-accent)] transition-colors">info@nadafest.id</a>
                        </p>
                    </div>
                </div>
                <div class="flex flex-col md:flex-row items-center justify-between gap-4 pt-8 border-t" style="border-color: color-mix(in srgb, var(--tmpl-fg) 8%, transparent);">
                    <p class="text-xs" style="color: var(--tmpl-muted);">&copy; 2026 NadaFest. Hak cipta dilindungi.</p>
                    <div class="flex items-center gap-4">
                        <a href="#" class="text-xs transition-colors hover:text-[var(--tmpl-accent)]" style="color: var(--tmpl-muted);">Instagram</a>
                        <a href="#" class="text-xs transition-colors hover:text-[var(--tmpl-accent)]" style="color: var(--tmpl-muted);">TikTok</a>
                        <a href="#" class="text-xs transition-colors hover:text-[var(--tmpl-accent)]" style="color: var(--tmpl-muted);">Twitter</a>
                    </div>
                </div>
            </div>
        </footer>

        <x-catalog.tmpl-whatsapp-fab
            template-name="NadaFest 2026"
            template-category="event"
        />
    </div>
@endsection
