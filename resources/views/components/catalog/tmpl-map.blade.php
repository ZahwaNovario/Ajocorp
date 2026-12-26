@props([
    'label' => '',
    'address' => '',
    'city' => '',
    'lat' => -6.2,
    'lng' => 106.8,
    'accent' => 'var(--tmpl-accent)',
    'googleMapsUrl' => null,
    'wazeUrl' => null,
])

@php
    $isHttpUrl = static function (?string $url): bool {
        return is_string($url) && preg_match('#^https?://#i', trim($url)) === 1;
    };

    $query = trim(implode(', ', array_filter([(string) $label, (string) $address, (string) $city], static fn ($part) => $part !== '')));
    if ($query === '') {
        $query = trim((string) $lat).','.trim((string) $lng);
    }

    $mapsHref = $isHttpUrl($googleMapsUrl)
        ? trim((string) $googleMapsUrl)
        : 'https://maps.google.com/?q='.rawurlencode($query);

    $wazeHref = $isHttpUrl($wazeUrl) ? trim((string) $wazeUrl) : null;
    $uid = 'tmpl-map-'.strtolower(\Illuminate\Support\Str::random(6));
@endphp

<div
    {{ $attributes->class(['tmpl-map'])->merge(['style' => '--accent: '.$accent.';']) }}
    data-lat="{{ $lat }}"
    data-lng="{{ $lng }}"
>
    <div class="tmpl-map__art" aria-hidden="true">
        <svg viewBox="0 0 800 500" preserveAspectRatio="xMidYMid slice" class="tmpl-map__svg">
            <defs>
                <pattern id="{{ $uid }}-grid" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M 40 0 L 0 0 0 40" fill="none" stroke="currentColor" stroke-width="0.5" opacity="0.15" />
                </pattern>
                <pattern id="{{ $uid }}-blocks" width="80" height="80" patternUnits="userSpaceOnUse">
                    <rect width="80" height="80" fill="currentColor" opacity="0.04" />
                </pattern>
            </defs>
            <rect width="800" height="500" fill="url(#{{ $uid }}-blocks)" />
            <rect width="800" height="500" fill="url(#{{ $uid }}-grid)" />
            <path d="M 0 200 Q 200 180 400 220 T 800 240" stroke="currentColor" stroke-width="14" fill="none" opacity="0.06" />
            <path d="M 0 350 Q 250 320 500 380 T 800 360" stroke="currentColor" stroke-width="10" fill="none" opacity="0.06" />
            <path d="M 150 0 Q 170 200 220 400 T 250 500" stroke="currentColor" stroke-width="10" fill="none" opacity="0.06" />
            <path d="M 600 0 Q 580 150 620 300 T 600 500" stroke="currentColor" stroke-width="10" fill="none" opacity="0.06" />
            <path d="M 0 100 Q 200 120 400 80 T 800 110" stroke="var(--accent)" stroke-width="6" fill="none" opacity="0.18" />
        </svg>

        <div class="tmpl-map__pin" aria-hidden="true">
            <span class="tmpl-map__pin-pulse"></span>
            <span class="tmpl-map__pin-dot"></span>
        </div>
    </div>

    <div class="tmpl-map__info">
        <h4 class="tmpl-map__label">{{ $label }}</h4>
        <address class="tmpl-map__address">
            {{ $address }}<br>
            {{ $city }}
        </address>
        <div class="tmpl-map__actions">
            <a
                href="{{ $mapsHref }}"
                target="_blank"
                rel="noopener noreferrer"
                class="tmpl-map__btn"
            >
                <x-catalog.tmpl-icon name="map" />
                Google Maps
            </a>
            @if ($wazeHref !== null)
                <a
                    href="{{ $wazeHref }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="tmpl-map__btn"
                >Waze</a>
            @endif
        </div>
    </div>
</div>
