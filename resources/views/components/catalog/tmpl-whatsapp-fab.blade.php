@props([
    'templateName' => '',
    'templateCategory' => '',
    'actions' => null,
    'accent' => '#25d366',
    'delay' => 1500,
    'label' => 'Buka pilihan chat WhatsApp',
    'phone' => '6285188627365',
])

@php
    $name = trim((string) $templateName);
    $category = trim((string) $templateCategory) !== '' ? trim((string) $templateCategory) : 'website';
    $isPitchMode = $name !== '';
    $phoneDigits = preg_replace('/\D+/', '', (string) $phone) ?: '6285188627365';
    $uid = 'tmpl-fab-'.strtolower(\Illuminate\Support\Str::random(6));

    if (is_array($actions) && count($actions) > 0) {
        $resolvedActions = array_values($actions);
    } elseif ($isPitchMode) {
        $resolvedActions = [
            [
                'label' => 'Saya suka gaya '.$name,
                'detail' => 'Mau bikin '.$category.' serupa dengan model ini',
                'icon' => 'heart',
                'message' => 'Halo AjoClub, saya suka gaya template '.$name.' ('.$category.'). Mau bikin '.$category.' serupa. Bisa diskusi?',
            ],
            [
                'label' => 'Berapa harga?',
                'detail' => 'Estimasi biaya untuk '.$category.' seperti ini',
                'icon' => 'calculator',
                'message' => 'Halo AjoClub, saya tertarik template '.$name.' ('.$category.'). Berapa estimasi biaya untuk bikin '.$category.' serupa?',
            ],
            [
                'label' => 'Bisa custom?',
                'detail' => 'Sesuaikan dengan kebutuhan bisnis saya',
                'icon' => 'settings',
                'message' => 'Halo AjoClub, saya suka template '.$name.' tapi ingin custom sesuai kebutuhan bisnis saya. Bisa diskusi?',
            ],
            [
                'label' => 'Lihat portfolio lain',
                'detail' => 'Tunjukkan lebih banyak contoh kerja AjoClub',
                'icon' => 'grid',
                'message' => 'Halo AjoClub, saya sedang cari referensi '.$category.'. Bisa tunjukkan portfolio lain yang serupa?',
            ],
        ];
    } else {
        $resolvedActions = [
            [
                'label' => 'Mau bikin website',
                'detail' => 'Landing page, company profile, toko online',
                'icon' => 'globe',
                'message' => 'Halo, saya mau tanya soal bikin website.',
            ],
            [
                'label' => 'Butuh SaaS / dashboard',
                'detail' => 'Aplikasi internal, CRM, sistem operasional',
                'icon' => 'layout-dashboard',
                'message' => 'Halo, saya butuh aplikasi web / dashboard.',
            ],
            [
                'label' => 'Website sudah ada, mau diperbaiki',
                'detail' => 'Desain kurang pas, lambat, susah di-update',
                'icon' => 'wrench',
                'message' => 'Halo, website saya sudah ada tapi perlu diperbaiki.',
            ],
        ];
    }

    $menuTitle = $isPitchMode ? 'Tertarik dengan '.$name.'?' : 'Mau mulai dari mana?';
    $menuSubtitle = $isPitchMode
        ? 'Chat langsung dengan AjoClub. Pesan otomatis, tinggal kirim.'
        : 'Pilih konteks, pesan WhatsApp otomatis lebih jelas.';
    $delayMs = max(0, (int) $delay);
@endphp

<div
    {{ $attributes->class(['tmpl-fab']) }}
    data-tmpl-fab
    data-fab-delay="{{ $delayMs }}"
    role="region"
    aria-label="{{ $label }}"
    style="--tmpl-fab-accent: {{ $accent }};"
>
    <div class="tmpl-fab__menu" id="{{ $uid }}" data-fab-menu hidden>
        <header class="tmpl-fab__menu-head">
            <p class="tmpl-fab__menu-title">{{ $menuTitle }}</p>
            <p class="tmpl-fab__menu-subtitle">{{ $menuSubtitle }}</p>
        </header>

        @foreach ($resolvedActions as $action)
            @php
                $action = is_array($action) ? $action : ['label' => (string) $action, 'detail' => '', 'icon' => 'message-circle', 'message' => (string) $action];
                $actionMessage = (string) ($action['message'] ?? '');
                $actionHref = 'https://wa.me/'.$phoneDigits.'?text='.rawurlencode($actionMessage);
            @endphp
            <a
                href="{{ $actionHref }}"
                target="_blank"
                rel="noopener noreferrer"
                class="tmpl-fab__item"
                data-fab-item
            >
                <span class="tmpl-fab__item-icon">
                    <x-catalog.tmpl-icon :name="$action['icon'] ?? 'message-circle'" />
                </span>
                <span class="tmpl-fab__item-text">
                    <span class="tmpl-fab__item-label">{{ $action['label'] ?? '' }}</span>
                    <span class="tmpl-fab__item-detail">{{ $action['detail'] ?? '' }}</span>
                </span>
                <x-catalog.tmpl-icon name="arrow-up-right" class="tmpl-fab__item-arrow" />
            </a>
        @endforeach
    </div>

    <button
        type="button"
        class="tmpl-fab__trigger micro-press micro-glow"
        data-fab-trigger
        aria-expanded="false"
        aria-controls="{{ $uid }}"
        aria-label="Buka pilihan chat WhatsApp"
        data-micro="ripple"
    >
        <span data-fab-icon-open><x-catalog.tmpl-icon name="message-circle" /></span>
        <span data-fab-icon-close hidden><x-catalog.tmpl-icon name="x" /></span>
        <span class="tmpl-fab__pulse" data-fab-pulse aria-hidden="true"></span>
    </button>
</div>
