@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/portfolio-3.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/portfolio-3.js'])
@endpush

@section('content')
    @php
        $h1Style = 'font-family: var(--idx-display); font-size: var(--tmpl-h1); font-weight: 900; line-height: 0.95; letter-spacing: -0.04em; font-style: normal; color: var(--idx-fg);';
        $h2Style = 'font-family: var(--idx-display); font-size: var(--tmpl-h2); font-weight: 900; line-height: 1.05; letter-spacing: -0.04em; font-style: normal;';
        $monoStyle = 'font-family: var(--idx-mono);';

        $waUrl = 'https://wa.me/6285188627365?text=' . rawurlencode('Halo INDEKS, saya ingin bicara tentang proyek.');

        $navLinks = [
            ['label' => 'Karya', 'href' => '#karya'],
            ['label' => 'Layanan', 'href' => '#layanan'],
            ['label' => 'Manifesto', 'href' => '#manifesto'],
            ['label' => 'Tim', 'href' => '#tim'],
            ['label' => 'Kontak', 'href' => '#kontak'],
        ];

        $cases = [
            ['num' => '01', 'name' => '.Feast', 'project' => 'Turun Tangan', 'year' => 2024, 'tags' => ['Brand', 'Web'], 'desc' => 'Website tur band rock. 47 kota. Jadwal, tiket, langsung.', 'metric' => '120K tiket terjual'],
            ['num' => '02', 'name' => 'Hindia', 'project' => 'Menari Dengan Bayangan', 'year' => 2024, 'tags' => ['Web', 'Motion'], 'desc' => 'Visual album interaktif. Scroll = mendengarkan.', 'metric' => '2.1M page views'],
            ['num' => '03', 'name' => 'Sal Priadi', 'project' => 'Percakapan Publik', 'year' => 2023, 'tags' => ['Brand', 'Editorial'], 'desc' => 'Identitas seri podcast. Tipografi besar, warna jujur.', 'metric' => '8 episode, 340K pendengar'],
            ['num' => '04', 'name' => 'Pamungkas', 'project' => 'Solar', 'year' => 2023, 'tags' => ['Web', 'Motion'], 'desc' => 'Landing page album. Video, lirik bergerak, pre-order.', 'metric' => '18K pre-order dalam 2 minggu'],
            ['num' => '05', 'name' => 'Studio Antelope', 'project' => 'Arsip Visual', 'year' => 2024, 'tags' => ['Brand', 'Web'], 'desc' => 'Katalog film dokumenter. Filter tahun, genre, durasi.', 'metric' => '200+ film terarsip'],
            ['num' => '06', 'name' => 'Kedai Kopinet', 'project' => 'Menu Tanpa Omong Kosong', 'year' => 2023, 'tags' => ['Brand', 'Editorial'], 'desc' => 'Redesign menu kopi. Harga jelas, foto jujur.', 'metric' => '+31% penjualan bulan pertama'],
            ['num' => '07', 'name' => 'Hellprint', 'project' => 'Poster Archive', 'year' => 2022, 'tags' => ['Web', 'Editorial'], 'desc' => 'Database poster gig Indonesia. Cari kota, band, tahun.', 'metric' => '5.000+ poster terindeks'],
            ['num' => '08', 'name' => 'Kolektif Komunal', 'project' => 'Ruang Kerja Bersama', 'year' => 2022, 'tags' => ['Brand', 'Web'], 'desc' => 'Booking co-working Yogyakarta. Langsung, tanpa formulir.', 'metric' => '85% occupancy rate'],
        ];

        $caseTags = ['Semua'];
        foreach ($cases as $c) {
            foreach ($c['tags'] as $tag) {
                if (!in_array($tag, $caseTags, true)) {
                    $caseTags[] = $tag;
                }
            }
        }

        $services = [
            ['num' => '01', 'title' => 'Identitas Visual', 'desc' => 'Logo, warna, tipografi. Bukan hiasan. Fungsi.'],
            ['num' => '02', 'title' => 'Desain Web', 'desc' => 'Cepat, langsung, tanpa template.'],
            ['num' => '03', 'title' => 'Editorial', 'desc' => 'Buku, zine, katalog. Grid jujur. Cetak atau digital.'],
            ['num' => '04', 'title' => 'Pengembangan Web', 'desc' => 'Kode bersih, performa tinggi. Nuxt, Vue, Supabase.'],
        ];

        $manifesto = [
            'Kami membuat pekerjaan yang berbicara sendiri. Jika kamu perlu 20 slide untuk menjelaskan desain, desainnya belum selesai.',
            'Kami tidak bekerja untuk semua orang. Kami bekerja untuk yang tahu apa yang mereka mau. Yang aman? Cari studio lain.',
        ];

        $clients = [
            '.Feast', 'Hindia', 'Sal Priadi', 'Pamungkas',
            'Studio Antelope', 'Kedai Kopinet', 'Hellprint', 'Kolektif Komunal',
            'Rumah Sakit', 'Taman Ismail Marzuki', 'Jogja Records', 'Synchronize Fest',
        ];

        $team = [
            ['name' => 'Hana Kartika', 'role' => 'Pendiri / Tipografi', 'bio' => 'Mantan dosen ISI Yogyakarta. Spesialis huruf dan tata letak. Satu huruf yang benar lebih kuat dari seribu elemen.'],
            ['name' => 'Reza Aditya', 'role' => 'Pendiri / Kode', 'bio' => 'Full-stack developer. Membangun sistem, bukan halaman. Vue, Nuxt, Supabase.'],
            ['name' => 'Gilang Pratama', 'role' => 'Suara & Audio', 'bio' => 'Sound designer. Sonik identitas untuk brand dan ruang. 3 museum, 12 band.'],
            ['name' => 'Sekar Wangi', 'role' => 'Editorial', 'bio' => 'Penulis dan editor. Naskah, buku, konten digital. Setiap kata punya alasan.'],
        ];
    @endphp

    <div
        class="min-h-screen antialiased idx-page"
        data-preview-root="portfolio-3"
        style="--tmpl-bg: oklch(99% 0.005 80); --tmpl-fg: oklch(8% 0.005 80); --tmpl-muted: oklch(30% 0.005 80); --tmpl-border: oklch(90% 0.005 80); --tmpl-surface: oklch(98% 0.005 80); --tmpl-surface-elevated: oklch(99% 0.005 80); --tmpl-accent: oklch(58% 0.24 25); --tmpl-accent-soft: oklch(92% 0.08 25); --tmpl-accent-fg: oklch(99% 0.005 80); --tmpl-bg-elevated: oklch(99% 0.005 80); --tmpl-font-display: 'Inter', system-ui, sans-serif; --tmpl-font-body: 'Inter', system-ui, sans-serif; --tmpl-font-mono: 'Space Mono', monospace; --tmpl-h1: clamp(3rem, 7vw, 6.5rem); --tmpl-h2: clamp(2rem, 4vw, 3rem); --tmpl-body-size: clamp(0.95rem, 1vw, 1rem); --tmpl-body-line-height: 1.5; --idx-accent: #FF0000; --idx-bg: #FAFAFA; --idx-fg: #0A0A0A; --idx-muted: #4D4D4D; --idx-border: #E5E5E5; --idx-surface: #F5F5F5; --idx-mono: 'Space Mono', monospace; --idx-display: 'Inter', sans-serif; background: var(--idx-bg); color: var(--idx-fg); font-family: var(--idx-mono); font-size: 14px; line-height: 1.5;"
    >
        <x-catalog.tmpl-navbar
            brand="INDEKS"
            :links="$navLinks"
            accent="#FF0000"
            bg="#FAFAFA"
            text="#0A0A0A"
            variant="solid"
            force-mode="light"
            :show-theme-toggle="false"
        />

        <!-- ============================================================ -->
        <!-- 1. HERO - Massive Inter Black -->
        <!-- ============================================================ -->
        <section id="top" class="relative overflow-hidden" style="min-height: 100svh; view-transition-name: hero-portfolio-3;">
            <!-- 3D canvas behind text -->
            <div class="absolute inset-0 z-0" data-idx-canvas style="pointer-events: none;"></div>
            <div class="relative z-10 w-full" style="padding: 8rem 2rem 5rem;">
                <div data-idx-skeleton>
                    <div style="height: 1.5rem; width: 10rem; background: var(--idx-border); margin-bottom: 2rem;"></div>
                    <div style="height: 5rem; width: 80%; background: var(--idx-border); margin-bottom: 1rem;"></div>
                    <div style="height: 5rem; width: 60%; background: var(--idx-border); margin-bottom: 2rem;"></div>
                    <div style="height: 1rem; width: 50%; background: var(--idx-border);"></div>
                </div>
                <div data-idx-content hidden>
                    <p style="font-family: var(--idx-mono); font-size: 11px; letter-spacing: 0.3em; text-transform: uppercase; color: var(--idx-accent); margin-bottom: 2rem;">
                        Yogyakarta, Indonesia &middot; 2021
                    </p>
                    <h1 style="{{ $h1Style }} margin-bottom: 1.5rem;">
                        INI BUKAN<br>PORTOFOLIO.<br>INI MANIFESTO.
                    </h1>
                    <p style="font-family: var(--idx-mono); font-size: 14px; max-width: 480px; color: var(--idx-muted); margin-bottom: 2.5rem; line-height: 1.6;">
                        47 proyek. 12 klien. 0 pitch deck.
                    </p>
                    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                        <a
                            href="#karya"
                            data-scroll-to="#karya"
                            style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: var(--idx-accent); color: #fff; font-family: var(--idx-mono); font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.15em; text-decoration: none; border: none; cursor: pointer;"
                        >Lihat Karya &darr;</a>
                        <a
                            href="{{ $waUrl }}"
                            target="_blank"
                            rel="noopener"
                            style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: transparent; color: var(--idx-fg); font-family: var(--idx-mono); font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.15em; text-decoration: none; border: 2px solid var(--idx-fg); cursor: pointer;"
                        >Hubungi &rarr;</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============================================================ -->
        <!-- 2. STUDI KASUS - 8 cards, flat grid -->
        <!-- ============================================================ -->
        <section id="karya" style="border-top: 2px solid var(--idx-fg);" data-reveal="fade-up">
            <div style="padding: 5rem 2rem;">
                <!-- Section header -->
                <div style="display: flex; align-items: baseline; justify-content: space-between; margin-bottom: 3rem; flex-wrap: wrap; gap: 1rem;" data-reveal="fade-up">
                    <div>
                        <span style="font-family: var(--idx-mono); font-size: 11px; letter-spacing: 0.3em; text-transform: uppercase; color: var(--idx-accent);">01</span>
                        <h2 style="{{ $h2Style }} margin-top: 0.5rem;">Studi Kasus</h2>
                    </div>
                    <!-- Filter -->
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        @foreach ($caseTags as $tag)
                            @php $isActive = $tag === 'Semua'; @endphp
                            <button
                                type="button"
                                data-idx-filter="{{ $tag }}"
                                aria-pressed="{{ $isActive ? 'true' : 'false' }}"
                                style="font-family: var(--idx-mono); font-size: 11px; letter-spacing: 0.15em; text-transform: uppercase; padding: 0.4rem 0.8rem; border: {{ $isActive ? '2px solid var(--idx-accent)' : '1px solid var(--idx-border)' }}; background: {{ $isActive ? 'var(--idx-accent)' : 'transparent' }}; color: {{ $isActive ? '#fff' : 'var(--idx-muted)' }}; cursor: pointer; transition: all 150ms ease;"
                            >{{ $tag }}</button>
                        @endforeach
                    </div>
                </div>
                <!-- Case grid - 2-col desktop, 1-col mobile -->
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 480px), 1fr)); gap: 0;" data-reveal="stagger-children">
                    @foreach ($cases as $c)
                        <article
                            class="case-card"
                            data-idx-case
                            data-idx-tags="{{ implode(',', $c['tags']) }}"
                            data-glitch-card
                            style="padding: 2rem; border-top: 1px solid var(--idx-border); cursor: pointer; transition: background 150ms ease; position: relative; overflow: hidden;"
                        >
                            <!-- Glitch overlay -->
                            <div
                                class="glitch-overlay"
                                data-glitch-overlay
                                hidden
                                style="position: absolute; inset: 0; background: var(--idx-accent); opacity: 0.03; pointer-events: none;"
                            ></div>
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                                <span style="font-family: var(--idx-mono); font-size: 48px; font-weight: 700; line-height: 1; color: var(--idx-border);">{{ $c['num'] }}</span>
                                <span style="font-family: var(--idx-mono); font-size: 12px; color: var(--idx-muted);">{{ $c['year'] }}</span>
                            </div>
                            <p style="font-family: var(--idx-mono); font-size: 10px; letter-spacing: 0.2em; text-transform: uppercase; color: var(--idx-accent); margin-bottom: 0.5rem;">
                                {{ $c['name'] }}
                            </p>
                            <h3 style="font-family: var(--idx-display); font-size: clamp(1.5rem, 3vw, 2rem); font-weight: 900; line-height: 1.1; letter-spacing: -0.03em; margin-bottom: 0.75rem;">
                                {{ $c['project'] }}
                            </h3>
                            <p style="font-family: var(--idx-mono); font-size: 13px; color: var(--idx-muted); margin-bottom: 1rem; line-height: 1.6;">
                                {{ $c['desc'] }}
                            </p>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div style="display: flex; gap: 0.5rem;">
                                    @foreach ($c['tags'] as $tag)
                                        <span style="font-family: var(--idx-mono); font-size: 10px; letter-spacing: 0.15em; text-transform: uppercase; padding: 0.2rem 0.5rem; border: 1px solid var(--idx-border); color: var(--idx-muted);">{{ $tag }}</span>
                                    @endforeach
                                </div>
                                <span style="font-family: var(--idx-mono); font-size: 12px; font-weight: 700; color: var(--idx-accent);">
                                    {{ $c['metric'] }}
                                </span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ============================================================ -->
        <!-- 3. LAYANAN - 4 items -->
        <!-- ============================================================ -->
        <section id="layanan" style="border-top: 2px solid var(--idx-fg);" data-reveal="fade-up">
            <div style="padding: 5rem 2rem;">
                <span style="font-family: var(--idx-mono); font-size: 11px; letter-spacing: 0.3em; text-transform: uppercase; color: var(--idx-accent);">02</span>
                <h2 style="{{ $h2Style }} margin-top: 0.5rem; margin-bottom: 3rem;">Layanan</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 260px), 1fr)); gap: 0;" data-reveal="stagger-children">
                    @foreach ($services as $s)
                        <div style="padding: 2rem; border: 1px solid var(--idx-border); margin: -0.5px;">
                            <span style="font-family: var(--idx-mono); font-size: 36px; font-weight: 700; line-height: 1; color: var(--idx-accent); display: block; margin-bottom: 1rem;">
                                {{ $s['num'] }}
                            </span>
                            <h3 style="font-family: var(--idx-display); font-size: 1.25rem; font-weight: 900; letter-spacing: -0.02em; margin-bottom: 0.75rem;">
                                {{ $s['title'] }}
                            </h3>
                            <p style="font-family: var(--idx-mono); font-size: 13px; color: var(--idx-muted); line-height: 1.6;">
                                {{ $s['desc'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ============================================================ -->
        <!-- 4. MANIFESTO - 2 paragraphs -->
        <!-- ============================================================ -->
        <section id="manifesto" style="border-top: 2px solid var(--idx-fg); background: var(--idx-fg); color: var(--idx-bg);" data-reveal="fade-up">
            <div style="padding: 5rem 2rem;">
                <span style="font-family: var(--idx-mono); font-size: 11px; letter-spacing: 0.3em; text-transform: uppercase; color: var(--idx-accent);">03</span>
                <h2 style="{{ $h2Style }} margin-top: 0.5rem; margin-bottom: 3rem;">Manifesto</h2>
                @foreach ($manifesto as $i => $p)
                    <div style="margin-bottom: 3rem;">
                        <span style="font-family: var(--idx-mono); font-size: 64px; font-weight: 700; line-height: 1; color: var(--idx-accent); opacity: 0.3; display: block; margin-bottom: 1rem;">
                            {{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <p style="font-family: var(--idx-mono); font-size: 14px; line-height: 1.7; opacity: 0.9;">
                            {{ $p }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- ============================================================ -->
        <!-- 5. KLIEN - flat list -->
        <!-- ============================================================ -->
        <section style="border-top: 2px solid var(--idx-fg);" data-reveal="fade-up">
            <div style="padding: 5rem 2rem;">
                <span style="font-family: var(--idx-mono); font-size: 11px; letter-spacing: 0.3em; text-transform: uppercase; color: var(--idx-accent);">04</span>
                <h2 style="{{ $h2Style }} margin-top: 0.5rem; margin-bottom: 3rem;">Klien</h2>
                <div style="display: flex; flex-wrap: wrap; gap: 0;">
                    @foreach ($clients as $client)
                        <span
                            class="client-item"
                            style="font-family: var(--idx-mono); font-size: 14px; padding: 1rem 1.5rem; border: 1px solid var(--idx-border); color: var(--idx-muted); transition: color 150ms ease, border-color 150ms ease; cursor: default;"
                        >{{ $client }}</span>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ============================================================ -->
        <!-- 6. TIM - 4 founders -->
        <!-- ============================================================ -->
        <section id="tim" style="border-top: 2px solid var(--idx-fg);" data-reveal="fade-up">
            <div style="padding: 5rem 2rem;">
                <span style="font-family: var(--idx-mono); font-size: 11px; letter-spacing: 0.3em; text-transform: uppercase; color: var(--idx-accent);">05</span>
                <h2 style="{{ $h2Style }} margin-top: 0.5rem; margin-bottom: 3rem;">Tim</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 260px), 1fr)); gap: 0;" data-reveal="stagger-children">
                    @foreach ($team as $i => $m)
                        <div style="padding: 2rem; border: 1px solid var(--idx-border); margin: -0.5px;">
                            <span style="font-family: var(--idx-mono); font-size: 48px; font-weight: 700; line-height: 1; color: var(--idx-border); display: block; margin-bottom: 1.5rem;">
                                {{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <h3 style="font-family: var(--idx-display); font-size: 1.25rem; font-weight: 900; letter-spacing: -0.02em; margin-bottom: 0.25rem;">
                                {{ $m['name'] }}
                            </h3>
                            <p style="font-family: var(--idx-mono); font-size: 11px; letter-spacing: 0.15em; text-transform: uppercase; color: var(--idx-accent); margin-bottom: 1rem;">
                                {{ $m['role'] }}
                            </p>
                            <p style="font-family: var(--idx-mono); font-size: 13px; color: var(--idx-muted); line-height: 1.6;">
                                {{ $m['bio'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ============================================================ -->
        <!-- 7. KONTAK -->
        <!-- ============================================================ -->
        <section id="kontak" style="border-top: 2px solid var(--idx-fg);" data-reveal="scale">
            <div style="padding: 5rem 2rem;">
                <span style="font-family: var(--idx-mono); font-size: 11px; letter-spacing: 0.3em; text-transform: uppercase; color: var(--idx-accent);">06</span>
                <h2 style="{{ $h2Style }} margin-top: 0.5rem; margin-bottom: 2rem;">Kontak</h2>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
                    <div>
                        <p style="font-family: var(--idx-mono); font-size: 14px; line-height: 1.8;">
                            hello@indeks.id<br>
                            +62 274 555 1234
                        </p>
                        <a
                            href="{{ $waUrl }}"
                            target="_blank"
                            rel="noopener"
                            style="display: inline-flex; align-items: center; gap: 0.5rem; margin-top: 1.5rem; padding: 0.75rem 1.5rem; background: var(--idx-accent); color: #fff; font-family: var(--idx-mono); font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.15em; text-decoration: none;"
                        >Chat WhatsApp &rarr;</a>
                    </div>
                    <div>
                        <p style="font-family: var(--idx-mono); font-size: 14px; line-height: 1.8;">
                            Jl. Malioboro No. 42<br>
                            Yogyakarta 55213<br>
                            Indonesia
                        </p>
                        <p style="font-family: var(--idx-mono); font-size: 12px; color: var(--idx-muted); margin-top: 1rem;">
                            Senin-Jumat, 09.00-18.00 WIB
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============================================================ -->
        <!-- 8. FOOTER -->
        <!-- ============================================================ -->
        <footer style="border-top: 2px solid var(--idx-fg); padding: 2rem 2rem;" data-reveal="fade-up">
            <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem;">
                <span style="font-family: var(--idx-mono); font-size: 11px; letter-spacing: 0.15em; text-transform: uppercase; color: var(--idx-muted);">
                    &copy; {{ date('Y') }} INDEKS &middot; Yogyakarta
                </span>
                <span style="font-family: var(--idx-mono); font-size: 11px; letter-spacing: 0.15em; text-transform: uppercase; color: var(--idx-muted);">
                    Template by AjoClub
                </span>
            </div>
        </footer>

        <!-- WhatsApp FAB -->
        <x-catalog.tmpl-whatsapp-fab
            template-name="INDEX"
            template-category="portfolio"
        />
    </div>
@endsection
