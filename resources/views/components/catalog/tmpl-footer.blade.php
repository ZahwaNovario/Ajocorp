@props([
    'brandName' => '',
    'links' => [],
    'marqueeItems' => [],
    'signoff' => null,
    'variant' => 'plain',
    'accent' => 'var(--tmpl-accent)',
    'bg' => null,
    'text' => null,
    'signature' => null,
    'whatsappPhone' => '6285188627365',
])

@php
    $links = is_array($links) ? array_values($links) : [];
    $marqueeItems = is_array($marqueeItems) ? array_values($marqueeItems) : [];
    $variant = in_array($variant, ['plain', 'marquee', 'signoff', 'columns'], true) ? $variant : 'plain';
    $signatureText = filled($signature) ? $signature : 'Template by AjoClub';
    $phone = preg_replace('/\D+/', '', (string) $whatsappPhone) ?: '6285188627365';
    $waHref = 'https://wa.me/'.$phone;
    $styles = ['--accent: '.$accent];
    if (is_string($bg) && $bg !== '') {
        $styles[] = 'background: '.$bg;
    }
    if (is_string($text) && $text !== '') {
        $styles[] = 'color: '.$text;
    }
    $style = implode('; ', $styles).';';
    $year = date('Y');
@endphp

@if ($variant === 'marquee')
    <footer {{ $attributes->class(['tmpl-footer', 'tmpl-footer--marquee'])->merge(['style' => $style]) }}>
        <div class="tmpl-footer__marquee">
            <div class="tmpl-footer__marquee-track">
                @foreach ([0, 1] as $copy)
                    @foreach ($marqueeItems as $item)
                        <span class="tmpl-footer__marquee-item" @if ($copy === 1) aria-hidden="true" @endif>
                            <span class="tmpl-footer__marquee-dot"></span>
                            {{ $item }}
                        </span>
                    @endforeach
                @endforeach
            </div>
        </div>
        <div class="tmpl-footer__bottom">
            <span class="tmpl-footer__brand">{{ $brandName }}</span>
            <span class="tmpl-footer__sig">{{ $signatureText }}</span>
        </div>
    </footer>
@elseif ($variant === 'signoff')
    <footer {{ $attributes->class(['tmpl-footer', 'tmpl-footer--signoff'])->merge(['style' => $style]) }}>
        <div class="tmpl-footer__signoff-wrap">
            @if (filled($signoff))
                <p class="tmpl-footer__signoff-text">{{ $signoff }}</p>
            @endif
            <p class="tmpl-footer__brand">{{ $brandName }}</p>
            <p class="tmpl-footer__sig">{{ $signatureText }}</p>
        </div>
    </footer>
@elseif ($variant === 'columns')
    <footer {{ $attributes->class(['tmpl-footer', 'tmpl-footer--columns'])->merge(['style' => $style]) }}>
        <div class="tmpl-footer__cols">
            <div>
                <p class="tmpl-footer__col-title">{{ $brandName }}</p>
                <p class="tmpl-footer__col-sub">{{ $signatureText }}</p>
            </div>

            <nav aria-label="Links">
                <p class="tmpl-footer__col-title">Links</p>
                <ul class="tmpl-footer__col-list">
                    @foreach ($links as $link)
                        @php
                            $link = is_array($link) ? $link : ['label' => (string) $link, 'href' => '#'];
                        @endphp
                        <li>
                            <a href="{{ $link['href'] ?? '#' }}" class="tmpl-footer__col-link micro-underline">{{ $link['label'] ?? '' }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div>
                <p class="tmpl-footer__col-title">Hubungi</p>
                <a
                    href="{{ $waHref }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="tmpl-footer__col-link tmpl-footer__cta micro-press micro-shine"
                    data-micro="ripple"
                >WhatsApp →</a>
            </div>
        </div>
        <div class="tmpl-footer__legal">
            <span>© {{ $year }} {{ $brandName }}</span>
            <span>Dibuat dengan AjoClub</span>
        </div>
    </footer>
@else
    <footer {{ $attributes->class(['tmpl-footer', 'tmpl-footer--plain'])->merge(['style' => $style]) }}>
        <div class="tmpl-footer__plain-wrap">
            <div>
                <p class="tmpl-footer__brand">{{ $brandName }}</p>
                <p class="tmpl-footer__sig">{{ $signatureText }}</p>
            </div>

            @if (count($links))
                <nav class="tmpl-footer__plain-nav" aria-label="Footer">
                    @foreach ($links as $link)
                        @php
                            $link = is_array($link) ? $link : ['label' => (string) $link, 'href' => '#'];
                        @endphp
                        <a href="{{ $link['href'] ?? '#' }}" class="tmpl-footer__plain-link micro-underline">{{ $link['label'] ?? '' }}</a>
                    @endforeach
                </nav>
            @endif

            <a
                href="{{ $waHref }}"
                target="_blank"
                rel="noopener noreferrer"
                class="tmpl-footer__plain-cta micro-press micro-shine"
                data-micro="ripple"
            >WhatsApp →</a>
        </div>
    </footer>
@endif
