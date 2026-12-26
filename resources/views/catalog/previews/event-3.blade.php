@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/event-3.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/event-3.js'])
@endpush

@section('content')
    @php
        $activeDay = 1;
        $activeTrack = 'semua';

        $days = [
            ['num' => 1, 'label' => 'Kamis', 'date' => '8 Okt'],
            ['num' => 2, 'label' => 'Jumat', 'date' => '9 Okt'],
            ['num' => 3, 'label' => 'Sabtu', 'date' => '10 Okt'],
            ['num' => 4, 'label' => 'Minggu', 'date' => '11 Okt'],
        ];

        $tracks = ['semua', 'Desain', 'Teknologi', 'Bisnis'];

        $speakers = [
            ['name' => 'Pandu C. Sukarya', 'role' => 'Kurator Utama', 'company' => 'Museum MACAN', 'talk' => 'Material sebagai memori', 'day' => 1, 'track' => 'Desain'],
            ['name' => 'Radhiah Khalik', 'role' => 'Desainer Tipografi', 'company' => 'Independen, Malaysia', 'talk' => 'Tipografi di bawah tekanan', 'day' => 1, 'track' => 'Desain'],
            ['name' => 'Irwan Ahmett', 'role' => 'Seniman', 'company' => 'Taring Padi', 'talk' => 'Seni sebagai protes, 25 tahun', 'day' => 1, 'track' => 'Desain'],
            ['name' => 'Riri Rengganis', 'role' => 'Arsitek Interior', 'company' => 'Studio Riri', 'talk' => 'Museum di gedung heritage', 'day' => 1, 'track' => 'Teknologi'],
            ['name' => 'Rio Dewantara', 'role' => 'UX Lead', 'company' => 'independust.id', 'talk' => 'UX mobile Indonesia', 'day' => 2, 'track' => 'Teknologi'],
            ['name' => 'Erika Karunia', 'role' => 'Type Designer', 'company' => 'Beetalker Studio', 'talk' => 'Variable fonts untuk Bahasa Indonesia', 'day' => 2, 'track' => 'Desain'],
            ['name' => 'Wicaksono Hendro', 'role' => 'Editorial Designer', 'company' => 'Halaman Belakang', 'talk' => 'Editorial 2026', 'day' => 2, 'track' => 'Desain'],
            ['name' => 'At-Sunrise', 'role' => 'Generative Artist', 'company' => 'Tokyo, Jepang', 'talk' => 'Poster generatif untuk musik ambient', 'day' => 2, 'track' => 'Teknologi'],
            ['name' => 'Arief Budiman', 'role' => 'Seniman Instalasi', 'company' => 'Studio Antaran', 'talk' => 'Dari galeri ke ruang publik', 'day' => 3, 'track' => 'Desain'],
            ['name' => 'Monita Soemantri', 'role' => 'Desainer Budaya', 'company' => 'Independen', 'talk' => 'Sistem desain 1000 tahun', 'day' => 3, 'track' => 'Bisnis'],
            ['name' => 'Gilang Widya Pratama', 'role' => 'Direktur Kreatif', 'company' => 'RuangRupa', 'talk' => 'Retrospektif kolektif seni', 'day' => 3, 'track' => 'Bisnis'],
            ['name' => 'Narenda Dewanata', 'role' => 'Brand Strategist', 'company' => 'Versa Studio', 'talk' => 'Merek Indonesia yang tidak malu jadi lokal', 'day' => 3, 'track' => 'Bisnis'],
            ['name' => 'M. Irfan Ramli', 'role' => 'Type Designer', 'company' => 'Studiofu', 'talk' => 'Tipografi bencana: Gunung Bromo', 'day' => 4, 'track' => 'Desain'],
            ['name' => 'Octaviani Pratama', 'role' => 'UX Researcher', 'company' => 'Independen, Sydney', 'talk' => 'Desain untuk Asia Tenggara multibahasa', 'day' => 4, 'track' => 'Teknologi'],
            ['name' => 'Luthfi Rinaldi', 'role' => 'Motion Designer', 'company' => 'Videokid', 'talk' => 'Motion design Indonesia', 'day' => 4, 'track' => 'Teknologi'],
            ['name' => 'Saras Dewi', 'role' => 'Product Designer', 'company' => 'GoTo Financial', 'talk' => '50 juta pengguna pertama', 'day' => 4, 'track' => 'Bisnis'],
        ];

        $initials = static function (string $name): string {
            $parts = preg_split('/\s+/', trim($name)) ?: [];
            $result = '';
            foreach ($parts as $part) {
                if ($part !== '') {
                    $result .= mb_substr($part, 0, 1);
                }
            }

            return $result;
        };

        $buildSchedule = static function (int $day) use ($speakers): array {
            $daySpeakers = array_values(array_filter($speakers, static fn (array $s): bool => $s['day'] === $day));

            return [
                ['time' => '09:00', 'end' => '10:00', 'title' => 'Registrasi & Kopi', 'track' => 'semua', 'type' => 'break', 'speaker' => null],
                ['time' => '10:00', 'end' => '11:30', 'title' => $daySpeakers[0]['talk'] ?? 'Keynote', 'track' => 'Desain', 'type' => 'talk', 'speaker' => $daySpeakers[0]['name'] ?? null],
                ['time' => '10:00', 'end' => '11:30', 'title' => $daySpeakers[1]['talk'] ?? 'Sesi Teknologi', 'track' => 'Teknologi', 'type' => 'talk', 'speaker' => $daySpeakers[1]['name'] ?? null],
                ['time' => '10:00', 'end' => '11:30', 'title' => $daySpeakers[2]['talk'] ?? 'Sesi Bisnis', 'track' => 'Bisnis', 'type' => 'talk', 'speaker' => $daySpeakers[2]['name'] ?? null],
                ['time' => '11:30', 'end' => '13:00', 'title' => 'Makan Siang & Pameran', 'track' => 'semua', 'type' => 'break', 'speaker' => null],
                ['time' => '13:00', 'end' => '14:30', 'title' => $daySpeakers[3]['talk'] ?? 'Workshop', 'track' => 'Desain', 'type' => 'workshop', 'speaker' => $daySpeakers[3]['name'] ?? null],
                ['time' => '13:00', 'end' => '14:30', 'title' => 'Diskusi Panel: Masa Depan Studio Desain', 'track' => 'Teknologi', 'type' => 'talk', 'speaker' => 'Panel'],
                ['time' => '13:00', 'end' => '14:30', 'title' => 'Workshop: Bisnis Kreatif 101', 'track' => 'Bisnis', 'type' => 'workshop', 'speaker' => 'Tim ForumID'],
                ['time' => '15:00', 'end' => '16:30', 'title' => 'Open Mic: Portofolio Kilat (5 menit per orang)', 'track' => 'semua', 'type' => 'talk', 'speaker' => null],
                ['time' => '17:00', 'end' => '18:00', 'title' => 'Jaringan Sore & Tur Pameran', 'track' => 'semua', 'type' => 'break', 'speaker' => null],
            ];
        };

        $scheduleByDay = [];
        foreach ([0, 1, 2, 3, 4] as $day) {
            $scheduleByDay[$day] = $buildSchedule($day);
        }

        $ticketTiers = [
            [
                'name' => 'Desainer', 'price' => 'Rp 800.000',
                'perks' => ['Akses semua talk 4 hari', 'Materi digital', 'Sertifikat', 'Makan siang & kopi'],
                'remaining' => 180, 'total' => 300, 'accent' => false,
            ],
            [
                'name' => 'Studio', 'price' => 'Rp 2.000.000',
                'perks' => ['Semua di Desainer', 'Workshop eksklusif', 'Akses ruang kerja bersama', 'Networking dinner', 'Materi cetak'],
                'remaining' => 45, 'total' => 80, 'accent' => true,
            ],
            [
                'name' => 'Korporat', 'price' => 'Rp 5.000.000',
                'perks' => ['Semua di Studio', 'Kursi prioritas', 'Sesi 1-on-1 dengan kurator', 'Laporan riset desain', '5 tiket tim'],
                'remaining' => 12, 'total' => 20, 'accent' => false,
            ],
        ];

        $archiveYears = [
            ['year' => 2018, 'theme' => 'Origin', 'edition' => 'Pertama', 'colors' => ['#1573FF', '#F7F4EC']],
            ['year' => 2019, 'theme' => 'Craft', 'edition' => 'Kedua', 'colors' => ['#8B6914', '#2C1810']],
            ['year' => 2020, 'theme' => 'Pivot', 'edition' => 'Ketiga', 'colors' => ['#00FF88', '#0A0A0A']],
            ['year' => 2021, 'theme' => 'Adapt', 'edition' => 'Keempat', 'colors' => ['#1573FF', '#E8E8E8']],
            ['year' => 2022, 'theme' => 'Materiality', 'edition' => 'Kelima', 'colors' => ['#FF7B00', '#F7F4EC']],
            ['year' => 2023, 'theme' => 'Sisterhood', 'edition' => 'Keenam', 'colors' => ['#E84393', '#FFF5F5']],
            ['year' => 2024, 'theme' => 'Publik', 'edition' => 'Ketujuh', 'colors' => ['#00B894', '#FFFFFF']],
            ['year' => 2025, 'theme' => 'Bahasa', 'edition' => 'Kedelapan', 'colors' => ['#FF7B00', '#F7F4EC']],
            ['year' => 2026, 'theme' => 'Material', 'edition' => 'Kesembilan', 'colors' => ['#1573FF', '#FF7B00']],
        ];

        $faqs = [
            ['q' => 'Apakah ForumID cocok untuk mahasiswa?', 'a' => 'Ya. ForumID terbuka untuk semua level, dari mahasiswa sampai praktisi senior. Tiket Desainer mencakup akses penuh ke semua talk dan pameran.'],
            ['q' => 'Bisa beli tiket di tempat?', 'a' => 'Tidak. Semua tiket dijual online sampai habis. Kami tidak menjual tiket di lokasi acara.'],
            ['q' => 'Apakah ada diskon grup?', 'a' => 'Tiket Studio sudah termasuk 3 orang. Tiket Korporat mencakup 5 orang. Untuk rombongan lebih besar, hubungi kami langsung.'],
            ['q' => 'Bagaimana cara ke Museum MACAN?', 'a' => 'Kembangan, Jakarta Barat. MRT ke Istora lalu ojek online, atau Transjakarta langsung.'],
            ['q' => 'Apakah acara ini bilingual?', 'a' => 'Semua talk utama dalam Bahasa Indonesia. Beberapa talk tamu internasional menggunakan bahasa Inggris dengan subtitle.'],
            ['q' => 'Bolehkah merekam sesi talk?', 'a' => 'Tidak. Semua sesi direkam tim ForumID dan tersedia 2 minggu setelah acara.'],
        ];

        $navLinks = [
            ['label' => 'Lineup', 'href' => '#lineup'],
            ['label' => 'Jadwal', 'href' => '#jadwal'],
            ['label' => 'Tiket', 'href' => '#tiket'],
            ['label' => 'Venue', 'href' => '#venue'],
            ['label' => 'Arsip', 'href' => '#arsip'],
            ['label' => 'FAQ', 'href' => '#faq'],
        ];

        $footerLinks = $navLinks;

        $firstVisibleMarked = false;
    @endphp

    <div
        class="min-h-screen antialiased"
        data-preview-root="event-3"
        style="--tmpl-bg: oklch(99% 0.005 80); --tmpl-fg: oklch(15% 0.02 250); --tmpl-muted: oklch(45% 0.01 250); --tmpl-border: oklch(90% 0.005 80); --tmpl-surface: oklch(96% 0.005 80); --tmpl-surface-elevated: oklch(99% 0.005 80); --tmpl-accent: oklch(65% 0.22 25); --tmpl-accent-soft: oklch(92% 0.06 25); --tmpl-accent-fg: oklch(12% 0.02 250); --tmpl-bg-elevated: oklch(99% 0.005 80); --tmpl-font-display: 'Fraunces', 'Playfair Display', Georgia, serif; --tmpl-font-body: 'Inter', system-ui, sans-serif; --tmpl-font-mono: 'JetBrains Mono', monospace; --tmpl-h1: clamp(4rem, 12vw, 11rem); --tmpl-h2: clamp(2.5rem, 5vw, 4rem); --tmpl-body-size: clamp(0.95rem, 1vw, 1rem); --tmpl-body-line-height: 1.55; background: oklch(99% 0.005 80); color: oklch(15% 0.02 250); font-family: 'Inter', system-ui, sans-serif; font-size: clamp(0.95rem, 1vw, 1rem); line-height: 1.55;"
    >
        <x-catalog.tmpl-navbar
            brand="ForumID"
            wordmark="FI"
            :links="$navLinks"
            accent="var(--tmpl-accent)"
            bg="var(--tmpl-surface-elevated)"
            text="var(--tmpl-fg)"
            variant="transparent"
            :show-theme-toggle="false"
            force-mode="light"
        />

        <!-- HERO -->
        <section id="top" class="relative overflow-hidden" style="min-height: 100svh; display: flex; align-items: center;">
            <div class="absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(circle, currentColor 1px, transparent 1px); background-size: 24px 24px;"></div>
            <div class="relative w-full max-w-[1440px] mx-auto px-6 md:px-16 py-32 md:py-0">
                <div class="grid md:grid-cols-12 gap-8 items-center" data-reveal="stagger-children">
                    <div class="md:col-span-7">
                        <div data-hero-skeleton>
                            <div class="h-6 w-48 rounded mb-8 animate-pulse" style="background: var(--tmpl-accent-soft);"></div>
                            <div class="h-24 md:h-40 w-full rounded mb-6 animate-pulse" style="background: var(--tmpl-surface);"></div>
                            <div class="h-6 w-3/4 rounded mb-4 animate-pulse" style="background: var(--tmpl-surface);"></div>
                        </div>

                        <div data-hero-content hidden>
                            <p class="text-xs tracking-[0.35em] uppercase mb-6" style="color: color-mix(in oklch, var(--tmpl-accent) 62%, var(--tmpl-fg)); font-family: var(--tmpl-font-mono);">
                                Edisi kesembilan &middot; 8&ndash;11 Oktober 2026
                            </p>

                            <h1
                                class="leading-[0.85] tracking-[-0.04em] mb-8"
                                style="font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 800; font-style: italic; color: var(--tmpl-fg);"
                            >
                                2026
                            </h1>
                            <h2
                                class="mb-6"
                                style="font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 600; line-height: 1.05; letter-spacing: -0.02em;"
                            >
                                Festival Desain<br>&amp; Kreatif Indonesia
                            </h2>
                            <p class="max-w-lg mb-4" style="color: var(--tmpl-muted);">
                                64 desainer. 4 hari. Museum MACAN + Pos Bloc, Jakarta.
                            </p>
                            <p class="max-w-md mb-10" style="color: var(--tmpl-fg); font-weight: 500; font-style: italic; font-family: var(--tmpl-font-display);">
                                Desain bukan hanya visual. Desain adalah keputusan.
                            </p>
                            <div class="flex flex-col sm:flex-row gap-3">
                                <a
                                    href="#tiket"
                                    class="inline-flex items-center justify-center px-7 py-3.5 rounded-lg text-sm font-semibold transition-all duration-200 hover:translate-y-[-1px]"
                                    style="background: var(--tmpl-accent); color: #fff;"
                                >
                                    Beli tiket - mulai Rp 800rb
                                </a>
                                <a
                                    href="#lineup"
                                    class="inline-flex items-center justify-center px-7 py-3.5 rounded-lg text-sm font-medium border transition-colors"
                                    style="border-color: var(--tmpl-border); color: var(--tmpl-fg);"
                                >
                                    Lihat lineup
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-5 hidden md:flex flex-col items-center justify-center">
                        <div class="w-full aspect-square rounded-lg flex items-center justify-center relative" style="background: var(--tmpl-surface);">
                            <span
                                class="select-none"
                                style="font-family: var(--tmpl-font-display); font-size: clamp(6rem, 14vw, 12rem); font-weight: 800; font-style: italic; opacity: 0.06; line-height: 1; letter-spacing: -0.05em;"
                            >2026</span>
                            <div class="absolute bottom-4 left-4 right-4 text-center">
                                <p class="text-[10px] tracking-[0.3em] uppercase" style="color: var(--tmpl-muted); font-family: var(--tmpl-font-mono);">
                                    Year Hologram &middot; 3D Interactive
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Marquee band -->
        <x-catalog.tmpl-marquee
            :items="[
                'ForumID 2026',
                'Material',
                'Museum MACAN',
                'Jakarta',
                '8-11 Oktober',
                '64 Desainer',
                '4 Hari',
                'Edisi Kesembilan',
            ]"
            separator="·"
            accent="var(--tmpl-accent)"
            speed="slow"
        />

        <!-- LINEUP -->
        <section id="lineup" class="py-20 md:py-28" style="border-top: 1px solid var(--tmpl-border);">
            <div class="max-w-[1440px] mx-auto px-6 md:px-16">
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-4">
                    <div>
                        <p class="text-xs tracking-[0.35em] uppercase mb-3" style="color: color-mix(in oklch, var(--tmpl-accent) 62%, var(--tmpl-fg)); font-family: var(--tmpl-font-mono);">Lineup</p>
                        <h2 class="forum-h2">64 desainer. 4 hari.</h2>
                    </div>
                </div>
                <p class="mb-10" style="color: var(--tmpl-muted); max-width: 36rem;">
                    Desainer, tipografer, seniman, dan strategist dari Indonesia dan Asia Tenggara.
                </p>

                <!-- Day filter pills -->
                <div class="flex flex-wrap gap-2 mb-8">
                    <button
                        type="button"
                        class="forum-day-pill px-4 py-2 rounded-full text-xs font-medium transition-all duration-200 cursor-pointer"
                        data-day-pill="0"
                        data-active="false"
                    >
                        Semua
                    </button>
                    @foreach ($days as $day)
                        <button
                            type="button"
                            class="forum-day-pill px-4 py-2 rounded-full text-xs font-medium transition-all duration-200 cursor-pointer"
                            data-day-pill="{{ $day['num'] }}"
                            data-active="{{ $day['num'] === $activeDay ? 'true' : 'false' }}"
                        >
                            {{ $day['label'] }} {{ $day['date'] }}
                        </button>
                    @endforeach
                </div>

                <!-- Track filter -->
                <div class="flex flex-wrap gap-2 mb-12">
                    @foreach ($tracks as $track)
                        <button
                            type="button"
                            class="forum-track-pill px-3 py-1.5 rounded-full text-[11px] font-medium transition-all duration-200 cursor-pointer"
                            style="font-family: var(--tmpl-font-mono);"
                            data-track-pill="{{ $track }}"
                            data-active="{{ $track === $activeTrack ? 'true' : 'false' }}"
                        >
                            {{ $track }}
                        </button>
                    @endforeach
                </div>

                <!-- Speaker grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-[1px]" data-reveal="stagger-children" style="background: var(--tmpl-border);">
                    @foreach ($speakers as $speaker)
                        @php
                            $visible = ($activeDay === 0 || $speaker['day'] === $activeDay)
                                && ($activeTrack === 'semua' || $speaker['track'] === $activeTrack);
                            $featured = $visible && ! $firstVisibleMarked;
                            if ($featured) {
                                $firstVisibleMarked = true;
                            }
                        @endphp
                        <article
                            class="forum-speaker group p-6 transition-colors duration-200 {{ $featured ? 'forum-speaker--featured' : '' }}"
                            style="background: var(--tmpl-surface);"
                            data-speaker
                            data-day="{{ $speaker['day'] }}"
                            data-track="{{ $speaker['track'] }}"
                            @if (! $visible) hidden @endif
                        >
                            <div class="w-full aspect-[4/3] rounded-lg mb-4 flex items-center justify-center overflow-hidden" style="background: var(--tmpl-surface-elevated);">
                                <span class="text-3xl font-bold opacity-10" style="font-family: var(--tmpl-font-display); font-style: italic;">
                                    {{ $initials($speaker['name']) }}
                                </span>
                            </div>
                            <p class="text-[10px] tracking-[0.2em] uppercase mb-1" style="color: color-mix(in oklch, var(--tmpl-accent) 62%, var(--tmpl-fg)); font-family: var(--tmpl-font-mono);">
                                {{ $speaker['track'] }} &middot; Hari {{ $speaker['day'] }}
                            </p>
                            <h3 class="text-base font-semibold mb-0.5">{{ $speaker['name'] }}</h3>
                            <p class="text-xs mb-1" style="color: var(--tmpl-muted);">{{ $speaker['role'] }}, {{ $speaker['company'] }}</p>
                            <p class="text-sm mt-3 leading-snug" style="color: var(--tmpl-fg);">{{ $speaker['talk'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- JADWAL -->
        <section id="jadwal" class="py-20 md:py-28" style="border-top: 1px solid var(--tmpl-border); background: var(--tmpl-surface);">
            <div class="max-w-[1440px] mx-auto px-6 md:px-16">
                <p class="text-xs tracking-[0.35em] uppercase mb-3" style="color: color-mix(in oklch, var(--tmpl-accent) 62%, var(--tmpl-fg)); font-family: var(--tmpl-font-mono);">Jadwal</p>
                <h2 class="forum-h2">4 hari, 3 track.</h2>
                <p class="mb-10 mt-3" style="color: var(--tmpl-muted); max-width: 36rem;">
                    Desain, Teknologi, dan Bisnis. Pilih track atau lihat semua.
                </p>

                <!-- Day tabs -->
                <div class="flex gap-1 mb-8 p-1 rounded-lg" style="background: var(--tmpl-bg);">
                    @foreach ($days as $day)
                        <button
                            type="button"
                            class="forum-day-tab flex-1 px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200 cursor-pointer text-center"
                            data-day-tab="{{ $day['num'] }}"
                            data-active="{{ $day['num'] === $activeDay ? 'true' : 'false' }}"
                        >
                            <span class="block text-xs opacity-80" style="font-family: var(--tmpl-font-mono);">{{ $day['date'] }}</span>
                            <span class="block font-semibold">{{ $day['label'] }}</span>
                        </button>
                    @endforeach
                </div>

                <!-- Track filter (small) -->
                <div class="flex flex-wrap gap-2 mb-8">
                    @foreach ($tracks as $track)
                        <button
                            type="button"
                            class="forum-track-pill px-3 py-1 rounded-full text-[11px] font-medium transition-all duration-200 cursor-pointer"
                            style="font-family: var(--tmpl-font-mono);"
                            data-track-pill="{{ $track }}"
                            data-active="{{ $track === $activeTrack ? 'true' : 'false' }}"
                        >
                            {{ $track }}
                        </button>
                    @endforeach
                </div>

                <!-- Schedule list -->
                <div class="space-y-0">
                    @foreach ($scheduleByDay as $day => $items)
                        <div data-day-list="{{ $day }}" @if ($day !== $activeDay) hidden @endif>
                            @foreach ($items as $item)
                                <div
                                    class="grid md:grid-cols-[100px_1fr_120px] gap-4 py-4 items-start"
                                    style="border-bottom: 1px solid var(--tmpl-border);"
                                    data-schedule-item
                                    data-track="{{ $item['track'] }}"
                                >
                                    <div class="flex items-baseline gap-2">
                                        <span class="text-sm font-semibold" style="font-family: var(--tmpl-font-mono); color: {{ $item['type'] === 'break' ? 'var(--tmpl-muted)' : 'var(--tmpl-fg)' }};">
                                            {{ $item['time'] }}
                                        </span>
                                        <span class="text-[10px]" style="color: var(--tmpl-muted); font-family: var(--tmpl-font-mono);">{{ $item['end'] }}</span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium" style="color: {{ $item['type'] === 'break' ? 'var(--tmpl-muted)' : 'var(--tmpl-fg)' }};">{{ $item['title'] }}</p>
                                        @if ($item['speaker'])
                                            <p class="text-xs mt-0.5" style="color: var(--tmpl-muted);">{{ $item['speaker'] }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @if ($item['track'] !== 'semua')
                                            <span class="text-[10px] px-2 py-0.5 rounded-full" style="background: var(--tmpl-accent-soft); color: color-mix(in oklch, var(--tmpl-accent) 62%, var(--tmpl-fg)); font-family: var(--tmpl-font-mono);">
                                                {{ $item['track'] }}
                                            </span>
                                        @endif
                                        @if ($item['type'] === 'workshop')
                                            <span class="text-[10px] px-2 py-0.5 rounded-full" style="background: var(--tmpl-surface); color: var(--tmpl-muted); border: 1px solid var(--tmpl-border); font-family: var(--tmpl-font-mono);">
                                                Workshop
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- TIKET -->
        <section id="tiket" class="py-20 md:py-28" style="border-top: 1px solid var(--tmpl-border);">
            <div class="max-w-[1440px] mx-auto px-6 md:px-16">
                <p class="text-xs tracking-[0.35em] uppercase mb-3" style="color: color-mix(in oklch, var(--tmpl-accent) 62%, var(--tmpl-fg)); font-family: var(--tmpl-font-mono);">Tiket</p>
                <h2 class="forum-h2">Tiga pilihan.</h2>
                <p class="mb-12 mt-3" style="color: var(--tmpl-muted); max-width: 36rem;">
                    Semua tiket mencakup akses 4 hari, makan siang, dan sertifikat.
                </p>

                <div class="grid md:grid-cols-3 gap-6 items-start" data-reveal="stagger-children">
                    @foreach ($ticketTiers as $tier)
                        @php
                            $isAccent = $tier['accent'];
                            $progress = round((($tier['total'] - $tier['remaining']) / $tier['total']) * 100, 2);
                        @endphp
                        <div
                            class="rounded-lg p-8 flex flex-col transition-all duration-200 hover:translate-y-[-2px]"
                            style="background: {{ $isAccent ? 'var(--tmpl-fg)' : 'var(--tmpl-surface)' }}; color: {{ $isAccent ? 'var(--tmpl-bg)' : 'var(--tmpl-fg)' }}; border: 1px solid {{ $isAccent ? 'var(--tmpl-fg)' : 'var(--tmpl-border)' }};"
                        >
                            <p class="text-xs tracking-[0.2em] uppercase mb-2" style="font-family: var(--tmpl-font-mono); opacity: 0.6;">
                                {{ $tier['name'] }}
                            </p>
                            <p class="text-3xl font-bold mb-6" style="font-family: var(--tmpl-font-display); font-style: italic;">
                                {{ $tier['price'] }}
                            </p>
                            <ul class="space-y-3 mb-8 flex-1">
                                @foreach ($tier['perks'] as $perk)
                                    <li class="flex items-start gap-2 text-sm">
                                        <span style="color: {{ $isAccent ? 'var(--tmpl-bg)' : 'var(--tmpl-accent)' }};" class="mt-0.5">&#10003;</span>
                                        <span style="opacity: 0.85;">{{ $perk }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <div class="mb-4">
                                <div class="h-1 rounded-full overflow-hidden" style="background: {{ $isAccent ? 'rgba(255,255,255,0.2)' : 'var(--tmpl-border)' }};">
                                    <div
                                        class="h-full rounded-full transition-all duration-500"
                                        style="width: {{ $progress }}%; background: {{ $isAccent ? 'var(--tmpl-bg)' : 'var(--tmpl-accent)' }};"
                                    ></div>
                                </div>
                                <p class="text-[11px] mt-2" style="font-family: var(--tmpl-font-mono); opacity: 0.5;">
                                    Tersisa {{ $tier['remaining'] }} dari {{ $tier['total'] }}
                                </p>
                            </div>
                            <a
                                href="#"
                                class="inline-flex items-center justify-center px-6 py-3 rounded-lg text-sm font-semibold transition-all duration-200"
                                style="background: {{ $isAccent ? 'var(--tmpl-bg)' : 'var(--tmpl-accent)' }}; color: {{ $isAccent ? 'var(--tmpl-fg)' : '#fff' }};"
                            >
                                Pilih {{ $tier['name'] }}
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- VENUE -->
        <section id="venue" class="py-20 md:py-28" style="border-top: 1px solid var(--tmpl-border); background: var(--tmpl-surface);">
            <div class="max-w-[1440px] mx-auto px-6 md:px-16">
                <div class="grid md:grid-cols-2 gap-12 items-center" data-reveal="stagger-children">
                    <div>
                        <p class="text-xs tracking-[0.35em] uppercase mb-3" style="color: color-mix(in oklch, var(--tmpl-accent) 62%, var(--tmpl-fg)); font-family: var(--tmpl-font-mono);">Venue</p>
                        <h2 class="forum-h2">Museum MACAN<br>+ Pos Bloc</h2>
                        <p class="mt-4 mb-6" style="color: var(--tmpl-muted);">
                            Museum MACAN, Kembangan. Ruang outdoor Pos Bloc untuk pameran dan jaringan.
                        </p>
                        <div class="space-y-3">
                            <div class="flex items-start gap-3">
                                <span style="color: color-mix(in oklch, var(--tmpl-accent) 62%, var(--tmpl-fg));">&#9201;</span>
                                <div>
                                    <p class="text-sm font-medium">8-11 Oktober 2026</p>
                                    <p class="text-xs" style="color: var(--tmpl-muted);">Kamis&ndash;Minggu, 09:00&ndash;18:00 WIB</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <span style="color: color-mix(in oklch, var(--tmpl-accent) 62%, var(--tmpl-fg));">&#9906;</span>
                                <div>
                                    <p class="text-sm font-medium">Museum MACAN</p>
                                    <p class="text-xs" style="color: var(--tmpl-muted);">Jl. Panjang No.5, Kembangan, Jakarta Barat</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <span style="color: color-mix(in oklch, var(--tmpl-accent) 62%, var(--tmpl-fg));">&#9906;</span>
                                <div>
                                    <p class="text-sm font-medium">Pos Bloc</p>
                                    <p class="text-xs" style="color: var(--tmpl-muted);">Jl. Pos Besar No.2, Glodok, Jakarta Barat</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="w-full aspect-[4/3] rounded-lg flex items-center justify-center" style="background: var(--tmpl-bg); border: 1px solid var(--tmpl-border);">
                        <div class="text-center">
                            <p class="text-sm font-medium mb-1" style="color: var(--tmpl-muted);">Peta Interaktif</p>
                            <p class="text-[10px] tracking-[0.2em] uppercase" style="color: var(--tmpl-muted); font-family: var(--tmpl-font-mono);">MapLibre GL &middot; 2 lokasi</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ARSIP -->
        <section id="arsip" class="py-20 md:py-28" style="border-top: 1px solid var(--tmpl-border);">
            <div class="max-w-[1440px] mx-auto px-6 md:px-16">
                <p class="text-xs tracking-[0.35em] uppercase mb-3" style="color: color-mix(in oklch, var(--tmpl-accent) 62%, var(--tmpl-fg)); font-family: var(--tmpl-font-mono);">Arsip</p>
                <h2 class="forum-h2">9 edisi, sejak 2018.</h2>
                <p class="mb-12 mt-3" style="color: var(--tmpl-muted); max-width: 36rem;">
                    Setiap tahun punya tema dan identitas visual sendiri.
                </p>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-[1px]" data-reveal="stagger-children" style="background: var(--tmpl-border);">
                    @foreach ($archiveYears as $year)
                        @php $current = $year['year'] === 2026; @endphp
                        <div
                            class="group p-6 flex flex-col justify-between aspect-[3/4] transition-colors duration-200 cursor-pointer {{ $current ? 'col-span-2' : '' }}"
                            style="background: {{ $current ? 'var(--tmpl-fg)' : 'var(--tmpl-surface)' }}; color: {{ $current ? 'var(--tmpl-bg)' : 'var(--tmpl-fg)' }};"
                        >
                            <div>
                                <p class="text-[10px] tracking-[0.2em] uppercase mb-2" style="font-family: var(--tmpl-font-mono); opacity: 0.5;">
                                    {{ $year['edition'] }}
                                </p>
                                <p class="text-4xl md:text-5xl font-bold leading-none mb-2" style="font-family: var(--tmpl-font-display); font-style: italic;">
                                    {{ $year['year'] }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm font-medium mb-2">{{ $year['theme'] }}</p>
                                <div class="flex gap-1">
                                    @foreach ($year['colors'] as $color)
                                        <span class="w-4 h-4 rounded-full border" style="background: {{ $color }}; border-color: {{ $current ? 'rgba(255,255,255,0.2)' : 'var(--tmpl-border)' }};"></span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- FAQ -->
        <section id="faq" class="py-20 md:py-28" style="border-top: 1px solid var(--tmpl-border); background: var(--tmpl-surface);">
            <div class="max-w-3xl mx-auto px-6 md:px-16">
                <p class="text-xs tracking-[0.35em] uppercase mb-3" style="color: color-mix(in oklch, var(--tmpl-accent) 62%, var(--tmpl-fg)); font-family: var(--tmpl-font-mono);">FAQ</p>
                <h2 class="forum-h2">Pertanyaan umum.</h2>
                <div class="mt-10 space-y-0">
                    @foreach ($faqs as $i => $faq)
                        <div class="forum-faq" data-faq="{{ $i }}" data-open="false" style="border-bottom: 1px solid var(--tmpl-border);">
                            <button
                                type="button"
                                class="w-full flex items-center justify-between py-5 text-left cursor-pointer"
                                aria-expanded="false"
                                data-faq-toggle
                            >
                                <span class="text-sm font-medium pr-4">{{ $faq['q'] }}</span>
                                <span class="forum-faq__plus text-lg flex-shrink-0 transition-transform duration-200" style="color: var(--tmpl-muted);">+</span>
                            </button>
                            <div class="pb-5 -mt-1" data-faq-panel hidden>
                                <p class="text-sm leading-relaxed" style="color: var(--tmpl-muted);">{{ $faq['a'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <x-catalog.tmpl-footer
            data-reveal="fade-up"
            brand-name="ForumID"
            variant="columns"
            accent="var(--tmpl-accent)"
            bg="var(--tmpl-fg)"
            text="var(--tmpl-bg)"
            signature="Festival Desain & Kreatif Indonesia"
            :links="$footerLinks"
        />

        <x-catalog.tmpl-whatsapp-fab
            template-name="ForumID 2026"
            template-category="event"
        />
    </div>
@endsection
