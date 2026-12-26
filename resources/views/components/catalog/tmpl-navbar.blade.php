@props([
    'brand' => '',
    'wordmark' => null,
    'links' => [],
    'accent' => 'var(--tmpl-accent)',
    'bg' => null,
    'text' => null,
    'variant' => 'transparent',
    'position' => 'fixed',
    'showThemeToggle' => false,
    'showWhatsappCta' => false,
    'whatsappMessage' => 'Halo, saya tertarik dengan template ini.',
    'whatsappPhone' => '6285188627365',
    'forceMode' => null,
])

@php
    $links = is_array($links) ? array_values($links) : [];
    $variant = in_array($variant, ['solid', 'transparent', 'glass', 'minimal'], true) ? $variant : 'transparent';
    $position = in_array($position, ['fixed', 'absolute', 'static'], true) ? $position : 'fixed';
    $phone = preg_replace('/\D+/', '', (string) $whatsappPhone) ?: '6285188627365';
    $waHref = 'https://wa.me/'.$phone.'?text='.rawurlencode((string) $whatsappMessage);
    $uid = 'tmpl-nav-'.strtolower(\Illuminate\Support\Str::random(6));
    $hasMobileMenu = count($links) > 0 || $showWhatsappCta;

    // showThemeToggle and forceMode are accepted for parity with the old Nuxt
    // component but render no toggle: previews keep the palette of their own view.
    $cssVars = ['--tmpl-nav-accent: '.$accent];
    if (is_string($bg) && $bg !== '') {
        $cssVars[] = '--tmpl-nav-bg: '.$bg;
        $cssVars[] = '--tmpl-nav-bg-88: color-mix(in srgb, '.$bg.' 88%, transparent)';
    }
    if (is_string($text) && $text !== '') {
        $cssVars[] = '--tmpl-nav-text: '.$text;
    }
    $style = implode('; ', $cssVars).';';
@endphp

<nav
    {{ $attributes->class([
        'tmpl-nav',
        'tmpl-nav--'.$variant,
        'tmpl-nav--'.$position,
    ])->merge(['style' => $style]) }}
    role="navigation"
    data-tmpl-navbar
    data-tmpl-nav-variant="{{ $variant }}"
>
    <a href="#top" class="tmpl-nav__brand" data-tmpl-nav-link>
        @if (filled($wordmark))
            <span class="tmpl-nav__wordmark">{{ $wordmark }}</span>
        @else
            <span class="tmpl-nav__brand-text">{{ $brand }}</span>
        @endif
    </a>

    @if (count($links))
        <ul class="tmpl-nav__links">
            @foreach ($links as $link)
                @php
                    $link = is_array($link) ? $link : ['label' => (string) $link, 'href' => '#'];
                    $linkHref = (string) ($link['href'] ?? '#');
                @endphp
                <li>
                    <a href="{{ $linkHref }}" class="tmpl-nav__link" data-tmpl-nav-link>{{ $link['label'] ?? '' }}</a>
                </li>
            @endforeach
        </ul>
    @endif

    <div class="tmpl-nav__actions">
        {{ $slot }}

        @if ($showWhatsappCta)
            <a
                href="{{ $waHref }}"
                target="_blank"
                rel="noopener noreferrer"
                class="tmpl-nav__cta micro-press micro-shine"
                data-micro="ripple"
            >WhatsApp</a>
        @endif

        @if ($hasMobileMenu)
            <button
                type="button"
                class="tmpl-nav__burger micro-press"
                data-tmpl-nav-toggle
                aria-expanded="false"
                aria-controls="{{ $uid }}"
                aria-label="Buka menu"
            >
                <span data-tmpl-nav-icon-open><x-catalog.tmpl-icon name="menu" /></span>
                <span data-tmpl-nav-icon-close hidden><x-catalog.tmpl-icon name="x" /></span>
            </button>
        @endif
    </div>

    @if ($hasMobileMenu)
        <div class="tmpl-nav__mobile" id="{{ $uid }}" data-tmpl-nav-mobile hidden>
            @foreach ($links as $link)
                @php
                    $link = is_array($link) ? $link : ['label' => (string) $link, 'href' => '#'];
                    $linkHref = (string) ($link['href'] ?? '#');
                @endphp
                <a href="{{ $linkHref }}" class="tmpl-nav__mobile-link" data-tmpl-nav-link>{{ $link['label'] ?? '' }}</a>
            @endforeach

            @if ($showWhatsappCta)
                <a
                    href="{{ $waHref }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="tmpl-nav__mobile-cta"
                    style="background: var(--tmpl-nav-accent); color: var(--tmpl-accent-fg, #fff);"
                >Chat WhatsApp</a>
            @endif
        </div>
    @endif
</nav>
