@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/membership-2.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/membership-2.js'])
@endpush

@section('content')
    @php
        $spaces = [
            ['name' => 'Frontend', 'icon' => 'layout-dashboard', 'desc' => 'React, Vue, Next.js. UI dan performa.', 'members' => 1840, 'color' => '#38bdf8'],
            ['name' => 'Backend', 'icon' => 'database', 'desc' => 'Node, Go, Rust. API dan database.', 'members' => 1520, 'color' => '#a78bfa'],
            ['name' => 'Mobile', 'icon' => 'phone', 'desc' => 'Flutter, React Native. Cross-platform.', 'members' => 980, 'color' => '#34d399'],
            ['name' => 'DevOps', 'icon' => 'wrench', 'desc' => 'Docker, K8s, CI/CD. Local ke production.', 'members' => 720, 'color' => '#fb923c'],
            ['name' => 'AI/ML', 'icon' => 'zap', 'desc' => 'LLM, vision, pipeline. Eksperimen ke deploy.', 'members' => 1100, 'color' => '#f472b6'],
            ['name' => 'Desain', 'icon' => 'paintbrush', 'desc' => 'UI/UX, Figma. Produk yang enak dipakai.', 'members' => 640, 'color' => '#fbbf24'],
        ];

        $events = [
            ['date' => 'SAB, 21 JUN', 'time' => '09:00 WIB', 'title' => 'Workshop: Deploy Next.js ke Vercel', 'speaker' => 'Hasan Fadilah', 'rsvp' => 124],
            ['date' => 'SEL, 24 JUN', 'time' => '19:30 WIB', 'title' => 'Code Review Night #47', 'speaker' => 'Komunitas', 'rsvp' => 89],
            ['date' => 'KAM, 26 JUN', 'time' => '20:00 WIB', 'title' => 'Sharing: Dari Freelance ke Full-time', 'speaker' => 'Rina Maharani', 'rsvp' => 156],
            ['date' => 'SAB, 28 JUN', 'time' => '10:00 WIB', 'title' => 'Hackathon: Build API dalam 4 Jam', 'speaker' => 'Budi Santoso', 'rsvp' => 203],
        ];

        $threads = [
            ['author' => 'Hasan Fadilah', 'avatar' => 'H', 'time' => '12 menit lalu', 'title' => 'State management untuk Nuxt 3 di 2026?', 'replies' => 23, 'reactions' => 45, 'space' => 'Frontend'],
            ['author' => 'Rina Maharani', 'avatar' => 'R', 'time' => '1 jam lalu', 'title' => 'Pengalaman migrasi dari REST ke tRPC di production', 'replies' => 18, 'reactions' => 32, 'space' => 'Backend'],
            ['author' => 'Budi Santoso', 'avatar' => 'B', 'time' => '2 jam lalu', 'title' => 'Tips hemat cost AWS untuk side project', 'replies' => 31, 'reactions' => 67, 'space' => 'DevOps'],
            ['author' => 'Sinta Dewi', 'avatar' => 'S', 'time' => '3 jam lalu', 'title' => 'Fine-tuning Llama 3 di dataset lokal bahasa Indonesia', 'replies' => 14, 'reactions' => 28, 'space' => 'AI/ML'],
            ['author' => 'Adi Prasetyo', 'avatar' => 'A', 'time' => '5 jam lalu', 'title' => 'Flutter vs React Native: benchmark update Juni 2026', 'replies' => 42, 'reactions' => 89, 'space' => 'Mobile'],
        ];

        $tiers = [
            [
                'name' => 'Gratis',
                'price' => 'Rp 0',
                'period' => '',
                'desc' => 'Coba tanpa biaya.',
                'features' => ['3 space', 'Baca thread', 'Event publik', 'Profil anggota'],
                'cta' => 'Gabung Gratis',
                'popular' => false,
            ],
            [
                'name' => 'Komunitas',
                'price' => 'Rp 49rb',
                'period' => '/bulan',
                'desc' => 'Akses penuh.',
                'features' => ['Semua space', 'Post & reply', 'Event eksklusif', 'Badge anggota', 'Direct message'],
                'cta' => 'Mulai Komunitas',
                'popular' => true,
            ],
            [
                'name' => 'Studio',
                'price' => 'Rp 149rb',
                'period' => '/bulan',
                'desc' => 'Untuk yang serius.',
                'features' => ['Mentoring 1-on-1', '#pro channel', 'Portfolio review', 'Job referral', 'Custom badge'],
                'cta' => 'Mulai Studio',
                'popular' => false,
            ],
        ];

        $team = [
            ['name' => 'Hasan Fadilah', 'role' => 'Founder & Lead', 'avatar' => 'H', 'bio' => 'Full-stack. 8 tahun. Gojek, Tokopedia.'],
            ['name' => 'Rina Maharani', 'role' => 'Community Manager', 'avatar' => 'R', 'bio' => 'Komunitas sejak 2021. Engagement & mentoring.'],
            ['name' => 'Budi Santoso', 'role' => 'DevOps Lead', 'avatar' => 'B', 'bio' => 'Infrastructure. AWS certified. Docker & K8s.'],
            ['name' => 'Sinta Dewi', 'role' => 'AI/ML Lead', 'avatar' => 'S', 'bio' => 'Data scientist. NLP bahasa Indonesia. ITB.'],
        ];

        $faqs = [
            ['q' => 'Apakah Sinau Koding gratis?', 'a' => 'Ya. 3 space, baca thread, event publik - tanpa biaya.'],
            ['q' => 'Bedanya Komunitas dan Studio?', 'a' => 'Komunitas buka semua 6 space + post. Studio tambah mentoring 1-on-1, portfolio review, job referral.'],
            ['q' => 'Saya pemula, cocok nggak?', 'a' => 'Cocok. Ada thread khusus pertanyaan dasar. Tidak ada pertanyaan bodoh.'],
            ['q' => 'Event diadakan di mana?', 'a' => 'Online via Zoom/Discord. Beberapa offline di Jakarta, Bandung, Surabaya.'],
            ['q' => 'Bisa cancel kapan saja?', 'a' => 'Bisa. Tidak ada kontrak. Akses sampai akhir periode.'],
        ];

        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 600; line-height: 1.05; letter-spacing: -0.025em; font-style: normal; margin-bottom: 1.5rem;';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 600; line-height: 1.05; letter-spacing: -0.025em; font-style: normal; margin-bottom: 0.5rem;';
    @endphp

    <div
        class="min-h-screen antialiased"
        data-preview-root="membership-2"
        style="
            --tmpl-bg: oklch(15% 0.02 280);
            --tmpl-fg: oklch(98% 0.005 280);
            --tmpl-muted: oklch(70% 0.01 280);
            --tmpl-border: oklch(25% 0.02 280);
            --tmpl-surface: oklch(20% 0.02 280);
            --tmpl-surface-elevated: oklch(24% 0.02 280);
            --tmpl-accent: oklch(72% 0.16 290);
            --tmpl-accent-soft: oklch(30% 0.10 290);
            --tmpl-accent-fg: oklch(12% 0.02 280);
            --tmpl-bg-elevated: oklch(24% 0.02 280);
            --tmpl-font-display: 'Geist', 'Inter', system-ui, sans-serif;
            --tmpl-font-body: 'Inter', system-ui, sans-serif;
            --tmpl-font-mono: 'Geist Mono', 'JetBrains Mono', monospace;
            --tmpl-h1: clamp(2.75rem, 6vw, 5.5rem);
            --tmpl-h2: clamp(2rem, 4vw, 3rem);
            --tmpl-body-size: clamp(0.95rem, 1vw, 1rem);
            --tmpl-body-line-height: 1.55;
            background: oklch(15% 0.02 280);
            color: oklch(98% 0.005 280);
            font-family: 'Inter', system-ui, sans-serif;
            font-size: clamp(0.95rem, 1vw, 1rem);
            line-height: 1.55;
        "
    >
        <!-- NAV -->
        <nav
            class="fixed top-0 inset-x-0 z-40 backdrop-blur-xl border-b"
            style="
                background: color-mix(in oklch, var(--tmpl-bg) 85%, transparent);
                border-color: color-mix(in oklch, var(--tmpl-border) 30%, transparent);
            "
        >
            <div class="max-w-7xl mx-auto px-6 h-14 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span
                        class="w-6 h-6 rounded-lg flex items-center justify-center text-[11px] font-bold"
                        style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg);"
                    >SK</span>
                    <span class="text-sm font-bold" style="font-family: var(--tmpl-font-mono); color: var(--tmpl-accent);">Sinau Koding</span>
                </div>
                <div class="hidden md:flex items-center gap-7 text-[13px]" style="color: var(--tmpl-muted);">
                    <a href="#spaces" class="hover:opacity-100 opacity-70 transition-opacity">Spaces</a>
                    <a href="#events" class="hover:opacity-100 opacity-70 transition-opacity">Event</a>
                    <a href="#diskusi" class="hover:opacity-100 opacity-70 transition-opacity">Diskusi</a>
                    <a href="#tier" class="hover:opacity-100 opacity-70 transition-opacity">Harga</a>
                </div>
                <a
                    href="#tier"
                    class="text-[12px] px-4 py-1.5 rounded-lg font-medium transition-opacity hover:opacity-90"
                    style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg);"
                >Gabung</a>
            </div>
        </nav>

        <!-- 1. HERO + 3D CONSTELLATION -->
        <section class="relative pt-24 pb-24 overflow-hidden" style="view-transition-name: hero-membership-2;">
            <!-- 3D Canvas Background -->
            <div class="absolute inset-0 z-0 opacity-60">
                <x-catalog.tmpl-experience-canvas
                    preset="case-timeline"
                    accent="#a490ff"
                    intensity="balanced"
                    label="Konstelasi anggota Sinau Koding"
                />
            </div>

            <div class="relative z-10 max-w-4xl mx-auto px-6 text-center">
                <div data-hero-skeleton class="hidden">
                    <div class="h-6 w-48 rounded-full mb-8 mx-auto animate-pulse" style="background: var(--tmpl-accent-soft);"></div>
                    <div class="h-14 w-full rounded mb-4 animate-pulse" style="background: var(--tmpl-surface);"></div>
                    <div class="h-14 w-3/4 rounded mb-6 mx-auto animate-pulse" style="background: var(--tmpl-surface);"></div>
                    <div class="h-5 w-full rounded mb-8 mx-auto animate-pulse" style="background: var(--tmpl-surface);"></div>
                </div>

                <div data-hero-content>
                    <!-- Status badge -->
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full mb-8 text-[12px]"
                        style="
                            font-family: var(--tmpl-font-mono);
                            background: var(--tmpl-accent-soft);
                            color: var(--tmpl-accent);
                            border: 1px solid color-mix(in oklch, var(--tmpl-accent) 20%, transparent);
                        "
                    >
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span><span data-online-count>1.210</span> online sekarang</span>
                    </div>

                    <!-- H1 -->
                    <h1 style="{{ $h1Style }}">
                        Belajar bareng,<br />
                        <span style="color: var(--tmpl-accent);">tumbuh bareng.</span>
                    </h1>

                    <!-- Subhead -->
                    <p
                        class="text-lg max-w-xl mx-auto leading-relaxed mb-4"
                        style="color: var(--tmpl-muted);"
                    >
                        Komunitas developer Indonesia. {{ count($spaces) }} space, {{ count($events) }} event, 0 spam.
                    </p>

                    <!-- Member counter -->
                    <p
                        class="text-sm mb-8"
                        style="font-family: var(--tmpl-font-mono); color: color-mix(in oklch, var(--tmpl-muted) 85%, transparent);"
                    >
                        <span class="font-bold" style="color: var(--tmpl-fg);"><span data-member-count>4.820</span></span> anggota
                        &middot;
                        <span class="font-bold" style="color: var(--tmpl-fg);">{{ count($spaces) }}</span> space
                    </p>

                    <!-- CTAs -->
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <a
                            href="#tier"
                            class="px-6 py-3 rounded-lg text-sm font-semibold transition-opacity hover:opacity-90"
                            style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg);"
                        >Gabung Gratis</a>
                        <a
                            href="#spaces"
                            class="px-6 py-3 border rounded-lg text-sm font-medium transition-opacity hover:opacity-80"
                            style="border-color: var(--tmpl-border); color: color-mix(in oklch, var(--tmpl-fg) 80%, transparent);"
                        >Lihat Space</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. SPACES (6 community spaces) -->
        <section
            id="spaces"
            class="pt-24 pb-20 border-t"
            style="
                border-color: color-mix(in oklch, var(--tmpl-border) 30%, transparent);
                background: var(--tmpl-surface);
            "
        >
            <div class="max-w-6xl mx-auto px-6">
                <p
                    class="text-[11px] tracking-[0.2em] uppercase mb-3"
                    style="font-family: var(--tmpl-font-mono); color: var(--tmpl-accent);"
                >SPACES</p>
                <h2 style="{{ $h2Style }}">Tempat ngobrol.</h2>
                <p class="mb-16" style="color: var(--tmpl-muted);">Pilih topik, gabung.</p>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4" data-reveal="stagger-children">
                    @foreach ($spaces as $space)
                        @php $spaceIndex = $loop->index; @endphp
                        <article
                            class="rounded-lg p-5 cursor-pointer transition-all duration-200 hover:-translate-y-0.5"
                            style="
                                background: var(--tmpl-surface-elevated);
                                border: 1px solid color-mix(in oklch, var(--tmpl-border) 30%, transparent);
                            "
                        >
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center justify-center" style="color: {{ $space['color'] }};" aria-hidden="true">
                                        <x-catalog.tmpl-icon :name="$space['icon']" class="h-5 w-5" />
                                    </span>
                                    <h3 class="text-base font-semibold" style="color: var(--tmpl-fg);">{{ $space['name'] }}</h3>
                                </div>
                                <span
                                    class="text-[11px] font-medium"
                                    style="font-family: var(--tmpl-font-mono); color: color-mix(in oklch, var(--tmpl-muted) 85%, transparent);"
                                >{{ number_format($space['members'], 0, ',', '.') }} anggota</span>
                            </div>
                            <p class="text-sm leading-relaxed mb-4" style="color: var(--tmpl-muted);">{{ $space['desc'] }}</p>
                            <div class="flex items-center justify-between">
                                <div class="flex -space-x-2">
                                    @for ($i = 1; $i <= 3; $i++)
                                        <div
                                            class="w-6 h-6 rounded-full border-2 flex items-center justify-center text-[9px] font-bold"
                                            style="
                                                background: var(--tmpl-surface);
                                                border-color: var(--tmpl-surface-elevated);
                                                color: var(--tmpl-muted);
                                            "
                                        >{{ chr(64 + $i + $spaceIndex) }}</div>
                                    @endfor
                                </div>
                                <button
                                    type="button"
                                    class="text-[11px] font-semibold px-3 py-1 rounded-lg transition-opacity hover:opacity-80"
                                    style="background: var(--tmpl-accent-soft); color: var(--tmpl-accent);"
                                >Gabung</button>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 3. EVENTS (4 upcoming events) -->
        <section id="events" class="pt-24 pb-20 border-t" style="border-color: color-mix(in oklch, var(--tmpl-border) 30%, transparent);">
            <div class="max-w-5xl mx-auto px-6">
                <p
                    class="text-[11px] tracking-[0.2em] uppercase mb-3"
                    style="font-family: var(--tmpl-font-mono); color: var(--tmpl-accent);"
                >EVENT</p>
                <h2 style="{{ $h2Style }}">Yang akan datang.</h2>
                <p class="mb-16" style="color: var(--tmpl-muted);">Online dan offline. Gratis.</p>

                <div class="space-y-3">
                    @foreach ($events as $event)
                        @php
                            $dateParts = explode(', ', $event['date']);
                            $eventDay = $dateParts[0] ?? '';
                            $eventDate = $dateParts[1] ?? '';
                        @endphp
                        <article
                            class="rounded-lg p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-all duration-200"
                            style="
                                background: var(--tmpl-surface);
                                border: 1px solid color-mix(in oklch, var(--tmpl-border) 30%, transparent);
                            "
                        >
                            <div class="flex items-start gap-4">
                                <div
                                    class="shrink-0 w-14 h-14 rounded-lg flex flex-col items-center justify-center"
                                    style="background: var(--tmpl-accent-soft);"
                                >
                                    <span class="text-[10px] font-bold" style="color: var(--tmpl-accent); font-family: var(--tmpl-font-mono);">{{ $eventDay }}</span>
                                    <span class="text-[10px]" style="color: color-mix(in oklch, var(--tmpl-muted) 85%, transparent); font-family: var(--tmpl-font-mono);">{{ $eventDate }}</span>
                                </div>
                                <div>
                                    <h3 class="text-base font-semibold mb-1" style="color: var(--tmpl-fg);">{{ $event['title'] }}</h3>
                                    <p class="text-sm" style="color: var(--tmpl-muted);">{{ $event['speaker'] }} &middot; {{ $event['time'] }}</p>
                                </div>
                            </div>
                            <button
                                type="button"
                                class="shrink-0 text-sm font-medium px-4 py-1.5 rounded-lg border transition-opacity hover:opacity-80"
                                style="
                                    border-color: color-mix(in oklch, var(--tmpl-accent) 40%, transparent);
                                    color: var(--tmpl-accent);
                                "
                            >RSVP &middot; {{ $event['rsvp'] }}</button>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 4. DISKUSI (5 thread previews) -->
        <section
            id="diskusi"
            class="pt-24 pb-20 border-t"
            style="
                border-color: color-mix(in oklch, var(--tmpl-border) 30%, transparent);
                background: var(--tmpl-surface);
            "
        >
            <div class="max-w-5xl mx-auto px-6">
                <p
                    class="text-[11px] tracking-[0.2em] uppercase mb-3"
                    style="font-family: var(--tmpl-font-mono); color: var(--tmpl-accent);"
                >DISKUSI</p>
                <h2 style="{{ $h2Style }}">Thread terbaru.</h2>
                <p class="mb-16" style="color: var(--tmpl-muted);">Dari semua space.</p>

                <div class="space-y-3">
                    @foreach ($threads as $thread)
                        <article
                            class="rounded-lg p-5 transition-all duration-200 cursor-pointer"
                            style="
                                background: var(--tmpl-surface-elevated);
                                border: 1px solid color-mix(in oklch, var(--tmpl-border) 20%, transparent);
                            "
                        >
                            <div class="flex items-start gap-3">
                                <div
                                    class="shrink-0 w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold"
                                    style="background: var(--tmpl-accent-soft); color: var(--tmpl-accent);"
                                >{{ $thread['avatar'] }}</div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                                        <span class="text-sm font-semibold" style="color: var(--tmpl-fg);">{{ $thread['author'] }}</span>
                                        <span
                                            class="text-[10px] px-2 py-0.5 rounded-full"
                                            style="
                                                background: color-mix(in oklch, var(--tmpl-accent-soft) 50%, transparent);
                                                color: var(--tmpl-accent);
                                                font-family: var(--tmpl-font-mono);
                                            "
                                        >{{ $thread['space'] }}</span>
                                        <span class="text-[11px]" style="color: color-mix(in oklch, var(--tmpl-muted) 82%, transparent); font-family: var(--tmpl-font-mono);">{{ $thread['time'] }}</span>
                                    </div>
                                    <h3 class="text-[15px] font-medium mb-2" style="color: var(--tmpl-fg);">{{ $thread['title'] }}</h3>
                                    <div class="flex items-center gap-4 text-[12px]" style="color: color-mix(in oklch, var(--tmpl-muted) 85%, transparent);">
                                        <span>{{ $thread['replies'] }} balasan</span>
                                        <span>{{ $thread['reactions'] }} reaksi</span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 5. TIER (3 pricing tiers) -->
        <section id="tier" class="pt-24 pb-20 border-t" style="border-color: color-mix(in oklch, var(--tmpl-border) 30%, transparent);">
            <div class="max-w-5xl mx-auto px-6">
                <p
                    class="text-[11px] tracking-[0.2em] uppercase text-center mb-3"
                    style="font-family: var(--tmpl-font-mono); color: var(--tmpl-accent);"
                >TIER</p>
                <h2 style="{{ $h2Style }} text-align: center;">Pilih yang cocok.</h2>
                <p class="mb-16 text-center" style="color: var(--tmpl-muted);">Mulai gratis. Upgrade kapan saja.</p>

                <div class="grid md:grid-cols-3 gap-4" data-reveal="stagger-children">
                    @foreach ($tiers as $tier)
                        <div
                            class="rounded-lg p-6 relative flex flex-col"
                            style="
                                background: {{ $tier['popular'] ? 'var(--tmpl-surface-elevated)' : 'var(--tmpl-surface)' }};
                                border: {{ $tier['popular'] ? '2px solid var(--tmpl-accent)' : '1px solid color-mix(in oklch, var(--tmpl-border) 30%, transparent)' }};
                            "
                        >
                            @if ($tier['popular'])
                                <span
                                    class="absolute -top-2.5 left-6 px-2 py-0.5 text-[10px] font-bold rounded"
                                    style="background: var(--tmpl-accent); color: var(--tmpl-accent-fg);"
                                >PALING POPULER</span>
                            @endif

                            <p class="text-sm mb-2" style="color: var(--tmpl-muted);">{{ $tier['name'] }}</p>
                            <p class="text-3xl font-semibold mb-1" style="color: var(--tmpl-fg);">
                                {{ $tier['price'] }}
                                @if ($tier['period'])
                                    <span class="text-sm font-normal" style="color: color-mix(in oklch, var(--tmpl-muted) 80%, transparent);">{{ $tier['period'] }}</span>
                                @endif
                            </p>
                            <p class="text-sm mb-6" style="color: var(--tmpl-muted);">{{ $tier['desc'] }}</p>

                            <ul class="space-y-2.5 mb-8 flex-1">
                                @foreach ($tier['features'] as $feature)
                                    <li
                                        class="flex items-start gap-2 text-sm"
                                        style="color: color-mix(in oklch, var(--tmpl-fg) 85%, transparent);"
                                    >
                                        <span class="mt-0.5 shrink-0" style="color: var(--tmpl-accent);">&#10003;</span>
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>

                            <button
                                type="button"
                                class="w-full py-2.5 rounded-lg text-sm font-semibold transition-opacity hover:opacity-90"
                                style="
                                    background: {{ $tier['popular'] ? 'var(--tmpl-accent)' : 'transparent' }};
                                    color: {{ $tier['popular'] ? 'var(--tmpl-accent-fg)' : 'var(--tmpl-accent)' }};
                                    border: {{ $tier['popular'] ? 'none' : '1px solid color-mix(in oklch, var(--tmpl-accent) 40%, transparent)' }};
                                "
                            >{{ $tier['cta'] }}</button>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 6. TIM (4 community leaders) -->
        <section
            class="pt-24 pb-20 border-t"
            style="
                border-color: color-mix(in oklch, var(--tmpl-border) 30%, transparent);
                background: var(--tmpl-surface);
            "
        >
            <div class="max-w-5xl mx-auto px-6">
                <p
                    class="text-[11px] tracking-[0.2em] uppercase mb-3"
                    style="font-family: var(--tmpl-font-mono); color: var(--tmpl-accent);"
                >TIM</p>
                <h2 style="{{ $h2Style }}">Yang menggerakkan.</h2>
                <p class="mb-16" style="color: var(--tmpl-muted);">Volunteer yang menjaga komunitas.</p>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4" data-reveal="stagger-children">
                    @foreach ($team as $person)
                        <article
                            class="rounded-lg p-5 text-center"
                            style="
                                background: var(--tmpl-surface-elevated);
                                border: 1px solid color-mix(in oklch, var(--tmpl-border) 20%, transparent);
                            "
                        >
                            <div
                                class="w-14 h-14 rounded-full mx-auto mb-3 flex items-center justify-center text-xl font-bold"
                                style="background: var(--tmpl-accent-soft); color: var(--tmpl-accent);"
                            >{{ $person['avatar'] }}</div>
                            <h3 class="text-sm font-semibold mb-0.5" style="color: var(--tmpl-fg);">{{ $person['name'] }}</h3>
                            <p class="text-[11px] font-medium mb-2" style="color: var(--tmpl-accent); font-family: var(--tmpl-font-mono);">{{ $person['role'] }}</p>
                            <p class="text-[13px] leading-relaxed" style="color: var(--tmpl-muted);">{{ $person['bio'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 7. FAQ -->
        <section class="pt-24 pb-20 border-t" style="border-color: color-mix(in oklch, var(--tmpl-border) 30%, transparent);">
            <div class="max-w-3xl mx-auto px-6">
                <p
                    class="text-[11px] tracking-[0.2em] uppercase text-center mb-3"
                    style="font-family: var(--tmpl-font-mono); color: var(--tmpl-accent);"
                >FAQ</p>
                <h2 style="{{ $h2Style }} text-align: center;">Pertanyaan umum.</h2>

                <div class="space-y-2">
                    @foreach ($faqs as $index => $faq)
                        <div
                            class="rounded-lg overflow-hidden transition-colors"
                            data-faq-item
                            style="
                                background: var(--tmpl-surface);
                                border: 1px solid color-mix(in oklch, var(--tmpl-border) 20%, transparent);
                            "
                        >
                            <button
                                type="button"
                                class="w-full text-left px-5 py-4 flex items-center justify-between gap-4"
                                data-faq-toggle
                                aria-expanded="false"
                                aria-controls="membership-2-faq-{{ $index }}"
                            >
                                <span class="text-sm font-medium" style="color: var(--tmpl-fg);">{{ $faq['q'] }}</span>
                                <span
                                    class="shrink-0 text-lg transition-transform duration-200"
                                    data-faq-icon
                                    style="color: var(--tmpl-muted); transform: rotate(0deg);"
                                >+</span>
                            </button>
                            <div
                                id="membership-2-faq-{{ $index }}"
                                class="px-5 pb-4 text-sm leading-relaxed"
                                data-faq-answer
                                hidden
                                style="color: var(--tmpl-muted);"
                            >{{ $faq['a'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 8. FOOTER -->
        <x-catalog.tmpl-footer
            data-reveal="fade-up"
            brand-name="Sinau Koding"
            variant="columns"
            accent="var(--tmpl-accent)"
            bg="var(--tmpl-surface)"
            text="var(--tmpl-fg)"
            signature="Komunitas developer Indonesia sejak 2021"
            :links="[
                ['label' => 'Spaces', 'href' => '#spaces'],
                ['label' => 'Event', 'href' => '#events'],
                ['label' => 'Diskusi', 'href' => '#diskusi'],
                ['label' => 'Harga', 'href' => '#tier'],
            ]"
        />

        <!-- WhatsApp FAB -->
        <x-catalog.tmpl-whatsapp-fab
            template-name="Sinau Koding"
            template-category="membership"
        />
    </div>
@endsection
