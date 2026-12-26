@extends('layouts.preview')

@push('preview-styles')
    @vite(['resources/css/catalog/previews/architecture-1.css'])
@endpush

@push('preview-scripts')
    @vite(['resources/js/catalog/previews/architecture-1.js'])
@endpush

@section('content')
    @php
        $h1Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h1); font-weight: 500; line-height: 1.02; letter-spacing: -0.02em; font-style: italic;';
        $h2Style = 'font-family: var(--tmpl-font-display); font-size: var(--tmpl-h2); font-weight: 500; line-height: 1.05; letter-spacing: -0.02em; font-style: italic;';
        $monoStyle = 'font-family: var(--tmpl-font-mono);';

        $navLinks = [
            ['label' => 'Studi', 'href' => '#hero'],
            ['label' => 'Proyek', 'href' => '#proyek'],
            ['label' => 'Proses', 'href' => '#proses'],
            ['label' => 'Tim', 'href' => '#tim'],
            ['label' => 'Pengakuan', 'href' => '#pengakuan'],
            ['label' => 'Kontak', 'href' => '#kontak'],
        ];

        $projects = [
            [
                'name' => 'KS House', 'slug' => 'ks-house', 'year' => '2024', 'location' => 'Dago Atas, Bandung',
                'type' => 'Residensial', 'status' => 'Terbangun', 'area' => '320 m²',
                'desc' => 'Rumah tinggal di kontur landai 8 meter, view utara ke hutan kota. Batu paras lokal, kayu jati reclaimed, bata ekspos untuk fasad belakang.',
            ],
            [
                'name' => 'TR Pavilion', 'slug' => 'tr-pavilion', 'year' => '2023', 'location' => 'Ubud, Bali',
                'type' => 'Residensial', 'status' => 'Terbangun', 'area' => '180 m²',
                'desc' => 'Paviliun terbuka di tepi sawah, struktur bambu petung dan atap alang-alang. Mezzanine 4.2 meter menangkap angin barat, dinding geser kayu meranti buka tutup penuh.',
            ],
            [
                'name' => 'EL Atelier', 'slug' => 'el-atelier', 'year' => '2025', 'location' => 'Pejaten, Jakarta Selatan',
                'type' => 'Komersial', 'status' => 'Dalam proses', 'area' => '450 m²',
                'desc' => 'Atelier dan showroom 2 lantai, fasad beton cetak dengan bukaan vertikal. Lantai dasar galeri, mezzanine ruang kerja tim 8 orang dengan skylight.',
            ],
            [
                'name' => 'RP Reading Room', 'slug' => 'rp-reading-room', 'year' => '2022', 'location' => 'Salatiga, Jawa Tengah',
                'type' => 'Publik', 'status' => 'Terbangun', 'area' => '220 m²',
                'desc' => 'Ruang baca komunitas di samping gereja lama, struktur baja ringan dinding kaca penuh. Rak terbuka 18 meter untuk 4.200 buku, furnitur kayu jati Jepara.',
            ],
            [
                'name' => 'ND Guest Wing', 'slug' => 'nd-guest-wing', 'year' => '2025', 'location' => 'Ubud, Bali',
                'type' => 'Interior', 'status' => 'Konsep', 'area' => '90 m²',
                'desc' => 'Guest wing ke villa existing, 2 suite tidur kamar mandi outdoor. Lantai batu Karangasem, dinding plester tanah liat, skylight timur.',
            ],
            [
                'name' => 'BH Coastal Retreat', 'slug' => 'bh-coastal-retreat', 'year' => '2024', 'location' => 'Pantai Selatan, Lombok',
                'type' => 'Residensial', 'status' => 'Konsep', 'area' => '240 m²',
                'desc' => 'Vila tepi pantai 5 bungalow terhubung deck kayu ulin. Atap jerami struktur bambu, air sumur dangkal 14 meter, septic biofilter.',
            ],
        ];

        $process = [
            [
                'step' => '01', 'title' => 'Brief', 'weeks' => 'Minggu 1–3',
                'desc' => 'Kami tidak gambar dulu. Kami datang ke tempat, berjalan keliling, bicara dengan penghuni - menggali rutinitas, bukan selera.',
                'deliverables' => ['Site visit 2–3x', 'Wawancara penghuni', 'Dokumen brief', 'Kajian tapak awal'],
            ],
            [
                'step' => '02', 'title' => 'Konsep', 'weeks' => 'Minggu 4–6',
                'desc' => 'Dari brief, kami rumuskan orientasi terhadap matahari, hubungan ruang dengan tapak, dan material utama. Bukan moodboard Pinterest.',
                'deliverables' => ['Tiga keputusan utama', 'Sketsa konsep 5–7 halaman', 'Estimasi biaya kasar', 'Pertemuan alignment klien'],
            ],
            [
                'step' => '03', 'title' => 'Sketsa', 'weeks' => 'Minggu 7–12',
                'desc' => 'Sketsa tangan, bukan render. Gambar tangan masih paling jujur tentang niat. Denah dan potongan direvisi minimal 4 kali.',
                'deliverables' => ['Sketsa tangan 30–50 lembar', 'Denah layout final', 'Potongan arsitektural', 'Material schedule'],
            ],
            [
                'step' => '04', 'title' => 'Model', 'weeks' => 'Minggu 13–20',
                'desc' => 'Gambar kerja teknis lengkap: struktur, ME, plumbing. Koordinasi insinyur dan kontraktor. Maket fisik A3 presentasi akhir.',
                'deliverables' => ['Gambar kerja 80–120 halaman', 'Spesifikasi teknis lengkap', 'Maket fisik 1:50', 'RAB detail'],
            ],
            [
                'step' => '05', 'title' => 'Konstruksi', 'weeks' => 'Bulan 5–14',
                'desc' => 'Supervisi mingguan di lapangan. Kami datang setiap Selasa, bertemu mandor, cek apakah gambar kerja masih relevan.',
                'deliverables' => ['Supervisi mingguan', 'Site meeting 2x sebulan', 'Laporan progres foto', 'Serah terima final dengan punch list'],
            ],
        ];

        $team = [
            ['name' => 'Rio Hardja, S.T., IAI', 'role' => 'Principal Architect', 'bio' => '15 tahun praktik. Lulusan ITB 2009. Riset material lokal Pulau Jawa dipublikasikan di A+U 2019.'],
            ['name' => 'Mira Sukma, S.T.', 'role' => 'Design Director', 'bio' => '12 tahun praktik. Lulusan University of Melbourne. Pernah di Denton Corker Marshall dan WOHA Singapura.'],
            ['name' => 'Bagas Wiratama', 'role' => 'Senior Architect', 'bio' => '9 tahun praktik. Lulusan UNPAR. Sebelumnya di SHAU Bandung. Menangani gambar kerja dan detail konstruksi.'],
            ['name' => 'Citra Larasati, S.T.', 'role' => 'Interior Lead', 'bio' => '10 tahun praktik. Lulusan ISI Yogyakarta. Setiap interior dimulai dengan riset material dari pengrajin lokal.'],
            ['name' => 'Doni Saputra, S.T.', 'role' => 'Project Architect', 'bio' => '7 tahun praktik. Lulusan UGM. Koordinasi lapangan dan gambar teknis eksekusi.'],
            ['name' => 'Hana Pertiwi, S.T., M.Ar.', 'role' => 'Sustainability Lead', 'bio' => '6 tahun praktik. Magister arsitektur dari TU Delft. Riset carbon-storing material untuk bangunan tropis.'],
            ['name' => 'Reza Maulana', 'role' => 'Visualization', 'bio' => '4 tahun praktik. Lulusan ITENAS. Gambar tangan, model fisik, render. Setiap presentasi pakai maket minimal A3.'],
            ['name' => 'Aisha Karina', 'role' => 'Junior Architect', 'bio' => '2 tahun praktik. Lulusan ITB 2023. Pertama kali masuk lewat magang. Tugas: gambar kerja, survey lapangan, maket.'],
            ['name' => 'Yusuf Pratama', 'role' => 'Construction Liaison', 'bio' => '20 tahun di lapangan. Lulusan STM. Pernah mandor di 14 proyek residensial.'],
            ['name' => 'Sinta Maharani, S.E.', 'role' => 'Studio Manager', 'bio' => '8 tahun praktik. Lulusan Unisba. Anggaran, jadwal, vendor, pembayaran. Yang jaga agar studio tidak telat bayar tukang.'],
        ];

        $recognition = [
            ['pub' => 'Awwwards', 'award' => 'Site of the Day', 'year' => '2025', 'project' => 'TR Pavilion'],
            ['pub' => 'ArchDaily', 'award' => 'Building of the Year, Longlist', 'year' => '2024', 'project' => 'KS House'],
            ['pub' => 'Dezeen', 'award' => 'Awards, Longlist', 'year' => '2024', 'project' => 'RP Reading Room'],
            ['pub' => 'World Architecture Festival', 'award' => 'Shortlisted, House', 'year' => '2023', 'project' => 'KS House'],
            ['pub' => 'AD100', 'award' => 'Studio Listing', 'year' => '2024', 'project' => 'Archiry Studio'],
            ['pub' => 'Indonesia Design', 'award' => 'Best Residential Architecture', 'year' => '2023', 'project' => 'TR Pavilion'],
            ['pub' => 'Domus', 'award' => 'International Selection', 'year' => '2024', 'project' => 'RP Reading Room'],
            ['pub' => 'Frame Awards', 'award' => 'Longlist, Civic', 'year' => '2022', 'project' => 'RP Reading Room'],
            ['pub' => 'IAI', 'award' => 'Award for Emerging Practice', 'year' => '2022', 'project' => 'Archiry Studio'],
            ['pub' => 'Architecture MasterPrize', 'award' => 'Winner, Restoration', 'year' => '2022', 'project' => 'RP Reading Room'],
            ['pub' => 'Architizer A+ Awards', 'award' => 'Jury Winner, Private House', 'year' => '2024', 'project' => 'TR Pavilion'],
            ['pub' => 'Archello', 'award' => 'Featured Project', 'year' => '2023', 'project' => 'BH Coastal Retreat'],
        ];

        $press = [
            ['pub' => 'ArchDaily', 'headline' => 'KS House, a Bandung residence built around reclaimed teak', 'year' => '2024'],
            ['pub' => 'Domus', 'headline' => 'Reading Room in Salatiga: civic architecture at 220 m²', 'year' => '2024'],
            ['pub' => 'Indonesia Design', 'headline' => 'Studio Arsitektur Bandung yang menolak 80% kliennya', 'year' => '2024'],
            ['pub' => 'CNN Indonesia', 'headline' => 'Paviliun bambu di Ubud: studi kasus material lokal', 'year' => '2023'],
            ['pub' => 'Kompas', 'headline' => 'Piala IAI 2022 untuk praktik arsitektur muda Bandung', 'year' => '2022'],
            ['pub' => 'Tropicalia Magazine', 'headline' => 'Carbon-storing bamboo, case study by Hana Pertiwi', 'year' => '2023'],
        ];

        $filterYearOptions = ['2018', '2019', '2020', '2021', '2022', '2023', '2024', '2025'];
        $filterTypeOptions = ['Residensial', 'Komersial', 'Publik', 'Interior'];
        $filterStatusOptions = ['Terbangun', 'Dalam proses', 'Konsep'];

        $teamGradients = [
            'linear-gradient(135deg, oklch(72% 0.11 80), oklch(58% 0.08 60))',
            'linear-gradient(135deg, oklch(65% 0.09 75), oklch(45% 0.06 250))',
            'linear-gradient(135deg, oklch(78% 0.08 85), oklch(55% 0.10 70))',
            'linear-gradient(135deg, oklch(60% 0.12 78), oklch(80% 0.06 90))',
            'linear-gradient(135deg, oklch(50% 0.08 250), oklch(72% 0.11 80))',
            'linear-gradient(135deg, oklch(84% 0.07 85), oklch(58% 0.13 75))',
            'linear-gradient(135deg, oklch(45% 0.06 60), oklch(72% 0.11 80))',
            'linear-gradient(135deg, oklch(72% 0.11 80), oklch(92% 0.04 85))',
            'linear-gradient(135deg, oklch(38% 0.04 250), oklch(65% 0.09 75))',
            'linear-gradient(135deg, oklch(75% 0.09 82), oklch(50% 0.08 60))',
        ];

        $contactFields = [
            ['key' => 'name', 'label' => 'Nama lengkap', 'type' => 'text', 'placeholder' => 'Nama Anda', 'required' => true],
            ['key' => 'email', 'label' => 'Email', 'type' => 'email', 'placeholder' => 'email@anda.com', 'required' => true],
            ['key' => 'location', 'label' => 'Lokasi proyek', 'type' => 'text', 'placeholder' => 'Kota atau alamat'],
            ['key' => 'story', 'label' => 'Cerita tempatnya', 'type' => 'textarea', 'placeholder' => 'Apa yang ingin Anda bangun, di mana, untuk siapa.', 'required' => true],
        ];

        $budgetOptions = [
            '< Rp 500 juta',
            'Rp 500 juta – 2 miliar',
            'Rp 2 miliar – 10 miliar',
            '> Rp 10 miliar',
            'Belum tahu',
        ];

        $statusColor = static fn (string $status): string => match ($status) {
            'Terbangun' => 'var(--archiry-green)',
            'Dalam proses' => 'var(--tmpl-accent)',
            default => 'var(--tmpl-muted)',
        };
    @endphp

    <div
        class="archiry"
        data-preview-root="architecture-1"
        style="--tmpl-bg: oklch(98% 0.01 80); --tmpl-fg: oklch(18% 0.02 60); --tmpl-muted: oklch(45% 0.02 60); --tmpl-border: oklch(90% 0.01 80); --tmpl-surface: oklch(96% 0.01 80); --tmpl-surface-elevated: oklch(99% 0.01 80); --tmpl-accent: oklch(50% 0.08 60); --tmpl-accent-soft: oklch(92% 0.04 60); --tmpl-accent-fg: oklch(99% 0.01 80); --tmpl-bg-elevated: oklch(99% 0.01 80); --tmpl-font-display: 'Cormorant Garamond', 'Playfair Display', Georgia, serif; --tmpl-font-body: 'Inter', system-ui, sans-serif; --tmpl-font-mono: 'JetBrains Mono', monospace; --tmpl-h1: clamp(3rem, 7.5vw, 6.5rem); --tmpl-h2: clamp(2.25rem, 4.5vw, 3.5rem); --tmpl-body-size: clamp(0.95rem, 1vw, 1rem); --tmpl-body-line-height: 1.6; background: oklch(98% 0.01 80); color: oklch(18% 0.02 60); font-family: 'Inter', system-ui, sans-serif; font-size: clamp(0.95rem, 1vw, 1rem); line-height: 1.6;"
    >
        <a class="skip-link" href="#main" style="position: absolute; left: -9999px">Lewat ke konten</a>

        <x-catalog.tmpl-navbar
            brand="Archiry"
            :links="$navLinks"
            accent="var(--tmpl-accent)"
            variant="glass"
            :show-theme-toggle="false"
            force-mode="light"
        />

        <div id="main" tabindex="-1">
            <!-- SECTION 1 - 3D + HERO -->
            <section id="hero" data-section class="archiry-hero" style="min-height: 100dvh; view-transition-name: hero-architecture-1">
                <div class="archiry-hero__3d">
                    <x-catalog.tmpl-experience-canvas
                        preset="case-timeline"
                        accent="#8B7355"
                        intensity="calm"
                        label="Archiry 3D scene"
                    />
                </div>

                <p class="archiry-mono-top" style="{{ $monoStyle }}">01 / 08</p>
                <p class="archiry-mono-top archiry-mono-top--right" style="{{ $monoStyle }}">
                    Studi arsitektur &middot; Bandung &middot; 2018 hingga sekarang
                </p>

                <div class="archiry-hero__content">
                    <div data-hero-reveal>
                        <h1 class="archiry-h1" style="{{ $h1Style }} font-size: clamp(4.5rem, 10vw, 11rem); line-height: 0.95; letter-spacing: -0.025em;">
                            Rumah yang<br>menghormati<br>tempatnya.
                        </h1>
                        <p class="archiry-hero__sub">
                            Studio kecil 10 orang di Bandung. Residensial, komersial, publik, interior. Seluruh Indonesia sejak 2018.
                        </p>
                        <div class="archiry-hero__tags" style="{{ $monoStyle }}">
                            Residensial &middot; Komersial &middot; Publik &middot; Interior
                        </div>
                        <div class="archiry-hero__cta">
                            <a href="#proyek" class="archiry-btn archiry-btn--primary">
                                Lihat proyek terpilih
                                <span aria-hidden="true">&darr;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="archiry-scroll-cue" style="{{ $monoStyle }}">
                    <span class="archiry-scroll-cue__line"></span>
                    <span class="archiry-scroll-cue__dot"></span>
                    <span class="archiry-scroll-cue__label">Scroll</span>
                </div>
            </section>

            <!-- SECTION 2 - ABOUT -->
            <section id="studi" data-section class="archiry-about">
                <p class="archiry-section-label" style="{{ $monoStyle }}">01 / 06 &middot; Studio</p>
                <h2 style="{{ $h2Style }}" class="archiry-section-h2">
                    Arsitektur<br>yang tumbuh<br>dari tempat.
                </h2>
                <div class="archiry-about__body">
                    <p>Arsitektur yang baik tumbuh dari tempat, iklim, dan cara penghuninya hidup. Bentuk bangunan mengikuti matahari, angin, dan kemiringan tanah - bukan estetika dari majalah luar negeri.</p>
                    <p>Material lokal bukan gimmick. Batu paras Jawa Tengah, kayu jati Jepara, bambu petung Sumatera. Dipilih karena tahan lama, tersedia di tempat, dan punya cerita.</p>
                    <p>Kami menolak 80% klien. Bukan sombong - tapi tidak semua proyek cocok dengan cara kami kerja. Yang kami ambil, kami kerjakan penuh sampai serah terima.</p>
                </div>
            </section>

            <!-- SECTION 3 - PROJECTS -->
            <section id="proyek" data-section class="archiry-projects">
                <p class="archiry-section-label" style="{{ $monoStyle }}">02 / 06 &middot; Proyek</p>
                <h2 style="{{ $h2Style }}" class="archiry-section-h2">
                    Proyek<br>terpilih.
                </h2>

                <!-- Filter chips (3 axes) -->
                <div class="archiry-filters">
                    <div class="archiry-filter-group">
                        <p class="archiry-filter-label" style="{{ $monoStyle }}">Tahun</p>
                        <div class="archiry-filter-chips">
                            @foreach ($filterYearOptions as $year)
                                <button
                                    type="button"
                                    class="archiry-chip"
                                    data-filter-group="year"
                                    data-filter-value="{{ $year }}"
                                    aria-pressed="false"
                                >{{ $year }}</button>
                            @endforeach
                        </div>
                    </div>
                    <div class="archiry-filter-group">
                        <p class="archiry-filter-label" style="{{ $monoStyle }}">Tipe</p>
                        <div class="archiry-filter-chips">
                            @foreach ($filterTypeOptions as $type)
                                <button
                                    type="button"
                                    class="archiry-chip"
                                    data-filter-group="type"
                                    data-filter-value="{{ $type }}"
                                    aria-pressed="false"
                                >{{ $type }}</button>
                            @endforeach
                        </div>
                    </div>
                    <div class="archiry-filter-group">
                        <p class="archiry-filter-label" style="{{ $monoStyle }}">Status</p>
                        <div class="archiry-filter-chips">
                            @foreach ($filterStatusOptions as $status)
                                <button
                                    type="button"
                                    class="archiry-chip"
                                    data-filter-group="status"
                                    data-filter-value="{{ $status }}"
                                    aria-pressed="false"
                                >{{ $status }}</button>
                            @endforeach
                        </div>
                    </div>
                    <div class="archiry-filter-meta" data-filter-meta style="{{ $monoStyle }}" hidden>
                        <span data-filter-meta-text></span>
                        <button type="button" class="archiry-filter-clear" data-filter-clear>Hapus semua</button>
                    </div>
                </div>

                <!-- Live counter -->
                <p class="archiry-counter" data-filter-counter style="{{ $monoStyle }}">
                    Menampilkan {{ count($projects) }} dari {{ count($projects) }} proyek
                </p>

                <!-- Project grid -->
                <div class="archiry-project-grid" data-project-grid>
                    @foreach ($projects as $project)
                        <article
                            class="archiry-project-card"
                            data-project-card
                            data-year="{{ $project['year'] }}"
                            data-type="{{ $project['type'] }}"
                            data-status="{{ $project['status'] }}"
                        >
                            <p class="archiry-project-card__meta" style="{{ $monoStyle }}">
                                {{ $project['year'] }} &middot; {{ $project['type'] }}
                            </p>
                            <h3 class="archiry-project-card__name">{{ $project['name'] }}</h3>
                            <p class="archiry-project-card__desc">{{ $project['desc'] }}</p>
                            <div class="archiry-project-card__divider" data-reveal="fade-up" data-reveal-delay="0.1"></div>
                            <p class="archiry-project-card__info" style="{{ $monoStyle }}">
                                {{ $project['location'] }} &middot; {{ $project['area'] }} &middot;
                                <span style="color: {{ $statusColor($project['status']) }}">{{ $project['status'] }}</span>
                            </p>
                            <p class="archiry-project-card__cta" data-project-cta hidden>
                                Baca studi kasus <span aria-hidden="true">&rarr;</span>
                            </p>
                        </article>
                    @endforeach
                </div>

                <!-- Empty state -->
                <div class="archiry-empty" data-filter-empty hidden>
                    <p>Tidak ada proyek yang cocok dengan filter ini. Coba kurangi satu filter.</p>
                    <button type="button" class="archiry-btn archiry-btn--ghost" data-filter-clear>Hapus semua filter</button>
                </div>
            </section>

            <!-- SECTION 4 - PROCESS -->
            <section id="proses" data-section class="archiry-process">
                <p class="archiry-section-label" style="{{ $monoStyle }}">03 / 06 &middot; Proses</p>
                <h2 style="{{ $h2Style }}" class="archiry-section-h2">
                    Lima tahap.<br>Tidak ada<br>jalan pintas.
                </h2>
                <div class="archiry-process-list">
                    @foreach ($process as $stage)
                        <div class="archiry-process-stage" data-process-stage>
                            <div class="archiry-process-stage__num" style="{{ $monoStyle }} color: var(--tmpl-accent);">
                                {{ $stage['step'] }}
                            </div>
                            <div class="archiry-process-stage__body">
                                <h3 class="archiry-process-stage__title">{{ $stage['title'] }}</h3>
                                <p class="archiry-process-stage__weeks" style="{{ $monoStyle }}">{{ $stage['weeks'] }}</p>
                                <p class="archiry-process-stage__desc">{{ $stage['desc'] }}</p>
                                <ul class="archiry-process-stage__deliverables" data-process-deliverables hidden>
                                    @foreach ($stage['deliverables'] as $deliverable)
                                        <li>{{ $deliverable }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach
                </div>
                <p class="archiry-process-footer" style="{{ $monoStyle }}">
                    5 tahap. Tidak ada jalan pintas. Tidak ada desain dari foto.
                </p>
                <p class="archiry-process-note">
                    Setelah serah terima, kami kembali 3 bulan kemudian untuk foto. Arsitektur yang bagus baru terlihat setelah dipakai.
                </p>
            </section>

            <!-- SECTION 5 - TEAM -->
            <section id="tim" data-section class="archiry-team">
                <p class="archiry-section-label" style="{{ $monoStyle }}">04 / 06 &middot; Tim</p>
                <h2 style="{{ $h2Style }}" class="archiry-section-h2">
                    10 orang.<br>Bandung.<br>Bukan 50. Bukan 5.
                </h2>
                <div class="archiry-team-grid" data-reveal="stagger-children">
                    @foreach ($team as $i => $member)
                        <div class="archiry-team-card" data-team-card>
                            <div class="archiry-team-card__avatar" style="background: {{ $teamGradients[$i] }}"></div>
                            <p class="archiry-team-card__name">{{ $member['name'] }}</p>
                            <p class="archiry-team-card__role" style="{{ $monoStyle }}">{{ $member['role'] }}</p>
                            <p class="archiry-team-card__bio" data-team-bio hidden>{{ $member['bio'] }}</p>
                        </div>
                    @endforeach
                </div>
                <p class="archiry-team-footer">
                    Cukup untuk dengerin, mikir, dan nge-ship. Kami rekrut untuk masa bakti panjang, bukan presentasi.
                </p>
            </section>

            <!-- SECTION 6 - RECOGNITION -->
            <section id="pengakuan" data-section class="archiry-recognition">
                <p class="archiry-section-label" style="{{ $monoStyle }}">05 / 06 &middot; Pengakuan</p>
                <h2 style="{{ $h2Style }}" class="archiry-section-h2">
                    Diterima oleh<br>publikasi yang<br>kami hormati.
                </h2>
                <div class="archiry-recog-grid" data-reveal="stagger-children">
                    @foreach ($recognition as $recognitionItem)
                        <div class="archiry-recog-tile" data-recog-tile>
                            <p class="archiry-recog-tile__pub">{{ $recognitionItem['pub'] }}</p>
                            <p class="archiry-recog-tile__award" style="{{ $monoStyle }}">{{ $recognitionItem['award'] }}</p>
                            <p class="archiry-recog-tile__year" style="{{ $monoStyle }}">{{ $recognitionItem['year'] }}</p>
                            <p class="archiry-recog-tile__project">{{ $recognitionItem['project'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- SECTION 7 - PRESS -->
            <section class="archiry-press">
                <p class="archiry-section-label" style="{{ $monoStyle }}">Liputan dan tulisan</p>
                <div class="archiry-press-list">
                    @foreach ($press as $pressItem)
                        <div class="archiry-press-row">
                            <span class="archiry-press-row__pub" style="{{ $monoStyle }}">{{ $pressItem['pub'] }}</span>
                            <span class="archiry-press-row__headline">{{ $pressItem['headline'] }}</span>
                            <span class="archiry-press-row__year" style="{{ $monoStyle }}">{{ $pressItem['year'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- SECTION 8 - CONTACT -->
            <section id="kontak" data-section class="archiry-contact">
                <p class="archiry-section-label" style="{{ $monoStyle }}">06 / 06 &middot; Kontak</p>
                <h2 style="{{ $h2Style }} font-size: clamp(3rem, 7vw, 6rem);" class="archiry-section-h2">
                    Mulai dari<br>cerita tempat.
                </h2>
                <p class="archiry-contact__sub">
                    Balas dalam 48 jam. WhatsApp, email, atau ketemu langsung di studio. Konsultasi pertama gratis.
                </p>
                <div class="archiry-contact-grid" data-reveal="stagger-children">
                    <!-- Form -->
                    <div class="archiry-contact-form">
                        <x-catalog.tmpl-form
                            data-archiry-form
                            :fields="$contactFields"
                            submit-label="Kirim cerita →"
                            whatsapp-phone="62227204518"
                            whatsapp-message-prefix="Halo Archiry, saya ingin memulai proyek."
                            accent="var(--tmpl-accent)"
                        />
                        <!-- Budget radio chips (outside TmplForm since it doesn't support radio) -->
                        <div class="archiry-budget">
                            <p class="archiry-budget__label">Perkiraan anggaran</p>
                            <div class="archiry-budget__chips">
                                @foreach ($budgetOptions as $option)
                                    <button
                                        type="button"
                                        class="archiry-chip"
                                        data-budget-option
                                        aria-pressed="false"
                                    >{{ $option }}</button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Info column -->
                    <aside class="archiry-contact-info">
                        <div class="archiry-contact-info__item">
                            <p class="archiry-contact-info__label" style="{{ $monoStyle }}">WhatsApp</p>
                            <p class="archiry-contact-info__value">+62 22 720 4518</p>
                        </div>
                        <div class="archiry-contact-info__item">
                            <p class="archiry-contact-info__label" style="{{ $monoStyle }}">Email</p>
                            <p class="archiry-contact-info__value">halo@archiry.id</p>
                        </div>
                        <div class="archiry-contact-info__item">
                            <p class="archiry-contact-info__label" style="{{ $monoStyle }}">Studio</p>
                            <p class="archiry-contact-info__value">Jl. Sumatera 21, Bandung</p>
                        </div>
                        <div class="archiry-contact-info__item">
                            <p class="archiry-contact-info__label" style="{{ $monoStyle }}">Bekerja di</p>
                            <p class="archiry-contact-info__value">Seluruh Indonesia, fokus Jawa dan Bali</p>
                        </div>
                        <div class="archiry-contact-info__item">
                            <p class="archiry-contact-info__label" style="{{ $monoStyle }}">Sosial</p>
                            <p class="archiry-contact-info__value">
                                Instagram &#64;archiry.studio<br>
                                Are.na &#64;archiry &middot; 500px &#64;archiry
                            </p>
                        </div>
                    </aside>
                </div>
            </section>
        </div>

        <x-catalog.tmpl-footer
            data-reveal="fade-up"
            brand-name="Archiry"
            variant="signoff"
            signoff="Arsitektur yang menghormati tempatnya."
            accent="var(--tmpl-accent)"
            signature="© 2018–2026 Archiry Studio. Bandung. Bekerja di seluruh Indonesia."
        />

        <x-catalog.tmpl-whatsapp-fab
            template-name="Archiry"
            template-category="architecture"
        />
    </div>
@endsection
